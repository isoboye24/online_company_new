<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(){
        $portfolio_categories = PortfolioCategory::oldest()->get();
        return view('home.portfolio.portfolio_page', compact('portfolio_categories'));
    }
}