@extends('layouts.app')

@section('title', 'Profil')
@section('heading', 'Profil Admin')

@section('content')

<div class="page-title">
    <h2>Profil Pengguna</h2>
    <p>Ubah informasi akun dan foto profil administrator.</p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-card" style="max-width:650px">

    <form method="POST"
          action="{{ route('profil.update') }}"
          enctype="multipart/form-data">

        @csrf

        <div style="display:flex;align-items:center;
            gap:18px;margin-bottom:24px">

            @if(!empty($profil['foto']))

                <img
                    src="{{ asset('storage/'.$profil['foto']) }}"
                    alt="Foto profil"
                    style="width:90px;height:90px;
                    border-radius:50%;object-fit:cover"
                >

            @else

                <div class="avatar"
                     style="width:90px;height:90px;
                     font-size:30px;border-radius:50%">

                    {{ strtoupper(substr($profil['nama'] ?? 'A', 0, 1)) }}

                </div>

            @endif

            <div>
                <label for="foto">
                    Foto profil (JPG, PNG, WEBP; maks. 2 MB)
                </label>

                <input
                    id="foto"
                    type="file"
                    name="foto"
                    accept="image/jpeg,image/png,image/webp"
                >
            </div>

        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>

            <input
                id="nama"
                name="nama"
                value="{{ old('nama', $profil['nama'] ?? '') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $profil['email'] ?? '') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="jabatan">Jabatan</label>

            <input
                id="jabatan"
                name="jabatan"
                value="{{ old('jabatan', $profil['jabatan'] ?? '') }}"
            >
        </div>

        <button class="button" type="submit">
            Simpan Perubahan
        </button>

    </form>

</div>

@endsection
