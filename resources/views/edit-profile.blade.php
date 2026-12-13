<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Cookspace</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            min-height:100vh;
            background:#FFF8F0;
            color:#35271F;
            font-family:'DM Sans',sans-serif;
        }

        .navbar {
            background:white;
            border-bottom:1px solid #EEE3D8;
            padding:18px 6%;
        }

        .logo {
            font-family:'Fraunces',serif;
            font-size:25px;
            font-weight:700;
            color:#6B4F3A;
            text-decoration:none;
        }

        .container {
            width:min(650px,90%);
            margin:45px auto;
        }

        h1 {
            font-family:'Fraunces',serif;
            color:#6B4F3A;
            font-size:34px;
            margin-bottom:8px;
        }

        .description {
            color:#96887C;
            font-size:13px;
            margin-bottom:25px;
        }

        .form-card {
            background:white;
            padding:30px;
            border:1px solid #EEE3D8;
            border-radius:22px;
            box-shadow:0 12px 35px rgba(107,79,58,.07);
        }

        .form-group { margin-bottom:20px; }

        label {
            display:block;
            font-size:13px;
            font-weight:700;
            color:#6B4F3A;
            margin-bottom:8px;
        }

        input, textarea {
            width:100%;
            padding:13px 15px;
            border:1px solid #E8DED3;
            border-radius:12px;
            font-family:inherit;
            font-size:13px;
            outline:none;
            background:#FFFCF9;
        }

        input:focus, textarea:focus {
            border-color:#E86A33;
        }

        input:disabled {
            background:#F3ECE5;
            color:#96887C;
            cursor:not-allowed;
        }

        textarea {
            min-height:110px;
            resize:vertical;
        }

        .profile-photo {
            display:flex;
            align-items:center;
            gap:20px;
            margin-bottom:15px;
        }

        .profile-photo img {
            width:95px;
            height:95px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #E8DED3;
            background:#F3ECE5;
        }

        .photo-info {
            color:#96887C;
            font-size:12px;
            line-height:1.7;
        }

        .photo-input {
            padding:10px;
            background:#FFFCF9;
        }

        .buttons {
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            margin-top:25px;
        }

        .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:13px 22px;
            border-radius:30px;
            border:none;
            font-family:inherit;
            font-size:13px;
            font-weight:700;
            cursor:pointer;
            text-decoration:none;
        }

        .btn-primary {
            background:#E86A33;
            color:white;
        }

        .btn-primary:hover {
            background:#D95727;
        }

        .btn-outline {
            background:white;
            color:#6B4F3A;
            border:1px solid #EEE3D8;
        }

        .error {
            color:#C0392B;
            font-size:12px;
            margin-top:6px;
        }

        .error-box {
            background:#FDECEC;
            color:#B83232;
            padding:13px 15px;
            border-radius:10px;
            font-size:13px;
            margin-bottom:20px;
        }

        .success-box {
            background:#EAF0E4;
            color:#557548;
            padding:13px 15px;
            border-radius:10px;
            font-size:13px;
            margin-bottom:20px;
        }

        @media(max-width:600px) {
            .form-card { padding:22px; }
            h1 { font-size:29px; }

            .profile-photo {
                align-items:flex-start;
                flex-direction:column;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="/" class="logo">🍳 Cookspace</a>
    </header>

    <main class="container">

        <h1>Edit Profil</h1>

        <p class="description">
            Perbarui informasi akun Cookspace milikmu.
        </p>

        <div class="form-card">

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="success-box">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- FOTO PROFIL -->
                <div class="form-group">
                    <label>Foto Profil</label>

                    <div class="profile-photo">
                        <img
                            id="photoPreview"
                            src="{{ session('member_photo') ?: 'https://ui-avatars.com/api/?name=' . urlencode(session('member_name', 'Anggota')) . '&background=E86A33&color=fff' }}"
                            alt="Foto Profil">

                        <div class="photo-info">
                            Pilih foto untuk mengganti foto profilmu.
                            <br>
                            Format JPG, JPEG, PNG, atau WEBP.
                            <br>
                            Maksimal ukuran 2 MB.
                        </div>
                    </div>

                    <input
                        type="file"
                        name="foto_profil"
                        id="fotoProfil"
                        class="photo-input"
                        accept="image/jpeg,image/png,image/webp">

                    @error('foto_profil')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', session('member_name')) }}"
                        placeholder="Masukkan nama lengkap"
                        required>
                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        value="{{ old('username', session('member_username')) }}"
                        placeholder="Masukkan username"
                        required>
                    @error('username')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        value="{{ session('member_email') }}"
                        disabled>
                    <small style="color:#96887C;font-size:11px;">
                        Email belum dapat diubah.
                    </small>
                </div>

                <div class="form-group">
                    <label>Bio</label>
                    <textarea
                        name="bio"
                        placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', session('member_bio')) }}</textarea>
                    @error('bio')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="/profil" class="btn btn-outline">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </main>

    <script>
        const fotoInput = document.getElementById('fotoProfil');
        const photoPreview = document.getElementById('photoPreview');

        fotoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                photoPreview.src = URL.createObjectURL(file);
            }
        });
    </script>

</body>
</html>