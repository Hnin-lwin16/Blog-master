@props(['comments'])

<section class="container my-5">
  <div class="col-md-8 mx-auto">
    <h5 class="mb-4 text-secondary">
      Comments ({{ $comments->count() }})
    </h5>

    @forelse ($comments as $comment)
      <div class="card mb-3 shadow-sm border-0">
        <div class="card-body">
          <!-- Author + Date -->
          <div class="d-flex align-items-center mb-2">
            <img src="{{ $comment->author->avatar ?? '/default-avatar.png' }}" 
                 alt="{{ $comment->author->name }}" 
                 class="rounded-circle me-2" 
                 width="40" height="40">
            <div>
              <strong>{{ $comment->author->name }}</strong><br>
              <small class="text-muted">
                {{ $comment->created_at->diffForHumans() }}
              </small>
            </div>
          </div>

          <!-- Comment Body -->
          <p class="mb-0 text-dark">
            {{ $comment->body }}
          </p>
        </div>
      </div>
    @empty
      <p class="text-center text-muted">No comments yet. Be the first to share your thoughts!</p>
    @endforelse

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
      {{ $comments->links() }}
    </div>
  </div>
</section>
