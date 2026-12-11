<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = session('data_siswa', []);
        $pelanggaran = session('laporan_baru', []);

        $jumlahSiswa = count($siswa);
        $jumlahPelanggaran = count($pelanggaran);

        $pelanggaranTerbaru = array_reverse($pelanggaran);

        return view('dashboard', compact(
            'jumlahSiswa',
            'jumlahPelanggaran',
            'pelanggaranTerbaru'
        ));
    }
}
 ?><?php /**PATH C:\laragon\www\Ujian_Laravel\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>