<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ClarifyListItems;
use Illuminate\Http\Request;

class ClarifyListItemController extends Controller
{
    public function index(){
        $clarify_list_items = ClarifyListItems::latest()->get();
        return view('admin.backend.clarify_list_items.index', compact('clarify_list_items'));
    }

    public function create(){
        return view('admin.backend.clarify_list_items.create');
    }

    public function store(Request $request){

       ClarifyListItems::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Clarify item list Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.clarify_list_items.index')->with($notification);
    }

    public function edit($id){
        $clarify_list_item = ClarifyListItems::find($id);
        return view('admin/backend/clarify_list_items.edit', compact('clarify_list_item'));
    }

    public function update(Request $request){
        $clarify_list_item_id = $request->id;

            ClarifyListItems::find($clarify_list_item_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Clarify list item Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.clarify_list_items.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = ClarifyListItems::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.clarify_list_items.index')->with([
                'message' => 'Clarify list item not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.clarify_list_items.index')->with([
            'message' => 'Clarify list item deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}
