@props(['categories'])
<x-admin-layout>
  <h3 class="text-center mb-4">Blogs</h3>

  <x-card-wrapper>
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Name</th>
         <th scope="col">Slug</th>
          <th scope="col" colspan="2" class="text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($categories as $index => $category)
          <tr>
            <th scope="row">{{ $index + 1 }}</th>
            <td>
            
                {{ $category->name }}
              
            </td>
            <td>
            
                {{ $category->slug }}
              
            </td>
          
            <td class="text-center">
              <a href="/admin/categories/{{ $category->slug }}/edit" class="btn btn-sm btn-warning">
                Edit
              </a>
            </td>
            <td class="text-center">
              <form action="/admin/categories/{{ $category->slug }}/delete" method="post" class="d-inline">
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
    {{ $categories->links() }}
  </div>
</x-admin-layout>
