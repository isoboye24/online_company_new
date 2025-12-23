<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;

class FAQController extends Controller
{
     public function index(){
        $faqs = FAQ::latest()->get();
        return view('admin.backend.faqs.index', compact('faqs'));
    }

    public function create(){
        return view('admin.backend.faqs.create');
    }
}
