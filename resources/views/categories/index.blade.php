@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <h1 style="margin: 0; font-size: 1.5rem;">Daftar Kategori</h1>
            @if(session('user') && session('user')['role'] === 'admin')
                <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
            @endif
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('categories.index') }}" class="search-form mb-4">
            <input type="text" name="search" class="form-control" placeholder="Cari kategori..."
                value="{{ request('search') }}" style="flex: 1;">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('categories.index') }}" class="btn"
                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Reset</a>
            @endif
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            <a href="{{ route('categories.show', $category) }}"
                                style="color: #000000; text-decoration: underline;">
                                {{ $category->category_name }}
                            </a>
                        </td>
                        <td>{{ $category->products()->count() }} produk</td>
                        <td>{{ $category->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm"
                                    style="background-color: #ffffff; color: #000000; border: 1px solid #cccccc;">Lihat</a>
                                @if(session('user') && session('user')['role'] === 'admin')
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #666666;">Tidak ada kategori ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top: 1.5rem;">
            {{ $categories->links() }}
        </div>
    </div>
@endsection