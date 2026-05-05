<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactSubmitted;
class ContactService
{
public function create(array $data): Contact
    {
        try {
            $contact = Contact::create($data);

            // إرسال إشعار البريد الإلكتروني (اختياري)
            // $this->sendNotificationEmail($data);

            Log::info('Contact form submitted successfully', ['contact_id' => $contact->id]);

            return $contact;
        } catch (\Exception $e) {
            Log::error('Failed to create contact: ' . $e->getMessage(), $data);
            throw $e;
        }
    }

    //   private function sendNotificationEmail(array $data)
    // {
    //     try {
    //        Mail::to(config('app.admin_email'))
    //     ->queue(new ContactSubmitted($contact));
    //     } catch (\Exception $e) {
    //         Log::warning('Failed to send contact email: ' . $e->getMessage());
    //     }
    // }

}
