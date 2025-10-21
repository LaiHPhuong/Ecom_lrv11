<base href="{{ url('/') }}">
<meta charset="utf-8" />
<title>Admin & Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta content="Admin & Dashboard" name="description" />
<meta content="Themesbrand" name="author" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- App favicon -->
<link rel="shortcut icon" href="{{ asset('build/images/favicon.ico') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">

<script src="{{ asset('build/jquery-3.7.1.min.js') }}"></script>

<link href="{{ asset('build/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Layout config Js -->
<script src="{{ asset('build/js/layout.js') }}"></script>
<!-- Bootstrap Css -->
<link href="{{ asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="{{ asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="{{ asset('build/css/app.min.css') }}" rel="stylesheet" type="text/css" />
<!-- custom Css-->
<link href="{{ asset('build/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

<link href="{{ asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

@if (isset($config['css']) && is_array($config['css']))
    @foreach ($config['css'] as $key => $val)
        <link href="{{ asset($val) }}" rel="stylesheet">
    @endforeach
@endif
<!-- LHP CUSTOM CSS -->
<link href="{{ asset('backend/lhp-custom.css') }}" rel="stylesheet">

<style>
    * {
        font-family: "Noto Sans", sans-serif !important;
        font-optical-sizing: auto;
        font-weight: 400;
        font-style: normal;
        font-variation-settings:
            "wdth" 100;
    }
</style>
