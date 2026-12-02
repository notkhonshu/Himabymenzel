<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class DetailPage
{
    private const PLACEHOLDER = 'assets/img/static/dummy/dummy.jpg';

    public static function room(array $room, Collection $all): array
    {
        $title = self::text($room['title'] ?? '');

        return [
            'title'       => $title,
            'eyebrow'     => 'Accommodation',
            'cover'       => self::cover($room),
            'excerpt'     => self::text($room['excerpt'] ?? ''),
            'description' => self::list($room['description'] ?? []),
            'meta'        => self::keyInfo($room['amenities'] ?? []),
            'amenities'   => self::list($room['facilities'] ?? []),
            'highlights'  => self::list($room['highlights'] ?? []),
            'gallery'     => self::gallery($room['gallery'] ?? $room['galleries'] ?? [], $title),
            'cta'         => self::cta('Book Now', config('socials.book_url')),

            'related_eyebrow' => 'Continue Exploring',
            'related_title'   => 'Other Rooms',
            'related_more'    => ['text' => 'View All Rooms', 'link' => route('room.index')],
            'related'         => self::related(
                $all->where('slug', '!=', $room['slug'] ?? null),
                'room.detail'
            ),
        ];
    }

    public static function facility(array $facility): array
    {
        $title = self::text($facility['title'] ?? '');

        return [
            'title'       => $title,
            'eyebrow'     => 'Facilities',
            'cover'       => self::cover($facility),
            'excerpt'     => self::text($facility['excerpt'] ?? ''),
            'description' => self::list($facility['description'] ?? []),
            'meta'        => self::keyInfo($facility['info'] ?? []),
            'amenities'   => self::list($facility['features'] ?? []),
            'gallery'     => self::gallery($facility['gallery'] ?? $facility['galleries'] ?? [], $title),
            'cta'         => self::cta('Book Now', config('socials.customer_service.url_email')),
        ];
    }

    public static function experiences(array $items): array
    {
        return collect($items)
            ->filter(fn ($e) => filled($e['title'] ?? ''))
            ->map(function ($e) {
                $title  = self::text($e['title']);
                $alt    = trim($title . ' ' . config('app.name'));
                $images = self::gallery($e['gallery'] ?? $e['galleries'] ?? [], $title);

                if (! $images) {
                    $images = [['url' => self::cover($e) ?? self::placeholder(), 'alt' => $alt]];
                }

                return [
                    'title'       => $title,
                    'description' => self::text($e['description'] ?? $e['excerpt'] ?? ''),
                    'url'         => [
                        'text' => self::text($e['cta'] ?? '') ?: 'Inquire now',
                        'link' => self::text($e['link'] ?? '') ?: config('socials.customer_service.url_email'),
                    ],
                    'images'      => $images,
                ];
            })
            ->values()
            ->all();
    }

    public static function contact(): array
    {
        $address = config('socials.address', []);
        $cs      = config('socials.customer_service', []);

        $addressLine = collect([
            $address['name'] ?? '',
            $address['street'] ?? '',
            trim(($address['locality'] ?? '') . ' ' . ($address['postal_code'] ?? '')),
        ])->map(fn ($v) => self::text($v))->filter()->implode(', ');

        return [
            'title'       => 'Contact Us',
            'eyebrow'     => 'Get in Touch',
            'cover'       => self::cover(config('data.rooms.0', [])),
            'excerpt'     => 'Questions about your stay, a special event, or a reservation? Our team is happy to help.',
            'description' => array_values(array_filter([
                $addressLine !== '' ? $addressLine : null,
            ])),
            'meta'        => self::meta([
                'Phone'    => $cs['tel'] ?? '',
                'WhatsApp' => $cs['whatsapp'] ?? '',
                'Email'    => $cs['email'] ?? '',
            ]),
            'cta'         => null,
        ];
    }

    public static function text(mixed $value): string
    {
        return (is_string($value) || is_numeric($value)) ? trim((string) $value) : '';
    }

    public static function list(mixed $value): array
    {
        return collect(Arr::wrap($value))
            ->map(fn ($v) => self::text(
                is_array($v) ? ($v['title'] ?? $v['name'] ?? $v['label'] ?? '') : $v
            ))
            ->filter()
            ->values()
            ->all();
    }

    public static function meta(array $rows): array
    {
        return collect($rows)
            ->map(fn ($value, $label) => ['label' => $label, 'value' => self::text($value)])
            ->filter(fn ($row) => $row['value'] !== '')
            ->values()
            ->all();
    }

    public static function keyInfo(mixed $items): array
    {
        return collect(Arr::wrap($items))
            ->filter(fn ($item) => is_array($item))
            ->map(fn ($item) => [
                'label' => self::text($item['title'] ?? ''),
                'value' => self::text($item['description'] ?? ''),
                'icon'  => self::text($item['icon'] ?? ''),
            ])
            ->filter(fn ($row) => $row['label'] !== '' && $row['value'] !== '')
            ->values()
            ->all();
    }

    public static function image(mixed $path): ?string
    {
        $path = ltrim(self::text(is_array($path) ? Arr::first($path) : $path), '/');

        return ($path !== '' && is_file(public_path($path))) ? asset($path) : null;
    }

    public static function cover(array $item): ?string
    {
        return self::image($item['feature_images'] ?? $item['feature_image'] ?? null)
            ?? self::image(Arr::first(Arr::wrap($item['gallery'] ?? $item['galleries'] ?? [])));
    }

    public static function placeholder(): string
    {
        return asset(self::PLACEHOLDER);
    }

    private static function gallery(mixed $paths, string $title): array
    {
        $alt = trim($title . ' ' . config('app.name'));

        return collect(Arr::wrap($paths))
            ->map(fn ($p) => self::image($p))
            ->filter()
            ->map(fn ($url) => ['url' => $url, 'alt' => $alt])
            ->values()
            ->all();
    }

    private static function cta(string $text, mixed $link): ?array
    {
        $link = self::text($link);

        return $link !== '' ? ['text' => $text, 'link' => $link] : null;
    }

    private static function related(Collection $items, string $route): array
    {
        return $items
            ->filter(fn ($i) => filled($i['title'] ?? '') && filled($i['slug'] ?? ''))
            ->take(4)
            ->map(fn ($i) => [
                'title' => self::text($i['title']),
                'img'   => self::cover($i) ?? self::placeholder(),
                'url'   => route($route, $i['slug']),
            ])
            ->values()
            ->all();
    }
}