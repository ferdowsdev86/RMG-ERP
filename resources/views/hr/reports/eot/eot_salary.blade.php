<button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('salary-print')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i></button>
<div id="salary-print">
    <style>
        @media print {
            
            .pagebreak {
                page-break-before: always !important;
            }
            .disburse-button{
                display: none;
            }
        }
    </style>
    @php
        $loc_count = 0;
        $total_emp = 0;
        $total_sal = 0;
        $salmonth = date_to_bn_month($input['year_month']);
        $month = date('m', strtotime($input['year_month'].'-01'));
        $year = date('Y', strtotime($input['year_month'].'-01'));
        $totalPayable = 0;
        $attendanceBonus = 0;
        $sl = 0;
    @endphp

    @php $pageno = 0; $tEmp = 0; $tStamp = 0; $tBonus = 0;@endphp
    @foreach($salaryList as $u => $unitList)
        <!-- location loop -->
        @foreach($unitList as $l => $locList)
            <!-- perage 10 employee -->
            @foreach($locList as $key => $page)
                @php ++$pageno; @endphp
                <table class="table" style="width:100%;border-bottom:1px solid #ccc;margin-bottom:0;font-size:12px;color:lightseagreen;text-align:left" cellpadding="5">
                    <tr>
                        <td style="width:14%">
                            <p style="margin:0;padding: 0"><strong>লোকেশনঃ </strong>
                                {{ $location[$l]['hr_location_name']??'' }}
                            </p>
                            <p style="margin:0;padding: 0">
                                @if(isset($input['subSection']) && !empty($input['subSection']))
                                    <strong>সাব-সেকশন:</strong> {{ $subSection[$input['subSection']]['hr_subsec_name_bn']??'' }}
                                @elseif(isset($input['section']) && !empty($input['section']))
                                    <strong>সেকশন: </strong> {{ $section[$input['section']]['hr_section_name_bn']??'' }}
                                @elseif(isset($input['department']) && !empty($input['department']))
                                    <strong>ডিপার্টমেন্ট: </strong> {{ $department[$input['department']]['hr_department_name_bn']??'' }}
                                @elseif(isset($input['area']) && !empty($input['area']))
                                    <strong>এরিয়া: </strong> {{ $area[$input['area']]['hr_area_name_bn']??'' }}
                                @endif
                            </p>
                            
                            @if(isset($input['perpage']) && $input['perpage'] > 1)
                            <p style="margin:0;padding: 0"><strong>&nbsp;পৃষ্ঠা নংঃ </strong>
                                {{eng_to_bn($pageno)}}
                            </p>
                            @endif
                        </td>
                        
                        <td>
                            <h3 style="margin:4px 10px;text-align:center;font-weight:600;font-size:14px;">
                                {{ $unit[$u]['hr_unit_name_bn']??'' }}
                            </h3>
                            <h5 style="margin:4px 10px;text-align:center;font-weight:600;font-size:11px;">
                                অতিরিক্ত সময়ের মজুরী
                            
                                <br/>
                                মাসঃ {{ $salmonth }}
                                
                            </h5>
                        </td>
                        <td width="0%"> &nbsp;</td>
                        <td style="width:30%" style="text-align: right;">
                            @if(isset($input['floor_id']) && $input['floor_id'] != null)
                            <p style="margin:0;padding: 0;">
                                <strong>ফ্লোর নংঃ
                                    {{ $floor[$input['floor_id']]['hr_floor_name_bn']??'' }}
                                </strong>
                            </p>
                            @endif
                            @if(isset($input['perpage']) && $input['perpage'] > 0)
                            <p style="margin:0;padding: 0;text-align: right;">
                                সর্বমোট টাকার পরিমানঃ <span style="color:hotpink" >{{eng_to_bn(bn_money(collect($page)->sum('total_payable')))}}</span>
                            </p>
                            
                            <p style="margin:0;padding: 0;text-align: right;">
                                মোট কর্মী/কর্মচারীঃ <span style="color:hotpink" >{{ eng_to_bn(collect($page)->count()) }}</span>
                            </p>
                            @endif
                        </td>
                    </tr>
                </table>
                
                <table class="table" style="width:100%;border:1px solid #ccc; font-size:12px !important; color: #2A86FF"  cellpadding="2" cellspacing="0" border="1" align="center"> 
                    <thead>
                        <tr style="color:hotpink">
                            <th style="color:lightseagreen">ক্রমিক নং</th>
                            <th width="180" style="width: 225px;">কর্মী/কর্মচারীদের নাম
                                <br/> ও যোগদানের তারিখ</th>
                            <th>আই ডি নং</th>
                            <th>মাসিক বেতন/মজুরী</th>
                            <th width="250">মোট দেয় টাকার পরিমান</th>
                            <th>সর্বমোট টাকার পরিমান</th>
                            <th width="80">দস্তখত</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($page as $key => $emp)
                            <tr>
                                @php
                                    $empBanglaName = $empBangla[$emp->as_id]??'';
                                    ++$sl;
                                @endphp
                                <td style="text-align: center;">{{ eng_to_bn($sl) }}</td>
                                <td>
                                    <p style="margin:0;padding:0;">{{ $empBanglaName }}</p>
                                    <p style="margin:0;padding:0;">
                                        {{ !empty($emp->as_doj)?(eng_to_bn(date('d-m-Y', strtotime($emp->as_doj)))):'' }}
                                        ( {{$designation[$emp->as_designation_id]['hr_designation_name_bn']}} )
                                        
                                    </p>
                                </td>
                                <td>
                                    <p style="font-size:14px;margin:0;padding:0;color:blueviolet">
                                        {{ $emp->as_id }}
                                    </p>
                                    <p style="font-size:11px;margin:0;padding:0;color:blueviolet">
                                        {{ $emp->as_oracle_code }}
                                    </p>
                                    
                                </td>
                                <td>
                                    <p style="margin:0;padding:0;text-align: center;">
                                        {{ eng_to_bn($emp->gross) }}
                                        
                                    </p>
                                </td>
                                @php
                                    $otHour = numberToTimeClockFormat($emp->ot_hour);
                                    $ot = ((float)($emp->ot_rate) * $emp->ot_hour);
                                    $ot = number_format((float)$ot, 2, '.', '');
                                    $totalPayable = $totalPayable + $emp->total_payable;
                                @endphp
                                <td>
                                    
                                    <p style="margin:0;padding:0">

                                        <span style="text-align: left; width: 65%; float: left;  white-space: wrap;">অতিরিক্ত সময়ের কাজের মজুরী </span>
                                        <span style="text-align: right;width: 5%; float: left;white-space: wrap;color: hotpink;">=</span>
                                        <span style="text-align: right;width: 30%; float: right;  white-space: wrap;">
                                            <font style="color:hotpink">{{ eng_to_bn(number_format($ot,2)) }}</font>
                                        </span>
                                    </p>
                                    <p style="margin:0;padding:0">
                                        <span style="text-align: left; width: 65%; float: left;  white-space: wrap;">অতিরিক্ত কাজের মজুরী হার </span>
                                        <span style="text-align: right;width: 5%; float: left;white-space: wrap;color: hotpink;">=</span>
                                        <span style="text-align: right;width: 30%; float: right;  white-space: wrap;">
                                            <font style="color:hotpink">{{ eng_to_bn(number_format($emp->ot_rate,2)) }} </font>
                                        </span>
                                    </p>
                                    <p style="margin:0;padding:0">
                                        @if($emp->ot_status>0)
                                        <span style="text-align: right;width: 100%; float: right;  white-space: wrap;">
                                            <font style="color:hotpink"> ({{ $emp->ot_status==1?eng_to_bn($otHour):eng_to_bn('00') }}  ঘন্টা)</font>
                                        </span>
                                        @endif
                                    </p>
                                </td>
                                <td style="text-align: center;">
                                    
                                    {{ eng_to_bn(bn_money($emp->total_payable)) }}
                                    
                                </td>
                                <td></td>
                            </tr>
                            
                        @endforeach

                    </tbody>
                </table>
                <div class="page-break page-break-{{$pageno}}">
                <style type="text/css">
                    .page-break-{{$pageno}}{
                        page-break-after: always; !important;
                    }
                </style>    
                </div>
            @endforeach
        @endforeach
    @endforeach
    <style type="text/css">
        .page-break-{{$pageno}}{
            page-break-after: avoid; !important;
        }
    </style> 
    <!-- <div id="unit-info">
        <table class="table" style="width:100%;border-bottom:1px solid #ccc;margin-bottom:0;font-size:12px;color:lightseagreen;text-align:left" cellpadding="5">
            <tr>
                <td style="width:25%">
                    <p style="margin:0;padding: 0"><strong>মোট কর্মী/কর্মচারীঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalEmployees)) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong>স্ট্যাম্প বাবদঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalStamp)) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong>অতিরিক্ত কাজের সময়: </strong>
                        {{ eng_to_bn(numberToTimeClockFormat($sum->totalOtHour)) }}
                    </p>
                </td>
                <td style="width:25%;">
                    <p style="margin:0;padding: 0"><strong>সর্বমোট বেতন/মজুরী: </strong>
                        {{ eng_to_bn(bn_money($sum->tSalaryPayable)) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong>অতিরিক্ত কাজের মজুরী: </strong>
                        {{ eng_to_bn(bn_money(round($sum->totalOTHourAmount))) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong> উপস্থিত বোনাস: </strong>
                        {{ eng_to_bn(bn_money($sum->totalAttBonus)) }}
                    </p>
                </td>
                
                @php
                    $fraction = ($sum->totalSalary + $sum->totalAdvanceAmount) - ($sum->tSalaryPayable + round($sum->totalOTHourAmount) + $sum->totalAttBonus);
                    $fraction = $fraction<0?0:$fraction;
                    $fraction = number_format((float)$fraction, 2, '.', '');
                    
                @endphp
                @if($fraction > 0 || $sum->totalAdvanceAmount > 0)
                <td style="width:19%;">
                    <p style="margin:0;padding: 0"><strong> অগ্রিম সমন্বয়: </strong>
                        {{ eng_to_bn(bn_money($sum->totalAdvanceAmount)) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong>অন্যান্য সমন্বয়: </strong>
                        {{ eng_to_bn(bn_money($fraction)) }}
                    </p>
                </td>
                @endif
                <td style="width:25%; text-align:right;">
                    <p style="margin:0;padding: 0"><strong>সর্বমোট টাকার পরিমানঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalSalary)) }}
                    </p>
                </td>
                
            </tr>
        </table>
    </div> -->
</div>
