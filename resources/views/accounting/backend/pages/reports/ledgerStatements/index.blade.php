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
                <form action="{{ url('accounting/ledger-statement') }}" method="get" accept-charset="utf-8" id="report-form">
                    <input type="hidden" name="report_type" id="report_type" value="report">
                    <div class="row">
                        <div class="col-md-5 col-sm-6">
                            <select name="hr_unit_id[]" id="hr_unit_id" style="width: 100%" class="form-control" multiple>
                                <option value="">Select Please</option>
                                <option value="all">Select All</option>
                                @if(!$units->isEmpty())
                                @foreach($units as $unit)
                                    <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_short_name }}</option>
                                @endforeach
                                @endif
                            </select>
                            <label for="type" class="custom-input-label"><strong>{{ __('Unit') }}:</strong></label>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group" id="cost_centers">
                                <select name="cost_centre" id="cost_center_id" class="form-control"></select>
                                <label class="custom-input-label"><strong>Cost Center</strong></label>
                            </div>
                        </div>
                        <div class="col-md-2 sub-cost-center-toggle d-none">
                            <div class="form-group" id="sub_cost_centers">
                                <select name="sub_cost_center_id" id="sub_cost_center_id" class="form-control"></select>
                                <label for="sub_cost_center_id" class="custom-input-label"><strong>Sub Cost Center</strong></label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group" id="chart_of_account_custom_search">
                                <select name="chart_of_account_id" id="chart_of_account_id" class="form-control picker-false selectpicker get-coa-id"  data-live-search="true">
                                    {!! chartOfAccountsOptions([], $chart_of_account_id, 0, getAllGroupAndLedgers()) !!}
                                    {{-- json_encode(getAllGroupAndLedgers2()) --}}
                                </select>
                                <label for="chart_of_account_id" class="custom-input-label"><strong>Ledger Account</strong></label>
                            </div>
                        </div>
                    </div>
                    <div class="row d-none">
                        <div class="col-md-4 col-sm-6">
                            <label class="font-weight-bold"><input type="checkbox" name="cash_point_ledger"> Cash Point Ledger</label>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <div class="form-group" id="get_ledger_suppliers">
                                <input type="hidden" name="supplier_name" id="supplier_name">
                                <select class='form-control' name="supplier_id" id='supplier_id'></select>
                                <label class="custom-input-label"><strong>Supplier</strong></label>
                            </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <div class="form-group">
                                <select name="currency_id" id="currency_id" class="form-control">
                                    @if(isset($currencyTypes[0]))
                                    @foreach($currencyTypes as $key => $currencyType)
                                    <optgroup label="{{ $currencyType->name }}">
                                        @if($currencyType->currencies->count() > 0)
                                        @foreach($currencyType->currencies as $key => $currency)
                                            <option value="{{ $currency->id }}" {{ $accountDefaultSettings['currency_id'] == $currency->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $currency->name }} ({{ $currency->code }}&nbsp;|&nbsp;{{ $currency->symbol }})</option>
                                        @endforeach
                                        @endif
                                    </optgroup>
                                    @endforeach
                                    @endif
                                </select>
                                <label for="currency_id" class="custom-input-label"><strong>Currency</strong></label>
                            </div>
                        </div>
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
                        <div class="col-md-5">
                            @can('ledger-statement-excel')
                                @include('accounting.backend.pages.reports.buttons', [
                                    'url' => url('accounting/ledger-statement?cost_centre='.request()->get('cost_centre').'&chart_of_account_id='.request()->get('chart_of_account_id').'&from='.request()->get('from').'&to='.request()->get('to').'&hr_unit_id='.request()->get('hr_unit_id')),
                                ])
                            @endcan
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <label class="font-weight-bold text-primary">
                                <input type="radio" name="ledger_hit" value=""> Show All
                            </label>    
                            <label class="font-weight-bold">
                                <input type="radio" name="ledger_hit" value="yes"> Show <span class="text-success">Hits</span> on Supplier Ledger
                            </label>    
                            <label class="font-weight-bold"><input type="radio" name="ledger_hit" value="no"> 
                                Show <span class="text-danger">No Hits</span> on Supplier Ledger
                            </label>
                        </div>
                    </div> -->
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
.w-50-px{
    width: 500px;
}
@media print{
    .iq-sidebar, #breadcrumbs, #report-form, footer{
        display: none;
    }
    .w-50-px{
        width: 150px !important;
    }
}
</style>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});

$(document).on("change", "#cost_center_id", function(){
    var txt = $("option:selected", this).text();
    if(txt == 'COMMON'){
        $(".sub-cost-center-toggle").removeClass("d-none");
    } else {
        $(".sub-cost-center-toggle").addClass("d-none");
        $("#sub_cost_center_id").val('').change();
    }
});

$(document).on("change", "#hr_unit_id", function(){
    var val = $(this).val();
    $.ajax({
        url: "{{ url('accounting/get-cost-centers') }}",
        type: "post",
        data: {
            unit_ids: val
        },
        beforeSend: function(){

        },
        success: function(rsp){
            //console.log(rsp);
            var cost_centers_html = '<option value="">Select</option>';
            $(rsp).each(function(){
                cost_centers_html += '<option value="'+this+'">'+ this +'</option>';
            });

            $("#cost_center_id, #sub_cost_center_id").html(cost_centers_html);
            $("#cost_center_id").append('<option value="COMMON">COMMON</option>');
        },
        error: function(err){
            console.log(err);
        }
    });
});

$(document).on('click','#printBtn',function(){
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
    });

    print.render(document.getElementById("printArea"));
});

$(document).on("change", "#supplier_id", function(){
    var stxt = $("#supplier_id :selected").text();
    $("#supplier_name").val(stxt);
});
$(document).on("change", "#chart_of_account_id", function(){
    var selected_coa = $("#chart_of_account_id option:selected").val();
    console.log(selected_coa);
    $.ajax({
        url: "{{ url('accounting/get-ledger-suppliers') }}/"+selected_coa,
        method: "GET",
        beforeSend: function(){

        },
        success: function(rsp){
            console.log(rsp);
            var get_suppliers = "<option value=''>Select</option>";
            $(rsp).each(function(){
                console.log(this.id+', '+this.name);
                get_suppliers += "<option value='"+this.id+"'>"+ this.name + "</option>";
            });
            
            $("#supplier_id").html(get_suppliers);
        },
        error: function(err){
            console.log(err);
        }
    });
});
</script>
@endpush
