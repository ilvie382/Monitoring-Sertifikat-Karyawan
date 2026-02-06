<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <link rel="stylesheet" href="/css/index.css">
</head>
<body class="login-page">
    <div class="container">
        <div class="left-side">
            <img src="{{ asset('images/sucofindo.png') }}" alt="Sucofindo" class="">
        </div>
        <div class="right-side">
            <div class="form-container">
                <h2>LOGIN</h2>
                @if(session('message'))
                    <div class="alert-login">
                        {{ session('message') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('user.login') }}">
                    @csrf  
                    <div class="form-group">
                        <label for="name">Username:</label>
                        <input type="text" name="name" id="name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit">Login</button>
                </form>
                <div class="text-center mt-3">
                    <p>Belum punya akun? <a href="{{ route('register.form') }}">Daftar</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>