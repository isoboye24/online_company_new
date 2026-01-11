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

    public function store(Request $request){

       ContactInfo::create([
                'title' => $request->title,
                'info' => $request->info,
                'icon' => $request->icon,
                'link' => $request->link,
            ]);

            $notification = array(
                'message' => 'Contact Info Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.contact_infos.index')->with($notification);
    }

    public function edit($id){
        $contact_info = ContactInfo::find($id);
        return view('admin/backend/contact_infos.edit', compact('contact_info'));
    }

    public function update(Request $request){
        $contact_info_id = $request->id;

            ContactInfo::find($contact_info_id)->update([
                'title' => $request->title,
                'info' => $request->info,
                'icon' => $request->icon,
                'link' => $request->link,
            ]);

            $notification = array(
                'message' => 'Contact Info Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.contact_infos.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = ContactInfo::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.contact_infos.index')->with([
                'message' => 'Contact Info not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.contact_infos.index')->with([
            'message' => 'Contact Info deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}
