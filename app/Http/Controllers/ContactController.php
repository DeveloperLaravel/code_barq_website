<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class ContactController extends Controller
{
     protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        try {
            $this->contactService->create($validated);

            return $request->expectsJson()
                ? response()->json(['message' => 'تم إرسال طلبك بنجاح'], 201)
                : back()->with('success', 'تم إرسال طلبك بنجاح');

        } catch (\Exception $e) {
            return $request->expectsJson()
                ? response()->json(['message' => 'حدث خطأ في إرسال الطلب'], 500)
                : back()->with('error', 'حدث خطأ في إرسال الطلب، حاول مرة أخرى');
        }
    }
}
