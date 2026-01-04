<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index(){
        $blog_posts = BlogPost::latest()->get();

        return view('admin.backend.blog_posts.index', compact('blog_posts'));
    }

    public function create() {
        $blog_categories = BlogCategory::latest()->get();
        return view('admin.backend.blog_posts.create', compact('blog_categories'));
    }
}
