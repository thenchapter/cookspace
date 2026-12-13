<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Komunitas - Cookspace</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #FFF8F0;
            --orange: #E86A33;
            --orange-dark: #D95727;
            --brown: #6B4F3A;
            --dark: #35271F;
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
            padding: 30px 15px;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
        }

        h1 {
            font-family: 'Fraunces', serif;
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 32px;
        }

        .subtitle {
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: 700;
            font-size: 14px;
            color: var(--brown);
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: var(--dark);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--orange);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .upload-box {
            border: 2px dashed var(--border);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            background: #FFFCF8;
        }

        .upload-icon {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .upload-box p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 15px;
        }

        .file-input {
            display: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 13px 23px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            margin-top: 25px;
            font-family: inherit;
            transition: .2s;
        }

        .btn-submit {
            background: var(--orange);
            color: white;
        }

        .btn-submit:hover {
            background: var(--orange-dark);
        }

        .btn-back {
            background: #F2ECE6;
            color: var(--brown);
            margin-left: 8px;
        }

        .btn-upload {
            background: var(--orange);
            color: white;
            margin-top: 0;
        }

        .btn-change {
            background: #F2ECE6;
            color: var(--brown);
            margin-top: 12px;
        }

        .btn-remove {
            background: #FDECEC;
            color: #B42318;
            margin-top: 12px;
            margin-left: 8px;
        }

        .preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }

        .preview-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 13px;
            border: 1px solid var(--border);
        }

        .preview-name {
            font-size: 12px;
            color: var(--muted);
            margin-top: 10px;
            overflow-wrap: anywhere;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px 15px;
            background: #FDECEC;
            color: #B42318;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .hint {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
            line-height: 1.6;
        }

        @media(max-width: 500px) {
            .container {
                padding: 23px;
                margin: 10px auto;
            }

            h1 {
                font-size: 27px;
            }

            .btn {
                width: 100%;
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Buat Komunitas Baru</h1>

    <p class="subtitle">
        Buat komunitas kuliner dan ajak anggota Cookspace
        untuk berbagi pengalaman serta inspirasi memasak.
    </p>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            Mohon periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form
        action="{{ route('komunitas.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <label for="nama_komunitas">Nama Komunitas</label>
        <input
            type="text"
            id="nama_komunitas"
            name="nama_komunitas"
            value="{{ old('nama_komunitas') }}"
            placeholder="Contoh: Pecinta Masakan Nusantara"
            required
        >
        @error('nama_komunitas')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="kategori">Kategori Komunitas</label>
        <select id="kategori" name="kategori" required>
            <option value="">Pilih kategori komunitas</option>

            @foreach([
                'Masakan Nusantara',
                'Dessert',
                'Makanan Sehat',
                'Kuliner',
                'Kue dan Roti',
                'Minuman',
                'Lainnya'
            ] as $kategori)
                <option value="{{ $kategori }}"
                    {{ old('kategori') == $kategori ? 'selected' : '' }}>
                    {{ $kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="deskripsi">Deskripsi Komunitas</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            placeholder="Ceritakan tentang komunitas yang ingin kamu buat..."
            required
        >{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Foto Komunitas</label>

        <div class="upload-box">
            <div class="upload-icon">📷</div>

            <p>
                Pilih foto dari komputer atau HP kamu.
                Foto akan ditampilkan terlebih dahulu sebelum disimpan.
            </p>

            <input
                type="file"
                id="foto"
                name="foto"
                class="file-input"
                accept="image/jpeg,image/png,image/webp"
            >

            <button
                type="button"
                class="btn btn-upload"
                id="choosePhoto"
            >
                + Pilih Foto
            </button>

            <div class="preview-container" id="previewContainer">
                <img
                    src=""
                    alt="Pratinjau foto komunitas"
                    class="preview-image"
                    id="previewImage"
                >

                <p class="preview-name" id="previewName"></p>

                <button
                    type="button"
                    class="btn btn-change"
                    id="changePhoto"
                >
                    Ganti Foto
                </button>

                <button
                    type="button"
                    class="btn btn-remove"
                    id="removePhoto"
                >
                    Hapus Foto
                </button>
            </div>
        </div>

        <p class="hint">
            Format foto: JPG, PNG, atau WEBP. Ukuran maksimal 5 MB.
        </p>

        @error('foto')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-submit">
            Buat Komunitas
        </button>

        <a href="{{ route('komunitas.index') }}" class="btn btn-back">
            Kembali
        </a>

    </form>

</div>

<script>
    const fotoInput = document.getElementById('foto');
    const choosePhoto = document.getElementById('choosePhoto');
    const changePhoto = document.getElementById('changePhoto');
    const removePhoto = document.getElementById('removePhoto');

    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewImage');
    const previewName = document.getElementById('previewName');

    let previewUrl = null;

    choosePhoto.addEventListener('click', function () {
        fotoInput.click();
    });

    changePhoto.addEventListener('click', function () {
        fotoInput.click();
    });

    fotoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Pilih foto dengan format JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            this.value = '';
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        previewImage.src = previewUrl;
        previewName.textContent = file.name;

        previewContainer.style.display = 'block';
        choosePhoto.style.display = 'none';
    });

    removePhoto.addEventListener('click', function () {
        fotoInput.value = '';

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        previewImage.src = '';
        previewName.textContent = '';
        previewContainer.style.display = 'none';
        choosePhoto.style.display = 'inline-flex';
    });
</script>

</body>
</html>