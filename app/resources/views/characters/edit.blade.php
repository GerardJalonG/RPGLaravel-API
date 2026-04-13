@extends('layouts.app')

@section('content')
    <h1>Edit Character</h1>

    <form method="POST" action="{{ route('characters.update', $character) }}">
        @csrf
        @method('PUT')
        @include('characters._form', ['character' => $character])
    </form>
@endsection
