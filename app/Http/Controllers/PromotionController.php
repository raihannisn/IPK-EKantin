<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromotionRequest;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Promotion::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->string('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->string('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $promotions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.master.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        return view('admin.master.promotions.create');
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        try {
            Promotion::create($data);

            return redirect()
                ->route('admin.master.promotions.index')
                ->with('success', 'Promosi berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error('Gagal membuat promosi', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan promosi.');
        }
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.master.promotions.edit', compact('promotion'));
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $data = $request->validated();
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', $promotion->is_active);

        try {
            $promotion->update($data);

            return redirect()
                ->route('admin.master.promotions.index')
                ->with('success', 'Promosi berhasil diperbarui.');
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui promosi', ['promotion_id' => $promotion->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui promosi.');
        }
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        if ($promotion->orders()->exists() || $promotion->carts()->exists()) {
            $promotion->update(['is_active' => false]);

            return redirect()
                ->route('admin.master.promotions.index')
                ->with('warning', 'Promosi sudah pernah dipakai di keranjang/transaksi, jadi dinonaktifkan.');
        }

        try {
            $promotion->delete();

            return redirect()
                ->route('admin.master.promotions.index')
                ->with('success', 'Promosi berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus promosi', ['promotion_id' => $promotion->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Terjadi kesalahan saat menghapus promosi.');
        }
    }
}