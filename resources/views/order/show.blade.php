<h2>Order Berhasil ✅</h2>

@if(session('success'))
  <div>{{ session('success') }}</div>
@endif

<p>No Order: <b>ORDER-{{ $order->id }}</b></p>
<p>Nama: {{ $order->full_name }}</p>
<p>Telp: {{ $order->phone }}</p>
<p>Alamat: {{ $order->address }}</p>
<p>Shipping: {{ $order->shipping_method }}</p>
<p>Payment: {{ $order->payment_method }}</p>

<hr>

<table border="1" cellpadding="8">
  <thead>
    <tr>
      <th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th>
    </tr>
  </thead>
  <tbody>
    @foreach($order->items as $it)
      <tr>
        <td>{{ $it->product_name }}</td>
        <td>Rp {{ number_format($it->price,0,',','.') }}</td>
        <td>{{ $it->qty }}</td>
        <td>Rp {{ number_format($it->subtotal,0,',','.') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

<h3>Total: Rp {{ number_format($order->total,0,',','.') }}</h3>