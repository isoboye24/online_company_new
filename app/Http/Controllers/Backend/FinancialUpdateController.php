<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FinancialUpdate;
use Illuminate\Http\Request;

class FinancialUpdateController extends Controller
{
    public function index(){
        $financial_updates = FinancialUpdate::latest()->get();
        return view('admin.backend.financial_updates.index', compact('financial_updates'));
    }

    public function create(){
        return view('admin.backend.financial_updates.create');
    }
}