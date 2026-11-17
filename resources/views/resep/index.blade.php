
@extends('layouts.app')

@section('title', 'Kelola Resep')

@section('page-title', 'Kelola Resep Menu')

@section('page-description', 'Pilih menu untuk melihat dan mengatur komposisi bahan bakunya.')

@section('content')
<style>
    .recipe-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .recipe-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .recipe-header h3 {
        margin: 0;
        font-size: 16px;
        color: #171717;
    }

    .recipe-header p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #737373;
    }

    .recipe-table {
        width: 100%;
        border-collapse: collapse;
    }

    .recipe-table th,
    .recipe-table td {
        padding: 14px 20px;
        text-align: left;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
    }

    .recipe-table th {
        background: #fafafa;
        color: #737373;
        font-size: 12px;
        font-weight: 600;
    }

    .recipe-table td {
        color: #404040;
    }

    .recipe-table tr:last-child td {
        border-bottom: none;
    }

    .menu-name {
        font-weight: 600;
        color: #171717;
    }

    .menu-code {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #a3a3a3;
    }

    .count-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #404040;
        font-size: 12px;
        font-weight: 600;
    }

    .action-link {
        color: #171717;
        font-weight: 600;
        text-decoration: none;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .empty-state {
        padding: 40px 20px !important;
        text-align: center !important;
        color: #737373 !important;
    }

    @media (max-width: 650px) {
        .recipe-card {
            overflow-x: auto;
        }

        .recipe-table {
            min-width: 600px;
        }
    }
</style>

<div class="recipe-card">
    <div class="recipe-header">
        <div>
            <h3>Daftar Menu</h3>
            <p>{{ $menus->count() }} menu terdaftar</p>
        </div>
    </div>

    <table class="recipe-table">
        <thead>
            <tr>
                <th>Kode Menu</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Jumlah Bahan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->kode ?? '-' }}</td>

                    <td>
                        <span class="menu-name">{{ $menu->nama }}</span>
                    </td>

                    <td>{{ $menu->kategoriMenu?->nama ?? '-' }}</td>

                    <td>
                        <span class="count-badge">
                            {{ $menu->daftar_resep_count }} bahan
                        </span>
                    </td>

                    <td>
                        <a
                            href="{{ route('resep.show', $menu) }}"
                            class="action-link"
                        >
                            Kelola Resep →
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        Belum ada menu yang terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
