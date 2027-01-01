<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminOrderReportRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MasterDataCsvController extends Controller
{
    public function exportCategories(): StreamedResponse
    {
        $rows = Category::query()->orderBy('id')->get();

        return $this->downloadCsv('categories-' . now()->format('Ymd_His') . '.csv', [
            'id',
            'name',
            'slug',
            'description',
            'is_active',
        ], $rows->map(fn (Category $c) => [
            $c->id,
            $c->name,
            $c->slug,
            $c->description,
            $c->is_active ? 1 : 0,
        ])->all());
    }

    public function exportProducts(): StreamedResponse
    {
        $rows = Product::query()->with('category')->orderBy('id')->get();

        return $this->downloadCsv('products-' . now()->format('Ymd_His') . '.csv', [
            'id',
            'category_slug',
            'name',
            'slug',
            'price',
            'stock',
            'is_available',
        ], $rows->map(fn (Product $p) => [
            $p->id,
            $p->category?->slug,
            $p->name,
            $p->slug,
            $p->price,
            $p->stock,
            $p->is_available ? 1 : 0,
        ])->all());
    }

    public function exportPromotions(): StreamedResponse
    {
        $rows = Promotion::query()->orderBy('id')->get();

        return $this->downloadCsv('promotions-' . now()->format('Ymd_His') . '.csv', [
            'id',
            'code',
            'name',
            'discount_type',
            'discount_value',
            'min_order_amount',
            'max_discount',
            'start_date',
            'end_date',
            'is_active',
        ], $rows->map(fn (Promotion $promo) => [
            $promo->id,
            $promo->code,
            $promo->name,
            $promo->discount_type,
            $promo->discount_value,
            $promo->min_order_amount,
            $promo->max_discount,
            optional($promo->start_date)->format('Y-m-d'),
            optional($promo->end_date)->format('Y-m-d'),
            $promo->is_active ? 1 : 0,
        ])->all());
    }

    public function exportUsers(): StreamedResponse
    {
        $rows = User::query()->with('role')->orderBy('id')->get();

        return $this->downloadCsv('users-' . now()->format('Ymd_His') . '.csv', [
            'id',
            'role',
            'name',
            'username',
            'email',
            'phone',
            'is_active',
        ], $rows->map(fn (User $u) => [
            $u->id,
            $u->role?->name,
            $u->name,
            $u->username,
            $u->email,
            $u->phone,
            $u->is_active ? 1 : 0,
        ])->all());
    }

    public function exportOrderReport(AdminOrderReportRequest $request): StreamedResponse
    {
        $orders = Order::query()
            ->filterForAdminReport($request->validated())
            ->with([
                'user:id,name',
                'payments' => fn ($payments) => $payments
                    ->select(['id', 'order_id', 'payment_method', 'payment_status'])
                    ->orderByDesc('id'),
            ])
            ->orderBy('id')
            ->lazy(500)
            ->map(fn (Order $order): array => [
                $order->order_number,
                $order->user?->name,
                $order->total_amount,
                $order->payments->first()?->payment_method,
                $order->payments->first()?->payment_status,
                $order->order_status,
                $order->created_at?->format('Y-m-d H:i:s'),
            ]);

        return $this->downloadCsv(
            'laporan-transaksi-' . now()->format('Ymd_His') . '.csv',
            ['order_number', 'buyer_name', 'total_amount', 'payment_method', 'payment_status', 'order_status', 'created_at'],
            $orders
        );
    }

    public function importCategories(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        [$headers, $records] = $this->readCsv($request->file('file')->getRealPath());

        if (! in_array('name', $headers, true)) {
            return $this->importErrorRedirect(
                $request,
                'categories',
                'Header CSV kategori wajib menyertakan kolom "name".'
            );
        }

        $errors = [];
        $imported = 0;

        try {
            DB::transaction(function () use ($records, &$imported, &$errors) {
                foreach ($records as $index => $row) {
                    $line = $index + 2;
                    $payload = [
                        'name' => trim((string) ($row['name'] ?? '')),
                        'slug' => trim((string) ($row['slug'] ?? '')),
                        'description' => ($row['description'] ?? '') !== '' ? (string) $row['description'] : null,
                        'is_active' => $this->parseBool($row['is_active'] ?? 1, true),
                    ];

                    $validator = \Illuminate\Support\Facades\Validator::make($payload, [
                        'name' => ['required', 'string', 'max:120'],
                        'slug' => ['nullable', 'string', 'max:140'],
                        'description' => ['nullable', 'string', 'max:500'],
                        'is_active' => ['boolean'],
                    ]);

                    if ($validator->fails()) {
                        $errors[] = "Baris {$line}: " . implode(', ', $validator->errors()->all());
                        continue;
                    }

                    $existing = ! empty($payload['slug'])
                        ? Category::query()->where('slug', $payload['slug'])->first()
                        : null;

                    $slug = $existing?->slug ?? $this->uniqueCategorySlug($payload['slug'] ?: $payload['name'], $existing?->id);

                    Category::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'name' => $payload['name'],
                            'description' => $payload['description'],
                            'is_active' => $payload['is_active'],
                        ]
                    );

                    $imported++;
                }
            });
        } catch (\Throwable $e) {
            Log::error('Import CSV kategori gagal', ['error' => $e->getMessage()]);

            return $this->importErrorRedirect($request, 'categories', 'Import CSV kategori gagal.')
                ->with('import_errors', $errors);
        }

        return $this->importSuccessRedirect($request, 'categories', $imported, $errors);
    }

    public function importProducts(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        [$headers, $records] = $this->readCsv($request->file('file')->getRealPath());

        foreach (['category_slug', 'name', 'price', 'stock'] as $requiredCol) {
            if (! in_array($requiredCol, $headers, true)) {
                return $this->importErrorRedirect(
                    $request,
                    'products',
                    "Header CSV produk wajib menyertakan kolom \"{$requiredCol}\"."
                );
            }
        }

        $errors = [];
        $imported = 0;

        try {
            DB::transaction(function () use ($records, &$imported, &$errors) {
                foreach ($records as $index => $row) {
                    $line = $index + 2;
                    $categorySlug = trim((string) ($row['category_slug'] ?? ''));
                    $category = Category::query()->where('slug', $categorySlug)->first();

                    $payload = [
                        'category_id' => $category?->id,
                        'name' => trim((string) ($row['name'] ?? '')),
                        'slug' => trim((string) ($row['slug'] ?? '')),
                        'price' => $row['price'] ?? null,
                        'stock' => $row['stock'] ?? null,
                        'is_available' => $this->parseBool($row['is_available'] ?? 1, true),
                    ];

                    /** @var Validator $validator */
                    $validator = \Illuminate\Support\Facades\Validator::make($payload, [
                        'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
                        'name' => ['required', 'string', 'max:150'],
                        'slug' => ['nullable', 'string', 'max:170'],
                        'price' => ['required', 'numeric', 'min:0'],
                        'stock' => ['required', 'integer', 'min:0'],
                        'is_available' => ['boolean'],
                    ]);

                    if ($validator->fails()) {
                        $errors[] = "Baris {$line}: " . implode(', ', $validator->errors()->all());
                        continue;
                    }

                    $existing = ! empty($payload['slug'])
                        ? Product::query()->where('slug', $payload['slug'])->first()
                        : null;

                    $slug = $existing?->slug ?? $this->uniqueProductSlug($payload['slug'] ?: $payload['name'], $existing?->id);

                    Product::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'category_id' => $payload['category_id'],
                            'name' => $payload['name'],
                            'price' => $payload['price'],
                            'stock' => $payload['stock'],
                            'is_available' => $payload['is_available'],
                        ]
                    );

                    $imported++;
                }
            });
        } catch (\Throwable $e) {
            Log::error('Import CSV produk gagal', ['error' => $e->getMessage()]);

            return $this->importErrorRedirect($request, 'products', 'Import CSV produk gagal.')
                ->with('import_errors', $errors);
        }

        return $this->importSuccessRedirect($request, 'products', $imported, $errors);
    }

    /**
     * @param  array<int, string>  $errors
     */
    private function importSuccessRedirect(Request $request, string $type, int $imported, array $errors): RedirectResponse
    {
        $failed = count($errors);
        $label = $type === 'categories' ? 'kategori' : 'produk';
        $route = $request->input('return_to') === 'products'
            ? 'admin.products.index'
            : ($type === 'categories' ? 'admin.master.categories.index' : 'admin.master.products.index');

        $redirect = redirect()
            ->route($route)
            ->with('success', "Import CSV {$label} selesai: {$imported} baris berhasil, {$failed} baris gagal.")
            ->with('imported_count', $imported)
            ->with('failed_count', $failed);

        if ($failed > 0) {
            $redirect->with('import_errors', $errors);
        }

        return $redirect;
    }

    private function importErrorRedirect(Request $request, string $type, string $message): RedirectResponse
    {
        $route = $request->input('return_to') === 'products'
            ? 'admin.products.index'
            : ($type === 'categories' ? 'admin.master.categories.index' : 'admin.master.products.index');

        return redirect()->route($route)->with('error', $message);
    }

    private function downloadCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: array<int, string>, 1: array<int, array<string, string>>}
     */
    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return [[], []];
        }

        $rawHeaders = fgetcsv($handle);
        if (! is_array($rawHeaders)) {
            fclose($handle);
            return [[], []];
        }

        $headers = array_map(fn ($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $rawHeaders);
        $records = [];

        while (($line = fgetcsv($handle)) !== false) {
            if (count(array_filter($line, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $record = [];
            foreach ($headers as $i => $key) {
                if ($key !== '') {
                    $record[$key] = $line[$i] ?? '';
                }
            }
            $records[] = $record;
        }

        fclose($handle);

        return [$headers, $records];
    }

    private function parseBool(mixed $value, bool $default): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        $normalized = strtolower(trim((string) $value));
        if ($normalized === '') {
            return $default;
        }

        return in_array($normalized, ['1', 'true', 'yes', 'ya', 'aktif', 'active'], true);
    }

    private function uniqueCategorySlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'kategori';
        $slug = $base;
        $i = 1;

        while (Category::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function uniqueProductSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'produk';
        $slug = $base;
        $i = 1;

        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
