<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $locale = request()->routeIs('en.*') ? 'en' : 'es';

        $posts = Post::query()
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->get();

        if ($locale === 'en') {
            $posts = $posts->filter(fn (Post $post) => $post->hasEnglishTranslation());
        }

        return view('welcome', [
            'posts' => $posts,
            'locale' => $locale,
            'spanishUrl' => route('home'),
            'englishUrl' => route('en.home'),
        ]);
    }

    public function show(string $slug)
    {
        $locale = request()->routeIs('en.*') ? 'en' : 'es';

        $post = Post::query()
            ->where($locale === 'en' ? 'slug_en' : 'slug', $slug)
            ->where('published_at', '<=', now())
            ->firstOrFail();

        $hasEnglishTranslation = $post->hasEnglishTranslation();

        abort_if($locale === 'en' && ! $hasEnglishTranslation, 404);

        return view('posts.show', [
            'post' => $post,
            'locale' => $locale,
            'spanishUrl' => route('posts.show', $post->slug),
            'englishUrl' => $hasEnglishTranslation
                ? route('en.posts.show', $post->slug_en)
                : route('en.home'),
            'hasEnglishTranslation' => $hasEnglishTranslation,
        ]);
    }
}
