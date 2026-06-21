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

.navbar { background: linear-gradient(90deg,#FF5D8F,#FF87AB); }
.sidebar { background: linear-gradient(180deg,#FF87AB,#FFA6C1); }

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

.menu:hover { background: rgba(255,255,255,0.25); }

/* CARD - sama seperti produk */
.card {
    background: white;
    padding: 20px 24px;
    border-radius: 16px;
    text-align: left;
    box-shadow: 0 2px 12px rgba(255,93,143,0.08);
    display: flex;
    align-items: center;
    gap: 18px;
}

.card b {
    font-size: 28px;
    font-weight: 800;
    color: #FF5D8F !important;
    display: block;
    line-height: 1;
}

.card .card-label {
    font-size: 13px;
    font-weight: 600;
    color: #888 !important;
    margin-bottom: 6px;
    display: block;
}

.card .card-icon {
    font-size: 26px;
    color: #FF5D8F !important;
    background: #FFF0F5;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* FILTER */
.input-pink {
    background: white;
    border: 2px solid #FF87AB;
    color: #333;
    padding: 9px 14px;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

.input-pink:focus { border-color: #FF5D8F; }

/* TABEL - sama seperti produk */
.table-pink {
    background: white;
    border-radius: 16px;
    padding: 20px;
    height: calc(100vh - 320px);
    overflow-y: auto;
    box-shadow: 0 2px 12px rgba(255,93,143,0.08);
}

.table-pink::-webkit-scrollbar { width: 6px; }
.table-pink::-webkit-scrollbar-thumb {
    background: #FF5D8F;
    border-radius: 10px;
}

.table-pink table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.table-pink th {
    color: #FF5D8F !important;
    font-weight: 600;
    font-size: 13px;
    padding: 12px 16px;
    border-bottom: 2px solid #FFD6E7;
    text-align: left;
}

.table-pink td {
    color: #444 !important;
    padding: 14px 16px;
    border-bottom: 1px solid #FFF0F5;
    font-size: 14px;
    vertical-align: middle;
    text-align: left;
}

.table-pink tr:hover td { background: #FFF8FA; }
.table-pink tr:last-child td { border-bottom: none; }

.table-header {
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 1px solid #FFD6E7;
}

.table-header h3 {
    color: #333 !important;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 2px 0;
}

.table-header p {
    color: #aaa !important;
    font-size: 13px;
    margin: 0;
}

/* NOTIFIKASI STOK */
#notif-container {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 380px;
}

.notif-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.25);
    animation: slideIn 0.4s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.notif-item::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: rgba(255,255,255,0.5);
    animation: timer 50s linear forwards;
}

.notif-menipis { background: linear-gradient(135deg, #FF8C00, #FFA500); }
.notif-habis   { background: linear-gradient(135deg, #CC0000, #FF3333); }

.notif-item span, .notif-item i { color: white !important; }

.notif-close {
    margin-left: auto;
    background: rgba(255,255,255,0.3);
    border: none;
    color: white;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    cursor: pointer;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);   opacity: 1; }
}

@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; max-height: 100px; }
    to   { transform: translateX(120%); opacity: 0; max-height: 0; }
}

@keyframes timer {
    from { width: 100%; }
    to   { width: 0%; }
}
</style>

<div class="min-h-screen flex flex-col">

<!-- NAVBAR -->
<div class="navbar flex justify-between items-center px-6 py-4">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
            style="background:#FF5D8F; padding:8px 12px; border-radius:8px; color:white; border:none; cursor:pointer;">
            ☰
        </button>
        <h1 class="text-xl font-bold" style="color:white;">Mine Store</h1>
    </div>
    <div style="color:white;">{{ auth()->user()->username }}</div>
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
    <div class="flex-1 p-6">

        <!-- FILTER -->
        <form method="GET" action="{{ route('dashboard') }}" class="mb-6">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="input-pink">
            <button type="submit"
                style="background:#FF5D8F;color:white;padding:9px 16px;border-radius:8px;border:none;cursor:pointer;font-weight:600;margin-left:8px;">
                Filter
            </button>
        </form>

        <!-- CARD -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:24px;">

            <div class="card">
                <div class="card-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <span class="card-label">Jumlah Transaksi</span>
                    <b>{{ $jumlah }}</b>
                </div>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-cash-coin"></i></div>
                <div>
                    <span class="card-label">Pendapatan</span>
                    <b>Rp {{ number_format($total) }}</b>
                </div>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div>
                    <span class="card-label">Keuntungan</span>
                    <b>Rp {{ number_format($totalKeuntungan) }}</b>
                </div>
            </div>

        </div>

        <!-- LAPORAN -->
        @if(auth()->user()->role == 'admin')
        <div class="table-pink">

            <div class="table-header">
                <h3>Laporan Penjualan Barang</h3>
                <p>{{ $tanggal ?? 'Semua Data' }}</p>
            </div>

            <table>
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jumlah Barang</th>
                <th>Jumlah Transaksi</th>
                <th>Keuntungan</th>
                <th>Pendapatan</th>
            </tr>
            </thead>
            <tbody>
            @foreach($laporan as $l)
            <tr>
                <td>{{ $l->produk->id ?? '-' }}</td>
                <td>{{ $l->produk->nama_produk ?? '-' }}</td>
                <td>{{ $l->jumlah_barang }}</td>
                <td>{{ $l->jumlah_transaksi }}</td>
                <td>Rp {{ number_format($l->keuntungan) }}</td>
                <td>Rp {{ number_format($l->pendapatan) }}</td>
            </tr>
            @endforeach
            </tbody>
            </table>

        </div>
        @endif

    </div>
</div>

<script>
function toggleSidebar(){
    let s = document.getElementById('sidebar');
    s.style.display = (s.style.display === 'none') ? 'block' : 'none';
}
</script>

<!-- CONTAINER NOTIFIKASI STOK -->
<div id="notif-container"></div>

<script>
const stokMenipis = @json($stokMenipis);
const stokHabis   = @json($stokHabis);

function buatNotif(pesan, tipe) {
    const container = document.getElementById('notif-container');
    const notif = document.createElement('div');
    notif.className = 'notif-item ' + (tipe === 'habis' ? 'notif-habis' : 'notif-menipis');

    const icon = tipe === 'habis' ? 'bi-x-circle-fill' : 'bi-exclamation-triangle-fill';

    notif.innerHTML = `
        <i class="bi ${icon}" style="font-size:18px;"></i>
        <span style="font-size:14px;font-weight:500;">${pesan}</span>
        <button class="notif-close" onclick="tutupNotif(this.parentElement)">✕</button>
    `;

    container.appendChild(notif);

    setTimeout(() => { tutupNotif(notif); }, 50000);
}

function tutupNotif(el) {
    if (!el) return;
    el.style.animation = 'slideOut 0.4s ease forwards';
    setTimeout(() => { if (el.parentElement) el.parentElement.removeChild(el); }, 400);
}

function tampilkanSemuaNotif() {
    let delay = 300;

    stokHabis.forEach(function(produk) {
        setTimeout(function() {
            buatNotif('Stok ' + produk.nama_produk + ' habis!', 'habis');
        }, delay);
        delay += 600;
    });

    stokMenipis.forEach(function(produk) {
        setTimeout(function() {
            buatNotif('Stok ' + produk.nama_produk + ' sisa ' + produk.stok, 'menipis');
        }, delay);
        delay += 600;
    });
}

window.addEventListener('DOMContentLoaded', function() {
    tampilkanSemuaNotif();
});
</script>

</x-app-layout>