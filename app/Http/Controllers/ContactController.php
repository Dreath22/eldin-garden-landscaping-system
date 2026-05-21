<?php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Services\BookingService;
use Illuminate\Support\Facades\Auth;
class ContactController extends Controller
{
    protected $bookingService;

    // Inject the service into the constructor so all methods can use it
    public function __construct(BookingService $bookingService) 
    {
        $this->bookingService = $bookingService;
    }
    public function index()
    {
        // Fetch only what the contact form dropdown needs
        $services = Service::select('id', 'name', 'base_price')
            ->where('is_active', true)
            ->get();

        return view('contact', compact('services'));
    }

    public function store(ContactRequest $request)
    {
        $validated = $request->validated();

        // Specific formatting needed only for this public form submission
        [$serviceId, $basePricePerSqm] = explode(':', $validated['service_dropdown']);
        
        $formattedNotes = "Phone: " . $validated['phone'];
        if (!empty($validated['message'])) {
            $formattedNotes .= "\n\nCustomer Message:\n" . $validated['message'];
        }

        $payload = [
            'service_id' => $serviceId,
            'base_price' => $basePricePerSqm,
            'sqm'        => $validated['sqm'],
            'name'       => $validated['name'],
            'address'    => $validated['address'],
            'notes'      => $formattedNotes,
            'gateway'    => 'cash', 
        ];

        try {
            // Defaulting status to 'consulation' for web inquiries
            $this->bookingService->createBooking($payload, auth()->id(), 'consulation');
            return redirect()->back()->with('success', 'Your consultation booking request has been submitted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Processing failed: ' . $e->getMessage()]);
        }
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