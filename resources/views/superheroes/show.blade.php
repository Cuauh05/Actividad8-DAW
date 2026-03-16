<h1>{{ $hero->hero_name }}</h1>

<img src="{{ $hero->photo_url }}" width="200">

<p>Real Name: {{ $hero->real_name }}</p>

<p>{{ $hero->description }}</p>

<a href="{{ route('superheroes.index') }}">Back</a>