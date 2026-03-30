<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //
    public function projects(){
        $categories = Category::all();
        $projects = Project::paginate(8);
        return view('frontend.projects',compact('projects','categories'));
    }

    public function project(Project $project){
        return view('frontend.project',compact('project'));
    }
}
