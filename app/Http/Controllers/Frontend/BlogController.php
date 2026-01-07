<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(){
        $blog_categories = BlogCategory::latest()->withCount('posts')->get();
        $blogPosts = BlogPost::latest()->limit(5)->get();
        $recentPosts = BlogPost::latest()->limit(3)->get();
        return view('home.blog.blog_page', compact('blog_categories', 'blogPosts', 'recentPosts'));
    }

    public function show($slug)
    {
        $postDetails = BlogPost::where('post_slug', $slug)->firstOrFail();

        $recentPosts = BlogPost::latest()->limit(3)->get();
        $blog_categories = BlogCategory::latest()->withCount('posts')->get();

        return view('home.blog.single_blog_page', compact(
            'postDetails',
            'recentPosts',
            'blog_categories'
        ));
    }

    public function blogs_by_category($slug)
    {
        $category = BlogCategory::where('category_slug', $slug)->firstOrFail();
        $blogs_by_category = BlogPost::where('blog_category_id', $category->id)->get();

        $recentPosts = BlogPost::latest()->limit(3)->get();
        $blog_categories = BlogCategory::latest()->withCount('posts')->get();

        return view('home.blog.blogs_by_category', compact(
            'category',
            'recentPosts',
            'blog_categories',
            'blogs_by_category'
        ));
    }

}
