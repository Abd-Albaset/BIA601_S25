<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function adminIndex(Request $request)
    {
        $categoryQuery = Category::query();

        $currentLocale = app()->getLocale();
        $searchColumn = ($currentLocale === 'ar') ? 'name_ar' : 'name';

        // 🔍 البحث
        if ($request->has('search') && $request->get('search')) {
            $categoryQuery->where($searchColumn, 'LIKE', '%' . $request->get('search') . '%');
        }

        // 📄 pagination
        $categories = $categoryQuery->paginate(15)->withQueryString();

        // AJAX → رجّع الجدول فقط
        if ($request->ajax()) {
            return view('admin.categories.partials.categories_table', compact('categories'))->render();
        }

        // عرض الصفحة كاملة
        return view('admin.categories', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();

        $category = Category::create([

           'name' => $data['name'],
           'name_ar' => $data['name_ar'],
        ]);

        return redirect()->route('admin.categories', ['locale' => app()->getLocale()])
            ->with('success', 'Category created successfully.');    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale ,Category $category)
    {
        return view('admin.categories.edit',[
            'category' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, $locale, Category $category)
    {
        $data = $request->validated();

        $category->update([
            'name' => $data['name'],
            'name_ar' => $data['name_ar'],
        ]);

        return redirect()->route('admin.categories', ['locale' => app()->getLocale()])
            ->with('success', 'Category edited successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories', ['locale' => app()->getLocale()])
            ->with('success', 'Category deleted successfully.');
    }
}
