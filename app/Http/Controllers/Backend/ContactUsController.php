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

    public function store(Request $request){

       Contact::create([
                'name' => $request->name,
                'slug' => strtolower(str_replace(' ', '-', $request->name)),
                'email' => $request->email,
                'message' => $request->message,
            ]);

            $notification = array(
                'message' => 'Your Message was Sent Successfully',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }


}
