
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
        $elYear = eng_to_bn($input['year']);
        $year = date('Y', strtotime($input['year'].'-01-01'));
        $preYear = date('Y', strtotime('-1 year', strtotime($year.'-01-01')));
        $sl = 0;
        $pageno = 0; $tEmp = 0; $tStamp = 0;
    @endphp

    @foreach($elList as $u => $unitList)
        <!-- location loop -->
        @foreach($unitList as $l => $locList)
            <!-- perage 10 employee -->
            @foreach($locList as $key => $page)
                @php ++$pageno; @endphp
                
                @foreach($page as $key => $emp)
                @php
                    $empBanglaName = $empBangla[$emp->associate_id]??'';
                    ++$sl;
                @endphp
                <table style="width:100%;margin-bottom: 15px; ">
                    <tr>
                        <td >
                            <br>
                            <p style="">নামঃ <strong style="color:hotpink;">{{ $empBanglaName }}</strong></p>
                            <p style="">পদবীঃ <span style="color:hotpink;">{{ $designation[$emp->as_designation_id]['hr_designation_name_bn']}}</span></p>
                            
                            <p >যোগদানের তারিখঃ <span style="color:hotpink;">{{ eng_to_bn($emp->as_doj) }}</span></p>
                        </td>
                        <td style="padding:5px;color:hotpink;text-align:center;">
                            <h2 style="margin:0;text-align:center;font-weight:600;font-size:16px;">{{ $unit[$emp->as_unit_id]['hr_unit_name_bn']}}</h2>
                            <h3 style="font-size: 14px;margin: 0">
                                অর্জিত ছুটির ভাতা মজুরী
                            
                                <br/>
                                সময়কাল: {{ eng_to_bn($preYear) }} হইতে {{ eng_to_bn($elYear) }}
                            </h3>
                           <p style="color:black;">
                                <font style="font-size: 12px;">আইডি  <strong>{{ $emp->associate_id }}</strong>  
                                </font> (পূর্বের আইডি: {{ $emp->as_oracle_code }} )
                           </p>

                            
                        </td>
                        <td style="padding:5px;">

                            <p style="text-align: right;">
                                
                                <span style="border-radius:50%;width: 40px;height: 40px;border:1px solid #999;color:#999;line-height: 40px;text-align:center;display: inline-block;">{{eng_to_bn($sl)}}</span>
                            </p>
                            @if(isset($designation[$emp->as_designation_id]))
                                @if($designation[$emp->as_designation_id]['hr_designation_grade'] > 0 || $designation[$emp->as_designation_id]['hr_designation_grade'] != null)
                                <p>গ্রেডঃ <span style="color:hotpink;">{{ eng_to_bn($designation[$emp->as_designation_id]['hr_designation_grade'])}}</span></p>
                                @endif
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <!-- first -->
                        <td style="width: 33%;padding-left: 15px; ">
                            <p></p>
                            <p style="border-top:1px solid #999; text-align:center">মোট মজুরি : {{ eng_to_bn($emp->gross) }}</p>
                        </td>
                        
                        <!-- second -->
                        <td  style="width: 33%;">
                            <p></p>
                            <p style="border-top:1px solid #999; text-align:center">মোট দেয়: {{ eng_to_bn($emp->total_day) }} দিন</p>
                            
                        </td>
                        
                        <td style="width: 32%;padding-left: 15px; ">
                            <p></p>
                            <p style="border-top:1px solid #999; text-align:right">মোট প্রদেয়: {{ eng_to_bn($emp->total_payable) }} =/টঃ</p>
                        </td>
                        
                    </tr>
                </table>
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
    <div id="unit-info">
        <table class="table" style="width:100%;border-bottom:1px solid #ccc;margin-bottom:0;font-size:12px;color:lightseagreen;text-align:left" cellpadding="5">
            <tr>
                <td style="width:25%">
                    <p style="margin:0;padding: 0"><strong>মোট কর্মী/কর্মচারীঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalEmployees??0)) }}
                    </p>
                    <p style="margin:0;padding: 0"><strong>স্ট্যাম্প বাবদঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalStamp??0)) }}
                    </p>
                    
                </td>
                
                <td style="width:25%; text-align:right;">
                    <p style="margin:0;padding: 0"><strong>সর্বমোট টাকার পরিমানঃ </strong>
                        {{ eng_to_bn(bn_money($sum->totalEl??0)) }}
                    </p>
                </td>
            </tr>
        </table>
    </div>
</div>
