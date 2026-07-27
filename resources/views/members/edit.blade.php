@extends('layouts.app')

@section('content')
    <h1>Modifier le membre</h1>

    <form action="{{ route('members.update', $member) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Prénom</label>
        <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}">

        <label>Nom</label>
        <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $member->email) }}">

        <button type="submit">Modifier</button>
        <a href="{{ route('members.index') }}" class="btn">Annuler</a>
    </form>
@endsection