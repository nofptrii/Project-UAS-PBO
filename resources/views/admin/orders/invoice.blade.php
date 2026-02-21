<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $order->id }}</title>

    {{-- Kalau bootstrap kamu sudah ada di layout, bisa hapus. Ini aman kalau mau standalone --}}
    <style>
        :root{
            --border:#e5e7eb;
            --text:#111827;
            --muted:#6b7280;
        }
        body{
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: var(--text);
            margin: 24px;
            background: #f8fafc;
        }
        .toolbar{
            display:flex;
            gap:8px;
            margin-bottom:16px;
        }
        .btn{
            display:inline-block;
            padding:8px 12px;
            border-radius:8px;
            border:1px solid var(--border);
            background:#fff;
            cursor:pointer;
            text-decoration:none;
            color:var(--text);
            font-size:14px;
        }
        .btn-primary{
            border-color:#2563eb;
            background:#2563eb;
            color:#fff;
        }
        .sheet{
            max-width: 900px;
            margin: 0 auto;
            background:#fff;
            border:1px solid var(--border);
            border-radius:14px;
            padding:22px;
            box-shadow: 0 10px 25px rgba(0,0,0,.06);
        }
        .top{
            display:flex;
            justify-content:space-between;
            gap:20px;
            border-bottom:1px solid var(--border);
            padding-bottom:14px;
            margin-bottom:14px;
        }
        .brand h1{
            font-size:22px;
            margin:0 0 4px;
        }
        .brand .sub{
            color:var(--muted);
            font-size:13px;
        }
        .meta{
            text-align:right;
            font-size:14px;
        }
        .meta b{ display:block; font-size:16px; }
        .grid{
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap:12px;
            margin: 14px 0 18px;
        }
        .box{
            border:1px solid var(--border);
            border-radius:12px;
            padding:12px;
        }
        .box .label{
            color:var(--muted);
            font-size:12px;
            margin-bottom:6px;
        }
        .box .value{
            font-size:14px;
            line-height:1.45;
        }
        .badge{
            display:inline-block;
            padding:4px 10px;
            border-radius:999px;
            font-size:12px;
            border:1px solid var(--border);
            background:#f3f4f6;
        }
        table{
            width:100%;
            border-collapse:collapse;
            border:1px solid var(--border);
            border-radius:12px;
            overflow:hidden;
        }
        thead th{
            text-align:left;
            font-size:13px;
            color:var(--muted);
            background:#f9fafb;
            border-bottom:1px solid var(--border);
            padding:12px;
        }
        tbody td{
            padding:12px;
            border-bottom:1px solid var(--border);
            font-size:14px;
        }
        tbody tr:last-child td{ border-bottom:none; }
        .right{ text-align:right; }
        .total-row td{
            font-weight:700;
            background:#f9fafb;
        }
        .footer{
            margin-top:14px;
            color:var(--muted);
            font-size:12px;
            text-align:center;
        }

        /* PRINT MODE */
        @media print{
            body{ background:#fff; margin:0; }
            .toolbar{ display:none; }
            .sheet{ box-shadow:none; border:none; border-radius:0; padding:0; max-width:none; }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <a class="btn" href="{{ route('admin.orders.index') }}">← Kembali ke Orders</a>
    </div>

    <div class="sheet">
        <div class="top">
            <div class="brand">
                <h1>Invoice</h1>
                <div class="sub">Gigifany Bakehouse</div>
            </div>
            <div class="meta">
                <b>#{{ $order->id }}</b>
                <div>{{ $order->created_at->format('d M Y H:i') }}</div>
                <div class="badge">{{ strtoupper($order->status) }}</div>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <div class="label">Customer</div>
                <div class="value">
                    <b>{{ $order->full_name }}</b><br>
                    Telp: {{ $order->phone }}<br>
                    Alamat: {{ $order->address }}
                </div>
            </div>

            <div class="box">
                <div class="label">Metode</div>
                <div class="value">
                    Shipping: <b>{{ $order->shipping_method }}</b><br>
                    Payment: <b>{{ $order->payment_method }}</b>
                </div>
            </div>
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
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="right">{{ $item->qty }}</td>
                        <td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="3" class="right">TOTAL</td>
                    <td class="right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            Dicetak dari Admin Panel • {{ now()->format('d M Y H:i') }}
        </div>
    </div>

</body>
</html>