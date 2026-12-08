@extends('layouts.app')

@section('title', __('pages.apply.title'))
@section('description', __('pages.apply.meta'))

@section('content')
    <section class="apply-stage">
        <header class="apply-stage-head">
            <p class="kicker">{{ __('pages.apply.kicker') }}</p>
            <h1>{{ __('pages.apply.heading') }}</h1>
            <p>{{ __('pages.apply.lede') }}</p>
        </header>

        <form class="form apply-form" method="POST" action="{{ route('auditions.store') }}">
            @csrf
            <div class="honeypot" aria-hidden="true">
                <label for="company_website">Website</label>
                <input id="company_website" type="text" name="company_website" tabindex="-1" autocomplete="off">
            </div>

            <div class="apply-form-block">
                <div class="apply-form-label">
                    <span>01</span>
                    <strong>{{ __('pages.apply.section_about') }}</strong>
                </div>
                <div class="form-grid">
                    <label class="field">
                        <span>{{ __('pages.apply.full_name') }}</span>
                        <input id="full_name" name="full_name" value="{{ old('full_name') }}" required maxlength="120" autocomplete="name" placeholder="{{ __('pages.apply.full_name') }}">
                        @error('full_name') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field">
                        <span>{{ __('pages.apply.age') }}</span>
                        <input name="age" type="number" inputmode="numeric" min="8" max="99" value="{{ old('age') }}" placeholder="18">
                        @error('age') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field">
                        <span>{{ __('pages.apply.city') }}</span>
                        <input name="city" value="{{ old('city') }}" required maxlength="120" autocomplete="address-level2" placeholder="{{ __('pages.apply.city') }}">
                        @error('city') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field">
                        <span>{{ __('pages.apply.contact') }}</span>
                        <input name="contact" value="{{ old('contact') }}" required maxlength="160" autocomplete="tel" placeholder="09... / @telegram">
                        @error('contact') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field wide">
                        <span>{{ __('pages.apply.email') }} <em class="note">({{ __('pages.common.optional') }})</em></span>
                        <input name="email" type="email" value="{{ old('email') }}" maxlength="160" autocomplete="email" placeholder="you@email.com">
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                </div>
            </div>

            <div class="apply-form-block">
                <div class="apply-form-label">
                    <span>02</span>
                    <strong>{{ __('pages.apply.section_audition') }}</strong>
                </div>
                <div class="form-grid">
                    <label class="field">
                        <span>{{ __('pages.apply.interest') }}</span>
                        <select name="interest" required data-anim-select>
                            <option value="" @selected(old('interest') === null) disabled>{{ __('pages.common.choose_one') }}</option>
                            @foreach ($interestOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('interest') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('interest') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field">
                        <span>{{ __('pages.apply.experience') }}</span>
                        <select name="experience" required data-anim-select>
                            <option value="" @selected(old('experience') === null) disabled>{{ __('pages.common.choose_one') }}</option>
                            @foreach ($experienceOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('experience') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('experience') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field wide">
                        <span>{{ __('pages.apply.why') }}</span>
                        <textarea name="why" required minlength="20" maxlength="2000" placeholder="{{ __('pages.apply.why') }}">{{ old('why') }}</textarea>
                        @error('why') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="field wide">
                        <span>{{ __('pages.apply.demo') }} <em class="note">{{ __('pages.apply.demo_hint') }}</em></span>
                        <input name="demo_url" type="url" value="{{ old('demo_url') }}" maxlength="500" placeholder="https://">
                        @error('demo_url') <p class="field-error">{{ $message }}</p> @enderror
                    </label>
                </div>
            </div>

            <div class="apply-form-foot">
                <label class="check">
                    <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
                    <span>{!! __('pages.apply.consent', ['privacy_link' => '<a href="'.route('legal.privacy').'">'.__('pages.apply.privacy').'</a>']) !!}</span>
                </label>
                @error('consent') <p class="field-error">{{ $message }}</p> @enderror
                <button class="btn btn-gold apply-submit" type="submit">{{ __('pages.apply.submit') }}</button>
            </div>
        </form>
    </section>
@endsection
