@extends('layouts.app')

@section('title', __('pages.music.title'))
@section('description', __('pages.music.meta'))

@section('content')
    <header class="page-hero about-hero">
        <div class="about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/music/hero.jpg') }}" alt="">
        </div>
        <p class="hero-watermark" aria-hidden="true">MUSIC</p>
        <div class="about-hero-copy">
            <p class="kicker">{{ __('pages.music.kicker') }}</p>
            <h1>{{ __('pages.music.heading') }}</h1>
            <p class="lede">{{ __('pages.music.lede') }}</p>
            <p>{{ __('pages.music.lede_2') }}</p>
            <div class="actions">
                <a class="btn btn-ink" href="#playlists">{{ __('pages.music.cta_listen') }}</a>
                <a class="btn btn-line" href="{{ config('bcrl.explore_url') }}" target="_blank" rel="noopener noreferrer">{{ __('pages.music.cta_explore') }}</a>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.music.latest_kicker') }}</p>
            <h2>{{ __('pages.music.latest_title') }}</h2>
        </div>
        <div class="poster-grid">
            @foreach ($latest as $song)
                @include('partials.song-card', ['song' => $song])
            @endforeach
        </div>
    </section>

    <section class="section" id="playlists">
        <div class="section-head">
            <p class="kicker">{{ __('pages.music.playlists_kicker') }}</p>
            <h2>{{ __('pages.music.playlists_title') }}</h2>
            <p>{{ __('pages.music.playlists_text') }}</p>
            <p class="note">{{ __('pages.music.playlists_note') }}</p>
        </div>
        <nav class="month-jump" aria-label="{{ __('pages.common.months') }}">
            @foreach ($months as $label => $monthSongs)
                <a href="#month-{{ \Illuminate\Support\Str::slug($label) }}">{{ $label }}</a>
            @endforeach
        </nav>
        @foreach ($months as $label => $monthSongs)
            <section class="month-block" id="month-{{ \Illuminate\Support\Str::slug($label) }}">
                <h3>{{ $label }}</h3>
                <div class="poster-grid">
                    @foreach ($monthSongs as $song)
                        @include('partials.song-card', ['song' => $song])
                    @endforeach
                </div>
            </section>
        @endforeach
    </section>

    <section class="section" id="album">
        <div class="section-head">
            <p class="kicker">{{ __('pages.music.album_kicker') }}</p>
            <h2>{{ __('pages.music.album_title') }}</h2>
            <p>{{ __('pages.music.album_text') }}</p>
        </div>
        <div class="sleeve">
            <ol>
                @foreach ($highlights as $song)
                    <li>
                        <span>{{ str_pad((string) $song->highlight_position, 2, '0', STR_PAD_LEFT) }}</span>
                        <a href="{{ route('music.show', $song) }}">{{ $song->title }} <small>{{ $song->group->name }}</small></a>
                        <a class="play-text-link" href="{{ route('music.show', $song) }}"><span class="play-ico" aria-hidden="true"></span>{{ __('pages.common.listen') }}</a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section" id="credits">
        <div class="section-head">
            <p class="kicker">{{ __('pages.music.credits_kicker') }}</p>
            <h2>{{ __('pages.music.credits_title') }}</h2>
            <p>{{ __('pages.music.credits_text') }}</p>
        </div>
        <div class="content-box credit-box">
            <div class="credit-list" role="table" aria-label="Song credits">
                <div class="credit credit-head" role="row">
                    <span role="columnheader">{{ __('pages.music.credit_artist') }}</span>
                    <span role="columnheader">{{ __('pages.music.credit_song') }}</span>
                    <span role="columnheader">{{ __('pages.music.credit_role') }}</span>
                    <span role="columnheader">{{ __('pages.music.credit_name') }}</span>
                </div>
                @foreach ($songs as $song)
                    <article class="credit" role="row">
                        <p class="meta credit-meta" role="cell">{{ $song->group->name }} · {{ $song->released_on->format('F Y') }}</p>
                        <div class="credit-song" role="cell">
                            <h3><a href="{{ route('music.show', $song) }}">{{ $song->title }}</a></h3>
                            <p>{{ $song->description }}</p>
                            <a class="text-link play-text-link credit-listen-mobile" href="{{ route('music.show', $song) }}"><span class="play-ico" aria-hidden="true"></span>{{ __('pages.common.listen_here') }}</a>
                        </div>
                        <dl class="credit-roles" role="cell">
                            @foreach ($song->credits() as $role => $name)
                                <div>
                                    <dt>{{ $role }}</dt>
                                </div>
                            @endforeach
                        </dl>
                        <div class="credit-values" role="cell">
                            @foreach ($song->credits() as $role => $name)
                                <p class="{{ $name ? '' : 'pending' }}">{{ $name ?: __('pages.common.to_be_credited') }}</p>
                            @endforeach
                            <a class="text-link play-text-link" href="{{ route('music.show', $song) }}"><span class="play-ico" aria-hidden="true"></span>{{ __('pages.common.listen_here') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.music.label_kicker') }}</p>
            <h2>{{ __('pages.music.label_title') }}</h2>
            <p>{{ __('pages.music.label_text') }}</p>
        </div>
        <div class="chips">
            @foreach (\App\Support\LocaleLabels::musicStoryCategories() as $category)
                <a href="{{ route('news.index', ['category' => $category]) }}">{{ \App\Support\LocaleLabels::musicChipLabel($category) }}</a>
            @endforeach
        </div>
        <div class="story-grid news-grid" style="margin-top:16px">
            @forelse ($stories as $post)
                <article class="news-card">
                    <p class="meta">{{ \App\Support\LocaleLabels::newsCategory($post->category) }}</p>
                    <h3><a href="{{ route('news.show', $post) }}">{{ $post->title }}</a></h3>
                    <p>{{ $post->excerpt }}</p>
                </article>
            @empty
                <article class="empty-card">
                    <h3>{{ __('pages.music.gathering_empty_title') }}</h3>
                    <p>{{ __('pages.music.gathering_empty_text') }}</p>
                </article>
            @endforelse
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.music.interviews_kicker') }}</p>
            <h2>{{ __('pages.music.interviews_title') }}</h2>
            <p>{{ __('pages.music.interviews_text') }}</p>
        </div>
        @forelse ($interviews as $post)
            <article class="news-card">
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->excerpt }}</p>
                @if ($post->youtubeId())
                    <iframe class="frame" src="https://www.youtube-nocookie.com/embed/{{ $post->youtubeId() }}" title="{{ $post->title }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                @endif
            </article>
        @empty
            <article class="empty-card">
                <h3>{{ __('pages.music.interview_empty_title') }}</h3>
                <p>{{ __('pages.music.interview_empty_text') }}</p>
            </article>
        @endforelse
    </section>
@endsection