<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory as ModelsBlogCategory;
use Illuminate\Http\Request;

class BlogCategory extends Controller
{
    public function index(){
        $blog_categories = ModelsBlogCategory::latest()->get();
        return view('admin.backend.blog_categories.index', compact('blog_categories'));
    }
}