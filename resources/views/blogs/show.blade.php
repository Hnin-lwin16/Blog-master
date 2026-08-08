<x-layout>
  <!-- Blog Detail -->
  <div class="container my-5">
    <!-- Blog Header -->
    <div class="mb-4 border-bottom pb-3">
      <h1 class="fw-bold">{{ $blog->title }}</h1>
      <div class="d-flex align-items-center mt-2">
        <img src="{{ $blog->author->avatar }}" 
             alt="{{ $blog->author->name }}" 
             class="rounded-circle me-2 shadow-sm" 
             width="40" height="40">
        <div>
          <small class="text-muted">
            By <a href="/?author={{ $blog->author->username }}" class="text-decoration-none">
              {{ $blog->author->name }}
            </a> • Last updated {{ $blog->updated_at->format('F d, Y') }}
          </small>
        </div>
      </div>
    </div>

    <!-- Blog Hero Image -->
    <div class="mb-4">
      <img src="{{ asset('storage/' . $blog->thumbnail) }}" 
           class="img-fluid rounded shadow" 
           alt="{{ $blog->title }}">
    </div>

    <!-- Blog Meta -->
    <div class="mb-3">
      <span class="badge bg-warning text-dark me-2">
        <a href="/?category={{ $blog->category->slug }}" class="text-dark text-decoration-none">
          {{ $blog->category->name }}
        </a>
      </span>
      <small class="text-secondary">
        Posted {{ $blog->created_at->diffForHumans() }}
      </small>
    </div>

    <!-- Blog Content -->
    <div class="blog-content lh-lg">
      {!! $blog->body !!}
    </div>

    <!-- Subscription -->
    <div class="mt-4">
      <form action="/blogs/{{ $blog->slug }}/subscribtion" method="post">
        @csrf
        @auth
          @if (auth()->user()->isSubscribed($blog))
            <button class="btn btn-danger">Unsubscribe</button>
          @else
            <button class="btn btn-warning">Subscribe</button>
          @endif
        @endauth
      </form>
    </div>

    <!-- Comments Section -->
    <div class="mt-5">
      <x-comment-form :blog="$blog"/>
    </div>

    @if ($blog->comments->count())
      <x-comments :comments="$blog->comments()->latest()->paginate(3)" />
    @endif

    <!-- Related Blogs -->
    <div class="mt-5">
      <x-blogs_you_may_like :randomBlogs="$randomBlogs" />
    </div>
  </div>
</x-layout>
