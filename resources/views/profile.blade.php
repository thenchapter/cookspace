<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Anggota - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    @php
        // Ambil foto dari session
        $fotoProfil = session('member_photo') ?: session('foto_profil');

        // Ambil ID foto Google Drive jika tersedia
        $fotoId = '';

        if ($fotoProfil) {
            if (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $fotoProfil, $matches)) {
                $fotoId = $matches[1];
            } elseif (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $fotoProfil, $matches)) {
                $fotoId = $matches[1];
            }
        }

        // Tentukan URL foto yang akan ditampilkan
        if ($fotoId) {
            $fotoTampilan = 'https://drive.google.com/thumbnail?id=' . $fotoId . '&sz=w400';
        } elseif ($fotoProfil) {
            $fotoTampilan = $fotoProfil;
        } else {
            $fotoTampilan = 'https://ui-avatars.com/api/?name=' . urlencode(session('member_name', 'Anggota Cookspace')) . '&background=F5E7D8&color=6B4F3A&size=200';
        }
    @endphp

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #FFF8F0;
            color: #35271F;
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            background: rgba(255,255,255,.85);
            border-bottom: 1px solid #EEE3D8;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Fraunces', serif;
            font-size: 25px;
            font-weight: 700;
            color: #6B4F3A;
        }

        .logo span {
            background: #E86A33;
            color: white;
            padding: 7px;
            border-radius: 10px;
            margin-right: 7px;
        }

        .back-link {
            color: #E86A33;
            font-size: 13px;
            font-weight: 700;
        }

        .container {
            width: min(850px, 90%);
            margin: 55px auto;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 35px;
            color: #6B4F3A;
            margin-bottom: 8px;
        }

        .page-description {
            color: #96887C;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .profile-card {
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 12px 35px rgba(107,79,58,.07);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            padding-bottom: 30px;
            border-bottom: 1px solid #EEE3D8;
        }

        .profile-photo {
            width: 115px;
            height: 115px;
            border-radius: 50%;
            object-fit: cover;
            background: #F5E7D8;
            border: 4px solid #F5E7D8;
            flex-shrink: 0;
        }

        .profile-info h2 {
            font-family: 'Fraunces', serif;
            font-size: 27px;
            color: #6B4F3A;
            margin-bottom: 6px;
        }

        .profile-info p {
            color: #E86A33;
            font-size: 13px;
            font-weight: 600;
        }

        .member-badge {
            display: inline-block;
            margin-top: 12px;
            background: #EAF0E4;
            color: #638254;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .details {
            padding-top: 25px;
        }

        .detail-item {
            padding: 16px 0;
            border-bottom: 1px solid #F3ECE5;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-item small {
            display: block;
            color: #96887C;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            color: #6B4F3A;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .profile-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 23px;
            border-radius: 30px;
            border: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .btn-primary {
            background: #E86A33;
            color: white;
        }

        .btn-primary:hover {
            background: #D95727;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: white;
            color: #6B4F3A;
            border: 1px solid #EEE3D8;
        }

        .btn-outline:hover {
            background: #FFF8F0;
        }

        .success-box {
            background: #EAF0E4;
            color: #557548;
            padding: 14px 17px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #96887C;
            font-size: 11px;
        }

        @media(max-width: 600px) {
            .container {
                margin: 35px auto;
            }

            .profile-card {
                padding: 23px;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .page-title {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="/" class="logo">
            <span>🍳</span> Cookspace
        </a>

        <a href="/" class="back-link">
            ← Kembali ke Beranda
        </a>
    </header>

    <main class="container">

        <h1 class="page-title">Profil Saya</h1>

        <p class="page-description">
            Kenali dan kelola informasi akun Cookspace milikmu.
        </p>

        <div class="profile-card">

            @if (session('success'))
                <div class="success-box">
                    {{ session('success') }}
                </div>
            @endif

            <div class="profile-header">

                <img
                    src="{{ $fotoTampilan }}"
                    alt="Foto Profil"
                    class="profile-photo"
                    onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Anggota&background=F5E7D8&color=6B4F3A&size=200';"
                >

                <div class="profile-info">

                    <h2>{{ session('member_name', 'Anggota Cookspace') }}</h2>

                    <p>{{ '@' . session('member_username', '') }}</p>

                    <span class="member-badge">
                        🌿 Anggota Cookspace
                    </span>

                </div>

            </div>

            <div class="details">

                <div class="detail-item">
                    <small>Nama Lengkap</small>
                    <strong>{{ session('member_name', '-') }}</strong>
                </div>

                <div class="detail-item">
                    <small>Username</small>
                    <strong>{{ session('member_username', '-') }}</strong>
                </div>

                <div class="detail-item">
                    <small>Email</small>
                    <strong>{{ session('member_email', '-') }}</strong>
                </div>

                <div class="detail-item">
                    <small>Bio</small>
                    <strong>
                        {{ session('member_bio') ?: 'Belum ada bio. Ceritakan sedikit tentang dirimu!' }}
                    </strong>
                </div>

            </div>

            <div class="profile-actions">

                <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                    Edit Profil
                </a>

                <a href="/" class="btn btn-outline">
                    Kembali ke Beranda
                </a>

            </div>

        </div>

    </main>

    <footer>
        © 2026 Cookspace. Made with love. ♡
    </footer>

</body>
</html>