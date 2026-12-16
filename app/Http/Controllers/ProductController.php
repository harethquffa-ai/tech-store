<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // الصفحة الرئيسية مع البحث
    public function home(Request $request)
    {
        $query = Product::with('categoryRelation');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhereHas('categoryRelation', function ($categoryQuery) use ($search) {
                      $categoryQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $products = $query->latest()->get();

        return view('welcome', compact('products'));
    }

    // عرض المنتجات
    public function index()
    {
        $products = Product::with('categoryRelation')->latest()->get();

        return view('products.index', compact('products'));
    }

    // صفحة إضافة منتج
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    // حفظ منتج
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'تمت إضافة المنتج بنجاح');
    }

    // تفاصيل المنتج
    public function show(Product $product)
    {
        $product->load('categoryRelation');

        return view('products.show', compact('product'));
    }

    // صفحة تعديل المنتج
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    // تحديث المنتج
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'تم تعديل المنتج بنجاح');
    }

    // حذف المنتج
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'تم حذف المنتج بنجاح');
    }
}