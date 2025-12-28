<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MoneyManagement;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MoneyManagementController extends Controller
{
     public function index(){
        $money_managements = MoneyManagement::latest()->get();
        return view('admin.backend.money_managements.index', compact('money_managements'));
    }

    public function create(){
        return view('admin.backend.money_managements.create');
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,481)->save(public_path('upload/money_management/'.$name_gen));
            $save_url = 'upload/money_management/'.$name_gen;

            MoneyManagement::create([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Money Management Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.money_managements.index')->with($notification);
    }

    public function edit($id){
        $money_management = MoneyManagement::find($id);
        return view('admin/backend/money_managements.edit', compact('money_management'));
    }

    public function update(Request $request){
        $money_management_id = $request->id;
        $money_management = MoneyManagement::find($money_management_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,481)->save(public_path('upload/money_management/'.$name_gen));
            $save_url = 'upload/money_management/'.$name_gen;

            // Delete image safely
            if ($money_management->image && file_exists(public_path($money_management->image))) {
                unlink(public_path($money_management->image));
            }

            MoneyManagement::find($money_management_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            $notification = array(
                'message' => 'Money Management Updated Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            MoneyManagement::find($money_management_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array(
                'message' => 'Money Management Updated without Successfully',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.backend.money_managements.index')->with($notification);
    }

    public function destroy($id){
        $item = MoneyManagement::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.money_managements.index')->with([
                'message' => 'Money Management not found',
                'alert-type' => 'error'
            ]);
        }

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.money_managements.index')->with([
            'message' => 'Money Management deleted successfully',
            'alert-type' => 'success'
        ]);
    }

    public function editMoneyManagementOnFrontend(Request $request, $id){
        $money_management = MoneyManagement::findOrFail($id);

        if($request->has('title')){
            $money_management->title = $request->title;
        }

        if($request->has('description')){
            $money_management->description = $request->description;
        }

        $money_management->save();
        return response()->json(['success' => true]);
    }

    public function editAppImage(Request $request, $id){
        $money_management = MoneyManagement::findOrFail($id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306,481)->save(public_path('upload/money_management/'.$name_gen));
            $save_url = 'upload/money_management/'.$name_gen;

            if (file_exists(public_path($money_management->image))) {
                @unlink(public_path($money_management->image));
            }

            $money_management->update([
                'image' => $save_url,
            ]);

            return response()->json([
                'success' =>  true,
                'image_url' => asset($save_url),
                'message' => 'Image Updated Successfully'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Image Upload Failed'],400);

    }
}
