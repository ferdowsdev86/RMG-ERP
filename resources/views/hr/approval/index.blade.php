@extends('hr.layout')
@section('title', 'Approval')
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
    $flag = 0;
  @endphp
  <div class="row">
      
      <div class="col-12">
        <div id="breadcrumbs" class="breadcrumbs ace-save-state">
            <ul class="breadcrumb">
                <li>
                    <a href="/"><i class="ace-icon fa fa-home home-icon"></i>Human Resource</a>
                </li>
                
                <li class="active">Approval</li>
            </ul>
        </div>
        <div class="iq-card1 iq-card-block iq-card-stretch iq-card-height">
            <div class="iq-card1-body pb-0">
               <div class="row"> 
                    {{-- <div class="col-sm-12">
                        <div class="iq-card">
                            <div class="iq-card-body bg-primary rounded pt-2 pb-2 pr-2">
                               <div class="d-flex align-items-center justify-content-between">
                                  <p class="mb-0">Approval Process</p>
                                  <div class="rounded iq-card-icon bg-white">
                                     <img src="{{ asset('assets/images/page-img/37.png') }}" class="img-fluid" alt="icon">
                                  </div>
                               </div>
                            </div>
                        </div>
                    </div> --}} 
                      
                    <div class="col-lg-12">
                     <div class="iq-card1">
                        
                        <div class="iq-card-body p-0">
                          <div class="hr-section">
                            <section id="features">
                              <div class="container-fluid p-0">
                                  <div class="row">
                                      @if(isset($typeWiseCount[5]) && $typeWiseCount[5] > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3">
                                        <a class="approval" href="{{ url('hr/approval/process/5') }}" data-count="{{ $typeWiseCount[5]??0 }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="1s">
                                              <div class="feature-i iq-bg-danger">
                                                <i class="las la-user-times"></i>
                                              </div>
                                              <div class="feature-icon">
                                                  <h5>Left</h5>
                                                  <span class="text-xs text-gray-600">Pending: {{ $typeWiseCount[5]??0 }}</span>
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif
                                      @if(isset($typeWiseCount[2]) && $typeWiseCount[2] > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3 ">
                                        <a class="approval" href="{{ url('hr/approval/process/2') }}" data-count="{{ $typeWiseCount[2]??0 }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                            <div class="feature-i iq-bg-primary">
                                              <i class="las la-user-minus"></i>
                                            </div>
                                              <div class="feature-icon">
                                                  <h5>Resign</h5>
                                                  <span class="text-xs text-gray-600">Pending: {{ $typeWiseCount[2]??0 }}</span>
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif
                                      @if($maternityCount > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3 ">
                                        <a class="approval" href="{{ url('hr/approval/process/6') }}" data-count="{{ $maternityCount??0 }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                                            <div class="feature-i iq-bg-warning">
                                              <i class="las la-female"></i>
                                            </div>
                                              <div class="feature-icon">
                                                  <h5>Maternity</h5>
                                                  <span class="text-xs text-gray-600">Pending: {{ $maternityCount??0 }}</span>
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif

                                      @if($leaveCount > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3 ">
                                        <a class="approval" href="{{ url('hr/approval/process/leave') }}" data-count="{{ $leaveCount }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                              <div class="feature-i iq-bg-warning">
                                                <i class="las la-user-injured"></i>
                                              </div>
                                              <div class="feature-icon">
                                                  <h5>Leave</h5>
                                                  <span class="text-xs text-gray-600">Pending: {{ $leaveCount }}</span>
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif
                                      @if($recruitCount > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3 ">
                                        <a class="approval" href="{{ url('hr/approval/process/recruitment') }}" data-count="{{ $recruitCount }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                              <div class="feature-i iq-bg-success">
                                                <i class="las la-user-plus"></i>
                                              </div>
                                              <div class="feature-icon">
                                                  <h5>Recruitment</h5>
                                                  <span class="text-xs text-gray-600">Pending: {{ $recruitCount }}</span>
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif
                                      @if($assessmentCount > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3 ">
                                        <a class="approval" href="{{ url('hr/approval/process/assessment') }}" data-count="{{ $assessmentCount }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                              <div class="feature-i iq-bg-info">
                                                <i class="las la-user-shield"></i>
                                              </div>
                                              <div class="feature-icon">
                                                  <h5>Assessment</h5>
                                                  <span class="text-xs text-gray-600">Pending: {{ $assessmentCount }}</span>
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif
                                      @if($earnleaveCount > 0)
                                      @php $flag = 1; @endphp
                                      <div class="col-md-3 ">
                                        <a class="approval" href="{{ url('hr/approval/process/earn-leave') }}" data-count="{{ $earnleaveCount }}">
                                          <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.6s">
                                              <div class="feature-i iq-bg-success">
                                                <i class="las la-comments-dollar"></i>
                                              </div>
                                              <div class="feature-icon">
                                                  <h5>Earn Leave</h5>
                                                  {{-- <span class="text-xs text-gray-600">Pending: {{ $earnleaveCount }}</span> --}}
                                              </div>
                                          </div>
                                        </a>
                                      </div>
                                      @endif
                                  </div>
                                  @if($flag == 0)
                                  <div class="row">
                                    <div class="col-sm-12">
                                      <div class="iq-card">
                                          <div class="iq-card-body pt-2 pb-2 pr-2">
                                            <div class="row justify-content-center">
                                              <div class="col-sm-8 text-center">
                                                <div class="iq-comingsoon-info">
                                                  <a class="btn filter" style="font-size: 50px; color: rgb(2, 117, 129);"><i class="fa fa-exclamation-circle"></i></a> 
                                                  <h2 class="mb-4">No Approval Process Found!</h2>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                      </div>
                                    </div>
                                  </div>  
                                  @endif  
                                </div>
                            </section>
                          </div>
                        </div>
                     </div>
                    </div>
               </div>
            </div>
         </div>
      </div>
   </div>
@push('js')
  <script>
    $(document).on('click', '.approval', function(event) {
      event.preventDefault();
      var count = $(this).data('count');
      window.location.href = $(this).attr('href');
      if(count > 0){
        //
      }else{
        $.notify('No Pending Data Found!');
      }
    });
  </script>
@endpush
@endsection