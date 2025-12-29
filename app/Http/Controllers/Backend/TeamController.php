<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TeamController extends Controller
{
    public function index(){
        $teams = Team::latest()->get();
        return view('admin.backend.teams.index', compact('teams'));
    }

    public function create(){
        return view('admin.backend.teams.create');
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,400)->save(public_path('upload/team/'.$name_gen));
            $save_url = 'upload/team/'.$name_gen;

            Team::create([
                'name' => $request->name,
                'position' => $request->position,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Team Member Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.teams.index')->with($notification);
    }

    public function edit($id){
        $team = Team::find($id);
        return view('admin/backend/teams.edit', compact('team'));
    }

    public function update(Request $request){
        $team_id = $request->id;
        $team = Team::find($team_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,400)->save(public_path('upload/team/'.$name_gen));
            $save_url = 'upload/team/'.$name_gen;

            // Delete image safely
            if ($team->image && file_exists(public_path($team->image))) {
                unlink(public_path($team->image));
            }

            Team::find($team_id)->update([
                'name' => $request->name,
                'position' => $request->position,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Team Member Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            Team::find($team_id)->update([
                'name' => $request->name,
                'position' => $request->position,
            ]);

            $notification = array(
                'message' => 'Team Member Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.teams.index')->with($notification);
    }

    public function destroy($id){
        $item = Team::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.teams.index')->with([
                'message' => 'Team not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.teams.index')->with([
            'message' => 'Team member deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}
