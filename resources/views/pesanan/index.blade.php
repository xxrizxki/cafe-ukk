
@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('page-title', 'Daftar Pesanan')

@section('page-description', 'Pantau transaksi, status pesanan, dan aktivitas pembayaran.')

@section('content')
<style>
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        padding: 9px 13px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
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

    .btn-danger {
        background: #fef2f2;
        color: #b91c1c;
    }

    .btn-success {
        background: #f0fdf4;
        color: #15803d;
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
        padding: 14px 15px;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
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

    .order-number {
        color: #171717;
        font-weight: 700;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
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

    .action-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .action-link {
        color: #171717;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 12px 16px;
        margin-bottom: 18px;
        border-radius: 8px;
        font-size: 13px;
    }

    .alert-success {
        background: #f0fdf4;
        color: #15803d;
    }

    .alert-error {
        background: #fef2f2;
        color: #b91c1c;
    }

    .empty-state {
        padding: 35px 20px !important;
        text-align: center !important;
        color: #737373;
    }

    @media (max-width: 750px) {
        .table-card {
            overflow-x: auto;
        }

        .data-table {
            min-width: 1050px;
        }
    }
</style>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="toolbar">
    <a href="{{ route('pesanan.create') }}" class="btn btn-primary">
        + Buat Pesanan Baru
    </a>
</div>

<div class="table-card">
    <div class="table-heading">
        <h3>Riwayat Transaksi</h3>
        <p>{{ $pesanans->count() }} pesanan tercatat</p>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kasir</th>
                <th>Meja</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanans as $pesanan)
                <tr>
                    <td>
                        <span class="order-number">
                            #{{ $pesanan->id }}
                        </span>
                    </td>

                    <td>{{ $pesanan->user->name ?? '-' }}</td>

                    <td>{{ $pesanan->nomor_meja ?? '-' }}</td>

                    <td>
                        Rp {{ number_format((float) $pesanan->total, 0, ',', '.') }}
                    </td>

                    <td>{{ $pesanan->metode_bayar }}</td>

                    <td>
                        <span class="status
                            @switch($pesanan->status)
                                @case('Baru') status-baru @break
                                @case('Diproses') status-diproses @break
                                @case('Selesai') status-selesai @break
                                @case('Dibatalkan') status-dibatalkan @break
                                @default status-baru
                            @endswitch
                        ">
                            {{ $pesanan->status }}
                        </span>
                    </td>

                    <td>
                        {{ $pesanan->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td>
                        <div class="action-group">
                            <a
                                href="{{ route('pesanan.show', $pesanan->id) }}"
                                class="action-link"
                            >
                                Lihat Struk
                            </a>

                            @if ($pesanan->status === 'Baru')
                                <form
                                    action="{{ route('pesanan.status', $pesanan->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-primary">
                                        Proses
                                    </button>
                                </form>

                                <form
                                    action="{{ route('pesanan.cancel', $pesanan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok bahan akan dikembalikan.')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-danger">
                                        Batalkan
                                    </button>
                                </form>

                            @elseif ($pesanan->status === 'Diproses')
                                <form
                                    action="{{ route('pesanan.status', $pesanan->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success">
                                        Selesaikan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Belum ada pesanan yang tercatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
