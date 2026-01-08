<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index(){
        $contacts = Contact::latest()->get();
        return view('admin.backend.contact_us.index', compact('contacts'));
    }
}