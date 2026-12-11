
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div style="padding: 20px;">

    <h2>Selamat Datang di Sistem Informasi Pelanggaran Siswa</h2>
    <p>Berikut ringkasan data pelanggaran siswa.</p>

    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin: 25px 0;">

        <div style="background: #dbeafe; padding: 25px; border-radius: 12px; min-width: 180px;">
            <h3>Jumlah Siswa</h3>
            <h1>{{ $jumlahSiswa }}</h1>
        </div>

        <div style="background: #fee2e2; padding: 25px; border-radius: 12px; min-width: 180px;">
            <h3>Jumlah Pelanggaran</h3>
            <h1>{{ $jumlahPelanggaran }}</h1>
        </div>

    </div>

    <h3>Pelanggaran Terbaru</h3>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #e5e7eb;">
                    <th style="padding: 12px; text-align: left;">Nama Siswa</th>
                    <th style="padding: 12px; text-align: left;">Jenis Pelanggaran</th>
                    <th style="padding: 12px; text-align: left;">Tanggal</th>
                    <th style="padding: 12px; text-align: left;">Poin</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pelanggaranTerbaru as $item)
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #ddd;">
                            {{ $item['nama_siswa'] ?? '-' }}
                        </td>

                        <td style="padding: 12px; border-bottom: 1px solid #ddd;">
                            {{ $item['jenis_pelanggaran'] ?? '-' }}
                        </td>

                        <td style="padding: 12px; border-bottom: 1px solid #ddd;">
                            {{ $item['tanggal'] ?? '-' }}
                        </td>

                        <td style="padding: 12px; border-bottom: 1px solid #ddd;">
                            {{ $item['poin'] ?? 0 }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center;">
                            Belum ada data pelanggaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
