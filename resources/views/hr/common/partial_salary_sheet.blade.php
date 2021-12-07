
<div id="payment_slip_data" style="font-size: 9px;">
    <div class="d-flex justify-content-between">
        <div class="action">
            <button type="button" onclick="printMe('partial_data')" class="btn btn-warning btn-sm" title="Print">
                <i class="fa fa-print"></i> 
            </button>
        </div>
        <div class="d-flex justify-content-between">
                @if($salary->disburse_date && $salary->disburse_date != '0000-00-00')
                @else
                <div class="has-float-label">
                    <input style="height: 30px;line-height: 30px;" type="date" class="form-control" name="print-date" id="print-date">
                    <label>Payment Date</label>
                </div> 
                <div class="ml-2">
                    {{-- <button class="btn btn-sm btn-primary">Pay</button> --}}
                </div>
                @endif
        </div>
    </div>

        <div class="tinyMceLetter" name="job_application" id="partial_data" style="font-size: 9px;">
            @include('hr.common.partial_salary_sheet_preview')
            <p style="margin-top: 30px;">{{$employee->hr_unit_name_bn??''}} এর কাছ থেকে আমি আমার সকল পাওনা বুঝিয়া পাইয়া নিম্নে স্বাক্ষর ও টিপসহি প্রদান করিলাম।</p>
            <div style="display:flex; justify-content: space-between;margin-top: 80px;">
                
                <table >
                    <tr>
                        <td>অনুলিপিঃ</td>
                    </tr>
                    <tr>
                        <td>১। হিসাব বিভাগ</td>
                    </tr>
                    <tr>
                        <td>২। ব্যাক্তিগত নথি</td>
                    </tr>
                    <tr>
                        <td>৩। অফিস কপি</td>
                    </tr>
                </table>
                
                <div style="margin-right:100px;width:150px; text-align: center;font-size: 12px; ">
                    <hr>
                    গ্রহীতার স্বাক্ষর
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        var dar = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        String.prototype.getDigitBanglaFromEnglish = function() {
            var retStr = this;
            for (var x in dar) {
                 retStr = retStr.replace(new RegExp(x, 'g'), dar[x]);
            }
            return retStr;
        };
        $(document).on('change', '#print-date', function(){
            const d = new Date($(this).val()),
                 ye = new Intl.DateTimeFormat('en', { year: 'numeric' }).format(d),
                 mo = new Intl.DateTimeFormat('en', { month: '2-digit' }).format(d),
                 da = new Intl.DateTimeFormat('en', { day: '2-digit' }).format(d),
                 nd = da+'-'+mo+'-'+ye;

            $('#new-date').html(nd.getDigitBanglaFromEnglish());
        });
    </script>