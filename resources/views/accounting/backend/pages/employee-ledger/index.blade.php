@extends('accounting.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
    .dtable .btn-secondary{
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }
    .dtable tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    .dtable td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }

    .dtable tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    .dtable thead th {
        vertical-align: middle !important;
        border-bottom: 2px solid #0cb0c2 !important;
    }
    .dropdown-button-menu,.dropdown-item{
        background: white !important;
        font-size: 12px !important;
        z-index: 99;
    }
    #reportSection{
        height: calc(100vh - 190px);
        overflow: auto;
    }
    .sticky-head{
        position: sticky;
        top:0;
        z-index: 999;
        background: white;
    }
    .sticky-footer{
        position: sticky;
        bottom:0;
        z-index: 999;
        background: white;
    }
</style>
@endsection

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  url('accounting') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">Accounting</a>
                </li>
                <li class="active">{{__($title)}}</li>

            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" name="from_date" id="from_date" value="{{ date('Y-m-01') }}" class="form-control">
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" name="to_date" id="to_date" value="{{ date('Y-m-t') }}" class="form-control">
                                <label for="to_date">To Date</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group">
                                <select id="unit_id" name="unit_id" class="form-control">
                                    <option value="">Select Please</option>
                                    <option value="">All Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_name }}</option>
                                    @endforeach
                                </select>
                                <label for="unit_id">Units</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group">
                                <select id="employee_id" name="employee_id" class="form-control">
                                    <option value="">Select Please</option>
                                    @if (!$users->isEmpty())
                                        @foreach ($users as $user)
                                            <option value="{{$user->id}}" data-name="{{$user->name}}" data-associate_id="{{$user->associate_id}}">{{$user->name.' | '.$user->associate_id}}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <label for="employee_id">Employee</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group">
                                <select id="iou_category" name="iou_category" class="form-control">
                                    <option value="">All</option>
                                    <option value="0">IOU</option>
                                    <option value="1">LOAN</option>
                                </select>
                                <label for="iou_category">Category</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <button type="button" class="btn btn-primary btn-md search-btn" onclick="generateReport()"><i class="fa fa-search"></i>Search</button>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="printArea">
                        <div class="col-md-12 d-none" id="report_section" style="width:100%;position:relative;">
                            <div style="position: absolute;top:0px;left:20px;">
                                <button type="button" class="btn btn-warning btn-sm rounded hidden-print" onclick="printFunction()"><i class="fa fa-print"></i></button>
                                <button type="button" class="btn btn-success btn-sm rounded hidden-print" onclick="excelFunction()"><i class="fa fa-file-excel-o"></i></button>
                            </div>                            
                            <table class="table table-borderless table-sm" style="width:100%;">
                                <tbody>
                                    <tr><td colspan="8" style="text-align: center;font-weight: bold;text-transform:uppercase;font-size:16px;padding:2px;">Employee Ledger</td>
                                    <tr><td colspan="8" style="text-align: center;font-weight: bold;text-transform:uppercase;font-size:12px;padding:2px;" id="employee_name"></td></tr>
                                    <tr><td colspan="8" style="text-align: center;font-weight: bold;text-transform:uppercase;font-size:10px;padding:2px;" id="report_date"></td></tr>
                                </tbody>
                            </table>
                            <div id="loadContent">
                                <table class="table table-bordered table-sm" border="1" style="width:100%;">
                                    <tbody>
                                        <tr><td colspan="8" style="text-align: right;" id="opening_balance"><b>Opening Balance: 0.00</b></td></tr>
                                    </tbody>
                                </table>
                                <div id="reportSection">
                                    <table class="table table-bordered table-sm" border="1" id="ledger_data" style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th class="sticky-head" style="text-align: center;">SL.</th>
                                                <th class="sticky-head" style="text-align: center;">Date</th>
                                                <th class="sticky-head" style="text-align: center;">Payment Details</th>
                                                <th class="sticky-head" style="text-align: center;">Notes</th>
                                                <th class="sticky-head" style="text-align: center;white-space:nowrap;">Payment Type</th>
                                                <th class="sticky-head" style="text-align: center;">Debit</th>
                                                <th class="sticky-head" style="text-align: center;">Credit</th>
                                                <th class="sticky-head" style="text-align: center;">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="sticky-footer" colspan="5" style="text-align: right;"><b>Total</b></td>
                                                <td class="sticky-footer" style="text-align: right;" id="total_debit"><b></b></td>
                                                <td class="sticky-footer" style="text-align: right;" id="total_credit"><b></b></td>
                                                <td class="sticky-footer" style="text-align: right;" id="total_balance"><b></b></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script>
$('body').addClass('sidebar-main');
function generateReport()
{
    let from_date = document.getElementById('from_date').value;
    let to_date = document.getElementById('to_date').value;
    let employee_id = document.getElementById('employee_id').value;
    let unit_id = document.getElementById('unit_id').value;
    let iou_category = document.getElementById('iou_category').value;
    console.log(employee_id+', '+unit_id);
    let _token = "{{csrf_token()}}"
    let flag = true;


    if(!from_date)
    {
        $.notify('From date is required!','error');
        flag = false;
    }
    if(!to_date)
    {
        $.notify('To date is required!','error');
        flag = false;
    }
    if(employee_id == '' && unit_id == '')
    {
        $.notify('Please select either Unit or Employee','error');
        flag = false;
    }
    if(flag)
    {
        let employee = {
            name: $('#employee_id option:selected').data('name'),
            associate_id: $('#employee_id option:selected').data('associate_id')
        };
        let balance = 0;
        $.ajax({
            url: "{{url('accounting/employee-ledger-data')}}",
            type: "POST",
            data: {
                from_date: from_date,
                to_date: to_date,
                employee_id: employee_id,
                unit_id: unit_id, 
                iou_category: iou_category
                //_token:_token
            },
            //dataType: "JSON",
            beforeSend: function(){
                $('.search-btn i').removeClass('fa-search');
                $('.search-btn i').addClass('fa-spinner fa-spin');
                $('#report_section').addClass('d-none');
            },
            complete: function(){
                $('.search-btn i').removeClass('fa-spinner fa-spin');
                $('.search-btn i').addClass('fa-search');
            },
            success: function (data) {
                console.log(data);
                $('#loadContent').html(data);
                $('#report_section').removeClass('d-none');
                if(employee_id){
                    $('#employee_name').text(`Name: ${employee.name} (${employee.associate_id})`);    
                }

                /*if(unit_id){
                    $('#employee_name').text(unit_id);
                }*/

                var options = {year: 'numeric', month: 'long', day: 'numeric' };
                var from_date1  = new Date(from_date);
                var to_date1  = new Date(to_date);
                
                $('#report_date').text('Date: '+ from_date1.toLocaleDateString("en-US", options) +' - '+ to_date1.toLocaleDateString("en-US", options));

                //$('#opening_balance b').text('Opening Balance: '+parseFloat(data.opening_balance).toLocaleString('en-US'));

                // if (data.status == 'success') {
                    
                //     balance = parseFloat(data.opening_balance);
                //     let total_debit   = 0;
                //     let total_credit  = 0;
                //     let tbody = '';
                //     if(data.ledger_data.length > 0)
                //     {
                //         data.ledger_data.forEach((value,key) => {
                //             balance += value.debit > 0 ? parseFloat(value.debit) : 0;
                //             balance -= value.credit > 0 ? parseFloat(value.credit) : 0;

                //             total_debit += value.debit > 0 ? parseFloat(value.debit) : 0;
                //             total_credit += value.credit > 0 ? parseFloat(value.credit) : 0;
                //             tbody += `<tr>
                //                 <td style="text-align:center;vertical-align: top;">${key + 1}</td>
                //                 <td style="text-align:center;white-space:nowrap;vertical-align: top;">${value.date}</td>
                //                 <td style="text-align:center;white-space:nowrap;vertical-align: top;">${value.unit}</td>
                //                 <td style="text-align:center;white-space:nowrap;vertical-align: top;">${value.employee}</td>
                //                 <td style="text-align:left;vertical-align: top;">${value.payment_details}</td>
                //                 <td style="text-align:left;vertical-align: top;">${value.notes}</td>
                //                 <td style="text-align:center;text-transform:capitalize;vertical-align: top;">${value.payment_type.replace('-',' ')}</td>
                //                 <td style="text-align:right;vertical-align: top;">${parseFloat(value.debit).toLocaleString('en-US')}</td>
                //                 <td style="text-align:right;vertical-align: top;">${parseFloat(value.credit).toLocaleString('en-US')}</td>
                //                 <td style="text-align:right;vertical-align: top;">${parseFloat(balance).toLocaleString('en-US')}</td>
                //             </tr>`;
                //         });
                //     }else{
                //         tbody += '<tr><td style="text-align:center;" colspan="9">No Data Found</td></tr>';
                //     }
                //     $('#employee_name').text(`Name: ${employee.name} (${employee.associate_id})`);
                //     $('#report_date').text('Date: '+data.date);
                //     $('#opening_balance b').text('Opening Balance: '+parseFloat(data.opening_balance).toLocaleString('en-US'));
                //     $('#total_debit b').text(parseFloat(total_debit).toLocaleString('en-US'));
                //     $('#total_credit b').text(parseFloat(total_credit).toLocaleString('en-US'));
                //     $('#total_balance b').text(parseFloat(balance).toLocaleString('en-US'));
                //     $('#ledger_data tbody').empty().html(tbody);
                //     $('#report_section').removeClass('d-none');
                // }else{
                //     $.notify(data.message,data.status);
                // }
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(xhr);
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }
}
function printFunction() {
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/print/commercial/dynamic-report.css"],
    });

    print.render(document.getElementById("printArea"));
}

function excelFunction()
{
    let employeeName =  $('#employee_name').text().trim();
    let modifiedStr = employeeName
    .replace(/name:/i, "")          // Remove "NAME:" (case-insensitive)
    .trim()                         // Trim any leading/trailing spaces again
    .replace(/[()]/g, '')           // Remove parentheses
    .replace(/\s+/g, '-')           // Replace spaces with hyphens
    .toLowerCase();
    var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
    var url = window.URL.createObjectURL(myBlob);
    var a = document.createElement("a");
    document.body.appendChild(a);
    a.href = url;
    a.download = `${modifiedStr}-leadger.xls`;
    a.click();
    setTimeout(function() {window.URL.revokeObjectURL(url);},0);
}
</script>
@endsection

