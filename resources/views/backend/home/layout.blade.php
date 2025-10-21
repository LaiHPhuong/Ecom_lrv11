<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>
    <!-- HEAD -->
    @include('backend.home.components.head')
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- HEADER -->
        @include('backend.home.components.header')

        <!-- SIDEBAR -->
        @include('backend.home.components.sidebar')

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    @include($template)

                </div>
            </div>

            <!-- FOOTER -->
            @include('backend.home.components.footer')

        </div>

    </div>

    <!-- SCRIPT -->
    @include('backend.home.components.script')

</body>

</html>
