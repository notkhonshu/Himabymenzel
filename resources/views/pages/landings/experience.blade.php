@extends('layouts.main')

@php
    $heroImage = \App\Support\DetailPage::cover(config('data.experiences.0', []));
@endphp

@section('content')
    @include('components.sections.type1', [
        'section_data' => [
            'id'         => 'experiences_hero',
            'tag_title'  => 'h1',
            'title'      => 'Experiences',
            'tagline'    => config('app.name') . ' by Menzel',
            'background' => [
                'type'  => 'image',
                'image' => $heroImage
                    ? ['url' => $heroImage, 'alt' => 'Experiences at ' . config('app.name') . ' by Menzel']
                    : null,
            ],
        ],
    ])

    @include('components.sections.type10', [
        'section_data' => [
            'id'        => 'experiences_list',
            'tag_title' => 'h2',
            'cta'       => [
                'text' => 'Inquire now',
                'link' => config('socials.customer_service.url_email'),
            ],
            'items'     => $experiences,
        ],
    ])
@endsection