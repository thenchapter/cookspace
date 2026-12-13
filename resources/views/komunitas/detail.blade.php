<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $community['nama_komunitas'] ?? $community['Nama_Komunitas'] ?? 'Detail Komunitas' }} - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
            max-width: 1000px;
            margin: 35px auto;
        }

        .message {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #EDF8ED;
            color: #397A3D;
            border: 1px solid #C9E8C9;
        }

        .error {
            background: #FFF0E5;
            color: #9B4828;
            border: 1px solid #F3C8AD;
        }

        .community-card {
            background: #fff;
            border: 1px solid #EEE3D8;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 28px;
            box-shadow: 0 8px 25px rgba(107,79,58,.05);
        }

        .community-cover {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background: #F0E6DA;
        }

        .community-info { padding: 28px; }

        .category {
            display: inline-block;
            background: #F4EBDD;
            color: #8B5E3C;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        .community-info h1 {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .description {
            color: #807267;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-wrap;
            margin-bottom: 18px;
        }

        .community-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            color: #96887C;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .community-actions { display: flex; flex-wrap: wrap; gap: 10px; }

        .btn {
            border: 0;
            border-radius: 10px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-join, .btn-post {
            background: #8B5E3C;
            color: #fff;
        }

        .btn-join:hover, .btn-post:hover { background: #6B4F3A; }

        .btn-leave {
            background: #FFF0E5;
            color: #A34F32;
        }

        .section { margin-top: 30px; }

        .section-title {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            font-size: 24px;
            margin-bottom: 17px;
        }

        .member-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 13px;
        }

        .member-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            background: #fff;
            border: 1px solid #EEE3D8;
            border-radius: 13px;
        }

        .member-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            background: #F0E6DA;
            flex-shrink: 0;
        }

        .member-details {
            flex: 1;
            min-width: 0;
        }

        .member-name {
            color: #6B4F3A;
            font-size: 13px;
            font-weight: 700;
        }

        .member-status {
            color: #96887C;
            font-size: 11px;
            margin-top: 4px;
        }

        /* FITUR FOLLOW */

        .follow-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 9px;
            color: #8B5E3C;
            font-size: 10px;
        }

        .follow-stats strong {
            color: #6B4F3A;
        }

        .follow-actions {
            margin-top: 11px;
        }

        .follow-btn {
            border: none;
            border-radius: 8px;
            padding: 8px 13px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-follow {
            background: #8B5E3C;
            color: #fff;
        }

        .btn-follow:hover {
            background: #6B4F3A;
        }

        .btn-unfollow {
            background: #F4EBDD;
            color: #8B5E3C;
            border: 1px solid #E5D8CA;
        }

        .btn-unfollow:hover {
            background: #FFF0E5;
            color: #A34F32;
        }

        .self-label {
            display: inline-block;
            margin-top: 10px;
            color: #8B5E3C;
            background: #F4EBDD;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
        }

        .community-post-form, .community-post-card {
            background: #fff;
            border: 1px solid #EEE3D8;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 8px 25px rgba(107,79,58,.04);
        }

        .community-post-form h3 {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .form-description {
            color: #96887C;
            font-size: 12px;
            margin-bottom: 17px;
            line-height: 1.6;
        }

        .community-post-form textarea {
            display: block;
            width: 100%;
            min-height: 120px;
            padding: 14px;
            border: 1px solid #E5D8CA;
            border-radius: 12px;
            resize: vertical;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            margin-bottom: 15px;
        }

        .community-post-form textarea:focus,
        .comment-form textarea:focus { border-color: #A47B58; }

        .file-label {
            display: block;
            color: #6B4F3A;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .community-post-form input[type="file"] {
            width: 100%;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .post-author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .post-author img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            background: #F0E6DA;
        }

        .post-author strong {
            display: block;
            color: #6B4F3A;
            font-size: 13px;
        }

        .post-author small {
            display: block;
            color: #96887C;
            font-size: 11px;
            margin-top: 4px;
        }

        .post-content {
            color: #51463E;
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .post-image {
            display: block;
            width: 100%;
            max-height: 450px;
            object-fit: contain;
            background: #FAF7F2;
            border-radius: 13px;
            margin-top: 15px;
        }

        .post-stat {
            display: flex;
            gap: 18px;
            border-top: 1px solid #EEE3D8;
            margin-top: 17px;
            padding-top: 14px;
            color: #8B5E3C;
            font-size: 12px;
        }

        .post-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid #EEE3D8;
            padding: 13px 0;
        }

        .action-btn {
            background: transparent;
            border: 0;
            color: #806F62;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            padding: 7px 10px;
            border-radius: 8px;
        }

        .action-btn:hover { background: #F8F1E8; }

        .action-btn.liked { color: #C34B55; }

        .comment-area { margin-top: 16px; }

        .comment-title {
            color: #6B4F3A;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .comment-item {
            display: flex;
            gap: 10px;
            margin-bottom: 13px;
            align-items: flex-start;
        }

        .comment-item img {
            width: 34px;
            height: 34px;
            object-fit: cover;
            border-radius: 50%;
            background: #F0E6DA;
            flex-shrink: 0;
        }

        .comment-bubble {
            background: #FAF7F2;
            padding: 10px 13px;
            border-radius: 12px;
            flex: 1;
            min-width: 0;
        }

        .comment-bubble strong {
            display: block;
            color: #6B4F3A;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .comment-bubble p {
            color: #51463E;
            font-size: 12px;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .comment-bubble small {
            display: block;
            color: #A09286;
            font-size: 10px;
            margin-top: 5px;
        }

        .comment-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .comment-delete-form {
            margin-top: 7px;
        }

        .comment-delete-btn {
            background: transparent;
            border: 0;
            color: #B65C4A;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            padding: 4px 0;
        }

        .comment-delete-btn:hover {
            color: #8F3028;
            text-decoration: underline;
        }

        .comment-form {
            display: flex;
            gap: 9px;
            margin-top: 14px;
        }

        .comment-form textarea {
            flex: 1;
            min-width: 0;
            min-height: 42px;
            max-height: 110px;
            resize: vertical;
            border: 1px solid #E5D8CA;
            border-radius: 10px;
            padding: 11px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        .comment-submit {
            background: #8B5E3C;
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 0 15px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .comment-submit:hover { background: #6B4F3A; }

        .login-note {
            background: #F4EBDD;
            color: #8B5E3C;
            padding: 15px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .empty-card {
            background: #fff;
            border: 1px solid #EEE3D8;
            border-radius: 17px;
            padding: 38px 20px;
            text-align: center;
        }

        .empty-card .empty-icon { font-size: 42px; margin-bottom: 12px; }

        .empty-card h3 {
            color: #6B4F3A;
            font-family: 'Fraunces', serif;
            margin-bottom: 8px;
        }

        .empty-card p {
            color: #96887C;
            font-size: 12px;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #96887C;
            font-size: 11px;
        }

        @media(max-width: 600px) {
            .navbar { padding: 16px 5%; }
            .logo { font-size: 21px; }
            .container { width: 92%; margin: 22px auto; }
            .community-cover { height: 190px; }
            .community-info { padding: 20px; }
            .community-info h1 { font-size: 25px; }
            .section-title { font-size: 21px; }

            .community-post-form, .community-post-card { padding: 17px; }

            .community-actions .btn { width: 100%; }
            .post-image { max-height: 300px; }

            .comment-form { flex-direction: column; }
            .comment-submit { padding: 12px; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="/" class="logo">🍳 Cookspace</a>
    <a href="{{ route('komunitas.index') }}" class="back-link">
        ← Kembali ke Komunitas
    </a>
</header>

<main class="container">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="message success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="message error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- DETAIL KOMUNITAS --}}
    <section class="community-card">

        @php
            $communityId = $community['id_komunitas'] ?? $community['Id_Komunitas'] ?? '';
            $communityName = $community['nama_komunitas'] ?? $community['Nama_Komunitas'] ?? 'Komunitas Cookspace';
            $communityPhoto = $community['foto'] ?? $community['Foto'] ?? $community['foto_komunitas'] ?? '';
            $communityCategory = $community['kategori'] ?? $community['Kategori'] ?? 'Umum';
            $communityDescription = $community['deskripsi'] ?? $community['Deskripsi'] ?? 'Belum ada deskripsi komunitas.';
            $communityDate = $community['tanggal_dibuat'] ?? $community['Tanggal_Dibuat'] ?? '-';
            $placeholder = 'https://placehold.co/1000x400/F0E6DA/6B4F3A?text=Cookspace+Community';
        @endphp

        <img
            src="{{ $communityPhoto ?: $placeholder }}"
            alt="Foto komunitas"
            class="community-cover"
            onerror="this.onerror=null;this.src='{{ $placeholder }}';"
        >

        <div class="community-info">
            <span class="category">{{ $communityCategory }}</span>
            <h1>{{ $communityName }}</h1>
            <p class="description">{{ $communityDescription }}</p>

            <div class="community-meta">
                <span>👥 {{ count($members ?? []) }} anggota</span>
                <span>📅 Dibuat: {{ $communityDate }}</span>
            </div>

            <div class="community-actions">
                @if(session('logged_in') && session('member_id'))

                    @if($joined)
                        <form
                            action="{{ route('komunitas.leave', $communityId) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin keluar dari komunitas ini?');"
                        >
                            @csrf
                            <button type="submit" class="btn btn-leave">
                                Keluar dari Komunitas
                            </button>
                        </form>
                    @else
                        <form action="{{ route('komunitas.join', $communityId) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-join">
                                + Gabung Komunitas
                            </button>
                        </form>
                    @endif

                @else
                    <a href="{{ route('login') }}" class="btn btn-join">
                        Login untuk Bergabung
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- FORM POSTINGAN --}}
    <section class="section">
        <h2 class="section-title">Bagikan Ceritamu ✨</h2>

        @if(session('logged_in') && $joined)
            <div class="community-post-form">
                <h3>Apa yang ingin kamu bagikan?</h3>

                <p class="form-description">
                    Bagikan pengalaman memasak, resep, foto makanan,
                    atau cerita menarik bersama anggota komunitas.
                </p>

                <form
                    action="{{ route('komunitas.post.store', $communityId) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <textarea
                        name="isi_postingan"
                        maxlength="5000"
                        placeholder="Tulis ceritamu di sini..."
                        required
                    >{{ old('isi_postingan') }}</textarea>

                    <label for="foto-postingan" class="file-label">
                        📷 Tambahkan foto (opsional)
                    </label>

                    <input
                        type="file"
                        name="foto"
                        id="foto-postingan"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <button type="submit" class="btn btn-post">
                        Bagikan Postingan
                    </button>
                </form>
            </div>

        @elseif(!session('logged_in'))
            <div class="login-note">
                Login dan bergabunglah dengan komunitas untuk membagikan postingan.
            </div>
        @else
            <div class="login-note">
                Gabung dengan komunitas terlebih dahulu untuk membuat postingan.
            </div>
        @endif
    </section>

    {{-- DAFTAR POSTINGAN --}}
    <section class="section">
        <h2 class="section-title">Postingan Anggota 💬</h2>

        @if(!empty($posts) && count($posts) > 0)

            @foreach($posts as $post)

                @php
                    $postId = $post['id_postingan'] ?? $post['Id_Postingan'] ?? '';
                    $postPhoto = $post['foto'] ?? $post['Foto'] ?? $post['foto_postingan'] ?? '';
                    $profilePhoto = $post['foto_profil'] ?? $post['Foto_Profil'] ?? '';
                    $postName = $post['nama'] ?? $post['Nama'] ?? $post['nama_anggota'] ?? 'Anggota Cookspace';
                    $postDate = $post['tanggal'] ?? $post['tanggal_dibuat'] ?? $post['Tanggal_Dibuat'] ?? '-';
                    $postContent = $post['isi_postingan'] ?? $post['Isi_Postingan'] ?? '';
                    $totalLike = $post['total_like'] ?? $post['Total_Like'] ?? 0;
                    $totalComment = $post['total_komentar'] ?? $post['Total_Komentar'] ?? 0;
                    $comments = $post['comments'] ?? [];
                    $isLiked = filter_var($post['sudah_like'] ?? false, FILTER_VALIDATE_BOOLEAN);
                @endphp

                <article class="community-post-card">

                    <div class="post-author">
                        <img
                            src="{{ $profilePhoto ?: 'https://placehold.co/100x100/F0E6DA/6B4F3A?text=User' }}"
                            alt="Foto profil anggota"
                            onerror="this.onerror=null;this.src='https://placehold.co/100x100/F0E6DA/6B4F3A?text=User';"
                        >

                        <div>
                            <strong>{{ $postName }}</strong>
                            <small>{{ $postDate }}</small>
                        </div>
                    </div>

                    <p class="post-content">{{ $postContent }}</p>

                    @if($postPhoto)
                        <img
                            src="{{ $postPhoto }}"
                            alt="Foto postingan anggota"
                            class="post-image"
                            loading="lazy"
                            onerror="this.style.display='none';"
                        >
                    @endif

                    <div class="post-stat">
                        <span>❤️ {{ $totalLike }} suka</span>
                        <span>💬 {{ $totalComment }} komentar</span>
                    </div>

                    {{-- TOMBOL LIKE --}}
                    <div class="post-actions">

                        @if(session('logged_in') && $joined)

                            @if($isLiked)
                                <form
                                    action="{{ route('komunitas.post.unlike', $postId) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn liked">
                                        ❤️ Disukai
                                    </button>
                                </form>
                            @else
                                <form
                                    action="{{ route('komunitas.post.like', $postId) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button type="submit" class="action-btn">
                                        🤍 Suka
                                    </button>
                                </form>
                            @endif

                            <button
                                type="button"
                                class="action-btn"
                                onclick="document.getElementById('comment-form-{{ $postId }}').scrollIntoView({behavior:'smooth',block:'center'});"
                            >
                                💬 Komentar
                            </button>

                        @else
                            <a href="{{ route('login') }}" class="action-btn">
                                🤍 Login untuk menyukai
                            </a>
                        @endif

                    </div>

                    {{-- DAFTAR KOMENTAR --}}
                    <div class="comment-area">

                        <div class="comment-title">
                            Komentar ({{ $totalComment }})
                        </div>

                        @if(!empty($comments))

                            @foreach($comments as $comment)

                                @php
                                    $commentId = $comment['id_komentar'] ?? $comment['Id_Komentar'] ?? '';
                                    $commentMemberId = $comment['id_anggota'] ?? $comment['Id_Anggota'] ?? '';
                                    $commentPhoto = $comment['foto_profil'] ?? '';
                                    $commentName = $comment['nama'] ?? 'Anggota Cookspace';
                                    $commentContent = $comment['isi_komentar'] ?? '';
                                    $commentDate = $comment['tanggal'] ?? '-';

                                    $isCommentOwner =
                                        session('logged_in') &&
                                        session('member_id') &&
                                        $commentMemberId !== '' &&
                                        (string) $commentMemberId === (string) session('member_id');
                                @endphp

                                <div class="comment-item">

                                    <img
                                        src="{{ $commentPhoto ?: 'https://placehold.co/100x100/F0E6DA/6B4F3A?text=User' }}"
                                        alt="Foto anggota"
                                        onerror="this.onerror=null;this.src='https://placehold.co/100x100/F0E6DA/6B4F3A?text=User';"
                                    >

                                    <div class="comment-bubble">
                                        <strong>{{ $commentName }}</strong>
                                        <p>{{ $commentContent }}</p>

                                        <div class="comment-footer">
                                            <small>{{ $commentDate }}</small>

                                            @if($isCommentOwner && $commentId !== '')
                                                <form
                                                    action="{{ route('komunitas.comment.delete', [$communityId, $commentId]) }}"
                                                    method="POST"
                                                    class="comment-delete-form"
                                                    onsubmit="return confirm('Yakin ingin menghapus komentar ini?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="comment-delete-btn"
                                                    >
                                                        🗑 Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        @else
                            <p style="font-size:12px;color:#96887C;">
                                Belum ada komentar. Jadilah yang pertama!
                            </p>
                        @endif

                        {{-- FORM KOMENTAR --}}
                        @if(session('logged_in') && $joined)

                            <form
                                id="comment-form-{{ $postId }}"
                                class="comment-form"
                                action="{{ route('komunitas.comment.store', $postId) }}"
                                method="POST"
                            >
                                @csrf

                                <textarea
                                    name="isi_komentar"
                                    maxlength="1000"
                                    placeholder="Tulis komentar..."
                                    required
                                ></textarea>

                                <button type="submit" class="comment-submit">
                                    Kirim
                                </button>
                            </form>

                        @elseif(!session('logged_in'))

                            <div class="login-note" style="margin-top:12px;">
                                Login untuk memberikan komentar.
                            </div>

                        @endif

                    </div>

                </article>

            @endforeach

        @else

            <div class="empty-card">
                <div class="empty-icon">🍲</div>
                <h3>Belum Ada Postingan</h3>
                <p>
                    Belum ada anggota yang membagikan cerita di komunitas ini.<br>
                    Jadilah yang pertama membagikan pengalamanmu!
                </p>
            </div>

        @endif
    </section>

    {{-- DAFTAR ANGGOTA + FITUR FOLLOW --}}
    <section class="section">
        <h2 class="section-title">Anggota Komunitas 👥</h2>

        @if(!empty($members) && count($members) > 0)

            <div class="member-list">

                @foreach($members as $member)

                    @php
                        $memberId = $member['id_anggota'] ?? $member['Id_Anggota'] ?? '';
                        $memberPhoto = $member['foto_profil'] ?? $member['Foto_Profil'] ?? $member['foto'] ?? '';
                        $memberName = $member['nama'] ?? $member['Nama'] ?? $member['nama_anggota'] ?? 'Anggota Cookspace';
                        $memberUsername = $member['username'] ?? $member['Username'] ?? 'Anggota';

                        $totalFollowers = $member['total_followers'] ?? 0;
                        $totalFollowing = $member['total_following'] ?? 0;
                        $isFollowing = filter_var(
                            $member['is_following'] ?? false,
                            FILTER_VALIDATE_BOOLEAN
                        );

                        $isOwnAccount =
                            session('logged_in') &&
                            session('member_id') &&
                            (string) session('member_id') === (string) $memberId;
                    @endphp

                    <div class="member-card">

                        <img
                            src="{{ $memberPhoto ?: 'https://placehold.co/100x100/F0E6DA/6B4F3A?text=User' }}"
                            alt="Foto anggota"
                            class="member-avatar"
                            onerror="this.onerror=null;this.src='https://placehold.co/100x100/F0E6DA/6B4F3A?text=User';"
                        >

                        <div class="member-details">

                            <div class="member-name">{{ $memberName }}</div>

                            <div class="member-status">
                                {{ $memberUsername }}
                            </div>

                            {{-- JUMLAH FOLLOWERS DAN FOLLOWING --}}
                            <div class="follow-stats">

                                <a href="{{ route('anggota.followers', $memberId) }}"
                                   style="color:inherit;text-decoration:none;">
                                    <strong>{{ $totalFollowers }}</strong> Pengikut
                                </a>

                                <a href="{{ route('anggota.following', $memberId) }}"
                                   style="color:inherit;text-decoration:none;">
                                    <strong>{{ $totalFollowing }}</strong> Mengikuti
                                </a>

                            </div>

                            {{-- TOMBOL FOLLOW / UNFOLLOW --}}
                            <div class="follow-actions">

                                @if($isOwnAccount)

                                    <span class="self-label">Akun Kamu</span>

                                @elseif(session('logged_in') && session('member_id'))

                                    @if($isFollowing)

                                        <div style="display:flex; gap:8px; flex-wrap:wrap;">

                                            <a
                                                href="{{ route('anggota.following', session('member_id')) }}"
                                                class="follow-btn btn-unfollow"
                                                style="text-decoration:none;"
                                            >
                                                ✓ Mengikuti
                                            </a>

                                            <form
                                                action="{{ route('anggota.unfollow', $memberId) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="follow-btn btn-follow">
                                                    Batal Ikuti
                                                </button>
                                            </form>

                                        </div>

                                    @else

                                        <form action="{{ route('anggota.follow', $memberId) }}" method="POST">
                                            @csrf

                                            <button type="submit" class="follow-btn btn-follow">
                                                + Follow
                                            </button>
                                        </form>

                                    @endif

                                @else

                                    <a href="{{ route('login') }}"
                                       class="follow-btn btn-follow"
                                       style="display:inline-block;text-decoration:none;">
                                        + Follow
                                    </a>

                                @endif

                            </div>

                        </div> {{-- penutup member-details --}}

                    </div> {{-- penutup member-card --}}

                @endforeach

            </div> {{-- penutup member-list --}}

        @else

            <div class="empty-card">
                <div class="empty-icon">👥</div>
                <h3>Belum Ada Anggota</h3>
                <p>Daftar anggota komunitas akan ditampilkan di sini.</p>
            </div>

        @endif
    </section>

</main>

<footer>
    © 2026 Cookspace. Made with love. ♡
</footer>

</body>
</html>