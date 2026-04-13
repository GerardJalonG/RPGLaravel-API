@extends('layouts.app')

@section('content')
    <h1>Items</h1>

    @can('create', App\Models\Item::class)
        <p>
            <a href="{{ route('items.create') }}">Create Item</a>
        </p>
    @endcan

    <ul>
        @foreach($items as $item)
            <li>
                <strong>{{ $item->name }}</strong>
                - Type: {{ $item->type }}
                - Slot: {{ $item->slot ?? 'none' }}
                - Power: {{ $item->power }}

                <div>
                    @can('update', $item)
                        <a href="{{ route('items.edit', $item) }}">Edit</a>
                    @endcan

                    @can('delete', $item)
                        <form method="POST" action="{{ route('items.destroy', $item) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button">Delete</button>
                        </form>
                    @endcan
                </div>
            </li>
        @endforeach
    </ul>
@endsection
