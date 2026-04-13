@extends('layouts.app')

@section('content')
    <h1>{{ $character->name }}</h1>

    <p>Level: {{ $character->level }}</p>

    <p>
        <a href="{{ route('characters.edit', $character) }}">Edit</a>
    </p>

    <form method="POST" action="{{ route('characters.destroy', $character) }}" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="button">Delete</button>
    </form>
@endsection
