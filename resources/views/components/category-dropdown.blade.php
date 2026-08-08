@props(['categories','currentCategory'])
<div class="dropdown">
  <button class="btn btn-outline-primary dropdown-toggle w-100" 
          type="button" id="dropdownMenuButton1"
          data-bs-toggle="dropdown" aria-expanded="false">
    {{ isset($currentCategory) ? $currentCategory->name : 'Filter By Category' }}
  </button>
  <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton1">
    <li><a class="dropdown-item" href="/">All</a></li>
    @foreach ($categories as $category)
      <li>
        <a class="dropdown-item" 
           href="/?category={{ $category->slug }}{{ request('search') ? '&search='.request('search') : '' }}{{ request('author') ? '&author='.request('author') : '' }}">
          {{ $category->name }}
        </a>
      </li>
    @endforeach
  </ul>
</div>