<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komunitas - Cookspace</title>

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

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,248,240,.96);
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
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--brown);
        }

        .logo span {
            background: var(--orange);
            color: white;
            padding: 7px 10px;
            border-radius: 12px;
            margin-right: 7px;
        }

        .nav-links {
            display: flex;
            gap: 27px;
            font-size: 14px;
            font-weight: 600;
            color: var(--brown);
        }

        .nav-links a:hover {
            color: var(--orange);
        }

        .hero {
            padding: 65px 0 45px;
        }

        .eyebrow {
            color: var(--orange);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        h1, h2, h3 {
            font-family: 'Fraunces', serif;
        }

        h1 {
            font-size: clamp(36px, 5vw, 55px);
            color: var(--dark);
            margin-bottom: 15px;
        }

        .hero p {
            color: var(--muted);
            line-height: 1.8;
            max-width: 600px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border-radius: 30px;
            background: var(--orange);
            color: white;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            background: var(--orange-dark);
            transform: translateY(-2px);
        }

        .section {
            padding: 25px 0 85px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .section-heading h2 {
            font-size: 32px;
            color: var(--brown);
        }

        .community-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .community-card {
            display: block;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 25px;
            transition: .3s;
        }

        .community-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px #6b4f3a12;
        }

        .community-photo {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 18px;
        }

        .community-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: #F8EBDD;
            font-size: 32px;
            margin-bottom: 18px;
        }

        .community-card h3 {
            color: var(--brown);
            font-size: 23px;
            margin-bottom: 10px;
        }

        .community-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            min-height: 70px;
            overflow-wrap: anywhere;
        }

        .category {
            display: inline-block;
            background: #F8EBDD;
            color: var(--orange-dark);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .member-count {
            font-size: 12px;
            color: var(--green);
            font-weight: 700;
            margin: 15px 0 0;
        }

        .detail-link {
            display: inline-block;
            color: var(--orange);
            font-size: 13px;
            font-weight: 700;
            margin-top: 15px;
        }

        .empty-message {
            background: white;
            border: 1px dashed var(--border);
            padding: 35px;
            border-radius: 18px;
            text-align: center;
            color: var(--muted);
            grid-column: 1 / -1;
            line-height: 1.8;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #E8F5E5;
            color: #47713B;
        }

        .alert-error {
            background: #FDECEC;
            color: #B42318;
        }

        footer {
            background: #382B23;
            color: #F8EBDD;
            padding: 30px 0;
            text-align: center;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .community-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .nav-content {
                flex-direction: column;
                padding: 15px 0;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .community-grid {
                grid-template-columns: 1fr;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="{{ url('/') }}" class="logo">
            <span>🍳</span>Cookspace
        </a>

        <nav class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ route('resep.index') }}">Resep</a>
            <a href="{{ route('tantangan.index') }}">Tantangan</a>
            <a href="{{ route('acara.index') }}">Acara</a>
            <a href="{{ route('komunitas.index') }}">Komunitas</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container">
            <div class="eyebrow">YOUR KITCHEN, YOUR COMMUNITY</div>

            <h1>Temukan teman dalam satu rasa.</h1>

            <p>
                Bergabunglah dengan komunitas pecinta kuliner,
                berbagi pengalaman, dan ciptakan inspirasi
                baru bersama anggota Cookspace.
            </p>

            <a href="{{ route('komunitas.create') }}" class="btn" style="margin-top:25px;">
                + Buat Komunitas
            </a>
        </div>
    </section>

    <section class="section">
        <div class="container">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="section-heading">
                <div>
                    <div class="eyebrow">EXPLORE TOGETHER</div>
                    <h2>Jelajahi Komunitas</h2>
                </div>
            </div>

            <div class="community-grid">

                @forelse($communities as $community)

                    <a
                        href="{{ route('komunitas.detail', $community['id_komunitas']) }}"
                        class="community-card"
                    >

                        @if(!empty($community['foto']))
                            <img
                                src="{{ $community['foto'] }}"
                                alt="{{ $community['nama_komunitas'] ?? 'Foto komunitas' }}"
                                class="community-photo"
                            >
                        @else
                            <div class="community-icon">🍳</div>
                        @endif

                        <span class="category">
                            {{ $community['kategori'] ?? 'Lainnya' }}
                        </span>

                        <h3>
                            {{ $community['nama_komunitas'] ?? 'Tanpa nama' }}
                        </h3>

                        <p>
                            {{ $community['deskripsi'] ?? 'Belum ada deskripsi komunitas.' }}
                        </p>

                        <div class="member-count">
                            {{ $community['total_anggota'] ?? 0 }} anggota
                        </div>

                        <span class="detail-link">
                            Lihat Komunitas →
                        </span>

                    </a>

                @empty

                    <div class="empty-message">
                        <div style="font-size:40px;margin-bottom:12px;">🍲</div>

                        <h3 style="color:var(--brown);margin-bottom:10px;">
                            Belum Ada Komunitas
                        </h3>

                        <p>
                            Jadilah yang pertama membuat komunitas
                            dan ajak teman-teman bergabung!
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>
</main>

<footer>
    <div class="container">
        © 2026 Cookspace. Made with ♡ and a little bit of flour.
    </div>
</footer>

</body>
</html>