<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Code Barq - الحلول الرقمية الحديثة</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'cairo': ['Cairo', 'sans-serif'],
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'bounce-slow': 'bounce 3s infinite',
            'pulse-gradient': 'pulse-gradient 2s ease-in-out infinite',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translate3d(0,0,0)' },
              '50%': { transform: 'translate3d(0,-20px,0)' },
            },
            'pulse-gradient': {
              '0%, 100%': { background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' },
              '50%': { background: 'linear-gradient(135deg, #764ba2 0%, #f093fb 100%)' },
            }
          }
        }
      }
    }
  </script>

  <style>
    body { font-family: 'Cairo', sans-serif; }
    .glass {
      backdrop-filter: blur(20px);
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .gradient-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
  </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-100 min-h-screen overflow-x-hidden">

  <!-- Floating Elements -->
  <div class="fixed top-20 right-20 w-40 h-40 bg-gradient-1 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-float z-0 hidden lg:block"></div>
  <div class="fixed bottom-20 left-20 w-52 h-52 bg-gradient-3 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-bounce-slow z-0 hidden xl:block"></div>

  <!-- Navigation -->
  <header class="fixed top-0 w-full z-50 glass backdrop-blur-xl transition-all duration-300 border-b border-white/30">
    <nav class="container mx-auto px-4 lg:px-6 py-4 flex justify-between items-center">
      <!-- Logo -->
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 gradient-1 rounded-2xl flex items-center justify-center shadow-2xl">
          <i class="fas fa-rocket text-white text-xl"></i>
        </div>
        <h1 class="text-2xl lg:text-3xl font-black bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">Code Barq</h1>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden lg:flex items-center gap-2 lg:gap-8">
        <a href="#home" class="group relative px-3 py-2 font-semibold text-gray-700 hover:text-blue-600 transition-all duration-300">
          <span>الرئيسية</span>
          <span class="absolute -bottom-1 right-0 w-0 h-0.5 bg-gradient-to-l from-blue-500 to-purple-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
        </a>
        <a href="#services" class="group relative px-3 py-2 font-semibold text-gray-700 hover:text-blue-600 transition-all duration-300">
          <span>الخدمات</span>
          <span class="absolute -bottom-1 right-0 w-0 h-0.5 bg-gradient-to-l from-blue-500 to-purple-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
        </a>
        <a href="#courses" class="group relative px-3 py-2 font-semibold text-gray-700 hover:text-blue-600 transition-all duration-300">
          <span>الدورات</span>
          <span class="absolute -bottom-1 right-0 w-0 h-0.5 bg-gradient-to-l from-blue-500 to-purple-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
        </a>
        <a href="#ads" class="group relative px-3 py-2 font-semibold text-gray-700 hover:text-blue-600 transition-all duration-300">
          <span>الإعلانات</span>
          <span class="absolute -bottom-1 right-0 w-0 h-0.5 bg-gradient-to-l from-blue-500 to-purple-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
        </a>
        <a href="#contact" class="group relative px-3 py-2 font-semibold text-gray-700 hover:text-blue-600 transition-all duration-300">
          <span>اتصل بنا</span>
          <span class="absolute -bottom-1 right-0 w-0 h-0.5 bg-gradient-to-l from-blue-500 to-purple-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-xl hover:bg-white/20 transition-all">
        <i class="fas fa-bars text-xl text-gray-700"></i>
      </button>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden glass backdrop-blur-xl border-t border-white/30 max-h-0 overflow-hidden transition-all duration-500">
      <div class="px-6 py-8 space-y-4">
        <a href="#home" class="block py-3 px-4 font-semibold text-gray-700 hover:text-blue-600 hover:bg-white/20 rounded-xl transition-all">الرئيسية</a>
        <a href="#services" class="block py-3 px-4 font-semibold text-gray-700 hover:text-blue-600 hover:bg-white/20 rounded-xl transition-all">الخدمات</a>
        <a href="#courses" class="block py-3 px-4 font-semibold text-gray-700 hover:text-blue-600 hover:bg-white/20 rounded-xl transition-all">الدورات المباشرة</a>
        <a href="#ads" class="block py-3 px-4 font-semibold text-gray-700 hover:text-blue-600 hover:bg-white/20 rounded-xl transition-all">الإعلانات الممولة</a>
        <a href="#contact" class="block py-3 px-4 font-semibold text-gray-700 hover:text-blue-600 hover:bg-white/20 rounded-xl transition-all">اتصل بنا</a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="home" class="min-h-screen flex items-center pt-24 lg:pt-32 pb-20 relative overflow-hidden">
    <div class="container mx-auto px-4 lg:px-6 text-center relative z-10">
      <div class="max-w-6xl mx-auto">
        <div class="inline-block px-6 py-3 bg-white/20 backdrop-blur-sm rounded-3xl border border-white/30 mb-8">
          <i class="fas fa-crown mr-2"></i>
          <span class="font-bold">أفضل شركة تطوير في المنطقة</span>
        </div>

        <h2 class="text-4xl sm:text-6xl lg:text-7xl xl:text-8xl font-black bg-gradient-to-r from-white via-blue-100/80 to-white bg-clip-text text-transparent mb-8 leading-tight">
          نحوّل أفكارك إلى <span class="bg-gradient-to-r from-blue-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent drop-shadow-2xl">حلول رقمية</span>
        </h2>

        <p class="text-lg sm:text-xl lg:text-2xl text-blue-100/90 mb-12 max-w-3xl mx-auto leading-relaxed">
          تطوير مواقع وتطبيقات احترافية باستخدام <span class="font-black bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">Laravel</span> و <span class="font-black bg-gradient-to-r from-white to-cyan-200 bg-clip-text text-transparent">Flutter</span>
        </p>

        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-20">
          <a href="#contact" class="group bg-white/90 backdrop-blur-sm text-blue-700 px-10 lg:px-12 py-5 rounded-3xl font-black text-lg shadow-2xl hover:shadow-3xl hover:scale-105 hover:bg-white transition-all duration-300 border border-white/30">
            <span class="flex items-center gap-3">
              ابدأ مشروعك الآن
              <i class="fas fa-rocket group-hover:translate-x-2 transition-transform duration-300"></i>
            </span>
          </a>
          <a href="#courses" class="group border-2 border-white/40 backdrop-blur-sm text-white/90 px-10 lg:px-12 py-5 rounded-3xl font-black text-lg hover:bg-white/20 hover:shadow-2xl hover:scale-105 hover:border-white/60 transition-all duration-300">
            استكشف الدورات
            <i class="fas fa-play ml-2"></i>
          </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
          <div class="text-center p-6">
            <div class="text-3xl lg:text-4xl font-black text-white mb-2">150+</div>
            <p class="text-blue-100 font-semibold">مشروع ناجح</p>
          </div>
          <div class="text-center p-6">
            <div class="text-3xl lg:text-4xl font-black text-white mb-2">50+</div>
            <p class="text-blue-100 font-semibold">عميل راضي</p>
          </div>
          <div class="text-center p-6">
            <div class="text-3xl lg:text-4xl font-black text-white mb-2">5+</div>
            <p class="text-blue-100 font-semibold">سنوات خبرة</p>
          </div>
          <div class="text-center p-6">
            <div class="text-3xl lg:text-4xl font-black text-white mb-2">24/7</div>
            <p class="text-blue-100 font-semibold">دعم مستمر</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Background Gradient -->
    <div class="absolute inset-0 bg-gradient-to-l from-blue-700/90 via-indigo-700/90 to-purple-700/90"></div>
  </section>

  <!-- Services Section -->
  <section id="services" class="py-28 lg:py-32 relative">
    <div class="container mx-auto px-4 lg:px-6">
      <div class="text-center mb-20 lg:mb-28">
        <span class="inline-block px-6 lg:px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-3xl text-sm lg:text-base mb-8 shadow-xl">
          <i class="fas fa-star mr-2"></i>خدماتنا المتميزة
        </span>
        <h3 class="text-4xl sm:text-5xl lg:text-6xl font-black bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent mb-6">ما نقدمه لك</h3>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">حلول تقنية متكاملة لنمو أعمالك الرقمية بأسرع وقت</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8 lg:gap-12">
        <!-- Service 1 -->
        <div class="group bg-white/70 backdrop-blur-sm rounded-3xl p-8 lg:p-10 shadow-2xl hover:shadow-3xl hover:-translate-y-4 transition-all duration-500 border border-white/50 hover:border-blue-200">
          <div class="w-20 h-20 lg:w-24 lg:h-24 gradient-1 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-2xl">
            <i class="fas fa-laptop-code text-2xl lg:text-3xl text-white"></i>
          </div>
          <h4 class="text-2xl lg:text-3xl font-black mb-6 text-gray-800 text-center">تطوير الويب</h4>
          <p class="text-lg text-gray-600 mb-8 text-center leading-relaxed">أنظمة متكاملة ولوحات تحكم متقدمة وواجهات API باستخدام Laravel</p>
          <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="flex items-center gap-3 text-emerald-600 font-semibold p-3 bg-emerald-50/50 rounded-xl">
              <i class="fas fa-check-circle text-lg"></i>
              <span>API RESTful</span>
            </div>
            <div class="flex items-center gap-3 text-emerald-600 font-semibold p-3 bg-emerald-50/50 rounded-xl">
              <i class="fas fa-check-circle text-lg"></i>
              <span>أمان متقدم</span>
            </div>
          </div>
        </div>

        <!-- Service 2 -->
        <div class="group bg-white/70 backdrop-blur-sm rounded-3xl p-8 lg:p-10 shadow-2xl hover:shadow-3xl hover:-translate-y-4 transition-all duration-500 border border-white/50 hover:border-cyan-200 relative overflow-hidden">
          <div class="absolute inset-0 gradient-3 opacity-20"></div>
          <div class="w-20 h-20 lg:w-24 lg:h-24 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-2xl relative z-10">
            <i class="fab fa-flutter text-2xl lg:text-3xl text-white"></i>
          </div>
          <h4 class="text-2xl lg:text-3xl font-black mb-6 text-gray-800 text-center relative z-10">تطبيقات الهاتف</h4>
          <p class="text-lg text-gray-600 mb-8 text-center leading-relaxed relative z-10">تطبيقات Android و iOS عالية الأداء باستخدام Flutter</p>
        </div>

        <!-- Service 3 -->
        <div class="group bg-white/70 backdrop-blur-sm rounded-3xl p-8 lg:p-10 shadow-2xl hover:shadow-3xl hover:-translate-y-4 transition-all duration-500 border border-white/50 hover:border-purple-200">
          <div class="w-20 h-20 lg:w-24 lg:h-24 gradient-2 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-2xl">
            <i class="fas fa-lightbulb text-2xl lg:text-3xl text-white"></i>
          </div>
          <h4 class="text-2xl lg:text-3xl font-black mb-6 text-gray-800 text-center">استشارات تقنية</h4>
          <p class="text-lg text-gray-600 mb-8 text-center leading-relaxed">استشارات احترافية لتحسين منتجاتك الرقمية وتسريع نمو أعمالك</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Courses Section -->
  <section id="courses" class="py-28 lg:py-32 bg-gradient-to-br from-blue-50/80 via-indigo-50 to-white relative">
    <div class="container mx-auto px-4 lg:px-6">
      <div class="text-center mb-20 lg:mb-28">
        <span class="inline-flex items-center gap-3 px-8 lg:px-10 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-black rounded-3xl text-lg shadow-2xl mb-8 animate-pulse-gradient">
          <i class="fas fa-video text-2xl"></i>
          تعلم معنا مباشرة
        </span>
        <h3 class="text-4xl sm:text-5xl lg:text-6xl font-black bg-gradient-to-r from-gray-800 via-blue-800 to-gray-700 bg-clip-text text-transparent mb-6">الدورات التعليمية المباشرة</h3>
        <p class="text-xl lg:text-2xl text-gray-600 max-w-3xl mx-auto leading-relaxed">دورات تفاعلية عبر البث المباشر مع تطبيق عملي ودعم مستمر</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8 lg:gap-12">
        <!-- Course 1 -->
        <div class="group bg-white rounded-3xl shadow-2xl p-8 lg:p-10 border border-blue-100/50 hover:border-blue-200/80 transition-all duration-500 hover:shadow-3xl hover:-translate-y-3 overflow-hidden">
          <div class="w-20 h-20 lg:w-24 lg:h-24 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-xl">
            <i class="fab fa-laravel text-3xl text-white"></i>
          </div>
          <h4 class="text-2xl lg:text-3xl font-black mb-4 text-gray-800 text-center">Laravel من الصفر للاحتراف</h4>
          <p class="text-gray-600 mb-8 text-center leading-relaxed">بناء مشاريع حقيقية، REST API، Authentication، Deployment</p>
          <div class="space-y-3 mb-10">
            <div class="flex items-center gap-4 p-4 bg-blue-50 rounded-2xl">
              <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
              <span class="font-semibold text-gray-800">بث مباشر أسبوعي</span>
            </div>
            <div class="flex items-center gap-4 p-4 bg-blue-50 rounded-2xl">
              <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
              <span class="font-semibold text-gray-800">تسجيلات متاحة</span>
            </div>
            <div class="flex items-center gap-4 p-4 bg-blue-50 rounded-2xl">
              <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
              <span class="font-semibold text-gray-800">دعم مباشر</span>
            </div>
          </div>
          <button class="w-full gradient-1 text-white py-4 px-8 rounded-2xl font-black text-lg shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300">
            سجل الآن <i class="fas fa-arrow-left ml-2"></i>
          </button>
        </div>

        <!-- Course 2 -->
        <div class="group bg-white rounded-3xl shadow-2xl p-8 lg:p-10 border border-cyan-100/50 hover:border-cyan-200/80 transition-all duration-500 hover:shadow-3xl hover:-translate-y-3 overflow-hidden">
          <div class="w-20 h-20 lg:w-24 lg:h-24 bg-gradient-to-r from-cyan-500 to-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-xl">
            <i class="fab fa-flutter text-3xl text-white"></i>
          </div>
          <h4 class="text-2xl lg:text-3xl font-black mb-4 text-gray-800 text-center">Flutter الاحترافي</h4>
          <p class="text-gray-600 mb-8 text-center leading-relaxed">تطوير تطبيقات حديثة باستخدام Bloc و Clean Architecture</p>
          <button class="w-full gradient-3 text-white py-4 px-8 rounded-2xl font-black text-lg shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300">
            ابدأ التعلم <i class="fas fa-arrow-left ml-2"></i>
          </button>
        </div>

        <!-- Course 3 -->
        <div class="group bg-white rounded-3xl shadow-2xl p-8 lg:p-10 border border-purple-100/50 hover:border-purple-200/80 transition-all duration-500 hover:shadow-3xl hover:-translate-y-3">
          <div class="w-20 h-20 lg:w-24 lg:h-24 gradient-2 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-all duration-500 shadow-xl">
            <i class="fas fa-video text-3xl text-white"></i>
          </div>
          <h4 class="text-2xl lg:text-3xl font-black mb-4 text-gray-800 text-center">ورش عمل مباشرة</h4>
          <p class="text-gray-600 mb-8 text-center leading-relaxed">جلسات مكثفة في Laravel، Flutter، وقواعد البيانات</p>
          <button class="w-full gradient-2 text-white py-4 px-8 rounded-2xl font-black text-lg shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300">
            احجز مقعدك <i class="fas fa-arrow-left ml-2"></i>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Ads Section -->
  <section id="ads" class="py-28 lg:py-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-blue-900/90 to-purple-900/90"></div>
    <div class="container mx-auto px-4 lg:px-6 relative z-10">
      <div class="text-center mb-20 lg:mb-28">
        <span class="inline-block px-8 lg:px-10 py-4 bg-white/20 backdrop-blur-md rounded-3xl border border-white/30 text-white font-bold text-lg lg:text-xl mb-8 shadow-2xl">
          <i class="fas fa-bullhorn mr-3"></i>حلول تسويقية متميزة
        </span>
        <h3 class="text-4xl sm:text-5xl lg:text-6xl font-black bg-gradient-to-r from-white via-blue-100 to-white bg-clip-text text-transparent mb-6 drop-shadow-2xl">إدارة الإعلانات الممولة</h3>
        <p class="text-xl lg:text-2xl text-blue-100/90 max-w-3xl mx-auto leading-relaxed">نصمم ونُدير حملات إعلانية تحقق نتائج ملموسة بأعلى عائد على الاستثمار</p>
      </div>

      <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <!-- Features -->
        <div class="space-y-6 order-2 lg:order-1">
          <div class="glass backdrop-blur-xl rounded-3xl p-8 lg:p-10 border-white/20 shadow-2xl">
            <h4 class="text-3xl font-black mb-8 text-white">ماذا نقدم لك؟</h4>
            <div class="space-y-4">
              <div class="flex items-start gap-4 p-6 bg-white/10 rounded-2xl hover:bg-white/20 transition-all group">
                <div class="w-8 h-8 bg-emerald-400/80 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                  <i class="fas fa-check text-white font-bold"></i>
                </div>
                <span class="text-lg font-semibold text-blue-100 group-hover:text-white transition-colors">إعداد حملات Meta و Google Ads</span>
              </div>
              <div class="flex items-start gap-4 p-6 bg-white/10 rounded-2xl hover:bg-white/20 transition-all group">
                <div class="w-8 h-8 bg-emerald-400/80 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                  <i class="fas fa-check text-white font-bold"></i>
                </div>
                <span class="text-lg font-semibold text-blue-100 group-hover:text-white transition-colors">استهداف دقيق للجمهور المثالي</span>
              </div>
              <div class="flex items-start gap-4 p-6 bg-white/10 rounded-2xl hover:bg-white/20 transition-all group">
                <div class="w-8 h-8 bg-emerald-400/80 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                  <i class="fas fa-check text-white font-bold"></i>
                </div>
                <span class="text-lg font-semibold text-blue-100 group-hover:text-white transition-colors">تصميم محتوى إعلاني احترافي</span>
              </div>
              <div class="flex items-start gap-4 p-6 bg-white/10 rounded-2xl hover:bg-white/20 transition-all group">
                <div class="w-8 h-8 bg-emerald-400/80 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                  <i class="fas fa-check text-white font-bold"></i>
                </div>
                <span class="text-lg font-semibold text-blue-100 group-hover:text-white transition-colors">تحليل الأداء وتحسين مستمر</span>
              </div>
            </div>
          </div>
          <a href="#contact" class="block w-full lg:w-auto bg-gradient-to-r from-white to-blue-50 text-blue-700 px-12 lg:px-16 py-6 rounded-3xl font-black text-xl shadow-2xl hover:shadow-3xl hover:scale-105 hover:bg-white transition-all duration-300 text-center">
            اطلب حملة إعلانية <i class="fas fa-bullhorn ml-3"></i>
          </a>
        </div>

        <!-- Stats -->
        <div class="order-1 lg:order-2 grid grid-cols-2 lg:grid-cols-2 gap-6 lg:gap-12 text-center p-12 lg:p-20 glass backdrop-blur-xl rounded-3xl shadow-3xl border-white/20">
          <div class="group">
            <div class="text-4xl lg:text-5xl xl:text-6xl font-black bg-gradient-to-t from-white to-blue-200 bg-clip-text text-transparent mb-4 group-hover:scale-110 transition-all">+300%</div>
            <p class="text-xl font-semibold text-blue-100">زيادة الوصول</p>
          </div>
          <div class="group">
            <div class="text-4xl lg:text-5xl xl:text-6xl font-black bg-gradient-to-t from-white to-emerald-200 bg-clip-text text-transparent mb-4 group-hover:scale-110 transition-all">+120%</div>
            <p class="text-xl font-semibold text-blue-100">نمو العملاء</p>
          </div>
          <div class="group">
            <div class="text-4xl lg:text-5xl xl:text-6xl font-black bg-gradient-to-t from-white to-purple-200 bg-clip-text text-transparent mb-4 group-hover:scale-110 transition-all">50+</div>
            <p class="text-xl font-semibold text-blue-100">حملة ناجحة</p>
          </div>
          <div class="group">
            <div class="text-4xl lg:text-5xl xl:text-6xl font-black bg-gradient-to-t from-white to-orange-200 bg-clip-text text-transparent mb-4 group-hover:scale-110 transition-all">24/7</div>
            <p class="text-xl font-semibold text-blue-100">متابعة مستمرة</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-28 lg:py-32 bg-gradient-to-b from-white to-slate-50/50">
    <div class="container mx-auto px-4 lg:px-6">
      <div class="max-w-4xl mx-auto text-center mb-20 lg:mb-28">
        <span class="inline-block px-8 lg:px-10 py-4 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-black rounded-3xl text-lg shadow-2xl mb-8">
          <i class="fas fa-envelope mr-3"></i>تواصل معنا الآن
        </span>
        <h3 class="text-4xl sm:text-5xl lg:text-6xl font-black bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent mb-6">ابدأ مشروعك معنا</h3>
        <p class="text-xl lg:text-2xl text-gray-600 max-w-3xl mx-auto leading-relaxed">جاهزون لتحويل فكرتك إلى نجاح رقمي ملموس</p>
      </div>

      <div class="max-w-4xl mx-auto">
        <div class="bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 lg:p-12 xl:p-16 border border-white/50">
          <form class="grid md:grid-cols-2 gap-8 lg:gap-12">
            <div>
              <input type="text" placeholder="الاسم الكامل *" class="w-full p-6 lg:p-8 rounded-3xl border-2 border-gray-200/50 focus:border-blue-400 focus:outline-none transition-all bg-white/50 backdrop-blur-sm text-lg placeholder-gray-500 font-semibold" required />
            </div>
            <div>
              <input type="email" placeholder="البريد الإلكتروني *" class="w-full p-6 lg:p-8 rounded-3xl border-2 border-gray-200/50 focus:border-blue-400 focus:outline-none transition-all bg-white/50 backdrop-blur-sm text-lg placeholder-gray-500 font-semibold" required />
            </div>
            <div class="md:col-span-2">
              <textarea rows="6" placeholder="حدثنا عن مشروعك ومتطلباتك *" class="w-full p-6 lg:p-8 rounded-3xl border-2 border-gray-200/50 focus:border-blue-400 focus:outline-none transition-all resize-vertical bg-white/50 backdrop-blur-sm text-lg placeholder-gray-500 font-semibold" required></textarea>
            </div>
            <div class="md:col-span-2 flex flex-col sm:flex-row gap-4 pt-4">
              <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 text-white py-6 lg:py-7 px-12 rounded-3xl font-black text-xl shadow-2xl hover:shadow-3xl hover:scale-105 hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center gap-3">
                <i class="fas fa-paper-plane"></i>
                إرسال الطلب
              </button>
              <div class="flex items-center gap-4 text-sm text-gray-500 font-semibold">
                <input type="checkbox" id="terms" class="w-5 h-5 rounded border-gray-300" required>
                <label for="terms" class="cursor-pointer hover:text-gray-700 transition-colors">موافق على الشروط</label>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="grid md:grid-cols-3 gap-8 mt-20 lg:mt-28 text-center">
        <div class="group p-8 rounded-3xl bg-gradient-to-br from-blue-500/10 to-purple-500/10 border border-blue-200/30 hover:shadow-2xl transition-all">
          <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-blue-500 to-purple-500 rounded-3xl flex items-center justify-center group-hover:scale-110 transition-all">
            <i class="fas fa-envelope text-2xl text-white"></i>
          </div>
          <h5 class="text-xl font-black mb-3 text-gray-800">البريد الإلكتروني</h5>
          <a href="mailto:info@codebarq.com" class="text-lg font-bold text-blue-600 hover:text-blue-700 transition-colors">info@codebarq.com</a>
        </div>
        <div class="group p-8 rounded-3xl bg-gradient-to-br from-emerald-500/10 to-teal-500/10 border border-emerald-200/30 hover:shadow-2xl transition-all">
          <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-3xl flex items-center justify-center group-hover:scale-110 transition-all">
            <i class="fas fa-phone text-2xl text-white"></i>
          </div>
          <h5 class="text-xl font-black mb-3 text-gray-800">الهاتف</h5>
          <a href="tel:+218XXXXXXXXX" class="text-lg font-bold text-emerald-600 hover:text-emerald-700 transition-colors">+218 XX XXX XXXX</a>
        </div>
        <div class="group p-8 rounded-3xl bg-gradient-to-br from-purple-500/10 to-pink-500/10 border border-purple-200/30 hover:shadow-2xl transition-all">
          <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl flex items-center justify-center group-hover:scale-110 transition-all">
            <i class="fas fa-clock text-2xl text-white"></i>
          </div>
          <h5 class="text-xl font-black mb-3 text-gray-800">ساعات العمل</h5>
          <p class="text-lg font-bold text-purple-600">9:00 - 22:00 يومياً</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gradient-to-r from-gray-900 via-slate-900 to-black text-white py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/3 to-purple-500/3"></div>
    <div class="container mx-auto px-4 lg:px-6 relative">
      <div class="grid md:grid-cols-4 gap-12 lg:gap-16 mb-16">
        <div class="md:col-span-2">
          <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 gradient-1 rounded-2xl flex items-center justify-center shadow-2xl">
              <i class="fas fa-rocket text-white text-xl"></i>
            </div>
            <h3 class="text-2xl lg:text-3xl font-black bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Code Barq</h3>
          </div>
          <p class="text-gray-400 text-lg leading-relaxed mb-8 max-w-md">شركة رائدة في تطوير الحلول الرقمية وتقديم الدورات التعليمية المباشرة</p>
          <div class="flex gap-4">
            <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center hover:bg-white/20 transition-all group">
              <i class="fab fa-twitter text-lg text-white group-hover:scale-110 transition-all"></i>
            </a>
            <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center hover:bg-white/20 transition-all group">
              <i class="fab fa-linkedin text-lg text-white group-hover:scale-110 transition-all"></i>
            </a>
            <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center hover:bg-white/20 transition-all group">
              <i class="fab fa-instagram text-lg text-white group-hover:scale-110 transition-all"></i>
            </a>
          </div>
        </div>
        <div>
          <h4 class="text-xl font-black mb-8 bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">الخدمات</h4>
          <ul class="space-y-4 text-gray-400">
            <li><a href="#services" class="hover:text-white transition-all font-semibold">تطوير الويب</a></li>
            <li><a href="#services" class="hover:text-white transition-all font-semibold">تطبيقات الموبايل</a></li>
            <li><a href="#ads" class="hover:text-white transition-all font-semibold">الإعلانات الممولة</a></li>
            <li><a href="#courses" class="hover:text-white transition-all font-semibold">الدورات التعليمية</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-xl font-black mb-8 bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">روابط سريعة</h4>
          <ul class="space-y-4 text-gray-400">
            <li><a href="#home" class="hover:text-white transition-all font-semibold">الرئيسية</a></li>
            <li><a href="#services" class="hover:text-white transition-all font-semibold">الخدمات</a></li>
            <li><a href="#courses" class="hover:text-white transition-all font-semibold">الدورات</a></li>
            <li><a href="#contact" class="hover:text-white transition-all font-semibold">اتصل بنا</a></li>
          </ul>
        </div>
      </div>

      <div class="border-t border-white/10 pt-12 text-center text-gray-400">
        <p class="text-lg font-semibold">© 2024 Code Barq. جميع الحقوق محفوظة | صُنع بحب في ليبيا 🇱🇾</p>
      </div>
    </div>
  </footer>

  <script>
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuBtn.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.contains('max-h-screen');
      if (isOpen) {
        mobileMenu.classList.remove('max-h-screen');
        mobileMenu.classList.add('max-h-0');
        mobileMenuBtn.innerHTML = '<i class="fas fa-bars text-xl text-gray-700"></i>';
      } else {
        mobileMenu.classList.remove('max-h-0');
        mobileMenu.classList.add('max-h-screen');
        mobileMenuBtn.innerHTML = '<i class="fas fa-times text-xl text-gray-700"></i>';
      }
    });

    // Smooth Scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
          // Close mobile menu if open
          mobileMenu.classList.remove('max-h-screen');
          mobileMenu.classList.add('max-h-0');
          mobileMenuBtn.innerHTML = '<i class="fas fa-bars text-xl text-gray-700"></i>';
        }
      });
    });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const header = document.querySelector('header');
      if (window.scrollY > 100) {
        header.style.background = 'rgba(255, 255, 255, 0.95)';
        header.style.backdropFilter = 'blur(25px)';
      } else {
        header.style.background = 'rgba(255, 255, 255, 0.1)';
        header.style.backdropFilter = 'blur(20px)';
      }
    });

    // Form submission
    document.querySelector('form').addEventListener('submit', function(e) {
      e.preventDefault();
      // Add your form submission logic here
      alert('تم إرسال طلبك بنجاح! سنتواصل معك قريباً 🎉');
    });

    // Intersection Observer for animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-fadeInUp');
        }
      });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.group, [class*="shadow"]').forEach(el => {
      observer.observe(el);
    });
  </script>

  <style>
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translate3d(0, 50px, 0);
      }
      to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
      }
    }
    .animate-fadeInUp {
      animation: fadeInUp 0.8s ease-out forwards;
    }
  </style>
</body>
</html>
