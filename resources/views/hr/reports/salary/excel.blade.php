<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            
            @php
                $formatHead = explode('_',$format);
                $headName = $input['salary_type']??'Salary';
                if(!isset($input['pay_status'])) {
                    $input['pay_status'] = 'all';
                }
            @endphp
            <div class="top_summery_section">
                
                <div class="page-header">
                    <h2 style="margin:4px 10px; font-weight: bold; text-align: center;">{{ $headName }} @if($input['report_format'] == 0) Details @else Summary @endif Report Report </h2>
                    <h4  style="text-align: center;">Month : {{ date('F Y', strtotime($input['year_month'])) }} </h4>
                </div>
                
                
            </div>
            <div class="content_list_section">
                @if($input['report_format'] == 0)
                    @foreach($uniqueGroup as $group => $employees)
                    
                    <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                        <thead style="font-weight: bold; font-size:14px; text-align: center;">
                            @if(count($employees) > 0)
                            <tr>
                                @php
                                    if($format == 'as_unit_id'){
                                        $head = 'Unit';
                                        $body = $unit[$group]['hr_unit_name']??'';
                                    }elseif($format == 'as_location'){
                                        $head = 'Location';
                                        $body = $location[$group]['hr_location_name']??'';
                                    }elseif($format == 'as_line_id'){
                                        $head = 'Line';
                                        $body = $line[$group]['hr_line_name']??'';
                                    }elseif($format == 'as_floor_id'){
                                        $head = 'Floor';
                                        $body = $floor[$group]['hr_floor_name']??'';
                                    }elseif($format == 'as_department_id'){
                                        $head = 'Department';
                                        $body = $department[$group]['hr_department_name']??'';
                                    }elseif($format == 'as_designation_id'){
                                        $head = 'Designation';
                                        $body = $designation[$group]['hr_designation_name']??'';
                                    }elseif($format == 'as_section_id'){
                                        $head = 'Section';
                                        $body = $section[$group]['hr_section_name']??'';
                                    }elseif($format == 'as_subsection_id'){
                                        $head = 'Sub Section';
                                        $body = $subSection[$group]['hr_subsec_name']??'';
                                    }else{
                                        $head = '';
                                    }
                                @endphp
                                @if($head != '')
                                <th style=" font-weight: bold; font-size:13px;" colspan="2">{{ $head }}</th>
                                <th style=" font-weight: bold; font-size:13px;" colspan="13">{{ $body }}</th>
                                @endif
                            </tr>
                            @endif
                            <tr>
                                <th style=" font-weight: bold; font-size:13px;">Sl</th>
                                <th style=" font-weight: bold; font-size:13px;">Oracle ID</th>
                                <th style=" font-weight: bold; font-size:13px;">Associate ID</th>
                                <th style=" font-weight: bold; font-size:13px;">Name</th>
                                <th style=" font-weight: bold; font-size:13px;">Gender</th>
                                <th style=" font-weight: bold; font-size:13px;">OT Status</th>
                                <th style=" font-weight: bold; font-size:13px;">Designation</th>
                                <th style=" font-weight: bold; font-size:13px;">Department</th>
                                <th style=" font-weight: bold; font-size:13px;">Section</th>
                                <th style=" font-weight: bold; font-size:13px;">Sub Section</th>
                                <th style=" font-weight: bold; font-size:13px;">DOJ</th>
                                <th style=" font-weight: bold; font-size:13px;">Status</th>
                                <th style=" font-weight: bold; font-size:13px;">EOJ Date</th>
                                <th style=" font-weight: bold; font-size:13px;">Gross</th>
                                <th style=" font-weight: bold; font-size:13px;">Basic</th>
                                <th style=" font-weight: bold; font-size:13px;">House Rent</th>
                                <th style=" font-weight: bold; font-size:13px;">Other Part</th>
                                <th style=" font-weight: bold; font-size:13px;">Present</th>
                                <th style=" font-weight: bold; font-size:13px;">Absent</th>
                                <th style=" font-weight: bold; font-size:13px;">Holiday</th>
                                <th style=" font-weight: bold; font-size:13px;">Total Leave</th>
                                <th style=" font-weight: bold; font-size:13px;">Casual Leave</th>
                                <th style=" font-weight: bold; font-size:13px;">Sick Leave</th>
                                <th style=" font-weight: bold; font-size:13px;">Earn Leave</th>
                                <th style=" font-weight: bold; font-size:13px;">Special Leave</th>
                                <th style=" font-weight: bold; font-size:13px;">Salary/Wages</th>
                                <th style=" font-weight: bold; font-size:13px;">OT Hour</th>
                                <th style=" font-weight: bold; font-size:13px;">OT Amount</th>
                                <th style=" font-weight: bold; font-size:13px;">Increment Adjustment</th>
                                <th style=" font-weight: bold; font-size:13px;">Bonus Adjustment</th>
                                <th style=" font-weight: bold; font-size:13px;">Attendance Bonus</th>
                                <th style=" font-weight: bold; font-size:13px;">Salary advance</th>
                                <th style=" font-weight: bold; font-size:13px;">Production Bonus</th>
                                <th style=" font-weight: bold; font-size:13px;">Tiffin Bill</th>
                                <th style=" font-weight: bold; font-size:13px;">Night Bill</th>
                                <th style=" font-weight: bold; font-size:13px;">Dinner Bill</th>
                                <th style=" font-weight: bold; font-size:13px;">Iftar Bill</th>
                                <th style=" font-weight: bold; font-size:13px;">Total Deduct</th>
                                <th style=" font-weight: bold; font-size:13px;">Payable Salary</th>
                                @if($input['pay_status'] == 'all' || ($input['pay_status'] != 'cash' && $input['pay_status'] != null))
                                <th style=" font-weight: bold; font-size:13px;">Bank Amount</th>
                                <th style=" font-weight: bold; font-size:13px;">Tax Amount</th>
                                @endif
                                @if($input['pay_status'] == 'all' || $input['pay_status'] == 'cash')
                                <th style=" font-weight: bold; font-size:13px;">Cash Amount</th>
                                @endif
                                
                                <th style=" font-weight: bold; font-size:13px;">Stamp Amount</th>
                                <th style=" font-weight: bold; font-size:13px;">Net Pay</th>
                                <th style=" font-weight: bold; font-size:13px;">Payment Method</th>
                                <th style=" font-weight: bold; font-size:13px;">Account No.</th>
                                <th style=" font-weight: bold; font-size:13px;">Location</th>
                                <th style=" font-weight: bold; font-size:13px;">Working Day</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $i = 0; $otHourSum=0; $salarySum=0; $month = $input['year_month']; @endphp
                        @if(count($employees) > 0)
                            @foreach($employees as $employee)
                                @php
                                    $designationName = $designation[$employee->as_designation_id]['hr_designation_name']??'';
                                    $otHour = ($employee->ot_hour);
                                    $otAmount = ((float)($employee->ot_rate) * $employee->ot_hour);
                                    $otAmount = number_format((float)$otAmount, 2, '.', '');
                                    $leaveType = $leave_type[$employee->as_id]??'';
                                @endphp
                                @if($head == '')
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    
                                    <td>{{ $employee->as_oracle_code }}</td>
                                    <td>{{ $employee->as_id }}</td>
                                    <td>
                                        <b>{{ $employee->as_name }}</b>
                                    </td>
                                    <td>{{ $employee->as_gender??'' }}</td>
                                    <td>{{ $employee->ot_status == 1?'OT':'Non OT'}}</td>
                                    <td>{{ $designationName }}</td>

                                    <td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
                                    <td>{{ $section[$employee->as_section_id]['hr_section_name']??'' }}</td>
                                    <td>{{ $subSection[$employee->as_subsection_id]['hr_subsec_name']??'' }}</td>
                                    <td>{{ date('m/d/Y', strtotime($employee->as_doj)) }}</td>
                                    <td>{{ emp_status_name($employee->emp_status) }}</td>
                                    <td>
                                        @if($employee->emp_status != 1 && $employee->as_status_date != '')
                                            {{ date('m/d/Y', strtotime($employee->as_status_date)) }}
                                        @endif
                                    </td>
                                    <td>{{ $employee->gross }}</td>
                                    <td>{{ $employee->basic }}</td>
                                    <td>{{ $employee->house }}</td>
                                    <td>{{ ($employee->medical + $employee->transport + $employee->food) }}</td>
                                    <td>{{ $employee->present }}</td>
                                    <td>{{ $employee->absent }}</td>
                                    <td>{{ $employee->holiday }}</td>
                                    <td>{{ $employee->leave }}</td>
                                    <td>{{ $leaveType['casual']??0 }}</td>
                                    <td>{{ $leaveType['sick']??0 }}</td>
                                    <td>{{ $leaveType['earn']??0 }}</td>
                                    <td>{{ $leaveType['special']??0 }}</td>
                                    <td>{{ $employee->salary_payable }}</td>
                                    <td><b>{{ number_format($otHour,2) }}</b></td>
                                    <td><b>{{ $otAmount }}</b></td>
                                    <td>
                                        @if(isset($salaryAdjust[$employee->as_id][3]))
                                        {{ number_format($salaryAdjust[$employee->as_id][3]->sum, 2) }}
                                        @else
                                        0
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($salaryAdjust[$employee->as_id][4]))
                                        {{ number_format($salaryAdjust[$employee->as_id][4]->sum, 2) }}
                                        @else
                                        0
                                        @endif
                                    </td>
                                    <td>{{ $employee->attendance_bonus }}</td>
                                    <td>{{ $employee->partial_amount??0 }}</td>
                                    <td>{{ ($employee->production_bonus+$employee->incentive_adjust) }}</td>
                                    <td>{{ $employee->tiffin_adjust }}</td>
                                    <td>{{ $employee->night_adjust }}</td>
                                    <td>{{ $employee->dinner_adjust }}</td>
                                    <td>{{ $employee->iftar_adjust }}</td>
                                    <td>{{ $employee->others_deduct+ $employee->food_deduct}}</td>
                                    <td>
                                        @php $totalPay = $employee->total_payable + $employee->stamp; @endphp
                                        {{ ($totalPay) }}
                                    </td>   
                                    @if($input['pay_status'] == 'all' || ($input['pay_status'] != 'cash' && $input['pay_status'] != null))
                                    <td>{{ ($employee->bank_payable) }}</td>
                                    <td>{{ ($employee->tds) }}</td>
                                    @endif
                                    @if($input['pay_status'] == 'all' || $input['pay_status'] == 'cash')
                                    <td>{{ ($employee->cash_payable + $employee->stamp) }}</td>
                                    @endif
                                    <td>{{ ($employee->stamp) }}</td>
                                    
                                    <td>
                                        @php
                                            if($input['pay_status'] == 'cash'){
                                                $totalNet = $employee->cash_payable;
                                            }else{
                                                $totalNet = $employee->total_payable - $employee->tds;
                                            }
                                        @endphp
                                        {{ ($totalNet) }}
                                    </td>
                                    <td>
                                        @if($employee->pay_status == 1)
                                            Cash
                                        @elseif($employee->pay_status == 2)
                                            {{ $employee->pay_type }}
                                        @else
                                            {{ $employee->pay_type }} &amp; Cash
                                        @endif
                                    </td>
                                    <td>
                                        @if($employee->pay_status == 2)
                                            <b>{{ ($employee->bank_payable > 0)?$employee->bank_no:'' }}</b>
                                        @elseif($employee->pay_status == 3)
                                            <b>{{ ($employee->bank_payable > 0)?$employee->bank_no:'' }}</b>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $location[$employee->as_location]['hr_location_name']??'' }}
                                    </td>
                                    <td>
                                        {{ ($employee->present + $employee->absent + $employee->leave) }}
                                    </td>
                                </tr>
                                @else
                                @if($group == $employee->$format)
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $employee->as_oracle_code }}</td>
                                    <td>{{ $employee->as_id }}</td>
                                    <td>
                                        <b>{{ $employee->as_name }}</b>
                                    </td>
                                    <td>{{ $employee->as_gender??'' }}</td>
                                    <td>{{ $employee->ot_status == 1?'OT':'Non OT'}}</td>
                                    <td>{{ $designationName }}</td>

                                    <td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
                                    <td>{{ $section[$employee->as_section_id]['hr_section_name']??'' }}</td>
                                    <td>{{ $subSection[$employee->as_subsection_id]['hr_subsec_name']??'' }}</td>
                                    <td>{{ date('m/d/Y', strtotime($employee->as_doj)) }}</td>
                                    <td>{{ emp_status_name($employee->emp_status) }}</td>
                                    <td>
                                        @if($employee->emp_status != 1 && isset($employee->as_status_date) && $employee->as_status_date != '')
                                            {{ date('m/d/Y', strtotime($employee->as_status_date)) }}
                                        @endif
                                    </td>
                                    <td>{{ $employee->gross }}</td>
                                    <td>{{ $employee->basic }}</td>
                                    <td>{{ $employee->house }}</td>
                                    <td>{{ ($employee->medical + $employee->transport + $employee->food) }}</td>
                                    <td>{{ $employee->present }}</td>
                                    <td>{{ $employee->absent }}</td>
                                    <td>{{ $employee->holiday }}</td>
                                    <td>{{ $employee->leave }}</td>
                                    <td>{{ $leaveType['casual']??0 }}</td>
                                    <td>{{ $leaveType['sick']??0 }}</td>
                                    <td>{{ $leaveType['earn']??0 }}</td>
                                    <td>{{ $leaveType['special']??0 }}</td>
                                    <td>{{ $employee->salary_payable }}</td>
                                    <td><b>{{ number_format($otHour,2) }}</b></td>
                                    <td><b>{{ $otAmount }}</b></td>
                                    <td>
                                        @if(isset($salaryAdjust[$employee->as_id][3]))
                                        {{ number_format($salaryAdjust[$employee->as_id][3]->sum, 2) }}
                                        @else
                                        0
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($salaryAdjust[$employee->as_id][4]))
                                        {{ number_format($salaryAdjust[$employee->as_id][4]->sum, 2) }}
                                        @else
                                        0
                                        @endif
                                    </td>
                                    <td>{{ $employee->attendance_bonus }}</td>
                                    <td>{{ $employee->partial_amount??0 }}</td>
                                    <td>
                                        @php
                                            $incentiveAdjust = $employee->incentive_adjust??0;
                                        @endphp
                                        {{ ($employee->production_bonus+$incentiveAdjust) }}
                                    </td>
                                    <td>{{ $employee->tiffin_adjust??0 }}</td>
                                    <td>{{ $employee->night_adjust??0 }}</td>
                                    <td>{{ $employee->dinner_adjust??0 }}</td>
                                    <td>{{ $employee->iftar_adjust??0 }}</td>
                                    <td>{{ $employee->others_deduct+ $employee->food_deduct}}</td>
                                    <td>
                                        @php $totalPay = $employee->total_payable + $employee->stamp; @endphp
                                        {{ ($totalPay) }}
                                    </td>   
                                    @if($input['pay_status'] == 'all' || ($input['pay_status'] != 'cash' && $input['pay_status'] != null))
                                    <td>{{ ($employee->bank_payable) }}</td>
                                    <td>{{ ($employee->tds) }}</td>
                                    @endif
                                    @if($input['pay_status'] == 'all' || $input['pay_status'] == 'cash')
                                    <td>{{ ($employee->cash_payable) }}</td>
                                    @endif
                                    <td>{{ ($employee->stamp) }}</td>
                                    <td>
                                        @php
                                            if($input['pay_status'] == 'cash'){
                                                $totalNet = $employee->cash_payable;
                                            }else{
                                                $totalNet = $employee->total_payable - $employee->tds;
                                            }
                                        @endphp
                                        {{ ($totalNet) }}
                                    </td>
                                    <td>
                                        @if($employee->pay_status == 1)
                                            Cash
                                        @elseif($employee->pay_status == 2)
                                            {{ $employee->pay_type }}
                                        @else
                                            {{ $employee->pay_type }} &amp; Cash
                                        @endif
                                    </td>
                                    <td>
                                        @if($employee->pay_status == 2)
                                            <b>{{ ($employee->bank_payable > 0)?$employee->bank_no:'' }}</b>
                                        @elseif($employee->pay_status == 3)
                                            <b>{{ ($employee->bank_payable > 0)?$employee->bank_no:'' }}</b>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $location[$employee->as_location]['hr_location_name']??'' }}
                                    </td>
                                    <td>
                                        {{ ($employee->present + $employee->absent + $employee->leave) }}
                                    </td>
                                </tr>
                                @endif
                                @endif
                            @endforeach
                        @else
                            <tr>
                                @if($input['pay_status'] == 'cash')
                                <td colspan="32" class="text-center">No Employee Found!</td>
                                @elseif($input['pay_status'] != 'cash' && $input['pay_status'] != 'all')
                                <td colspan="32" class="text-center">No Employee Found!</td>
                                @else
                                <td colspan="32" class="text-center">No Employee Found!</td>
                                @endif
                            </tr>
                        @endif
                        </tbody>
                        
                    </table>
                    @endforeach
                @elseif(($input['report_format'] == 1 && $format != null))
                    @php
                        if($format == 'as_unit_id'){
                            $head = 'Unit';
                        }elseif($format == 'as_line_id'){
                            $head = 'Line';
                        }elseif($format == 'as_floor_id'){
                            $head = 'Floor';
                        }elseif($format == 'as_department_id'){
                            $head = 'Department';
                        }elseif($format == 'as_designation_id'){
                            $head = 'Designation';
                        }elseif($format == 'as_section_id'){
                            $head = 'Section';
                        }elseif($format == 'as_subsection_id'){
                            $head = 'Sub Section';
                        }else{
                            $head = '';
                        }
                    @endphp
                    <table class="table table-bordered table-hover table-head" border="1" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" cellpadding="5">
                        <!-- custom design for all-->
                        @if($input['pay_status'] == 'all')
                            <thead>
                                <tr class="text-center">
                                    <th>SL.</th>
                                    <th> {{ $head }} Name</th>
                                    <th>Non OT</th>
                                    <th>OT</th>
                                    <th>Total</th>
                                    <th>OT Hour</th>
                                    <th>Advance Salary</th>
                                    <th>Payable Salary</th>
                                    <th>Salary</th>
                                    <th>Wages</th>
                                    <th>OT Amount</th>
                                    <th>Other Adjust</th>
                                    <th>Food Deduct</th>
                                    <th>Other Deduct</th>
                                    <th>stamp</th>
                                    <th>Net Pay Amount</th>
                                    <th>Cash</th>
                                    <th>Bank</th>
                                    <th>Tax</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i=0; $tNonOt = 0; $tOt = 0; $totalOtSalary =0; $totalNonOtSalary =0; $totalGroupSalary = 0; @endphp
                                @if(count($uniqueGroup) > 0)
                                @foreach($uniqueGroup as $group => $groupSal)
                                
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>
                                        @php
                                            if($format == 'as_unit_id'){
                                                $body = $unit[$group]['hr_unit_name']??'';
                                            }elseif($format == 'as_line_id'){
                                                $body = $line[$group]['hr_line_name']??'';
                                                
                                            }elseif($format == 'as_floor_id'){
                                                $body = $floor[$group]['hr_floor_name']??'';
                                                
                                            }elseif($format == 'as_department_id'){
                                                $body = $department[$group]['hr_department_name']??'';
                                                
                                            }elseif($format == 'as_designation_id'){
                                                $body = $designation[$group]['hr_designation_name']??'';
                                                
                                            }elseif($format == 'as_section_id'){
                                                $depId = $section[$group]['hr_section_department_id']??'';
                                                $seDeName = $department[$depId]['hr_department_name']??'';
                                                $seName = $section[$group]['hr_section_name']??'';
                                                $body = $seDeName.' - '.$seName;
                                                
                                            }elseif($format == 'as_subsection_id'){
                                                $body = $subSection[$group]['hr_subsec_name']??'';
                                                
                                            }else{
                                                $body = 'N/A';
                                            }
                                        @endphp
                                        {{ ($body == null)?'N/A':$body }}
                                    </td>
                                    <td style="text-align: center;">
                                        {{ $groupSal->nonot }}
                                    </td>
                                    <td style="text-align: center;">
                                        {{ $groupSal->ot }}
                                    </td>
                                    <td style="text-align: center;">
                                        {{ $groupSal->nonot + $groupSal->ot }}
                                        
                                    </td>
                                    <td class="text-right">
                                        {{ numberToTimeClockFormat($groupSal->otHour) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->advanceAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->totalPayable+$groupSal->stamp+$groupSal->foodAmount+$groupSal->deductAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->nonotAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->otAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->otHourAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->adjustAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->foodAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->deductAmount)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->stamp)) }}
                                    </td>

                                    <td class="text-right">
                                        {{ (round($groupSal->totalPayable)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->cashPayable)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->bankPayable)) }}
                                    </td>
                                    <td class="text-right">
                                        {{ (round($groupSal->tds)) }}
                                    </td>
                                    
                                </tr>
                                @endforeach
                                <tr>
                                    <td></td>
                                    <td class="text-center fwb" style="font-weight: bold; font-size:13px;"> Total </td>
                                    <td class="text-center fwb" style="font-weight: bold; font-size:13px;">{{ $summary->totalNonot }}</td>
                                    <td class="text-center fwb" style="font-weight: bold; font-size:13px;">{{ $summary->totalOt }}</td>
                                    <td class="text-center fwb" style="font-weight: bold; font-size:13px;">{{ $summary->totalEmployees }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ numberToTimeClockFormat(round($summary->totalOtHour,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalAdvanceAmount,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalSalary + $summary->totalStamp + $summary->totalFood + $summary->totalDeduct,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalNonotAmount,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalOtAmount,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalOTHourAmount,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalAdjust,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalFood,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalDeduct,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalStamp,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalSalary,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalCashSalary,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalBankSalary,2)) }}</td>
                                    <td class="text-right fwb" style="font-weight: bold; font-size:13px;">{{ (round($summary->totalTax,2)) }}</td>
                                    
                                </tr>
                                
                                @else
                                <tr>
                                    <td colspan="17" class="text-center">No Data Found!</td>
                                </tr>
                                @endif
                            </tbody>
                        
                        @endif
                        
                    </table>
                @endif
            </div>
            
        </div>

        {{-- modal --}}
        
    </div>
</div>
