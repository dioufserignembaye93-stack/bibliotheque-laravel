@extends('layouts.app')

@section('content')
    <h1>Liste des membres</h1>

    <a href="{{ route('members.create') }}" class="btn">+ Nouveau membre</a>

    <table>
        <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $member)
                <tr>
                    <td>{{ $member->first_name }}</td>
                    <td>{{ $member->last_name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>
                        <a href="{{ route('members.show', $member) }}" class="btn">Voir</a>
                        <a href="{{ route('members.edit', $member) }}" class="btn">Modifier</a>
                        <form action="{{ route('members.destroy', $member) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer ce membre ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $members->links() }}
    </div>
@endsection