@extends('layouts.main')

@section('content')
    @php
        $heroImage = \App\Support\DetailPage::image('assets/img/static/gallery/18.webp');
    @endphp
    @include('components.sections.type1', [
        'section_data' => [
            'id'         => 'gallery_hero',
            'tag_title'  => 'h1',
            'title'      => 'Gallery',
            'tagline'    => config('app.name') . ' by Menzel',
            'background' => [
                'type'  => 'image',
                'image' => $heroImage
                    ? ['url' => $heroImage, 'alt' => 'About ' . config('app.name') . ' by Menzel']
                    : null,
            ],
        ],
    ])

    @include('components.sections.type12', [
        'section_data' => [
            'id'     => 'gallery_grid',
            'images' => $items,
        ],
    ])
@endsection