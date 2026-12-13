<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Mengikuti' }} - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #FAF7F2;
            color: #51463E;
            font-family: 'DM Sans', sans-serif;
        }

        .navbar {
            background: #fff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #EEE3D8;
        }

        .logo {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link {
            color: #8B5E3C;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            width: 90%;
            max-width: 850px;
            margin: 35px auto;
        }

        .page-title {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-description {
            color: #96887C;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .member-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 13px;
        }

        .member-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px;
            background: #fff;
            border: 1px solid #EEE3D8;
            border-radius: 14px;
        }

        .member-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            background: #F0E6DA;
            flex-shrink: 0;
        }

        .member-info {
            min-width: 0;
        }

        .member-name {
            color: #6B4F3A;
            font-size: 14px;
            font-weight: 700;
        }

        .member-username {
            color: #96887C;
            font-size: 12px;
            margin-top: 5px;
        }

        .member-date {
            color: #A09286;
            font-size: 10px;
            margin-top: 5px;
        }

        .empty-card {
            background: #fff;
            border: 1px solid #EEE3D8;
            border-radius: 17px;
            padding: 45px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty-card h3 {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            margin-bottom: 8px;
        }

        .empty-card p {
            color: #96887C;
            font-size: 12px;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #96887C;
            font-size: 11px;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .logo {
                font-size: 21px;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .page-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="/" class="logo">🍳 Cookspace</a>

    <a href="{{ url()->previous() }}" class="back-link">
    ← Kembali
</a>
</header>

<main class="container">

    <h1 class="page-title">🤎 Mengikuti</h1>

    <p class="page-description">
        Daftar anggota yang diikuti oleh akun ini.
    </p>

    @if(!empty($members) && count($members) > 0)

        <div class="member-list">

            @foreach($members as $member)

                @php
                    $memberName = $member['nama'] ?? 'Anggota Cookspace';
                    $memberUsername = $member['username'] ?? 'Anggota';
                    $memberPhoto = $member['foto_profil'] ?? '';
                    $followDate = $member['tanggal_follow'] ?? '-';
                @endphp

                <div class="member-card">

                    <img
                        src="{{ $memberPhoto ?: 'https://placehold.co/100x100/F0E6DA/6B4F3A?text=User' }}"
                        alt="Foto anggota"
                        class="member-avatar"
                        onerror="this.onerror=null;this.src='https://placehold.co/100x100/F0E6DA/6B4F3A?text=User';"
                    >

                    <div class="member-info">

                        <div class="member-name">
                            {{ $memberName }}
                        </div>

                        <div class="member-username">
                            {{ '@' . ltrim($memberUsername, '@') }}
                        </div>

                        <div class="member-date">
                            Mengikuti sejak: {{ $followDate }}
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-card">
            <div class="empty-icon">🤎</div>

            <h3>Belum Mengikuti Siapa Pun</h3>

            <p>
                Akun ini belum mengikuti anggota lainnya.
            </p>
        </div>

    @endif

</main>

<footer>
    © 2026 Cookspace. Made with love. ♡
</footer>

</body>
</html>