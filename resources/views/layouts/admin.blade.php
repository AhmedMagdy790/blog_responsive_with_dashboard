<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- CSRF TOKEN --}}
    <meta name="csrf-token" content="{{csrf_token()}}">
    <title>Document</title>

    <!--============ Box Icons ============-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css"
        integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!--============ Font futura ============-->
    <link href="https://fonts.cdnfonts.com/css/futura-pt" rel="stylesheet">

    {{-- cropper --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropper/4.1.0/cropper.css" integrity="sha512-iAcZ4OrGhQ7KDqtM+LMc+iuv63aJ9O7hPyWBzCXsrZYuhJ6jhdeh40+hf9o4QmZVu8QrH/cWy/JTmoKNOL4Urw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Submit form stop on load steb one --}}
    <script>
        window.formJsReady = false;

        document.addEventListener('submit', function (e) {
            if(!window.formJsReady) {
                e.preventDefault();
            }
        });
    </script>

    <!--============ Styles ============-->
    <link rel="stylesheet" href="{{asset('dashboard/assets/css/main.css')}}">

</head>

<body class="dar">

    <!--============ Header ============-->
    @include('back.common.header')

    <!--============ Right Sidbar ============-->
    @include('back.common.right-sidbar')

    <!--============ Main ============-->
    <main>
        @yield('content')
    </main>

    <!--============ footer ============-->
    <footer class="section footer">
        
        <!-- Copy Right -->
         <div class="copyright">
            <p>
                Copyright &copy; 2025 Bloggatr by AhmedMagdy. All Rights Reseved.
            </p>
         </div>
    </footer>

    <!--============ Back top ============-->
    <button type="button" id="back-top-btn">
        <i class="bx bx-up-arrow-alt"></i>
    </button>



    <!--============ Scripts ============-->
    <script src="{{asset('dashboard/assets/js/main.js')}}"></script>
    <script src="{{asset('dashboard/assets/js/ajax.js')}}"></script>
    <script src="{{asset('dashboard/assets/js/show-message.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.x.x/dist/cropper.min.js"></script>
    <script src="{{asset('dashboard/assets/js/cropperjs.js')}}"></script>
    <script src="{{asset('dashboard/assets/js/submit-form-ajax.js')}}"></script>
 


    @stack('scripts')

    
</body>

</html>