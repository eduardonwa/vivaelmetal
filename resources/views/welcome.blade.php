@extends('layout.app')

@section('content')
    <ul class="posts">
        @foreach ($posts as $post)
            <li>
                <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                    {{ $post->published_at->format('d.m.Y') }}
                </time>

                <a href="{{ $locale === 'en' ? route('en.posts.show', $post->slug_en) : route('posts.show', $post->slug) }}" data-navigate>
                    {{ $locale === 'en' ? $post->title_en : $post->title }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection
