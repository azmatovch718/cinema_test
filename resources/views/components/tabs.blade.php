@props(['tabs'])

<div class="date-filter">
    <div class="date-filter__list">
        @foreach($tabs as $tab)
            <button class="date-filter__btn {{ $tab['active'] ? 'active' : '' }}">{{ $tab['label'] }}</button>
        @endforeach
    </div>
</div>
