
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Menipis</title>
</head>
<body>
    <h1>Laporan Stok Bahan Menipis</h1>

    <p>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </p>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nama Bahan</th>
                <th>Stok Saat Ini</th>
                <th>Batas Minimum</th>
                <th>Satuan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bahans as $bahan)
                <tr>
                    <td>{{ $bahan->nama }}</td>
                    <td>{{ $bahan->stok }}</td>
                    <td>{{ $bahan->batas_minimum }}</td>
                    <td>{{ $bahan->satuan_dasar }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Tidak ada bahan dengan stok menipis.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
