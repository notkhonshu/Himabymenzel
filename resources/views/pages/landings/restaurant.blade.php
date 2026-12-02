@extends('layouts.main')

@php
    $hasOverview = filled($detail['excerpt'])
        || count($detail['description'])
        || count($detail['meta'])
        || count($detail['amenities'])
        || !empty($detail['cta']);
@endphp

@section('content')
    @if (filled($detail['title']))
        @include('components.sections.type1', [
            'section_data' => [
                'id'         => 'restaurant_hero',
                'tag_title'  => 'h1',
                'title'      => $detail['title'],
                'tagline'    => config('app.name') . ' by Menzel',
                'background' => [
                    'type'  => 'image',
                    'image' => $detail['cover']
                        ? ['url' => $detail['cover'], 'alt' => $detail['title']]
                        : null,
                ],
            ],
        ])
    @endif

    @if ($hasOverview)
        @include('components.sections.type8', [
            'section_data' => [
                'id'          => 'restaurant_overview',
                'tag_title'   => 'h2',
                'eyebrow'     => $detail['eyebrow'],
                'title'       => $detail['title'],
                'excerpt'     => $detail['excerpt'],
                'description' => $detail['description'],
                'meta'        => $detail['meta'],
                'amenities'   => $detail['amenities'],
                'cta'         => $detail['cta'],
            ],
        ])
    @endif

    @if (count($detail['gallery']))
        @include('components.sections.type7', [
            'section_data' => [
                'id'             => 'restaurant_gallery',
                'tag_title'      => 'h2',
                'title'          => 'Gallery',
                'autoplay_delay' => 3500,
                'images'         => $detail['gallery'],
            ],
        ])
    @endif
@endsection