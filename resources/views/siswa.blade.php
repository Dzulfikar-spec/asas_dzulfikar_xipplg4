
@extends('layouts.app')

@section('title', 'Data Siswa')
@section('heading', 'Data Siswa')

@section('content')

<div class="page-title">
    <h2>Data Siswa</h2>
    <p>Daftar seluruh siswa yang terdaftar dalam sistem.</p>
</div>

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h3>Daftar Siswa</h3>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Total Poin</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswa as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['nis'] ?? '-' }}</td>
                        <td>{{ $item['nama'] ?? '-' }}</td>
                        <td>{{ $item['kelas'] ?? '-' }}</td>
                        <td>{{ $item['poin'] ?? 0 }} poin</td>
                        <td>
                            <a class="button button-light"
                               href="{{ route('detail-siswa', $item['id']) }}">
                                Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:25px">
                            Belum ada data siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
