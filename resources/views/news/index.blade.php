@extends('layouts.app')

@section('title', __('pages.news.title'))
@section('description', __('pages.news.meta'))

@section('content')
    <header class="page-hero about-hero">
        <div class="about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/news/hero.jpg') }}" alt="">
        </div>
        <p class="hero-watermark" aria-hidden="true">NEWS</p>
        <div class="about-hero-copy">
            <p class="kicker">{{ __('pages.news.kicker') }}</p>
            <h1>{{ __('pages.news.heading') }}</h1>
            <nav class="chips" aria-label="{{ __('pages.news.categories_aria') }}">
                <a href="{{ route('news.index') }}" @if (! $category) aria-current="true" @endif>{{ __('pages.common.all') }}</a>
                @foreach (config('bcrl.news_categories') as $index => $item)
                    @php($label = __('catalog.news_categories')[$index] ?? $item)
                    <a href="{{ route('news.index', ['category' => $item]) }}" @if ($category === $item) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <section class="section">
        <div class="news-grid">
            @forelse ($posts as $post)
                <article class="news-card glow-card">
                    <p class="meta">{{ \App\Support\LocaleLabels::newsCategory($post->category) }} · {{ $post->published_at->format('j M Y') }}</p>
                    <h3><a href="{{ route('news.show', $post) }}">{{ $post->title }}</a></h3>
                    <p>{{ $post->excerpt }}</p>
                </article>
            @empty
                <article class="empty-card">
                    <h3>{{ __('pages.news.empty_title') }}</h3>
                    <p>{{ __('pages.news.empty_text') }}</p>
                </article>
            @endforelse
        </div>
        <div class="pager">{{ $posts->links() }}</div>
    </section>
@endsection