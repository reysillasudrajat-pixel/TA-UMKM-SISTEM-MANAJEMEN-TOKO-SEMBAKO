<x-app-layout>

<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<style>
nav, header { display:none !important; }

body {
    margin:0;
    background: linear-gradient(135deg,#FFA6C1,#FF87AB);
    font-family:sans-serif;
}

.navbar {
    background: linear-gradient(90deg, #FF5D8F, #FF87AB);
}

.sidebar {
    background: linear-gradient(180deg, #FF87AB, #FFA6C1);
}

.menu {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 12px;
    color: white;
    text-decoration: none;
    transition: all 0.25s ease;
    background: rgba(255,255,255,0.15);
    position: relative;
}

.menu.active {
    background: linear-gradient(135deg, #FF5D8F, #FF87AB);
    box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    transform: scale(1.04);
}

.menu.active::before {
    content: "";
    position: absolute;
    left: -8px;
    width: 5px;
    height: 65%;
    background: white;
    border-radius: 10px;
}

.menu:hover {
    background: rgba(255,255,255,0.25);
}

.content {
    display:flex;
    gap:20px;
}

/* SEARCH - samakan dengan produk.blade.php */
.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.search-wrapper i {
    position: absolute;
    left: 14px;
    color: #FF87AB;
    font-size: 16px;
    pointer-events: none;
}

.search-box {
    width: 100%;
    height: 46px;
    padding-left: 42px;
    padding-right: 16px;
    border: 2px solid #FF87AB;
    border-radius: 8px;
    background: white;
    color: #333;
    font-size: 15px;
    outline: none;
    box-sizing: border-box;
    margin-bottom: 0;
}

.search-box::placeholder { color: #aaa; }
.search-box:focus { border-color: #FF5D8F; box-shadow: 0 0 0 3px rgba(255,93,143,0.2); }

.grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
    gap:15px;
}

/* PRODUCT CARD - dipercantik */
.product-card {
    background: white;
    padding: 15px;
    border-radius: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(255,93,143,0.1);
    border: 2px solid transparent;
}

.product-card:hover {
    border-color: #FF5D8F;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(255,93,143,0.25);
}

.img-box {
    height: 110px;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 10px;
    background: linear-gradient(135deg, #FFF0F5, #FFE4EE);
    display: flex;
    align-items: center;
    justify-content: center;
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-name {
    font-weight: 700;
    color: #333 !important;
    font-size: 14px;
    margin-bottom: 4px;
}

.product-price {
    color: #FF5D8F !important;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 4px;
}

.product-stok {
    color: #999 !important;
    font-size: 12px;
}

.stok-badge {
    display: inline-block;
    background: linear-gradient(135deg, #FF87AB, #FFAAC5);
    color: white !important;
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 20px;
    margin-top: 4px;
}

.stok-habis {
    background: #FF3333 !important;
}

.btn-pay {
    width:100%;
    background: linear-gradient(135deg, #FF5D8F, #FF87AB);
    color:white;
    border:none;
    padding:12px;
    border-radius:10px;
    margin-top:10px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.2s;
}

.btn-pay:hover { opacity: 0.85; }

/* CART SCROLL */
.cart {
    display:flex;
    flex-direction:column;
    height: calc(100vh - 120px);
}

#cartList {
    flex:1;
    overflow-y:auto;
    margin-top:10px;
}

/* BUTTON QTY */
.qty-btn {
    background: linear-gradient(135deg,#FF5D8F,#FF87AB);
    border:none;
    color:white;
    padding:4px 8px;
    border-radius:6px;
    cursor:pointer;
    font-size:12px;
}

.qty-btn:hover { opacity:0.8; }

/* BUTTON HAPUS */
.delete-btn {
    background:#fff0f0;
    border:none;
    color:#e53e3e;
    padding:5px 8px;
    border-radius:6px;
    cursor:pointer;
}

.delete-btn:hover {
    background:#e53e3e;
    color:white;
}

/* SCROLLBAR */
.produk-wrapper::-webkit-scrollbar,
#cartList::-webkit-scrollbar {
    width:6px;
}

.produk-wrapper::-webkit-scrollbar-thumb,
#cartList::-webkit-scrollbar-thumb {
    background:#FF5D8F;
    border-radius:10px;
}

.produk-wrapper {
    height: calc(100vh - 170px);
    overflow-y: auto;
    padding-right: 5px;
}
</style>

<div class="min-h-screen flex flex-col text-white">

<!-- NAVBAR -->
<div class="navbar flex justify-between items-center px-6 py-4">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
            style="background:#FF5D8F; padding:8px 12px; border-radius:8px;">
            ☰
        </button>
        <h1 class="text-xl font-bold">Mine Store</h1>
    </div>
    <div>{{ auth()->user()->username }}</div>
</div>

<div class="flex flex-1">

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar overflow-hidden transition-all duration-300" style="width:230px;">
        <div id="sidebarContent" style="padding:20px;">

            <a href="/dashboard" class="menu {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Dashboard
            </a>

            <a href="{{ route('transaksi') }}"
               class="menu {{ request()->routeIs('transaksi') ? 'active' : '' }}">
                <i class="bi bi-cart"></i> Transaksi
            </a>

            @if(auth()->user()->role == 'admin')
                <a href="/produk" class="menu {{ request()->is('produk') ? 'active' : '' }}">
                    <i class="bi bi-box"></i> Produk
                </a>
                <a href="/user" class="menu {{ request()->is('user') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> User
                </a>
                <a href="/laporan" class="menu {{ request()->is('laporan') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i> Laporan
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu" style="width:100%;border:none;cursor:pointer;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="flex-1 p-6 content">

        <!-- PRODUK -->
        <div style="flex:3;">

            <!-- SEARCH - sama dengan produk.blade.php -->
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" id="search" class="search-box" placeholder="Cari produk berdasarkan nama, kategori...">
            </div>

            <div class="produk-wrapper">
                <div class="grid">
                    @foreach($produk as $p)
                    <div class="product-card"
                        onclick="tambah({{ $p->id }}, '{{ addslashes($p->nama_produk) }}', {{ $p->harga }}, {{ $p->stok }})">

                        @if($p->foto)
                        <div class="img-box">
                            <img src="{{ asset('storage/'.$p->foto) }}">
                        </div>
                        @else
                        <div class="img-box">
                            <i class="bi bi-box-seam" style="font-size:40px; color:#FFAAC5;"></i>
                        </div>
                        @endif

                        <div class="product-name">{{ $p->nama_produk }}</div>
                        <div class="product-price">Rp {{ number_format($p->harga) }}</div>
                        <div>
                            @if($p->stok <= 0)
                                <span class="stok-badge stok-habis">Stok Habis</span>
                            @elseif($p->stok <= 10)
                                <span class="stok-badge">Stok: {{ $p->stok }} ⚠️</span>
                            @else
                                <span class="product-stok">Stok: {{ $p->stok }}</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- CART -->
        <div class="cart">
            <b style="color:black">🧺 Keranjang (<span id="count">0</span>)</b>
            <div id="cartList" style="margin-top:10px;"></div>

            <div style="margin-top:10px; color:black;">
                <div>Subtotal <span id="subtotal">Rp 0</span></div>
                <div>PPN 10% <span id="ppn">Rp 0</span></div>
                <h3>TOTAL <span id="total">Rp 0</span></h3>

                <input type="number" id="bayar" placeholder="Masukkan uang..."
                    style="width:100%; padding:10px; margin-top:10px; border-radius:8px; border:1px solid #eee; box-sizing:border-box;">

                <div style="margin-top:10px;">
                    Kembalian: <b id="kembalian">Rp 0</b>
                </div>

                <button class="btn-pay" onclick="bayarSekarang()">Bayar</button>
            </div>
        </div>

    </div>
</div>

<!-- FORM HIDDEN -->
<form id="formBayar" method="POST" action="{{ route('transaksi.store') }}" style="display:none;">
    @csrf
    <input type="hidden" id="inputTotal" name="total">
    <input type="hidden" id="inputBayar" name="bayar">
    <input type="hidden" id="inputItems" name="items">
</form>

<script>
let cart = [];

function tambah(id, nama, harga, stok) {
    let item = cart.find(i => i.id === id);
    if (item) {
        if (item.qty >= stok) {
            alert("Stok " + nama + " tidak mencukupi! Stok tersedia: " + stok);
            return;
        }
        item.qty++;
    } else {
        if (stok <= 0) {
            alert("Stok " + nama + " habis!");
            return;
        }
        cart.push({id, nama, harga, stok, qty: 1});
    }
    render();
}

function kurang(i) {
    cart[i].qty--;
    if (cart[i].qty <= 0) cart.splice(i, 1);
    render();
}

function hapus(i) {
    cart.splice(i, 1);
    render();
}

function render() {
    let html = "";
    let subtotal = 0;

    cart.forEach((item, i) => {
        let sub = item.harga * item.qty;
        subtotal += sub;

        html += `
<div style="display:flex;justify-content:space-between;align-items:center;color:black;margin-bottom:10px;background:#fff0f5;padding:10px;border-radius:10px;">
    <div>
        <b>${item.nama}</b><br>
        <small style="color:#999">Stok: ${item.stok}</small>
        <div style="margin-top:5px; display:flex; align-items:center; gap:5px;">
            <button class="qty-btn" onclick="kurang(${i})">
                <i class="bi bi-dash"></i>
            </button>
            <span>${item.qty}</span>
            <button class="qty-btn" onclick="tambah(${item.id}, '${item.nama}', ${item.harga}, ${item.stok})">
                <i class="bi bi-plus"></i>
            </button>
        </div>
    </div>
    <div style="text-align:right;">
        Rp ${sub.toLocaleString()}<br>
        <button class="delete-btn" onclick="hapus(${i})">
            <i class="bi bi-trash"></i>
        </button>
    </div>
</div>`;
    });

    let ppn = subtotal * 0.1;
    let total = subtotal + ppn;

    document.getElementById("cartList").innerHTML = html;
    document.getElementById("count").innerText = cart.length;
    document.getElementById("subtotal").innerText = "Rp " + subtotal.toLocaleString();
    document.getElementById("ppn").innerText = "Rp " + ppn.toLocaleString();
    document.getElementById("total").innerText = "Rp " + total.toLocaleString();

    let bayar = document.getElementById("bayar").value || 0;
    let kembali = bayar - total;
    document.getElementById("kembalian").innerText = "Rp " + (kembali > 0 ? kembali.toLocaleString() : 0);
}

document.getElementById("bayar").addEventListener("keyup", render);

function bayarSekarang() {
    let total = parseInt(document.getElementById("total").innerText.replace(/[^0-9]/g, ''));
    let bayar = parseInt(document.getElementById("bayar").value);

    if (cart.length === 0) {
        alert("Keranjang masih kosong!");
        return;
    }

    if (!bayar || bayar < total) {
        alert("Uang tidak cukup!");
        return;
    }

    document.getElementById("inputTotal").value = total;
    document.getElementById("inputBayar").value = bayar;
    document.getElementById("inputItems").value = JSON.stringify(cart);
    document.getElementById("formBayar").submit();
}

let search = document.getElementById("search");
if (search) {
    search.addEventListener("keyup", function () {
        let v = this.value.toLowerCase();
        document.querySelectorAll(".product-card").forEach(e => {
            let nama = e.innerText.toLowerCase();
            e.style.display = nama.includes(v) ? "block" : "none";
        });
    });
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('sidebarContent');

    if (sidebar.style.width === "0px") {
        sidebar.style.width = "230px";
        content.style.display = "block";
    } else {
        sidebar.style.width = "0px";
        content.style.display = "none";
    }
}
</script>

</x-app-layout>