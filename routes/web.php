
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\SearchController;
use App\Models\Dokter;
use App\Models\JadwalDokter;


// HALAMAN BERANDA PENGUNJUNG
Route::get('/', function () {

    $dataDokter = Dokter::all();
    $dataJadwalDokter = JadwalDokter::with('dokter')->get();

    return view('user.home', [
        'dataDokter' => $dataDokter,
        'dataJadwalDokter' => $dataJadwalDokter
    ]);

});

// REGISTER
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'store'])
    ->name('register.store');


// LOGIN
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'loginProcess'])
    ->name('login.process');


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// DETAIL DOKTER PENGUNJUNG
Route::get('/dokter/{dokter}', [DokterController::class, 'show'])
    ->name('dokter.show');



// BOOKING DOKTER PENGUNJUNG
// HANYA BISA DIAKSES SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // FORM BOOKING
    Route::get('/booking/{dokter}', [BookingController::class, 'create'])
        ->name('booking.create');

    // SIMPAN BOOKING
    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    // RIWAYAT BOOKING
    Route::get('/riwayat-booking', [BookingController::class, 'riwayat'])
        ->name('booking.riwayat');

    // HALAMAN PENDAFTARAN
    Route::get('/pendaftaran', function () {

        if (auth()->user()->pasien) {
            return redirect('/')
                ->with('success', 'Data pasien kamu sudah terdaftar.');
        }

        return view('pendaftaran');

    })->name('pendaftaran');

    // SIMPAN DATA PASIEN
    Route::post('/pendaftaran', [PasienController::class, 'simpanProfil'])
        ->name('pendaftaran.simpan');

    // MY ACCOUNT USER
    Route::get('/profile', [AuthController::class, 'userProfile'])
        ->name('user.profile');

    // EDIT PROFIL USER
    Route::get('/profile/edit', [AuthController::class, 'editUserProfile'])
        ->name('user.profile.edit');

    // SIMPAN PERUBAHAN PROFIL USER
    Route::put('/profile', [AuthController::class, 'updateUserProfile'])
        ->name('user.profile.update');
});


// HALAMAN ADMIN
// HANYA BISA DIAKSES ADMIN
Route::middleware('admin')->group(function () {

    // BOOKING ADMIN
    Route::get('/admin/booking', [BookingController::class, 'index'])
        ->name('admin.booking.index');

    // DETAIL PASIEN
    Route::put('/admin/booking/{id}/status', [BookingController::class, 'updateStatus'])
        ->name('admin.booking.updateStatus');

    // DASHBOARD
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // DATA PASIEN
Route::get('/admin/pasien', [PasienController::class, 'index'])
    ->name('admin.pasien.index');

Route::get('/admin/pasien/create', [PasienController::class, 'create'])
    ->name('admin.pasien.create');

Route::post('/admin/pasien', [PasienController::class, 'store'])
    ->name('admin.pasien.store');

Route::get('/admin/pasien/{id}/edit', [PasienController::class, 'edit'])
    ->name('admin.pasien.edit');

Route::put('/admin/pasien/{id}', [PasienController::class, 'update'])
    ->name('admin.pasien.update');

Route::delete('/admin/pasien/{id}', [PasienController::class, 'destroy'])
    ->name('admin.pasien.destroy');

Route::get('/admin/pasien/{id}', [PasienController::class, 'show'])
    ->name('admin.pasien.show');

    // DATA DOKTER
    Route::get('/admin/dokter', [DokterController::class, 'index'])
        ->name('admin.dokter.index');

    Route::get('/admin/dokter/create', [DokterController::class, 'create'])
        ->name('admin.dokter.create');

    Route::get('/admin/dokter/{id}/edit', [DokterController::class, 'edit'])
        ->name('admin.dokter.edit');

    Route::put('/admin/dokter/{id}', [DokterController::class, 'update'])
        ->name('admin.dokter.update');

    Route::get('/admin/dokter/{id}', [DokterController::class, 'showAdmin'])
        ->name('admin.dokter.show');

    Route::post('/admin/dokter', [DokterController::class, 'store'])
        ->name('admin.dokter.store');

    Route::delete('/admin/dokter/{id}', [DokterController::class, 'destroy'])
        ->name('admin.dokter.destroy');

    // JADWAL DOKTER
    Route::get('/admin/jadwal-dokter', [JadwalDokterController::class, 'index'])
        ->name('admin.jadwal-dokter.index');

    Route::get('/admin/jadwal-dokter/create', [JadwalDokterController::class, 'create'])
        ->name('admin.jadwal-dokter.create');

    Route::post('/admin/jadwal-dokter', [JadwalDokterController::class, 'store'])
        ->name('admin.jadwal-dokter.store');

    Route::get('/admin/jadwal-dokter/{id}/edit', [JadwalDokterController::class, 'edit'])
        ->name('admin.jadwal-dokter.edit');

    Route::put('/admin/jadwal-dokter/{id}', [JadwalDokterController::class, 'update'])
        ->name('admin.jadwal-dokter.update');

    Route::get('/admin/jadwal-dokter/{id}', [JadwalDokterController::class, 'show'])
        ->name('admin.jadwal-dokter.show');

    Route::delete('/admin/jadwal-dokter/{id}', [JadwalDokterController::class, 'destroy'])
        ->name('admin.jadwal-dokter.destroy');


    // MY ACCOUNT
    Route::get('/admin/profile', [AuthController::class, 'profile'])
        ->name('admin.profile');


    // EDIT PROFIL
    Route::get('/admin/profile/edit', [AuthController::class, 'editProfile'])
        ->name('admin.profile.edit');

    Route::put('/admin/profile', [AuthController::class, 'updateProfile'])
        ->name('admin.profile.update');

    // SEARCH DATA ADMIN
    Route::get('/admin/search', [SearchController::class, 'index'])
        ->name('admin.search');


});
