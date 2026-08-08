<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLaundryAuthController;
use App\Http\Controllers\Auth\SuperAdminAuthController;
use App\Http\Controllers\AdminLaundry\DashboardController;
use App\Http\Controllers\AdminLaundryUnitController;
use App\Http\Controllers\SuperAdminLaundryController;
use App\Http\Controllers\SuperAdmin\UlasanController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\LaundryController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\User\MapsAllUnitController;
use App\Http\Controllers\User\PerhitunganMetodeController;
use App\Http\Controllers\VisitorController;



/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('user.home');

Route::get(
    '/map',
    fn() =>
    view('pages.user.map')
)->name('user.map');

Route::get(
    '/about',
    fn() =>
    view('pages.user.about')
)->name('user.about');

// Route Detail Temukan untuk memuat laundry saat pertama kali diakses
Route::get('/laundry/terdekat', [PerhitunganMetodeController::class, 'nearest'])
    ->name('user.laundry.terdekat');

Route::get(
    '/layanan/list',
    [PerhitunganMetodeController::class, 'daftarLayanan']
)->name('user.layanan.list');

Route::post('/visitor/register', [VisitorController::class, 'store'])
    ->name('visitor.register');

Route::get('/laundry/{unitUsaha}', [LaundryController::class, 'show'])
    ->name('user.laundry.detail');

Route::get('/temukan-laundry', function () {
    return view('pages.user.detail.DetailTemukan');
})->name('user.temukan');

Route::get('/keunggulan', function () {
    return view('pages.user.detail.DetailFeatures');
})->name('user.features');

Route::get('/partner-laundry', [HomeController::class, 'partner'])
    ->name('user.partner');

Route::get('/maps/laundry', [MapsAllUnitController::class, 'index'])
    ->name('user.maps.laundry');

Route::post(
    '/temukan-laundry/rekomendasi',
    [PerhitunganMetodeController::class, 'calculate']
)->name('user.temukan.rekomendasi');

/*
|--------------------------------------------------------------------------
| ADMIN LAUNDRY ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin-laundry')
    ->name('admin.laundry.')
    ->group(function () {

        /*
        | AUTH (GUEST)
        */
        Route::get(
            '/login',
            fn() =>
            view('pages.AdminLaundry.LoginAdmin')
        )->name('login');

        Route::post('/login', [AdminLaundryAuthController::class, 'login'])
            ->name('login.process');

        Route::get(
            '/register',
            fn() =>
            view('pages.AdminLaundry.RegisterAdmin')
        )->name('register');

        Route::post('/register', [AdminLaundryAuthController::class, 'register'])
            ->name('register.process');

        /*
        | AUTHENTICATED
        */
        Route::middleware(['auth'])->group(function () {

            // Logout
            Route::post('/logout', [AdminLaundryAuthController::class, 'logout'])
                ->name('logout');

            // Dashboard
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Profile
            Route::get(
                '/profile',
                fn() =>
                view('pages.AdminLaundry.profileuser')
            )->name('profile');

            Route::post('/profile', [AdminLaundryAuthController::class, 'updateProfile'])
                ->name('profile.update');

            /*
            | UNIT USAHA
            */
            Route::get('/unit-usaha', [AdminLaundryUnitController::class, 'index'])
                ->name('unit.index');

            Route::get(
                '/unit-usaha/tambah',
                fn() =>
                view('pages.AdminLaundry.TambahUnit')
            )->name('unit.tambah');

            Route::post('/unit-usaha/tambah', [AdminLaundryUnitController::class, 'store'])
                ->name('unit.store');

            Route::get('/unit-usaha/edit/{id}', [AdminLaundryUnitController::class, 'edit'])
                ->name('unit.edit');

            Route::put('/unit-usaha/edit/{id}', [AdminLaundryUnitController::class, 'update'])
                ->name('unit.update');

            Route::delete('/unit-usaha/{id}', [AdminLaundryUnitController::class, 'destroy'])
                ->name('unit.destroy');
        });
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('superadmin.')
    ->group(function () {

        /*
        | AUTH (GUEST)
        */
        Route::get(
            '/login',
            fn() =>
            view('pages.SuperAdmin.Login')
        )->name('login');

        Route::post('/login', [SuperAdminAuthController::class, 'login'])
            ->name('login.process');

        /*
        | AUTHENTICATED
        */
        Route::middleware(['auth'])->group(function () {

            Route::post('/logout', [SuperAdminAuthController::class, 'logout'])
                ->name('logout');

            Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/profile', [SuperAdminAuthController::class, 'showProfile'])
                ->name('profile');

            Route::put('/profile', [SuperAdminAuthController::class, 'updateProfile'])
                ->name('profile.update');

            Route::get('/laundry', [SuperAdminLaundryController::class, 'index'])
                ->name('laundry');

            Route::get('/laundry/{id}', [SuperAdminLaundryController::class, 'show'])
                ->name('laundry.detail');

            Route::post('/laundry/{id}/rating', [SuperAdminLaundryController::class, 'storeRating'])
                ->name('laundry.rating');

            Route::post('/laundry/{id}/ulasan', [UlasanController::class, 'store'])
                ->name('laundry.ulasan');

            Route::get('/admin-laundry', [SuperAdminAuthController::class, 'index'])
                ->name('admin-laundry.index');

            Route::put('/admin-laundry/{id}/status', [SuperAdminAuthController::class, 'updateStatus'])
                ->name('admin-laundry.update-status');

            Route::put('/layanan/{id}/rating', [SuperAdminLaundryController::class, 'updateRatingLayanan'])
                ->name('layanan.rating');
        });
    });
