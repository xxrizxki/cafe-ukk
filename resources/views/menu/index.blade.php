
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu</title>
</head>
<body>
    <h1>Daftar Menu</h1>

    @if (auth()->user()->role === 'manajer')
        <a href="{{ route('menu.create') }}">Tambah Menu</a>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga Jual</th>
                <th>Status</th>
                @if (auth()->user()->role === 'manajer')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->nama }}</td>
                    <td>Rp {{ number_format($menu->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $menu->is_aktif ? 'Aktif' : 'Nonaktif' }}</td>

                    @if (auth()->user()->role === 'manajer')
                        <td>
                            <a href="{{ route('menu.edit', $menu) }}">Edit</a>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('dashboard') }}">Kembali ke Dashboard</a></p>
</body>
</html>
