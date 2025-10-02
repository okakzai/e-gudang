<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | {{ config('app.name') }}</title>
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('img/majuappz-favicon.png') }}">
  
  @include('layouts.style')
  @livewireStyles
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
  @include('layouts.navbar')
  @include('layouts.sidebar')
  @yield('content')
  @include('layouts.footer')
</div>
<!-- ./wrapper -->
@include('layouts.script')
@livewireScripts
</body>
</html>
