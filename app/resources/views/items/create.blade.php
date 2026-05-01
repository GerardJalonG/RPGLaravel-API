@extends('layouts.app')

@section('content')
    <h1>Create Item</h1>

    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
        @csrf
        @include('items._form')
    </form>
@endsection
