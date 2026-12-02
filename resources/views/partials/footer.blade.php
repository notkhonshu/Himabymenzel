@php
    $addressLines = $footer['address_lines'] ?? [];
    $mapUrl       = $footer['map_url'] ?? '';
    $explore      = $footer['explore'] ?? [];
    $rooms        = $footer['rooms'] ?? [];
    $socials      = $footer['socials'] ?? [];
    $bookUrl      = $footer['book_url'] ?? '';

    $hasEmail   = filled($footer['email'] ?? '');
    $hasWa      = filled($footer['whatsapp'] ?? '') && filled($footer['whatsapp_url'] ?? '');
    $hasTel     = filled($footer['tel'] ?? '') && filled($footer['tel_url'] ?? '');
    $hasContact = $hasEmail || $hasWa || $hasTel;

    $headingClass = 'mb-3 text-fluid-body uppercase tracking-[0.16em] text-white/50';
@endphp

<footer class="site-footer bg-dark text-on-media font-body font-light overflow-hidden">
    <div class="max-w-7xl mx-auto px-7 pt-20 md:pt-28">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
            <nav aria-label="Explore">
                @if (count($explore))
                    <p class="{{ $headingClass }}">Explore</p>
                    <div class="flex flex-col items-start">
                        @foreach ($explore as $link)
                            <a href="{{ $link['url'] }}" class="f-link text-fluid-body">{{ $link['title'] }}</a>
                        @endforeach
                    </div>
                @endif
            </nav>

            <nav aria-label="Accommodation">
                @if (count($rooms))
                    <p class="{{ $headingClass }}">Accommodation</p>
                    <div class="flex flex-col items-start">
                        @foreach ($rooms as $room)
                            <a href="{{ $room['url'] }}" class="f-link text-fluid-body">{{ $room['title'] }}</a>
                        @endforeach
                    </div>

                    <a href="{{ $footer['rooms_url'] }}" class="f-link mt-2 text-fluid-body text-accent">View all rooms</a>
                @endif
            </nav>

            <div>
                @if ($hasContact)
                    <p class="{{ $headingClass }}">Contact</p>

                    <ul class="footer-contact flex flex-col items-start text-fluid-body text-white/90">
                        @if ($hasEmail)
                            <li>
                                <a href="{{ $footer['email_url'] }}" class="f-link text-fluid-body">{{ $footer['email'] }}</a>
                            </li>
                        @endif

                        @if ($hasWa)
                            <li>
                                <a href="{{ $footer['whatsapp_url'] }}" rel="noopener noreferrer"
                                   class="f-link text-fluid-body">WhatsApp: {{ $footer['whatsapp'] }}</a>
                            </li>
                        @endif

                        @if ($hasTel)
                            <li>
                                <a href="{{ $footer['tel_url'] }}" class="f-link text-fluid-body">{{ $footer['tel'] }}</a>
                            </li>
                        @endif
                    </ul>
                @endif

                @if (filled($bookUrl))
                    <a href="{{ $bookUrl }}" rel="noopener noreferrer"
                       class="mt-5 inline-block border border-white/30 px-5 py-2.5 text-fluid-body uppercase tracking-[0.16em] text-white transition hover:bg-white hover:text-black">
                        Book Now
                    </a>
                @endif
            </div>

            <div>
                @if (count($addressLines) || filled($mapUrl))
                    <p class="{{ $headingClass }}">Visit</p>

                    @if (count($addressLines))
                        <address class="not-italic text-fluid-body text-white/90">
                            @foreach ($addressLines as $line)
                                {{ $line }}<br>
                            @endforeach
                        </address>
                    @endif

                    @if (filled($mapUrl))
                        <a href="{{ $mapUrl }}" rel="noopener noreferrer"
                           class="f-link mt-2 text-fluid-body text-accent">View on map</a>
                    @endif
                @endif
            </div>
        </div>

        <div class="mt-14 md:mt-16 pt-5 border-t border-white/15 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
            <p class="text-fluid-body text-white/50">
                &copy; {{ date('Y') }} {{ config('app.name') . ' by Menzel' }}
            </p>

            <div class="flex justify-end gap-5">
                @if (count($socials))
                    <ul class="footer-social flex items-center gap-3">
                        @foreach ($socials as $social)
                            <li>
                                <a href="{{ $social['url'] }}" rel="noopener noreferrer" aria-label="{{ $social['title'] }}" title="{{ $social['title'] }}" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 text-white/80 transition hover:border-white hover:text-white">
                                    <i class="ti {{ $social['icon'] }} text-fluid-body"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <p class="flex items-center gap-2 text-fluid-body tracking-[0.08em] text-white/70">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Bali
                    <time data-footer-clock datetime="{{ now('Asia/Makassar')->format('H:i') }}">{{ now('Asia/Makassar')->format('H:i') }}</time>
                    WITA
                </p>
            </div>
        </div>
    </div>
</footer>