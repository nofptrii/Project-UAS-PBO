<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function edit()
    {
        $setting = StoreSetting::first() ?? StoreSetting::create(['is_open' => true]);
        return view('admin.store-settings', compact('setting'));
    }

    public function update(Request $request)
    {
       $validated = $request->validate([
        'closed_message' => ['nullable', 'string', 'max:255'],
        'closed_from'    => ['nullable', 'date'],
        'closed_until'   => ['nullable', 'date', 'after_or_equal:closed_from'],
    ]);

    $setting = StoreSetting::first() ?? StoreSetting::create(['is_open' => true]);

    $setting->is_open = $request->boolean('is_open'); // <--- kunci fix
    $setting->closed_message = $validated['closed_message'] ?? null;
    $setting->closed_from = $validated['closed_from'] ?? null;
    $setting->closed_until = $validated['closed_until'] ?? null;
    $setting->save();

    return back()->with('success', 'Setting toko disimpan');
    }
}