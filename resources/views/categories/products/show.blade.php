@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 style="margin: 0; font-size: 1.5rem;">{{ $product->name }}</h1>
                <p style="color: #666666; margin-top: 0.25rem;">
                    Kategori:
                    <a href="{{ route('categories.show', $category) }}" style="color: #000000; text-decoration: underline;">
                        {{ $category->category_name }}
                    </a>
                </p>
            </div>
            <div class="flex gap-2">
                @if(session('user') && session('user')['role'] === 'admin')
                    <a href="{{ route('categories.products.edit', [$category, $product]) }}" class="btn btn-primary">Edit</a>
                @endif
                <a href="{{ route('categories.products.index', $category) }}" class="btn"
                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Kembali</a>
            </div>
        </div>

        <div style="padding: 1.5rem; background-color: #f5f5f5; border-radius: 0.375rem; border: 1px solid #cccccc;">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div>
                    <strong style="display: block; margin-bottom: 0.5rem;">ID Produk</strong>
                    <span>{{ $product->id }}</span>
                </div>
                <div>
                    <strong style="display: block; margin-bottom: 0.5rem;">Nama Produk</strong>
                    <span>{{ $product->name }}</span>
                </div>
                <div>
                    <strong style="display: block; margin-bottom: 0.5rem;">Harga</strong>
                    <span>Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
                <div>
                    <strong style="display: block; margin-bottom: 0.5rem;">Stok</strong>
                    <span>{{ $product->stock }} unit</span>
                </div>
                <div style="grid-column: span 2;">
                    <strong style="display: block; margin-bottom: 0.5rem;">Deskripsi</strong>
                    <span>{{ $product->description ?? 'Tidak ada deskripsi' }}</span>
                </div>
                <div>
                    <strong style="display: block; margin-bottom: 0.5rem;">Kategori</strong>
                    <span>
                        <a href="{{ route('categories.show', $category) }}"
                            style="color: #000000; text-decoration: underline;">
                            {{ $category->category_name }}
                        </a>
                    </span>
                </div>
                <div>
                    <strong style="display: block; margin-bottom: 0.5rem;">Dibuat</strong>
                    <span>{{ $product->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        @if(session('user') && session('user')['role'] === 'admin')
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #cccccc;">
                <form action="{{ route('categories.products.destroy', [$category, $product]) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                        Hapus Produk
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection