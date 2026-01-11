<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use Illuminate\Http\Request;

class ContactInfoController extends Controller
{
    public function index(){
        $contact_infos = ContactInfo::latest()->get();
        return view('admin.backend.contact_infos.index', compact('contact_infos'));
    }

    public function create(){
        return view('admin.backend.contact_infos.create');
    }
}
