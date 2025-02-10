@php 
    $position = ['0','1','2','3','4','5','6','7','8','9', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $bnValue  = ['০','১','২','৩','৪','৫','৬','৭','৮','৯', 'জানুয়ারী', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর ', 'ডিসেম্বর']; 
@endphp
<style type="text/css" media="all">
    .pagebreak{page-break-after: always;}
    div,p,td,span,strong{line-height: 125%;padding: 0;margin: 0;}
    p{padding: 0;margin: 0;}
    @import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);
    @font-face { 
        font-family: Helvetica-Regular; src: url('/assets/fonts/helvetica/Helvetica-Regular.otf');
    }
    @font-face { 
        font-family: Helvetica-Condensed; src: url('/assets/fonts/helvetica/HelveticaLT-57.woff');
    }
    @font-face { 
        font-family: Helvetica-Medium; src: url('/assets/fonts/helvetica/HelveticaLTStd-67.woff');
    }
    @font-face { 
        font-family: Sutonny-MJ; src: url('/assets/fonts/SutonnyMJ-Regular.ttf');
    }
    @font-face { 
        font-family: Li-Ador; src: url('/assets/fonts/Li-Ador-Noirrit Regular.ttf');
    }
    body {
        font-family: Poppins,sans-serif;
    }
</style>
@if($type == "en")
    @php $chunkedEm = array_chunk($employees->toArray(), 8); @endphp
    @foreach($chunkedEm as $key1 => $emps)
        @foreach($emps as $key =>$associate )

        @php
            $input['issue'] = !isset($input['issue'])?date('Y-m-d'):$input['issue'];
            $input['disburse_date'] = !isset($input['disburse_date'])?date('Y-m-d'):$input['disburse_date'];
            if($input['issue'] == 'doj'){
                $issueDate = $associate->as_doj;
            }else{
                $issueDate = $input['disburse_date'];
            }
        @endphp
        @if($associate->as_emp_type_id != 3 && $associate->as_unit_id != 10)
        <table border="0" style="float:left;margin: 20px 10px;width: 204.2px;height: 323.2px;background:white;border:1px solid #999;margin-right: 0; border-collapse: unset; border-radius: 12.4px;">
            <tr>
                <td colspan="2" style="text-align: right; position:relative;">
                    <!-- <img style="margin: 0px auto; width: 130px; height: 130px; display: block; object-fit: contain; border-radius: 20%; margin-top: 27px;"  src="{{ url('assets/idcard/head/check.png') }}" > -->
                    <img style="margin: 0px auto; width: 130px; height: 130px; display: block; object-fit: contain; border-radius: 20%; margin-top: 27px;" src="{{url(emp_profile_picture($associate))}}" >
                    @if($associate->as_unit_id == 9)
                    <img style="position: absolute;width: 100%;top: -1.8px;right: 1.8px;" 
                        src="{{ url('assets/idcard/head/fcl_head.png') }}" alt="Logo">
                    @else
                    <img style="position: absolute;width: 100%;top: -1.8px;right: -1.8px;" 
                        src="{{ url('assets/idcard/head/common_head.png') }}" alt="Logo">
                    @endif
                </td>
            </tr>
            
            <tr>
                <td colspan="2" style="text-align: center;">
                    @if($associate->as_unit_id == 9)
                    <span style="display:block;font-size:8.37pt; margin-top: 4px; font-family:Helvetica-Regular; color: #59595B;line-height: 15px;font-weight: 600;">{{$associate->as_name}}</span>
                    @else
                    <span style="display:block;font-size:8.37pt; margin-top: 5px; font-family:Helvetica-Regular; color: #59595B;line-height: 15px;font-weight: 600;">{{$associate->as_name}}</span>
                    @endif
                    <span style="display:block; font-size:8pt; font-family:Helvetica-Regular; color: #59595B;line-height: 13px;">
                        {{$associate->hr_designation_name}} 
                        @if($associate->as_level != null)
                            - {{ $associate->as_level }}
                        @endif
                    </span>
                    <span style="display:block; font-size:8pt; font-family:Helvetica-Regular; color: #59595B;line-height: 13px;">{{$associate->hr_department_name}}</span>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-left: 5px; position: relative; text-align:center;">
                    <!-- <p style="display:block; font-family:Helvetica-Condensed; font-size:8pt; color: #59595B;line-height: 14px; margin-top: 3px;">Employee ID</p>
                    <span style="display:block; font-weight:700; font-family:Helvetica-Medium; font-size:8pt; color: #59595B;line-height: 13px;">
                        @php
                            $strId = (!empty($associate->associate_id)?
                        (substr_replace($associate->associate_id, "<big style='font-size:8.37pt'>".$associate->temp_id."</big>", 3, 6)):
                        '');
                        @endphp
                        {!!$strId!!}
                    </span> -->
                    <span style="display:block; font-weight:700; font-family:Helvetica-Medium; font-size: 8pt; color: #59595B;line-height: 14px; margin-top: 3px;">
                        
                        @php
                            $strId = (!empty($associate->associate_id)?
                        (substr_replace($associate->associate_id, "<big>".$associate->temp_id."</big>", 3, 6)):
                        '');
                        @endphp
                        ID: {!!$strId!!}
                    </span>
                    <span style="display:block; font-weight:700; font-family:Helvetica-Medium; font-size: 8pt; color: #59595B;">Blood Group: {{$associate->med_blood_group}} </span>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    @if(in_array($associate->as_unit_id, [2, 8]))
                    <img style="width: auto; height: 50px; margin-bottom: 13px; margin-top: 0px;" src="{{url(!empty($associate->hr_unit_logo)?$associate->hr_unit_logo:'')}}" alt="{{ $associate->hr_unit_name }}">
                    @else
                    <img style="width: auto; height: 42px; margin-bottom: 13px; margin-top: 8px;" src="{{url(!empty($associate->hr_unit_logo)?$associate->hr_unit_logo:'')}}" alt="{{ $associate->hr_unit_name }}">
                    @endif
                </td>
            </tr>
        </table>
        <table border="0" style="float:left;margin: 20px 10px;width: 204.2px;height: 323.2px;background:white;border:1px solid #999;margin-right: 0; border-collapse: unset; border-radius: 12px;">
            <tr style="position:relative; height: 35px; width:100%;">
                <td colspan="2" style="text-align: center;background: #59595B;width: 103%;color: #fff;position: absolute;left: -3px;border-radius: 11px 11px 0px 0px;top: -3px;">
                    <p style="display:block; font-family:Helvetica-Condensed; font-size: 5.4pt; line-height: 12px;padding: 10px;">
                        THIS IDENTITY CARD IS NOT TRANSFERABLE.<br>
                        IF LOST IT MUST BE REPORTED TO THE ISSUING AUTHORITY
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-left: 5px; position: relative; text-align:center; padding-top: 30px;">
                    <p style="display: block; font-family: Helvetica-Medium; font-size: 8.48pt; padding: 5px 5px; background: #59595B; color: #fff; border-radius: 4px; margin-left: 18px; margin-right: 18px; font-weight: 600;">
                        IF FOUND PLEASE RETURN TO:
                    </p>
                </td>
            </tr>
            @if($associate->as_location == 12)
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 10px;">
                    <span style="display:block; font-family: Helvetica-Medium; font-size: 10pt; font-weight: 600; margin-top: 2px; color:#59595B;">MBM Group (Corporate Office)</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 5px;">
                    <p style=" font-family: Helvetica-Condensed; font-size: 7pt; margin-top: 0px; margin-left: 10px; margin-right: 10px; color:#59595B; text-transform:uppercase;">
                        House-1358, Avenue-11, Mirpur DOHS,<br> Dhaka-1216.
                    </p>
                    <p style=" font-family: Helvetica-Condensed; font-size: 7pt; margin-top: 2px; margin-left: 12px; margin-right: 12px; color:#59595B;">Phone: +88 096 7841 1412 (Ext. - 1131)</p>
                    <p style=" font-family: Helvetica-Condensed; font-size: 7pt; margin-top: 1px; margin-left: 12px; margin-right: 12px; color:#59595B;">Email: hr@mbm.group</p>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 0px;">
                    <span style="display:block;font-family: Helvetica-Condensed; font-size: 7pt;font-weight:600; margin-top: 0px; color:#59595B;">ON EMERGENCY: +88 0170-937-9800</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 0px;">
                    <img style="height: 33px;margin-top: 3px;" src="{{asset('images/rsz_gorup_hr_signature.png')}}">
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <span style="font-family: Helvetica-Condensed; font-size: 6pt; border-top: 1px solid #ccc; padding-left: 15px; padding-right: 15px; padding-top: 3px; color:#59595B;">Unit Head Of HR</span>
                </td>
            </tr>
            
            @else
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 10px;">
                    <span style="display:block; font-family: Helvetica-Medium; font-size: 9pt; font-weight: 600; margin-top: 2px; color:#59595B;">{{$associate->hr_unit_name}}</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; @if($associate->as_unit_id == 8) padding-top: 1px; @else padding-top: 5px; @endif">
                    <p style=" font-family: Helvetica-Condensed; font-size: 7pt; margin-top: 0px; margin-left: 10px; margin-right: 10px; color:#59595B;">
                        {{$associate->hr_unit_address}}
                    </p>
                    <p style=" font-family: Helvetica-Condensed; font-size: 7pt; margin-top: 2px; margin-left: 12px; margin-right: 12px; color:#59595B;">Phone: {{$associate->hr_unit_telephone}}</p>
                    <p style=" font-family: Helvetica-Condensed; font-size: 7pt; margin-top: 1px; margin-left: 12px; margin-right: 12px; color:#59595B;">Email: {{$associate->hr_unit_email}}</p>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 0px;">
                    <span style="display:block;font-family: Helvetica-Condensed; font-size: 7pt;font-weight:600; margin-top: 0px; color:#59595B;">ON EMERGENCY: {{ $associate->hr_unit_emergency_contract }}</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 0px;">
                    @if($associate->hr_unit_authorized_signature)
                        <img style="height: 33px;margin-top: 3px;" src="{{asset($associate->hr_unit_authorized_signature)}}">
                    @else
                        <div style="padding-top: 10px;">&nbsp;</div>
                    @endif
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <span style="font-family: Helvetica-Condensed; font-size: 6pt; border-top: 1px solid #ccc; padding-left: 15px; padding-right: 15px; padding-top: 3px; color:#59595B;">Unit Head Of HR</span>
                </td>
            </tr>
            @endif
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 6px;">
                    <img style=" width: auto; height: 33px; margin-bottom: 14px;" src="{{ url('assets/idcard/mbm_group.png') }}">
                </td>
            </tr>
            
        </table>
        @else
        <table border="0" style="float:left;margin: 20px 10px;width: 200px;height: 290px;background:white;border:1px solid #333;margin-right: 0;">
            <tr>
                <td style="padding-left: 5px;">
                    <span style="width:100px;display:block;line-height:16px;font-size:12px;font-weight:700">{{$associate->hr_unit_name}}</span>
                    
                </td>
                <td style="text-align: right;padding-right:5px;"><img style="width:55px;height:28px;margin-left: auto;" src="{{url(!empty($associate->hr_unit_logo)?$associate->hr_unit_logo:'')}}" alt="Logo"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <img style="margin:0px auto;width:75px;height:75px;display:block" src="{{url(emp_profile_picture($associate))}}" >
                </td>

            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <strong style="display:block;font-size:11px;font-weight:700">{{$associate->as_name}}</strong>
                    <span style="display:block;font-size:9px">
                        {{$associate->hr_designation_name}} 
                        @if($associate->as_level != null)
                            - {{ $associate->as_level }}
                        @endif
                    </span>
                    <strong style="display:block;font-size:9px;">Dept: {{$associate->hr_department_name}}</strong>
                    <strong style="display:block;font-size:9px;">Sec: {{$associate->hr_section_name}}</strong>
                    <span style="display:block;font-size:9px">DOJ: {{date("d-M-Y", strtotime($associate->as_doj))}}</span>
                    @if(!in_array($associate->as_unit_id, [1,4,5,9]))
                    <span style="display:block;font-size:9px">Previous ID: {{$associate->as_oracle_code}}</span>
                    @endif
                    <span style="display:block;font-size:9px">Issue Date: {{date("d-M-Y", strtotime($issueDate))}}</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-left: 5px; position: relative;">
                    <strong style="display:block;font-size:12px">
                        @php
                            $strId = (!empty($associate->associate_id)?
                        (substr_replace($associate->associate_id, "<big style='font-size:18px'>".$associate->temp_id."</big>", 3, 6)):
                        '');
                        @endphp
                        {!!$strId!!}
                    </strong>
                    <strong style="display:block;font-size: 10px;">Blood Group: {{$associate->med_blood_group}}</strong>
                    @php
                        
                        $url = "https://api.qrserver.com/v1/create-qr-code/?size=40x40&data=".$associate->associate_id;
                    @endphp
                    <img src="{{ $url }}" rel="nofollow" alt="qr code" style="position: absolute; top: 2px; right: 11px; height: 35px;">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    
                </td>
            </tr>
            <tr>
                <td style="text-align: left;padding-left: 5px;padding-top: 20px;">
                    <strong style="font-size:9px;;">Signature</strong>
                </td>
                <td style="text-align: center;padding-right:5px;padding-top: 20px;">
                    
                    <strong style="font-size:9px">
                        Authority</strong>
                </td>
            </tr>
        </table>
        @endif
        @endforeach
        <div class="pagebreak"></div> 
    @endforeach
@endif

@if($type == "bn")
    @php $chunkedEm = array_chunk($employees->toArray(), 4); @endphp
    @foreach($chunkedEm as $key1 => $emps)
        @foreach($emps as $key =>$associate )
        @php
            if($input['issue'] == 'doj'){
                $issueDate = $associate->as_doj;
            }else{
                $issueDate = $input['disburse_date'];
            }
        @endphp
        <table border="0" style="float:left;margin: 20px 10px;width: 200px;height: 290px;background:white;border:1px solid #333;margin-right: 0;">
            <tr>
                <td style="padding-left: 5px;">
                    <span style="width:135px;display:block;line-height:16px;font-size:11px;font-weight:700">{{$associate->hr_unit_name_bn}}</span>
                    
                </td>
                <td style="text-align: right;padding-right:5px;"><img style="width:55px;height:28px;margin-left: auto;" src="{{url(!empty($associate->hr_unit_logo)?$associate->hr_unit_logo:'')}}" alt="Logo"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <img style="margin:0px auto;width:75px;height:75px;display:block" src="{{url(emp_profile_picture($associate))}}" >
                </td>

            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <strong style="display:block;font-size:10px;font-weight:700"> {{($associate->hr_bn_associate_name?$associate->hr_bn_associate_name:null)}}</strong>
                    <strong style="display:block;font-size:9px">পদবীঃ {{$associate->hr_designation_name_bn?$associate->hr_designation_name_bn:null}}</strong>
                    
                    @if($associate->as_unit_id == 3)
                    <strong style="display:block;font-size:9px">গ্রেডঃ {{ eng_to_bn($associate->grade_name) }}, লাইনঃ {{ $associate->hr_line_name }}</strong>
                    @endif
                    <strong style="display:block;font-size:9px;">সেকশনঃ {{($associate->hr_section_name_bn?$associate->hr_section_name_bn:null)}}</strong>
                    <strong style="display:block;font-size:9px;">বিভাগঃ {{($associate->hr_department_name_bn?$associate->hr_department_name_bn:null)}}</strong>
                    <strong style="display:block;font-size:9px">যোগদানের তারিখ: 
                        {{str_replace($position, $bnValue, (date("d M, Y", strtotime($associate->as_doj))))}} ইং

                    </strong>
                    <!-- @if(!in_array($associate->as_unit_id, [1,2,3,4,5,9]))
                    <strong style="display:block;font-size:9px;">পূর্বের আইডিঃ {{($associate->as_oracle_code?$associate->as_oracle_code:null)}}</strong>
                    @endif -->
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-left: 5px;text-align: center;">
                    <strong style="display:block;font-size:12px">
                        @php
                            $strId = (!empty($associate->associate_id)?
                        (substr_replace($associate->associate_id, "<big style='font-size:18px'>".$associate->temp_id."</big>", 3, 6)):
                        '');
                        @endphp
                        আইডিঃ {!!$strId!!}
                    </strong>
                </td>
            </tr>
            
            <tr>
                <td colspan="2" style="width: 100%;">
                    <div style="display: flex;justify-content: space-between;">
                        
                        <div style="text-align: left;padding-left: 5px;padding-top: 25px;width: 50%;">
                            <br>
                            <strong style="font-size:9px;;">শ্রমিকের স্বাক্ষর</strong>
                        </div>
                        <div style="text-align: center;padding-right:5px;">
                            @if($associate->hr_unit_authorized_signature)
                            <img style="height: 35px;margin-top: 9px;" src="{{asset($associate->hr_unit_authorized_signature)}}">
                            @else
                            <div style="height: 6px;margin-top: -8px;margin-left: auto;"></div>
                            {{-- <img style="height: 30px;margin-top: -8px;margin-left: auto;" src=""></img> --}}
                            @endif
                            <br>
                            <strong style="font-size:9px;right: 0;width: 100px;white-space: nowrap;">
                            মালিক/ব্যবস্থাপক</strong>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
        <table border="0" style="float:left;margin: 20px 10px; width: 200px;height: 290px;background:white;border:1px solid #333;margin-right: 0;">
            
            <tr>
                <td style="padding-left:5px; position:relative;">
                    
                    <strong style="display:block;font-size: 10px;padding-bottom:5px;">রক্তের গ্রুপঃ &nbsp;{{($associate->med_blood_group?$associate->med_blood_group:null)}}</strong>
                    <strong style="display:block;font-size: 10px;padding-bottom:5px;">স্থায়ী ঠিকানাঃ &nbsp;{{($associate->hr_bn_permanent_village?$associate->hr_bn_permanent_village.", ":null)}} {{($associate->hr_bn_permanent_po?$associate->hr_bn_permanent_po.", ":null)}}
                        @if($associate->emp_adv_info_per_upz)
                            @if(isset($upzillas[$associate->emp_adv_info_per_upz]))
                                {{$upzillas[$associate->emp_adv_info_per_upz]}},
                            @endif
                        @endif
                        @if($associate->emp_adv_info_per_dist)
                            @if(isset($districts[$associate->emp_adv_info_per_dist]))
                                {{$districts[$associate->emp_adv_info_per_dist]}}
                            @endif
                        @endif

                    </strong>
                    @if($associate->as_unit_id == 2)
                    <strong style="display:block;font-size:9px">কাজের ধরন: স্থায়ী</strong>
                    @endif
                    <strong style="display:block;font-size:9px;padding-bottom:5px;">প্রদানের তারিখ: 
                        {{str_replace($position, $bnValue, (date("d M, Y", strtotime($issueDate))))}} ইং
                    </strong>
                    <strong style="display:block;font-size: 10px;padding-bottom:5px;">জরুরী মোবাইল নং -  
                        @if($associate->as_contact)
                            {{str_replace($position, $bnValue, $associate->as_contact)}}
                        @endif
                    </strong>
                    <strong style="display:block;font-size: 10px;">জাতীয় পরিচয়পত্রঃ  
                        @if($associate->emp_adv_info_nid)
                            {{str_replace($position, $bnValue, $associate->emp_adv_info_nid)}}
                        @endif
                    </strong>
                    <strong style="display:block;font-size: 10px;"> &nbsp; </strong>
                    @php
                        $url = "https://api.qrserver.com/v1/create-qr-code/?size=40x40&data=".$associate->associate_id;
                    @endphp
                    <img src="{{ $url }}" rel="nofollow" alt="qr code" style="position: absolute; bottom: -30px; height: 40px; left: 35%;">
                </td>
            </tr>
            <tr>
                <td style="padding-left:5px; padding-top:10px;">
                    <strong style="display:block;font-size: 10px;"> &nbsp; </strong>
                    <strong style="display:block;font-size: 10px; text-align: center;">
                        কারখানা/প্রতিষ্ঠানের ঠিকানাঃ <br>  
                        @if($associate->hr_unit_address_bn)
                        {!!$associate->hr_unit_address_bn!!}
                        @endif
                    </strong>
                    <br>
                    <strong style="display:block;font-size: 10px; text-align: center;">
                        টেলিফোন নং: {{$associate->hr_unit_telephone??''}}
                    </strong>
                    <!-- <strong style="display:block;font-size:9px;text-align: center;">প্রদানের তারিখ: 
                        {{str_replace($position, $bnValue, (date("d M, Y", strtotime($issueDate))))}} ইং
                    </strong> -->
                    <strong style="display:block;font-size:9px;text-align: center;">মেয়াদঃ চাকুরী নিষ্পত্তি র্পযন্ত
                    </strong>
                </td>
            </tr>
            <tr>
                <td style="padding-left:5px;">
                    
                    <strong style="display:block;font-size: 10px; text-align: center;">
                    উক্ত পরিচয়পত্র হারাইয়া গেলে তাৎক্ষনিক ব্যবস্থাপনা কর্তৃপক্ষকে জানাইতে হইবে।
                    </strong>
                </td>
            </tr>
            
        </table>
            
        @endforeach
        <div class="pagebreak"></div>
    @endforeach

@endif
@if($type == "exit")
    @php $chunkedEm = array_chunk($employees->toArray(), 8); @endphp
    @foreach($chunkedEm as $key1 => $emps)
        @foreach($emps as $key =>$associate )
        @php
            $input['issue'] = !isset($input['issue'])?date('Y-m-d'):$input['issue'];
            $input['disburse_date'] = !isset($input['disburse_date'])?date('Y-m-d'):$input['disburse_date'];
            if($input['issue'] == 'doj'){
                $issueDate = $associate->as_doj;
            }else{
                $issueDate = $input['disburse_date'];
            }
        @endphp
        <table border="0" style="float:left;margin: 20px 10px;width: 200px;height: 319px;background:white;border:1px solid #999;margin-right: 0; border-collapse: unset;">
            <tr>
                <td colspan="2" style="text-align: right; position:relative;">
                    
                    <img style="margin: 0px auto; width: 105px; height: 105px; display: block; object-fit: contain; border-radius: 20%; margin-top: 40px;" src="{{url(emp_profile_picture($associate))}}" >
                    
                    <img style="position: absolute; width: 198.5px; top: -2.4px; right: -2.4px; height: 152px;" 
                        src="{{ url('assets/idcard/head/emergency-card-front.png') }}" alt="Logo">
                    
                </td>
            </tr>
            
            <tr>
                <td colspan="2" style="text-align: center;">
                    
                    <span style="display:block;font-size:10pt; margin-bottom: 4px; font-family:Li-Ador; color: #59595B;line-height: 15px;">{{($associate->hr_bn_associate_name?$associate->hr_bn_associate_name:null)}}</span>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-left: 5px; position: relative; text-align:center;">
                    <span style="display:block; font-size:7.63pt; font-family:Sutonny-MJ; color: #59595B;line-height: 15px;">
                        পদবীঃ {{$associate->hr_designation_name_bn?$associate->hr_designation_name_bn:null}}
                    </span>
                    <span style="display:block; font-size:7.63pt; font-family:Sutonny-MJ; color: #59595B;line-height: 15px;">বিভাগঃ {{($associate->hr_department_name_bn?$associate->hr_department_name_bn:null)}} ({{$associate->hr_section_name_bn?$associate->hr_section_name_bn:null}})</span>
                    <span style="display:block; font-weight:500; font-size:7.63pt;  color: #59595B;line-height: 15px;">
                        
                        @php
                            $strId = (!empty($associate->associate_id)?
                        (substr_replace($associate->associate_id, "<big style='font-size:8.37pt'>".$associate->temp_id."</big>", 3, 6)):
                        '');
                        @endphp
                        আইডিঃ{!!$strId!!}
                    </span>
                    <span style="display:block; font-weight:500;  font-size:7.63pt; font-family:Sutonny-MJ; color: #59595B;line-height: 15px;">জরুরী মোবাইল নংঃ {{ $associate->hr_unit_emergency_contract }}</span>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    
                    @if(in_array($associate->as_unit_id, [2, 8]))
                    <img style="width: auto; height: 50px; margin-bottom: 10px; margin-top: 0px;" src="{{url(!empty($associate->hr_unit_logo)?$associate->hr_unit_logo:'')}}" alt="{{ $associate->hr_unit_name }}">
                    @else
                    <img style="width: auto; height: 42px; margin-bottom: 10px; margin-top: 8px;" src="{{url(!empty($associate->hr_unit_logo)?$associate->hr_unit_logo:'')}}" alt="{{ $associate->hr_unit_name }}">
                    @endif
                    
                </td>
            </tr>
        </table>
        <table border="0" style="float:left;margin: 20px 10px;width: 200px;height: 319px;background:white;border:1px solid #999;margin-right: 0; border-collapse: unset; border-radius: 0px;">
            <tr style=" position: relative; height:50px; width:100%;">
                <td colspan="2" style="text-align: center;">
                    <img style="width: 198px; position: absolute; left: -2px; height: auto; top: -2.2px;" src="{{ url('assets/idcard/head/emergency-card-back-top.png') }}" >
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 20px;">
                    <span style="display:block; font-family: Li-Ador; font-size: 9.57pt; font-weight: 500; margin-top: 2px; color:#59595B;">{{$associate->hr_unit_name_bn}}</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <p style=" font-size:6.6pt; font-family:Sutonny-MJ; margin-top: 0px; margin-left: 10px; margin-right: 10px; color:#59595B; line-height: 15px;">
                        অগ্নিকান্ড, ভূমিকম্প বা যে কোনো জরূরী মুহূর্তে 
                        <br>
                        কারখানা ত্যাগ করার সময় কার্ড টি মেইন<br> 
                        গেইট এ রাখা নির্দিষ্ট বিনে জমা দিন।
                    </p>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-top: 10px;">
                    <span style="display:block; font-family: Li-Ador; font-size: 9.57pt; font-weight: 500; margin-top: 2px; color:#59595B;">{{$associate->hr_unit_name_bn}}</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <p style="font-size:6.6pt; font-family:Sutonny-MJ; margin-top: 0px; margin-left: 10px; margin-right: 10px; color:#59595B;">
                        {!!$associate->hr_unit_address_bn!!}
                    </p>
                    
                    
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;padding-bottom: 20px; padding-top:10px;">
                    <span style="display:block;font-size:7.56pt; font-family:Sutonny-MJ;font-weight:500; margin-top: 0px; color:#59595B;">মেয়াদঃ চাকুরী নিষ্পত্তি র্পযন্ত</span>
                </td>
            </tr>
            
            
            <tr style=" position: relative; height:50px; width:100%;">
                <td colspan="2" style="">
                    <img style="width: 198px; right: -2.3px; height: auto; position: absolute; bottom: -2.5px;" src="{{ url('assets/idcard/head/emergency-card-back-down.png') }}" >
                </td>
            </tr>
            
        </table>
        @endforeach
        <div class="pagebreak"></div> 
    @endforeach
@endif