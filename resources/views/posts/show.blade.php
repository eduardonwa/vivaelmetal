@extends('layout.app')

@section('title', ($locale === 'en' ? $post->title_en : $post->title) . ' | Viva el metal')

@section('content')
    <article>
        <h1>{{ $locale === 'en' ? $post->title_en : $post->title }}</h1>

        <time datetime="{{ $post->published_at->format('Y-m-d') }}">
            {{ $post->published_at->format('d.m.Y') }}
        </time>

        <hr>

        <div class="post-content">
            {!! \App\Support\PostContent::render($locale === 'en' ? $post->content_en : $post->content, $locale) !!}
        </div>
    </article>
@endsection
