<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('partials.head')

<body>
    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    @include('partials.scripts')
</body>

</html>
