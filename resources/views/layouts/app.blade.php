<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>

    <!-- CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/light-bootstrap-dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="wrapper"style="background-image: url('{{ asset('assets/img/sidebar-9.jpg') }}')" >
        {{-- Sidebar --}}
        @include('partials.sidebar')

        <div class="main-panel">
            {{-- Navbar --}}
            @include('partials.navbar')

            <div class="content" >
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <nav class="float-left">
                        <ul><li><a href="#" style="color:red">AP Creatives </a></li></ul>
                    </nav>
                    <p class="copyright float-right" style="color:red">
                        © {{ date('Y') }}
                    </p>
                </div>
            </footer>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/light-bootstrap-dashboard.js') }}"></script>
    @stack('scripts')
</body>
</html>
