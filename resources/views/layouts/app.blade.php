<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skincare Korea</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        @includeIf('partials.header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        @includeIf('partials.footer')
    </footer>
</body>
</html>