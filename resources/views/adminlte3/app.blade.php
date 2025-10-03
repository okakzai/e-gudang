<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | {{ config('app.name') }}</title>
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('img/majuappz-favicon.png') }}">
  
  @include('adminlte3.style')
  @livewireStyles
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
  @include('adminlte3.navbar')
  @include('adminlte3.sidebar')
  @yield('content')
  @include('adminlte3.footer')
</div>
<!-- ./wrapper -->
@include('adminlte3.script')
@livewireScripts
</body>
</html>
