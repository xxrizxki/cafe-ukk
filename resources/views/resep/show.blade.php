
@extends('layouts.app')

@section('title', 'Detail Resep')

@section('page-title', 'Detail Resep Menu')

@section('page-description', 'Kelola komposisi bahan baku untuk setiap menu.')

@section('content')
<style>
    .recipe-info,
    .section-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .recipe-info {
        padding: 20px 22px;
    }

    .recipe-name {
        margin: 0 0 8px;
        font-size: 20px;
        font-weight: 700;
        color: #171717;
    }

    .recipe-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        color: #737373;
        font-size: 13px;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 18px;
        color: #525252;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .section-heading {
        padding: 19px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .section-heading h3 {
        margin: 0;
        font-size: 16px;
        color: #171717;
    }

    .section-heading p {
        margin: 5px 0 0;
        color: #737373;
        font-size: 13px;
    }

    .recipe-table {
        width: 100%;
        border-collapse: collapse;
    }

    .recipe-table th,
    .recipe-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
        font-size: 14px;
    }

    .recipe-table th {
        background: #fafafa;
        color: #737373;
        font-size: 12px;
        font-weight: 600;
    }

    .recipe-table tr:last-child td {
        border-bottom: none;
    }

    .ingredient-name {
        color: #171717;
        font-weight: 600;
    }

    .inline-form {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        color: #171717;
        font-size: 14px;
        box-sizing: border-box;
    }

    .quantity-input {
        max-width: 125px;
    }

    .unit-label {
        color: #737373;
        font-size: 13px;
    }

    .btn {
        display: inline-block;
        padding: 9px 13px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-primary {
        background: #171717;
        color: #fff;
    }

    .btn-danger {
        background: #fef2f2;
        color: #b91c1c;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #404040;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .empty-state {
        padding: 35px 20px !important;
        text-align: center !important;
        color: #737373;
    }

    .add-form {
        padding: 22px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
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

    .add-actions {
        margin-top: 20px;
    }

    .error-box {
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 9px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    @media (max-width: 700px) {
        .section-card {
            overflow-x: auto;
        }

        .recipe-table {
            min-width: 650px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<a href="{{ route('resep.index') }}" class="back-link">
    ← Kembali ke Daftar Resep
</a>

<div class="recipe-info">
    <h2 class="recipe-name">{{ $menu->nama }}</h2>

    <div class="recipe-meta">
        <span>Kode: {{ $menu->kode ?? '-' }}</span>
        <span>Kategori: {{ $menu->kategoriMenu?->nama ?? '-' }}</span>
        <span>{{ $menu->daftarResep->count() }} bahan digunakan</span>
    </div>
</div>

@if ($errors->any())
    <div class="error-box">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="section-card">
    <div class="section-heading">
        <h3>Komposisi Bahan</h3>
        <p>Atur jumlah kebutuhan setiap bahan untuk satu porsi menu.</p>
    </div>

    <table class="recipe-table">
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
                    <td>
                        <span class="ingredient-name">
                            {{ $resep->bahan?->nama ?? 'Bahan tidak ditemukan' }}
                        </span>
                    </td>

                    <td>
                        <form
                            action="{{ route('resep.update', [$menu, $resep]) }}"
                            method="POST"
                            class="inline-form"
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
                                class="form-control quantity-input"
                                value="{{ old('takaran', $resep->takaran) }}"
                                min="0.001"
                                step="0.001"
                                required
                            >

                            <span class="unit-label">
                                {{ $resep->bahan?->satuan_dasar ?? '-' }}
                            </span>

                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </form>
                    </td>

                    <td>
                        <form
                            action="{{ route('resep.destroy', [$menu, $resep]) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus bahan ini dari resep?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty-state">
                        Belum ada bahan dalam resep menu ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="section-card">
    <div class="section-heading">
        <h3>Tambah Bahan</h3>
        <p>Masukkan bahan baku baru ke dalam komposisi menu ini.</p>
    </div>

    <div class="add-form">
        @if ($bahans->isNotEmpty())
            <form action="{{ route('resep.store', $menu) }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="bahan_id">Pilih Bahan</label>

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
                    </div>

                    <div class="form-group">
                        <label for="takaran">Takaran per Porsi</label>

                        <input
                            type="number"
                            name="takaran"
                            id="takaran"
                            class="form-control"
                            value="{{ old('takaran') }}"
                            min="0.001"
                            step="0.001"
                            placeholder="Contoh: 15"
                            required
                        >
                    </div>
                </div>

                <div class="add-actions">
                    <button type="submit" class="btn btn-primary">
                        + Tambah Bahan
                    </button>
                </div>
            </form>
        @else
            <p class="empty-state">
                Semua bahan yang tersedia sudah digunakan dalam resep ini.
            </p>
        @endif
    </div>
</div>
@endsection
