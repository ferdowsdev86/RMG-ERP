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
        <div class="breadcrumbs ace-save-state no-print" id="breadcrumbs">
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
        
        <div class="card radius-10 no-print">
            <div class="card-body">
                <form action="{{ url('accounting/cash-point-employee-ledger') }}" method="get" accept-charset="utf-8" id="report-form">
                    <input type="hidden" name="report_type" id="report_type" value="report">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="coa_id[]" class="form-control rounded select2" id="cash_point_ledger" data-placeholder="Select Unit" multiple>
                                <option value="">Select Please</option>
                                <option value="all">All</option>
                                @foreach($all_units as $all_unit)
                                    <option value="{{ $all_unit->hr_unit_id }}">{{ $all_unit->hr_unit_short_name }}</option>
                                @endforeach
                            </select>
                            {{-- <select name="coa_id[]" class="form-control rounded select2" id="cash_point_ledger" data-placeholder="Select Cash Point" multiple>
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
                            </select> --}}
                            <label for="cash_point_ledger" class="custom-input-label"><strong>Unit Name</strong></label>
                        </div>

                        @if(auth()->user()->canany(['Cash Point Ledger', 'Cash Point Employee Ledger']) || auth()->user()->hasRole('Central Cashier'))
                        <div class="col-md-3">
                            <select name="employee_id" class="form-control" id="employee_id">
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
                        <div class="col-md-12">
                            <button class="btn btn-sm btn-success report-button py-2" type="submit">
                                <i class="la la-search"></i>&nbsp;Search
                            </button>
                            <a class="btn btn-sm btn-danger py-2" href="{{ url('accounting/cash-point-employee-ledger') }}"><i class="la la-times"></i>&nbsp;Clear</a>
                            <a class="btn btn-sm btn-success py-2" href="#" onclick="print();">
                                <i class="fa fa-print"></i>&nbsp;Print
                            </a>
                            <a class="btn btn-sm btn-success py-2 pdf_link" target="_blank" href="#"><i class="fa fa-file-pdf-o"></i>&nbsp;PDF</a>
                            <button class="btn btn-sm btn-primary py-2" type="button" id="html2excel"><i class="lar la-file-excel"></i>&nbsp;Excel</button>
                            @if(auth()->user()->canany(['Cash Point Ledger', 'Cash Point Employee Ledger']) || auth()->user()->hasRole('Central Cashier'))
                            <a href="#" class="btn btn-sm btn-info py-2 summary_link" target="_blank"><i class="fa fa-file-pdf-o"></i>&nbsp;Employee Summary Report</a>
                            @endif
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
.bg-aliceblue{
    background: aliceblue;
}
@media print{
    .iq-sidebar, .no-print, footer{
        display: none !important;
    }
    a{text-decoration: none !important; color: #000 !important;}
}
</style>
<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');

    var form = $('#report-form');
    var button = $('.report-button');

    var from = "{{ request()->has('from') }}";
    if(from == 1){
        loadReport(form, button);
    }

    form.on('submit', function(e){
        form.attr('formtarget', '_parent');
        e.preventDefault();

        loadReport(form, button)
    });
});

$(document).on("click", ".summary_link", function(){
    var fromDate = $("#from").val() ?? "{{ date('Y-m-d') }}";
    var toDate = $("#to").val() ?? "{{ date('Y-m-d') }}";
    var openUrl = "{{ url('accounting/cash-point-employee-ledger?report_type=emp_summary') }}&fdt="+fromDate+"&tdt="+toDate;
    window.open(openUrl, '_blank').focus();
});

//$("#ledger_report_pdf").attr("href", "<?=$pdf_link;?>");
function getShortDetails(element) {
    $.dialog({
        title: (element.attr('data-entry-type'))+" Voucher #"+(element.attr('data-code')),
        content: "url:{{ url('accounting/entries') }}/"+(element.attr('data-id'))+"?short-details",
        animation: 'scale',
        columnClass: 'col-md-12',
        closeAnimation: 'scale',
        backgroundDismiss: true
    });
}

$(document).on('click','#printBtn',function(){
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
    });

    print.render(document.getElementById("printArea"));
});

function viewPDFReport(url = '') {
    var form = $('#report-form');
    if(form.attr('action')){
        $('#report_type').val('pdf');

        var link = form.attr('action')+'?';
        $.each(form.serializeArray(), function(index, val) {
            link += val['name']+'='+val['value']+'&';
        });

        window.open(link, '_blank');
    }else{
        window.open(url+"?pdf", '_blank');
    }
}

function loadReport(form, button){
    $('#report_type').val('report');
    button.prop('disabled', true).html('<i class="las la-spinner"></i>&nbsp;Please Wait...');
    $('.report-view').html('<h3 class="text-center"><strong>Please Wait...</strong></h3>').show();
    $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: form.serializeArray(),
    })
    .done(function(response) {
        console.log(response);
        button.prop('disabled', false).html('<i class="la la-search"></i>&nbsp;Search');
        $('.report-view').html(response);
        $('.pdf_link').attr('href', $("#pdfLink").text());
        $('.summary_ink').attr('href', $("#summary_ink").text());
    })
    .fail(function(response) {
        console.log(response);
        button.prop('disabled', false).html('<i class="la la-search"></i>&nbsp;Search');
        $('.report-view').html(response).hide();
    });
}

getDates();
function getDates() {
    $('#from').val($('#fiscal_year_id').find(':selected').attr('data-start')).attr('min', $('#fiscal_year_id').find(':selected').attr('data-start')).attr('max', $('#fiscal_year_id').find(':selected').attr('data-end'));
    $('#to').val($('#fiscal_year_id').find(':selected').attr('data-end')).attr('min', $('#fiscal_year_id').find(':selected').attr('data-start')).attr('max', $('#fiscal_year_id').find(':selected').attr('data-end'));
}

function html_table_to_excel(type){
    var data = document.getElementById('dataTable');
    var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});
    XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });
    XLSX.writeFile(file, 'file.' + type);
}

const export_button = document.getElementById('html2excel');

export_button.addEventListener('click', () =>  {
    html_table_to_excel('xlsx');
});
</script>
@endpush
