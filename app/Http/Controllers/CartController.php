<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Lihat isi keranjang milik pembeli yang sedang login.
     */
    public function index(Request $request): JsonResponse|View
    {
        $cart = $this->getOrCreateActiveCart($request->user()->id);
        $cart->load(['items.product.category', 'promotion']);

        $summary = $this->calculateCartSummary($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'cart' => $cart,
                'summary' => $summary,
            ]);
        }

        $keranjang = $cart->items->map(function (CartItem $item): array {
            $product = $item->product;
            $image = $product?->image;
            if ($image && ! Str::startsWith($image, ['http://', 'https://', 'assets/', 'storage/'])) {
                $image = 'storage/' . ltrim($image, '/');
            }

            return [
                'id'         => $item->id,
                'product_id' => $item->product_id,
                'nama'       => $product?->name ?? 'Produk',
                'kantin'     => $product?->category?->name ?? 'Menu Kantin',
                'harga'      => (float) $item->unit_price,
                'qty'        => (int) $item->quantity,
                'gambar'     => $image,
            ];
        })->values()->all();

        $info = [
            ['bi-shop', 'Kantin Info Perut Kenyang'],
            ['bi-clock', 'Estimasi 10-15 menit'],
            ['bi-bag-check', 'Ambil sendiri di kantin'],
        ];

        return view('buyer.checkout', [
            'cart'         => $cart,
            'summary'      => $summary,
            'keranjang'    => $keranjang,
            'info'         => $info,
            'biayaLayanan' => 0,
            'promotion'    => $cart->promotion,
        ]);
    }

    /**
     * Tambah produk ke keranjang (atau tambahkan quantity jika sudah ada).
     */
    public function store(AddToCartRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $product = Product::findOrFail($validated['product_id']);

        if (! $product->is_available || $product->stock < 1) {
            return $this->errorResponse($request, 'Produk sedang tidak tersedia atau stok habis.', 422);
        }

        $cart = $this->getOrCreateActiveCart($request->user()->id);

        $existingItem = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($existingItem?->quantity ?? 0) + $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return $this->errorResponse(
                $request,
                "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                422
            );
        }

        $unitPrice = (float) $product->price;
        $subtotal = round($unitPrice * $newQuantity, 2);

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $newQuantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $existingItem->notes,
            ]);
            $item = $existingItem->fresh('product');
        } else {
            $item = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $newQuantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'notes' => $validated['notes'] ?? null,
            ])->load('product');
        }

        return $this->successResponse($request, 'Produk berhasil ditambahkan ke keranjang.', [
            'item' => $item,
        ], 201);
    }

    /**
     * Ubah jumlah atau catatan item di keranjang.
     */
    public function update(UpdateCartItemRequest $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        $cart = $request->user()->cart;

        abort_if(! $cart || $cartItem->cart_id !== $cart->id, 403, 'Anda tidak berhak mengubah item keranjang ini.');

        $validated = $request->validated();
        $product = $cartItem->product;

        if (! $product || ! $product->is_available) {
            return $this->errorResponse($request, 'Produk sudah tidak tersedia.', 422);
        }

        if ($validated['quantity'] > $product->stock) {
            return $this->errorResponse(
                $request,
                "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                422
            );
        }

        $unitPrice = (float) $product->price;

        $cartItem->update([
            'quantity' => $validated['quantity'],
            'unit_price' => $unitPrice,
            'subtotal' => round($unitPrice * $validated['quantity'], 2),
            'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $cartItem->notes,
        ]);

        $cart->load(['items', 'promotion']);

        return $this->successResponse($request, 'Jumlah item keranjang berhasil diperbarui.', [
            'item' => $cartItem->fresh('product'),
            'summary' => $this->calculateCartSummary($cart),
        ]);
    }

    /**
     * Hapus satu item dari keranjang.
     */
    public function destroy(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        $cart = $request->user()->cart;

        abort_if(! $cart || $cartItem->cart_id !== $cart->id, 403, 'Anda tidak berhak menghapus item keranjang ini.');

        $cartItem->delete();

        // Jika keranjang menjadi kosong, lepaskan promo yang terpasang
        if ($cart->items()->count() === 0 && $cart->promotion_id !== null) {
            $cart->update(['promotion_id' => null]);
        }

        return $this->successResponse($request, 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh isi keranjang.
     */
    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        $cart = $request->user()->cart;

        if ($cart) {
            $cart->items()->delete();
            $cart->update([
                'promotion_id' => null,
                'notes' => null,
            ]);
        }

        return $this->successResponse($request, 'Keranjang berhasil dikosongkan.');
    }

    /**
     * Pasang kode promo ke keranjang.
     */
    public function applyPromo(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $cart = $this->getOrCreateActiveCart($request->user()->id);
        $cart->load('items');

        if ($cart->items->isEmpty()) {
            return $this->errorResponse($request, 'Tambahkan produk ke keranjang terlebih dahulu.', 422);
        }

        $promotion = Promotion::where('code', strtoupper(trim($validated['code'])))->first();

        if (! $promotion || ! $promotion->isCurrentlyActive()) {
            return $this->errorResponse($request, 'Kode promo tidak valid atau sudah tidak berlaku.', 422);
        }

        $subtotal = round((float) $cart->items->sum('subtotal'), 2);

        if ($subtotal < (float) $promotion->min_order_amount) {
            $minFormatted = number_format((float) $promotion->min_order_amount, 0, ',', '.');

            return $this->errorResponse(
                $request,
                "Minimal belanja untuk promo ini adalah Rp{$minFormatted}.",
                422
            );
        }

        $cart->update(['promotion_id' => $promotion->id]);
        $cart->load('promotion');

        return $this->successResponse($request, "Promo {$promotion->code} berhasil diterapkan.", [
            'summary' => $this->calculateCartSummary($cart),
        ]);
    }

    /**
     * Lepas kode promo dari keranjang.
     */
    public function removePromo(Request $request): JsonResponse|RedirectResponse
    {
        $cart = $request->user()->cart;

        if ($cart) {
            $cart->update(['promotion_id' => null]);
        }

        return $this->successResponse($request, 'Kode promo berhasil dilepas.');
    }

    private function getOrCreateActiveCart(int $userId): Cart
    {
        $cart = Cart::firstOrCreate(
            ['user_id' => $userId],
            ['status' => 'active']
        );

        // Jika sebelumnya berstatus checked_out, aktifkan kembali untuk belanja baru
        if ($cart->status !== 'active') {
            $cart->update([
                'status' => 'active',
                'promotion_id' => null,
                'notes' => null,
            ]);
        }

        return $cart;
    }

    private function calculateCartSummary(Cart $cart): array
    {
        $subtotal = round((float) $cart->items->sum('subtotal'), 2);
        $discount = $cart->promotion
            ? $cart->promotion->calculateDiscount($subtotal)
            : 0.0;

        return [
            'total_items' => (int) $cart->items->sum('quantity'),
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'total_amount' => round(max(0, $subtotal - $discount), 2),
        ];
    }

    private function successResponse(
        Request $request,
        string $message,
        array $data = [],
        int $status = 200
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                ...$data,
            ], $status);
        }

        return back()->with('success', $message);
    }

    private function errorResponse(
        Request $request,
        string $message,
        int $status = 422
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->withErrors(['cart' => $message]);
    }
}