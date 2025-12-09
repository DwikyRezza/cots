@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 style="margin: 0; font-size: 1.5rem;">{{ $category->category_name }}</h1>
                <p style="color: #666666; margin-top: 0.25rem;">Detail Kategori</p>
            </div>
            <div class="flex gap-2">
                @if(session('user') && session('user')['role'] === 'admin')
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">Edit Kategori</a>
                    <a href="{{ route('categories.products.create', $category) }}" class="btn btn-primary">Tambah Produk</a>
                @endif
                <a href="{{ route('categories.index') }}" class="btn"
                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Kembali</a>
            </div>
        </div>

        <div
            style="margin-bottom: 2rem; padding: 1rem; background-color: #f5f5f5; border-radius: 0.375rem; border: 1px solid #cccccc;">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div>
                    <strong>ID:</strong> {{ $category->id }}
                </div>
                <div>
                    <strong>Nama Kategori:</strong> {{ $category->category_name }}
                </div>
                <div>
                    <strong>Jumlah Produk:</strong> {{ $category->products->count() }} produk
                </div>
                <div>
                    <strong>Dibuat:</strong> {{ $category->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>

        <h2 style="margin-bottom: 1rem;">Produk dalam Kategori Ini</h2>

        @if($category->products->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>
                                <a href="{{ route('categories.products.show', [$category, $product]) }}"
                                    style="color: #000000; text-decoration: underline;">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('categories.products.show', [$category, $product]) }}" class="btn btn-sm"
                                        style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Lihat</a>
                                    @if(session('user') && session('user')['role'] === 'admin')
                                        <a href="{{ route('categories.products.edit', [$category, $product]) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('categories.products.destroy', [$category, $product]) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 2rem; background-color: #f5f5f5; border-radius: 0.375rem; color: #666666;">
                <p>Belum ada produk dalam kategori ini.</p>
                @if(session('user') && session('user')['role'] === 'admin')
                    <a href="{{ route('categories.products.create', $category) }}" class="btn btn-primary"
                        style="margin-top: 1rem;">Tambah Produk Pertama</a>
                @endif
            </div>
        @endif
    </div>
@endsection