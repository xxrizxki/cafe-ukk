@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('page-title', 'Buat Pesanan')

@section('page-description', 'Pilih menu dan masukkan jumlah pesanan pelanggan.')

@section('content')
<style>
    .order-card {
        padding: 22px;
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .section-title {
        margin: 0 0 18px;
        color: #171717;
        font-size: 16px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
        box-sizing: border-box;
    }

    .menu-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .menu-item {
        padding: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .menu-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .menu-name {
        color: #171717;
        font-size: 14px;
        font-weight: 700;
    }

    .menu-price {
        margin-top: 6px;
        color: #525252;
        font-size: 13px;
    }

    .menu-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-available {
        background: #f0fdf4;
        color: #15803d;
    }

    .status-unavailable {
        background: #fef2f2;
        color: #b91c1c;
    }

    .status-inactive {
        background: #f3f4f6;
        color: #525252;
    }

    .menu-select {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        color: #404040;
        font-size: 13px;
    }

    .quantity-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 12px;
    }

    .quantity-group label {
        color: #737373;
        font-size: 12px;
    }

    .quantity-input {
        width: 100%;
        max-width: 130px;
        padding: 9px 10px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: 13px;
    }

    .menu-disabled {
        color: #a3a3a3;
        font-size: 12px;
        margin-top: 15px;
    }

    .form-error {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn {
        padding: 11px 17px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-primary {
        background: #171717;
        color: #fff;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #404040;
    }

    @media (max-width: 650px) {
        .form-grid,
        .menu-list {
            grid-template-columns: 1fr;
        }
    }
</style>

@if ($errors->any())
    <div class="form-error">
        <strong>Pesanan belum berhasil dibuat:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pesanan.store') }}" method="POST">
    @csrf

    <div class="order-card">
        <h3 class="section-title">Informasi Pesanan</h3>

        <div class="form-grid">
            <div class="form-group">
                <label for="nomor_meja">Nomor Meja (Opsional)</label>
                <input
                    type="number"
                    id="nomor_meja"
                    name="nomor_meja"
                    class="form-control"
                    value="{{ old('nomor_meja') }}"
                    min="1"
                    max="10"
                    placeholder="1 - 10"
                >
            </div>

            <div class="form-group">
                <label for="metode_bayar">Metode Pembayaran</label>
                <select
                    id="metode_bayar"
                    name="metode_bayar"
                    class="form-control"
                    required
                >
                    <option value="Tunai" {{ old('metode_bayar', 'Tunai') === 'Tunai' ? 'selected' : '' }}>
                        Tunai
                    </option>
                    <option value="QRIS" {{ old('metode_bayar') === 'QRIS' ? 'selected' : '' }}>
                        QRIS
                    </option>
                </select>
            </div>
        </div>
    </div>

    <div class="order-card">
        <h3 class="section-title">Pilih Menu</h3>

        <div class="menu-list">
            @forelse ($menus as $menu)
                @php
                    $selected = old('items.' . $menu->id . '.menu_id') == $menu->id;
                @endphp

                <div class="menu-item">
                    <div class="menu-top">
                        <div>
                            <div class="menu-name">{{ $menu->nama }}</div>
                            <div class="menu-price">
                                Rp {{ number_format((float) $menu->harga_jual, 0, ',', '.') }}
                            </div>
                        </div>

                        <span class="menu-status
                            {{ $menu->bisa_dipesan ? 'status-available' : ($menu->status_ketersediaan === 'Habis' ? 'status-unavailable' : 'status-inactive') }}">
                            {{ $menu->status_ketersediaan }}
                        </span>
                    </div>

                    @if ($menu->bisa_dipesan)
                        <label class="menu-select">
                            <input
                                type="checkbox"
                                class="pilih-menu"
                                name="items[{{ $menu->id }}][menu_id]"
                                value="{{ $menu->id }}"
                                data-menu-id="{{ $menu->id }}"
                                {{ $selected ? 'checked' : '' }}
                            >
                            Pilih menu ini
                        </label>

                        <div class="quantity-group">
                            <label for="jumlah-{{ $menu->id }}">
                                Jumlah porsi
                            </label>

                            <input
                                type="number"
                                id="jumlah-{{ $menu->id }}"
                                name="items[{{ $menu->id }}][jumlah]"
                                class="quantity-input jumlah-menu"
                                data-menu-id="{{ $menu->id }}"
                                value="{{ old('items.' . $menu->id . '.jumlah', 1) }}"
                                min="1"
                                step="1"
                                {{ $selected ? '' : 'disabled' }}
                                required
                            >
                        </div>
                    @else
                        <div class="menu-disabled">
                            Menu ini tidak bisa dipesan saat ini.
                        </div>
                    @endif
                </div>
            @empty
                <p>Belum ada menu yang tersedia.</p>
            @endforelse
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Buat Pesanan
            </button>

            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </div>
</form>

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
</script>
@endsection
