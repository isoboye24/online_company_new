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

    public function store(Request $request){

       FAQ::create([
                'question' => $request->question,
                'answer' => $request->answer,
            ]);

            $notification = array(
                'message' => 'FAQ Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->route('admin.backend.faqs.index')->with($notification);
    }

    public function edit($id){
        $faq = FAQ::find($id);
        return view('admin/backend/faqs.edit', compact('faq'));
    }

    public function update(Request $request){
        $faq_id = $request->id;

            FAQ::find($faq_id)->update([
                'question' => $request->question,
                'answer' => $request->answer,
            ]);

            $notification = array(
                'message' => 'FAQ Updated Successfully',
                'alert-type' => 'success'
            );


        return redirect()->route('admin.backend.faqs.index')->with($notification);
    }

    public function destroy($id)
    {
        $item = FAQ::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.faqs.index')->with([
                'message' => 'FAQ not found',
                'alert-type' => 'error'
            ]);
        }

        $item->delete();

        return redirect()->route('admin.backend.faqs.index')->with([
            'message' => 'FAQ deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}