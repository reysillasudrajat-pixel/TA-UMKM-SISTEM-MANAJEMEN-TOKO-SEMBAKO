<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'DejaVu Sans', sans-serif;
    font-size: 11px;
    color: #333;
    padding: 14px;
    width: 226px;
}

.header {
    text-align: center;
    margin-bottom: 8px;
}

.header h2 {
    font-size: 12px;
    color: #FF5D8F;
    letter-spacing: 2px;
    font-weight: 700;
}

.header p {
    font-size: 10px;
    color: #aaa;
    margin-top: 2px;
}

.divider {
    border: none;
    border-top: 1px dashed #ffb6c1;
    margin: 6px 0;
}

table {
    width: 100%;
    font-size: 10px;
    border-collapse: collapse;
}

table th {
    color: #aaa;
    font-size: 9px;
    text-transform: uppercase;
    padding-bottom: 4px;
    border-bottom: 1px dashed #ffb6c1;
}

table th:first-child,
table td:first-child { text-align: left; }

table th:nth-child(2),
table td:nth-child(2) { text-align: center; }

table th:last-child,
table td:last-child { text-align: right; }

table td { padding: 4px 0; }

.info-table {
    width: 100%;
    font-size: 10px;
}

.info-table td { padding: 2px 0; }

.info-table td:last-child { text-align: right; }

.total-val {
    color: #FF5D8F;
    font-weight: 700;
    font-size: 12px;
}

.footer {
    text-align: center;
    margin-top: 8px;
    color: #FF5D8F;
    font-size: 10px;
}

.footer small {
    color: #aaa;
    font-size: 9px;
}
</style>
</head>
<body>

<div class="header">
    <h2>♥ MINI STORE ♥</h2>
    <p>ID Struk : {{ $transaksi->id }}</p>
    <p>No : TRX-{{ str_pad($transaksi->id, 4, '0', STR_PAD_LEFT) }}</p>
    <p>Kasir : {{ $transaksi->user->username ?? '-' }}</p>
</div>

<hr class="divider">

<table>
    <thead>
        <tr>
            <th>ITEM</th>
            <th>QTY</th>
            <th>TOTAL</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksi->detailTransaksi as $d)
        <tr>
            <td>{{ $d->produk->nama_produk ?? '-' }}</td>
            <td style="text-align:center;">{{ $d->jumlah }}</td>
            <td style="text-align:right;">{{ number_format($d->subtotal) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr class="divider">

@php
    $subtotal = $transaksi->detailTransaksi->sum('subtotal');
    $ppn = $transaksi->total_harga - $subtotal;
@endphp

<table class="info-table">
    <tr>
        <td>Subtotal</td>
        <td style="text-align:right;">{{ number_format($subtotal) }}</td>
    </tr>
    <tr>
        <td>PPN (10%)</td>
        <td style="text-align:right;">{{ number_format($ppn) }}</td>
    </tr>
</table>

<hr class="divider">

<table class="info-table">
    <tr>
        <td><b>TOTAL</b></td>
        <td style="text-align:right;" class="total-val">{{ number_format($transaksi->total_harga) }}</td>
    </tr>
    <tr>
        <td>Bayar</td>
        <td style="text-align:right;">{{ number_format($transaksi->bayar) }}</td>
    </tr>
    <tr>
        <td>Kembali</td>
        <td style="text-align:right;">{{ number_format($transaksi->kembalian) }}</td>
    </tr>
</table>

<hr class="divider">

<div class="footer">
    <p>Terima Kasih! ♥</p>
    <small>Semoga harimu menyenangkan!</small>
</div>

</body>
</html>