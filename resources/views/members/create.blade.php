@extends('layouts.app')

@section('content')
    <h1>Nouveau membre</h1>

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <label>Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}">

        <label>Nom</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <button type="submit">Créer</button>
        <a href="{{ route('members.index') }}" class="btn">Annuler</a>
    </form>
@endsection