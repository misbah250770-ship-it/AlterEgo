<?php

namespace App\Services;

use Illuminate\Support\Str;

class MarkdownService
{
    public function toSafeHtml(?string $markdown): string
    {
        if (! $markdown) {
            return '';
        }

        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
