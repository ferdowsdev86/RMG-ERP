
<button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('salary-print')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i> </button>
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
        <!-- lcation loop -->
        @foreach($unitList as $l => $locList)
            <!-- perage 10 employee -->
            @foreach($locList as $key => $page)
                @php ++$pageno; @endphp
                
                @foreach($page as $key => $emp)
                @php
                    $empBanglaName = $empBangla[$emp->as_id]??'';
                    ++$sl;
                @endphp
                <table style="width:100%; border-bottom:1px solid #ccc; ">
                    <tr>
                        <td colspan="2" style="">
                            <br>
                            <p style="">নামঃ <strong style="color:hotpink;">{{ $empBanglaName }}</strong></p>
                            <!-- <p style="">পদবীঃ <span style="color:hotpink;">{{ $designation[$emp->as_designation_id]['hr_designation_name_bn']}}</span></p> -->
                            <p style="">সেকশন: <span style="color:hotpink;">{{ $section[$emp->as_section_id]['hr_section_name_bn']}}</span></p>
                            
                            <!-- <p >যোগদানের তারিখঃ <span style="color:hotpink;">{{ eng_to_bn($emp->as_doj) }}</span></p> -->
                        </td>
                        <td colspan="3" style="padding:5px;color:hotpink;text-align:center">
                            <h2 style="margin:5px;text-align:center;font-weight:600;font-size:16px;">{{ $unit[$emp->as_unit_id]['hr_unit_name_bn']}}</h2>
                            <h3 style="font-size: 14px;margin:5px">পে-স্লিপঃ <strong>{{ $salmonth }}</strong> </h3>
                           <p style="color:black;">
                                <font style="font-size: 12px;">আইডি  <strong>{{ $emp->as_id }}</strong>  
                                </font> (পূর্বের আইডি: {{ $emp->as_oracle_code }} )
                           </p>
                           @if(in_array($emp->as_unit_id, [2,3,8]) && $emp->ot_status == 1 && $emp->bank_payable > 0)
                           <p style="color:black;">
                                <font style="font-size: 12px;">অ্যাকাউন্ট নাম্বার  <strong>{{ $emp->bank_no }}</strong>  
                                </font> 
                           </p>
                            @endif
                            
                        </td>
                        <td colspan="2" style="padding:5px;">
                            <p style="text-align: right;">
                                <span style="border-radius:50%;width: 40px;height: 40px;border:1px solid #999;color:#999;line-height: 40px;text-align:center;display: inline-block;">{{eng_to_bn($sl)}}</span>
                            </p>
                            <span >যোগদানের তারিখঃ <span style="color:hotpink;">{{ eng_to_bn($emp->as_doj) }}</span></span>
                        </td>
                    </tr>
                </table>
                @php
                    $newSalary = $gazette_salary[$emp->as_id]??'';
                @endphp
                <div class="row" style="">
                    <div class="col" style="width:47%; float:left; border-right: 1px solid #ccc; padding-right:15px; margin-right:5px; margin-bottom:25px;">
                        <div class="old_slip">
                            <p>
                                <p style="">পূর্বের পদবীঃ <span style="color:hotpink;">
                                    @php
                                        if($newSalary != ''){
                                            $oldDe = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $newSalary->old_designation));
                                            echo $designation_name[$oldDe]??'';
                                        }
                                    @endphp
                                </span>, 
                                পূর্বের গ্রেডঃ <span style="color:hotpink;">{{ $newSalary != ''?eng_to_bn($newSalary->old_grade):'--' }}</span></p>
                                <!-- @if(isset($designation[$emp->as_designation_id]))
                                    @if($designation[$emp->as_designation_id]['hr_designation_grade'] > 0 || $designation[$emp->as_designation_id]['hr_designation_grade'] != null)
                                    
                                    <p style="">পূর্বের পদবীঃ <span style="color:hotpink;">{{ $designation[$emp->as_designation_id]['hr_designation_name_bn']}}</span>, পূর্বের গ্রেডঃ <span style="color:hotpink;">{{ eng_to_bn($designation[$emp->as_designation_id]['hr_designation_grade'])}}</span></p>
                                    @endif
                                @endif -->
                            </p>
                            <hr style="margin-top: 0px;">
                            <table style="width:100%;">
                                <tr>
                                    <td style="width:70%">
                                        <p></p>
                                        <p>মূল বেতন</p>
                                        <p>বাড়ী বাড়া (৫০%)</p>
                                        <p>চিকিৎসা ভাতা</p>
                                        <p>যাতায়াত</p>
                                        <p>খাদ্য</p>
                                        <p style="border-top:1px solid #999">মোট মজুরি</p>
                                        @if($emp->ot_status>0)
                                        <p>অতিরিক্ত কাজের মজুরী হার </p>
                                        @endif
                                        
                                    </td>
                                    <td style="text-align: right;color:hotpink;">
                                        <p></p>
                                        <p>
                                           {{ $newSalary != ''?eng_to_bn(ceil($newSalary->old_basic)):'--' }}
                                       </p>
                                        <p>
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->old_house_rent):'--' }}
                                        </p>
                                        <p>
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->old_medical):'--' }}
                                        </p>
                                        <p> 
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->old_transport):'--' }}
                                        </p>
                                        <p> 
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->old_food):'--' }}
                                        </p>
                                        <p style="border-top:1px solid #999"> 
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->old_salary):'--' }}
                                        </p>
                                        @if($emp->ot_status>0)
                                        <p > 
                                            @if($newSalary != '' && (float)$newSalary->old_basic > 0)
                                            {{ eng_to_bn(number_format(ceil($newSalary->old_basic)/104, 2, '.', ''))??'--' }}
                                            @else
                                            --
                                            @endif
                                        </p>
                                        @endif
                                        
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col" style="width:48%; float:left; margin-bottom:25px;">
                        

                        <div class="new_slip">
                            <p>
                                <p style="">বর্তমান পদবীঃ <span style="color:hotpink;">
                                    @php
                                        if($newSalary != ''){
                                            $newDe = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $newSalary->new_designation));
                                            echo $designation_name[$newDe]??'';
                                        }
                                    @endphp
                                </span>, 
                                বর্তমান গ্রেডঃ <span style="color:hotpink;">{{ $newSalary != ''?eng_to_bn($newSalary->new_grade):'--' }}</span></p>

                            </p>
                            <hr style="margin-top: 0px;">
                            <table style="width:100%;">
                                <tr>
                                    <td style="width:70%">
                                        <p></p>
                                        <p>মূল বেতন</p>
                                        <p>বাড়ী বাড়া (৫০%)</p>
                                        <p>চিকিৎসা ভাতা</p>
                                        <p>যাতায়াত</p>
                                        <p>খাদ্য</p>
                                        <p style="border-top:1px solid #999">মোট মজুরি</p>
                                        @if($emp->ot_status>0)
                                        <p>অতিরিক্ত কাজের মজুরী হার </p>
                                        @endif
                                        @if(isset($salaryIncrement[$emp->as_id]) && $salaryIncrement[$emp->as_id] != null)
                                           <p><b>বর্ধিত বেতন </b></p>
                                        @endif
                                    </td>
                                    <td style="text-align: right;color:hotpink;">
                                        <p></p>
                                        <p>
                                           {{ $newSalary != ''?eng_to_bn((int)$newSalary->new_basic):'--' }}
                                       </p>
                                        <p>
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->new_house_rent):'--' }}
                                        </p>
                                        <p>
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->new_medical):'--' }}
                                        </p>
                                        <p> 
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->new_transport):'--' }}
                                        </p>
                                        <p> 
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->new_food):'--' }}
                                        </p>
                                        <p style="border-top:1px solid #999"> 
                                            {{ $newSalary != ''?eng_to_bn((int)$newSalary->new_salary):'--' }}
                                        </p>
                                        @if($emp->ot_status>0)
                                        <p > 
                                            @if($newSalary != '' && (float)$newSalary->new_basic > 0)
                                            {{ eng_to_bn(number_format($newSalary->new_basic/104, 2, '.', ''))??'--' }}
                                            @else
                                            --
                                            @endif
                                        </p>
                                        @endif
                                        @if(isset($salaryIncrement[$emp->as_id]) && $salaryIncrement[$emp->as_id] != null)
                                            <p>
                                                <b>
                                                    --
                                                </b>
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                @endforeach
                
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
</div>
