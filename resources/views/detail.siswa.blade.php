
@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('heading', 'Detail Siswa')

@section('content')

<div class="page-title">
    <h2>Detail Siswa</h2>
    <p>Informasi siswa yang dipilih.</p>
</div>

<div class="form-card" style="max-width:650px">

    @foreach([
        'nis' => 'NIS',
        'nama' => 'Nama Siswa',
        'kelas' => 'Kelas',
        'poin' => 'Total Poin'
    ] as $key => $label)

        <div class="form-group">

            <label>{{ $label }}</label>

            <input
                value="{{ $item[$key] ?? '-' }}"
                readonly
            >

        </div>

    @endforeach

    <a class="button button-light"
       href="{{ route('siswa') }}">
        Kembali
    </a>

</div>

@endsection
