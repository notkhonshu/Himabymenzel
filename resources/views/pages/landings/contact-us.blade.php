@extends('layouts.main')

@section('content')
    @php
        $heroImage = \App\Support\DetailPage::image('assets/img/static/gallery/28.webp');
    @endphp
    @include('components.sections.type1', [
        'section_data' => [
            'id'         => 'contact_hero',
            'tag_title'  => 'h1',
            'title'      => $detail['title'],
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
            'id'          => 'contact_info',
            'tag_title'   => 'h2',
            'eyebrow'     => $detail['eyebrow'],
            'title'       => $detail['title'],
            'excerpt'     => $detail['excerpt'],
            'description' => $detail['description'],
            'meta'        => $detail['meta'],
            'amenities'   => [],
            'cta'         => $detail['cta'],
            'form'        => [
                'id'        => 'contact_form',
                'tag_title' => 'h3',
                'title'     => 'Send a Message',
                'action'    => route('contact-us.send'),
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
@endsection