<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * The master method to process and store a booking with its transaction.
     */
    public function createBooking(array $data, int $userId, string $status = 'consultation'): Booking
    {
        // Compute totals safely on the backend
        $totalPrice = (float) $data['base_price'] * (float) $data['sqm'];

        return DB::transaction(function () use ($data, $userId, $status, $totalPrice) {
            
            // 1. Create core booking
            $booking = Booking::create([
                'user_id'                  => $userId,
                'service_id'               => $data['service_id'], 
                'tiedName'                 => $data['name'],     
                'tiedAddress'              => $data['address'],  
                'start_at'                 => $data['start_at'] ?? null, 
                'appointment_date'         => $data['appointment_date'] ?? null, 
                'end_at'                   => $data['end_at'] ?? null,
                'currentBasePrice_per_sqm' => $data['base_price'], 
                'sqm'                      => $data['sqm'],
                'total_price'              => $totalPrice,
                'notes'                    => $data['notes'] ?? null,        
                'status'                   => $status, 
                'payment_status'           => 'unpaid',      
                'is_seen'                  => false,
            ]);

            // 2. Track audited transaction logs
            $booking->transactions()->create([
                'user_id'      => $userId,
                'amount'       => $totalPrice, 
                'type'         => 'payment',
                'gateway'      => $data['gateway'] ?? 'cash',
                'reference_id' => $data['reference_id'] ?? null,
            ]);

            return $booking;
        });
    }
}