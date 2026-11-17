
@extends('layouts.app')

@section('title', 'Tambah Stok Masuk')

@section('page-title', 'Tambah Stok Masuk')

@section('page-description', 'Catat penambahan persediaan bahan baku kafe.')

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

    <form action="{{ route('stok-masuk.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="tanggal">Tanggal Masuk</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    class="form-control"
                    value="{{ old('tanggal', date('Y-m-d')) }}"
                    required
                >
                @error('tanggal')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="bahan_id">Bahan Baku</label>
                <select
                    name="bahan_id"
                    id="bahan_id"
                    class="form-control"
                    required
                >
                    <option value="">Pilih bahan baku</option>

                    @foreach ($bahans as $bahan)
                        <option
                            value="{{ $bahan->id }}"
                            @selected(old('bahan_id') == $bahan->id)
                        >
                            {{ $bahan->nama }}
                            ({{ $bahan->satuan_dasar }})
                        </option>
                    @endforeach
                </select>
                @error('bahan_id')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Stok Masuk</label>
                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    class="form-control"
                    value="{{ old('jumlah') }}"
                    min="0.001"
                    step="0.001"
                    placeholder="Masukkan jumlah"
                    required
                >
                @error('jumlah')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan Stok Masuk
            </button>

            <a href="{{ route('stok-masuk.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
