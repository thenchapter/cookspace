<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resep - Cookspace</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FFF8F0;
            color: #6B4F3A;
        }

        nav {
            background: #FFF8F0;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #F0E3D5;
        }

        .logo {
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            color: #E86A33;
            text-decoration: none;
        }

        .back {
            color: #6B4F3A;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .heading h1 {
            font-family: 'Fraunces', serif;
            font-size: 36px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #987D68;
            font-size: 14px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(107, 79, 58, 0.07);
        }

        .form-group { margin-bottom: 23px; }

        label {
            display: block;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #E8DCCE;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #6B4F3A;
            background: #FFFCF9;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #E86A33;
        }

        textarea { min-height: 120px; resize: vertical; }

        .photo-box {
            border: 2px dashed #E8DCCE;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            background: #FFFCF9;
        }

        .photo-box p {
            font-size: 13px;
            color: #987D68;
            margin-bottom: 15px;
        }

        .photo-box input[type="file"] {
            border: none;
            background: transparent;
            padding: 8px 0;
        }

        .photo-hint {
            font-size: 12px !important;
            margin-top: 9px;
            margin-bottom: 0 !important;
            text-align: left;
            line-height: 1.6;
        }

        .photo-preview {
            max-width: 100%;
            max-height: 250px;
            border-radius: 12px;
            margin: 15px auto 0;
            object-fit: cover;
        }

        .current-photo {
            max-width: 100%;
            max-height: 230px;
            border-radius: 12px;
            margin: 10px auto 15px;
            object-fit: cover;
            display: block;
        }

        .process-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }

        .process-preview img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #E8DCCE;
        }

        .error-box {
            background: #FFF0ED;
            color: #B93825;
            border: 1px solid #F3C5BB;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .error-box ul { padding-left: 20px; margin-top: 7px; }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 22px;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            border: none;
        }

        .btn-save {
            background: #E86A33;
            color: white;
            flex: 1;
        }

        .btn-save:hover { background: #D95724; }

        .btn-cancel {
            background: #F4EAE0;
            color: #6B4F3A;
        }

        @media (max-width: 600px) {
            nav { padding: 18px 5%; }
            .heading h1 { font-size: 29px; }
            .form-card { padding: 22px; }
            .button-group { flex-direction: column; }
        }
    </style>
</head>

<body>

<nav>
    <a href="/" class="logo">Cookspace.</a>
    <a href="{{ route('resep.index') }}" class="back">← Kembali ke Resep</a>
</nav>

<main class="container">

    <div class="heading">
        <h1>Edit Resep 🍳</h1>
        <p>Perbarui resep dan bagikan kembali kreasimu kepada komunitas Cookspace!</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div class="error-box">
                <strong>Resep belum berhasil diperbarui:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('resep.update', $recipe['id_resep']) }}"
              method="POST"
              enctype="multipart/form-data"
              id="formResep">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul">Judul Resep</label>
                <input type="text" id="judul" name="judul"
                       value="{{ old('judul', $recipe['judul'] ?? '') }}"
                       placeholder="Contoh: Nasi Goreng Spesial" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori resep</option>
                    @foreach (['Sarapan', 'Makanan Utama', 'Camilan', 'Dessert', 'Minuman', 'Vegetarian', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ old('kategori', $recipe['kategori'] ?? '') == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Resep</label>
                <textarea id="deskripsi" name="deskripsi"
                          placeholder="Ceritakan sedikit tentang resep ini..." required>{{ old('deskripsi', $recipe['deskripsi'] ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="bahan">Bahan-bahan</label>
                <textarea id="bahan" name="bahan"
                          placeholder="Tuliskan bahan-bahan yang diperlukan..." required>{{ old('bahan', $recipe['bahan'] ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="langkah">Langkah Memasak</label>
                <textarea id="langkah" name="langkah"
                          placeholder="Tuliskan langkah-langkah memasak..." required>{{ old('langkah', $recipe['langkah'] ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="tingkat_kesulitan">Tingkat Kesulitan</label>
                <select id="tingkat_kesulitan" name="tingkat_kesulitan" required>
                    <option value="">Pilih tingkat kesulitan</option>
                    @foreach (['Mudah', 'Sedang', 'Sulit'] as $tingkat)
                        <option value="{{ $tingkat }}"
                            {{ old('tingkat_kesulitan', $recipe['tingkat_kesulitan'] ?? '') == $tingkat ? 'selected' : '' }}>
                            {{ $tingkat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="waktu_memasak">Waktu Memasak (menit)</label>
                <input type="number" id="waktu_memasak" name="waktu_memasak"
                       value="{{ old('waktu_memasak', $recipe['waktu_memasak'] ?? '') }}"
                       min="1" required>
            </div>

            <div class="form-group">
                <label for="porsi">Jumlah Porsi</label>
                <input type="number" id="porsi" name="porsi"
                       value="{{ old('porsi', $recipe['porsi'] ?? '') }}"
                       min="1" required>
            </div>

            <!-- FOTO UTAMA -->
            <div class="form-group">
                <label>Foto Utama Masakan</label>

                <div class="photo-box">
                    <p>Foto saat ini:</p>

                    @if (!empty($recipe['foto_resep']))
                        <img src="{{ $recipe['foto_resep'] }}"
                             class="current-photo"
                             alt="Foto resep saat ini"
                             onerror="this.style.display='none'">
                    @else
                        <p>Belum ada foto utama.</p>
                    @endif

                    <p>Pilih file baru jika ingin mengganti foto utama.</p>

                    <input type="file" id="foto_resep" name="foto_resep"
                           accept="image/jpeg,image/png,image/webp">

                    <p class="photo-hint">
                        Kosongkan jika ingin mempertahankan foto lama. Maksimal 5 MB.
                    </p>

                    <img id="preview" class="photo-preview"
                         alt="Preview foto baru" style="display:none">
                </div>
            </div>

            <!-- FOTO PROSES -->
            <div class="form-group">
                <label>Foto Proses Memasak</label>

                <div class="photo-box">
                    <p>Foto proses yang tersimpan saat ini:</p>

                    @if (!empty($foto_proses_array))
                        <div class="process-preview">
                            @foreach ($foto_proses_array as $foto)
                                <img src="{{ $foto }}"
                                     alt="Foto proses saat ini"
                                     onerror="this.style.display='none'">
                            @endforeach
                        </div>
                    @else
                        <p>Belum ada foto proses.</p>
                    @endif

                    <p style="margin-top:18px">
                        Pilih file baru jika ingin mengganti seluruh foto proses.
                    </p>

                    <input type="file" id="foto_proses" name="foto_proses[]"
                           accept="image/jpeg,image/png,image/webp" multiple>

                    <p class="photo-hint">
                        Pilih maksimal 10 foto baru. Kosongkan jika ingin mempertahankan foto lama.
                    </p>

                    <div id="previewProses" class="process-preview"></div>
                </div>
            </div>

            <div class="button-group">
                <a href="{{ route('resep.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-save">Simpan Perubahan</button>
            </div>

        </form>
    </div>
</main>

<script>
    // Preview foto utama
    const inputFoto = document.getElementById('foto_resep');
    const preview = document.getElementById('preview');

    inputFoto.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
            preview.removeAttribute('src');
        }
    });

    // Preview foto proses baru
    const inputProses = document.getElementById('foto_proses');
    const previewProses = document.getElementById('previewProses');

    inputProses.addEventListener('change', function () {
        previewProses.innerHTML = '';

        const files = Array.from(this.files);

        if (files.length > 10) {
            alert('Maksimal 10 foto proses.');
            this.value = '';
            return;
        }

        files.forEach(function (file) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = 'Preview foto proses baru';
            previewProses.appendChild(img);
        });
    });
</script>

</body>
</html>