@extends('layouts.app')

@section('title', $group->name)
@section('description', $group->name.' — '.$group->localizedConcept().'. '.$group->localizedSummary())

@section('content')
    @php
        $homeUrl = route('home');
        $artistsUrl = route('artists.index');
        $previousPath = rtrim((string) parse_url(url()->previous(), PHP_URL_PATH), '/') ?: '/';
        $homePath = rtrim((string) parse_url($homeUrl, PHP_URL_PATH), '/') ?: '/';
        $artistsPath = rtrim((string) parse_url($artistsUrl, PHP_URL_PATH), '/') ?: '/';
        $cameFromHome = $previousPath === $homePath;
        $backUrl = $cameFromHome ? $homeUrl : $artistsUrl;
        $backAria = $cameFromHome ? __('pages.common.back_home') : __('pages.common.back_artists');
    @endphp
    <section class="section group-detail">
        <a
            class="page-back"
            href="{{ $backUrl }}"
            aria-label="{{ $backAria }}"
            data-smart-back
            data-home-url="{{ $homeUrl }}"
            data-artists-url="{{ $artistsUrl }}"
            data-home-label="{{ __('pages.common.back_home') }}"
            data-artists-label="{{ __('pages.common.back_artists') }}"
        >
            <span class="page-back-arrow" aria-hidden="true"></span>
            <span>{{ __('pages.common.back') }}</span>
        </a>

        <header class="identity" style="{{ $group->bandStyle() }}">
            <div class="logo-slot">
                @if ($group->logoUrl())
                    <img src="{{ $group->logoUrl() }}" alt="{{ $group->name }} logo">
                @else
                    @include('partials.mark', ['class' => 'mark-group', 'alt' => 'BCRL', 'width' => 96, 'height' => 96])
                @endif
            </div>
            <div>
                <p class="kicker">{{ __('pages.common.group', ['no' => str_pad((string) $group->sort_order, 2, '0', STR_PAD_LEFT)]) }}</p>
                <h1>{{ $group->name }}</h1>
                <p>{{ $group->localizedConcept() }}</p>
                <p>{{ __('pages.common.members_genre', ['count' => $group->members->count(), 'genre' => $group->localizedGenre()]) }}</p>
                <div class="actions">
                    <a class="btn btn-gold" href="{{ $group->telegram_url }}" target="_blank" rel="noopener noreferrer">{{ __('pages.common.official_channel') }}</a>
                    <a class="btn btn-line" href="{{ route('artists.index') }}">{{ __('pages.common.all_artists') }}</a>
                </div>
            </div>
        </header>
        <p class="lede" style="margin-top:18px">{{ $group->localizedSummary() }}</p>
    </section>

    <section class="section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.artist.members_kicker') }}</p>
            <h2>{{ __('pages.artist.members_title', ['name' => $group->name]) }}</h2>
            <p>{{ __('pages.common.members_of', ['count' => $group->members->count(), 'name' => $group->name]) }}</p>
        </div>
        <ul class="member-grid" style="{{ $group->bandStyle() }}">
            @foreach ($group->members as $member)
                <li class="member">
                    <div class="portrait">
                        @if ($member->photoUrl())
                            <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }} of {{ $group->name }}">
                        @else
                            <span>{{ $member->initials() }}</span>
                        @endif
                    </div>
                    <h3>{{ $member->name }}</h3>
                    @if ($member->localizedBio())
                        <p>{{ $member->localizedBio() }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

    <section class="section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.artist.songs_kicker') }}</p>
            <h2>{{ __('pages.artist.songs_title') }}</h2>
        </div>
        <div class="poster-grid">
            @foreach ($group->songs as $song)
                @include('partials.song-card', ['song' => $song])
            @endforeach
        </div>
    </section>
@endsection