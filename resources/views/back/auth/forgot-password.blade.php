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
    

    <!--============ Styles ============-->
    <link rel="stylesheet" href="{{asset('dashboard/assets/css/main.css')}}">

</head>

<body class="dar">

    <!--============ Header ============-->
        {{-- @include('back.auth.common.header',['title' => 'Login']) --}}



    <!--============ Main ============-->
    <main class="main-login">
     
        <div class="container">
            <div class="login">
                <div class="card-box">
                    <div class="card-heder">
                    
                        <x-alert type="success" :message="session('success')" />
                        <x-alert type="error" :message="session('error')" />
                    
                        <h2 class="login-title">Forgot password</h2>
                    </div>
                    <div class="card-box_content">
                        <form method="POST" action="{{route('admin.forgot.submit')}}">
                            @CSRF
                            <div class="form-group @error('email') has-danger @enderror">
                                <label class="label" for="">Email</label>
                                <input type="text" name="email" placeholder="Email" value="{{old('email')}}">
                                @error('email') 
                                    <div class="feedback-input">{{$message}} </div>
                                @enderror
                            </div>

        
                            <button type="submit" class="btn btn-primary">ارسال</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </main>


    <!--============ Scripts ============-->
    <script src="assets/js/main.js"></script>
</body>

</html>