@props(['blogs'])
<x-admin-layout>
  <h3 class="text-center mb-4">Blogs</h3>

  <x-card-wrapper>
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Title</th>
          <th scope="col">Intro</th>
          <th scope="col" colspan="2" class="text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($blogs as $index => $blog)
          <tr>
            <th scope="row">{{ $index + 1 }}</th>
            <td>
              <a href="/blogs/{{ $blog->slug }}" target="_blank" class="text-decoration-none fw-semibold">
                {{ $blog->title }}
              </a>
            </td>
            <td class="text-muted">{{ Str::limit($blog->intro, 80) }}</td>
            <td class="text-center">
              <a href="/admin/blogs/{{ $blog->slug }}/edit" class="btn btn-sm btn-warning">
                Edit
              </a>
            </td>
            <td class="text-center">
              <form action="/admin/blogs/{{ $blog->slug }}/delete" method="post" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" 
                        onclick="return confirm('Are you sure you want to delete this blog?')">
                  Delete
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </x-card-wrapper>

  <!-- Pagination -->
  <div class="d-flex justify-content-center mt-4">
    {{ $blogs->links() }}
  </div>
</x-admin-layout>
