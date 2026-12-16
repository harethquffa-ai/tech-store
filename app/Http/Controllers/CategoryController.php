<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // عرض جميع التصنيفات
    public function index()
    {
        $categories = Category::withCount('products')->latest()->get();

        return view('categories.index', compact('categories'));
    }

    // صفحة إضافة تصنيف
    public function create()
    {
        return view('categories.create');
    }

    // حفظ تصنيف جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'تمت إضافة التصنيف بنجاح');
    }

    // عرض تفاصيل التصنيف
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    // صفحة تعديل التصنيف
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // تحديث التصنيف
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'تم تعديل التصنيف بنجاح');
    }

    // حذف التصنيف
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'تم حذف التصنيف بنجاح');
    }
}