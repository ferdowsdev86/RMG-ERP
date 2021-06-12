@extends('hr.layout')
@section('title', 'Shift List')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Human Resource </a>
                </li> 
                <li>
                    <a href="#"> Operation </a>
                </li>
                <li class="active"> Shift </li>
                <li class="top-nav-btn">
                    
                    <a class="btn btn-primary pull-right btn-sm" href="{{ url('hr/operation/shift_assign') }}"><i class="fa fa-users"></i> Shift Assign</a>
                </li>
            </ul>
        </div>

        <div class="page-content"> 
            <div class="panel">
                <div class="panel-body">

                    <div class="table-responsive">
                        <table id="global-datatable" class="table table-striped table-bordered" style="display: block;width: 100%;">
                            <thead>
                                <tr>
                                    <th width="10%">Sl.</th>
                                    <th width="20%">Unit Name</th>
                                    <th width="20%">Shift Name</th>
                                    <th width="20%">Shift Time</th>
                                    <th width="10%">Break (Min)</th>
                                    <th width="20%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i=0; @endphp
                                @foreach($shifts as $shift)
                                <?php 
                                    $code= $shift->hr_shift_code;
                                    $letters = preg_replace('/[^a-zA-Z]/', '', $code);
                                    ?>
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $shift->hr_unit_short_name }}</td>
                                    <td>{{ $shift->hr_shift_name }}</td>
                                    <!-- <td>
                                        
                                        {{ $letters }} &nbsp
                                        <button type="button" class="btn btn-xs btn-info no-margin no-padding shift_times_btn" style="border-radius: 3px; font-size: 9px;" value="{{ $letters }}" data-toggle="modal" data-target="#myModal">Shift-Times</button>
                                    </td> -->
                                    <td>{{ $shift->hr_shift_start_time }} - {{ $shift->hr_shift_end_time }}</td>
                                    <td class="text-center">{{ $shift->hr_shift_break_time }}</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            {{-- <button type="button" class="btn btn-xs btn-success shift_times_btn" value="{{ $letters }}" data-toggle="modal" data-target="#myModal"><i class="fa fa-eye"></i></button> --}}
                                            {{-- <a type="button" href="{{ url('hr/setup/shift_update/'.$shift->hr_shift_id) }}" class='btn btn-xs btn-primary' data-toggle="tooltip" title="Edit"> <i class="ace-icon fa fa-pencil bigger-120"></i></a> --}}
                                            {{-- <a href="{{ url('hr/setup/shift/'.$shift->hr_shift_id) }}" type="button" class='btn btn-xs btn-danger' data-toggle="tooltip" title="Delete" onclick="return confirm('Are you sure?')"><i class="ace-icon fa fa-trash bigger-120"></i></a> --}}
                                            <button type="button" class="btn btn-xs btn-success shift_times_btn" value="{{ $letters }}" data-toggle="modal" data-target="#myModal"><i class="fa fa-history"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- shift history block --}}
    <div id="myModal" class="modal fade right" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header" style="background-color:  lightblue;">
                    <h4 class="modal-title">Shift History</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Shift Name</th>
                                <th>Shift Code</th>
                                <th>In-Time</th>
                                <th>Out-Time</th>
                                <th>Break-Time</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody  id="modal_table_body">

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-sm no-padding" style="border-radius: 2px;" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>

{{-- get shift details --}}

@endsection
