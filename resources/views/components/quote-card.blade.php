@props(['quote'])

<div class="profile-card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden; border: 1px solid #e2e8f0; border-radius: 8px;">
    <!-- Card Header -->
    <div style="background: #f8fafc; padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <h4 style="margin: 0; color: var(--primary-green); font-weight: 700;">{{ $quote->service->name ?? 'Requested Service' }}</h4>
        <span style="font-size: 0.85rem; color: var(--text-gray);">
            <i class="far fa-calendar-alt"></i> {{ $quote->created_at->format('M d, Y') }}
        </span>
    </div>

    <!-- Card Body -->
    <div style="padding: 1.5rem;">
        <div style="margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
            <div>
                <p style="font-size: 0.85rem; font-weight: 700; color: var(--text-gray); text-transform: uppercase; margin-bottom: 5px; margin-top: 0;">
                    Project Details
                    <span style="background-color: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 10px; margin-left: 5px; font-weight: 600; text-transform: none; color: var(--text-dark);">
                        #{{ $quote->id }}
                    </span>
                </p>
                <p style="color: var(--text-dark); line-height: 1.5; margin: 0; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                    {{ $quote->notes ?? 'No project description provided.' }}
                </p>
            </div>
            <button @click="viewDetails({{ $quote->id }})" style="font-size: 0.85rem; background-color: #e2e8f0; padding: 0.4rem 0.75rem; border-radius: 10px; border: none; cursor: pointer; white-space: nowrap; transition: background 0.2s;">
                more details
            </button>
        </div>
        <div style="display: flex; gap: 0.75rem; justify-content: flex-end; border-top: 1px solid #f1f5f9; padding-top: 1rem;">
            <button @click="openAccept({{ $quote->id }})" style="font-size: 0.85rem; background-color: #10b981; color: white; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer;">
                <i class="fas fa-check"></i> Accept Proposal
            </button>
        </div>
    </div>
</div>
