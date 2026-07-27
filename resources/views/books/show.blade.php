@extends('layouts.app')

@section('content')
    <h1>{{ $book->title }}</h1>
    <p><strong>Auteur :</strong> {{ $book->author->first_name }} {{ $book->author->last_name }}</p>
    <p><strong>Année :</strong> {{ $book->published_year }}</p>
    <p><strong>Résumé :</strong> {{ $book->summary ?? 'Aucun résumé' }}</p>

    <a href="{{ route('books.index') }}" class="btn">Retour à la liste</a>
@endsection