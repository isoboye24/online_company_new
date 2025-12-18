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
}
