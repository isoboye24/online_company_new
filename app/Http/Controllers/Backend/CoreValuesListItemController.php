<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CoreValueListItem;
use Illuminate\Http\Request;

class CoreValuesListItemController extends Controller
{
    public function index(){
        $core_value_list_items = CoreValueListItem::latest()->get();
        return view('admin.backend.core_value_list_items.index', compact('core_value_list_items'));
    }

    public function create(){
        return view('admin.backend.core_value_list_items.create');
    }

    public function store(Request $request){

       CoreValueListItem::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Core Value List Item Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.core_value_list_items.index')->with($notification);
    }

    public function edit($id){
        $core_value_list_item = CoreValueListItem::find($id);
        return view('admin/backend/core_value_list_items.edit', compact('core_value_list_item'));
    }

    public function update(Request $request){
        $core_value_list_item_id = $request->id;

            CoreValueListItem::find($core_value_list_item_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Core Value List Item Updated Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.core_value_list_items.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = CoreValueListItem::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.core_value_list_items.index')->with([
                'message' => 'Core Value List Item not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.core_value_list_items.index')->with([
            'message' => 'Core Value List Item deleted successfully',
            'alert-type' => 'success'
        ]);
    }

    // public function editCoreValueListItems(Request $request, $id){
    //     $core_value_list_item = CoreValueListItem::findOrFail($id);

    //     if($request->has('title')){
    //         $core_value_list_item->title = $request->title;
    //     }

    //     if($request->has('description')){
    //         $core_value_list_item->description = $request->description;
    //     }

    //     $core_value_list_item->save();
    //     return response()->json(['success' => true]);
    // }
}
