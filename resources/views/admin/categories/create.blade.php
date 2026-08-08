
<x-admin-layout>
  <h1 class="my-4 text-center fw-bold">Create New Category</h1>

  <x-card-wrapper>
    <form enctype="multipart/form-data" action="/admin/categories/store" method="post" class="p-3">
      @csrf

      <!-- Title -->
      <x-form.input name="name" class="mb-3"/>

      <!-- Slug -->
      <x-form.input name="slug" class="mb-3"/>

      <!-- Intro -->
     

      <!-- Submit -->
      <div class="d-flex justify-content-start mt-4">
        <button type="submit" class="btn btn-primary px-4">
          Submit
        </button>
      </div>
    </form>
  </x-card-wrapper>
</x-admin-layout>
