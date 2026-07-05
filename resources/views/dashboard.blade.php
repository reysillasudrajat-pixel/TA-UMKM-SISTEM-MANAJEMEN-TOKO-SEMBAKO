<x-app-layout>

<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<style>
nav, header { display:none !important; }

html, body {
    margin:0;
    height:100%;
    background: linear-gradient(135deg,#FFA6C1,#FF87AB);
    font-family:sans-serif;
    overflow:hidden;
}

.navbar {
    background: linear-gradient(90deg,#FF5D8F,#FF87AB);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 72px;
    z-index: 1000;
}

.sidebar {
    background: linear-gradient(180deg,#FF87AB,#FFA6C1);
    position: fixed;
    top: 72px;
    left: 0;
    bottom: 0;
    width: 230px;
    z-index: 900;
    overflow: hidden;
    transition: width 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar.collapsed { width: 0; }

.main-content {
    position: fixed;
    top: 64px;
    left: 230px;
    right: 0;
    bottom: 0;
    overflow-y: auto;
    padding: 24px;
    transition: left 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.main-content.expanded { left: 0; }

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
    white-space: nowrap;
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

.table-pink {
    background: white;
    border-radius: 16px;
    padding: 20px;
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

.section-title {
    font-size: 16px;
    font-weight: 700;
    color: #FF5D8F;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-box {
    background: white;
    padding: 20px 24px;
    border-radius: 16px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(255,93,143,0.08);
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

<div>

<!-- NAVBAR -->
<div id="navbar" class="navbar flex justify-between items-center px-6">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
            style="background:#FF5D8F; padding:8px 12px; border-radius:8px; color:white; border:none; cursor:pointer;">
            ☰
        </button>
        <h1 class="text-xl font-bold" style="color:white;">Mine Store</h1>
    </div>
    <div style="color:white;">{{ auth()->user()->username }}</div>
</div>

<!-- NAVBAR -->
<div class="navbar-custom flex justify-between items-center px-6 py-4">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
            style="background:#FF5D8F;padding:8px 12px;border-radius:8px;color:white;border:none;cursor:pointer;">☰</button>
        <h1 style="color:white;font-size:20px;font-weight:700;margin:0;">Mine Store</h1>
    </div>
    <div style="color:white;font-size:14px;">{{ auth()->user()->username }}</div>
</div>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">
    <div id="sidebarContent" style="padding:20px; width:230px;">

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
<div id="mainContent" class="main-content">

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

    <!-- GRAFIK 3 KOLOM -->
    @if(auth()->user()->role == 'admin')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <span style="font-size:13px;color:white;font-weight:600;opacity:0.85;">
            <i class="bi bi-calendar3"></i> Rekap 30 Hari Terakhir
        </span>
        <a href="{{ route('laporan') }}" style="font-size:12px;color:white;font-weight:600;text-decoration:none;opacity:0.85;">
            Lihat Laporan Lengkap →
        </a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:24px;">

        <!-- Grafik Transaksi -->
        <div style="background:white;border-radius:16px;padding:20px 24px;box-shadow:0 2px 12px rgba(255,93,143,0.08);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;">
                <div>
                    <p style="font-size:12px;font-weight:700;color:#FF5D8F;margin:0 0 4px;">Grafik Transaksi</p>
                    <b style="font-size:22px;font-weight:800;color:#333;">{{ $jumlah }}</b>
                    <span style="font-size:11px;color:#aaa;display:block;margin-top:2px;">{{ $tanggal ?? date('d-m-Y') }}</span>
                </div>
                <div style="background:#FFF0F5;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-receipt" style="color:#FF5D8F;font-size:18px;"></i>
                </div>
            </div>
            <canvas id="grafikTransaksi" height="120"></canvas>
        </div>

        <!-- Grafik Pendapatan -->
        <div style="background:white;border-radius:16px;padding:20px 24px;box-shadow:0 2px 12px rgba(255,93,143,0.08);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;">
                <div>
                    <p style="font-size:12px;font-weight:700;color:#FF5D8F;margin:0 0 4px;">Grafik Pendapatan</p>
                    <b style="font-size:22px;font-weight:800;color:#333;">Rp {{ number_format($total,0,',','.') }}</b>
                    <span style="font-size:11px;color:#aaa;display:block;margin-top:2px;">{{ $tanggal ?? date('d-m-Y') }}</span>
                </div>
                <div style="background:#FFF0F5;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-cash-coin" style="color:#FF5D8F;font-size:18px;"></i>
                </div>
            </div>
            <canvas id="grafikPendapatan" height="120"></canvas>
        </div>

        <!-- Grafik Keuntungan -->
        <div style="background:white;border-radius:16px;padding:20px 24px;box-shadow:0 2px 12px rgba(255,93,143,0.08);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;">
                <div>
                    <p style="font-size:12px;font-weight:700;color:#FF5D8F;margin:0 0 4px;">Grafik Keuntungan</p>
                    <b style="font-size:22px;font-weight:800;color:#333;">Rp {{ number_format($totalKeuntungan,0,',','.') }}</b>
                    <span style="font-size:11px;color:#aaa;display:block;margin-top:2px;">{{ $tanggal ?? date('d-m-Y') }}</span>
                </div>
                <div style="background:#FFF0F5;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-graph-up-arrow" style="color:#FF5D8F;font-size:18px;"></i>
                </div>
            </div>
            <canvas id="grafikKeuntungan" height="120"></canvas>
        </div>

    </div>

    <!-- LAPORAN PENJUALAN BARANG -->
    <div class="section-box">
        <div class="section-title"><i class="bi bi-bag-check"></i> Laporan Penjualan Barang</div>
        <p style="font-size:12px;color:#aaa;margin:-8px 0 14px;">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </p>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Kode</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Nama</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Jumlah Barang</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Jumlah Transaksi</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Keuntungan</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $l)
                    <tr style="border-bottom:1px solid #FFE0EC;">
                        <td style="padding:11px 14px;font-size:14px;">{{ $l->produk->id ?? '-' }}</td>
                        <td style="padding:11px 14px;font-size:14px;"><b>{{ $l->produk->nama_produk ?? '-' }}</b></td>
                        <td style="padding:11px 14px;font-size:14px;">{{ $l->jumlah_barang }} pcs</td>
                        <td style="padding:11px 14px;font-size:14px;">{{ $l->jumlah_transaksi }}</td>
                        <td style="padding:11px 14px;font-size:14px;">
                            <span style="background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                Rp {{ number_format($l->keuntungan,0,',','.') }}
                            </span>
                        </td>
                        <td style="padding:11px 14px;font-size:14px;">Rp {{ number_format($l->pendapatan,0,',','.') }}</td>
                    </tr>
                    @endforeach
                    @if($laporan->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align:center;color:#aaa;padding:30px;font-size:14px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada data penjualan.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- LAPORAN MANAJEMEN STOK -->
    <div class="section-box">
        <div class="section-title"><i class="bi bi-boxes"></i> Laporan Manajemen Stok</div>
        <p style="font-size:12px;color:#aaa;margin:-8px 0 14px;">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </p>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Tanggal</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Nama</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Kategori</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Stok Masuk</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Stok Keluar</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Stok Sisa</th>
                        <th style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;padding:12px 14px;font-size:13px;text-align:left;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $semuaProduk = \App\Models\Produk::with('detailTransaksi')->orderBy('kategori')->get(); @endphp
                    @forelse($semuaProduk as $m)
                    @php
                        $keluar = $m->detailTransaksi ? $m->detailTransaksi->sum('jumlah') : 0;
                        $masuk  = $m->stok + $keluar;
                    @endphp
                    <tr style="border-bottom:1px solid #FFE0EC;">
                        <td style="padding:11px 14px;font-size:14px;">{{ $m->updated_at->format('d M Y') }}</td>
                        <td style="padding:11px 14px;font-size:14px;"><b>{{ $m->nama_produk }}</b></td>
                        <td style="padding:11px 14px;font-size:14px;">{{ $m->kategori ?? '-' }}</td>
                        <td style="padding:11px 14px;font-size:14px;">{{ $masuk }}</td>
                        <td style="padding:11px 14px;font-size:14px;">{{ $keluar }}</td>
                        <td style="padding:11px 14px;font-size:14px;">
                            @if($m->stok <= 0)
                                <span style="background:#FFE0E0;color:#CC0000;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Habis</span>
                            @elseif($m->stok <= 10)
                                <span style="background:#FFF3CD;color:#856404;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">{{ $m->stok }}</span>
                            @else
                                <span style="background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">{{ $m->stok }}</span>
                            @endif
                        </td>
                        <td style="padding:11px 14px;font-size:14px;color:#aaa;">
                            @if($m->stok <= 0) Stok habis
                            @elseif($m->stok <= 10) Stok menipis
                            @else Stok aman
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#aaa;padding:30px;font-size:14px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada data produk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @endif

</div>

</div>

<script>
function toggleSidebar(){
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const isCollapsed = sidebar.classList.contains('collapsed');

    if (isCollapsed) {
        sidebar.classList.remove('collapsed');
        content.classList.remove('expanded');
    } else {
        sidebar.classList.add('collapsed');
        content.classList.add('expanded');
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
@if(auth()->user()->role == 'admin')
const grafikData = @json($grafikData);

const gLabels     = grafikData.map(d => {
    const dt = new Date(d.tanggal);
    return dt.toLocaleDateString('id-ID', { day:'2-digit', month:'short' });
});
const gTransaksi  = grafikData.map(d => d.jumlah_transaksi ?? 0);
const gPendapatan = grafikData.map(d => d.pendapatan ?? 0);
const gKeuntungan = grafikData.map(d => d.keuntungan ?? 0);

function buatGrafik(canvasId, label, data, warna) {
    new Chart(document.getElementById(canvasId).getContext('2d'), {
        type: 'bar',
        data: {
            labels: gLabels,
            datasets: [
                {
                    type: 'bar',
                    label: label,
                    data: data,
                    backgroundColor: warna + '99',
                    borderColor: warna,
                    borderWidth: 0,
                    borderRadius: 4,
                    order: 2,
                },
                {
                    type: 'line',
                    label: label,
                    data: data,
                    borderColor: warna,
                    borderWidth: 2,
                    pointBackgroundColor: warna,
                    pointBorderColor: 'white',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    tension: 0.4,
                    fill: false,
                    order: 1,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const v = ctx.parsed.y;
                            return canvasId === 'grafikTransaksi'
                                ? v + ' transaksi'
                                : 'Rp ' + v.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        font: { size: 10 },
                        callback: v => canvasId === 'grafikTransaksi'
                            ? v
                            : 'Rp ' + (v >= 1000000
                                ? (v/1000000).toFixed(1) + 'jt'
                                : v.toLocaleString('id-ID'))
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 9 }, maxRotation: 45 }
                }
            }
        }
    });
}

buatGrafik('grafikTransaksi',  'Transaksi',  gTransaksi,  '#FF5D8F');
buatGrafik('grafikPendapatan', 'Pendapatan', gPendapatan, '#FF5D8F');
buatGrafik('grafikKeuntungan', 'Keuntungan', gKeuntungan, '#FF5D8F');
@endif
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