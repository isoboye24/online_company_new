<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FinancialUpdate;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class FinancialUpdateController extends Controller
{
    public function index(){
        $financial_updates = FinancialUpdate::latest()->get();
        return view('admin.backend.financial_updates.index', compact('financial_updates'));
    }

    public function create(){
        return view('admin.backend.financial_updates.create');
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,618)->save(public_path('upload/financial_update/'.$name_gen));
            $save_url = 'upload/financial_update/'.$name_gen;

            FinancialUpdate::create([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Financial update Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.financial_updates.index')->with($notification);
    }

    public function edit($id){
        $financial_update = FinancialUpdate::find($id);
        return view('admin/backend/financial_updates.edit', compact('financial_update'));
    }

    public function update(Request $request){
        $financial_update_id = $request->id;
        $financial_update = FinancialUpdate::find($financial_update_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,618)->save(public_path('upload/financial_update/'.$name_gen));
            $save_url = 'upload/financial_update/'.$name_gen;

            // Delete image safely
            if ($financial_update->image && file_exists(public_path($financial_update->image))) {
                unlink(public_path($financial_update->image));
            }

            FinancialUpdate::find($financial_update_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Financial Update Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            FinancialUpdate::find($financial_update_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Financial Update Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.financial_updates.index')->with($notification);
    }

    public function destroy($id){
        $item = FinancialUpdate::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.financial_updates.index')->with([
                'message' => 'Financial Update not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.financial_updates.index')->with([
            'message' => 'Financial Update deleted successfully',
            'alert-type' => 'success'
        ]);
    }


}