<?php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
class ContactController extends Controller
{
    public function index()
    {
        // Fetch only what the contact form dropdown needs
        $services = Service::select('id', 'name', 'base_price')
            ->where('is_active', true)
            ->get();

        return view('contact', compact('services'));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email',
            'service_id' => 'required|exists:services,id', // Ensures they picked a valid service from your dropdown!
            'message'    => 'required|string',
        ]);

        // Logic to send email or save message goes here...

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}