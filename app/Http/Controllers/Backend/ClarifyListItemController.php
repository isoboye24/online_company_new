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
}