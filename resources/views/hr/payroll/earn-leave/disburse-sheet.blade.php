
<button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('el-print')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i> </button>
<div id="el-print">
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
        $elYear = eng_to_bn($input['year']);
        $year = date('Y', strtotime($input['year'].'-01-01'));
        $preYear = date('Y', strtotime('-1 year', strtotime($year.'-01-01')));
        $totalPayable = 0;
        $sl = 0;
    @endphp

    @php $pageno = 0; $tEmp = 0; $tStamp = 0;@endphp
    @foreach($elList as $u => $unitList)
        <!-- location loop -->
        @foreach($unitList as $l => $locList)
            <!-- perage 10 employee -->
            @foreach($locList as $key => $page)
                @php ++$pageno; @endphp
                <table class="table" style="width:100%;border-bottom:1px solid #ccc;margin-bottom:0;font-size:12px;color:lightseagreen;text-align:left" cellpadding="5">
                    <tr>
                        <td style="width:30%">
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
                                অর্জিত ছুটির ভাতা মজুরী
                            
                                <br/>
                                সময়কাল: {{ eng_to_bn($preYear) }} হইতে {{ eng_to_bn($elYear) }}
                                @if(isset($input['pay_status']) && $input['pay_status'] != null)
                                    @if($input['pay_status'] == 'cash')
                                    - ক্যাশ পে
                                    @else
                                    - ব্যাংক পে
                                    @endif
                                @endif
                            </h5>
                        </td>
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
                            <th width="180" style="width: 225px;">কর্মী/কর্মচারীদের বিস্তারিত</th>
                            <th>আই ডি নং, বিভাগ/উপ বিভাগ </th>
                            <th>মাসিক বেতন/মজুরী</th>
                            <th width="100">অর্জিত ছুটি (দিন)</th>
                            <th width="100">ভোগকৃত ছুটির পরিমাণ (দিন) </th>
                            <th width="100">অবশিষ্ট ছুটির পরিমাণ (দিন)</th>
                            <th width="100">প্র্রদের ছুটির পরিমাণ (দিন)</th>
                            <th>প্র্রাপ্ত টাকার পরিমাণ </th>
                            <th width="80">দস্তখত</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($page as $key => $emp)
                            <tr>
                                @php
                                    $empBanglaName = $empBangla[$emp->associate_id]??'';
                                    ++$sl;
                                @endphp
                                <td style="text-align: center;">{{ eng_to_bn($sl) }}</td>
                                <td>
                                    <p style="margin:0;padding:0;">{{ $empBanglaName }}</p>
                                    <p style="margin:0;padding:0;">{{ !empty($emp->as_doj)?(eng_to_bn(date('d-m-Y', strtotime($emp->as_doj)))):'' }}</p>
                                    <p style="margin:0;padding:0;">
                                        {{$designation[$emp->as_designation_id]['hr_designation_name_bn']}}
                                        {{-- @if($emp->ot_status == 0)
                                        - {{ $getSection[$emp->as_section_id]['hr_section_name_bn']??''}}
                                        @endif  --}}
                                    </p>
                                    {{-- <p style="margin:0;padding:0;color:hotpink">মূল বেতন+বাড়ি ভাড়া+চিকিৎসা+যাতায়াত+খাদ্য </p>
                                    <p style="margin:0;padding:0;">
                                        {{ eng_to_bn($emp->basic.'+'.$emp->house.'+'.$emp->medical.'+'.$emp->transport.'+'.$emp->food) }}
                                    </p>
                                    <p style="margin:0;padding:0;color:hotpink">
                                       {{ $elYear}}
                                    </p> --}}
                                </td>
                                <td>
                                    <p style="font-size:14px;margin:0;padding:0;color:blueviolet">
                                        {{ $emp->associate_id }}
                                    </p>
                                    {{-- পূর্বের আইডিঃ  --}}
                                    {{-- <p style="font-size:11px;margin:0;padding:0;color:blueviolet">
                                        {{ $emp->as_oracle_code }}
                                    </p> --}}
                                    <p style="margin:0;padding:0;">
                                        {{$department[$emp->as_department_id]['hr_department_name_bn'] ?? ''}} / 
                                        {{ $section[$emp->as_section_id]['hr_section_name_bn']??''}}
                                        {{-- @if($emp->ot_status == 0)
                                        - {{ $getSection[$emp->as_section_id]['hr_section_name_bn']??''}}
                                        @endif  --}}
                                    </p>
                                    {{-- @if(isset($designation[$emp->as_designation_id]))
                                        @if($designation[$emp->as_designation_id]['hr_designation_grade'] > 0 || $designation[$emp->as_designation_id]['hr_designation_grade'] != null)
                                        <p style="margin:0;padding:0">গ্রেডঃ {{ eng_to_bn($designation[$emp->as_designation_id]['hr_designation_grade'])}}</p>
                                        @endif
                                    @endif --}}
                                </td>
                                <td>
                                    <p style="margin:0;padding:0;text-align: center;">
                                        {{ eng_to_bn($emp->gross) }}
                                        
                                    </p>
                                </td>
                                <td>
                                    <p style="margin:0;padding:0">
                                        <span style="text-align: left; width: 55%; float: left;  white-space: wrap;"> {{ eng_to_bn($preYear) }} 
                                        </span>
                                        <span style ="text-align: right;width: 5%; float: left;white-space: wrap;color: hotpink;">=
                                        </span>
                                        <span style="text-align: right;width: 40%; float: right;  white-space: wrap;">
                                            <font style="color:hotpink;" > {{ eng_to_bn($emp->previous_earn) }}</font>
                                        </span>

                                    </p>
                                    <p style="margin:0;padding:0">
                                        <span style="text-align: left; width: 55%; float: left;  white-space: wrap;"> {{ eng_to_bn($year) }} 
                                        </span>
                                        <span style ="text-align: right;width: 5%; float: left;white-space: wrap;color: hotpink;">=
                                        </span>
                                        <span style="text-align: right;width: 40%; float: right;  white-space: wrap;">
                                            <font style="color:hotpink;" > {{ eng_to_bn($emp->current_earn) }}</font>
                                        </span>

                                    </p>
                                    
                                </td>
                                <td>
                                    <p style="margin:0;padding:0;text-align: center;">
                                        {{ eng_to_bn($emp->enjoy) }}
                                    </p>
                                </td>

                                
                                <td>
                                    <p style="margin:0;padding:0;text-align: center;">
                                        {{ eng_to_bn($emp->total_day*2) }}
                                    </p>
                                </td>
                                <td style="text-align: center;">
                                    
                                    {{ eng_to_bn($emp->total_day) }}
                                    
                                </td>
                                <td style="text-align: center;">
                                    @php
                                        $totalPayable += $emp->total_payable;
                                    @endphp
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
    <div id="unit-info">
        <table class="table" style="width:100%;border-bottom:1px solid #ccc;margin-bottom:0;font-size:12px;color:lightseagreen;text-align:left" cellpadding="5">
            <tr>
                <td style="width:25%">
                    <p style="margin:0;padding: 0"><strong>মোট কর্মী/কর্মচারীঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalEmployees)) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong>স্ট্যাম্প বাবদঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalStamp)) }}
                    </p>
                    
                </td>
                
                <td style="width:25%; text-align:right;">
                    <p style="margin:0;padding: 0"><strong>সর্বমোট টাকার পরিমানঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalSalary - $sum->totalStamp)) }}
                    </p>
                </td>
                
            </tr>
        </table>
    </div>
</div>