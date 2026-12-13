<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $recipe['judul'] ?? 'Detail Resep' }} - Cookspace</title>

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
            width: min(950px, 90%);
            margin: 45px auto;
        }

        .recipe-card {
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(107,79,58,.06);
        }

        .main-photo {
            width: 100%;
            height: 430px;
            display: block;
            object-fit: cover;
            background: #F5E7D8;
        }

        .recipe-body {
            padding: 35px;
        }

        .category {
            display: inline-block;
            background: #FFF0E5;
            color: #E86A33;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        h1, h2, h3 {
            font-family: 'Fraunces', serif;
            color: #6B4F3A;
        }

        h1 {
            font-size: clamp(29px, 5vw, 42px);
            margin-bottom: 15px;
        }

        .description {
            color: #806B5A;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 22px;
            white-space: pre-line;
        }

        .author {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 17px 0;
            border-top: 1px solid #F1E9E1;
            border-bottom: 1px solid #F1E9E1;
            margin-bottom: 22px;
        }

        .avatar {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 50%;
            object-fit: cover;
            background: #F5E7D8;
            border: 2px solid #F0E3D5;
        }

        .author-name {
            font-weight: 700;
            color: #6B4F3A;
            font-size: 13px;
        }

        .author-label {
            color: #96887C;
            font-size: 11px;
            margin-top: 3px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 32px;
        }

        .info-item {
            background: #FFFAF5;
            border: 1px solid #EEE3D8;
            padding: 16px 10px;
            border-radius: 13px;
            text-align: center;
        }

        .info-item strong {
            display: block;
            color: #E86A33;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .info-item span {
            color: #96887C;
            font-size: 11px;
        }

        .content-section {
            margin-top: 32px;
        }

        .content-section h2 {
            font-size: 25px;
            margin-bottom: 16px;
        }

        .text-box {
            background: #FFFAF5;
            border: 1px solid #EEE3D8;
            border-radius: 14px;
            padding: 22px;
            color: #806B5A;
            font-size: 14px;
            line-height: 2;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .process-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 12px;
        }

        .process-gallery img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #EEE3D8;
        }

        .comments-section {
            margin-top: 35px;
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 22px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(107,79,58,.05);
        }

        .comments-section h2 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .section-subtitle {
            color: #96887C;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .success-message {
            background: #EDF8ED;
            border: 1px solid #C9E8C9;
            border-radius: 10px;
            padding: 13px 16px;
            color: #397A3D;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error-message {
            background: #FFF0E5;
            border: 1px solid #F3C8AD;
            border-radius: 10px;
            padding: 13px 16px;
            color: #9B4828;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .comment-form {
            margin-bottom: 28px;
        }

        .comment-form textarea {
            width: 100%;
            min-height: 115px;
            resize: vertical;
            border: 1px solid #E8DCCE;
            border-radius: 12px;
            padding: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: #6B4F3A;
            background: #FFFCF9;
            outline: none;
        }

        .comment-form textarea:focus {
            border-color: #E86A33;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 9px;
            padding: 12px 19px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-send {
            background: #E86A33;
            color: white;
            margin-top: 12px;
        }

        .btn-send:hover {
            background: #D95724;
        }

        .login-note {
            background: #FFFAF5;
            border: 1px solid #EEE3D8;
            border-radius: 12px;
            padding: 17px;
            color: #806B5A;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .login-note a {
            color: #E86A33;
            font-weight: 700;
        }

        .comment-list {
            border-top: 1px solid #F1E9E1;
        }

        .comment-item {
            display: flex;
            gap: 13px;
            padding: 20px 0;
            border-bottom: 1px solid #F1E9E1;
        }

        .comment-content {
            flex: 1;
            min-width: 0;
        }

        .comment-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 7px;
        }

        .comment-name {
            color: #6B4F3A;
            font-size: 13px;
            font-weight: 700;
        }

        .comment-date {
            color: #A99A8D;
            font-size: 10px;
            margin-top: 4px;
        }

        .comment-text {
            color: #806B5A;
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .btn-delete-comment {
            background: #FCEBEC;
            color: #B8323A;
            padding: 7px 10px;
            font-size: 10px;
        }

        .btn-delete-comment:hover {
            background: #B8323A;
            color: white;
        }

        .empty-comments {
            text-align: center;
            color: #96887C;
            font-size: 13px;
            padding: 30px 10px;
        }

        .back-bottom {
            display: inline-block;
            color: #E86A33;
            font-size: 13px;
            font-weight: 700;
            margin-top: 25px;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #96887C;
            font-size: 11px;
            margin-top: 40px;
        }

        /* TAMBAHAN: FAVORIT */
        .favorite-button {
            display: inline-block;
            border: 1px solid #E86A33;
            background: #FFF0E5;
            color: #E86A33;
            border-radius: 10px;
            padding: 11px 17px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            margin-bottom: 22px;
        }

        .favorite-button:hover {
            background: #E86A33;
            color: white;
        }

        /* TAMBAHAN: RATING DAN ULASAN */
        .feature-section {
            margin-top: 25px;
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 18px;
            padding: 25px;
        }

        .feature-section h2 {
            font-size: 25px;
            margin-bottom: 15px;
        }

        .rating-stars {
            color: #F2A900;
            font-size: 22px;
            letter-spacing: 3px;
        }

        .rating-form select,
        .rating-form textarea,
        .reply-form textarea {
            width: 100%;
            border: 1px solid #E8DCCE;
            border-radius: 10px;
            padding: 12px;
            margin-top: 10px;
            font-family: 'DM Sans', sans-serif;
            color: #6B4F3A;
            background: #FFFCF9;
        }

        .rating-form textarea,
        .reply-form textarea {
            min-height: 85px;
            resize: vertical;
        }

        .review-item {
            border-top: 1px solid #F1E9E1;
            padding: 16px 0;
        }

        .review-name {
            font-weight: 700;
            color: #6B4F3A;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .review-text {
            color: #806B5A;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 7px;
            white-space: pre-line;
        }

        /* TAMBAHAN: TOMBOL HAPUS RATING DAN ULASAN */
        .btn-delete-review {
            background: #FCEBEC;
            color: #B8323A;
            padding: 7px 10px;
            font-size: 10px;
            margin-top: 10px;
        }

        .btn-delete-review:hover {
            background: #B8323A;
            color: white;
        }

        /* TAMBAHAN: BALASAN KOMENTAR */
        .reply-area {
            margin: 13px 0 0 15px;
            padding: 12px;
            background: #FFFAF5;
            border-left: 3px solid #E86A33;
            border-radius: 8px;
        }

        .reply-item {
            margin-bottom: 12px;
        }

        .reply-name {
            font-weight: 700;
            color: #6B4F3A;
            font-size: 12px;
        }

        .reply-text {
            color: #806B5A;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 5px;
            white-space: pre-line;
        }

        .reply-form {
            margin-top: 12px;
        }

        .reply-form .btn {
            margin-top: 8px;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .container {
                margin: 25px auto;
            }

            .main-photo {
                height: 260px;
            }

            .recipe-body {
                padding: 23px;
            }

            .info-grid {
                gap: 7px;
            }

            .info-item {
                padding: 13px 5px;
            }

            .info-item strong {
                font-size: 14px;
            }

            .info-item span {
                font-size: 10px;
            }

            .comments-section {
                padding: 22px;
            }

            .process-gallery {
                grid-template-columns: repeat(2, 1fr);
            }

            .process-gallery img {
                height: 120px;
            }

            .feature-section {
                padding: 20px;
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
        ← Kembali ke Resep
    </a>
</header>

<main class="container">

    @php
        $fotoDefault = 'https://placehold.co/600x400/F5E7D8/6B4F3A?text=Cookspace';
        $fotoUserDefault = 'https://placehold.co/100x100/F5E7D8/6B4F3A?text=User';

        $driveImage = function ($url) {
            if (empty($url) || !is_string($url)) return '';

            $url = trim($url);

            if (preg_match('/(?:[?&]id=|\/d\/|\/file\/d\/)([a-zA-Z0-9_-]{20,})/', $url, $m)) {
                return 'https://drive.google.com/thumbnail?id=' . $m[1] . '&sz=w1200';
            }

            if (preg_match('/^[a-zA-Z0-9_-]{20,}$/', $url)) {
                return 'https://drive.google.com/thumbnail?id=' . $url . '&sz=w1200';
            }

            return $url;
        };

        $fotoUtama = $driveImage($recipe['foto_resep'] ?? '') ?: $fotoDefault;
        $fotoPembuat = $driveImage($author['foto_profil'] ?? '') ?: $fotoUserDefault;
        $fotoProses = is_array($foto_proses_array ?? null) ? $foto_proses_array : [];
        $isLoggedIn = session()->get('logged_in') && session()->get('member_id');

        $reviews = $reviews ?? [];
        $repliesByComment = $repliesByComment ?? [];
        $isFavorite = $isFavorite ?? false;
    @endphp

    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- DETAIL RESEP -->

    <article class="recipe-card">

        <img
            src="{{ $fotoUtama }}"
            alt="{{ $recipe['judul'] }}"
            class="main-photo"
            onerror="this.onerror=null;this.src='{{ $fotoDefault }}';"
        >

        <div class="recipe-body">

            <span class="category">
                {{ $recipe['kategori'] ?: 'Umum' }}
            </span>

            <h1>
                {{ $recipe['judul'] ?: 'Tanpa Judul' }}
            </h1>

            <p class="description">
                {{ $recipe['deskripsi'] ?: 'Belum ada deskripsi resep.' }}
            </p>

            <!-- TAMBAHAN: TOMBOL FAVORIT -->
            @if($isLoggedIn)
                @if($isFavorite)
                    <form action="{{ route('resep.favorite.remove', $recipe['id_resep']) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="favorite-button">
                            ❤️ Hapus dari Favorit
                        </button>
                    </form>
                @else
                    <form action="{{ route('resep.favorite.add', $recipe['id_resep']) }}"
                          method="POST">
                        @csrf

                        <button type="submit" class="favorite-button">
                            ♡ Tambahkan ke Favorit
                        </button>
                    </form>
                @endif
            @endif

            <!-- PROFIL PEMBUAT -->

            <div class="author">

                <img
                    src="{{ $fotoPembuat }}"
                    alt="Foto pembuat resep"
                    class="avatar"
                    onerror="this.onerror=null;this.src='https://placehold.co/100x100/F5E7D8/6B4F3A?text=User';"
                >

                <div>
                    <div class="author-name">
                        {{ $author['nama'] ?? 'Anggota Cookspace' }}
                    </div>

                    <div class="author-label">
                        Pembuat resep

                        @if(!empty($author['username']))
                            · {{ '@' . $author['username'] }}
                        @endif
                    </div>
                </div>

            </div>

            <!-- INFORMASI RESEP -->

            <div class="info-grid">

                <div class="info-item">
                    <strong>
                        ⏱ {{ $recipe['waktu_memasak'] ?: '-' }}
                    </strong>
                    <span>Menit memasak</span>
                </div>

                <div class="info-item">
                    <strong>
                        📌 {{ $recipe['tingkat_kesulitan'] ?: '-' }}
                    </strong>
                    <span>Tingkat kesulitan</span>
                </div>

                <div class="info-item">
                    <strong>
                        🍽 {{ $recipe['porsi'] ?: '-' }}
                    </strong>
                    <span>Jumlah porsi</span>
                </div>

            </div>

            <!-- BAHAN -->

            <section class="content-section">

                <h2>🥕 Bahan-bahan</h2>

                <div class="text-box">{{ $recipe['bahan'] ?: 'Belum ada bahan yang dicantumkan.' }}</div>

            </section>

            <!-- LANGKAH MEMASAK -->

            <section class="content-section">

                <h2>👩‍🍳 Langkah Memasak</h2>

                <div class="text-box">{{ $recipe['langkah'] ?: 'Belum ada langkah memasak yang dicantumkan.' }}</div>

            </section>

            <!-- FOTO PROSES -->

            @if(count($fotoProses) > 0)

                <section class="content-section">

                    <h2>📸 Foto Proses Memasak</h2>

                    <div class="process-gallery">

                        @foreach($fotoProses as $foto)

                            <img
                                src="{{ $driveImage($foto) ?: $fotoDefault }}"
                                alt="Foto proses memasak"
                                loading="lazy"
                                onerror="this.style.display='none';"
                            >

                        @endforeach

                    </div>

                </section>

            @endif

        </div>
    </article>


    <!-- TAMBAHAN: RATING DAN ULASAN -->

    <section class="feature-section">

        <h2>⭐ Rating dan Ulasan</h2>

        <p class="section-subtitle">
            Berikan penilaian dan ceritakan pengalamanmu mencoba resep ini.
        </p>

        @if($isLoggedIn)

            <form
                action="{{ route('resep.review.store', $recipe['id_resep']) }}"
                method="POST"
                class="rating-form"
            >

                @csrf

                <label for="rating">Berikan rating:</label>

                <select name="rating" id="rating" required>
                    <option value="">Pilih rating</option>
                    <option value="5">★★★★★ - Sangat bagus</option>
                    <option value="4">★★★★ - Bagus</option>
                    <option value="3">★★★ - Cukup</option>
                    <option value="2">★★ - Kurang</option>
                    <option value="1">★ - Buruk</option>
                </select>

                <textarea
                    name="isi_ulasan"
                    maxlength="1000"
                    placeholder="Tuliskan ulasanmu tentang resep ini..."
                    required
                >{{ old('isi_ulasan') }}</textarea>

                <button type="submit" class="btn btn-send">
                    Kirim Ulasan →
                </button>

            </form>

        @else

            <div class="login-note">
                Silakan
                <a href="{{ route('login') }}">login</a>
                terlebih dahulu untuk memberikan rating dan ulasan.
            </div>

        @endif

        <!-- DAFTAR ULASAN -->

        @forelse($reviews as $review)

            @php
                $isReviewOwner = $isLoggedIn &&
                    (string) ($review['id_anggota'] ?? '') ===
                    (string) session()->get('member_id');
            @endphp

            <div class="review-item">

                <div class="review-name">
                    {{ $review['nama'] ?? 'Anggota Cookspace' }}
                </div>

                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= (int)($review['rating'] ?? 0) ? '★' : '☆' }}
                    @endfor
                </div>

                <p class="review-text">
                    {{ $review['isi_ulasan'] ?? '' }}
                </p>

                <!-- HAPUS RATING DAN ULASAN MILIK SENDIRI -->

                @if($isReviewOwner)

                    <form
                        action="{{ route('resep.review.destroy', $review['id_ulasan']) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus rating dan ulasan ini?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-delete-review"
                        >
                            🗑 Hapus Rating dan Ulasan
                        </button>

                    </form>

                @endif

            </div>

        @empty

            <p class="section-subtitle">
                Belum ada ulasan untuk resep ini.
            </p>

        @endforelse

    </section>


    <!-- KOMENTAR -->

    <section class="comments-section">

        <h2>💬 Ruang Diskusi</h2>

        <p class="section-subtitle">
            Bagikan pendapat, pertanyaan, atau pengalamanmu tentang resep ini.
        </p>

        <!-- FORM TAMBAH KOMENTAR -->

        @if($isLoggedIn)

            <form
                action="{{ route('resep.comment.store', $recipe['id_resep']) }}"
                method="POST"
                class="comment-form"
            >

                @csrf

                <textarea
                    name="isi_komentar"
                    placeholder="Tulis komentarmu di sini..."
                    maxlength="1000"
                    required
                >{{ old('isi_komentar') }}</textarea>

                <button type="submit" class="btn btn-send">
                    Kirim Komentar →
                </button>

            </form>

        @else

            <div class="login-note">
                Silakan
                <a href="{{ route('login') }}">login</a>
                terlebih dahulu untuk memberikan komentar.
            </div>

        @endif


        <!-- DAFTAR KOMENTAR -->

        <div class="comment-list">

            @forelse($comments as $comment)

                @php
                    $fotoKomentar = $driveImage($comment['foto_profil'] ?? '') ?: $fotoUserDefault;

                    $tanggalKomentar = $comment['tanggal_komentar'] ?? '';

                    try {
                        if ($tanggalKomentar instanceof \DateTimeInterface) {
                            $tanggalKomentar = \Carbon\Carbon::instance($tanggalKomentar)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i');
                        } elseif (is_string($tanggalKomentar) && preg_match('/^\d{4}-\d{2}-\d{2}T/', $tanggalKomentar)) {
                            $tanggalKomentar = \Carbon\Carbon::parse($tanggalKomentar)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i');
                        }
                    } catch (\Throwable $e) {
                        // Tampilkan tanggal asli jika format tidak dikenali.
                    }

                    $isCommentOwner = $isLoggedIn &&
                        (string) ($comment['id_anggota'] ?? '') ===
                        (string) session()->get('member_id');

                    $commentId = $comment['id_komentar'] ?? '';
                    $commentReplies = $repliesByComment[$commentId] ?? [];
                @endphp

                <article class="comment-item">

                    <img
                        src="{{ $fotoKomentar }}"
                        alt="Foto profil"
                        class="avatar"
                        onerror="this.onerror=null;this.src='https://placehold.co/100x100/F5E7D8/6B4F3A?text=User';"
                    >

                    <div class="comment-content">

                        <div class="comment-top">

                            <div>

                                <div class="comment-name">
                                    {{ $comment['nama'] ?? 'Anggota Cookspace' }}
                                </div>

                                <div class="comment-date">
                                    {{ $tanggalKomentar }}
                                </div>

                            </div>

                            <!-- HAPUS KOMENTAR MILIK SENDIRI -->

                            @if($isCommentOwner)

                                <form
                                    action="{{ route('komentar.destroy', $comment['id_komentar']) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus komentar ini?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-delete-comment"
                                    >
                                        🗑 Hapus
                                    </button>

                                </form>

                            @endif

                        </div>

                        <p class="comment-text">
                            {{ $comment['isi_komentar'] ?? '' }}
                        </p>


                        <!-- TAMBAHAN: BALASAN KOMENTAR -->

                        <div class="reply-area">

                            @foreach($commentReplies as $reply)

                                <div class="reply-item">

                                    <div class="reply-name">
                                        {{ $reply['nama'] ?? 'Anggota Cookspace' }}
                                    </div>

                                    <p class="reply-text">
                                        {{ $reply['isi_balasan'] ?? '' }}
                                    </p>

                                </div>

                            @endforeach

                            @if($isLoggedIn)

                                <form
                                    action="{{ route('komentar.reply.store', $commentId) }}"
                                    method="POST"
                                    class="reply-form"
                                >

                                    @csrf

                                    <textarea
                                        name="isi_balasan"
                                        maxlength="1000"
                                        placeholder="Tulis balasan..."
                                        required
                                    ></textarea>

                                    <button type="submit" class="btn btn-send">
                                        Balas →
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="empty-comments">
                    Belum ada komentar. Jadilah orang pertama yang memulai diskusi! 💛
                </div>

            @endforelse

        </div>

    </section>


    <a href="{{ route('resep.index') }}" class="back-bottom">
        ← Kembali ke semua resep
    </a>

</main>

<footer>
    © 2026 Cookspace. Made with love. ♡
</footer>

</body>
</html>