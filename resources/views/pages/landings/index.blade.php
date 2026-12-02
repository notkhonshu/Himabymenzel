@extends('layouts.main')

@section('content')
    @include('components.popups.type1',[
        'section_data' => [
            'id' => 'popup_bottom',
            'title' => config('app.name') . ' by Menzel',
            'description' => 'Summer Hot Deal Get special 40% OFF',
            'feature_image' => asset('assets/img/static/gallery/25.webp'),
            'cta' => [
                'title' => 'Book Now',
                'link' => config('socials.book_url'),
            ],
        ]
    ])

    @include('components.sections.type1',[
        'section_data' => [
            'id' => 'hero_section',
            'background' =>[
                'type' => 'video',
                'video' => [
                    'url' => asset('assets/vid/hima.mp4'),
                    'alt' => 'Video '. config('app.name'),
                ],
                'image' => [
                    'url' => asset('assets/img/static/gallery/25.webp'),
                    'alt' => config('app.name') . ' by Menzel'
                ],
            ],
        ],
    ])

    @include('components.sections.type2', [
        'section_data' => [
            'id'          => 'about_section',
            'tag_title'   => 'h2',
            'eyebrow'     => 'Welcome to',
            'title'       => config('app.name'). ' by Menzel',
            'description' => [
                'Hima by Menzel is a boutique hospitality destination in Kintamani, Bali, offering accommodation, restaurant, and café experiences with stunning views of Mount Batur and Lake Batur. We combine contemporary Balinese design, warm hospitality, quality dining, and a relaxing atmosphere to create a memorable experience for our guests.',
            ],
            'images' => [
                [
                    'url' => asset('assets/img/static/gallery/30.webp'), 
                    'alt' => config('app.name') . ' by Menzel',
                ],
                [
                    'url' => asset('assets/img/static/gallery/21.webp'), 
                    'alt' => config('app.name') . ' by Menzel',
                ],
                [
                    'url' => asset('assets/img/static/gallery/1.webp'), 
                    'alt' => config('app.name') . ' by Menzel',
                ],
            ],
        ],
    ])
    @php
        $appName = config('app.name');

        $rooms = collect(config('data.rooms', []))
            ->filter(fn ($r) => filled($r['title'] ?? '') && filled($r['slug'] ?? ''))
            ->map(fn ($r) => [
                'title'       => \App\Support\DetailPage::text($r['title']),
                'description' => \App\Support\DetailPage::text($r['excerpt'] ?? ''),
                'img'         => [
                    'url' => \App\Support\DetailPage::cover($r) ?? \App\Support\DetailPage::placeholder(),
                    'alt' => trim(\App\Support\DetailPage::text($r['title']) . ' ' . $appName),
                ],
                'url'         => [
                    'text' => 'Discover More',
                    'link' => route('room.detail', $r['slug']),
                ],
            ])
            ->values()
            ->all();
    @endphp

    @include('components.sections.type3', [
        'section_data' => [
            'id'        => 'rooms_section',
            'tag_title' => 'h2',
            'eyebrow'   => $appName . ' by Menzel',
            'title'     => 'Accommodation',
            'rooms'     => $rooms,
        ],
    ])

    @php
        $facilities = collect(config('data.facilities', []))
            ->filter(fn ($f) => filled($f['title'] ?? ''))
            ->map(fn ($f) => [
                'eyebrow'     => 'Facilities',
                'title'       => \App\Support\DetailPage::text($f['title']),
                'description' => \App\Support\DetailPage::text($f['description'] ?? $f['excerpt'] ?? ''),
                'img'         => [
                    'url' => \App\Support\DetailPage::cover($f) ?? \App\Support\DetailPage::placeholder(),
                    'alt' => trim(\App\Support\DetailPage::text($f['title']) . ' ' . config('app.name')),
                ],
                'url'         => filled($f['slug'] ?? '')
                    ? ['text' => 'View Details', 'link' => route('page', $f['slug'])]
                    : null,
            ])
            ->values()
            ->all();
    @endphp

    @include('components.sections.type4', [
        'section_data' => [
            'id'        => 'facilities_section',
            'tag_title' => 'h2',
            'items'     => $facilities,
        ],
    ])

    @php
        $experiences = collect(config('data.experiences', []))
            ->filter(fn ($e) => filled($e['title'] ?? ''))
            ->map(fn ($e) => [
                'title'   => \App\Support\DetailPage::text($e['title']),
                'excerpt' => \App\Support\DetailPage::text($e['excerpt'] ?? $e['description'] ?? ''),
                'img'     => [
                    'url' => \App\Support\DetailPage::cover($e) ?? \App\Support\DetailPage::placeholder(),
                    'alt' => trim(\App\Support\DetailPage::text($e['title']) . ' ' . config('app.name')),
                ],
                'url'     => [
                    'text' => \App\Support\DetailPage::text($e['cta'] ?? '') ?: 'Enquire Now',
                    'link' => config('socials.customer_service.url_email'),
                ],
            ])
            ->values()
            ->all();
    @endphp

    @include('components.sections.type5', [
        'section_data' => [
            'id'        => 'experiences_section',
            'tag_title' => 'h2',
            'title'     => 'Experiences',
            'items'     => $experiences,
        ],
    ])

    @include('components.sections.type6', [
        'section_data' => [
            'id'    => 'map_section',
            'title' => config('app.name') . ' by Menzel',
            'embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3948.3459234851566!2d115.33999347592413!3d-8.268325183101634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd1f5b4640fcd61%3A0xd83e65620fdc5305!2sHima%20By%20Menzel!5e0!3m2!1sid!2sid!4v1794452848084!5m2!1sid!2sid',
        ],
    ])
    @php
        $galleryPath = 'assets/img/static/gallery';

        $gallery = collect(\Illuminate\Support\Facades\File::files(public_path($galleryPath)))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
            ->sortBy(fn ($file) => $file->getFilename(), SORT_NATURAL)
            ->map(fn ($file) => [
                'url' => asset($galleryPath . '/' . $file->getFilename()),
                'alt' => config('app.name') . ' Gallery',
            ])
            ->values()
            ->all();
    @endphp

    @include('components.sections.type7', [
        'section_data' => [
            'id'        => 'gallery_section',
            'tag_title' => 'h2',
            'title'     => 'Moments at ' . config('app.name'),
            'images'    => $gallery,
        ],
    ])

@endsection