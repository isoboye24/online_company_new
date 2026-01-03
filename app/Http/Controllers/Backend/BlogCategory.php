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

    public function store(Request $request){

       ModelsBlogCategory::create([
                'category_name' => $request->category_name,
                'category_slug' => strtolower(str_replace(' ', '-', $request->category_name))
            ]);

            $notification = array(
                'message' => 'Blog Category Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }

    public function edit($id){
        $blog_category = ModelsBlogCategory::find($id);
        return response()->json( $blog_category);
    }

    public function update(Request $request, $id)
    {
        ModelsBlogCategory::findOrFail($id)->update([
            'category_name' => $request->category_name,
            'category_slug' => strtolower(str_replace(' ', '-', $request->category_name)),
        ]);

        $notification = array(
                'message' => 'Blog Category Updated Successfully',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }

}