<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('welcome'); // or whatever your home view file is named
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        // Fetch all active services ordered alphabetically
        $services = Service::where('is_active', true)->orderBy('name', 'asc')->paginate(3);;
        return view('services', compact('services'));
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function contact()
    {
        $data = Service::where('is_active', true)->select('id', 'name', 'base_price')->get();
        return view('contact', compact('data'));
    }

    public function profile()
    {
        return view('profile');
    }
    public function project()
    {
        return view('project');
    }
}