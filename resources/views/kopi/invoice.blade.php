<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pesanan #{{ $order->id }} | Espresso Haven</title>
    <link href="https://googleapis.com" rel="stylesheet">
    
    <!-- ⚠️ PENTING: Memanggil Pustaka Javascript Snap Midtrans Resmi -->
    <script src="https://midtrans.com" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    
    <style>
        :root { 
            --bg-color: #0b090a; 
            --card-bg: #161a1d; 
            --accent-color: #b7094c; 
            --text-color: #f5f3f4; 
            --text-muted: #b1a7a6; 
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .invoice-box { width: 100%; max-width: 500px; background: var(--card-bg); padding: 35px; border-radius: 20px; border: 1px solid #222; box-shadow: 0 15px 30px rgba(0,0,0,0.5); text-align: center; }
        .success-icon { font-size: 3rem; color: #40916c; margin-bottom: 15px; }
        h2 { margin-bottom: 5px; color: #fff; }
        .order-id { color: var(--accent-color); font-weight: bold; margin-bottom: 25px; display: block; font-size: 0.95rem; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem; border-bottom: 1px dashed #222; padding-bottom: 8px; text-align: left; }
        .label { color: var(--text-muted); }
        .value { color: #fff; font-weight: 500; }
        .total-box { display: flex; justify-content: space-between; font-weight: bold; font-size: 1.3rem; margin: 25px 0; padding: 15px 0; border-top: 2px solid #333; border-bottom: 2px solid #333; }
        
        .btn-pay { 
            display: block; 
            width: 100%; 
            background: var(--accent-color); 
            color: white; 
            padding: 14px; 
            border-radius: 30px; 
            font-weight: bold; 
            font-size: 1rem; 
            border: none; 
            cursor: pointer; 
            text-decoration: none; 
            box-shadow: 0 4px 15px rgba(183, 9, 76, 0.4); 
            transition: 0.3s; 
        }
        .btn-pay:hover { background: #a01a58; transform: translateY(-2px); }
        .btn-back { display: block; margin-top: 15px; color: var(--text-muted); text-decoration: none; font-size: 0.9rem; }
        .btn-back:hover { color: #fff; }
    </style>
</head>
<body>

    <div class="invoice-box">
        <div class="success-icon">🎉</div>
        <h2>Pesanan Berhasil Dibuat!</h2>
        <span class="order-id">ID NOTA: #BREW-{{ $order->id }}</span>

        <div class="detail-row">
            <span class="label">Nama Pelanggan:</span>
            <span class="value">{{ $order->nama_pelanggan }}</span>
        </div>
        <div class="detail-row">
            <span class="label">Nomor Meja:</span>
            <span class="value">{{ $order->meja }}</span>
        </div>
        <div class="detail-row">
            <span class="label">Metode Pembayaran:</span>
            <span class="value">{{ $order->metode_pembayaran }}</span>
        </div>
        <div class="detail-row">
            <span class="label">Status Nota:</span>
            <span class="value" style="color: #d4a373;">{{ $order->status }}</span>
        </div>

        <div class="total-box">
            <span>Total Tagihan:</span>
            <span style="color: var(--accent-color);">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </div>

        <!-- FIX: Tombol utama pembayaran digital tanpa inline event handler bawaan -->
        <button id="pay-button" class="btn-pay">💳 BAYAR SEKARANG via QRIS / VA</button>
        
        <a href="/kopi" class="btn-back">◀ Kembali ke Halaman Menu</a>
    </div>

    <!-- Script Pemicu Gateway Midtrans Snap -->
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function () {
            var payButton = document.getElementById('pay-button');
            
            // Mengambil snap token yang tersimpan aman di database melalui variabel blade
            var snapToken = '{{ $order->snap_token }}';

            // Validasi darurat jika token kosong/tidak terbuat oleh server Midtrans
            if (!snapToken) {
                console.error("Token Midtrans tidak terdeteksi! Periksa server key .env Anda.");
                payButton.innerText = "⚠️ Token Pembayaran Gagal Dimuat";
                payButton.style.backgroundColor = "#5c1d1d";
                payButton.disabled = true;
                return;
            }

            payButton.addEventListener('click', function () {
                // Eksekusi popup modal pembayaran di atas layar secara instan
                window.snap.pay(snapToken, {
                    onSuccess: function(result){
                        alert("Pembayaran Berhasil Dikonfirmasi! Terima kasih.");
                        window.location.href = '/kopi';
                    },
                    onPending: function(result){
                        alert("Menunggu Anda menyelesaikan transfer bank / scan QRIS.");
                    },
                    onError: function(result){
                        alert("Transaksi gagal diproses oleh sistem perbankan.");
                    }
                });
            });
        });
    </script>
</body>
</html>
