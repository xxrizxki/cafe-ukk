<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Stok Masuk</title>
</head>
<body>
    <h1>Tambah Stok Masuk</h1>

    <form action="{{ route('stok-masuk.store') }}" method="POST">
        @csrf

        <div>
            <label for="tanggal">Tanggal:</label>
            <input
                type="date"
                name="tanggal"
                id="tanggal"
                value="{{ old('tanggal', date('Y-m-d')) }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="bahan_id">Bahan:</label>
            <select name="bahan_id" id="bahan_id" required>
                <option value="">-- Pilih Bahan --</option>

                @foreach ($bahans as $bahan)
                    <option
                        value="{{ $bahan->id }}"
                        @selected(old('bahan_id') == $bahan->id)
                    >
                        {{ $bahan->nama }} ({{ $bahan->satuan_dasar }})
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="jumlah">Jumlah Masuk:</label>
            <input
                type="number"
                name="jumlah"
                id="jumlah"
                value="{{ old('jumlah') }}"
                min="0.001"
                step="0.001"
                required
            >
        </div>

        <br>

        <button type="submit">Simpan Stok Masuk</button>
    </form>

    @if ($errors->any())
        <div>
            <h3>Terjadi Kesalahan:</h3>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <p>
        <a href="{{ route('stok-masuk.index') }}">Kembali</a>
    </p>
</body>
</html>