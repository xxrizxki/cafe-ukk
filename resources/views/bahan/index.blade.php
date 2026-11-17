
@extends('layouts.app')

@section('title', 'Data Bahan')

@section('page-title', 'Data Bahan Baku')

@section('page-description', 'Kelola persediaan, harga, dan informasi bahan baku kafe.')

@section('content')
<style>
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn {
        display: inline-block;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #171717;
        color: #fff;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #404040;
        border: 1px solid #e5e7eb;
    }

    .table-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-heading {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-heading h3 {
        margin: 0;
        font-size: 16px;
        color: #171717;
    }

    .table-heading p {
        margin: 5px 0 0;
        color: #737373;
        font-size: 13px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table th,
    .data-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        white-space: nowrap;
    }

    .data-table th {
        background: #fafafa;
        color: #737373;
        font-size: 12px;
        font-weight: 600;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .material-name {
        color: #171717;
        font-weight: 600;
    }

    .material-code {
        display: block;
        margin-top: 4px;
        color: #a3a3a3;
        font-size: 11px;
    }

    .stock-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 11px;
        font-weight: 600;
    }

    .stock-low {
        background: #fef2f2;
        color: #b91c1c;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .action-link {
        color: #171717;
        font-weight: 600;
        text-decoration: none;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .delete-button {
        padding: 0;
        border: none;
        background: none;
        color: #dc2626;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .empty-state {
        padding: 35px 20px !important;
        text-align: center !important;
        color: #737373;
    }

    @media (max-width: 700px) {
        .table-card {
            overflow-x: auto;
        }

        .data-table {
            min-width: 1050px;
        }
    }
</style>

<div class="toolbar">
    <div class="toolbar-actions">
        <a href="{{ route('bahan.create') }}" class="btn btn-primary">
            + Tambah Bahan
        </a>

        <form
            action="{{ route('supplier.sinkronkan-harga') }}"
            method="POST"
        >
            @csrf

            <button type="submit" class="btn btn-secondary">
                Sinkronkan Harga Supplier
            </button>
        </form>
    </div>
</div>

<div class="table-card">
    <div class="table-heading">
        <h3>Daftar Bahan Baku</h3>
        <p>{{ $bahans->count() }} bahan terdaftar dalam sistem.</p>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Kode / Nama Bahan</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Batas Minimum</th>
                <th>Harga per Satuan</th>
                <th>Harga Diperbarui</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bahans as $bahan)
                <tr>
                    <td>
                        <span class="material-name">
                            {{ $bahan->nama }}
                        </span>

                        <span class="material-code">
                            {{ $bahan->kode ?? '-' }}
                        </span>
                    </td>

                    <td>{{ $bahan->satuan_dasar }}</td>

                    <td>
                        <span class="stock-badge {{ $bahan->stok <= $bahan->batas_minimum ? 'stock-low' : '' }}">
                            {{ number_format((float) $bahan->stok, 3, ',', '.') }}
                        </span>
                    </td>

                    <td>
                        {{ number_format((float) $bahan->batas_minimum, 3, ',', '.') }}
                    </td>

                    <td>
                        @if ($bahan->harga_per_satuan_dasar !== null)
                            Rp {{ number_format((float) $bahan->harga_per_satuan_dasar, 2, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $bahan->harga_diperbarui_pada
                            ? \Illuminate\Support\Carbon::parse($bahan->harga_diperbarui_pada)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        <div class="action-group">
                            <a
                                href="{{ route('bahan.edit', $bahan->id) }}"
                                class="action-link"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('bahan.destroy', $bahan->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus bahan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        Belum ada data bahan baku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
