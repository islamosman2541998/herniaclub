<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Contact form (JSON for the Ajax form, redirect back otherwise). */
class FormController extends Controller
{
    public function contact(Request $request)
    {
        abort_unless(setting('contact_form_enabled', true), 404);

        // Honeypot: bots fill the hidden field; pretend it worked.
        if ($request->filled('website')) {
            return $this->ok($request, tsetting('contact_success_message', __('site.contact_sent')));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:filter', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s٠-٩]{6,30}$/u'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
            'source_url' => ['nullable', 'string', 'max:255'],
        ], [], [
            'name' => __('site.name'), 'email' => __('site.email'), 'phone' => __('site.phone'), 'message' => __('site.message'),
        ]);

        $message = Message::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'locale' => app()->getLocale(),
            'source_url' => mb_substr((string) ($data['source_url'] ?? $request->headers->get('referer')), 0, 255),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        if (setting('contact_notify_enabled') && ($to = setting('contact_notify_email'))) {
            try {
                Mail::raw(__('site.contact_mail', [
                    'name' => $message->name, 'phone' => $message->phone, 'email' => $message->email, 'message' => $message->message,
                ]), fn ($m) => $m->to($to)->replyTo($message->email, $message->name)->subject(__('site.contact_mail_subject')));
            } catch (\Throwable $e) {
                Log::warning('Contact mail failed: '.$e->getMessage());
            }
        }

        return $this->ok($request, tsetting('contact_success_message', __('site.contact_sent')));
    }

    protected function ok(Request $request, string $message)
    {
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $message])
            : back()->with('site_success', $message);
    }
}
