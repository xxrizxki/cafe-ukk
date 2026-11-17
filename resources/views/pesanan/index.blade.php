
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
</head>
<body>
    <h1>Daftar Pesanan</h1>

    <p>
        <a href="{{ route('pesanan.create') }}">Buat Pesanan Baru</a>
    </p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kasir</th>
                <th>Meja</th>
                <th>Total</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanans as $pesanan)
                <tr>
                    <td>{{ $pesanan->id }}</td>
                    <td>{{ $pesanan->user->name }}</td>
                    <td>{{ $pesanan->nomor_meja ?? '-' }}</td>

                    <td>
                        Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                    </td>

                    <td>{{ $pesanan->metode_bayar }}</td>
                    <td>{{ $pesanan->status }}</td>

                    <td>
                        {{ $pesanan->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td>
                        <a href="{{ route('pesanan.show', $pesanan->id) }}">
                            Lihat Struk
                        </a>

                        @if ($pesanan->status === 'Baru')
                            <form
                                action="{{ route('pesanan.status', $pesanan->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    Proses Pesanan
                                </button>
                            </form>

                            <form
                                action="{{ route('pesanan.cancel', $pesanan->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    Batalkan Pesanan
                                </button>
                            </form>

                        @elseif ($pesanan->status === 'Diproses')
                            <form
                                action="{{ route('pesanan.status', $pesanan->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    Selesaikan Pesanan
                                </button>
                            </form>

                        @else
                            <p>Tidak ada aksi</p>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </p>
</body>
</html>
