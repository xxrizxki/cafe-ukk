
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan</title>
</head>
<body>
    <h1>Buat Pesanan</h1>

    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf

        <p>
            <label>Nomor Meja (opsional)</label><br>
            <input type="number" name="nomor_meja" min="1" max="10">
        </p>

        <p>
            <label>Metode Pembayaran</label><br>
            <select name="metode_bayar" required>
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
            </select>
        </p>

        <h3>Pilih Menu</h3>

        @foreach ($menus as $menu)
            <div>
                <strong>{{ $menu->nama }}</strong>
                — Rp{{ number_format($menu->harga_jual, 0, ',', '.') }}
                — {{ $menu->status_ketersediaan }}

                @if ($menu->bisa_dipesan)
                    <input
                        type="checkbox"
                        class="pilih-menu"
                        data-menu-id="{{ $menu->id }}"
                    >

                    <label>Jumlah:</label>
                    <input
                        type="number"
                        class="jumlah-menu"
                        data-menu-id="{{ $menu->id }}"
                        min="1"
                        value="1"
                        disabled
                    >
                @else
                    <span> (Tidak bisa dipesan)</span>
                @endif
            </div>
            <hr>
        @endforeach

        <button type="submit">Buat Pesanan</button>
    </form>

    <p>
        <a href="{{ route('pesanan.index') }}">Kembali</a>
    </p>

    <script>
        document.querySelectorAll('.pilih-menu').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const id = this.dataset.menuId;
                const jumlah = document.querySelector(
                    '.jumlah-menu[data-menu-id="' + id + '"]'
                );

                jumlah.disabled = !this.checked;
            });
        });

        document.querySelector('form').addEventListener('submit', function () {
            let index = 0;

            document.querySelectorAll('.pilih-menu:checked').forEach(function (checkbox) {
                const id = checkbox.dataset.menuId;
                const jumlah = document.querySelector(
                    '.jumlah-menu[data-menu-id="' + id + '"]'
                );

                const menuInput = document.createElement('input');
                menuInput.type = 'hidden';
                menuInput.name = 'items[' + index + '][menu_id]';
                menuInput.value = id;

                const jumlahInput = document.createElement('input');
                jumlahInput.type = 'hidden';
                jumlahInput.name = 'items[' + index + '][jumlah]';
                jumlahInput.value = jumlah.value;

                checkbox.form.appendChild(menuInput);
                checkbox.form.appendChild(jumlahInput);

                index++;
            });
        });
    </script>
</body>
</html>
