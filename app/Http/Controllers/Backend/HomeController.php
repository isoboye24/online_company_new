<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;

class HomeController extends Controller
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
}
