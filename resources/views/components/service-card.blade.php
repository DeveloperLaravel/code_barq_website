@props([
    'icon',
    'title',
    'description',
    'features' => null,
    'gradient' => 'bg-gradient-to-r from-blue-500 to-purple-500'
])

<div class="group bg-white/70 backdrop-blur-sm rounded-3xl p-8 lg:p-10 shadow-2xl hover:-translate-y-4 transition-all duration-500 border border-white/50 hover:border-blue-200">

    {{-- Icon --}}
    <div class="w-20 h-20 lg:w-24 lg:h-24 {{ $gradient }} rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-2xl">
        <i class="{{ $icon }} text-2xl lg:text-3xl text-white"></i>
    </div>

    {{-- Title --}}
    <h4 class="text-2xl lg:text-3xl font-black mb-6 text-gray-800 text-center">
        {{ $title }}
    </h4>

    {{-- Description --}}
    <p class="text-lg text-gray-600 mb-8 text-center leading-relaxed">
        {{ $description }}
    </p>

    {{-- Features --}}
    @if($features)
        <div class="grid grid-cols-2 gap-4 mb-8">
            @foreach($features as $feature)
                <div class="flex items-center gap-3 text-emerald-600 font-semibold p-3 bg-emerald-50/50 rounded-xl">
                    <i class="fas fa-check-circle text-lg"></i>
                    <span>{{ $feature }}</span>
                </div>
            @endforeach
        </div>
    @endif

</div>
