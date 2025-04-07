<div class="col-sm-12">

    <button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('print-area')" data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i class="las la-print"></i> </button>

</div>
<div  style="overflow: hidden; width:100%" id="print-area" style="">
    <style type="text/css">
        .page-break{
            page-break-after: always;
        }
        .page-break p{
            line-height: 19px;
        }
        .page-break b{
            line-height: 19px;
        }
        p { line-height:19px; }
        @page
        {
           
            /* this affects the margin in the printer settings */
            margin: 28mm 15mm 28mm 15mm;
        }
        @media print {
            .pagebreak { page-break-before: always; } /* page-break-after works, as well */
        }

    </style>

    <div class="offset-sm-2 col-sm-8 no-padding-left" id="payment_slip_data" >
        @foreach($employees as $emp)
            <div class="tinyMceLetter page-break" id="job_application" >
                <br>
                <br>
                <br>
                <h2 style="text-align:center; text-decoration: underline; font-weight:700; padding-top:10px;">SALARY CERTIFICATE</h2>
                <table border="0" style="width: 100%;">
                    <tr>
                        <td style="width: 20%;"><b>Date</b> </td>
                        <td><b>: {{ date('d-F-Y', strtotime($print_date)) }}</b> </td>
                    </tr>
                    <tr>
                        <td colspan="2"><br></td>
                    </tr>
                    <tr>
                        <td colspan="2"><p>This is to certify that <b style="font-weight:700">{{ $emp->as_name }} </b>has been working as a regular employee in our organization. <br>The employment details are as follows: </p></td>
                    </tr>
                    <tr>
                        <td colspan="2"><br></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Company</td>
                        <td><p>: {{ $unit[$emp->as_unit_id]['hr_unit_name'] }}(MBM Group)</p></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Job Status </td>
                        <td><p>: Permanent</p></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Joining date</td>
                        <td><p>: {{ date('d-F-Y', strtotime($emp->as_doj)) }}</p></td>
                    </tr>
                    
                    <tr>
                        <td style="width: 20%;">Retirement date</td>
                        <td><p>: N/A</p></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Gross Monthly salary</td>
                        <td><p>: BDT {{ bn_money($emp->ben_bank_amount) }}/= </p></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Employee Id</td>
                        <td><p>: {{ $emp->associate_id }} </p></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Designation</td>
                        <td><p>: {{ $designation[$emp->as_designation_id]['hr_designation_name'] }},  {{ $department[$emp->as_department_id]['hr_department_name'] }}</p></td>
                    </tr>
                    <tr>
                        <td style="width: 20%;">Account No</td>
                        <td><p>: {{ $emp->bank_no }} @if($emp->bank_name == 'dbbl')(Dutch-Bangla Bank PLC.)@endif</p></td>
                    </tr>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                </table>
                @php
                    $stamp = 0;
                    if(($emp->ben_cash_amount == 0 && $emp->as_ot == 0)){
                        $stamp = 10;
                    }
                    $deductSalary = $emp->ben_bank_amount-($emp->ben_tds_amount+$stamp);
                    $medical = $structure->medical;
                    $food = $structure->food;
                    $transport = $structure->transport;
                    $basic = ceil(($emp->ben_bank_amount-($medical+$food+$transport))/$structure->basic);
                    $houseRent = round($emp->ben_bank_amount-($medical+$food+$transport)-$basic);
                @endphp
                <p style="text-transform:capitalize; margin-top:8px; font-weight:700">Mode of salary payment:</p>

                <p>Through HSBC EFTN fund transfer: BDT {{ bn_money($deductSalary)}}/= (After Deductions) </p>

                <p style="margin-top:10px;"> Gross Monthly Salary Details: </p>

                <br>
                <div class="salary-break-down" style="">
                    <table class="table table-bordered" border="1" >
                        <tr>
                            <th style="width: 40%;">Particulars  </th>
                            <th><p style="width: 100px; white-space: nowrap; text-align: center;"> Amount (BDT) </p></th>
                            <th style="width: 40%;">Monthly Deduction   </th>
                            <th><p style="width: 100px;white-space: nowrap; text-align: center;"> Amount (BDT) </p></th>
                        </tr>
                        <tr>
                            <td style="width: 40%;">Basic </td>
                            <td><p style="text-align:right;">{{ bn_money($basic) }}</p></td>
                            <td style="width: 40%;">Tax (TDS) </td>
                            <td><p style="text-align:right;">{{ bn_money($emp->ben_tds_amount) }}</p></td>
                        </tr>
                        <tr>
                            <td style="width: 40%;">House rent allowance</td>
                            <td><p style="text-align:right;">{{ bn_money($houseRent) }}</p></td>
                            <td style="width: 40%;">Provident Fund </td>
                            <td><p style="text-align:right;">N/A</p></td>
                        </tr>
                        <tr>
                            <td style="width: 40%;">Medical allowance </td>
                            <td><p style="text-align:right;">{{ bn_money($medical) }}</p></td>
                             <td style="width: 40%;">Office Loan (if any)  </td>
                            <td><p style="text-align:right;">N/A</p></td>
                        </tr>
                        <tr>
                            <td style="width: 40%;">Conveyance </td>
                            <td><p style="text-align:right;">{{ bn_money($transport) }}</p></td>
                            <td style="width: 40%;">Stamp  </td>
                            <td><p style="text-align:right;">{{ bn_money($stamp) }}</p></td>
                        </tr>
                        <tr>
                            <td style="width: 40%;">Food </td>
                            <td><p style="text-align:right;">{{ bn_money($food) }}</p></td>
                            <td style="width: 40%;">  </td>
                            <td><p style="text-align:right;"></p></td>
                        </tr>
                        
                        <tr>
                            <td colspan="4" style="padding: 0px;"><hr style="margin:0px;"></td>
                        </tr>
                        <tr>
                            <td style="text-align:center;"><b>Total </b></td>
                            <td><p style="text-align:right; font-weight:700;">{{ bn_money($emp->ben_bank_amount) }}</p></td>
                            <td style="text-align:center;"><b>Total </b></td>
                            <td><p style="text-align:right; font-weight:700;">{{ bn_money($emp->ben_tds_amount+$stamp) }}</p></td>
                        </tr>
                    </table>
                </div>

                <br>
                <p> We hereby certify that the above-mentioned information is correct and accurate to the best of my knowledge. </p>
                <br>
                
                <br>
                <br>
                <p>Yours truly, </p>
                <p>For {{ $unit[$emp->as_unit_id]['hr_unit_name'] }} (MBM Group) </p>

                <br>
                <br>
                <br>
                <br>
                ----------------------------------------------------
                @if($authorized != null)
                <p style="margin-top:5px;">
                {{ $authorized->as_name }}
                </p>
                <p>{{ $designation[$authorized->as_designation_id]['hr_designation_name'] }} - {{ $department[$authorized->as_department_id]['hr_department_name'] }}</p>
                <p>Phone - {{ $authorized->as_contact }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>