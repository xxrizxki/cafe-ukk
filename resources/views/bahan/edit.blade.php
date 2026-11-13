<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan</title>
</head>
<body>
    <h1>Edit Bahan</h1>

    <a href="{{ route('bahan.index') }}">Kembali</a>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bahan.update', $bahan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Bahan</label>
            <input type="text" name="nama"
                   value="{{ old('nama', $bahan->nama) }}"
                   required>
        </div>

        <div>
            <label>Satuan dasar</label>
            <input type="text" name="satuan_dasar"
                   value="{{ old('satuan_dasar', $bahan->satuan_dasar) }}"
                   maxlength="3" required>
        </div>

        <div>
            <label>Stok</label>
            <input type="number" name="stok"
                   value="{{ old('stok', $bahan->stok) }}"
                   min="0" step="0.001" required>
        </div>

        <div>
            <label>Batas Minimum</label>
            <input type="number" name="batas_minimum"
                   value="{{ old('batas_minimum', $bahan->batas_minimum) }}"
                   min="0" step="0.001" required>
        </div>

        <div>
            <label>Harga per Satuan Dasar</label>
            <input type="number" name="harga_per_satuan_dasar"
                   value="{{ old('harga_per_satuan_dasar', $bahan->harga_per_satuan_dasar) }}"
                   min="0" step="0.0001">
        </div>

        <button type="submit">Update Bahan</button>
    </form>
</body>
</html>