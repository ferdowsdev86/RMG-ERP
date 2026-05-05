@extends('hr.layout')
@section('title', 'Employee Allocation')

@section('main-content')
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <style>
            .spinner {
                display: none;
                text-align: center;
                padding: 20px;
            }

            .spinner i {
                font-size: 24px;
                color: #089bab;
            }

            .modal-body {
                max-height: 70vh;
                overflow-y: auto;
            }

            .inline-form-group {
                display: flex;
                align-items: center;
                gap: 15px;
                flex-wrap: wrap;
                margin-bottom: 15px;
            }

            .inline-form-group label {
                min-width: 120px;
                font-weight: 600;
            }

            select.form-control,
            input.form-control {
                min-width: 180px;
            }

            .report-title {
                font-weight: bold;
                font-size: 1.5rem;
                color: #343a40;
                text-align: center;
                margin-bottom: 10px;
                background: linear-gradient(135deg, #089bab 0%, #28a745 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                padding: 10px;
            }

            .report-info {
                background: #f8f9fa;
                padding: 15px 20px;
                border-radius: 10px;
                margin-bottom: 20px;
                border-left: 4px solid #089bab;
                display: flex;
                justify-content: space-between;
                font-weight: 500;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            #efficiency-details .eff-block {
                display: block;
                padding: 8px 12px;
                border: 1px solid #089bab;
                border-radius: 6px;
                margin-bottom: 5px;
                background: white;
                font-weight: 500;
            }

            table#allocationTable {
                width: 100%;
                table-layout: auto;
                border-radius: 8px;
                overflow: hidden;
            }

            table#allocationTable th,
            table#allocationTable td {
                text-align: center;
                vertical-align: middle;
                white-space: nowrap;
                padding: 12px 8px;
            }

            table#allocationTable thead {
                background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
                color: #fff;
                font-weight: 600;
            }

            table#allocationTable tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            table#allocationTable tbody tr:hover {
                background-color: #e3f2fd;
            }

            table#allocationTable tfoot {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                color: white;
                font-weight: bold;
            }

            table#allocationTable tfoot td {
                font-size: 1.1em;
                padding: 15px 8px;
            }

            .spinner {
                text-align: center;
                padding: 20px;
            }

            .save-section {
                background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
                padding: 20px;
                border-radius: 10px;
                margin: 25px 0;
                border-left: 4px solid #28a745;
                text-align: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .employee-count-container {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
            }

            .employee-count {
                font-weight: bold;
                font-size: 12px;
                color: #089bab;
                min-width: 30px;
            }

            .edit-employee-btn {
                background: none;
                border: 0px solid #089bab;
                color: #089bab;
                cursor: pointer;
                font-size: 12px;
                padding: 4px 8px;
                border-radius: 4px;
                transition: all 0.3s;
            }

            .edit-employee-btn:hover {
                background: #089bab;
                color: white;
                transform: scale(1.05);
            }

            .employee-list-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 15px;
                border: 1px solid #e9ecef;
                border-radius: 6px;
                margin-bottom: 8px;
                background: #f8f9fa;
                transition: all 0.3s;
                cursor: pointer;
            }

            .employee-list-item:hover {
                background: #e9ecef;
                transform: translateX(5px);
            }

            .employee-list-item.selected {
                background-color: #cce5ff;
                border-color: #004085;
            }

            .remove-employee-btn {
                background: #dc3545;
                color: white;
                border: none;
                border-radius: 4px;
                padding: 4px 10px;
                cursor: pointer;
                font-size: 12px;
                transition: all 0.3s;
            }

            .remove-employee-btn:hover {
                background: #c82333;
                transform: scale(1.05);
            }

            .search-section {
                background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #17a2b8;
            }

            .selection-row {
                background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
                border: 2px dashed #089bab !important;
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 25px;
            }

            .swal2-popup {
                border-radius: 12px !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
            }

            .confirmation-stats .stat-item {
                padding: 10px;
            }

            .confirmation-stats .stat-number {
                font-size: 1.5rem;
                margin-bottom: 5px;
            }

            .confirmation-stats .stat-label {
                font-size: 0.8rem;
            }

            .btn {
                border-radius: 6px;
                font-weight: 500;
                transition: all 0.3s;
            }

            .btn-primary {
                background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
                border: none;
            }

            .btn-success {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                border: none;
            }

            .btn-info {
                background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
                border: none;
            }

            .btn-warning {
                background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
                border: none;
                color: white;
            }

            .btn-secondary {
                background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
                border: none;
                color: white;
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }

            .form-control {
                border-radius: 6px;
                border: 1px solid #ced4da;
                transition: all 0.3s;
            }

            .form-control:focus {
                border-color: #089bab;
                box-shadow: 0 0 0 0.2rem rgba(8, 155, 171, 0.25);
            }

            .badge {
                font-size: 0.75em;
                padding: 0.4em 0.6em;
                border-radius: 4px;
            }

            .button-group {
                display: flex;
                gap: 10px;
                align-items: center;
            }

            .export-dropdown {
                position: relative;
                display: inline-block;
            }

            .export-dropdown-content {
                display: none;
                position: absolute;
                background-color: white;
                min-width: 200px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                z-index: 1;
                border-radius: 8px;
                overflow: hidden;
                margin-top: 5px;
            }

            .export-dropdown-content a {
                color: #333;
                padding: 12px 16px;
                text-decoration: none;
                display: block;
                transition: background-color 0.3s;
                border-bottom: 1px solid #f1f1f1;
            }

            .export-dropdown-content a:hover {
                background-color: #f1f1f1;
            }

            .export-dropdown-content a:last-child {
                border-bottom: none;
            }

            .export-dropdown:hover .export-dropdown-content {
                display: block;
            }

            .attendance-badge {
                font-size: 0.7rem;
                padding: 2px 6px;
                border-radius: 4px;
                margin-left: 5px;
            }

            .badge-present {
                background-color: #28a745;
                color: white;
            }

            .badge-absent {
                background-color: #dc3545;
                color: white;
            }

            .badge-partial {
                background-color: #ffc107;
                color: black;
            }

            .employee-select-checkbox {
                margin-right: 10px;
                cursor: pointer;
                width: 18px;
                height: 18px;
            }

            .employee-list-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 15px;
                background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                border-radius: 6px;
                margin-bottom: 10px;
            }

            .bulk-actions {
                display: flex;
                gap: 10px;
                margin-bottom: 15px;
                padding: 12px 15px;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border-radius: 8px;
                border-left: 4px solid #dc3545;
                align-items: center;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .bulk-actions .btn {
                padding: 6px 15px;
                font-size: 13px;
            }

            .bulk-actions .btn-danger {
                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                border: none;
                color: white;
            }

            .bulk-actions .btn-info {
                background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
                border: none;
                color: white;
            }

            .bulk-actions .btn-secondary {
                background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
                border: none;
                color: white;
            }

            .bulk-actions .btn:hover:not(:disabled) {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }

            .bulk-actions .btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }

            .selected-count-badge {
                background: #dc3545;
                color: white;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 500;
            }

            .action-divider {
                width: 1px;
                height: 30px;
                background: #dee2e6;
                margin: 0 5px;
            }

            /* Chrome, Safari, Edge */
            input.rate::-webkit-outer-spin-button,
            input.rate::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            /* Firefox */
            input.rate {
                -moz-appearance: textfield;
            }
        </style>
    @endpush

    <div class="main-content">
        <div class="main-content-inner">
            <div class="page-content">

                <div class="page-content mx-3">
                    <div class="row mb-4 p-3 border rounded selection-row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="global_unit" class="text-primary"><i class="fa fa-building"></i> Select
                                    Unit</label>
                                <select id="global_unit" class="form-control required">
                                    <option value="">- Select Unit -</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_short_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="global_line" class="text-primary"><i class="fa fa-layer-group"></i> Select
                                    Line</label>
                                <select id="global_line" class="form-control required">
                                    <option value="">- Select Line -</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="dates" class="text-primary"><i class="fa fa-calendar"></i> Select
                                    Dates</label>
                                <input type="text" id="dates" class="form-control"
                                    placeholder="Select multiple dates" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="shift" class="text-primary"><i class="fa fa-layer-group"></i> Shift</label>
                                <select id="shift" class="form-control required">
                                    <option value="1">Day</option>
                                    <option value="2">Night</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="dates" class="text-primary"><i class="fa fa-calendar"></i> Bill Date</label>
                                <input type="text" id="bill_date" class="form-control" placeholder="Select bill date" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="half" class="text-primary"><i class="fa fa-layer-group"></i>Half</label>
                                <select id="half" class="form-control required">
                                    <option value="1">1st</option>
                                    <option value="2">2nd</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="half_date" class="text-primary"><i class="fa fa-calendar"></i> Half Month & Year</label>
                                <input type="month" id="half_date" class="form-control" value="{{ request('date') ? request('date') : '' }}" placeholder="Select half date" autocomplete="off" required>
                            </div>
                        </div>

                        <div class="col-md-2" style="margin-top:30px">
                            <div class="button-group">
                                <button type="button" id="syncBtn" class="btn btn-primary w-100 py-2">
                                    <i class="las la-sync"></i> Process Data
                                </button>
                            </div>
                        </div>

                        <div class="col-md-2" style="margin-top:30px">
                            <div class="button-group">
                                <div class="export-dropdown">
                                    <button type="button" id="exportDropdownBtn" class="btn btn-warning w-100 py-2"
                                        style="display:none;">
                                        <i class="fa fa-file-excel"></i> Export <i class="fa fa-caret-down"></i>
                                    </button>
                                    <div class="export-dropdown-content">
                                        <a href="#" id="exportSummaryBtn"><i class="fa fa-table"></i> Export
                                            Summary</a>
                                        <a href="#" id="exportEmployeeListBtn"><i class="fa fa-users"></i> Export
                                            Employee List</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="report-title">Production Incentive Bill</div>
                <div class="report-info">
                    <div style="width:70%">
                        <div class="d-flex gap-1">
                            <i class="fa fa-industry text-primary"></i>
                            Line No: <span id="line_no_display" class="text-success">-</span>
                            <div id="line_type"></div>
                        </div>
                        <div><i class="fa fa-users text-primary"></i> Buyer Name: <span id="buyers"
                                class="text-success">-</span></div>
                        <div><i class="fa fa-tag text-primary"></i> Style No: <span id="style_nos"
                                class="text-success">-</span></div>
                        <div><i class="fa fa-calendar text-primary"></i> Bill Period: <span id="bill_period_display"
                                class="text-success">-</span></div>
                    </div>
                    <div id="efficiency-details"></div>
                </div>

                {{-- Spinner --}}
                <div class="spinner"><i class="fa fa-spinner fa-spin"></i> Loading...</div>


                <div class="table-responsive">
                    <table id="allocationTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Trade</th>
                                {{-- Dates will be dynamic --}}
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr id="grandTotalRow" style="display:none;">
                                <td class="font-weight-bold">Grand Total</td>
                                {{-- Dynamic date totals will be inserted here --}}
                                <td class="font-weight-bold" id="grandTotalEmployees">0</td>
                                <td></td>
                                <td class="font-weight-bold" id="grandTotalAmount">0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>


                <div class="save-section">
                    <button type="button" id="saveBtn" class="btn btn-success btn-lg px-5 py-3">
                        <i class="fa fa-save"></i> Save Allocation Data
                    </button>
                    <p class="text-muted mt-3">
                        <i class="fa fa-info-circle"></i> Save the allocation data to database after verification
                    </p>
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="employeeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">
                        <i class="fa fa-users"></i> Manage Employees -
                        <span id="modalTradeName" class="font-weight-bold"></span> -
                        <span id="modalDate" class="font-weight-bold"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                    <div class="mb-4">
                        <div class="employee-list-header">
                            <h6 class="text-primary mb-0"><i class="fa fa-list"></i> Current Employees (<span
                                    id="currentEmployeeCount" class="badge bg-primary">0</span>)</h6>
                        </div>

                        <!-- Bulk Actions with Select All, Deselect All, and Remove buttons -->
                        <div class="bulk-actions" id="currentBulkActions" style="display: none;">
                            <span class="selected-count-badge" id="selectedCount">0 selected</span>
                            <div class="action-divider"></div>
                            <button type="button" id="selectAllBtn" class="btn btn-info btn-sm">
                                <i class="fa fa-check-square-o"></i> Select All
                            </button>
                            <button type="button" id="deselectAllBtn" class="btn btn-secondary btn-sm">
                                <i class="fa fa-square-o"></i> Deselect All
                            </button>
                            <div class="action-divider"></div>
                            <button type="button" id="removeSelectedBtn" class="btn btn-danger btn-sm" disabled>
                                <i class="fa fa-trash"></i> Remove Selected
                            </button>
                        </div>

                        <div id="currentEmployeesList" class="border rounded p-3"
                            style="max-height: 200px; overflow-y: auto;"></div>
                    </div>


                    <div class="search-section">
                        <h6 class="text-info"><i class="fa fa-search"></i> Search & Add Employees</h6>
                        <div class="row">
                            <div class="col-md-8">
                                <input type="text" id="employeeSearch" class="form-control"
                                    placeholder="Search by Associate ID or Name">
                            </div>
                            <div class="col-md-4">
                                <button type="button" id="searchEmployeeBtn" class="btn btn-info w-100">
                                    <i class="fa fa-search"></i> Search Employees
                                </button>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="spinner" id="searchSpinner" style="display:none;">
                                <i class="fa fa-spinner fa-spin"></i> Searching employees...
                            </div>
                            <div id="searchResults" class="mt-2" style="max-height: 200px; overflow-y: auto;">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="saveEmployeesBtn" class="btn btn-success">
                        <i class="fa fa-check"></i> Save Changes
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-times"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script src="{{ asset('assets/js/bootstrap-datepicker.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
        <script>
            $(document).ready(function() {
                let selectedDates = [];
                let currentData = {};
                let employeeDetails = {};
                let buyers = '';
                let style_nos = '';
                let efficiency = [];

                let currentModalContext = {
                    tradeId: null,
                    tradeName: null,
                    date: null,
                    rowIndex: null,
                    cellIndex: null
                };

                // Initialize datepickers
                $('#dates').datepicker({
                    multidate: true,
                    format: 'yyyy-mm-dd',
                    autoclose: false,
                    todayHighlight: true
                });

                $('#bill_date').datepicker({
                    multidate: false,
                    format: 'yyyy-mm-dd',
                    autoclose: true,
                    todayHighlight: true
                });

                // Unit change handler
                $('#global_unit').on('change', function() {
                    let unit = $(this).val();
                    if (!unit) {
                        $('#global_line').html('<option value=""> - Select Line - </option>');
                        return;
                    }

                    $.get("{{ route('get.lines') }}", {
                        unit_id: unit
                    }, function(lines) {
                        let options = '<option value=""> - Select Line - </option>';
                        lines.forEach(line => {
                            options += `<option value="${line.id}">${line.name}</option>`;
                        });
                        $('#global_line').html(options);
                    });
                });

                // Sync/Process button click
                $('#syncBtn').on('click', function() {
                    let unit = $('#global_unit').val();
                    let line = $('#global_line').val();
                    let shift = $('#shift').val();
                    let dates = $('#dates').val();
                    let bill_date = $('#bill_date').val();
                    let half = $('#half').val();
                    let half_date = $('#half_date').val();

                    let datesArray = dates ? dates.split(',') : [];

                    if (!unit || !line || !dates || !shift || !bill_date || !half || !half_date) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Missing Information',
                            text: 'Please select unit, line, shift, dates, bill date, half and half date',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    if (datesArray.length !== 3) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Invalid Dates',
                            text: 'You must select exactly 3 dates',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    $('.spinner').show();
                    selectedDates = dates.split(',');

                    currentData = {
                        unit_id: unit,
                        line_id: line,
                        shift: shift,
                        dates: selectedDates
                    };

                    let lineText = $('#global_line option:selected').text();
                    $('#line_no_display').text(lineText);

                    let month = new Date(selectedDates[0]).toLocaleString('default', {
                        month: 'short'
                    });
                    let dayList = selectedDates.map(d => new Date(d).getDate());
                    let year = new Date(selectedDates[0]).getFullYear();
                    $('#bill_period_display').text(`${month}(${dayList.join(',')}) ${year}`);

                    // Build table header
                    $('#allocationTable thead tr').html('<th class="bg-table-primary">Trade</th>');
                    selectedDates.forEach(date => {
                        $('#allocationTable thead tr').append(`<th>${date}</th>`);
                    });
                    $('#allocationTable thead tr').append(`
            <th>Total</th>
            <th>Rate (${shift == 1 ? 'BDT' : 'Night shift allowance: +20 BDT'})</th>
            <th>Amount (BDT)</th>
            <th>Remark</th>
        `);

                    $('#allocationTable tbody').html('');

                    // Get trades and employees data
                    $.get("{{ route('get.trades') }}", {
                        unit_id: unit
                    }, function(trades) {
                        $.get("{{ route('get.employees') }}", {
                            unit_id: unit,
                            line_id: line,
                            dates: dates,
                            shift: shift
                        }, function(data) {
                            let empData = {};
                            employeeDetails = {};
                            efficiency = data.efficiencyData || [];

                            data.employees.forEach(item => {
                                if (!empData[item.trade_id]) empData[item
                                    .trade_id] = {};
                                if (!employeeDetails[item.trade_id]) employeeDetails[
                                    item.trade_id] = {};

                                empData[item.trade_id][item.date] = parseInt(item
                                    .total_employees);

                                let employeesArray = [];
                                if (item.employees) {
                                    try {
                                        employeesArray = typeof item.employees ===
                                            'string' ?
                                            JSON.parse(item.employees) :
                                            item.employees;
                                    } catch (e) {
                                        console.error('Error parsing employees:', e);
                                        employeesArray = [];
                                    }
                                }
                                employeeDetails[item.trade_id][item.date] =
                                    employeesArray;
                            });

                            let avgRate = 0;
                            let operationType = data.operationType;

                            $('#efficiency-details').html('');

                            if (efficiency && efficiency.length > 0) {
                                let effHtml = '';
                                let totalRate = 0;

                                efficiency.forEach(eff => {
                                    let date = eff.report_date;
                                    let avgEff = parseFloat(eff.avg_efficiency).toFixed(
                                        2);
                                    totalRate += parseFloat(eff.avg_efficiency);
                                    effHtml +=
                                        `<div class="eff-block"><strong>${date}:</strong> ${avgEff}%</div>`;
                                });

                                avgRate = data.rate || 0;
                                effHtml +=
                                    `<div class="eff-block"><strong>Efficiency:</strong> ${avgRate}%</div>`;
                                $('#efficiency-details').html(effHtml);

                                buyers = data.buyers || '';
                                style_nos = data.styles || '';
                                $('#style_nos').html(style_nos);
                                $('#buyers').html(buyers);
                            }

                            if (parseInt(data.operationType) === 2) {
                                $("#line_type").text("(Sewing)");
                            } else if (parseInt(data.operationType) === 3) {
                                $("#line_type").text("(Finishing)");
                            }

                            avgRate = Math.floor(parseFloat(avgRate)) || 0;

                            trades.forEach((trade, tradeIndex) => {
                                let tradeLevel = data.tradeLevel;
                                let rateAmount = 0;
                                let tradeRows = tradeLevel[parseInt(trade.id)] || [];

                                let matchedRate = tradeRows.find(val => {
                                    let start = parseFloat(val.percent_start) ||
                                        0;
                                    let end = parseFloat(val.percent_end) || 0;
                                    return avgRate >= start && avgRate <= end;
                                });

                                if (matchedRate) {
                                    if (parseInt(data.operationType) === 2) {
                                        rateAmount = parseFloat(matchedRate
                                            .sewing_amount) || 0;
                                    } else if (parseInt(data.operationType) === 3) {
                                        rateAmount = parseFloat(matchedRate
                                            .finishing_amount) || 0;
                                    }
                                }

                                // rateAmount = rateAmount / datesArray.length;

                                // Apply shift-based rate adjustment
                                let shift = currentData.shift; // Get shift from currentData (1 = Day, 2 = Night)
                                
                                if (parseInt(shift) === 1) { // Day shift
                                    rateAmount = rateAmount / datesArray.length;
                                } else if (parseInt(shift) === 2) { // Night shift
                                    // For night shift, add 20 to the base rate
                                    rateAmount = parseFloat(((rateAmount + (rateAmount > 0 ? 20 : 0)) / datesArray.length).toFixed(2));
                                } else {
                                    // Default fallback
                                    rateAmount = rateAmount / datesArray.length;
                                }

                                let total = 0;
                                let row = `<tr data-trade-id="${trade.id}" data-trade-index="${tradeIndex}">
                                <td class="font-weight-bold">${trade.name}</td>`;

                                selectedDates.forEach((date, dateIndex) => {
                                    let count = (empData[trade.id] && empData[
                                            trade.id][date]) ? empData[trade.id]
                                        [date] : 0;
                                    total += count;

                                    row += `
                            <td>
                                <div class="employee-count-container">
                                    <span class="employee-count">${count}</span>
                                    <button type="button" class="edit-employee-btn"
                                            data-trade-id="${trade.id}"
                                            data-trade-name="${trade.name}"
                                            data-date="${date}"
                                            data-row-index="${tradeIndex}"
                                            data-cell-index="${dateIndex + 1}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                </div>
                            </td>`;
                                });

                                let amount = (total * rateAmount).toFixed(2);

                                row += `
                        <td class="font-weight-bold text-primary">${total}</td>
                        <td><input type="number" class="form-control rate" value="${rateAmount}" name="rate[${trade.id}]" step="0.01"></td>
                        <td><input type="number" class="form-control amount" value="${amount}" name="amount[${trade.id}]" readonly></td>
                        <td><input type="text" class="form-control remark" name="remark[${trade.id}]" placeholder="Enter remark"></td>
                    </tr>`;

                                $('#allocationTable tbody').append(row);
                            });

                            updateGrandTotalRow();
                            $('#grandTotalRow').show();
                            $('#exportDropdownBtn').show();

                            // Rate input change handler
                            $(document).on('input', '.rate', function() {
                                let row = $(this).closest('tr');
                                let total = parseInt(row.find('td').eq(selectedDates
                                    .length + 1).text());
                                let rate = parseFloat($(this).val()) || 0;
                                row.find('.amount').val((total * rate).toFixed(2));
                                updateGrandTotalRow();
                            });

                            $('.spinner').hide();

                            if (trades.length > 0) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Data Loaded Successfully!',
                                    text: `Loaded ${trades.length} trades for ${selectedDates.length} dates`,
                                    confirmButtonColor: '#28a745',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            }
                        }).fail(function(xhr) {
                            $('.spinner').hide(); // Critical: hide spinner on error!
                            let resp = xhr.responseJSON || {};
                            console.log('Error response:', resp); // Debug in console

                            if (resp.success === false && resp.status === 'conflict') {
                                let conflicts = resp.conflicting_dates || resp
                                    .conflictingdates || []; // Handle both keys
                                let conflictList = conflicts.join(', ');
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Date Conflict!',
                                    html: `${resp.message}<br><strong>Conflicts: ${conflictList}</strong>`,
                                    confirmButtonColor: '#dc3545',
                                    customClass: {
                                        popup: 'border-danger'
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Load Failed',
                                    text: resp.message || 'Server error loading data',
                                    confirmButtonColor: '#dc3545'
                                });
                            }
                        });
                    });
                });

                // Update grand total row
                function updateGrandTotalRow() {
                    let dateTotals = Array(selectedDates.length).fill(0);
                    let totalEmployees = 0;
                    let totalAmount = 0;

                    $('#allocationTable tbody tr').each(function() {
                        $(this).find('td').slice(1, selectedDates.length + 1).each(function(index) {
                            let count = parseInt($(this).find('.employee-count').text()) || 0;
                            dateTotals[index] += count;
                        });

                        let rowTotal = parseInt($(this).find('td').eq(selectedDates.length + 1).text()) || 0;
                        let rowAmount = parseFloat($(this).find('.amount').val()) || 0;

                        totalEmployees += rowTotal;
                        totalAmount += rowAmount;
                    });

                    let grandTotalRow = $('#grandTotalRow');
                    grandTotalRow.empty();

                    grandTotalRow.append('<td class="font-weight-bold">Grand Total</td>');

                    dateTotals.forEach(total => {
                        grandTotalRow.append(`<td class="font-weight-bold">${total}</td>`);
                    });

                    grandTotalRow.append(`
            <td class="font-weight-bold" id="grandTotalEmployees">${totalEmployees}</td>
            <td></td>
            <td class="font-weight-bold" id="grandTotalAmount">${totalAmount.toFixed(2)}</td>
            <td></td>
        `);
                }

                // Export functions
                $('#exportSummaryBtn').on('click', function(e) {
                    e.preventDefault();
                    exportSummary();
                });

                $('#exportEmployeeListBtn').on('click', function(e) {
                    e.preventDefault();
                    exportEmployeeList();
                });

                function exportSummary() {
                    if ($('#allocationTable tbody tr').length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Data',
                            text: 'No data available to export',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    $('.spinner').show();

                    try {
                        let excelData = [];
                        let headers = ['Trade'];
                        selectedDates.forEach(date => {
                            headers.push(date);
                        });
                        headers.push('Total Employees', 'Rate', 'Amount', 'Remark');
                        excelData.push(headers);

                        $('#allocationTable tbody tr').each(function() {
                            let rowData = [];
                            rowData.push($(this).find('td:first').text().trim());

                            $(this).find('td').slice(1, selectedDates.length + 1).each(function() {
                                let count = $(this).find('.employee-count').text().trim();
                                rowData.push(count);
                            });

                            $(this).find('td').slice(selectedDates.length + 1).each(function(index) {
                                if (index === 0) {
                                    rowData.push($(this).text().trim());
                                } else if (index === 1) {
                                    rowData.push($(this).find('input').val().trim());
                                } else if (index === 2) {
                                    rowData.push($(this).find('input').val().trim());
                                } else if (index === 3) {
                                    rowData.push($(this).find('input').val().trim());
                                }
                            });

                            excelData.push(rowData);
                        });

                        let grandTotalRow = ['Grand Total'];
                        $('#grandTotalRow td').slice(1, selectedDates.length + 1).each(function() {
                            grandTotalRow.push($(this).text().trim());
                        });
                        grandTotalRow.push(
                            $('#grandTotalEmployees').text().trim(),
                            '',
                            $('#grandTotalAmount').text().trim(),
                            ''
                        );
                        excelData.push(grandTotalRow);

                        const ws = XLSX.utils.aoa_to_sheet(excelData);
                        const wb = XLSX.utils.book_new();
                        XLSX.utils.book_append_sheet(wb, ws, 'Allocation Summary');

                        const unitName = $('#global_unit option:selected').text().replace(/\s+/g, '_');
                        const lineName = $('#global_line option:selected').text().replace(/\s+/g, '_');
                        const fileName = `Allocation_Summary_${unitName}_${lineName}_${selectedDates[0]}.xlsx`;

                        XLSX.writeFile(wb, fileName);

                        $('.spinner').hide();

                        Swal.fire({
                            icon: 'success',
                            title: 'Export Successful!',
                            text: `Summary file "${fileName}" downloaded successfully`,
                            confirmButtonColor: '#28a745',
                            timer: 2000,
                            showConfirmButton: false
                        });

                    } catch (error) {
                        $('.spinner').hide();
                        console.error('Export error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Export Failed',
                            text: 'Error occurred while exporting summary data',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                }

                function exportEmployeeList() {
                    if (Object.keys(employeeDetails).length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Employee Data',
                            text: 'No employee data available to export',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    $('.spinner').show();

                    try {
                        const wb = XLSX.utils.book_new();

                        // =========================
                        // Worksheet 1: Employee List (FIXED)
                        // =========================

                        let lineNo = $('#global_line option:selected').text().trim();
                        let headerTitle = `Line No: ${lineNo}`;

                        let employeeListData = [
                            [headerTitle], // Top line
                            [], // Empty row (spacing)
                            ['Trade', 'Date', 'Associate ID', 'Employee Name', 'Employee Designation']
                        ];

                        Object.keys(employeeDetails).forEach(tradeId => {
                            let tradeName = $(`tr[data-trade-id="${tradeId}"] td:first`).text().trim();

                            let employeeMap = {}; // unique employees

                            // Collect employees from all dates
                            selectedDates.forEach(date => {
                                let employees = getCurrentEmployeesArrayForDate(tradeId, date);

                                employees.forEach(emp => {
                                    let key = emp.associate_id || emp.id;

                                    if (!employeeMap[key]) {
                                        employeeMap[key] = {
                                            associate_id: emp.associate_id || 'N/A',
                                            name: emp.as_name || emp.name || 'Unknown',
                                            designation: emp.designation || emp
                                                .designation_name || 'N/A'
                                        };
                                    }
                                });
                            });

                            let allDates = selectedDates.join(', ');

                            Object.values(employeeMap).forEach(emp => {
                                employeeListData.push([
                                    tradeName,
                                    allDates,
                                    emp.associate_id,
                                    emp.name,
                                    emp.designation
                                ]);
                            });

                            if (Object.keys(employeeMap).length === 0) {
                                employeeListData.push([tradeName, allDates, 'No employees', '', '']);
                            }
                        });

                        const employeeWs = XLSX.utils.aoa_to_sheet(employeeListData);
                        XLSX.utils.book_append_sheet(wb, employeeWs, 'Employee List');

                        // =========================
                        // Worksheet 2: Trade Summary (UNCHANGED)
                        // =========================
                        let tradeSummaryData = [
                            ['Trade', 'Total Employees', 'Rate', 'Total Amount']
                        ];

                        $('#allocationTable tbody tr').each(function() {
                            let tradeName = $(this).find('td:first').text().trim();
                            let totalEmployees = $(this).find('td').eq(selectedDates.length + 1).text().trim();
                            let rate = $(this).find('.rate').val().trim();
                            let amount = $(this).find('.amount').val().trim();

                            tradeSummaryData.push([tradeName, totalEmployees, rate, amount]);
                        });

                        tradeSummaryData.push([
                            'GRAND TOTAL',
                            $('#grandTotalEmployees').text().trim(),
                            '',
                            $('#grandTotalAmount').text().trim()
                        ]);

                        const summaryWs = XLSX.utils.aoa_to_sheet(tradeSummaryData);
                        XLSX.utils.book_append_sheet(wb, summaryWs, 'Trade Summary');

                        // =========================
                        // Worksheet 3: Date-wise Count (UNCHANGED)
                        // =========================
                        let dateWiseData = [
                            ['Trade'].concat(selectedDates).concat(['Total'])
                        ];

                        $('#allocationTable tbody tr').each(function() {
                            let rowData = [$(this).find('td:first').text().trim()];

                            $(this).find('td').slice(1, selectedDates.length + 1).each(function() {
                                rowData.push($(this).find('.employee-count').text().trim());
                            });

                            rowData.push($(this).find('td').eq(selectedDates.length + 1).text().trim());
                            dateWiseData.push(rowData);
                        });

                        let grandTotalRow = ['Grand Total'];
                        $('#grandTotalRow td').slice(1, selectedDates.length + 1).each(function() {
                            grandTotalRow.push($(this).text().trim());
                        });
                        grandTotalRow.push($('#grandTotalEmployees').text().trim());
                        dateWiseData.push(grandTotalRow);

                        const dateWs = XLSX.utils.aoa_to_sheet(dateWiseData);
                        XLSX.utils.book_append_sheet(wb, dateWs, 'Date-wise Count');

                        // =========================
                        // File Download
                        // =========================
                        const unitName = $('#global_unit option:selected').text().replace(/\s+/g, '_');
                        const lineName = $('#global_line option:selected').text().replace(/\s+/g, '_');
                        const fileName = `Employee_Allocation_Details_${unitName}_${lineName}_${selectedDates[0]}.xlsx`;

                        XLSX.writeFile(wb, fileName);

                        $('.spinner').hide();

                        Swal.fire({
                            icon: 'success',
                            title: 'Export Successful!',
                            text: `Employee list file "${fileName}" downloaded successfully!`,
                            confirmButtonColor: '#28a745',
                            timer: 2000,
                            showConfirmButton: false
                        });

                    } catch (error) {
                        $('.spinner').hide();
                        console.error('Export error:', error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Export Failed',
                            text: 'Error occurred while exporting employee list',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                }


                // =========================
                // Helper function (UNCHANGED)
                // =========================
                function getCurrentEmployeesArrayForDate(tradeId, date) {
                    if (!employeeDetails[tradeId] || !employeeDetails[tradeId][date]) {
                        return [];
                    }

                    let employees = employeeDetails[tradeId][date];

                    if (typeof employees === 'string') {
                        try {
                            employees = JSON.parse(employees);
                        } catch (e) {
                            console.error('Error parsing employees:', e);
                            employees = [];
                        }
                    }

                    return Array.isArray(employees) ? employees : [];
                }

                // Employee Modal Functions
                function updateSelectedCount() {
                    let selected = $('.current-employee-checkbox:checked').length;
                    $('#selectedCount').text(selected + ' selected');

                    if (selected > 0) {
                        $('#removeSelectedBtn').prop('disabled', false);
                    } else {
                        $('#removeSelectedBtn').prop('disabled', true);
                    }

                    $('.employee-list-item').removeClass('selected');
                    $('.current-employee-checkbox:checked').each(function() {
                        $(this).closest('.employee-list-item').addClass('selected');
                    });
                }

                $('#selectAllBtn').on('click', function() {
                    $('.current-employee-checkbox').prop('checked', true);
                    updateSelectedCount();
                });

                $('#deselectAllBtn').on('click', function() {
                    $('.current-employee-checkbox').prop('checked', false);
                    updateSelectedCount();
                });

                $('#removeSelectedBtn').on('click', function() {
                    let selectedCheckboxes = $('.current-employee-checkbox:checked');

                    if (selectedCheckboxes.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Selection',
                            text: 'Please select employees to remove',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    let selectedIndices = [];
                    let selectedEmpNames = [];
                    let employees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId,
                        currentModalContext.date);

                    selectedCheckboxes.each(function() {
                        let index = $(this).data('index');
                        selectedIndices.push(index);
                        if (employees[index]) {
                            selectedEmpNames.push(employees[index].associate_id || employees[index]
                                .as_name || 'Unknown');
                        }
                    });

                    selectedIndices.sort((a, b) => b - a);

                    Swal.fire({
                        title: '<div class="text-center"><i class="fa fa-trash text-danger mb-3" style="font-size: 3rem;"></i></div>',
                        html: `
                <div class="text-center">
                    <h4 class="text-danger mb-3">Remove Selected Employees?</h4>
                    <p class="mb-2">You are about to remove <strong>${selectedIndices.length}</strong> employee(s):</p>
                    <div class="p-2 bg-light rounded" style="max-height: 150px; overflow-y: auto;">
                        ${selectedEmpNames.map(name => `<div class="small">${name}</div>`).join('')}
                    </div>
                    <p class="mt-3 text-warning"><i class="fa fa-exclamation-triangle"></i> This will remove them from all dates!</p>
                </div>
            `,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa fa-trash"></i> Yes, Remove Selected',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        width: '500px'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let employees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId,
                                currentModalContext.date);
                            let removedEmployees = [];

                            selectedIndices.forEach(index => {
                                if (index >= 0 && index < employees.length) {
                                    removedEmployees.push(employees[index]);
                                    employees.splice(index, 1);
                                }
                            });

                            employeeDetails[currentModalContext.tradeId][currentModalContext.date] =
                                employees;

                            let allDates = currentData.dates || [];
                            removedEmployees.forEach(removedEmp => {
                                allDates.forEach(date => {
                                    if (date !== currentModalContext.date &&
                                        employeeDetails[currentModalContext.tradeId] &&
                                        employeeDetails[currentModalContext.tradeId][
                                            date
                                        ]) {

                                        let dateEmployees =
                                            getCurrentEmployeesArrayForDate(
                                                currentModalContext.tradeId, date);
                                        let employeeIndex = dateEmployees.findIndex(
                                            emp =>
                                            emp.associate_id === removedEmp
                                            .associate_id
                                        );

                                        if (employeeIndex !== -1) {
                                            dateEmployees.splice(employeeIndex, 1);
                                            employeeDetails[currentModalContext.tradeId]
                                                [date] = dateEmployees;
                                        }
                                    }
                                });
                            });

                            loadCurrentEmployees();
                            updateAllDateCountsForTrade();

                            Swal.fire({
                                icon: 'success',
                                title: 'Employees Removed',
                                text: `${removedEmployees.length} employee(s) removed from all dates`,
                                confirmButtonColor: '#28a745',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    });
                });

                function loadCurrentEmployees() {
                    let employees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, currentModalContext
                        .date);

                    let employeesList = $('#currentEmployeesList');
                    employeesList.empty();

                    if (employees.length === 0) {
                        employeesList.html(
                            '<div class="text-muted text-center p-3"><i class="fa fa-users fa-2x mb-2"></i><br>No employees assigned for this date</div>'
                        );
                        $('#currentBulkActions').hide();
                    } else {
                        employees.forEach((emp, index) => {
                            let empId = emp.associate_id || 'N/A';
                            let empName = emp.as_name || emp.name || 'Unknown';
                            let empDes = emp.designation || 'N/A';

                            employeesList.append(`
                    <div class="employee-list-item" data-index="${index}">
                        <div class="d-flex align-items-center w-100">
                            <input type="checkbox" class="employee-select-checkbox current-employee-checkbox" data-index="${index}" data-emp-id="${empId}">
                            <div class="flex-grow-1 ms-2">
                                <strong class="text-primary">${empId}</strong> - ${empName} (${empDes})
                            </div>
                            <button type="button" class="remove-employee-btn" data-index="${index}">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                `);
                        });

                        $('#currentBulkActions').show();
                        updateSelectedCount();
                    }

                    $('#currentEmployeeCount').text(employees.length);
                }

                $(document).on('change', '.current-employee-checkbox', function() {
                    updateSelectedCount();
                });

                $(document).on('click', '.employee-list-item', function(e) {
                    if ($(e.target).hasClass('remove-employee-btn') || $(e.target).hasClass(
                            'employee-select-checkbox')) {
                        return;
                    }

                    let checkbox = $(this).find('.current-employee-checkbox');
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    updateSelectedCount();
                });

                function updateAllDateCountsForTrade() {
                    let row = $(`#allocationTable tbody tr[data-trade-index="${currentModalContext.rowIndex}"]`);

                    selectedDates.forEach((date, index) => {
                        let employees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, date);
                        let count = employees.length;

                        let cell = row.find(`td:eq(${index + 1})`);
                        cell.find('.employee-count').text(count);
                    });

                    updateRowTotal(row);
                    updateGrandTotalRow();
                }

                function updateRowTotal(row) {
                    let total = 0;
                    row.find('td').slice(1, selectedDates.length + 1).each(function() {
                        total += parseInt($(this).find('.employee-count').text()) || 0;
                    });

                    row.find(`td:eq(${selectedDates.length + 1})`).text(total);

                    let rate = parseFloat(row.find('.rate').val()) || 0;
                    let amount = (total * rate).toFixed(2);
                    row.find('.amount').val(amount);
                }

                // Edit employee button click
                $(document).on('click', '.edit-employee-btn', function() {
                    currentModalContext.tradeId = $(this).data('trade-id');
                    currentModalContext.tradeName = $(this).data('trade-name');
                    currentModalContext.date = $(this).data('date');
                    currentModalContext.rowIndex = $(this).data('row-index');
                    currentModalContext.cellIndex = $(this).data('cell-index');

                    $('#modalTradeName').text(currentModalContext.tradeName);
                    $('#modalDate').text(currentModalContext.date);

                    loadCurrentEmployees();

                    $('#searchResults').html(
                        '<div class="text-muted text-center p-3">Search for employees to add</div>');
                    $('#employeeSearch').val('');

                    $('#employeeModal').modal('show');
                });

                // Remove individual employee
                $(document).on('click', '.remove-employee-btn', function(e) {
                    e.stopPropagation();

                    let index = $(this).data('index');
                    let employees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId,
                        currentModalContext.date);

                    if (index >= 0 && index < employees.length) {
                        let removedEmployee = employees[index];

                        Swal.fire({
                            title: '<div class="text-center"><i class="fa fa-trash text-danger mb-3" style="font-size: 3rem;"></i></div>',
                            html: `
                    <div class="text-center">
                        <h4 class="text-danger mb-3">Remove Employee?</h4>
                        <p class="mb-2">You are about to remove:</p>
                        <p class="mb-3"><strong>${removedEmployee.associate_id || 'N/A'} - ${removedEmployee.as_name || removedEmployee.name || 'Unknown'}</strong></p>
                        <p class="text-warning"><i class="fa fa-exclamation-triangle"></i> This will remove them from all dates!</p>
                    </div>
                `,
                            showCancelButton: true,
                            confirmButtonText: '<i class="fa fa-trash"></i> Yes, Remove',
                            cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            width: '450px'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                employees.splice(index, 1);
                                employeeDetails[currentModalContext.tradeId][currentModalContext.date] =
                                    employees;

                                let allDates = currentData.dates || [];
                                allDates.forEach(date => {
                                    if (date !== currentModalContext.date && employeeDetails[
                                            currentModalContext.tradeId] && employeeDetails[
                                            currentModalContext.tradeId][date]) {
                                        let dateEmployees = getCurrentEmployeesArrayForDate(
                                            currentModalContext.tradeId, date);
                                        let employeeIndex = dateEmployees.findIndex(emp =>
                                            emp.associate_id === removedEmployee
                                            .associate_id
                                        );

                                        if (employeeIndex !== -1) {
                                            dateEmployees.splice(employeeIndex, 1);
                                            employeeDetails[currentModalContext.tradeId][date] =
                                                dateEmployees;
                                        }
                                    }
                                });

                                loadCurrentEmployees();
                                updateAllDateCountsForTrade();

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Employee Removed',
                                    text: `Employee removed from all dates`,
                                    confirmButtonColor: '#28a745',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            }
                        });
                    }
                });

                // Search employees
                $('#searchEmployeeBtn').on('click', function() {
                    let searchTerm = $('#employeeSearch').val().trim();

                    if (!searchTerm) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Search Term Required',
                            text: 'Please enter employee ID or name to search',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    $('#searchSpinner').show();
                    $('#searchResults').empty();

                    $.get("{{ route('search.employees') }}", {
                        search: searchTerm
                    }, function(response) {
                        $('#searchSpinner').hide();

                        if (response.success && response.employees && response.employees.length > 0) {
                            let resultsHtml = '';
                            response.employees.forEach(emp => {
                                let empId = emp.associate_id;
                                let empName = emp.as_name || emp.name;
                                let empDes = emp.designation;
                                resultsHtml += `
                        <div class="employee-list-item">
                            <div>
                                <strong class="text-success">${empId}</strong> - ${empName} (${empDes})
                                ${emp.unit_name ? `<br><small class="text-muted"><i class="fa fa-building"></i> ${emp.unit_name}</small>` : ''}
                            </div>
                            <button type="button" class="btn btn-success btn-sm add-employee-btn"
                                    data-emp-id="${empId}"
                                    data-emp-name="${empName}" data-emp-des="${empDes}">
                                <i class="fa fa-plus"></i> Add
                            </button>
                        </div>
                    `;
                            });
                            $('#searchResults').html(resultsHtml);
                        } else {
                            $('#searchResults').html(
                                '<div class="text-danger text-center p-3"><i class="fa fa-search fa-2x mb-2"></i><br>No employees found</div>'
                            );
                        }
                    }).fail(function() {
                        $('#searchSpinner').hide();
                        $('#searchResults').html(
                            '<div class="text-danger text-center p-3"><i class="fa fa-exclamation-triangle fa-2x mb-2"></i><br>Error searching employees</div>'
                        );
                    });
                });

                // Check employee attendance
                function checkEmployeeAttendance(empId, dates) {
                    return new Promise((resolve, reject) => {
                        $.ajax({
                            url: "{{ route('check.employee.attendance') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                emp_id: empId,
                                dates: dates
                            },
                            success: function(response) {
                                resolve(response);
                            },
                            error: function(xhr) {
                                reject(xhr);
                            }
                        });
                    });
                }

                // Check employee trade
                function checkEmployeeTrade(empId, tradeId) {
                    return new Promise((resolve, reject) => {
                        $.ajax({
                            url: "{{ route('check.employee.trade') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                emp_id: empId,
                                trade_id: tradeId
                            },
                            success: function(response) {
                                resolve(response);
                            },
                            error: function(xhr) {
                                reject(xhr);
                            }
                        });
                    });
                }

                // Add employee to all dates
                function addEmployeeToAllDates(empId, empName, empDes, allDates) {
                    allDates.forEach(date => {
                        if (!employeeDetails[currentModalContext.tradeId]) {
                            employeeDetails[currentModalContext.tradeId] = {};
                        }

                        let dateEmployees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, date);

                        let exists = dateEmployees.some(emp =>
                            emp.associate_id === empId
                        );

                        if (!exists) {
                            dateEmployees.push({
                                associate_id: empId,
                                as_name: empName,
                                designation: empDes
                            });
                            employeeDetails[currentModalContext.tradeId][date] = dateEmployees;
                        }
                    });

                    loadCurrentEmployees();
                    updateAllDateCountsForTrade();

                    $(`.add-employee-btn[data-emp-id="${empId}"]`).closest('.employee-list-item').remove();

                    let remainingResults = $('#searchResults .employee-list-item').length;
                    if (remainingResults === 0) {
                        $('#searchResults').html(
                            '<div class="text-success text-center p-3"><i class="fa fa-check fa-2x mb-2"></i><br>All employees added</div>'
                        );
                    }
                }

                // Add employee for present dates only
                function addEmployeeForPresentDates(empId, empName, allDates, presentDates) {
                    presentDates.forEach(date => {
                        if (!employeeDetails[currentModalContext.tradeId]) {
                            employeeDetails[currentModalContext.tradeId] = {};
                        }

                        let dateEmployees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, date);

                        let exists = dateEmployees.some(emp =>
                            emp.associate_id === empId
                        );

                        if (!exists) {
                            dateEmployees.push({
                                associate_id: empId,
                                as_name: empName
                            });
                            employeeDetails[currentModalContext.tradeId][date] = dateEmployees;
                        }
                    });

                    loadCurrentEmployees();
                    updateAllDateCountsForTrade();

                    $(`.add-employee-btn[data-emp-id="${empId}"]`).closest('.employee-list-item').remove();
                }

                // Add employee button click
                $(document).on('click', '.add-employee-btn', async function() {
                    let empId = $(this).data('emp-id');
                    let empName = $(this).data('emp-name');
                    let empDes = $(this).data('emp-des');
                    let allDates = currentData.dates || [];
                    let tradeId = currentModalContext.tradeId;

                    let originalText = $(this).html();
                    $(this).prop('disabled', true).html(
                        '<i class="fa fa-spinner fa-spin"></i> Checking...');

                    try {
                        let tradeCheck = await checkEmployeeTrade(empId, tradeId);

                        if (!tradeCheck.success) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Trade Mismatch',
                                html: `
                        <div class="text-center">
                            <i class="fa fa-exclamation-triangle text-warning mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-danger">Employee cannot be added!</h5>
                            <p class="mb-2"><strong>${empName}</strong> (${empId})</p>
                            <p class="text-muted">${tradeCheck.message || 'Employee trade does not match the selected trade'}</p>
                            <div class="mt-3 p-2 bg-light rounded">
                                <small class="text-muted">Expected Trade: <strong>${currentModalContext.tradeName}</strong></small>
                            </div>
                        </div>
                    `,
                                confirmButtonColor: '#089bab',
                                confirmButtonText: 'OK'
                            });

                            $(this).prop('disabled', false).html(originalText);
                            return;
                        }

                        let attendanceCheck = await checkEmployeeAttendance(empId, allDates);

                        if (!attendanceCheck.success) {
                            let absentDatesHtml = '';
                            if (attendanceCheck.absent_dates && attendanceCheck.absent_dates.length > 0) {
                                absentDatesHtml = attendanceCheck.absent_dates.map(date =>
                                    `<span class="badge bg-danger me-1 mb-1">${date}</span>`
                                ).join('');
                            }

                            Swal.fire({
                                icon: 'warning',
                                title: 'Employee Absent',
                                html: `
                        <div class="text-center">
                            <i class="fa fa-calendar-times text-warning mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-warning">Employee was absent on some dates!</h5>
                            <p class="mb-2"><strong>${empName}</strong> (${empId})</p>
                            <div class="mt-3">
                                <p class="text-muted mb-2">Absent on:</p>
                                <div class="p-2 bg-light rounded">
                                    ${absentDatesHtml}
                                </div>
                            </div>
                            <p class="mt-3 text-muted small">Employee will be added only for present dates.</p>
                        </div>
                    `,
                                showCancelButton: true,
                                showConfirmButton: false,
                                // confirmButtonText: '<i class="fa fa-plus"></i> Add for Present Dates',
                                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                                // confirmButtonColor: '#28a745',
                                cancelButtonColor: '#6c757d'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    addEmployeeForPresentDates(empId, empName, allDates,
                                        attendanceCheck.present_dates);

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Employee Added',
                                        html: `
                                <div class="text-center">
                                    <p><strong>${empName}</strong> (${empId})</p>
                                    <p class="text-muted mb-2">Added for present dates:</p>
                                    <div class="p-2 bg-light rounded">
                                        ${attendanceCheck.present_dates.map(date => 
                                            `<span class="badge bg-success me-1 mb-1">${date}</span>`
                                        ).join('')}
                                    </div>
                                </div>
                            `,
                                        confirmButtonColor: '#28a745',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                }
                                $(this).prop('disabled', false).html(originalText);
                            });
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'Employee Eligible',
                                html: `
                        <div class="text-center">
                            <i class="fa fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-success">Employee is eligible!</h5>
                            <p class="mb-2"><strong>${empName}</strong> (${empId})</p>
                            <p class="text-muted">Present on all selected dates</p>
                        </div>
                    `,
                                showCancelButton: true,
                                confirmButtonText: '<i class="fa fa-plus"></i> Add Employee',
                                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                                confirmButtonColor: '#28a745',
                                cancelButtonColor: '#6c757d'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    addEmployeeToAllDates(empId, empName, empDes, allDates);

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Employee Added',
                                        text: `${empName} (${empId}) added to all dates successfully`,
                                        confirmButtonColor: '#28a745',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                }
                                $(this).prop('disabled', false).html(originalText);
                            });
                        }
                    } catch (error) {
                        console.error('Error checking employee:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking employee eligibility',
                            confirmButtonColor: '#dc3545'
                        });
                        $(this).prop('disabled', false).html(originalText);
                    }
                });

                // Save employees button
                $('#saveEmployeesBtn').on('click', function() {
                    $('#employeeModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Changes Saved',
                        text: 'Employee list updated successfully',
                        confirmButtonColor: '#28a745',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });

                // Modal close handler
                $('#employeeModal').on('hidden.bs.modal', function() {
                    $('#currentBulkActions').hide();
                    $('.current-employee-checkbox').prop('checked', false);
                    updateSelectedCount();
                });

                // Save main allocation data
                $('#saveBtn').on('click', function() {
                    if (!currentData.unit_id || !currentData.line_id || !currentData.dates) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Incomplete Data',
                            text: 'Please process data first using the Process button',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    if ($('#allocationTable tbody tr').length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Data',
                            text: 'No allocation data to save',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    let bill_date = $('#bill_date').val();
                    if (!bill_date) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Missing Bill Date',
                            text: 'Please select a bill date',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    let allocations = [];

                    $('#allocationTable tbody tr').each(function() {
                        let tradeId = $(this).data('trade-id');
                        let tradeName = $(this).find('td:first').text();
                        let total = parseInt($(this).find('td').eq(selectedDates.length + 1).text()) ||
                            0;
                        let rate = parseFloat($(this).find('.rate').val()) || 0;
                        let amount = parseFloat($(this).find('.amount').val()) || 0;
                        let remark = $(this).find('.remark').val() || '';

                        selectedDates.forEach((date, index) => {
                            let employeeCount = parseInt($(this).find('td').eq(index + 1).find(
                                '.employee-count').text()) || 0;

                            let employeesForDate = [];
                            if (employeeDetails[tradeId] && employeeDetails[tradeId][date]) {
                                employeesForDate = getCurrentEmployeesArrayForDate(tradeId,
                                    date);
                            }

                            allocations.push({
                                name: tradeName,
                                unit_id: currentData.unit_id,
                                trade_id: tradeId,
                                line_id: currentData.line_id,
                                date: date,
                                employee_count: employeeCount,
                                rate: rate,
                                amount: amount,
                                remark: remark,
                                total_employees: employeeCount,
                                employees: employeesForDate,
                                buyers: buyers || '',
                                style_nos: style_nos || ''
                            });
                        });
                    });

                    // Prepare efficiency data properly
                    let efficiencyArray = [];
                    if (efficiency && Array.isArray(efficiency)) {
                        efficiencyArray = efficiency;
                    } else if (efficiency && typeof efficiency === 'object') {
                        efficiencyArray = [efficiency];
                    }

                    let saveData = {
                        _token: "{{ csrf_token() }}",
                        allocations: allocations,
                        unit_id: currentData.unit_id,
                        line_id: currentData.line_id,
                        dates: currentData.dates,
                        bill_date: bill_date,
                        half: $('#half').val(),
                        half_date: $('#half_date').val(),
                        shift: $('#shift').val(),
                        efficiency: efficiencyArray
                    };

                    let totalRecords = allocations.length;
                    let totalAmount = allocations.reduce((sum, alloc) => sum + (parseFloat(alloc.amount) || 0),
                        0);

                    Swal.fire({
                        title: '<div class="text-center"><i class="fa fa-save text-primary mb-3" style="font-size: 3rem;"></i></div>',
                        html: `
                <div class="text-start">
                    <h4 class="text-center text-primary mb-4">Save Allocation Data?</h4>
                    <div class="confirmation-section mb-4 p-4 border rounded" style="background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);">
                        <h6 class="text-secondary mb-3"><i class="fa fa-info-circle"></i> Summary</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="detail-item mb-2">
                                    <strong class="text-muted">Unit:</strong>
                                    <span class="float-right text-dark">${$('#global_unit option:selected').text()}</span>
                                </div>
                                <div class="detail-item mb-2">
                                    <strong class="text-muted">Line:</strong>
                                    <span class="float-right text-dark">${$('#global_line option:selected').text()}</span>
                                </div>
                                <div class="detail-item mb-2">
                                    <strong class="text-muted">Bill Date:</strong>
                                    <span class="float-right text-dark">${saveData.bill_date}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-item mb-2">
                                    <strong class="text-muted">Total Records:</strong>
                                    <span class="float-right text-dark">${totalRecords}</span>
                                </div>
                                <div class="detail-item mb-2">
                                    <strong class="text-muted">Total Amount:</strong>
                                    <span class="float-right text-dark">${totalAmount.toFixed(2)}</span>
                                </div>
                                <div class="detail-item mb-2">
                                    <strong class="text-muted">Buyer:</strong>
                                    <span class="float-right text-dark">${buyers || '-'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa fa-save"></i> Yes, Save Data',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        width: '650px',
                        customClass: {
                            popup: 'border-primary',
                            title: 'text-primary fw-bold',
                            confirmButton: 'btn-lg px-4',
                            cancelButton: 'btn-lg px-4'
                        },
                        background: '#ffffff'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('.spinner').show();

                            $.ajax({
                                url: "{{ route('employee.allocations.store') }}",
                                type: "POST",
                                data: JSON.stringify(saveData),
                                contentType: 'application/json',
                                headers: {
                                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                                },
                                success: function(response) {
                                    $('.spinner').hide();
                                    if (response.success) {
                                        Swal.fire({
                                            title: '<div class="text-center"><i class="fa fa-check-circle text-success mb-3" style="font-size: 4rem;"></i></div>',
                                            html: `
                                    <div class="text-center">
                                        <h4 class="text-success mb-3">Allocation Saved Successfully!</h4>
                                        <div class="mt-4 p-4 border rounded bg-light">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <div class="h2 text-primary">${response.data.saved || 0}</div>
                                                        <small class="text-muted">New Records</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <div class="h2 text-success">${response.data.updated || 0}</div>
                                                        <small class="text-muted">Updated Records</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="mt-4 text-muted">Total records processed: <strong class="text-dark">${(response.data.saved || 0) + (response.data.updated || 0)}</strong></p>
                                    </div>
                                `,
                                            confirmButtonText: '<i class="fa fa-thumbs-up"></i> Great!',
                                            confirmButtonColor: '#28a745',
                                            width: '550px',
                                            background: '#ffffff',
                                            timer: 3000,
                                            timerProgressBar: true
                                        }).then(() => {
                                            window.location.href =
                                                "{{ url('/hr/payroll/incentive-allocations-list') }}";
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: response.message ||
                                                'Error saving data',
                                            confirmButtonColor: '#dc3545',
                                            timer: 2000
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    $('.spinner').hide();
                                    let errorMessage =
                                        'Error saving data. Please try again.';
                                    if (xhr.responseJSON && xhr.responseJSON.message) {
                                        errorMessage = xhr.responseJSON.message;
                                    }
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: errorMessage,
                                        confirmButtonColor: '#dc3545'
                                    });
                                    console.error('Save error:', xhr.responseText);
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
