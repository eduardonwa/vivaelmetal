<?php

namespace App\Support;

use Illuminate\Support\Str;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;

class PostContent
{
    public static function render(string $content, string $locale = 'es'): string
    {
        $html = Str::markdown($content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 100,

            'external_link' => [
                'internal_hosts' => request()->getHost(),
                'open_in_new_window' => true,
                'noopener' => 'external',
                'noreferrer' => 'external',
            ],
        ], [
            new ExternalLinkExtension(),
        ]);

        $playLabel = $locale === 'en' ? 'Play YouTube video' : 'Reproducir video de YouTube';

        return preg_replace(
            '~<p>\[youtube:([a-zA-Z0-9_-]{11})\]</p>~',
            '<a
                class="youtube-placeholder"
                href="https://www.youtube.com/watch?v=$1"
                data-youtube="$1"
                aria-label="'.$playLabel.'"
            >
                <img
                    src="https://i.ytimg.com/vi/$1/hqdefault.jpg"
                    alt=""
                    loading="lazy"
                >
                <span class="youtube-play">▶</span>
            </a>',
            $html
        ) ?? $html;
    }
}