<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Favorit - Cookspace</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fraunces:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FFF8F0;
            color: #6B4F3A;
        }

        nav {
            background: #fff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px #6B4F3A12;
        }

        .logo {
            font-family: 'Fraunces', serif;
            font-size: 25px;
            color: #E86A33;
            font-weight: bold;
            text-decoration: none;
        }

        nav a.back {
            text-decoration: none;
            color: #6B4F3A;
            font-weight: 600;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 22px;
        }

        .heading { margin-bottom: 30px; }

        .heading h1 {
            font-family: 'Fraunces', serif;
            font-size: 36px;
            color: #6B4F3A;
        }

        .heading p {
            margin-top: 8px;
            color: #927B69;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px #6B4F3A12;
            transition: .2s;
        }

        .card:hover { transform: translateY(-4px); }

        .card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #F2E6DA;
        }

        .card-content { padding: 18px; }

        .category {
            display: inline-block;
            background: #FFF0E6;
            color: #E86A33;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .card h3 {
            margin: 12px 0 8px;
            font-size: 19px;
        }

        .card p {
            font-size: 13px;
            line-height: 1.6;
            color: #927B69;
            margin-bottom: 16px;
        }

        .actions {
            display: flex;
            gap: 9px;
        }

        .btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-detail {
            background: #E86A33;
            color: white;
        }

        .btn-remove {
            background: #FCE8E4;
            color: #C44B38;
        }

        .empty {
            background: white;
            border-radius: 18px;
            padding: 55px 20px;
            text-align: center;
            box-shadow: 0 5px 20px #6B4F3A10;
        }

        .empty .heart {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty h2 {
            font-family: 'Fraunces', serif;
            margin-bottom: 10px;
        }

        .empty p {
            color: #927B69;
            margin-bottom: 22px;
        }

        .empty a {
            display: inline-block;
            background: #E86A33;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
        }

        .error {
            background: #FCE8E4;
            color: #A33D2D;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .heading h1 { font-size: 29px; }
            nav { padding: 16px 5%; }
            .container { margin-top: 30px; }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}" class="logo">Cookspace.</a>
    <a href="{{ route('resep.index') }}" class="back">← Kembali ke Resep</a>
</nav>

<div class="container">

    <div class="heading">
        <h1>♥ Resep Favorit Saya</h1>
        <p>Kumpulan resep yang kamu simpan untuk dicoba nanti.</p>
    </div>

    @if(isset($error) && $error)
        <div class="error">{{ $error }}</div>
    @endif

    @if(!empty($favorites) && count($favorites) > 0)

        <div class="grid">
            @foreach($favorites as $favorite)
                <div class="card">

                    @if(!empty($favorite['foto_resep']))
                        <img
                            src="{{ $favorite['foto_resep'] }}"
                            alt="{{ $favorite['judul'] ?? 'Foto resep' }}"
                        >
                    @else
                        <img
                            src="https://placehold.co/600x400/F2E6DA/6B4F3A?text=Cookspace"
                            alt="Foto resep"
                        >
                    @endif

                    <div class="card-content">

                        <span class="category">
                            {{ $favorite['kategori'] ?? 'Resep' }}
                        </span>

                        <h3>{{ $favorite['judul'] ?? 'Tanpa Judul' }}</h3>

                        <p>
                            {{ \Illuminate\Support\Str::limit($favorite['deskripsi'] ?? '', 100) }}
                        </p>

                        <div class="actions">

                            <a
                                href="{{ route('resep.show', $favorite['id_resep']) }}"
                                class="btn btn-detail"
                            >
                                Lihat Resep
                            </a>

                            <form
                                action="{{ route('resep.favorite.remove', $favorite['id_resep']) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus resep ini dari favorit?')"
                                style="flex:1;"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-remove" style="width:100%;">
                                    Hapus ♥
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else

        <div class="empty">
            <div class="heart">♡</div>
            <h2>Belum Ada Resep Favorit</h2>
            <p>Resep yang kamu simpan akan muncul di halaman ini.</p>
            <a href="{{ route('resep.index') }}">Jelajahi Resep</a>
        </div>

    @endif

</div>

</body>
</html>