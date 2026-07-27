@extends('layouts.app')

@section('content')
    <h1>Modifier le livre</h1>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Titre</label>
        <input type="text" name="title" value="{{ old('title', $book->title) }}">

        <label>Résumé</label>
        <textarea name="summary" rows="4">{{ old('summary', $book->summary) }}</textarea>

        <label>Année de publication</label>
        <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}">

        <label>Auteur</label>
        <select name="author_id">
            <option value="">-- Choisir un auteur --</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                    {{ $author->first_name }} {{ $author->last_name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Modifier</button>
        <a href="{{ route('books.index') }}" class="btn">Annuler</a>
    </form>
@endsection