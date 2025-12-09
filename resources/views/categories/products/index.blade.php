@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 style="margin: 0; font-size: 1.5rem;">Produk dalam Kategori: {{ $category->category_name }}</h1>
                <p style="color: #666666; margin-top: 0.25rem;">
                    <a href="{{ route('categories.index') }}" style="color: #000000;">Kategori</a>
                    / {{ $category->category_name }}
                </p>
            </div>
            <div class="flex gap-2">
                @if(session('user') && session('user')['role'] === 'admin')
                    <a href="{{ route('categories.products.create', $category) }}" class="btn btn-primary">Tambah Produk</a>
                @endif
                <a href="{{ route('categories.show', $category) }}" class="btn"
                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Kembali</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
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
                        <td>{{ Str::limit($product->description ?? '-', 50) }}</td>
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
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #666666;">Tidak ada produk dalam kategori ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top: 1.5rem;">
            {{ $products->links() }}
        </div>
    </div>
@endsection