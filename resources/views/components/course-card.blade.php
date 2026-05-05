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
          <a href="https://www.youtube.com/feed/you" target="_blank"
   class="block text-center w-full gradient-1 text-white py-4 px-8 rounded-2xl font-black text-lg shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300">
    سجل الآن <i class="fas fa-arrow-left ml-2"></i>
</a>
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
          <button onclick="openModal()" class="w-full gradient-2 text-white py-4 px-8 rounded-2xl font-black text-lg shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300">
            احجز مقعدك <i class="fas fa-arrow-left ml-2"></i>
          </button>
          <div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl w-full max-w-md">
        <h3 class="text-xl font-bold mb-4">حجز ورشة</h3>

        <form method="POST" action="{{ route('contact.store') }}">
            @csrf
            <input type="text" name="name" placeholder="اسمك" class="w-full mb-3 p-3 border rounded">
            <input type="email" name="email" placeholder="إيميلك" class="w-full mb-3 p-3 border rounded">

            <button class="bg-blue-600 text-white w-full py-3 rounded">
                تأكيد الحجز
            </button>
        </form>
    </div>
</div>

        </div>
      </div>
    </div>
  </section>
