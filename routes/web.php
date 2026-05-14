<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengumumanSekolahController;
use App\Http\Controllers\PPDBController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// PPDB Routes - Public
Route::get('/ppdb', [PPDBController::class, 'index'])->name('ppdb.index');
Route::get('/', function () {
    return redirect('/ppdb');
});
Route::post('/ppdb/store', [PPDBController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/pengumuman', [PPDBController::class, 'pengumuman'])->name('ppdb.pengumuman');

// PPDB Admin Routes (use existing admin middleware or create ppdb_admin)
Route::group(['middleware' => ['auth', 'checkRole:admin']], function () {
    Route::get('/ppdb/admin', [PPDBController::class, 'adminIndex'])->name('ppdb.admin.index');
    Route::get('/ppdb/admin/{pendaftaran}', [PPDBController::class, 'adminShow'])->name('ppdb.admin.show');
    Route::delete('/ppdb/admin/{pendaftaran}', [PPDBController::class, 'adminDestroy'])->name('ppdb.admin.destroy');
    Route::patch('/ppdb/admin/{pendaftaran}/status', [PPDBController::class, 'adminUpdateStatus'])->name('ppdb.admin.status');
});

// Halaman Welcome (tampilan awal tanpa login)
Route::get('/home', function () {
    return view('welcome'); // pastikan ada file resources/views/welcome.blade.php
});

// Custom Auth Routes
use App\Http\Controllers\AuthController;
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Disable default auth routes
Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);

// Halaman home setelah login
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Profile & Ubah Password (hanya untuk yang login)
Route::group(['middleware' => 'auth'], function () {
    Route::get('/profile', [UserController::class, 'edit'])->name('profile');
    Route::put('/update-profile', [UserController::class, 'update'])->name('update.profile');
    Route::get('/edit-password', [UserController::class, 'editPassword'])->name('ubah-password');
    Route::patch('/update-password', [UserController::class, 'updatePassword'])->name('update-password');
});

// Routes Guru
Route::group(['middleware' => ['auth', 'checkRole:guru']], function () {
    Route::get('/guru/dashboard', [HomeController::class, 'guru'])->name('guru.dashboard');
    Route::resource('materi', MateriController::class);
    Route::resource('tugas', TugasController::class);
    Route::get('/jawaban-download/{id}', [TugasController::class, 'downloadJawaban'])->name('guru.jawaban.download');
});

// Routes Siswa
Route::group(['middleware' => ['auth', 'checkRole:siswa']], function () {
    Route::get('/siswa/dashboard', [HomeController::class, 'siswa'])->name('siswa.dashboard');
    Route::get('/siswa/ppdb/form', [PPDBController::class, 'siswaForm'])->name('siswa.ppdb.form');
    Route::post('/siswa/ppdb/form', [PPDBController::class, 'siswaStore'])->name('siswa.ppdb.store');
    Route::get('/siswa/materi', [MateriController::class, 'siswa'])->name('siswa.materi');
    Route::get('/materi-download/{id}', [MateriController::class, 'download'])->name('siswa.materi.download');
    Route::get('/siswa/tugas', [TugasController::class, 'siswa'])->name('siswa.tugas');
    Route::get('/tugas-download/{id}', [TugasController::class, 'download'])->name('siswa.tugas.download');
    Route::post('/kirim-jawaban', [TugasController::class, 'kirimJawaban'])->name('kirim-jawaban');
});

// Routes Orangtua
Route::group(['middleware' => ['auth', 'checkRole:orangtua']], function () {
    Route::get('/orangtua/dashboard', [HomeController::class, 'orangtua'])->name('orangtua.dashboard');
    Route::get('/orangtua/tugas/siswa', [TugasController::class, 'orangtua'])->name('orangtua.tugas.siswa');
});

// Routes Admin
Route::group(['middleware' => ['auth', 'checkRole:admin']], function () {
    Route::get('/admin/dashboard', [HomeController::class, 'admin'])->name('admin.dashboard');
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('user', UserController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('pengumuman-sekolah', PengumumanSekolahController::class);
    Route::get('/pengumuman', [PengumumanSekolahController::class, 'indexPublic'])->name('pengumuman.indexPublic');
    Route::resource('pengaturan', PengaturanController::class);
    // Route::resource('galeri', GaleriSekolahController::class);
    // Route::get('/galeri', [GaleriSekolahController::class, 'indexPublic'])->name('galeri.indexPublic');
});

