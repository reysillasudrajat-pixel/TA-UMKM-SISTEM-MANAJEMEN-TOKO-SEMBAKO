<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
body { font-family:sans-serif; font-size:13px; color:#333; margin:20px; }
h1 { font-size:18px; font-weight:800; color:#FF5D8F; margin:0 0 4px; }
p { margin:0 0 20px; color:#888; font-size:12px; }
table { width:100%; border-collapse:collapse; margin-bottom:20px; }
th { background:#FF5D8F; color:white; padding:8px 10px; font-size:12px; text-align:left; }
td { padding:8px 10px; border-bottom:1px solid #FFE0EC; font-size:12px; }
.section-title { font-size:14px; font-weight:700; color:#FF5D8F; margin:16px 0 8px; }
</style>
</head>
<body>

<h1>Laporan Keuangan — Mine Store</h1>
<p>Periode: {{ \Carbon\Carbon::parse($keuanganMulai)->format('d M Y') }} — {{ \Carbon\Carbon::parse($keuanganAkhir)->format('d M Y') }}</p>

<table>
    <tr>
        <td style="background:#d4edda;color:#155724;padding:12px 16px;width:33%;">
            <b style="font-size:15px;">Rp {{ number_format($totalPemasukanSemua,0,',','.') }}</b>
            <span style="font-size:11px;display:block;margin-top:2px;">Total Pemasukan</span>
        </td>
        <td style="background:#FFE0E0;color:#CC0000;padding:12px 16px;width:33%;">
            <b style="font-size:15px;">Rp {{ number_format($totalPengeluaran,0,',','.') }}</b>
            <span style="font-size:11px;display:block;margin-top:2px;">Total Pengeluaran</span>
        </td>
        <td style="background:#FFF0F5;color:#FF5D8F;padding:12px 16px;width:33%;">
            <b style="font-size:15px;">Rp {{ number_format($saldo,0,',','.') }}</b>
            <span style="font-size:11px;display:block;margin-top:2px;">Saldo Bersih</span>
        </td>
    </tr>
</table>

<div class="section-title">Pemasukan Lain</div>
<table>
    <thead>
        <tr>
            <th style="background:#dc3545;">#</th>
            <th style="background:#dc3545;">Tanggal</th>
            <th style="background:#dc3545;">Kategori</th>
            <th style="background:#dc3545;">Nominal</th>
            <th style="background:#dc3545;">Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pemasukan as $i => $p)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
            <td>{{ $p->kategori }}</td>
            <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
            <td>{{ $p->catatan ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:#aaa;">Tidak ada data</td></tr>
        @endforelse
        <tr style="background:#d4edda;">
            <td colspan="3" style="font-weight:700;color:#155724;">Total</td>
            <td style="font-weight:700;color:#155724;">Rp {{ number_format($totalPemasukan,0,',','.') }}</td>
            <td></td>
        </tr>
    </tbody>
</table>

<div class="section-title">Pengeluaran</div>
<table>
    <thead>
        <tr>
            <th style="background:linear-gradient(135deg,#dc3545,#e74c3c);">#</th>
            <th style="background:linear-gradient(135deg,#dc3545,#e74c3c);">Tanggal</th>
            <th style="background:linear-gradient(135deg,#dc3545,#e74c3c);">Kategori</th>
            <th style="background:linear-gradient(135deg,#dc3545,#e74c3c);">Nominal</th>
            <th style="background:linear-gradient(135deg,#dc3545,#e74c3c);">Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pengeluaran as $i => $p)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
            <td>{{ $p->kategori }}</td>
            <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
            <td>{{ $p->catatan ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:#aaa;">Tidak ada data</td></tr>
        @endforelse
        <tr style="background:#FFE0E0;">
            <td colspan="3" style="font-weight:700;color:#CC0000;">Total</td>
            <td style="font-weight:700;color:#CC0000;">Rp {{ number_format($totalPengeluaran,0,',','.') }}</td>
            <td></td>
        </tr>
    </tbody>
</table>

<p style="margin-top:30px;font-size:11px;color:#aaa;text-align:right;">
    Dicetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}
</p>

</body>
</html>