@extends('layout.app')

@section('content')
    <ul class="posts">
        @foreach ($posts as $post)
            <li>
                <time datetime="{{ $post->published_at->format('Y-m-d') }}">
                    {{ $post->published_at->format('d.m.Y') }}
                </time>

                <a href="{{ route('posts.show', $post->slug) }}" data-navigate>
                    {{ $post->title }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection