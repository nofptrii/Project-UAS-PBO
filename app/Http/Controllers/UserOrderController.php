<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class UserOrderController extends Controller
{
    private function ensureOwner(Order $order): void
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Kamu tidak punya akses ke pesanan ini.');
        }
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->ensureOwner($order);

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        $this->ensureOwner($order);

        $order->load('items');

        return view('orders.invoice', compact('order'));
    }
}