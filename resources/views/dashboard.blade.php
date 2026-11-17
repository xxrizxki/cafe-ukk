
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('page-description')
    Ringkasan sistem Kedai Kopi Senja.
@endsection

@section('content')

    <div class="welcome-panel">
        <h2>
            Selamat datang, {{ auth()->user()->name }}!
        </h2>

        <p>
            Anda masuk sebagai
            {{ ucfirst(auth()->user()->role) }}.
        </p>
    </div>

    <div class="quick-grid">

        @if (auth()->user()->role === 'kasir')

            <a href="{{ route('pesanan.create') }}" class="quick-card">
                <h3>Buat Pesanan</h3>
                <p>Buat transaksi pesanan pelanggan.</p>
            </a>

            <a href="{{ route('pesanan.index') }}" class="quick-card">
                <h3>Daftar Pesanan</h3>
                <p>Lihat dan kelola status pesanan.</p>
            </a>

        @elseif (auth()->user()->role === 'manajer')

            <a href="{{ route('menu.index') }}" class="quick-card">
                <h3>Kelola Menu</h3>
                <p>Atur menu dan harga jual.</p>
            </a>

            <a href="{{ route('bahan.index') }}" class="quick-card">
                <h3>Kelola Bahan</h3>
                <p>Pantau stok dan harga bahan.</p>
            </a>

            <a href="{{ route('stok-masuk.index') }}" class="quick-card">
                <h3>Stok Masuk</h3>
                <p>Catat pembelian bahan baru.</p>
            </a>

            <a href="{{ route('laporan.margin-menu') }}" class="quick-card">
                <h3>HPP & Margin</h3>
                <p>Lihat perhitungan biaya dan keuntungan menu.</p>
            </a>

        @endif

    </div>

@endsection
