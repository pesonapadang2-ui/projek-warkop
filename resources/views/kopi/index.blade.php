<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Perfect Brew | Kedai Kopi Modern</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div id="drawerOverlay" class="drawer-overlay" onclick="toggleCartDrawer()"></div>

    <!-- GANTI TOMBOL LAMA ANDA DENGAN STRUKTUR BERLOGO SVG INI: -->
<button class="floating-cart-btn" onclick="toggleCartDrawer()">
    <!-- Logo Keranjang Belanja SVG Premium -->
    <svg xmlns="http://w3.org" viewBox="0 0 24 24" fill="currentColor" style="width: 28px; height: 28px;">
        <path d="M2.25 2.25a.75.75 0 0 0 0 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 0 0-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 0 0 0-1.5H5.378A2.25 2.25 0 0 1 7.5 15h11.218a.75.75 0 0 0 .674-.421 60.37 60.37 0 0 0 2.96-7.228.75.75 0 0 0-.525-.965A60.864 60.864 0 0 0 5.68 4.509l-.232-.867A1.875 1.875 0 0 0 3.636 2.25H2.25ZM3.75 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM16.5 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z" />
    </svg>
    <div id="cartBadgeCount" class="cart-badge">0</div>
</button>


    <div class="container">
        <header>
            <h1>The <span>Perfect</span> Brew</h1>
            <p>Menyajikan kehangatan rasa kopi otentik pilihan langsung ke cangkir Anda.</p>
        </header>

        <div class="nav-actions">
            <input type="text" id="searchMenu" class="search-box" placeholder="Cari menu kopi...">
            <div class="category-bar">
                <button class="category-btn active" onclick="filterCategory('all', this)">✨ Semua</button>
                <button class="category-btn" onclick="filterCategory('espresso', this)">☕ Espresso</button>
                <button class="category-btn" onclick="filterCategory('latte', this)">🥛 Latte</button>
                <button class="category-btn" onclick="filterCategory('lokal', this)">🇮🇩 Lokal</button>
            </div>
        </div>

        @if(session('sukses')) <div class="notif">{{ session('sukses') }}</div> @endif
        @if(session('error')) <div class="notif" style="background:#5c1d1d; border-left-color:#b7094c; color:#fff;">{{ session('error') }}</div> @endif

        <main class="menu-grid">
            @foreach($menus as $menu)
                @php
                    $namaLower = strtolower($menu->nama_menu);
                    $kategori = 'espresso';
                    if (str_contains($namaLower, 'latte') || str_contains($namaLower, 'macchiato')) { $kategori = 'latte'; }
                    elseif (str_contains($namaLower, 'aren') || str_contains($namaLower, 'lokal')) { $kategori = 'lokal'; }
                @endphp
                <article class="menu-card" data-category="{{ $kategori }}">
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <h3 style="font-size:1.05rem; font-weight:600;">{{ $menu->nama_menu }}</h3>
                            <span class="price">Rp{{ number_format($menu->harga, 0, ',', '.') }}</span>
                        </div>
                        <p style="color:var(--muted); font-size:0.85rem; margin-bottom:15px;">{{ $menu->deskripsi }}</p>
                    </div>
                    <button class="btn" onclick="addToCart('{{ $menu->nama_menu }}', {{ $menu->harga }})">🛒 Beli</button>
                </article>
            @endforeach
        </main>
    </div>

    <div id="cartDrawer" class="cart-drawer">
        <div class="drawer-header">
            <h3><i class="fa-solid fa-shopping-cart" style="color:var(--primary);"></i> Menu Pilihan</h3>
            <button onclick="toggleCartDrawer()" class="close-drawer-btn">✕</button>
        </div>

        <div id="cartItems" class="drawer-items">
            <p style="color:var(--muted); text-align:center; margin-top:30px;">Keranjang kosong.</p>
        </div>

        <div style="margin-bottom:15px; background: #0b090a; padding: 12px; border-radius: 8px; border: 1px solid #222;">
            <label style="font-size:0.75rem; font-weight:600; display:block; margin-bottom:6px;">Punya Kode Voucher?</label>
            <div style="display:flex; gap:8px;">
                <input type="text" id="promoCodeInput" placeholder="Contoh: NGOPIHEMAT" class="form-input" style="text-transform:uppercase; margin:0; flex:1;">
                <button type="button" onclick="applyPromoCode()" class="btn" style="margin:0; padding:0 15px; width:auto; font-size:0.8rem; border-radius:6px; box-shadow:none;">Pakai</button>
            </div>
            <small id="promoMessage" style="display:block; margin-top:5px; font-size:0.75rem; font-weight:500;"></small>
        </div>

        <div id="promoDetailsArea" style="display:none; background:#0b090a; padding:10px; border-radius:8px; border:1px dashed #333; margin-bottom:15px; font-size:0.8rem;">
            <div style="display:flex; justify-content:space-between; color:var(--muted); margin-bottom: 4px;"><span>Total Normal:</span><span id="normalTotalText">Rp0</span></div>
            <div style="display:flex; justify-content:space-between; color:#40916c;"><span>Kupon Diskon 30%:</span><span id="discountAmountText">-Rp0</span></div>
        </div>

        <div style="display:flex; justify-content:space-between; font-weight:bold; font-size: 1.15rem; border-top:1px solid #333; padding-top:12px; margin-bottom:20px;">
            <span>Total Akhir:</span><span id="cartTotal" style="color:var(--primary);">Rp0</span>
        </div>

        <form action="/kopi/place-order" method="POST" onsubmit="return validateForm()">
            @csrf
            <input type="hidden" name="total_harga" id="totalHargaInput" value="0">
            <input type="hidden" name="detail_pesanan" id="detailPesananInput" value="">
            
            <input type="text" name="nama_pelanggan" placeholder="Nama lengkap Anda..." required class="form-input">
            <input type="text" name="meja" placeholder="Nomor Meja (Contoh: Meja 04)" required class="form-input">
            
            <label style="font-size:0.75rem; font-weight:600; display:block; margin-bottom:6px;">Metode Pembayaran</label>
            <div class="payment-grid">
                <div class="payment-opt" onclick="selectPaymentMethod(this, 'BCA Virtual Account')"><img src="https://wikimedia.org" alt="BCA" style="filter:brightness(0) invert(1);"><span>BCA VA</span></div>
                <div class="payment-opt" onclick="selectPaymentMethod(this, 'Mandiri Livin')"><img src="https://wikimedia.org" alt="Mandiri" style="filter:brightness(0) invert(1);"><span>Mandiri</span></div>
                <div class="payment-opt" onclick="selectPaymentMethod(this, 'BRIVA')"><img src="https://wikimedia.org" alt="BRI" style="filter:brightness(0) invert(1);"><span>BRI</span></div>
                <div class="payment-opt" onclick="selectPaymentMethod(this, 'QRIS')"><img src="https://wikimedia.org" alt="QRIS"><span>QRIS</span></div>
            </div>
            <input type="hidden" name="metode_pembayaran" id="selectedPaymentInput" required>
            
            <button type="submit" class="btn" style="border-radius:10px; padding: 14px; font-size: 1rem;">Konfirmasi & Bayar Sekarang ➔</button>
        </form>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
