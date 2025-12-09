<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>EVG TV {{ isset($pageTitle) ? "- {$pageTitle}" : null }}</title>

        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        @vite('resources/css/app.css')

        @yield ('head-scripts')
    </head>
    <body class="antialiased">
        @yield ('content')
        @yield ('scripts')
    </body>
</html>
