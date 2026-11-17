
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Menu</title>
</head>
<body>
    <h1>Laporan Penjualan Per Menu</h1>

    <p>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </p>

    <form action="{{ route('laporan.penjualan-menu') }}" method="GET">
        <label>Tanggal Mulai</label>
        <input
            type="date"
            name="tanggal_mulai"
            value="{{ $tanggalMulai }}"
        >

        <label>Tanggal Selesai</label>
        <input
            type="date"
            name="tanggal_selesai"
            value="{{ $tanggalSelesai }}"
        >

        <button type="submit">Tampilkan Laporan</button>
    </form>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <h3>
        Periode: {{ $tanggalMulai }} sampai {{ $tanggalSelesai }}
    </h3>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Total Terjual</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($penjualans as $penjualan)
                <tr>
                    <td>{{ $penjualan->menu->nama }}</td>
                    <td>{{ $penjualan->total_terjual }}</td>
                    <td>
                        Rp{{ number_format($penjualan->total_pendapatan, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
