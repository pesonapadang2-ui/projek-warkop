<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesaikan Pembayaran | Espresso Haven</title>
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
        .wrapper { max-width: 900px; margin: 0 auto; display: flex; gap: 30px; flex-wrap: wrap; }
        .box { background: var(--card-bg); padding: 30px; border-radius: 15px; border: 1px solid #222; box-shadow: 0 10px 20px rgba(0,0,0,0.3); }
        .form-section { flex: 1.2; min-width: 320px; }
        .summary-section { flex: 0.8; min-width: 300px; align-self: flex-start; }
        h2, h3 { color: var(--text-color); margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; }
        input[type="text"] { width: 100%; padding: 12px; background: #0b090a; border: 1px solid #333; border-radius: 8px; color: white; font-size: 1rem; }
        input:focus { outline: none; border-color: var(--accent-color); }
        
        /* Opsi Pembayaran Grid */
        .payment-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 10px; }
        .payment-option { position: relative; border: 2px solid #333; border-radius: 10px; padding: 15px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; background: #0b090a; transition: 0.3s; }
        .payment-option img { height: 30px; object-fit: contain; margin-bottom: 10px; filter: brightness(0) invert(1); } /* Filter agar kontras di dark mode */
        .payment-option input { position: absolute; top: 10px; right: 10px; accent-color: var(--accent-color); }
        .payment-option:hover { border-color: var(--accent-color); }
        
        /* Efek terpilh lewat Javascript CSS class */
        .payment-option.selected { border-color: var(--accent-color); background: rgba(183, 9, 76, 0.05); }
        
        .btn { display: block; width: 100%; background: var(--accent-color); color: white; border: none; padding: 14px; border-radius: 30px; font-weight: bold; cursor: pointer; text-align: center; text-decoration: none; font-size: 1.05rem; box-shadow: 0 4px 15px rgba(183, 9, 76, 0.4); margin-top: 20px; }
        .btn:hover { background: #a01a58; }
    </style>
</head>
<body>

    <div class="wrapper">
        <!-- Kolom Kiri: Form Informasi & Pilihan Bank -->
        <div class="box form-section">
            <h2>Konfirmasi Pembayaran</h2>
            <form action="/kopi/place-order" method="POST">
                @csrf
                <input type="hidden" name="total_harga" value="{{ $total }}">
                <input type="hidden" name="detail_pesanan" value="{{ json_encode($cartData) }}">

                <div class="form-group">
                    <label>Nama Pemesan / Pelanggan</label>
                    <input type="text" name="nama_pelanggan" placeholder="Ketik nama Anda..." required>
                </div>

                <div class="form-group">
                    <label>Nomor Meja</label>
                    <input type="text" name="meja" placeholder="Contoh: Meja 04 / Takeaway" required>
                </div>

                <div class="form-group">
                    <label>Pilih Metode Pembayaran Virtual Account / QRIS</label>
                    <div class="payment-grid">
                        
                        <!-- Pilihan Bank BCA -->
                        <div class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="Transfer Bank BCA" required>
                            <img src="https://wikimedia.org" alt="BCA">
                            <span style="font-size: 0.85rem; font-weight: 500;">BCA Virtual Account</span>
                        </div>

                        <!-- Pilihan Bank Mandiri -->
                        <div class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="Transfer Bank Mandiri">
                            <img src="https://wikimedia.org" alt="Mandiri">
                            <span style="font-size: 0.85rem; font-weight: 500;">Mandiri Livin</span>
                        </div>

                        <!-- Pilihan Bank BRI -->
                        <div class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="Transfer Bank BRI">
                            <img src="https://wikimedia.org" alt="BRI">
                            <span style="font-size: 0.85rem; font-weight: 500;">BRIVA</span>
                        </div>

                        <!-- Pilihan QRIS -->
                        <div class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="QRIS Cashless">
                            <img src="https://wikimedia.org" alt="QRIS" style="filter:none;"> <!-- QRIS berwarna asli -->
                            <span style="font-size: 0.85rem; font-weight: 500;">QRIS Elektrik</span>
                        </div>

                    </div>
                </div>

                <button type="submit" class="btn">Konfirmasi & Bayar Sekarang</button>
                <a href="/kopi" style="display: block; text-align: center; color: var(--text-muted); margin-top: 15px; font-size: 0.9rem; text-decoration: none;">◀ Kembali ke Menu</a>
            </form>
        </div>

        <!-- Kolom Kanan: Ringkasan Belanja -->
        <div class="box summary-section">
            <h3>Rincian Item</h3>
            <div style="margin-bottom: 20px;">
                @foreach($cartData as $item)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.95rem;">
                        <div>
                            <span>{{ $item['name'] }}</span>
                            <small style="display: block; color: var(--text-muted);">{{ $item['quantity'] }}x</small>
                        </div>
                        <span style="font-weight: 500;">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.2rem; border-top: 1px solid #333; padding-top: 15px;">
                <span>Total Bayar:</span>
                <span style="color: var(--accent-color);">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <script>
        // Fungsi JS untuk memberikan style visual box metode pembayaran yang diklik
        function selectPayment(element) {
            document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
            element.classList.add('selected');
            element.querySelector('input[type="radio"]').checked = true;
        }
    </script>
</body>
</html>
