<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title', 'BLASTMU')</title>

    <!-- Custom fontawesome-->
    <script src="https://kit.fontawesome.com/146baf5ed7.js" crossorigin="anonymous"></script>
    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/css/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/css/style.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('layouts.partials.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    @if(!View::hasSection('hideTopbar'))
                        @include('layouts.partials.topbar')
                    @endif               
                    <!-- End of Topbar -->
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript -->
    <script src="{{ asset('assets/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages -->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    @if(Auth::check() && (Auth::user()->role === 'agent' || Auth::user()->role === 'client'))
        <script src="https://app.{{ config('midtrans.is_production') ? '' : 'sandbox.' }}midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
        @if(session('snap_token'))
            <script>
                window.onload = function() {
                    snap.pay('{{ session("snap_token") }}', {
                        onSuccess: function(result) {
                            alert("Pembayaran sukses!");
                            window.location.reload();
                        },
                        onPending: function(result) {
                            alert("Pembayaran pending, silakan selesaikan pembayaran Anda.");
                            window.location.reload();
                        },
                        onError: function(result) {
                            alert("Pembayaran gagal!");
                            window.location.reload();
                        },
                        onClose: function() {
                            alert("Anda menutup popup pembayaran.");
                        }
                    });
                };
            </script>
        @endif
    @endif

    @yield('scripts')

</body>
</html>
