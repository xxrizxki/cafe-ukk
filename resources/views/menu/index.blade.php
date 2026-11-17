@extends('layouts.app')

@section('title', 'Daftar Menu')
@section('page-title', 'Daftar Menu')

@section('page-description')
    Kelola dan lihat daftar menu Kedai Kopi Senja.
@endsection

@section('content')

<style>
    .menu-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        gap: 12px;
    }

    .primary-button {
        display: inline-block;
        padding: 10px 16px;
        background: #292929;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 13px;
    }

    .primary-button:hover {
        background: #444;
    }

    .table-card {
        background: white;
        border: 1px solid #e7e7e7;
        border-radius: 7px;
        overflow-x: auto;
    }

    .menu-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .menu-table th {
        padding: 15px;
        background: #f8f8f8;
        color: #666;
        font-weight: 600;
        white-space: nowrap;
    }

    .menu-table td {
        padding: 15px;
        border-top: 1px solid #eee;
    }

    .menu-table tr:hover td {
        background: #fafafa;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
    }

    .status-active {
        background: #e5f5e9;
        color: #24733d;
    }

    .status-inactive {
        background: #f2f2f2;
        color: #777;
    }

    .action-link {
        color: #333;
        text-decoration: underline;
        font-weight: 600;
    }

    .empty-state {
        padding: 35px;
        text-align: center;
        color: #888;
    }
</style>

<div class="menu-toolbar">
    <div>
        <strong>{{ $menus->count() }} Menu</strong>
        <div style="color:#888; font-size:12px; margin-top:5px;">
            Daftar seluruh menu yang tersedia.
        </div>
    </div>

    @if (auth()->user()->role === 'manajer')
        <a href="{{ route('menu.create') }}" class="primary-button">
            + Tambah Menu
        </a>
    @endif
</div>

<div class="table-card">
    <table class="menu-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Status</th>

                @if (auth()->user()->role === 'manajer')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->kode ?? '-' }}</td>

                    <td>
                        <strong>{{ $menu->nama }}</strong>
                    </td>

                    <td>
                        {{ $menu->kategoriMenu?->nama ?? '-' }}
                    </td>

                    <td>
                        Rp {{ number_format($menu->harga_jual, 0, ',', '.') }}
                    </td>

                    <td>
                        @if ($menu->is_aktif)
                            <span class="status status-active">
                                Aktif
                            </span>
                        @else
                            <span class="status status-inactive">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    @if (auth()->user()->role === 'manajer')
                        <td>
                            <a
                                href="{{ route('menu.edit', $menu) }}"
                                class="action-link"
                            >
                                Edit
                            </a>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td
                        colspan="{{ auth()->user()->role === 'manajer' ? 6 : 5 }}"
                        class="empty-state"
                    >
                        Belum ada menu tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
