@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 1.5rem;">Tambah Produk ke Kategori: {{ $category->category_name }}</h1>

        <p style="color: #666666; margin-bottom: 1.5rem;">
            Produk ini akan otomatis ditambahkan ke kategori <strong>{{ $category->category_name }}</strong>.
        </p>

        <form action="{{ route('categories.products.store', $category) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price" class="form-label">Harga (Rp)</label>
                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
                    value="{{ old('price') }}" min="0" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror"
                    value="{{ old('stock') }}" min="0" required>
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('categories.show', $category) }}" class="btn"
                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Batal</a>
            </div>
        </form>
    </div>
@endsection