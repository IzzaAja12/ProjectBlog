@extends('layouts.app')  <!-- Asumsikan layout master -->

@section('content')
<h1>Buat Post Baru</h1>

<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf  <!-- Wajib untuk security Laravel -->

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="content">Content</label>
        <textarea name="content" id="content" class="form-control" required></textarea>
    </div>

    <div class="form-group">
        <label for="category_id">Category</label>
        <select name="category_id" id="category_id" class="form-control">
            <option value="">Tidak ada</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="image">Gambar Utama</label>
        <input type="file" name="image" id="image" class="form-control">
    </div>

    <div class="form-group">
        <label for="meta_description">Meta Description (untuk SEO)</label>
        <textarea name="meta_description" id="meta_description" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label for="published_at">Published At</label>
        <input type="datetime-local" name="published_at" id="published_at" class="form-control">
    </div>
    

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
