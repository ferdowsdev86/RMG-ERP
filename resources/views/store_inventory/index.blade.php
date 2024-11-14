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
   <link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
   <link href="{{ mix('css/app.css') }}" rel="stylesheet" media='screen,print'>
   <link rel="stylesheet" href="{{ mix('assets/css/all.css') }}" media='screen,print'>
   @stack('css')
   {{-- Custom CSS --}}
   <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" media='screen,print'>
   {{-- merchandising css --}}
   <!-- Responsive CSS -->
   <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" media='screen,print'>
   @if (isset($roles))
    <meta name="roles" content="{{ json_encode($roles) }}">
    @endif
    @if (isset($permissions))
    <meta name="permissions" content="{{ json_encode($permissions) }}">
    @endif
</head>

<body
   class="@if(request()->segment(3) =='fabric-inspection' || request()->segment(2) =='reports' || request()->segment(2) =='direct-issue-list' || request()->segment(2) =='checking-info' || request()->segment(2) =='material-receives'|| request()->segment(2) =='store-issue'|| request()->segment(2) =='inspection'|| request()->segment(2) =='gate-in-to-inventory'|| request()->segment(2) =='erp-stock'|| request()->segment(3) =='bin_inventory'|| request()->segment(2) =='raw-material'|| request()->segment(2) =='requisition-approval-list'|| request()->segment(2) =='store-issue-pending'|| request()->segment(2) =='requisition' || request()->segment(2) =='roll-update' || request()->segment(2) =='wash-color-assign' || request()->segment(2) =='cutting-end-bits') sidebar-main-menu @endif">
   <!-- loader Start -->
   <div id="loading">
      <div id="loading-center">
      </div>
   </div>
   <div id="main"></div>
   <!-- loader END -->
   <div id="app">
      <!-- Wrapper Start -->
      <store-index ></store-index>
   </div>
    @php
        $employee = auth()->user()->employee;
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
   <script src="{{ mix('js/store_app.js') }}"></script>
   <script src="{{ mix('assets/js/all.js') }}"></script>
   <script>
        $(document).ready(function(){
            $('body').addClass('sidebar-main');
        });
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
   <script>
      var loaderContent = '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>';
   </script>
   <!-- Custom JavaScript -->
   @stack('js')
   @toastr_render
   <script>
      $( document ).ajaxComplete(function() {
        // Required for Bootstrap tooltips in DataTables
        $('[data-toggle="tooltip"]').tooltip({
            "html": true,
            //"delay": {"show": 1000, "hide": 0},
        });
      });


      var specialKeys = new Array();
      specialKeys.push(8,46); //Backspace
      function IsNumeric(e) {
          var keyCode = e.which ? e.which : e.keyCode;
          //console.log( keyCode );
          var ret = ((keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1);
          return ret;
      }
      $(document).ajaxError(function(event, jqxhr, settings, exception) {
        if (exception == 'Unauthorized') {
          $.notify("Your session has expired!", 'error');
          setTimeout(function(){
            window.location = '{{ url()->full() }}';
          }, 1000)

        }
      });
   </script>
   <script src="{{ asset('assets/js/custom.js') }}"></script>
   <script src="{{ asset('assets/js/bootstrap-datepicker-1-9-0.min.js') }}"></script>
   <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>
