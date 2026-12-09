<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create(): View|RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        $validated = $request->validate([
            'image'       => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
            'title'       => 'required|string|min:3|max:255',
            'description' => 'required|string|min:5',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $image = $request->file('image');
        $image->storeAs('products', $image->hashName(), 'public');

        Product::create([
            'image'       => $image->hashName(),
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'stock'       => $validated['stock'],
        ]);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil disimpan.');
    }

    public function show(string $id): View|RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit(string $id): View|RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        $validated = $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'title'       => 'required|string|min:3|max:255',
            'description' => 'required|string|min:5',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $data = [
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'stock'       => $validated['stock'],
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->storeAs('products', $image->hashName(), 'public');
            if ($product->image) {
                Storage::disk('public')->delete('products/' . $product->image);
            }
            $data['image'] = $image->hashName();
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        if (! Schema::hasTable('products')) {
            return redirect()->route('admin.produk.index');
        }

        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete('products/' . $product->image);
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Data produk berhasil dihapus.');
    }
}