<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;

class PortfolioCategoryController extends Controller
{
    public function index(){
        $portfolio_categories = PortfolioCategory::latest()->get();
        return view('admin.backend.portfolio_categories.index', compact('portfolio_categories'));
    }

    public function store(Request $request){

       PortfolioCategory::create([
                'category_name' => $request->category_name,
                'slug' => strtolower(str_replace(' ', '-', $request->category_name))
            ]);

            $notification = array(
                'message' => 'Portfolio Category Inserted Successfully',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }

    public function edit($id){
        $portfolio_category = PortfolioCategory::find($id);
        return response()->json( $portfolio_category);
    }

    public function update(Request $request, $id)
    {
        PortfolioCategory::findOrFail($id)->update([
            'category_name' => $request->category_name,
            'slug' => strtolower(str_replace(' ', '-', $request->category_name)),
        ]);

        $notification = array(
                'message' => 'Portfolio Category Updated Successfully',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }
}