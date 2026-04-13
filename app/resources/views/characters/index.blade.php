@extends('layouts.app')

@section('content')
    <h1>Characters</h1>

    <p>
        <a href="{{ route('characters.create') }}">Create Character</a>
    </p>

    <ul>
        @foreach($characters as $character)
            <li>
                <strong>{{ $character->name }}</strong> - Level {{ $character->level }}

                <div>
                    <a href="{{ route('characters.show', $character) }}">View</a>
                    <a href="{{ route('characters.edit', $character) }}">Edit</a>

                    <form method="POST" action="{{ route('characters.destroy', $character) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
