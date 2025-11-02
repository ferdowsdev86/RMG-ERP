@extends('hr.layout')
@section('title', 'Process')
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
    .feature-effect-box { box-shadow: 0px 7px 22px 0px rgba(0, 0, 0, 0.06); background: #fff; padding: 10px 15px; margin-bottom: 30px; position: relative; top: 0; -webkit-transition: all 0.3s ease-in-out; -o-transition: all 0.3s ease-in-out; -ms-transition: all 0.3s ease-in-out; -webkit-transition: all 0.3s ease-in-out; }
    .feature-effect-box:hover { top: -10px }
    .feature-effect-box .feature-i { margin-right: 10px; width: 60px; padding: 18px 18px; padding-bottom: 12px;border-radius: 50%;  display: inline-block;}
    .feature-effect-box .feature-i i{ font-size: 25px;}
    .feature-effect-box .feature-icon { display: inline-block; }
    .title-box { margin-bottom: 30px;}
  </style>
@endpush
  @php 
    $user = auth()->user(); 
  @endphp
  <div class="row">
      
      <div class="col-12">
        <div id="breadcrumbs" class="breadcrumbs ace-save-state">
            <ul class="breadcrumb">
                <li>
                    <a href="#"><i class="ace-icon fa fa-home home-icon"></i>Human Resource</a>
                </li>
                <li class="active">Operation</li>
            </ul>
        </div>
        <div class="hr-section">
          <section id="features">
            <div class="container-fluid p-0">
                <div class="row justify-content-center">
                  @if(auth()->user()->can('HR Process Activity'))
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/support-process/shift-issue') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-danger">
                            <i class="las la-tasks"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Check Shift Issue</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  <!-- <div class="col-md-3">
                    <a class="approval" href="">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-warning">
                            <i class="las la-tasks"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>OT Hour Issue</h5>
                          </div>
                      </div>
                    </a>
                  </div> -->
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('hr/operation/salary-re-initialization') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-primary">
                            <i class="las la-file-invoice-dollar"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Salary Re-init</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/support-process/lefty-process') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-info">
                            <i class="las la-user-minus"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Lefty Re-process</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/bill-generator') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-success">
                            <i class="las la-utensils"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Bill Generate</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  <!-- <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/support-process/tiffin-dinner') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-success">
                            <i class="las la-utensils"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Tiffin / Dinner /</h5>
                          </div>
                      </div>
                    </a>
                  </div> -->
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/support-process/holiday-roster') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-success">
                            <i class="las la-stream"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Roster Holiday</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  <!-- <div class="col-md-3">
                    <a class="approval" href="#" disable>
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-dark">
                            <i class="las la-exchange-alt"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Bank/Cash Transfer</h5>
                          </div>
                      </div>
                    </a>
                  </div> -->
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/support-process/rocket-account') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-primary">
                            <i class="las la-cloud-upload-alt"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Rocket Account</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  @endif
                  @if(auth()->user()->can('Attendance Report'))
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/support-process/attendance-excel') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-danger">
                            <i class="las la-fingerprint"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Attendance Excel</h5>
                          </div>
                      </div>
                    </a>
                  </div>
                  @endif
                  @if(auth()->user()->can('Attendance Modification Process'))
                  <div class="col-md-3">
                    <a class="approval" href="{{ url('/hr/operation/attendance-re-generate') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                          <div class="feature-i iq-bg-info">
                            <i class="las la-fingerprint"></i>
                          </div>
                          <div class="feature-icon">
                              <h5>Attendance Process</h5>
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
@push('js')

@endpush
@endsection