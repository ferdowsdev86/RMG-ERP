<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- CSRF Token -->
   <meta name="csrf-token" content="{{ csrf_token() }}">

   <title>@yield('title') - MBM ERP</title>
   <!-- Favicon -->
   <link rel="shortcut icon" href="{{ asset('images/mbm.ico')}} " />
   <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" media='screen,print'>
    <link rel="stylesheet" href="{{ asset('assets/css/all.css') }}" media='screen,print'>
    @stack('css')
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" media='screen,print'>
    <!-- Responsive CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" media='screen,print'> -->
   	@if (isset($roles))
    <meta name="roles" content="{{ json_encode($roles) }}">
    @endif
    @if (isset($permissions))
    <meta name="permissions" content="{{ json_encode($permissions) }}">
    @endif
    <style>
        @media only screen and (max-width: 990px) {
            div#breadcrumbs {
                margin-top: -7px;
            }
        }
        input::placeholder {
            -size: 13px;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>

<body class="@if(request()->segment(1) == 'production') sidebar-main-menu @endif">
   <!-- loader Start -->
   <div id="loading">
      <div id="loading-center">
      </div>
   </div>
   <div id="main"></div>
   <!-- loader END -->
   <div id="app">
      <!-- Wrapper Start -->
      <report-index :attributes="{{ json_encode($request) }}"></report-index>
   </div>
    @php
        $employee = auth()->user()?auth()->user()->employee:null;
        $imagePath = '/assets/images/user/09.jpg';

        if ($employee) {
            $defaultImage = $employee->as_gender === 'Female' ? '/assets/images/user/1.jpg' : '/assets/images/user/09.jpg';
            $imagePath = ($employee->as_pic && file_exists(public_path($employee->as_pic))) ? $employee->as_pic : $defaultImage;
        }
    @endphp
    <script>
        window.App = {
            user: @json(auth()->user()),
            employee: @json(auth()->user()->employee ?? null),
            employeeImage: '{{ $imagePath }}'
        };

   </script>
   <script src="{{ asset('js/report_app.js') }}"></script>
    <!-- <script src="{{asset('assets/js/all.js')}}"></script> -->
    <script>
    	// $(document).ready(function(){
        //     $('body').addClass('sidebar-main-menu');
        // });
      	var count = 0;
      	var refreshIntervalId =setInterval(function(){
          count++;
          jQuery(document).ready(function() {
              clearInterval(refreshIntervalId);
              jQuery("#load").fadeOut();
              jQuery("#loading").fadeOut("");

          });
          if( count == 5){
              clearInterval(refreshIntervalId);
              jQuery("#load").fadeOut();
              jQuery("#loading").fadeOut("");
          }
      	}, 300);
  </script>
   <!-- Custom JavaScript -->
   @stack('js')

   <!-- <script src="{{ asset('assets/js/custom.js') }}"></script> -->
   <!-- <script src="{{ asset('js/custom.js') }}"></script> -->
</body>

</html>
