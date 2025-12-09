@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 1.5rem;">Edit Kategori</h1>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="category_name" class="form-label">Nama Kategori</label>
                <input type="text" name="category_name" id="category_name"
                    class="form-control @error('category_name') is-invalid @enderror"
                    value="{{ old('category_name', $category->category_name) }}" required>
                @error('category_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('categories.index') }}" class="btn"
                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Batal</a>
            </div>
        </form>
    </div>
@endsection