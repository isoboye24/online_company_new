<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use Illuminate\Http\Request;

class CoreValuesController extends Controller
{
    public function index(){
        $core_values = CoreValue::latest()->get();
        return view('admin.backend.core_values.index', compact('core_values'));
    }

    public function create(){
        return view('admin.backend.core_values.create');
    }
}
