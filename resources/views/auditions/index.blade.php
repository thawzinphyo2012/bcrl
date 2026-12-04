@extends('layouts.app')

@section('title', __('pages.auditions.title'))
@section('description', __('pages.auditions.meta'))

@section('content')
    <header class="page-hero about-hero auditions-hero">
        <div class="about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/auditions/hero.jpg') }}" alt="">
        </div>
        <p class="hero-watermark" aria-hidden="true">JOIN</p>
        <div class="about-hero-copy">
            <p class="kicker">{{ __('pages.auditions.kicker') }}</p>
            <h1 class="display">{{ __('pages.auditions.heading') }}</h1>
            <p class="lede">{{ __('pages.auditions.lede') }}</p>
            <p>{{ __('pages.auditions.lede_2') }}</p>
            <div class="actions">
                <a class="btn btn-gold" href="{{ route('auditions.apply') }}">{{ __('pages.common.apply_now') }}</a>
                <a class="btn btn-line" href="#faq">{{ __('pages.auditions.cta_faq') }}</a>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="section-head">
            <p class="kicker">{{ __('pages.auditions.join_kicker') }}</p>
            <h2>{{ __('pages.auditions.join_title') }}</h2>
            <p>{{ __('pages.auditions.join_text_1') }}</p>
            <p>{{ __('pages.auditions.join_text_2') }}</p>
        </div>
        <div class="belief-grid about-pillars">
            <article class="card glow-card about-pillar">
                <div class="about-pillar-media">
                    <img src="{{ asset('images/auditions/start.jpg') }}" alt="">
                </div>
                <p class="meta">01</p>
                <h3>{{ __('pages.auditions.step_apply') }}</h3>
                <p>{{ __('pages.auditions.step_apply_text') }}</p>
            </article>
            <article class="card glow-card about-pillar">
                <div class="about-pillar-media">
                    <img src="{{ asset('images/auditions/join.jpg') }}" alt="">
                </div>
                <p class="meta">02</p>
                <h3>{{ __('pages.auditions.step_review') }}</h3>
                <p>{{ __('pages.auditions.step_review_text') }}</p>
            </article>
            <article class="card glow-card about-pillar">
                <div class="about-pillar-media">
                    <img src="{{ asset('images/auditions/grow.jpg') }}" alt="">
                </div>
                <p class="meta">03</p>
                <h3>{{ __('pages.auditions.step_grow') }}</h3>
                <p>{{ __('pages.auditions.step_grow_text') }}</p>
            </article>
        </div>
        <div class="actions">
            <a class="btn btn-gold" href="{{ route('auditions.apply') }}">{{ __('pages.common.apply_now') }}</a>
        </div>
        <p class="note">{{ __('pages.auditions.apply_note') }}</p>
    </section>

    <section class="section" id="faq">
        <div class="section-head">
            <p class="kicker">{{ __('pages.auditions.faq_kicker') }}</p>
            <h2>{{ __('pages.auditions.faq_title') }}</h2>
        </div>
        <div class="faq">
            @foreach ($faqItems as $index => $item)
                <details @if ($index === 0) open @endif>
                    <summary>
                        <span class="faq-num">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="faq-q"><strong>{{ $item['q'] }}</strong></span>
                        <span class="faq-chevron" aria-hidden="true"></span>
                    </summary>
                    <div class="faq-panel">
                        <p>{{ $item['a'] }}</p>
                    </div>
                </details>
            @endforeach
        </div>
    </section>

    <section class="section" id="reviews">
        <div class="section-head">
            <p class="kicker">{{ __('pages.auditions.reviews_kicker') }}</p>
            <h2>{{ __('pages.auditions.reviews_title') }}</h2>
            <p>{{ __('pages.auditions.reviews_text') }}</p>
        </div>
        <div class="news-grid">
            @forelse ($reviews as $review)
                <blockquote class="review">
                    <p>“{{ $review->quote }}”</p>
                    <footer>
                        <strong>{{ $review->name }}</strong>
                        <span class="meta">{{ $review->group_name }}</span>
                    </footer>
                </blockquote>
            @empty
                <article class="empty-card">
                    <h3>{{ __('pages.auditions.reviews_empty_title') }}</h3>
                    <p>{{ __('pages.auditions.reviews_empty_text') }}</p>
                </article>
            @endforelse
        </div>
    </section>
@endsection