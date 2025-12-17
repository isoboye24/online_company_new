<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index(){
        $features = Feature::latest()->get();
        return view('admin.backend.features.index', compact('features'));
    }

    public function create(){
        return view('admin.backend.features.create');
    }

     public function store(Request $request){

       Feature::create([
                'title' => $request->title,
                'icon' => $request->icon,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Feature Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.features.index')->with($notification);
    }

    public function edit($id){
        $feature = Feature::find($id);
        return view('admin/backend/features.edit', compact('feature'));
    }

    public function update(Request $request){
        $feature_id = $request->id;

            Feature::find($feature_id)->update([
                'title' => $request->title,
                'icon' => $request->icon,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Feature Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.features.index')->with($notification);
    }

     public function destroy($id)
    {
        $item = Feature::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.features.index')->with([
                'message' => 'Feature not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.features.index')->with([
            'message' => 'Feature deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}
