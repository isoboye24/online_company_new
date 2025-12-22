<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\UsabilityListItem;
use Illuminate\Http\Request;

class UsabilityListItemController extends Controller
{
    public function index(){
        $usability_list_items = UsabilityListItem::latest()->get();
        return view('admin.backend.usability_list_items.index', compact('usability_list_items'));
    }

    public function create(){
        return view('admin.backend.usability_list_items.create');
    }

    public function store(Request $request){

       UsabilityListItem::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Usability item list Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.usability_list_items.index')->with($notification);
    }

    public function edit($id){
        $usability_list_item = UsabilityListItem::find($id);
        return view('admin/backend/usability_list_items.edit', compact('usability_list_item'));
    }

    public function update(Request $request){
        $usability_list_item_id = $request->id;

            UsabilityListItem::find($usability_list_item_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Usability list item Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.usability_list_items.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = UsabilityListItem::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.usability_list_items.index')->with([
                'message' => 'Usability list item not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.usability_list_items.index')->with([
            'message' => 'Usability list item deleted successfully',
            'alert-type' => 'success'
        ]);
    }

    public function updateUsabilityConnectListItem(Request $request, $id){
        $usability_list_item = UsabilityListItem::findOrFail($id);

        if($request->has('title')){
            $usability_list_item->title = $request->title;
        }

        if($request->has('description')){
            $usability_list_item->description = $request->description;
        }

        $usability_list_item->save();
        return response()->json(['success' => true]);
    }
}