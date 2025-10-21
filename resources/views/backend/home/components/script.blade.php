<!-- JAVASCRIPT -->
<script src="{{ asset('build/libs/jquery-ui/jquery-ui.min.js') }}"></script>

<script src="{{ asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('build/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('build/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ asset('build/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>

<!-- App js -->
<script src="{{ asset('build/js/app.js') }}"></script>

<script src="{{ asset('build/libs/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('build/js/pages/select2.init.js') }}"></script>

<script src="{{ asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

@if (isset($config['js']) && is_array($config['js']))
    @foreach ($config['js'] as $key => $val)
        <script src="{{ asset($val) }}"></script>
    @endforeach
@endif

<script src="{{ asset('backend/lhp-custom.js') }}"></script>

<script>
    var BASE_URL = {!! json_encode(url('/')) !!};
</script>
