<!DOCTYPE html>
<html lang="en">
  <head>
    @include('partials.head')
  </head>
<body>
  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  @include('partials.navbar')

  @yield('content')

  @include('partials.footer')

  @include('partials.scripts')
</body>
</html>
