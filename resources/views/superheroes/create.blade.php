<h1>Create Superhero</h1>

<form action="{{ route('superheroes.store') }}" method="POST">

@csrf

<label>Real Name</label>
<input type="text" name="real_name">

<label>Hero Name</label>
<input type="text" name="hero_name">

<label>Photo URL</label>
<input type="text" name="photo_url">

<label>Description</label>
<textarea name="description"></textarea>

<button type="submit">Save</button>

</form>

<a href="{{ route('superheroes.index') }}">Back</a>