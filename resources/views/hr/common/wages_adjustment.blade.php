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
            /* margin: 15mm 15mm 20mm 15mm;*/
        }
        @media print {
            .pagebreak { page-break-before: always; } /* page-break-after works, as well */
            .col{
                width:48%;float:left;padding-right: 1%;
            }
            .row{
                width:100%;
                overflow:hidden;
            }
        }

    </style>

    <div class="row">
        <div class="offset-sm-2 col-sm-8" id="payment_slip_data" style="font-size: 12px;">
            <div class="tinyMceLetter" style="font-size: 13px;">
                
                @foreach($employees as $emp)
                @php
                    $nLakh = new \App\Packages\NumberLakh\NumberLakh;
                    $pro_head = 'বেতন/মজুরী কাঠামো সমন্বয় প্রসঙ্গে।';
                    $gazette_salary = $gazette_data[$emp->associate_id]??'';
                @endphp
                @if($gazette_salary != '')
                @if($emp->as_unit_id == 1)
                <div class="page-pad" style="background: url('/assets/files/pad/mbm.jpg'); width:100%; background-size: 99% 100%;">
                    <div class="bn1 page-break1" style="padding: 35mm 10mm 15mm 10mm;">
                        <table border="0" style="width: 100%;">
                            <tr>
                                <td colspan="2">তারিখঃ {{ eng_to_bn(date('d-m-Y', strtotime($print_date)))}} ইং
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2"><h2 style=""><strong>প্রাপক,</strong></h2></td>
                            </tr>
                            <tr>
                                <td style="width: 20%;line-height: 20px;">নামঃ</td>
                                <td id="bn_letter_name">
                                    {{ $emp->hr_bn_associate_name }}
                                </td>
                            </tr>
                            <!-- <tr>
                                <td style="width: 20%;line-height: 22px;">পদবীঃ</td>
                                <td id="bn_letter_designation">{{ $designation[$emp->as_designation_id]['hr_designation_name_bn']??'' }}</td>
                                <br> <br>
                            </tr> -->
                            <tr>
                                <td style="width: 20%;line-height: 20px;">আইডি নংঃ</td>
                                <td id="bn_letter_id">{{ eng_to_bn($emp->associate_id) }} {{ $emp->as_oracle_code != ''?' / '.eng_to_bn($emp->as_oracle_code):'' }}</td>
                                
                            </tr>
                            <tr>
                                <td style="width: 20%;line-height: 20px;">সেকশনঃ</td>
                                <td id="bn_letter_section">{{ $section[$emp->as_section_id]['hr_section_name_bn']??'' }}</td>
                                
                            </tr>
                            <tr>
                                <td style="width: 20%;line-height: 20px;">বিভাগঃ</td>
                                <td id="bn_letter_section">{{ $department[$emp->as_department_id]['hr_department_name_bn']??'' }}</td>
                                
                            </tr>
                            <tr>
                                <td style="width: 20%;line-height: 20px;">যোগদানের তারিখঃ</td>
                                <td id="bn_letter_section">{{ eng_to_bn(date('d-m-Y', strtotime($emp->as_doj)))}}</td>
                                
                            </tr>
                        </table>
                        <h2><strong>বিষয়ঃ  {!! $pro_head !!}</strong></h2>
                        <p > <strong id="dearStatus2">
                            {{ $emp->as_gender == 'Male'?'জনাব':'জনাবা' }},
                        </strong></p>
                        <p style="text-align: justify;line-height: 20px;">আপনার অবগতির জন্য জানানো যাইতেছে যে, গত ২০ ডিসেম্বর ২০২৩ ইং খ্রিস্টাব্দে গণপ্রজাতন্ত্রী বাংলাদেশ সরকার কর্তৃক প্রকাশিত বিজ্ঞপ্তি মোতাবেক নং ৪০.০০.০০০০.০১৬.৩২.০২১.১৩.৩০ বাংলাদেশ শ্রম আইন, ২০০৬ (২০০৬ সনের ৪২ নং আইন) এর ধারা ১৪০ এর উপধারা (১)এ প্রদত্ত ক্ষমতা বলে সরকার উক্ত আইনের ধারা ১৩৯ এর অধীন “গার্মেন্টস” শিল্প সেক্টরের শ্রমিক ও কর্মচারীদের জন্য নিম্নতম মজুরী বোর্ড কর্তৃক সুপারিশকৃত তফসিল অনুযায়ী চুড়ান্ত মজুরী হার ঘোষণা করেছে। প্রকাশিত তফসিল অনুযায়ী, তফসিলে বর্ণীত সকল শর্তাবলী বিবেচনা সাপেক্ষে {{ $unit[$emp->as_unit_id]['hr_unit_name_bn'] }} এর ব্যবস্থাপনা কর্তৃপক্ষ আপনার বেতন/মজুরী কাঠামো নিম্ন উল্লেখিত হারে সমন্বয় করেছেন| </p>
                        
                        <div class="break-down" style="">
                            <div class="row">
                                <div class="col">
                                    <table border="1" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>পূর্বের গ্রেড <br>ও পদবী</th>
                                                <th>বিভাজন</th>
                                                <th style="padding: 5px;">পূর্বের বেতন<br>কাঠামো</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td rowspan="2" style="text-align: center;">
                                                    @php
                                                    if($gazette_salary != ''){
                                                        echo eng_to_bn($gazette_salary->old_grade);
                                                    }
                                                    @endphp
                                                </td>
                                                <td>মূল মজুরী</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn(ceil($gazette_salary->old_basic)):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>বাড়ী ভাড়া (মূল মজুরীর ৫০%)</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_house_rent):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td rowspan="3" style="text-align: center;">
                                                    @php
                                                    if($gazette_salary != ''){
                                                        $oldDe = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $gazette_salary->old_designation));
                                                        echo $designation_name[$oldDe]??'';
                                                    }
                                                    @endphp
                                                </td>
                                                <td>চিকিৎসা ভাতা</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_medical):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>খাদ্য ভাতা</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_food):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>যাতায়াত ভাতা</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_transport):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><p class="text-center fwb" style="text-align:center; font-weight:bold">সর্বমোট মজুরী</p></td>
                                                <td style="text-align: right;">
                                                    <b>{{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_salary):'--' }}</b>
                                                </td>
                                            </tr>
                                            @if($emp->as_ot == '1')
                                            <tr>
                                                <td colspan="2"><p class="text-center" style="text-align:center;">ওটি রেট</p></td>
                                                <td style="text-align: right;">
                                                    @if($gazette_salary != '' && (float)$gazette_salary->old_basic > 0)
                                                    {{ eng_to_bn(number_format(ceil($gazette_salary->old_basic)/104, 2, '.', ''))??'--' }}
                                                    @else
                                                    --
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                        
                                        <!-- <tr>
                                            @php
                                                $overtime_rate = number_format((($emp->ben_basic/208)*2), 2, ".", "");
                                            @endphp
                                            <td style="width: 40%;"><b>অতিরিক্ত কর্ম ঘন্টার হার (OT Rate) </b></td>
                                            <td><p style="display:flex; justify-content:space-between;width: 60px; font-weight:bold;">: <span id="grand_total" style=" text-align:right !important;" >{{ eng_to_bn($overtime_rate) }}</span></p></td>
                                        </tr> -->
                                    </table>
                                </div>
                                <div class="col">
                                    <table border="1" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>বর্তমান  গ্রেড <br>ও পদবী</th>
                                                <th>বিভাজন</th>
                                                <th style="padding: 5px;">বর্তমান বেতন<br>কাঠামো</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td rowspan="2" style="text-align: center;">
                                                    @php
                                                    if($gazette_salary != ''){
                                                        echo eng_to_bn($gazette_salary->new_grade);
                                                    }
                                                    @endphp
                                                </td>
                                                <td>মূল মজুরী</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn(ceil($gazette_salary->new_basic)):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>বাড়ী ভাড়া (মূল মজুরীর ৫০%)</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_house_rent):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td rowspan="3" style="text-align: center;">
                                                    @php
                                                    if($gazette_salary != ''){
                                                        $oldDe = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $gazette_salary->new_designation));
                                                        echo $designation_name[$oldDe]??'';
                                                    }
                                                    @endphp
                                                </td>
                                                <td>চিকিৎসা ভাতা</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_medical):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>খাদ্য ভাতা</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_food):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>যাতায়াত ভাতা</td>
                                                <td style="text-align: right;">
                                                    {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_transport):'--' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><p class="text-center fwb" style="text-align:center; font-weight:bold">সর্বমোট মজুরী</p></td>
                                                <td style="text-align: right;">
                                                    <b>{{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_salary):'--' }}</b>
                                                </td>
                                            </tr>
                                            @if($emp->as_ot == '1')
                                            <tr>
                                                <td colspan="2"><p class="text-center" style="text-align:center;">ওটি রেট</p></td>
                                                <td style="text-align: right;">
                                                    @if($gazette_salary != '' && (float)$gazette_salary->new_basic > 0)
                                                    {{ eng_to_bn(number_format(ceil($gazette_salary->new_basic)/104, 2, '.', ''))??'--' }}
                                                    @else
                                                    --
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                        </div>
                        <br>
                        <p>এই সমন্বয় ০১/১২/২০২৩ ইং তারিখ হতে কার্যকরী হবে। এখানে উল্লেখ্য যে, আপনার চাকুরীর অন্যান্য শর্তাবলী অপরিবর্তিত থাকবে। কর্তৃপক্ষ আশা করেন যে, আপনি আপনার কাজের প্রতি অধিকতর মনোযোগী হয়ে অর্পিত দায়িত্ব ও কর্তব্য আন্তরিকতার সাথে পালন করবেন।</p>
                        <p style="margin-top:10px;">{{ $unit[$emp->as_unit_id]['hr_unit_name_bn'] }} এর কর্তৃপক্ষ আপনার সর্বাঙ্গীন উন্নতি কামনা করে। </p>
                        
                        <h2><strong>ধন্যবাদান্তে</strong></h2>
                        @if($emp->as_emp_type_id == 3)
                            @php
                                $signature = $unit[$emp->as_unit_id]['hr_unit_authorized_signature2']??'';
                            @endphp
                            @if($signature != '')
                                <img style="height: 45px;width:auto;padding-top: -25px; margin-left: 15px;" src='{{asset("$signature")}}'>
                            @endif
                        @endif
                        <br>
                        -------------------------------------------------- 
                
                        <p>
                            @if($emp->as_unit_id == 2 && $emp->as_emp_type_id == 3)
                            উপ-মহাব্যবস্থাপক
                            @elseif(($emp->as_unit_id == 3 || $emp->as_unit_id == 8) && $emp->as_emp_type_id == 3)
                            সহঃ মহাব্যবস্থাপক
                            @elseif($emp->as_unit_id == 1)
                            সিনিয়র ব্যবস্থাপক
                            @else
                            ব্যবস্থাপক 
                            @endif
                            - মানব সম্পদ ও প্রশাসন</p>
                        <br>
                        <p>অনুলিপিঃ</p>
                        <p>১। ব্যক্তিগত নথি।</p>
                        <p>২। হিসাব বিভাগ। </p>
                        <p style="margin-top:10px;">আমি অত্র পত্র পাঠ করিয়া ও অবগত হইয়া এই পত্রের ১ টি কপি গ্রহণ করিয়া স্বাক্ষর করিলাম।</p>
                        <aside style="text-align:right">
                            <br>
                            ------------------------------------
                            <br>
                            <p>শ্রমিকের স্বাক্ষর &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; </p>
                        </aside>
                    </div>
                </div>
                @else
                <div class="bn1 page-break">
                    <table border="0" style="width: 100%;">
                        <tr>
                            <td colspan="2">তারিখঃ {{ eng_to_bn(date('d-m-Y', strtotime($print_date)))}} ইং
                                <br>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><h2 style="padding-top: 10px;"><strong>প্রাপক,</strong></h2></td>
                        </tr>
                        <tr>
                            <td style="width: 20%;line-height: 20px;">নামঃ</td>
                            <td id="bn_letter_name">
                                {{ $emp->hr_bn_associate_name }}
                            </td>
                        </tr>
                        <!-- <tr>
                            <td style="width: 20%;line-height: 22px;">পদবীঃ</td>
                            <td id="bn_letter_designation">{{ $designation[$emp->as_designation_id]['hr_designation_name_bn']??'' }}</td>
                            <br> <br>
                        </tr> -->
                        <tr>
                            <td style="width: 20%;line-height: 20px;">আইডি নংঃ</td>
                            <td id="bn_letter_id">{{ eng_to_bn($emp->associate_id) }} {{ $emp->as_oracle_code != ''?' / '.eng_to_bn($emp->as_oracle_code):'' }}</td>
                            <br> <br>
                        </tr>
                        <tr>
                            <td style="width: 20%;line-height: 20px;">সেকশনঃ</td>
                            <td id="bn_letter_section">{{ $section[$emp->as_section_id]['hr_section_name_bn']??'' }}</td>
                            <br> <br>
                        </tr>
                        <tr>
                            <td style="width: 20%;line-height: 20px;">বিভাগঃ</td>
                            <td id="bn_letter_section">{{ $department[$emp->as_department_id]['hr_department_name_bn']??'' }}</td>
                            <br> <br>
                        </tr>
                        <tr>
                            <td style="width: 20%;line-height: 20px;">যোগদানের তারিখঃ</td>
                            <td id="bn_letter_section">{{ eng_to_bn(date('d-m-Y', strtotime($emp->as_doj)))}}</td>
                            <br> <br>
                        </tr>
                    </table>
                    <h2><strong>বিষয়ঃ  {!! $pro_head !!}</strong></h2>
                    <p > <strong id="dearStatus2">
                        {{ $emp->as_gender == 'Male'?'জনাব':'জনাবা' }},
                    </strong></p>
                    <p style="text-align: justify;line-height: 20px;">আপনার অবগতির জন্য জানানো যাইতেছে যে, গত ২০ ডিসেম্বর ২০২৩ ইং খ্রিস্টাব্দে গণপ্রজাতন্ত্রী বাংলাদেশ সরকার কর্তৃক প্রকাশিত বিজ্ঞপ্তি মোতাবেক নং ৪০.০০.০০০০.০১৬.৩২.০২১.১৩.৩০ বাংলাদেশ শ্রম আইন, ২০০৬ (২০০৬ সনের ৪২ নং আইন) এর ধারা ১৪০ এর উপধারা (১)এ প্রদত্ত ক্ষমতা বলে সরকার উক্ত আইনের ধারা ১৩৯ এর অধীন “গার্মেন্টস” শিল্প সেক্টরের শ্রমিক ও কর্মচারীদের জন্য নিম্নতম মজুরী বোর্ড কর্তৃক সুপারিশকৃত তফসিল অনুযায়ী চুড়ান্ত মজুরী হার ঘোষণা করেছে। প্রকাশিত তফসিল অনুযায়ী, তফসিলে বর্ণীত সকল শর্তাবলী বিবেচনা সাপেক্ষে {{ $unit[$emp->as_unit_id]['hr_unit_name_bn'] }} এর ব্যবস্থাপনা কর্তৃপক্ষ আপনার বেতন/মজুরী কাঠামো নিম্ন উল্লেখিত হারে সমন্বয় করেছেন| </p>
                    
                    <div class="break-down" style="">
                        <div class="row">
                            <div class="col">
                                <table border="1" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>পূর্বের গ্রেড <br>ও পদবী</th>
                                            <th>বিভাজন</th>
                                            <th style="padding: 5px;">পূর্বের বেতন<br>কাঠামো</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td rowspan="2" style="text-align: center;">
                                                @php
                                                if($gazette_salary != ''){
                                                    echo eng_to_bn($gazette_salary->old_grade);
                                                }
                                                @endphp
                                            </td>
                                            <td>মূল মজুরী</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn(ceil($gazette_salary->old_basic)):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>বাড়ী ভাড়া (মূল মজুরীর ৫০%)</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_house_rent):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td rowspan="3" style="text-align: center;">
                                                @php
                                                if($gazette_salary != ''){
                                                    $oldDe = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $gazette_salary->old_designation));
                                                    echo $designation_name[$oldDe]??'';
                                                }
                                                @endphp
                                            </td>
                                            <td>চিকিৎসা ভাতা</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_medical):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>খাদ্য ভাতা</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_food):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>যাতায়াত ভাতা</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_transport):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><p class="text-center fwb" style="text-align:center; font-weight:bold">সর্বমোট মজুরী</p></td>
                                            <td style="text-align: right;">
                                                <b>{{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->old_salary):'--' }}</b>
                                            </td>
                                        </tr>
                                        @if($emp->as_ot == '1')
                                        <tr>
                                            <td colspan="2"><p class="text-center" style="text-align:center;">ওটি রেট</p></td>
                                            <td style="text-align: right;">
                                                @if($gazette_salary != '' && (float)$gazette_salary->old_basic > 0)
                                                {{ eng_to_bn(number_format(ceil($gazette_salary->old_basic)/104, 2, '.', ''))??'--' }}
                                                @else
                                                --
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                    
                                    <!-- <tr>
                                        @php
                                            $overtime_rate = number_format((($emp->ben_basic/208)*2), 2, ".", "");
                                        @endphp
                                        <td style="width: 40%;"><b>অতিরিক্ত কর্ম ঘন্টার হার (OT Rate) </b></td>
                                        <td><p style="display:flex; justify-content:space-between;width: 60px; font-weight:bold;">: <span id="grand_total" style=" text-align:right !important;" >{{ eng_to_bn($overtime_rate) }}</span></p></td>
                                    </tr> -->
                                </table>
                            </div>
                            <div class="col">
                                <table border="1" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>বর্তমান  গ্রেড <br>ও পদবী</th>
                                            <th>বিভাজন</th>
                                            <th style="padding: 5px;">বর্তমান বেতন<br>কাঠামো</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td rowspan="2" style="text-align: center;">
                                                @php
                                                if($gazette_salary != ''){
                                                    echo eng_to_bn($gazette_salary->new_grade);
                                                }
                                                @endphp
                                            </td>
                                            <td>মূল মজুরী</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn(ceil($gazette_salary->new_basic)):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>বাড়ী ভাড়া (মূল মজুরীর ৫০%)</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_house_rent):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td rowspan="3" style="text-align: center;">
                                                @php
                                                if($gazette_salary != ''){
                                                    $oldDe = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $gazette_salary->new_designation));
                                                    echo $designation_name[$oldDe]??'';
                                                }
                                                @endphp
                                            </td>
                                            <td>চিকিৎসা ভাতা</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_medical):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>খাদ্য ভাতা</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_food):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>যাতায়াত ভাতা</td>
                                            <td style="text-align: right;">
                                                {{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_transport):'--' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><p class="text-center fwb" style="text-align:center; font-weight:bold">সর্বমোট মজুরী</p></td>
                                            <td style="text-align: right;">
                                                <b>{{ $gazette_salary != ''?eng_to_bn((int)$gazette_salary->new_salary):'--' }}</b>
                                            </td>
                                        </tr>
                                        @if($emp->as_ot == '1')
                                        <tr>
                                            <td colspan="2"><p class="text-center" style="text-align:center;">ওটি রেট</p></td>
                                            <td style="text-align: right;">
                                                @if($gazette_salary != '' && (float)$gazette_salary->new_basic > 0)
                                                {{ eng_to_bn(number_format(ceil($gazette_salary->new_basic)/104, 2, '.', ''))??'--' }}
                                                @else
                                                --
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
                     <br>
                    <p>এই সমন্বয় ০১/১২/২০২৩ ইং তারিখ হতে কার্যকরী হবে। এখানে উল্লেখ্য যে, আপনার চাকুরীর অন্যান্য শর্তাবলী অপরিবর্তিত থাকবে। কর্তৃপক্ষ আশা করেন যে, আপনি আপনার কাজের প্রতি অধিকতর মনোযোগী হয়ে অর্পিত দায়িত্ব ও কর্তব্য আন্তরিকতার সাথে পালন করবেন।</p>
                    <p style="margin-top:10px;">{{ $unit[$emp->as_unit_id]['hr_unit_name_bn'] }} এর কর্তৃপক্ষ আপনার সর্বাঙ্গীন উন্নতি কামনা করে। </p>
                    <br>
                    <h2><strong>ধন্যবাদান্তে</strong></h2>
                    @if($emp->as_emp_type_id == 3)
                        @php
                            $signature = $unit[$emp->as_unit_id]['hr_unit_authorized_signature2']??'';
                        @endphp
                        @if($signature != '')
                            <img style="height: 45px;width:auto;padding-top: -25px; margin-left: 15px;" src='{{asset("$signature")}}'>
                        @endif
                    @endif
                    <br>
                    -------------------------------------------------- 
                   
                    <p>
                        @if($emp->as_unit_id == 2 && $emp->as_emp_type_id == 3)
                        উপ-মহাব্যবস্থাপক
                        @elseif(($emp->as_unit_id == 3 || $emp->as_unit_id == 8) && $emp->as_emp_type_id == 3)
                        সহঃ মহাব্যবস্থাপক
                        @elseif($emp->as_unit_id == 1)
                        সিনিয়র ব্যবস্থাপক
                        @else
                        ব্যবস্থাপক 
                        @endif
                        - মানব সম্পদ ও প্রশাসন</p>
                    <br>
                    <p>অনুলিপিঃ</p>
                    <p>১। ব্যক্তিগত নথি।</p>
                    <p>২। হিসাব বিভাগ। </p>
                    <p style="margin-top:10px;">আমি অত্র পত্র পাঠ করিয়া ও অবগত হইয়া এই পত্রের ১ টি কপি গ্রহণ করিয়া স্বাক্ষর করিলাম।</p>
                    <aside style="text-align:right">
                        <br>
                        ------------------------------------
                        <br>
                        <p>শ্রমিকের স্বাক্ষর &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; </p>
                    </aside>
                </div>
                @endif
                @endif
                @endforeach 
            </div>
        </div>
    </div>

</div>
