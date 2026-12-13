<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tantangan - Cookspace</title>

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
            max-width: 1050px;
            margin: 25px auto;
        }

        .back-arrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #b85c38;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: .2s;
        }

        .back-arrow:hover {
            color: #8f4328;
            transform: translateX(-3px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            color: #b85c38;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .btn {
            display: inline-block;
            background: #b85c38;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            opacity: .85;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .badge {
            display: inline-block;
            background: #fff0e5;
            color: #b85c38;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 13px;
        }

        .card h2 {
            font-size: 20px;
            color: #b85c38;
            margin-bottom: 10px;
        }

        .description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .detail {
            font-size: 13px;
            color: #777;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .empty {
            background: white;
            padding: 35px 20px;
            text-align: center;
            border-radius: 14px;
            color: #777;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            background: #e4f7e9;
            color: #236b37;
        }

        .alert-error {
            background: #ffe5e5;
            color: #a52828;
        }

        .action-buttons {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .btn-edit {
            background: #e69b35;
        }

        .btn-delete {
            background: #c74646;
        }

        .delete-form {
            display: inline;
        }

        @media(max-width: 550px) {
            .header {
                align-items: flex-start;
            }

            .header .btn {
                width: 100%;
                text-align: center;
            }

            .action-buttons .btn {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- KEMBALI KE BERANDA -->
    <a href="{{ url('/#tantangan') }}" class="back-arrow">
        ← Kembali
    </a>

    <div class="header">
        <div>
            <h1>Tantangan Cookspace</h1>
            <p>Ikuti tantangan memasak dan tunjukkan kreativitasmu!</p>
        </div>

        @if(session('logged_in'))
            <a href="{{ route('tantangan.create') }}" class="btn">
                + Buat Tantangan
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if(isset($tantangan) && count($tantangan) > 0)

        <div class="grid">

            @foreach($tantangan as $t)
                <div class="card">

                    <span class="badge">
                        {{ $t['jenis'] ?? 'Tantangan' }}
                    </span>

                    <h2>{{ $t['judul'] ?? 'Tanpa Judul' }}</h2>

                    <p class="description">
                        {{ $t['deskripsi'] ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="detail">
                        <p><strong>Tema:</strong> {{ $t['tema'] ?? '-' }}</p>

                        <p>
                            <strong>Mulai:</strong>
                            {{ $t['tanggal_mulai'] ?? '-' }}
                        </p>

                        <p>
                            <strong>Selesai:</strong>
                            {{ $t['tanggal_selesai'] ?? '-' }}
                        </p>

                        <p>
                            <strong>Pembuat:</strong>
                            {{ $t['nama_pembuat'] ?? '-' }}
                        </p>

                        <p>
                            <strong>Status:</strong>
                            {{ $t['status'] ?? '-' }}
                        </p>

                        <p>
                            <strong>Peserta:</strong>
                            {{ $t['total_peserta'] ?? 0 }}
                        </p>
                    </div>

                    <a
                        href="{{ route('tantangan.show', $t['id_tantangan']) }}"
                        class="btn"
                    >
                        Lihat Tantangan
                    </a>

                    <!-- TOMBOL EDIT DAN HAPUS MILIK PEMBUAT -->
                    @if(
                        session('logged_in') &&
                        (string) session('member_id') === (string) ($t['id_pembuat'] ?? '')
                    )
                        <div class="action-buttons">

                            <a
                                href="{{ route('tantangan.edit', $t['id_tantangan']) }}"
                                class="btn btn-edit"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('tantangan.destroy', $t['id_tantangan']) }}"
                                method="POST"
                                class="delete-form"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus tantangan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    @endif

                </div>
            @endforeach

        </div>

    @else

        <div class="empty">
            <h2>Belum Ada Tantangan</h2>
            <p>Jadilah yang pertama membuat tantangan di Cookspace!</p>
        </div>

    @endif

</div>

</body>
</html>