@props(['booking'])

@php
    $statusColors = [
        'consulation' => '#64748b',
        'pending' => '#f59e0b',
        'confirmed' => '#10b981',
        'active' => '#0ea5e9',
        'cancelled' => '#ef4444',
        'completed' => '#1b4d3e'
    ];
    $statusColor = $statusColors[strtolower($booking->status)] ?? '#64748b';
    $totalCost = floatval($booking->total_price);
    $amountPaid = $booking->payment_status === 'paid' ? $totalCost : 0;
    $amountToBePaid = $totalCost - $amountPaid;
    $paymentProgress = $totalCost > 0 ? ($amountPaid / $totalCost) * 100 : 0;
    $showCancelButton = in_array(strtolower($booking->status), ['consulation', 'pending', 'active', 'confirmed']);
@endphp

<div class="profile-card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden; border: 1px solid #e2e8f0; border-radius: 8px;">
    <!-- Card Header -->
    <div style="background: #f8fafc; padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <h4 style="margin: 0; color: var(--primary-green); font-weight: 700;">{{ $booking->service->name ?? 'Landscaping Service' }}</h4>
        <span style="font-size: 0.85rem; color: var(--text-gray);">
            <i class="far fa-calendar-alt"></i> Date: {{ $booking->appointment_date ? $booking->appointment_date->format('M d, Y') : 'TBD' }}
        </span>
    </div>

    <!-- Card Body -->
    <div style="padding: 1.5rem;">
        <!-- Primary Metadata Details -->
        <div style="margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <span style="background-color: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                    ID: #{{ $booking->id }}
                </span>
                <span style="background-color: {{ $statusColor }}; color: white; padding: 0.25rem 0.5rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                    {{ strtoupper($booking->status) }}
                </span>
            </div>
            <p style="color: var(--text-dark); margin: 0.5rem 0;">
                <i class="fas fa-user"></i> <strong>Client:</strong> {{ $booking->tiedName }}
            </p>
            <p style="color: var(--text-dark); margin: 0.5rem 0;">
                <i class="fas fa-map-marker-alt"></i> <strong>Address:</strong> {{ $booking->tiedAddress }}
            </p>
        </div>

        <!-- Financial Balances Grid -->
        <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 0.75rem; font-size: 0.85rem;">
                <div>
                    <span style="color: var(--text-gray);">Total Cost:</span>
                    <strong style="color: var(--text-dark); display: block;">${{ number_format($totalCost, 2) }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-gray);">Paid Balance:</span>
                    <strong style="color: var(--primary-green); display: block;">${{ number_format($amountPaid, 2) }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-gray);">Remaining:</span>
                    <strong style="color: {{ $amountToBePaid > 0 ? '#f59e0b' : '#10b981' }}; display: block;">${{ number_format($amountToBePaid, 2) }}</strong>
                </div>
            </div>
        </div>

        <!-- Action Execution Layout row -->
        <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
            <button @click="viewDetails({{ $booking->id }})" style="font-size: 0.85rem; background-color: #64748b; color: white; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer;">
                <i class="fas fa-eye"></i> View Details
            </button>
            @if($showCancelButton)
                <button @click="openCancel({{ $booking->id }})" style="font-size: 0.85rem; background-color: #ef4444; color: white; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer;">
                    <i class="fas fa-times"></i> Cancel Booking
                </button>
            @endif
        </div>
    </div>
</div>
