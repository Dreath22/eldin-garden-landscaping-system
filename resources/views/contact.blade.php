<x-app-layout title="contact">
  <style>
    /* Removes native up/down stepper arrows from number inputs */
    .hide-number-arrows::-webkit-outer-spin-button,
    .hide-number-arrows::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .hide-number-arrows {
        -moz-appearance: textfield;
        appearance: textfield;
    }
  </style>
    <section class="contact-hero">
    <div class="hero-content">
      <h1>Contact Us</h1>
      <p>Get in touch for a free consultation</p>
    </div>
  </section>

  <!-- Contact Content -->
  <section class="section">
    <div class="contact-content">
      <div class="contact-info">
        <h3>Get In Touch</h3>
        <p style="color: var(--text-gray); margin-bottom: 2rem;">Have questions about our services? Ready to start your landscaping project? We'd love to hear from you!</p>
        
        <div class="contact-item">
            <div class="contact-icon">
                <i class="fas fa-phone"></i>
            </div>
            <div>
                <h4>Phone</h4>
                {{-- Click to call --}}
                <p><a href="tel:{{ config('company.phone') }}">{{ config('company.phone') }}</a></p>
            </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div>
                <h4>Email</h4>
                {{-- Click to email --}}
                <p><a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></p>
            </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
          <div>
            <h4>Address</h4>
            {{-- Click to redirect to Google Maps --}}
            <p>
                <a href="https://google.com{{ urlencode(config('company.address')) }}" 
                target="_blank" 
                rel="noopener noreferrer">
                    {{ config('company.address') }}
                </a>
            </p>
        </div>
        </div>
      </div>

      <div class="contact-form">
        <h3>Request a Free Quote</h3>
        
        @guest
            <div style="background: #fffbeb; color: #92400e; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fef3c7; font-size: 0.9rem;">
                <i class="fas fa-info-circle"></i> 
                You must <a href="{{ route('login') }}" style="font-weight: bold; text-decoration: underline;">Login</a> to submit this form.
            </div>
        @endguest


        <form aaction="{{ route('contact.store') }}" method="POST">
            @csrf

            <!-- Display Validation Errors if any exist -->
            @if ($errors->any())
                <div class="alert alert-danger">
                   
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li style="color: red;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
          <div x-data="{ 
              serviceData: '', 
              sqm: 0,
              get basePrice() { 
                  return this.serviceData ? parseFloat(this.serviceData.split(':')[1]) : 0 
              }
          }">
          <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Enter your full name" 
                    value="{{ old('name', auth()->user()->name) }}" 
                    required>
                <!-- Target ONLY the 'name' error -->
                @error('name')
                    <span class="text-danger" style="color: red; display: block; font-size: 0.85rem; margin-top: 5px;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- 
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div> 
            --}}

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" 
                    id="phone" 
                    name="phone" 
                    placeholder="Enter your phone number" 
                    value="{{ old('phone', auth()->user()->phone_number) }}">
                @error('phone')
                    <span class="text-danger" style="color: red; display: block; font-size: 0.85rem; margin-top: 5px;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="address">Service Address</label>
                <input type="text" 
                    id="address" 
                    name="address" 
                    placeholder="Enter the service address" 
                    value="{{ old('address', auth()->user()->address) }}" 
                    required>
                @error('address')
                    <span class="text-danger" style="color: red; display: block; font-size: 0.85rem; margin-top: 5px;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="service_dropdown">Service Interested In</label>
                <select id="service_dropdown" 
                        name="service_dropdown"
                        x-model="serviceData"
                        required 
                        style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                    <option value="">Select a service...</option>
                    {{-- You can loop through services here later --}}
                    @foreach ($services as $service)
                      <option value="{{ $service->id }}:{{ $service->base_price }}">
                      {{ __($service->name) }} ({{ config('company.currency') }}{{ $service->base_price }}/sqm)
                    </option>
                    
                    @endforeach
                </select>
                @error('service_dropdown')
                    <span class="text-danger" style="color: red; display: block; font-size: 0.85rem; margin-top: 5px;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

          <!-- AREA SPINNER -->
          <div class="form-group mb-6">
            <!-- Clean, localized label -->
            <label for="sqm" class="block text-sm font-semibold text-slate-700 mb-2">
                {{ __('Area Size (sqm)') }}
            </label>
            
            <!-- Unified Container -->
            <div class="flex items-center bg-white border border-slate-200 rounded-xl shadow-sm focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-100 transition-all overflow-hidden h-14">
                
                <!-- Minus Button -->
                <button type="button" 
                        @click="if(sqm > 0) sqm--" 
                        class="h-full px-4 text-slate-500 hover:text-emerald-700 hover:bg-slate-50 active:scale-95 transition-all border-r border-slate-100"
                        aria-label="{{ __('Decrease size') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path>
                    </svg>
                </button>

                <!-- Center Input Display Wrapper -->
                <div class="flex-1 flex items-center justify-center gap-1 px-2">
                    <input x-model.number="sqm" 
                          type="number" 
                          id="sqm" 
                          name="sqm" 
                          min="0" 
                          step="1" 
                          required
                          class="w-20 text-center text-xl font-bold text-emerald-950 bg-transparent border-0 focus:ring-0 p-0 hide-number-arrows" />
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider select-none">
                        {{ __('sqm') }}
                    </span>
                </div>

                <!-- Plus Button -->
                <button type="button" 
                        @click="sqm++" 
                        class="h-full px-4 text-slate-500 hover:text-emerald-700 hover:bg-slate-50 active:scale-95 transition-all border-l border-slate-100"
                        aria-label="{{ __('Increase size') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
                
            </div>
            @error('sqm')
                <span class="text-danger" style="color: red; display: block; font-size: 0.85rem; margin-top: 5px;">
                    {{ $message }}
                </span>
            @enderror
        </div>
          <!-- AUTO-CALCULATING DYNAMIC OUTPUT -->
          <div class="form-group bg-emerald-50 p-4 rounded-2xl border border-emerald-100 flex justify-between items-center">
            <div>
              <label for="approx-value"></label> <p class="text-xs uppercase tracking-wider text-emerald-700 font-bold">Estimated Total</p>
              <p class="text-2xl font-black text-emerald-900" id="estimated-cost"></p>
            </div>
            <div class="text-right">
              <p class="text-[12px] text-emerald-600">Approx. {{ config('company.currency') }}<span x-text="(sqm * basePrice).toFixed(2)">0.00</span>/sqm</p>
            </div>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Tell us about your project..." ></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
        </div>
      </form>
      </div>
    </div>
  </section>
</x-app-layout>