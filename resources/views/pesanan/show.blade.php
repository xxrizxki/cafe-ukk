
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan #{{ $pesanan->id }}</title>
</head>
<body>
    <h1>STRUK PESANAN</h1>
    <h2>KAFE</h2>

    <hr>

    <p>Nomor Pesanan: #{{ $pesanan->id }}</p>
    <p>Kasir: {{ $pesanan->user->name }}</p>
    <p>Nomor Meja: {{ $pesanan->nomor_meja ?? '-' }}</p>
    <p>Tanggal: {{ $pesanan->created_at->format('d-m-Y H:i') }}</p>
    <p>Metode Bayar: {{ $pesanan->metode_bayar }}</p>
    <p>Status: {{ $pesanan->status }}</p>

    <hr>

    <h3>Rincian Pesanan</h3>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pesanan->daftarItem as $item)
                <tr>
                    <td>{{ $item->menu->nama }}</td>
                    <td>{{ $item->jumlah }}</td>

                    <td>
                        Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <p>
        Subtotal:
        Rp{{ number_format($pesanan->subtotal, 0, ',', '.') }}
    </p>

    <p>
        Biaya Service (5%):
        Rp{{ number_format($pesanan->biaya_service, 0, ',', '.') }}
    </p>

    <p>
        Pajak (10%):
        Rp{{ number_format($pesanan->pajak, 0, ',', '.') }}
    </p>

    <h3>
        Total:
        Rp{{ number_format($pesanan->total, 0, ',', '.') }}
    </h3>

    <hr>

    <p>Terima kasih telah berkunjung!</p>

    <button onclick="window.print()">Cetak Struk</button>

    <p>
        <a href="{{ route('pesanan.index') }}">
            Kembali ke Daftar Pesanan
        </a>
    </p>
</body>
</html>
