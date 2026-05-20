<footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h3>GreenScape</h3>
        <p>Professional landscaping services that bring your outdoor vision to life. We create beautiful, sustainable landscapes for homes and businesses.</p>
      </div>
      <div class="footer-section">
          <h3>{{ __('Quick Links') }}</h3>
          <p><a href="{{ route('home') }}">{{ __('Home') }}</a></p>
          <p><a href="{{ route('about') }}">{{ __('About Us') }}</a></p>
          <p><a href="{{ route('services') }}">{{ __('Services') }}</a></p>
          <p><a href="{{ route('gallery') }}">{{ __('Gallery') }}</a></p>
          <p><a href="{{ route('contact') }}">{{ __('Contact') }}</a></p>
      </div>

      <div class="footer-section">
          <h3>{{ __('Services') }}</h3>
          <p><a href="{{ route('services') }}">{{ __('Lawn Maintenance') }}</a></p>
          <p><a href="{{ route('services') }}">{{ __('Garden Design') }}</a></p>
          <p><a href="{{ route('services') }}">{{ __('Hardscaping') }}</a></p>
          <p><a href="{{ route('services') }}">{{ __('Irrigation Systems') }}</a></p>
      </div>


      <div class="footer-section">
        <h3>{{ __('Contact Us') }}</h3>
        <p><i class="fas fa-phone"></i> <a href="tel:{{ config('company.phone') }}">{{ config('company.phone') }}</a></p>
        <p><i class="fas fa-envelope"></i> <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></p>
        <p><i class="fas fa-map-marker-alt"></i> <a href="https://google.com{{ urlencode(config('company.address')) }}" 
                target="_blank" 
                rel="noopener noreferrer">
                    {{ config('company.address') }}
                </a></p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2026 GreenScape Landscaping. All rights reserved.</p>
    </div>
  </footer>