<header id="site-navbar" data-navbar data-scrolled="false" class="fixed top-0 inset-x-0 z-50 transition-colors duration-300">
    <nav class="w-full mx-auto px-7 h-24 flex items-center justify-between lg:grid lg:grid-cols-[1fr_auto_1fr]" aria-label="Main navigation">
        <a href="{{ route('index') }}" class="shrink-0">
            <img data-navbar-logo src="{{ asset('assets/img/metadata/logo/logo.png') }}" alt="{{ config('app.name') }}" class="h-20 w-auto transition-[filter] duration-300">
        </a>

        <ul class="hidden lg:flex items-center gap-8">
            @foreach ($navbarmenu as $menu)
                @if (!empty($menu['sub_menu']))
                    <li class="relative group">
                        @if (filled($menu['url']))
                            <a href="{{ $menu['url'] }}" data-navbar-link data-active="{{ $menu['active'] ? 'true' : 'false' }}" class="flex items-center gap-1 text-fluid-body font-medium transition-colors duration-300">
                        @else
                            <button type="button" data-navbar-link data-active="{{ $menu['active'] ? 'true' : 'false' }}" aria-haspopup="true" class="flex items-center gap-1 text-fluid-body font-medium transition-colors duration-300">
                        @endif
                            {{ $menu['title'] }}
                            <svg class="w-3 h-3 transition-transform duration-300 group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                                <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        @if (filled($menu['url']))
                            </a>
                        @else
                            </button>
                        @endif
                        <ul class="absolute left-0 top-full pt-3 min-w-[220px] opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 transition-all duration-300">
                            <li class="bg-background border border-theme shadow-lg py-2">
                                <ul>
                                    @foreach ($menu['sub_menu'] as $sub)
                                        @php
                                            $subChildren = $sub['sub_menu'] ?? [];
                                            $subHasUrl   = filled($sub['url'] ?? '');
                                            $subRow      = 'flex w-full items-center justify-between gap-4 px-5 py-2 text-left text-fluid-body hover:bg-section hover:text-primary transition-colors duration-200 '
                                                         . (!empty($sub['active']) ? 'text-primary' : 'text-body');
                                        @endphp

                                        <li class="relative {{ !empty($subChildren) ? 'group/sub' : '' }}">
                                            @if ($subHasUrl)
                                                <a href="{{ $sub['url'] }}" @if (!empty($sub['active'])) aria-current="page" @endif @if (!empty($subChildren)) aria-haspopup="true" @endif class="{{ $subRow }}">
                                            @else
                                                <button type="button" aria-haspopup="true" class="{{ $subRow }}">
                                            @endif
                                                <span>{{ $sub['title'] }}</span>
                                                @if (!empty($subChildren))
                                                    <svg class="w-2 h-3 shrink-0" viewBox="0 0 8 12" fill="none" aria-hidden="true">
                                                        <path d="M1 1L6 6L1 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                @endif
                                            @if ($subHasUrl)
                                                </a>
                                            @else
                                                </button>
                                            @endif
                                            @if (!empty($subChildren))
                                                <div class="absolute left-full top-0 pl-1 min-w-[240px] opacity-0 invisible -translate-x-2 group-hover/sub:opacity-100 group-hover/sub:visible group-hover/sub:translate-x-0 group-focus-within/sub:opacity-100 group-focus-within/sub:visible group-focus-within/sub:translate-x-0 transition-all duration-300">
                                                    <div class="bg-background border border-theme shadow-lg py-2">
                                                        <ul>
                                                            @foreach ($subChildren as $leaf)
                                                                <li>
                                                                    <a href="{{ $leaf['url'] }}" @if (!empty($leaf['active'])) aria-current="page" @endif class="block px-5 py-2 text-fluid-body hover:bg-section hover:text-primary transition-colors duration-200 {{ !empty($leaf['active']) ? 'text-primary' : 'text-body' }}">
                                                                        {{ $leaf['title'] }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </li>
                @else
                    <li>
                        <a href="{{ $menu['url'] }}" data-navbar-link data-active="{{ $menu['active'] ? 'true' : 'false' }}" @if ($menu['active']) aria-current="page" @endif class="text-fluid-body font-medium transition-colors duration-300">
                            {{ $menu['title'] }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>

        @if (filled($bookUrl))
            <div class="hidden lg:flex justify-end">
                <a href="{{ $bookUrl }}" rel="noopener" data-navbar-cta class="btn inline-block text-fluid-body bg-primary">
                    Book Now
                </a>
            </div>
        @endif

        <button type="button" data-navbar-toggle aria-label="Menu" aria-expanded="false" aria-controls="navbar-mobile" class="lg:hidden">
            <svg data-navbar-burger class="w-7 h-7 transition-colors duration-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>
        </button>
    </nav>
    <ul id="navbar-mobile" data-navbar-mobile class="lg:hidden hidden bg-background border-t border-theme px-7 py-4 space-y-1 max-h-[calc(100vh-6rem)] overflow-y-auto">
        @foreach ($navbarmenu as $menu)
            <li>
                @if (!empty($menu['sub_menu']))
                    <div class="flex items-center justify-between">
                        @if (filled($menu['url']))
                            <a href="{{ $menu['url'] }}" @if ($menu['active']) aria-current="page" @endif class="block py-2 text-fluid-body font-medium {{ $menu['active'] ? 'text-primary' : 'text-body' }}">
                                {{ $menu['title'] }}
                            </a>
                        @else
                            <span class="block py-2 text-fluid-body font-medium text-body">
                                {{ $menu['title'] }}
                            </span>
                        @endif
                        <button type="button" data-navbar-subtoggle aria-label="Toggle {{ $menu['title'] }}" aria-expanded="{{ $menu['active'] ? 'true' : 'false' }}" class="p-2 text-body">
                            <svg class="w-3 h-3 transition-transform duration-300 {{ $menu['active'] ? 'rotate-180' : '' }}" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                                <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                    <ul data-navbar-submenu class="pl-4 space-y-1 {{ $menu['active'] ? '' : 'hidden' }}">
                        @foreach ($menu['sub_menu'] as $sub)
                            @php
                                $subChildren = $sub['sub_menu'] ?? [];
                                $subHasUrl   = filled($sub['url'] ?? '');
                                $subOpen     = !empty($sub['active']);
                                $subText     = $subOpen ? 'text-primary' : 'text-muted';
                            @endphp
                            <li>
                                @if (!empty($subChildren))
                                    @if ($subHasUrl)
                                        <div class="flex items-center justify-between">
                                            <a href="{{ $sub['url'] }}" @if ($subOpen) aria-current="page" @endif class="block py-1.5 text-fluid-body {{ $subText }}">
                                                {{ $sub['title'] }}
                                            </a>

                                            <button type="button" data-navbar-subtoggle aria-label="Toggle {{ $sub['title'] }}" aria-expanded="{{ $subOpen ? 'true' : 'false' }}" class="p-2 text-body">
                                                <svg class="w-3 h-3 transition-transform duration-300 {{ $subOpen ? 'rotate-180' : '' }}" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                                                    <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </button>
                                        </div>
                                    @else
                                        <button type="button" data-navbar-subtoggle aria-expanded="{{ $subOpen ? 'true' : 'false' }}" class="flex w-full items-center justify-between py-1.5 text-left text-fluid-body {{ $subText }}">
                                            <span>{{ $sub['title'] }}</span>
                                            <span class="p-2 text-body">
                                                <svg class="w-3 h-3 transition-transform duration-300 {{ $subOpen ? 'rotate-180' : '' }}" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                                                    <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </button>
                                    @endif

                                    <ul data-navbar-submenu class="pl-4 space-y-1 {{ $subOpen ? '' : 'hidden' }}">
                                        @foreach ($subChildren as $leaf)
                                            <li>
                                                <a
                                                    href="{{ $leaf['url'] }}"
                                                    @if (!empty($leaf['active'])) aria-current="page" @endif
                                                    class="block py-1.5 text-fluid-body {{ !empty($leaf['active']) ? 'text-primary' : 'text-muted' }}"
                                                >
                                                    {{ $leaf['title'] }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <a href="{{ $sub['url'] ?? '#' }}" @if ($subOpen) aria-current="page" @endif class="block py-1.5 text-fluid-body {{ $subText }}">
                                        {{ $sub['title'] }}
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <a href="{{ $menu['url'] }}" @if ($menu['active']) aria-current="page" @endif class="block py-2 text-fluid-body font-medium {{ $menu['active'] ? 'text-primary' : 'text-body' }}">
                        {{ $menu['title'] }}
                    </a>
                @endif
            </li>
        @endforeach
    </ul>
</header>

@if (filled($bookUrl))
    <div id="mobile-book-bar" popover="manual" class="lg:hidden border-0 border-t border-theme bg-primary px-3.5 pt-2 pb-[max(0.75rem,env(safe-area-inset-bottom))]" style="position: fixed; inset: auto 0 0 0; margin: 0; width: 100%; height: auto; max-height: none; overflow: visible;">
        <a href="{{ $bookUrl }}" rel="noopener" data-navbar-cta class="btn flex w-full items-center justify-center text-fluid-body !text-white" style="color: #fff !important;">
            Book Now
        </a>
    </div>

    <style>
        #mobile-book-bar a,
        #mobile-book-bar a:hover,
        #mobile-book-bar a:focus,
        #mobile-book-bar a:active,
        #mobile-book-bar a:visited,
        #mobile-book-bar a[data-navbar-cta] {
            color: #fff !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var bar = document.getElementById('mobile-book-bar');
            if (bar && bar.showPopover) bar.showPopover();
        });
    </script>
@endif