@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-400">{{ $label }} @if($required)<span class="text-red-500">*</span>@endif</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}" {{ $required ? 'required' : '' }}
           {{ $attributes->merge(['class' => 'w-full px-4 py-2 bg-gray-900 text-white rounded-md border border-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50']) }}>
    @error($name)
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>
