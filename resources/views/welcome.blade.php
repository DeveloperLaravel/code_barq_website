<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Code Barq - الحلول الرقمية الحديثة</title>
  {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-100 min-h-screen overflow-x-hidden">

  <!-- Floating Elements -->
  <div class="fixed top-20 right-20 w-40 h-40 bg-gradient-1 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-float z-0 hidden lg:block"></div>
  <div class="fixed bottom-20 left-20 w-52 h-52 bg-gradient-3 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-bounce-slow z-0 hidden xl:block"></div>

  <!-- Navigation -->
  <header class="fixed top-0 w-full z-50 glass backdrop-blur-xl transition-all duration-300 border-b border-white/30">
    <nav class="container mx-auto px-4 lg:px-6 py-4 flex justify-between items-center">


         <!-- القائمة -->


      <!-- Logo -->

      <div class="flex items-center gap-3">
        <div class="w-12 h-12 gradient-1 rounded-2xl flex items-center justify-center shadow-2xl">
          {{-- <i class="fas fa-rocket text-white text-xl"></i> --}}
        <img src="{{ asset('images/2.png') }}" alt="Logo" class="text-white text-xl">

        </div>
        <h1 class="text-2xl lg:text-3xl font-black bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">Code Barq</h1>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden lg:flex items-center gap-2 lg:gap-8">
        <a href="#home" class="group relative px-3 py-2 font-semibold text-gray-700 hover:text-blue-600 transition-all duration-300">
          {{-- <span>{{ __(arbic.heading) }}</span> --}}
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
 <x-hero-section
    badge="أفضل شركة تطوير في المنطقة"
    title='نحوّل أفكارك إلى <span class="text-blue-300">حلول رقمية</span>'
    subtitle='تطوير مواقع وتطبيقات احترافية باستخدام <b>Laravel</b> و <b>Flutter</b>'
/>

  <!-- Services Section -->
<x-services-section />

  <!-- Courses Section -->
 <x-course-card />

  <!-- Ads Section -->
 <x-ads-section />

  <!-- Contact Section -->
<x-contact-section />

<x-footer
    brand="Code Barq"
    :socials="[
        ['link' => 'https://facebook.com', 'icon' => 'fab fa-facebook'],
        ['link' => 'https://github.com', 'icon' => 'fab fa-github'],
        ['link' => 'https://youtube.com', 'icon' => 'fab fa-youtube'],
    ]"
    :services="[
        ['name' => 'تطوير الويب', 'link' => '#services'],
        ['name' => 'تطبيقات الموبايل', 'link' => '#services'],
        ['name' => 'الإعلانات', 'link' => '#ads'],
        ['name' => 'الدورات', 'link' => '#courses'],
    ]"
    :links="[
        ['name' => 'الرئيسية', 'url' => '#home'],
        ['name' => 'الخدمات', 'url' => '#services'],
        ['name' => 'الدورات', 'url' => '#courses'],
        ['name' => 'اتصل بنا', 'url' => '#contact'],
    ]"
/>


<script>
function openModal(){
    document.getElementById('modal').classList.remove('hidden');
}
</script>
  <script>
let count = 0;
let target = 300;
let speed = 10;

let interval = setInterval(() => {
  count++;
  document.getElementById('counteres').innerText = count;

  if(count >= target) clearInterval(interval);
}, speed);
</script>
<script>
    const now = new Date();
    const hours = now.getHours();

    const status = document.getElementById('status');

    if (hours >= 9 && hours < 22) {
        status.innerText = "🟢 مفتوح الآن";
        status.classList.remove('bg-gray-200', 'text-gray-700');
        status.classList.add('bg-green-100', 'text-green-700');
    } else {
        status.innerText = "🔴 مغلق الآن";
        status.classList.remove('bg-gray-200', 'text-gray-700');
        status.classList.add('bg-red-100', 'text-red-700');
    }
</script>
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
