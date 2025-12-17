<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Clarify;
use Illuminate\Http\Request;

class ClarifyController extends Controller
{
    public function index(){
        $clarifies = Clarify::latest()->get();
        return view('admin.backend.clarifies.index', compact('clarifies'));
    }
}
