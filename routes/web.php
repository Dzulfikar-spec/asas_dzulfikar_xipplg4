<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

// LOGIN
Route::get('/login', fn () => view('Auth.login'))->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/', fn () => redirect()->route('login'));

// DASHBOARD
Route::get('/dashboard', function () {
    $pelanggaran = session('laporan_baru', []);
    $siswa = session('data_siswa', []);

    return view('portofolio.dashboard', [
        'jumlahSiswa' => count($siswa),
        'jumlahPelanggaran' => count($pelanggaran),
        'pelanggaranTerbaru' => array_slice(
            array_reverse($pelanggaran), 0, 5
        ),
    ]);
})->name('dashboard');

// PROFIL ADMIN
Route::get('/profil', function () {
    $profil = session('profil_admin', [
        'nama' => 'Administrator',
        'email' => 'admin@sekolah.sch.id',
        'jabatan' => 'Administrator Sekolah'
    ]);

    return view('profil', compact('profil'));
})->name('profil');

Route::post('/profil', function (Request $request) {
    $data = $request->validate([
        'nama' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'jabatan' => 'nullable|string|max:100',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    unset($data['foto']);

    if ($request->hasFile('foto')) {
        $old = session('profil_admin.foto');

        if ($old) {
            Storage::disk('public')->delete($old);
        }

        $data['foto'] = $request->file('foto')
            ->store('foto-profil', 'public');
    } else {
        $data['foto'] = session('profil_admin.foto');
    }

    session(['profil_admin' => $data]);

    return back()->with('success', 'Profil berhasil diperbarui.');
})->name('profil.update');

// DATA MASTER
$master = [
    'siswa' => [
        'title' => 'Siswa',
        'session' => 'data_siswa',
        'fields' => [
            'nis' => 'NIS',
            'nama' => 'Nama siswa',
            'kelas' => 'Kelas',
            'poin' => 'Total poin'
        ]
    ],

    'guru' => [
        'title' => 'Guru',
        'session' => 'data_guru',
        'fields' => [
            'nip' => 'NIP',
            'nama' => 'Nama guru',
            'mapel' => 'Mata pelajaran',
            'email' => 'Email'
        ]
    ],

    'mapel' => [
        'title' => 'Mata Pelajaran',
        'session' => 'data_mapel',
        'fields' => [
            'kode' => 'Kode mapel',
            'nama' => 'Nama mapel',
            'guru' => 'Guru pengampu',
            'kelas' => 'Kelas'
        ]
    ],
];

// ROUTE CRUD SISWA, GURU, MAPEL
foreach ($master as $slug => $config) {

    // TAMPIL DATA
    Route::get('/'.$slug, function () use ($config, $slug) {
        $items = session($config['session'], []);

        return view('data.index', compact(
            'items', 'config', 'slug'
        ));
    })->name($slug);

    // FORM TAMBAH
    Route::get('/'.$slug.'/tambah', function () use ($config, $slug) {
        $item = [];
        $action = route($slug.'.store');
        $heading = 'Tambah '.$config['title'];

        return view('data.form', compact(
            'config', 'slug', 'item', 'action', 'heading'
        ));
    })->name($slug.'.create');

    // SIMPAN DATA
    Route::post('/'.$slug, function (Request $request) use ($config, $slug) {
        $rules = [];

        foreach ($config['fields'] as $key => $label) {
            $rules[$key] = 'required|string|max:255';
        }

        $data = $request->validate($rules);

        if ($slug === 'siswa') {
            $data['poin'] = max(0, (int) $data['poin']);
        }

        $items = session($config['session'], []);

        $data['id'] = (string) Str::uuid();
        $items[] = $data;

        session([$config['session'] => $items]);

        return redirect()->route($slug)
            ->with('success', $config['title'].' berhasil ditambahkan.');
    })->name($slug.'.store');

    // FORM EDIT
    Route::get('/'.$slug.'/{id}/edit', function ($id) use ($config, $slug) {
        $items = session($config['session'], []);

        $item = collect($items)->firstWhere('id', $id);

        abort_unless($item, 404);

        $action = route($slug.'.update', $id);
        $heading = 'Edit '.$config['title'];

        return view('data.form', compact(
            'config', 'slug', 'item', 'action', 'heading'
        ));
    })->name($slug.'.edit');

    // UPDATE DATA
    Route::put('/'.$slug.'/{id}', function (
        Request $request, $id
    ) use ($config, $slug) {

        $rules = [];

        foreach ($config['fields'] as $key => $label) {
            $rules[$key] = 'required|string|max:255';
        }

        $data = $request->validate($rules);

        if ($slug === 'siswa') {
            $data['poin'] = max(0, (int) $data['poin']);
        }

        $items = session($config['session'], []);
        $found = false;

        foreach ($items as &$row) {
            if (($row['id'] ?? '') === $id) {
                $row = array_merge($row, $data);
                $found = true;
                break;
            }
        }

        unset($row);

        abort_unless($found, 404);

        session([$config['session'] => $items]);

        return redirect()->route($slug)
            ->with('success', $config['title'].' berhasil diperbarui.');
    })->name($slug.'.update');

    // HAPUS DATA
    Route::delete('/'.$slug.'/{id}', function ($id) use ($config, $slug) {

        $items = session($config['session'], []);

        $items = array_values(array_filter(
            $items,
            fn ($row) => ($row['id'] ?? '') !== $id
        ));

        session([$config['session'] => $items]);

        return redirect()->route($slug)
            ->with('success', $config['title'].' berhasil dihapus.');
    })->name($slug.'.destroy');
}

// DETAIL SISWA
Route::get('/detail-siswa/{id}', function ($id) {

    $detail = collect(session('data_siswa', []))
        ->first(fn ($item) =>
            (string) ($item['id'] ?? '') === (string) $id
        );

    abort_unless($detail, 404, 'Data siswa tidak ditemukan.');

    return view('detail-siswa', ['item' => $detail]);

})->name('detail-siswa');

// PELANGGARAN
Route::get('/pelanggaran', fn () =>
    view('pelanggaran', [
        'pelanggaran' => session('laporan_baru', [])
    ])
)->name('pelanggaran');

Route::get('/tambah-pelanggaran', fn () =>
    view('tambah-pelanggaran')
)->name('tambah-pelanggaran');

Route::post('/simpan-pelanggaran', function (Request $request) {

    $data = $request->validate([
        'nama_siswa' => 'required|string|max:255',
        'jenis_pelanggaran' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'poin' => 'required|integer|min:1',
        'keterangan' => 'nullable|string',
    ]);

    $laporan = session('laporan_baru', []);

    $data['id'] = (string) Str::uuid();
    $laporan[] = $data;

    session(['laporan_baru' => $laporan]);

    return redirect()->route('riwayat')
        ->with('success', 'Laporan berhasil ditambahkan!');

})->name('simpan-pelanggaran');

// RIWAYAT
Route::get('/riwayat', fn () =>
    view('riwayat', [
        'pelanggaran' => session('laporan_baru', [])
    ])
)->name('riwayat');

// LAPORAN
Route::get('/laporan', fn () =>
    view('laporan', [
        'pelanggaran' => session('laporan_baru', [])
    ])
)->name('laporan');
