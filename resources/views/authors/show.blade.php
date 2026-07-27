@extends('layouts.app')

@section('content')
    <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>
    <p><strong>Nationalité :</strong> {{ $author->nationality ?? 'Non renseignée' }}</p>

    <h2>Livres de cet auteur</h2>
    <ul>
        @forelse ($author->books as $book)
            <li>{{ $book->title }} ({{ $book->published_year }})</li>
        @empty
            <li>Aucun livre pour cet auteur.</li>
        @endforelse
    </ul>

    <a href="{{ route('authors.index') }}" class="btn">Retour à la liste</a>
@endsection