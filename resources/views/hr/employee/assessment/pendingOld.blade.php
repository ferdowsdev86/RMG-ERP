@extends('hr.layout')
@section('title', 'Assessment Pending List')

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
                    <a href="#"> Employee </a>
                </li>
                <li class="active"> Assessment Pending List</li>
                <li class="top-nav-btn">
                    
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="d-flex">
                            
                            <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" ><i class="las la-print"></i> </button>
                            
                            <a href='{{ url("hr/payroll/increment-on-process?export=excel")}}' target="_blank" class="btn btn-sm btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute; top: 0; left: 50px;"><i class="fa fa-file-excel-o"></i></a>
                            {{-- <button>Progress</button> --}}
                            
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-center"><strong style="font-size: 18px;">
                            @if(isset($un))
                                {{$un}}
                            @else
                                Increment Approval: {{$set['type']}}
                            @endif
                    </strong></p>
                        
                        <p style="font-weight: bold;margin-left: 10px;text-align: center;" >No of Employee: {{count($increment)}} &nbsp;&nbsp;Total Amount : <span>{{collect($increment)->sum($set['exfield'])}}</span></p>
                        <br>
                        
                    </div>
                </div>
                <div id="print-section">
                    <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                                
                        <style>
                            .designation-boss .select2-container .select2-selection--single {
                                height: 25px!important;
                            }
                            .designation-boss .select2-container--default .select2-selection--single .select2-selection__arrow b {
                                top: 10px;

                            }
                            .designation-boss{
                                height: 25px !important;
                            }
                            .designation-boss .select2-container--default .select2-selection--single .select2-selection__rendered{
                                height: 25px !important;
                            }
                            .designation-boss .select2-container--default .select2-selection--single .select2-selection__arrow {
                                    height: 25px;
                                }
                            .designation-boss .select2-container--default .select2-selection--single .select2-selection__rendered {
                                color: #414141;
                                line-height: 25px;
                            }
                            .signature{
                                display: none;
                            }
                            .table td, table.table-head th {
                                padding: 3px !important;
                                font-size: 11px;
                            }
                            table.table-head th, .table thead th {
                                top: -1px;
                                z-index: 10;
                                vertical-align: middle !important;
                                border-bottom: 1px solid #dee2e6 !important;
                            }
                            .table th {
                                padding: 3px !important;
                                vertical-align: middle !important;
                                border-bottom: 1px solid #dee2e6;
                                border-top: 1px solid #dee2e6;
                                border-bottom: 1px solid #dee2e6;
                                text-align: center;
                            }
                            table.table-head th{
                                box-shadow: none;
                                background: #ececec;
                            }
                            @media print {
                                
                                .pagebreak {
                                    page-break-before: always !important;
                                }
                                @page {
                                    size: landscape;
                                }
                                .designation-boss{display: none;}
                                .print-hidden{display: none;}
                                .badge{display: none;}
                                input{
                                    border: 0 !important;
                                    text-align: right;
                                    max-width: 80px;
                                }
                                tfoot{
                                    display: none;
                                }
                                * {
                                    font-size: 11px !important;
                                    font-weight: normal;
                                }
                                .disburse-button{
                                    display: none;
                                }
                                .signature{
                                    display: block;
                                }
                                input[type="date"]::-webkit-inner-spin-button,
                                input[type="date"]::-webkit-calendar-picker-indicator {
                                    display: none;
                                }
                                @import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);
                                body {
                                    font-family: Poppins,sans-serif;
                                }
                                tfoot td{
                                    position: relative !important;
                                }
                                
                            }
                            .flex-chunk{
                                min-width: 40px;margin-right: 2px;border-right: 1px solid;padding-right: 2px;
                            }
                            .flex-chunk:last-child{
                                margin-right: 0px;border-right: 0px solid;padding-right: 0px;
                            }
                            
                        </style> 
                                 
                        <table id="increment-table" class="table table-head table-hover" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                            <thead>
                                <tr style="text-align: center;" >
                                    <th rowspan="2" width="10" >SL</th>
                                    <th rowspan="2">ID</th>
                                    <th rowspan="2">Name</th>
                                    <th rowspan="2" width="40">Unit</th>
                                    <th rowspan="2">Designation</th>
                                    <th rowspan="2">Department</th>
                                    <th rowspan="2">Section</th>
                                    <th rowspan="2">DOJ</th>
                                    <th rowspan="2">Service Length</th>
                                    <th colspan="2">Last Evaluation</th>
                                    <th rowspan="2" width="100">Comment</th>
                                    <th rowspan="2">Grade</th>
                                </tr>
                                <tr>
                                    <th style="top:25px;">Time</th>
                                    <th style="top:25px;">Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $p = 0; @endphp
                                @foreach($data as $k => $list)
                                    <tr class="row_{{ $list->associate_id }}">
                                        <td style="text-align: center;">
                                            {{ (++$p) }}
                                        </td>
                                        <td>
                                            {{ $list->associate_id }}
                                        </td>
                                        
                                        <td>
                                            {{ $list->as_name }}
                                        </td>
                                        <td>
                                            {{ $unit[$list->as_unit_id]['hr_unit_short_name'] }}
                                        </td>
                                        <td>
                                            {{ $designation[$list->as_designation_id]['hr_designation_name']}}
                                        </td>
                                        
                                        <td>
                                           {{ $department[$list->as_department_id]['hr_department_name']??''}}
                                        </td>
                                        <td>
                                            {{ $section[$list->as_section_id]['hr_section_name']??''}}<br>
                                        </td>
                                        <td>
                                            <p style="margin:0;padding:0;white-space: nowrap;">
                                                @php
                                                    $doj = date('d-M-y', strtotime($list->as_doj));
                                                @endphp
                                                {{ $doj }}
                                            </p>
                                        </td>
                                        <td>
                                            {{ $list->service_length }}
                                        </td>
                                        <td>
                                            @if($list->previous_assessment != null)
                                            @if($list->previous_assessment->type == 'yearly')
                                                Yearly - {{ $list->previous_assessment->type_category }}
                                            @elseif($list->previous_assessment->type == 'half-year' || $list->previous_assessment->type == 'quarter-year')
                                                {{ $list->previous_assessment->type_category }} - {{ $list->previous_assessment->year }}
                                            @elseif($list->previous_assessment->type == 'range')
                                                {{ $list->previous_assessment->start_month }} to {{ $list->previous_assessment->end_month }}
                                            @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if($list->previous_assessment != null)
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $list->previous_assessment->final_comment }}">{{ $list->previous_assessment->final_result }}</a>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $list->final_comment }}
                                        </td>
                                        <td>
                                            {{ $list->final_result }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if(count($increment) > 0)
                                
                            @else
                                <tr><td colspan="17" class="text-center">No employee found!</td></tr>
                            @endif
                        </table>
                    </div> 
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
