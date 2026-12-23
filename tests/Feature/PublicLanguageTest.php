<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_indexes_show_titles_in_the_selected_language(): void
    {
        $translated = $this->createPost();
        $this->createPost([
            'title' => 'Solo en español',
            'slug' => 'solo-espanol',
            'title_en' => null,
            'slug_en' => null,
            'content_en' => null,
        ]);
        $this->createPost([
            'title' => 'Traducción incompleta',
            'slug' => 'incompleta',
            'title_en' => 'Incomplete translation',
            'slug_en' => 'incomplete',
            'content_en' => '   ',
        ]);
        $this->createPost([
            'title' => 'Artículo futuro',
            'slug' => 'futuro',
            'title_en' => 'Future article',
            'slug_en' => 'future',
            'published_at' => now()->addDay(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('lang="es"', false)
            ->assertSee('class="language-switch"', false)
            ->assertSee('href="'.route('home').'" class="active"', false)
            ->assertSee('href="'.route('en.home').'" class=""', false)
            ->assertSee('lang="es" data-locale="es" data-navigate', false)
            ->assertSee('lang="en" data-locale="en" data-navigate', false)
            ->assertSee($translated->title)
            ->assertSee(route('posts.show', $translated->slug))
            ->assertSee('Solo en español')
            ->assertSee('Traducción incompleta')
            ->assertDontSee($translated->title_en)
            ->assertDontSee('Artículo futuro');

        $this->get('/en')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('href="'.route('en.home').'" class="active"', false)
            ->assertSee('href="'.route('home').'" class=""', false)
            ->assertSee($translated->title_en)
            ->assertSee(route('en.posts.show', $translated->slug_en))
            ->assertDontSee($translated->title)
            ->assertDontSee('Solo en español')
            ->assertDontSee('Incomplete translation')
            ->assertDontSee('Future article');
    }

    public function test_article_switcher_links_to_the_other_language_and_renders_markdown(): void
    {
        $post = $this->createPost();

        $this->get('/posts/'.$post->slug)
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Contenido original')
            ->assertSee(route('en.posts.show', $post->slug_en));

        $this->get('/en/posts/'.$post->slug_en)
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee($post->title_en.' | Viva el metal')
            ->assertSee('Translated content')
            ->assertSee('data-youtube="i8Jjy3Zy7kk"', false)
            ->assertSee('Play YouTube video')
            ->assertSee(route('posts.show', $post->slug))
            ->assertDontSee('Contenido original');

        $this->get('/en/posts/'.$post->slug)->assertNotFound();
        $this->get('/posts/'.$post->slug_en)->assertNotFound();
    }

    public function test_incomplete_or_unpublished_english_posts_are_not_public(): void
    {
        $post = $this->createPost(['content_en' => null]);

        $this->get('/posts/'.$post->slug)
            ->assertOk()
            ->assertSee(route('en.home'))
            ->assertDontSee(route('en.posts.show', $post->slug_en));

        $this->get('/en/posts/'.$post->slug_en)->assertNotFound();

        $post->update(['content_en' => 'Translated content', 'published_at' => null]);

        $this->get('/en/posts/'.$post->slug_en)->assertNotFound();
        $this->get('/posts/'.$post->slug)->assertNotFound();
    }

    private function createPost(array $overrides = []): Post
    {
        return Post::create(array_merge([
            'title' => 'La máquina',
            'slug' => 'la-maquina',
            'content' => 'Contenido original',
            'title_en' => 'The machine',
            'slug_en' => 'the-machine',
            'content_en' => "Translated content\n\n[youtube:i8Jjy3Zy7kk]",
            'published_at' => now()->subDay(),
        ], $overrides));
    }
}
