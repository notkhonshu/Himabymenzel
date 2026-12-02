@extends('layouts.main')

@section('content')
    @php
        $heroImage = \App\Support\DetailPage::image('assets/img/static/gallery/25.webp');
    @endphp

    @include('components.sections.type1', [
        'section_data' => [
            'id'         => 'about_hero',
            'tag_title'  => 'h1',
            'title'      => 'About Us',
            'tagline'    => config('app.name') . ' by Menzel',
            'background' => [
                'type'  => 'image',
                'image' => $heroImage
                    ? ['url' => $heroImage, 'alt' => 'About ' . config('app.name') . ' by Menzel']
                    : null,
            ],
        ],
    ])

    @include('components.sections.type8', [
        'section_data' => [
            'id'          => 'about_intro',
            'tag_title'   => 'h2',
            'eyebrow'     => 'About us',
            'title'       => config('app.name') . ' by Menzel',
            'description' => [
                'Find tranquility at Hima by Menzel. Nestled amidst lush greenery with sweeping views of the mountains and the lake, Hima by Menzel offers bright, spacious rooms—each featuring a private balcony that opens directly toward the mountain and lake vistas. This peaceful, boutique-style retreat is thoughtfully designed to help you slow down and unwind. It is the perfect sanctuary for those craving serenity, crisp mountain air, and authentic natural scenery—far beyond the ordinary hotel stay. Start your morning with a cup of coffee on your balcony while watching the shifting colors of the lake. While we are located close to the area’s activity hubs, temples, and scenic view points, we remain tucked away enough to ensure complete tranquility once night falls.',
            ],
        ],
    ])

    @include('components.sections.type4', [
        'section_data' => [
            'id'         => 'why_guest_love_us',
            'tag_title'  => 'h2',
            'background' => 'bg-background-secondary',
            'items'      => [
                [
                    'title'       => 'Why guests love us',
                    'description' => 'Breath taking, authentic views of the mountains and lake from your private balcony, exceptionally spacious rooms, comfortable beds, and a warm, home away from home atmosphere.',
                    'img'         => [
                        'url' => asset('assets/img/static/gallery/26.webp'),
                        'alt' => config('app.name') . ' by Menzel',
                    ],
                ],
            ],
        ],
    ])

    @include('components.sections.type4', [
        'section_data' => [
            'id'    => 'about',
            'items' => [
                [
                    'description' => 'In the morning, draw back your curtains to reveal mist clinging to the mountains and light dancing across the surface of the lake. Wake up surrounded by mountain and lake vistas. Hima by Menzel is a quiet, boutique-style retreat where every room is crafted for a more relaxed pace of life. Surrounded by verdant hills and overlooking a serene lake, this is the perfect escape from the hustle and bustle of southern Bali. In the morning, open your curtains to witness the mist enveloping the mountains and the light reflecting off the lake. As evening approaches, enjoy the cool mountain air, a cozy ambiance with soft, warm lighting, and a crackling bonfire in our garden.',
                    'img'         => [
                        'url' => asset('assets/img/static/gallery/19.webp'),
                        'alt' => config('app.name') . ' by Menzel',
                    ],
                ],
            ],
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