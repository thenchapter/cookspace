<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep - Cookspace</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FFF8F0;
            color: #6B4F3A;
            padding: 35px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            color: #E86A33;
            text-decoration: none;
            font-weight: 700;
            margin-bottom: 25px;
        }

        h1 {
            font-family: 'Fraunces', serif;
            font-size: 36px;
            color: #6B4F3A;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #927D6B;
            margin-bottom: 28px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(107, 79, 58, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #E8DCCF;
            border-radius: 10px;
            background: #FFFCF8;
            color: #6B4F3A;
            font: inherit;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #E86A33;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .hint {
            display: block;
            color: #9B8A7B;
            font-size: 12px;
            margin-top: 6px;
        }

        .preview {
            display: none;
            width: 100%;
            max-height: 260px;
            object-fit: cover;
            border-radius: 12px;
            margin-top: 12px;
        }

        .process-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .process-preview img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 13px 22px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .btn-submit {
            background: #E86A33;
            color: white;
            flex: 1;
        }

        .btn-submit:hover {
            background: #CF5727;
        }

        .btn-cancel {
            background: #F2E8DD;
            color: #6B4F3A;
        }

        .error {
            color: #C0392B;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #FDE8E5;
            color: #A93226;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-card {
                padding: 20px;
            }

            h1 {
                font-size: 29px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('resep.index') }}" class="back">← Kembali ke Resep</a>

    <h1>Bagikan Resepmu 🍳</h1>
    <p class="subtitle">Ceritakan kreasi masakanmu dan bagikan inspirasi kepada komunitas Cookspace.</p>

    @if ($errors->any())
        <div class="alert">
            <strong>Periksa kembali data yang kamu masukkan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul">Nama Resep *</label>
                <input type="text" id="judul" name="judul"
                       value="{{ old('judul') }}"
                       placeholder="Contoh: Nasi Goreng Spesial" required>
                @error('judul') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori *</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    @foreach (['Makanan Utama', 'Makanan Pembuka', 'Makanan Penutup', 'Camilan', 'Minuman', 'Kue dan Roti', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Resep *</label>
                <textarea id="deskripsi" name="deskripsi"
                          placeholder="Ceritakan sedikit tentang resep ini..." required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="bahan">Bahan-bahan *</label>
                <textarea id="bahan" name="bahan"
                          placeholder="Contoh:&#10;2 butir telur&#10;1 piring nasi&#10;2 siung bawang putih"
                          required>{{ old('bahan') }}</textarea>
                @error('bahan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="langkah">Langkah Memasak *</label>
                <textarea id="langkah" name="langkah"
                          placeholder="Tuliskan langkah-langkah memasak secara berurutan..."
                          required>{{ old('langkah') }}</textarea>
                @error('langkah') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="tingkat_kesulitan">Tingkat Kesulitan *</label>
                    <select id="tingkat_kesulitan" name="tingkat_kesulitan" required>
                        <option value="">Pilih tingkat</option>
                        @foreach (['Mudah', 'Sedang', 'Sulit'] as $tingkat)
                            <option value="{{ $tingkat }}" {{ old('tingkat_kesulitan') == $tingkat ? 'selected' : '' }}>
                                {{ $tingkat }}
                            </option>
                        @endforeach
                    </select>
                    @error('tingkat_kesulitan') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="waktu_memasak">Waktu Memasak *</label>
                    <input type="text" id="waktu_memasak" name="waktu_memasak"
                           value="{{ old('waktu_memasak') }}"
                           placeholder="Contoh: 30 menit" required>
                    @error('waktu_memasak') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="porsi">Jumlah Porsi *</label>
                <input type="number" id="porsi" name="porsi"
                       value="{{ old('porsi') }}"
                       min="1" placeholder="Contoh: 2" required>
                @error('porsi') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="foto_resep">Foto Utama Resep *</label>
                <input type="file" id="foto_resep" name="foto_resep"
                       accept="image/jpeg,image/png,image/webp" required>
                <small class="hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small>
                <img id="mainPreview" class="preview" alt="Pratinjau foto resep">
                @error('foto_resep') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="foto_proses">Foto Proses Memasak</label>
                <input type="file" id="foto_proses" name="foto_proses[]"
                       accept="image/jpeg,image/png,image/webp" multiple>
                <small class="hint">Opsional, maksimal 10 foto. Setiap foto maksimal 5 MB.</small>
                <div id="processPreview" class="process-preview"></div>
                @error('foto_proses') <div class="error">{{ $message }}</div> @enderror
                @foreach ($errors->get('foto_proses.*') as $messages)
                    @foreach ($messages as $message)
                        <div class="error">{{ $message }}</div>
                    @endforeach
                @endforeach
            </div>

            <div class="buttons">
                <a href="{{ route('resep.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit">Publikasikan Resep</button>
            </div>
        </form>
    </div>
</div>

<script>
    const mainInput = document.getElementById('foto_resep');
    const mainPreview = document.getElementById('mainPreview');

    mainInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            mainPreview.src = URL.createObjectURL(file);
            mainPreview.style.display = 'block';
        } else {
            mainPreview.removeAttribute('src');
            mainPreview.style.display = 'none';
        }
    });

    const processInput = document.getElementById('foto_proses');
    const processPreview = document.getElementById('processPreview');

    processInput.addEventListener('change', function () {
        processPreview.innerHTML = '';

        Array.from(this.files).forEach(file => {
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = 'Pratinjau foto proses';
            processPreview.appendChild(image);
        });
    });
</script>
</body>
</html>