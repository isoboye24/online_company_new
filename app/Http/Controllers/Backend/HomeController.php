<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $features = Feature::latest()->get();
        return view('admin.backend.features.index', compact('features'));
    }

    public function create(){
        return view('admin.backend.features.create');
    }

}
