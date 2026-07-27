@extends('layouts.app')

@section('content')
    <h1>Nouvel auteur</h1>

    <form action="{{ route('authors.store') }}" method="POST">
        @csrf

        <label>Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}">

        <label>Nom</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}">

        <label>Nationalité</label>
        <input type="text" name="nationality" value="{{ old('nationality') }}">

        <button type="submit">Créer</button>
        <a href="{{ route('authors.index') }}" class="btn">Annuler</a>
    </form>
@endsection