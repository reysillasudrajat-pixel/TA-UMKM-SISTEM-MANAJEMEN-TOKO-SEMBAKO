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

.content { flex:1; padding:25px; overflow-y:auto; }

.header-user {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap: 12px;
}

/* SEARCH - samakan dengan produk & transaksi */
.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    flex: 1;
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
}

.search-box::placeholder { color: #aaa; }
.search-box:focus { border-color: #FF5D8F; box-shadow: 0 0 0 3px rgba(255,93,143,0.2); }

.btn-tambah-user {
    background: linear-gradient(135deg,#FF5D8F,#FF87AB);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    height: 46px;
}
.btn-tambah-user:hover { opacity: 0.88; }

/* TABEL BOX - bisa scroll hanya di dalam kotaknya */
.table-box {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(255,93,143,0.1);
    height: calc(100vh - 200px);
    overflow-y: auto;
}

.table-box::-webkit-scrollbar { width: 6px; }
.table-box::-webkit-scrollbar-thumb {
    background: #FF5D8F;
    border-radius: 10px;
}

table { width:100%; border-collapse: separate; border-spacing: 0 10px; }

th {
    color: #FF5D8F !important;
    font-weight: 600;
    font-size: 13px;
    text-align: left;
    padding: 10px 16px;
    border-bottom: 2px solid #FFD6E7;
    position: sticky;
    top: 0;
    background: white;
    z-index: 1;
}

td {
    color: #444 !important;
    padding: 16px;
    font-size: 14px;
    vertical-align: middle;
    background: white;
    border-top: 1px solid #FFE4EE;
    border-bottom: 1px solid #FFE4EE;
}

td:first-child {
    border-left: 3px solid #FF87AB;
    border-radius: 10px 0 0 10px;
    color: #FF5D8F !important;
    font-size: 18px;
    font-weight: 800;
    width: 50px;
    text-align: center;
}

td:last-child {
    border-right: 1px solid #FFE4EE;
    border-radius: 0 10px 10px 0;
}

tr:hover td {
    background: #FFF5F8;
}

.badge-admin {
    background: #F3E8FF;
    color: #7000D0 !important;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.badge-kasir {
    background: #E8F0FF;
    color: #0070D0 !important;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.btn-edit {
    background: white;
    color: #FF5D8F;
    border: 1.5px solid #FFD6E7;
    padding: 7px 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
}
.btn-edit:hover { background: #FF5D8F; color: white; border-color: #FF5D8F; }

.btn-hapus {
    background: white;
    color: #e53e3e;
    border: 1.5px solid #FFC0C0;
    padding: 7px 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
}
.btn-hapus:hover { background: #e53e3e; color: white; border-color: #e53e3e; }

.modal-overlay {
    display:none;
    position:fixed; top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.45);
    z-index:999;
    justify-content:center;
    align-items:center;
}
.modal-overlay.show { display:flex; }

.modal-box {
    background:white;
    width:440px;
    border-radius:16px;
    padding:28px;
    box-shadow:0 10px 40px rgba(0,0,0,0.2);
    animation: slideUp 0.25s ease;
}
@keyframes slideUp {
    from { transform:translateY(30px); opacity:0; }
    to   { transform:translateY(0);    opacity:1; }
}

.modal-title { font-size:18px; font-weight:700; color:#333; margin-bottom:6px; }
.modal-sub   { font-size:13px; color:#aaa; margin-bottom:20px; }

.form-group { margin-bottom:15px; }
.form-group label {
    display:block; font-size:13px;
    font-weight:600; color:#555; margin-bottom:5px;
}
.form-group input,
.form-group select {
    width:100%; padding:9px 12px;
    border:1.5px solid #e0e0e0;
    border-radius:8px; font-size:14px;
    color:#333; outline:none;
    transition:border 0.2s; box-sizing:border-box;
}
.form-group input:focus,
.form-group select:focus { border-color:#FF87AB; }

.modal-actions { display:flex; gap:10px; margin-top:20px; }
.btn-simpan {
    flex:1;
    background:linear-gradient(135deg,#FF5D8F,#FF87AB);
    color:white; border:none;
    padding:11px; border-radius:10px;
    font-size:14px; font-weight:600;
    cursor:pointer; transition:opacity 0.2s;
}
.btn-simpan:hover { opacity:0.88; }
.btn-batal {
    background:#f5f5f5; color:#666;
    border:none; padding:11px 20px;
    border-radius:10px; font-size:14px; cursor:pointer;
}
.btn-batal:hover { background:#ebebeb; }

.alert {
    padding:12px 18px; border-radius:10px;
    margin-bottom:16px; font-size:14px; font-weight:500;
}
.alert-success { background:#d4f8e8; color:#00a86b; border:1px solid #b0eecf; }
.alert-error   { background:#ffd6d6; color:#d00000; border:1px solid #f8b4b4; }

.pass-hint { font-size:11px; color:#aaa; margin-top:3px; }

.modal-confirm .modal-box { width:360px; text-align:center; }
.modal-confirm .icon-hapus { font-size:48px; color:#e53e3e; margin-bottom:12px; }
</style>

<div class="min-h-screen flex flex-col">

<!-- NAVBAR -->
<div class="navbar flex justify-between items-center px-6 py-4">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
            style="background:#FF5D8F; padding:8px 12px; border-radius:8px;">☰</button>
        <h1 class="text-xl font-bold">Mine Store</h1>
    </div>
    <div>{{ auth()->user()->username }}</div>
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

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $err)
                    <div><i class="bi bi-exclamation-circle-fill"></i> {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <!-- SEARCH & TAMBAH -->
        <div class="header-user">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" id="searchUser" class="search-box" placeholder="Cari user berdasarkan nama, email, username...">
            </div>
            <button class="btn-tambah-user" onclick="bukaModalTambah()">
                <i class="bi bi-person-plus-fill"></i> Tambah User
            </button>
        </div>

        <!-- TABEL - scroll hanya di dalam kotak -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><b>{{ $u->name }}</b></td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->username }}</td>
                        <td style="letter-spacing:2px; color:#aaa;">••••••••</td>
                        <td>
                            @if($u->role == 'admin')
                                <span class="badge-admin">Admin</span>
                            @else
                                <span class="badge-kasir">Kasir</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:6px;">
                            <button class="btn-edit"
                                onclick="bukaModalEdit(
                                    {{ $u->id }},
                                    '{{ addslashes($u->name) }}',
                                    '{{ $u->email }}',
                                    '{{ $u->username }}',
                                    '{{ $u->role }}'
                                )">
                                <i class="bi bi-pencil-fill"></i>
                            </button>

                            @if($u->id != auth()->id())
                                <button class="btn-hapus"
                                    onclick="bukaKonfirmasiHapus({{ $u->id }}, '{{ addslashes($u->name) }}')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            @else
                                <button class="btn-hapus" disabled
                                    title="Tidak bisa hapus akun sendiri"
                                    style="opacity:0.4; cursor:not-allowed;">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:#aaa; padding:40px;">
                            <i class="bi bi-people" style="font-size:32px;"></i>
                            <p style="margin-top:8px;">Belum ada user terdaftar</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-title"><i class="bi bi-person-plus-fill" style="color:#FF5D8F;"></i> Tambah User Baru</div>
        <div class="modal-sub">Isi form berikut untuk menambahkan pengguna baru</div>

        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Contoh: Budi Santoso" required value="{{ old('name') }}">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Contoh: budi@gmail.com" required value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Contoh: budi123" required value="{{ old('username') }}">
            </div>
            <div class="form-group">
                <label>Password</label>
                <div style="position:relative;">
                    <input type="password" id="tambah_password" name="password" placeholder="Minimal 6 karakter" required style="padding-right:40px;">
                    <button type="button" onclick="togglePass('tambah_password','eye_tambah')"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#aaa;">
                        <i id="eye_tambah" class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin"  {{ old('role') == 'admin'  ? 'selected' : '' }}>Admin</option>
                    <option value="kasir"  {{ old('role') == 'kasir'  ? 'selected' : '' }}>Kasir</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn-simpan">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <button type="button" class="btn-batal" onclick="tutupModalTambah()">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-title"><i class="bi bi-pencil-fill" style="color:#FF5D8F;"></i> Edit User</div>
        <div class="modal-sub">Ubah data pengguna di bawah ini</div>

        <form id="formEdit" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" id="edit_name" name="name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="edit_email" name="email" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="edit_username" name="username" required>
            </div>
            <div class="form-group">
                <label>Password Lama</label>
                <div style="position:relative;">
                    <input type="password" id="edit_password_lama" name="password_lama" placeholder="Masukkan password lama" style="padding-right:40px;">
                    <button type="button" onclick="togglePass('edit_password_lama','eye1')" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#aaa;">
                        <i id="eye1" class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label>Password Baru</label>
                <div style="position:relative;">
                    <input type="password" id="edit_password_baru" name="password" placeholder="Masukkan password baru" style="padding-right:40px;">
                    <button type="button" onclick="togglePass('edit_password_baru','eye2')" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#aaa;">
                        <i id="eye2" class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="pass-hint">* Isi keduanya jika ingin mengganti password</div>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select id="edit_role" name="role" required>
                    <option value="admin">Admin</option>
                    <option value="kasir">Kasir</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn-simpan">
                    <i class="bi bi-check-lg"></i> Update
                </button>
                <button type="button" class="btn-batal" onclick="tutupModalEdit()">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="modalHapus" class="modal-overlay modal-confirm">
    <div class="modal-box">
        <div class="icon-hapus"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="modal-title">Hapus User?</div>
        <p style="color:#666; font-size:14px; margin:8px 0 20px;">
            Yakin ingin menghapus user <b id="hapus_nama"></b>?<br>
            Data yang sudah dihapus tidak bisa dikembalikan.
        </p>
        <form id="formHapus" method="GET">
            <div class="modal-actions" style="justify-content:center;">
                <button type="submit"
                    style="background:#e53e3e; color:white; border:none;
                           padding:10px 24px; border-radius:10px;
                           font-size:14px; font-weight:600; cursor:pointer;">
                    <i class="bi bi-trash-fill"></i> Ya, Hapus
                </button>
                <button type="button" class="btn-batal" onclick="tutupModalHapus()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('searchUser').addEventListener('keyup', function() {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
    });
});

function bukaModalTambah()  { document.getElementById('modalTambah').classList.add('show'); }
function tutupModalTambah() { document.getElementById('modalTambah').classList.remove('show'); }

function bukaModalEdit(id, name, email, username, role) {
    document.getElementById('edit_name').value     = name;
    document.getElementById('edit_email').value    = email;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_role').value     = role;
    document.getElementById('formEdit').action     = '/user/update/' + id;
    document.getElementById('modalEdit').classList.add('show');
}
function tutupModalEdit() { document.getElementById('modalEdit').classList.remove('show'); }

function bukaKonfirmasiHapus(id, nama) {
    document.getElementById('hapus_nama').textContent = nama;
    document.getElementById('formHapus').action       = '/user/delete/' + id;
    document.getElementById('modalHapus').classList.add('show');
}
function tutupModalHapus() { document.getElementById('modalHapus').classList.remove('show'); }

function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar.style.width === "0px") {
        sidebar.style.width = "230px";
    } else {
        sidebar.style.width = "0px";
    }
}

@if($errors->any())
    bukaModalTambah();
@endif

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) overlay.classList.remove('show');
    });
});
</script>

</x-app-layout>