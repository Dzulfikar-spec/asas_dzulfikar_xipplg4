
@extends('layouts.app')

@section('title', 'Riwayat Pelanggaran')
@section('heading', 'Riwayat Pelanggaran')

@section('content')

<div class="page-title">
    <h2>Riwayat Pelanggaran</h2>
    <p>Daftar seluruh laporan pelanggaran siswa.</p>
</div>

@if(session('success'))
    <div class="panel" style="color:green;margin-bottom:20px">
        {{ session('success') }}
    </div>
@endif

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Pelanggaran</th>
                    <th>Tanggal</th>
                    <th>Poin</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggaran as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['nama_siswa'] ?? '-' }}</td>
                        <td>{{ $item['jenis_pelanggaran'] ?? '-' }}</td>
                        <td>{{ $item['tanggal'] ?? '-' }}</td>
                        <td>
                            <span class="badge">
                                {{ $item['poin'] ?? 0 }} poin
                            </span>
                        </td>
                        <td>{{ $item['keterangan'] ?? '-' }}</td>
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
