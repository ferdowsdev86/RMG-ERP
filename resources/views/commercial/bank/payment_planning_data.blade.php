@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li> 
                    <a href="#">Bank</a>   
                </li> 
                <li class="active">Payment Planning</li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content"> 
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>Payment Planning View</small></h1>
            </div>

            {{--<a href="{{url('commercial/bank/import_bill_settlement')}}" class="btn btn-sm btn-info pull-left">Entry Page</a>--}}

            <div class="space-10"></div>
            
            <div class="row">
                    <div class="col-sm-12 table-responsive">
                        <table id="payment_planning" class="table table-striped table-bordered">
                            <thead>
                                <th>Entry No</th>
                                <th>Export Data Entry ID</th>
                                <th>Import Data Entry ID</th>
                                <th>Planning Code</th>
                                <th>Action</th>
                                
                                
                            </thead>
                           
                        </table>
                    </div>
            </div>


            {{-- page content end --}}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        //Showing data table
        $('#payment_planning').DataTable({

            order: [], //reset auto order
            processing: true,
            responsive: false,
            serverSide: true,
            pagingType: "full_numbers",
            //dom: "<'row'<'col-sm-2'l><'col-sm-3'i><'col-sm-4 text-center'B><'col-sm-3'f>>tp", 
            // buttons: [  
            // {
            //     extend: 'copy', 
            //     className: 'btn-sm btn-info',
            //     exportOptions: {
            //         columns: ':visible'
            //     }
            // }, 
            // {
            //     extend: 'csv', 
            //     className: 'btn-sm btn-success',
            //     exportOptions: {
            //         columns: ':visible'
            //     }
            // }, 
            // {
            //     extend: 'excel', 
            //     className: 'btn-sm btn-warning',
            //     exportOptions: {
            //         columns: ':visible'
            //     }
            // }, 
            // {
            //     extend: 'pdf', 
            //     className: 'btn-sm btn-primary', 
            //     exportOptions: {
            //         columns: ':visible'
            //     }
            // }, 
            // {
            //     extend: 'print', 
            //     className: 'btn-sm btn-default',
            //     exportOptions: {
            //         columns: ':visible'
            //     } 
            // } 
            // ], 
            ajax: '{!! url("commercial/bank/showPlanningData") !!}',
            columns: [ 

            { data: 'sl'},
            { data: 'expfile'},
            { data: 'impfile'},
            { data: 'planning_code'},
            { data: 'action'}

            ], 
            // initComplete: function () {   
            //     var api =  this.api();


            // }   
        });
    });
</script> 
@endsection