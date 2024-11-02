@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .select2-container{
        width: 100% !important;
    }

    .select2-container--default .select2-results__option[aria-disabled=true]{
        color: black !important;
        font-weight:  bold !important;
    }
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
            </ul>
        </div>
        
        <div class="card radius-10">
            <div class="card-body">
                <form action="{{ url('accounting/cash-point-employee-ledger') }}" method="get" accept-charset="utf-8" id="report-form">
                    <input type="hidden" name="report_type" id="report_type" value="report">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="coa_id[]" class="form-control rounded select2" id="cash_point_ledger" data-placeholder="Select Cash Point" multiple>
                                <option value="">Select Please</option>
                                <option value="all">All</option>
                                @foreach($units as $cash_ledger)
                                <optgroup label="[{{ $cash_ledger->code }}] {{ $cash_ledger->name }}">
                                    @php $coas = json_decode($cash_ledger->coas); @endphp
                                    @foreach($coas as $coa)
                                    <option value="{{ $coa->id }}">[{{ $coa->code }}] {{ $coa->name }}</option>
                                    @endforeach
                                </optgroup>
                                @endforeach
                            </select>
                            <label for="cash_point_ledger" class="custom-input-label"><strong>Cash Point</strong></label>
                        </div>

                        @if(auth()->user()->canany(['Cash Point Ledger']))
                        <div class="col-md-3">
                            <select name="employee_id" class="form-control rounded select2" id="employee_id" data-placeholder="Select Employee">
                                <option value="">Select</option>
                                @foreach($cashiers as $cashier)
                                <option value="{{ $cashier->id }}">{{ $cashier->name }}</option>
                                @endforeach
                            </select>
                            <label for="employee_id" class="custom-input-label"><strong>Employee</strong></label>
                        </div>
                        @endif

                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" name="from" id="from" value="{{ $from }}" class="form-control">
                                <label for="from" class="custom-input-label"><strong>Start Date</strong></label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" name="to" id="to" value="{{ $to }}" class="form-control">
                                <label for="to" class="custom-input-label"><strong>End Date</strong></label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            @include('accounting.backend.pages.reports.buttons', [
                                'url' => url('accounting/cash-point-employee-ledger?cost_centre='.request()->get('cost_centre').'&coa_id='.request()->get('coa_id').'&from='.request()->get('from').'&to='.request()->get('to').'&hr_unit_id='.request()->get('hr_unit_id')),
                            ])
                        </div>                            
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="panel panel-info mt-2 p-2 report-view"></div>
</div>
@endsection

@push('js')
<style>
.custom-input-label{
    position: absolute;
    top: -10px;
    left: 25px;
    z-index: 9;
    background: #FFF;
    padding: 0 5px;
    color: #777d74;
}
</style>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});

// $(document).on("change", "#cost_center_id", function(){
//     var txt = $("option:selected", this).text();
//     if(txt == 'COMMON'){
//         $(".sub-cost-center-toggle").removeClass("d-none");
//     } else {
//         $(".sub-cost-center-toggle").addClass("d-none");
//         $("#sub_cost_center_id").val('').change();
//     }
// });

// $(document).on("change", "#hr_unit_id", function(){
//     var val = $(this).val();
//     $.ajax({
//         url: "{{ url('accounting/get-cost-centers') }}",
//         type: "post",
//         data: {
//             unit_ids: val
//         },
//         beforeSend: function(){

//         },
//         success: function(rsp){
//             //console.log(rsp);
//             var cost_centers_html = '<option value="">Select</option>';
//             $(rsp).each(function(){
//                 cost_centers_html += '<option value="'+this+'">'+ this +'</option>';
//             });

//             $("#cost_center_id, #sub_cost_center_id").html(cost_centers_html);
//             $("#cost_center_id").append('<option value="COMMON">COMMON</option>');
//         },
//         error: function(err){
//             console.log(err);
//         }
//     });
// });
</script>
@endpush
