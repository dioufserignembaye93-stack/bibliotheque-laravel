@extends('layouts.app')

@section('content')
    <h1>Nouveau livre</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label>Titre</label>
        <input type="text" name="title" value="{{ old('title') }}">

        <label>Résumé</label>
        <textarea name="summary" rows="4">{{ old('summary') }}</textarea>

        <label>Année de publication</label>
        <input type="number" name="published_year" value="{{ old('published_year') }}">

        <label>Auteur</label>
        <select name="author_id">
            <option value="">-- Choisir un auteur --</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                    {{ $author->first_name }} {{ $author->last_name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Créer</button>
        <a href="{{ route('books.index') }}" class="btn">Annuler</a>
    </form>
@endsection