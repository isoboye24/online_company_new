<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MoneyManagement;
use Illuminate\Http\Request;

class MoneyManagementController extends Controller
{
     public function index(){
        $money_managements = MoneyManagement::latest()->get();
        return view('admin.backend.money_managements.index', compact('money_managements'));
    }

    public function create(){
        return view('admin.backend.money_managements.create');
    }
}