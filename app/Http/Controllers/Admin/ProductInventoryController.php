<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductInventoryController extends Controller
{
    // type=add atau sub
    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'type' => ['required', 'in:add,sub'],
            'qty'  => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($product, $data) {
            $p = Product::query()->whereKey($product->id)->lockForUpdate()->firstOrFail();

            if ($data['type'] === 'add') {
                $p->increment('stock', $data['qty']);
                // opsional: kalau stok ditambah, auto aktifin lagi
                $p->update(['is_active' => true]);
                return;
            }

            // sub
            if ($p->stock < $data['qty']) {
                throw new \RuntimeException('Stok tidak cukup');
            }

            $p->decrement('stock', $data['qty']);

            // opsional: auto sold out kalau stok habis
            if ($p->stock <= 0) {
                $p->update(['is_active' => false]);
            }
        });

        return back()->with('success', 'Stok berhasil diupdate');
    }

    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Status produk diubah');
    }

    public function markSoldOut(Product $product)
    {
        $product->update([
            'stock' => 0,
            'is_active' => false,
        ]);

        return back()->with('success', 'Produk ditandai sold out');
    }
}