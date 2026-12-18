
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EAM JDN</title>

    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>
<body>

<div class="register-container">

    <div class="register-form-section">

        <div class="register-logo">
            <img src="{{ asset('assets/images/Logo.webp') }}" alt="Logo EAM JDN">
        </div>

        <div class="register-content">

            <h1>Buat Akun</h1>
            <p class="subtitle">
                Daftarkan akun Anda untuk menggunakan sistem inventaris EAM JDN.
            </p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                        >
                        <button type="button" class="toggle-password"
                            data-target="password">Lihat</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                        >
                        <button type="button" class="toggle-password"
                            data-target="password_confirmation">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    Daftar Sekarang
                </button>
            </form>

            <p class="login-link">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Login</a>
            </p>

        </div>
    </div>

    <div class="register-image-section">
        <img
            src="{{ asset('assets/images/Register.png') }}"
            alt="Ilustrasi Register"
        >
    </div>

</div>

<script src="{{ asset('assets/js/register.js') }}"></script>
</body>
</html>