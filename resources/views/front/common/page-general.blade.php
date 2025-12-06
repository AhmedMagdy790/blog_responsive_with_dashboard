<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title ?? $title}}</title>

    <!--============ Box Icons ============-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css"
        integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!--============ Font futura ============-->
    <link href="https://fonts.cdnfonts.com/css/futura-pt" rel="stylesheet">
  
    <!--============ Styles ============-->
    <link rel="stylesheet" href="{{asset('assets/styles/main.css')}}">

</head>

<body>

    {{-- Header --}}
    @include('layout.front.header')

    <!--============ Main ============-->
    <main>
        
        @yield('content')

    </main>

  {{-- Footer --}}

  @include('layout.front.footer')


    <!--============ Scripts ============-->
    <script src="{{asset('assets/js/index.js')}}"></script>
</body>

</html>