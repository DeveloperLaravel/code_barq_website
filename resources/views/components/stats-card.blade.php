@props([
    'number',
    'label'
])

<div class="text-center p-6">
    <div class="text-3xl lg:text-4xl font-black text-white mb-2">
        {{ $number }}
    </div>
    <p class="text-blue-100 font-semibold">
        {{ $label }}
    </p>
</div>
