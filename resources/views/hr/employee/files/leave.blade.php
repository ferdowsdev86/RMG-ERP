<div class="row justify-content-center">
	<div class="col-sm-12 mt-2">
                            
        <button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('print-area')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i> </button>

    </div>
    <?php
        date_default_timezone_set('Asia/Dhaka');
        $en = array('0','1','2','3','4','5','6','7','8','9', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
        $bn = array('০', '১', '২', '৩',  '৪', '৫', '৬', '৭', '৮', '৯', 'জানুয়ারী', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর');
        $date = str_replace($en, $bn, date('Y-m-d H:i:s'));
        ?>
	<div id="print-area" class="col-sm-9">
		<style type="text/css">
				.mb-2 span {
				    width: 160px;
				    display: inline-block;
				}
				.d-flex{
                    display: flex;
                }
                .bordered{
                    border-bottom: 1px dotted #777;
                    flex-grow: 1;
                }
                p{
                    margin: 5px;padding:0;
                }
                
                .page-break p{
                    
                    line-height: 14px;
                }
                td{
                    
                    line-height: 17px;
                }

                .page-break{
                    page-break-after: always;
                }

                
                
			
		</style>
		<style type="text/css" media="print">
			.bn-form-output{padding:18pt 12pt }
		</style>
		@foreach($employees as $key => $emp)
        @if ($loop->first)
            @else
            <br>
            <br>
        @endif
		<div id="jc-{{$emp->associate_id}}" class="bn-form-output page-break" >
			@php
            	$des['bn'] = '';
            	$des['en'] = '';
            	$des['grade'] = '';
            	$un['name'] = '';
            	$un['address'] = '';
            	if(isset($designation[$emp->as_designation_id])){
            		$des['bn'] = $designation[$emp->as_designation_id]['hr_designation_name_bn'];
            		$des['en'] = $designation[$emp->as_designation_id]['hr_designation_name'];
            		$des['grade'] = $designation[$emp->as_designation_id]['hr_designation_grade'];
            	}
            	if(isset($unit[$emp->as_unit_id])){
            		$un['name'] = $unit[$emp->as_unit_id]['hr_unit_name_bn'];
            		$un['address'] = $unit[$emp->as_unit_id]['hr_unit_address_bn'];
            	}

            @endphp
            
            <center><b style="font-size:14px">ছুটির রেজিষ্টার ও ছুটির বহি</b></center>
            <br/>


            <p>প্রতিষ্ঠানের নামঃ&nbsp;{{$un['name']}}</p>
            <p>প্রতিষ্ঠানের ঠিকানাঃ&nbsp;{{ $un['address'] }}</p>

            <p class="d-flex"> 
                <font>শ্রমিকের নামঃ </font>
                <font class="pl-2" style="flex-grow:1;">
                    {{ (!empty($emp->hr_bn_associate_name)?$emp->hr_bn_associate_name:null) }}
                </font>
            </font>আইডিঃ<font style="width:20%;flex-grow: 1">&nbsp;
                {{ $emp->associate_id }}
            </font>
            </font>পদবীঃ<font style="width:20%;flex-grow: 1">&nbsp;
                {{ $des['bn'] }}
            </font>
            </p>
            <p>শ্রমিক রেজিষ্টারের ক্রমিক নংঃ&nbsp;{{ (!empty($emp->temp_id)?str_replace($en,$bn, $emp->temp_id):null) }}</p>
            <p class="d-flex">
                <font>বিভাগ বা শাখার নামঃ&nbsp;</font>
                <font style="flex-grow: 1;">
                    {{ 
                        !empty($department[$emp->as_department_id]['hr_department_name_bn'])
                        ? $department[$emp->as_department_id]['hr_department_name_bn']
                        : null 
                    }}
                </font>
                
            </font>নিয়োগের তারিখঃ<font style="width:20%;flex-grow: 1">&nbsp;
                {{ (!empty($emp->as_doj)?str_replace($en,$bn, date("d F, Y", strtotime($emp->as_doj))):null) }}
            </font>
            </p>
            <br>
            <table style="font-size:11px; border-collapse: collapse;" align="center" width="100%" border="1" cellspacing="0" cellpadding="4">
                <thead>
                    <tr>
                        <td align="center">বৎসরের প্রারম্ভে জমাকৃত বার্ষিক ছুটি</td>
                        <td align="center" colspan="3">কি ধরনের ছুটি চাওয়া হইয়াছে</td>
                        <td align="center">প্রত্যাখ্যান বা মূলতবি রাখা হইলে প্রত্যাখানের বা মূলতবীর কারন</td>
                        <td align="center"><font>ছুটি মঞ্জুরের তারিখ</font></td>
                        <td align="center"><font>কত দিন মঞ্জুর করা হইল</font></td>
                        <td align="center">বার্ষিক ছুটি নগদায়নের সংখ্যা ও অর্থ প্রদানের তারিখ</td>
                        <td align="center" colspan="3">অবশিষ্ট পাওনা ছুটির পরিমাণ</td>
                        <td align="center">শ্রমিকের স্বাক্ষর</td>
                        <td align="center">মালিক / ব্যবস্থাপকের স্বাক্ষর</td>
                    </tr>
                    <tr>
                        <td align="center"></td>
                        <td align="center">বার্ষিক</td>
                        <td align="center">নৈমিত্তিক</td>
                        <td align="center">অসুস্থ</td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center">বার্ষিক</td>
                        <td align="center">নৈমিত্তিক</td>
                        <td align="center">অসুস্থ</td>
                        <td align="center"></td>
                        <td align="center"></td>
                    </tr>
                    <tr>
                        <td align="center">(১)</td>
                        <td align="center">(২)</td>
                        <td align="center">(৩)</td>
                        <td align="center">(৪)</td>
                        <td align="center">(৫)</td>
                        <td align="center">(৬)</td>
                        <td align="center">(৭)</td>
                        <td align="center">(৮)</td>
                        <td align="center">(৯)</td>
                        <td align="center">(১০)</td>
                        <td align="center">(১১)</td>
                        <td align="center">(১২)</td>
                        <td align="center">(১৩)</td>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $casual = 10;
                        $sick = 14;
                        $carried = (isset($earnLeave[$emp->associate_id][0]->carried) && !empty($earnLeave[$emp->associate_id][0]->carried)) ? intval($earnLeave[$emp->associate_id][0]->carried) : 0;
                        $earned = (isset($earnLeave[$emp->associate_id][0]->carried) && !empty($earnLeave[$emp->associate_id][0]->carried)) ? intval($earnLeave[$emp->associate_id][0]->carried) : 0;
                    @endphp
                    @if (isset($leaveData[$emp->associate_id]))
                        @foreach ($leaveData[$emp->associate_id] as $monthly)
                            @php
                                $earnLeaveCalc = intval($monthly->earn);
                            @endphp
                            @foreach ($monthly->data as $lv)
                                @php
                                if($lv->leave_type == 'Casual'){
                                    $casual -= $lv->days;
                                }else if($lv->leave_type == 'Sick'){
                                    $sick -= $lv->days;
                                }else if($lv->leave_type == 'Earned') {
                                    if($monthly->month != 01){
                                        $earnLeaveCalc -= $lv->days;
                                    }else{
                                        $earned -= $lv->days;
                                    }                 
                                }
                            @endphp
                            <tr>
                                <td align="center">
                                    @if ($loop->first)
                                        @if($monthly->month == 01)
                                            {{ !empty($carried)?str_replace($en,$bn, $carried):null }}
                                        @else
                                            {{ !empty($earned + $monthly->earn)?str_replace($en,$bn, $earned + $monthly->earn):null }}
                                        @endif
                                    @endif
                                </td>                
                                <td align="center"><input type="checkbox" @if($lv->leave_type == 'Earned') checked @endif disabled /></td>
                                <td align="center"><input type="checkbox" @if($lv->leave_type == 'Casual') checked @endif disabled /></td>
                                <td align="center"><input type="checkbox" @if($lv->leave_type == 'Sick') checked @endif disabled /></td>
                                <td align="center"></td>
                                <td align="center">{{ (!empty($lv->leave_from)?str_replace($en,$bn, date("d F, Y", strtotime($lv->leave_from))):null) }}</td>
                                <td align="center">{{ !empty($lv->days)?str_replace($en,$bn, $lv->days):null }}</td>
                                <td align="center"></td>
                                <td align="center">
                                    @if (\Carbon\Carbon::parse($lv->leave_from)->month == 1)
                                        {{ !empty($earned)?str_replace($en,$bn, $earned):null }}
                                    @else
                                        {{ ($earned + $earnLeaveCalc) > 0?str_replace($en,$bn, $earned + $earnLeaveCalc):0 }}
                                    @endif
                                </td>
                                <td align="center">{{ (!empty($casual)?str_replace($en,$bn, $casual ?? 0):null) }}</td>
                                <td align="center">{{ (!empty($sick)?str_replace($en,$bn, $sick ?? 0):null) }}</td>
                                <td align="center"></td>
                                <td align="center"></td>
                            </tr>
                            @endforeach
                        @endforeach
                    @else
                        <tr>
                            <td align="center" colspan="13">
                                পাওয়া যায় নি
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>        
		</div>
		
		@endforeach
	</div>
</div>