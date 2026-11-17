<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bahan</title>
</head>
<body>
    <h1>Data Bahan</h1>

    <a href="{{ route('bahan.create') }}">Tambah Bahan</a>

    <form action="{{ route('supplier.sinkronkan-harga') }}"
          method="POST"
          style="display: inline;">
        @csrf
        <button type="submit">
            Sinkronkan Harga Supplier
        </button>
    </form>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Batas Minimum</th>
                <th>Harga per Satuan</th>
                <th>Harga Diperbarui</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bahans as $bahan)
                <tr>
                    <td>{{ $bahan->nama }}</td>
                    <td>{{ $bahan->satuan_dasar }}</td>
                    <td>{{ $bahan->stok }}</td>
                    <td>{{ $bahan->batas_minimum }}</td>
                    <td>{{ $bahan->harga_per_satuan_dasar ?? '-' }}</td>

                    <td>
                        {{ $bahan->harga_diperbarui_pada
                            ? \Illuminate\Support\Carbon::parse($bahan->harga_diperbarui_pada)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        <a href="{{ route('bahan.edit', $bahan->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('bahan.destroy', $bahan->id) }}"
                              method="POST"
                              style="display: inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data bahan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
