@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h1>Daftar Artikel Blog</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Buat Artikel Baru</a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Published At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->user ? $post->user->name : 'Anonim' }}</td>
                            <td>{{ $post->category ? $post->category->name : 'Tidak Ada' }}</td>
                            <td>
                                @if ($post->published_at)
                                    {{ \Carbon\Carbon::parse($post->published_at)->format('d-m-Y H:i') }}
                                @else
                                    Belum Dipublikasi
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
