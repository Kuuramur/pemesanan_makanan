<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    @stack('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>TESTING</title>
</head>

<body>
    @if (request()->is('kasir/*'))
        <div class="container-fluid no-padding">
            <div class="row">
                <div class="col-lg-2 col-3 p-0 m-0">
                    <!-- Sidebar Container -->
                    @include('layouts.sidebar')
                </div>
                <div class="col-lg-10 col-9 p-0 m-0 pt-4 px-2">
                    <div class="content pt-5 pl-4 pl-lg-5 bg-white">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    @endif


    @if (request()->is('pelanggan/*'))
        <div class="container-fluid no-padding">
            <div class="row">
                <div class="col-lg-2 col-3 p-0 m-0">
                    <!-- Sidebar Container -->
                    @include('layouts.sidebar')
                </div>
                <div class="col-lg-10 col-9 p-0 m-0 pt-4 px-2">
                    <div class="content pt-5 pl-4 pl-lg-5">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    @endif


    {{-- <footer class="main-footer text-center">
        Copyright &copy; {{ date('Y') }}
    </footer> --}}

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>
    @stack('js')
</body>

</html>
