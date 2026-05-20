<x-app-layout title="services">
    <section class="services-hero">
    <div class="hero-content">
      <h1>{{ __('Our Services') }}</h1>
      <p>{{ __('Comprehensive landscaping solutions for every need') }}</p>
    </div>
  </section>

  <!-- Detailed Services -->
  <section class="section" id="service_list">
    <div class="detailed-services">
      @foreach($services ?? [] as $service)
        <!-- {{__($service->name)}} -->
        <div class="service-detail" id="{{__($service->name)}}_{{ $service->id }}">
          <div class="service-detail-image" style="background-image: url('{{ asset($service->image) }}')" alt="{{ $service->name }}"></div>
          <div class="service-detail-content">
            <h3>{{ __($service->name) }}</h3>
          {!! 
              collect(preg_split('/\.+/', $service->description))
                  ->map(fn($sentence) => trim($sentence))
                  ->filter()
                  ->map(fn($sentence) => '<p>' . __($sentence) . '.</p>')
                  ->implode('') 
          !!}
          <ul class="service-features">
          {!! 
              collect(preg_split('/\.+/', $service->features))
                  ->map(fn($features) => trim($features))
                  ->filter()
                  ->map(fn($features) => '<li>' . __($features) . '.</li>')
                  ->implode('') 
          !!}
            </ul>
          </div>
        </div>
    @endforeach
    </div>
  </section>
  <div class="pagination-wrapper" style="display: flex; justify-content: center;">
    {{ $services->links('vendor.pagination.tailwind') }}
  </div>
</x-app-layout>