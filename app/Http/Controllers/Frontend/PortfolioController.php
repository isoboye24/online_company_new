<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(){
        $portfolio_categories = PortfolioCategory::oldest()->limit(4)->get();
        $projects = Project::with('categories')->oldest()->get();
        return view('home.portfolio.portfolio_page', compact('portfolio_categories', 'projects'));
    }

    public function show($slug)
    {
        $projectDetails = Project::with('categories')->where('slug', $slug)->firstOrFail();

        $categoryIds = $projectDetails->categories->pluck('id');

        $similarProjects = Project::with('categories')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('portfolio_categories.id', $categoryIds); // ✅ Use actual table name
            })
            ->where('id', '!=', $projectDetails->id)
            ->limit(2)
            ->get();

        return view('home.portfolio.single_project', compact('projectDetails', 'similarProjects'));
    }


}
