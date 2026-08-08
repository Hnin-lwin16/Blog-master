<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="/">TechNova</a>

    <!-- Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav links -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="/#home" class="nav-link">Home</a>
        </li>
      
        <li class="nav-item">
          <a href="/#blogs" class="nav-link">Blogs</a>
        </li>

        @guest
          <li class="nav-item">
            <a href="/register" class="nav-link">Register</a>
          </li>
          <li class="nav-item">
            <a href="/login" class="nav-link">Login</a>
          </li>
        @else
          @can('admin')
            <li class="nav-item">
              <a href="/admin/blogs" class="nav-link">Dashboard</a>
            </li>
          @endcan

          <!-- User dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <img src="{{ auth()->user()->avatar }}" 
                   width="32" height="32" 
                   class="rounded-circle me-2 border border-light" 
                   alt="{{ auth()->user()->name }}">
              {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li>
                <form action="/logout" method="post">
                  @csrf
                  <button type="submit" class="dropdown-item">Logout</button>
                </form>
              </li>
            </ul>
          </li>
        @endguest

      
      </ul>
    </div>
  </div>
</nav>
