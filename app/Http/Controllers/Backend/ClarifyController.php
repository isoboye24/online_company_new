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

    public function edit($id){
        $clarify = Clarify::find($id);
        return view('admin/backend/clarifies.edit', compact('clarify'));
    }

    public function update(Request $request){
        $clarify_id = $request->id;
        $clarify = Clarify::find($clarify_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,618)->save(public_path('upload/clarify/'.$name_gen));
            $save_url = 'upload/clarify/'.$name_gen;

            // Delete image safely
            if ($clarify->image && file_exists(public_path($clarify->image))) {
                unlink(public_path($clarify->image));
            }

            Clarify::find($clarify_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Clarify Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            Clarify::find($clarify_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Clarify Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.clarifies.index')->with($notification);
    }

    public function destroy($id){
        $item = Clarify::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.clarifies.index')->with([
                'message' => 'Clarify not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.clarifies.index')->with([
            'message' => 'Clarify deleted successfully',
            'alert-type' => 'success'
        ]);
    }

    public function editClarifyOnFrontend(Request $request, $id){
        $clarify = Clarify::findOrFail($id);

        if($request->has('title')){
            $clarify->title = $request->title;
        }

        if($request->has('description')){
            $clarify->description = $request->description;
        }

        $clarify->save();
        return response()->json(['success' => true]);
    }

    public function editClarifyImageOnFrontend(Request $request, $id){
        $clarify = Clarify::findOrFail($id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,618)->save(public_path('upload/clarify/'.$name_gen));
            $save_url = 'upload/clarify/'.$name_gen;

            if (file_exists(public_path($clarify->image))) {
                @unlink(public_path($clarify->image));
            }

            $clarify->update([
                'image' => $save_url,
            ]);

            return response()->json([
                'success' =>  true,
                'image_url' => asset($save_url),
                'message' => 'Image Updated Successfully'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Image Upload Failed'],400);

    }
}