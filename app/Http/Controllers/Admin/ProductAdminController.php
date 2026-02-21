<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductAdminController extends Controller
{
    public function index()
    {
        // kirim data produk ke view (biar bisa ditampilkan)
        $products = Product::with('category')->latest()->paginate(10);

        return view('admin.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();


        return view('admin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'image'       => ['required', 'image', 'max:2048'],
            'price'       => ['required', 'numeric', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'image'       => 'storage/' . $imagePath, // biar bisa langsung dipakai asset()
            'price'       => $validated['price'],
            'category_id' => $validated['category_id'] ?? null,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product added successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'image'       => ['nullable', 'image', 'max:2048'],
            'price'       => ['required', 'numeric', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $product->name = $validated['name'];
        $product->slug = Str::slug($validated['name']);
        $product->price = $validated['price'];
        $product->category_id = $validated['category_id'] ?? null;

        if ($request->hasFile('image')) {
            $this->deleteProductImage($product);

            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = 'storage/' . $imagePath;
        }

        $product->save();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $this->deleteProductImage($product);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    private function deleteProductImage(Product $product): void
    {
        if (!$product->image) {
            return;
        }

        // DB simpan: "storage/products/xxx.jpg"
        // Storage public butuh: "products/xxx.jpg"
        $relativePath = Str::startsWith($product->image, 'storage/')
            ? Str::after($product->image, 'storage/')
            : $product->image;

        Storage::disk('public')->delete($relativePath);
    }
}
