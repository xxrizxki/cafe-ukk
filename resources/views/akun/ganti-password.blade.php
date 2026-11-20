@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page-title', 'Ganti Password')
@section('page-description', 'Ubah password akun yang sedang Anda gunakan.')

@section('content')
<style>
    .akun-card {
        max-width: 480px;
        background: #fff;
        border: 1px solid #e5e0d8;
        border-radius: 12px;
        padding: 24px;
    }

    .akun-card label {
        display: block;
        font-weight: 600;
        margin: 14px 0 6px;
    }

    .password-field {
        display: flex;
        gap: 8px;
    }

    .password-field input {
        flex: 1;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid #cfc8bd;
        border-radius: 8px;
    }

    .toggle-password {
        padding: 0 12px;
        border: 1px solid #cfc8bd;
        border-radius: 8px;
        background: #f5f5f5;
        cursor: pointer;
    }

    .akun-card .error {
        color: #a52d2d;
        font-size: 13px;
        margin-top: 4px;
    }

    .akun-card .sukses {
        background: #e3f5e6;
        border: 1px solid #9fd2a8;
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .akun-card .submit-button {
        margin-top: 20px;
        padding: 10px 18px;
        border: 0;
        border-radius: 8px;
        background: #3b2a20;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="akun-card">

    @if (session('success'))
        <div class="sukses">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('akun.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="password_lama">Password lama</label>
        <div class="password-field">
            <input
                type="password"
                id="password_lama"
                name="password_lama"
                autocomplete="current-password"
                required
            >
            <button type="button" class="toggle-password"
                    data-target="password_lama">Lihat</button>
        </div>
        @error('password_lama')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_baru">Password baru (minimal 8 karakter)</label>
        <div class="password-field">
            <input
                type="password"
                id="password_baru"
                name="password_baru"
                autocomplete="new-password"
                minlength="8"
                required
            >
            <button type="button" class="toggle-password"
                    data-target="password_baru">Lihat</button>
        </div>
        @error('password_baru')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_baru_confirmation">
            Konfirmasi password baru
        </label>
        <div class="password-field">
            <input
                type="password"
                id="password_baru_confirmation"
                name="password_baru_confirmation"
                autocomplete="new-password"
                required
            >
            <button type="button" class="toggle-password"
                    data-target="password_baru_confirmation">Lihat</button>
        </div>

        <button type="submit" class="submit-button">
            Simpan Password
        </button>
    </form>
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);

            if (input.type === 'password') {
                input.type = 'text';
                this.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                this.textContent = 'Lihat';
            }
        });
    });
</script>
@endsection
