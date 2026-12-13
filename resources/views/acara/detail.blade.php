<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Acara | Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #FFF8F0;
            color: #35271F;
            font-family: 'DM Sans', sans-serif;
        }

        .navbar {
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            border-bottom: 1px solid #eee2d6;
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
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(53, 39, 31, 0.07);
        }

        .event-image {
            width: 100%;
            height: 400px;
            display: block;
            object-fit: contain;
            background: #F5E7D8;
            padding: 0;
        }

        .image-placeholder {
            width: 100%;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F5E7D8;
            color: #9B8879;
            font-size: 15px;
        }

        .content {
            padding: 35px;
        }

        .category {
            display: inline-block;
            background: #FFF0E6;
            color: #E86A33;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        h1 {
            font-family: 'Fraunces', serif;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .description {
            color: #75665B;
            line-height: 1.8;
            margin-bottom: 28px;
            white-space: pre-line;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .info-item {
            background: #FFF8F0;
            padding: 17px;
            border-radius: 12px;
        }

        .info-item small {
            display: block;
            color: #9B8879;
            margin-bottom: 7px;
        }

        .info-item strong {
            font-size: 15px;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 10px;
            background: #E86A33;
            color: white;
            padding: 13px 25px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background: #cf5727;
        }

        .message {
            margin-top: 18px;
            color: #6B4F3A;
        }

        .error {
            background: #fff0ed;
            color: #b83b2d;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .event-image,
            .image-placeholder {
                height: 170px;
            }

            .content {
                padding: 23px;
            }

            h1 {
                font-size: 27px;
            }

            .info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="logo">Cookspace.</a>
    <a href="{{ route('acara.index') }}" class="back">← Kembali ke Acara</a>
</nav>

<div class="container">

    @if (!$event)
        <div class="error">
            Detail acara tidak ditemukan.
        </div>
    @else

        @if (session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <div class="card">

            @if (!empty($event['foto_acara']))
                <img
                    src="{{ $event['foto_acara'] }}"
                    alt="{{ $event['nama_acara'] ?? 'Foto Acara' }}"
                    class="event-image"
                    data-original-url="{{ $event['foto_acara'] }}"
                    onerror="cobaFotoCadangan(this)"
                >

                <div class="image-placeholder" style="display:none;">
                    Foto acara tidak dapat dimuat.
                </div>
            @else
                <div class="image-placeholder">
                    Foto acara belum tersedia.
                </div>
            @endif

            <div class="content">

                <span class="category">
                    {{ $event['jenis_acara'] ?? 'Acara Cookspace' }}
                </span>

                <h1>
                    {{ $event['nama_acara'] ?? 'Nama Acara' }}
                </h1>

                <p class="description">
                    {{ $event['deskripsi'] ?? 'Belum ada deskripsi acara.' }}
                </p>

                <div class="info">

                    <div class="info-item">
                        <small>📅 Tanggal</small>
                        <strong>
                            {{ !empty($event['tanggal_acara'])
                                ? \Carbon\Carbon::parse($event['tanggal_acara'])->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>🕒 Waktu</small>
                        <strong>
                            {{ !empty($event['waktu_acara'])
                                ? \Carbon\Carbon::parse($event['waktu_acara'])->format('H:i')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>📍 Lokasi</small>
                        <strong>{{ $event['lokasi'] ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>👥 Kapasitas</small>
                        <strong>{{ $event['kapasitas'] ?? '-' }} orang</strong>
                    </div>

                    <div class="info-item">
                        <small>📝 Pendaftar</small>
                        <strong>{{ $total_pendaftar ?? 0 }} orang</strong>
                    </div>

                    <div class="info-item">
                        <small>📌 Status</small>
                        <strong>{{ $event['status'] ?? 'Aktif' }}</strong>
                    </div>

                </div>

                @if (session('logged_in'))
                    @if (!empty($registered))
                        <button class="button" disabled>
                            Sudah Terdaftar
                        </button>
                    @else
                        <form
                            action="{{ route('acara.daftar', $event['id_acara']) }}"
                            method="POST"
                        >
                            @csrf
                            <button type="submit" class="button">
                                Daftar Acara
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="button">
                        Login untuk Mendaftar
                    </a>
                @endif

            </div>
        </div>

    @endif

</div>

<script>
function cobaFotoCadangan(img) {
    if (img.dataset.cobaCadangan === '1') {
        img.style.display = 'none';

        const placeholder = img.nextElementSibling;

        if (placeholder) {
            placeholder.style.display = 'flex';
        }

        return;
    }

    img.dataset.cobaCadangan = '1';

    const url = img.dataset.originalUrl || img.src;

    let fileId = '';

    const patterns = [
        /\/file\/d\/([a-zA-Z0-9_-]+)/,
        /\/d\/([a-zA-Z0-9_-]+)/,
        /[?&]id=([a-zA-Z0-9_-]+)/,
        /^([a-zA-Z0-9_-]+)$/
    ];

    for (const pattern of patterns) {
        const match = url.match(pattern);

        if (match) {
            fileId = match[1];
            break;
        }
    }

    if (fileId) {
        img.src = 'https://drive.google.com/thumbnail?id='
            + fileId
            + '&sz=w1200';
    } else {
        img.style.display = 'none';

        const placeholder = img.nextElementSibling;

        if (placeholder) {
            placeholder.style.display = 'flex';
        }
    }
}
</script>

</body>
</html>