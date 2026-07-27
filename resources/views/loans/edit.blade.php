@extends('layouts.app')

@section('content')
    <h1>Modifier l'emprunt</h1>

    <form action="{{ route('loans.update', $loan) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Livre</label>
        <select name="book_id">
            @foreach ($books as $book)
                <option value="{{ $book->id }}" {{ old('book_id', $loan->book_id) == $book->id ? 'selected' : '' }}>
                    {{ $book->title }}
                </option>
            @endforeach
        </select>

        <label>Membre</label>
        <select name="member_id">
            @foreach ($members as $member)
                <option value="{{ $member->id }}" {{ old('member_id', $loan->member_id) == $member->id ? 'selected' : '' }}>
                    {{ $member->first_name }} {{ $member->last_name }}
                </option>
            @endforeach
        </select>

        <label>Date d'emprunt</label>
        <input type="date" name="loaned_at" value="{{ old('loaned_at', $loan->loaned_at) }}">

        <button type="submit">Modifier</button>
        <a href="{{ route('loans.index') }}" class="btn">Annuler</a>
    </form>
@endsection