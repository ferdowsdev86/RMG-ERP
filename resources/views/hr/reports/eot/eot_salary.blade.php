<button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('salary-print')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i></button>
<div id="salary-print">
    <style>
        @media print {
            .pagebreak {
                page-break-before: always !important;
            }
            .disburse-button {
                display: none;
            }
         td {
                white-space: nowrap;
            }
         th {
                white-space: nowrap;
            }
        }
    </style>
    @php $loc_count = 0; $total_emp = 0; $total_sal = 0; $salmonth = date_to_bn_month($input['year_month']); $month = date('M', strtotime($input['year_month'].'-01')); $year = date('Y', strtotime($input['year_month'].'-01')); $totalPayable
    = 0; $attendanceBonus = 0; $sl = 0; @endphp @php $pageno = 0; $tEmp = 0; $tStamp = 0; $tBonus = 0;
   
    @endphp



    <table class="table table-borderless text-center" style="width: 100%;">
        <tr>
            <th>
                <h2 style="padding:2px; margin:2px;">{{$unitInfo?$unitInfo['hr_unit_name']:''}}</h2>
                <h4 style="padding:2px; margin:2px;">{{$unitInfo?$unitInfo['hr_unit_address']:''}}</h4>
                <h4 style="padding-top:0px; margin-top:0px;">E-OT Payment Sheet for the month of {{$month}}-{{$year}}</h4>
            </th>
        </tr>
    </table>

    <table class="table table-bordered">
        <tr>
            <th colspan="3" class="text-left">Section</th>
            <th colspan="3" class="text-left">Line</th>
            <th colspan="5"></th>
        </tr>
        <tr class="text-center active">
            <th class="vertical-align">SL. NO</th>
            <th class="vertical-align">Associate ID</th>
            <th class="vertical-align">Name</th>
            <th class="vertical-align">Designation</th>
            <th class="vertical-align">Doj</th>
            <th class="vertical-align">Gross</th>
            <th class="vertical-align">Basic</th>
            <th class="vertical-align">OT Hours</th>
            <th class="vertical-align">OT Rate</th>
            <th class="vertical-align">Total Payable Amount</th>
            <th class="vertical-align">Signature</th>
        </tr>
        <tr class="text-center">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    {{--
    <style type="text/css">
        .page-break-{{$pageno}}{
            page-break-after: avoid; !important;
        }
    </style>
    --}}
</div>

{{-- modal --}}
<div class="item_details_section">
    <div class="overlay-modal overlay-modal-details" style="margin-left: 0px; display: none;">
        <div class="item_details_dialog show_item_details_modal" style="min-height: 115px;">
            <div class="fade-box-details fade-box">
                <div class="inner_gray clearfix">
                    <div class="inner_gray_text text-center" id="heading">
                        <h3 class="no_margin text-white">বেতন বিতরণ</h3>
                    </div>
                    <div class="inner_gray_close_button">
                        <a class="cancel_details item_modal_close" role="button" rel="tooltip" data-tooltip-location="left" data-tooltip="Close Modal">Close</a>
                    </div>
                </div>

                <div class="inner_body" id="modal-details-content" style="display: none;">
                    <div class="inner_body_content">
                        <input type="hidden" name="id" value="" id="modal-id" />
                        <input type="hidden" name="associateId" value="" id="modal-associateId" />
                        <input type="hidden" name="month" value="" id="modal-month" />
                        <input type="hidden" name="year" value="" id="modal-year" />
                        <h3 class="text-center"><strong class="f22" id="disbursed_name"></strong></h3>
                        <h4 class="text-center" id="disbursed_post"></h4>
                        <h4 class="text-center" id="disbursed_id"></h4>
                        <h4 class="text-center" id="disbursed_body"></h4>
                    </div>
                    <div class="inner_buttons">
                        <button class="okay_modal_button confirm-disbursed" id="confirm-disbursed" type="submit" tabindex="0">
                            Confirm
                        </button>
                        <a class="cancel_modal_button cancel_details" role="button"> Cancel </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
