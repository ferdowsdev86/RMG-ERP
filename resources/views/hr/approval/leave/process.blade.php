<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="iq-card">
    <div class="iq-card-body">
        <div class="approval-result" id="result-data">
            <form id="process-action" action="{{ url('hr/timeattendance/leave-bulk-process-approval') }}" method="post">
                @csrf

                <div id="print-section">
                    <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                        <div class="row w-100" style="">
                            <a class="btn btn-primary d-md-none mb-2" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                                Filter Data
                            </a>
                            <div style="width:30%; padding-left:15px; padding-right:15px; float:left;" class="collapse d-md-block" id="collapseExample">

                                <p class="subhead-left-text"> <b> Unit : </b>
                                    @php
                                        if (isset($input['unit']) && $input['unit'] != null) {
                                            foreach ($input['unit'] as $un) {
                                                echo $unit[$un]['hr_unit_short_name'] ?? '';
                                                echo ', ';
                                            }
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> Location : </b>
                                    @php
                                        if (isset($input['location']) && $input['location'] != null) {
                                            foreach ($input['location'] as $lo) {
                                                echo $location[$lo]['hr_location_short_name'] ?? '';
                                                echo ', ';
                                            }
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> Employee Type : </b>
                                    @php
                                        if (isset($input['emp_type']) && $input['emp_type'] != null) {
                                            foreach ($input['emp_type'] as $emptype) {
                                                echo $empType[$emptype]['hr_emp_type_name'] ?? '';
                                                echo ', ';
                                            }
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>

                            </div>

                            {{-- <div style="width:32%; float:left; top: -15px; position: relative;" class="collapse d-md-block" id="collapseExample">
                                <table class="table no-border f-14" border="0" style="width:100%;margin-bottom:0;font-size:14px;text-align:left"  cellpadding="5">
                                    <tr>
                                        <td class="border-0">
                                            <p style="text-align: center; font-size: 24px; font-weight:700">
                                                MBM Group
                                            </p>
                                             
                                        </td>
                                    </tr>
                                  </table>
                            </div> --}}

                            <div style="width:21%; padding-left:15px; float:left;" class="collapse d-md-block" id="collapseExample">
                                <p class="subhead-left-text"> <b> Department : </b>
                                    @php
                                        if (isset($input['department']) && $input['department'] != null) {
                                            echo $department[$input['department']]['hr_department_name'] ?? '';
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> Section : </b>
                                    @php
                                        if (isset($input['section']) && $input['section'] != null) {
                                            echo $section[$input['section']]['hr_section_name'] ?? '';
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> Sub-section : </b>
                                    @php
                                        if (isset($input['subSection']) && $input['subSection'] != null) {
                                            echo $subSection[$input['subSection']]['hr_subsec_name'] ?? '';
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>

                            </div>
                            <div style="width:21%; padding-left:15px; float:left;" class="collapse d-md-block" id="collapseExample">
                                <p class="subhead-left-text"> <b> Area : </b>
                                    @php
                                        if (isset($input['area']) && $input['area'] != null) {
                                            echo $area[$input['area']]['hr_area_name'] ?? '';
                                        } else {
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> OT/Non-OT : </b> <span class="subhead-right-text">
                                        @php
                                            if (isset($input['otnonot']) && $input['otnonot'] != null) {
                                                if ($input['otnonot'] == 1) {
                                                    echo 'OT';
                                                } else {
                                                    echo 'Non-OT';
                                                }
                                            } else {
                                                echo 'ALL';
                                            }
                                        @endphp
                                    </span>
                                </p>

                                <p class="subhead-left-text"> <b> Status : </b> <b class="subhead-right-text">
                                        Leave
                                    </b>
                                </p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="increment-table" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Unit</th>
                                        <th>DOJ</th>
                                        <th>Designation</th>
                                        <th>Department</th>
                                        <th>Section</th>
                                        <th>Leave Start</th>
                                        <th>Leave End</th>
                                        <th>Type</th>
                                        <th>Leave Days</th>
                                        <th>Actions</th>
                                        {{-- <th><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" />
                                        </th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                        $checkerConut = 0;
                                    @endphp
                                    @foreach ($getLeave as $leave)
                                        <!-- Leave Days Count -->
                                        @php
                                            $start_date = new DateTime($leave->start_date);
                                            $end_date = new DateTime($leave->end_date);
                                            $leave_days = $start_date->diff($end_date)->days + 1; // Calculate leave days
                                        @endphp

                                        <tr id="row-{{ $leave->as_id }}">
                                            <td data-label="SL">{{ ++$i }}</td>
                                            <td data-label="ID"><a data-type="jobcard" data-id="{{ $leave->id }}"
                                                    data-laid="{{ $leave->laid }}" data-as-doj="{{ $leave->as_doj }}"
                                                    data-name="{{ $leave->as_name }}"
                                                    data-associate="{{ $leave->associate_id }}"
                                                    data-year-month="{{ date('Y-m', strtotime($leave->start_date)) }}"
                                                    data-salary-date="{{ date('Y-m', strtotime($leave->start_date)) }}"
                                                    id="{{ $leave->associate_id }}"
                                                    class="process-action">{{ $leave->associate_id }}</a></td>
                                            <td data-label="Name">{{ $leave->as_name }}</td>
                                            <td data-label="Unit">
                                                {{ $unit[$leave->as_unit_id]['hr_unit_short_name'] ?? '' }}</td>
                                            <td data-label="DOJ">{{ date('Y-m-d', strtotime($leave->as_doj)) }}</td>
                                            <td data-label="Designation">
                                                {{ $designation[$leave->as_designation_id]['hr_designation_name'] ?? '' }}
                                            </td>
                                            <td data-label="Department">
                                                {{ $department[$leave->as_department_id]['hr_department_name'] ?? '' }}
                                            </td>
                                            <td data-label="Section">
                                                {{ $section[$leave->as_section_id]['hr_section_name'] ?? '' }}</td>
                                            <td data-label="Leave Start">
                                                {{ date('Y-m-d', strtotime($leave->start_date)) }}</td>
                                            <td data-label="Leave End">
                                                {{ date('Y-m-d', strtotime($leave->end_date)) }}
                                                <input type="hidden" id="benefit_{{ $leave->associate_id }}"
                                                    class="payment-amount" value="0" data-checked="0">
                                                <input type="hidden" name="benefit[{{ $leave->id }}][emp_type]"
                                                    value="{{ $leave->as_emp_type_id }}">
                                                <input type="hidden"
                                                    name="benefit[{{ $leave->id }}][assess_process_id]"
                                                    value="{{ $leave->process_id }}">
                                                <input type="hidden" name="benefit[{{ $leave->id }}][approval_id]"
                                                    value="{{ $leave->approval_id }}">
                                                <input type="hidden" name="benefit[{{ $leave->id }}][process_name]"
                                                    value="{{ $leave->process_name }}">
                                            </td>
                                            <td data-label="Type">{{ $leave->type }}</td>
                                            <td data-label="Leave Days">{{ $leave_days }}</td>
                                            {{-- <td>
                                            <div class="action-section" style="position: relative">
                                                <button type="button" class="btn btn-primary btn-sm audit-pass" data-status="1" data-ids="{{ $leave->as_id}}" data-eaids="{{ $leave->associate_id }}" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                                
                                            </div>
                                            </td> --}}
                                            <td data-label="Actions" class="action-section">
                                                <div class="action-section button-container" style="position: relative">
                                                    <button type="button" class="btn btn-primary btn-sm audit-pass"
                                                        data-status="1" data-ids="{{ $leave->as_id }}"
                                                        data-id="{{ $leave->id }}"
                                                        data-eaids="{{ $leave->associate_id }}" data-type="approval"
                                                        data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title='' style="font-size: 5px;"><i
                                                            class="las la-check"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm audit-fail"
                                                        data-status="1" data-ids="{{ $leave->as_id }}"
                                                        data-id="{{ $leave->id }}"
                                                        data-eaids="{{ $leave->associate_id }}" data-type="reject"
                                                        data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title='' style="font-size: 5px;"><i
                                                            class="las la-times"></i>
                                                    </button>
                                                    {{-- <button type="button" class="btn btn-danger btn-sm audit-fail-btn" data-ids="{{ $leave->as_id}}" data-eaids="{{ $leave->associate_id }}" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                            <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$leave->as_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">
                                                <div class="arrow" style="top: 37px;"></div>
                                                <h3 class="popover-header"> {{ $leave->as_name }} </h3>
                                                <div class="popover-body">
                                                    <textarea id="cancle-{{ $leave->as_id}}" class="form-control cancle-textarea" ></textarea>
                                                </div>
                                                <div class="popover-footer">
                                                    <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" data-ids="{{ $leave->as_id}}" data-eaids="{{ $leave->associate_id }}" style="margin-left: 20px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                                </div>
                                            </div> --}}
                                                </div>
                                            </td>
                                            {{-- <td>
                                        <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{$leave->associate_id}}')" name="benefit[{{ $leave->id }}][status]" id="check_{{$leave->associate_id}}" />
                                    </td> --}}
                                        </tr>
                                    @endforeach
                                    @if ($i == 0)
                                        <tr>
                                            <td colspan="13" class="text-center">No Data found!</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<style>

    /* Responsive styles */
    @media (max-width: 767px) {
        .table-responsive {
            overflow-x: auto;
        }

        .row {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .row>div {
            width: 100% !important;
            padding: 5px 10px;
        }

        .approval-result {
            overflow-x: auto;
        }

        table {
            width: 100%;
            font-size: 12px;
        }

        .table thead {
            display: none;
            /* Hide headers on small screens */
        }

        .table tbody tr {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            padding: 10px;
        }

        .table tbody td {
            flex: 1 1 50%; /* Split into 2 parts per row */
            display: flex;
            justify-content: space-between;
            padding: 5px;
            box-sizing: border-box;
        }

        /* Hide the SL number column on mobile */
        .table tbody td:first-child {
            display: none;
        }
        
        /* Specific row layouts */
        .table tbody tr > td:nth-child(2),
        .table tbody tr > td:nth-child(3) {
            flex: 1 1 50%; /* ID and Name in one row */
        }

        .table tbody tr > td:nth-child(4),
        .table tbody tr > td:nth-child(5) {
            flex: 1 1 50%; /* Unit and DOJ in one row */
        }

        .table tbody tr > td:nth-child(6) {
            flex: 1 1 100%; /* Full width for Designation */
        }

        .table tbody tr > td:nth-child(7),
        .table tbody tr > td:nth-child(8) {
            flex: 1 1 50%; /* Department and Section in one row */
        }

        .table tbody tr > td:nth-child(9),
         {
            flex: 1 1 50%; /* Leave Start and Leave End in one row */
        }

        .table tbody tr > td:nth-child(10){
            flex: 1 1 50%; /* Leave Start and Leave End in one row */
        }
        .table tbody tr > td:nth-child(11) {
            flex: 1 1 50%; /* Leave Type and Leave Days in one row */
        }
        .table tbody tr > td:nth-child(12) {
            flex: 1 1 50%; /* Leave Type and Leave Days in one row */
        }

        /* Button alignment */
        .table tbody tr > td:nth-child(13) {
            flex: 1 1 100%; /* Full width for Actions */
            display: flex;
            justify-content: space-between; /* Align buttons to left and right */
            padding: 5px;
        }

        /* Hide the "Actions" label */
        .table tbody td[data-label="Actions"]:before {
            display: none;
        }

        .table tbody td:before {
            content: attr(data-label);
            font-weight: bold;
            text-transform: capitalize;
        }

        .button-container {
            flex-direction: row-reverse;
            /* Reverse button order on mobile */
        }

        .action-section {
            flex: 1 1 100%; /* Full width for action buttons */
            display: flex;
            justify-content: space-between; /* Space between buttons */
            align-items: center; /* Vertically center buttons */
            padding: 5px;
        }

        .btn {
            font-size: 12px;
            padding: 5px;
        }
</style>

<script>
    $(document).ready(function() {
        // getSum();
        // $("#unit-summery").html($(".subhead-left-text").html());
    });
</script>
