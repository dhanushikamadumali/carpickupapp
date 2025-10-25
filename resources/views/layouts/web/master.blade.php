
<!DOCTYPE html>
<html lang="en">
<!-- Head -->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.png"
      type="image/x-icon"
    />
    <title>Best Disney Transfer | Paris Airports Transfers, City Rides and Disney Transfers</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Themenix.com">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- notify css --}}
    @notifyCss
    {{-- css --}}
    @include('layouts.web.css')
</head>
<!-- /Head -->
<body>
    <x-notify::notify />
    <!-- Preloader -->
    <div id="preloader">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    <!-- /Preloader -->
     {{-- header --}}
    @include('layouts.web.header')
     {{-- content --}}
     @yield('content')
     {{-- footer --}}
    @include('layouts.web.footer')
    <!-- Scroll top -->
    <a href="#" class="scroll-top">
        <i class="hicon hicon-thin-arrow-up"></i>
    </a>
    <!-- /Scroll top -->
  

    {{-- js --}}
    @include('layouts.web.script')
   
     {{-- notify js --}}
    @notifyJs

</body>

</html>
