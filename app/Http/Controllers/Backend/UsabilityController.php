<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Usability;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UsabilityController extends Controller
{
    public function index(){
        $usabilities = Usability::latest()->get();
        return view('admin.backend.usabilities.index', compact('usabilities'));
    }

    public function create(){
        return view('admin.backend.usabilities.create');
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(560,400)->save(public_path('upload/usability/'.$name_gen));
            $save_url = 'upload/usability/'.$name_gen;

            Usability::create([
                'title' => $request->title,
                'description' => $request->description,
                'video_link' => $request->video_link,
                'contact_link' => $request->contact_link,
                'contact_text' => $request->contact_text,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Usability Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.usabilities.index')->with($notification);
    }

    public function edit($id){
        $usability = Usability::find($id);
        return view('admin/backend/usabilities.edit', compact('usability'));
    }

    public function update(Request $request){
        $usability_id = $request->id;
        $usability = Usability::find($usability_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(560,400)->save(public_path('upload/usability/'.$name_gen));
            $save_url = 'upload/usability/'.$name_gen;

            // Delete image safely
            if ($usability->image && file_exists(public_path($usability->image))) {
                unlink(public_path($usability->image));
            }

            Usability::find($usability_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'video_link' => $request->video_link,
                'contact_text' => $request->contact_text,
                'contact_link' => $request->contact_link,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Usability Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            Usability::find($usability_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'video_link' => $request->video_link,
                'contact_text' => $request->contact_text,
                'contact_link' => $request->contact_link,
            ]);

            $notification = array(
                'message' => 'Usability Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.usabilities.index')->with($notification);
    }

    public function destroy($id){
        $item = Usability::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.usabilities.index')->with([
                'message' => 'Slider not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.usabilities.index')->with([
            'message' => 'Usability deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}
