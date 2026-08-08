@props(['blog'])
{{-- <div class="card">
            <img
              src='{{ asset("storage/$blog->thumbnail") }}'
              class="card-img-top"
              alt="..."
            />
            <div class="card-body">
              <h3 class="card-title">{{ $blog->title }}</h3>
              <p class="fs-6 text-secondary">
                <a href="/?author={{ $blog->author->username }}">{{ $blog->author->name }}</a>
                <span> - {{ $blog->created_at->diffForHumans() }}</span>
              </p>
              <div class="tags my-3">
               <a href="/?category={{ $blog->category->slug }}">
                 <span class="badge bg-primary">{{ $blog->category->name }}</span>
               </a>
                
              </div>
              <p class="card-text">
               {{ $blog->intro }}
              </p>
              <a href="/blogs/{{ $blog->slug }}" class="btn btn-primary">Read More</a>
            </div>
          </div> --}}
      
      <div class="card shadow h-100">
     
        <img
    src="{{ asset('storage/' . $blog->thumbnail) }}"
    class="card-img-top"
    alt="{{ $blog->title }}"
>
        <div class="card-body">
          <small class="text-muted">{{ $blog->created_at->diffForHumans() }}</small>
          <h5 class="card-title mt-2">{{ $blog->title }}</h5>
          <p class="card-text">
          {{ $blog->intro }}
          </p>
          <span class="badge bg-warning text-dark">{{ $blog->category->name }}</span>
           <div class=" mt-3">
             <a href="/blogs/{{ $blog->slug }}" class="btn btn-primary   d-block">Read More</a>
           </div>
        </div>
      </div>
  

   

   
