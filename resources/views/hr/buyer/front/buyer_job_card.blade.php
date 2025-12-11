<div class="row">

    @php
    $user  = auth()->user();
    $flagStatus = 0;
    $asStatus = emp_status_name($employee->as_status);
    $statusDate = $employee->as_status_date;
    if($statusDate != null && $employee->as_status != 1){
        $statusMonth = date('Ym', strtotime($employee->as_status_date));
        $requestMonth = date('Ym', strtotime($month));

        if($requestMonth > $statusMonth){
            $flagStatus = 1;
        }
    }
    @endphp
    <div class="col-3">

    </div>
</div>
<div class="iq-card">
    <div class="iq-card-header mb-0">
        <div class="row">
            <div class="col-3">
                <div class="action-section">
                    <h4 class="card-title capitalize inline">
                        <button type="button" onClick="printDiv('result-data-section')" class="btn view list_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Job Card">
                           <i class="fa fa-print"></i>
                        </button>

                    </h4>
                </div>
            </div>
            <div class="col-6 text-center">
              <h4 class="card-title capitalize inline">
                <b class="f-16" id="result-head">{{ date('F, Y', strtotime($month)) }} </b>

              </h4>
            </div>
            <div class="col-3">

            </div>
        </div>
    </div>
    <div class="iq-card-body p-0">
        <div class="result-data-section" id="result-data-section">
            <div id="html-2-pdfwrapper" class="col-sm-12" style="margin:0px auto;">

                <div class="page-header mb-0" id="brand-head" style="text-align: center;border-bottom:1px double #666;">
                    <h4 class="mb-0" style="margin: 4px 10px;">
                      {{ $unit[$employee->as_unit_id]['hr_unit_name'] }}
                    </h4>
                    <h5 class="mt-0" style="margin: 4px 10px;">Job Card Report</h5> <h5 style="margin: 4px 10px;">For the month of <b id="result-head" class="f-16">{{date('F, Y', strtotime($month))}} </b></h5>
                </div>

                <table class="table mb-0" style="width:100%;" cellpadding="5">
                    <tr>
                        <th style="width:40%; text-center:left;">
                           <p style="margin-left: 10px;">ID  # <b>{{ $employee->associate_id }}</b> </p>
                           <p style="margin-left: 10px;">Name : {{ $employee->as_name }}</p>
                           <p style="margin-left: 10px;">DOJ : {{ date("d-m-Y", strtotime($employee->as_doj)) }}</p>
                        </th>
                        <th style="width:40%; text-center:left;">
                            <p>Oracle ID : {{ $employee->as_oracle_code }} </p>
                            <p>Section : {{ $section[$employee->as_section_id]['hr_section_name'] }} </p>
                            <p>Designation : {{ $designation[$employee->as_designation_id]['hr_designation_name'] }} </p>
                        </th>
                        <th style=" text-center:left;">
                           <p>Total Present : {{$sum['p']}} </p>
                           <p>Total Absent : {{$sum['a']}}</p>

                           <p >Total OT : {{ numberToTimeClockFormat($sum['ot']) }}</p>

                        </th>
                    </tr>
                </table>
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;font-size:13px;display: block;overflow-x: auto;white-space: nowrap;" cellpadding="2" cellspacing="0" border="1" align="center">
                    <thead>
                        <tr>
                            <th width="10%">Date</th>
                            <th width="20%">Attendance Status</th>
                            <th width="10%">Floor</th>
                            <th width="8%">Line</th>
                            <th width="10%">Shift</th>
                            <th width="12%">In Time</th>
                            <th width="10%">Out Time</th>
                            <th width="10%">OT Hour</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($attdata as $key => $val)
                        @if($val)
                            <tr>
                                <td>
                                    {{ $key }}
                                    @if($key == $employee->as_doj)
                                        <span class="label label-success arrowed-right arrowed-in pull-right">Joined</span>
                                    @endif
                                    @if($key == $employee->as_status_date)
                                        @php
                                            $flag = '';
                                            if($employee->as_status == 0) {
                                                $flag = 'Delete';
                                            } else if($employee->as_status == 2) {
                                                $flag = 'Resign';
                                            } else if($employee->as_status == 3) {
                                                $flag = 'Terminate';
                                            } else if($employee->as_status == 4) {
                                                $flag = 'Suspend';
                                            } else if($employee->as_status == 5) {
                                                $flag = 'Left';
                                            }
                                        @endphp
                                        @if($flag != '')
                                        <span class="label label-warning arrowed-right arrowed-in pull-right">
                                            {{ $flag }}
                                        </span>
                                        @endif
                                    @endif
                                </td>
                                <td @if(isset($val->att_status) && $val->att_status == 'a') style="background: #ea9d99;color:#000;" @endif>
                                    @if(isset($val->att_status) && $val->att_status == 'h')
                                        {{$val->remarks}}
                                    @else
                                        <span >
                                            @if(isset($val->att_status))
                                                @if($val->att_status == 'p') Present
                                                @elseif($val->att_status == 'a') Absent
                                                @elseif($val->att_status == 'l')
                                                @else <span style="text-transform: uppercase;">{{$val->att_status}}</span>
                                                @endif
                                            @endif
                                        </span>
                                        @if(isset($val->remarks) && $val->remarks)
                                            @if($val->att_status == 'p' && $val->remarks == 'Weekend')
                                                - Weekend - General
                                            @else
                                                @if($val->att_status == 'l')
                                                    {{$val->remarks}} Leave
                                                @else
                                                    <span style="float:right">{{$val->remarks}}</span>
                                                @endif
                                            @endif
                                        @endif
                                    @endif
                                    @if(isset($val->late_status) && $val->late_status == 1)
                                        <span style="height: auto;float:right;" class="label label-warning pull-right">Late</span>
                                    @endif
                                </td>
                                @php

                                    $line_id = $val->line_id??'';
                                    $line_name = '';
                                    $floor_name = '';
                                    if($line_id != null){
                                        if(isset($line[$val->line_id])){
                                            $floor_id = $line[$val->line_id]['hr_line_floor_id'];
                                            $line_name = $line[$val->line_id]['hr_line_name'];

                                            if($floor_id != null){
                                                if(isset($floor[$floor_id])){
                                                    $floor_name = $floor[$floor_id]['hr_floor_name'];

                                                }
                                            }
                                        }
                                    }

                                @endphp
                                <td>{{$floor_name}}</td>
                                <td>{{$line_name}}</td>
                                <td>
                                    <!-- $sCode = '';
                                        if(isset($getShiftCodeData) && count($getShiftCodeData) > 0){
                                            $sCode = $getShiftCodeData[$val->hr_shift_code]??'';
                                        }
                                        if(isset($codeEmpFlag) && $codeEmpFlag == 1 && $sCode != ''){
                                            $start = date('H:i', strtotime($sCode->hr_shift_start_time));
                                            $shiftEndTime = \Carbon\Carbon::parse($key.' '.$sCode->hr_shift_end_time)->addMinutes($sCode->hr_shift_break_time)->format('H:i');
                                        }else{
                                            $start = date('H:i', strtotime($getShift[$key]->time->hr_shift_start_time));
                                            $shiftEndTime = \Carbon\Carbon::parse($key.' '.$getShift[$key]->time->hr_shift_end_time)->addMinutes($getShift[$key]->time->hr_shift_break_time)->format('H:i');
                                        }
                                        $end = date('H:i', strtotime($getShift[$key]->time->hr_shift_end_time));
                                        echo $start.' - '.$shiftEndTime; -->
                                    @php
                                        
                                        // safe getter for shift code key (works for object or array)
                                        $shiftCodeKey = data_get($val, 'hr_shift_code');

                                        // try get override shift (may be array keyed by code)
                                        $sCode = is_array($getShiftCodeData ?? null) && $shiftCodeKey
                                            ? ($getShiftCodeData[$shiftCodeKey] ?? null)
                                            : null;

                                        // decide source: sCode (employee override) or default getShift[$key]->time
                                        if (!empty($codeEmpFlag) && $codeEmpFlag == 1 && !empty($sCode)) {
                                            $source = $sCode;
                                        } else {
                                            $source = data_get($getShift[$key] ?? null, 'time', null);
                                        }

                                        // read raw values safely
                                        $startRaw = data_get($source, 'hr_shift_start_time');
                                        $endRaw   = data_get($source, 'hr_shift_end_time');
                                        $breakMin = (int) data_get($source, 'hr_shift_break_time', 0);

                                        // parse times with Carbon, using $key as date for end-time arithmetic (handles cross-midnight)
                                        $startDisplay = $startRaw ? \Carbon\Carbon::parse($startRaw)->format('H:i') : '-';
                                        $endDisplay = $endRaw ? \Carbon\Carbon::parse($key . ' ' . $endRaw)->addMinutes($breakMin)->format('H:i') : '-';

                                        echo $startDisplay . ' - ' . $endDisplay;
                                    

                                    @endphp
                                </td>
                                <td style="text-align: left;">
                                    @if(isset($val->in_time) && $val->in_time)
                                        {{date('H:i:s', strtotime($val->in_time))}}
                                    @else
                                    -
                                    @endif
                                </td>
                                <td style="text-align: left;">
                                    @if(isset($val->out_time) && $val->out_time)
                                        {{date('H:i:s', strtotime($val->out_time))}}
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>
                                    @if(isset($val->att_status) && ($val->att_status == 'a' || $val->att_status == 'l' || $val->att_status == 'h'))
                                    -
                                    @elseif(isset($val->ot_hour) && $employee->as_ot==1)
                                        {{numberToTimeClockFormat($val->ot_hour)}}
                                    @else
                                    -
                                    @endif
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td>
                                    {{ $key }}
                                    @if($key == $employee->as_doj)
                                        <span class="label label-success arrowed-right arrowed-in pull-right">Joined</span>
                                    @endif
                                    @if($key == $employee->as_status_date)
                                        @php
                                            $flag = '';
                                            if($employee->as_status === 0) {
                                                $flag = 'Delete';
                                            } else if($employee->as_status === 2) {
                                                $flag = 'Resign';
                                            } else if($employee->as_status === 3) {
                                                $flag = 'Terminate';
                                            } else if($employee->as_status === 4) {
                                                $flag = 'Suspend';
                                            } else if($employee->as_status === 5) {
                                                $flag = 'Left';
                                            }
                                        @endphp
                                        @if($flag != '')
                                        <span class="label label-warning arrowed-right arrowed-in pull-right">
                                            {{ $flag }}
                                        </span>
                                        @endif
                                    @endif
                                </td>
                                <td style="background: #ea9d99;color:#000;">A</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    @if($employee->as_ot==1)
                                        0:00
                                    @endif
                                </td>
                            </tr>

                        @endif
                        @endforeach
                    </tbody>

                    <tfoot style="border-top:2px double #999">
                        <input type="hidden" id="present" value="">
                        <input type="hidden" id="absent" value="">
                        <tr>
                            <th style="text-align:right">Total present</th>
                            <th>{{$sum['p']}}</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th style="text-align:right">Total Over Time</th>
                            <th>
                            @if($employee->as_ot==1)
                                {{numberToTimeClockFormat($sum['ot'])}}

                                <input type="hidden" id="ot" value="0">
                            @endif
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
