@extends('my_project.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
     .dt-buttons .btn-secondary{
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }
    .dt-buttons button{margin-right: 5px !important;}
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
    .custom-tbl tr td:nth-child(2),
    .custom-tbl tr td:nth-child(3),
    .custom-tbl tr td:nth-child(7)
    {white-space: nowrap !important;}
    .select2-container{
        width:  100% !important;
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
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="{{route('my_project.grid')}}">PMD</a>
                </li>
                <li class="active">{{__($title)}} List</li>
                <li class="top-nav-btn">
                    <button type="button" class="btn btn-sm btn-primary text-white" data-toggle="tooltip"
                        title="Add Fund Reference" id="addItem"><i class="fa fa-plus-square"> Add New</i></button>
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="panel-body table-responsive">
                    <table id="dataTable" class="table table-bordered table-sm dtable custom-tbl" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Fund Reference Name</th>
                                <th class="bg-primary text-white">Fund Reference Short Name</th>
                                <th class="bg-primary text-white">Action</th>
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

<!-- START :: Modal -->
<div class="modal fade bd-example-modal-lg" id="store_or_update_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="brandAddModalLabel">{{ __('Add New Fund Reference') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="store_or_update_form">
                <input type="hidden" name="update_id" id="update_id"/>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group has-float-label has-required">
                                <input type="text" name="fr_name" id="fr_name" class="form-control">
                                <label for="fr_name">Fund Reference Name</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label has-required">
                                <input type="text" name="fr_sname" id="fr_sname" class="form-control">
                                <label for="fr_sname">Fund Reference Short Name</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger rounded" data-dismiss="modal"><i class="fa fa-times-circle"></i>{{ __('Close') }}</button>
                    <button type="button" class="btn btn-primary rounded" id="save-btn" onclick="store_data()"></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END :: Modal -->
@endsection

@section('page-script')
<script>
var table;
$(document).ready(function(){
    $('body').addClass('sidebar-main');
    table = $('#dataTable').DataTable({
        "processing": true, //Feature control the processing indicator
        "serverSide": true, //Feature control DataTable server side processing mode
        "order": [], //Initial no order
        "responsive": true, //Make table responsive in mobile device
        "bInfo": true, //TO show the total number of data
        "bFilter": false, //For datatable default search box show/hide
        "lengthMenu": [
            [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
            [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
        ],
        "pageLength": 25, //number of data show per page
        "language": {
            processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
            emptyTable: '<strong class="text-danger">No Data Found</strong>',
            infoEmpty: '',
            zeroRecords: '<strong class="text-danger">No Data Found</strong>'
        },
        "ajax": {
            "url": "{{url('pms/fund-reference-data')}}",
            "type": "POST",
            "data": function (data) {
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                "targets": [3],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [0,1,2],
                "className": "text-center"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

        "buttons": [
           
            {
                'extend':'colvis','className':'btn btn-secondary btn-sm text-white','text':'Column'
            },
            {
                "extend": 'print',
                'text':'Print',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(3))'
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
                    columns: ':visible:not(:eq(3))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(3))'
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
                    columns: ':visible:not(:eq(3))'
                },
                customize: function(doc) {
                    doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10
                    doc.styles.tableHeader.fontSize = 7;
                    doc.pageMargins = [5,5,5,5];
                }
            },
        ],
    });


    $(document).on('click','#addItem',function(){
        $.ajax({
            url: `{{url('pms/iou-po-list')}}`,
            type: "GET",
            success: function (data) {
               
                    $('#store_or_update_form')[0].reset();
                    $('#store_or_update_form #update_id').val('');
                    $('#store_or_update_form #fr_name').val('');
                    $('#store_or_update_form #fr_sname').val('');
                    $('#store_or_update_modal').modal({
                        keyboard: false,
                        backdrop: 'static',
                    });
                    $('#store_or_update_modal .modal-title').html('<i class="fas fa-plus-square text-white"></i><b>Fund Reference</b>');
                    $('#store_or_update_modal #save-btn').html('<i class="fa fa-floppy-o"></i> Save');

                    
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    });

    $(document).on('click','.edit_item',function(){
        const id = $(this).data('id');
        const fr_name = $(this).data('fr_name');
        const fr_sname = $(this).data('fr_sname');
        if (id) {
            $('#store_or_update_form #update_id').val(id);
            $('#store_or_update_form #fr_name').val(fr_name);
            $('#store_or_update_form #fr_sname').val(fr_sname);

            $('#store_or_update_modal').modal({
                keyboard: false,
                backdrop: 'static',
            });
            $('#store_or_update_modal .modal-title').html(
                '<i class="fas fa-edit text-white"></i> <span>Edit ' + fr_sname + '</span>');
            $('#store_or_update_modal #save-btn').html('<i class="fa fa-floppy-o"></i> Update');               
        }
    });
});

function store_data(){
    if(!$('#fr_name').val())
    {
        $.notify("Please enter fund reference name!","error");
    }else if (!$('#fr_sname').val()) {
        $.notify("Please enter fund reference short name!","error");
    }else{

        let form = document.getElementById('store_or_update_form');
        let formData = new FormData(form);
        let url = "{{url('pms/fund-reference')}}";
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            dataType: "JSON",
            contentType: false,
            processData: false,
            cache: false,
            beforeSend: function(){
                $('#save-btn i').removeClass('fa-floppy-o');
                $('#save-btn i').addClass('fa-spinner fa-spin');
                $('#save-btn').prop('disabled', true);
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-floppy-o');
                $('#save-btn').prop('disabled', false);
            },
            success: function (data) {
                $.notify(data.message,data.status);
                
                if (data.status == 'success') {
                    if ($('#update_id').val()) {
                        table.ajax.reload(null, false);
                    } else {
                        table.ajax.reload();
                    }
                    $('#store_or_update_modal').modal('hide');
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

