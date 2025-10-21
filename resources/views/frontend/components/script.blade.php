{{-- JS --}}
@php
    $coreScript = [
        'frontend/bootstrap5/bootstrap.bundle.min.js',
        'frontend/toastr/toastr.min.js',
        'frontend/slick/slick.js',
        'frontend/script.js',
    ];
    if (isset($config['js'])) {
        foreach ($config['js'] as $key => $val) {
            array_push($coreScript, $val);
        }
    }
@endphp
@foreach ($coreScript as $itemScript)
    <script src="{{ asset($itemScript) }}"></script>
@endforeach