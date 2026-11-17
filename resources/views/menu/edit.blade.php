
@extends('layouts.app')

@section('title', 'Edit Menu')

@section('page-title', 'Edit Menu')

@section('page-description', 'Perbarui informasi menu yang sudah terdaftar.')

@section('content')
<style>
    .form-card {
        max-width: 760px;
        padding: 24px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .form-control {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        background: #fff;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #525252;
    }

    .form-error {
        color: #dc2626;
        font-size: 12px;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 22px;
        font-size: 14px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 28px;
    }

    .btn-primary, .btn-secondary {
        display: inline-block;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-primary {
        border: none;
        background: #171717;
        color: #fff;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .error-box {
        padding: 12px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 14px;
    }

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="form-card">
    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menu.update', $menu) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="kode">Kode Menu</label>
                <input
                    type="text"
                    id="kode"
                    name="kode"
                    class="form-control"
                    value="{{ old('kode', $menu->kode) }}"
                    maxlength="50"
                    required
                >
                @error('kode')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Menu</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', $menu->nama) }}"
                    required
                >
                @error('nama')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori_menu_id">Kategori</label>
                <select
                    id="kategori_menu_id"
                    name="kategori_menu_id"
                    class="form-control"
                    required
                >
                    <option value="">Pilih kategori</option>
                    @foreach ($kategoriMenus as $kategori)
                        <option
                            value="{{ $kategori->id }}"
                            {{ old('kategori_menu_id', $menu->kategori_menu_id) == $kategori->id ? 'selected' : '' }}
                        >
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_menu_id')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga_jual">Harga Jual (Rp)</label>
                <input
                    type="number"
                    id="harga_jual"
                    name="harga_jual"
                    class="form-control"
                    value="{{ old('harga_jual', $menu->harga_jual) }}"
                    min="0"
                    step="0.01"
                    required
                >
                @error('harga_jual')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <label class="form-check">
            <input type="hidden" name="is_aktif" value="0">
            <input
                type="checkbox"
                name="is_aktif"
                value="1"
                {{ old('is_aktif', $menu->is_aktif ? '1' : '0') == '1' ? 'checked' : '' }}
            >
            Menu Aktif
        </label>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('menu.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
