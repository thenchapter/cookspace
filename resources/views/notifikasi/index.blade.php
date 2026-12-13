<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifikasi - Cookspace</title>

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
            background: #FFF8F0;
            color: #35271F;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            background: rgba(255,255,255,.95);
            border-bottom: 1px solid #EEE3D8;
            padding: 18px 7%;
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
            margin: 45px auto;
        }

        .page-heading {
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-family: 'Fraunces', serif;
            font-size: clamp(28px, 5vw, 38px);
            color: #6B4F3A;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: #96887C;
            font-size: 13px;
            line-height: 1.7;
        }

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .notification-item {
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            box-shadow: 0 6px 20px rgba(107,79,58,.04);
        }

        .notification-item.unread {
            background: #FFFAF5;
            border-left: 4px solid #E86A33;
        }

        .notification-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 13px;
            background: #FFF0E5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-message {
            color: #6B4F3A;
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .notification-date {
            color: #A99A8D;
            font-size: 10px;
            margin-top: 7px;
        }

        .notification-status {
            display: inline-block;
            color: #E86A33;
            background: #FFF0E5;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 9px;
        }

        .read-button {
            display: inline-block;
            border: 1px solid #E86A33;
            background: white;
            color: #E86A33;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        .read-button:hover {
            background: #E86A33;
            color: white;
        }

        .empty-state {
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 18px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-state h2 {
            font-family: 'Fraunces', serif;
            color: #6B4F3A;
            font-size: 25px;
            margin-bottom: 9px;
        }

        .empty-state p {
            color: #96887C;
            font-size: 13px;
        }

        .success-message {
            background: #EDF8ED;
            border: 1px solid #C9E8C9;
            color: #397A3D;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #96887C;
            font-size: 11px;
            margin-top: 50px;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .container {
                margin: 30px auto;
            }

            .notification-item {
                padding: 15px;
                gap: 10px;
            }

            .notification-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ route('home') }}" class="logo">
        <span>🍳</span> Cookspace
    </a>

    <a href="{{ route('resep.index') }}" class="back-link">
        ← Kembali
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <h1>🔔 Notifikasi</h1>
        <p>Lihat aktivitas terbaru yang berkaitan dengan resep dan komentar kamu.</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    @php
        $notifications = $notifications ?? [];

        $getIcon = function ($jenis) {
            $jenis = strtolower((string) $jenis);

            if (str_contains($jenis, 'ulasan') || str_contains($jenis, 'review')) {
                return '⭐';
            }

            if (str_contains($jenis, 'balasan') || str_contains($jenis, 'reply')) {
                return '💬';
            }

            if (str_contains($jenis, 'favorit') || str_contains($jenis, 'favorite')) {
                return '❤️';
            }

            if (str_contains($jenis, 'komentar') || str_contains($jenis, 'comment')) {
                return '📝';
            }

            return '🔔';
        };
    @endphp

    @if(count($notifications) > 0)

        <div class="notification-list">

            @foreach($notifications as $notification)

                @php
                    $notificationId = $notification['id_notifikasi'] ?? '';

                    $status = strtolower(trim((string)($notification['status'] ?? 'belum dibaca')));

                    $isRead = in_array($status, ['dibaca', 'read', 'sudah dibaca', 'true', '1'], true);

                    $icon = $getIcon($notification['jenis'] ?? '');

                    $tanggal = $notification['tanggal'] ?? '';

                    try {
                        if (!empty($tanggal)) {
                            $tanggal = \Carbon\Carbon::parse($tanggal)
                                ->timezone('Asia/Jakarta')
                                ->translatedFormat('d F Y, H:i');
                        }
                    } catch (\Throwable $e) {
                        // Pertahankan tanggal asli jika format tidak dikenali.
                    }
                @endphp

                <article class="notification-item {{ $isRead ? '' : 'unread' }}">

                    <div class="notification-icon">
                        {{ $icon }}
                    </div>

                    <div class="notification-content">

                        <p class="notification-message">
                            {{ $notification['pesan'] ?? 'Ada aktivitas baru di Cookspace.' }}
                        </p>

                        <div class="notification-date">
                            {{ $tanggal }}
                        </div>

                        @if(!$isRead)

                            <span class="notification-status">
                                Belum dibaca
                            </span>

                            <form
                                action="{{ route('notifikasi.read', $notificationId) }}"
                                method="POST"
                            >
                                @csrf

                                <button type="submit" class="read-button">
                                    Tandai sudah dibaca
                                </button>
                            </form>

                        @else

                            <span class="notification-status">
                                Sudah dibaca
                            </span>

                        @endif

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div class="empty-state">

            <div class="empty-icon">🔔</div>

            <h2>Belum Ada Notifikasi</h2>

            <p>
                Belum ada aktivitas baru untuk kamu.
                Notifikasi akan muncul ketika ada aktivitas di Cookspace.
            </p>

        </div>

    @endif

</main>

<footer>
    © 2026 Cookspace. Made with love. ♡
</footer>

</body>
</html>