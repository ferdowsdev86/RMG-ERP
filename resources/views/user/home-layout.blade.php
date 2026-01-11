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
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/all.css?v=2.0') }}" media="all">
    @stack('css')
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css?v=2.0') }}">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css?v=2.3') }}">
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    
</head>
<body class="sidebar-main-menu">
    <!-- loader Start -->
    <!-- <div id="loading">
        <div id="loading-center">
        </div>
    </div> -->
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
                   <img src="{{ asset('images/company-logo.png') }}" class="img-fluid" alt="MBM" style="width: 120px; height: auto;">
                   {{-- <span>MBM</span> --}}
                   </a>
                   <div class="iq-menu-bt-sidebar">
                      <div class="iq-menu-bt align-self-center">
                         <div class="wrapper-menu">
                            <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                            <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                         </div>
                      </div>
                   </div>
                </div>
                <div id="sidebar-scrollbar">
                     @include('user.nav-items')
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
                               <a id="apps_modal_btn" data-toggle="modal" data-target="#appsModal1"><input type="text" class="text search-input" placeholder="Type here to search...">
                               <a class="search-link" href="#"><i class="las la-search"></i></a></a>
                            </form>
                         </div>
                         <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                         <i class="las la-ellipsis-h"></i>
                         </button>
                         <div class="iq-menu-bt align-self-center">
                            <div class="wrapper-menu">
                               <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                               <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                            </div>
                         </div>
                         <div class="nav-item iq-full-screen">
                            <a href="#" class="iq-waves-effect" id="btnFullscreen"><i class="ri-fullscreen-line"></i></a>
                         </div>
                         <div class="collapse navbar-collapse" id="navbarSupportedContent">
                           @if (!empty($announcements)) 
                           <marquee class="p-0">
                              @foreach($announcements as $value) 
                                 {{$loop->iteration}}.
                                 {{$value}} 
                                 @if(!$loop->last)
                                 ,
                                 @else
                                 .   
                                 @endif 
                              @endforeach
                           </marquee>
                           @endif
                           @if(auth()->user()->employee)
                            @include('common.notification-icon')
                           @endif
                         </div>
                         @php
                               $employee = auth()->user()->employee;
                           @endphp

                           @if($employee && \Carbon\Carbon::parse($employee->as_dob)->isBirthday())
                              <img src="{{ asset('assets/img/happy-birthday.png') }}" alt="Happy Birthday" style="width:52px;">
                           @endif
                         <ul class="navbar-list">
                            <li>
                               <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                                  @if(auth()->user()->employee)
                                  <img src='{{ emp_profile_picture(auth()->user()->employee)}}' class="img-fluid rounded mr-3" alt="{{ auth()->user()->name }}" >
                                  @else
                                    <img class="img-fluid sign-in-img rounded mr-3" src="{{ asset('assets/images/user/09.jpg') }} ">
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

                                           <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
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
                <main class="">
                	<div class="container-fluid">
	                    @yield('main-content')
	                </div>
                </main>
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
    <!-- Scripts -->
    
    <script src="{{asset('assets/js/smooth-scrollbar.js')}}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Custom JavaScript -->
    @stack('js')
    <script>
    	jQuery(document).ready(function() {

	        /*---------------------------------------------------------------------
	        Scrollbar
	        -----------------------------------------------------------------------*/
	        let options = [];
	        let Scrollbar = window.Scrollbar;
	        if (jQuery('#sidebar-scrollbar').length) {
	            Scrollbar.init(document.querySelector('#sidebar-scrollbar'), options);
	        }
	        let Scrollbar1 = window.Scrollbar;
	        if (jQuery('#right-sidebar-scrollbar').length) {
	            Scrollbar1.init(document.querySelector('#right-sidebar-scrollbar'), options);
	        }

	        /*---------------------------------------------------------------------
	        Page Menu
	        -----------------------------------------------------------------------*/
	        jQuery(document).on('click', '.wrapper-menu', function() {
	            jQuery(this).toggleClass('open');
	            jQuery("body").toggleClass("sidebar-main");
	        });

	        /*---------------------------------------------------------------------
	         Header fixed
	         -----------------------------------------------------------------------*/

	        jQuery(window).scroll(function() {
	            if (jQuery(window).scrollTop() >= 75) {
	                jQuery('.iq-top-navbar').addClass('fixed-header');
	            } else {
	                jQuery('.iq-top-navbar').removeClass('fixed-header');
	            }
	        });



	        /*---------------------------------------------------------------------
	        Sidebar Widget
	        -----------------------------------------------------------------------*/
	        function checkClass(ele, type, className) {
	            switch (type) {
	                case 'addClass':
	                    if (!ele.hasClass(className)) {
	                        ele.addClass(className);
	                    }
	                    break;
	                case 'removeClass':
	                    if (ele.hasClass(className)) {
	                        ele.removeClass(className);
	                    }
	                    break;
	                case 'toggleClass':
	                    ele.toggleClass(className);
	                    break;
	            }
	        }
	        jQuery('.iq-sidebar-menu .active').each(function(ele, index) {
	            jQuery(this).addClass('active');
	            jQuery(this).addClass('main-active');
	            jQuery(this).find('.iq-submenu').addClass('show');
	        })

	        jQuery('.iq-sidebar-menu li a').click(function(ele, index) {
	            jQuery('.iq-sidebar-menu li a').parent().removeClass('active');
	            jQuery(this).parent().toggleClass('active');
	        })

	        jQuery('.iq-sidebar-menu li.menu-level a').click(function(ele, index) { 
	            jQuery(this).parent().addClass('main-active');
	        })

	        

	        /*---------------------------------------------------------------------
	        Page faq
	        -----------------------------------------------------------------------*/
	        jQuery('.iq-accordion .iq-accordion-block .accordion-details').hide();
	        jQuery('.accordion-active').children().slideDown('slow');

	        jQuery(document).on("click", '.iq-accordion .iq-accordion-block', function() {
	            if (jQuery(this).children('div.accordion-details ').is(':hidden')) {
	                jQuery('.iq-accordion .iq-accordion-block').removeClass('accordion-active').children('div.accordion-details ').slideUp('slow');
	                jQuery(this).toggleClass('accordion-active').children('div.accordion-details ').slideDown('slow');
	            }
	        });
	        jQuery('.track-style .accordion-active').children('div.accordion-details ').slideDown('slow');

	        jQuery(document).on("click", '.iq-accordion .iq-card-header', function() {
	            var icon = jQuery(this).parent().find('.toggle-icon-accordion'); // Find the icon inside the clicked accordion block

	            // If the clicked block is already active, just close it and change the icon to plus
	            if (jQuery(this).parent().hasClass('accordion-active')) {
	                jQuery(this).parent().removeClass('accordion-active').children('div.accordion-details').slideUp('slow');
	                icon.removeClass('fa-minus').addClass('fa-plus'); // Change icon to plus
	            } else {
	                // Remove active class from all blocks and close their details
	                jQuery('.iq-accordion .iq-accordion-block').removeClass('accordion-active').children('div.accordion-details').slideUp('slow');
	                // Change all other icons to plus
	                jQuery('.iq-accordion .toggle-icon-accordion').removeClass('fa-minus').addClass('fa-plus');

	                // Add active class to clicked block and open its details
	                jQuery(this).parent().addClass('accordion-active').children('div.accordion-details').slideDown('slow');
	                icon.removeClass('fa-plus').addClass('fa-minus'); // Change icon to minus
	            }
	        });

	        /*---------------------------------------------------------------------
	        Search input
	        -----------------------------------------------------------------------*/
	        jQuery(document).on('click', function(e) {
	            let myTargetElement = e.target;
	            let selector, mainElement;
	            if (jQuery(myTargetElement).hasClass('search-toggle') || jQuery(myTargetElement).parent().hasClass('search-toggle') || jQuery(myTargetElement).parent().parent().hasClass('search-toggle')) {
	                if (jQuery(myTargetElement).hasClass('search-toggle')) {
	                    selector = jQuery(myTargetElement).parent();
	                    mainElement = jQuery(myTargetElement);
	                } else if (jQuery(myTargetElement).parent().hasClass('search-toggle')) {
	                    selector = jQuery(myTargetElement).parent().parent();
	                    mainElement = jQuery(myTargetElement).parent();
	                } else if (jQuery(myTargetElement).parent().parent().hasClass('search-toggle')) {
	                    selector = jQuery(myTargetElement).parent().parent().parent();
	                    mainElement = jQuery(myTargetElement).parent().parent();
	                }
	                if (!mainElement.hasClass('active') && jQuery(".navbar-list li").find('.active')) {
	                    jQuery('.navbar-list li').removeClass('iq-show');
	                    jQuery('.navbar-list li .search-toggle').removeClass('active');
	                }

	                selector.toggleClass('iq-show');
	                mainElement.toggleClass('active');

	                e.preventDefault();
	            } else if (jQuery(myTargetElement).is('.search-input')) {} else {
	                jQuery('.navbar-list li').removeClass('iq-show');
	                jQuery('.navbar-list li .search-toggle').removeClass('active');
	            }
	        });
	    });
    </script>
    <!-- <script src="{{ asset('assets/js/custom.js') }}"></script> -->
   @php
      if (config('app.env') == 'local' && auth()->user()->hasAnyRole(['Developer', 'Super Admin'])) {
         $database = 'LIVE';
         $color = 'red';
         if (config('database.connections.mysql.database') == 'cuttingedgebd') {
            $database = 'Local';
            $color = 'green';
         }
         echo "<div style=\"position: absolute; bottom: 10px; right: 10px; background: " . $color . "; color: white; font-weight: bold;padding: 6px 12px; border-radius: 4px;\">Database: $database | " . config('database.connections.mysql.host') . "<div>";
      }
   @endphp
</body>
</html>
