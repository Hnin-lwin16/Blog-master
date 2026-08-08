@props(['categories'])
<x-admin-layout>
    <h1 class=" my-3 text-center">Blog Edit Form</h1>
        <x-card-wrapper>
            <form enctype="multipart/form-data" action="/admin/categories/{{ $category->slug }}/update" method="post">
                 @csrf
                 @method('patch')
                 <x-form.input name="name" value="{{ $category->name }}"/>
            <x-form.input name="slug" value="{{ $category->slug }}"/>
           
                
            
            <div class=" d-flex justify-content-start mt-3">
                <button type="submit" class="btn btn-primary">
                    Submit
                </button>
            </div>
            </form>
        </x-card-wrapper>
    
</x-admin-layout>