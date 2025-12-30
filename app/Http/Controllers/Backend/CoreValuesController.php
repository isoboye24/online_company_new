<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use Illuminate\Http\Request;

class CoreValuesController extends Controller
{
    public function index(){
        $core_values = CoreValue::latest()->get();
        return view('admin.backend.core_values.index', compact('core_values'));
    }

    public function create(){
        return view('admin.backend.core_values.create');
    }

    public function store(Request $request){

       CoreValue::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Core Value Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.core_values.index')->with($notification);
    }

    public function edit($id){
        $core_value = CoreValue::find($id);
        return view('admin/backend/core_values.edit', compact('core_value'));
    }

    public function update(Request $request){
        $core_value_id = $request->id;

            CoreValue::find($core_value_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Core Value Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.core_values.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = CoreValue::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.core_values.index')->with([
                'message' => 'Core Value not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.core_values.index')->with([
            'message' => 'Core Value deleted successfully',
            'alert-type' => 'success'
        ]);
    }

    public function editCoreValues(Request $request, $id){
        $core_value = CoreValue::findOrFail($id);

        if($request->has('title')){
            $core_value->title = $request->title;
        }

        if($request->has('description')){
            $core_value->description = $request->description;
        }

        $core_value->save();
        return response()->json(['success' => true]);
    }
}
