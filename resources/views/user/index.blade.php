@extends('user.home-layout')
@section('title', 'User Dashboard')
@section('main-content')
@push('css')

  <style>
    .avatar-130 {
      border-radius: 10% !important;
      object-fit: contain !important;
    }
    .future-services { margin-bottom: 45px; }
    .iq-fancy-box { box-shadow: 0 0px 90px 0 rgba(0, 0, 0, .04); position: relative; top: 0; -webkit-transition: all 0.5s ease-out 0s; -moz-transition: all 0.5s ease-out 0s; -ms-transition: all 0.5s ease-out 0s; -o-transition: all 0.5s ease-out 0s; transition: all 0.5s ease-out 0s; padding: 50px 30px; overflow: hidden; position: relative; margin-bottom: 30px; -webkit-border-radius: 0; -moz-border-radius: 0; border-radius: 0; }
    .iq-fancy-box .iq-icon { font-size: 36px; border-radius: 90px; display: inline-block; height: 86px; width: 86px; margin-bottom: 15px; line-height: 86px; text-align: center; color: #ffffff; background: #089bab; -webkit-transition: all .5s ease-out 0s; -moz-transition: all .5s ease-out 0s; -ms-transition: all .5s ease-out 0s; -o-transition: all .5s ease-out 0s; transition: all .5s ease-out 0s; }
    .iq-fancy-box:hover { box-shadow: 0 44px 98px 0 rgba(0, 0, 0, .12); top: -8px; }
    .iq-fancy-box .fancy-content h4 { z-index: 9; position: relative; padding-bottom: 5px }
    .iq-fancy-box .fancy-content p { margin-bottom: 0 }
    .iq-fancy-box .future-img i { font-size: 45px; color: #089bab; }
    .feature-effect-box { margin-bottom: 10px; box-shadow: 0px 7px 22px 0px rgba(0, 0, 0, 0.06); padding: 10px 15px; padding-right: 10px; margin-bottom: 15px; position: relative; top: 0; -webkit-transition: all 0.3s ease-in-out; -o-transition: all 0.3s ease-in-out; -ms-transition: all 0.3s ease-in-out; -webkit-transition: all 0.3s ease-in-out; }
    .feature-effect-box:hover { top: -10px }
    .feature-effect-box .feature-i { margin-right: 10px; width: 60px; padding: 18px 18px; padding-bottom: 12px;border-radius: 50%;  display: inline-block;}
    .feature-effect-box .feature-i i{ font-size: 25px;}
    .feature-effect-box .feature-icon { display: inline-block; }
    .title-box { margin-bottom: 30px;}
    .speciality-list{height: 280px; overflow: auto;}
    .feature-i-small{
      border-radius: 50%;
      padding: 10px;
      width: 55px;
    }
    .feature-i-small i{
      font-size: 26px;
    }
    .feature-icon-small{
        display: inline-block;
        font-size: 11px;
    }
    .col-sm-25{
      min-width: 110px;
    }
    @media (max-width: 767px){
      .h5, h5 {
        font-size: 1.1rem;
      }
    }
    @media (max-width: 479px) {
        .col-mobile-6 {
            width: 50% !important;
            float: left;
            text-align: center;
        }
    }
    .iq-card .iq-card-header {
        padding: 0 20px;
        min-height: 46px;
        -ms-flex-align: center !important;
        align-items: center !important;
        border-bottom: 1px solid #eee;
        border-radius: 0;
        cursor: pointer;
    }
    h6 b{font-weight: 600;}
      .modules-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    padding: 20px;
}

.module-card {
    background: #ffffff;
    border-radius: 10px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.module-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

.module-header {
    display: flex;
    align-items: center;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #374151;
}

.module-header i {
    margin-right: 10px;
    font-size: 22px;
}

.hr .module-header i{color: #5470c6;}
.merch .module-header i{color: #00acc1;}
.comm .module-header i{color: #91cc75;}
.store .module-header i{color: #ee6666;}
.pms .module-header i{color: #73c0de;}
.prod .module-header i{color: #fac858;}
.finance .module-header i{color: #fc8452;}

.hot-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.hot-links li {
    padding: 5px 5px;
    margin-bottom: 8px;
    background: #f9fafb;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
    text-align: left;
    color: black;
}
.hr .hot-links li{ border-left: 4px solid #5470c6;}
.merch .hot-links li{ border-left: 4px solid #00acc1;}
.comm .hot-links li{ border-left: 4px solid #91cc75;}
.store .hot-links li{ border-left: 4px solid #ee6666;}
.pms .hot-links li{ border-left: 4px solid #73c0de;}
.prod .hot-links li{ border-left: 4px solid #fac858;}
.finance .hot-links li{ border-left: 4px solid #fc8452;}
.hot-links li a{color:black !important;}
.hot-links li:hover {
    background: #eef2ff;
    transform: translateX(4px);
}
/* .hot-links li:hover a{
    color: #099dae !important;
} */
  </style>
@endpush
   
   <div class="row">
      <div class="col-lg-4 m-0 p-0">
         <div class="col-sm-12 left-top-div">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height iq-user-profile-block" style="height: 70%;">
               <div class="iq-card-body pl-1 pr-1">
                  <div class="user-details-block">
                     <div class="user-profile text-center">
                        @php
                            $image = emp_profile_picture($user->employee);
                        @endphp
                        <img class="avatar-130 img-fluid" src="{{ asset($image) }} ">

                     </div>
                     <div class="text-center text-center mt-3 mb-3">
                        <h4><b>{{ $user->name }}</b></h4>
                        @if($user->employee)
                        <p class="mb-0">
                           {{ $user->employee->designation['hr_designation_name']??''}}</p>
                        <p class="mb-0">Joined
                            {{ $user->employee['as_doj']->diffForHumans(['parts' => 3,'join' => ', ']) }}
                        </p>
                        @else
                           <p class="mb-0">Joined in ERP {{ $user->created_at->diffForHumans() }}</p>
                        @endif
                     </div>
                     
                  </div>
               </div>
            </div>
         </div>
        @if(isset($display_log) && count($display_log) > 0)
        <div class="col-sm-12 mbm-erp left-middle-div">
            <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
               <div class="panel-heading d-flex justify-content-between">
                     <h6 >DB Logs </h6>
               </div>
               <div class="panel-body">
                  <ul class="iq-timeline">
                     @if(count($display_log) > 0)
                        @foreach($display_log as $log)
                        <li>
                           <div class="timeline-dots"></div>
                           <h6 class="float-left mb-1" style="word-break: break-all;">{{$log->msg??''}}</h6>
                           <small class="float-right mt-1">{{date('d F, Y H:i:s',strtotime($log->created_at))}}</small>
                        </li>
                        @endforeach
                    @else
                    <center>No logs found </center>
                    @endif
                  </ul>
               </div>
            </div>
        </div>
        @endif
        <div class="col-sm-12 mbm-erp left-middle-div">
            <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
               <div class="panel-heading d-flex justify-content-between">
                     <h6 >My Logs </h6>
               </div>
               <div class="panel-body">
                  <ul class="iq-timeline">
                     @if(count($user->logs) > 0)
                        @foreach($user->logs as $log)
                        <li>
                           <div class="timeline-dots"></div>
                           <h6 class="float-left mb-1">{{$log->log_message??''}}</h6>
                           <small class="float-right mt-1">{{date('d F, Y',strtotime($log->created_at))}}</small>
                           @if($log->log_row_no != 0)
                           <div class="d-inline-block w-100">
                              <p>at row no.  {{$log->log_row_no}} </p>
                           </div>
                           @endif
                        </li>
                        @endforeach
                    @else
                    <center>No logs found </center>
                    @endif
                  </ul>
               </div>
            </div>
        </div>

        <div class="col-sm-12 mbm-erp left-end-div" style="">
            <div class="panel iq-card-block iq-card-stretch iq-card-height">
               <div class="panel-heading d-flex justify-content-between">
                     <h6 >My Leave - {{ date('Y') }}</h6>
               </div>
               <div class="panel-body">
                 <ul class="speciality-list1 m-0 p-0">
                    @if(count($leaves) >0 )
                       @foreach($leaves as $key => $lv)
                      <li class="d-flex mb-4 align-items-center">
                         <div class="user-img img-fluid">
                          @if($lv->leave_status==1)
                               <a href="#" class="iq-bg-success">
                                <i class="las f-18 la-check-circle"></i>
                             </a>
                           @else
                               <a href="#" class="iq-bg-danger">
                                <i class="las f-18 la-times-circle"></i>
                             </a>
                           @endif

                          </div>
                         <div class="media-support-info ml-3">
                            <h6>{{$lv->leave_type}} Leave</h6>
                            <p class="mb-0">
                            @if($lv->leave_from != $lv->leave_to)
                                {{$lv->leave_from->format('d M, Y')}} - {{$lv->leave_to->format('d M, Y')}}
                             @else
                                {{$lv->leave_from->format('d M, Y')}}
                             @endif
                             </p>
                         </div>
                      </li>
                      @endforeach
                    @else
                       <li class="d-flex mb-4 align-items-center">
                         <div class="user-img img-fluid">
                             <a href="#" class="iq-bg-danger">
                                <i class="las f-18 la-times-circle"></i>
                             </a>
                          </div>
                         <div class="media-support-info ml-3">
                            <h6>No leave record!</h6>
                            <p class="mb-0">
                             ------------
                             </p>
                         </div>
                      </li>
                    @endif
                 </ul>
              </div>
            </div>
        </div>

      </div>
      <div class="col-lg-8 pl-0">

         <div class="iq-card1 iq-card-block iq-card-stretch iq-card-height right-align-div1">
            <div class="iq-card-body1 pb-0">
               <div class="row">
                    <div class="col-sm-12">
                        <div class="iq-card m-0">
                            <div class="iq-card-body bg-primary rounded pt-2 pb-2 pr-2">
                               <div class="d-flex align-items-center justify-content-between">
                                  <p class="mb-0">Welcome to MBM ERP, Stay connected!</p>
                                  <div class="rounded iq-card-icon bg-white">
                                     <img src="{{ asset('assets/images/page-img/37.png') }}" class="img-fluid" alt="icon">
                                  </div>
                               </div>
                            </div>
                        </div>
                    </div>
                    <div class="iq-accordion career-style mat-style w-100">
                        <div class="col-lg-12">
                            <div class="row">
                              @if(auth()->user()->module_permission('HR'))
                                <div class="col-md-3 col-xs-4 pr-0 col-mobile-6">
                                  <a href="{{ url('hr') }}">
                                    <div class="bg-white bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                          <i class="las la-users"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>HR</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('Merchandising'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a href="{{ url('merchandising') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-info custom-menu-item-mobile">
                                          <i class="las la-tshirt"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>Merchandising</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('Commercial'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a href="{{ url('commercial') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-warning custom-menu-item-mobile">
                                          <i class="las la-ship"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>Commercial</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif

                              @if(auth()->user()->module_permission('Store-Inventory'))
                                <div class="col-md-3 col-xs-4 col-mobile-6">
                                  <a href="{{ url('store_inventory') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-primary custom-menu-item-mobile">
                                          <i class="las la-truck"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>Store</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              {{-- @if(auth()->user()->module_permission('Production') || auth()->user()->module_permission('Production-Tracking')) --}}
                              @if($user->canany(['Production Dashboard']))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a href="{{ url('/production') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-danger custom-menu-item-mobile">
                                          <i class="las la-industry"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>Production</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif


                              @if(auth()->user()->module_permission('Finance'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a href="{{ url('/accounting') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                          <i class="las la-money-check-alt"></i>
                                        </div>
                                        <div class="feature-icon">

                                            <h6><b>Finance</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('Document-Management'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Document Management System" href="{{ url('/document-management') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                          <i class="las la-folder-open"></i>
                                        </div>
                                        <div class="feature-icon">

                                            <h6><b>DMS</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('Bill-Tracking'))
                                <div class="col-md-3 col-xs-4 col-mobile-6">
                                  <a href="{{ url('bill-tracking') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-warning custom-menu-item-mobile">
                                          <i class="las la-recycle"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>Bill Tracking</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('Skill-Matrix')||auth()->user()->module_permission('Industrial-Engineering'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Industrial Engineering" href="{{ url('/industrial_engineering/dashboard') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                         <i class="las la-industry"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>IE</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('PMS'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a data-toggle="tooltip" data-placement="top" title="" data-original-title="PMS" href="{{ url('/pms') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                          <i class="las la-luggage-cart"></i>
                                        </div>
                                        <div class="feature-icon">

                                            <h6><b>Purchase</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('FCL'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a href="https://erpreport.fcltdbd.com/fcl/?referrer=ERP&associateID={{ auth()->user()->associate_id }}&name={{ auth()->user()->name }}&photo={{ url('/') }}{{ auth()->user()->employee->as_pic??'' }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-warning custom-menu-item-mobile">
                                          <i class="las la-bong"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>FCL</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('OS'))
                                <div class="col-md-3 col-xs-4 col-mobile-6">
                                  <a data-toggle="tooltip" data-placement="top" title="" data-original-title="GSL" href="{{ url('/os') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-info custom-menu-item-mobile">
                                          <i class="las la-sign-out-alt"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>GSL</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                              @if(auth()->user()->module_permission('MCon Trading'))
                                <div class="col-md-3 col-xs-4 col-mobile-6 pr-0">
                                  <a href="{{ url('mcontrading') }}">
                                    <div class="bg-white feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                        <div class="feature-i iq-bg-warning custom-menu-item-mobile">
                                          <i class="lab la-mastodon"></i>
                                        </div>
                                        <div class="feature-icon">
                                            <h6><b>MCON Trading</b></h6>
                                            <p>
                                                <!-- <span class="relative inline-block px-1 text-xs" style="top: 1px;"> • </span> -->
                                                Dashboard
                                            </p>
                                        </div>
                                    </div>
                                  </a>
                                </div>
                              @endif
                            </div>
                        </div>
                        @if($user->id == 41)
                        @if($user->canany(['Salary Report', 'Manage Search Report', 'Commercial Reports', 'Store Search Reports', 'Manage Production Dashboard',
                          'Manage Document Report', 'Bill Tracking Reports', 'Skill Matrix Search Report','Monthly Financial Analysis']))
                        <div class="col-lg-12">
                            <div class="iq-card iq-accordion-block m-2 accordion-active">
                                <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-minus"></i> </a> Search Shortcut Link </h4>
                                 </div>
                                </div>
                                <div class="accordion-details iq-card-body p-0" style="display: block;">
                                    <div class="hr-section">
                                      <section id="features">
                                        <div class="container-fluid p-0">
                                            <div class="row">
                                              @if($user->can('Employee List'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('hr/employee-search') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>HR</h5>
                                                            <p>
                                                                Employee Search
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif
                                              @if($user->can('Manage Search Report'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('merch/reports/builder') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-info custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>Merchandising</h5>
                                                            <p>
                                                                Search
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif
                                              @if($user->can('Commercial Reports'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('commercial/reports/builder') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-warning custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>Commercial</h5>
                                                            <p>
                                                                Search
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif
                                              @if($user->can('Store Search Reports'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('store_inventory/reports/builder') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-primary custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>Store</h5>
                                                            <p>
                                                                Search
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif
                                              @if($user->can('Manage Production Dashboard'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('/production/reports/builder') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-danger custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>Production</h5>
                                                            <p>
                                                                Group Status
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>

                                              @endif

                                              @if($user->can('Manage Document Report'))
                                                <div class="col-md-3 pr-0">
                                                  <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Document Management System" href="{{ url('/compliance/details-report') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">

                                                            <h5>DMS</h5>
                                                            <p>
                                                                Search
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif
                                              @if($user->can('Bill Tracking Reports'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('bill_tracking/reports/builder') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-warning custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>Bill Tracking</h5>
                                                            <p>
                                                                Search
                                                            </p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif
                                              @if($user->can('Skill Matrix Search Report'))
                                                <div class="col-md-3 pr-0">
                                                  <a href="{{ url('ie/reports/builder') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                        <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                                          <i class="las la-search"></i>
                                                        </div>
                                                        <div class="feature-icon">
                                                            <h5>Skill Matrix</h5>
                                                            <p>Search</p>
                                                        </div>
                                                    </div>
                                                  </a>
                                                </div>
                                              @endif

                                              @if($user->can('Journal Monitoring Report'))
                                              <div class="col-md-3 pr-0">
                                                <a href="{{ url('journal-monitoring-report') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                      <div class="feature-i iq-bg-success custom-menu-item-mobile">
                                                        <i class="las la-sitemap"></i>
                                                      </div>
                                                      <div class="feature-icon">
                                                          <h5>Journal Report</h5>
                                                          <p>Monitoring</p>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                            </div>
                                          </div>
                                      </section>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endif
                        @if($user->hasRole(['Top Management', 'Super Admin']))
                        <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> HOT Link</h4>
                                </div>

                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                      <div class="modules-container">
                                        <div class="module-card hr">
                                          <div class="module-header">
                                              <i class="fa fa-users"></i>
                                              <span>HR</span>
                                          </div>

                                          <ul class="hot-links">
                                              <li>
                                                  <a href="{{ url('hr/reports/builder?report_type=management_late') }}">Management late</a>
                                              </li>
                                              <li>
                                                  <a href="{{ url('hr/employee-search') }}">Employee Search</a>
                                              </li>
                                              {{-- <li>
                                                  <a href="{{ url('hr/payroll/increment-approval') }}">Increment</a>
                                              </li> --}}
                                              <li>
                                                  <a href="{{ url('hr/reports/employee-summary') }}">Employee Summary</a>
                                              </li>
                                              <li>
                                                  <a href="{{ url('hr/operation/employee-relocation') }}">Employee Relocation</a>
                                              </li>
                                              <li>
                                                  <a href="{{ url('/hr/dashboard-report') }}">Hr Dashboard</a>
                                              </li>
                                          </ul>
                                        </div>
                                        <div class="module-card hr">
                                          <div class="module-header">
                                              <i class="lab la-asymmetrik"></i>
                                              <span>Approval Process</span>
                                          </div>

                                          <ul class="hot-links">
                                            <li>
                                              <a href="{{ url('merch/approval-section') }}">Process</a>
                                            </li>
                                          </ul>
                                        </div>
                                        <div class="module-card finance">
                                            <div class="module-header">
                                                <i class="fa fa-money"></i>
                                                <span>Finance</span>
                                            </div>

                                            <ul class="hot-links">
                                                <li>
                                                    <a href="{{ url('/accounting/monthly-performance-report') }}">Monthly Performance Report</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('accounting/bank-fund-flow-summary') }}">Cash & Bank Flow Summary</a>
                                                </li>
                                                {{-- <li>
                                                    <a href="{{ url('/bill-tracking-approval') }}">Bill Approve</a>
                                                </li> --}}
                                            </ul>
                                        </div>
                                        <div class="module-card comm">
                                            <div class="module-header">
                                                <i class="fa fa-usd"></i>
                                                <span>Commercial</span>
                                            </div>

                                            <ul class="hot-links">
                                                <li>
                                                   @php
                                                    $start_date = date('Y-m-01');
                                                    $end_date = date('Y-m-t');
                                                  @endphp
                                                    <a href="{{ url("commercial/management-reports/builder?report_type=monthly_receivable_as_per_plan&type&from_date=$start_date&to_date=$end_date") }}">Monthly Receivable As Per Plan</a>
                                                </li>
                                                
                                                {{-- <li>
                                                  @php
                                                    $from_date = date('Y-m-01');
                                                    $to_date = date('Y-m-t',strtotime($from_date.' +2 month'));
                                                    $year = date('Y');
                                                  @endphp
                                                  <a href="{{ url("commercial/management-reports/builder?report_type=monthly_receivable_payable&from_date=$from_date&to_date=$to_date") }}">Monthly Receivable Vs Payable</a>
                                                </li> --}}
                                                <li>
                                                  @php
                                                    $from_date = date('Y-m-01');
                                                    $to_date = date('Y-m-t',strtotime($from_date.' +2 month'));
                                                    $year = date('Y');
                                                  @endphp
                                                  <a href="{{ url("commercial/management-reports/builder?report_type=fund_position_forecasting_report&from_date=$from_date&to_date=$to_date") }}">Fund Position Forecasting Report</a>
                                                </li>
                                                <li>
                                                  <a href="{{ url("commercial/management-reports/builder?report_type=export_challan_vs_invoice&type=1&unit_type=1&date_type=1&year=$year") }}">Monthly/Yearly Export Summary</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('commercial/management-reports/builder') }}">Commercial Management Report</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/import-export-weight-report') }}">Import & Export Weight Report</a>
                                                </li>
                                                
                                            </ul>
                                        </div>

                                        <div class="module-card merch">
                                            <div class="module-header">
                                                <i class="fa fa-shopping-bag"></i>
                                                <span>Merchandising</span>
                                            </div>

                                            <ul class="hot-links">
                                                {{-- <li>
                                                    <a href="{{ url('merch/approval-section') }}">Approval Process</a>
                                                </li> --}}
                                                <li>
                                                    <a href="{{ url('merch/reports/builder?report_type=capacity_utilization_prod_unit_base') }}">Capacity Utilization</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/merch/shipment-monitoring') }}">Shipment Monitoring</a>
                                                </li>
                                                <li>
                                                    @php
                                                        $fromMonth = date('Y-m-01');
                                                        $toMonth = date('Y-m-t', strtotime('+6 month'));
                                                    @endphp
                                                    <a href='{{ url("merch/reports/builder?report_type=order_po_details&ex_factory_from=$fromMonth&ex_factory_to=$toMonth&priority_label=SL&priority_label=HV&priority_label=HV_SL") }}'>Priority Order</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/order-reconciliaion-report') }}">Order Reconciliation Report</a>
                                                </li>
                                                 <li>
                                                    <a href="{{ url('/merch/sample/dashboard') }}">Sample Dashboard</a>
                                                </li>
                                                <li>
                                                  @php
                                                  $url = "merch/reports/builder?report_type=order_consumption_monitoring&cutting_to_ship_type=1&from_date=".date('Y-m-01')."&to_date=".date('Y-m-t')."&range_type=order&export=";
                                                  @endphp
                                                    <a href="{{ url($url) }}">Consumption Monitoring</a>
                                                </li>
                                               
                                                <li>
                                                    <a href="{{ url('/shipment-cost-analysis-report') }}">Shipment Cost Analysis</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('mkt/style-sample/list') }}">MKT Sample</a>
                                                </li>
                                                
                                            </ul>
                                        </div>

                                        <div class="module-card prod">
                                            <div class="module-header">
                                                <i class="fa fa-cogs"></i>
                                                <span>Production</span>
                                            </div>

                                            <ul class="hot-links">
                                                <li>
                                                    <a href="{{ url('production/overall-group-status') }}">Group Daily performance report (Production, Efficiency, Attendance)</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('production/management-reports/builder') }}">Production Management Report</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('production/reports/builder') }}">Daily Production</a>
                                                </li>
                                                
                                                <li>
                                                    <a href="{{ url('/po-size-breakdown-reconciliation-report') }}">PO Size Breakdown Reconciliation Report</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('production-tracking/reports/quality') }}">Quality Report</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/cutting-reconciliation-report?category=summary') }}">Cutting Reconciliation Summary</a>
                                                </li>
                                            </ul>
                                        </div>

                                         <div class="module-card store">
                                            <div class="module-header">
                                                <i class="fa fa-industry"></i>
                                                <span>Store</span>
                                            </div>

                                            <ul class="hot-links">
                                                <li>
                                                    <a href="{{ url('/fabric-usage-dashboard') }}">Fabric Dashboard</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/cutting-reconciliation-report') }}">Cutting Reconciliation Report</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/fabric-saved-excess-report?type=1') }}">Fabric Saved/Excess Report <small>(Cutting Close)</small></a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('/fabric-saved-excess-report?type=2') }}">Fabric Saved/Excess Report <small>(Shipment)</small></a>
                                                </li>
                                            </ul>
                                        </div>

                                         <div class="module-card pms">
                                            <div class="module-header">
                                                <i class="fa fa-money"></i>
                                                <span>Purchase</span>
                                            </div>

                                            <ul class="hot-links">
                                                <li>
                                                    <a href="{{ url('pms/quotation/approval-list') }}">CS Approve</a>
                                                </li>
                                                <li>
                                                    <a href="{{ url('pms/iou-monitoring') }}">IOU Monitoring</a>
                                                </li>
                                            </ul>
                                        </div>
                                       
                                        
                                       
                                        
                                      </div>

                                      <div class="row">

                                        {{-- <div class="col-sm-25 ml-4 mr-0">
                                          <a href="{{ url('merch/approval-section') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-primary d-block mauto custom-menu-item-mobile">
                                                <i class="lab la-asymmetrik"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Approval Process</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25 ml-4 mr-0">
                                          <a href="{{ url('hr/reports/builder?report_type=management_late') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-warning d-block mauto custom-menu-item-mobile">
                                                <i class="las la-id-card"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Management late</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('merch/reports/builder?report_type=capacity_utilization_prod_unit_base') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                <i class="las la-balance-scale"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Capacity Utilization</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>

                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('production/reports/builder') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                  <i class="las la-industry"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Daily Production</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>

                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('hr/employee-search') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                <div class="feature-i-small iq-bg-secondary d-block mauto custom-menu-item-mobile">
                                                  <i class="las la-users-cog"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Employee Search</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('production/overall-group-status') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                  <i class="las la-signal"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Group Status</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            @php
                                            $url = "merch/reports/builder?report_type=order_consumption_monitoring&cutting_to_ship_type=1&from_date=".date('Y-m-01')."&to_date=".date('Y-m-t')."&range_type=order&export=";
                                            @endphp
                                          <a href="{{ url($url) }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-primary d-block mauto custom-menu-item-mobile">
                                                <i class="las la-balance-scale"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Consumption Monitoring</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('/merch/sample/dashboard') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                <i class="las la-file-invoice"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Sample Dashboard</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('/shipment-cost-analysis-report') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                <i class="las la-file-invoice"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Shipment Cost Analysis</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('/accounting/monthly-performance-report') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                <i class="lar la-chart-bar"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Monthly Performance Report</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('/fabric-usage-dashboard') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                <i class="las la-file-invoice"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Fabric Dashboard</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('/cutting-reconciliation-report') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                              <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                <i class="las la-file-invoice"></i>
                                              </div>
                                                <div class="feature-icon-small">
                                                    <h5>Cutting Reconciliation Report</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('/po-size-breakdown-reconciliation-report') }}">
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                  <i class="las la-file-invoice"></i>
                                                </div>
                                                  <div class="feature-icon-small">
                                                      <h5>PO Size Breakdown Reconciliation Report</h5>
                                                  </div>
                                              </div>
                                            </a>
                                          </div>
                                          <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('/import-export-weight-report') }}">
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                  <i class="las la-weight-hanging"></i>
                                                </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Import & Export Weight Report</h5>
                                                  </div>
                                              </div>
                                            </a>
                                          </div>
                                          <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('/export-challan-invoice-tracking-report') }}">
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                  <i class="fa fa-file-o"></i>
                                                </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Export Challan & Invoice Tracking Report</h5>
                                                  </div>
                                              </div>
                                            </a>
                                          </div>
                                          <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('/order-reconciliaion-report') }}">
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                  <i class="fa fa-file-o"></i>
                                                </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Order Reconciliation Report</h5>
                                                  </div>
                                              </div>
                                            </a>
                                          </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                          <a href="{{ url('hr/payroll/increment-approval') }}">
                                            <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                  <i class="las la-dollar-sign"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Increment</h5>
                                                </div>
                                            </div>
                                          </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('commercial/reports/builder?report_type=budgeting_and_forcasting') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-hand-holding-usd"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Budget & Forecasting Report</h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25 ml-4 mr-0">
                                            <a href="{{ url('commercial/management-reports/builder') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-primary d-block mauto custom-menu-item-mobile">
                                                        <i class="las la-file-invoice-dollar"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Commercial Management Report</h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div> --}}

                                        {{-- <div class="col-sm-25 ml-4 mr-0">
                                            <a href="{{ url('accounting/monthly-financial-analysis') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-chart-pie"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Monthly Financial Analysis</h5>
                                                </div>
                                                </div>
                                            </a>
                                        </div> --}}


                                        {{-- <div class="col-sm-25 ml-4 mr-0">
                                            <a href="{{ url('production/management-reports/builder') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-primary d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-file-invoice"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Production Management Report</h5>
                                                </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('mkt/style-sample/list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-warning d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-tshirt"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>MKT Sample</h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('production-tracking/reports/quality') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                        <i class="lar la-chart-bar"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Quality Report</h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('pms/quotation/approval-list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                        <i class="lar la-check-circle"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>CS Approve</h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25  ml-4 mr-0">
                                            <a href="{{ url('pms/iou-monitoring') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                        <i class="las la-desktop"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>IOU Monitoring</h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25 ml-4 mr-0">
                                            <a href="{{ url('/bill-tracking-approval') }}">
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-primary d-block mauto custom-menu-item-mobile">
                                                  <i class="lar la-check-square"></i>
                                                </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Bill Approve</h5>
                                                  </div>
                                              </div>
                                            </a>
                                        </div>
                                        <div class="col-sm-25 ml-4 mr-0">
                                            <a href="{{ url('/erp-usage-tracking') }}">
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-warning d-block mauto custom-menu-item-mobile">
                                                  <i class="fa fa-tachometer"></i>
                                                </div>
                                                  <div class="feature-icon-small">
                                                      <h5>ERP Usage Tracking</h5>
                                                  </div>
                                              </div>
                                            </a>
                                        </div> --}}
                                        {{-- <div class="col-sm-25 ml-4 mr-0">
                                            <a href='{{ url("hr/operation/complain") }}'>
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-warning d-block mauto">
                                                  <i class="las la-comment"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Complains</h5>
                                                </div>
                                              </div>
                                            </a>
                                          </div>
                                          <div class="col-sm-25 ml-4 mr-0">
                                            <a href='{{ url("hr/operation/leaves") }}'>
                                              <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                <div class="feature-i-small iq-bg-success d-block mauto">
                                                  <i class="las la-calendar-alt"></i>
                                                </div>
                                                <div class="feature-icon-small">
                                                    <h5>Leaves</h5>
                                                </div>
                                              </div>
                                            </a>
                                          </div>
                                      </div> --}}
                                    </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                        </div>
                        @endif

                        @if($user->canany(['Job Card', 'Attendance Report', 'Attendance Consecutive Report', 'Attendance Summary Report', 'Salary Report', 'Employee List', 'HR Dashboard']))
                        <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> HR Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->canany(['HR Dashboard', 'Salary Report']))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/dashboard-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-users"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Dashboard</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @canany(['Increment Approval', 'Increment Process 2', 'Increment Process 1'])
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/payroll/increment-approval') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-dollar-sign"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Increment</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endcan
                                            @if($user->can('Management Late Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/reports/builder?report_type=management_late') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-id-card"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Management late</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Job Card'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/operation/job_card') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="las la-id-card"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Job Card</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Attendance Summary Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/reports/attendance-summary-head-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto">
                                                      <i class="las la-fingerprint"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Attendance</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            @if($user->can('Salary Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/reports/salary') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-file-invoice-dollar"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Salary</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif


                                            @if($user->can('Attendance Summary Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/reports/summary') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                    <div class="feature-i-small iq-bg-warning d-block mauto">
                                                      <i class="lab la-buffer"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Summary Report</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Salary Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/employee/list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-secondary d-block mauto">
                                                    <i class="las la-user-friends"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Employee</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @php
                                                $emp = auth()->user()->employee;
                                            @endphp
                                            @if($emp != null && $user->can('Job Card'))
                                            @php
                                                $empId = auth()->user()->employee['associate_id'];
                                                $monYr = date("Y-m");
                                            @endphp
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href='{{ url("hr/operation/job_card?associate=$empId&month_year=$monYr") }}'>
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-address-card"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Self Job Card</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href='{{ url("hr/operation/complain") }}'>
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="las la-comment"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Complains</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href='{{ url("ess/leave_application?list=true") }}'>
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-calendar-alt"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Leaves</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Management Late Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('hr/reports/builder?report_type=management_late') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="las la-id-card"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Management late</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                        </div>
                        @endif
                        @if($user->canany(['Style List', 'Order List', 'PO List', 'Booking List', 'PI List', 'Sales Contract List']))
                        <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Merchandising Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/approval-section') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="lab la-asymmetrik"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Approval Process</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @if($user->can('Capacity Utilization'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/reports/builder?report_type=capacity_utilization_prod_unit_base') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-info d-block mauto">
                                                    <i class="las la-balance-scale"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Capacity Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Style List'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/style/style_list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                    <div class="feature-i-small iq-bg-success d-block mauto">
                                                      <i class="las la-tshirt"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Style</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Order List'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/orders') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                                    <div class="feature-i-small iq-bg-warning d-block mauto">
                                                      <i class="las la-cart-plus"></i>
                                                    </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Order</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            @if($user->can('PO List'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/po') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-money-check-alt"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>PO</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @canany(['Booking List'])
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/order_po_booking') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-book"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Booking</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endcan
                                            @canany(['PI List'])
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/proforma_invoice') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-secondary d-block mauto">
                                                    <i class="las la-file-invoice-dollar"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>PI</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endcan
                                            @canany(['Sales Contract List'])
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('merch/sales_contract/sales_contract_list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="las la-file-alt"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Sales Contract</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endcan
                                            <div class="col-sm-25  ml-4 mr-0">
                                              <a href="{{ url('/shipment-cost-analysis-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-file-invoice"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Shipment Cost Analysis</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>

                                            <div class="col-sm-25  ml-4 mr-0">
                                              <a href="{{ url('/cutting-reconciliation-report?category=summary') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                    <i class="las la-file-invoice"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Cutting Reconciliation</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                        </div>
                        @endif

                        @if($user->canany(['Budget and Forcasting','Import Monitoring Report', 'Commercial Management Report']))
                        <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Commercial Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->can('Budget and Forcasting'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('commercial/reports/builder?report_type=budgeting_and_forcasting') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-info d-block mauto">
                                                    <i class="las la-hand-holding-usd"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Budget & Forecasting Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Commercial Management Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('commercial/management-reports/builder') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-file-invoice-dollar"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Commercial Management Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Import Monitoring Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('commercial/reports/builder?report_type=import_monitoring') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="las la-file-alt"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Import Monitoring Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Vessel Sail Date Approve') || $user->can('Vessel Sail Pending Status See'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('commercial/export/vessel-sail-date-approval-list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="fa fa-warning"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Vessel Sail Date Approval Pending</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            @if($user->can('Import Payment Due Date Approve'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('commercial/import/bank-acceptance-entry?terms=dadLocked') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="fa fa-eye"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Import Payment Due Date Monitoring</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                        </div>
                        @endif

                        @if($user->canany(['Budget and Forcasting','Import Monitoring Report', 'Commercial Management Report','Cost Of Material Report','Monthly Performance Report','Profit And Loss Details Report']))
                          <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Finance Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            
                                            @if(auth()->user()->canany(['Monthly Performance Report']))
                                            <div class="col-sm-25  ml-4 mr-0">
                                              <a href="{{ url('/accounting/monthly-performance-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto custom-menu-item-mobile">
                                                    <i class="lar la-chart-bar"></i>
                                                  </div>
                                                    <div class="feature-icon-small">
                                                        <h5>Monthly Performance Report</h5>
                                                    </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            @if(auth()->user()->canany(['Profit And Loss Details Report']))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('accounting/profit-loss-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-info d-block mauto">
                                                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Profit & Loss Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('accounting/cash-point-employee-ledger') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="fa fa-usd" aria-hidden="true"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Cash Point Ledger Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>

                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('accounting/supplier-aging-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="fa fa-book"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Supplier Aging Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('accounting/cost-of-material-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="fa fa-book"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Cost Of Material</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('accounting/cost-of-material-report-new') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="fa fa-book"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Cost Of Material (New)</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('accounting/cash-flow-working-report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="fa fa-book"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Cash Flow Working Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @if (auth()->user()->canany(['Vessel Sail Approval List']))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('commercial/export/vessel-sail-finance-approval-list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="fa fa-check-circle"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Vessel Sail Approve</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                          </div>
                        @endif

                        @if($user->canany(['Store Management Report', 'Order Allocation Dashboard','Fabric Dashboard','GSL Challan','Thread Stock Data','Stock Report']))
                          <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Store Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->can('Order Allocation Dashboard'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('store_inventory/order-allocation-dashboard') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="lab la-first-order"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Order Allocation Dashboard</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Fabric Dashboard'))
                                            <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/fabric-usage-dashboard') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto">
                                                      <i class="las la-file-invoice"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Fabric Dashboard</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                            @if($user->can('GSL Challan'))
                                            <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/store_inventory/gsl-challan') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-success d-block mauto">
                                                      <i class="las la-file-alt"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>GSL Challan</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                              @if($user->can('Thread Stock Data'))
                                              <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/store_inventory/thread-stock') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-primary d-block mauto">
                                                      <i class="las la-file-alt"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Thread Stock</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                              @if($user->canany(['Stock Report']))
                                              <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/store_inventory/gate-in-to-inventory') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto">
                                                      <i class="las la-book"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Stock Report</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                          </div>
                        @endif

                        @if($user->canany(['Cut Plan', 'Laysheet', 'Cutting Reconciliation Report']))
                          <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Cutting Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->can('Cut Plan'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production/cut-plan') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="lab la-cuttlefish"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Cut Plan</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Laysheet'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production/laysheet') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-info d-block mauto">
                                                    <i class="las la-file"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Laysheet</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Bundle Cut'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                                <a href="{{ url('production/bundle-cut') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                      <div class="feature-i-small iq-bg-warning d-block mauto">
                                                        <i class="las la-file"></i>
                                                      </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Bundle Cut</h5>
                                                      </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                                <a href="{{ url('production/bundle-statement') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                      <div class="feature-i-small iq-bg-primary d-block mauto">
                                                        <i class="las la-file"></i>
                                                      </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Statement</h5>
                                                      </div>
                                                    </div>
                                                </a>
                                            </div>
                                            @endif

                                            @if($user->can('Cutting Reconciliation Report'))
                                            <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/cutting-reconciliation-report') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                      <i class="las la-file-invoice"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Cutting Reconciliation Report</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                            </div>
                                            @endif
                                            @if($user->can('Fabric Saved Report'))
                                            <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/fabric-saved-excess-report?type=1') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                      <i class="las la-file-invoice"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Fabric Saved/Excess Report (Cutting Close)</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                            </div>
                                            @endif
                                            @if($user->can('Fabric Saved Report'))
                                            <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/fabric-saved-excess-report?type=2') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                      <i class="las la-file-invoice"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Fabric Saved/Excess Report (Shipment)</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                            </div>
                                            @endif
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                          </div>
                        @endif

                        <!--  -->
                        @if($user->canany(['Production Management Report', 'Daily Production Report', 'Po Size Breakdown Reconciliation Report', 'PO Short Cutting Monitoring', 'Import & Export Weight Report', 'Export Challan & Invoice Tracking Report', 'Production Management Report', 'Cutting Production Report', 'Sewing WIP Report', 'Daily Production List', 'Wash Production Report', 'Production Challan List', 'Finishing Production Report', 'Production Scan Sewing', 'Production Challan Gate']))
                          <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Production Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->can('Production Management Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production/management-reports/builder') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-file-invoice"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Production Management Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Production Management Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production/plan-vs-shipment') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="las la-file-invoice"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Plan Vs Shipment</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Daily Production Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production-tracking/hourly-production-status-real-time') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-calendar-day"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Real Time Production</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                              @if($user->can('Po Size Breakdown Reconciliation Report'))
                                              <div class="col-sm-25  ml-4">
                                                <a href="{{ url('/po-size-breakdown-reconciliation-report') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                      <i class="las la-file-invoice"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>PO Size Breakdown Reconciliation</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                              @if($user->can('PO Short Cutting Monitoring'))
                                              <div class="col-sm-25  ml-4">
                                                <a href="{{ url('/po-short-cutting-monitoring-report') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-danger d-block mauto custom-menu-item-mobile">
                                                      <i class="las la-minus-circle"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>PO Short Cutting Monitoring</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                              @if($user->can('Import & Export Weight Report'))
                                              <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/import-export-weight-report') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                      <i class="las la-weight-hanging"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Import & Export Weight Report</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif

                                              @if($user->can('Export Challan & Invoice Tracking Report'))
                                              <div class="col-sm-25  ml-4 mr-0">
                                                <a href="{{ url('/export-challan-invoice-tracking-report') }}">
                                                  <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                    <div class="feature-i-small iq-bg-info d-block mauto custom-menu-item-mobile">
                                                      <i class="fa fa-file-o"></i>
                                                    </div>
                                                      <div class="feature-icon-small">
                                                          <h5>Export Challan & Invoice Tracking</h5>
                                                      </div>
                                                  </div>
                                                </a>
                                              </div>
                                              @endif
                                            @if($user->can('Production Management Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                            @php
                                                $unit = auth()->user()->employee->as_unit_id??1;
                                            @endphp
                                              <a href="{{ url('production') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-chart-bar"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Production Dashboard</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production/reports/builder') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-layer-group"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Group Production</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                            @php
                                                $unit = auth()->user()->employee->as_unit_id??1;
                                            @endphp
                                              <a href="{{ url('production-tracking/hourly-production-status?unit_id='.$unit) }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-industry"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Production KPI Dashboard</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Cutting Production Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production-tracking/cutting_production_report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-cut"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Cutting Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('production-tracking/daily-production-status') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="lab la-product-hunt"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Daily Production</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Sewing WIP Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production-tracking/sewing_wip_report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-info d-block mauto">
                                                    <i class="las la-infinity"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Sewing WIP Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Daily Production List'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production-tracking/daily-production-list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-warning d-block mauto">
                                                    <i class="las la-file-alt"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Daily Production List</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Wash Production Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production-tracking/wash_send_receive_status') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-secondary d-block mauto">
                                                    <i class="las la-dumpster"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Wash Send & Receive</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            @if($user->can('Production Challan List'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/newchallan/list') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-truck"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Challan List</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/newchallan/list?att=size-segregate') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-plus-circle"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Size Segregate</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Finishing Production Report'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production-tracking/daily_finishing_report') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="las la-clipboard-list"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Finishing Report</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif

                                            @if($user->can('Production Scan Sewing'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-input?opr_id=2') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-barcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Sewing In</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-process?opr_id=2&status=Out&scan_category=machine') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-qrcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Sewing Production</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Production Challan Gate'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/challan/gate-in-out') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-danger d-block mauto">
                                                    <i class="las la-tractor"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Gate IN/OUT</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                          </div>

                        @elseif($user->canany(['Production Scan Sewing', 'Production Scan Wash', 'Production Scan Finishing', 'Production Scan Finishing']))
                        <div class="col-lg-12">
                           <div class="iq-card iq-accordion-block m-2">
                              <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                 <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Production Shortcut Link </h4>
                                 </div>
                              </div>
                              <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                  <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->can('Production Scan Sewing'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-process?opr_id=2&status=In') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-barcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Sewing In</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-process?opr_id=2&status=Out&scan_category=machine') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-qrcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Sewing Production</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Production Scan Wash'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-process?opr_id=9&status=Out&scan_category=machine') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-qrcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Wash Receive</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Production Scan Finishing'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-process?opr_id=3&status=In&scan_category=machine') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-primary d-block mauto">
                                                    <i class="las la-qrcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Finishing In</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                            @if($user->can('Production Scan Finishing'))
                                            <div class="col-sm-25 ml-4 mr-0">
                                              <a href="{{ url('/production/production-scan-process?opr_id=3&status=Out&scan_category=machine') }}">
                                                <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                  <div class="feature-i-small iq-bg-success d-block mauto">
                                                    <i class="las la-qrcode"></i>
                                                  </div>
                                                  <div class="feature-icon-small">
                                                      <h5>Finishing Production</h5>
                                                  </div>
                                                </div>
                                              </a>
                                            </div>
                                            @endif
                                        </div>
                                      </div>
                                  </section>
                                </div>
                              </div>
                           </div>
                          </div>
                        @endif

                        @if($user->canany(['IOU Monitoring']))
                        <div class="col-lg-12">
                         <div class="iq-card iq-accordion-block m-2">
                            <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                               <div class="iq-header-title">
                                  <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Purchase</h4>
                               </div>
                            </div>
                            <div class="accordion-details iq-card-body p-0">
                              <div class="hr-section">
                                <section id="features">
                                  <div class="container-fluid p-0 text-center">
                                      <div class="row">
                                            @if ($user->can('IOU Monitoring'))
                                              <div class="col-md-4 pr-0">
                                                  <a href="{{ url('pms/iou-monitoring') }}">
                                                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                          <div class="feature-i-small iq-bg-danger d-block mauto">
                                                              <i class="las la-desktop"></i>
                                                          </div>
                                                          <div class="feature-icon-small">
                                                              <h5>IOU Monitoring</h5>
                                                          </div>
                                                      </div>
                                                  </a>
                                              </div>
                                            @endif
                                      </div>
                                    </div>
                                </section>
                              </div>
                            </div>
                         </div>
                        </div>
                        @endif
                        @if($user->canany(['Skill Matrix List','NPT Process','Skill Matrix Search Report']))
                        <div class="col-lg-12">
                            <div class="iq-card iq-accordion-block m-2">
                                <div class="iq-card-header d-flex justify-content-between p-0 bg-white m-0">
                                <div class="iq-header-title">
                                    <h4 class="card-title text-primary border-left-heading"><a class="btn btn-xs"><i class="toggle-icon-accordion fa fa-plus"></i> </a> Industrial Engineering Shortcut Link</h4>
                                </div>
                                </div>
                                <div class="accordion-details iq-card-body p-0">
                                <div class="hr-section">
                                    <section id="features">
                                    <div class="container-fluid p-0 text-center">
                                        <div class="row">
                                            @if($user->canany(['Skill Matrix List']))
                                           <div class="col-md-2 pr-0">
                                                <a href="{{ url('/industrial_engineering/skill-matrices-new') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                        <div class="feature-i-small iq-bg-success d-block mauto">
                                                            <i class="fa fa-check-square"></i>
                                                        </div>
                                                        <div class="feature-icon-small">
                                                            <h5>Skill Matrices</h5>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            @endif
                                            @if($user->canany(['NPT Process']))
                                            <div class="col-md-3 pr-0">
                                                <a href="{{ url('/industrial_engineering/npt-process/create') }}">
                                                    <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                        <div class="feature-i-small iq-bg-warning d-block mauto">
                                                            <i class="fa fa-tasks"></i>
                                                        </div>
                                                        <div class="feature-icon-small">
                                                            <h5>NPT Process</h5>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            @endif
                                            @if($user->canany(['Skill Matrix Search Report']))
                                                <div class="col-md-3 pr-0">
                                                    <a href="{{ url('/ie/management-reports/builder?type=1') }}">
                                                        <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                            <div class="feature-i-small iq-bg-primary d-block mauto">
                                                                <i class="las la-industry"></i>
                                                            </div>
                                                            <div class="feature-icon-small">
                                                                <h5>Skill Matrices Reports</h5>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="col-md-2 pr-0">
                                                    <a href="{{ url('/ie/management-reports/builder?type=2') }}">
                                                        <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                                            <div class="feature-i-small iq-bg-success d-block mauto">
                                                                <i class="fa fa-line-chart"></i>
                                                            </div>
                                                            <div class="feature-icon-small">
                                                                <h5>Efficiency Reports</h5>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>

                                            @endif
                                        </div>
                                        </div>
                                    </section>
                                </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
               </div>
            </div>
         </div>

      </div>
   </div>
@push('js')
    <script>
        $(document).ready(function(){
            var rightHeight = $('.right-align-div').height();
            var leftFirst = $('.left-top-div').height();
            var leftMiddle = $('.left-middle-div').height();
            var leftEnd = $('.left-end-div').height();
            var leftHeight = parseInt(leftFirst)+parseInt(leftMiddle)+parseInt(leftEnd);
            if(rightHeight > leftHeight){
                var remaining = rightHeight - leftHeight;
                var addEnd = (leftEnd+remaining)-10;
                $('.left-end-div').css({
                    height: addEnd+"px",
                    overflow: "auto"
                })
            }

            // Additional functions for making mobile responsive
            if (window.innerWidth <= 768)
            {
                console.log(window.innerWidth)
                console.log('Mobile');

                const menu_items = document.querySelectorAll(".custom-menu-item-mobile")
                menu_items.forEach(item => {

                  item.classList.add('d-block');
                  item.classList.add('mauto');
                  item.classList.add('text-center');

                  const parentWithMyClass = item.closest(".col-md-4");
                  if (parentWithMyClass){
                    parentWithMyClass.classList.replace("col-md-4", "col-sm-25")
                    parentWithMyClass.classList.add("m-1")
                    parentWithMyClass.classList.add("text-center")
                  }

                  const parentWithMyClass_card = item.closest(".iq-card");
                  if (parentWithMyClass_card){
                    parentWithMyClass_card.classList.replace("m-0", "m-4");
                  }

                });

                const colElements = document.querySelectorAll('.col-sm-25');

                colElements.forEach(item => {

                  item.classList.remove('ml-4');
                  item.classList.remove('mr-0');
                  item.classList.add("m-1");
                  item.classList.add("text-center");

                  const rowElement = item.closest(".row");
                  const parentWidth = rowElement.offsetWidth;
                  const ItemDimension = (parentWidth-30)/2;

                  item.style.minWidth = `${ItemDimension}px`;
                  item.style.maxWidth = `${ItemDimension}px`;

                  item.querySelector('div').style.height = `100%`;

                  // item.querySelector('div').style.minHeight = `${item.offsetHeight}px`;
                  // item.querySelector('div').style.maxHeight = `${item.offsetHeight}px`;

                  item.style.flex = '0 0 50%';
                  rowElement.style.justifyContent = 'space-evenly';
                })

                // // Adjust the height of the row to match the maximum box height
                // colElements.forEach(item => {
                //   item.querySelector('div').style.minHeight = `${maxBoxHeight}px`;
                //   item.querySelector('div').style.maxHeight = `${maxBoxHeight}px`;
                // })

                // Keep user details in the center
                const profile_details = document.querySelectorAll(".user-details-block")
                profile_details.forEach(item => {
                  item.classList.remove('user-details-block');
                })

                const profile_details_card = document.querySelectorAll(".iq-user-profile-block")
                profile_details_card.forEach(item => {
                  item.classList.remove('iq-user-profile-block');
                })
            }

        });
    </script>
@endpush
@endsection
