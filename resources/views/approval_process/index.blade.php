@extends('hr.layout')
@section('title', 'Approval Process')
@push('css')
  <link rel="stylesheet" href="{{ asset('plugins/DataTables/datatables.css')}}">
  <link href="{{ asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet">
  <style>
     .iq-card-body {
         padding: 10px;
      }
  </style>
@endpush
@section('main-content')
   <div class="row">
      <div class="col-sm-12 col-lg-12">
         <div class="panel">
            <div class="panel-heading">
                  <h6>
                     Approval Process
                     <a class="pull-right btn btn-primary action-btn" data-type="Approval Process Create"><i class="fa fa-plus"></i> Add New</a>
                  </h6>
            </div>
            <div class="panel-body"> 
               <table id="process" class="table table-striped table-bordered table-head w-100">
                  <thead>
                     <tr>
                        <th>SL</th>
                        <th>Module</th>
                        <th>Process Name</th>
                        <th>Label Name</th>
                        <th>Action</th>
                     </tr>
                  </thead>
               </table>
            </div>
         </div>
      </div>
   </div>
   {{-- add --}}
   @include('hr.common.right-modal')
   {{--  --}}
   <div class="modal fade apps-modal" id="addModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="height:auto;width: 400px;left: 40%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                <div class="content-area p-4">
                    <h4 class="font-weight-bold text-center">Approval Process</h4>
                    <hr>
                    
                </div>
            </div>
        </div>
    </div>
   {{-- edit --}}
   @push('js')
   <script src="{{ asset('assets/js/approval-process.js')}}"></script>
    <script src="{{ asset('assets/js/jquery-ui.js')}}"></script>
   <script src="{{ asset('plugins/DataTables/datatables.min.js') }}"></script>
   <script type="text/javascript">
   $(document).ready(function(){ 
      var searchable = [1,2];
       $('#process').DataTable({
           order: [], //reset auto order
           processing: true,
           responsive: true,
           serverSide: true,
           pagingType: "full_numbers", 
           ajax: {
               url: '{!! url("hr/administrator/approval-process-list") !!}',
               type: "GET", 
           }, 
           dom: "lBftrip",
           buttons: [   
               {
                   extend: 'csv', 
                   className: 'btn-sm btn-success',
                   exportOptions: {
                       columns: ':visible'
                   },
                   title: 'Approval List'
               }, 
               {
                   extend: 'excel', 
                   className: 'btn-sm btn-warning',
                   exportOptions: {
                       columns: ':visible'
                   },
                   title: 'Approval List'
               }, 
               {
                   extend: 'pdf', 
                   className: 'btn-sm btn-primary', 
                   exportOptions: {
                       columns: ':visible'
                   },
                   title: 'Approval List'
               }, 
               {
                   extend: 'print', 
                   className: 'btn-sm btn-default',
                   exportOptions: {
                       columns: ':visible'
                   },
                   title: 'Approval List' 
               } 
           ], 
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex'},  
               {data: 'module', name: 'module'}, 
               {data: 'name', name: 'name'}, 
               {data: 'labelname',  name: 'labelname'}, 
               {data: 'action', name: 'action', orderable: false, searchable: false}
           ], 
            initComplete: function () {   
            var api =  this.api();

            // Apply the search 
            api.columns(searchable).every(function () {
                var column = this; 
                var input = document.createElement("input"); 
                input.setAttribute('placeholder', $(column.header()).text());
                input.setAttribute('style', 'width: 120px; height:25px; border:1px solid whitesmoke;');

                $(input).appendTo($(column.header()).empty())
                .on('keyup', function () {
                    column.search($(this).val(), false, false, true).draw();
                });

                $('input', this.column(column).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
         } 
       }); 
   }); 
   let designation = @json($designation);
   let emp_type = @json($emp_type);
   </script>
   @endpush
@endsection