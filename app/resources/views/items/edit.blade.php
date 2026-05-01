@extends('layouts.app')

@section('content')
    <h1>Edit Item</h1>

    <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('items._form', ['item' => $item])
    </form>
@endsection
