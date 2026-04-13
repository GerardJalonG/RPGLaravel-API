@extends('layouts.app')

@section('content')
    <h1>Create Item</h1>

    <form method="POST" action="{{ route('items.store') }}">
        @csrf
        @include('items._form')
    </form>
@endsection
