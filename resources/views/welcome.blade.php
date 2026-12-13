<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookspace - The Living Kitchen</title>
    <meta name="description" content="Cookspace adalah komunitas kreatif pecinta masakan. Temukan resep, berbagi cerita, dan ikuti tantangan memasak bersama.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream:#FFF8F0;
            --orange:#E86A33;
            --orange-dark:#D95727;
            --brown:#6B4F3A;
            --dark:#35271F;
            --green:#7A9E6B;
            --light-green:#EAF0E4;
            --white:#FFFFFF;
            --muted:#8D8178;
            --border:#EEE3D8;
        }

        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html {
            scroll-behavior:smooth;
            scroll-padding-top:90px;
        }

        #tantangan {
            scroll-margin-top:90px;
        }

        body {
            font-family:'DM Sans',sans-serif;
            background:var(--cream);
            color:var(--dark);
        }

        a {
            text-decoration:none;
            color:inherit;
        }

        button {
            font-family:inherit;
            cursor:pointer;
        }

        img {
            display:block;
            max-width:100%;
        }

        .container {
            width:min(1160px,90%);
            margin:auto;
        }

        /* NAVBAR */
        .navbar {
            position:sticky;
            top:0;
            z-index:1000;
            background:rgba(255,248,240,.94);
            backdrop-filter:blur(15px);
            border-bottom:1px solid var(--border);
        }

        .nav-content {
            height:76px;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        .logo {
            display:flex;
            align-items:center;
            gap:10px;
            font-family:'Fraunces',serif;
            font-size:27px;
            font-weight:700;
            color:var(--brown);
        }

        .logo-icon {
            width:39px;
            height:39px;
            background:var(--orange);
            color:white;
            border-radius:13px;
            display:grid;
            place-items:center;
            font-size:22px;
        }

        .nav-links {
            display:flex;
            align-items:center;
            gap:31px;
        }

        .nav-links a {
            font-size:14px;
            font-weight:600;
            color:var(--brown);
            transition:.3s;
        }

        .nav-links a:hover {
            color:var(--orange);
        }

        .nav-actions {
            display:flex;
            align-items:center;
            gap:12px;
        }

        .notification-link {
            position:relative;
            width:40px;
            height:40px;
            min-width:40px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:50%;
            background:white;
            border:1px solid var(--border);
            font-size:20px;
            transition:.3s;
        }

        .notification-link:hover {
            background:#FFF0E5;
            transform:translateY(-2px);
        }

        .notification-badge {
            position:absolute;
            top:-5px;
            right:-5px;
            min-width:19px;
            height:19px;
            padding:0 5px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#E53935;
            color:white;
            border-radius:20px;
            font-size:10px;
            font-weight:700;
        }

        .btn {
            display:inline-flex;
            justify-content:center;
            align-items:center;
            gap:8px;
            padding:12px 22px;
            border-radius:30px;
            font-size:14px;
            font-weight:700;
            transition:.3s;
            border:none;
        }

        .btn-primary {
            background:var(--orange);
            color:white;
        }

        .btn-primary:hover {
            background:var(--orange-dark);
            transform:translateY(-2px);
            box-shadow:0 8px 20px #e86a3330;
        }

        .btn-outline {
            color:var(--brown);
            border:1px solid var(--border);
            background:transparent;
        }

        .btn-outline:hover {
            background:white;
        }

        .menu-toggle {
            display:none;
            border:none;
            background:transparent;
            font-size:26px;
            color:var(--brown);
        }

        /* HERO */
        .hero {
            padding:76px 0 85px;
            overflow:hidden;
        }

        .hero-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            align-items:center;
            gap:65px;
        }

        .hero-label {
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:9px 16px;
            background:#F6E9D9;
            color:var(--brown);
            border-radius:30px;
            font-size:12px;
            font-weight:700;
            margin-bottom:24px;
        }

        .hero h1 {
            font-family:'Fraunces',serif;
            font-size:clamp(43px,5.5vw,68px);
            line-height:1.13;
            font-weight:600;
            letter-spacing:-2px;
            color:var(--dark);
            margin-bottom:22px;
        }

        .hero h1 span {
            color:var(--orange);
            font-style:italic;
        }

        .hero-description {
            color:var(--muted);
            font-size:16px;
            line-height:1.9;
            max-width:470px;
            margin-bottom:30px;
        }

        .hero-buttons {
            display:flex;
            flex-wrap:wrap;
            gap:13px;
        }

        .hero-info {
            display:flex;
            align-items:center;
            gap:13px;
            margin-top:35px;
        }

        .avatars {
            display:flex;
            padding-left:5px;
        }

        .avatars img {
            width:35px;
            height:35px;
            object-fit:cover;
            border-radius:50%;
            border:3px solid var(--cream);
            margin-left:-7px;
        }

        .hero-info p {
            font-size:12px;
            color:var(--muted);
        }

        .hero-info strong {
            color:var(--brown);
        }

        .hero-visual {
            position:relative;
            padding:15px;
        }

        .hero-image {
            width:100%;
            height:480px;
            object-fit:cover;
            border-radius:190px 190px 35px 35px;
            box-shadow:0 20px 50px #6b4f3a20;
        }

        .floating-card {
            position:absolute;
            background:white;
            border-radius:17px;
            padding:15px 19px;
            box-shadow:0 10px 35px #6b4f3a18;
        }

        .floating-card.top {
            top:45px;
            left:-25px;
        }

        .floating-card.bottom {
            bottom:40px;
            right:-20px;
        }

        .floating-card strong {
            display:block;
            font-size:13px;
            color:var(--brown);
        }

        .floating-card small {
            color:var(--muted);
            font-size:11px;
        }

        /* SECTION GENERAL */
        section {
            padding:85px 0;
        }

        .section-heading {
            display:flex;
            align-items:end;
            justify-content:space-between;
            gap:20px;
            margin-bottom:36px;
        }

        .eyebrow {
            color:var(--orange);
            font-size:12px;
            font-weight:800;
            letter-spacing:2px;
            text-transform:uppercase;
            margin-bottom:11px;
        }

        .section-title {
            font-family:'Fraunces',serif;
            font-size:clamp(30px,4vw,43px);
            color:var(--dark);
            line-height:1.2;
        }

        .section-description {
            color:var(--muted);
            font-size:14px;
            line-height:1.8;
            margin-top:10px;
        }

        .text-link {
            color:var(--orange);
            font-size:13px;
            font-weight:700;
            white-space:nowrap;
        }

        .text-link:hover {
            color:var(--orange-dark);
        }

        /* RECIPE */
        .recipe-section {
            background:#FFFFFF;
        }

        .recipe-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:25px;
        }

        .recipe-card {
            border:1px solid var(--border);
            border-radius:20px;
            overflow:hidden;
            background:white;
            transition:.3s;
        }

        .recipe-card:hover {
            transform:translateY(-7px);
            box-shadow:0 15px 35px #6b4f3a12;
        }

        .recipe-image {
            height:230px;
            position:relative;
            overflow:hidden;
            background:#F6E9D9;
        }

        .recipe-image img {
            width:100%;
            height:100%;
            object-fit:cover;
            transition:.5s;
        }

        .recipe-card:hover .recipe-image img {
            transform:scale(1.06);
        }

        .recipe-image .recipe-fallback {
            display:none;
            width:100%;
            height:100%;
            align-items:center;
            justify-content:center;
            font-size:55px;
        }

        .category-badge {
            position:absolute;
            top:15px;
            left:15px;
            background:white;
            padding:7px 13px;
            border-radius:20px;
            font-size:11px;
            font-weight:700;
            color:var(--brown);
        }

        .recipe-content {
            padding:20px;
        }

        .recipe-meta {
            display:flex;
            gap:15px;
            color:var(--muted);
            font-size:11px;
            margin-bottom:12px;
        }

        .recipe-content h3 {
            font-family:'Fraunces',serif;
            font-size:22px;
            color:var(--brown);
            margin-bottom:10px;
        }

        .recipe-content p {
            color:var(--muted);
            font-size:12px;
            line-height:1.7;
            margin-bottom:18px;
        }

        .recipe-author {
            display:flex;
            align-items:center;
            gap:9px;
            border-top:1px solid var(--border);
            padding-top:14px;
            font-size:11px;
            font-weight:600;
            color:var(--brown);
        }

        .recipe-author img {
            width:29px;
            height:29px;
            border-radius:50%;
            object-fit:cover;
        }

        .empty-recipes {
            grid-column:1/-1;
            text-align:center;
            padding:45px 20px;
            border:1px dashed var(--border);
            border-radius:20px;
            background:#FFFCF8;
        }

        .empty-recipes .empty-icon {
            font-size:42px;
            margin-bottom:12px;
        }

        .empty-recipes h3 {
            font-family:'Fraunces',serif;
            color:var(--brown);
            font-size:23px;
            margin-bottom:8px;
        }

        .empty-recipes p {
            color:var(--muted);
            font-size:13px;
            line-height:1.7;
            margin-bottom:18px;
        }

        /* CHALLENGE */
        .challenge-section {
            background:var(--light-green);
        }

        .challenge-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            align-items:center;
            gap:60px;
        }

        .challenge-image {
            height:410px;
            position:relative;
        }

        .challenge-image img {
            width:100%;
            height:100%;
            object-fit:cover;
            border-radius:25px;
        }

        .challenge-tag {
            position:absolute;
            bottom:20px;
            left:20px;
            background:white;
            padding:12px 18px;
            border-radius:14px;
            font-size:12px;
            font-weight:700;
            color:var(--green);
        }

        .challenge-content h2 {
            font-family:'Fraunces',serif;
            font-size:clamp(32px,4vw,46px);
            line-height:1.2;
            margin-bottom:20px;
        }

        .challenge-content p {
            color:#777E6E;
            line-height:1.9;
            font-size:14px;
            margin-bottom:25px;
        }

        .challenge-details {
            display:flex;
            gap:25px;
            margin-bottom:27px;
        }

        .challenge-details div strong {
            display:block;
            color:var(--brown);
            font-size:18px;
        }

        .challenge-details div span {
            font-size:11px;
            color:#858C7D;
        }

        /* EVENTS */
        .event-grid {
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:22px;
        }

        .event-card {
            display:flex;
            gap:18px;
            padding:20px;
            background:white;
            border:1px solid var(--border);
            border-radius:19px;
            transition:.3s;
        }

        .event-card:hover {
            transform:translateY(-5px);
            box-shadow:0 12px 30px #6b4f3a10;
        }

        .event-date {
            min-width:65px;
            height:75px;
            background:#F8EBDD;
            border-radius:13px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            color:var(--orange);
        }

        .event-date strong {
            font-size:24px;
        }

        .event-date span {
            font-size:10px;
            font-weight:700;
        }

        .event-content {
            flex:1;
        }

        .event-content small {
            color:var(--green);
            font-size:10px;
            font-weight:800;
            text-transform:uppercase;
        }

        .event-content h3 {
            font-family:'Fraunces',serif;
            color:var(--brown);
            font-size:19px;
            margin:7px 0;
        }

        .event-content p {
            color:var(--muted);
            font-size:11px;
            line-height:1.7;
        }

        /* GALLERY */
        .gallery-section {
            background:white;
        }

        .gallery-grid {
            display:grid;
            grid-template-columns:1.2fr 1fr 1fr 1fr;
            gap:13px;
        }

        .gallery-item {
            height:230px;
            border-radius:17px;
            overflow:hidden;
        }

        .gallery-item img {
            width:100%;
            height:100%;
            object-fit:cover;
            transition:.5s;
        }

        .gallery-item:hover img {
            transform:scale(1.08);
        }

        /* COMMUNITY CTA */
        .community {
            padding:75px 30px;
            background:#F4E5D5;
            border-radius:28px;
            text-align:center;
            margin-bottom:85px;
        }

        .community h2 {
            font-family:'Fraunces',serif;
            font-size:clamp(30px,4vw,44px);
            color:var(--brown);
            margin-bottom:14px;
        }

        .community p {
            max-width:520px;
            margin:auto;
            color:#897A6B;
            font-size:14px;
            line-height:1.8;
            margin-bottom:25px;
        }

        /* FOOTER */
        footer {
            background:#382B23;
            color:#F8EBDD;
            padding:60px 0 25px;
        }

        .footer-grid {
            display:grid;
            grid-template-columns:2fr 1fr 1fr;
            gap:50px;
            padding-bottom:45px;
        }

        .footer-brand .logo {
            color:white;
            margin-bottom:18px;
        }

        .footer-brand p {
            color:#B7A99C;
            font-size:13px;
            line-height:1.9;
            max-width:330px;
        }

        .footer-column h4 {
            margin-bottom:18px;
            font-size:14px;
        }

        .footer-column a {
            display:block;
            color:#B7A99C;
            font-size:12px;
            margin-bottom:13px;
            transition:.3s;
        }

        .footer-column a:hover {
            color:white;
        }

        .footer-bottom {
            border-top:1px solid #59483B;
            padding-top:23px;
            display:flex;
            justify-content:space-between;
            gap:15px;
            color:#A99A8D;
            font-size:11px;
        }

        /* RESPONSIVE */
        @media(max-width:900px) {
            .nav-links {
                gap:15px;
            }

            .hero-grid {
                gap:25px;
            }

            .hero-image {
                height:400px;
            }

            .recipe-grid {
                grid-template-columns:repeat(2,1fr);
            }

            .gallery-grid {
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:700px) {
            .nav-content {
                height:68px;
            }

            .menu-toggle {
                display:block;
            }

            .nav-links {
                display:none;
                position:absolute;
                top:68px;
                left:0;
                width:100%;
                background:var(--cream);
                border-bottom:1px solid var(--border);
                padding:20px 5%;
                flex-direction:column;
                align-items:flex-start;
                gap:20px;
            }

            .nav-links.active {
                display:flex;
            }

            .nav-actions .btn {
                padding:10px 15px;
                font-size:12px;
            }

            .logo {
                font-size:23px;
            }

            .hero {
                padding:50px 0 65px;
            }

            .hero-grid {
                grid-template-columns:1fr;
                gap:35px;
            }

            .hero h1 {
                font-size:47px;
            }

            .hero-image {
                height:370px;
                border-radius:150px 150px 25px 25px;
            }

            .hero-visual {
                padding:10px;
            }

            .floating-card.top {
                left:-5px;
            }

            .floating-card.bottom {
                right:-5px;
            }

            section {
                padding:65px 0;
            }

            .section-heading {
                align-items:flex-start;
                flex-direction:column;
            }

            .recipe-grid {
                grid-template-columns:1fr;
            }

            .recipe-image {
                height:245px;
            }

            .challenge-grid {
                grid-template-columns:1fr;
                gap:35px;
            }

            .challenge-image {
                height:300px;
            }

            .event-grid {
                grid-template-columns:1fr;
            }

            .gallery-grid {
                grid-template-columns:repeat(2,1fr);
            }

            .gallery-item {
                height:160px;
            }

            .footer-grid {
                grid-template-columns:1fr 1fr;
                gap:30px;
            }

            .footer-brand {
                grid-column:1/-1;
            }

            .footer-bottom {
                flex-direction:column;
            }

            .community {
                padding:55px 20px;
                margin-bottom:60px;
            }
        }

        @media(max-width:380px) {
            .nav-actions .btn {
                padding:9px 12px;
            }

            .hero h1 {
                font-size:40px;
            }

            .challenge-details {
                gap:14px;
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
                <a href="{{ route('tantangan.index') }}">Tantangan</a>
                <a href="{{ route('acara.index') }}">Acara</a>
                <a href="{{ route('komunitas.index') }}">Komunitas</a>
            </nav>

            <div class="nav-actions">
                @if (session('logged_in'))
                    <a href="{{ route('notifikasi.index') }}" class="notification-link" title="Notifikasi" aria-label="Notifikasi">
                        🔔

                        @if(($belumDibaca ?? 0) > 0)
                            <span class="notification-badge">
                                {{ $belumDibaca > 99 ? '99+' : $belumDibaca }}
                            </span>
                        @endif
                    </a>

                    <span style="font-size:13px;font-weight:700;color:var(--brown);">
                        Halo, {{ session('member_name') }}!
                    </span>

                    <a href="{{ route('profile.edit') }}" class="btn btn-outline">
                        Profil Saya
                    </a>

                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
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

    <main>

        <!-- HERO -->
        <section class="hero" id="home">
            <div class="container hero-grid">

                <div class="hero-text">
                    <div class="hero-label">
                        🌿 THE LIVING KITCHEN
                        <span>•</span>
                        Food Community
                    </div>

                    <h1>
                        Dari dapur kecil,
                        lahir karya
                        <span>besar.</span>
                    </h1>

                    <p class="hero-description">
                        Selamat datang di Cookspace! Tempat berkumpulnya
                        para pecinta masakan untuk berbagi resep, bertukar
                        cerita, dan menciptakan rasa bersama.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('resep.index') }}" class="btn btn-primary">
                            Jelajahi Resep →
                        </a>

                        <a href="{{ url('/#acara') }}" class="btn btn-outline">
                            Lihat Acara
                        </a>
                    </div>

                    <div class="hero-info">
                        <div class="avatars">
                            @forelse (collect($members ?? []) as $member)
                                <img
                                    src="{{ !empty($member['foto_profil']) ? $member['foto_profil'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['nama'] ?? 'Anggota') . '&background=F2C9A5&color=70452B' }}"
                                    alt="{{ $member['nama'] ?? 'Anggota Cookspace' }}"
                                    title="{{ $member['nama'] ?? 'Anggota Cookspace' }}"
                                    onerror="this.src='https://ui-avatars.com/api/?name=Anggota&background=F2C9A5&color=70452B'"
                                >
                            @empty
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100" alt="Anggota Cookspace">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100" alt="Anggota Cookspace">
                                <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=100" alt="Anggota Cookspace">
                            @endforelse
                        </div>

                        <p>
                            <strong>Komunitas penuh kreativitas</strong><br>
                            Tempat berbagi rasa dan cerita.
                        </p>
                    </div>
                </div>

                <div class="hero-visual">
                    <img
                        class="hero-image"
                        src="https://images.unsplash.com/photo-1556911220-bff31c812dba?w=1000"
                        alt="Dapur hangat Cookspace"
                    >

                    <div class="floating-card top">
                        <strong>🥗 Fresh Ideas</strong>
                        <small>Inspirasi setiap hari</small>
                    </div>

                    <div class="floating-card bottom">
                        <strong>❤️ Made with Love</strong>
                        <small>Setiap resep punya cerita</small>
                    </div>
                </div>

            </div>
        </section>

        <!-- RESEP -->
        <section class="recipe-section" id="resep">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <div class="eyebrow">DARI DAPUR KOMUNITAS</div>

                        <h2 class="section-title">
                            Resep yang bikin jatuh hati.
                        </h2>

                        <p class="section-description">
                            Temukan inspirasi masakan dari para kreator Cookspace.
                        </p>
                    </div>

                    <a href="{{ route('resep.index') }}" class="text-link">
                        Lihat semua resep →
                    </a>
                </div>

                <div class="recipe-grid">
                    @forelse (collect($recipes ?? []) as $recipe)

                        @php
                            $recipeMember = collect($members ?? [])->first(function ($member) use ($recipe) {
                                return (string) ($member['id_anggota'] ?? '') ===
                                    (string) ($recipe['id_anggota'] ?? '');
                            });

                            $recipePhoto = trim((string) ($recipe['foto_resep'] ?? ''));
                            $recipeCategory = $recipe['kategori'] ?? 'Resep';
                            $recipeTime = $recipe['waktu_memasak'] ?? '';
                            $recipeTitle = $recipe['judul'] ?? 'Resep tanpa judul';
                            $recipeDescription = $recipe['deskripsi'] ?? '';

                            $authorName = $recipeMember['nama'] ?? 'Anggota Cookspace';
                            $authorPhoto = $recipeMember['foto_profil'] ?? '';

                            $authorFallback = 'https://ui-avatars.com/api/?name='
                                . urlencode($authorName)
                                . '&background=F2C9A5&color=70452B';
                        @endphp

                        <article class="recipe-card">
                            <div class="recipe-image">
                                @if (!empty($recipePhoto))
                                    <img
                                        src="{{ $recipePhoto }}"
                                        alt="{{ $recipeTitle }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <div class="recipe-fallback">🍳</div>
                                @else
                                    <div class="recipe-fallback" style="display:flex;">
                                        🍳
                                    </div>
                                @endif

                                <span class="category-badge">
                                    {{ $recipeCategory }}
                                </span>
                            </div>

                            <div class="recipe-content">
                                <div class="recipe-meta">
                                    @if (!empty($recipeTime))
                                        <span>⏱ {{ $recipeTime }}</span>
                                    @else
                                        <span>🍽 Resep Cookspace</span>
                                    @endif
                                </div>

                                <h3>{{ $recipeTitle }}</h3>

                                <p>
                                    {{ $recipeDescription ?: 'Resep kreasi dari dapur Cookspace.' }}
                                </p>

                                <div class="recipe-author">
                                    <img
                                        src="{{ !empty($authorPhoto) ? $authorPhoto : $authorFallback }}"
                                        alt="{{ $authorName }}"
                                        onerror="this.src='{{ $authorFallback }}'"
                                    >

                                    <span>By {{ $authorName }}</span>
                                </div>
                            </div>
                        </article>

                    @empty

                        <div class="empty-recipes">
                            <div class="empty-icon">🍲</div>

                            <h3>Belum ada resep dari komunitas.</h3>

                            <p>
                                Jadilah anggota pertama yang membagikan
                                kreasi masakan di Cookspace.
                            </p>

                            @if (session('logged_in'))
                                <a href="{{ route('resep.create') }}" class="btn btn-primary">
                                    Tambahkan Resep →
                                </a>
                            @else
                                <a href="{{ url('/login') }}" class="btn btn-primary">
                                    Masuk Sekarang →
                                </a>
                            @endif
                        </div>

                    @endforelse
                </div>

            </div>
        </section>

        <!-- CHALLENGE -->
        <!-- Beranda hanya menampilkan promosi, bukan data tantangan -->
        <section class="challenge-section" id="tantangan">
            <div class="container challenge-grid">

                <div class="challenge-image">
                    <img
                        src="https://images.unsplash.com/photo-1556761223-4c4282c73f77?w=1000"
                        alt="Aktivitas memasak bersama"
                    >

                    <div class="challenge-tag">
                        🌱 Cookspace Weekly Challenge
                    </div>
                </div>

                <div class="challenge-content">
                    <div class="eyebrow">
                        COBA SESUATU YANG BARU
                    </div>

                    <h2>
                        Berani bereksperimen di dapur?
                    </h2>

                    <p>
                        Ikuti tantangan memasak Cookspace! Kreasikan
                        bahan sederhana menjadi hidangan luar biasa.
                        Bagikan hasil masakanmu dan dapatkan inspirasi
                        dari anggota lainnya.
                    </p>

                    <div class="challenge-details">
                        <div>
                            <strong>01</strong>
                            <span>Pilih tantangan</span>
                        </div>

                        <div>
                            <strong>02</strong>
                            <span>Buat kreasimu</span>
                        </div>

                        <div>
                            <strong>03</strong>
                            <span>Bagikan hasilnya</span>
                        </div>
                    </div>

                    <a href="{{ route('tantangan.index') }}" class="btn btn-primary">
                        Ikuti Tantangan →
                    </a>
                </div>

            </div>
        </section>

        <!-- EVENTS -->
        <section id="acara">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <div class="eyebrow">LET'S COOK TOGETHER</div>

                        <h2 class="section-title">
                            Kumpul Makan.
                        </h2>

                        <p class="section-description">
                            Bertemu, belajar, dan menciptakan pengalaman
                            baru bersama pecinta kuliner.
                        </p>
                    </div>

                    <a href="{{ route('acara.index') }}" class="text-link">
                        Semua acara →
                    </a>
                </div>

                <div class="event-grid">

                    <article class="event-card">
                        <div class="event-date">
                            <strong>15</strong>
                            <span>JULI</span>
                        </div>

                        <div class="event-content">
                            <small>ONLINE WORKSHOP</small>

                            <h3>Sweet Baking Together</h3>

                            <p>
                                Belajar membuat dessert sederhana
                                bersama komunitas Cookspace.
                            </p>

                            <p>📍 Online • 14.00 WIB</p>
                        </div>
                    </article>

                    <article class="event-card">
                        <div class="event-date">
                            <strong>22</strong>
                            <span>JULI</span>
                        </div>

                        <div class="event-content">
                            <small>COOKING CLASS</small>

                            <h3>Explore Indonesian Food</h3>

                            <p>
                                Mengenal cita rasa masakan tradisional
                                Indonesia bersama.
                            </p>

                            <p>📍 Offline • 10.00 WIB</p>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- GALLERY -->
        <section class="gallery-section">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <div class="eyebrow">MADE BY OUR COMMUNITY</div>

                        <h2 class="section-title">
                            Sepiring penuh inspirasi.
                        </h2>

                        <p class="section-description">
                            Setiap hidangan punya cerita. Lihat karya
                            kreatif dari dapur anggota Cookspace.
                        </p>
                    </div>
                </div>

                <div class="gallery-grid">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1547592180-85f173990554?w=600" alt="Hidangan komunitas">
                    </div>

                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600" alt="Pizza buatan anggota">
                    </div>

                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=600" alt="Sarapan">
                    </div>

                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=600" alt="Bahan makanan segar">
                    </div>
                </div>

            </div>
        </section>

        <!-- COMMUNITY CTA -->
        <section id="komunitas" style="padding-top:0;padding-bottom:0;">
            <div class="container">

                <div class="community">
                    <div class="eyebrow">
                        YOUR KITCHEN, YOUR STORY
                    </div>

                    <h2>
                        Yuk, jadi bagian dari Cookspace!
                    </h2>

                    <p>
                        Bagikan resep andalanmu, temukan teman baru,
                        dan jadikan setiap kegiatan memasak sebagai
                        pengalaman yang menyenangkan.
                    </p>

                    <a href="{{ route('resep.create') }}" class="btn btn-primary">
                        Mulai Cerita di Dapur →
                    </a>
                </div>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="footer-grid">

                <div class="footer-brand">
                    <a href="{{ url('/') }}" class="logo">
                        <span class="logo-icon">🍳</span>
                        Cookspace
                    </a>

                    <p>
                        Sebuah ruang kreatif bagi para pecinta
                        masakan untuk berbagi resep, cerita,
                        dan kebahagiaan dari dapur.
                    </p>
                </div>

                <div class="footer-column">
                    <h4>Explore</h4>

                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="{{ route('resep.index') }}">Resep</a>
                    <a href="{{ route('tantangan.index') }}">Tantangan</a>
                    <a href="{{ url('/#acara') }}">Acara</a>
                </div>

                <div class="footer-column">
                    <h4>Community</h4>

                    <a href="{{ url('/#komunitas') }}">Tentang Kami</a>
                    <a href="{{ route('komunitas.index') }}">Komunitas</a>
                </div>

            </div>

            <div class="footer-bottom">
                <p>
                    © 2026 Cookspace. Made with ♡ and a little bit of flour.
                </p>

                <p>
                    From our kitchen, to your heart. 🍃
                </p>
            </div>

        </div>
    </footer>

    <script>
        // MOBILE NAVIGATION
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {
            navLinks.classList.toggle('active');

            menuToggle.textContent =
                navLinks.classList.contains('active') ? '✕' : '☰';
        });

        // TUTUP MENU SETELAH LINK DIKLIK
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function () {
                navLinks.classList.remove('active');
                menuToggle.textContent = '☰';
            });
        });

        // SCROLL KE BAGIAN TANTANGAN JIKA HASH DIGUNAKAN
        window.addEventListener('load', function () {
            if (window.location.hash === '#tantangan') {
                const tantangan = document.getElementById('tantangan');

                if (tantangan) {
                    setTimeout(function () {
                        tantangan.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 100);
                }
            }
        });
    </script>

</body>
</html>