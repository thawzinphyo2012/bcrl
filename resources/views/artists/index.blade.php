@extends('layouts.app')

@section('title', __('pages.artists.title'))
@section('description', __('pages.artists.meta'))

@section('content')
    <header class="page-hero about-hero">
        <div class="about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/artists/hero.jpg') }}" alt="">
        </div>
        <p class="hero-watermark" aria-hidden="true">ARTISTS</p>
        <div class="about-hero-copy">
            <p class="kicker">{{ __('pages.artists.kicker') }}</p>
            <h1>{{ __('pages.artists.heading') }}</h1>
            <p class="lede">{{ __('pages.artists.lede') }}</p>
        </div>
    </header>

    <section class="section">
        <div class="band-list">
            @foreach ($groups as $group)
                @include('partials.band-card', [
                    'group' => $group,
                    'membersLabel' => $group->localizedConcept(),
                    'meta' => e(__('pages.common.members', ['count' => $group->members_count])).'<br>'.e($group->localizedGenre()),
                ])
            @endforeach
        </div>
    </section>
@endsection