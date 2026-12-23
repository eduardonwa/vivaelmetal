@props(['text'])
@php
    $parts = preg_split('~(\bhttps?://[^\s<>"\x27\[\](){}]+)~iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$text];
@endphp
@foreach ($parts as $part)
@php($url = rtrim($part, '.,;!?'))
@if (preg_match('~^https?://~i', $url) && \Illuminate\Support\Str::isUrl($url, ['http', 'https']))
<a href="{{ $url }}" rel="ugc nofollow noreferrer">{{ $url }}</a>{{ substr($part, strlen($url)) }}
@else
{{ $part }}
@endif
@endforeach
