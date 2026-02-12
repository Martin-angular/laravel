<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;


class CategoryController extends Controller
{

    public function index()
    {

        $categories = Category::latest()->paginate(10);

        return view('category.index', compact('categories'));
    }



    public function show(Category $category)
    {
        $products = $category->products()->latest()->paginate(10);

        return view('category.show', compact('category', 'products'));
    }
}
