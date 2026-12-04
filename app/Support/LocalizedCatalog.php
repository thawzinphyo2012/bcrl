<?php

namespace App\Support;

use App\Models\Group;
use App\Models\Member;

class LocalizedCatalog
{
    /**
     * @return array<int, array{q: string, a: string}>
     */
    public static function faqItems(): array
    {
        $items = trans('catalog.faq');

        if (! is_array($items) || $items === []) {
            return [];
        }

        $first = $items[0] ?? [];

        if (is_array($first) && array_key_exists('q', $first) && array_key_exists('a', $first)) {
            return $items;
        }

        if (is_array($first) && array_key_exists('en_q', $first)) {
            $locale = app()->getLocale();

            return array_map(function (array $item) use ($locale): array {
                return match ($locale) {
                    'my' => [
                        'q' => (string) ($item['my_q'] ?? $item['en_q']),
                        'a' => (string) ($item['my_a'] ?? $item['en_a']),
                    ],
                    'zh' => [
                        'q' => (string) ($item['zh_q'] ?? $item['en_q']),
                        'a' => (string) ($item['zh_a'] ?? $item['en_a']),
                    ],
                    default => [
                        'q' => (string) $item['en_q'],
                        'a' => (string) $item['en_a'],
                    ],
                };
            }, $items);
        }

        return [];
    }

    /**
     * @return array<string, string>
     */
    public static function optionMap(string $key): array
    {
        $allowed = array_keys(config("bcrl.{$key}", []));

        if ($allowed === []) {
            return [];
        }

        $labels = trans("catalog.{$key}");
        $map = [];

        foreach ($allowed as $optionKey) {
            if (is_array($labels) && isset($labels[$optionKey]) && is_string($labels[$optionKey])) {
                $map[$optionKey] = $labels[$optionKey];
            } else {
                $map[$optionKey] = (string) config("bcrl.{$key}.{$optionKey}");
            }
        }

        return $map;
    }

    /**
     * @return array<string, array{title: string, text: string}>
     */
    public static function services(): array
    {
        $keys = array_keys(config('bcrl.services', []));
        $catalog = trans('catalog.services');
        $services = [];

        foreach ($keys as $key) {
            $fallback = config("bcrl.services.{$key}");

            if (! is_array($fallback)) {
                continue;
            }

            if (is_array($catalog) && is_array($catalog[$key] ?? null)) {
                $services[$key] = [
                    'title' => (string) ($catalog[$key]['title'] ?? $fallback['title']),
                    'text' => (string) ($catalog[$key]['text'] ?? $fallback['text']),
                ];
            } else {
                $services[$key] = [
                    'title' => (string) $fallback['title'],
                    'text' => (string) $fallback['text'],
                ];
            }
        }

        return $services;
    }

    public static function group(Group $group, string $field): string
    {
        if (! in_array($field, ['concept', 'genre', 'summary'], true)) {
            return (string) $group->{$field};
        }

        $key = "groups.{$group->slug}.{$field}";
        $translated = trans($key);

        return is_string($translated) && $translated !== $key ? $translated : (string) $group->{$field};
    }

    public static function memberBio(Member $member): ?string
    {
        if ($member->bio === null || $member->bio === '') {
            return null;
        }

        $key = "groups.{$member->group->slug}.members.{$member->slug}";
        $translated = trans($key);

        return is_string($translated) && $translated !== $key ? $translated : $member->bio;
    }
}