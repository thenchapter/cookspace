<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tantangan - Cookspace</title>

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
            max-width: 850px;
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
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        h1, h2 {
            color: #b85c38;
            margin-bottom: 15px;
        }

        h1 { font-size: 28px; }
        h2 { font-size: 21px; }

        p {
            line-height: 1.7;
            margin-bottom: 10px;
        }

        .badge {
            display: inline-block;
            background: #fff0e5;
            color: #b85c38;
            padding: 7px 12px;
            border-radius: 20px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 18px;
        }

        .info-item {
            background: #fff8f2;
            padding: 13px;
            border-radius: 9px;
        }

        .info-item strong {
            display: block;
            margin-bottom: 5px;
            color: #b85c38;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #b85c38;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin-top: 12px;
        }

        .btn:hover { opacity: .85; }

        .btn-secondary {
            background: #eee;
            color: #44352e;
        }

        .btn-danger {
            background: #c0392b;
            color: white;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #e4f7e9;
            color: #236b37;
        }

        .alert-error {
            background: #ffe5e5;
            color: #a52828;
        }

        .participant, .result {
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .result img {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            border-radius: 10px;
            margin: 10px 0;
            background: #f7f7f7;
        }

        .muted {
            color: #888;
            font-size: 13px;
        }

        .result-actions {
            margin-top: 15px;
            padding: 15px;
            background: #fff8f2;
            border-radius: 10px;
        }

        .result-actions summary {
            color: #b85c38;
            font-weight: bold;
            cursor: pointer;
            padding: 5px 0;
        }

        .result-actions form {
            margin-top: 10px;
        }

        @media(max-width: 550px) {
            .info { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            h1 { font-size: 23px; }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('tantangan.index') }}" class="back-arrow">
        ← Kembali ke Tantangan
    </a>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- DETAIL TANTANGAN --}}
    <div class="card">

        <span class="badge">
            {{ $tantangan['jenis'] ?? '-' }}
        </span>

        <h1>{{ $tantangan['judul'] ?? 'Tantangan' }}</h1>

        <p>{{ $tantangan['deskripsi'] ?? '-' }}</p>

        <div class="info">
            <div class="info-item">
                <strong>Tema</strong>
                {{ $tantangan['tema'] ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Pembuat</strong>
                {{ $tantangan['nama_pembuat'] ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Tanggal Mulai</strong>
                {{ $tantangan['tanggal_mulai'] ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Tanggal Selesai</strong>
                {{ $tantangan['tanggal_selesai'] ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Status</strong>
                {{ $tantangan['status'] ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Total Peserta</strong>
                {{ count($peserta) }}
            </div>
        </div>

        <h2 style="margin-top:25px;">Aturan Tantangan</h2>
        <p>{{ $tantangan['aturan'] ?? '-' }}</p>

        <a href="{{ route('tantangan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>

    {{-- PENDAFTARAN TANTANGAN --}}
    @if(session('logged_in'))

        @php
            $idAnggota = session('member_id');

            $sudahDaftar = collect($peserta)->contains(function ($p) use ($idAnggota) {
                return (string) ($p['id_anggota'] ?? '') === (string) $idAnggota;
            });

            $sudahKirim = collect($hasil)->contains(function ($h) use ($idAnggota) {
                return (string) ($h['id_anggota'] ?? '') === (string) $idAnggota;
            });

            $today = date('Y-m-d');
            $mulai = substr($tantangan['tanggal_mulai'] ?? '', 0, 10);
            $selesai = substr($tantangan['tanggal_selesai'] ?? '', 0, 10);

            $pendaftaranDibuka = $today <= $selesai;
            $periodeAktif = $today >= $mulai && $today <= $selesai;
            $statusAktif = strtolower($tantangan['status'] ?? '') === 'aktif';
        @endphp

        <div class="card">
            <h2>Ikuti Tantangan</h2>

            @if($sudahDaftar)
                <p>Kamu sudah terdaftar dalam tantangan ini.</p>

                <form
                    action="{{ route('tantangan.leave', $tantangan['id_tantangan']) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin keluar dari tantangan ini? Hasil yang sudah dikirim tetap tersimpan.');"
                >
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        Keluar dari Tantangan
                    </button>
                </form>

            @elseif($pendaftaranDibuka && $statusAktif)
                <p class="muted">
                    Kamu bisa mendaftar sebelum tantangan dimulai.
                </p>

                <form action="{{ route('tantangan.daftar', $tantangan['id_tantangan']) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn">
                        Daftar Tantangan
                    </button>
                </form>

            @else
                <p class="muted">
                    Pendaftaran tantangan sudah ditutup.
                </p>
            @endif
        </div>

        {{-- FORM KIRIM HASIL --}}
        @if($sudahDaftar && !$sudahKirim && $periodeAktif && $statusAktif)

            <div class="card">
                <h2>Kirim Hasil Tantangan</h2>

                <form
                    action="{{ route('tantangan.kirimHasil', $tantangan['id_tantangan']) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <label for="judul_hasil">Judul Hasil</label>
                    <input
                        type="text"
                        name="judul_hasil"
                        id="judul_hasil"
                        value="{{ old('judul_hasil') }}"
                        maxlength="150"
                        required
                    >

                    <label for="deskripsi_hasil">Deskripsi Hasil</label>
                    <textarea
                        name="deskripsi_hasil"
                        id="deskripsi_hasil"
                        maxlength="2000"
                    >{{ old('deskripsi_hasil') }}</textarea>

                    <label for="foto_hasil">Foto Hasil</label>
                    <input
                        type="file"
                        name="foto_hasil"
                        id="foto_hasil"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >

                    <button type="submit" class="btn">
                        Kirim Hasil
                    </button>
                </form>
            </div>

        @elseif($sudahKirim)
            <div class="card">
                <h2>Hasil Berhasil Dikirim</h2>
                <p>Kamu sudah mengirim hasil untuk tantangan ini.</p>
            </div>

        @elseif($sudahDaftar && !$periodeAktif && $today < $mulai)
            <div class="card">
                <h2>Menunggu Tantangan Dimulai</h2>
                <p>Kamu sudah terdaftar. Pengiriman hasil dibuka pada tanggal mulai tantangan.</p>
            </div>

        @elseif($sudahDaftar && $today > $selesai)
            <div class="card">
                <p>Periode pengiriman hasil tantangan sudah berakhir.</p>
            </div>
        @endif

    @else
        <div class="card">
            <p>Silakan login untuk mendaftar dan mengikuti tantangan.</p>
            <a href="{{ route('login') }}" class="btn">Login</a>
        </div>
    @endif

    {{-- DAFTAR PESERTA --}}
    <div class="card">
        <h2>Peserta Tantangan ({{ count($peserta) }})</h2>

        @forelse($peserta as $p)
            <div class="participant">
                <strong>{{ $p['nama'] ?? 'Anggota Cookspace' }}</strong>
                <p class="muted">
                    @ {{ $p['username'] ?? '' }}
                </p>
            </div>
        @empty
            <p class="muted">Belum ada peserta yang mendaftar.</p>
        @endforelse
    </div>

    {{-- HASIL TANTANGAN --}}
    <div class="card">
        <h2>Hasil Tantangan ({{ count($hasil) }})</h2>

        @forelse($hasil as $h)
            <div class="result">
                <h3>{{ $h['judul_hasil'] ?? 'Hasil Tantangan' }}</h3>

                <p class="muted">
                    Oleh: {{ $h['nama'] ?? 'Anggota Cookspace' }}
                    @ {{ $h['username'] ?? '' }}
                </p>

                @if(!empty($h['foto_hasil']))
                    <img
                        src="{{ $h['foto_hasil'] }}"
                        alt="Foto hasil tantangan"
                    >
                @endif

                <p>{{ $h['deskripsi_hasil'] ?? '' }}</p>

                <p class="muted">
                    Dikirim: {{ $h['tanggal_kirim'] ?? '-' }}
                </p>

                {{-- TOMBOL EDIT DAN HAPUS KHUSUS PEMILIK HASIL --}}
                @if(session('logged_in') &&
                    (string) ($h['id_anggota'] ?? '') === (string) session('member_id'))

                    <div class="result-actions">

                        <details>
                            <summary>Edit Hasil Tantangan</summary>

                            <form
                                action="{{ route('tantangan.editHasil', $h['id_hasil']) }}"
                                method="POST"
                                enctype="multipart/form-data"
                            >
                                @csrf
                                @method('PUT')

                                <label>Judul Hasil</label>
                                <input
                                    type="text"
                                    name="judul_hasil"
                                    value="{{ $h['judul_hasil'] ?? '' }}"
                                    maxlength="150"
                                    required
                                >

                                <label>Deskripsi Hasil</label>
                                <textarea
                                    name="deskripsi_hasil"
                                    maxlength="2000"
                                >{{ $h['deskripsi_hasil'] ?? '' }}</textarea>

                                <label>Ganti Foto (Opsional)</label>
                                <input
                                    type="file"
                                    name="foto_hasil"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                                <p class="muted">
                                    Kosongkan foto jika tidak ingin mengganti foto lama.
                                </p>

                                <button type="submit" class="btn">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </details>

                        <form
                            action="{{ route('tantangan.hapusHasil', $h['id_hasil']) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus hasil tantangan ini? Tindakan ini tidak dapat dibatalkan.');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus Hasil
                            </button>
                        </form>

                    </div>

                @endif
            </div>
        @empty
            <p class="muted">Belum ada hasil yang dikirim.</p>
        @endforelse
    </div>

</div>

</body>
</html>