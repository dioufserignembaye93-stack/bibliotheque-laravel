@extends('layouts.app')

@section('content')
    <h1>Liste des livres</h1>

    <a href="{{ route('books.create') }}" class="btn">+ Nouveau livre</a>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Année</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author->first_name }} {{ $book->author->last_name }}</td>
                    <td>{{ $book->published_year }}</td>
                    <td>
                        <a href="{{ route('books.show', $book) }}" class="btn">Voir</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn">Modifier</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer ce livre ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $books->links() }}
    </div>
@endsection