<x-layout>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <aside class="col-md-3 col-lg-2 bg-light border-end vh-100 p-3 shadow-sm">
        <h5 class="fw-bold mb-4">Admin Panel</h5>

        <!-- Blog Section -->
        <div class="mb-4">
          <h6 class="text-uppercase text-muted small fw-bold">Blogs</h6>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">
              <a href="/admin/blogs" class="text-decoration-none">All Blogs</a>
            </li>
            <li class="list-group-item">
              <a href="/admin/blogs/create" class="text-decoration-none">Create Blog</a>
            </li>
          </ul>
        </div>

        <!-- Category Section -->
        <div>
          <h6 class="text-uppercase text-muted small fw-bold">Categories</h6>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">
              <a href="/admin/categories" class="text-decoration-none">All Categories</a>
            </li>
            <li class="list-group-item">
              <a href="/admin/categories/create" class="text-decoration-none">Create Category</a>
            </li>
          </ul>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="col-md-9 col-lg-10 px-4 py-4">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            {{ $slot }}
          </div>
        </div>
      </main>
    </div>
  </div>
</x-layout>
