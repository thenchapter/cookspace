<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #FFF8F0;
            font-family: 'DM Sans', sans-serif;
            color: #35271F;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
        }

        .container {
            width: 100%;
            max-width: 950px;
            min-height: 570px;
            background: white;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(107, 79, 58, .10);
        }

        .left {
            background: #F5E7D8;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            text-decoration: none;
        }

        .logo span {
            display: inline-grid;
            place-items: center;
            width: 38px;
            height: 38px;
            background: #E86A33;
            color: white;
            border-radius: 12px;
            margin-right: 8px;
        }

        .left-content h1 {
            font-family: 'Fraunces', serif;
            font-size: 43px;
            line-height: 1.2;
            color: #6B4F3A;
            margin-bottom: 18px;
        }

        .left-content h1 span {
            color: #E86A33;
            font-style: italic;
        }

        .left-content p {
            color: #897A6B;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .food-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 18px;
        }

        .left-bottom {
            font-size: 12px;
            color: #897A6B;
        }

        .right {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            font-family: 'Fraunces', serif;
            font-size: 34px;
            color: #6B4F3A;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 13px;
            color: #96887C;
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #6B4F3A;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #EEE3D8;
            border-radius: 11px;
            background: #FFFCF9;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #E86A33;
            box-shadow: 0 0 0 3px rgba(232, 106, 51, .10);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 75px;
        }

        .show-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #E86A33;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 30px;
            background: #E86A33;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: .3s;
        }

        .submit-btn:hover {
            background: #D95727;
            transform: translateY(-2px);
        }

        .register-text {
            text-align: center;
            font-size: 12px;
            color: #96887C;
            margin-top: 25px;
        }

        .register-text a {
            color: #E86A33;
            font-weight: 700;
            text-decoration: none;
        }

        .back-home {
            text-align: center;
            margin-top: 25px;
            color: #96887C;
            font-size: 12px;
            text-decoration: none;
        }

        .error-box {
            background: #FFF0ED;
            color: #B93825;
            border: 1px solid #F5C5BB;
            border-radius: 11px;
            padding: 12px 15px;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .success-box {
            background: #EDF8EF;
            color: #347747;
            border: 1px solid #C5E5CB;
            border-radius: 11px;
            padding: 12px 15px;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        @media(max-width: 750px) {
            .container {
                grid-template-columns: 1fr;
                max-width: 470px;
            }

            .left {
                padding: 30px;
                min-height: 270px;
            }

            .left-content {
                margin-top: 40px;
            }

            .left-content h1 {
                font-size: 32px;
            }

            .food-image {
                display: none;
            }

            .left-bottom {
                margin-top: 25px;
            }

            .right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">

        <a href="/" class="logo">
            <span>🍳</span> Cookspace
        </a>

        <div class="left-content">

            <h1>
                Senang melihatmu
                <span>kembali!</span>
            </h1>

            <p>
                Masuk kembali ke Cookspace dan lanjutkan
                perjalanan kreatifmu di dunia kuliner.
                Banyak inspirasi baru menantimu!
            </p>

            <img
                class="food-image"
                src="https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800"
                alt="Dapur Cookspace">

        </div>

        <div class="left-bottom">
            © 2026 Cookspace. Made with love. ♡
        </div>

    </div>

    <div class="right">

        <h2>Selamat Datang!</h2>

        <p class="subtitle">
            Masuk menggunakan akun Cookspace milikmu.
        </p>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="success-box">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan kesalahan --}}
        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Formulir Login --}}
        <form action="{{ route('login.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="login">Email atau Username</label>

                <input
                    type="text"
                    id="login"
                    name="login"
                    placeholder="Masukkan email atau username"
                    value="{{ old('login') }}"
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()">
                        Lihat
                    </button>

                </div>
            </div>

            <button type="submit" class="submit-btn">
                Masuk ke Cookspace →
            </button>

        </form>

        <p class="register-text">
            Belum punya akun?
            <a href="/register">Daftar sekarang</a>
        </p>

        <a href="/" class="back-home">
            ← Kembali ke Beranda
        </a>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.querySelector('.show-password');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            password.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>