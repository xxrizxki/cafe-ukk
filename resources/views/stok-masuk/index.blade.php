<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok Masuk</title>
</head>
<body>
    <h1>Riwayat Stok Masuk</h1>

    <p>
        <a href="{{ route('stok-masuk.create') }}">Tambah Stok Masuk</a>
    </p>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Bahan</th>
                <th>Jumlah Masuk</th>
                <th>Satuan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($stokMasuks as $stokMasuk)
                <tr>
                    <td>{{ $stokMasuk->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $stokMasuk->bahan->nama }}</td>
                    <td>{{ $stokMasuk->jumlah }}</td>
                    <td>{{ $stokMasuk->bahan->satuan_dasar }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada catatan stok masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </p>
</body>
</html>