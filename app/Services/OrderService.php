<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class OrderService
{

    public function __construct(
        private readonly OrderNotificationService $notificationService = new OrderNotificationService()
    ) {}
    /**
     * Aturan transisi status pesanan manual (terpisah dari pelunasan BE-08).
     * Transisi waiting_payment -> confirmed tetap eksklusif lewat modul pembayaran.
     *
     * @var array<string, array<string, list<string>>>
     */


    private const TRANSITION_ROLES = [
        'confirmed' => [
            'processing' => ['dapur', 'admin'],
        ],
        'processing' => [
            'ready' => ['dapur', 'admin'],
        ],
        'ready' => [
            'completed' => ['kasir', 'dapur', 'admin'],
        ],
    ];

    /**
     * Daftar pesanan dengan filter, pencarian, dan pagination berbasis role.
     *
     * @param array<string, mixed> $filters
     */
    public function listOrders(User $actor, array $filters = []): LengthAwarePaginator
    {
        $roleSlug = $this->resolveRoleSlug($actor);
        $perPage = $this->normalizePerPage($filters['per_page'] ?? 15);

        $query = Order::query()
            ->with([
                'user:id,name,username,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->latest('created_at');

        if ($roleSlug === 'pembeli') {
            $query->where('user_id', $actor->id);
        }

        $this->applyFilters($query, $filters, $roleSlug !== 'pembeli');

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Antrean dapur (FIFO) untuk status confirmed, processing, dan ready.
     *
     * @param array<string, mixed> $filters
     */
    public function listKitchenQueue(array $filters = []): LengthAwarePaginator
    {
        $perPage = $this->normalizePerPage($filters['per_page'] ?? 15);
        $kitchenStatuses = ['confirmed', 'processing', 'ready'];

        $query = Order::query()
            ->with([
                'user:id,name,username,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->whereIn('order_status', $kitchenStatuses)
            ->whereHas('payments', fn (Builder $q) => $q->where('payment_status', 'paid'))
            ->oldest('created_at');

        if (! empty($filters['order_status']) && in_array($filters['order_status'], $kitchenStatuses, true)) {
            $query->where('order_status', $filters['order_status']);
        }

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function (Builder $q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Daftar transaksi pembayaran tunai yang menunggu konfirmasi kasir.
     *
     * @param array<string, mixed> $filters
     */
    public function listPendingCashPayments(array $filters = []): LengthAwarePaginator
    {
        $perPage = $this->normalizePerPage($filters['per_page'] ?? 15);

        $query = Order::query()
            ->with([
                'user:id,name,username,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
            ])
            ->where('order_status', 'waiting_payment')
            ->whereHas('payments', function (Builder $q) {
                $q->where('payment_method', 'cash')
                    ->where('payment_status', 'pending');
            })
            ->oldest('created_at');

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function (Builder $q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Ambil detail pesanan & riwayat status lengkap dengan proteksi anti-IDOR.
     */
    public function getOrderDetail(User $actor, Order $order): Order
    {
        $roleSlug = $this->resolveRoleSlug($actor);

        if ($roleSlug === 'pembeli' && (int) $order->user_id !== (int) $actor->id) {
            throw new AuthorizationException('Anda tidak memiliki akses untuk melihat pesanan ini.');
        }

        return $order->load([
            'user:id,name,username,email,phone',
            'promotion:id,name,code,discount_type,discount_value',
            'items',
            'payments' => fn ($q) => $q->latest('id'),
            'statusHistories' => fn ($q) => $q->with('user:id,name,username,role_id')->orderBy('id'),
        ]);
    }

    /**
     * Daftar status berikutnya yang diizinkan untuk ditampilkan sebagai tombol aksi di FE.
     *
     * @return list<string>
     */
    public function allowedNextStatusesFor(User $actor, Order $order): array
    {
        $roleSlug = $this->resolveRoleSlug($actor);
        $allowed = [];

        $transitions = self::TRANSITION_ROLES[$order->order_status] ?? [];
        $hasPaidPayment = $order->payments()->where('payment_status', 'paid')->exists();

        foreach ($transitions as $targetStatus => $roles) {
            if (in_array($roleSlug, $roles, true) && $hasPaidPayment) {
                $allowed[] = $targetStatus;
            }
        }

        if ($order->order_status === 'waiting_payment' && ! $hasPaidPayment) {
            $canCancel = in_array($roleSlug, ['kasir', 'admin'], true)
                || ($roleSlug === 'pembeli' && (int) $order->user_id === (int) $actor->id);

            if ($canCancel) {
                $allowed[] = 'cancelled';
            }
        }

        return $allowed;
    }

    /**
     * Mengubah status pesanan sesuai state machine dan hak akses role.
     */
    public function updateStatus(User $actor, Order $order, string $targetStatus, ?string $notes = null): Order
    {
        if ($targetStatus === 'cancelled') {
            return $this->cancelOrder($actor, $order, $notes);
        }

        $roleSlug = $this->resolveRoleSlug($actor);

        return DB::transaction(function () use ($actor, $order, $targetStatus, $notes, $roleSlug) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $lockedOrder->order_status;

            if ($currentStatus === $targetStatus) {
                throw ValidationException::withMessages([
                    'status' => ["Pesanan sudah berada pada status {$targetStatus}."],
                ]);
            }

            if ($currentStatus === 'waiting_payment' && $targetStatus === 'confirmed') {
                throw ValidationException::withMessages([
                    'status' => ['Konfirmasi pembayaran hanya dapat dilakukan melalui pelunasan QRIS atau konfirmasi tunai kasir.'],
                ]);
            }

            $allowedRoles = self::TRANSITION_ROLES[$currentStatus][$targetStatus] ?? null;

            if ($allowedRoles === null) {
                throw ValidationException::withMessages([
                    'status' => ["Perpindahan status dari {$currentStatus} ke {$targetStatus} tidak diizinkan."],
                ]);
            }

            if (! in_array($roleSlug, $allowedRoles, true)) {
                throw new AuthorizationException(
                    "Role {$roleSlug} tidak berwenang mengubah status pesanan menjadi {$targetStatus}."
                );
            }

            $hasPaidPayment = $lockedOrder->payments()
                ->where('payment_status', 'paid')
                ->exists();

            if (! $hasPaidPayment) {
                throw ValidationException::withMessages([
                    'status' => ['Pesanan belum dibayar lunas sehingga tidak dapat diproses.'],
                ]);
            }

            $lockedOrder->order_status = $targetStatus;

            if ($targetStatus === 'completed') {
                $lockedOrder->completed_at = now();
            }

            $lockedOrder->save();

            $historyNotes = $notes ?: "Status pesanan diperbarui ke {$targetStatus}.";

            $this->recordStatusHistory(
                order: $lockedOrder,
                actor: $actor,
                previousStatus: $currentStatus,
                newStatus: $targetStatus,
                notes: $historyNotes
            );

            $freshOrder = $lockedOrder->fresh([
                'user:id,name,username,email,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
                'statusHistories' => fn ($q) => $q->with('user:id,name,username,role_id')->orderBy('id'),
            ]);

            $this->notificationService->sendOrderStatusUpdated(
                order: $freshOrder,
                previousStatus: $currentStatus,
                newStatus: $targetStatus,
                notes: $historyNotes
            );

            return $freshOrder;
        });
    }

    /**
     * Membatalkan pesanan yang masih menunggu pembayaran dan mengembalikan stok secara atomik.
     */
    public function cancelOrder(User $actor, Order $order, ?string $notes = null): Order
    {
        $roleSlug = $this->resolveRoleSlug($actor);

        if (! in_array($roleSlug, ['pembeli', 'kasir', 'admin'], true)) {
            throw new AuthorizationException('Role Anda tidak memiliki akses untuk membatalkan pesanan.');
        }

        if ($roleSlug === 'pembeli' && (int) $order->user_id !== (int) $actor->id) {
            throw new AuthorizationException('Anda tidak berhak membatalkan pesanan milik pengguna lain.');
        }

        return DB::transaction(function () use ($actor, $order, $notes) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->order_status !== 'waiting_payment') {
                throw ValidationException::withMessages([
                    'status' => ['Hanya pesanan dengan status waiting_payment yang dapat dibatalkan.'],
                ]);
            }

            $hasPaidPayment = $lockedOrder->payments()
                ->where('payment_status', 'paid')
                ->exists();

            if ($hasPaidPayment) {
                throw ValidationException::withMessages([
                    'status' => ['Pesanan yang pembayarannya sudah lunas tidak dapat dibatalkan secara langsung.'],
                ]);
            }

            $this->restoreProductStock($lockedOrder);

            $lockedOrder->payments()
                ->where('payment_status', 'pending')
                ->update(['payment_status' => 'failed']);

            $previousStatus = $lockedOrder->order_status;
            $lockedOrder->order_status = 'cancelled';
            $lockedOrder->save();

            $historyNotes = $notes ?: 'Pesanan dibatalkan sebelum pembayaran lunas.';

            $this->recordStatusHistory(
                order: $lockedOrder,
                actor: $actor,
                previousStatus: $previousStatus,
                newStatus: 'cancelled',
                notes: $historyNotes
            );

            $freshOrder = $lockedOrder->fresh([
                'user:id,name,username,email,phone',
                'items',
                'payments' => fn ($q) => $q->latest('id'),
                'statusHistories' => fn ($q) => $q->with('user:id,name,username,role_id')->orderBy('id'),
            ]);

            $this->notificationService->sendOrderStatusUpdated(
                order: $freshOrder,
                previousStatus: $previousStatus,
                newStatus: 'cancelled',
                notes: $historyNotes
            );

            return $freshOrder;
        });
    }

    /**
     * @param array<string, mixed> $filters
     */
    private function applyFilters(Builder $query, array $filters, bool $allowCustomerSearch): void
    {
        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function (Builder $q) use ($search, $allowCustomerSearch) {
                $q->where('order_number', 'like', "%{$search}%");

                if ($allowCustomerSearch) {
                    $q->orWhereHas('user', function (Builder $uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    });
                }
            });
        }

        if (! empty($filters['order_status'])) {
            $query->where('order_status', (string) $filters['order_status']);
        }

        if (! empty($filters['payment_status'])) {
            $paymentStatus = (string) $filters['payment_status'];
            $query->whereHas('payments', fn (Builder $q) => $q->where('payment_status', $paymentStatus));
        }

        if (! empty($filters['payment_method'])) {
            $paymentMethod = (string) $filters['payment_method'];
            $query->whereHas('payments', fn (Builder $q) => $q->where('payment_method', $paymentMethod));
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', (string) $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', (string) $filters['date_to']);
        }
    }

    private function restoreProductStock(Order $order): void
    {
        $items = $order->items()->get();

        $productIds = $items->pluck('product_id')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($productIds->isEmpty()) {
            return;
        }

        $products = Product::whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $product = $products->get($item->product_id);
            if ($product) {
                $product->increment('stock', (int) $item->quantity);
            }
        }
    }

    private function recordStatusHistory(
        Order $order,
        ?User $actor,
        ?string $previousStatus,
        string $newStatus,
        ?string $notes = null
    ): void {
        $payload = [
            'order_id' => $order->id,
            'user_id' => $actor?->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
        ];

        $historyTable = (new OrderStatusHistory())->getTable();
        if (Schema::hasColumn($historyTable, 'changed_at')) {
            $payload['changed_at'] = now();
        }

        OrderStatusHistory::create($payload);
    }

    private function resolveRoleSlug(User $user): string
    {
        $user->loadMissing('role');

        return (string) ($user->role?->slug ?? '');
    }

    private function normalizePerPage(mixed $perPage): int
    {
        $value = (int) $perPage;

        if ($value < 1) {
            return 15;
        }

        return min($value, 50);
    }
}