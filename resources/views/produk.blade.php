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

.navbar { background: linear-gradient(90deg,#FF5D8F,#FF87AB); color:white; }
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
.content { flex:1; padding:25px; }

.statistik {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
    margin-bottom:20px;
}

/* STAT BOX - style baru */
.stat-box {
    background: white;
    padding: 20px 24px;
    border-radius: 16px;
    text-align: left;
    box-shadow: 0 2px 12px rgba(255,93,143,0.08);
    display: flex;
    align-items: center;
    gap: 18px;
}

.stat-box b {
    font-size: 32px;
    font-weight: 800;
    color: #FF5D8F !important;
    display: block;
    line-height: 1;
}

.stat-box .stat-label {
    font-size: 13px;
    font-weight: 600;
    color: #888 !important;
    margin-bottom: 6px;
    display: block;
}

.stat-box .stat-icon {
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

/* TABEL - style baru */
.tabel-produk {
    background: white;
    border-radius: 16px;
    padding: 20px;
    height: calc(100vh - 370px);
    overflow-y: auto;
    box-shadow: 0 2px 12px rgba(255,93,143,0.08);
}

.tabel-produk::-webkit-scrollbar { width: 6px; }
.tabel-produk::-webkit-scrollbar-thumb {
    background: #FF5D8F;
    border-radius: 10px;
}

.tabel-produk table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.tabel-produk th {
    color: #FF5D8F !important;
    font-weight: 600;
    font-size: 13px;
    padding: 12px 16px;
    border-bottom: 2px solid #FFD6E7;
    text-align: left;
}

.tabel-produk td {
    color: #444 !important;
    padding: 14px 16px;
    border-bottom: 1px solid #FFF0F5;
    font-size: 14px;
    vertical-align: middle;
    text-align: left;
}

.tabel-produk td:first-child {
    color: #FF5D8F !important;
    font-weight: 800;
    font-size: 16px;
}

.tabel-produk tr:hover td { background: #FFF8FA; }
.tabel-produk tr:last-child td { border-bottom: none; }

.btn-tambah {
    background:#FF5D8F;
    color:white;
    padding:10px 16px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    white-space:nowrap;
    font-weight: 600;
}

.btn-edit {
    background: #FFA500;
    color: white;
    border: none;
    padding: 7px 11px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
}
.btn-edit:hover { opacity: 0.85; transform: scale(1.05); }

.btn-hapus {
    background: #FF3333;
    color: white;
    border: none;
    padding: 7px 11px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
}
.btn-hapus:hover { opacity: 0.85; transform: scale(1.05); }

.low {
    color: #FF8C00 !important;
    font-size: 11px;
    background: #FFF3E0;
    padding: 2px 6px;
    border-radius: 10px;
    display: block;
    margin-top: 3px;
}

.modal-overlay {
    display:none;
    position:fixed; top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.5);
    z-index:999;
    justify-content:center;
    align-items:center;
}

.modal-box {
    background: linear-gradient(135deg,#FF87AB,#FFAAC5);
    padding:25px;
    border-radius:16px;
    width:400px;
    max-height:80vh;
    overflow-y:auto;
}

.modal-box label { display:block; margin-top:10px; font-weight:bold; color:white !important; }
.modal-box small { font-size:11px; opacity:0.8; color:white !important; }
.modal-box h3 { color:white !important; }

input { width:100%; padding:8px; border-radius:6px; margin-bottom:15px; box-sizing:border-box; }

#searchProduk { margin-bottom:0 !important; }

.input-search {
    background: white;
    border: 2px solid #FF87AB;
    color: #333;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    box-sizing: border-box;
}

.input-search::placeholder { color: #aaa; }
.input-search:focus { border-color: #FF5D8F; box-shadow: 0 0 0 3px rgba(255,93,143,0.2); }

.foto-preview {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid rgba(255,255,255,0.5);
    margin-bottom: 8px;
    display: block;
}
.foto-preview-wrap {
    text-align: center;
    margin-bottom: 6px;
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
        <div style="padding:20px;">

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
    <div class="content">

        <!-- SEARCH & TAMBAH -->
        <div style="display:flex; gap:12px; align-items:center; margin-bottom:16px;">
            <div style="flex:1; position:relative; display:flex; align-items:center;">
                <i class="bi bi-search" style="position:absolute; left:14px; color:#FF87AB; font-size:16px; pointer-events:none;"></i>
                <input type="text" id="searchProduk" placeholder="Cari produk berdasarkan nama, kategori..."
                    class="input-search" style="padding-left:42px; height:46px; width:100%; box-sizing:border-box;">
            </div>
            <button class="btn-tambah" onclick="bukaModal()">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </button>
        </div>

        <!-- STATISTIK -->
        <div class="statistik">
            <div class="stat-box">
                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                <div>
                    <span class="stat-label">Total Produk</span>
                    <b>{{ $produk->count() }}</b>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-icon"><i class="bi bi-stack"></i></div>
                <div>
                    <span class="stat-label">Total Stok</span>
                    <b>{{ $produk->sum('stok') }}</b>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <span class="stat-label">Stok Rendah</span>
                    <b>{{ $produk->where('stok','<=',5)->count() }}</b>
                </div>
            </div>
        </div>

        <!-- TABEL -->
        <div class="tabel-produk">
            <table id="tableProduk">
            <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($produk as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>
                    @if($p->foto)
                        <img src="{{ asset('storage/'.$p->foto) }}"
                             style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                    @else
                        <span style="font-size:11px;color:#ccc;">No foto</span>
                    @endif
                </td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->kategori }}</td>
                <td>Rp {{ number_format($p->harga_beli ?? 0) }}</td>
                <td>Rp {{ number_format($p->harga) }}</td>
                <td>
                    {{ $p->stok }}
                    @if($p->stok <= 5)
                    <span class="low">Stok Rendah</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:8px;">
                        <button class="btn-edit"
                            onclick="editProduk(
                                {{ $p->id }},
                                '{{ addslashes($p->nama_produk) }}',
                                '{{ addslashes($p->kategori) }}',
                                {{ $p->harga }},
                                {{ $p->harga_beli ?? 0 }},
                                {{ $p->stok }},
                                '{{ $p->foto ? asset('storage/'.$p->foto) : '' }}'
                            )">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button class="btn-hapus"
                            onclick="window.location.href='{{ route('produk.delete',$p->id) }}'">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
            </table>
        </div>

    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal-overlay" id="modalProduk" style="display:none;">
    <div class="modal-box">
        <h3>Tambah Produk</h3>
        <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
            @csrf

            <label>Nama Produk</label>
            <small>Contoh: Beras, Gula, Minyak</small>
            <input type="text" name="nama_produk" required>

            <label>Kategori</label>
            <small>Contoh: makanan / minuman</small>
            <input type="text" name="kategori" required>

            <label>Harga Jual</label>
            <small>Harga yang dijual ke pembeli</small>
            <input type="number" name="harga" required min="1">

            <label>Harga Beli (Modal)</label>
            <small>Harga beli dari agen/supplier</small>
            <input type="number" name="harga_beli" required min="0">

            <label>Stok</label>
            <small>Jumlah barang tersedia</small>
            <input type="number" name="stok" required min="1">

            <label>Foto Produk</label>
            <small>Boleh dikosongkan (jpg, jpeg, png, webp, gif)</small>
            <input type="file" name="foto" accept="image/*">

            <button type="submit" style="background:#FF5D8F;color:white;padding:10px;border:none;border-radius:8px;width:100%;cursor:pointer;font-weight:600;">Simpan</button>
            <button type="button" onclick="tutupModal()" style="background:rgba(255,255,255,0.3);color:white;padding:10px;border:none;border-radius:8px;width:100%;cursor:pointer;margin-top:5px;">Batal</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal-overlay" id="modalEdit" style="display:none;">
    <div class="modal-box">
        <h3>Edit Produk</h3>
        <form method="POST" id="formEdit" enctype="multipart/form-data">
            @csrf

            <label>Nama Produk</label>
            <small>Ubah nama produk</small>
            <input type="text" id="edit_nama" name="nama_produk" required>

            <label>Kategori</label>
            <small>Ubah kategori</small>
            <input type="text" id="edit_kategori" name="kategori" required>

            <label>Harga Jual</label>
            <small>Ubah harga jual ke pembeli</small>
            <input type="number" id="edit_harga" name="harga" min="1" required>

            <label>Harga Beli (Modal)</label>
            <small>Ubah harga beli dari agen/supplier</small>
            <input type="number" id="edit_harga_beli" name="harga_beli" min="0" required>

            <label>Stok</label>
            <small>Ubah jumlah stok</small>
            <input type="number" id="edit_stok" name="stok" min="1" required>

            <label>Foto Produk</label>
            <small>Kosongkan jika tidak diubah (jpg, jpeg, png, webp, gif)</small>

            <div class="foto-preview-wrap" id="fotoPreviewWrap" style="display:none;">
                <img id="fotoPreviewImg" class="foto-preview" src="" alt="Foto saat ini">
                <small style="display:block;margin-bottom:8px;">Foto saat ini</small>
            </div>

            <input type="file" name="foto" id="edit_foto" accept="image/*">

            <button type="submit" style="background:#FF5D8F;color:white;padding:10px;border:none;border-radius:8px;width:100%;cursor:pointer;font-weight:600;">Update</button>
            <button type="button" onclick="tutupEdit()" style="background:rgba(255,255,255,0.3);color:white;padding:10px;border:none;border-radius:8px;width:100%;cursor:pointer;margin-top:5px;">Batal</button>
        </form>
    </div>
</div>

<script>
document.getElementById('searchProduk').addEventListener('input', function() {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableProduk tbody tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
    });
});

function bukaModal(){ document.getElementById('modalProduk').style.display='flex'; }
function tutupModal(){ document.getElementById('modalProduk').style.display='none'; }

function editProduk(id, nama, kategori, harga, harga_beli, stok, fotoUrl) {
    document.getElementById('modalEdit').style.display = 'flex';
    document.getElementById('edit_nama').value       = nama;
    document.getElementById('edit_kategori').value   = kategori;
    document.getElementById('edit_harga').value      = harga;
    document.getElementById('edit_harga_beli').value = harga_beli;
    document.getElementById('edit_stok').value       = stok;
    document.getElementById('formEdit').action       = "/produk/update/" + id;

    document.getElementById('edit_foto').value = '';

    let previewWrap = document.getElementById('fotoPreviewWrap');
    let previewImg  = document.getElementById('fotoPreviewImg');
    if (fotoUrl && fotoUrl !== '') {
        previewImg.src = fotoUrl;
        previewWrap.style.display = 'block';
    } else {
        previewWrap.style.display = 'none';
        previewImg.src = '';
    }
}

document.getElementById('edit_foto').addEventListener('change', function () {
    let file = this.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let previewWrap = document.getElementById('fotoPreviewWrap');
            let previewImg  = document.getElementById('fotoPreviewImg');
            previewImg.src  = e.target.result;
            previewWrap.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function tutupEdit() {
    document.getElementById('modalEdit').style.display = 'none';
}

function toggleSidebar() {
    let s = document.getElementById('sidebar');
    s.style.display = (s.style.display === 'none') ? 'block' : 'none';
}
</script>

</x-app-layout>