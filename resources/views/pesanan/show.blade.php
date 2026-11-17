
@extends('layouts.app')

@section('title', 'Struk Pesanan')

@section('page-title', 'Detail Transaksi')

@section('page-description', 'Rincian pesanan dan bukti pembayaran pelanggan.')

@section('content')
<style>
    .receipt {
        max-width: 650px;
        margin: 0 auto;
        padding: 28px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .receipt-header {
        text-align: center;
        padding-bottom: 22px;
        border-bottom: 1px dashed #d4d4d4;
    }

    .receipt-header h2 {
        margin: 0;
        font-size: 23px;
        color: #171717;
        letter-spacing: 2px;
    }

    .receipt-header p {
        margin: 7px 0 0;
        color: #737373;
        font-size: 12px;
    }

    .receipt-number {
        margin-top: 18px;
        font-size: 14px;
        font-weight: 700;
        color: #171717;
    }

    .receipt-info {
        padding: 20px 0;
        border-bottom: 1px dashed #d4d4d4;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 11px;
        font-size: 13px;
    }

    .info-row:last-child {
        margin-bottom: 0;
    }

    .info-label {
        color: #737373;
    }

    .info-value {
        color: #171717;
        font-weight: 600;
        text-align: right;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #404040;
        font-size: 11px;
        font-weight: 600;
    }

    .status-baru {
        background: #fefce8;
        color: #a16207;
    }

    .status-diproses {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #f0fdf4;
        color: #15803d;
    }

    .status-dibatalkan {
        background: #fef2f2;
        color: #b91c1c;
    }

    .receipt-section {
        padding: 20px 0;
        border-bottom: 1px dashed #d4d4d4;
    }

    .receipt-section h3 {
        margin: 0 0 16px;
        font-size: 15px;
        color: #171717;
    }

    .receipt-table {
        width: 100%;
        border-collapse: collapse;
    }

    .receipt-table th {
        padding: 10px 5px;
        border-bottom: 1px solid #e5e7eb;
        color: #737373;
        font-size: 11px;
        text-align: left;
    }

    .receipt-table td {
        padding: 12px 5px;
        border-bottom: 1px solid #f0f0f0;
        color: #404040;
        font-size: 12px;
    }

    .receipt-table th:last-child,
    .receipt-table td:last-child {
        text-align: right;
    }

    .receipt-table tr:last-child td {
        border-bottom: none;
    }

    .menu-name {
        color: #171717;
        font-weight: 600;
    }

    .payment-summary {
        padding: 20px 0;
    }

    .payment-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 12px;
        color: #525252;
        font-size: 13px;
    }

    .payment-row:last-child {
        margin-bottom: 0;
    }

    .total-row {
        margin-top: 17px;
        padding-top: 17px;
        border-top: 1px solid #d4d4d4;
        color: #171717;
        font-size: 18px;
        font-weight: 700;
    }

    .receipt-footer {
        padding-top: 20px;
        text-align: center;
        color: #737373;
        font-size: 12px;
    }

    .receipt-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 22px;
    }

    .btn {
        display: inline-block;
        padding: 10px 17px;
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
    }

    @media print {
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: #fff !important;
        }

        .sidebar,
        .topbar,
        .receipt-actions {
            display: none !important;
        }

        .app,
        .main,
        .content {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        .receipt {
            max-width: 100%;
            padding: 0;
            border: none;
            border-radius: 0;
        }

        * {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="receipt">
    <div class="receipt-header">
        <h2>KAFE</h2>
        <p>BUKTI TRANSAKSI PEMBAYARAN</p>

        <div class="receipt-number">
            PESANAN #{{ $pesanan->id }}
        </div>
    </div>

    <div class="receipt-info">
        <div class="info-row">
            <span class="info-label">Kasir</span>
            <span class="info-value">
                {{ $pesanan->user?->name ?? '-' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Nomor Meja</span>
            <span class="info-value">
                {{ $pesanan->nomor_meja ?? '-' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Tanggal</span>
            <span class="info-value">
                {{ $pesanan->created_at->format('d-m-Y H:i') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Metode Pembayaran</span>
            <span class="info-value">
                {{ $pesanan->metode_bayar }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">
                <span class="status
                    @switch($pesanan->status)
                        @case('Baru') status-baru @break
                        @case('Diproses') status-diproses @break
                        @case('Selesai') status-selesai @break
                        @case('Dibatalkan') status-dibatalkan @break
                    @endswitch
                ">
                    {{ $pesanan->status }}
                </span>
            </span>
        </div>
    </div>

    <div class="receipt-section">
        <h3>Rincian Pesanan</h3>

        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($pesanan->daftarItem as $item)
                    <tr>
                        <td>
                            <span class="menu-name">
                                {{ $item->menu?->nama ?? 'Menu tidak tersedia' }}
                            </span>
                        </td>

                        <td>{{ $item->jumlah }}</td>

                        <td>
                            {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="payment-summary">
        <div class="payment-row">
            <span>Subtotal</span>
            <span>
                Rp {{ number_format((float) $pesanan->subtotal, 0, ',', '.') }}
            </span>
        </div>

        <div class="payment-row">
            <span>Biaya Service (5%)</span>
            <span>
                Rp {{ number_format((float) $pesanan->biaya_service, 0, ',', '.') }}
            </span>
        </div>

        <div class="payment-row">
            <span>Pajak (10%)</span>
            <span>
                Rp {{ number_format((float) $pesanan->pajak, 0, ',', '.') }}
            </span>
        </div>

        <div class="payment-row total-row">
            <span>Total Pembayaran</span>
            <span>
                Rp {{ number_format((float) $pesanan->total, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div class="receipt-footer">
        Terima kasih telah berkunjung ke KAFE.
        <br>
        Semoga harimu menyenangkan!
    </div>
</div>

<div class="receipt-actions">
    <button
        type="button"
        onclick="window.print()"
        class="btn btn-primary"
    >
        Cetak Struk
    </button>

    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>
@endsection
