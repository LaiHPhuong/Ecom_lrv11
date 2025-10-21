<!DOCTYPE html>
<html>

<head>

    @include('frontend.components.head')

</head>

<body>
    @include('frontend.components.header')
    @yield('content')
    @include('frontend.components.footer')

    @include('frontend.components.script')
</body>

</html>
