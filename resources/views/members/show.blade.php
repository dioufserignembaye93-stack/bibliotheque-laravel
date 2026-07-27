@extends('layouts.app')

@section('content')
    <h1>{{ $member->first_name }} {{ $member->last_name }}</h1>
    <p><strong>Email :</strong> {{ $member->email }}</p>

    <h2>Emprunts de ce membre</h2>
    <ul>
        @forelse ($member->loans as $loan)
            <li>
                {{ $loan->book->title }} — emprunté le {{ $loan->loaned_at }}
                @if ($loan->returned_at)
                    (rendu le {{ $loan->returned_at }})
                @else
                    (en cours)
                @endif
            </li>
        @empty
            <li>Aucun emprunt pour ce membre.</li>
        @endforelse
    </ul>

    <a href="{{ route('members.index') }}" class="btn">Retour à la liste</a>
@endsection