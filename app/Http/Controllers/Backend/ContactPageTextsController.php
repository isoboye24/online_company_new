<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactPageTexts;
use Illuminate\Http\Request;

class ContactPageTextsController extends Controller
{
    public function index(){
        $contact_page_texts = ContactPageTexts::latest()->get();
        return view('admin.backend.contact_page_texts.index', compact('contact_page_texts'));
    }

    public function create(){
        return view('admin.backend.contact_page_texts.create');
    }
}
