@extends('layouts.app')

@section('title', 'Laporan HPP dan Margin')

@section('page-title', 'Laporan HPP dan Margin')

@section('page-description', 'Pantau biaya produksi dan keuntungan dari setiap menu kafe.')

@section('content')
<style>
    .report-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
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

    .supplier-info {
        padding: 16px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .supplier-info p {
        margin: 0 0 6px;
        font-size: 13px;
        color: #404040;
    }

    .supplier-info .supplier-description {
        margin: 0;
        color: #737373;
        font-size: 12px;
    }

    .supplier-button {
        padding: 10px 16px;
        background: #292929;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .supplier-button:hover {
        background: #404040;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table th,
    .report-table td {
        padding: 15px 18px;
        text-align: left;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        white-space: nowrap;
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

    .money {
        font-variant-numeric: tabular-nums;
    }

    .profit {
        color: #15803d;
        font-weight: 600;
    }

    .margin-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #404040;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #404040;
        font-size: 11px;
        font-weight: 600;
    }

    .empty-state {
        padding: 35px 20px !important;
        text-align: center !important;
        color: #737373;
    }

    @media (max-width: 700px) {
        .report-card {
            overflow-x: auto;
        }

        .report-table {
            min-width: 850px;
        }
    }
</style>

<div class="report-card">

    <div class="report-header">
        <h3>Analisis HPP dan Keuntungan</h3>
        <p>{{ $menus->count() }} menu dianalisis</p>
    </div>

    {{-- Informasi harga Supplier --}}
    <div class="supplier-info">

        <div>
            @if ($tanggalHarga)
                <p>
                    Tanggal harga bahan terbaru:
                    <strong>
                        {{ \Illuminate\Support\Carbon::parse($tanggalHarga)->format('d-m-Y') }}
                    </strong>
                </p>
            @else
                <p>
                    Harga bahan belum pernah diperbarui dari Supplier.
                </p>
            @endif

            <p class="supplier-description">
                HPP menggunakan harga bahan terakhir yang tersimpan di database.
            </p>

            @if (session('error'))
                <p style="color: #a52d2d; margin-top: 8px;">
                    Sinkronisasi gagal. HPP tetap menggunakan harga terakhir.
                </p>
            @endif
        </div>

        <form action="{{ route('supplier.sinkronkan-harga') }}" method="POST">
            @csrf

            <button type="submit" class="supplier-button">
                Perbarui Harga
            </button>
        </form>

    </div>

    {{-- Tabel HPP dan Margin --}}
    <table class="report-table">

        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga Jual</th>
                <th>HPP</th>
                <th>Keuntungan</th>
                <th>Margin</th>
                <th>Status HPP</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)

                @php
                    $marginPersen = (
                        $menu->margin !== null &&
                        (float) $menu->harga_jual > 0
                    )
                        ? ($menu->margin / $menu->harga_jual) * 100
                        : null;
                @endphp

                <tr>
                    <td>
                        <span class="menu-name">
                            {{ $menu->nama }}
                        </span>
                    </td>

                    <td class="money">
                        Rp {{ number_format((float) $menu->harga_jual, 0, ',', '.') }}
                    </td>

                    <td class="money">
                        @if ($menu->hpp !== null)
                            Rp {{ number_format((float) $menu->hpp, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="money">
                        @if ($menu->margin !== null)
                            <span class="profit">
                                Rp {{ number_format((float) $menu->margin, 0, ',', '.') }}
                            </span>
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        @if ($marginPersen !== null)
                            <span class="margin-badge">
                                {{ number_format($marginPersen, 2, ',', '.') }}%
                            </span>
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        <span class="status-badge">
                            {{ $menu->status_hpp }}
                        </span>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        Belum ada data menu untuk dianalisis.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>
@endsection
