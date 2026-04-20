<?php

namespace Contensio\Plugins\ReadingTime\Support;

use Contensio\Models\Content;
use Contensio\Models\ContentTranslation;

class ReadingTime
{
    /**
     * Average adult silent reading speed (words per minute).
     */
    public const WPM = 200;

    /**
     * Estimate reading time in minutes, rounded up to the nearest whole minute.
     * Minimum return value is 1.
     */
    public static function minutes(Content $content, ContentTranslation $translation): int
    {
        $text = self::extractText($content, $translation);
        $words = str_word_count(strip_tags($text));

        return max(1, (int) ceil($words / self::WPM));
    }

    /**
     * Build a plain-text corpus from the translation and all content blocks.
     * Works by JSON-encoding the blocks array and stripping any HTML/tags -
     * this captures text across all block types without coupling to each type's schema.
     */
    private static function extractText(Content $content, ContentTranslation $translation): string
    {
        $parts = [];

        if ($translation->title) {
            $parts[] = $translation->title;
        }

        if ($translation->excerpt) {
            $parts[] = $translation->excerpt;
        }

        // Recursively pull every string value out of the blocks structure
        $blocks = $content->blocks ?? [];
        if (! empty($blocks)) {
            $parts[] = self::flattenToText(is_string($blocks) ? json_decode($blocks, true) : $blocks);
        }

        return implode(' ', $parts);
    }

    /**
     * Recursively collect all scalar string values from a nested array (block data).
     */
    private static function flattenToText(mixed $data): string
    {
        if (is_string($data)) {
            return $data;
        }

        if (! is_array($data)) {
            return '';
        }

        $parts = [];
        foreach ($data as $value) {
            $chunk = self::flattenToText($value);
            if ($chunk !== '') {
                $parts[] = $chunk;
            }
        }

        return implode(' ', $parts);
    }
}
