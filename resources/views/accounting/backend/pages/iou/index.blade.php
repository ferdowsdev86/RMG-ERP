@extends('accounting.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
    .dt-buttons .btn-secondary {
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }

    .dt-buttons button {
        margin-right: 5px !important;
    }

    /* .dt-buttons .buttons-csv {
        background: green !important;
        border: 1px solid green !important;
    }
    .dt-buttons .buttons-excel {
        background: #089bab !important;
        border: 1px solid #089bab !important;
    }
    .dt-buttons .buttons-pdf {
        background: darkred !important;
        border: 1px solid darkred !important;
    }
    .dt-buttons .buttons-print {
        background: #555 !important;
        border: 1px solid #555 !important;
    } */
    .heading-show {
        display: none;
    }
    .badge{font-size: 10px !important;}
    .dtable tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }

    .dtable thead th {
        vertical-align: middle !important;
        border-top: 2px solid #0cb0c2 !important;
        border-bottom: 2px solid #0cb0c2 !important;
    }

    /* .dropdown-button-menu,
    .dropdown-item {
        background: white !important;
        font-size: 12px !important;
        z-index: 99;
    } */

    .dt-button-collection .dropdown-menu,
    .dt-button-collection .dropdown-menu .buttons-columnVisibility {
        background: orange !important;
    }

    .dt-button-collection .dropdown-menu .buttons-columnVisibility:hover {
        background: white !important;
        color: orange !important;
    }

    .modal.left .modal-dialog,
    .modal.right .modal-dialog {
        width: 350px !important;
    }

    .filter-btn {
        background: #089bab !important;
        color: white;
    }

    .custom-tbl tr td:nth-child(2),
    .custom-tbl tr td:nth-child(3),
    .custom-tbl tr td:nth-child(7) {
        white-space: nowrap !important;
    }
    .custom-tbl tr td,
    .custom-tbl tr td a,
    .custom-tbl tr td b,
    .custom-tbl tr td table tr td
    {
        font-size: 10px !important;
    }
    .custom-tbl tr td:nth-child(4),
    .custom-tbl tr td:nth-child(5),
    .custom-tbl tr td:nth-child(6),
    .custom-tbl tr td:nth-child(7),
    .custom-tbl tr td:nth-child(9),
    .custom-tbl tr td:nth-child(10) {
        vertical-align: top;
    }

    .close span
    {
        font-size: x-large !important;
    }
    @media (max-width: 767px) {
    .hide-mobile
    {
        display: none;
    }
    .modal.left .modal-dialog, .modal.right .modal-dialog
    {
        width: 90% !important;
    }

    .select2-container{
        max-width: 85%;
        width: 85%;
    }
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
                <a href="javascript:" class="btn btn-sm btn-primary cash-adjustment" style="position: absolute; top: 15px; width: 100px; left: 0; right: 0; margin: auto; display: none; z-index: 999">Cash Adjust</a>
                <div class="panel-body table-responsive panel-mobile">
                    <table id="dataTable" class="table table-bordered table-sm dtable custom-tbl results-data-table" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Unit</th>
                                <th class="bg-primary text-white">
                                    <!-- <input type="checkbox" class="all-iou-select"> -->
                                </th>
                                <th class="bg-primary text-white">IOU No</th>
                                <th class="bg-primary text-white">Request/Paid/Payable</th>
                                <th class="bg-primary text-white">Adjustment/Due</th>
                                <th class="bg-primary text-white">Submitted By</th>
                                <th class="bg-primary text-white">Approved By</th>
                                <th class="bg-primary text-white">Approve <br>Status</th>
                                <th class="bg-primary text-white">Finance <br>Approved By</th>
                                <th class="bg-primary text-white">Paid By</th>
                                <th class="bg-primary text-white">Payment<br>Status</th>
                                <th class="bg-primary text-white">Adjustment<br> Status</th>
                                <th class="bg-primary text-white">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div id="result-data-cards-mobile" class="m-3">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- START :: Modal -->
<div class="modal fade bd-example-modal-lg" id="view_modal" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title  text-white" style="font-weight: bold;"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" id="printId">
                <div class="panel panel-info">

                    <table class="table table-borderless table-sm heading-show" id="company" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="text-align: center;">
                                    <h4 style="font-weight: bold;margin:0;" id="iou_unit"></h4>
                                </td>
                            </tr>
                            <tr>
                                <td style="text-align: center;text-transform:uppercase;"><b>Date: </b> <span
                                        id="iou_date" style="font-weight:bold;"></span></td>
                            </tr>
                            <tr>
                                <td style="text-align: center;padding:5px;"><span
                                        style="border: 2px solid black;padding: 5px;border-radius: 5px;font-weight: bold;font-size:12px;">IOU
                                        RECEIPT</span></td>
                            </tr>
                            <tr style="border-bottom: 1px dashed black;">
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-borderless table-sm" id="heading" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="text-transform:uppercase;"><b>IOU No.: </b> <span id="viou_code"></span></td>
                                <td style="text-align: right;text-transform:uppercase;"><b>IOU Date: </b> <span
                                        id="viou_date"></span></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-transform:uppercase;"><b>Generated By: </b> <span
                                        id="receiver"></span></td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-bordered table-sm table-head" id="ijo_list" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center" style="text-transform:uppercase;">Reference NO</th>
                                <th class="text-center" style="text-transform:uppercase;">Date</th>
                                {{-- <th class="text-center">Qty</th> --}}
                                <th class="text-center" style="text-transform:uppercase;">Amount (BDT)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <td style="text-align:right;text-transform:uppercase;" colspan="2"><b>Total</b></td>
                                {{-- <td  style="text-align:center;" id="vtotal_qty"><b></b></td> --}}
                                <td style="text-align:right;" id="vtotal_amount"><b></b></td>
                            </tr>
                        </tfoot>
                    </table>

                    <p><b style="text-transform:uppercase;">Remarks:</b><span id="vremarks"></span></p><br><br>


                    <table class="table table-borderless table-sm" id="approver_info" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="text-align: center;text-transform:uppercase;">
                                    <p id="hod_approver" style="margin: 0;"></p>
                                    <p style="border:1px dashed black;width:120px;margin: 0 auto;"></p>
                                    <p style="margin: 0;font-weight:bold;">Approved By</p>
                                </td>
                                <td style="text-align: center;text-transform:uppercase;">

                                    <p id="approver" style="margin: 0;"></p>
                                    <p style="border:1px dashed black;width:120px;margin: 0 auto;"></p>
                                    <p style="margin: 0;font-weight:bold;">Authorized By</p>
                                </td>
                                <td style="text-align: center;text-transform:uppercase;">
                                    <p id="paid_by" style="margin: 0;"></p>
                                    <p style="border:1px dashed black;width:120px;margin: 0 auto;"></p>
                                    <p style="margin: 0;font-weight:bold;">Paid By</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger rounded hidden-print mr-3" data-dismiss="modal"><i
                            class="fa fa-times-circle"></i>{{ __('Close') }}</button>
                    <button type="button" class="btn btn-primary rounded hidden-print" onclick="printFunction()"
                        tabindex="0"><i class="fa fa-print"></i> Print</button>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="POdetailsModel">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Internal Job Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body" id="body">

            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" role="dialog"
    aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-md navbar-modal" role="document">
        <div class="modal-content">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                    data-original-title="Back">
                    <i class="las la-chevron-right"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> Filter Form</h5>
            </div>
            <form id="form-filter">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="unit_id" class="form-control rounded select2"
                                        data-placeholder="Choose Unit" id="unit_id">
                                        <option value="">Select Please</option>
                                        @if (!collect($units)->isEmpty())
                                        @foreach ($units as $unit)
                                        <option value="{{$unit['hr_unit_id']}}">
                                            {{$unit['hr_unit_name'].' ('.$unit['hr_unit_short_name'].')'}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="department_id" class="form-control rounded select2"
                                        onchange="getEmployeeList(this.value)" data-placeholder="Choose Department"
                                        id="department_id">
                                        <option value="">Select Please</option>
                                        @if (!collect($departments)->isEmpty())
                                        @foreach ($departments as $department)
                                        <option value="{{$department['hr_department_id']}}">
                                            {{$department['hr_department_name']}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <label for="department_id">Department</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="user_id[]" class="form-control rounded select2" multiple
                                        data-placeholder="Choose Employee" id="user_id">
                                        <option value="">Select Please</option>
                                    </select>
                                </div>
                                <label for="user_id">Employee</label>
                            </div>
                            <label><input type="checkbox" name="cash_refund" id="cash_refund"> Cash Refund</label>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="iou_no" id="iou_no" class="form-control">
                                <label for="buyer">IOU No</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="iou_from_date" id="iou_from_date"
                                            class="form-control">
                                        <label for="buyer">From Sent Date</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="iou_to_date" id="iou_to_date" class="form-control">
                                        <label for="buyer">To Sent Date</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="paidby[]" class="form-control rounded select2" multiple
                                        data-placeholder="Choose Please" id="paidby">
                                        <option value="">Select Please</option>
                                        @if (!$users->isEmpty())
                                        @foreach ($users as $user)
                                        <option value="{{$user->id}}">{{$user->name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <label for="paidby">Paid By</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="paid_from_date" id="paid_from_date"
                                            class="form-control">
                                        <label for="buyer">From Paid Date</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="paid_to_date" id="paid_to_date"
                                            class="form-control">
                                        <label for="buyer">To Paid Date</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <div class="form-group">
                        <button id="btn-reset" class="btn btn-danger btn-sm" type="button">
                            <i class="fa fa-undo"></i> Reset</button>
                        <button class="btn btn-primary btn-sm" id="btn-filter" type="button"><i
                                class="fa fa-filter"></i> Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END :: Modal -->

<div class="modal fade" id="IOUCashAdjModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">        
        <form action="{{ url('accounting/iou-cash-adjustment') }}" method="post" id="iou_cash_adjustment_form">@csrf
            <div class="modal-header">
                <h5 class="modal-title">IOU Cash Adjustment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <div class="form-error"></div>
                <button type="submit" class="btn btn-primary submit-btn">Submit</button>
            </div>
        </form>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script>
    var table;
    $(document).ready(function () {
        $('body').addClass('sidebar-main');
        table = $('#dataTable').DataTable({
        "drawCallback": function( settings ) {
            // functions for mobile view
            if (window.innerWidth <= 768){
                console.log('ready-mobile');

                const cardContainer = customMobileTable(document.body.innerHTML);
                document.querySelector('.results-data-table').style.display = 'none';
                $("#result-data-cards-mobile").empty().html(cardContainer.innerHTML);
                
                const panelMob = document.querySelectorAll('.panel-mobile');
                panelMob.forEach(item => {
                    item.classList.remove('table-responsive');
                    // item.classList.add('p-0 m-0');
                })

                const filterRows = document.querySelectorAll('.custom-mobile');
                filterRows.forEach(item => {
                    item.classList.remove('col-sm-12','col-md-6');
                    item.classList.add('col');
                    item.classList.add('mb-2');
                });
                
                const btn_filterItems = document.querySelectorAll('.custom-mobile-filter button');

                btn_filterItems.forEach(item => {
                    item.classList.remove('btn-sm');
                    item.classList.add('btn-lg');
                });

                const item_filterItems = document.querySelectorAll('.custom-mobile-filter-item');

                item_filterItems.forEach(item =>{
                    // item.classList.remove('col-sm-12','col-md-6');
                    // item.classList.add('col');
                    item.classList.add('text-left');
                    item.style.maxWidth = '85% !important';
                    item.style.width = '85% !important';
                })

                const filterButtons = document.querySelectorAll('.dt-buttons button');
                filterButtons.forEach(item => {
                    if (!item.textContent.includes('Filter'))
                    {
                        item.style.display = 'none';
                    }
                    else
                    {
                        // const parentElement = item.closest('.float-right');
                        // if (parentElement) {
                        //     parentElement.classList.remove('float-right');
                        //     parentElement.classList.add('float-left');
                        // }
                        // const cardDiv = item.closest('.row')
                        // cardDiv.appendChild(cardContainer);

                        item.classList.remove('btn-sm');
                        item.classList.add('btn-lg');
                        
                    }
                });
            }
        },
            "processing": true, //Feature control the processing indicator
            "serverSide": true, //Feature control DataTable server side processing mode
            "order": [], //Initial no order
            "responsive": false, //Make table responsive in mobile device
            "bInfo": true, //TO show the total number of data
            "bFilter": false, //For datatable default search box show/hide
            "lengthMenu": [
                [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
                [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
            ],
            "pageLength": 15, //number of data show per page
            "language": {
                processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
                emptyTable: '<strong class="text-danger">No Data Found</strong>',
                infoEmpty: '',
                zeroRecords: '<strong class="text-danger">No Data Found</strong>'
            },
            "ajax": {
                "url": "{{url('accounting/iou-data')}}",
                "type": "POST",
                "data": function (data) {
                    data.iou_no = $("#form-filter #iou_no").val();
                    data.iou_from_date = $("#form-filter #iou_from_date").val();
                    data.iou_to_date = $("#form-filter #iou_to_date").val();
                    data.paid_from_date = $("#form-filter #paid_from_date").val();
                    data.paid_to_date = $("#form-filter #paid_to_date").val();
                    data.paidby = $("#form-filter #paidby").val();
                    data.user_id = $("#form-filter #user_id").val();
                    data.unit_id = $("#form-filter #unit_id").val();
                    data.department_id = $("#form-filter #department_id").val();
                    data.cash_refund = $("#form-filter #cash_refund").is(":checked") ? 'on' : 'off';
                    data._token = "{{csrf_token()}}";
                }
            },
            "columnDefs": [
                {
                    "targets": [12],
                    "orderable": false,
                    "className": "text-center"
                },
                {
                    "targets": [0, 1, 2, 5,6, 7, 8, 9,10,11],
                    "className": "text-center"
                },
                {
                    "targets": [3,4],
                    "className": "text-right"
                }
            ],
            "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

            "buttons": [{
                    'className': 'btn btn-success btn-sm filter-btn text-white',
                    'text': '<i class="fa fa-filter"></i> Filter',
                    action: function (e, dt, node, config) {
                        $('#right_modal_navbar').modal('show');
                    }
                },
                {
                    'extend': 'colvis',
                    'className': 'btn btn-secondary btn-sm text-white',
                    'text': 'Column'
                },
                {
                    "extend": 'print',
                    'text': 'Print',
                    'className': 'btn btn-secondary btn-sm text-white',
                    "title": "{{ $title }}",
                    "orientation": "landscape", //portrait
                    "pageSize": "A4", //A3,A5,A6,legal,letter
                    "exportOptions": {
                        columns: ':visible:not(:eq(12))'
                    },
                    customize: function (win) {
                        $(win.document.body).addClass('bg-white');
                        $(win.document.body).find('table thead').css({
                            'background': '#034d97'
                        });
                        $(win.document.body).find('table tfoot tr').css({
                            'background-color': '#034d97'
                        });
                        $(win.document.body).find('h1').css('text-align', 'center');
                        $(win.document.body).find('h1').css('font-size', '15px');
                        $(win.document.body).find('table').css('font-size', 'inherit');
                    },
                },
                {
                    "extend": 'csv',
                    'text': 'CSV',
                    'className': 'btn btn-secondary btn-sm text-white',
                    "title": "{{ $title }}",
                    "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                    "exportOptions": {
                        columns: ':visible:not(:eq(12))'
                    }
                },
                {
                    "extend": 'excel',
                    'text': 'Excel',
                    'className': 'btn btn-secondary btn-sm text-white',
                    "title": "{{ $title }}",
                    "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                    "exportOptions": {
                        columns: ':visible:not(:eq(12))'
                    },
                },
                {
                    "extend": 'pdf',
                    'text': 'PDF',
                    'className': 'btn btn-secondary btn-sm text-white',
                    "title": "{{ $title }}",
                    "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                    "orientation": "landscape", //portrait
                    "pageSize": "A4", //A3,A5,A6,legal,letter
                    "exportOptions": {
                        columns: ':visible:not(:eq(12))'
                    },
                    customize: function (doc) {
                        doc.defaultStyle.fontSize =
                        7; //<-- set fontsize to 16 instead of 10
                        doc.styles.tableHeader.fontSize = 7;
                        doc.pageMargins = [5, 5, 5, 5];
                    }
                },
            ],
        });

        $('#btn-filter').click(function () {
            table.ajax.reload();
        });

        $('#btn-reset').click(function () {
            $('#form-filter')[0].reset();
            $('#unit_id').val('').trigger("change");
            $('#department_id').val('').trigger("change");
            $('#user_id').val('').trigger("change");
            $('#paidby').val('').trigger("change");
            table.ajax.reload();
        });


        $(document).on('click', '.reject_item', function () {
            const id = $(this).data('id');
            let name = $(this).data('code');
            let row = table.row($(this).parent('tr'));
            let url = "{{ url('accounting/iou-reject') }}/" + id;
            swal({
                title: 'Are you sure to reject ' + name + '?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                buttons: {
                    cancel: true,
                    confirm: {
                        text: "Yes",
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                }
            }).then((value) => {
                if (value) {
                    $.ajax({
                        url: url,
                        type: "GET",
                    }).done(function (response) {
                        if (response.status == "success") {
                            table.ajax.reload(null, false);
                            swal({
                                icon: 'success',
                                text: 'Rejected successfully',
                            });
                        }
                        if (response.status == "error") {
                            swal({
                                icon: 'error',
                                text: response.message
                            });
                        }
                    }).fail(function () {
                        swal({
                            icon: 'error',
                            text: 'Somthing went wrong with ajax!'
                        });
                    });
                }
            });
        });

        $(document).on('click', '.cancel_item', function () {
            const id = $(this).data('id');
            let name = $(this).data('code');
            let row = table.row($(this).parent('tr'));
            let url = "{{ url('accounting/iou-cancel') }}/" + id;
            swal({
                title: 'Are you sure to cash refund ' + name + '?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                buttons: {
                    cancel: true,
                    confirm: {
                        text: "Yes",
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                }
            }).then((value) => {
                if (value) {
                    $.ajax({
                        url: url,
                        type: "GET",
                    }).done(function (response) {
                        if (response.status == "success") {
                            table.ajax.reload(null, false);
                            swal({
                                icon: 'success',
                                text: 'Rejected successfully',
                            });
                        }
                        if (response.status == "error") {
                            swal({
                                icon: 'error',
                                text: response.message
                            });
                        }
                    }).fail(function () {
                        swal({
                            icon: 'error',
                            text: 'Somthing went wrong with ajax!'
                        });
                    });
                }
            });
        });

        $(document).on('click', '.view_item', function () {
            const id = $(this).data('id');
            $('#view_modal #ijo_list tbody').empty();
            $.ajax({
                url: "{{url('accounting/iou')}}/" + id,
                type: "GET",
                success: function (data) {
                    if (data.status == 'error') {
                        $.notify(data.message, data.status);
                    } else {
                        $('#heading #viou_code').text(data.iou.iou_code);
                        $('#heading #viou_date').text(data.iou.iou_date);
                        
                        $('#company #iou_date').text(data.print_date);
                        $('#company #iou_unit').text(data.iou.unit ? data.iou.unit
                            .hr_unit_name : '');
                        $('#approver_info #approver').text(data.iou.approver ? data.iou
                            .approver.name : '');
                        $('#approver_info #hod_approver').text(data.iou.iou_approver ?
                            data.iou.iou_approver.name : '');
                        $('#approver_info #paid_by').text(data.iou.paid_by ? data.iou
                            .paid_by.name : '');
                        $('#view_modal #vremarks').text(data.iou.remarks);
                        let total_qty = 0;
                        let total_amount = 0;
                        if (data.iou.iou_category == 0 && data.iou.po.length > 0) {
                            $('#heading #receiver').text(data.iou.employee.name);
                            let trhtml = '';
                            let month_text = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            data.iou.po.forEach((po, row) => {
                                row++;
                                let date = new Date(po.po_date);
                                let po_date = date.getDate() + '-' + month_text[
                                        date.getMonth()] + '-' + date
                                    .getFullYear();

                                trhtml += `<tr>
                                <td style="text-align:center;vertical-align: middle;padding:2px 5px !important;"><a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="btn btn-link" data-src="{{url('pms/purchase/order-list/${po.id}/show')}}">${po.reference_no}</a></td>
                                <td style="text-align:center;vertical-align: middle;padding:2px 5px !important;">${po_date}</td>

                                <td style="text-align:right;vertical-align: middle;padding:2px 5px !important;">${new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(po.pivot.amount)}</td>
                                </tr>`;
                                // total_qty += po.pivot.qty > 0 ? parseFloat(po.pivot.qty) : 0 ;
                                total_amount += po.pivot.amount > 0 ?
                                    parseFloat(po.pivot.amount) : 0;

                            });
                            $('#view_modal #ijo_list tbody').append(trhtml);
                            // $('#ijo_list #vtotal_qty b').text(total_qty);
                            $('#ijo_list #vtotal_amount b').text(new Intl.NumberFormat(
                                'en-IN', {
                                    minimumFractionDigits: 2
                                }).format(total_amount));
                        }
                        if (data.iou.iou_category == 1) {
                            $('#heading #receiver').text(data.iou.receiver.name);
                            let trhtml = '';
                            total_amount = data.iou.total_amount;
                            trhtml += `<tr>
                                <td class="text-center">${data.iou.associate_id} - ${data.iou.name} - Dept#${data.iou.department}</td>
                                <td class="text-center">${data.iou.iou_date}</td>
                                <td class="text-right">${data.iou.total_amount}</td>
                            </tr>`;
                            $('#view_modal #ijo_list tbody').append(trhtml);
                            // $('#ijo_list #vtotal_qty b').text(total_qty);
                            $('#ijo_list #vtotal_amount b').text(new Intl.NumberFormat(
                                'en-IN', {
                                    minimumFractionDigits: 2
                                }).format(total_amount));
                        }
                        $('#view_modal').modal({
                            keyboard: false,
                            backdrop: 'static',
                        });
                        $('#view_modal .modal-title').text(data.iou.iou_code +
                            ' Details');
                    }
                },
                error: function (xhr, ajaxOption, thrownError) {
                    console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr
                        .responseText);
                }
            });
        });

    });

    function ChangeApprovalStatus(value, id, code) {
        let row = table.row($(`#iou_approval_status_${id}`).parent('tr'));
        let url = "{{ url('accounting/iou-approval-status') }}/" + id + "?status=" + value;
        swal({
            title: 'Are you sure to change ' + code + ' status?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            buttons: {
                cancel: true,
                confirm: {
                    text: "Yes",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            }
        }).then((value) => {
            if (value) {
                $.ajax({
                    url: url,
                    type: "GET",
                }).done(function (response) {
                    if (response.status == "success") {
                        table.ajax.reload(null, false);
                        swal({
                            icon: 'success',
                            text: response.message,
                        });
                    }
                    if (response.status == "error") {
                        swal({
                            icon: 'error',
                            text: response.message
                        });
                    }
                }).fail(function () {
                    swal({
                        icon: 'error',
                        text: 'Somthing went wrong with ajax!'
                    });
                });
            }
        });
    }

    function purchaseOrderDetails(element) {
        $.ajax({
                url: element.attr('data-src'),
                type: 'get',
                dataType: 'json',
                data: '',
            })
            .done(function (response) {
                if (response.result == 'success') {
                    $('#POdetailsModel').find('#body').html(response.body);
                    $('#POdetailsModel').find('.modal-title').html(`Purchase Order Details`);
                    $('#POdetailsModel').modal('show');
                }
            })
            .fail(function (response) {
                notify('Something went wrong!', 'error');
            });
    }
    getEmployeeList();

    function getEmployeeList(id = '') {
        $.ajax({
            url: "{{url('accounting/department-wise-employee-list')}}?department_id=" + id,
            type: "GET",
            success: function (data) {
                let html = "<option value=''>Select Please</option>";
                data.forEach((value) => {
                    html += `<option value='${value.id}'>${value.name}</option>`;
                })
                $('#user_id').empty().html(html).trigger('change');
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }

    function printFunction() {
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url +
                "/assets/css/print/finance/iou-report.css"
            ],
        });

        print.render(document.getElementById("printId"));
    }

    $(document).on("click", ".remove-iou-from-list", function(){
        var iou_id = $(this).parent('td').find('.iou_adjust_id').val();
        $(".iou-adjust-"+iou_id).prop("checked", false);
        $(this).parents("tr").remove();
        adjustableIOUAmountCalc();
    });

    $(document).on("click", ".cash-adjustment", function(){
        var cont = "<tr class='text-center'><th>Sl</th><th>IOU Number</th><th>Amount</th><th></th></tr>";        
        $(".single-iou-select:checked").each(function(i){            
            cont += "<tr><td class='text-center'>"+(i+1)+"</td><td class='iou-code'>"+ $(this).data('code') +"</td><td class='text-right'>"+ $(this).data('price') +"</td><td class='text-center'><i class='fa fa-times-circle fa-2x text-red remove-iou-from-list'></i><input type='hidden' value='"+$(this).data('id')+"' class='iou_adjust_id' name='iou_adjust_id[]'><input type='hidden' value='"+$(this).data('price')+"' name='iou_adjust_amount[]' class='iou_adjust_price'></td></tr>";
        });

        cont += "<tr><th class='text-right' colspan='2'>Total</th><th class='iou_total_adjustable text-right'>0</th><th></th></tr>";
        cont = "<table class='table table-bordered'>"+cont+"</table>";
        
        $("#IOUCashAdjModal").modal("show");
        $("#IOUCashAdjModal .modal-body").html(cont);
        
        setTimeout(function(){
            adjustableIOUAmountCalc();
        }, 500);        
    });

    function adjustableIOUAmountCalc(){
        var adjust_amount = 0;
        $(".iou_adjust_price").each(function(){
            adjust_amount += parseFloat($(this).val());
        });
        $(".iou_total_adjustable").html(adjust_amount);
    }

    $(document).on("click", ".single-iou-select", function(){
        var tsLng = $(".single-iou-select").length;
        var ckLng = $(".single-iou-select:checked").length;
        if(ckLng > 0){
            $(".cash-adjustment").show();
        } else {
            $(".cash-adjustment").hide();
        }

        if(tsLng == ckLng){
            $(".all-iou-select").prop("checked", true);
        } else {
            $(".all-iou-select").prop("checked", false);
        }
    });

    $(document).on("click", ".all-iou-select", function(){
        if($(this).is(":checked")){
            $(".single-iou-select").prop("checked", true);
        } else {
            $(".single-iou-select").prop("checked", false);
        }

        adjustableIOUAmountCalc();
    });

    $("#iou_cash_adjustment_form").on("submit", function(e){
        e.preventDefault();
        var ts = $(this);
        var myform = document.getElementById(ts.attr("id"));
        var formData = new FormData(myform);
        var btn_txt = ts.find(".submit-btn").text();
        $.ajax({
            url: ts.attr("action"),
            method: "post",
            data: formData,
            cache: false,
            processData: false,
            contentType: false,
            beforeSend: function(){
                ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-spin fa-spinner'></i>");
            },
            success: function (rsp) {
                console.log(rsp);
                if(rsp.status == 'success'){
                    $(".form-error").html("<div class='alert alert-success align-items-center'><i class='fa fa-check'></i> "+ rsp.message +"</div>");
                    ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-check'></i>");
                    table.ajax.reload();

                    $("#IOUCashAdjModal").modal("hide");
                    $("#IOUCashAdjModal form").trigger("reset");
                    $(".cash-adjustment").hide();
                    setTimeout(function(){
                        $(".form-error").html('');
                        ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
                    }, 1000);
                } else {
                    $(".form-error").html("<div class='alert alert-danger align-items-center'><i class='fa fa-warning'></i> "+ rsp.message +"</div>");
                    ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
                }
            },
            error: function(err, sts, txt){
                console.log(err);
                var exception = err.responseJSON.exception;
                var page_not_found = err.status;
                var msg = page_not_found == 404 ? 'Not found' : err.responseJSON.message +"<br>File: "+err.responseJSON.file+"<br>Line no: "+err.responseJSON.line;
                var errCont = "";
                var rspTxt = $.parseJSON(err.responseText);
                rspTxt = rspTxt.errors;
                if(rspTxt){
                    $.each(rspTxt, function (key, val) {
                        var key = Object.keys(val)[0];
                        errCont += val[key]+"<br>";
                    });
                }
                msg = errCont ? errCont : msg;
                $(".form-error").html("<div class='alert alert-danger align-items-center'><i class='fa fa-warning'></i> "+ msg +"</div>");
                ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
            }
        });
    });

// Function to make card like elements from the table
function customMobileTable(response) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(response, 'text/html');
    const tables = doc.querySelectorAll('.results-data-table');
    const tableContainer = doc.createElement('div');
    tableContainer.className = 'table-container';

    const emptyTable = doc.querySelector('.dataTables_empty');
    if (emptyTable) {
        const layoutContainer = doc.createElement('div');
        layoutContainer.className = 'row-container iq-card iq-card-body text-center m-2';
        layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.2)';
        layoutContainer.appendChild(emptyTable);
        tableContainer.appendChild(layoutContainer);
        return tableContainer;
    }
    
    tables.forEach(table => {
        // table.classList.add('table-responsive');
        // const rows = table.querySelectorAll(':scope > tr');
        const rows = table.querySelectorAll(':scope > tbody > tr, :scope > tr');
        const headers = table.querySelectorAll(':scope > thead > tr');

        rows.forEach(row => {
            if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                const cells = row.querySelectorAll(':scope > td');
                
                const layoutContainer = doc.createElement('div');
                layoutContainer.className = 'row-container iq-card iq-card-body';
                layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.2)';

                // Row 0: Date
                const rowDate = doc.createElement('div');
                rowDate.className = 'row';
                const iouNo = createCellDiv('IOU No', cells[3]?.innerHTML.trim(), 'left');
                const unit = createCellDiv('Unit', cells[1]?.innerHTML.trim(), 'right');
                rowDate.appendChild(iouNo);
                rowDate.appendChild(unit);

                // Row 1
                const row1 = doc.createElement('div');
                row1.className = 'row';
                const genBy = createCellDiv('Submitted By', cells[6]?.innerHTML.trim().replace(/<br\s*\/?>/gi, ' '), 'left');
                row1.appendChild(genBy);

                // Row 2
                const row2 = doc.createElement('div');
                row2.className = 'row';
                const col1row2 = createCellDiv(null, cells[4]?.innerHTML.trim(), 'left');
                const col2row2 = createCellDiv(null, cells[5]?.innerHTML.trim(), 'right');
                row2.appendChild(col1row2);
                row2.appendChild(col2row2);

                // Row 3
                const row3 = doc.createElement('div');
                row3.className = 'row';
                const col1row3 = createCellDiv('Approved Status', cells[8]?.innerHTML.trim(), 'left');
                row3.appendChild(col1row3);

                // Row 4
                const row4 = doc.createElement('div');
                row4.className = 'row';
                const col1row4 = createCellDiv('Finance Approved By', cells[9]?.innerHTML.trim().replace(/<br\s*\/?>/gi, ' '), 'left');
                row4.appendChild(col1row4);

                // Row 5
                const row5 = doc.createElement('div');
                row5.className = 'row';
                const col1row5 = createCellDiv('Paid By', cells[10]?.innerHTML.trim().replace(/<br\s*\/?>/gi, ' '), 'left');
                row5.appendChild(col1row5);

                // Row 6
                const row6 = doc.createElement('div');
                row6.className = 'row';
                const col1row6 = createCellDiv('Payment Status', cells[11]?.innerHTML.trim(), 'left');
                row6.appendChild(col1row6);

                // Row 7
                const row7 = doc.createElement('div');
                row7.className = 'row';
                const col1row7 = createCellDiv('Adjustment Status', cells[12]?.innerHTML.trim(), 'left');
                row7.appendChild(col1row7);

                layoutContainer.appendChild(rowDate);
                layoutContainer.appendChild(row1);
                layoutContainer.appendChild(row2);
                layoutContainer.appendChild(row3);
                layoutContainer.appendChild(row4);
                layoutContainer.appendChild(row5);
                layoutContainer.appendChild(row6);
                layoutContainer.appendChild(row7);

                tableContainer.appendChild(layoutContainer);
            }
        });
    });

    return tableContainer;

    function createCellDiv(label, value, align) {
        const div = doc.createElement('div');
        div.className = `col text-${align}`;
        if(label != null){
            div.innerHTML = `<strong>${label}:</strong> ${value || ''}`;
        }
        else{
            div.innerHTML = value || '';
        }
        return div;
    }

    function createFullWidthDiv(content) {
        const div = doc.createElement('div');
        div.className = 'col-12';
        div.innerHTML = content || '';
        return div;
    }
}

</script>
@endsection
