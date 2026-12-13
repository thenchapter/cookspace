<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #FFF8F0;
            color: #35271F;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            min-height: 650px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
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
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            color: #6B4F3A;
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
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .food-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 18px;
        }

        .left-bottom {
            color: #897A6B;
            font-size: 12px;
        }

        .right {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            font-family: 'Fraunces', serif;
            font-size: 33px;
            color: #6B4F3A;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #96887C;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #6B4F3A;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #EEE3D8;
            border-radius: 11px;
            background: #FFFCF9;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .3s;
        }

        input:focus {
            border-color: #E86A33;
            box-shadow: 0 0 0 3px rgba(232, 106, 51, .10);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: none;
            border-radius: 30px;
            background: #E86A33;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .submit-btn:hover {
            background: #D95727;
            transform: translateY(-2px);
        }

        .login-text {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #96887C;
        }

        .login-text a {
            color: #E86A33;
            font-weight: 700;
            text-decoration: none;
        }

        .back-home {
            display: inline-block;
            margin-top: 25px;
            text-align: center;
            font-size: 12px;
            color: #8D8178;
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
            margin-bottom: 18px;
        }

        .error-box ul {
            padding-left: 18px;
        }

        @media(max-width: 750px) {
            .container {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .left {
                padding: 30px;
                min-height: 280px;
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
                Dapurmu punya cerita,
                <span>bagikan di sini.</span>
            </h1>

            <p>
                Bergabunglah dengan komunitas Cookspace.
                Temukan inspirasi, bagikan resep, dan
                ciptakan pengalaman memasak bersama.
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

        <h2>Buat Akun</h2>

        <p class="subtitle">
            Mulai perjalanan kulinermu bersama Cookspace.
        </p>

        {{-- Pesan kesalahan --}}
        @if ($errors->any())
            <div class="error-box">
                <strong>Pendaftaran belum berhasil:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulir pendaftaran --}}
        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}"
                    required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Buat username"
                    value="{{ old('username') }}"
                    required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="contoh@email.com"
                    value="{{ old('email') }}"
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Buat password"
                    minlength="8"
                    required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    minlength="8"
                    required>
            </div>

            <button type="submit" class="submit-btn">
                Buat Akun →
            </button>

        </form>

        <p class="login-text">
            Sudah punya akun?
            <a href="/login">Masuk di sini</a>
        </p>

        <a href="/" class="back-home">
            ← Kembali ke Beranda
        </a>

    </div>

</div>

</body>
</html>