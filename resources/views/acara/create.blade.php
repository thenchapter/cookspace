<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Acara - Cookspace</title>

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

        button, input, textarea, select {
            font-family: inherit;
        }

        .container {
            width: min(850px, 90%);
            margin: auto;
        }

        .navbar {
            background: rgba(255, 248, 240, .96);
            border-bottom: 1px solid var(--border);
        }

        .nav-content {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        .back-link {
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
        }

        .back-link:hover {
            color: var(--orange);
        }

        .page-heading {
            text-align: center;
            padding: 55px 0 30px;
        }

        .eyebrow {
            color: var(--orange);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .page-heading h1 {
            font-family: 'Fraunces', serif;
            font-size: clamp(34px, 5vw, 46px);
            color: var(--dark);
            margin-bottom: 12px;
        }

        .page-heading h1 span {
            color: var(--orange);
            font-style: italic;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 35px;
            margin-bottom: 70px;
            box-shadow: 0 12px 35px #6b4f3a0b;
        }

        .form-title {
            font-family: 'Fraunces', serif;
            color: var(--brown);
            font-size: 23px;
            margin-bottom: 7px;
        }

        .form-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 28px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .required {
            color: var(--orange);
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            color: var(--dark);
            background: #FFFCF9;
            font-size: 13px;
            transition: .3s;
        }

        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px #E86A3315;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
            line-height: 1.7;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .help-text {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 7px;
        }

        .photo-preview {
            display: none;
            width: 100%;
            max-height: 260px;
            object-fit: cover;
            border-radius: 13px;
            margin-top: 14px;
            border: 1px solid var(--border);
        }

        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-error {
            background: #FCE8E5;
            color: #A33D2D;
        }

        .error-text {
            color: #C0392B;
            font-size: 11px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 21px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: .3s;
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
            background: transparent;
            color: var(--brown);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: #F8F0E8;
        }

        footer {
            background: #382B23;
            color: #B7A99C;
            padding: 30px 0;
            text-align: center;
            font-size: 12px;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 23px 18px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }

            .logo {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <div class="container nav-content">

            <a href="{{ url('/') }}" class="logo">
                <span class="logo-icon">🍳</span>
                Cookspace
            </a>

            <a href="{{ route('acara.index') }}" class="back-link">
                ← Kembali ke Acara
            </a>

        </div>
    </header>


    <main class="container">

        <section class="page-heading">
            <div class="eyebrow">COOKSPACE COMMUNITY</div>

            <h1>Buat <span>Acara Baru.</span></h1>

            <p>
                Bagikan kegiatan menarik dan ajak anggota Cookspace
                untuk belajar serta memasak bersama.
            </p>
        </section>


        <section class="form-card">

            <h2 class="form-title">Informasi Acara</h2>

            <p class="form-subtitle">
                Lengkapi informasi di bawah ini untuk membuat acara baru.
                Kolom bertanda <span class="required">*</span> wajib diisi.
            </p>


            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali data acara:</strong>

                    <ul style="padding-left: 20px; margin-top: 7px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form
                action="{{ route('acara.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="form-group">
                    <label for="nama_acara">
                        Nama Acara <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_acara"
                        name="nama_acara"
                        class="form-control"
                        placeholder="Contoh: Workshop Membuat Dessert"
                        value="{{ old('nama_acara') }}"
                        maxlength="150"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="deskripsi">
                        Deskripsi Acara <span class="required">*</span>
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="form-control"
                        placeholder="Ceritakan kegiatan yang akan dilaksanakan..."
                        maxlength="3000"
                        required
                    >{{ old('deskripsi') }}</textarea>
                </div>


                <div class="form-row">

                    <div class="form-group">
                        <label for="tanggal_acara">
                            Tanggal Acara <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            id="tanggal_acara"
                            name="tanggal_acara"
                            class="form-control"
                            value="{{ old('tanggal_acara') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="waktu_acara">
                            Waktu Acara <span class="required">*</span>
                        </label>

                        <input
                            type="time"
                            id="waktu_acara"
                            name="waktu_acara"
                            class="form-control"
                            value="{{ old('waktu_acara') }}"
                            required
                        >
                    </div>

                </div>


                <div class="form-group">
                    <label for="lokasi">
                        Lokasi Acara <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="lokasi"
                        name="lokasi"
                        class="form-control"
                        placeholder="Contoh: Aula Universitas atau Online"
                        value="{{ old('lokasi') }}"
                        maxlength="255"
                        required
                    >
                </div>


                <div class="form-row">

                    <div class="form-group">
                        <label for="jenis_acara">
                            Jenis Acara <span class="required">*</span>
                        </label>

                        <select
                            id="jenis_acara"
                            name="jenis_acara"
                            class="form-control"
                            required
                        >
                            <option value="">Pilih jenis acara</option>

                            @foreach ([
                                'Workshop',
                                'Cooking Class',
                                'Seminar',
                                'Gathering',
                                'Kompetisi Memasak',
                                'Demo Memasak',
                                'Lainnya'
                            ] as $jenis)
                                <option
                                    value="{{ $jenis }}"
                                    {{ old('jenis_acara') == $jenis ? 'selected' : '' }}
                                >
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-group">
                        <label for="kapasitas">
                            Kapasitas Peserta <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            id="kapasitas"
                            name="kapasitas"
                            class="form-control"
                            placeholder="Contoh: 30"
                            value="{{ old('kapasitas') }}"
                            min="1"
                            step="1"
                            required
                        >

                        <small class="help-text">
                            Masukkan jumlah maksimal peserta.
                        </small>
                    </div>

                </div>


                <div class="form-group">
                    <label for="foto_acara">
                        Foto Acara
                    </label>

                    <input
                        type="file"
                        id="foto_acara"
                        name="foto_acara"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small class="help-text">
                        Format JPG, JPEG, PNG, atau WebP. Maksimal 5 MB.
                    </small>

                    <img
                        id="photoPreview"
                        class="photo-preview"
                        alt="Pratinjau foto acara"
                    >
                </div>


                <div class="form-actions">

                    <a
                        href="{{ route('acara.index') }}"
                        class="btn btn-outline"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Acara →
                    </button>

                </div>

            </form>

        </section>

    </main>


    <footer>
        © 2026 Cookspace. Made with ♡ and a little bit of flour.
    </footer>


    <script>
        const photoInput = document.getElementById('foto_acara');
        const photoPreview = document.getElementById('photoPreview');

        photoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                photoPreview.style.display = 'none';
                photoPreview.removeAttribute('src');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Pilih foto dengan format JPG, PNG, atau WebP.');
                this.value = '';
                photoPreview.style.display = 'none';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                this.value = '';
                photoPreview.style.display = 'none';
                return;
            }

            photoPreview.src = URL.createObjectURL(file);
            photoPreview.style.display = 'block';
        });
    </script>

</body>
</html>