<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostEnglishFieldsTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_fields_are_optional_and_can_be_added_later(): void
    {
        $post = Post::create([
            'title' => 'La máquina',
            'slug' => 'la-maquina',
            'content' => 'Contenido original.',
        ]);

        Post::create([
            'title' => 'El guardia',
            'slug' => 'el-guardia',
            'content' => 'Otro artículo.',
        ]);

        $post->refresh();

        $this->assertNull($post->title_en);
        $this->assertNull($post->slug_en);
        $this->assertNull($post->content_en);

        $post->update([
            'title_en' => 'The machine',
            'slug_en' => 'the-machine',
            'content_en' => "Translated content.\n\n[youtube:i8Jjy3Zy7kk]",
        ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'La máquina',
            'slug' => 'la-maquina',
            'content' => 'Contenido original.',
            'title_en' => 'The machine',
            'slug_en' => 'the-machine',
            'content_en' => "Translated content.\n\n[youtube:i8Jjy3Zy7kk]",
        ]);
    }

    public function test_english_slugs_must_be_unique(): void
    {
        Post::create([
            'title' => 'Primer artículo',
            'slug' => 'primer-articulo',
            'content' => 'Contenido.',
            'slug_en' => 'the-machine',
        ]);

        $this->expectException(QueryException::class);

        Post::create([
            'title' => 'Segundo artículo',
            'slug' => 'segundo-articulo',
            'content' => 'Otro contenido.',
            'slug_en' => 'the-machine',
        ]);
    }
}
