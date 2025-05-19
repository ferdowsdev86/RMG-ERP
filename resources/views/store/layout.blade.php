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
   {{-- <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" /> --}}
   <!-- Vuetify css -->
   <link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
   <!-- Styles -->
   <link href="{{ asset('css/app.css') }}" rel="stylesheet" media='screen,print'>
   <link rel="stylesheet" href="{{ asset('assets/css/all.css') }}" media='screen,print'>
   @stack('css')
   {{-- Custom CSS --}}
   <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" media='screen,print'>
   {{-- store css --}}
   <link rel="stylesheet" href="{{ asset('assets/css/store-custom.css') }}" media='screen,print'>
   <!-- Responsive CSS -->
   <link rel="stylesheet" href="{{ asset('assets/css/responsive.css?v=2.7') }}" media='screen,print'>
   <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker-1-9-0.min.css')}}" media="screen, print">

   <style>
      /* .content-page{
            background: #e0ebeb !important;
        } */
      @media only screen and (max-width: 990px) {

         div#breadcrumbs {
            margin-top: -102px;
         }

      }
   </style>
</head>

<body
   class="@if(request()->segment(3) =='bom' || request()->segment(3) =='costing' || request()->segment(2) =='po-costing' || request()->segment(2) =='po-bom' || request()->segment(2) =='checking-info' || request()->segment(2) =='direct-inventory') sidebar-main-menu @endif">
   <!-- loader Start -->
   <div id="loading">
      <div id="loading-center">
      </div>
   </div>
   <div id="main"></div>
   <!-- loader END -->
   <div id="app">
      <!-- Wrapper Start -->
      <div class="wrapper">
         <!-- Sidebar  -->
         <div class="iq-sidebar">
            <input type="hidden" value="{{ url('/') }}" id="base_url">
            <div class="iq-sidebar-logo d-flex justify-content-between">
               <a href="{{ url('/') }}">
                  <img src="{{ asset('images/MBM Group.png') }}" class="img-fluid" alt="MBM" style="width: 120px; height: auto;">
               </a>
               <div class="iq-menu-bt-sidebar">
                  <div class="iq-menu-bt align-self-center">
                     <div class="wrapper-menu ">
                        <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                        <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                     </div>
                  </div>
               </div>


            </div>
            <div id="sidebar-scrollbar">
               <!-- mcontrading menu needs here to generate barcode, please don't remove this, otherwise barcode will not generate and you will get lomba bash -->
               @if(request()->has('terms') && request()->terms == 'mcon')
                  @include('mcontrading.menu')
               @else
                  @include('store.menu')
               @endif
               <div class="p-3"></div>
            </div>
         </div>
         <!-- Page Content  -->
         <div id="content-page" class="content-page">
            <!-- TOP Nav Bar -->
            <div class="iq-top-navbar">
               <div class="iq-navbar-custom">
                  <div class="iq-sidebar-logo">
                     <div class="top-logo">
                        <a href="index-2.html" class="logo">
                           <img src="{{ asset('assets/images/logo.png') }}" class="img-fluid" alt="">
                           <span>MBM Group</span>
                        </a>
                     </div>
                  </div>
                  <nav class="navbar navbar-expand-lg navbar-light p-0">
                     <div class="iq-search-bar">
                        <form action="#" class="searchbox">
                           <input type="text" class="text search-input" placeholder="Type here to search...">
                           <a class="search-link" href="#"><i class="las la-search"></i></a>
                        </form>
                     </div>
                     <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="las la-ellipsis-h"></i>
                     </button>
                     <div class="iq-menu-bt align-self-center">
                        <div class="wrapper-menu">
                           <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                           <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                        </div>
                     </div>

                     <div class="nav-item iq-full-screen">
                        <a href="#" class="iq-waves-effect" id="btnFullscreen" data-toggle="tooltip"
                           data-placement="right" title="" data-original-title="Window FullScreen"><i
                              class="las la-expand" style="font-size: 20px; margin-top: 7px;"></i></a>
                     </div>
                     <div class="collapse navbar-collapse web-view" id="navbarSupportedContent">
                      
                     @if(auth()->user()->employee)
                        @include('store.notification-icon')
                     @endif
                     </div>

                     <div class="mobile-view notification-bell" id="navbarSupportedContent" style="display:none ;">
                        @if(auth()->user()->employee)
                        @include('store.notification-icon')
                        @endif
                     </div>

                     <ul class="navbar-list">
                        <li>
                           <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                              @if(auth()->user()->employee)
                              <img src='{{ emp_profile_picture(auth()->user()->employee)}}'
                                 class="img-fluid rounded mr-3" alt="{{ auth()->user()->name }}">
                              @else
                              <img class="img-fluid rounded mr-3" src="{{ asset('assets/images/user/09.jpg') }} ">
                              @endif
                              <div class="caption">
                                 <h6 class="mb-0 line-height">{{ auth()->user()->name }}</h6>
                                 <span class="font-size-12">Available</span>
                              </div>
                           </a>
                           <div class="iq-sub-dropdown iq-user-dropdown">
                              <div class="iq-card shadow-none m-0">
                                 <div class="iq-card-body p-0 ">
                                    <div class="bg-primary p-3">
                                       <h5 class="mb-0 text-white line-height">Hello {{ auth()->user()->name }}</h5>
                                       <span class="text-white font-size-12">Available</span>
                                    </div>
                                    <a href="{{url('profile')}}" class="iq-sub-card iq-bg-primary-hover">
                                       <div class="media align-items-center">
                                          <div class="rounded iq-card-icon iq-bg-primary">
                                             <i class="f-18 las la-user-tie"></i>
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">My Profile</h6>
                                             <p class="mb-0 font-size-12">View personal profile details.</p>
                                          </div>
                                       </div>
                                    </a>

                                    <a href="{{url('user/change-password')}}" class="iq-sub-card iq-bg-primary-hover">
                                       <div class="media align-items-center">
                                          <div class="rounded iq-card-icon iq-bg-primary">
                                             <i class="f-18 las la-key"></i>
                                          </div>
                                          <div class="media-body ml-3">
                                             <h6 class="mb-0 ">Account settings</h6>
                                             <p class="mb-0 font-size-12">Manage your password.</p>
                                          </div>
                                       </div>
                                    </a>
                                    <div class="d-inline-block w-100 text-center p-3">

                                       <a class="bg-primary iq-sign-btn" role="button" href="{{ route('logout') }}"
                                          onclick="event.preventDefault();
                                              document.getElementById('logout-form').submit();">
                                          {{ __('Sign out') }} <i class="ri-login-box-line ml-2"></i>
                                       </a>

                                       <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                          style="display: none;">
                                          @csrf
                                       </form>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </li>
                     </ul>
                  </nav>
               </div>
            </div>
            {{-- main content --}}
            <div id="main-body" style="margin-top: 0px; margin-bottom: 65px;" class="container-fluid">
               @yield('main-content')
            </div>
            <!-- Footer -->
            <footer class="bg-white iq-footer mr-0">
               <div class="container-fluid">
                  <div class="row">
                     <div class="col-lg-6">
                        <ul class="list-inline mb-0">
                           <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
                           <li class="list-inline-item"><a href="#">Terms of Use</a></li>
                        </ul>
                     </div>
                     <div class="col-lg-6 text-right">
                        Copyright 2018 - {{date('Y')}} <a>MBM Group</a> All Rights Reserved.
                     </div>
                  </div>
               </div>
            </footer>
            <!-- Footer END -->
         </div>
         <div class="app-loader">
            <i class="fa fa-spinner fa-spin"></i>
         </div>


      </div>
   </div>
   <script src="{{ asset('js/store_app.js') }}"></script>
   <script src="{{asset('assets/js/all.js')}}"></script>
   <script>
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
   <script >
 $(document).ready(function () {
 
      var page = 0;
      var dataCheck = 1;
      $(".search-toggle").click(function(){
         $(".ajax-load").show();
         page++;
         loadMoreData(page);

         });
      function loadMoreData(page)
      {
         $(".ajax-load").show();
       $.ajax({
         url:'/store/notification-data?page='+page,
         type:'get'
       })
       .done(function (data){
         $(".ajax-load").hide();
        if(page==1){
         $('.totalNotification').text(data.total);
        }
     
     
        console.log('data',data.value);
          let htmlView = '';

      if(data.value.length <= 0){
       console.log("No Data Found");
       dataCheck = 0;
      }
      else
      {
     for (const key in data.value) {

       const value = data.value[key];
       console.log(key,value,value.data.url);
      
      

      if(value.data.sample)
         {
       htmlView += `<a href="{{ url('merch/sample/sample_requisition_list')}}" class="iq-sub-card" >
                     <div class="media align-items-center">
                     <div class="bg-primary" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                     `+ (parseInt(key)+1) +`
                     </div>`;

      if(value.created_at){
        htmlView += `<div class="media-body ml-3">
                     <h6 class="">This <b>`+value.data.sample+`</b> `+value.data.message+` <b>`+value.data.stage+`</b> stage</h6>
                     <div>
                     <small class="float-left text-muted">`+new Date(value.created_at).toLocaleDateString()+`</small>
                     </div>
                     </div>
                     </div>
                     </a>`;
                       }
      else{
          htmlView += ` <div class="media-body ml-3">
                        <h6 class="">This <b>`+value.data.sample+`</b> `+value.data.message+` <b>`+value.data.stage+`</b> stage</h6>
                           <div>
                           </div>
                           </div>
                           </div>
                        </a>`;
         }}
      else
           {
   htmlView += `<a href="`+value.data.url+`" class="iq-sub-card" >
                <div class="media align-items-center">
               <div class="bg-primary" style="width: 35px; height: 35px;border-radius: 50%;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
               `+ (parseInt(key)+1) +`
               </div>`;
               if(value.created_at){
                  htmlView += `<div class="media-body ml-3">
                  <h6 class=""> `+value.data.title+`</h6>
                  <div>
                  <small class="float-left text-muted">`+new Date(value.created_at).toLocaleDateString()+`</small>
                  </div>
                  </div>
                  </div>
                  </a>`;
               }else{
                  htmlView += `  <div class="media-body ml-3">
                  <h6 class=""> `+value.data.title+`</h6>
                        <div>
                        </div>
                     </div>
                  </div>
                </a>`;
                     }
                  }
               }
            }
        $('#notificationScroll').append(htmlView);
       })
       .fail(function (JqXHR,ajaxOption,thrownError){
        alert("Server not responding.....");
       });
      }
     

   $("#notificationScroll").scroll(function () {
       
       var $this = $(this);
       var height = this.scrollHeight - $this.height();
       var scroll = $this.scrollTop(); 
       var isScrolledToEnd = ((scroll+5) >= height);
       console.log(dataCheck);
       console.log('height',height);
       console.log('scroll',scroll);
      
       if (isScrolledToEnd && dataCheck == 1) {
           page++;
           loadMoreData(page);
       }
   });

       
    });

   </script>

</body>

</html>