
@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('page-title', 'Riwayat Stok Masuk')

@section('page-description', 'Pantau seluruh aktivitas penambahan persediaan bahan baku.')

@section('content')
<style>
    .toolbar {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .btn-primary {
        display: inline-block;
        padding: 10px 16px;
        background: #171717;
        color: #fff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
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
        color: #171717;
        font-size: 16px;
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
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
        font-size: 13px;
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

    .quantity-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f0fdf4;
        color: #15803d;
        font-weight: 600;
        font-size: 12px;
    }

    .empty-state {
        padding: 35px 20px !important;
        text-align: center !important;
        color: #737373;
    }

    @media (max-width: 650px) {
        .table-card {
            overflow-x: auto;
        }

        .data-table {
            min-width: 600px;
        }
    }
</style>

<div class="toolbar">
    <a href="{{ route('stok-masuk.create') }}" class="btn-primary">
        + Tambah Stok Masuk
    </a>
</div>

<div class="table-card">
    <div class="table-heading">
        <h3>Riwayat Penambahan Stok</h3>
        <p>{{ $stokMasuks->count() }} catatan transaksi</p>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Bahan Baku</th>
                <th>Jumlah Masuk</th>
                <th>Satuan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($stokMasuks as $stokMasuk)
                <tr>
                    <td>
                        {{ $stokMasuk->tanggal->format('d-m-Y') }}
                    </td>

                    <td>
                        <span class="material-name">
                            {{ $stokMasuk->bahan->nama }}
                        </span>

                        <span class="material-code">
                            {{ $stokMasuk->bahan->kode ?? '-' }}
                        </span>
                    </td>

                    <td>
                        <span class="quantity-badge">
                            +{{ number_format((float) $stokMasuk->jumlah, 3, ',', '.') }}
                        </span>
                    </td>

                    <td>{{ $stokMasuk->bahan->satuan_dasar }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">
                        Belum ada catatan stok masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
