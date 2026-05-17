<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SchoolProfileController as AdminSchoolProfileController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Frontend\AcademicController as FrontendAcademicController;
use App\Http\Controllers\Frontend\AnnouncementController as FrontendAnnouncementController;
use App\Http\Controllers\Frontend\ContactController as FrontendContactController;
use App\Http\Controllers\Frontend\GalleryController as FrontendGalleryController;
use App\Http\Controllers\Frontend\HomeController as FrontendHomeController;
use App\Http\Controllers\Frontend\NewsController as FrontendNewsController;
use App\Http\Controllers\Frontend\ProfileController as FrontendProfileController;
use App\Http\Controllers\Frontend\TeacherController as FrontendTeacherController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendHomeController::class, 'index'])->name('home');

Route::get('/berita', [FrontendNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [FrontendNewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman', [FrontendAnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [FrontendAnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/guru', [FrontendTeacherController::class, 'index'])->name('teachers.index');
Route::get('/galeri', [FrontendGalleryController::class, 'index'])->name('galleries.index');
Route::get('/profil-sekolah', [FrontendProfileController::class, 'index'])->name('profile.index');
Route::get('/visi-misi', [FrontendProfileController::class, 'visionMission'])->name('profile.vision-mission');
Route::get('/akademik', [FrontendAcademicController::class, 'index'])->name('academic.index');
Route::get('/kontak', [FrontendContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [FrontendContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('news', AdminNewsController::class);
    Route::resource('announcements', AdminAnnouncementController::class);
    Route::resource('teachers', AdminTeacherController::class);
    Route::resource('galleries', AdminGalleryController::class);
    Route::get('/school-profile', [AdminSchoolProfileController::class, 'edit'])->name('school-profile.edit');
    Route::put('/school-profile', [AdminSchoolProfileController::class, 'update'])->name('school-profile.update');
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::patch('/contacts/{contact}/mark-as-read', [AdminContactController::class, 'markAsRead'])->name('contacts.mark-as-read');
    Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
