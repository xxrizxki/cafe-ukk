
@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('page-title', 'Laporan Penjualan Menu')

@section('page-description', 'Pantau jumlah menu terjual dan pendapatan berdasarkan periode.')

@section('content')
<style>
    .filter-card,
    .report-card,
    .summary-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .filter-card {
        padding: 20px 22px;
        margin-bottom: 20px;
    }

    .filter-form {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 14px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .form-group label {
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control {
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        font-size: 13px;
    }

    .btn-primary {
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        background: #171717;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .summary-card {
        padding: 20px;
    }

    .summary-label {
        color: #737373;
        font-size: 13px;
    }

    .summary-value {
        margin-top: 9px;
        color: #171717;
        font-size: 23px;
        font-weight: 700;
    }

    .report-card {
        overflow: hidden;
    }

    .report-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .report-header h3 {
        margin: 0;
        color: #171717;
        font-size: 16px;
    }

    .report-header p {
        margin: 5px 0 0;
        color: #737373;
        font-size: 13px;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table th,
    .report-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
        font-size: 13px;
    }

    .report-table th {
        background: #fafafa;
        color: #737373;
        font-size: 12px;
        font-weight: 600;
    }

    .report-table tr:last-child td {
        border-bottom: none;
    }

    .menu-name {
        color: #171717;
        font-weight: 600;
    }

    .quantity-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #404040;
        font-weight: 600;
        font-size: 12px;
    }

    .revenue {
        color: #15803d;
        font-weight: 600;
    }

    .error-box {
        padding: 12px 16px;
        margin-bottom: 18px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .empty-state {
        padding: 35px 20px !important;
        text-align: center !important;
        color: #737373;
    }

    @media (max-width: 600px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .report-card {
            overflow-x: auto;
        }

        .report-table {
            min-width: 550px;
        }
    }
</style>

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

<div class="filter-card">
    <form
        action="{{ route('laporan.penjualan-menu') }}"
        method="GET"
        class="filter-form"
    >
        <div class="form-group">
            <label for="tanggal_mulai">Tanggal Mulai</label>
            <input
                type="date"
                id="tanggal_mulai"
                name="tanggal_mulai"
                class="form-control"
                value="{{ $tanggalMulai }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal Selesai</label>
            <input
                type="date"
                id="tanggal_selesai"
                name="tanggal_selesai"
                class="form-control"
                value="{{ $tanggalSelesai }}"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Tampilkan Laporan
        </button>
    </form>
</div>

@php
    $totalTerjual = $penjualans->sum('total_terjual');
    $totalPendapatan = $penjualans->sum('total_pendapatan');
@endphp

<div class="summary-grid">
    <div class="summary-card">
        <div class="summary-label">Total Menu Terjual</div>
        <div class="summary-value">
            {{ number_format($totalTerjual, 0, ',', '.') }}
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Total Pendapatan</div>
        <div class="summary-value">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </div>
    </div>
</div>

<div class="report-card">
    <div class="report-header">
        <h3>Rincian Penjualan per Menu</h3>
        <p>
            Periode {{ $tanggalMulai }} sampai {{ $tanggalSelesai }}
        </p>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Total Terjual</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($penjualans as $penjualan)
                <tr>
                    <td>
                        <span class="menu-name">
                            {{ $penjualan->menu->nama }}
                        </span>
                    </td>

                    <td>
                        <span class="quantity-badge">
                            {{ number_format($penjualan->total_terjual, 0, ',', '.') }}
                        </span>
                    </td>

                    <td>
                        <span class="revenue">
                            Rp {{ number_format($penjualan->total_pendapatan, 0, ',', '.') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty-state">
                        Belum ada penjualan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
