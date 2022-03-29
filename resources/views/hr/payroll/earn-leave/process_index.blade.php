@extends('hr.layout')
@section('title', 'Earn Leave Process')
@section('main-content')
@push('css')
    <style>
        
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Human Resource </a>
                </li> 
                <li>
                    <a href="#"> Payroll </a>
                </li>
                <li class="active">Earn Leave Process</li>
            </ul><!-- /.breadcrumb --> 
        </div>
 
        <div class="page-content"> 
            <div class="panel">
                <div class="panel-body text-center p-2">
                    @foreach($getYear as $y)
                        <a href="{{ url('hr/approval/process/earn-leave?year='.$y) }}" class="nav-year @if($y== $year) bg-primary text-white @endif" data-toggle="tooltip" data-placement="top" title="" data-original-title="Earn Leave - {{$y}}" >
                            {{$y}}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="row1">
              @if(count($unitGroup) > 0)
                <div class="row justify-content-sm-center">
                @foreach($unitGroup as $key => $getUnitEl)
                  @foreach($getUnitEl as $el) 

                    <div class="col-md-3 pr-0">
                        <div class="card expanded-card tw-border-none is-incomplete tw-flex tw-pr-4 is-tooling iq-mb-3">
                            <div class="row no-gutters">
                               
                               <div class="col-12">
                                  <div class="card-body">

                                    <h4 class="card-title">
                                        <a class="bonus_single_rule" data-value="{{ json_encode($el) }}" data-ruleid="{{ $el->id }}" data-headline="Earn Leave - {{ $y }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Process History" style="font-size:16px;">
                                        {{ $unit[$el->unit_id]['hr_unit_short_name']??'' }} Earn Leave - {{ $el->year }}
                                        </a>
                                    </h4>
                                    <hr>
                                    <div class="card-content">
                                        @php
                                            $btn = '';
                                        @endphp
                                        @if($el->status == 1)
                                            <p><i>Authorized by </i><br>
                                                <b> &nbsp; &nbsp; -  {{ $getUser[$el->updated_by]->name?? ''}}</b>
                                            </p>
                                            @if(auth()->user()->can('Earn Leave Process'))
                                                @php
                                                    $url = url("hr/payroll/earn-leave-disburse");
                                                    $btn = 'Disburse';
                                                    $aClass = 'btn btn-dark mt-2';
                                                    $icon = '<i class="fa fa-check"></i>';
                                                @endphp
                                            @endif
                                        @elseif($el->status == 2)
                                            @php
                                                $approvalProcess = collect($el->process)->where('status', 2)->sortByDesc('id')->pluck('comment', 'id')??[];
                                                
                                                $statusMsg = $approvalProcess->first();
                                            @endphp
                                            <b> &nbsp; &nbsp; -  Rejected for {{ $statusMsg }} </b>
                                        @else
                                            <p><i>Status </i><br></p>
                                            @if(count($el->process) > 0)
                                                @php
                                                    $approvalProcess = collect($el->process)->where('status', 0)->pluck('permission', 'id')??[];
                                                    $keys = array_keys($approvalProcess->toArray());
                                                    $firstKey = array_shift($keys);
                                                    $proId = $firstKey;
                                                    $statusMsg = $approvalProcess->first();
                                                @endphp
                                                <b> &nbsp; &nbsp; -  Waiting for {{ $statusMsg }} Approval</b>
                                                @if(auth()->user()->can($statusMsg))
                                                    @php
                                                        $url = url("hr/operation/earn-leave-sheet-for-approval/$proId");
                                                        $btn = 'Process';
                                                        $aClass = 'btn btn-primary mt-2';
                                                        $icon = '<i class="fa fa-cogs"></i>';
                                                    @endphp
                                                
                                                @endif
                                            @endif
                                        @endif
                                        
                                        @if($btn != '')
                                        <a href="{{ $url }}" class="{{ $aClass }} pull-right mb-3">{!! $icon !!}  {{ $btn }}</a>
                                        @endif
                                    </div>
                                     
                                  </div>
                               </div>
                            </div>
                        </div>
                    </div>
                  @endforeach
                @endforeach
                </div>
                @else
                <div class="col">
                    <div class="panel w-100">
                      <div class="panel-body">
                          <h4 class="text-center">No Process Found!</h4>
                      </div>
                    </div>
                </div>
                @endif
           </div>
            
        </div> 
    </div> 
</div>
@include('hr.common.right-modal') 
@push('js')
    <script>
        // $(document).ready(function(){ 
        //     $('.after-load span').html('<i class="ace-icon fa fa-spinner fa-spin orange bigger-30"></i>');
        // });

        // var response = [];
        // var unit_data = <?php echo json_encode($elData); ?>;
        // jQuery.each(unit_data, function(index, value) {
        //     $.ajax({
        //         url: '{{ url('hr/payroll/bonus-sheet-by-bonus-rule-summery') }}',
        //         type: 'get',
        //         data: {
        //             id: value.id,
        //             group_unit: value.unit_id
        //         },
        //         success: function(res) {
        //             console.log(res);
        //             response[value.combine_year] = res;
        //             $('#ot_emp-'+value.combine_year+'-'+value.unit_id).html(res.ot);
        //             $('#nonot_emp-'+value.combine_year+'-'+value.unit_id).html(res.nonot);
        //             $('#total_emp-'+value.combine_year+'-'+value.unit_id).html(res.total_emp);
        //             $('#ot_bonus-'+value.combine_year+'-'+value.unit_id).html(res.ot_amount);
        //             $('#nonot_bonus-'+value.combine_year+'-'+value.unit_id).html(res.nonot_amount);
        //             $('#total_bonus-'+value.combine_year+'-'+value.unit_id).html(res.total_bonus);
        //         },
        //         error: function() {
        //             console.log('error occored');
        //         }
        //     })
        // });
        // $(document).on('click', '.bonus_single_rule', function(){
        //     var ruleId = $(this).data('ruleid');
        //     var headline = $(this).data('headline')
        //     var value = $(this).data('value')
        //     $("#modal-title-common").html(headline);
        //     $('#right_modal_common').modal('show');
        //     $("#content-result-common").html(loaderContent);
        //     $.ajax({
        //         url: '{{ url("hr/payroll/bonus-sheet-process-history")}}',
        //         data: {
        //           id: ruleId,
        //           value: value
        //         },
        //         type: "GET",
                
        //         success: function(response){
        //             // console.log(response);
        //             if(response !== 'error'){
        //                 setTimeout(function(){
        //                     $("#content-result-common").html(response);
        //                 }, 1000);
        //             }else{
        //                 console.log(response);
        //             }
        //         }
        //     });

        // });
    </script>
@endpush
@endsection