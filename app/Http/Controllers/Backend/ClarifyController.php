<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Clarify;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ClarifyController extends Controller
{
    public function index(){
        $clarifies = Clarify::latest()->get();
        return view('admin.backend.clarifies.index', compact('clarifies'));
    }

    public function create(){
        return view('admin.backend.clarifies.create');
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,618)->save(public_path('upload/clarify/'.$name_gen));
            $save_url = 'upload/clarify/'.$name_gen;

            Clarify::create([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Clarify Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.clarifies.index')->with($notification);
    }
}
