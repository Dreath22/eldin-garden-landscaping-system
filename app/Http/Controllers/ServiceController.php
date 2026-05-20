<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('name', 'asc')->paginate(3);
        return view('services', compact('services'));
    }
}