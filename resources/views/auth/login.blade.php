<!doctype html>
<html lang="en">

<head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>MBM - ERP</title>
      <!-- Fav icon -->
      <link rel="shortcut icon" href="{{ asset('images/mbm.ico')}} " />

      <!-- Styles -->
      <link href="{{ asset('css/app.css') }}" rel="stylesheet">

      <!-- Style CSS -->
      <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
      <!-- Responsive CSS -->
      <link rel="stylesheet" href="{{ asset('assets/css/responsive.css?v=2.1') }}">
      <style>
          .sign-in-page{
            position: absolute;
            top: 35%;
            transform: translate(0, -35%);
            padding: 10px;
            width: 100%;
            height: auto;
          }
          .sign-in-detail {
            max-width: 100%;
            height: 100%;
          }
          .sign-in-logo img {
                width: 200px;
                height: auto;
            }
      </style>
      @if(date('Y-m-d H:i:s') >= '2024-12-31 23:50:00' && date('Y-m-d') <= '2025-01-03')
      <style>
        .sign-in-detail{
            padding: 34px;
            padding-top: 55px;
        }
        .sign-in-page .sign-in-page-bg::after {
            /* background: linear-gradient(to right, rgb(13 32 57) 0%, rgb(142 178 209) 100%); */
            background: #383838;;
        }
        .no-gutters{
            padding-left: 25px !important;
        }
      </style>
      @endif
</head>
   <body>
      <!-- loader END -->
      <div id="app">
        <!-- Sign in Start -->
        <section class="sign-in-page">
            <div class="container sign-in-page-bg mt-4 p-0">
                <div class="row no-gutters pl-5">
                    <div class="col-md-6 text-center ">
                        <div class="sign-in-detail text-white">
                            <div >
                                <div class="item login-slider">
                                    <!-- @if(date('Y-m-d') >= '2024-06-15' && date('Y-m-d') <= '2024-06-24')
                                    <img src="{{ asset('images/login/eid-ul-adha-24.png') }}" class="img-fluid mb-4 radius-10" alt="logo">
                                    @else
                                    <img src="{{ asset('images/login/2.jpg') }}" class="img-fluid mb-4 radius-10" alt="logo">
                                    {{-- <img src="{{ asset('images/login/hnw.gif') }}" alt="logo"> --}}
                                    <h4 class="mb-1 text-white">MBM Group</h4>
                                    @endif -->
                                    @if(date('Y-m-d H:i:s') >= '2024-12-31 23:50:00' && date('Y-m-d') <= '2025-01-03')
                                    <img src="{{ asset('images/login/hnw.gif') }}" alt="logo">
                                    @else
                                    <img src="{{ asset('images/login/2.jpg') }}" class="img-fluid mb-4 radius-10" alt="logo">
                                    @endif
                                    <h4 class="mb-1 text-white">MBM GROUP</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 position-relative">
                        <div class="sign-in-from">

                            <form method="POST" action="{{ route('login') }}" class="mt-4">
                              @csrf
                                <a class="sign-in-logo text-center mb-3 " href="#">
                                    {{-- <img src="{{ asset('images/login/logo.png') }}" class="img-fluid" alt="MBM"> --}}
                                    <img src="{{ asset('images/MBM Group.png') }}" class="img-fluid" alt="MBM">
                                </a>
                                <div class="form-group">
                                    <label for="email">Email address</label>
                                    <input name="email" type="email" class="form-control mb-0 @error('email') is-invalid @enderror" id="email" value="{{ old('email') }}" placeholder="Enter email" autofocus="autofocus" autocomplete="off">
                                    @error('email')
                                      <span class="invalid-feedback" role="alert">
                                          <strong>{{ $message }}</strong>
                                      </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    {{-- <a href="{{ route('password.request') }}" class="float-right">Forgot password?</a> --}}
                                    <input name="password" type="password" class="form-control mb-0 @error('password') is-invalid @enderror" id="password" placeholder="Password" value="{{ old('password') }}" autocomplete="off">
                                    @error('password')
                                      <span class="invalid-feedback" role="alert">
                                          <strong>{{ $message }}</strong>
                                      </span>
                                  @enderror
                                </div>
                                <div class="d-inline-block w-100">
                                    <div class="custom-control custom-checkbox d-inline-block mt-2 pt-1">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1">
                                        <label class="custom-control-label" for="customCheck1">Remember Me</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary float-right">Sign in</button>
                                </div>

                            </form>
                            <br>

                            <!-- <login-qrcode></login-qrcode> -->
                            <!--  -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sign in END -->
      </div>
      <!-- <script src="{{ asset('js/hr_app.js') }}"></script> -->
      <!-- <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
      <script>
        $(document).ready(function() {
          $("#email").focus();
        });
      </script> -->
   </body>

</html>
