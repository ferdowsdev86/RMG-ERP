<button type="button" onclick="printMe('payment_slip_data')" class="btn btn-warning" title="Print">
    <i class="fa fa-print"></i> 
</button>
<div class="col-xs-12 no-padding-left" id="payment_slip_data" style="font-size: 12px;">
    <div class="tinyMceLetter" name="job_application" id="job_application" style="font-size: 12px;text-align: left;">
        @include('hr.common.end_of_job_preview')
       
        <table style=" " width="100%" cellpadding="3" border="0">
            
            <tr style="width: 100%">
                <td style="text-align: center;">
                    <br><br><br>
                    প্রস্তুত
                </td>
                <td style="text-align: center;">
                    <br><br><br>
                    যাচাইকারী
                </td>
                <td style="text-align: center;">
                    <br><br><br>

                    হিসাববিভাগ 
                </td>
                <td style="text-align: center;">
                    <br><br><br>
                    সিনিয়র ব্যাবস্থাপক/ব্যাবস্থাপক<br>
                    মানবসম্পদ, প্রশাসন ও কমপ্লাইন্স
                </td>
                <td style="text-align: center;">
                    <br><br><br>
                    @if($employee->as_unit_id == 1)
                    উপমহাব্যাবস্থাপক
                    @else
                    মহাব্যাবস্থাপক
                    @endif
                    <br>
                    মানবসম্পদ, প্রশাসন ও কমপ্লাইন্স
                </td>
            </tr>
            <tr>
                <td colspan="5"></td>
            </tr>
            <tr>
                <td colspan="5">{{$employee->hr_unit_name_bn??''}} এর কাছ থেকে আমি আমার সকল পাওনা বুঝিয়া পাইয়া নিম্নে স্বাক্ষর ও টিপসহি প্রদান করিলাম</td>
            </tr>
            <tr style="width: 100%">
                <td colspan="4">
                </td>
                <td style="text-align: center;">
                    <br><br><br>
                    গ্রহীতার স্বাক্ষর
                </td>
            </tr>
        </table>
        <br>
        
        <p>অনুলিপিঃ</p>
        <p>১। হিসাববিভাগ</p>
        <p>২। ব্যাক্তিগত নথি</p>
        <p>৩। অফিস কপি</p>
    </div>
</div>