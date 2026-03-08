<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SI PERMATA</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>
<body style="background-image: url('{{ asset('images/background.png') }}') !important; background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="top-logos">
        <img src="{{ asset('images/Logo SI-PERMATA nbg.png') }}" alt="Logo Si Permata" class="logo-spermata">
        <img src="{{ asset('images/Logo Ogan Komering Ilir.png') }}" alt="Logo Puskesmas" class="logo-puskesmas">
    </div>
    <div class="main-login-wrapper">
        <div class="left-panel">
            <img src="{{ asset('images/Logo SI-PERMATA nbg.png') }}" alt="Logo Si Permata">
            <p>SISTEM INFORMASI PENGARSIPAN SURAT MASUK DAN KELUAR TERTATA</p>


        </div>

        <div class="login-form-wrapper">
            <h2>WELCOME TO <br>SI-PERMATA!</h2>
            <p class="subtitle">Dinas Kesehatan BLUD Puskesmas Kutaraya Kayuagung</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group">
                    <i class="fas fa-user-alt"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Nama Pengguna">
                </div>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Kata Sandi">
                    <i class="far fa-eye" id="togglePassword" style="cursor: pointer;"></i>

                </div>

                <button type="submit" class="login-button">Masuk</button>

                <div class="forgot-password-link">
                    <a href="{{ route('password.request') }}">
                        {{ __('Lupa Kata Sandi?') }}
                    </a>
                </div>
            </form>

            </div>
        </div>
    </div>
    <div class="login-footer">
        © 2025 SI-PERMATA | Dinas Kesehatan BLUD Puskesmas Kutaraya
    </div>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            this.classList.toggle('fa-eye-slash');
            this.classList.toggle('fa-eye');
        });
    </script>
</body>
</html>
