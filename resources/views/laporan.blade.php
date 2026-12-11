
@extends('layouts.app')

@section('title', 'Laporan')
@section('heading', 'Laporan')

@section('content')

<div class="page-title">
    <h2>Laporan Pelanggaran</h2>
    <p>Ringkasan data pelanggaran siswa.</p>
</div>

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h3>Laporan Data Pelanggaran</h3>
        <button type="button" class="button" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Pelanggaran</th>
                    <th>Poin</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggaran as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['nama_siswa'] ?? '-' }}</td>
                        <td>{{ $item['kelas'] ?? '-' }}</td>
                        <td>{{ $item['jenis_pelanggaran'] ?? '-' }}</td>
                        <td>{{ $item['poin'] ?? 0 }}</td>
                        <td>{{ $item['tanggal'] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:25px">
                            Belum ada laporan pelanggaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
