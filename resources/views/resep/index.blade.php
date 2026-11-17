<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep</title>
</head>
<body>
    <h1>Kelola Resep Menu</h1>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Jumlah Bahan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->nama }}</td>
                    <td>{{ $menu->daftar_resep_count }} bahan</td>
                    <td>
                        <a href="{{ route('resep.show', $menu) }}">
                            Kelola Resep
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </p>
</body>
</html>
