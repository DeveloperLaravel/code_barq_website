<div class="max-w-4xl mx-auto">
      @if ($errors->any())
    <div>
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
        <div class="bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 lg:p-12 xl:p-16 border border-white/50">
          <form   method="post" action="{{ route('contact.store') }}" class="grid md:grid-cols-2 gap-8 lg:gap-12">
            @csrf
            <div>
              <input name="name" type="text" placeholder="الاسم الكامل *" class="w-full p-6 lg:p-8 rounded-3xl border-2 border-gray-200/50 focus:border-blue-400 focus:outline-none transition-all bg-white/50 backdrop-blur-sm text-lg placeholder-gray-500 font-semibold" required />
            </div>
            <div>
              <input name="email" type="email" placeholder="البريد الإلكتروني *" class="w-full p-6 lg:p-8 rounded-3xl border-2 border-gray-200/50 focus:border-blue-400 focus:outline-none transition-all bg-white/50 backdrop-blur-sm text-lg placeholder-gray-500 font-semibold" required />
            </div>
            <div class="md:col-span-2">
              <textarea name="message" rows="6" placeholder="حدثنا عن مشروعك ومتطلباتك *" class="w-full p-6 lg:p-8 rounded-3xl border-2 border-gray-200/50 focus:border-blue-400 focus:outline-none transition-all resize-vertical bg-white/50 backdrop-blur-sm text-lg placeholder-gray-500 font-semibold" required></textarea>
            </div>
            <div class="md:col-span-2 flex flex-col sm:flex-row gap-4 pt-4">
              <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 text-white py-6 lg:py-7 px-12 rounded-3xl font-black text-xl shadow-2xl hover:shadow-3xl hover:scale-105 hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center gap-3">
                <i class="fas fa-paper-plane"></i>
                إرسال الطلب
              </button>
              {{-- <div class="flex items-center gap-4 text-sm text-gray-500 font-semibold"> --}}
                {{-- <input type="checkbox" id="terms" class="w-5 h-5 rounded border-gray-300" required> --}}
                {{-- <label for="terms" name="terms"  class="cursor-pointer hover:text-gray-700 transition-colors">موافق على الشروط</label> --}}
              {{-- </div> --}}
            </div>
          </form>
        </div>
      </div>
