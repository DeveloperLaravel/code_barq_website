@props([
    'title',
    'subtitle',
    'badge',
])

<section id="home" class="min-h-screen flex items-center pt-24 lg:pt-32 pb-20 relative overflow-hidden">

    {{-- Background --}}
    <div class="absolute inset-0 bg-gradient-to-l from-blue-700/90 via-indigo-700/90 to-purple-700/90"></div>

    <div class="container mx-auto px-4 lg:px-6 text-center relative z-10">

        <div class="max-w-6xl mx-auto">

            {{-- Badge --}}
            <div class="inline-block px-6 py-3 bg-white/20 backdrop-blur-sm rounded-3xl border border-white/30 mb-8">
                <i class="fas fa-crown mr-2"></i>
                <span class="font-bold">{{ $badge }}</span>
            </div>

            {{-- Title --}}
            <h2 class="text-4xl sm:text-6xl lg:text-7xl xl:text-8xl font-black bg-gradient-to-r from-white via-blue-100/80 to-white bg-clip-text text-transparent mb-8 leading-tight">
                {!! $title !!}
            </h2>

            {{-- Subtitle --}}
            <p class="text-lg sm:text-xl lg:text-2xl text-blue-100/90 mb-12 max-w-3xl mx-auto leading-relaxed">
                {!! $subtitle !!}
            </p>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-20">

                <a href="{{ route('filament.admin.auth.login') }}"
                   class="group bg-white/90 backdrop-blur-sm text-blue-700 px-10 lg:px-12 py-5 rounded-3xl font-black text-lg shadow-2xl hover:scale-105 transition-all">

                    <span class="flex items-center gap-3">
                        ابدأ مشروعك الآن
                        <i class="fas fa-rocket group-hover:translate-x-2 transition-transform"></i>
                    </span>

                </a>

                <a href="{{ route('filament.admin.auth.login') }}"
                   class="group border-2 border-white/40 text-white px-10 lg:px-12 py-5 rounded-3xl font-black text-lg hover:bg-white/20 transition-all">

                    استكشف الدورات
                    <i class="fas fa-play ml-2"></i>

                </a>

            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

                <x-stats-card number="150+" label="مشروع ناجح" />
                <x-stats-card number="50+" label="عميل راضي" />
                <x-stats-card number="5+" label="سنوات خبرة" />
                <x-stats-card number="24/7" label="دعم مستمر" />

            </div>

        </div>

    </div>

</section>
