@extends('layouts.app')

@section('title', __('site.nav.account'))

@php
    $authTab = old('name') !== null || request()->query('tab') === 'register'
        ? 'register'
        : 'login';
@endphp

@section('content')
    <section class="auth-stage">
        <header class="auth-stage-head">
            <p class="kicker">08 — Account</p>
            <h1>{{ __('site.auth.account_title') }}</h1>
            <p>{{ __('site.auth.account_text') }}</p>
        </header>

        <div class="auth-panel" data-auth-panel data-active="{{ $authTab }}">
            <div class="auth-tabs" role="tablist" aria-label="{{ __('site.auth.account_title') }}">
                <button
                    class="auth-tab {{ $authTab === 'login' ? 'is-active' : '' }}"
                    type="button"
                    role="tab"
                    id="auth-tab-login"
                    data-auth-tab="login"
                    aria-controls="login"
                    aria-selected="{{ $authTab === 'login' ? 'true' : 'false' }}"
                >{{ __('site.nav.login') }}</button>
                <button
                    class="auth-tab {{ $authTab === 'register' ? 'is-active' : '' }}"
                    type="button"
                    role="tab"
                    id="auth-tab-register"
                    data-auth-tab="register"
                    aria-controls="register"
                    aria-selected="{{ $authTab === 'register' ? 'true' : 'false' }}"
                >{{ __('site.nav.register') }}</button>
            </div>

            <form
                class="form auth-pane {{ $authTab === 'login' ? 'is-active' : '' }}"
                method="POST"
                action="{{ route('login.store') }}"
                id="login"
                role="tabpanel"
                aria-labelledby="auth-tab-login"
                data-auth-pane="login"
                @if ($authTab !== 'login') hidden @endif
            >
                @csrf
                <h2>{{ __('site.auth.login_title') }}</h2>
                <p>{{ __('site.auth.login_text') }}</p>
                <label class="field">
                    <span>{{ __('site.auth.email') }}</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@email.com">
                </label>
                <label class="field">
                    <span>{{ __('site.auth.password') }}</span>
                    <div class="password-field">
                        <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" data-password-input>
                        <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                            <span class="password-toggle-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </label>
                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    <span>{{ __('site.auth.remember') }}</span>
                </label>
                @if ($errors->any() && old('name') === null)
                    <p class="field-error">{{ $errors->first() }}</p>
                @endif
                <button class="btn btn-gold auth-submit" type="submit">{{ __('site.auth.login_btn') }}</button>
            </form>

            <form
                class="form auth-pane {{ $authTab === 'register' ? 'is-active' : '' }}"
                method="POST"
                action="{{ route('register.store') }}"
                id="register"
                role="tabpanel"
                aria-labelledby="auth-tab-register"
                data-auth-pane="register"
                @if ($authTab !== 'register') hidden @endif
            >
                @csrf
                <h2>{{ __('site.auth.register_title') }}</h2>
                <p>{{ __('site.auth.register_text') }}</p>
                <label class="field">
                    <span>{{ __('site.auth.name') }}</span>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name" placeholder="Your name">
                </label>
                <label class="field">
                    <span>{{ __('site.auth.email') }}</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@email.com">
                </label>
                <label class="field">
                    <span>{{ __('site.auth.password') }}</span>
                    <div class="password-field">
                        <input type="password" name="password" required autocomplete="new-password" placeholder="••••••••" data-password-input>
                        <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                            <span class="password-toggle-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </label>
                <label class="field">
                    <span>{{ __('site.auth.password_confirm') }}</span>
                    <div class="password-field">
                        <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" data-password-input>
                        <button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                            <span class="password-toggle-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </label>
                @if ($errors->any() && old('name') !== null)
                    <p class="field-error">{{ $errors->first() }}</p>
                @endif
                <button class="btn btn-gold auth-submit" type="submit">{{ __('site.auth.register_btn') }}</button>
            </form>
        </div>
    </section>
@endsection

