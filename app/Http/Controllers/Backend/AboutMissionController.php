<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutMission;
use Illuminate\Http\Request;

class AboutMissionController extends Controller
{
    public function index(){
        $about_missions = AboutMission::latest()->get();
        return view('admin.backend.about_missions.index', compact('about_missions'));
    }

    public function create(){
        return view('admin.backend.about_missions.create');
    }
}
