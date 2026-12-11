
@extends('layouts.app')

@section('title', 'Data '.$config['title'])
@section('heading', 'Data '.$config['title'])

@section('content')

<div class="page-title">
    <h2>Data {{ $config['title'] }}</h2>
    <p>Kelola data {{ strtolower($config['title']) }} sekolah.</p>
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

<div class="panel">

    <div style="display:flex;justify-content:space-between;
        align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap">

        <h3>Daftar {{ $config['title'] }}</h3>

        <a class="button" href="{{ route($slug.'.create') }}">
            + Tambah {{ $config['title'] }}
        </a>

    </div>

    <div class="table-wrap">
        <table>

            <thead>
                <tr>
                    <th>No</th>

                    @foreach($config['fields'] as $label)
                        <th>{{ $label }}</th>
                    @endforeach

                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($items as $index => $item)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        @foreach($config['fields'] as $key => $label)
                            <td>
                                {{ $item[$key] ?? '-' }}

                                @if($slug === 'siswa' && $key === 'poin')
                                    poin
                                @endif
                            </td>
                        @endforeach

                        <td style="white-space:nowrap">

                            <a class="button button-light"
                               href="{{ route($slug.'.edit', $item['id']) }}">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route($slug.'.destroy', $item['id']) }}"
                                  style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="button"
                                        style="background:#fee2e2;color:#b91c1c"
                                        type="submit">
                                    Hapus
                                </button>

                            </form>

                            @if($slug === 'siswa')
                                <a class="button button-light"
                                   href="{{ route('detail-siswa', $item['id']) }}">
                                    Detail
                                </a>
                            @endif

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="{{ count($config['fields']) + 2 }}"
                            style="text-align:center;padding:28px">
                            Belum ada data.
                            Klik tombol Tambah untuk memasukkan data.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection
