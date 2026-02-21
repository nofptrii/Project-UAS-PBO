<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        :root{--border:#e5e7eb;--text:#111827;--muted:#6b7280;}
        body{font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif;color:var(--text);margin:24px;background:#f8fafc;}
        .toolbar{display:flex;gap:8px;margin-bottom:16px;}
        .btn{padding:8px 12px;border-radius:8px;border:1px solid var(--border);background:#fff;cursor:pointer;text-decoration:none;color:var(--text);font-size:14px;}
        .btn-primary{border-color:#2563eb;background:#2563eb;color:#fff;}
        .sheet{max-width:900px;margin:0 auto;background:#fff;border:1px solid var(--border);border-radius:14px;padding:22px;box-shadow:0 10px 25px rgba(0,0,0,.06);}
        .top{display:flex;justify-content:space-between;gap:20px;border-bottom:1px solid var(--border);padding-bottom:14px;margin-bottom:14px;}
        .brand h1{font-size:22px;margin:0 0 4px;}
        .brand .sub{color:var(--muted);font-size:13px;}
        .meta{text-align:right;font-size:14px;}
        .meta b{display:block;font-size:16px;}
        table{width:100%;border-collapse:collapse;border:1px solid var(--border);border-radius:12px;overflow:hidden;}
        thead th{text-align:left;font-size:13px;color:var(--muted);background:#f9fafb;border-bottom:1px solid var(--border);padding:12px;}
        tbody td{padding:12px;border-bottom:1px solid var(--border);font-size:14px;}
        tbody tr:last-child td{border-bottom:none;}
        .right{text-align:right;}
        .total-row td{font-weight:700;background:#f9fafb;}
        @media print{body{background:#fff;margin:0}.toolbar{display:none}.sheet{box-shadow:none;border:none;border-radius:0;padding:0;max-width:none}}
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <a class="btn" href="{{ route('orders.show', $order) }}">← Kembali</a>
    </div>

    <div class="sheet">
        <div class="top">
            <div class="brand">
                <h1>Receipt / Invoice</h1>
                <div class="sub">Gigifany Bakehouse</div>
            </div>
            <div class="meta">
                <b>#{{ $order->id }}</b>
                <div>{{ $order->created_at->format('d M Y H:i') }}</div>
                <div style="color:var(--muted)">{{ strtoupper($order->status) }}</div>
            </div>
        </div>

        <div style="margin-bottom:12px">
            <b>{{ $order->full_name }}</b><br>
            Telp: {{ $order->phone }}<br>
            Alamat: {{ $order->address }}<br>
            Shipping: <b>{{ $order->shipping_method }}</b> • Payment: <b>{{ $order->payment_method }}</b>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="right">Qty</th>
                    <th class="right">Harga</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $it)
                    <tr>
                        <td>{{ $it->product_name }}</td>
                        <td class="right">{{ $it->qty }}</td>
                        <td class="right">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="right">TOTAL</td>
                    <td class="right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>