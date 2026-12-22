@extends('layout.app')

@section('title', $post->title . ' | Viva el metal')

@section('content')
    <article>
        <h1>{{ $post->title }}</h1>

        <time datetime="{{ $post->published_at->format('Y-m-d') }}">
            {{ $post->published_at->format('d.m.Y') }}
        </time>

        <hr>

        <div class="post-content">
            {!! \App\Support\PostContent::render($post->content) !!}
        </div>
    </article>
@endsection