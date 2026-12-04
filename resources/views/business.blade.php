@extends('layouts.app')

@section('title', __('pages.business.title'))
@section('description', __('pages.business.meta'))

@php
    $serviceImages = [
        'production' => 'images/business/production.jpg',
        'vocals' => 'images/business/vocals.jpg',
        'collaboration' => 'images/business/collab.jpg',
        'brand' => 'images/business/hero.jpg',
        'content' => 'images/home/album.jpg',
        'training' => 'images/auditions/join.jpg',
    ];
@endphp

@section('content')
    <header class="page-hero about-hero">
        <div class="about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/business/hero.jpg') }}" alt="">
        </div>
        <p class="hero-watermark" aria-hidden="true">STUDIO</p>
        <div class="about-hero-copy">
            <p class="kicker">{{ __('pages.business.kicker') }}</p>
            <h1>{{ __('pages.business.heading') }}</h1>
            <p class="lede">{{ __('pages.business.lede') }}</p>
            <p>{{ __('pages.business.lede_2') }}</p>
        </div>
    </header>

    <section class="section">
        <div class="service-grid about-pillars">
            @foreach ($services as $key => $service)
                <article class="service glow-card about-pillar">
                    @if (! empty($serviceImages[$key]))
                        <div class="about-pillar-media">
                            <img src="{{ asset($serviceImages[$key]) }}" alt="">
                        </div>
                    @endif
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section" id="inquire">
        <div class="section-head">
            <p class="kicker">{{ __('pages.business.inquire_kicker') }}</p>
            <h2>{{ __('pages.business.inquire_title') }}</h2>
            <p>{{ __('pages.business.inquire_text') }}</p>
        </div>
        <form class="form" method="POST" action="{{ route('business.store') }}">
            @csrf
            <div class="honeypot" aria-hidden="true">
                <label for="company_website">Website</label>
                <input id="company_website" type="text" name="company_website" tabindex="-1" autocomplete="off">
            </div>
            <div class="form-grid">
                <label class="field">
                    <span>{{ __('pages.business.name') }}</span>
                    <input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </label>
                <label class="field">
                    <span>{{ __('pages.business.organization') }}</span>
                    <input name="organization" value="{{ old('organization') }}" maxlength="160">
                    @error('organization') <p class="field-error">{{ $message }}</p> @enderror
                </label>
                <label class="field">
                    <span>{{ __('pages.business.email') }}</span>
                    <input name="email" type="email" value="{{ old('email') }}" required maxlength="160" autocomplete="email">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </label>
                <label class="field">
                    <span>{{ __('pages.business.phone') }}</span>
                    <input name="phone" value="{{ old('phone') }}" maxlength="160">
                    @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                </label>
                <label class="field wide">
                    <span>{{ __('pages.business.service') }}</span>
                    <select name="service" required>
                        <option value="" @selected(old('service') === null) disabled>{{ __('pages.common.choose_service') }}</option>
                        @foreach ($services as $value => $service)
                            <option value="{{ $value }}" @selected(old('service') === $value)>{{ $service['title'] }}</option>
                        @endforeach
                    </select>
                    @error('service') <p class="field-error">{{ $message }}</p> @enderror
                </label>
                <label class="field wide">
                    <span>{{ __('pages.business.message') }}</span>
                    <textarea name="message" required minlength="20" maxlength="3000">{{ old('message') }}</textarea>
                    @error('message') <p class="field-error">{{ $message }}</p> @enderror
                </label>
            </div>
            <button class="btn btn-ink" type="submit">{{ __('pages.common.send_bcrl') }}</button>
        </form>
    </section>
@endsection