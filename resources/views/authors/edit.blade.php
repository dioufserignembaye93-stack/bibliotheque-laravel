@extends('layouts.app')

@section('content')
    <h1>Modifier l'auteur</h1>

    <form action="{{ route('authors.update', $author) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name', $author->first_name) }}">

        <label>Nom</label>
        <input type="text" name="last_name" value="{{ old('last_name', $author->last_name) }}">

        <label>Nationalité</label>
        <input type="text" name="nationality" value="{{ old('nationality', $author->nationality) }}">

        <button type="submit">Modifier</button>
        <a href="{{ route('authors.index') }}" class="btn">Annuler</a>
    </form>
@endsection