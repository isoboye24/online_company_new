<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FinancialUpdateListItem;
use Illuminate\Http\Request;

class FinancialUpdateListItemController extends Controller
{
    public function index(){
        $financial_update_list_items = FinancialUpdateListItem::latest()->get();
        return view('admin.backend.financial_update_list_items.index', compact('financial_update_list_items'));
    }

    public function create(){
        return view('admin.backend.financial_update_list_items.create');
    }


    public function store(Request $request){

       FinancialUpdateListItem::create([
                'title' => $request->title,
                'icon' => $request->icon,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Financial Update List Item Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.financial_update_list_items.index')->with($notification);
    }

    public function edit($id){
        $financial_update_list_item = FinancialUpdateListItem::find($id);
        return view('admin/backend/financial_update_list_items.edit', compact('financial_update_list_item'));
    }

    public function update(Request $request){
        $financial_update_list_item_id = $request->id;

            FinancialUpdateListItem::find($financial_update_list_item_id)->update([
                'title' => $request->title,
                'icon' => $request->icon,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Financial Update List Item Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.financial_update_list_items.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = FinancialUpdateListItem::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.financial_update_list_items.index')->with([
                'message' => 'Financial Update List Item not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.financial_update_list_items.index')->with([
            'message' => 'Financial Update List Item deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}