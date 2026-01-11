<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use App\Models\ContactPageTexts;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index(){
        $contactTexts = ContactPageTexts::latest()->first();
        $contactInfos = ContactInfo::oldest()->get();
        return view('home.contact.contact_us_page', compact('contactTexts', 'contactInfos'));
    }
}
