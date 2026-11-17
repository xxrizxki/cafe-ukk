
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan HPP dan Margin</title>
</head>
<body>
    <h1>Laporan HPP dan Margin Menu</h1>

    <p>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </p>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga Jual</th>
                <th>HPP</th>
                <th>Margin</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->nama }}</td>

                    <td>
                        Rp{{ number_format($menu->harga_jual, 0, ',', '.') }}
                    </td>

                    <td>
                        @if ($menu->hpp !== null)
                            Rp{{ number_format($menu->hpp, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        @if ($menu->margin !== null)
                            Rp{{ number_format($menu->margin, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $menu->status_hpp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
