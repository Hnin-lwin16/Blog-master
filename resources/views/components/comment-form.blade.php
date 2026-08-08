@props(['blog'])

@auth
<section class="container my-5">
  <div class="col-md-8 mx-auto">
    <x-card-wrapper>
      <h5 class="mb-4">Leave a Comment</h5>
      <form method="POST" action="/blogs/{{ $blog->slug }}/comments">
        @csrf

        <!-- Textarea -->
        <div class="mb-3">
          <label for="commentBody" class="form-label">Your Comment</label>
          <textarea 
            name="body" 
            id="commentBody" 
            class="form-control rounded-3 shadow-sm" 
            rows="5" 
            placeholder="Say something..." 
            required></textarea>
          <x-error name="body"/>
        </div>

        <!-- Submit Button -->
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-send me-1"></i> Submit
          </button>
        </div>
      </form>
    </x-card-wrapper>
  </div>
</section>
@else
  <p class="text-center mt-4">
    Please <a href="/login" class="fw-bold text-decoration-none">login</a> to participate in this discussion.
  </p>
@endauth
