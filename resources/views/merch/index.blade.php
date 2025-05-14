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
    {{-- merchandising css --}}
    <link rel="stylesheet" href="{{ asset('assets/css/merchandising-custom.css') }}" media='screen,print'>
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" media='screen,print'>
   	@if (isset($roles))
    <meta name="roles" content="{{ json_encode($roles) }}">
    @endif
    @if (isset($permissions))
    <meta name="permissions" content="{{ json_encode($permissions) }}">
    @endif
    <style>
         .notifyjs-cornerm, #toast-container, .notifyjs-corner {
            z-index: 999999999999 !important;
         }
         .select2-dropdown {
            z-index: 999999999999999 !important;
         }
         @media only screen and (max-width: 990px) {
            div#breadcrumbs {
                margin-top: -102px;
            }
         }

         label.custom-input-label{
            position: absolute;
            top: -10px;
            left: 25px;
            background: #FFF;
            padding: 0 5px;
            color: #004a97;
            font-size: 12px;
            font-family: verdana;
            z-index: 9;
         }
         input::placeholder {
            -size: 13px;
         }

    </style>
</head>

<body class="@if(request()->segment(3) =='bom' || request()->segment(2) =='style-costing'  || request()->segment(2) =='order-costing' || request()->segment(3) =='costing' || request()->segment(2) =='po-costing' || request()->segment(2) =='purchase-order-costing' || request()->segment(2) =='po-bom' || (request()->segment(2) =='reports') || (request()->segment(2) =='order_po_booking') || (request()->segment(2) =='proforma_invoice') || (request()->segment(2) =='direct-pi') || (request()->segment(2) =='style-sample') || (request()->segment(2) =='po') || (request()->segment(2) =='order_sample_tracking') || (request()->segment(2) =='orders') || (request()->segment(2) =='style') || (request()->segment(2) =='po-order') || (request()->segment(2) =='po-modify') || (request()->segment(2) =='reconciliation') || (request()->segment(2) =='approval-section')) sidebar-main-menu @endif">
   <!-- loader Start -->
   <!-- <div id="loading">
      <div id="loading-center">
      </div>
   </div> -->
   <div id="main"></div>
   <!-- loader END -->
   <div id="app">
      <!-- Wrapper Start -->
      <merchandising-index ></merchandising-index>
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
   <script src="{{ asset('js/merchandising_app.js') }}"></script>
    <script src="{{asset('assets/js/all.js')}}"></script>
    <script>
    	$(document).ready(function(){
            $('body').addClass('sidebar-main-menu');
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
   <!-- <script src="{{ asset('assets/js/bootstrap-datepicker-1-9-0.min.js') }}"></script> -->
   <script src="{{ asset('js/custom.js') }}"></script>

    <script>
        $(document).on('select2:open', (e) => {
            const selectId = e.target.id

            $(".select2-search__field[aria-controls='select2-" + selectId + "-results']").each(function (
                key,
                value,
            ){
                value.focus();
            })
        });
    </script>
</body>

</html>
