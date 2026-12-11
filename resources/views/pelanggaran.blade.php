
@extends('layouts.app')

@section('title', 'Data Pelanggaran')
@section('heading', 'Data Pelanggaran')

@section('content')

<div class="page-title">
    <h2>Data Pelanggaran</h2>
    <p>Daftar seluruh pelanggaran siswa.</p>
</div>

<div class="panel">

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis Pelanggaran</th>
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
                        <td>
                            <span class="badge">
                                {{ $item['poin'] ?? 0 }} poin
                            </span>
                        </td>
                        <td>{{ $item['tanggal'] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:25px">
                            Belum ada data pelanggaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
