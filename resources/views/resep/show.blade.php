<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep {{ $menu->nama }}</title>
</head>
<body>
    <h1>Resep: {{ $menu->nama }}</h1>

    <p>
        <a href="{{ route('resep.index') }}">Kembali ke Daftar Resep</a>
    </p>

    <hr>

    <h2>Bahan yang Digunakan</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nama Bahan</th>
                <th>Takaran per Porsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menu->daftarResep as $resep)
                <tr>
                    <td>{{ $resep->bahan->nama }}</td>

                    <td>
                        <form
                            action="{{ route('resep.update', [$menu, $resep]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="hidden"
                                name="bahan_id"
                                value="{{ $resep->bahan_id }}"
                            >

                            <input
                                type="number"
                                name="takaran"
                                value="{{ old('takaran', $resep->takaran) }}"
                                min="0.001"
                                step="0.001"
                                required
                            >

                            {{ $resep->bahan->satuan_dasar }}

                            <button type="submit">Simpan</button>
                        </form>
                    </td>

                    <td>
                        <form
                            action="{{ route('resep.destroy', [$menu, $resep]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada bahan dalam resep ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <h2>Tambah Bahan</h2>

    @if ($bahans->isNotEmpty())
        <form action="{{ route('resep.store', $menu) }}" method="POST">
            @csrf

            <label for="bahan_id">Pilih Bahan:</label>

            <select name="bahan_id" id="bahan_id" required>
                <option value="">-- Pilih Bahan --</option>

                @foreach ($bahans as $bahan)
                    <option value="{{ $bahan->id }}"
                        @selected(old('bahan_id') == $bahan->id)>
                        {{ $bahan->nama }} ({{ $bahan->satuan_dasar }})
                    </option>
                @endforeach
            </select>

            <br><br>

            <label for="takaran">Takaran per Porsi:</label>
            <input
                type="number"
                name="takaran"
                id="takaran"
                value="{{ old('takaran') }}"
                min="0.001"
                step="0.001"
                required
            >

            <br><br>

            <button type="submit">Tambah Bahan</button>
        </form>
    @else
        <p>Semua bahan yang tersedia sudah digunakan dalam resep ini.</p>
    @endif

    @if ($errors->any())
        <div>
            <h3>Terjadi Kesalahan:</h3>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
</body>
</html>