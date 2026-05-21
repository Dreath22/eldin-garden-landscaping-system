<x-app-layout title="dashboard">
    <div x-data="dashboardState()" x-init="init()">
    <header class="profile-header">
    <div class="profile-header-content">
      <div class="profile-avatar">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" alt="User Avatar">
      </div>
      <div class="profile-info">
        <h1>Welcome, {{ explode(' ', $user->name)[0] }}!</h1>
        <p>Manage your account settings and track your landscaping projects.</p>
      </div>
    </div>
  </header>

  <!-- Profile Content -->
  <main class="profile-content">
    
    <div class="profile-grid">
      
      <!-- Sidebar Navigation -->
      <aside >
        <div class="profile-menu profile-sidebar">
            <a href="#" class="profile-menu-item active"><i class="fas fa-user-edit"></i> Edit Profile</a>
            <a href="{{ route('contact') }}" class="profile-menu-item"><i class="fas fa-plus-circle"></i> New Request</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="profile-menu-item w-full text-left" style="color: var(--danger-red);">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
      </aside>

      <!-- Main Content Area -->
      <div class="profile-main">
        <!-- Project Quote Requests -->
        <div style="margin-top: 3rem;">
          <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
              <h2 style="font-size: 1.8rem;">My Quote Requests</h2>
              <p>Current and past inquiries for your outdoor projects.</p>
          </div>
          
          @if($consultaion->isEmpty())
          <div class="profile-card" style="text-align: center; padding: 3rem;" id="requests-empty">
              <i class="fas fa-clipboard-list" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem; display: block;"></i>
              <p style="color: var(--text-gray);">You haven't requested any quotes yet.</p>
              <a href="{{ route('contact') }}" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Request a Free Quote</a>
          </div>
          @else
          <div class="requests-container" id="requests-container">
            <div id="requests-list">
                @foreach($consultaion as $quote)
                    <x-quote-card :quote="$quote" />
                @endforeach
            </div>
            <div class="pagination-wrapper" style="display: flex; justify-content: center; margin-top: 1rem;">
              {{ $consultaion->links('vendor.pagination.tailwind') }}
            </div>
          </div>
          @endif
        </div>

        <!-- User Bookings Section -->
        <div style="margin-top: 3rem;">
          <h3 style="margin-bottom: 1.5rem; color: var(--text-dark); font-size: 1.5rem;">Your Bookings</h3>
          <div id="user-bookings-container" class="requests-container">
            @if($bookings->isEmpty())
            <div id="bookings-empty" class="text-center py-8">
              <span class="material-symbols-outlined text-3xl mb-2" style="color: var(--text-gray);">event_note</span>
              <p style="color: var(--text-gray);">No bookings found</p>
              <a href="{{ route('contact') }}" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Request a Quote</a>
            </div>
            @else
            <div id="bookings-container">
              <div id="bookings-list">
                  @foreach($bookings as $booking)
                      <x-booking-card :booking="$booking" />
                  @endforeach
              </div>
              <div class="pagination-wrapper" style="display: flex; justify-content: center; margin-top: 1rem;">
                {{ $bookings->links('vendor.pagination.tailwind') }}
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- MODALS -->

  <!-- View Details Modal -->
  <template x-if="showDetails && selectedItem">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
      <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl border border-gray-200 overflow-hidden flex flex-col max-h-[90vh]" @click.away="showDetails = false">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
          <div>
            <h1 class="text-xl font-bold text-gray-800" x-text="'Booking #' + selectedItem.id"></h1>
            <p class="text-sm text-gray-500" x-text="selectedItem.service?.name || 'Service Details'"></p>
          </div>
          <button @click="showDetails = false" class="p-2 hover:bg-gray-100 rounded-full transition-colors">
            <i class="fas fa-times text-gray-400"></i>
          </button>
        </div>
        <div class="p-6 overflow-y-auto space-y-6">
          <div class="relative h-48 w-full rounded-lg overflow-hidden border border-gray-200">
            <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1558904541-efa8c1965f1e?auto=format&fit=crop&q=80&w=800" alt="Service Image">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <div class="flex items-center gap-2">
                <i class="fas fa-vector-square text-sm"></i>
                <span class="text-sm font-medium" x-text="selectedItem.sqm + ' sq. ft. Property'"></span>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-gray-50 rounded-lg">
              <p class="text-xs font-bold text-gray-400 uppercase mb-1">Status</p>
              <span class="px-2 py-1 rounded text-xs font-bold text-white uppercase" :style="'background-color: ' + getStatusColor(selectedItem.status)" x-text="selectedItem.status"></span>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
              <p class="text-xs font-bold text-gray-400 uppercase mb-1">Date</p>
              <p class="text-sm font-medium text-gray-800" x-text="formatDate(selectedItem.created_at)"></p>
            </div>
          </div>

          <section>
            <h3 class="text-xs font-bold text-gray-400 uppercase mb-3 flex items-center gap-2">
              <i class="fas fa-info-circle"></i> PROJECT DETAILS
            </h3>
            <div class="space-y-3">
              <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg border border-gray-100">
                <div>
                  <p class="text-sm font-bold text-gray-800" x-text="selectedItem.tiedName"></p>
                  <p class="text-xs text-gray-500" x-text="selectedItem.tiedAddress"></p>
                </div>
              </div>
              <div x-show="selectedItem.notes" class="p-4 bg-gray-50 rounded-lg border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase mb-1">Notes</p>
                <p class="text-sm text-gray-700 whitespace-pre-line" x-text="selectedItem.notes"></p>
              </div>
            </div>
          </section>

          <div class="bg-emerald-600 text-white p-6 rounded-xl shadow-lg flex justify-between items-center">
            <div>
              <p class="text-xs opacity-80 uppercase tracking-widest font-bold">Total Investment</p>
              <h2 class="text-3xl font-bold mt-1" x-text="'$' + parseFloat(selectedItem.total_price).toFixed(2)"></h2>
            </div>
            <div class="text-right">
              <p class="text-xs opacity-80 italic" x-text="selectedItem.payment_status === 'paid' ? 'Paid in Full' : 'Balance Due'"></p>
            </div>
          </div>
        </div>
        <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-end gap-3">
          <button @click="showDetails = false" class="px-6 py-2 rounded-lg text-sm font-bold text-gray-500 border border-gray-200 hover:bg-white transition-all">Close</button>
          <template x-if="selectedItem.status === 'consulation'">
            <button @click="showDetails = false; openAccept(selectedItem.id)" class="px-6 py-2 rounded-lg text-sm font-bold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition-all">Accept Proposal</button>
          </template>
        </div>
      </div>
    </div>
  </template>

  <!-- Accept Proposal Modal -->
  <template x-if="showAccept && selectedItem">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
      <div class="bg-white w-full max-w-lg rounded-xl shadow-2xl border border-gray-200 overflow-hidden" @click.away="showAccept = false">
        <form :action="'/bookings/' + selectedItem.id + '/status'" method="POST">
          @csrf
          @method('PATCH')
          <input type="hidden" name="status" value="pending">

          <div class="px-6 py-4 border-b border-gray-100">
            <h1 class="text-xl font-bold text-gray-800">Accept Proposal</h1>
            <p class="text-sm text-gray-500">Confirm your acceptance of the project details and pricing.</p>
          </div>

          <div class="p-6 space-y-4">
            <div class="p-4 bg-emerald-50 rounded-lg border border-emerald-100">
              <div class="flex items-center gap-3 text-emerald-800">
                <i class="fas fa-check-circle text-xl"></i>
                <div>
                  <p class="font-bold">Total Amount: $<span x-text="parseFloat(selectedItem.total_price).toFixed(2)"></span></p>
                  <p class="text-xs">By accepting, you agree to the service terms.</p>
                </div>
              </div>
            </div>

            <div>
              <label class="text-xs font-bold text-gray-400 uppercase mb-1 block">Additional Notes (Optional)</label>
              <textarea name="notes" class="w-full rounded-lg border-gray-200 focus:ring-emerald-500 focus:border-emerald-500 text-sm" rows="3" placeholder="Any special instructions..."></textarea>
            </div>
          </div>

          <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-end gap-3">
            <button type="button" @click="showAccept = false" class="px-6 py-2 rounded-lg text-sm font-bold text-gray-500 border border-gray-200 hover:bg-white transition-all">Cancel</button>
            <button type="submit" class="px-6 py-2 rounded-lg text-sm font-bold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition-all">Confirm & Accept</button>
          </div>
        </form>
      </div>
    </div>
  </template>

  <!-- Cancel Booking Modal -->
  <template x-if="showCancel && selectedItem">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
      <div class="bg-white w-full max-w-lg rounded-xl shadow-2xl border border-gray-200 overflow-hidden" @click.away="showCancel = false">
        <form :action="'/bookings/' + selectedItem.id + '/status'" method="POST">
          @csrf
          @method('PATCH')
          <input type="hidden" name="status" value="cancelled">

          <div class="px-6 py-4 border-b border-gray-100">
            <h1 class="text-xl font-bold text-gray-800">Cancel Booking</h1>
            <p class="text-sm text-gray-500">Please let us know why you are canceling this booking.</p>
          </div>
          
          <div class="p-6 space-y-4">
            <div class="p-4 bg-red-50 rounded-lg border border-red-100">
              <p class="text-sm text-red-800"><strong>Note:</strong> Cancellations might be subject to terms and conditions if the project is already active.</p>
            </div>

            <div>
              <label class="text-xs font-bold text-gray-400 uppercase mb-1 block">Reason for Cancellation</label>
              <textarea name="notes" required class="w-full rounded-lg border-gray-200 focus:ring-red-500 focus:border-red-500 text-sm" rows="3" placeholder="Briefly explain the reason..."></textarea>
            </div>
          </div>
          
          <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-end gap-3">
            <button type="button" @click="showCancel = false" class="px-6 py-2 rounded-lg text-sm font-bold text-gray-500 border border-gray-200 hover:bg-white transition-all">Go Back</button>
            <button type="submit" class="px-6 py-2 rounded-lg text-sm font-bold bg-red-600 text-white hover:bg-red-700 shadow-sm transition-all">Cancel Booking</button>
          </div>
        </form>
      </div>
    </div>
  </template>

    </div>

<script>
function dashboardState() {
    return {
        selectedItem: null,
        showDetails: false,
        showAccept: false,
        showCancel: false,
        bookings: {!! json_encode($bookings->items()) !!},
        consultaion: {!! json_encode($consultaion->items()) !!},

        init() {
            window.dashboard = this;
        },

        viewDetails(id) {
            this.selectedItem = this.findItem(id);
            this.showDetails = true;
        },

        openAccept(id) {
            this.selectedItem = this.findItem(id);
            this.showAccept = true;
        },

        openCancel(id) {
            this.selectedItem = this.findItem(id);
            this.showCancel = true;
        },

        findItem(id) {
            const allItems = [...this.bookings, ...this.consultaion];
            return allItems.find(item => item.id == id);
        },

        getStatusColor(status) {
            const colors = {
                'consulation': '#64748b',
                'pending': '#f59e0b',
                'confirmed': '#10b981',
                'active': '#0ea5e9',
                'cancelled': '#ef4444',
                'completed': '#1b4d3e'
            };
            return colors[status.toLowerCase()] || '#64748b';
        },

        formatDate(dateStr) {
            if (!dateStr) return 'TBD';
            return new Date(dateStr).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }
    }
}
</script>
</x-app-layout>
