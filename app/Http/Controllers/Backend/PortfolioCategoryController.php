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
}
