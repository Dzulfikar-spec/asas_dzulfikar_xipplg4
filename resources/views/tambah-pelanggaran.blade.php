
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;

// HALAMAN AWAL
Route::get('/', function () {
    return redirect()->route('login');
});

// ===============================
// LOGIN
// ===============================

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');

})->name('login.proses');

// ===============================
// HALAMAN SETELAH LOGIN
// ===============================

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // DATA SISWA
    Route::get('/siswa', function () {

        $siswa = session('data_siswa', []);

        return view('siswa', compact('siswa'));

    })->name('siswa');


    // DETAIL SISWA
    Route::get('/detail-siswa/{id}', function ($id) {

        $siswa = session('data_siswa', []);

        $item = collect($siswa)->firstWhere('id', $id);

        if (!$item) {
            abort(404, 'Data siswa tidak ditemukan.');
        }

        return view('detail-siswa', compact('item'));

    })->name('detail-siswa');


    // DATA PELANGGARAN
    Route::get('/pelanggaran', function () {

        $pelanggaran = session('laporan_baru', []);

        return view('pelanggaran', compact('pelanggaran'));

    })->name('pelanggaran');


    // FORM TAMBAH PELANGGARAN
    Route::get('/tambah-pelanggaran', function () {

        return view('tambah-pelanggaran');

    })->name('tambah-pelanggaran');


    // SIMPAN PELANGGARAN
    Route::post('/simpan-pelanggaran', function (Request $request) {

        $data = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'jenis_pelanggaran' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'poin' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $pelanggaran = session('laporan_baru', []);

        $data['id'] = count($pelanggaran) + 1;

        $pelanggaran[] = $data;

        session(['laporan_baru' => $pelanggaran]);

        return redirect()->route('pelanggaran')
            ->with('success', 'Data pelanggaran berhasil disimpan!');

    })->name('simpan-pelanggaran');


    // RIWAYAT PELANGGARAN
    Route::get('/riwayat', function () {

        $pelanggaran = session('laporan_baru', []);

        return view('riwayat', compact('pelanggaran'));

    })->name('riwayat');


    // LAPORAN
    Route::get('/laporan', function () {

        $pelanggaran = session('laporan_baru', []);

        return view('laporan', compact('pelanggaran'));

    })->name('laporan');


    // PROFIL ADMIN
    Route::get('/profil', function () {

        return view('profil');

    })->name('profil');


    // LOGOUT
    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');

    })->name('logout');

});
