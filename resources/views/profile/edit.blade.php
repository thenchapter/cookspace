<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FFF8F0;
            color: #6B4F3A;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            color: #E86A33;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 34px;
            color: #593D2B;
            margin-bottom: 8px;
        }

        .page-description {
            color: #987D69;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .card {
            background: #FFFFFF;
            border: 1px solid #F1E3D6;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(107, 79, 58, 0.06);
            margin-bottom: 24px;
        }

        .profile-photo {
            text-align: center;
            margin-bottom: 28px;
        }

        .profile-photo img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #F9D8C5;
            margin-bottom: 12px;
        }

        .profile-photo p {
            font-size: 13px;
            color: #987D69;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #6B4F3A;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #EAD9C9;
            border-radius: 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #593D2B;
            background: #FFFCF9;
            outline: none;
            transition: 0.2s;
        }

        input:focus,
        textarea:focus {
            border-color: #E86A33;
            box-shadow: 0 0 0 3px rgba(232, 106, 51, 0.10);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input[type="file"] {
            background: #FFFFFF;
        }

        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 26px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 22px;
            border: none;
            border-radius: 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: #E86A33;
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background: #CF5524;
        }

        .btn-secondary {
            background: #F4EAE0;
            color: #76563E;
        }

        .btn-secondary:hover {
            background: #EBDACB;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-success {
            background: #E8F5E9;
            color: #28633A;
            border: 1px solid #C7E6CC;
        }

        .alert-error {
            background: #FFF0ED;
            color: #B63C2D;
            border: 1px solid #F3C9C1;
        }

        .error-text {
            color: #C0392B;
            font-size: 12px;
            margin-top: 6px;
        }

        .delete-card {
            background: #FFFFFF;
            border: 1px solid #F0C9C2;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(107, 79, 58, 0.04);
        }

        .delete-title {
            font-family: 'Fraunces', serif;
            font-size: 23px;
            color: #B63C2D;
            margin-bottom: 10px;
        }

        .delete-description {
            color: #987D69;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .warning-box {
            background: #FFF3F0;
            border: 1px solid #F4C8BE;
            border-radius: 12px;
            padding: 15px;
            color: #A33D30;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .btn-delete {
            background: #C94335;
            color: #FFFFFF;
        }

        .btn-delete:hover {
            background: #A92F25;
        }

        .delete-form {
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 14px;
            }

            .card,
            .delete-card {
                padding: 22px 18px;
            }

            .page-title {
                font-size: 29px;
            }

            .button-group {
                flex-direction: column;
            }

            .button-group .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ url('/') }}" class="back-link">
        ← Kembali ke Cookspace
    </a>

    <h1 class="page-title">Edit Profil</h1>
    <p class="page-description">
        Perbarui informasi akun dan profil Cookspace kamu.
    </p>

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

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">

        <form action="{{ route('profile.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="profile-photo">
                @php
                    // Ambil foto dari session login
                    $photo = session('member_photo')
                        ?: session('foto_profil')
                        ?: '';

                    $photo = is_string($photo) ? trim($photo) : '';

                    // Ubah URL Google Drive menjadi URL thumbnail
                    if ($photo && str_contains($photo, 'drive.google.com')) {
                        $fileId = '';

                        if (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $photo, $matches)) {
                            $fileId = $matches[1];
                        } elseif (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $photo, $matches)) {
                            $fileId = $matches[1];
                        }

                        if ($fileId) {
                            $photo = 'https://drive.google.com/thumbnail?id='
                                . $fileId . '&sz=w400';
                        }
                    }

                    $avatar = $photo ?: 'https://ui-avatars.com/api/?name=' .
                        urlencode(session('member_name', 'Anggota')) .
                        '&background=E86A33&color=ffffff&size=200';
                @endphp

                <img
                    src="{{ $avatar }}"
                    alt="Foto Profil"
                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Anggota&background=E86A33&color=ffffff&size=200';"
                >

                <p>Foto profil kamu</p>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', session('member_name', '')) }}"
                    required
                >
                @error('nama')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', session('member_username', '')) }}"
                    required
                >
                @error('username')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', session('member_email', '')) }}"
                    required
                >
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="bio">Bio</label>
                <textarea
                    id="bio"
                    name="bio"
                    placeholder="Ceritakan sedikit tentang dirimu..."
                >{{ old('bio', session('member_bio', '')) }}</textarea>
                @error('bio')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto_profil">Ganti Foto Profil</label>
                <input
                    type="file"
                    id="foto_profil"
                    name="foto_profil"
                    accept="image/jpeg,image/png,image/webp"
                >
                <small style="display:block; margin-top:7px; color:#987D69;">
                    Format JPG, PNG, atau WEBP. Maksimal 5 MB.
                </small>
                @error('foto_profil')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ url('/') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>

    <div class="delete-card">

        <h2 class="delete-title">Hapus Akun</h2>

        <p class="delete-description">
            Jika kamu tidak ingin menggunakan Cookspace lagi,
            kamu dapat menghapus akunmu secara permanen.
        </p>

        <div class="warning-box">
            <strong>Perhatian!</strong><br>
            Penghapusan akun akan menghapus profil dan data terkait
            akunmu. Tindakan ini tidak dapat dibatalkan.
            Pastikan kamu benar-benar ingin melanjutkan.
        </div>

        <form
            action="{{ route('account.destroy') }}"
            method="POST"
            class="delete-form"
            onsubmit="return confirmDeleteAccount()"
        >

            @csrf
            @method('DELETE')

            <div class="form-group">
                <label for="delete_password">
                    Masukkan Kata Sandi untuk Konfirmasi
                </label>

                <input
                    type="password"
                    id="delete_password"
                    name="password"
                    placeholder="Masukkan kata sandi akun"
                    autocomplete="current-password"
                    required
                >

                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-delete">
                Hapus Akun Saya
            </button>

        </form>

    </div>

</div>

<script>
    function confirmDeleteAccount() {
        return confirm(
            'Apakah kamu benar-benar yakin ingin menghapus akun Cookspace?\n\n' +
            'Seluruh data yang berkaitan dengan akunmu akan dihapus. ' +
            'Tindakan ini tidak dapat dibatalkan.'
        );
    }
</script>

</body>
</html>