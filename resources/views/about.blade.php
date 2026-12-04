@extends('layouts.app')

@section('title', __('pages.about.title'))
@section('description', __('pages.about.meta'))

@section('content')
    <header class="page-hero about-hero about-page-hero">
        <div class="about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/about/hero.jpg') }}" alt="">
        </div>
        <div class="about-hero-copy">
            <p class="kicker">{{ __('pages.about.kicker') }}</p>
            <h1>{{ __('pages.about.heading') }}</h1>
            <p class="lede">{{ __('pages.about.lede') }}</p>
            <div class="actions about-hero-actions">
                <a class="btn btn-gold" href="#founders">{{ __('pages.about.cta_founders') }}</a>
                <a class="btn btn-line" href="{{ route('auditions.apply') }}">{{ __('pages.about.cta_join') }}</a>
            </div>
        </div>
    </header>

    <section class="about-manifesto" aria-label="BCRL credo">
        <p class="about-manifesto-mark" aria-hidden="true">BCRL</p>
        <blockquote>
            <p>{{ __('pages.about.manifesto') }}</p>
        </blockquote>
        <ul class="about-value-rail" aria-label="Core values">
            @foreach (__('pages.about.values') as $value)
                <li>{{ $value }}</li>
            @endforeach
        </ul>
    </section>

    <section class="section about-pillars-section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.about.pillars_kicker') }}</p>
            <h2>{{ __('pages.about.pillars_title') }}</h2>
            <p>{{ __('pages.about.pillars_lede') }}</p>
        </div>
        <div class="belief-grid about-pillars">
            <article class="card glow-card about-pillar">
                <div class="about-pillar-media">
                    <img src="{{ asset('images/about/belief.jpg') }}" alt="">
                    <span class="about-pillar-index">01</span>
                </div>
                <p class="kicker">{{ __('pages.about.belief_kicker') }}</p>
                <h3>{{ __('pages.about.belief_title') }}</h3>
                <p>{{ __('pages.about.belief_text') }}</p>
            </article>
            <article class="card glow-card about-pillar">
                <div class="about-pillar-media">
                    <img src="{{ asset('images/about/purpose.jpg') }}" alt="">
                    <span class="about-pillar-index">02</span>
                </div>
                <p class="kicker">{{ __('pages.about.purpose_kicker') }}</p>
                <h3>{{ __('pages.about.purpose_title') }}</h3>
                <p>{{ __('pages.about.purpose_text') }}</p>
            </article>
            <article class="card glow-card about-pillar">
                <div class="about-pillar-media">
                    <img src="{{ asset('images/about/mission.jpg') }}" alt="">
                    <span class="about-pillar-index">03</span>
                </div>
                <p class="kicker">{{ __('pages.about.mission_kicker') }}</p>
                <h3>{{ __('pages.about.mission_title') }}</h3>
                <p>{{ __('pages.about.mission_text') }}</p>
            </article>
        </div>
    </section>

    <section class="section about-vision about-vision-stage">
        <div class="about-vision-media" aria-hidden="true">
            <img src="{{ asset('images/about/vision.jpg') }}" alt="">
            <span class="about-vision-frame"></span>
        </div>
        <div class="section-head about-vision-copy">
            <p class="kicker">{{ __('pages.about.vision_kicker') }}</p>
            <h2>{{ __('pages.about.vision_title') }}</h2>
            <p class="lede">{{ __('pages.about.vision_lede') }}</p>
            <p>{{ __('pages.about.vision_text') }}</p>
            <div class="about-vision-tags">
                @foreach (__('pages.about.vision_tags') as $tag)
                    <span>{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section about-founders-section" id="founders">
        <div class="section-head">
            <p class="kicker">{{ __('pages.about.founders_kicker') }}</p>
            <h2>{{ __('pages.about.founders_title') }}</h2>
            <p>{{ __('pages.about.founders_lede') }}</p>
        </div>
        <div class="founder-grid">
            @foreach ($founders as $founder)
                <article class="founder glow-card about-founder">
                    <div class="about-founder-top">
                        <div class="founder-mark">
                            <img src="{{ asset('images/bcrl-logo.png') }}" alt="" width="56" height="56">
                        </div>
                        <p class="about-founder-num">0{{ $founder->sort_order }}</p>
                    </div>
                    <h3>{{ $founder->name }}</h3>
                    <p class="about-founder-role">{{ $founder->role }}</p>
                    <p>{{ $founder->bio }}</p>
                </article>
            @endforeach
        </div>
    </section>

    @include('partials.finale')
@endsection