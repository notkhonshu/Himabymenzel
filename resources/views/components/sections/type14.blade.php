@php
    $tag_title = in_array($section_data['tag_title'] ?? 'h2', ['h1', 'h2', 'h3', 'h4', 'p', 'div'], true)
        ? $section_data['tag_title']
        : 'h2';
    $eyebrow = $section_data['eyebrow'] ?? null;
    $title   = $section_data['title'] ?? null;

    $items = collect($section_data['items'] ?? [])->map(fn ($item) => [
        'title'   => $item['title'] ?? '',
        'excerpt' => $item['excerpt'] ?? '',
        'img'     => [
            'url' => $item['img']['url'] ?? '',
            'alt' => $item['img']['alt'] ?? ($item['title'] ?? ''),
        ],
    ])->filter(fn ($item) => $item['title'] !== '')->values();
@endphp

@if ($items->isNotEmpty())
    <section id="{{ $section_data['id'] ?? '' }}" class="section-type-14 section bg-background" data-type14>
        <div class="max-w-7xl mx-auto px-7">
            <div class="flex items-end justify-between gap-8 mb-10">
                <div>
                    @if ($eyebrow)
                        <p class="font-heading italic text-fluid-small text-muted mb-3">{{ $eyebrow }}</p>
                    @endif

                    @if ($title)
                        <{!! $tag_title !!} class="font-heading text-fluid-h2">{{ $title }}</{!! $tag_title !!}>
                    @endif
                </div>

                @if ($items->count() > 1)
                    <div class="flex gap-3 shrink-0">
                        <button type="button" data-type14-prev aria-label="Previous"
                            class="w-11 h-11 grid place-items-center border border-current rounded-full cursor-pointer transition-opacity [&.swiper-button-disabled]:opacity-30 [&.swiper-button-disabled]:cursor-default">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
                        </button>
                        <button type="button" data-type14-next aria-label="Next"
                            class="w-11 h-11 grid place-items-center border border-current rounded-full cursor-pointer transition-opacity [&.swiper-button-disabled]:opacity-30 [&.swiper-button-disabled]:cursor-default">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                @endif
            </div>

            <div class="swiper" data-type14-swiper>
                <div class="swiper-wrapper">
                    @foreach ($items as $item)
                        <article class="swiper-slide !h-auto">
                            <img
                                src="{{ $item['img']['url'] }}"
                                alt="{{ $item['img']['alt'] }}"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                class="block w-full aspect-square object-cover mb-6"
                            >
                            <h3 class="font-heading text-2xl mb-4">{{ $item['title'] }}</h3>

                            @if ($item['excerpt'])
                                <p class="text-muted text-justify">{{ $item['excerpt'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif