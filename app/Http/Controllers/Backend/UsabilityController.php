<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Usability;
use Illuminate\Http\Request;

class UsabilityController extends Controller
{
    public function index(){
        $usabilities = Usability::latest()->get();
        return view('admin.backend.usabilities.index', compact('usabilities'));
    }

    public function create(){
        return view('admin.backend.usabilities.create');
    }
}