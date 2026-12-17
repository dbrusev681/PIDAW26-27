@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
])

<div>
    @if($label)
        <label for="{{ $name }}"
               class="mt-4 block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'mt-1 block w-full rounded-md border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500'
        ]) }}
    >

        @foreach($options as $value => $text)
            <option value="{{ $value }}"
                @selected(old($name, $selected) == $value)>
                {{ $text }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>