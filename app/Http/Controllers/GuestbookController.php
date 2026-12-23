<?php

namespace App\Http\Controllers;

use App\Models\GuestbookEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GuestbookController extends Controller
{
    public function index(Request $request): Response
    {
        $locale = $request->routeIs('en.*') ? 'en' : 'es';

        $entries = GuestbookEntry::query()
            ->where('is_approved', true)
            ->where('is_private', false)
            ->latest('id')
            ->simplePaginate(20);

        return response()->view('guestbook.index', [
            'entries' => $entries,
            'locale' => $locale,
            'spanishUrl' => route('guestbook.index'),
            'englishUrl' => route('en.guestbook.index'),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request): RedirectResponse
    {
        $locale = $request->routeIs('en.*') ? 'en' : 'es';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:1000'],
            'website' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'is_private' => ['sometimes', 'boolean'],
            'company' => ['prohibited'],
        ], $locale === 'es' ? [
            'name.required' => 'Escribe tu nombre o alias.',
            'message.required' => 'Escribe un mensaje.',
            'string' => 'El campo debe ser texto.',
            'name.max' => 'El nombre no debe superar los 50 caracteres.',
            'message.max' => 'El mensaje no debe superar los 1000 caracteres.',
            'website.max' => 'La URL no debe superar los 255 caracteres.',
            'website.url' => 'Escribe una URL válida que comience con http:// o https://.',
            'is_private.boolean' => 'La opción de privacidad no es válida.',
            'company.prohibited' => 'No se pudo enviar el mensaje.',
        ] : []);

        $entry = GuestbookEntry::create([
            'name' => $validated['name'],
            'message' => $validated['message'],
            'website' => $validated['website'] ?? null,
            'is_private' => (bool) ($validated['is_private'] ?? false),
        ]);

        return redirect()
            ->route($locale === 'en' ? 'en.guestbook.index' : 'guestbook.index')
            ->with('guestbook_status', $entry->is_private ? 'private' : 'pending');
    }
}
