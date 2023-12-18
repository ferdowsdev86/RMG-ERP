<div class="row justify-content-center">
    <div class="col-sm-12 mt-2">
        <button class="btn btn-sm btn-primary hidden-print" onclick="performanceApprisal('print-area')"
            data-toggle="tooltip" data-placement="top" title="Print" data-original-title="Print Report"><i
                class="las la-print"></i> </button>
    </div>

    <div id="print-area" class="col-sm-9">
        <style type="text/css">
            .mb-2 span {
                width: 160px;
                display: inline-block;
            }

            p,
            b {
                font-size: 12px !important;
            }

            .page-break {
                page-break-after: always;
            }

            .page-break p {

                line-height: 16px;
            }

            .page-break b {

                line-height: 16px;
            }

            @page {
                size: auto;
                /* auto is the initial value */

                /* this affects the margin in the printer settings */
                margin-top: 25mm;
            }

            .table-data-width td {
                width: 250px !important;

            }

            .fbb-700 {
                font-weight: 700;
                color: black;
            }

            .fbb-500 {
                font-weight: 500;
                color: black;
                font-size: 11px;
            }

            .fbb-600 {
                font-weight: 600;
                color: black;
            }

            .fs-italic {
                font-style: italic;
            }

            .signature-top-border {
                border-top: 1px solid black;
            }

            .b-1p-b {
                border: 1px solid black;
            }

            .b-2p-b {
                border: 2px solid black;
            }

            @media print {

                h2 {
                    font-size: 9pt;
                    padding: 0;
                    margin: 0;
                    line-height: 110%;
                }

                h3 {
                    font-size: 9pt;
                    padding: 0;
                    margin: 0;
                    line-height: 110%;
                }

                div,
                p,
                td,
                span,
                strong,
                th,
                b {
                    line-height: 100%;
                    padding: 0;
                    margin: 0;
                    font-size: 8pt;
                }

                p {
                    padding: 0;
                    margin: 0;
                }

                @import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);

                body {
                    font-family: Poppins, sans-serif;
                }

                .table {
                    width: 100%;
                }

                a {
                    text-decoration: none;
                }

                .table-bordered {
                    border-collapse: collapse;
                }

                .table-bordered th,
                .table-bordered td {
                    border: 1px solid #777 !important;
                    padding: 5px;
                }

                .no-border td,
                .no-border th {
                    border: 0 !important;
                    vertical-align: top;
                }

                .f-16 th,
                .f-16 td,
                .f-16 td b {
                    font-size: 16px !important;
                }

                .title-row {
                    width: 100% !important;
                }

                .cm-1 {
                    width: 30% !important;
                    float: left !important;
                }

                .cm-2 {
                    width: 45% !important;
                    float: left !important;
                }

                .cm-3 {
                    width: 25% !important;
                    float: left !important;
                }

                .cm-3 img {
                    float: right !important;
                }

                .text-center-print {
                    text-align: center !important;
                }

                .text-right-print {
                    text-align: right !important;
                }

                .b-1p-b-pr {
                    border: 1px solid black !important;
                }

                .fnt-size-pr {
                    font-size: 8pt !important;
                    font-weight: 500 !important;
                }

                .fnt-style-grade {
                    font-size: 8pt !important;
                    font-weight: 700 !important;
                    background: #e6e6e6 !important;
                }

                .td-fnt-size-pr {
                    font-size: 7pt !important;
                }

                .print-margin-left {
                    margin-left: 15% !important;
                }

                .print-padding {
                    padding: 5px !important;
                }

                .print-padding-left {
                    padding: 5px !important;
                }

                .pagebreak {
                    page-break-before: always;
                }

                /* page-break-after works, as well */
            }
        </style>

        @foreach($employees as $key => $emp)
        @php $date = $emp->as_doj; @endphp
        <div id="jc-{{$emp->associate_id}}" class="bn-form-output page-break" {{-- style="page-break-after: always;"
            --}}>
            @php
            $des['bn'] = '';
            $des['en'] = '';
            $des['grade'] = '';
            $un['name'] = '';
            $un['short_name'] = '';
            $un['address'] = '';
            $un['signature'] = '';
            $dept = '';
            if(isset($designation[$emp->as_designation_id])){
            $des['bn'] = $designation[$emp->as_designation_id]['hr_designation_name_bn'];
            $des['en'] = $designation[$emp->as_designation_id]['hr_designation_name'];
            $des['grade'] = $designation[$emp->as_designation_id]['hr_designation_grade'];
            }
            if(isset($unit[$emp->as_unit_id])){
            $un['name'] = $unit[$emp->as_unit_id]['hr_unit_name'];
            $un['short_name'] = $unit[$emp->as_unit_id]['hr_unit_short_name'];
            $un['address'] = $unit[$emp->as_unit_id]['hr_unit_address'];
            $un['signature'] = $unit[$emp->as_unit_id]['hr_unit_authorized_signature'];

            }

            if(isset($department[$emp->as_department_id])){
            $dept = $department[$emp->as_department_id]['hr_department_name'];
            }
            $sec = '';
            if(isset($section[$emp->as_section_id])){
            $sec = $section[$emp->as_section_id]['hr_section_name'];
            }
            if(isset($emp_type[$emp->as_emp_type_id])){
            $employee_type = $emp_type[$emp->as_emp_type_id]['hr_emp_type_name'];
            }

            @endphp
            <div class="row">
                <div class="col-md-12">
                    <div class="row title-row">
                        <div class="col-md-4 cm-1">
                            <p style="font-size: 14px !important;">Date: {{date('m/d/Y')}}</p>
                        </div>
                        <div class="col-md-4 cm-2">
                            <h3 class="text-center text-center-print fbb-700"
                                style="border:1px solid black;padding:5px; border-radius:3px;">PERFORMANCE APPRAISAL
                                FORM</h3>
                        </div>
                        <div class="col-md-4 cm-3">
                            <img style="width: 30%" src="{{ asset('images/login/logo.png') }}"
                                class="img-fluid float-right" alt="MBM">
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row">
                <div style="width:10%;"></div>
                <div style="width:80%;">
                    <table class="print-margin-left" style="width:100%;">
                        <tr>
                            <td class="fbb-600">
                                Mode of Appraisal:
                            </td>
                            <td>
                                <input type="checkbox" class="mt-2" id="t2" name="t2">
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;2 Months</label>&nbsp;&nbsp;

                            </td>
                            <td>
                                <input class="mt-2" type="checkbox" id="t2" name="t2">
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;6 Months</label>&nbsp;&nbsp;

                            </td>
                            <td>
                                <input class="mt-2" type="checkbox" id="t2" name="t2">
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;12 Months</label>&nbsp;&nbsp;

                            </td>
                            <td>
                                <input class="mt-2" type="checkbox" id="t2" name="t2">
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;Special</label>&nbsp;&nbsp;

                            </td>

                        </tr>
                    </table>
                </div>
                <div style="width:10%;"></div>
            </div>
            <br>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12">
                    <table class="print-padding-left" style="width:100%;">
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Business Unit</p>
                                <span class="fbb-500">
                                    : {{$un['name']}}
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Employee Type</p>
                                <span class="fbb-500">
                                    : {{$employee_type}}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Designation</p>
                                <span class="fbb-500">
                                    : {{$des['en']}}
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Employee ID</p>
                                <span class="fbb-500">
                                    : {{$emp->associate_id}}
                                </span>
                            </td>

                        </tr>
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Department</p>
                                <span class="fbb-500">
                                    : {{$dept}}
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Employee Name</p>
                                <span class="fbb-500">
                                    : {{$emp->as_name}}
                                </span>
                            </td>

                        </tr>
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Last
                                    Organization</p>
                                <span class="fbb-500">
                                    : {{$emp->emp_adv_info_pre_org}}
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Section</p>
                                <span class="fbb-500">
                                    : {{$sec}}
                                </span>
                            </td>

                        </tr>
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Supervisor</p>
                                <span class="fbb-500">
                                    : ......................
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Date of Joining </p>
                                <span class="fbb-500">
                                    : {{date('d-m-Y', strtotime($emp->as_doj))}}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Gross Pay</p>
                                <span class="fbb-500">
                                    : {{$emp->ben_current_salary}}
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">HOD </p>
                                <span class="fbb-500">
                                    : ......................
                                </span>
                            </td>

                        </tr>
                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Academic Qualification</p>
                                @php
                                    $edu = $educations[$emp->associate_id]??'';
                                    if($edu != ''){
                                        $educationDeg = $educationDegree[$edu]??'';
                                    }else{
                                        $educationDeg = '';
                                    }
                                @endphp
                                <span class="fbb-500">
                                    : {{ $educationDeg }}
                                </span>
                            </td>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Last Increment Details </p>
                                <span class="fbb-500">
                                    @php
                                        $incInfo = $increment_details[$emp->associate_id]??'';
                                    @endphp
                                    @if ($incInfo != '')
                                    : {{$incInfo->increment_amount}} (effective from {{date('d-m-Y',
                                    strtotime($incInfo->effective_date))}})
                                    @else
                                    : 
                                    @endif
                                    
                                </span>
                            </td>

                        </tr>

                        <tr>
                            <td class="text-left">
                                <p style="width: 45%; float:left">Related Experience </p>
                                <span class="fbb-500">
                                    @php
                                        $workEx = $emp->emp_adv_info_work_exp;
                                        $currentEx = \Carbon\Carbon::createFromFormat('Y-m-d', $emp->as_doj)->diff(\Carbon\Carbon::now())->format('%y.%m');
                                        $workExp = (float)$workEx + (float)$currentEx;
                                    @endphp
                                    : {{ $workExp }}
                                    @if($workExp != '')
                                    {{ ($workExp == 1)?'year':'years' }}
                                    @endif
                                </span>
                                <br>
                                <p style="width: 45%; float:left"> Experience IN {{$un['short_name']}} </p>
                                <span class="fbb-500">
                                    @php
                                        $workEx = $emp->emp_adv_info_work_exp;
                                        $currentEx = \Carbon\Carbon::createFromFormat('Y-m-d', $emp->as_doj)->diff(\Carbon\Carbon::now())->format('%y.%m');
                                        $workExp = (float)$currentEx;
                                    @endphp
                                    : {{ $workExp }}
                                    @if($workExp != '')
                                    {{ ($workExp == 1)?'year':'years' }}
                                    @endif
                                </span>
                            </td>

                            <td class="text-left">
                                <p style="width: 45%; float:left">Confirmation/Appraisal Date </p>
                                <span class="fbb-500">
                                    : 
                                </span>
                            </td>

                        </tr>
                    </table>
                </div>
            </div>


            <br>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12 p-0">
                    <h3 class="text-center fbb-700 fnt-style-grade text-center-print"
                        style="background: #e6e6e6;border-bottom:1px solid black;">Grade Determinants</h3>
                    <table class="print-padding-left" style="width:100%;">
                        <tr>
                            <td class="fs-italic fbb-700 td-fnt-size-pr">(E) Unsatisfactory: 0-2.00</td>
                            <td class="fs-italic fbb-700 td-fnt-size-pr">(D) Average: 2.01-2.99</td>
                            <td class="fs-italic fbb-700 td-fnt-size-pr">(C) Good: 3.00-3.59</td>
                            <td class="fs-italic fbb-700 td-fnt-size-pr">(B) Very Good: 3.60-4.49</td>
                            <td class="fs-italic fbb-700 td-fnt-size-pr">(A) Outstanding: 4.50-5.00</td>
                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12 p-0">
                    <table style="width:100%;" class="table table-bordered" border="1">
                        <tr>
                            <td class="b-1p-b text-center text-center-print" rowspan="2">SN</td>
                            <td class="b-1p-b text-center text-center-print" rowspan="2">Criteria</td>
                            <td class="b-1p-b text-center text-center-print" colspan="5">Supervisor & HOD</td>
                            <td class="b-1p-b text-center text-center-print" colspan="5">Factory Head</td>
                            <td class="b-1p-b text-center text-center-print" colspan="5">Unit HR Head</td>
                            <td class="b-1p-b text-center text-center-print" rowspan="2">Comments</td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">1</td>
                            <td class="b-1p-b text-center text-center-print">2</td>
                            <td class="b-1p-b text-center text-center-print">3</td>
                            <td class="b-1p-b text-center text-center-print">4</td>
                            <td class="b-1p-b text-center text-center-print">5</td>
                            <td class="b-1p-b text-center text-center-print">1</td>
                            <td class="b-1p-b text-center text-center-print">2</td>
                            <td class="b-1p-b text-center text-center-print">3</td>
                            <td class="b-1p-b text-center text-center-print">4</td>
                            <td class="b-1p-b text-center text-center-print">5</td>
                            <td class="b-1p-b text-center text-center-print">1</td>
                            <td class="b-1p-b text-center text-center-print">2</td>
                            <td class="b-1p-b text-center text-center-print">3</td>
                            <td class="b-1p-b text-center text-center-print">4</td>
                            <td class="b-1p-b text-center text-center-print">5</td>


                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">1</td>
                            <td class="b-1p-b">Job Knowledge</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">2</td>
                            <td class="b-1p-b">Performance</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">3</td>
                            <td class="b-1p-b">Working capability with less supervision</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">4</td>
                            <td class="b-1p-b">Integrity & dependability</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">5</td>
                            <td class="b-1p-b">Future Potentiality</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">6</td>
                            <td class="b-1p-b">Pro-activeness</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">7</td>
                            <td class="b-1p-b">Leadership & decision making skills</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">8</td>
                            <td class="b-1p-b">Relation with coworkers & subordinates</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">9</td>
                            <td class="b-1p-b">Communication skills</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-center text-center-print">10</td>
                            <td class="b-1p-b">Attendance & discipline</td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                        <tr>
                            <td class="b-1p-b text-right text-center-print" colspan="2">Total Score:</td>
                            <td class="b-1p-b" colspan="5"></td>
                            <td class="b-1p-b" colspan="5"></td>
                            <td class="b-1p-b" colspan="5"></td>
                            <td class="b-1p-b"></td>
                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12">
                    <table style="width:100%;">
                        <tr>
                            <td>
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;Confirmation</label>&nbsp;&nbsp;
                                <input type="checkbox" class="mt-2" id="t2" name="t2">
                            </td>
                            <td>
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;Extension</label>&nbsp;&nbsp;
                                <input class="mt-2" type="checkbox" id="t2" name="t2">
                            </td>
                            <td>
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;Increment</label>&nbsp;&nbsp;
                                <input class="mt-2" type="checkbox" id="t2" name="t2">
                            </td>
                            <td>
                                <label class="fbb-600" for="t2">&nbsp;&nbsp;Promotion</label>&nbsp;&nbsp;
                                <input class="mt-2" type="checkbox" id="t2" name="t2">
                            </td>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <h3 class="fbb-600 fs-italic fnt-size-pr">Observation/Recommendation of Supervisor/HOD</h3>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <br>
                            <br>
                            <br>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <h3 class="fbb-600 fs-italic fnt-size-pr">Observation/Recommendation of Supervisor/HOD</h3>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <br>
                            <br>
                            <br>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <h3 class="fbb-600 fs-italic fnt-size-pr">Observation/Recommendation of Unit HR :</h3>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <br>
                            <br>
                            <br>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <div class="row b-1p-b-pr b-2p-b">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <h3 class="fnt-size-pr print-padding">Recommended Increment Amount & Position (If Any):
                            </h3>

                        </tr>
                    </table>
                </div>
            </div>
            <div class="row"
                style="border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black;">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <h3 class="fnt-size-pr print-padding">Approved Increment Amount & Position (If Any):</h3>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            <div class="row">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <td class="signature-top-border text-center text-center-print"> Supervisor/HOD</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td class="signature-top-border text-center text-center-print"> Factory Head/COO</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td class="signature-top-border text-center text-center-print"> Unit HR</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td class="signature-top-border text-center text-center-print"> Corporate HR</td>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            <div class="row">
                <div class="col-md-12">

                    <table style="width:100%;">
                        <tr>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td class="signature-top-border text-center text-center-print"> CEO</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td class="signature-top-border text-center text-center-print"> DMD</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>
                            <td> &nbsp;&nbsp;&nbsp;&nbsp;</td>

                        </tr>
                    </table>
                </div>
            </div>
            <br>
        </div>

        @endforeach
    </div>
</div>