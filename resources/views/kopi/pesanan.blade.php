<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan Masuk | Kasir Espresso Haven</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0b090a;
            --card-bg: #161a1d;
            --accent-color: #b7094c;
            --text-color: #f5f3f4;
            --text-muted: #b1a7a6;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); padding: 40px 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        h1 { margin-bottom: 10px; color: #fff; }
        .btn-back { display: inline-block; color: var(--accent-color); text-decoration: none; margin-bottom: 30px; font-weight: 500; }
        
        /* Gaya Tabel HTML5 */
        table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 12px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.3); border: 1px solid #222; }
        th, td { padding: 15px 20px; text-align: left; }
        th { background-color: #1c1f22; color: var(--accent-color); font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        tr { border-bottom: 1px solid #222; }
        tr:last-child { border: none; }
        .status-badge { background: rgba(183, 9, 76, 0.1); color: var(--accent-color); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .item-list { list-style: none; font-size: 0.9rem; color: var(--text-muted); }
    </style>
</head>
<body>

    <div class="container">
        <h1>📋 Pesanan Masuk (Dapur & Kasir)</h1>
        <a href="/kopi" class="btn-back">◀ Kembali ke Halaman Utama Belanja</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan / Meja</th>
                    <th>Item yang Dipesan</th>
                    <th>Total Bayar</th>
                    <th>Metode Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>
                            <span style="color:#fff; font-weight:500;">{{ $order->nama_pelanggan }}</span>
                            <small style="display:block; color:var(--text-muted);">{{ $order->meja }}</small>
                        </td>
                        <td>
                            <ul class="item-list">
                                @php
                                    // Mengubah kembali data string JSON menjadi array PHP
                                    $items = json_decode($order->detail_pesanan, true) ?? [];
                                @endphp
                                @foreach($items as $item)
                                    <li>• {{ $item['name'] }} <strong>(x{{ $item['quantity'] }})</strong></li>
                                @endforeach
                            </ul>
                        </td>
                        <td><span style="color: #fff; font-weight: 600;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></td>
                        <td>{{ $order->metode_pembayaran }}</td>
                        <td><span class="status-badge">{{ $order->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px;">Belum ada transaksi checkout hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
