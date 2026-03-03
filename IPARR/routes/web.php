<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumniProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\AdminCandidateController;
use App\Http\Controllers\CarouselController;
use Illuminate\Support\Facades\Route;

// 1. Ini adalah alat bantu yang baru kita tambahkan
use App\Models\News;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $carousels = \App\Models\Carousel::where('is_active', true)->latest()->get();
    
    // Ambil Agenda
    $agendas = \App\Models\News::where('type', 'agenda')
                ->orderBy('event_date', 'asc')
                ->take(3)->get();

    // Ambil Berita (Portal Informasi)
    $berita = \App\Models\News::where('type', 'berita')
                ->orderBy('created_at', 'desc')
                ->take(3)->get();

    // Ambil Lowongan Kerja
    $lowongan = \App\Models\Job::latest()->take(3)->get();

    return view('welcome', compact('carousels', 'agendas', 'berita', 'lowongan'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup Route Khusus Admin
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/alumni', [AdminController::class, 'indexAlumni'])->name('admin.alumni.index');
    
    // Tambahkan baris ini untuk halaman detail
    Route::get('/admin/alumni/{id}', [AdminController::class, 'show'])->name('admin.alumni.show');

    // Hanya admin yang bisa membuka form dan memposting berita
    Route::get('/portal-informasi/buat', [NewsController::class, 'create'])->name('berita.create');
    Route::post('/portal-informasi', [NewsController::class, 'store'])->name('berita.store');
    Route::get('/portal-informasi/{id}/edit', [NewsController::class, 'edit'])->name('berita.edit');
    Route::put('/portal-informasi/{id}', [NewsController::class, 'update'])->name('berita.update');
    Route::delete('/portal-informasi/{id}', [NewsController::class, 'destroy'])->name('berita.destroy');

    // Manajemen Kandidat
    Route::get('/admin/kandidat', [AdminCandidateController::class, 'index'])->name('admin.candidates.index');
    Route::get('/admin/kandidat/tambah', [AdminCandidateController::class, 'create'])->name('admin.candidates.create');
    Route::post('/admin/kandidat', [AdminCandidateController::class, 'store'])->name('admin.candidates.store');
    Route::delete('/admin/kandidat/{id}', [AdminCandidateController::class, 'destroy'])->name('admin.candidates.destroy');

    // Manajemen Carousel (Slider) Landing Page
    Route::get('/admin/carousel', [\App\Http\Controllers\CarouselController::class, 'index'])->name('admin.carousel.index');
    Route::get('/admin/carousel/tambah', [\App\Http\Controllers\CarouselController::class, 'create'])->name('admin.carousel.create');
    Route::post('/admin/carousel', [\App\Http\Controllers\CarouselController::class, 'store'])->name('admin.carousel.store');
    Route::delete('/admin/carousel/{id}', [\App\Http\Controllers\CarouselController::class, 'destroy'])->name('admin.carousel.destroy');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route Direktori Alumni
    Route::get('/direktori', [DirectoryController::class, 'index'])->name('direktori.index');

    // Semua anggota bisa melihat daftar berita
    Route::get('/portal-informasi', [NewsController::class, 'index'])->name('berita.index');

    // Route Portal Lowongan Kerja (Bisa diakses semua yang login)
    Route::get('/lowongan-kerja', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/lowongan-kerja/bagikan', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/lowongan-kerja', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/lowongan-kerja/{job}', [JobController::class, 'show'])->name('jobs.show');

    // Route khusus untuk profil alumni IPARR
    Route::get('/alumni-profile', [AlumniProfileController::class, 'edit'])->name('alumni.profile.edit');
    Route::post('/alumni-profile', [AlumniProfileController::class, 'update'])->name('alumni.profile.update');

    // Route E-Voting Pemilihan Pengurus
    Route::get('/kandidat-pengurus', [VotingController::class, 'profiles'])->name('voting.profiles');
    Route::get('/pemilihan', [VotingController::class, 'index'])->name('voting.index'); // Ini jadi bilik suara
    Route::post('/pemilihan/vote', [VotingController::class, 'store'])->name('voting.store');
});

require __DIR__.'/auth.php';