<x-app-layout title="dashboard">
    <header class="profile-header">
    <div class="profile-header-content">
      <div class="profile-avatar">
        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=random" alt="User Avatar">
      </div>
      <div class="profile-info">
        <h1>Welcome, <?php echo htmlspecialchars(explode(' ', $user['name'])[0]); ?>! your id is {{$user->id}}</h1>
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
                        <a href="logout.php" class="profile-menu-item" style="color: var(--danger-red);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </aside>

      <!-- Main Content Area -->
      <div class="profile-main">
        <!-- Calendar Section -->
        <div style="margin-top: 3rem;">
          <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
              <h2 style="font-size: 1.8rem;">Booking Calendar</h2>
              <p>View and manage your upcoming appointments.</p>
          </div>
          <div class="calendar-container" style="max-width: 600px; margin: 0 auto;">
            <div class="calendar-header">
              <h3 id="monthDisplay">Month Year</h3>
              <div class="calendar-controls">
                <select id="monthSelect" class="select-input" onchange="updateCalendar()"></select>
                <select id="yearSelect" class="select-input" onchange="updateCalendar()"></select>
              </div>
            </div>
            <div class="calendar-grid" id="calendarGrid">
              <!-- JavaScript will populate this -->
            </div>
          </div>
        </div>

        <!-- Project Quote Requests -->
        <div style="margin-top: 3rem;"  >
          <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
              <h2 style="font-size: 1.8rem;">My Quote Requests</h2>
              <p>Current and past inquiries for your outdoor projects.</p>
          </div>
          
          
          <div class="profile-card" style="text-align: center; padding: 3rem; display: none;" id="requests-empty">
              <i class="fas fa-clipboard-list" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem; display: block;"></i>
              <p style="color: var(--text-gray);">You haven't requested any quotes yet.</p>
              <a href="contact.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Request a Free Quote</a>
          </div>
          <div class="text-center py-8" id="request-loading">
              <div class="spinner" style="margin: 0 auto 1rem;"></div>
              <p style="color: var(--text-gray);">Loading your Consultation...</p>
            </div>
          <div class="requests-container" id="requests-container" style="display: none">
            <div id="requests-list"></div>
              <!-- Booking cards will be inserted here -->
               <div class="pagination-wrapper" style="display: flex; justify-content: center;">
              {{ $consultaion->links('vendor.pagination.tailwind') }}
          </div>
          
        </div>
        <!-- User Bookings Section -->
        <div style="margin-top: 3rem;">
          <h3 style="margin-bottom: 1.5rem; color: var(--text-dark); font-size: 1.5rem;">Your Bookings</h3>
          <div id="user-bookings-container" class="requests-container">
            <!-- Bookings will be dynamically loaded here -->
            <div class="text-center py-8" id="bookings-loading">
              <div class="spinner" style="margin: 0 auto 1rem;"></div>
              <p style="color: var(--text-gray);">Loading your bookings...</p>
            </div>
            <div id="bookings-empty" style="display: none;" class="text-center py-8">
              <span class="material-symbols-outlined text-3xl mb-2" style="color: var(--text-gray);">event_note</span>
              <p style="color: var(--text-gray);">No bookings found</p>
              <a href="contact.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Request a Quote</a>
            </div>
            <div id="bookings-container" style="display: none;">
              <div id="bookings-list"></div>
              <!-- Booking cards will be inserted here -->
               <div class="pagination-wrapper" style="display: flex; justify-content: center;">
              {{ $bookings->links('vendor.pagination.tailwind') }}
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <div id="modalOverlay" class="modal-overlay fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" style="display: none;">
        
        <!-- Modal Content -->
        <div class="modal-content bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-8 py-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/5 rounded-full blur-xl"></div>
                
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">Service Request</h2>
                        <p class="text-indigo-100 mt-1 text-sm">Complete the form below for your estimate</p>
                    </div>
                    <button onclick="closeModal('modalOverlay')" class="text-white/70 hover:text-white hover:bg-white/20 rounded-lg p-2 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Form Content -->
            <div id="formContent" class="overflow-y-auto custom-scroll p-8">
                <form id="clientForm" onsubmit="handleSubmit(event)">
                    
                    <!-- Client Editable Section -->
                    <div class="mb-8">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Client Information</h3>
                            <span class="text-xs text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full font-medium">Editable</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Full Name -->
                            <div class="input-group">
                                <label for="fullName" class="input-label">Full Name</label>
                                <input type="text" id="fullName" name="fullName" class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50/50" placeholder=" " required="">
                            </div>

                            <!-- Email (Display) -->
                            <div class="input-group">
                                <label for="email" class="input-label">Email</label>
                                <input type="email" id="email" name="email" class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-100 text-gray-500 cursor-not-allowed" placeholder=" " readonly tabindex="-1">
                                <div class="absolute right-3 top-3.5">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Service Name -->
                            <div class="input-group">
                                <label for="serviceName" class="input-label">Service Name</label>
                                <input type="text" id="serviceName" name="serviceName" class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50/50" placeholder=" " required="">
                            </div>

                            <!-- Area -->
                            <div class="input-group">
                                <label for="area" class="input-label">Area (sq ft / units)</label>
                                <input type="text" id="area" name="area" class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50/50" placeholder=" " required="">
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label for="address" class="input-label">Address</label>
                                <input type="text" id="address" name="address" class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50/50" placeholder=" " required="">
                            </div>

                            <!-- Message -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Additional Message</label>
                                <textarea id="message" name="message" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50/50 resize-none" placeholder="Describe your requirements..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Breakdown Section -->
                    <div class="mb-8" id="cost_breakdown">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Cost Estimate</h3>
                            <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full font-medium">Admin Calculated</span>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-5 space-y-3 border border-gray-100">
                            <!-- Labor Cost -->
                            <div class="cost-card flex justify-between items-center p-3 bg-white rounded-lg border border-gray-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">Labor Cost</span>
                                </div>
                                <span id="laborCost" class="text-sm font-bold text-gray-900 font-mono">$2,500.00</span>
                            </div>

                            <!-- Materials Cost -->
                            <div class="cost-card flex justify-between items-center p-3 bg-white rounded-lg border border-gray-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">Materials Cost</span>
                                </div>
                                <span id="materialsCost" class="text-sm font-bold text-gray-900 font-mono">$1,800.50</span>
                            </div>

                            <!-- Utility/Misc Cost -->
                            <div class="cost-card flex justify-between items-center p-3 bg-white rounded-lg border border-gray-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">Utility &amp; Miscellaneous</span>
                                </div>
                                <span id="miscCost" class="text-sm font-bold text-gray-900 font-mono">$450.75</span>
                            </div>

                            <!-- Divider -->
                            <div class="border-t-2 border-dashed border-gray-200 my-2"></div>

                            <!-- Total Estimate -->
                            <div class="flex justify-between items-center p-4 bg-gradient-to-r from-indigo-50 to-violet-50 rounded-xl border border-indigo-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block text-sm font-bold text-gray-900">Approximate Estimate</span>
                                        <span class="text-xs text-gray-500">Total project cost</span>
                                    </div>
                                </div>
                                <span id="totalEstimate" class="text-2xl font-bold text-indigo-600 font-mono">$4,751.25</span>
                            </div>
                        </div>
                    </div>
                    <!-- Appointment Date -->
                    <style>
                      .hid{display:none;}
                    </style>
                    <div id="appointment-container" class="md:col-span-2 hid" style="margin-top:1rem;">
                        <label for="appointment_date" class="input-label">Appointment Date</label>
                        <div class="flex gap-3">
                            <input type="datetime-local" id="appointment_date" name="appointment_date" class="input-field flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-gray-50/50" >
                            <button type="button" id="cal-modal-unique-trigger" class="px-4 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition-all duration-200 flex items-center gap-2">
                                <i class="fas fa-calendar"></i>
                                Schedule Appointment
                            </button>
                        </div>
                    </div>
                    <div id="adminFeedbackSection" style="margin-top: 2rem; padding: 1rem; background: rgb(248, 249, 250); border-radius: 8px; border-left: 4px solid rgb(16, 185, 129);">
                      <div style="margin-bottom: 0.5rem;">
                        <h6 style="margin: 0; color: #333; font-size: 1rem; font-weight: 600;">
                          <i class="fas fa-comment-dots" style="color: #10b981; margin-right: 0.5rem;"></i>
                          Admin Feedback
                        </h6>
                        <p style="margin: 0.25rem 0 0 0; color: #666; font-size: 0.85rem;">Add notes or feedback for this consultation request</p>
                      </div>
                      <textarea id="adminFeedbackInput" placeholder="Enter your admin feedback here..." style="width: 100%; 
                              min-height: 80px; 
                              padding: 0.5rem; 
                              border: 1px solid #ddd; 
                              border-radius: 4px; 
                              resize: vertical;
                              font-family: inherit;
                              font-size: 0.9rem;" disable>hello</textarea>
                    </div>
                    

                    <!-- Actions -->
                    <div class="flex gap-3 pt-2">
                        <button type="button" onclick="closeModal()" class="flex-1 px-6 py-3 border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                            Close
                        </button>
                        <button id="cancelBtn" type="button" onclick="cancelBooking()" class="flex-1 px-6 py-3 border border-red-200 text-red-700 font-medium rounded-xl hover:bg-red-50 hover:border-red-300 transition-all duration-200">
                            Cancel Booking
                        </button>
                        <button id="actionBtn" type="button" onclick="handleActionButton()" class="flex-1 px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all duration-200 flex items-center justify-center gap-2 group" disabled>
                            Loading...
                        </button>
                    </div>
                </form>
                
            </div>
            <!-- Success State (Hidden by default) -->
            <div id="successState" class="hidden flex-col items-center justify-center p-12 text-center">
                <div class="checkmark">
                    <svg class="checkmark-circle" viewBox="0 0 52 52">
                        <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"></circle>
                        <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mt-4">Request Submitted!</h3>
                <p class="text-gray-500 mt-2 max-w-sm">We've received your service request. Our team will review the details and contact you shortly.</p>
                <button onclick="resetForm()" class="mt-8 px-8 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-all">
                    Submit Another Request
                </button>
            </div>

        </div>
    </div>
    <div id="viewModal" class=""></div>

  <!-- Appointment Request Modal -->
  <div id="appointmentModal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div class="modal-content" style="background: white; padding: 2rem; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
      <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="margin: 0; color: var(--primary);">Request Appointment</h3>
        <button onclick="closeAppointmentModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #666;">&times;</button>
      </div>
      
      <form id="appointmentForm">
        <div class="form-group" style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Preferred Date:</label>
          <input type="date" id="appointmentDate" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;" readonly tabindex="-1">
        </div>
        
        <div class="form-group" style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Preferred Time:</label>
          <select id="appointmentTime" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
            <option value="">Select a time</option>
            <option value="09:00">9:00 AM</option>
            <option value="10:00">10:00 AM</option>
            <option value="11:00">11:00 AM</option>
            <option value="14:00">2:00 PM</option>
            <option value="15:00">3:00 PM</option>
            <option value="16:00">4:00 PM</option>
            <option value="17:00">5:00 PM</option>
          </select>
        </div>
        
        <div class="form-group" style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Service Type:</label>
          <select id="appointmentService" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
            <option value="">Select service</option>
            <option value="consultation">Consultation</option>
            <option value="landscaping">Landscaping</option>
            <option value="maintenance">Maintenance</option>
            <option value="design">Garden Design</option>
          </select>
        </div>
        
        <div class="form-group" style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Additional Notes:</label>
          <textarea id="appointmentNotes" rows="3" placeholder="Any special requirements or notes..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; resize: vertical;"></textarea>
        </div>
        
        <div class="form-actions" style="display: flex; gap: 1rem; justify-content: flex-end;">
          <button type="button" onclick="closeAppointmentModal()" style="padding: 0.75rem 1.5rem; border: 1px solid #ddd; background: #f8f9fa; border-radius: 8px; cursor: pointer;">Cancel</button>
          <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--primary); color: white; border: none; border-radius: 8px; cursor: pointer;">Request Appointment</button>
        </div>
      </form>
    </div>
  </div>
  <script>
const bookingRowData = (data) => {
    // 1. Format date cleanly to human-readable form
    const displayDate = data.appointment_date 
        ? new Date(data.appointment_date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) 
        : (data.start_at ? new Date(data.start_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : 'TBD');

    // 2. Normalize Status values and color mapping strings
    const statusLower = (data.status || 'consulation').toLowerCase();
    const statusColors = {
        'consulation': '#64748b',
        'pending': '#f59e0b',
        'confirmed': '#10b981',
        'active': '#10b981',
        'completed': '#059669',
        'cancelled': '#ef4444'
    };

    // 3. Compute Financial Breakdowns safely
    const totalCost = parseFloat(data.total_price) || 0;
    const amountPaid = data.payment_status === 'paid' ? totalCost : 0; 
    const amountToBePaid = totalCost - amountPaid;
    const paymentProgress = totalCost > 0 ? (amountPaid / totalCost) * 100 : 0;

    // Return mapped object structure
    return {
        id: data.id,
        serviceName: data.service ? data.service.name : 'Landscaping Service',
        dateStr: displayDate,
        status: statusLower.toUpperCase(),
        statusColor: statusColors[statusLower] || '#64748b',
        clientName: data.tiedName,
        address: data.tiedAddress,
        rawNotes: data.notes || '',
        sqm: data.sqm,
        totalCost: totalCost,
        amountPaid: amountPaid,
        amountToBePaid: amountToBePaid,
        paymentProgress: paymentProgress,
        rawStatus: statusLower
    };
};
const clientQuoteCardTemplate = (data, loaderElement) => {
    // 1. Format date safely
    const displayDate = data.created_at 
        ? new Date(data.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) 
        : 'TBD';

    // 2. Safely parse multi-line message strings
    const rawMessage = data.message || '';
    const formattedMessage = rawMessage.replace(/\n/g, '<br>');

    // 3. Fallbacks for missing structures
    const serviceName = data.service || 'Requested Service';
    const bookingCode = data.booking_code || 'N/A';
    const quoteId = data.id || '';


    return `
      <div class="profile-card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden; border: 1px solid #e2e8f0; border-radius: 8px;">
        <!-- Card Header -->
        <div style="background: #f8fafc; padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
          <h4 style="margin: 0; color: var(--primary-green); font-weight: 700;">${serviceName}</h4>
          <span style="font-size: 0.85rem; color: var(--text-gray);">
            <i class="far fa-calendar-alt"></i> ${displayDate}
          </span>
        </div>
        
        <!-- Card Body -->
        <div style="padding: 1.5rem;">
          <div style="margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
            <div>
              <p style="font-size: 0.85rem; font-weight: 700; color: var(--text-gray); text-transform: uppercase; margin-bottom: 5px; margin-top: 0;">
                Project Details 
                <span style="background-color: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 10px; margin-left: 5px; font-weight: 600; text-transform: none; color: var(--text-dark);">
                  ${bookingCode}
                </span>
              </p>
              <p style="color: var(--text-dark); line-height: 1.5; margin: 0;">
                ${formattedMessage}
              </p>
            </div>
            <button class="more-details" data-id="${quoteId}" style="font-size: 0.85rem; background-color: #e2e8f0; padding: 0.4rem 0.75rem; border-radius: 10px; border: none; cursor: pointer; white-space: nowrap; transition: background 0.2s;">
              more details
            </button>
          </div>
        </div>
      </div>
    `;
};
const clientBookingCardTemplate = (data, loaderElement) => {
    const rowInfo = bookingRowData(data);
    console.log(rowInfo)
    // Safely structure notes layout lines
    const notesBlock = rowInfo.rawNotes 
        ? `<p style="color: var(--text-gray); font-size: 0.9rem; margin: 0.5rem 0; background: #fff; border-left:3px solid #ccc; padding-left:8px;"><i class="fas fa-sticky-note"></i> ${rowInfo.rawNotes.replace(/\n/g, '<br>')}</p>` 
        : '';

    // Conditionally isolate cancel button visibility rules
    const showCancelButton = ['consulation', 'pending', 'active', 'confirmed'].includes(rowInfo.rawStatus);
    const cancelButtonMarkup = showCancelButton 
        ? `<button onclick="cancelBooking(${rowInfo.id})" style="font-size: 0.85rem; background-color: #ef4444; color: white; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer;"><i class="fas fa-times"></i> Cancel Booking</button>` 
        : '';
    return `
      <div class="profile-card" style="margin-bottom: 1.5rem; padding: 0; overflow: hidden; border: 1px solid #e2e8f0; border-radius:8px;">
        <!-- Card Header -->
        <div style="background: #f8fafc; padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
          <h4 style="margin: 0; color: var(--primary-green); font-weight:700;">${rowInfo.serviceName}</h4>
          <span style="font-size: 0.85rem; color: var(--text-gray);">
            <i class="far fa-calendar-alt"></i> Date: ${rowInfo.dateStr}
          </span>
        </div>
        
        <!-- Card Body -->
        <div style="padding: 1.5rem;">
          <!-- Primary Metadata Details -->
          <div style="margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
              <span style="background-color: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                ID: #${rowInfo.id}
              </span>
              <span style="background-color: ${rowInfo.statusColor}; color: white; padding: 0.25rem 0.5rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                ${rowInfo.status}
              </span>
            </div>
            <p style="color: var(--text-dark); margin: 0.5rem 0;">
              <i class="fas fa-user"></i> <strong>Client:</strong> ${rowInfo.clientName}
            </p>
            <p style="color: var(--text-dark); margin: 0.5rem 0;">
              <i class="fas fa-map-marker-alt"></i> <strong>Address:</strong> ${rowInfo.address}
            </p>
            ${notesBlock}
          </div>
          
          <!-- Financial Balances Grid -->
          <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <h5 style="margin: 0 0 0.75rem 0; color: var(--text-dark); font-size: 0.9rem;">Financial Details (${rowInfo.sqm} sqm)</h5>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 0.75rem; font-size: 0.85rem;">
              <div>
                <span style="color: var(--text-gray);">Total Cost:</span>
                <strong style="color: var(--text-dark); display: block;">$${rowInfo.totalCost.toFixed(2)}</strong>
              </div>
              <div>
                <span style="color: var(--text-gray);">Paid Balance:</span>
                <strong style="color: var(--primary-green); display: block;">$${rowInfo.amountPaid.toFixed(2)}</strong>
              </div>
              <div>
                <span style="color: var(--text-gray);">Remaining:</span>
                <strong style="color: ${rowInfo.amountToBePaid > 0 ? '#f59e0b' : '#10b981'}; display: block;">$${rowInfo.amountToBePaid.toFixed(2)}</strong>
              </div>
            </div>
            ${rowInfo.paymentProgress > 0 ? `
              <div style="margin-top: 0.75rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.8rem;">
                  <span>Payment Progress</span>
                  <span>${rowInfo.paymentProgress.toFixed(0)}%</span>
                </div>
                <div style="background: #e2e8f0; height: 6px; border-radius: 3px; overflow: hidden;">
                  <div style="background: linear-gradient(90deg, var(--primary-green), #059669); height: 100%; width: ${rowInfo.paymentProgress}%; transition: width 0.3s ease;"></div>
                </div>
              </div>
            ` : ''}
          </div>
          
          <!-- Action Execution Layout row -->
          <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
            <button onclick="viewBookingDetails(${rowInfo.id})" style="font-size: 0.85rem; background-color: #64748b; color: white; padding: 0.5rem 1rem; border-radius: 8px; border: none; cursor: pointer;">
              <i class="fas fa-eye"></i> View Details
            </button>
            ${cancelButtonMarkup}
          </div>
        </div>
      </div>
    `;
};


const renderBookings = (dataArray, htmlTemplate, containerSelector, elementSelector, loader, fallbackelementSelector=null) => {
  console.log(dataArray)
    const targetElement = document.getElementById(elementSelector);
    const fallbackElement = document.getElementById(fallbackelementSelector);
    if (!targetElement) return;

    // FALLBACK: If the array is empty, display an empty state banner immediately
    if (!dataArray || dataArray.length === 0) {
        document.querySelector(loader).style.display = 'none';
        targetElement.style.display = 'none';
        fallbackElement.style.display = 'block';
        return;
    }

    // Process loop normally if records exist...
    let accumulatedHtml = '';
    
    for (let i = 0; i < dataArray.length; i++) {
        accumulatedHtml += htmlTemplate(dataArray[i]);
    }
    console.log("htm: ", accumulatedHtml)
    document.querySelector(loader).style.display = 'none';
    targetElement.innerHTML = accumulatedHtml;
    document.querySelector(containerSelector).style.display="block";
};



document.addEventListener('DOMContentLoaded', function() {
    const myBookings = {!! json_encode($bookings) !!}.data;
    const userQuotesData = {!! json_encode($consultaion) !!}.data;
    renderBookings(
        myBookings, 
        clientBookingCardTemplate,
        '#bookings-container',
        'bookings-list',
        '#bookings-loading',
        'bookings-empty'
    );

    renderBookings(
        userQuotesData, 
        clientQuoteCardTemplate, 
        '#requests-container',
        'requests-list',
        '#request-loading',
        'requests-empty'
    );
});
</script>
</x-app-layout>
