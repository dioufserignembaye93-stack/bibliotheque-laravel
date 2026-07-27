@extends('layouts.app')

@section('content')
    <h1>Détail de l'emprunt</h1>

    <p><strong>Livre :</strong> {{ $loan->book->title }}</p>
    <p><strong>Membre :</strong> {{ $loan->member->first_name }} {{ $loan->member->last_name }}</p>
    <p><strong>Emprunté le :</strong> {{ $loan->loaned_at }}</p>
    <p><strong>Statut :</strong>
        @if ($loan->returned_at)
            Rendu le {{ $loan->returned_at }}
        @else
            En cours
        @endif
    </p>

    <a href="{{ route('loans.index') }}" class="btn">Retour à la liste</a>
@endsection