<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(){
        $blog_categories = BlogCategory::latest()->withCount('posts')->get();
        return view('home.blog.blog_page', compact('blog_categories'));
    }
}