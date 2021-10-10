@extends('hr.layout')
@section('title', 'Approval Process')
@push('css')
  <link rel="stylesheet" href="{{ asset('plugins/DataTables/datatables.css')}}">
  <link href="{{ asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet">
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
               <table id="process" class="table table-hover table-borderd ">
                  <thead>
                     <tr>
                        <th>SL</th>
                        <th>Module</th>
                        <th>Process Name</th>
                        <th>Label Serial</th>
                        <th>Label Name</th>
                        <th>Min Designation</th>
                        <th>Max Designation</th>
                        <th>Status</th>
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
   // $(document).ready(function(){ 
   //    var searchable = [0,1,2];
   //     $('#users').DataTable({
   //         order: [], //reset auto order
   //         processing: true,
   //         responsive: true,
   //         serverSide: true,
   //         pagingType: "full_numbers", 
   //         ajax: {
   //             url: '{!! url("hr/adminstrator/user/list") !!}',
   //             type: "POST",
   //             headers: {
   //                   'X-CSRF-TOKEN': '{{ csrf_token() }}'
   //             } 
   //         }, 
   //         dom: "lBftrip",
   //         buttons: [   
   //             {
   //                 extend: 'csv', 
   //                 className: 'btn-sm btn-success',
   //                 exportOptions: {
   //                     columns: ':visible'
   //                 },
   //                 title: 'MBM ERP user List'
   //             }, 
   //             {
   //                 extend: 'excel', 
   //                 className: 'btn-sm btn-warning',
   //                 exportOptions: {
   //                     columns: ':visible'
   //                 },
   //                 title: 'MBM ERP user List'
   //             }, 
   //             {
   //                 extend: 'pdf', 
   //                 className: 'btn-sm btn-primary', 
   //                 exportOptions: {
   //                     columns: ':visible'
   //                 },
   //                 title: 'MBM ERP user List'
   //             }, 
   //             {
   //                 extend: 'print', 
   //                 className: 'btn-sm btn-default',
   //                 exportOptions: {
   //                     columns: ':visible'
   //                 },
   //                 title: 'MBM ERP user List' 
   //             } 
   //         ], 
   //         columns: [  
   //             {data: 'associate_id', name: 'associate_id'}, 
   //             {data: 'name', name: 'name'}, 
   //             {data: 'email',  name: 'email'}, 
   //             /*{data: 'units', name: 'units'}, */ 
   //             {data: 'roles', name: 'roles'}, 
   //             /*{data: 'buyer', name: 'buyer'},  
   //             {data: 'management', name: 'management'},  */
   //             {data: 'action', name: 'action', orderable: false, searchable: false}
   //         ], 
   //          initComplete: function () {   
   //          var api =  this.api();

   //          // Apply the search 
   //          api.columns(searchable).every(function () {
   //              var column = this; 
   //              var input = document.createElement("input"); 
   //              input.setAttribute('placeholder', $(column.header()).text());
   //              input.setAttribute('style', 'width: 120px; height:25px; border:1px solid whitesmoke;');

   //              $(input).appendTo($(column.header()).empty())
   //              .on('keyup', function () {
   //                  column.search($(this).val(), false, false, true).draw();
   //              });

   //              $('input', this.column(column).header()).on('click', function(e) {
   //                  e.stopPropagation();
   //              });
   //          });
   //       } 
   //     }); 
   // }); 
   let designation = @json($designation);
   let emp_type = @json($emp_type);
   </script>
   @endpush
@endsection