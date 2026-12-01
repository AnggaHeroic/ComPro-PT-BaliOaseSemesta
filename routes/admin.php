<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BusinessActivityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\SessionActivityController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Sengaja di luar admin.idle: sesi yang sudah lewat batas tetap bisa dicatat dan dikeluarkan lewat route ini.
    Route::post('idle-logout', [SessionActivityController::class, 'idleLogout'])->name('idle-logout');

    Route::middleware('admin.idle')->group(function () {
        Route::post('keep-alive', [SessionActivityController::class, 'keepAlive'])->name('keep-alive');
        Route::post('idle-warning', [SessionActivityController::class, 'idleWarning'])->name('idle-warning');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Route reorder sebelum resource agar kata reorder tidak terbaca sebagai id.
        Route::put('categories/reorder', [ServiceCategoryController::class, 'reorder'])->name('categories.reorder');
        Route::resource('categories', ServiceCategoryController::class)->except('show')->parameters(['categories' => 'category']);

        Route::put('activities/reorder', [BusinessActivityController::class, 'reorder'])->name('activities.reorder');
        Route::resource('activities', BusinessActivityController::class)->except('show')->parameters(['activities' => 'activity']);

        // Galeri per aktivitas: daftar aktivitas, foto satu aktivitas, unggah banyak, urutkan; ubah/hapus per foto.
        Route::get('galleries', [GalleryController::class, 'index'])->name('galleries.index');
        Route::get('galleries/{activity}', [GalleryController::class, 'show'])->name('galleries.show');
        Route::post('galleries/{activity}/photos', [GalleryController::class, 'store'])->name('galleries.store');
        Route::put('galleries/{activity}/reorder', [GalleryController::class, 'reorder'])->name('galleries.reorder');
        Route::put('galleries/photos/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('galleries/photos/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

        // Isi halaman publik yang bisa diubah (config/page_contents.php): home, about, services, contact, dan general (Umum).
        Route::controller(PageContentController::class)->prefix('pages/{page}')->whereIn('page', array_keys(config('page_contents')))->name('pages.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::delete('/', 'reset')->name('reset');
            Route::post('default', 'setDefault')->name('default.set');
            Route::delete('default', 'clearDefault')->name('default.clear');
            Route::post('preview/{section}', 'preview')->name('preview');
        });

        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
