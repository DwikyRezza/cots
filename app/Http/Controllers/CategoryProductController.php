<?php


namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    /**
     * Display a listing of the resource (products dalam kategori tertentu).
     */
    public function index(Category $category)
    {
        $products = $category->products()->paginate(10);

        return view('categories.products.index', compact('category', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Category $category)
    {
        return view('categories.products.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama produk harus diisi.',
            'name.unique' => 'Nama produk sudah ada.',
            'price.required' => 'Harga harus diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok harus diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
        ]);

        // Otomatis set category_id dari URL parameter
        $validated['category_id'] = $category->id;

        Product::create($validated);

        return redirect()->route('categories.products.index', $category)
            ->with('success', 'Produk berhasil ditambahkan ke kategori ' . $category->category_name . '!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category, Product $product)
    {
        // Pastikan produk ini milik kategori yang benar
        if ($product->category_id !== $category->id) {
            abort(404);
        }

        return view('categories.products.show', compact('category', 'product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category, Product $product)
    {
        // Pastikan produk ini milik kategori yang benar
        if ($product->category_id !== $category->id) {
            abort(404);
        }

        return view('categories.products.edit', compact('category', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category, Product $product)
    {
        // Pastikan produk ini milik kategori yang benar
        if ($product->category_id !== $category->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama produk harus diisi.',
            'name.unique' => 'Nama produk sudah ada.',
            'price.required' => 'Harga harus diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok harus diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
        ]);

        $product->update($validated);

        return redirect()->route('categories.products.index', $category)
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category, Product $product)
    {
        // Pastikan produk ini milik kategori yang benar
        if ($product->category_id !== $category->id) {
            abort(404);
        }

        $product->delete();

        return redirect()->route('categories.products.index', $category)
            ->with('success', 'Produk berhasil dihapus!');
    }
}

