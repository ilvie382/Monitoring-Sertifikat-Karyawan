<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="/css/index.css">
</head>
<body class="login-page">
    <div class="container">
        <!-- Gambar di Dalam Container -->
        <div class="left-side">
            <img src="{{ asset('images/sucofindo.png') }}" alt="Sucofindo">
        </div>

        <!-- Form Registrasi -->
        <div class="right-side">
            <div class="form-container">
                <h2>DAFTAR AKUN</h2>

                @if(session('message'))
                    <div class="alert-login">
                        {{ session('message') }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Username:</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password:</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required>
                    </div>
                    <button type="submit">Daftar</button>
                </form>

                <div class="text-center mt-3">
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
