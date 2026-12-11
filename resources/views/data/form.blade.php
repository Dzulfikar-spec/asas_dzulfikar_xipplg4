
@extends('layouts.app')

@section('title', $heading)
@section('heading', $heading)

@section('content')

<div class="page-title">
    <h2>{{ $heading }}</h2>
    <p>Lengkapi formulir berikut lalu simpan.</p>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-card" style="max-width:720px">

    <form method="POST" action="{{ $action }}">

        @csrf

        @if(isset($item['id']))
            @method('PUT')
        @endif

        @foreach($config['fields'] as $key => $label)

            <div class="form-group">

                <label for="{{ $key }}">
                    {{ $label }}
                </label>

                <input
                    id="{{ $key }}"
                    name="{{ $key }}"
                    type="{{ $key === 'email' ? 'email' : 'text' }}"
                    value="{{ old($key, $item[$key] ?? '') }}"
                    required
                >

            </div>

        @endforeach

        <div style="display:flex;gap:10px;margin-top:20px">

            <button class="button" type="submit">
                Simpan
            </button>

            <a class="button button-light"
               href="{{ route($slug) }}">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
