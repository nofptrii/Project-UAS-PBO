<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function cartTotal(array $cart): float
    {
        return collect($cart)->sum(function ($item) {
            $price = (float)($item['price'] ?? 0);
            $qty = (int)($item['quantity'] ?? ($item['qty'] ?? 0));
            return $price * $qty;
        });
    }

    public function index()
    {
        $cart = session('cart', []);
        $total = $this->cartTotal($cart);

        return view('checkout.index', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        $isCustomerInfoForm = $request->has('fullname');

        if ($isCustomerInfoForm) {
            $data = $request->validate([
                'fullname' => 'required|string|max:150',
                'phone' => 'required|string|max:30',
                'address' => 'required|string|max:255',
                'shipping_method' => 'required|in:delivery,pickup',
                'payment_method' => 'required|in:bank_transfer,midtrans',
            ]);

            $customerName = $data['fullname'];
            $customerPhone = $data['phone'];
            $customerAddress = $data['address'];
            $shipping = $data['shipping_method'];
            $payment = $data['payment_method'];
        } else {
            $data = $request->validate([
                'first_name' => 'required|string|max:120',
                'last_name'  => 'required|string|max:120',
                'address'    => 'required|string',
                'city'       => 'required|string|max:120',
                'phone'      => 'required|string|max:30',
                'email'      => 'required|email|max:190',
                'notes'      => 'nullable|string|max:500',
            ]);

            $customerName = $data['first_name'] . ' ' . $data['last_name'];
            $customerPhone = $data['phone'];
            $customerAddress = $data['address'] . ', ' . $data['city'];

            $shipping = $request->input('shipping_method', 'delivery');
            $payment = $request->input('payment_method', 'bank_transfer');
        }

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kamu masih kosong.')->withInput();
        }

        $order = null;

        DB::transaction(function () use (&$order, $cart, $customerName, $customerPhone, $customerAddress, $shipping, $payment) {
            $total = 0;

            $order = Order::create([
                'user_id' => auth()->id(),
                'full_name' => $customerName,
                'phone' => $customerPhone,
                'address' => $customerAddress,
                'shipping_method' => $shipping,
                'payment_method' => $payment,
                'total' => 0,
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $qty = (int)($item['quantity'] ?? ($item['qty'] ?? 0));
                $price = (float)($item['price'] ?? 0);
                $subtotal = $price * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? ($item['id'] ?? null),
                    'product_name' => $item['name'] ?? ($item['product_name'] ?? '-'),
                    'price' => $price,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total' => $total]);
        });

        // kosongkan cart setelah order
        session()->forget('cart');

        // simpan order_id ke session untuk halaman success
        session()->put('last_order_id', $order->id);

        return redirect()
            ->route('checkout.success')
            ->with('success', 'Terimakasih, pesanan kamu berhasil dibuat!');
    }

    public function success()
    {
        $orderId = session('last_order_id');

        if (!$orderId) {
            return redirect()
                ->route('checkout.index')
                ->with('error', 'Data order tidak ditemukan.');
        }

        $order = Order::with('items')->findOrFail($orderId);

        return view('checkout.success', compact('order'));
    }
}