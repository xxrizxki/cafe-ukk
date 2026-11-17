
@extends('layouts.app')

@section('title', 'Edit Bahan')

@section('page-title', 'Edit Bahan Baku')

@section('page-description', 'Perbarui informasi dan persediaan bahan baku.')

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
        background: #fff;
        font-size: 14px;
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

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 28px;
    }

    .btn {
        padding: 10px 17px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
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

    <form action="{{ route('bahan.update', $bahan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="kode">Kode Bahan</label>
                <input
                    type="text"
                    id="kode"
                    name="kode"
                    class="form-control"
                    value="{{ old('kode', $bahan->kode) }}"
                    maxlength="50"
                    required
                >
                @error('kode')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Bahan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', $bahan->nama) }}"
                    required
                >
                @error('nama')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="satuan_dasar">Satuan Dasar</label>
                <select
                    id="satuan_dasar"
                    name="satuan_dasar"
                    class="form-control"
                    required
                >
                    <option value="">Pilih satuan</option>
                    <option value="g" {{ old('satuan_dasar', $bahan->satuan_dasar) == 'g' ? 'selected' : '' }}>Gram (g)</option>
                    <option value="ml" {{ old('satuan_dasar', $bahan->satuan_dasar) == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                    <option value="pcs" {{ old('satuan_dasar', $bahan->satuan_dasar) == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                </select>
                @error('satuan_dasar')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input
                    type="number"
                    id="stok"
                    name="stok"
                    class="form-control"
                    value="{{ old('stok', $bahan->stok) }}"
                    min="0"
                    step="0.001"
                    required
                >
                @error('stok')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="batas_minimum">Batas Minimum Stok</label>
                <input
                    type="number"
                    id="batas_minimum"
                    name="batas_minimum"
                    class="form-control"
                    value="{{ old('batas_minimum', $bahan->batas_minimum) }}"
                    min="0"
                    step="0.001"
                    required
                >
                @error('batas_minimum')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga_per_satuan_dasar">Harga per Satuan (Rp)</label>
                <input
                    type="number"
                    id="harga_per_satuan_dasar"
                    name="harga_per_satuan_dasar"
                    class="form-control"
                    value="{{ old('harga_per_satuan_dasar', $bahan->harga_per_satuan_dasar) }}"
                    min="0"
                    step="0.0001"
                >
                @error('harga_per_satuan_dasar')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('bahan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
