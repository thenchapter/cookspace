<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tantangan - Cookspace</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff8f2;
            color: #44352e;
            padding: 30px 15px;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            color: #b85c38;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .back-arrow {
            display: inline-block;
            color: #b85c38;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .back-arrow:hover {
            color: #8f4328;
        }

        label {
            display: block;
            margin: 16px 0 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            margin-top: 22px;
        }

        .btn-submit {
            background: #b85c38;
            color: white;
        }

        .btn-back {
            background: #eee;
            color: #44352e;
            margin-left: 8px;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            padding: 12px;
            background: #ffe5e5;
            color: #a52828;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        @media (max-width: 500px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('tantangan.index') }}" class="back-arrow">
        ← Kembali ke Tantangan
    </a>

    <h1>Buat Tantangan Baru</h1>
    <p class="subtitle">
        Ajak anggota Cookspace untuk mengikuti tantangan memasak.
    </p>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            Mohon periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <form action="{{ route('tantangan.store') }}" method="POST">
        @csrf

        <label for="judul">Judul Tantangan</label>
        <input
            type="text"
            id="judul"
            name="judul"
            value="{{ old('judul') }}"
            placeholder="Contoh: Tantangan Memasak Nasi Goreng"
            required
        >
        @error('judul')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="jenis">Jenis Tantangan</label>
        <select id="jenis" name="jenis" required>
            <option value="">Pilih jenis tantangan</option>

            <option value="Memasak" {{ old('jenis') == 'Memasak' ? 'selected' : '' }}>
                Memasak
            </option>

            <option value="Mingguan" {{ old('jenis') == 'Mingguan' ? 'selected' : '' }}>
                Mingguan
            </option>

            <option value="Dessert" {{ old('jenis') == 'Dessert' ? 'selected' : '' }}>
                Dessert
            </option>

            <option value="Makanan Sehat" {{ old('jenis') == 'Makanan Sehat' ? 'selected' : '' }}>
                Makanan Sehat
            </option>

            <option value="Kreasi Resep" {{ old('jenis') == 'Kreasi Resep' ? 'selected' : '' }}>
                Kreasi Resep
            </option>
        </select>
        @error('jenis')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="deskripsi">Deskripsi Tantangan</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            placeholder="Jelaskan tantangan yang harus dilakukan..."
            required
        >{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="tema">Tema</label>
        <input
            type="text"
            id="tema"
            name="tema"
            value="{{ old('tema') }}"
            placeholder="Contoh: Masakan Tradisional"
            required
        >
        @error('tema')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="tanggal_mulai">Tanggal Mulai</label>
        <input
            type="date"
            id="tanggal_mulai"
            name="tanggal_mulai"
            value="{{ old('tanggal_mulai') }}"
            required
        >
        @error('tanggal_mulai')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="tanggal_selesai">Tanggal Selesai</label>
        <input
            type="date"
            id="tanggal_selesai"
            name="tanggal_selesai"
            value="{{ old('tanggal_selesai') }}"
            required
        >
        @error('tanggal_selesai')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="aturan">Aturan Tantangan</label>
        <textarea
            id="aturan"
            name="aturan"
            placeholder="Tuliskan aturan mengikuti tantangan..."
            required
        >{{ old('aturan') }}</textarea>
        @error('aturan')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-submit">
            Buat Tantangan
        </button>

        <a href="{{ route('tantangan.index') }}" class="btn btn-back">
            Kembali
        </a>
    </form>
</div>

</body>
</html>