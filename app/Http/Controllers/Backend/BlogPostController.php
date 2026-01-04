<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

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

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(746,500)->save(public_path('upload/blog_post/'.$name_gen));
            $save_url = 'upload/blog_post/'.$name_gen;

            BlogPost::create([
                'blog_category_id' => $request->blog_category_id,
                'post_title' => $request->post_title,
                'post_slug' => strtolower(str_replace(' ', '-', $request->post_title)),
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Blog Post Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.blog_posts.index')->with($notification);
    }

    public function edit($id){
        $blog_post = BlogPost::find($id);
        $blog_categories = BlogCategory::latest()->get();
        return view('admin/backend/blog_posts.edit', compact('blog_post', 'blog_categories'));
    }

    public function update(Request $request){
        $blog_post_id = $request->id;
        $blog_post = BlogPost::find($blog_post_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(746,500)->save(public_path('upload/blog_post/'.$name_gen));
            $save_url = 'upload/blog_post/'.$name_gen;

            // Delete image safely
            if ($blog_post->image && file_exists(public_path($blog_post->image))) {
                unlink(public_path($blog_post->image));
            }

            BlogPost::find($blog_post_id)->update([
                'blog_category_id' => $request->blog_category_id,
                'post_title' => $request->post_title,
                'post_slug' => strtolower(str_replace(' ', '-', $request->post_title)),
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Blog Post Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            BlogPost::find($blog_post_id)->update([
               'blog_category_id' => $request->blog_category_id,
                'post_title' => $request->post_title,
                'post_slug' => strtolower(str_replace(' ', '-', $request->post_title)),
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Blog Post Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.blog_posts.index')->with($notification);
    }

    public function destroy($id){
        $item = BlogPost::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.blog_posts.index')->with([
                'message' => 'Blog post not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.blog_posts.index')->with([
            'message' => 'Blog post deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}