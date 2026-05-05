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
