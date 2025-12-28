<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(){
        $teams = Team::latest()->get();
        return view('admin.backend.teams.index', compact('teams'));
    }

    public function create(){
        return view('admin.backend.teams.create');
    }
}