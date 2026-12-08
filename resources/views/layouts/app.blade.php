<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Magyar nevek')</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 2rem auto; padding: 0 1rem; }
        nav { margin-bottom: 1.5rem; }
        .ok { background: #d4edda; padding: .5rem 1rem; }
        .err { background: #f8d7da; padding: .5rem 1rem; }
        .letters a { display: inline-block; min-width: 2rem; padding: .3rem .5rem; margin: .15rem; border: 1px solid #999; text-align: center; text-decoration: none; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('names.index') }}">Nevek</a> |
        <a href="{{ route('firstletters.index') }}">Kezdőbetűk</a>
    </nav>

    @if(session('success'))
        <p class="ok">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p class="err">{{ session('error') }}</p>
    @endif

    @yield('content')
</body>
</html>
