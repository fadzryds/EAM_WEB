
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | EAM JDN</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/reset-password.css') }}">
</head>
<body>

        <div class="reset-logo">
            <img src="{{ asset('assets/images/Logo.webp') }}"
                 alt="Java Digital Nusantara">
        </div>

        <main class="reset-container">

            <section class="reset-content">

                <div class="reset-illustration">
                    <img src="{{ asset('assets/images/ForgotPassword.png') }}"
                         alt="Reset Password Illustration">
                </div>

                <h1>Reset Password</h1>

                <p class="reset-description">
                    Please create your new password.
                    Make sure your password is secure.
                </p>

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

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="input-group">
                        <span class="input-icon">&#9993;</span>
                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email', $email) }}"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <span class="input-icon">&#128274;</span>
                        <input
                            type="password"
                            name="password"
                            placeholder="New Password"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <span class="input-icon">&#128274;</span>
                        <input
                            type="password"
                            name="password_confirmation"
                            placeholder="Confirm New Password"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-reset">
                        Reset Password
                    </button>

                </form>

                <a href="{{ route('login') }}" class="back-login">
                    Back to Login
                </a>

            </section>

        </main>


</body>
</html>