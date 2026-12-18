
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | EAM-JDN</title>

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-container">

    <div class="auth-card">

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="alert-success" id="successAlert" role="alert">

                <span class="alert-icon">
                    <i class="fa-solid fa-check"></i>
                </span>

                <div class="alert-message">
                    <strong>Berhasil!</strong>
                    <span>{{ session('success') }}</span>
                </div>

                <button
                    type="button"
                    class="alert-close"
                    id="closeAlert"
                    aria-label="Tutup notifikasi"
                >
                    &times;
                </button>

            </div>
        @endif

        <!-- Logo Perusahaan -->
        <div class="auth-logo">
            <img
                src="{{ asset('assets/images/Logo.webp') }}"
                alt="Java Digital Nusantara"
            >
        </div>

        <div class="auth-content">

            <!-- Ilustrasi -->
            <div class="auth-illustration">
                <img
                    src="{{ asset('assets/images/Login.png') }}"
                    alt="Login Illustration"
                >
            </div>
            
            <!-- Form Login -->
            <div class="auth-form">

                <h2>Welcome Back!</h2>

                <p class="auth-description">
                    To keep connected with us please login
                    with your personal information by email
                    and password.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Email atau password yang kamu masukkan salah.
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    <div class="form-group">
                        <input
                            type="email"
                            name="email"
                            placeholder="Email Address"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group password-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-password"
                            aria-label="Tampilkan password"
                        >
                            <i class="fa-solid fa-eye eye-icon"></i>
                        </button>
                    </div>

                    <div class="form-options">

                        <label class="remember-me">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >
                            Remember me
                        </label>

                        <a href="{{ route('password.request') }}" class="forgot-password">
                            Forgot Password?
                        </a>

                    </div>

                    <button type="submit" class="btn-login">
                        Login
                    </button>

                </form>

                <div class="auth-divider">
                    <span>Don't have an account?</span>
                </div>

                <div class="auth-register">
                    <a href="{{ route('register') }}" class="btn-register">
                        Create Account
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

<script src="{{ asset('assets/js/auth.js') }}"></script>

</body>
</html>
