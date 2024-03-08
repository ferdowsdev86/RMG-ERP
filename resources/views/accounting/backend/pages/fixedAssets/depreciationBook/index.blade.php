@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
     .dt-buttons .save-btn{
        background: none;
        border: 1px solid #089bab;
        color: #089bab;
    }
    .dt-buttons .save-btn:hover{
        background: #089bab;
        color: white;
    }
     .dt-buttons .col-visible{
        background: #fba144;
        border: 1px solid #fba144;
    }
    .dt-buttons button{margin-right: 5px !important;}
    .dt-buttons .buttons-csv {
        background: #fba144;
        border: 1px solid #fba144;
    }
    .dt-buttons .buttons-excel {
        background: #fba144;
        border: 1px solid #fba144;
    }
    .dt-buttons .buttons-pdf {
        background: #fba144;
        border: 1px solid #fba144;
    }
    .dt-buttons .buttons-print {
        background: #fba144;
        border: 1px solid #fba144;
    }

    .dtable tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    #dataTable .custom-control-input:checked~.custom-control-label::before{
        border-color: #ff6a00 !important;
        background-color: #ff6a00 !important;
    }
    .dtable thead th {
        vertical-align: middle !important;
        border-top: 2px solid #0cb0c2 !important;
        border-bottom: 2px solid #0cb0c2 !important;
    }
    .dropdown-button-menu,.dropdown-item{
        background: white !important;
        font-size: 12px !important;
        z-index: 99;
    }
    .dt-button-collection .dropdown-menu ,
    .dt-button-collection .dropdown-menu .buttons-columnVisibility{
        background: orange !important;
    }
    .dt-button-collection .dropdown-menu .buttons-columnVisibility:hover{
        background: white !important;
        color: orange !important;
    }
    .modal.left .modal-dialog, .modal.right .modal-dialog{width: 350px !important;}
    .filter-btn{background: #089bab !important;color: white;}
    /* .custom-tbl tr td:nth-child(2),
    .custom-tbl tr td:nth-child(3),
    .custom-tbl tr td:nth-child(7)
    {white-space: nowrap !important;} */
    /* .dtable tr td:nth-child(12){width: 200px !important;} */
    .select2-container{
        width:  100% !important;
    }
    #global-form .select2-container{margin-top: 5px;}
</style>
@endsection

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs" style="    background: white;
        padding: 10px;
        margin-bottom: 5px;
        border-radius: 10px;">
            <form id="form-filter">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="date" name="from_date" id="from_date" class="form-control" value="{{$from}}" />
                            <label for="from_date">From Date</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="date" name="to_date" id="to_date" class="form-control" value="{{$to}}" />
                            <label for="to_date">To Date</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group has-float-label mb-0">
                            <div class="input-group input-group-md mb-3 d- attribute-active">
                                <select name="project_id[]" class="form-control rounded select2" multiple data-placeholder="Select Please" id="project_id">
                                    <option value="">Select Please</option>
                                    @if (!$projects->isEmpty())
                                    @foreach ($projects as $project)
                                        <option value="{{$project->id}}">{{$project->name}}</option>
                                    @endforeach
                                @endif
                                </select>
                            </div>

                            <label for="project_id">Project</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <button type="button" class="btn btn-md btn-outline-success" id="btn-filter">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="row p-3" id="global-form">
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="date" name="depreciation_from_date" id="depreciation_from_date" class="form-control" />
                            <label for="depreciation_from_date" style="width: 145px">Depreciation Start Date</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="date" name="depreciation_to_date" id="depreciation_to_date" class="form-control" />
                            <label for="depreciation_to_date" style="width: 145px">Depreciation End Date</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="number" min="0" name="depreciation_rate" id="depreciation_rate" class="form-control text-right" />
                            <label for="depreciation_rate">Depreciation Rate (%)</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <select class="form-control not-select2 cost_centre"
                                name="cost_center_id"
                                id="cost_center_id" >
                                <option value="">Select Please</option>
                                {!! $costCentres !!}
                            </select>
                            <label for="depreciation_rate" style="background: white;left: 25px;">Cost Center</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <select class="form-control not-select2"
                                name="sub_cost_center_id"
                                id="sub_cost_center">
                                <option value="">Select Please</option>
                                {!! $subCostCentres !!}
                            </select>
                            <label for="depreciation_rate" style="background: white;left: 25px;">Sub Cost Center</label>
                        </div>
                    </div>
                </div>
                <div class="panel-body table-responsive">
                    <table id="dataTable" class="table table-bordered table-sm dtable" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white text-center" style="padding-left: 20px;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="select_all" onchange="select_all()">
                                        <label class="custom-control-label" for="select_all"></label>
                                    </div>
                                </th>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Product</th>
                                <th class="bg-primary text-white">GRN Ref. No.</th>
                                <th class="bg-primary text-white">GRN Date</th>
                                <th class="bg-primary text-white">PO Ref. No.</th>
                                <th class="bg-primary text-white">Project Name</th>
                                <th class="bg-primary text-white">Project Status</th>
                                <th class="bg-primary text-white">Duration</th>
                                <th class="bg-primary text-white" style="width: 80px;">Depreciation <br>Rate(%)</th>
                                <th class="bg-primary text-white">Amount</th>
                                <th class="bg-primary text-white">Cost Center & <br>Sub Cost Center</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
var table;
var po_list = [];
var options = '';
$(document).ready(function(){
    $('body').addClass('sidebar-main');
    table = $('#dataTable').DataTable({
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
        "pageLength": -1, //number of data show per page
        "language": {
            processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
            emptyTable: '<strong class="text-danger">No Data Found</strong>',
            infoEmpty: '',
            zeroRecords: '<strong class="text-danger">No Data Found</strong>'
        },
        "ajax": {
            "url": "{{url('accounting/depreciation-book-data')}}",
            "type": "POST",
            "data": function (data) {
                data.from_date = $("#form-filter #from_date").val();
                data.to_date = $("#form-filter #to_date").val();
                data.project_id = $("#form-filter #project_id").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                "targets": [0,2,6],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [0,1,3,4,5,7,8,9,11],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [10],
                "orderable": false,
                "className": "text-right"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

        "buttons": [{
                    'className': 'btn btn-outline-primary btn-sm save-btn d-none',
                    'text': '<i class="fa fa-floppy-o"></i> Save',
                    action: function (e, dt, node, config) {
                        store_data();
                    }
                },
            {
                'extend':'colvis','className':'btn btn-secondary btn-sm text-white col-visible','text':'Column'
            },
            {
                "extend": 'print',
                'text':'Print',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(0))'
                },
                customize: function (win) {
                    $(win.document.body).addClass('bg-white');
                    $(win.document.body).find('table thead').css({'background':'#034d97'});
                    $(win.document.body).find('table tfoot tr').css({'background-color':'#034d97'});
                    $(win.document.body).find('h1').css('text-align', 'center');
                    $(win.document.body).find('h1').css('font-size', '15px');
                    $(win.document.body).find('table').css( 'font-size', 'inherit' );
                },
            },
            {
                "extend": 'csv',
                'text':'CSV',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(0))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(0))'
                },
            },
            {
                "extend": 'pdf',
                'text':'PDF',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(0))'
                },
                customize: function(doc) {
                    doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10
                    doc.styles.tableHeader.fontSize = 7;
                    doc.pageMargins = [5,5,5,5];
                }
            },
        ],
        drawCallback: function() {
            // $('.not-select2').select2();
        }
    });


    $('#btn-filter').click(function () {
        table.ajax.reload();
    });

    $('#btn-reset').click(function () {
        $('#form-filter')[0].reset();
        $('#user_id').val('').trigger("change");
        table.ajax.reload();
    });

    $(document).on('keyup','#depreciation_rate',function(){
        if(parseFloat($('#depreciation_rate').val()) > 0)
        {
            $('.select_data').each(function(){
                const index = $(this).data('index');
                if($(this).is(':checked'))
                {
                    $(`#product_${index}_depreciation_rate`).val($('#depreciation_rate').val());
                }else{
                    $(`#product_${index}_depreciation_rate`).val('');
                }
            });
        }
    });
    $(document).on('change','#depreciation_from_date',function(){
        if($('#depreciation_from_date').val())
        {
            $('.select_data').each(function(){
                const index = $(this).data('index');
                if($(this).is(':checked'))
                {
                    $(`#product_${index}_from_date`).val($('#depreciation_from_date').val());
                }else{
                    $(`#product_${index}_from_date`).val('');
                }
            });
        }
    });
    $(document).on('change','#depreciation_to_date',function(){
        if($('#depreciation_to_date').val())
        {
            $('.select_data').each(function(){
                const index = $(this).data('index');
                if($(this).is(':checked'))
                {
                    $(`#product_${index}_to_date`).val($('#depreciation_to_date').val());
                }else{
                    $(`#product_${index}_to_date`).val('');
                }
            });
        }
    });
    $(document).on('change','#cost_center_id',function(){
        if($('#cost_center_id option:selected').val())
        {
            $('.select_data').each(function(){
                const index = $(this).data('index');
                if($(this).is(':checked'))
                {
                    $(`#product_${index}_cost_center_id`).val($('#cost_center_id  option:selected').val());
                }else{
                    $(`#product_${index}_cost_center_id`).val('');
                }
            });
        }
    });
    $(document).on('change','#sub_cost_center_id',function(){
        if($('#sub_cost_center_id option:selected').val())
        {
            $('.select_data').each(function(){
                const index = $(this).data('index');
                if($(this).is(':checked'))
                {
                    $(`#product_${index}_sub_cost_center_id`).val($('#sub_cost_center_id  option:selected').val());
                }else{
                    $(`#product_${index}_sub_cost_center_id`).val('');
                }
            });
        }
    });
});


function select_all() {
    if($('#select_all:checked').length == 1){
        $('.select_data').prop('checked',true);
        if($('.select_data:checked').length >= 1)
        {
            $('.save-btn').removeClass('d-none');
        }
    }else{
        $('.select_data').prop('checked',false);
        $('.save-btn').addClass('d-none');
    }
    setGloabData();
}

function select_single_item(){
    var total = $('.select_data').length; //count total checkbox
    var total_checked =  $('.select_data:checked').length;//count total checked checkbox
    (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
    (total_checked > 0) ?  $('.save-btn').removeClass('d-none') : $('.save-btn').addClass('d-none');
    setGloabData();
}

function setGloabData()
{
    $('.select_data').each(function(){
        const index = $(this).data('index');
        if($(this).is(':checked'))
        {
            if(!$(`#product_${index}_depreciation_rate`).val())
            {
                $(`#product_${index}_depreciation_rate`).val($('#depreciation_rate').val());
            }
            if(!$(`#product_${index}_from_date`).val()){
                $(`#product_${index}_from_date`).val($('#depreciation_from_date').val());
            }
            if(!$(`#product_${index}_to_date`).val())
            {
                $(`#product_${index}_to_date`).val($('#depreciation_to_date').val());
            }
            if(!$(`#product_${index}_cost_center_id option:selected`).val())
            {
                $(`#product_${index}_cost_center_id`).val($('#cost_center_id option:selected').val());
            }
            if(!$(`#product_${index}_sub_cost_center_id option:selected`).val())
            {
                $(`#product_${index}_sub_cost_center_id`).val($('#sub_cost_center_id option:selected').val());
            }
        }else{
            $(`#product_${index}_depreciation_rate`).val('');
            $(`#product_${index}_from_date`).val('');
            $(`#product_${index}_to_date`).val('');
            $(`#product_${index}_cost_center_id`).val('');
            $(`#product_${index}_sub_cost_center_id`).val('');
        }
    });
}

function store_data(){
    let flag = true;
    let counter = 0;
    let data = [];
    $('.select_data').each(function(){
        const index = $(this).data('index');
        if($(this).is(':checked'))
        {
            if(!$(`#product_${index}_depreciation_rate`).val() || parseFloat($(`#product_${index}_depreciation_rate`).val()) <= 0)
            {
                counter++;
            }
            data.push({
                grisi_id: $(`#product_${index}_id`).val(),
                product_id: $(`#product_${index}_product_id`).val(),
                po_id: $(`#product_${index}_po_id`).val(),
                grn_id: $(`#product_${index}_grn_id`).val(),
                project_id: $(`#product_${index}_project_id`).val(),
                from_date: $(`#product_${index}_from_date`).val(),
                to_date: $(`#product_${index}_to_date`).val(),
                depreciation_rate: $(`#product_${index}_depreciation_rate`).val(),
                amount: $(`#product_${index}_total_amount`).val(),
                cwip_coa_id: $(`#product_${index}_cwip_coa_id`).val(),
                hr_unit_id: $(`#product_${index}_hr_unit_id`).val(),
                cost_center_id: $(`#product_${index}_cost_center_id option:selected`).val(),
                sub_cost_center_id: $(`#product_${index}_sub_cost_center_id  option:selected`).val(),
            });
        }

    });

    if(counter > 0)
    {
        $.notify("Depreciation rate must be greater than 0!","error");
        flag = false;
    }

    if($('.select_data:checked').length == 0)
    {
        $.notify("Please checked at least one product!","error");
        flag = false;
    }

    if(flag && data.length > 0){
        let url = "{{url('accounting/depreciation-book')}}";
        $.ajax({
            url: url,
            type: "POST",
            data: {data:data,_token:"{{csrf_token()}}"},
            dataType: "JSON",
            beforeSend: function(){
                $('.save-btn i').removeClass('fa-floppy-o');
                $('.save-btn i').addClass('fa-spinner fa-spin');
                $('.save-btn').prop('disabled', true);
            },
            complete: function(){
                $('.save-btn i').removeClass('fa-spinner fa-spin');
                $('.save-btn i').addClass('fa-floppy-o');
                $('.save-btn').prop('disabled', false);
            },
            success: function (data) {
                $.notify(data.message,data.status);
                if (data.status == 'success') {
                    $('#select_all').prop('checked',false);
                    table.ajax.reload(null, false);
                }
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }

}
</script>
@endsection
