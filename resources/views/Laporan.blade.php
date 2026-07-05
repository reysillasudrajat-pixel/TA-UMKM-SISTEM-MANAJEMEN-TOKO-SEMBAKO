<x-app-layout>

<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>

<style>
nav, header { display:none !important; }
* { box-sizing: border-box; }
html, body { margin:0; height:100%; background:#FFF0F5; font-family:'Segoe UI',sans-serif; overflow:hidden; }

.navbar-custom {
    background:linear-gradient(90deg,#FF5D8F,#FF87AB);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 72px;
    z-index: 1000;
}

.sidebar {
    background:linear-gradient(180deg,#FF87AB,#FFA6C1);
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
    padding: 28px;
    transition: left 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.main-content.expanded { left: 0; }

.menu {
    display:flex; align-items:center; gap:10px; padding:12px; margin-bottom:10px;
    border-radius:12px; color:white; text-decoration:none; transition:all 0.25s ease;
    background:rgba(255,255,255,0.15); position:relative; white-space:nowrap;
}
.menu.active {
    background:linear-gradient(135deg,#FF5D8F,#FF87AB);
    box-shadow:0 6px 15px rgba(0,0,0,0.25); transform:scale(1.04);
}
.menu.active::before {
    content:""; position:absolute; left:-8px; width:5px; height:65%;
    background:white; border-radius:10px;
}
.menu:hover { background:rgba(255,255,255,0.25); }

/* CARD SUMMARY ATAS */
.card-summary {
    background:white; border-radius:16px; padding:20px 24px;
    box-shadow:0 2px 12px rgba(255,93,143,0.08);
    display:flex; align-items:center; gap:16px;
    position:relative; overflow:hidden;
}
.card-summary::after {
    content:''; position:absolute; bottom:-20px; right:-20px;
    width:100px; height:100px; border-radius:50%;
    background:rgba(255,135,171,0.12);
}
.card-summary::before {
    content:''; position:absolute; bottom:-35px; right:20px;
    width:80px; height:80px; border-radius:50%;
    background:rgba(255,93,143,0.08);
}
.card-summary .cs-icon {
    background:#FFF0F5; width:56px; height:56px; border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:24px; color:#FF5D8F; flex-shrink:0; z-index:1;
}
.card-summary .cs-label {
    font-size:13px; color:#999; font-weight:500; margin-bottom:4px;
}
.card-summary .cs-value {
    font-size:24px; font-weight:800; color:#FF5D8F; line-height:1;
}

/* CARD KEUANGAN */
.card-keu {
    border-radius:16px; padding:20px 24px; color:white;
    position:relative; overflow:hidden;
}
.card-keu::after {
    content:''; position:absolute; bottom:-20px; right:-20px;
    width:100px; height:100px; border-radius:50%;
    background:rgba(255,255,255,0.12);
}
.card-keu::before {
    content:''; position:absolute; bottom:-35px; right:20px;
    width:70px; height:70px; border-radius:50%;
    background:rgba(255,255,255,0.08);
}
.card-keu .ck-icon {
    width:44px; height:44px; border-radius:50%;
    background:rgba(255,255,255,0.25);
    display:flex; align-items:center; justify-content:center;
    font-size:20px; margin-bottom:12px; z-index:1; position:relative;
}
.card-keu .ck-label {
    font-size:12px; font-weight:700; opacity:0.9; margin-bottom:6px;
    z-index:1; position:relative;
}
.card-keu .ck-value {
    font-size:22px; font-weight:800; z-index:1; position:relative;
}
.card-keu .ck-sub {
    font-size:11px; opacity:0.8; margin-top:4px;
    z-index:1; position:relative;
}

/* INPUT & BTN */
.input-pink {
    background:white; border:2px solid #FFD6E7; color:#333;
    padding:10px 14px; border-radius:10px; outline:none; font-size:14px;
    transition:border 0.2s;
}
.input-pink:focus { border-color:#FF5D8F; }
.btn-pink {
    background:linear-gradient(135deg,#FF5D8F,#FF87AB); color:white; border:none;
    padding:10px 20px; border-radius:10px; font-weight:600; cursor:pointer;
    text-decoration:none; display:inline-flex; align-items:center; gap:6px;
    transition:opacity 0.2s;
}
.btn-pink:hover { opacity:0.85; }
.btn-outline {
    background:white; color:#FF5D8F; border:2px solid #FFD6E7;
    padding:10px 20px; border-radius:10px; font-weight:600; cursor:pointer;
    text-decoration:none; display:inline-flex; align-items:center; gap:6px;
    transition:all 0.2s;
}
.btn-outline:hover { background:#FFF0F5; border-color:#FF5D8F; }

/* BTN BESAR */
.btn-besar {
    flex:1; padding:14px 20px; border-radius:12px; font-size:15px;
    font-weight:700; cursor:pointer; border:none;
    display:flex; align-items:center; justify-content:center; gap:8px;
    transition:opacity 0.2s;
}
.btn-besar:hover { opacity:0.88; }

/* SECTION BOX */
.section-box {
    background:white; padding:22px 24px; border-radius:16px;
    margin-bottom:20px; box-shadow:0 2px 12px rgba(255,93,143,0.06);
}
.section-title {
    font-size:15px; font-weight:700; color:#FF5D8F;
    margin-bottom:16px; display:flex; align-items:center; gap:8px;
}

/* TABLE */
table { width:100%; border-collapse:collapse; }
thead th {
    background:#FFF0F5; color:#FF5D8F;
    padding:11px 14px; font-size:12px; font-weight:700; text-align:left;
    border-bottom:2px solid #FFD6E7;
}
tbody tr { transition:background 0.15s; }
tbody tr:hover { background:#FFF8FA; }
tbody td { padding:11px 14px; font-size:14px; border-bottom:1px solid #FFE0EC; color:#444; }
tbody tr:last-child td { border-bottom:none; }

/* BADGES */
.badge-profit { background:#d4edda; color:#155724; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; }
.badge-hari { background:#FFF0F5; color:#FF5D8F; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; border:1px solid #FFD6E7; }
.badge-habis { background:#FFE0E0; color:#CC0000; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; }
.badge-menipis { background:#FFF3CD; color:#856404; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; }

/* TAB */
.tab-btn {
    padding:8px 18px; border-radius:8px; border:2px solid #FFD6E7;
    background:white; color:#FF5D8F; font-weight:600; font-size:13px;
    cursor:pointer; transition:all 0.2s;
}
.tab-btn.active, .tab-btn:hover {
    background:linear-gradient(135deg,#FF5D8F,#FF87AB);
    color:white; border-color:transparent;
}

/* ALERT */
.alert-success {
    background:#d4edda; color:#155724; border:1px solid #b0eecf;
    padding:12px 18px; border-radius:10px; margin-bottom:16px; font-size:14px;
}

/* INFO BOX */
.info-box {
    background:#FFF0F5; border-radius:12px; padding:16px 20px;
    display:flex; align-items:flex-start; gap:12px; margin-top:8px;
}
.info-box i { color:#FF5D8F; font-size:20px; flex-shrink:0; margin-top:2px; }
.info-box p { margin:0; font-size:13px; color:#888; line-height:1.6; }

@keyframes slideUp {
    from { transform:translateY(30px); opacity:0; }
    to   { transform:translateY(0); opacity:1; }
}
</style>

<div>

<!-- NAVBAR -->
<div id="navbar" class="navbar-custom flex justify-between items-center px-6">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
            style="background:#FF5D8F;padding:8px 12px;border-radius:8px;color:white;border:none;cursor:pointer;">☰</button>
        <h1 class="text-xl font-bold" style="color:white;">Mine Store</h1>
    </div>
    <div style="color:white;font-size:14px;">{{ auth()->user()->username }}</div>
</div>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">
    <div style="padding:20px; width:230px;">
        <a href="/dashboard" class="menu {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="{{ route('transaksi') }}" class="menu {{ request()->routeIs('transaksi') ? 'active' : '' }}">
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

    @if(session('success'))
    <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    <!-- HEADER -->
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:28px;">
        <div style="background:#FFF0F5;width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-bar-chart-fill" style="font-size:26px;color:#FF5D8F;"></i>
        </div>
        <div>
            <h2 style="font-size:24px;font-weight:800;color:#FF5D8F;margin:0;">Laporan Keuangan</h2>
            <p style="color:#aaa;font-size:13px;margin:4px 0 0;">Kelola dan pantau pemasukan serta pengeluaran keuangan bisnis Anda.</p>
        </div>
    </div>

    <!-- 3 KARTU SUMMARY ATAS -->
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
        <div class="card-summary">
            <div class="cs-icon"><i class="bi bi-cash-stack"></i></div>
            <div style="z-index:1;">
                <div class="cs-label">Total Pendapatan</div>
                <div class="cs-value">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
            </div>
        </div>
        <div class="card-summary">
            <div class="cs-icon"><i class="bi bi-receipt"></i></div>
            <div style="z-index:1;">
                <div class="cs-label">Jumlah Transaksi</div>
                <div class="cs-value">{{ $jumlahTransaksi }}</div>
            </div>
        </div>
        <div class="card-summary">
            <div class="cs-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div style="z-index:1;">
                <div class="cs-label">Total Keuntungan</div>
                <div class="cs-value">Rp {{ number_format($totalKeuntungan,0,',','.') }}</div>
            </div>
        </div>
    </div>

    <!-- FILTER LAPORAN PENJUALAN -->
    <div class="section-box">
        <div class="section-title"><i class="bi bi-funnel"></i> Filter Laporan Keuangan</div>
        <form method="GET" action="{{ route('laporan') }}" class="flex flex-wrap gap-3 items-end">
            <input type="hidden" name="keuangan_mulai" value="{{ $keuanganMulai }}">
            <input type="hidden" name="keuangan_akhir" value="{{ $keuanganAkhir }}">
            <div>
                <label style="font-size:12px;font-weight:600;color:#aaa;display:block;margin-bottom:6px;">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="input-pink">
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:#aaa;display:block;margin-bottom:6px;">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="input-pink">
            </div>
            <div>
                <label style="font-size:12px;font-weight:600;color:#aaa;display:block;margin-bottom:6px;">Kategori</label>
                <select name="kategori" class="input-pink">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $k)
                        <option value="{{ $k }}" {{ $kategori == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-pink"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('laporan') }}" class="btn-outline">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        </form>
    </div>

    <!-- 2 TOMBOL BESAR -->
    <div style="display:flex;gap:12px;margin-bottom:20px;">
        <button onclick="bukaModalKeuangan('pemasukan')" class="btn-besar"
            style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;">
            <i class="bi bi-plus-circle-fill" style="font-size:18px;"></i> Tambah Pemasukan
        </button>
        <button onclick="bukaModalKeuangan('pengeluaran')" class="btn-besar"
            style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);color:white;">
            <i class="bi bi-dash-circle-fill" style="font-size:18px;"></i> Tambah Pengeluaran
        </button>
    </div>

    <!-- 3 KARTU KEUANGAN -->
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
        <div class="card-keu" style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);">
            <div class="ck-icon"><i class="bi bi-arrow-down-circle"></i></div>
            <div class="ck-label">Total Pemasukan</div>
            <div class="ck-value">Rp {{ number_format($totalPemasukanSemua,0,',','.') }}</div>
            <div class="ck-sub">Penjualan: Rp {{ number_format($pemasukanPenjualan,0,',','.') }} + Lain: Rp {{ number_format($totalPemasukan,0,',','.') }}</div>
        </div>
        <div class="card-keu" style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);">
            <div class="ck-icon"><i class="bi bi-arrow-up-circle"></i></div>
            <div class="ck-label">Total Pengeluaran</div>
            <div class="ck-value">Rp {{ number_format($totalPengeluaran,0,',','.') }}</div>
            <div class="ck-sub">{{ $pengeluaran->count() }} transaksi pengeluaran</div>
        </div>
        <div class="card-keu" style="background:linear-gradient(135deg,#FF5D8F,#FF87AB);">
            <div class="ck-icon"><i class="bi bi-wallet2"></i></div>
            <div class="ck-label">Saldo Bersih</div>
            <div class="ck-value">Rp {{ number_format($saldo,0,',','.') }}</div>
            <div class="ck-sub">Pemasukan - Pengeluaran</div>
        </div>
    </div>

    <!-- TABEL PEMASUKAN & PENGELUARAN -->
    <div class="section-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <div>
                <div style="font-size:14px;font-weight:700;color:#333;">
                    {{ \Carbon\Carbon::parse($keuanganMulai)->format('d M Y') }}
                    — {{ \Carbon\Carbon::parse($keuanganAkhir)->format('d M Y') }}
                </div>
                <div style="font-size:12px;color:#aaa;margin-top:2px;">
                    Data pemasukan & pengeluaran yang diinput manual
                </div>
            </div>
            <div style="display:flex;gap:8px;">
                <form method="GET" action="{{ route('laporan') }}" style="display:flex;gap:8px;align-items:center;">
                    <input type="hidden" name="tanggal_mulai" value="{{ $tanggalMulai }}">
                    <input type="hidden" name="tanggal_akhir" value="{{ $tanggalAkhir }}">
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                    <input type="date" name="keuangan_mulai" value="{{ $keuanganMulai }}" class="input-pink" style="padding:8px 12px;font-size:13px;">
                    <input type="date" name="keuangan_akhir" value="{{ $keuanganAkhir }}" class="input-pink" style="padding:8px 12px;font-size:13px;">
                    <button type="submit" class="btn-pink" style="padding:8px 14px;font-size:13px;">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <a href="{{ route('laporan.download', ['keuangan_mulai' => $keuanganMulai, 'keuangan_akhir' => $keuanganAkhir]) }}"
                   class="btn-pink" style="padding:8px 16px;font-size:13px;">
                    <i class="bi bi-download"></i> Export
                </a>
            </div>
        </div>

        <!-- Pemasukan -->
        <div style="margin-bottom:20px;">
            <div style="font-size:13px;font-weight:700;color:#28a745;margin-bottom:10px;display:flex;justify-content:space-between;">
                <span><i class="bi bi-check-square-fill"></i> Pemasukan</span>
                <span>Total: Rp {{ number_format($totalPemasukanSemua,0,',','.') }}</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Kategori</th><th>Nominal (Rp)</th><th>Catatan</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Ringkasan pendapatan penjualan (1 baris) --}}
                    @if($pemasukanPenjualan > 0)
                    <tr style="background:#FFF8FC;">
                        <td style="font-size:13px;">
                            {{ \Carbon\Carbon::parse($keuanganMulai)->format('d M Y') }}
                            @if($keuanganMulai !== $keuanganAkhir)
                                — {{ \Carbon\Carbon::parse($keuanganAkhir)->format('d M Y') }}
                            @endif
                        </td>
                        <td>
                            <span style="background:#FFF0F5;color:#FF5D8F;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                Penjualan
                            </span>
                        </td>
                        <td><span class="badge-profit">Rp {{ number_format($pemasukanPenjualan,0,',','.') }}</span></td>
                        <td style="color:#aaa;font-size:13px;">{{ $jumlahTransaksiPenjualan }} transaksi</td>
                        <td style="text-align:center;">
                            <a href="{{ route('transaksi') }}" title="Lihat transaksi"
                               style="color:#FF5D8F;font-size:13px;text-decoration:none;">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endif

                    {{-- Pemasukan manual --}}
                    @foreach($pemasukan as $p)
                    <tr>
                        <td style="font-size:13px;">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                        <td>
                            <span style="background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                {{ $p->kategori }}
                            </span>
                        </td>
                        <td><span class="badge-profit">Rp {{ number_format($p->nominal,0,',','.') }}</span></td>
                        <td style="color:#aaa;font-size:13px;">{{ $p->catatan ?? '-' }}</td>
                        <td style="text-align:center;white-space:nowrap;">
                            <button onclick="bukaModalEdit({{ $p->id }}, '{{ addslashes($p->kategori) }}', {{ $p->nominal }}, '{{ $p->tanggal }}', '{{ addslashes($p->catatan ?? '') }}')"
                                style="background:none;border:none;cursor:pointer;color:#FF5D8F;font-size:14px;padding:2px 5px;" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <a href="{{ route('laporan.keuangan.delete', $p->id) }}"
                               onclick="return confirm('Hapus data ini?')"
                               style="color:#e53e3e;font-size:14px;text-decoration:none;padding:2px 5px;" title="Hapus">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach

                    @if($pemasukanPenjualan == 0 && $pemasukan->isEmpty())
                    <tr>
                        <td colspan="5" style="text-align:center;padding:30px;color:#aaa;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada data untuk tanggal yang dipilih.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pengeluaran -->
        <div>
            <div style="font-size:13px;font-weight:700;color:#dc3545;margin-bottom:10px;display:flex;justify-content:space-between;">
                <span><i class="bi bi-check-square-fill"></i> Pengeluaran</span>
                <span>Total: Rp {{ number_format($totalPengeluaran,0,',','.') }}</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Kategori</th><th>Nominal (Rp)</th><th>Catatan</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengeluaran as $p)
                    <tr>
                        <td style="font-size:13px;">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                        <td>
                            <span style="background:#FFE0E0;color:#CC0000;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                {{ $p->kategori }}
                            </span>
                        </td>
                        <td><span style="background:#FFE0E0;color:#CC0000;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Rp {{ number_format($p->nominal,0,',','.') }}</span></td>
                        <td style="color:#aaa;font-size:13px;">{{ $p->catatan ?? '-' }}</td>
                        <td style="text-align:center;white-space:nowrap;">
                            <button onclick="bukaModalEditPengeluaran({{ $p->id }}, '{{ addslashes($p->kategori) }}', {{ $p->nominal }}, '{{ $p->tanggal }}', '{{ addslashes($p->catatan ?? '') }}')"
                                style="background:none;border:none;cursor:pointer;color:#FF5D8F;font-size:14px;padding:2px 5px;" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <a href="{{ route('laporan.keuangan.delete', $p->id) }}"
                               onclick="return confirm('Hapus data ini?')"
                               style="color:#e53e3e;font-size:14px;text-decoration:none;padding:2px 5px;" title="Hapus">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:30px;color:#aaa;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada data untuk tanggal yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <i class="bi bi-info-circle-fill"></i>
            <p>
                <b style="color:#FF5D8F;">Informasi</b><br>
                Data yang ditampilkan hanya mencakup pemasukan dan pengeluaran dari menu KEUANGAN.<br>
                Pastikan tanggal dan filter sudah sesuai untuk melihat laporan yang diinginkan.
            </p>
        </div>
    </div>

    <!-- RIWAYAT TRANSAKSI -->
    <div class="section-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <div class="section-title" style="margin-bottom:0;"><i class="bi bi-clock-history"></i> Riwayat Transaksi</div>
        </div>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>ID</th><th>Tanggal</th>
                        <th>Total</th><th>Bayar</th><th>Kembalian</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $i => $t)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><b style="color:#FF5D8F;">TRX-{{ str_pad($t->id,4,'0',STR_PAD_LEFT) }}</b></td>
                        <td>{{ $t->created_at->format('d M Y, H:i') }}</td>
                        <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                        <td>Rp {{ number_format($t->bayar,0,',','.') }}</td>
                        <td>Rp {{ number_format($t->kembalian,0,',','.') }}</td>
                        <td>
                            <a href="{{ route('struk',$t->id) }}"
                               style="color:#FF5D8F;font-weight:600;font-size:13px;text-decoration:none;">
                                <i class="bi bi-eye"></i> Struk
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#aaa;padding:30px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- LAPORAN PENJUALAN BARANG MINGGU INI -->
    <div class="section-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <div class="section-title" style="margin-bottom:0;"><i class="bi bi-bag-check"></i> Laporan Penjualan Barang Minggu Ini</div>
            <span style="font-size:12px;color:#aaa;">
                {{ \Carbon\Carbon::now()->startOfWeek()->translatedFormat('d M') }}
                — {{ \Carbon\Carbon::now()->endOfWeek()->translatedFormat('d M Y') }}
            </span>
        </div>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Nama Barang</th><th>Kategori</th>
                        <th>Qty Terjual</th><th>Pendapatan</th><th>Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanBarang as $i => $b)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><b>{{ $b->produk->nama_produk ?? '-' }}</b></td>
                        <td>{{ $b->produk->kategori ?? '-' }}</td>
                        <td><span class="badge-hari">{{ $b->total_keluar }} pcs</span></td>
                        <td>Rp {{ number_format($b->total_pendapatan,0,',','.') }}</td>
                        <td><span class="badge-profit">Rp {{ number_format($b->keuntungan,0,',','.') }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#aaa;padding:30px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada penjualan minggu ini.
                        </td>
                    </tr>
                    @endforelse
                    @if($laporanBarang->count() > 0)
                    <tr style="background:#FFF0F5;">
                        <td colspan="3" style="font-weight:700;color:#FF5D8F;">Total Minggu Ini</td>
                        <td><span class="badge-hari">{{ $laporanBarang->sum('total_keluar') }} pcs</span></td>
                        <td style="font-weight:700;">Rp {{ number_format($laporanBarang->sum('total_pendapatan'),0,',','.') }}</td>
                        <td><span class="badge-profit">Rp {{ number_format($laporanBarang->sum('keuntungan'),0,',','.') }}</span></td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- REKAP MINGGUAN -->
    <div class="section-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <div class="section-title" style="margin-bottom:0;"><i class="bi bi-calendar-week"></i> Rekap Penjualan Mingguan</div>
            <div style="display:flex;gap:8px;">
                <button class="tab-btn active" onclick="gantiTab(this,'hari-ini')">Hari Ini</button>
                <button class="tab-btn" onclick="gantiTab(this,'minggu-ini')">Minggu Ini</button>
            </div>
        </div>

        <div id="tab-hari-ini">
            <p style="font-size:12px;color:#aaa;margin-bottom:12px;">
                <i class="bi bi-calendar-check"></i>
                {{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}
            </p>
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Produk</th><th>Kategori</th>
                        <th>Qty</th><th>Pendapatan</th><th>Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $hariIni = $laporanHariIni ?? collect(); $totalHariIni = 0; @endphp
                    @forelse($hariIni as $i => $h)
                    @php $totalHariIni += $h->keuntungan; @endphp
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><b>{{ $h->produk->nama_produk ?? '-' }}</b></td>
                        <td>{{ $h->produk->kategori ?? '-' }}</td>
                        <td><span class="badge-hari">{{ $h->total_terjual }} pcs</span></td>
                        <td>Rp {{ number_format($h->total_pendapatan,0,',','.') }}</td>
                        <td><span class="badge-profit">Rp {{ number_format($h->keuntungan,0,',','.') }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#aaa;padding:30px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada penjualan hari ini.
                        </td>
                    </tr>
                    @endforelse
                    @if($hariIni->count() > 0)
                    <tr style="background:#FFF0F5;">
                        <td colspan="4" style="font-weight:700;color:#FF5D8F;">Total</td>
                        <td style="font-weight:700;">Rp {{ number_format($hariIni->sum('total_pendapatan'),0,',','.') }}</td>
                        <td><span class="badge-profit">Rp {{ number_format($totalHariIni,0,',','.') }}</span></td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div id="tab-minggu-ini" style="display:none;">
            <p style="font-size:12px;color:#aaa;margin-bottom:12px;">
                <i class="bi bi-calendar-range"></i>
                {{ \Carbon\Carbon::now()->startOfWeek()->translatedFormat('d F') }}
                — {{ \Carbon\Carbon::now()->endOfWeek()->translatedFormat('d F Y') }}
            </p>
            <table>
                <thead>
                    <tr>
                        <th>Hari</th><th>Tanggal</th><th>Transaksi</th>
                        <th>Pendapatan</th><th>Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalMinggu = 0; @endphp
                    @forelse($rekapMinggu as $r)
                    @php $totalMinggu += $r->keuntungan_hari; @endphp
                    <tr>
                        <td><span class="badge-hari">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('l') }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                        <td>{{ $r->jumlah_transaksi }} transaksi</td>
                        <td>Rp {{ number_format($r->pendapatan_hari,0,',','.') }}</td>
                        <td><span class="badge-profit">Rp {{ number_format($r->keuntungan_hari,0,',','.') }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#aaa;padding:30px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada penjualan minggu ini.
                        </td>
                    </tr>
                    @endforelse
                    @if($rekapMinggu->count() > 0)
                    <tr style="background:#FFF0F5;">
                        <td colspan="3" style="font-weight:700;color:#FF5D8F;">Total</td>
                        <td style="font-weight:700;">Rp {{ number_format($rekapMinggu->sum('pendapatan_hari'),0,',','.') }}</td>
                        <td><span class="badge-profit">Rp {{ number_format($totalMinggu,0,',','.') }}</span></td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- MANAJEMEN STOK -->
    <div class="section-box">
        <div class="section-title"><i class="bi bi-boxes"></i> Laporan Manajemen Stok</div>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Nama</th><th>Kategori</th>
                        <th>Stok Masuk</th><th>Stok Keluar</th><th>Stok Sisa</th><th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($manajemenStok as $m)
                    @php
                        $keluar = $m->detailTransaksi ? $m->detailTransaksi->sum('jumlah') : 0;
                        $masuk  = $m->stok + $keluar;
                    @endphp
                    <tr>
                        <td>{{ $m->updated_at->format('d M Y') }}</td>
                        <td><b>{{ $m->nama_produk }}</b></td>
                        <td>{{ $m->kategori ?? '-' }}</td>
                        <td>{{ $masuk }}</td>
                        <td>{{ $keluar }}</td>
                        <td>
                            @if($m->stok <= 0) <span class="badge-habis">Habis</span>
                            @elseif($m->stok <= 10) <span class="badge-menipis">{{ $m->stok }}</span>
                            @else <span class="badge-profit">{{ $m->stok }}</span>
                            @endif
                        </td>
                        <td style="color:#aaa;font-size:12px;">
                            @if($m->stok <= 0) Stok habis
                            @elseif($m->stok <= 10) Stok menipis
                            @else Stok aman
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#aaa;padding:30px;">
                            <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                            Belum ada data.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div><!-- end main-content -->

</div><!-- end wrapper -->

<!-- MODAL TAMBAH KEUANGAN -->
<div id="modalKeuangan" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.45);z-index:999;justify-content:center;align-items:center;">
    <div style="background:white;width:440px;border-radius:20px;padding:28px;box-shadow:0 10px 40px rgba(255,93,143,0.2);animation:slideUp 0.25s ease;">
        <div style="font-size:18px;font-weight:700;color:#333;margin-bottom:4px;" id="modalKeuanganJudul">Tambah Data</div>
        <div style="font-size:13px;color:#aaa;margin-bottom:20px;">Isi form berikut dengan lengkap</div>
        <form action="{{ route('laporan.keuangan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tipe" id="inputTipeKeuangan">
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Kategori</label>
                <input type="text" name="kategori" placeholder="Contoh: Gaji, Listrik, dll" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Nominal (Rp)</label>
                <input type="number" name="nominal" placeholder="Contoh: 50000" min="1" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Tanggal</label>
                <input type="date" name="tanggal" value="{{ today()->format('Y-m-d') }}" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Catatan (opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Catatan tambahan..."
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;resize:none;"></textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="submit" class="btn-pink" style="flex:1;justify-content:center;padding:12px;">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <button type="button" onclick="tutupModalKeuangan()"
                    style="background:#f5f5f5;color:#666;border:none;padding:12px 20px;border-radius:10px;font-size:14px;cursor:pointer;font-weight:600;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PEMASUKAN -->
<div id="modalEditKeuangan" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.45);z-index:999;justify-content:center;align-items:center;">
    <div style="background:white;width:440px;border-radius:20px;padding:28px;box-shadow:0 10px 40px rgba(255,93,143,0.2);animation:slideUp 0.25s ease;">
        <div style="font-size:18px;font-weight:700;color:#333;margin-bottom:4px;">
            <i class="bi bi-pencil-fill" style="color:#FF5D8F;"></i> Edit Pemasukan
        </div>
        <div style="font-size:13px;color:#aaa;margin-bottom:20px;">Ubah data pemasukan manual</div>
        <form id="formEditKeuangan" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Kategori</label>
                <input type="text" id="editKeuanganKategori" name="kategori" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Nominal (Rp)</label>
                <input type="number" id="editKeuanganNominal" name="nominal" min="1" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Tanggal</label>
                <input type="date" id="editKeuanganTanggal" name="tanggal" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Catatan (opsional)</label>
                <textarea id="editKeuanganCatatan" name="catatan" rows="2"
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;resize:none;"></textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="submit" class="btn-pink" style="flex:1;justify-content:center;padding:12px;">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <button type="button" onclick="tutupModalEdit()"
                    style="background:#f5f5f5;color:#666;border:none;padding:12px 20px;border-radius:10px;font-size:14px;cursor:pointer;font-weight:600;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PENGELUARAN -->
<div id="modalEditPengeluaran" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.45);z-index:999;justify-content:center;align-items:center;">
    <div style="background:white;width:440px;border-radius:20px;padding:28px;box-shadow:0 10px 40px rgba(255,93,143,0.2);animation:slideUp 0.25s ease;">
        <div style="font-size:18px;font-weight:700;color:#333;margin-bottom:4px;">
            <i class="bi bi-pencil-fill" style="color:#dc3545;"></i> Edit Pengeluaran
        </div>
        <div style="font-size:13px;color:#aaa;margin-bottom:20px;">Ubah data pengeluaran</div>
        <form id="formEditPengeluaran" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Kategori</label>
                <input type="text" id="editPengeluaranKategori" name="kategori" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Nominal (Rp)</label>
                <input type="number" id="editPengeluaranNominal" name="nominal" min="1" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Tanggal</label>
                <input type="date" id="editPengeluaranTanggal" name="tanggal" required
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:13px;font-weight:600;color:#555;margin-bottom:6px;">Catatan (opsional)</label>
                <textarea id="editPengeluaranCatatan" name="catatan" rows="2"
                    style="width:100%;padding:10px 14px;border:2px solid #FFD6E7;border-radius:10px;font-size:14px;outline:none;resize:none;"></textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="submit" class="btn-pink" style="flex:1;justify-content:center;padding:12px;">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <button type="button" onclick="tutupModalEditPengeluaran()"
                    style="background:#f5f5f5;color:#666;border:none;padding:12px 20px;border-radius:10px;font-size:14px;cursor:pointer;font-weight:600;">
                    Batal
                </button>
            </div>
        </form>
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

function gantiTab(btn, tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-hari-ini').style.display   = tab === 'hari-ini'   ? 'block' : 'none';
    document.getElementById('tab-minggu-ini').style.display = tab === 'minggu-ini' ? 'block' : 'none';
}

function bukaModalKeuangan(tipe) {
    document.getElementById('inputTipeKeuangan').value = tipe;
    document.getElementById('modalKeuanganJudul').innerHTML =
        tipe === 'pemasukan'
            ? '<i class="bi bi-plus-circle-fill" style="color:#28a745;"></i> Tambah Pemasukan'
            : '<i class="bi bi-dash-circle-fill" style="color:#dc3545;"></i> Tambah Pengeluaran';
    document.getElementById('modalKeuangan').style.display = 'flex';
}
function tutupModalKeuangan() {
    document.getElementById('modalKeuangan').style.display = 'none';
}
document.getElementById('modalKeuangan').addEventListener('click', function(e) {
    if (e.target === this) tutupModalKeuangan();
});

function bukaModalEdit(id, kategori, nominal, tanggal, catatan) {
    document.getElementById('editKeuanganKategori').value = kategori;
    document.getElementById('editKeuanganNominal').value  = nominal;
    document.getElementById('editKeuanganTanggal').value  = tanggal;
    document.getElementById('editKeuanganCatatan').value  = catatan;
    document.getElementById('formEditKeuangan').action    = '/laporan/keuangan/update/' + id;
    document.getElementById('modalEditKeuangan').style.display = 'flex';
}
function tutupModalEdit() {
    document.getElementById('modalEditKeuangan').style.display = 'none';
}

function bukaModalEditPengeluaran(id, kategori, nominal, tanggal, catatan) {
    document.getElementById('editPengeluaranKategori').value = kategori;
    document.getElementById('editPengeluaranNominal').value  = nominal;
    document.getElementById('editPengeluaranTanggal').value  = tanggal;
    document.getElementById('editPengeluaranCatatan').value  = catatan;
    document.getElementById('formEditPengeluaran').action    = '/laporan/keuangan/update/' + id;
    document.getElementById('modalEditPengeluaran').style.display = 'flex';
}
function tutupModalEditPengeluaran() {
    document.getElementById('modalEditPengeluaran').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modalEditKeuangan').addEventListener('click', function(e) {
        if (e.target === this) tutupModalEdit();
    });
    document.getElementById('modalEditPengeluaran').addEventListener('click', function(e) {
        if (e.target === this) tutupModalEditPengeluaran();
    });
});

const chartData = @json($chartData);
const labels         = chartData.map(d => { const date = new Date(d.tanggal); return date.toLocaleDateString('id-ID', { day:'2-digit', month:'short' }); });
const totals         = chartData.map(d => d.total ?? 0);
const keuntunganHari = chartData.map(d => d.keuntungan ?? 0);

new Chart(document.getElementById('chartPenjualan').getContext('2d'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            { type:'bar', label:'Pendapatan', data:totals, backgroundColor:'rgba(255,93,143,0.75)', borderColor:'#FF5D8F', borderWidth:0, borderRadius:8, order:2, yAxisID:'y' },
            { type:'line', label:'Keuntungan', data:keuntunganHari, borderColor:'#FF87AB', backgroundColor:'rgba(255,135,171,0.1)', borderWidth:2.5, pointBackgroundColor:'#FF87AB', pointBorderColor:'white', pointBorderWidth:2, pointRadius:5, tension:0.4, fill:false, order:1, yAxisID:'y2' }
        ]
    },
    options: {
        responsive:true,
        interaction:{ mode:'index', intersect:false },
        plugins: {
            legend: { position:'top', labels:{ usePointStyle:true, pointStyle:'circle', padding:20, font:{ size:12, weight:'600' } } },
            tooltip: { callbacks:{ label: ctx => ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID') } }
        },
        scales: {
            y: { type:'linear', position:'left', grid:{ color:'rgba(0,0,0,0.05)' }, ticks:{ callback: v => 'Rp ' + v.toLocaleString('id-ID'), font:{ size:11 } } },
            y2: { type:'linear', position:'right', grid:{ drawOnChartArea:false }, ticks:{ callback: v => 'Rp ' + v.toLocaleString('id-ID'), font:{ size:11 } } },
            x: { grid:{ display:false }, ticks:{ font:{ size:11 } } }
        }
    }
});
</script>

</x-app-layout>