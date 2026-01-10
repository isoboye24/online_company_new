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

    public function store(Request $request){

       ContactPageTexts::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Contact Page Texts Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.contact_page_texts.index')->with($notification);
    }

    public function edit($id){
        $contact_page_text = ContactPageTexts::find($id);
        return view('admin/backend/contact_page_texts.edit', compact('contact_page_text'));
    }

    public function update(Request $request){
        $contact_page_text_id = $request->id;

            ContactPageTexts::find($contact_page_text_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Contact Page Texts Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.contact_page_texts.index')->with($notification);
    }
}
