<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\KomunitasController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\RequireLogin;

/*
|--------------------------------------------------------------------------
| BERANDA
|--------------------------------------------------------------------------
*/

Route::get('/', [NotifikasiController::class, 'home'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| REGISTER DAN LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');


/*
|--------------------------------------------------------------------------
| FITUR YANG WAJIB LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware([RequireLogin::class])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | RESEP
    |--------------------------------------------------------------------------
    */

    Route::get('/resep', [RecipeController::class, 'index'])
        ->name('resep.index');

    Route::get('/resep/tambah', [RecipeController::class, 'create'])
        ->name('resep.create');

    Route::post('/resep/tambah', [RecipeController::class, 'store'])
        ->name('resep.store');

    Route::get('/resep/{id}', [RecipeController::class, 'show'])
        ->name('resep.show');

    Route::get('/resep/{id}/edit', [RecipeController::class, 'edit'])
        ->name('resep.edit');

    Route::put('/resep/{id}', [RecipeController::class, 'update'])
        ->name('resep.update');

    Route::delete('/resep/{id}', [RecipeController::class, 'destroy'])
        ->name('resep.destroy');


    /*
    |--------------------------------------------------------------------------
    | KOMENTAR RESEP
    |--------------------------------------------------------------------------
    */

    Route::post('/resep/{id}/komentar', [RecipeController::class, 'storeComment'])
        ->name('resep.comment.store');

    Route::delete('/komentar/{id}', [RecipeController::class, 'destroyComment'])
        ->name('komentar.destroy');


    /*
    |--------------------------------------------------------------------------
    | FITUR TAMBAHAN RESEP
    |--------------------------------------------------------------------------
    */

    Route::post('/resep/{id}/ulasan', [RecipeController::class, 'storeReview'])
        ->name('resep.review.store');

    // PERBAIKAN: Nama rute disesuaikan dengan yang dipanggil di detail.blade.php
    Route::delete('/ulasan/{id}', [RecipeController::class, 'destroyReview'])
        ->name('resep.review.destroy');

    Route::post('/komentar/{id}/balas', [RecipeController::class, 'storeReply'])
        ->name('komentar.reply.store');

    Route::post('/resep/{id}/favorit', [RecipeController::class, 'addFavorite'])
        ->name('resep.favorite.add');

    Route::delete('/resep/{id}/favorit', [RecipeController::class, 'removeFavorite'])
        ->name('resep.favorite.remove');

    Route::get('/favorit', [RecipeController::class, 'favorites'])
        ->name('resep.favorites');


    /*
    |--------------------------------------------------------------------------
    | PROFIL ANGGOTA
    |--------------------------------------------------------------------------
    */

    Route::get('/profil/edit', function () {
        return view('profile.edit');
    })->name('profile.edit');

    Route::put('/profil/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Menghapus akun anggota yang sedang login
    Route::delete('/akun/hapus', [ProfileController::class, 'destroy'])
        ->name('account.destroy');


    /*
    |--------------------------------------------------------------------------
    | ACARA
    |--------------------------------------------------------------------------
    */

    Route::get('/acara', [EventController::class, 'index'])
        ->name('acara.index');

    Route::get('/acara/tambah', [EventController::class, 'create'])
        ->name('acara.create');

    Route::post('/acara', [EventController::class, 'store'])
        ->name('acara.store');

    Route::get('/acara/{id}', [EventController::class, 'show'])
        ->name('acara.show');

    Route::post('/acara/{id}/daftar', [EventController::class, 'daftar'])
        ->name('acara.daftar');

    // Menghapus acara
    Route::delete('/acara/{id}', [EventController::class, 'destroy'])
        ->name('acara.destroy');


    /*
    |--------------------------------------------------------------------------
    | TANTANGAN
    |--------------------------------------------------------------------------
    */

    Route::get('/tantangan', [ChallengeController::class, 'index'])
        ->name('tantangan.index');

    Route::get('/tantangan/tambah', [ChallengeController::class, 'create'])
        ->name('tantangan.create');

    Route::post('/tantangan', [ChallengeController::class, 'store'])
        ->name('tantangan.store');

    Route::get('/tantangan/{id}', [ChallengeController::class, 'show'])
        ->name('tantangan.show');

    Route::get('/tantangan/{id}/edit', [ChallengeController::class, 'edit'])
        ->name('tantangan.edit');

    Route::put('/tantangan/{id}', [ChallengeController::class, 'update'])
        ->name('tantangan.update');

    Route::delete('/tantangan/{id}', [ChallengeController::class, 'destroy'])
        ->name('tantangan.destroy');

    Route::post('/tantangan/{id}/daftar', [ChallengeController::class, 'daftar'])
        ->name('tantangan.daftar');

    Route::post('/tantangan/{id}/keluar', [ChallengeController::class, 'leave'])
        ->name('tantangan.leave');

    Route::post('/tantangan/{id}/kirim-hasil', [ChallengeController::class, 'kirimHasil'])
        ->name('tantangan.kirimHasil');

    Route::put('/hasil-tantangan/{id}/edit', [ChallengeController::class, 'editHasil'])
        ->name('tantangan.editHasil');

    Route::delete('/hasil-tantangan/{id}/hapus', [ChallengeController::class, 'hapusHasil'])
        ->name('tantangan.hapusHasil');


    /*
    |--------------------------------------------------------------------------
    | KOMUNITAS
    |--------------------------------------------------------------------------
    */

    Route::get('/komunitas', [KomunitasController::class, 'index'])
        ->name('komunitas.index');

    Route::get('/komunitas/buat', [KomunitasController::class, 'create'])
        ->name('komunitas.create');

    Route::post('/komunitas/simpan', [KomunitasController::class, 'store'])
        ->name('komunitas.store');

    Route::get('/komunitas/{id}', [KomunitasController::class, 'show'])
        ->name('komunitas.detail');

    Route::post('/komunitas/{id}/gabung', [KomunitasController::class, 'join'])
        ->name('komunitas.join');

    Route::post('/komunitas/{id}/keluar', [KomunitasController::class, 'leave'])
        ->name('komunitas.leave');

    Route::post('/komunitas/{id}/postingan', [KomunitasController::class, 'storePost'])
        ->name('komunitas.post.store');

    Route::post('/komunitas/postingan/{id}/like', [KomunitasController::class, 'likePost'])
        ->name('komunitas.post.like');

    Route::delete('/komunitas/postingan/{id}/like', [KomunitasController::class, 'unlikePost'])
        ->name('komunitas.post.unlike');

    Route::post('/komunitas/postingan/{id}/komentar', [KomunitasController::class, 'storeComment'])
        ->name('komunitas.comment.store');

    Route::delete('/komunitas/{id}/komentar/{commentId}', [KomunitasController::class, 'deleteComment'])
        ->name('komunitas.comment.delete');


    /*
    |--------------------------------------------------------------------------
    | FITUR FOLLOW ANGGOTA
    |--------------------------------------------------------------------------
    */

    Route::post('/anggota/{id}/follow', [FollowController::class, 'follow'])
        ->name('anggota.follow');

    Route::delete('/anggota/{id}/unfollow', [FollowController::class, 'unfollow'])
        ->name('anggota.unfollow');

    Route::get('/anggota/{id}/followers', [FollowController::class, 'followers'])
        ->name('anggota.followers');

    Route::get('/anggota/{id}/following', [FollowController::class, 'following'])
        ->name('anggota.following');


    /*
    |--------------------------------------------------------------------------
    | FITUR NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'read'])
        ->name('notifikasi.read');

});