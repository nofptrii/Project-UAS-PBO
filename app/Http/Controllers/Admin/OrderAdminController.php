<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    private array $statuses = ['pending','paid','processing','ready','delivered','cancelled'];

    public function index(Request $request)
    {
        $q = Order::query()->latest();

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        // filter tanggal pakai created_at
        if ($request->filled('from')) {
            $q->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $q->whereDate('created_at', '<=', $request->to);
        }

        $orders = $q->paginate(10)->withQueryString();
        $statuses = $this->statuses;

        return view('admin.orders.index', compact('orders','statuses'));
    }

    public function show(Order $order)
    {
        $order->load('items');
        $statuses = $this->statuses;

        return view('admin.orders.show', compact('order','statuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,processing,ready,delivered,cancelled'],
        ]);

        $new = $data['status'];

        // set timestamps optional
        if ($new === 'paid' && !$order->paid_at) $order->paid_at = now();
        if ($new === 'cancelled' && !$order->cancelled_at) $order->cancelled_at = now();
        if ($new === 'delivered' && !$order->delivered_at) $order->delivered_at = now();

        $order->status = $new;
        $order->save();

        return back()->with('success', 'Status order berhasil diubah.');
    }

    public function invoice(Order $order)
    {
        $order->load('items');
        return view('admin.orders.invoice', compact('order'));
    }
}