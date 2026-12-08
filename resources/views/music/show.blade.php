@extends('layouts.app')

@section('title', $song->title)
@section('description', $song->title.' by '.$song->group->name.'. '.$song->description)

@section('content')
    <article class="section">
        <p class="kicker"><a href="{{ route('music.index') }}">{{ __('pages.music.title') }}</a> · {{ $song->group->name }}</p>
        <div class="song-layout">
            <div class="cover" style="{{ $song->group->bandStyle() }}">
                @if ($song->posterUrl())
                    <img src="{{ $song->posterUrl() }}" alt="Poster for {{ $song->title }}">
                @else
                    <span>{{ $song->group->name }}</span>
                    <strong>{{ $song->title }}</strong>
                @endif
            </div>
            <div class="player">
                <h1 class="display">{{ $song->title }}</h1>
                <p class="meta">{{ __('pages.music.show_meta', ['date' => $song->released_on->format('F Y'), 'genre' => $song->group->genre]) }}</p>
                <p>{{ $song->description }}</p>
                @if ($song->audioUrl())
                    <audio controls preload="none" src="{{ $song->audioUrl() }}">
                        <a href="{{ $song->audioUrl() }}">{{ __('pages.common.play_audio') }}</a>
                    </audio>
                @endif
                <div class="actions">
                    @if ($song->listen_url)
                        <a class="btn btn-ink" href="{{ $song->listen_url }}" target="_blank" rel="noopener noreferrer">{{ __('pages.common.open_listen_link') }}</a>
                    @endif
                    <a class="btn btn-line" href="{{ route('artists.show', $song->group) }}">{{ $song->group->name }}</a>
                </div>
                <dl class="song-credits">
                    @foreach ($song->credits() as $role => $name)
                        <div>
                            <dt>{{ $role }}</dt>
                            <dd class="{{ $name ? '' : 'pending' }}">{{ $name ?: __('pages.common.to_be_credited') }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <p class="kicker">{{ __('pages.common.more_from', ['name' => $song->group->name]) }}</p>
                <h2>{{ __('pages.common.keep_listening') }}</h2>
            </div>
            <div class="poster-grid">
                @foreach ($related as $item)
                    @include('partials.song-card', ['song' => $item])
                @endforeach
            </div>
        </section>
    @endif
@endsection