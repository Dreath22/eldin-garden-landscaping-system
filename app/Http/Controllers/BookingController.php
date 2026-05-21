<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        return response()->json(Auth::user()->bookings);
    }

    /**
     * Show the form for creating a new resource.
     * 
     */
    public function store(Request $request)
    {
        $minAllowedSqm = config('company.sqm', 20);

        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'phone'            => 'required|string|regex:/^[0-9+\-\s()]*$/|max:20',
            'address'          => 'required|string|max:500',
            'service_dropdown' => 'required|string|regex:/^\d+:\d+(\.\d{1,2})?$/',
            'sqm'              => "required|numeric|min:{$minAllowedSqm}",
            'message'          => 'nullable|string|max:2000',
            
            // Pipeline defaults (Nullable on submission, handled by admin updates later)
            'start_at'         => 'nullable|date|after:now',
            'appointment_date' => 'nullable|date|after:start_at',
            'end_at'           => 'nullable|date|after:appointment_date',
            'gateway'          => 'required|string|in:stripe,paypal,cash',
            'reference_id'     => 'nullable|string',
        ]); 

        
        [$serviceId, $basePricePerSqm] = explode(':', $validated['service_dropdown']);
        $user = Auth::user();

        $totalPrice = (float) $basePricePerSqm * (float) $validated['sqm'];

        $formattedNotes = "Phone: " . $validated['phone'];
        if (!empty($validated['message'])) {
            $formattedNotes .= "\n\nCustomer Message:\n" . $validated['message'];
        }

        try {
            $booking = DB::transaction(function () use ($validated, $user, $serviceId, $basePricePerSqm, $totalPrice, $formattedNotes) {
                
                // Create core landscaping consultation booking
                $booking = Booking::create([
                    'user_id'                  => $user->id,
                    'service_id'               => $serviceId, 
                    'tiedName'                 => $validated['name'],
                    'tiedAddress'              => $validated['address'],
                    'start_at'                 => $validated['start_at'],
                    'appointment_date'         => $validated['appointment_date'] ?? null, 
                    'end_at'                   => $validated['end_at'] ?? null,
                    'currentBasePrice_per_sqm' => $basePricePerSqm, 
                    'sqm'                      => $validated['sqm'],
                    'total_price'              => $totalPrice,
                    'notes'                    => $formattedNotes,
                    'status'                   => 'consulation',
                    'payment_status'           => 'unpaid',      
                    'is_seen'                  => false,
                ]);

                // Track audited transaction logs securely linked to the client
                $booking->transactions()->create([
                    'user_id'      => $user->id,
                    'amount'       => $totalPrice, 
                    'type'         => 'payment',
                    'gateway'      => $validated['gateway'],
                    'reference_id' => $validated['reference_id'] ?? null,
                ]);

                return $booking;
            });

            return response()->json([
                'message' => 'Consultation booking saved and transaction log initialized successfully!',
                'booking' => $booking->load('transactions')
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Processing failed. Database rolled back safely.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        return response()->json($booking->load('transactions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(['message' => 'Booking deleted.']);
    }
}
