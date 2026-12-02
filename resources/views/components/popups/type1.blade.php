@php
    $d = $section_data ?? [];
    $id = $d['id'] ?? 'popup_bottom';
    $title = $d['title'] ?? '';
    $period = $d['period'] ?? null;
    $description = $d['description'] ?? null;
    $featureImage = $d['feature_image'] ?? null;
    $priceLabel = $d['price_label'] ?? 'Start From';
    $currency = $d['currency'] ?? 'IDR';
    $price = $d['price'] ?? null;
    $priceText = is_numeric($price) ? $currency . ' ' . number_format($price, 0, ',', '.') : $price;
    $cta = $d['cta'] ?? [];
    $ctaTitle = $cta['title'] ?? 'Book Now';
    $ctaLink = $cta['link'] ?? '#';
    $delay = (int) ($d['delay'] ?? 1500);
    $remember = $d['remember'] ?? true;
@endphp

<aside id="{{ $id }}" role="dialog" aria-label="{{ $title }}" data-popup-type1 data-popup-delay="{{ $delay }}" data-popup-remember="{{ $remember ? '1' : '0' }}" class="font-body invisible fixed bottom-4 left-4 z-[9999] w-[calc(100%-2rem)] max-w-[560px] translate-y-6 opacity-0 transition-[opacity,transform,visibility] duration-500 ease-out motion-reduce:transition-none">
    <div class="relative flex gap-4 bg-white p-3 shadow-[0_12px_40px_rgba(41,42,34,0.25)]">
        @if ($featureImage)
            <div class="bg-background-secondary relative w-28 shrink-0 self-stretch overflow-hidden sm:w-48">
                <img src="{{ $featureImage }}" alt="{{ $title }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
            </div>
        @endif

        <div class="flex min-w-0 flex-1 flex-col pr-7 pt-1 sm:pr-8">
            <h3 class="font-heading text-fluid-lead text-dark font-semibold">{{ $title }}</h3>

            @if ($period)
                <p class="text-fluid-small text-body mt-3">{{ $period }}</p>
            @endif

            @if ($description)
                <p class="text-fluid-small text-body {{ $period ? 'mt-1' : 'mt-3' }}">{{ $description }}</p>
            @endif

            <div class="mt-auto flex items-end justify-between gap-3 pt-4">
                @if ($priceText)
                    <div class="min-w-0">
                        <p class="text-fluid-small text-light">{{ $priceLabel }}</p>
                        <p class="text-fluid-lead text-dark font-semibold">{{ $priceText }}</p>
                    </div>
                @endif

            </div>
            <a href="{{ $ctaLink }}" class="btn btn-outline mr-auto shrink-0">
                {{ $ctaTitle }}
            </a>
        </div>

        <button type="button" data-popup-close aria-label="Close" class="text-dark hover:text-accent absolute right-3 top-3 flex h-6 w-6 items-center justify-center transition-colors duration-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-secondary-black)]">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6l-12 12"/>
                <path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
</aside>