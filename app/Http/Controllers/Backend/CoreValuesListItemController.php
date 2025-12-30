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
}
