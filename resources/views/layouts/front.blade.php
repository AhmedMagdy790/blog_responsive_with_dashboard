<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!--============ Box Icons ============-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css"
        integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!--============ Font futura ============-->
    <link href="https://fonts.cdnfonts.com/css/futura-pt" rel="stylesheet">
  
    <!--============ SwiperJs Css ============-->
    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"
    />

    <!--============ Styles ============-->
    <link rel="stylesheet" href="{{asset('assets/styles/main.css')}}">

</head>

<body>

    {{-- Header --}}
    @include('front.common.header')

    <!--============ Main ============-->
    <main>
        
        @yield('content')

         <!-- Breaking -->
        @include('front.common.breaking')

         <!-- High light -->
        @include('front.common.highlight')

        <!-- Sponsor -->
        @include('front.common.sponsor')

        <!-- News Letter -->
        @include('front.common.news')

    </main>

  {{-- Footer --}}

  @include('front.common.footer')

    <!--============ Back top ============-->
    <button type="button" id="back-top-btn">
        <i class="bx bx-up-arrow-alt"></i>
    </button>

    <!--============ SwiperJS ============-->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <!--============ Scripts ============-->
    <script src="{{asset('assets/js/index.js')}}"></script>
</body>

</html>