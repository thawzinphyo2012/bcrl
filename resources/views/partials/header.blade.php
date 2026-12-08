@php
    $links = [
        ['route' => 'home', 'match' => 'home', 'no' => '01', 'label' => __('site.nav.home')],
        ['route' => 'artists.index', 'match' => 'artists.*', 'no' => '02', 'label' => __('site.nav.artists')],
        ['route' => 'music.index', 'match' => 'music.*', 'no' => '03', 'label' => __('site.nav.music')],
        ['route' => 'about', 'match' => 'about', 'no' => '04', 'label' => __('site.nav.about')],
        ['route' => 'auditions.index', 'match' => 'auditions.*', 'no' => '05', 'label' => __('site.nav.auditions')],
        ['route' => 'business.index', 'match' => 'business.*', 'no' => '06', 'label' => __('site.nav.business')],
        ['route' => 'news.index', 'match' => 'news.*', 'no' => '07', 'label' => __('site.nav.news')],
    ];

    if (auth()->check()) {
        if (auth()->user()->is_admin) {
            $links[] = ['route' => 'admin.dashboard', 'match' => 'admin.*', 'no' => '08', 'label' => __('site.nav.dashboard')];
        } else {
            $links[] = ['route' => 'dashboard', 'match' => 'dashboard', 'no' => '08', 'label' => __('site.nav.dashboard')];
        }
    } else {
        $links[] = ['route' => 'login', 'match' => 'login', 'no' => '08', 'label' => __('site.nav.account')];
    }

    $locale = app()->getLocale();
    $localeOptions = [
        'en' => __('site.lang.en'),
        'my' => __('site.lang.my'),
        'zh' => __('site.lang.zh'),
    ];
    $currentLocaleLabel = $localeOptions[$locale] ?? $localeOptions['en'];
@endphp

<header class="site-header">
    @include('partials.brand', ['logoOnly' => true, 'size' => 44, 'markClass' => 'mark-header'])
    <div class="header-actions">
        <button
            class="icon-pill"
            type="button"
            data-theme-toggle
            aria-label="{{ __('site.theme.to_light') }}"
            title="{{ __('site.theme.to_light') }}"
        >
            <span data-theme-icon aria-hidden="true">☀</span>
        </button>

        <div class="lang-menu" data-lang-menu>
            <button
                class="lang-pill"
                type="button"
                data-lang-toggle
                aria-expanded="false"
                aria-haspopup="listbox"
                aria-controls="lang-menu-list"
                aria-label="{{ __('site.lang.switch') }}"
                title="{{ __('site.lang.switch') }}"
            >
                <span data-lang-current>{{ $currentLocaleLabel }}</span>
                <span class="lang-chevron" aria-hidden="true"></span>
            </button>
            <div class="lang-dropdown" id="lang-menu-list" role="listbox" data-lang-panel hidden aria-hidden="true">
                @foreach ($localeOptions as $code => $label)
                    <form method="POST" action="{{ route('locale.update') }}" class="lang-option-form">
                        @csrf
                        <input type="hidden" name="locale" value="{{ $code }}">
                        <button
                            class="lang-option {{ $locale === $code ? 'is-active' : '' }}"
                            type="submit"
                            role="option"
                            aria-selected="{{ $locale === $code ? 'true' : 'false' }}"
                        >{{ $label }}</button>
                    </form>
                @endforeach
            </div>
        </div>

        @auth
            <a class="lang-pill auth-pill" href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}">{{ __('site.nav.dashboard') }}</a>
        @else
            <a class="lang-pill auth-pill" href="{{ route('login') }}">{{ __('site.nav.account') }}</a>
        @endauth

        <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-menu" aria-label="{{ __('site.nav.open_menu') }}">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<div class="nav-drawer" id="site-menu" data-nav hidden>
    <button class="nav-backdrop" type="button" data-nav-backdrop aria-label="{{ __('site.nav.close_menu') }}"></button>
    <div class="nav-panel" role="dialog" aria-modal="true" aria-label="{{ __('site.nav.menu') }}">
        <div class="nav-panel-top">
            @include('partials.brand', ['logoOnly' => true, 'size' => 48, 'markClass' => 'mark-header'])
            <button class="nav-close" type="button" data-nav-toggle>{{ __('site.nav.close') }}</button>
        </div>
        <nav aria-label="Primary">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @if (request()->routeIs($link['match'])) aria-current="page" @endif>
                    <span>{{ $link['no'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-line" type="submit">{{ __('site.nav.logout') }}</button>
            </form>
        @endauth

        <p class="nav-foot">{{ __('site.motto') }}</p>
    </div>
</div>
