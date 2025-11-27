<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
            border: 1px solid #000;
        }
        .header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .line {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }
        .item {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        .total {
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        @media print {
            body {
                width: 100%;
                border: none;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        PHONE HUB
        <br>
        Jl. KOPO BIHBUL
        <br>
        Telp: 08123456789
    </div>
    <div class="line"></div>
    <div class="item">
        <span>Tanggal:</span>
        <span>{{ $penjualan->tanggal }}</span>
    </div>
    <div class="item">
        <span>Admin:</span>
        <span>{{ $penjualan->user->name }}</span>
    </div>
    <div class="line"></div>
    <div class="item">
        <span>Barang:</span>
        <span>{{ $penjualan->barang->nama_barang }}</span>
    </div>
    <div class="item">
        <span>Harga:</span>
        <span>Rp {{ number_format($penjualan->harga, 0, ',', '.') }}</span>
    </div>
    <div class="item">
        <span>Jumlah:</span>
        <span>{{ $penjualan->jumlah }}</span>
    </div>
    <div class="item">
        <span>Total:</span>
        <span>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
    </div>
    <div class="item">
        <span>Diskon:</span>
        <span>{{ $penjualan->diskon }}%</span>
    </div>
      <!-- Menambahkan Metode Pembayaran -->
    <div class="item">
        <span>Metode Pembayaran:</span>
        <span>
            @if($penjualan->metode_pembayaran == 'transfer_bank')
                Transfer Bank
            @elseif($penjualan->metode_pembayaran == 'transfer_ewallet')
                Transfer E-Wallet
            @elseif($penjualan->metode_pembayaran == 'tunai')
                Tunai
            @else
                N/A
            @endif
        </span>
    </div>




    <div class="item total">
        <span>Subtotal:</span>
        <span>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</span>
    </div>
    <div class="line"></div>

    <div style="text-align: center; margin-top: 10px;">
        Terima Kasih Atas Kunjungannya
    </div>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
