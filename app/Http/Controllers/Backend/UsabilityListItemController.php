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
}
