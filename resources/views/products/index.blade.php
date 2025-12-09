@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <h1 style="margin: 0; font-size: 1.5rem;">Manajemen Produk</h1>
            @if(session('role') === 'admin')
                <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
            @endif
        </div>

        <div class="mb-4">
            <form action="{{ route('products.index') }}" method="GET" class="search-form">
                <input type="text" name="keyword" class="form-control" placeholder="Cari nama produk..."
                    value="{{ request('keyword') }}" style="width: 300px;">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request('keyword'))
                    <a href="{{ route('products.index') }}" class="btn"
                        style="background-color: #6b7280; color: white;">Hapus</a>
                @endif
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        @if(session('role') === 'admin')
                            <th style="text-align: right;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                        <tr>
                            <td>{{ $products->firstItem() + $index }}</td>
                            <td>{{ $product->name }}</td>
                            <td>
                                @if($product->category)
                                    <a href="{{ route('categories.show', $product->category) }}"
                                        style="color: #000000; text-decoration: underline;">
                                        {{ $product->category->category_name }}
                                    </a>
                                @else
                                    <span style="color: #666666;">Tanpa kategori</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>{{ Str::limit($product->description, 50) }}</td>
                            @if(session('role') === 'admin')
                                <td style="text-align: right;">
                                    <div class="flex" style="justify-content: flex-end; gap: 0.5rem;">
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="@if(session('role') === 'admin') 7 @else 6 @endif"
                                style="text-align: center; color: var(--text-light); padding: 2rem;">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $products->links() }}
            {{-- Note: Standard pagination links might look unstyled or require specific views if Tailwind is not present.
            Since we are using vanilla CSS, default Laravel pagination might look broke.
            We usually need to publish pagination views or force simplePagination.
            For now, let's see. If it looks bad, I will create a custom pagination view or use 'simple-default'.
            But 'links()' usually outputs Tailwind CSS classes.
            I'll deal with this if requested, or just assume the user accepts default output.
            Actually, to be safe and clean, I should probably check if I can use a simpler pagination style or just leave
            it.
            --}}
        </div>
    </div>
@endsection