@extends('layout.app')

@section('title', ($locale === 'en' ? 'Guestbook' : 'Libro de visitas') . ' | Viva el metal')

@section('content')
    <section class="guestbook">
        <h1>{{ $locale === 'en' ? 'Guestbook' : 'Libro de visitas' }}</h1>

        @if (session('guestbook_status') === 'private')
            <p role="status">{{ $locale === 'en' ? 'Your private message was sent to the webmaster.' : 'Tu mensaje privado fue enviado al webmaster.' }}</p>
        @elseif (session('guestbook_status') === 'pending')
            <p role="status">{{ $locale === 'en' ? 'Thanks for signing! Your message is awaiting approval.' : '¡Gracias por firmar! Tu mensaje está pendiente de aprobación.' }}</p>
        @endif

        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="guestbook-entries">
            @forelse ($entries as $entry)
                <div class="guestbook-entry">
                    <p>
                        <strong>{{ $entry->name }}</strong>
                        <time datetime="{{ $entry->created_at->toIso8601String() }}">{{ $entry->created_at->format('d.m.Y') }}</time>
                    </p>
                    @if ($entry->website)
                        <p>
                            @if (\Illuminate\Support\Str::isUrl($entry->website, ['http', 'https']) && preg_match('~^https?://~i', $entry->website))
                                <a href="{{ $entry->website }}" rel="ugc nofollow noreferrer">{{ $entry->website }}</a>
                            @else
                                {{ $entry->website }}
                            @endif
                        </p>
                    @endif
                    <p class="guestbook-message"><x-guestbook-message :text="$entry->message" /></p>
                </div>
            @empty
                <p class="guestbook-empty">{{ $locale === 'en' ? 'No public entries yet.' : 'Todavía no hay firmas públicas.' }}</p>
            @endforelse
        </div>

        @if ($entries->hasPages())
            <p class="guestbook-pagination">
                @if ($entries->previousPageUrl())
                    <a href="{{ $entries->previousPageUrl() }}" data-navigate>{{ $locale === 'en' ? 'Previous' : 'Anterior' }}</a>
                @endif

                @if ($entries->nextPageUrl())
                    <a href="{{ $entries->nextPageUrl() }}" data-navigate>{{ $locale === 'en' ? 'Next' : 'Siguiente' }}</a>
                @endif
            </p>
        @endif

        <hr>

        <form method="POST" action="{{ route($locale === 'en' ? 'en.guestbook.store' : 'guestbook.store') }}">
            @csrf

            <label for="guestbook-name">{{ $locale === 'en' ? 'Name' : 'Nombre' }}</label>
            <input id="guestbook-name" name="name" type="text" maxlength="50" required
                value="{{ is_string(old('name')) ? old('name') : '' }}">

            <label for="guestbook-website">{{ $locale === 'en' ? 'Website (optional)' : 'Sitio web (opcional)' }}</label>
            <input id="guestbook-website" name="website" type="url" maxlength="255" placeholder="https://"
                value="{{ is_string(old('website')) ? old('website') : '' }}">

            <label for="guestbook-message">{{ $locale === 'en' ? 'Message' : 'Mensaje' }}</label>
            <textarea id="guestbook-message" name="message" rows="5" maxlength="1000" required>{{ is_string(old('message')) ? old('message') : '' }}</textarea>

            <details class="guestbook-emojis" data-guestbook-emojis hidden>
                <summary>☺ Emojis</summary>
                <div class="guestbook-emoji-list" data-emoji-picker></div>
                <div role="status" aria-live="polite" data-emoji-status></div>
            </details>

            <div hidden>
                <label for="guestbook-company">Company</label>
                <input id="guestbook-company" name="company" type="text" value="" tabindex="-1" autocomplete="off">
            </div>

            <label>
                <input type="checkbox" name="is_private" value="1" @checked(old('is_private') === '1')>
                {{ $locale === 'en' ? 'Private message to the webmaster' : 'Mensaje privado para el webmaster' }}
            </label>

            <button type="submit">{{ $locale === 'en' ? 'Sign the guestbook' : 'Firmar el libro' }}</button>
        </form>
    </section>
@endsection
