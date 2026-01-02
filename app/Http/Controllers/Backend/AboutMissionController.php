<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutMission;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AboutMissionController extends Controller
{
    public function index(){
        $about_missions = AboutMission::latest()->get();
        return view('admin.backend.about_missions.index', compact('about_missions'));
    }

    public function create(){
        return view('admin.backend.about_missions.create');
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(526,550)->save(public_path('upload/about_mission/'.$name_gen));
            $save_url = 'upload/about_mission/'.$name_gen;

            AboutMission::create([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Mission Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.about_missions.index')->with($notification);
    }

    public function edit($id){
        $about_mission = AboutMission::find($id);
        return view('admin/backend/about_missions.edit', compact('about_mission'));
    }

    public function update(Request $request){
        $about_mission_id = $request->id;
        $about_mission = AboutMission::find($about_mission_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(526,550)->save(public_path('upload/about_mission/'.$name_gen));
            $save_url = 'upload/about_mission/'.$name_gen;

            // Delete image safely
            if ($about_mission->image && file_exists(public_path($about_mission->image))) {
                unlink(public_path($about_mission->image));
            }

            AboutMission::find($about_mission_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Mission Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            AboutMission::find($about_mission_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Mission Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.about_missions.index')->with($notification);
    }

    public function destroy($id){
        $item = AboutMission::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.about_missions.index')->with([
                'message' => 'Mission not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.about_missions.index')->with([
            'message' => 'Mission deleted successfully',
            'alert-type' => 'success'
        ]);
    }

    public function editAboutMissionOnFrontend(Request $request, $id){
        $about_mission = AboutMission::findOrFail($id);

        if($request->has('title')){
            $about_mission->title = $request->title;
        }

        if($request->has('description')){
            $about_mission->description = $request->description;
        }

        $about_mission->save();
        return response()->json(['success' => true]);
    }

    public function editMissionImage(Request $request, $id){
        $about_mission = AboutMission::findOrFail($id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(526,550)->save(public_path('upload/about_mission/'.$name_gen));
            $save_url = 'upload/about_mission/'.$name_gen;

            if (file_exists(public_path($about_mission->image))) {
                @unlink(public_path($about_mission->image));
            }

            $about_mission->update([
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