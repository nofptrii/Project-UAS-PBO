<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductDayQuota;
use Illuminate\Http\Request;

class ProductDayQuotaController extends Controller
{
    public function upsertQuota(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'date'       => ['required', 'date'],
            'quota'      => ['required', 'integer', 'min:0'],
        ]);

        ProductDayQuota::updateOrCreate(
            ['product_id' => $data['product_id'], 'date' => $data['date']],
            ['quota' => $data['quota']]
        );

        return back()->with('success', 'Kuota tersimpan');
    }
}