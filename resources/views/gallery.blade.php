<x-app-layout title="gallery">
    <section class="gallery-hero">
    <div class="hero-content">
      <h1>Our Gallery</h1>
      <p>See the transformations we've created</p>
    </div>
  </section>

  <!-- Gallery Grid -->
  <section class="section">
    <div class="section-header">
      <h2>Projects</h2>
      <p>Browse through our portfolio of completed landscaping projects</p>
    </div>
    <div class="gallery-grid">
      @foreach ($projects as $project)
        <div class="gallery-item">
          <img src="{{ $project->files->first()?->path }} alt="{{__($project->title)}}">
          <div class="gallery-overlay">
            <h3>{{__($project->title)}}</h3>
            <p>{{__($project->description)}}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>
  <div class="pagination-wrapper" style="display: flex; justify-content: center;">
    {{ $projects->links('vendor.pagination.tailwind') }}
  </div>
</x-app-layout>