<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tantangan - Cookspace</title>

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
            padding: 25px 15px;
        }

        .container {
            max-width: 750px;
            margin: 25px auto;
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

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        h1 {
            color: #b85c38;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            color: #44352e;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #b85c38;
        }

        .btn {
            display: inline-block;
            background: #b85c38;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .btn:hover {
            opacity: .85;
        }

        .btn-cancel {
            background: #888;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .alert-error {
            background: #ffe5e5;
            color: #a52828;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error-text {
            color: #c62828;
            font-size: 13px;
            margin-top: 5px;
        }

        @media(max-width: 550px) {
            .card {
                padding: 20px;
            }

            .actions .btn {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('tantangan.show', $tantangan['id_tantangan']) }}" class="back-arrow">
        ← Kembali ke Detail Tantangan
    </a>

    <div class="card">

        <h1>Edit Tantangan</h1>

        <p class="subtitle">
            Perbarui informasi tantangan yang sudah kamu buat.
        </p>

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="padding-left: 20px; margin-top: 8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tantangan.update', $tantangan['id_tantangan']) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul">Judul Tantangan</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul', $tantangan['judul'] ?? '') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Tantangan</label>
                <select id="jenis" name="jenis" required>
                    <option value="">Pilih Jenis Tantangan</option>

                    @foreach(['Memasak', 'Mingguan', 'Dessert', 'Makanan Sehat', 'Kreasi Resep'] as $jenis)
                        <option
                            value="{{ $jenis }}"
                            {{ old('jenis', $tantangan['jenis'] ?? '') == $jenis ? 'selected' : '' }}
                        >
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    required
                >{{ old('deskripsi', $tantangan['deskripsi'] ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="tema">Tema Tantangan</label>
                <input
                    type="text"
                    id="tema"
                    name="tema"
                    value="{{ old('tema', $tantangan['tema'] ?? '') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ old('tanggal_mulai', $tantangan['tanggal_mulai'] ?? '') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="{{ old('tanggal_selesai', $tantangan['tanggal_selesai'] ?? '') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="aturan">Aturan Tantangan</label>
                <textarea
                    id="aturan"
                    name="aturan"
                    required
                >{{ old('aturan', $tantangan['aturan'] ?? '') }}</textarea>
            </div>

            <div class="actions">
                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('tantangan.show', $tantangan['id_tantangan']) }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>