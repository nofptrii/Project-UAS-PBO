<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <div class="glass-container">
        <h2>Register</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="input-group">
                <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                <label>Name</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" value="{{ old('email') }}" required>
                <label>Email</label>
            </div>

            {{-- Kalau kamu memang punya field phone di form, pastikan kolomnya ada di DB & validasi --}}
            <div class="input-group">
                <input type="text" name="phone" value="{{ old('phone') }}">
                <label>Phone</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <div class="input-group">
                <input type="password" name="password_confirmation" required>
                <label>Confirm Password</label>
            </div>

            <button type="submit" class="login-btn">Register</button>

            <div class="register-link">
                <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </form>
    </div>
</body>
</html>
