<h1>Edit Superhero</h1>

<form action="{{ route('superheroes.update',$hero->id) }}" method="POST">

@csrf
@method('PUT')

<label>Real Name</label>
<input type="text" name="real_name" value="{{ $hero->real_name }}">

<label>Hero Name</label>
<input type="text" name="hero_name" value="{{ $hero->hero_name }}">

<label>Photo URL</label>
<input type="text" name="photo_url" value="{{ $hero->photo_url }}">

<label>Description</label>
<textarea name="description">{{ $hero->description }}</textarea>

<button type="submit">Update</button>

</form>

<a href="{{ route('superheroes.index') }}">Back</a>