@props(['name', 'value' => ''])

<x-form.input-wrapper>
    <x-form.label :name="$name"/>

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        class="form-control"
        rows="6"
    >{{ old($name, $value) }}</textarea>

    <x-error :name="$name"/>
</x-form.input-wrapper>