<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(){
        $projects = Project::latest()->get();
        return view('admin.backend.projects.index', compact('projects'));
    }

    public function create(){
        return view('admin.backend.projects.create');
    }
}
