<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep - Cookspace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #FFF8F0; color: #35271F; font-family: 'DM Sans', sans-serif; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }
        .navbar { background: rgba(255,255,255,.9); border-bottom: 1px solid #EEE3D8; padding: 18px 7%; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Fraunces', serif; font-size: 25px; font-weight: 700; color: #6B4F3A; }
        .logo span { background: #E86A33; color: white; padding: 7px; border-radius: 10px; margin-right: 7px; }
        .back-link { color: #E86A33; font-size: 13px; font-weight: 700; }
        .container { width: min(1100px, 90%); margin: 55px auto; }
        .hero { background: #F5E7D8; padding: 55px 45px; border-radius: 25px; }
        .hero small { color: #E86A33; font-size: 12px; font-weight: 700; letter-spacing: 2px; }
        .hero h1 { font-family: 'Fraunces', serif; font-size: clamp(32px, 5vw, 48px); color: #6B4F3A; margin: 15px 0; }
        .hero p { max-width: 550px; color: #806B5A; font-size: 14px; line-height: 1.8; }
        .section { margin-top: 45px; }
        .section-heading { margin-bottom: 22px; }
        .section-heading h2 { font-family: 'Fraunces', serif; color: #6B4F3A; font-size: 27px; margin-bottom: 7px; }
        .section-heading p { color: #96887C; font-size: 13px; }
        .recipe-heading { display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 22px; }
        .recipe-heading .section-heading { margin-bottom: 0; }
        .btn-add-recipe { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #E86A33; color: white; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 700; transition: .25s; box-shadow: 0 5px 15px rgba(232,106,51,.18); }
        .btn-add-recipe:hover { background: #D95724; transform: translateY(-2px); }

        .category-list { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }

        /* TOMBOL KATEGORI */
        .category {
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 30px;
            padding: 10px 18px;
            color: #6B4F3A;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
        }

        .category:hover,
        .category.active {
            background: #E86A33;
            border-color: #E86A33;
            color: white;
            transform: translateY(-2px);
        }

        .recipe-count { color: #96887C; font-size: 12px; margin-bottom: 18px; }
        .recipe-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .recipe-card { background: white; border: 1px solid #EEE3D8; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(107,79,58,.05); transition: .25s; }
        .recipe-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(107,79,58,.12); }
        .recipe-image { width: 100%; height: 210px; object-fit: cover; background: #F5E7D8; display: block; }
        .recipe-content { padding: 20px; }
        .recipe-category { display: inline-block; background: #FFF0E5; color: #E86A33; padding: 6px 12px; border-radius: 20px; font-size: 10px; font-weight: 700; margin-bottom: 12px; }
        .recipe-content h3 { font-family: 'Fraunces', serif; font-size: 21px; color: #6B4F3A; margin-bottom: 9px; }
        .recipe-description { color: #96887C; font-size: 12px; line-height: 1.7; margin-bottom: 16px; }
        .recipe-info { display: flex; flex-wrap: wrap; gap: 12px; padding-top: 14px; border-top: 1px solid #F1E9E1; color: #806B5A; font-size: 11px; }
        .process-gallery { display: flex; gap: 9px; overflow-x: auto; margin-bottom: 16px; padding-bottom: 5px; }
        .process-gallery img { width: 75px; height: 75px; min-width: 75px; object-fit: cover; border-radius: 9px; border: 1px solid #EEE3D8; }
        .process-title { font-size: 11px; color: #987D68; font-weight: 700; margin-bottom: 9px; }
        .recipe-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 17px; }
        .btn-detail, .btn-edit, .btn-delete { display: inline-flex; align-items: center; justify-content: center; flex: 1; padding: 11px 12px; border: 0; border-radius: 9px; font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 700; cursor: pointer; transition: .25s; }
        .btn-detail { background: #EDF3E9; color: #557A49; }
        .btn-detail:hover { background: #7A9E6B; color: white; }
        .btn-edit { background: #FFF0E5; color: #E86A33; }
        .btn-edit:hover { background: #E86A33; color: white; }
        .btn-delete { background: #FCEBEC; color: #B8323A; }
        .btn-delete:hover { background: #B8323A; color: white; }
        .empty-card { background: white; border: 1px solid #EEE3D8; border-radius: 22px; padding: 55px 20px; text-align: center; box-shadow: 0 10px 30px rgba(107,79,58,.05); }
        .empty-icon { font-size: 55px; margin-bottom: 18px; }
        .empty-card h3 { font-family: 'Fraunces', serif; font-size: 23px; color: #6B4F3A; margin-bottom: 10px; }
        .empty-card p { color: #96887C; font-size: 13px; line-height: 1.8; }
        .error-card { background: #FFF0E5; border: 1px solid #F3C8AD; border-radius: 15px; padding: 20px; color: #9B4828; font-size: 13px; line-height: 1.7; margin-bottom: 20px; }
        .success-card { background: #EDF8ED; border: 1px solid #C9E8C9; border-radius: 12px; padding: 15px 18px; color: #397A3D; font-size: 13px; margin-bottom: 20px; }
        footer { text-align: center; padding: 30px 15px; color: #96887C; font-size: 11px; margin-top: 50px; }

        /* PESAN KATEGORI KOSONG */
        .category-empty {
            display: none;
            background: white;
            border: 1px solid #EEE3D8;
            border-radius: 22px;
            padding: 45px 20px;
            text-align: center;
            color: #96887C;
            font-size: 13px;
            line-height: 1.8;
        }

        @media(max-width: 800px) {
            .recipe-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 600px) {
            .navbar { padding: 16px 5%; }
            .container { margin: 30px auto; }
            .hero { padding: 35px 25px; }
            .hero h1 { font-size: 32px; }
            .recipe-grid { grid-template-columns: 1fr; }
            .recipe-image { height: 220px; }
            .empty-card { padding: 40px 18px; }
            .recipe-heading { align-items: flex-start; }
            .btn-add-recipe { width: 100%; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="/" class="logo"><span>🍳</span> Cookspace</a>
    <a href="/" class="back-link">← Kembali ke Beranda</a>
</header>

<main class="container">
    <section class="hero">
        <small>COOKSPACE RECIPE COLLECTION</small>
        <h1>Temukan Inspirasi<br>di Setiap Masakan.</h1>
        <p>
            Jelajahi berbagai resep dari anggota komunitas Cookspace.
            Temukan inspirasi baru, bagikan kreasi masakanmu,
            dan belajar bersama pecinta kuliner lainnya.
        </p>
    </section>

    <section class="section">
        <div class="section-heading">
            <h2>Jelajahi Kategori</h2>
            <p>Temukan resep berdasarkan jenis masakan favoritmu.</p>
        </div>

        <div class="category-list">
            <button type="button" class="category active" data-category="semua">
                🍽️ Semua
            </button>
            <button type="button" class="category" data-category="sarapan">
                🍳 Sarapan
            </button>
            <button type="button" class="category" data-category="makanan utama">
                🍛 Makanan Utama
            </button>
            <button type="button" class="category" data-category="dessert">
                🍰 Dessert
            </button>
            <button type="button" class="category" data-category="vegetarian">
                🥗 Vegetarian
            </button>
            <button type="button" class="category" data-category="minuman">
                🥤 Minuman
            </button>
            <button type="button" class="category" data-category="camilan">
                🍪 Camilan
            </button>
        </div>
    </section>

    <section class="section">
        <div class="recipe-heading">
            <div class="section-heading">
                <h2 id="recipeTitle">Semua Resep</h2>
                <p>Kumpulan kreasi masakan dari komunitas Cookspace.</p>
            </div>

            <a href="{{ route('resep.create') }}" class="btn-add-recipe">
                <span>＋</span> Tambah Resep
            </a>
        </div>

        @if(session('success'))
            <div class="success-card">✓ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error-card">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if($error)
            <div class="error-card">
                <strong>Gagal memuat resep.</strong><br>
                {{ $error }}
            </div>

        @elseif(count($recipes) > 0)
            <p class="recipe-count" id="recipeCount">
                Menampilkan {{ count($recipes) }} resep dari komunitas Cookspace.
            </p>

            @php
                // Mengubah URL Google Drive menjadi URL gambar.
                $toDriveImageUrl = function ($url) {
                    if (empty($url) || !is_string($url)) {
                        return '';
                    }

                    $url = trim($url);

                    if (preg_match('/(?:[?&]id=|\/d\/|\/file\/d\/)([a-zA-Z0-9_-]{20,})/', $url, $matches)) {
                        return 'https://drive.google.com/thumbnail?id=' . $matches[1] . '&sz=w1000';
                    }

                    return $url;
                };
            @endphp

            <div class="recipe-grid" id="recipeGrid">
                @foreach($recipes as $recipe)
                    @php
                        $fotoProses = [];

                        if (!empty($recipe['foto_proses'])) {
                            $decoded = json_decode($recipe['foto_proses'], true);

                            if (is_array($decoded)) {
                                $fotoProses = $decoded;
                            }
                        }

                        // Memeriksa apakah resep milik anggota yang sedang login.
                        $recipeOwnerId = trim((string) ($recipe['id_anggota'] ?? ''));
                        $loggedInMemberId = trim((string) session('member_id', ''));

                        $isOwner = session('logged_in')
                            && $recipeOwnerId !== ''
                            && $loggedInMemberId !== ''
                            && $recipeOwnerId === $loggedInMemberId;

                        // Kategori untuk kebutuhan filter.
                        $kategoriFilter = strtolower(trim((string) ($recipe['kategori'] ?? '')));
                    @endphp

                    <article class="recipe-card" data-recipe-category="{{ $kategoriFilter }}">
                        <img
                            src="{{ $toDriveImageUrl($recipe['foto_resep'] ?? '') ?: 'https://placehold.co/600x400/F5E7D8/6B4F3A?text=Cookspace' }}"
                            alt="{{ $recipe['judul'] ?? 'Foto resep' }}"
                            class="recipe-image"
                            onerror="this.onerror=null;this.src='https://placehold.co/600x400/F5E7D8/6B4F3A?text=Cookspace';"
                        >

                        <div class="recipe-content">
                            <span class="recipe-category">
                                {{ $recipe['kategori'] ?: 'Umum' }}
                            </span>

                            <h3>{{ $recipe['judul'] ?: 'Tanpa Judul' }}</h3>

                            <p class="recipe-description">
                                {{ $recipe['deskripsi'] ?: 'Belum ada deskripsi resep.' }}
                            </p>

                            @if(count($fotoProses) > 0)
                                <p class="process-title">Foto Proses Memasak</p>

                                <div class="process-gallery">
                                    @foreach($fotoProses as $foto)
                                        <img
                                            src="{{ $toDriveImageUrl($foto) }}"
                                            alt="Foto proses memasak"
                                            loading="lazy"
                                            onerror="this.style.display='none';"
                                        >
                                    @endforeach
                                </div>
                            @endif

                            <div class="recipe-info">
                                @if(!empty($recipe['waktu_memasak']))
                                    <span>⏱ {{ $recipe['waktu_memasak'] }} menit</span>
                                @endif

                                @if(!empty($recipe['tingkat_kesulitan']))
                                    <span>📌 {{ $recipe['tingkat_kesulitan'] }}</span>
                                @endif

                                @if(!empty($recipe['porsi']))
                                    <span>🍽 {{ $recipe['porsi'] }} porsi</span>
                                @endif
                            </div>

                            <div class="recipe-actions">
                                <a
                                    href="{{ route('resep.show', $recipe['id_resep']) }}"
                                    class="btn-detail"
                                >
                                    👀 Lihat Detail
                                </a>
                            </div>

                            @if($isOwner)
                                <div class="recipe-actions">
                                    <a
                                        href="{{ route('resep.edit', $recipe['id_resep']) }}"
                                        class="btn-edit"
                                    >
                                        ✏️ Edit Resep
                                    </a>

                                    <form
                                        action="{{ route('resep.destroy', $recipe['id_resep']) }}"
                                        method="POST"
                                        style="flex:1;"
                                        onsubmit="return confirm('Yakin ingin menghapus resep ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete" style="width:100%;">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="category-empty" id="categoryEmpty">
                <div style="font-size:45px; margin-bottom:12px;">🍽️</div>
                <strong>Belum Ada Resep</strong>
                <p>Belum ada resep dalam kategori ini.</p>
            </div>

        @else
            <div class="empty-card">
                <div class="empty-icon">🍲</div>
                <h3>Belum Ada Resep</h3>
                <p>
                    Resep dari komunitas akan ditampilkan di sini.<br>
                    Yuk, nantikan berbagai inspirasi masakan menarik!
                </p>
            </div>
        @endif
    </section>
</main>

<footer>© 2026 Cookspace. Made with love. ♡</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryButtons = document.querySelectorAll('.category');
    const recipeCards = document.querySelectorAll('.recipe-card');
    const recipeTitle = document.getElementById('recipeTitle');
    const recipeCount = document.getElementById('recipeCount');
    const recipeGrid = document.getElementById('recipeGrid');
    const categoryEmpty = document.getElementById('categoryEmpty');

    const categoryNames = {
        'semua': 'Semua Resep',
        'sarapan': 'Resep Sarapan',
        'makanan utama': 'Resep Makanan Utama',
        'dessert': 'Resep Dessert',
        'vegetarian': 'Resep Vegetarian',
        'minuman': 'Resep Minuman',
        'camilan': 'Resep Camilan'
    };

    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const selectedCategory = this.dataset.category.toLowerCase();

            // Mengatur tombol kategori aktif.
            categoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            let visibleCount = 0;

            // Menampilkan resep sesuai kategori.
            recipeCards.forEach(function (card) {
                const recipeCategory = (
                    card.dataset.recipeCategory || ''
                ).trim().toLowerCase();

                const isMatch =
                    selectedCategory === 'semua' ||
                    recipeCategory === selectedCategory;

                card.style.display = isMatch ? '' : 'none';

                if (isMatch) {
                    visibleCount++;
                }
            });

            // Mengubah judul dan jumlah resep.
            if (recipeTitle) {
                recipeTitle.textContent =
                    categoryNames[selectedCategory] || 'Resep ' + selectedCategory;
            }

            if (recipeCount) {
                recipeCount.textContent =
                    'Menampilkan ' + visibleCount + ' resep dari komunitas Cookspace.';
            }

            // Menampilkan pesan jika kategori belum memiliki resep.
            if (categoryEmpty && recipeGrid) {
                if (visibleCount === 0) {
                    recipeGrid.style.display = 'none';
                    categoryEmpty.style.display = 'block';
                } else {
                    recipeGrid.style.display = 'grid';
                    categoryEmpty.style.display = 'none';
                }
            }
        });
    });
});
</script>

</body>
</html>