<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('categories.listCategory',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View
     */
    public function create()
    {
        return view('categories.addCategory');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function store(CategoryRequest $request)
    {
        Category::create([
            'title' => $request->title,
        ]);

        alert()->success('عمیلات موفق','ثبت دسته با موفقیت انجام شد');

        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     */
    public function show(int $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     * @return View
     */
    public function edit(Category $category)
    {
        return view('categories.editCategory', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * @return RedirectResponse
     */
    public function update(CategoryRequest $request, Category $category)
    {
        $category->update([
            'title' => $request->title,
        ]);

        alert()->success('عمیلات موفق','ویرایش دسته با موفقیت انجام شد');

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     * @return RedirectResponse
     */
    public function destroy(Category $category)
    {
        $category->delete();

        alert()->success('عمیلات موفق','حذف دسته با موفقیت انجام شد');

        return redirect()->back();
    }
}
