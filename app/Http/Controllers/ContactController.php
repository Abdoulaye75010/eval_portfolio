<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Traite la soumission du formulaire de contact.
     * Retourne du JSON pour être utilisé avec fetch() depuis le JS.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        // Envoi d'e-mail (journalisé en local, car MAIL_MAILER=log dans .env)
        Mail::raw(
            "Nom : {$validated['name']}\n"
            . "E-mail : {$validated['email']}\n"
            . "Sujet : " . ($validated['subject'] ?? '—') . "\n\n"
            . $validated['message'],
            function ($message) use ($validated) {
                $message
                    ->to(config('mail.from.address'))
                    ->subject('[Portfolio] ' . ($validated['subject'] ?: 'Nouveau message de ' . $validated['name']))
                    ->replyTo($validated['email'], $validated['name']);
            }
        );

        return response()->json([
            'success' => true,
            'message' => __('app.contact_success'),
        ]);
    }
}
