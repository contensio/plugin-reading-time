<?php

namespace Contensio\Plugins\ReadingTime;

use Contensio\Models\Content;
use Contensio\Models\ContentTranslation;
use Contensio\Plugins\ReadingTime\Support\ReadingTime;
use Contensio\Support\Hook;
use Illuminate\Support\ServiceProvider;

class ReadingTimeServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-reading-time';

    public function boot(): void
    {
        Hook::add('contensio/frontend/post-meta', function (Content $content, ContentTranslation $translation): string {
            $minutes = ReadingTime::minutes($content, $translation);
            $label   = $minutes === 1 ? '1 min read' : "{$minutes} min read";

            return '<span>&middot;</span><span>' . e($label) . '</span>';
        });
    }
}
