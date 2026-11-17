
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
</head>
<body>
    <h1>Tambah Menu</h1>

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('menu.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Menu</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                required
            >
        </div>

        <div>
            <label>Harga Jual</label>
            <input
                type="number"
                name="harga_jual"
                value="{{ old('harga_jual') }}"
                min="0"
                step="0.01"
                required
            >
        </div>

        <div>
            <input type="hidden" name="is_aktif" value="0">

            <label>
                <input
                    type="checkbox"
                    name="is_aktif"
                    value="1"
                    {{ old('is_aktif', '1') == '1' ? 'checked' : '' }}
                >
                Menu Aktif
            </label>
        </div>

        <button type="submit">Simpan Menu</button>
    </form>

    <p><a href="{{ route('menu.index') }}">Kembali</a></p>
</body>
</html>
