@extends('layouts.app')

@section('content')
    <h1>Liste des auteurs</h1>

    <a href="{{ route('authors.create') }}" class="btn">+ Nouvel auteur</a>

    <table>
        <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Nationalité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($authors as $author)
                <tr>
                    <td>{{ $author->first_name }}</td>
                    <td>{{ $author->last_name }}</td>
                    <td>{{ $author->nationality }}</td>
                    <td>
                        <a href="{{ route('authors.show', $author) }}" class="btn">Voir</a>
                        <a href="{{ route('authors.edit', $author) }}" class="btn">Modifier</a>
                        <form action="{{ route('authors.destroy', $author) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cet auteur ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $authors->links() }}
    </div>
@endsection