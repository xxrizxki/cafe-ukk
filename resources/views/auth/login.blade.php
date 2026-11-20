<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cafe UKK</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #292929;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 35px;
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 9px;
        }

        .brand {
            margin-bottom: 28px;
        }

        .brand h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .brand p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #555;
        }

        .password-field {
            display: flex;
            gap: 8px;
        }

        .password-field input {
            flex: 1;
            min-width: 0;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #292929;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background: #484848;
        }

        .toggle-password {
            width: auto;
            flex-shrink: 0;
            padding: 0 12px;
            border: 1px solid #ddd;
            background: #f5f5f5;
            color: #292929;
        }

        .toggle-password:hover {
            background: #e9e9e9;
        }

        .alert-error {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 5px;
            background: #fde8e8;
            color: #a52d2d;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="brand">
            <h1>Kedai Kopi Senja</h1>
            <p>Sistem Manajemen Kafe</p>
        </div>

        <p style="font-size: 14px; margin-bottom: 24px;">
            Silakan masuk menggunakan akun staf.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@cafe-ukk.test"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-field">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit">Login</button>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        toggleButton.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = 'Sembunyikan';
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = 'Lihat';
            }
        });
    </script>
</body>
</html>
