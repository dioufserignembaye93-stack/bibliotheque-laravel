@extends('layouts.app')

@section('content')
    <h1>Liste des emprunts</h1>

    <a href="{{ route('loans.create') }}" class="btn">+ Nouvel emprunt</a>

    <table>
        <thead>
            <tr>
                <th>Livre</th>
                <th>Membre</th>
                <th>Emprunté le</th>
                <th>Rendu le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($loans as $loan)
                <tr>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->member->first_name }} {{ $loan->member->last_name }}</td>
                    <td>{{ $loan->loaned_at }}</td>
                    <td>
                        @if ($loan->returned_at)
                            {{ $loan->returned_at }}
                        @else
                            <em>En cours</em>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('loans.show', $loan) }}" class="btn">Voir</a>
                        <a href="{{ route('loans.edit', $loan) }}" class="btn">Modifier</a>

                        @unless ($loan->returned_at)
                            <form action="{{ route('loans.return', $loan) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn">Marquer comme rendu</button>
                            </form>
                        @endunless

                        <form action="{{ route('loans.destroy', $loan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cet emprunt ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $loans->links() }}
    </div>
@endsection