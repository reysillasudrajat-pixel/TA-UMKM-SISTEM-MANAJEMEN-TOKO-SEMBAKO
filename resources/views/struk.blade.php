<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk Pembelian</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    background: linear-gradient(135deg, #FFA6C1, #FF87AB);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', sans-serif;
    padding: 30px;
}

.struk {
    background: white;
    width: 340px;
    border-radius: 20px;
    padding: 28px 24px;
    box-shadow: 0 10px 40px rgba(255, 93, 143, 0.25);
}

.struk-header {
    text-align: center;
    margin-bottom: 16px;
}

.struk-header img.logo {
    width: 80px;
    margin-bottom: 6px;
}

.struk-header img.bag {
    width: 50px;
    position: absolute;
    right: 24px;
    top: 24px;
}

.struk-header h2 {
    font-size: 13px;
    letter-spacing: 3px;
    color: #FF5D8F;
    font-weight: 700;
    margin-bottom: 4px;
}

.struk-header p {
    font-size: 12px;
    color: #aaa;
}

.divider {
    border: none;
    border-top: 1.5px dashed #ffb6c1;
    margin: 12px 0;
}

.struk-info {
    font-size: 12px;
    color: #555;
    margin-bottom: 10px;
}

.struk-info span {
    float: right;
    color: #333;
    font-weight: 600;
}

table {
    width: 100%;
    font-size: 12px;
    color: #333;
    margin-bottom: 10px;
}

table th {
    color: #aaa;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    padding-bottom: 6px;
}

table th:last-child,
table td:last-child { text-align: right; }

table th:nth-child(2),
table td:nth-child(2) { text-align: center; }

table td { padding: 5px 0; }

.subtotal-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #555;
    margin: 3px 0;
}

.total-row {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    font-weight: 700;
    color: #333;
    margin: 8px 0;
}

.total-val {
    background: #fff0f5;
    color: #FF5D8F;
    padding: 4px 14px;
    border-radius: 20px;
    font-weight: 700;
}

.bayar-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #555;
    margin: 3px 0;
}

.struk-footer {
    text-align: center;
    margin-top: 14px;
}

.struk-footer img {
    width: 55px;
    margin-bottom: 6px;
}

.struk-footer p {
    font-size: 12px;
    color: #FF5D8F;
    font-weight: 700;
}

.struk-footer small {
    font-size: 11px;
    color: #aaa;
}

.btn-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-back {
    flex: 1;
    padding: 10px;
    background: white;
    border: 1.5px solid #ddd;
    border-radius: 10px;
    font-size: 13px;
    color: #555;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
}

.btn-pdf {
    flex: 1;
    padding: 10px;
    background: linear-gradient(135deg, #FF5D8F, #FF87AB);
    border: none;
    border-radius: 10px;
    font-size: 13px;
    color: white;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    font-weight: 600;
}
</style>
</head>
<body>

<div class="struk" style="position:relative;">

    <!-- HEADER -->
    <div class="struk-header">
        <img class="logo" src="https://i.pinimg.com/736x/43/d7/27/43d7272f26f6b229282c0c21db2e6b8b.jpg" style="border-radius:50%;">
        <h2>♥ MINE STORE ♥</h2>
        <p>ID Struk : {{ $transaksi->id }}</p>
        <p>No &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: TRX-{{ str_pad($transaksi->id, 4, '0', STR_PAD_LEFT) }}</p>
        <p>Kasir &nbsp;&nbsp;&nbsp;: {{ $transaksi->user->username ?? '-' }}</p>
    </div>

    <hr class="divider">

    <!-- ITEMS -->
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

    <!-- SUBTOTAL -->
    @php
        $subtotal = $transaksi->detailTransaksi->sum('subtotal');
        $ppn = $transaksi->total_harga - $subtotal;
    @endphp

    <div class="subtotal-row">
        <span>Subtotal</span>
        <span>{{ number_format($subtotal) }}</span>
    </div>
    <div class="subtotal-row">
        <span>PPN (10%)</span>
        <span>{{ number_format($ppn) }}</span>
    </div>

    <hr class="divider">

    <div class="total-row">
        <span>TOTAL</span>
        <span class="total-val">{{ number_format($transaksi->total_harga) }}</span>
    </div>

    <div class="bayar-row">
        <span>Bayar</span>
        <span>{{ number_format($transaksi->bayar) }}</span>
    </div>
    <div class="bayar-row">
        <span>Kembali</span>
        <span>{{ number_format($transaksi->kembalian) }}</span>
    </div>

    <hr class="divider">

    <!-- FOOTER -->
    <div class="struk-footer">
        <p>Terima Kasih! ♥</p>
        <small>Semoga harimu menyenangkan!</small>
    </div>

    <!-- TOMBOL -->
    <div class="btn-group">
        <a href="{{ route('dashboard') }}" class="btn-back">← Kembali</a>
        <a href="{{ route('struk.pdf', $transaksi->id) }}" class="btn-pdf">
            ↓ Download PDF
        </a>
    </div>

</div>

</body>
</html>