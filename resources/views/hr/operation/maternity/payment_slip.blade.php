<div class="row">
    <div class="col">
        <button type="button" onclick="printDiv('payment_slip_data')" class="btn btn-warning" title="Print">
            <i class="fa fa-print"></i> 
        </button>
    </div>
    <div class="col"></div>
    <div class="col">
        <div class="has-float-label">
            @if($payment->bill_receive_id2 == '')
            <form action="{{ url('hr/operation/maternity-leave', $leave->id) }}">
                <input type="date" class="form-control" name="pd" value="{{ date('Y-m-d') }}" id="pay-date">
                <input type="hidden" name="pt" value="2">
                <label>Payment Date</label>
                @if($payment->bill_receive_id1 && $payment->bill_receive_id2 == '')
                    <button class="btn btn-primary btn-sm">Pay Now</button>
                @endif
            </form>
            @endif
        </div>
    </div>
</div>

<div class="col-xs-12 no-padding-left" id="payment_slip_data" style="font-size: 12px;">
    @if($payment->bill_receive_id1 && $payment->bill_receive_id2 == '')
    <div class="tinyMceLetter" name="job_application" id="job_application" style="font-size: 12px;position: relative; height:100%;">
        <?php
        date_default_timezone_set('Asia/Dhaka');
        $en = array('0','1','2','3','4','5','6','7','8','9');
        $bn = array('০', '১', '২', '৩',  '৪', '৫', '৬', '৭', '৮', '৯');
        $date = eng_to_bn(date('d-m-Y H:i:s'));
        ?>
        <p>
        <center><h2>{{$employee->hr_unit_name_bn??''}}</h2></center>
        <center>{{ (!empty($employee->hr_unit_address_bn)?$employee->hr_unit_address_bn:null) }}</center>
        <hr>
        <center><h4>মাতৃত্বকালীন ছুটি ও আর্থিক সুবিধার বিবরণী</h4></center>
        <center>বাংলাদেশ শ্রম আইন 2006 এর ধারা ৪৬, ৪৭, ৪৮ এবং শ্রম বিধিমালা ২০১৫</center>
        <center>এবং শ্রম বিধিমালা ২০১৫ সর্বশেষ সংশোধনী ০১ সেপ্টেম্বর ২০২২ এর বিধি ৩৯(ক) মোতাবেক প্রণীত</center>
        <hr>
        <table border="0" style="width: 100%;">
            <tr>
                <th colspan="2" style="text-align: left;">মাতৃত্ব কল্যাণ সুবিধার হিসাব - 
                    @if($payment->maternity_for_3 != 1)
                    ১ম ও ২য় সন্তানের জন্য
                    @else
                    ৩য় সন্তানের জন্য
                    @endif
                </th>
                <th style="text-align: right;">তারিখঃ 
                    <span class="pay-new-date"> {{str_replace($en, $bn, date('d-m-Y'))}} </span>
                
                ইং</th>
            </tr>
            <tr>
                <td style="line-height: 1.5">কর্মকর্তা/করমচারীর নাম </td>
                <td>{{$employee->hr_bn_associate_name??''}}</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">পদবী</td>
                <td>{{$employee->hr_designation_name_bn??''}}</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">সেকশন</td>
                <td>{{$employee->hr_section_name_bn??''}}</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">আইডি নং</td>
                <td>{{str_replace($en, $bn, $employee->associate_id)}}</td>
                <td></td>
            </tr>
            </tr>
            <tr>
                <td style="line-height: 1.5">যোগদানের তারিখ</td>
                <td>{{str_replace($en, $bn, $employee->as_doj->format('d-m-Y'))}} ইং</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">মোট মজুরী</td>
                <td>{{eng_to_bn(bn_money($benefits->ben_current_salary))}} টাকা</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">সন্তান প্রসবের সম্ভাব্য তারিখ</td>
                <td colspan="2">{{str_replace($en, $bn, date('d-m-Y', strtotime($leave->edd)))}} ইং </td>
            </tr>
            <tr>
                <td style="line-height: 1.5">ছুটির তারিখ</td>
                <td colspan="2">১২০ দিন &nbsp; &nbsp; {{str_replace($en, $bn, $leave->leave_from->format('d-m-Y'))}} ইং তারিখ থেকে {{str_replace($en, $bn, $leave->leave_to->format('d-m-Y'))}} ইং পর্যন্ত</td>
            </tr>
            
        </table>
        <br>

        <!---if not employee has less than 3 child -->
        @if($payment->maternity_for_3 != 1)
            <!-- <strong><u>বিগত ০১ (এক) মাসের প্রাপ্ত মজুরীর বিবরনঃ</u></strong> -->
            <strong><u>সর্বশেষ মাসের প্রাপ্ত মজুরীর বিবরনঃ</u></strong>
            <table class="table-bordered" style=" text-align: center;margin-top: 25px;" width="100%" cellpadding="3" >
                <tr>
                    <!-- <th rowspan="2">মাসের নাম</th> -->
                    <th rowspan="2">সর্বশেষ মাসের নাম</th>
                    <th rowspan="2">ভাগকৃত দিনের সংখ্যা</th>
                    <!-- <th colspan="3">হাজিরা</th> -->
                    <th colspan="6">মজুরী</th>
                </tr>
                <tr>
                    <!-- <th>উপস্থিত</th> -->
                    
                    <!-- <th>অনুপস্থিত</th> -->
                    <!-- <th>ছুটি</th> -->
                    <th>মোট প্রদেয় মজুরী</th>
                    <th>হাজিরা বোনাস</th>
                    <th>ওভারটাইম ভাতা</th>
                    <th>অন্যান্য ভাতা</th>
                    <th>উৎসব বোনাস/অর্জিত ছুটি</th>
                    <th>প্রাপ্ত মোট মজুরী</th>
                </tr>
                @foreach($salary_history->salary as $key => $sal)
                    @if($sal)
                    <tr>
                        <td>{{num_to_bn_month(date('n', strtotime($key)))}}-{{eng_to_bn(date('y', strtotime($key)))}}</td>
                        <td>{{str_replace($en, $bn, '26')}}</td>
                        <!-- <td>{{str_replace($en, $bn, $sal->present)}}</td> -->
                        <!-- <td>{{str_replace($en, $bn, $sal->absent)}}</td> -->
                        <!-- <td>{{str_replace($en, $bn, $sal->leave)}}</td> -->
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->salary_payable))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->attendance_bonus))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->ot_payment))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->others))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->eid_bonus))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->total_payable))}}</td>
                    </tr>
                    @else
                        <tr>
                            <td>{{num_to_bn_month(date('n', strtotime($key)))}}-{{eng_to_bn(date('y', strtotime($key)))}}</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <!-- <td>-</td> -->
                            <!-- <td>-</td> -->
                        </tr>
                    @endif
                @endforeach
                <tr>
                    <th>মোট</th>
                    <th>{{eng_to_bn('26')}}</th>
                    <!-- <th>{{eng_to_bn($salary_history->total->present)}}</th> -->
                    <!-- <th>{{eng_to_bn($salary_history->total->absent)}}</th> -->
                    <!-- <th>{{eng_to_bn($salary_history->total->leave)}}</th> -->
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->salary_payable))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->attendance_bonus))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->ot_payment))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->others))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->eid_bonus))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->total_amount))}}</th>
                </tr>
            </table>

            <br><br><br>
            <table style="border: none; " width="100%" cellpadding="3" width="100%">
                <tr>
                    <th style="width: 300px;line-height: 1.5;text-align:left;">০১ (এক) দিনের গড় মজুরী</th>
                    <th>=</th>
                    <td colspan="2" style="margin-left:10px;"> সর্বশেষ মাসিক প্রাপ্ত মোট মজুরী ÷ ২৬ দিন</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">০১ (এক) দিনের গড় মজুরী</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->per_day_wages))}} টাকা</td>
                    <td style="width: 30%"></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">৬০ দিনের মোট মজুরী</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->first_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">১ম কিস্তির টাকা</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->first_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">২য় কিস্তির টাকা</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->second_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">সর্বমোট ১২০ দিনের প্র্যাপ্য </td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->first_payment + $payment->second_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    @php
                        $bnConvert = new BnConvert();
                        $toword = $bnConvert->bnMoney(number_format(($payment->first_payment + $payment->second_payment),2,".",""));

                    @endphp
                    <td colspan="3" ><strong> কথায়ঃ {{$toword}} মাত্র </strong></td>
                </tr>
            </table >
            <br><br>
            <table class="table-bordered" style="text-align: center;width: 700px !important;">
                <tr>
                    <th>১ম কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:50px 10px;">৬০ দিনের মোট মজুরী </td>
                    <td style="padding:50px 10px;"><b>{{eng_to_bn(bn_money($payment->first_payment))}}</b></td>
                    <td style="padding:50px 10px;"></td>
                </tr>
            </table>
            <!-- <table class="table-bordered" style="text-align: center;width: 700px !important; ">
                <tr>
                    <th>২য় কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:50px 10px;"> ৬০ দিনের মোট মজুরী  </td>
                    <td style="padding:50px 10px;"><b>{{eng_to_bn(bn_money($payment->second_payment))}}</b></td>
                    <td style="padding:50px 10px;"></td>
                </tr>
            </table> -->
        @endif

        <!-- this block is for third child -->
        @if($payment->maternity_for_3 == 1)

            @php
                // make some common calculation here
                $totalLeave = $payment->earned_leave + $payment->sick_leave;
                $sickLeavePay = round($payment->sick_leave * $payment->per_day_wages);
                $earnLeavePay = round($payment->earned_leave * $payment->per_day_wages);
                $leavePay = $sickLeavePay + $earnLeavePay;


            @endphp
            <strong><u>প্রাপ্য ছুটির বিবরনঃ</u></strong>
            <table class="table-bordered" style="text-align: center; margin-bottom: 20px;" width="100%" cellpadding="3">
                <tr>
                    <th>জমাকৃত অর্জিত ছুটির দিন</th>
                    <th>জমাকৃত অর্জিত ছুটির টাকা</th>
                    <th>অভোগকৃত অসুস্থতা ছুটির দিন</th>
                    <th>অভোগকৃত অসুস্থতা ছুটির টাকা</th>
                <tr>
                    <th style="padding:20px 10px;">{{eng_to_bn($payment->earned_leave)}}</th>
                    <th style="padding:20px 10px;">{{eng_to_bn(bn_money($earnLeavePay))}}</th>
                    <th style="padding:20px 10px;">{{eng_to_bn($payment->sick_leave)}}</th>
                    <th style="padding:20px 10px;">{{eng_to_bn(bn_money($sickLeavePay))}}</th>
                </tr>
            </table>
            <strong style="text-align: center;"> 
                (@if($payment->earned_leave > 0)
                    {{eng_to_bn($payment->earned_leave)}} দিন অর্জিত ছুটি, 
                @endif
                @if($payment->sick_leave > 0)
                    {{eng_to_bn($payment->sick_leave)}} দিন অসুস্থতা ছুটি  
                @endif

                এবং ({{eng_to_bn($payment->earned_leave)}} + {{eng_to_bn($payment->earned_leave)}}) = {{eng_to_bn($totalLeave)}}, (১২০-{{eng_to_bn($totalLeave)}}) = {{eng_to_bn($payment->benefits_day)}} দিনের বিনা বেতনে ছুটি)  
            </strong>
            <table style="border: none;" width="100%" cellpadding="3" width="100%">
                <tr>
                    <td style="width: 300px;line-height: 1.5"> {{eng_to_bn($totalLeave)}} দিনের মোট মজুরী</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($leavePay))}}</span> টাকা ({{eng_to_bn($payment->earned_leave)}} দিন অর্জিত ছুটি + {{eng_to_bn($payment->earned_leave)}} দিন অসুস্থতা ছুটি)</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">বিনা বেতনে ছুটি</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($payment->benefits_day))}}</span> দিন</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">মোট মজুরী</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->ben_current_salary))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">বাড়ি ভাড়া</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->ben_house_rent))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->food + $benefits->transport + $benefits->medical))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">বাড়ি ভাড়া + যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->ben_house_rent + $benefits->food + $benefits->transport + $benefits->medical))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">০১ দিনের বাড়ি ভাড়া + যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>=  <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($payment->per_day_benefit))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">{{eng_to_bn(bn_money($payment->benefits_day))}} দিনের বাড়ি ভাড়া + যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money(ceil($payment->benefits_day * $payment->per_day_benefit)))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">{{eng_to_bn($totalLeave)}} দিনের ছুটির টাকা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($leavePay))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">সর্বমোট ১২০ দিনের প্র্যাপ্য </td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($payment->first_payment + $payment->second_payment))}} </span> টাকা</td>
                </tr>
                
            </table >
            <table class="table-bordered" style="text-align: center;width: 700px; margin: 30px 0 !important;">
                <tr>
                    <th>১ম কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:20px 10px;"><p style="width:300px;line-height: 1.5;">{{eng_to_bn($totalLeave)}} দিনের ছুটির টাকা ও (৬০ - {{eng_to_bn($totalLeave)}}) = {{eng_to_bn(60 - ($totalLeave))}} দিনের <br> বিনা বেতনে ছুটির টাকা</p>   </td>
                    <td style="padding:20px 10px;"><p style="width: 100px;"><b>{{eng_to_bn(bn_money($payment->first_payment))}}</b></p></td>
                    <td style="padding:20px 10px;"></td>
                </tr>
            </table>
            <!-- <table class="table-bordered" style="text-align: center;width: 700px; ">
                <tr>
                    <th>২য় কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:20px 10px;"><p style="width:300px;">৬০  দিনের বিনা বেতনে ছুটির টাকা</p>   </td>
                    <td style="padding:20px 10px;"><p style="width: 100px;"><b>{{eng_to_bn(bn_money($payment->second_payment))}}</b></p></td>
                    <td style="padding:20px 10px;"></td>
                </tr>
            </table> -->
        
            
        @endif
       
        <table style="margin-top: 30px; position: absolute; bottom:0px" width="100%" cellpadding="3" border="0">
            
            <tr style="width: 100%">
                <td style="text-align: center;">
                    <br><br><br>
                    প্রস্তুত/যাচাইকারী
                </td>
                <td style="text-align: center;">
                    <br><br><br>

                    হিসাববিভাগ 
                </td>
                <td style="text-align: center;">
                    <br><br><br>
                    ব্যাবস্থাপক<br>
                    মানবসম্পদ, প্রশাসন ও কমপ্লাইন্স
                </td>
                <td style="text-align: center;">
                    <br><br><br>
                    @if($employee->as_unit_id == 2 && $employee->as_emp_type_id == 3)
                    উপ-মহাব্যবস্থাপক
                    @elseif(($employee->as_unit_id == 3 || $employee->as_unit_id == 8) && $employee->as_emp_type_id == 3)
                    সহঃ মহাব্যবস্থাপক
                    @else
                        @if($employee->as_unit_id == 1)
                        সিনিয়র ব্যবস্থাপক
                        @else
                        ব্যবস্থাপক 
                        @endif
                    @endif
                    <br>
                    মানবসম্পদ, প্রশাসন ও কমপ্লাইন্স
                </td>
            </tr>
        </table>
    </div>
    @endif
    <!-- <div class="pagebreak" style="overflow:hidden;page-break-before:always;"></div> -->
    <!--  -->
    @if($payment->bill_receive_id2)
    <div class="tinyMceLetter" name="job_application" id="job_application1" style="font-size: 12px;position: relative; height:100%;">
        <?php
        date_default_timezone_set('Asia/Dhaka');
        $en = array('0','1','2','3','4','5','6','7','8','9');
        $bn = array('০', '১', '২', '৩',  '৪', '৫', '৬', '৭', '৮', '৯');
        $date = eng_to_bn(date('d-m-Y H:i:s'));
        ?>
        <br><br>
        <p>
        <center><h2>{{$employee->hr_unit_name_bn??''}}</h2></center>
        <center>{{ (!empty($employee->hr_unit_address_bn)?$employee->hr_unit_address_bn:null) }}</center>
        <hr>
        <center><h4>মাতৃত্বকালীন ছুটি ও আর্থিক সুবিধার বিবরণী</h4></center>
        <center>বাংলাদেশ শ্রম আইন 2006 এর ধারা ৪৬, ৪৭, ৪৮ এবং শ্রম বিধিমালা ২০১৫</center>
        <center>এবং শ্রম বিধিমালা ২০১৫ সর্বশেষ সংশোধনী ০১ সেপ্টেম্বর ২০২২ এর বিধি ৩৯(ক) মোতাবেক প্রণীত</center>
        <hr>
        <table border="0" style="width: 100%;">
            <tr>
                <th colspan="2" style="text-align: left;">মাতৃত্ব কল্যাণ সুবিধার হিসাব - 
                    @if($payment->maternity_for_3 != 1)
                    ১ম ও ২য় সন্তানের জন্য
                    @else
                    ৩য় সন্তানের জন্য
                    @endif
                </th>
                <th style="text-align: right;">তারিখঃ 
                    <span class="pay-new-date"> {{str_replace($en, $bn, date('d-m-Y'))}} </span>
                
                ইং</th>
            </tr>
            <tr>
                <td style="line-height: 1.5">কর্মকর্তা/করমচারীর নাম </td>
                <td>{{$employee->hr_bn_associate_name??''}}</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">পদবী</td>
                <td>{{$employee->hr_designation_name_bn??''}}</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">সেকশন</td>
                <td>{{$employee->hr_section_name_bn??''}}</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">আইডি নং</td>
                <td>{{str_replace($en, $bn, $employee->associate_id)}}</td>
                <td></td>
            </tr>
            </tr>
            <tr>
                <td style="line-height: 1.5">যোগদানের তারিখ</td>
                <td>{{str_replace($en, $bn, $employee->as_doj->format('d-m-Y'))}} ইং</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">মোট মজুরী</td>
                <td>{{eng_to_bn(bn_money($benefits->ben_current_salary))}} টাকা</td>
                <td></td>
            </tr>
            <tr>
                <td style="line-height: 1.5">সন্তান প্রসবের সম্ভাব্য তারিখ</td>
                <td colspan="2">{{str_replace($en, $bn, date('d-m-Y', strtotime($leave->edd)))}} ইং </td>
            </tr>
            <tr>
                <td style="line-height: 1.5">ছুটির তারিখ</td>
                <td colspan="2">১২০ দিন &nbsp; &nbsp; {{str_replace($en, $bn, $leave->leave_from->format('d-m-Y'))}} ইং তারিখ থেকে {{str_replace($en, $bn, $leave->leave_to->format('d-m-Y'))}} ইং পর্যন্ত</td>
            </tr>
            
        </table>
        <br>
        
        <!---if not employee has less than 3 child -->
        @if($payment->maternity_for_3 != 1)
            <!-- <strong><u>বিগত ০১ (এক) মাসের প্রাপ্ত মজুরীর বিবরনঃ</u></strong> -->
            <strong><u>সর্বশেষ মাসের প্রাপ্ত মজুরীর বিবরনঃ</u></strong>
            <table class="table-bordered" style=" text-align: center;margin-top: 25px;" width="100%" cellpadding="3" >
                <tr>
                    <!-- <th rowspan="2">মাসের নাম</th> -->
                    <th rowspan="2">সর্বশেষ মাসের নাম</th>
                    <th rowspan="2">ভাগকৃত দিনের সংখ্যা</th>
                    <!-- <th colspan="3">হাজিরা</th> -->
                    <th colspan="6">মজুরী</th>
                </tr>
                <tr>
                    <!-- <th>উপস্থিত</th> -->
                    
                    <!-- <th>অনুপস্থিত</th> -->
                    <!-- <th>ছুটি</th> -->
                    <th>মোট প্রদেয় মজুরী</th>
                    <th>হাজিরা বোনাস</th>
                    <th>ওভারটাইম ভাতা</th>
                    <th>অন্যান্য ভাতা</th>
                    <th>উৎসব বোনাস/অর্জিত ছুটি</th>
                    <th>প্রাপ্ত মোট মজুরী</th>
                </tr>
                @foreach($salary_history->salary as $key => $sal)
                    @if($sal)
                    <tr>
                        <td>{{num_to_bn_month(date('n', strtotime($key)))}}-{{eng_to_bn(date('y', strtotime($key)))}}</td>
                        <td>{{str_replace($en, $bn, '26')}}</td>
                        <!-- <td>{{str_replace($en, $bn, $sal->present)}}</td> -->
                        <!-- <td>{{str_replace($en, $bn, $sal->absent)}}</td> -->
                        <!-- <td>{{str_replace($en, $bn, $sal->leave)}}</td> -->
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->salary_payable))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->attendance_bonus))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->ot_payment))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->others))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->eid_bonus))}}</td>
                        <td style="text-align: right;">{{eng_to_bn(bn_money($sal->total_payable))}}</td>
                    </tr>
                    @else
                        <tr>
                            <td>{{num_to_bn_month(date('n', strtotime($key)))}}-{{eng_to_bn(date('y', strtotime($key)))}}</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <!-- <td>-</td> -->
                            <!-- <td>-</td> -->
                        </tr>
                    @endif
                @endforeach
                <tr>
                    <th>মোট</th>
                    <th>{{eng_to_bn('26')}}</th>
                    <!-- <th>{{eng_to_bn($salary_history->total->present)}}</th> -->
                    <!-- <th>{{eng_to_bn($salary_history->total->absent)}}</th> -->
                    <!-- <th>{{eng_to_bn($salary_history->total->leave)}}</th> -->
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->salary_payable))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->attendance_bonus))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->ot_payment))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->others))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->eid_bonus))}}</th>
                    <th style="text-align: right;">{{eng_to_bn(bn_money($salary_history->total->total_amount))}}</th>
                </tr>
            </table>

            <br><br><br>
            <table style="border: none; " width="100%" cellpadding="3" width="100%">
                <tr>
                    <th style="width: 300px;line-height: 1.5; text-align:left;">০১ (এক) দিনের গড় মজুরী</th>
                    <th>=</th>
                    <td colspan="2" style="margin-left:10px;"> সর্বশেষ মাসিক প্রাপ্ত মোট মজুরী ÷ ২৬ দিন</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">০১ (এক) দিনের গড় মজুরী</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->per_day_wages))}} টাকা</td>
                    <td style="width: 30%"></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">৬০ দিনের মোট মজুরী</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->first_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">১ম কিস্তির টাকা</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->first_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">২য় কিস্তির টাকা</td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->second_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">সর্বমোট ১২০ দিনের প্র্যাপ্য </td>
                    <td>=</td>
                    <td style="text-align: right;"> {{eng_to_bn(bn_money($payment->first_payment + $payment->second_payment))}} টাকা</td>
                    <td></td>
                </tr>
                <tr>
                    @php
                        $bnConvert = new BnConvert();
                        $toword = $bnConvert->bnMoney(number_format(($payment->first_payment + $payment->second_payment),2,".",""));

                    @endphp
                    <td colspan="3" ><strong> কথায়ঃ {{$toword}} মাত্র </strong></td>
                </tr>
            </table >
            <br><br>
            <!-- <table class="table-bordered" style="text-align: center;width: 700px !important; margin:15px 0 ;">
                <tr>
                    <th>১ম কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:50px 10px;">৬০ দিনের মোট মজুরী </td>
                    <td style="padding:50px 10px;"><b>{{eng_to_bn(bn_money($payment->first_payment))}}</b></td>
                    <td style="padding:50px 10px;"></td>
                </tr>
            </table> -->
            <table class="table-bordered" style="text-align: center;width: 700px !important; ">
                <tr>
                    <th>২য় কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:50px 10px;"> ৬০ দিনের মোট মজুরী  </td>
                    <td style="padding:50px 10px;"><b>{{eng_to_bn(bn_money($payment->second_payment))}}</b></td>
                    <td style="padding:50px 10px;"></td>
                </tr>
            </table>
        @endif

        <!-- this block is for third child -->
        @if($payment->maternity_for_3 == 1)

            @php
                // make some common calculation here
                $totalLeave = $payment->earned_leave + $payment->sick_leave;
                $sickLeavePay = round($payment->sick_leave * $payment->per_day_wages);
                $earnLeavePay = round($payment->earned_leave * $payment->per_day_wages);
                $leavePay = $sickLeavePay + $earnLeavePay;


            @endphp
            <strong><u>প্রাপ্য ছুটির বিবরনঃ</u></strong>
            <table class="table-bordered" style="text-align: center; margin-bottom: 20px;" width="100%" cellpadding="3">
                <tr>
                    <th>জমাকৃত অর্জিত ছুটির দিন</th>
                    <th>জমাকৃত অর্জিত ছুটির টাকা</th>
                    <th>অভোগকৃত অসুস্থতা ছুটির দিন</th>
                    <th>অভোগকৃত অসুস্থতা ছুটির টাকা</th>
                <tr>
                    <th style="padding:20px 10px;">{{eng_to_bn($payment->earned_leave)}}</th>
                    <th style="padding:20px 10px;">{{eng_to_bn(bn_money($earnLeavePay))}}</th>
                    <th style="padding:20px 10px;">{{eng_to_bn($payment->sick_leave)}}</th>
                    <th style="padding:20px 10px;">{{eng_to_bn(bn_money($sickLeavePay))}}</th>
                </tr>
            </table>
            <strong style="text-align: center;"> 
                (@if($payment->earned_leave > 0)
                    {{eng_to_bn($payment->earned_leave)}} দিন অর্জিত ছুটি, 
                @endif
                @if($payment->sick_leave > 0)
                    {{eng_to_bn($payment->sick_leave)}} দিন অসুস্থতা ছুটি  
                @endif

                এবং ({{eng_to_bn($payment->earned_leave)}} + {{eng_to_bn($payment->earned_leave)}}) = {{eng_to_bn($totalLeave)}}, (১২০-{{eng_to_bn($totalLeave)}}) = {{eng_to_bn($payment->benefits_day)}} দিনের বিনা বেতনে ছুটি)  
            </strong>
            <table style="border: none;" width="100%" cellpadding="3" width="100%">
                <tr>
                    <td style="width: 300px;line-height: 1.5"> {{eng_to_bn($totalLeave)}} দিনের মোট মজুরী</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($leavePay))}}</span> টাকা ({{eng_to_bn($payment->earned_leave)}} দিন অর্জিত ছুটি + {{eng_to_bn($payment->earned_leave)}} দিন অসুস্থতা ছুটি)</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">বিনা বেতনে ছুটি</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($payment->benefits_day))}}</span> দিন</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">মোট মজুরী</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->ben_current_salary))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">বাড়ি ভাড়া</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->ben_house_rent))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->food + $benefits->transport + $benefits->medical))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">বাড়ি ভাড়া + যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($benefits->ben_house_rent + $benefits->food + $benefits->transport + $benefits->medical))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">০১ দিনের বাড়ি ভাড়া + যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>=  <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($payment->per_day_benefit))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">{{eng_to_bn(bn_money($payment->benefits_day))}} দিনের বাড়ি ভাড়া + যাতায়াত, চিকিৎসা ও খাদ্য ভাতা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money(ceil($payment->benefits_day * $payment->per_day_benefit)))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">{{eng_to_bn($totalLeave)}} দিনের ছুটির টাকা</td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($leavePay))}}</span> টাকা</td>
                </tr>
                <tr>
                    <td style="width: 300px;line-height: 1.5">সর্বমোট ১২০ দিনের প্র্যাপ্য </td>
                    <td>= <span style="display: inline-block;width: 80px;text-align: right;">{{eng_to_bn(bn_money($payment->first_payment + $payment->second_payment))}} </span> টাকা</td>
                </tr>
                
            </table >
            <!-- <table class="table-bordered" style="text-align: center;width: 700px; margin: 30px 0 !important;">
                <tr>
                    <th>১ম কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:20px 10px;"><p style="width:300px;line-height: 1.5;">{{eng_to_bn($totalLeave)}} দিনের ছুটির টাকা ও (৬০ - {{eng_to_bn($totalLeave)}}) = {{eng_to_bn(60 - ($totalLeave))}} দিনের <br> বিনা বেতনে ছুটির টাকা</p>   </td>
                    <td style="padding:20px 10px;"><p style="width: 100px;"><b>{{eng_to_bn(bn_money($payment->first_payment))}}</b></p></td>
                    <td style="padding:20px 10px;"></td>
                </tr>
            </table> -->
            <table class="table-bordered" style="text-align: center;width: 700px; ">
                <tr>
                    <th>২য় কিস্তির টাকা</th>
                    <th>টাকার পরিমান</th>
                    <th>বিল গ্রহিতার স্বাক্ষর</th>
                <tr>
                    <td style="padding:20px 10px;"><p style="width:300px;">৬০  দিনের বিনা বেতনে ছুটির টাকা</p>   </td>
                    <td style="padding:20px 10px;"><p style="width: 100px;"><b>{{eng_to_bn(bn_money($payment->second_payment))}}</b></p></td>
                    <td style="padding:20px 10px;"></td>
                </tr>
            </table>
        
            
        @endif
       
        <table style="margin-top:10px; position:absolute; bottom:0px;" width="100%" cellpadding="3" border="0">
            
            <tr style="width: 100%">
                <td style="text-align: center;">
                    
                    প্রস্তুত/যাচাইকারী
                </td>
                <td style="text-align: center;">
                    

                    হিসাববিভাগ 
                </td>
                <td style="text-align: center;">
                    
                    ব্যাবস্থাপক<br>
                    মানবসম্পদ, প্রশাসন ও কমপ্লাইন্স
                </td>
                <td style="text-align: center;">
                    
                    @if($employee->as_unit_id == 2 && $employee->as_emp_type_id == 3)
                    উপ-মহাব্যবস্থাপক
                    @elseif(($employee->as_unit_id == 3 || $employee->as_unit_id == 8) && $employee->as_emp_type_id == 3)
                    সহঃ মহাব্যবস্থাপক
                    @else
                        @if($employee->as_unit_id == 1)
                        সিনিয়র ব্যবস্থাপক
                        @else
                        ব্যবস্থাপক 
                        @endif
                    @endif<br>
                    মানবসম্পদ, প্রশাসন ও কমপ্লাইন্স
                </td>
            </tr>
        </table>
    </div>
    @endif
</div>
