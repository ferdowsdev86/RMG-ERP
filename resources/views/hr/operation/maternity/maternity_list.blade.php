@extends('hr.layout')
@section('title', 'Maternity Leave Application List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <a href="#">Maternity Leave</a>
                </li>
                <li class="active">Application List</li>
                @if(auth()->user()->can('Maternity Payment'))
                <li class="top-nav-btn">
                    <a href="{{url('hr/operation/maternity-leave')}}" target="_blank" class="btn btn-primary pull-right" >Application</i></a>
                </li>
                @endif
            </ul>
        </div>

        @include('inc/message')
        <div class="panel panel-success mb-3">
            <div class="panel-body mb-3"> 
                    <table id="mat-leave" class="table table-striped table-bordered" style="display:table;overflow-x: auto;width: 100%;">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Associate ID</th>
                                <th>Name</th>
                                <th>Applied Date</th>
                                <th>Leave Start</th>
                                <th>EDD</th>
                                <th>Leave End</th>
                                <th>Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead> 
                        
                    </table>
                
            </div>
        </div>
    </div>
</div>
<div class="modal fade apps-modal" id="reprocess-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:auto;width: 380px;left: 40%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: auto;margin-bottom: 50px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
        <div class="content-area p-4" id="reprocess-form">
            <h4 class="font-weight-bold text-center" id="heading-modal"></h4>
            <hr>
            <div class="row">
                <div class="col-md-12 ml-auto mr-auto">
                    
                    <input type="hidden" id="id" value="">
                    <input type="hidden" id="as_id" value="">
                    <div class="form-group has-float-label has-required">
                        <textarea id="comment" class="form-control" placeholder="Write comments...">Re-process for </textarea> 
                        <label for="comment">Comment</label>
                    </div>
                    </div>
                </div>
                <div class="form-group">
                    <button id="process-submit" type="button" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
@push('js')
<script type="text/javascript">

$(document).ready(function(){ 
       ///Filter
    var searchable = [1,2,7];
    var selectable = [];
    var orderable = [];
    var exportColName = ['Sl.','Associate ID','Name','Applied Date','Leave Start','EDD','Leave End','Status'];
    var exportCol = [0,1,2,3,4,5,6,7];

    var dt = $('#mat-leave').DataTable({
        order: [], //reset auto order
        processing: true,
        language: {
          processing: '<i class="fa fa-spinner fa-spin f-60" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
        },
        responsive: true,
        serverSide: true,
        pagingType: "full_numbers",
        ajax: {
            url: '{!! url("hr/operation/maternity-leave/listData") !!}',
            type: "GET",
            headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
            } 
        },
        dom: "lBftrip", 
        buttons: [   
              {
                  extend: 'csv', 
                  className: 'btn btn-sm btn-success',
                  title: 'Maternity Leave List',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: ''
              }, 
              {
                  extend: 'excel', 
                  className: 'btn btn-sm btn-warning',
                  title: 'Maternity Leave List',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: ''
              }, 
              {
                  extend: 'pdf', 
                  className: 'btn btn-sm btn-primary', 
                  title: 'Maternity Leave List',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: ''
              }, 
              {
                  extend: 'print', 
                  className: 'btn btn-sm btn-default',
                  title: '',
                  header: true,
                  footer: false,
                  exportOptions: {
                      columns: exportCol,
                      format: {
                          header: function ( data, columnIdx ) {
                              return exportColName[columnIdx];
                          }
                      }
                  },
                  "action": allExport,
                  messageTop: function () {
                      return customReportHeader('Maternity Leave Application List', {});
                    }
              } 
          ],
        columns: [
            { data: 'DT_RowIndex', name: '', searchable: false, orderable: false },
            { data: 'associate_id', name: 'l.associate_id' },
            { data: 'as_name', name: 'b.as_name' },
            { data: 'applied_date', name: 'l.applied_date' },
            { data: 'leave_from', name: 'l.leave_from' },
            { data: 'edd', name: 'l.edd' },
            { data: 'leave_to', name: 'l.leave_to' },
            { data: 'status', name: 'l.status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        initComplete: function () {   
            var api =  this.api();

            // Apply the search 
            api.columns(searchable).every(function () {
                var column = this; 
                var input = document.createElement("input"); 
                input.setAttribute('placeholder', $(column.header()).text());
                input.setAttribute('style', 'width: 110px; height:25px; border:1px solid whitesmoke;');

                $(input).appendTo($(column.header()).empty())
                .on('keyup', function () {
                    column.search($(this).val(), false, false, true).draw();
                });

                $('input', this.column(column).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
 
            // each column select list
            api.columns(selectable).every( function (i, x) {
                var column = this; 

                var select = $('<select style="width: 110px; height:25px; border:1px solid whitesmoke; font-size: 12px; font-weight:bold;"><option value="">'+$(column.header()).text()+'</option></select>')
                    .appendTo($(column.header()).empty())
                    .on('change', function(e){
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
                        column.search(val ? val : '', true, false ).draw();
                        e.stopPropagation();
                    });

                // column.data().unique().sort().each( function ( d, j ) {
                // if(d) select.append('<option value="'+d+'">'+d+'</option>' )
                // });
                $.each(dropdownList[i], function(j, v) {
                    select.append('<option value="'+v+'">'+v+'</option>')
                }); 
            });
        }  
         
    }); 
});
$(document).on('click', '.reprocess', function(event) {
    event.preventDefault();
    var name = $(this).data('name'),
        associate = $(this).data('associate'),
        as_id = $(this).data('as_id'),
        id = $(this).data('id');

    $("#heading-modal").html('Re-process '+name);
    $('#as_id').val(as_id);
    $('#id').val(id);
    $('#reprocess-modal').modal('show');
});

$(document).on('click', '#process-submit', function(event) {
    event.preventDefault();
    
    $.ajax({
        url: '{{url('hr/payroll/maternity-reprocess-approval')}}',
        type: 'post',
        data:{
            comment: $('#comment').val(),
            as_id  : $('#as_id').val(),
            id     : $('#id').val()
        },
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        success: function(data){
            console.log(data)
            $.notify(data.message, data.status);
            if(data.status === 'success'){
                setTimeout(function(){
                   window.location.reload();
                }, 1000);
            }
        },
        error: function(data){
            $.notify('Something Wrong, Please try again!','error');
        }
    });
});
</script>
@endpush
@endsection