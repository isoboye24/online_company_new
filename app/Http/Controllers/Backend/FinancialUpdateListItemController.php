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
}