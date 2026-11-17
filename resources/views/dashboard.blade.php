<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cafe UKK</title>
</head>
<body>
    <h1>Dashboard Cafe UKK</h1>

    <p>Selamat datang, {{ auth()->user()->name }}!</p>
    <p>Role: {{ auth()->user()->role }}</p>

    <a href="{{ route('bahan.index') }}">Kelola Bahan</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>