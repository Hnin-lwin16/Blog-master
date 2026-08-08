@props(['blogs'])
<section class="container my-5" id="blogs">
  <!-- Section Title -->
  <h1 class="display-5 fw-bold text-center mb-4">Blogs</h1>

  <!-- Filter + Search Row -->
  <div class="row justify-content-center mb-4">
    <div class="col-md-4 mb-2">
      <!-- Category Dropdown -->
      <x-category-dropdown/>
    </div>
    <div class="col-md-6 mb-2">
      <!-- Search Form -->
      <form action="" method="GET">
        <div class="input-group">
          <input name="search" type="text" value="{{ request('search') }}" 
                 class="form-control" placeholder="Search Blogs..." autocomplete="off">
          @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
          @endif
          @if (request('author'))
            <input type="hidden" name="author" value="{{ request('author') }}">
          @endif
          <button class="btn btn-primary" type="submit">Search</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Blog Cards -->
  <div class="row">
    @forelse ($blogs as $blog)
      <div class="col-md-4 mb-4">
        <x-blog-card :blog="$blog" />
      </div>
    @empty
      <p class="text-center text-muted">No Blog Found</p>
    @endforelse
  </div>

  <!-- Pagination -->
  <div class="d-flex justify-content-center mt-4">
    {{ $blogs->links() }}
  </div>
</section>