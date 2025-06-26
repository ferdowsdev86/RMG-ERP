@extends('hr.layout')
@section('title', 'End of Job Benefits List')
@push('css')
    <style>
        #dataTables tr th:nth-child(4) select{
            width: 60px !important;
        }
        #dataTables tr th:nth-child(5) input{
            width: 40px !important;
        }
    </style>
@endpush
@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="#">Payroll</a>
                </li>
                <li class="active">End of Job Benefit List</li>
                @if(auth()->user()->can('End of Job Benefits'))
                <li class="top-nav-btn">
                    <a href="{{url('hr/payroll/benefits')}}" class="btn btn-sm btn-primary  pull-right" >End of Job Benefit</a>
                </li>
                @endif
            </ul><!-- /.breadcrumb -->
 
        </div>

        @include('inc/message')
        <div class="page-content"> 
            <div class="panel panel-info">
                <div class="panel-body">

                    <table id="dataTables" class="table table-striped table-bordered table-responsive" style="display:block;overflow-x: scroll;width: 100%;">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Associate ID</th>
                                <th>Name</th>
                                <th>Unit</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Earn leave Amount</th>
                                <th>Service Benefits</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    
                    </table> 
                
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade apps-modal" id="reprocess-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:400px;width: 380px;left: 40%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;margin-bottom: 50px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
        <div class="content-area p-4" id="reprocess-form">
            <h4 class="font-weight-bold text-center" id="heading-modal"></h4>
            <hr>
            <div class="row">
                <div class="col-md-12 ml-auto mr-auto">
                    <div class="form-group has-required has-float-label select-search-group operation">
                        <select id="benefit_on" name="benefit_on" class="form-control operation" required="required">
                           <option value="1">Active</option>
                           <option value="5">Left</option>
                           <option value="2">Resign</option>
                           <option value="4">Dismiss</option>
                           <option value="3">Termination</option>
                           <option value="7">Death</option>
                           <option value="8">Retirement</option>
                       </select>  
                        <label for="benefit_on">Type</label>
                    </div>
                    <div class="form-group has-float-label ">
                        <input id="salary_date" type="date"value="" class="form-control" readonly  >
                        <label for="salary_date">Salary Date</label>
                    </div>
                    <div class="form-group has-float-label has-required">
                        <input id="status_date" type="date" name="status_date" value="" class="form-control" required  min="">
                        <label for="status_date">Status Date</label>
                    </div>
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
<script type="text/javascript" src="{{asset('assets/js/sweetalert2.min.js')}}"></script>
<script type="text/javascript">
$(document).ready(function(){ 
    var searchable = [1,2,4];
    var selectable = [3,9]; 
    var dropdownList = {
        '3' :[@foreach($unitList as $e) <?php echo "'$e'," ?> @endforeach],
        '9' :['Approve', 'Pending']
    };

    var exportColName = ['SL','Associate ID','Name','Unit','Type','Date','Earn Leave Amount','Service Benefits', 'Status', 'Total Amount'];
    var exportCol = [1,2,3,4,5,6,7,8,9,10];

    var dt = $('#dataTables').DataTable({
        order: [], //reset auto order
        processing: true,
        // responsive: true,
        serverSide: true,
        pagingType: "full_numbers",
        language: {
            processing: '<i class="fa fa-spinner fa-spin f-60 fa-fw"></i><span class="sr-only">Loading...</span> '

        },
        ajax: {
            url: '{!! url("hr/payroll/get_given_benefit_data_list") !!}',
            type: "POST",
            headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
            } 
        },
        dom: "lBfrtip", 
        buttons: [   
              {
                  extend: 'csv', 
                  className: 'btn btn-sm btn-success',
                  title: 'End of job benefit list',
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
                  title: 'End of job benefit list',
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
                  title: 'End of job benefit list',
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
                      return customReportHeader('End of job benefit list', {});
                  },
                  customize: function(win)
                    {
         
                        var last = null;
                        var current = null;
                        var bod = [];
         
                        var css = '@page { size: landscape; }',
                            head = win.document.head || win.document.getElementsByTagName('head')[0],
                            style = win.document.createElement('style');
         
                        style.type = 'text/css';
                        style.media = 'print';
         
                        if (style.styleSheet)
                        {
                          style.styleSheet.cssText = css;
                        }
                        else
                        {
                          style.appendChild(win.document.createTextNode(css));
                        }
         
                        head.appendChild(style);
                 }
              } 
          ],
        columns: [ 

            { data: 'DT_RowIndex', name: 'DT_RowIndex' }, 
            { data: 'associate_id', name: 'associate_id' }, 
            { data: 'as_name', name: 'as_name' }, 
            { data: 'unit_name',  name: 'unit_name' }, 
            { data: 'benefit_on',  name: 'benefit_on' }, 
            { data: 'status_date',  name: 'status_date' }, 
            { data: 'earn_leave_amount', name: 'earn_leave_amount' }, 
            { data: 'service_benefits', name: 'service_benefits' }, 
            { data: 'total_amount', name: 'total_amount' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action' }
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
        status_date = $(this).data('status-date'),
        salary_date = $(this).data('salary-date'),
        type = $(this).data('type'),
        as_id = $(this).data('as_id'),
        id = $(this).data('id');

    $("#heading-modal").html('Re-process '+name);
    $('#benefit_on').val(type).change();
    $('#status_date').val(status_date);
    $('#status_date').attr('min', salary_date);
    $('#salary_date').val(salary_date);
    $('#as_id').val(as_id);
    $('#id').val(id);
    $('#reprocess-modal').modal('show');
});

$(document).on('click','.rollback', function(){
    var associate_id = $(this).data('associate');
    var name = $(this).data('name');
    swal({
        title: name+' - '+associate_id,
        text: "Rollback! Are you sure?",
        icon: "warning",
        buttons: ['Cancel','Continue'],
        dangerMode: true,
        closeModal: false
    })
    .then((willDelete) => {
      $("#app_loader").show();
      if (willDelete) {
          $.ajax({
              url: '{{ url('hr/payroll/benefit-rollback') }}',
              type: "POST",
              headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              data: {
                  associate_id : associate_id
              },
              success: function(response){
                console.log(response);
                $("#app_loader").hide();
                if(response === 'success'){
                  swal({
                      title: "Done!",
                      text: name+" Now Active",
                      type: "success"
                  });
                  window.location ='{{ url('hr/payroll/benefits?associate=') }}'+associate_id;
                  
                }else{
                  swal("Error", "Something Wrong, Please try again", "error");
                }
              },
              error: function(reject)
              {
                 console.log('k');
              }
          });
          
      } else {
          swal("Done!", "Your imaginary file is safe!", "success");
      }
    })
    .then(results => {
      
    })
    .catch(err => {
        if (err) {
            swal("Oh noes!", "The AJAX request failed!", "error");
        } else {
            swal.stopLoading();
            swal.close();
        }
    });

});

$(document).on('click', '#process-submit', function(event) {
    event.preventDefault();
    var status_date = $("#status_date").val();
    if(status_date === '' || status_date === null){
        $.notify('Status date not null', 'error');
        return false;
    }

    $.ajax({
        url: '{{url('hr/payroll/benefits-reprocess-approval')}}',
        type: 'post',
        data:{
            benefit_on : $('#benefit_on').val(),
            status_date: $('#status_date').val(),
            comment    : $('#comment').val(),
            as_id      : $('#as_id').val(),
            id         : $('#id').val()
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
