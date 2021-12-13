<style type="text/css">
    input[type=date]{
        position: relative;
    }
    input[type="date"]::-webkit-inner-spin-button,
    input[type="date"]::-webkit-calendar-picker-indicator {
        position: absolute;
        right:0;
        -webkit-appearance: none;
    }
    .table td {
        padding: 3px;
    }
    table.table-head th{
        top: -1px;
        z-index: 10;
        vertical-align: middle !important;
    }
    .table th {
        padding: .5rem;
        vertical-align: middle !important;
    }
</style>
  
    <div class="panel panel-info" >
        <div class="panel-body" >
            <form class="eligible-data" id="assessment-action" action="{{url('hr/employee/assessment-initial')}}" method="post" > 
                @csrf 
                <div class="row justify-content-between print-hidden">
                    <div class="col-sm-12 text-center ">
                        @if(!isset($input['process']))
                        <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden" onclick="printDiv('bill-print')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="position: absolute;top: 10px;left: 15px;"><i class="las la-print"></i> </button>
                        @endif
                        @php
                            $urldata = http_build_query($input) . "\n";
                            $ur = 'hr/employee/assessment/';
                        @endphp
                        <a href='{{ url("$ur?$urldata&export=excel")}}' target="_blank" class="btn btn-sm btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute; top: 10px; left: 50px;"><i class="fa fa-file-excel-o"></i></a>
                        <h1 style="font-size: 20pt!important;font-weight: bold;">{{$un}}</h1>
                        
                        <p style="font-weight: bold; font-size:13px;" >No of Employee: <b class="total-employee">{{count($data)}}</b> </p>
                        <br>
                    </div>
                    
                    <div class="col-sm-3 pr-0 print-hidden">
                        <div class="form-group has-float-label" >
                            <input type="text" class=" form-control" id="sssociateSearch" name="AssociateSearch" placeholder="Enter associate id/oracle id"  autocomplete="off"  />
                            <label for="sssociateSearch">Search Employee</label>
                        </div>
                    </div>
                    <div class="col-sm-2 print-hidden">
                    </div>
                    <div class="col-sm-2 print-hidden">
                        <div class="form-group has-float-label select-search-group">
                            <select name="assessment_type" class="form-control capitalize select-search" id="assessment_type">
                                <option selected="" value="yearly">Yearly</option>
                                <option value="half-year">Half Year</option>
                                <option value="quarter-year">Quarter Year</option>
                                <option value="range">Month Range</option>
                            </select>
                            <label for="assessment_type">Type</label>
                        </div>
                    </div>

                    <div class="col-sm-5 print-hidden">
                        <div id="yearly-section" class="assess_type">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" class="form-control"> 
                                        <label for="year"> Year </label>
                                    </div>
                                </div>
                                <div class="col-8"></div>
                            </div>
                        </div>
                        <div id="half-year-section" class="hide assess_type">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label select-search-group">
                                        <select name="half_year" class="form-control capitalize select-search" id="half_year">
                                            <option selected="" value="first_half">First Year</option>
                                            <option value="second_half">Second Year</option>
                                        </select>
                                        <label for="half_year">Half Year</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" class="form-control"> 
                                        <label for="year"> Year </label>
                                    </div>
                                </div>
                                <div class="col-4"></div>
                            </div>
                        </div>
                        <div id="quarter-year-section" class="hide assess_type">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label select-search-group">
                                        <select name="quarter_year" class="form-control capitalize select-search" id="quarter_year">
                                            <option selected="" value="first_quarter">First Quarter</option>
                                            <option value="second_quarter">Second Quarter</option>
                                            <option value="third_quarter">Third Quarter</option>
                                        </select>
                                        <label for="quarter_year">Quarter Year</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" class="form-control"> 
                                        <label for="year"> Year </label>
                                    </div>
                                </div>
                                <div class="col-4"></div>
                            </div>
                        </div>
                        <div id="range-section" class="hide assess_type">
                            <div class="row">
                                <div class="col-2 p-0">
                                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline ">
                                        <input id="custom" checked="checked" name="issue" type="radio" value="range" class="issue-type"> 
                                        <label for="custom">Range</label> 
                                        <br>
                                        <input id="doj" name="issue" type="radio" value="doj" class="issue-type"> 
                                        <label for="doj">DOJ</label>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="month" id="start_month" name="start_month" placeholder="Y" required="required" value="{{ date('Y-m') }}" autocomplete="off" class="form-control"> 
                                        <label for="start_month"> Start Month </label>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="month" id="end_month" name="end_month" placeholder="Y" required="required" value="{{ date('Y-m') }}" autocomplete="off" class="form-control"> 
                                        <label for="end_month"> End Month </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-sm-2 print-hidden">
                        <div class="form-group has-float-label" data-toggle="tooltip" data-placement="top" title="" data-original-title="Changing any value will replace of each employee!">
                            <input type="text" class="global-result form-control" id="global-result" name="global-result" value="" autocomplete="off"  />
                            <label for="global-result">Result</label>
                        </div> 
                    </div>--}}
                </div> 
                <div id="bill-print" style="height: 350px;overflow-y: auto;">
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
                        *{
                            font-size: 11px;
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
                    <div class="hide" style="text-align: center;">
                        <h1 style="font-size: 25pt!important;font-weight: bold;">{{$un}}</h1>
                        
                        <p style="font-weight: bold;" >Employee: <span class="total-employee">{{count($data)}}</span></p>
                        <br>
                        <br>
                    </div>
                             
                    <table id="assessment-table" class="table table-head table-hover" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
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
                                <th rowspan="2"  width="40" >
                                    <input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupAssessment(this)" id="check-all"  checked />
                                </th>
                            </tr>
                            <tr>
                                <th style="top:25px;">Date</th>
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
                                    @if($list->previous_status == 1)
                                    <td>
                                        <input id="comment_{{$list->associate_id}}" type="text" name="assessment['{{ $list->associate_id }}']['comment']" class="form-control" style="width:150px;margin:auto;height:25px;font-size: 11px;" >
                                    </td>
                                    
                                    <td>
                                        <input type="hidden" value="{{ date('Y-m', strtotime($list->as_doj)) }}" name="assessment['{{ $list->associate_id }}']['doj']">

                                        <input id="inc_{{$list->associate_id}}" type="hidden" class="form-control result-assessment" style="width:80px;margin:auto;height:25px;font-size: 11px;" value="" data-checked="1" >
                                        <select name="assessment['{{ $list->associate_id }}']['result']" class="form-control" id="feedback_{{ $list->associate_id }}">
                                            <option value=""> -Select- </option>
                                            <option value="A"> A </option>
                                            <option value="B"> B </option>
                                            <option value="C"> C </option>
                                            <option value="D"> D </option>
                                            <option value="F"> F </option>
                                        </select>
                                    </td>
                                    <td id="" style="text-align: center;">
                                        <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{$list->associate_id}}')" name="assessment[{{ $list->associate_id }}][status]" id="check_{{$list->associate_id}}" checked />
                                        
                                    </td>
                                    @else
                                    <td colspan="3">
                                        <p class="text-center red">Previous Assessment On Pending </p>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                        @if(count($data) > 0)
                            @if(!isset($input['process']))
                            <tfoot>
                                <tr>
                                    <td colspan="14" class="text-right" style="
                                    position: sticky;background: #fff;bottom: 0;z-index: 100;">
                                        <button id="submission-button" type="button" class="btn btn-primary submission-button" @if(isset($input['process']) && $input['process'] == 'disabled') disabled @endif> <i class="fa fa-save"></i> Proceed</button>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        @else
                            <tr><td colspan="15" class="text-center">No employee found!</td></tr>
                        @endif
                    </table>
                </div> 
            </form>

        </div>
    </div>
</div>
<script type="text/javascript">
    
</script>


