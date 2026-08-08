@props(['categories'])
<x-admin-layout>
  <h1 class="my-4 text-center fw-bold">Create New Blog</h1>

  <x-card-wrapper>
    <form enctype="multipart/form-data" action="/admin/blogs/store" method="post" class="p-3">
      @csrf

      <!-- Title -->
      <x-form.input name="title" class="mb-3"/>

      <!-- Slug -->
      <x-form.input name="slug" class="mb-3"/>

      <!-- Intro -->
      <x-form.input name="intro" class="mb-3"/>

      <!-- Body -->
      <x-form.textarea name="body" class="mb-3"/>

      <!-- Thumbnail -->
      <x-form.input name="thumbnail" type="file" class="mb-3"/>

      <!-- Category -->
      <x-form.input-wrapper class="mb-3">
        <x-form.label name="category"/>
        <select name="category_id" class="form-select" id="category">
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ $category->id == old('category_id') ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
        <x-error name="category_id"/>
      </x-form.input-wrapper>

      <!-- Submit -->
      <div class="d-flex justify-content-start mt-4">
        <button type="submit" class="btn btn-primary px-4">
          Submit
        </button>
      </div>
    </form>
  </x-card-wrapper>
</x-admin-layout>
