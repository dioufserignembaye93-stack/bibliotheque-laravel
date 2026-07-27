@extends('layouts.app')

@section('content')
    <h1>Nouvel emprunt</h1>

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <label>Livre</label>
        <select name="book_id">
            <option value="">-- Choisir un livre --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                    {{ $book->title }}
                </option>
            @endforeach
        </select>

        <label>Membre</label>
        <select name="member_id">
            <option value="">-- Choisir un membre --</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                    {{ $member->first_name }} {{ $member->last_name }}
                </option>
            @endforeach
        </select>

        <label>Date d'emprunt</label>
        <input type="date" name="loaned_at" value="{{ old('loaned_at', date('Y-m-d')) }}">

        <button type="submit">Créer</button>
        <a href="{{ route('loans.index') }}" class="btn">Annuler</a>
    </form>
@endsection