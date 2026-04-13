<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RPG Inventory</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

     @auth
        <nav>
            <a href="{{ route('characters.index') }}">Characters</a>
            <a href="{{ route('items.index') }}">Items</a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="button">Log Out</button>
            </form>
        </nav>
    @endauth

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</body>
</html>
