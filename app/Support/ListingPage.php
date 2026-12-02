<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ListingPage
{
    public static function rooms(array $rooms): array
    {
        return collect($rooms)
            ->filter(fn ($r) => filled($r['title'] ?? '') && filled($r['slug'] ?? ''))
            ->map(fn ($r) => self::card(
                item:      $r,
                eyebrow:   'Accommodation',
                route:     'room.detail',
                amenities: array_slice(DetailPage::list($r['facilities'] ?? []), 0, 5),
            ))
            ->values()
            ->all();
    }

    public static function facilities(array $facilities): array
    {
        return collect($facilities)
            ->filter(fn ($f) => filled($f['title'] ?? '') && filled($f['slug'] ?? ''))
            ->map(fn ($f) => self::card(
                item:    $f,
                eyebrow: 'Facilities',
                route:   'facility.detail',
            ))
            ->values()
            ->all();
    }

    public static function gallery(string $folder): array
    {
        $dir = public_path($folder);

        if (! is_dir($dir)) {
            return [];
        }

        $alt = trim('Gallery ' . config('app.name'));

        return collect(File::files($dir))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'], true))
            ->sortBy(fn ($f) => $f->getFilename(), SORT_NATURAL)
            ->values()
            ->map(fn ($f, $i) => [
                'url' => asset($folder . '/' . rawurlencode($f->getFilename())),
                'alt' => $alt . ' ' . ($i + 1),
            ])
            ->all();
    }

    private static function card(
        array $item,
        string $eyebrow,
        string $route,
        array $amenities = [],
    ): array {
        $title = DetailPage::text($item['title']);

        return [
            'eyebrow'     => $eyebrow,
            'title'       => $title,
            'description' => self::summary($item),
            'img'         => [
                'url' => DetailPage::cover($item) ?? DetailPage::placeholder(),
                'alt' => trim($title . ' ' . config('app.name')),
            ],
            'amenities'   => $amenities,
            'url'         => ['text' => 'View Details', 'link' => route($route, $item['slug'])],
        ];
    }

    private static function summary(array $item): string
    {
        $text = DetailPage::text($item['excerpt'] ?? '');

        if ($text === '') {
            $text = DetailPage::text(Arr::first(Arr::wrap($item['description'] ?? [])));
        }

        return Str::limit($text, 240);
    }
}