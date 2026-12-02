@php
    $tag_title = $section_data['tag_title'] ?? 'h2';
    $title     = $section_data['title'] ?? null;

    $images = collect($section_data['images'] ?? [])->map(fn ($image) => [
        'url' => $image['url'] ?? '',
        'alt' => $image['alt'] ?? '',
    ])->filter(fn ($image) => $image['url'] !== '')->values();
@endphp

@if ($images->isNotEmpty())
    <section id="{{ $section_data['id'] ?? '' }}" class="section-type-7 section bg-background-secondary" data-type7>
        <div class="max-w-7xl mx-auto px-7">
            @if ($title)
                <{!! $tag_title !!} class="font-heading text-center text-fluid-h2 mb-12">
                    {{ $title }}
                </{!! $tag_title !!}>
            @endif

            <div data-type7-slider data-autoplay-delay="{{ $section_data['autoplay_delay'] ?? 3500 }}" class="swiper">
                <div class="swiper-wrapper">
                    @foreach ($images as $image)
                        <div class="swiper-slide !h-auto">
                            <button
                                type="button"
                                data-type7-open="{{ $loop->index }}"
                                data-src="{{ $image['url'] }}"
                                data-alt="{{ $image['alt'] }}"
                                aria-label="Open photo {{ $loop->iteration }} of {{ $images->count() }}"
                                class="block w-full aspect-[2/3] overflow-hidden bg-border rounded-[var(--radius-sm)] border border-theme cursor-zoom-in"
                            >
                                <img
                                    src="{{ $image['url'] }}"
                                    alt="{{ $image['alt'] }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover"
                                >
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <dialog data-type7-modal aria-label="Photo viewer" class="m-auto p-0 bg-transparent border-0 overflow-visible backdrop:bg-black/85" style="width: fit-content; height: fit-content; max-width: none; max-height: none;">
            <div class="flex flex-col items-center">
                <div class="relative">
                    <img data-type7-modal-img src="" alt="" class="block w-auto h-auto object-contain" style="max-width: 92vw; max-height: 80vh;">

                    <button type="button" data-type7-close aria-label="Close" class="absolute top-3 right-3 w-11 h-11 flex items-center justify-center bg-black/50 text-white hover:bg-black/70 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </button>

                    <button type="button" data-type7-prev aria-label="Previous photo" class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center bg-black/50 text-white hover:bg-black/70 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5L8 12L15 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>

                    <button type="button" data-type7-next aria-label="Next photo" class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center bg-black/50 text-white hover:bg-black/70 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5L16 12L9 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <p data-type7-modal-caption class="mt-3 text-center text-white text-fluid-body" aria-live="polite"></p>
            </div>
        </dialog>
    </section>
@endif