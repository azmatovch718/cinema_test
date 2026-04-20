@props(['movie'])

<article class="film-card">
    <div class="film-card__img" id="poster-{{ $loop->index }}">
        <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" loading="lazy"
             onerror="document.getElementById('poster-{{ $loop->index }}').classList.add('--no-img'); this.remove();">
        <div class="placeholder">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
            </svg>
            <span>Нет изображения</span>
        </div>
        <span class="age">{{ $movie['age'] }}</span>
        @if(!empty($movie['premiere']))
            <div class="premiere-badge"><span>ПРЕМЬЕРА</span></div>
        @endif
    </div>
    <div class="film-card__body">
        <h3 class="film-card__title">{{ $movie['title'] }}</h3>
        <div class="film-card__tags">
            @foreach(explode(', ', $movie['genre']) as $g)
                <span class="tag">{{ $g }}</span>
            @endforeach
        </div>
        <div class="film-card__times">
            @foreach($movie['sessions'] as $s)
                <div class="seans">
                    <a href="#">
                        <div class="seans__time"><span>{{ $s['time'] }}</span></div>
                        <div class="seans__info">
                            <span>{{ $s['format'] }}</span>
                            <span>{{ $s['price'] }} ₸</span>
                        </div>
                    </a>
                    <p class="seans__hall">{{ $s['hall'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</article>
