@php
    $tag_title = $section_data['tag_title'] ?? 'h2';
    $eyebrow   = $section_data['eyebrow'] ?? null;
    $title     = $section_data['title'] ?? null;
    $intro     = $section_data['description'] ?? null;

    $rooms = collect($section_data['rooms'] ?? [])->map(fn ($room) => [
        'title'       => $room['title'] ?? '',
        'description' => $room['description'] ?? '',
        'img'         => [
            'url' => $room['img']['url'] ?? '',
            'alt' => $room['img']['alt'] ?? ($room['title'] ?? ''),
        ],
        'url'         => $room['url']['link'] ?? null,
        'cta'         => $room['url']['text'] ?? 'Discover More',
    ])->values();

    $total = $rooms->count();
@endphp

@if ($total)
    <section id="{{ $section_data['id'] ?? '' }}" class="section-type-3 bg-background-secondary py-24">
        <div class="max-w-7xl mx-auto px-7">
            @if ($eyebrow || $title || $intro)
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 md:gap-12 mb-12">
                    <div class="max-w-2xl">
                        @if ($eyebrow)
                            <p class="font-heading italic text-fluid-lead text-muted mb-2">{{ $eyebrow }}</p>
                        @endif
                        @if ($title)
                            <{!! $tag_title !!} class="text-fluid-h2">
                                {{ $title }}
                            </{!! $tag_title !!}>
                        @endif
                    </div>
                    @if ($intro)
                        <p class="max-w-sm text-fluid-body text-light">{{ $intro }}</p>
                    @endif
                </div>
            @endif

            <div data-type3 class="flex flex-col md:flex-row gap-3 md:h-[560px] [container-type:inline-size]">
                @foreach ($rooms as $room)
                    <article data-room data-active="{{ $loop->first ? 'true' : 'false' }}" class="group/panel relative overflow-hidden h-[600px] md:h-auto md:basis-0 md:grow md:min-w-0 [contain:layout_paint] transition-[flex-grow] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none md:data-[active=true]:grow-[2.4]">
                        <img src="{{ $room['img']['url'] }}" alt="{{ $room['img']['alt'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover md:right-auto md:left-1/2 md:w-[72cqw] md:min-w-full md:max-w-none md:-translate-x-1/2 md:will-change-transform">
                        <div class="absolute inset-0 bg-black/20"></div>

                        <button type="button" data-room-trigger aria-label="Show {{ $room['title'] }}" class="hidden md:block absolute inset-0 z-10 cursor-default focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-8 focus-visible:outline-white"></button>

                        <span class="absolute top-5 left-5 z-20 font-heading italic text-fluid-lead text-on-media">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                        <div class="hidden md:flex absolute inset-x-0 bottom-6 z-20 justify-end pr-5 pointer-events-none transition-opacity duration-300 delay-200 md:group-data-[active=true]/panel:opacity-0 md:group-data-[active=true]/panel:delay-0">
                            <span class="[writing-mode:vertical-rl] rotate-180 whitespace-nowrap font-heading text-fluid-h2 text-on-media">{{ $room['title'] }}</span>
                        </div>

                        <div class="absolute left-0 bottom-0 z-20 w-full md:w-[460px] bg-background-secondary p-6 md:p-9 transition-[opacity,transform,visibility] duration-500 motion-reduce:transition-none md:opacity-0 md:invisible md:translate-y-4 md:group-data-[active=true]/panel:opacity-100 md:group-data-[active=true]/panel:visible md:group-data-[active=true]/panel:translate-y-0 md:group-data-[active=true]/panel:delay-300">
                            <p class="text-fluid-small tracking-[0.18em] uppercase text-muted mb-3">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</p>
                            <h3 class="text-fluid-h2 mb-4">{{ $room['title'] }}</h3>
                            <p class="text-fluid-body text-light">{{ $room['description'] }}</p>
                            @if ($room['url'])
                                <a href="{{ $room['url'] }}" class="inline-block mt-6 px-6 py-3 text-fluid-small tracking-[0.09em] border border-[var(--color-primary)] text-[var(--color-primary)] transition-colors duration-300 hover:bg-[var(--color-primary)] hover:text-white">
                                    {{ $room['cta'] }}
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif