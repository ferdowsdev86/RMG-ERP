<div class="col-sm-12">

    <button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('print-area')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i> </button>

</div>
<div  style="overflow: hidden; width:100%" id="print-area" style="">
    <style type="text/css">
        .page-break{
            page-break-after: always;
        }
        .page-break p{
            line-height: 16px;
        }
        .page-break b{
            line-height: 16px;
        }
        @page
        {
            size: auto;   /* auto is the initial value */

            /* this affects the margin in the printer settings */
            /*margin: 25mm 25mm 25mm 25mm;*/
        }
        @media print {
            .pagebreak { page-break-before: always; } /* page-break-after works, as well */
        }

    </style>

    <div class="row">
        <div class="offset-sm-2 col-sm-8" id="payment_slip_data" style="font-size: 12px;">
            <div class="tinyMceLetter" style="font-size: 13px;">
                
                @foreach($incrementWorker as $inc)
                <div style="position: relative;">
                    <div class="bn1 page-break" style="position:relative;">
                        <div style="padding:14mm 14mm 0mm 14mm;">
                            @if(in_array($inc->employee->as_unit_id, [1,2,3,8]))
                            <div class="w-100">
                                @php
                                    if($inc->employee->as_unit_id == 8){
                                        $unitid = 2;
                                    }else{
                                        $unitid = $inc->employee->as_unit_id;
                                    }
                                    $unitShortName = strtolower($unit[$unitid]['hr_unit_short_name']);
                                @endphp
                                <div style="width:50%; float: left">
                                    <div class="header-log">
                                        <img style="height:84px; width:140px;" src='{{ asset("assets/images/unit/$unitShortName/logo.png")}}' alt="{{ $unit[$inc->employee->as_unit_id]['hr_unit_short_name'] }}">
                                    </div>
                                </div>
                                <div style="width:50%; float: right">
                                    <div class="header-address">
                                        <img style="position:absolute; right: 14mm; top:-8px; height:145px; width:267px;" src='{{ asset("assets/images/unit/$unitShortName/info.png")}}' alt="{{ $unit[$inc->employee->as_unit_id]['hr_unit_short_name'] }}">
                                    </div>
                                    
                                </div>
                            </div>
                            @else
                            <div style="height:20px;">
                                
                            </div>
                            @endif
                            @php
                                $nLakh = new \App\Packages\NumberLakh\NumberLakh;
                                $promotionContent = '';
                                if($inc->increment_type == 2){
                                    $pro_head = 'বাৎসরিক ইনক্রিমেন্ট প্রসংঙ্গে ।';
                                }else{
                                    $pro_head = 'মজুরী বৃদ্ধি প্রসঙ্গে।';
                                }
                                $pro_designation = '';
                                if(isset($inc->inc_promotion->designation_id) && $inc->inc_promotion->designation_id != ''){
                                    $pro_designation = $inc->inc_promotion->designation_id;

                                    if(isset($inc->promotion->current_designation_id) && $inc->promotion->current_designation_id == $pro_designation){
                                        
                                        $pre_desg = $inc->promotion->previous_designation_id;
                                        $pre_desg_name = $designation[$pre_desg]['hr_designation_name_bn']??'';
                                        $cur_desg_name = $designation[$pro_designation]['hr_designation_name_bn']??'';
                                        $promotionContent = '& promotion from '.$pre_desg_name.' to '.$cur_desg_name;
                                        if($inc->increment_type == 2){
                                            $pro_head = 'বাৎসরিক ইনক্রিমেন্ট ও পদোন্নতি বৃদ্ধি প্রসংঙ্গে ।';
                                        }else{
                                            $pro_head = 'বেতন ও পদোন্নতি বৃদ্ধি প্রসঙ্গে ।';
                                        }
                                    }
                                }
                                
                            @endphp
                            <table border="0" style="width: 100%; padding-top: 40px;">
                                <tr>
                                    <td colspan="2">তারিখঃ {{ eng_to_bn(date('d-m-Y', strtotime($print_date)))}} ইং
                                        <br><br>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"><h2><strong>প্রাপক,</strong></h2></td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;line-height: 18px;">নামঃ</td>
                                    <td id="bn_letter_name">
                                        {{ $inc->employee->hr_bn_associate_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;line-height: 18px;">পদবীঃ</td>
                                    <td id="bn_letter_designation">{{ $designation[$inc->employee->as_designation_id]['hr_designation_name_bn']??'' }}</td>
                                    <br> <br>
                                </tr>
                                <tr>
                                    <td style="width: 20%;line-height: 18px;">আইডি নংঃ</td>
                                    <td id="bn_letter_id">{{ eng_to_bn($inc->employee->associate_id) }} / {{ eng_to_bn($inc->employee->as_oracle_code) }}</td>
                                    <br> <br>
                                </tr>
                                <tr>
                                    <td style="width: 20%;line-height: 18px;">সেকশনঃ</td>
                                    <td id="bn_letter_section">{{ $section[$inc->employee->as_section_id]['hr_section_name_bn']??'' }}</td>
                                    <br>
                                </tr>
                            </table>
                            <h2><strong>বিষয়ঃ  {!! $pro_head !!}</strong></h2>
                            <p > <strong id="dearStatus2">
                                {{ $inc->employee->as_gender == 'Male'?'জনাব,':'জনাবা,' }}
                            </strong></p>
                            @if(in_array($inc->increment_type, [2]) && date('Y-m', strtotime($inc->effective_date)) >= date('Y-m', strtotime('2024-12-01')))
                            @php
                                $incAmt = $inc->increment_amount??0;
                                $preBase = $inc->current_salary-2450;
                                $preBasic = round($preBase/1.5);
                                $preHouse = round($preBase-$preBasic);
                                $fivePercentAmount = round($preBase*.05);
                                $fourPercentAmount = round($incAmt - $fivePercentAmount);
                            @endphp
                            <p style="text-align: justify;line-height: 20px;">আপনার অবগতির জন্য জানানো যাইতেছে যে, গত ০৯ ডিসেম্বর ২০২৪ ইং তারিখে শ্রম ও কর্মসংস্থান মন্ত্রণালয়ে পোশাক শিল্প সেক্টরে নিম্নতম মজুরি পূনঃ মূল্যায়ন এবং বাৎসরিক ইনক্রিমেন্ট বৃদ্ধি সংক্রান্ত বিষয়ে ’’সক্ষমতা ও করনীয়’’ বিষয়ক কমিটির ৫ম সভার ত্রিপক্ষীয় সিদ্ধান্ত (বার্ষিক ইনক্রিমেন্ট পাওয়ার যোগ্য তাদের সকলকে বিদ্যমান বিধান মোতাবেক ৫% এবং ত্রিপক্ষীয় কমিটির সুপারিশ মোতাবেক অতিরিক্ত ৪% সহ সর্বমোট ৯% হারে ইনক্রিমেন্ট প্রদান করতে হবে), শ্রম ও কর্মসংস্থান মন্ত্রণালয়ের মজুরি বোর্ড শাখা কর্তৃক প্রকাশিত গেজেট (প্রজ্ঞাপন নং- ৪০.০০.০০০০.০১৬.৯৯.০০৯.২৪.২০৭) এবং বাংলাদেশ পোশাক প্রস্তুতকারক ও রপ্তানীকারক সমিতি (বিজিএমইএ) কর্তৃক ৩০-১২-২০২৪ ইং তারিখে প্রকাশিত বিজ্ঞপ্তি (বিজ্ঞপ্তি নং- বিজিএ/শ্রম/২০২৪/২২২) মোতাবেক কর্তৃপক্ষ আপনার পূর্বের মজুরী ৳ {{ eng_to_bn(bn_money($inc->current_salary)) }}/= থেকে ৯% হারে সর্বমোট ৳ {{ eng_to_bn(bn_money($inc->increment_amount)) }}/=  (৫% হারে ৳ {{ eng_to_bn(bn_money($fivePercentAmount)) }} + ৪% হারে ৳ {{ eng_to_bn(bn_money($fourPercentAmount)) }}) বৃদ্ধি করেছেন। যাহা  {{ eng_to_bn(date('d-F-Y', strtotime($inc->effective_date))) }} ইং তারিখ হইতে কার্যকর হইবে।</p>
                            @if($promotionContent != '')
                            <p style="text-align: justify;line-height: 22px;" >আরও উল্লেখ থাকে যে, আপনার বর্তমান পদবী {{ $pre_desg_name }} হইতে পদবী {{ $cur_desg_name }} করা হইল, যাহা {{ eng_to_bn(date('d-F-Y', strtotime($inc->effective_date))) }} তারিখ হইতে কার্যকর হইবে।</p>
                            @endif
                            <p>আপনার মজুরী বৃদ্ধির হার/পরিমাণ এবং তার বিস্তারিত নিম্নরুপ:</p>
                            <p>&nbsp;</p>
                            <div class="salary-break-down w-100" style="width:100%; margin: 0 auto;">
                                <div style="width:99%; margin: 0 auto;">
                                    <div class="w-35" style="width:35%; float:left;">
                                        <table class="table table-bordered" border="1" style="border: 1px solid #000;">
                                            <tr>
                                                <td colspan="2"> <p class="text-center" style="text-align:center; margin: 5px;">পূর্বের মজুরী ও তার বিবরন</p> </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">মূল বেতন </td>
                                                <td><p style="text-align:center;"> <span id="basic" class="text-right"> ৳ {{ eng_to_bn(bn_money($preBasic)) }}</span> </p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">বাড়ী ভাড়া </td>
                                                <td><p style="text-align:center;"> <span id="house_rent" class="text-right"> ৳ {{ eng_to_bn(bn_money($preHouse)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">খাদ্য ভাতা </td>
                                                <td><p style="text-align:center;"> <span id="food_allowance" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_food)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">চিকিৎসা ভাতা </td>
                                                <td><p style="text-align:center;"> <span id="medical_allowance" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_medical)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">যাতায়াত ভাতা </td>
                                                <td><p style="text-align:center;"> <span id="conveyance_allowance" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_transport)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding: 0px;"><hr style="margin:0px;"></td>
                                            </tr>
                                            <tr>
                                                <td nowrap style="width: 45%;"><b>সর্বমোট বেতন </b></td>
                                                <td><p style="text-align: center; font-weight:bold;"> <span id="grand_total" style=" text-align:right !important;" > ৳ {{ eng_to_bn(bn_money($inc->current_salary)) }}/=</span></p></td>
                                            </tr>
                                            
                                        </table>
                                    </div>
                                    <div class="w-30" style="width:30%; float:left;">
                                        <table class="table table-bordered" border="1" style="border: 1px solid #000;">
                                            <tr>
                                                <td colspan="3"> <p class="text-center" style="text-align:center; margin: 5px;">ইনক্রিমেন্ট ও তার বিবরন</p> </td>
                                            </tr>
                                            <tr>
                                                <td ><p style="text-align: center;" class="">৫%</p></td>
                                                <td><p style="text-align: center;" class=""> ৪%</p></td>
                                                <td><p style="text-align: center;" class=""> মোট (৯%)</p></td>
                                            </tr>
                                            <tr>
                                                <td style="height:85px; text-align: center;"> ৳ {{ eng_to_bn(bn_money($fivePercentAmount)) }}</td>
                                                <td style="height:85px; text-align: center;"> ৳ {{ eng_to_bn(bn_money($fourPercentAmount)) }}</td>
                                                <td style="height:85px; text-align: center;"> ৳ {{ eng_to_bn(bn_money($inc->increment_amount)) }}/=</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" style="padding: 0px;"><hr style="margin:0px;"></td>
                                            </tr>
                                            <tr>
                                                <td nowrap colspan="2" style="width: 40%;"><b>সর্বমোট ইনক্রিমেন্ট  </b></td>
                                                <td style="text-align: center;"><p style="font-weight:bold;"> <span id="grand_total" style=" text-align:right !important; text-align: center;" > ৳ {{ eng_to_bn(bn_money($inc->increment_amount)) }}/=</span></p></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="w-35" style="width:35%; float:left;">
                                        <table class="table table-bordered" border="1" style="border: 1px solid #000;">
                                            <tr>
                                                <td colspan="2"> <p class="text-center" style="text-align:center; margin: 5px;">বর্তমান মজুরী ও তার বিবরন </p> </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">মূল বেতন </td>
                                                <td><p style="text-align:center;"> <span id="basic" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_basic)) }}</span> </p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">বাড়ী ভাড়া </td>
                                                <td><p style="text-align:center;"> <span id="house_rent" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_house_rent)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">খাদ্য ভাতা </td>
                                                <td><p style="text-align:center;"> <span id="food_allowance" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_food)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">চিকিৎসা ভাতা </td>
                                                <td><p style="text-align:center;"> <span id="medical_allowance" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_medical)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td style="width: 40%;">যাতায়াত ভাতা </td>
                                                <td><p style="text-align:center;"> <span id="conveyance_allowance" class="text-right"> ৳ {{ eng_to_bn(bn_money($inc->employee->ben_transport)) }}</span></p></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding: 0px;"><hr style="margin:0px;"></td>
                                            </tr>
                                            <tr>
                                                <td nowrap style="width: 45%;"><b>সর্বমোট বেতন </b></td>
                                                <td><p style="text-align:center;font-weight:bold;"> <span id="grand_total" style=" text-align:right !important;" > ৳ {{ eng_to_bn(bn_money($inc->current_salary+ $inc->increment_amount)) }}/=</span></p></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <p>&nbsp;</p>
                            @else
                            <p style="text-align: justify;line-height: 22px;">আনন্দের সাথে জানানো যাইতেছে যে, আপনার বিগত দিনের কার্যাবলী সন্তোষজনক বিবেচিত হওয়ায় কর্তৃপক্ষ আপনাকে আপনার পূর্বের মজুরী <strong id="bn_prev_salary">{{ eng_to_bn(bn_money($inc->current_salary)) }}</strong> হইতে <strong id="bn_incr">{{ eng_to_bn(bn_money($inc->increment_amount)) }}</strong> টাকা বৃদ্ধি করেছেন। আপনার বর্তমান মাসিক মজুরি হইবে সর্বমোট <strong id="bn_present_salary">{{ eng_to_bn(bn_money($inc->current_salary + $inc->increment_amount)) }}</strong>   যাহা <strong id="bn_effective_date">{{ eng_to_bn(date('d-F-Y', strtotime($inc->effective_date))) }}</strong>  ইং তারিখ হইতে কার্যকর হইবে।</p>
                            @if($promotionContent != '')
                            <p style="text-align: justify;line-height: 22px;" >আরও উল্লেখ থাকে যে, আপনার বর্তমান পদবী <strong id="pre_desg_name_both">{{ $pre_desg_name }}</strong> হইতে পদবী <strong id="cur_desg_name_both">{{ $cur_desg_name }}</strong> করা হইল, যাহা <strong id="bn_effective_date_both1">{{ eng_to_bn(date('d-F-Y', strtotime($inc->effective_date))) }}</strong> তারিখ হইতে কার্যকর হইবে।</p>
                            @endif
                            <div class="salary-break-down" style="margin-left: 20%;">
                                <div class="salary-head">
                                    <p><b>বেতনের বিবরণঃ </b></p>
                                </div>
                                <table border="0" >
                                    <tr>
                                        <td style="width: 40%;">মূল বেতন (Basic Salary) </td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="basic" class="text-right">{{ eng_to_bn(bn_money($inc->employee->ben_basic)) }}</span> </p></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%;">বাড়ী ভাড়া (House Rent) </td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="house_rent" class="text-right">{{ eng_to_bn(bn_money($inc->employee->ben_house_rent)) }}</span></p></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%;">খাদ্য ভাতা (Food Allowance) </td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="food_allowance" class="text-right">{{ eng_to_bn(bn_money($inc->employee->ben_food)) }}</span></p></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%;">চিকিৎসা ভাতা (Medical Allowance) </td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="medical_allowance" class="text-right">{{ eng_to_bn(bn_money($inc->employee->ben_medical)) }}</span></p></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%;">যাতায়াত ভাতা(Conveyance Allowance) </td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="conveyance_allowance" class="text-right">{{ eng_to_bn(bn_money($inc->employee->ben_transport)) }}</span></p></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="padding: 0px;"><hr style="margin:0px;"></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%;"><b>সর্বমোট বেতন (Grand Total) </b></td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px; font-weight:bold;">: <span id="grand_total" style=" text-align:right !important;" >{{ eng_to_bn(bn_money($inc->current_salary+ $inc->increment_amount)) }}</span></p></td>
                                    </tr>
                                    <tr>
                                        @php
                                            $overtime_rate = number_format((($inc->employee->ben_basic/208)*2), 2, ".", "");
                                        @endphp
                                        <td style="width: 40%;"><b>অতিরিক্ত কর্ম ঘন্টার হার (OT Rate) </b></td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px; font-weight:bold;">: <span id="grand_total" style=" text-align:right !important;" >{{ eng_to_bn($overtime_rate) }}</span></p></td>
                                    </tr>
                                </table>
                            </div>
                            @endif
                            <br>
                            <br>
                            <p>&nbsp;</p>
                            <p>আপনার বেতনভাতা ও অন্যান্য সুযোগ-সুবিধাদি বর্তমান নিয়ম অনুযায়ী বলবৎ থাকিবে।</p>
                            <p> কর্তৃপক্ষ আশা করে, ভবিষ্যতে আপনি কর্মক্ষেত্রে আরও বেশি দায়িত্বশীল হবেন ও সাথে সাথে কারখানার উন্নয়নে অগ্রণী ভূমিকা পালন করবেন। </p>
                            <br>
                            <h2 style="line-height: 16px;text-align: justify;"><strong>ধন্যবাদান্তে,</strong></h2>
                            <h4 style="line-height: 16px;text-align: justify;">{{ $unit[$inc->employee->as_unit_id]['hr_unit_name_bn'] }} এর পক্ষ্যে</h4>
                            
                            @if($inc->employee->as_emp_type_id == 3)
                                @php
                                    $signature = $unit[$inc->employee->as_unit_id]['hr_unit_authorized_signature2']??'';
                                    
                                @endphp
                                @if($signature != '')
                                    <img style="height: 45px;width:auto;padding-top: -25px;" src='{{asset("$signature")}}'>
                                @endif

                                <br>
                                --------------------------------- <br>
                            @endif
                            
                            <p><u>
                                @if(in_array($inc->employee->as_unit_id, [2]) && $inc->employee->as_emp_type_id == 3)
                                উপ-মহাব্যবস্থাপক
                                @elseif(($inc->employee->as_unit_id == 8) && $inc->employee->as_emp_type_id == 3)
                                উপ-সহকারী মহাব্যবস্থাপক
                                @else
                                    @if($inc->employee->as_unit_id == 1)
                                    সিনিয়র ব্যবস্থাপক
                                    @else
                                    ব্যবস্থাপক 
                                    @endif
                                @endif
                                @if(in_array($inc->employee->as_unit_id, [2,3]))
                                (মানবসম্পদ ও প্রশাসন)
                                @else
                                (প্রশাসন, মানবসম্পদ ও কমপ্লায়েন্স)
                                @endif
                            </u></p>
                            <br>
                            <p>অনুলিপিঃ</p>
                            <p>১। মানব সম্পদ ব্যবস্থাপনা বিভাগ</p>
                            <p>২। ব্যক্তিগত নথি</p>
                            <br>
                            <div class="footer_section">
                                <div style="width:80%; float:left;">
                                    <p>আমি অত্র পত্র পাঠ করিয়া ও অবগত হইয়া এই পত্রের ১ টি কপি গ্রহণ করিয়া স্বাক্ষর করিলাম।</p>
                                </div>
                                <div style="width:20%; float:left;text-align:center;">
                                    -------------------
                                    <p style="text-align:center;">শ্রমিকের স্বাক্ষর</p>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
                    @if(in_array($inc->employee->as_unit_id, [1,2,3,8]))
                    <div style="position:absolute; bottom: 8px; right:-8px;" class="footer_watermark">
                        <img style="width:365px; height: 235px;" src="{{ asset('assets/images/unit/group-watermark.png')}}" alt="Unit Watermark">
                    </div>
                    @endif
                </div>
                @endforeach

                @foreach($incrementStaff as $inc)
                @php
                    $nLakh = new \App\Packages\NumberLakh\NumberLakh;
                    $promotionContent = '';
                    $pro_head = '';
                    $pro_designation = '';
                    if(isset($inc->inc_promotion->designation_id) && $inc->inc_promotion->designation_id != ''){
                        $pro_designation = $inc->inc_promotion->designation_id;

                        if(isset($inc->promotion->current_designation_id) && $inc->promotion->current_designation_id == $pro_designation){
                            
                            $pre_desg = $inc->promotion->previous_designation_id;
                            $pre_desg_name = $designation[$pre_desg]['hr_designation_name']??'';
                            $cur_desg_name = $designation[$pro_designation]['hr_designation_name']??'';
                            $promotionContent = '& promotion from '.$pre_desg_name.' to '.$cur_desg_name;
                            $pro_head = '& Promotion';
                        }
                    }
                @endphp
                <div class="en1 page-break">
                    <div style="padding-top:30mm; padding-left: 10mm; padding-right: 10mm;">
                        <table border="0" style="width: 100%;">

                            <tr>
                                <td style="width: 20%;"><b>Issue Date</b> </td>
                                <td><b>: {{ date('d-F-Y', strtotime($print_date)) }}</b> </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Employee ID</td>
                                <td>: <span id="letter_id">{{ $inc->employee->associate_id }}</span></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Employee Name</td>
                                <td>: <span id="letter_name">{{ $inc->employee->as_name }}</span></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Designation</td>
                                <td>: <span id="letter_designation">{{ $designation[$inc->employee->as_designation_id]['hr_designation_name'] }}</span></td>
                            </tr>
                            
                            <tr>
                                <td style="width: 20%;">Department</td>
                                <td>: <span id="letter_department">{{ $department[$inc->employee->as_department_id]['hr_department_name'] }}</span></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Date of Join</td>
                                <td>: <span id="letter_doj">{{ date('d-F-Y', strtotime($inc->employee->as_doj)) }}</span></td>
                            </tr>
                            <tr>
                                <td colspan="2"><br></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;"><strong>Subject</strong></td>
                                <td>: <strong>Salary Enhancement <span id="pro_head">{{ $pro_head }}</span> (<span id="inType">{{ $inc->increment_type==2?'Yearly':'Special' }}</span>). </strong></td>
                            </tr>
                        </table>
                        
                        <p id="dear_name" style="text-transform:capitalize; margin-top:8px">{{ $inc->employee->as_gender == 'Male'?'Mr.':'Ms.' }} </p>

                        <p style="">We are pleased to inform you that, management appreciates your efforts towards organization. <br><br>
                        We are glad by awarding you a salary increase of <strong id="increment_amount" style="text-transform:capitalize">{{ bn_money($inc->increment_amount).'/-'.' (Taka '.$nLakh->numToWord($inc->increment_amount).' Only)' }}</strong> <strong id="pro_designation"> {{ $promotionContent }}</strong>. Your present Gross salary will be <strong id="grand_salary">{{ bn_money($inc->current_salary+ $inc->increment_amount) }}</strong>/- with effective from <strong id="effective_date">{{ date('d-F-Y', strtotime($inc->effective_date)) }}</strong>. The upgraded salary breakdown will as below: </p>

                        <br>
                        <div class="salary-break-down" style="margin-left: 20%;">
                            <div class="salary-head">
                                <p><b>Salary Break Down:</b></p>
                            </div>
                            <table border="0" >
                                <tr>
                                    <td style="width: 40%;">Basic </td>
                                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="basic" class="text-right">{{ bn_money($inc->employee->ben_basic) }}</span> </p></td>
                                </tr>
                                <tr>
                                    <td style="width: 40%;">House Rent </td>
                                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="house_rent" class="text-right">{{ bn_money($inc->employee->ben_house_rent) }}</span></p></td>
                                </tr>
                                <tr>
                                    <td style="width: 40%;">Food Allowance </td>
                                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="food_allowance" class="text-right">{{ bn_money($inc->employee->ben_food) }}</span></p></td>
                                </tr>
                                <tr>
                                    <td style="width: 40%;">Medical Allowance </td>
                                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="medical_allowance" class="text-right">{{ bn_money($inc->employee->ben_medical) }}</span></p></td>
                                </tr>
                                <tr>
                                    <td style="width: 40%;">Conveyance Allowance </td>
                                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="conveyance_allowance" class="text-right">{{ bn_money($inc->employee->ben_transport) }}</span></p></td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding: 0px;"><hr style="margin:0px;"></td>
                                </tr>
                                <tr>
                                    <td style="width: 40%;"><b>Grand Total </b></td>
                                    <td><p style="display:flex; justify-content:space-between;width: 60px; font-weight:bold;">: <span id="grand_total" style=" text-align:right !important;" >{{ bn_money($inc->current_salary+ $inc->increment_amount) }}</span></p></td>
                                </tr>
                                <tr>
                                    <td style="width: 40%;"><b>In word </b></td>
                                    <td><p style="justify-content:space-between;font-weight:bold;">:&nbsp; &nbsp; &nbsp;&nbsp; <span id="salary_inword" style="text-transform:capitalize">{{ 'Taka '.$nLakh->numToWord($inc->current_salary+ $inc->increment_amount).' Only' }}</span></p></td>
                                </tr>
                            </table>
                        </div>

                        <br>
                        <p> You are entitling to have all the benefits as admissible under service rules & regulation of the company. </p>
                        <br>
                        <p>We wish you a prosperous career with the company & trust that you will continue to work hard to improve your efficiency in your assignment. <b>Congratulation</b> & keep the spirit up.</p>
                        
                        <br>
                        <br>
                        <p>Sincerely Yours,</p>

                        <br>
                        <br>
                        ------------------------------------
                        <p style="margin-top:5px;"> 
                            @if(isset($location[$inc->employee->as_location]) && isset($location[$inc->employee->as_location]['hr_designation_name']))
                            {{ $location[$inc->employee->as_location]['hr_designation_name'] }}
                            @endif
                            - HRD & M 
                        </p>
                        @if(isset($inc->employee->as_location) && $inc->employee->as_location == 12)
                            <p style="margin-top:10px;"> MBM Group</p>
                        @else
                            <p style="margin-top:10px;"> {{ $unit[$inc->employee->as_unit_id]['hr_unit_name']??'MBM Group' }} </p>
                        @endif

                        <!-- @if(isset($inc->employee->as_unit_id) && in_array($inc->employee->as_unit_id, [1,2,4,5]) && $inc->employee->as_location != 12)
                        <p style="margin-top:5px;"> GENERAL MANAGER - HRD & M </p>
                        @elseif(isset($inc->employee->as_unit_id) && in_array($inc->employee->as_unit_id, [8]) && $inc->employee->as_location != 12)
                        <p style="margin-top:5px;"> DEPUTY GENERAL MANAGER - HRD & M </p>             
                        @else
                        <p style="margin-top:5px;"> Assistant General Manager - HR </p>
                        @endif
                        @if(isset($inc->employee->as_location) && $inc->employee->as_location == 12)
                            <p style="margin-top:10px;"> MBM Group</p>
                        @else
                            <p style="margin-top:10px;"> {{ $unit[$inc->employee->as_unit_id]['hr_unit_name']??'MBM Group' }} </p>
                        @endif -->
                        <br>
                        <br>
                        <p style="margin-bottom:5px">Copy: Personal file, Finance & Accounts. </p>

                        <small>“This Letter is highly confidential & sharing the information with others will be considered as Misconduct.”</small>
                    </div>
                </div>
                <div class="en1 page-break">
                    <div style="padding-top:30mm; padding-left: 10mm; padding-right: 10mm;">
                        <table border="0" style="width: 100%;">

                            <tr>
                                <td style="width: 20%;"><b>Issue Date</b> </td>
                                <td><b>: {{ date('d-F-Y', strtotime($print_date)) }}</b> </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Employee ID</td>
                                <td>: <span id="letter_id">{{ $inc->employee->associate_id }}</span></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Employee Name</td>
                                <td>: <span id="letter_name">{{ $inc->employee->as_name }}</span></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Designation</td>
                                <td>: <span id="letter_designation">{{ $designation[$inc->employee->as_designation_id]['hr_designation_name'] }}</span></td>
                            </tr>
                            
                            <tr>
                                <td style="width: 20%;">Department</td>
                                <td>: <span id="letter_department">{{ $department[$inc->employee->as_department_id]['hr_department_name'] }}</span></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">Date of Join</td>
                                <td>: <span id="letter_doj">{{ date('d-F-Y', strtotime($inc->employee->as_doj)) }}</span></td>
                            </tr>
                            <tr>
                                <td colspan="2"><br></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;"><strong>Subject</strong></td>
                                <td>: <strong>Salary Enhancement <span id="pro_head">{{ $pro_head }}</span> (<span id="inType">{{ $inc->increment_type==2?'Yearly':'Special' }}</span>). </strong></td>
                            </tr>
                        </table>
                        
                        <p id="dear_name" style="text-transform:capitalize; margin-top:8px">{{ $inc->employee->as_gender == 'Male'?'Mr.':'Ms.' }} </p>

                        <p style="">We are pleased to inform you that, management appreciates your efforts towards organization. <br><br>
                        We are glad by awarding you a salary increase <strong id="pro_designation"> {{ $promotionContent }}</strong> effective from <strong id="effective_date">{{ date('d-F-Y', strtotime($inc->effective_date)) }}</strong>. </p>

                        <br><br><br>
                        <p> You are entitling to have all the benefits as admissible under service rules & regulation of the company. </p>
                        <br><br><br>
                        <p>We wish you a prosperous career with the company & trust that you will continue to work hard to improve your efficiency in your assignment. <b>Congratulation</b> & keep the spirit up.</p>
                        
                        <br>
                        <br><br><br>
                        <p>Sincerely Yours,</p>

                        <br><br>
                        <br>
                        ------------------------------------
                        <p style="margin-top:5px;"> 
                            @if(isset($location[$inc->employee->as_location]) && isset($location[$inc->employee->as_location]['hr_designation_name']))
                            {{ $location[$inc->employee->as_location]['hr_designation_name'] }}
                            @endif
                            - HRD & M 
                        </p>
                        @if(isset($inc->employee->as_location) && $inc->employee->as_location == 12)
                            <p style="margin-top:10px;"> MBM Group</p>
                        @else
                            <p style="margin-top:10px;"> {{ $unit[$inc->employee->as_unit_id]['hr_unit_name']??'MBM Group' }} </p>
                        @endif
                        <!-- @if(isset($inc->employee->as_unit_id) && in_array($inc->employee->as_unit_id, [1,2,4,5]) && $inc->employee->as_location != 12)
                        <p style="margin-top:5px;"> GENERAL MANAGER - HRD & M </p>                    
                        @elseif(isset($inc->employee->as_unit_id) && in_array($inc->employee->as_unit_id, [8]) && $inc->employee->as_location != 12)
                        <p style="margin-top:5px;"> DEPUTY GENERAL MANAGER - HRD & M </p>             
                        @else
                        <p style="margin-top:5px;"> Assistant General Manager - HR </p>
                        @endif
                        @if(isset($inc->employee->as_location) && $inc->employee->as_location == 12)
                            <p style="margin-top:10px;"> MBM Group</p>
                        @else
                            <p style="margin-top:10px;"> {{ $unit[$inc->employee->as_unit_id]['hr_unit_name']??'MBM Group' }} </p>
                        @endif -->
                        <br>
                        <br><br><br>
                        <p style="margin-bottom:5px">Copy: Personal file, Finance & Accounts. </p>

                        <small>“This Letter is highly confidential & sharing the information with others will be considered as Misconduct.”</small>
                    </div>
                </div>
                @endforeach   
            </div>
        </div>
    </div>

</div>
