
@extends('layouts.app')

@section('title', 'Laporan Stok Menipis')

@section('page-title', 'Laporan Stok Menipis')

@section('page-description', 'Pantau bahan baku yang stoknya sudah mencapai atau melewati batas minimum.')

@section('content')
<style>
    .summary-card {
        padding: 20px;
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .summary-label {
        color: #737373;
        font-size: 13px;
    }

    .summary-value {
        margin-top: 8px;
        color: #b91c1c;
        font-size: 25px;
        font-weight: 700;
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
        padding: 15px 18px;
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

    .stock-critical {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
    }

    .shortage {
        color: #b91c1c;
        font-weight: 600;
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
            min-width: 700px;
        }
    }
</style>

<div class="summary-card">
    <div class="summary-label">Jumlah Bahan dengan Stok Menipis</div>
    <div class="summary-value">
        {{ $bahans->count() }} bahan
    </div>
</div>

<div class="table-card">
    <div class="table-heading">
        <h3>Daftar Bahan yang Perlu Ditambah</h3>
        <p>Bahan dengan stok saat ini kurang dari atau sama dengan batas minimum.</p>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Kode / Nama Bahan</th>
                <th>Stok Saat Ini</th>
                <th>Batas Minimum</th>
                <th>Kekurangan</th>
                <th>Satuan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bahans as $bahan)
                <tr>
                    <td>
                        <span class="material-name">{{ $bahan->nama }}</span>
                        <span class="material-code">{{ $bahan->kode ?? '-' }}</span>
                    </td>

                    <td>
                        <span class="stock-critical">
                            {{ number_format((float) $bahan->stok, 3, ',', '.') }}
                        </span>
                    </td>

                    <td>
                        {{ number_format((float) $bahan->batas_minimum, 3, ',', '.') }}
                    </td>

                    <td class="shortage">
                        {{ number_format(
                            max(0, (float) $bahan->batas_minimum - (float) $bahan->stok),
                            3,
                            ',',
                            '.'
                        ) }}
                    </td>

                    <td>{{ $bahan->satuan_dasar }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        Semua bahan baku masih berada di atas batas minimum.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
