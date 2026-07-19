<?php

namespace App\Services\Telegram;

use App\Models\Keyword;
use Illuminate\Support\Collection;

class KeywordMatcher
{
    /**
     * @param  Collection<int, Keyword>  $keywords
     * @return Collection<int, Keyword>
     */
    public function match(IncomingMessage $message, Collection $keywords): Collection
    {
        return $keywords->filter(fn (Keyword $keyword) => $this->matchesOne($message, $keyword))->values();
    }

    private function matchesOne(IncomingMessage $message, Keyword $keyword): bool
    {
        if ($keyword->is_mention) {
            return $this->matchesMention($message, $keyword);
        }

        return $this->matchesText($message->text ?? '', $keyword);
    }

    private function matchesMention(IncomingMessage $message, Keyword $keyword): bool
    {
        return $this->messageMentions($message, $keyword->term);
    }

    /**
     * Cek apakah pesan mengandung mention @tag tertentu lewat entity Telegram
     * (bukan sekadar substring) — dipakai juga oleh syarat tag balasan otomatis.
     */
    public function messageMentions(IncomingMessage $message, string $tag): bool
    {
        $term = ltrim($tag, '@');

        foreach ($message->entities as $entity) {
            if (($entity['type'] ?? null) !== 'mention') {
                continue;
            }

            $mentionText = mb_substr($message->text ?? '', (int) $entity['offset'], (int) $entity['length']);
            $mentionText = ltrim($mentionText, '@');

            if (strcasecmp($mentionText, $term) === 0) {
                return true;
            }
        }

        return false;
    }

    private function matchesText(string $text, Keyword $keyword): bool
    {
        $haystack = $keyword->case_sensitive ? $text : mb_strtolower($text);
        $needle = $keyword->case_sensitive ? $keyword->term : mb_strtolower($keyword->term);

        if ($needle === '') {
            return false;
        }

        return match ($keyword->match_type) {
            Keyword::MATCH_EXACT => trim($haystack) === trim($needle),
            Keyword::MATCH_WORD => $this->containsWord($haystack, $needle),
            default => str_contains($haystack, $needle),
        };
    }

    private function containsWord(string $haystack, string $needle): bool
    {
        $pattern = '/(?<!\pL)'.preg_quote($needle, '/').'(?!\pL)/u';

        return (bool) preg_match($pattern, $haystack);
    }
}
