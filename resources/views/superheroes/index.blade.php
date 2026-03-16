<h1>Superheroes</h1>

<a href="{{ route('superheroes.create') }}">Create Superhero</a>

@foreach($superheroes as $hero)

<div>

<h2>{{ $hero->hero_name }}</h2>

<img src="{{ $hero->photo_url }}" width="150">

<p>Real name: {{ $hero->real_name }}</p>

<a href="{{ route('superheroes.show', $hero->id) }}">View</a>

<a href="{{ route('superheroes.edit', $hero->id) }}">Edit</a>

<form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST">
@csrf
@method('DELETE')
<button type="submit">Delete</button>
</form>

</div>

@endforeach