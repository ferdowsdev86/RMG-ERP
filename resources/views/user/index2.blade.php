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
      </style>
</head>
   <body>
      <!-- loader END -->
      <div id="app">
        <!-- Sign in Start -->
        <section class="sign-in-page">
            <div class="container sign-in-page-bg mt-4 " style="height: 500px !important; width: 100% !important; ">
                <div class="row no-gutters pl-5">
                    <div class="col-md-12 text-center ">
                        <div class="sign-in-detail " style="height:490px !important;" >
                            <div >
                              <div class="sign-in-from" >
                            <br>
                            <br>
                                <a class="sign-in-logo text-center mb-3 " href="http://cuttingedge-alb-1922437290.ap-southeast-1.elb.amazonaws.com/">
                                  <img src="{{ asset('images/login/logo.png') }}" class="img-fluid" alt="MBM">
                              
                                </a>
                                <br>
                                <br>

                                 <p style="color: #000 !important; font-size:24px !important;">This site has been moved to new server. Please click to access new server. <a style="color:#089bab !important; " href="http://cuttingedge-alb-1922437290.ap-southeast-1.elb.amazonaws.com/"> http://cuttingedge-alb-1922437290.ap-southeast-1.elb.amazonaws.com/</a></p>

                                 <div class="">
                                  
                                  <a href="http://cuttingedge-alb-1922437290.ap-southeast-1.elb.amazonaws.com/" class="btn btn-lg btn-primary float-center" >New Server</a>
                                </div>
                              </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- Sign in END -->
      </div>
      <script src="{{ asset('js/app.js') }}"></script>
      <script>
        $(document).ready(function() {
          $("#email").focus();  
        });
      </script>
   </body>

</html>