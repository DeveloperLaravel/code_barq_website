<section id="services" class="py-28 lg:py-32 relative">

    <div class="container mx-auto px-4 lg:px-6">

        {{-- Header --}}
        <div class="text-center mb-20 lg:mb-28">

            <span class="inline-block px-6 lg:px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-3xl text-sm lg:text-base mb-8 shadow-xl">
                <i class="fas fa-star mr-2"></i>
                خدماتنا المتميزة
            </span>

            <h3 class="text-4xl sm:text-5xl lg:text-6xl font-black bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent mb-6">
                ما نقدمه لك
            </h3>

            <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                حلول تقنية متكاملة لنمو أعمالك الرقمية بأسرع وقت
            </p>

        </div>

        {{-- Grid --}}
        <div class="grid md:grid-cols-3 gap-8 lg:gap-12">

            {{-- Service 1 --}}
            <x-service-card
                icon="fas fa-laptop-code"
                title="تطوير الويب"
                description="أنظمة متكاملة ولوحات تحكم متقدمة وواجهات API باستخدام Laravel"
                :features="['API RESTful', 'أمان متقدم']"
                gradient="gradient-1"
            />

            {{-- Service 2 --}}
            <x-service-card
                icon="fab fa-flutter"
                title="تطبيقات الهاتف"
                description="تطبيقات Android و iOS عالية الأداء باستخدام Flutter"
                gradient="bg-gradient-to-r from-cyan-500 to-blue-500"
            />

            {{-- Service 3 --}}
            <x-service-card
                icon="fas fa-lightbulb"
                title="استشارات تقنية"
                description="استشارات احترافية لتحسين منتجاتك الرقمية وتسريع نمو أعمالك"
                gradient="gradient-2"
            />

        </div>

    </div>

</section>
