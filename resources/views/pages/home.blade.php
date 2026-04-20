@extends('layouts.app')

@section('content')
    <section class="banner">
        <div class="banner__bg" style="background-image: url('/images/main.jpg')"></div>
        <div class="banner__inner">
            <span class="banner__label">Сейчас в кино</span>
            <h1 class="banner__title">Дюна: Часть вторая</h1>
            <div class="banner__meta">
                <span class="rating">★ 8.6</span>
                <span>Фантастика</span>
                <span>2024</span>
                <span>166 мин</span>
            </div>
            <a href="#" class="banner__cta">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                Купить билет
            </a>
        </div>
    </section>

    @include('components.tabs', ['tabs' => $tabs])

    <section class="afisha">
        <div class="afisha__wrap">
            <div class="afisha__top">
                <h2>Сеансы на сегодня</h2>
                <a href="#">Все фильмы →</a>
            </div>
            <div class="afisha__grid">
                @foreach($movies as $movie)
                    @include('components.movie-card', ['movie' => $movie])
                @endforeach
            </div>
        </div>
    </section>
@endsection
