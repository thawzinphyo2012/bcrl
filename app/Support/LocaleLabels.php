<?php

namespace App\Support;

class LocaleLabels
{
    public static function newsCategory(?string $category): ?string
    {
        if ($category === null || $category === '') {
            return $category;
        }

        $keys = config('bcrl.news_categories', []);
        $labels = trans('catalog.news_categories');

        if (! is_array($labels)) {
            return $category;
        }

        $index = array_search($category, $keys, true);

        return ($index !== false && isset($labels[$index])) ? $labels[$index] : $category;
    }

    /**
     * @return array<int, string>
     */
    public static function musicStoryCategories(): array
    {
        return [
            'Events & Collaborations',
            'BCRL Milestones',
            'Artist Activities',
            'Behind the Scenes',
        ];
    }

    public static function musicChipLabel(string $english): string
    {
        $keys = self::musicStoryCategories();
        $labels = trans('catalog.music_chip_categories');

        if (! is_array($labels)) {
            return $english;
        }

        $index = array_search($english, $keys, true);

        return ($index !== false && isset($labels[$index])) ? $labels[$index] : $english;
    }
}