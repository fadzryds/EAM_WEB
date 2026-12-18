
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | EAM JDN</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/forgot-password.css') }}">
</head>
<body>

        <div class="forgot-logo">
            <img src="{{ asset('assets/images/Logo.webp') }}"
                 alt="Java Digital Nusantara">
        </div>

        <main class="forgot-container">

            <section class="forgot-content">

                <div class="forgot-illustration">
                    <img src="{{ asset('assets/images/ForgotPassword.png') }}"
                         alt="Forgot Password Illustration">
                </div>

                <h1>Forgot Password?</h1>

                <p class="forgot-description">
                    Please enter the email address you used to register.
                    We will then send you a reset password link.
                </p>

                {{-- Success Notification --}}
                @if (session('success'))
                    <div class="alert-success">
                        <span class="alert-icon">&#10003;</span>
                        <span>{{ session('success') }}</span>
                        <button type="button"
                                onclick="this.parentElement.remove()">
                            &times;
                        </button>
                    </div>
                @endif

                {{-- Error Notification --}}
                @if ($errors->any())
                    <div class="alert-error">
                        <span class="alert-icon">&#9888;</span>
                        <span>{{ $errors->first() }}</span>
                        <button type="button"
                                onclick="this.parentElement.remove()">
                            &times;
                        </button>
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="input-group">
                        <span class="input-icon">
                            <i class="icon-email"></i>
                        </span>

                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-send">
                        Send Email
                    </button>

                </form>

                <a href="{{ route('login') }}" class="back-login">
                    Back to Login
                </a>

            </section>

        </main>


</body>
</html>
