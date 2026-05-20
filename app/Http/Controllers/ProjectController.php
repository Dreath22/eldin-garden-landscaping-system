<?php

namespace App\Http\Controllers;
use App\Models\Service;
use App\Models\Project;
class ProjectController extends Controller
{
    public function index()
    {
        // Right now it just returns a view, but later you can add:
        // $projects = Project::latest()->get();
        $services = Service::select('name')->where('is_active', true)->get();
        $projects = Project::where('is_published', true)->paginate(6);

        return view('gallery', compact('services', 'projects'));
    }
}