<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Acara - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #FFF8F0;
            --orange: #E86A33;
            --orange-dark: #D95727;
            --brown: #6B4F3A;
            --dark: #35271F;
            --green: #7A9E6B;
            --white: #FFFFFF;
            --muted: #8D8178;
            --border: #EEE3D8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 248, 240, .96);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
        }

        .nav-content {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--brown);
        }

        .logo-icon {
            width: 39px;
            height: 39px;
            background: var(--orange);
            color: white;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            color: var(--brown);
            transition: .3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--orange);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 11px 19px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
            border: none;
        }

        .btn-primary {
            background: var(--orange);
            color: white;
        }

        .btn-primary:hover {
            background: var(--orange-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            color: var(--brown);
            border: 1px solid var(--border);
            background: transparent;
        }

        /* TOMBOL HAPUS */

        .btn-delete {
            background: #FCE8E5;
            color: #A33D2D;
            border: 1px solid #F3C9C1;
        }

        .btn-delete:hover {
            background: #A33D2D;
            color: white;
        }

        .event-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: auto;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 26px;
            color: var(--brown);
        }

        /* HERO */

        .page-hero {
            padding: 75px 0 55px;
            text-align: center;
        }

        .eyebrow {
            color: var(--orange);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 13px;
        }

        .page-hero h1 {
            font-family: 'Fraunces', serif;
            font-size: clamp(38px, 5vw, 55px);
            color: var(--dark);
            margin-bottom: 15px;
        }

        .page-hero h1 span {
            color: var(--orange);
            font-style: italic;
        }

        .page-hero p {
            max-width: 570px;
            margin: auto;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* EVENT LIST */

        .events-section {
            padding: 25px 0 90px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .section-heading h2 {
            font-family: 'Fraunces', serif;
            font-size: 30px;
            color: var(--brown);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 23px;
        }

        .event-card {
            display: flex;
            gap: 19px;
            padding: 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            transition: .3s;
            overflow: hidden;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px #6b4f3a12;
        }

        .event-photo {
            width: 155px;
            min-width: 155px;
            height: 180px;
            border-radius: 15px;
            overflow: hidden;
            background: #F6E9D9;
        }

        .event-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .event-placeholder {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            font-size: 45px;
        }

        .event-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .event-type {
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .event-info h3 {
            font-family: 'Fraunces', serif;
            color: var(--brown);
            font-size: 21px;
            margin: 9px 0;
            overflow-wrap: anywhere;
        }

        .event-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .event-meta {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .event-info .btn {
            margin-top: auto;
        }

        /* EMPTY STATE */

        .empty-state {
            background: white;
            border: 1px dashed var(--border);
            border-radius: 22px;
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-family: 'Fraunces', serif;
            color: var(--brown);
            font-size: 25px;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .alert-error {
            background: #FCE8E5;
            color: #A33D2D;
        }

        .alert-success {
            background: #EAF0E4;
            color: #49643E;
        }

        /* FOOTER */

        footer {
            background: #382B23;
            color: #F8EBDD;
            padding: 35px 0;
            text-align: center;
        }

        footer p {
            color: #B7A99C;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .nav-links {
                gap: 13px;
            }

            .event-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .nav-content {
                min-height: 68px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 68px;
                left: 0;
                width: 100%;
                background: var(--cream);
                border-bottom: 1px solid var(--border);
                padding: 20px 5%;
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-actions .btn {
                padding: 9px 12px;
                font-size: 11px;
            }

            .nav-actions span {
                display: none;
            }

            .logo {
                font-size: 23px;
            }

            .page-hero {
                padding: 55px 0 35px;
            }

            .event-card {
                gap: 13px;
                padding: 13px;
            }

            .event-photo {
                width: 110px;
                min-width: 110px;
                height: 150px;
            }

            .event-info h3 {
                font-size: 18px;
            }

            .event-info .btn {
                padding: 9px 13px;
                font-size: 11px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media(max-width: 380px) {
            .event-card {
                flex-direction: column;
            }

            .event-photo {
                width: 100%;
                height: 180px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-content">

            <a href="{{ url('/') }}" class="logo">
                <span class="logo-icon">🍳</span>
                Cookspace
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('resep.index') }}">Resep</a>
                <a href="{{ url('/#tantangan') }}">Tantangan</a>
                <a href="{{ route('acara.index') }}" class="active">Acara</a>
                <a href="{{ url('/#komunitas') }}">Komunitas</a>
            </nav>

            <div class="nav-actions">

                @if (session('logged_in'))

                    <span style="font-size: 13px; font-weight: 700; color: var(--brown);">
                        Halo, {{ session('member_name') }}!
                    </span>

                    <a href="{{ route('profile.edit') }}" class="btn btn-outline">
                        Profil Saya
                    </a>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-outline">
                            Keluar
                        </button>
                    </form>

                @else

                    <a href="/login" class="btn btn-outline">Masuk</a>
                    <a href="/register" class="btn btn-primary">Daftar ↗</a>

                @endif

                <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                    ☰
                </button>

            </div>
        </div>
    </header>


    <!-- HERO -->
    <main>

        <section class="page-hero">
            <div class="container">

                <div class="eyebrow">LET'S COOK TOGETHER</div>

                <h1>Acara <span>Cookspace.</span></h1>

                <p>
                    Bertemu, belajar, dan menciptakan pengalaman baru
                    bersama para pecinta kuliner. Temukan acara menarik
                    dan bergabunglah bersama komunitas kami.
                </p>

            </div>
        </section>


        <!-- DAFTAR ACARA -->
        <section class="events-section">
            <div class="container">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (!empty($error))
                    <div class="alert alert-error">
                        {{ $error }}
                    </div>
                @endif

                <div class="section-heading">
                    <div>
                        <h2>Temukan Acara Menarik</h2>
                        <p>Jadilah bagian dari pengalaman memasak bersama.</p>
                    </div>

                    @if (session('logged_in'))
                        <a href="{{ route('acara.create') }}" class="btn btn-primary">
                            + Buat Acara
                        </a>
                    @endif
                </div>

                @forelse ($events as $event)

                    @php
                        $eventId = data_get($event, 'ID_Acara')
                            ?? data_get($event, 'id_acara')
                            ?? data_get($event, 'id');

                        $eventName = data_get($event, 'Nama_Acara')
                            ?? data_get($event, 'nama_acara')
                            ?? data_get($event, 'nama')
                            ?? 'Acara Cookspace';

                        $eventDescription = data_get($event, 'Deskripsi')
                            ?? data_get($event, 'deskripsi')
                            ?? 'Belum ada deskripsi acara.';

                        $eventDate = data_get($event, 'Tanggal_Acara')
                            ?? data_get($event, 'tanggal_acara')
                            ?? data_get($event, 'tanggal');

                        $eventTime = data_get($event, 'Waktu_Acara')
                            ?? data_get($event, 'waktu_acara')
                            ?? data_get($event, 'waktu');

                        $eventLocation = data_get($event, 'Lokasi')
                            ?? data_get($event, 'lokasi')
                            ?? 'Lokasi belum ditentukan';

                        $eventType = data_get($event, 'Jenis_Acara')
                            ?? data_get($event, 'jenis_acara')
                            ?? data_get($event, 'jenis')
                            ?? 'Kegiatan Cookspace';

                        $eventPhoto = data_get($event, 'Foto_Acara')
                            ?? data_get($event, 'foto_acara')
                            ?? data_get($event, 'foto');

                        $eventOwner = data_get($event, 'id_penyelenggara')
                            ?? data_get($event, 'ID_Penyelenggara')
                            ?? data_get($event, 'id_anggota');

                        $isOwner = session('logged_in')
                            && (string) $eventOwner === (string) session('member_id');
                    @endphp

                    <div class="event-card" style="margin-bottom: 22px;">

                        <div class="event-photo">
                            @if ($eventPhoto)
                                <img
                                    src="{{ $eventPhoto }}"
                                    alt="{{ $eventName }}"
                                    data-original-url="{{ $eventPhoto }}"
                                    onerror="cobaFotoAcara(this)"
                                >

                                <div class="event-placeholder" style="display:none;">
                                    🍲
                                </div>
                            @else
                                <div class="event-placeholder">🍲</div>
                            @endif
                        </div>

                        <div class="event-info">

                            <span class="event-type">
                                {{ $eventType }}
                            </span>

                            <h3>{{ $eventName }}</h3>

                            <p class="event-description">
                                {{ $eventDescription }}
                            </p>

                            <div class="event-meta">
                                <div>📅 {{ $eventDate ?: 'Tanggal belum ditentukan' }}</div>
                                <div>🕒 {{ $eventTime ?: 'Waktu belum ditentukan' }}</div>
                                <div>📍 {{ $eventLocation }}</div>
                            </div>

                            <div class="event-actions">

                                @if ($eventId)
                                    <a href="{{ route('acara.show', $eventId) }}"
                                       class="btn btn-primary">
                                        Lihat Detail →
                                    </a>
                                @else
                                    <span class="btn btn-outline">
                                        Detail belum tersedia
                                    </span>
                                @endif

                                @if ($isOwner && $eventId)
                                    <form action="{{ route('acara.destroy', $eventId) }}"
                                          method="POST"
                                          style="margin: 0;"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus acara ini?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            🗑 Hapus Acara
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </div>
                    </div>

                @empty

                    <div class="empty-state">

                        <div class="empty-icon">🍽️</div>

                        <h3>Belum Ada Acara</h3>

                        <p>
                            Saat ini belum ada acara yang tersedia.
                            Nantikan kegiatan menarik berikutnya
                            dari komunitas Cookspace!
                        </p>

                    </div>

                @endforelse

            </div>
        </section>

    </main>


    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>© 2026 Cookspace. Made with ♡ and a little bit of flour.</p>
            <p style="margin-top: 8px;">From our kitchen, to your heart. 🍃</p>
        </div>
    </footer>


    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {
            navLinks.classList.toggle('active');

            menuToggle.textContent =
                navLinks.classList.contains('active') ? '✕' : '☰';
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function () {
                navLinks.classList.remove('active');
                menuToggle.textContent = '☰';
            });
        });

        // PERBAIKAN FOTO ACARA
        function cobaFotoAcara(img) {
            // Jika URL cadangan juga gagal, tampilkan placeholder
            if (img.dataset.cobaCadangan === '1') {
                img.style.display = 'none';

                const placeholder = img.nextElementSibling;

                if (placeholder) {
                    placeholder.style.display = 'grid';
                }

                return;
            }

            img.dataset.cobaCadangan = '1';

            const url = img.dataset.originalUrl || img.src;

            let fileId = '';

            const patterns = [
                /\/file\/d\/([a-zA-Z0-9_-]+)/,
                /\/d\/([a-zA-Z0-9_-]+)/,
                /[?&]id=([a-zA-Z0-9_-]+)/,
                /^([a-zA-Z0-9_-]+)$/
            ];

            for (const pattern of patterns) {
                const match = url.match(pattern);

                if (match) {
                    fileId = match[1];
                    break;
                }
            }

            if (fileId) {
                img.src =
                    'https://drive.google.com/thumbnail?id=' +
                    fileId +
                    '&sz=w1200';
            } else {
                img.style.display = 'none';

                const placeholder = img.nextElementSibling;

                if (placeholder) {
                    placeholder.style.display = 'grid';
                }
            }
        }
    </script>

</body>
</html>