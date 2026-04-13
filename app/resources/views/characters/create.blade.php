@extends('layouts.app')

@section('content')
    <h1>Create Character</h1>

    <form method="POST" action="{{ route('characters.store') }}">
        @csrf
        @include('characters._form')
    </form>
@endsection
