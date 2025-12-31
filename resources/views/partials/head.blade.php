<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @hasSection('title') @yield('title') | @endif {{ config('app.name') }}
    </title>
    @include('partials.styles')
</head>
