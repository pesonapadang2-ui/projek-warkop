let cart = [];
let isPromoActive = false;

function toggleCartDrawer() {
    document.getElementById('cartDrawer').classList.toggle('open');
    document.getElementById('drawerOverlay').classList.toggle('open');
}

function addToCart(name, price) {
    let item = cart.find(i => i.name === name);
    if (item) {
        item.quantity += 1;
    } else {
        cart.push({ name: name, price: parseInt(price, 10), quantity: 1 });
    }
    
    updateCartUI();

    // ---- BARU: Efek Animasi Getar Loncat Pada Tombol Keranjang ----
    const cartBtn = document.querySelector('.floating-cart-btn');
    if (cartBtn) {
        cartBtn.classList.add('animate-bounce-cart');
        // Hapus kelas animasi setelah 400 milidetik agar bisa dipicu kembali nanti
        setTimeout(() => {
            cartBtn.classList.remove('animate-bounce-cart');
        }, 400);
    }
    
    // Otomatis buka panel drawer keranjang
    document.getElementById('cartDrawer').classList.add('open');
    document.getElementById('drawerOverlay').classList.add('open');
}


function removeFromCart(name) {
    cart = cart.filter(item => item.name !== name);
    updateCartUI();
}

function applyPromoCode() {
    const input = document.getElementById('promoCodeInput');
    const msg = document.getElementById('promoMessage');
    if (!input || !msg) return;
    if (cart.length === 0) return alert("Keranjang masih kosong!");

    if (input.value.trim().toUpperCase() === "NGOPIHEMAT") {
        isPromoActive = true;
        msg.style.color = "#40916c";
        msg.textContent = "🎉 Kupon aktif! Diskon 30% untuk 1 cup item pertama.";
        input.disabled = true;
    } else {
        isPromoActive = false;
        msg.style.color = "#b7094c";
        msg.textContent = "❌ Kupon tidak valid.";
    }
    updateCartUI();
}

function updateCartUI() {
    const container = document.getElementById('cartItems');
    const totalText = document.getElementById('cartTotal');
    const badge = document.getElementById('cartBadgeCount');
    const valInput = document.getElementById('totalHargaInput');
    const jsonInput = document.getElementById('detailPesananInput');
    const areaPromo = document.getElementById('promoDetailsArea');
    
    if (!container || !totalText || !badge) return;
    badge.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);

    if (cart.length === 0) {
        container.innerHTML = '<p style="color:var(--muted); text-align:center; margin-top:20px;">Keranjang kosong.</p>';
        totalText.textContent = 'Rp0';
        if (valInput) valInput.value = 0;
        if (jsonInput) jsonInput.value = '';
        if (areaPromo) areaPromo.style.display = 'none';
        return;
    }

    let html = '', totalNormal = 0;
    cart.forEach(item => {
        const sub = item.price * item.quantity;
        totalNormal += sub;
        html += `
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; background:#0b090a; padding:10px; border-radius:8px; border:1px solid #222;">
                <div>
                    <strong style="font-size:0.85rem; color:#fff;">${item.name}</strong><br>
                    <small style="color:var(--muted);">${item.quantity}x @ Rp${item.price.toLocaleString('id-ID')}</small>
                </div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <strong style="font-size:0.85rem; color:#fff;">Rp${sub.toLocaleString('id-ID')}</strong>
                    <span onclick="removeFromCart('${item.name.replace(/'/g, "\\'")}')" style="color:var(--primary); cursor:pointer; font-weight:bold; font-size:1.1rem; padding:0 4px;">✕</span>
                </div>
            </div>`;
    });
    container.innerHTML = html;

    let diskon = 0, totalAkhir = totalNormal;
    if (isPromoActive && cart.length > 0) {
        diskon = Math.round(cart[0].price * 0.3); // Diskon murni 30% dari item pertama [0]
        totalAkhir = totalNormal - diskon;
        if (areaPromo) {
            areaPromo.style.display = 'block';
            document.getElementById('normalTotalText').textContent = 'Rp ' + totalNormal.toLocaleString('id-ID');
            document.getElementById('discountAmountText').textContent = '-Rp ' + diskon.toLocaleString('id-ID');
        }
    } else { if (areaPromo) areaPromo.style.display = 'none'; }

    totalText.textContent = 'Rp ' + totalAkhir.toLocaleString('id-ID');
    if (valInput) valInput.value = totalAkhir;
    if (jsonInput) jsonInput.value = JSON.stringify(cart);
}

function selectPaymentMethod(el, method) {
    document.querySelectorAll('.payment-opt').forEach(opt => opt.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('selectedPaymentInput').value = method;
}

function filterCategory(cat, btn) {
    document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.menu-card').forEach(c => {
        c.style.display = (cat === 'all' || c.getAttribute('data-category') === cat) ? 'flex' : 'none';
    });
}

function validateForm() {
    if (cart.length === 0) { alert("Keranjang kosong!"); return false; }
    if (!document.getElementById('selectedPaymentInput').value) { alert("Silakan pilih metode pembayaran!"); return false; }
    return true;
}

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchMenu");
    if (searchInput) {
        searchInput.addEventListener("keyup", function (e) {
            const kw = e.target.value.toLowerCase();
            document.querySelectorAll(".menu-card").forEach(c => {
                const title = c.querySelector("h3").textContent.toLowerCase();
                c.style.display = title.includes(kw) ? 'flex' : 'none';
            });
        });
    }
});
