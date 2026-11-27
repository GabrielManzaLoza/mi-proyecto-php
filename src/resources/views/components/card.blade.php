@props(['title'])
<div class="card">
    @isset($title)
        <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px">
        <h2>{{ $title }}</h2>
    @endisset
    <div>
        <p>{{ $slot }}</p>
    </div>
</div>