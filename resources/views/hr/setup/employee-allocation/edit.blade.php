@extends('hr.layout')
@section('title', 'Edit Incentive Allocation')

@section('main-content')
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}" />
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

            .update-section {
                background: linear-gradient(135deg, #fff3cd 0%, #ffe69b 100%);
                padding: 20px;
                border-radius: 10px;
                margin: 25px 0;
                border-left: 4px solid #ffc107;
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

            .btn-warning {
                background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
                border: none;
                color: white;
            }

            .btn-info {
                background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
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

            .header-info {
                background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                padding: 15px;
                border-radius: 10px;
                margin-bottom: 20px;
                border: 1px solid #90caf9;
            }

            .back-btn {
                margin-bottom: 15px;
            }

            /* Styles for multiple selection */
            .employee-select-checkbox {
                margin-right: 10px;
                cursor: pointer;
                width: 18px;
                height: 18px;
            }

            .employee-list-item.selectable {
                cursor: pointer;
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
        </style>
    @endpush

    <div class="main-content">
        <div class="main-content-inner">
            <div class="page-content">

                <div class="back-btn">
                    <a href="{{ route('incentive.allocations.list') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>

                <div class="report-title">Edit Incentive Allocation</div>

                <div class="report-info">
                    <div style="width:70%">
                        <div>
                            <strong>Unit:</strong> {{ $allocationList->unit->hr_unit_name ?? 'N/A' }}
                        </div>
                        <div class="d-flex gap-1">
                            Line No: <span id="line_no_display"
                                class="text-success">{{ $allocationList->line->hr_line_name ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <strong>Shift:</strong> {{ $allocationList->shift == 2 ? 'Night' : 'Day' }}
                        </div>
                        <div>Buyer Name: <span id="buyers"
                                class="text-success">{{ $allocationList->buyers ?? '-' }}</span></div>
                        <div>Style No: <span id="style_nos"
                                class="text-success">{{ $allocationList->style_nos ?? '-' }}</span></div>
                        <div>Bill Period: <span id="bill_period_display"
                                class="text-success">{{ $allocationList->dates ?? '-' }}</span></div>
                    </div>

                    <div id="efficiency-details">
                        @if ($allocationList->efficiency_info)

                            @php
                                $effInfo = json_decode($allocationList->efficiency_info, true);
                                $totalEfficiency = 0;
                                $count = 0;
                                $minEfficiency = null;
                            @endphp

                            @foreach ($effInfo as $eff)
                                @php
                                    $value = $eff['avg_efficiency'] ?? 0;

                                    $totalEfficiency += $value;
                                    $count++;

                                    if ($minEfficiency === null || $value < $minEfficiency) {
                                        $minEfficiency = $value;
                                    }
                                @endphp

                                <div class="eff-block">
                                    <strong>{{ $eff['report_date'] ?? '' }}:</strong>
                                    {{ number_format($value, 2) }}%
                                </div>
                            @endforeach

                            @php
                                $avgEfficiency = $count > 0 ? $totalEfficiency / $count : 0;
                            @endphp

                            <div class="eff-block">
                                <strong>Efficiency:</strong>
                                {{ $minEfficiency !== null ? number_format($minEfficiency, 2) : '0.00' }}%
                            </div>

                        @endif
                    </div>
                </div>

                {{-- Spinner --}}
                <div class="spinner"><i class="fa fa-spinner fa-spin"></i> Loading...</div>

                <input type="hidden" id="allocation_list_id" value="{{ $allocationList->id }}">
                <input type="hidden" id="unit_id" value="{{ $allocationList->unit_id }}">
                <input type="hidden" id="line_id" value="{{ $allocationList->line_id }}">
                <input type="hidden" id="shift" value="{{ $allocationList->shift }}">
                <input type="hidden" id="bill_date" value="{{ $allocationList->bill_date }}">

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

                <div class="update-section">
                    <button type="button" id="updateBtn" class="btn btn-warning btn-lg px-5 py-3">
                        <i class="fa fa-save"></i> Update Allocation Data
                    </button>
                    <p class="text-muted mt-3">
                        <i class="fa fa-info-circle"></i> Update the allocation data in database
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- Employee Modal -->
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
                            <div id="searchResults" class="mt-2" style="max-height: 200px; overflow-y: auto;"></div>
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
        <script>
            $(document).ready(function() {
                let selectedDates = [];
                let currentData = {};
                let employeeDetails = {};
                let buyers = $('#buyers').text().trim();
                let style_nos = $('#style_nos').text().trim();
                let allocationListId = $('#allocation_list_id').val();

                let currentModalContext = {
                    tradeId: null,
                    tradeName: null,
                    date: null,
                    rowIndex: null,
                    cellIndex: null
                };

                // Load existing data
                loadAllocationData();

                function loadAllocationData() {
                    $('.spinner').show();

                    $.ajax({
                        url: "{{ route('get.allocation.details') }}",
                        type: "GET",
                        data: {
                            allocation_list_id: allocationListId
                        },
                        success: function(response) {
                            if (response.success) {
                                // Set selected dates
                                selectedDates = response.dates;

                                // Build table headers
                                buildTableHeaders();

                                // Build table rows
                                buildTableRows(response.trades, response.allocations, response
                                    .employeeDetails);

                                // Store employee details
                                employeeDetails = response.employeeDetails;

                                // Update grand total
                                updateGrandTotalRow();
                                $('#grandTotalRow').show();

                                $('.spinner').hide();

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Data Loaded',
                                    text: 'Allocation data loaded successfully',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            } else {
                                $('.spinner').hide();
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Error loading data'
                                });
                            }
                        },
                        error: function() {
                            $('.spinner').hide();
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error loading allocation data'
                            });
                        }
                    });
                }

                function buildTableHeaders() {
                    let thead = $('#allocationTable thead tr');
                    thead.html('<th class="bg-table-primary">Trade</th>');

                    selectedDates.forEach(date => {
                        thead.append(`<th>${date}</th>`);
                    });

                    thead.append(`
                        <th>Total</th>
                        <th>Rate</th>
                        <th>Amount</th>
                        <th>Remark</th>
                    `);
                }

                function buildTableRows(trades, allocations, employeeDetails) {
                    let tbody = $('#allocationTable tbody');
                    tbody.empty();

                    trades.forEach((trade, tradeIndex) => {
                        // Find allocations for this trade
                        let tradeAllocations = allocations.filter(a => a.trade_id == trade.id);

                        // Calculate total employees across all dates
                        let totalEmployees = 0;
                        let rate = 0;
                        let remark = '';

                        if (tradeAllocations.length > 0) {
                            rate = parseFloat(tradeAllocations[0].rate) || 0;
                            remark = tradeAllocations[0].remark || '';
                        }

                        let row = `<tr data-trade-id="${trade.id}" data-trade-index="${tradeIndex}">
                        <td class="font-weight-bold">${trade.name}</td>`;

                        // Add date columns
                        selectedDates.forEach((date, dateIndex) => {
                            let allocation = tradeAllocations.find(a => a.date == date);
                            let count = allocation ? parseInt(allocation.total_employees) : 0;
                            totalEmployees += count;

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

                        let amount = (totalEmployees * rate).toFixed(2);

                        row += `
                            <td class="font-weight-bold text-primary total-employees">${totalEmployees}</td>
                            <td><input type="number" class="form-control rate" value="${rate}" name="rate[${trade.id}]" step="0.01"></td>
                            <td><input type="number" class="form-control amount" value="${amount}" name="amount[${trade.id}]" readonly></td>
                            <td><input type="text" class="form-control remark" value="${remark}" name="remark[${trade.id}]" placeholder="Enter remark"></td>
                        </tr>`;

                        tbody.append(row);
                    });

                    // Add rate change handler
                    $(document).on('input', '.rate', function() {
                        let row = $(this).closest('tr');
                        let total = parseInt(row.find('.total-employees').text()) || 0;
                        let rate = parseFloat($(this).val()) || 0;
                        row.find('.amount').val((total * rate).toFixed(2));
                        updateGrandTotalRow();
                    });
                }

                function updateGrandTotalRow() {
                    let dateTotals = Array(selectedDates.length).fill(0);
                    let totalEmployees = 0;
                    let totalAmount = 0;

                    $('#allocationTable tbody tr').each(function() {
                        // Calculate date-wise totals
                        $(this).find('td').slice(1, selectedDates.length + 1).each(function(index) {
                            let count = parseInt($(this).find('.employee-count').text()) || 0;
                            dateTotals[index] += count;
                        });

                        // Calculate total employees and amount
                        let rowTotal = parseInt($(this).find('.total-employees').text()) || 0;
                        let rowAmount = parseFloat($(this).find('.amount').val()) || 0;

                        totalEmployees += rowTotal;
                        totalAmount += rowAmount;
                    });

                    // Update grand total row
                    let grandTotalRow = $('#grandTotalRow');
                    grandTotalRow.empty();

                    grandTotalRow.append('<td class="font-weight-bold">Grand Total</td>');

                    // Add date-wise totals
                    dateTotals.forEach(total => {
                        grandTotalRow.append(`<td class="font-weight-bold">${total}</td>`);
                    });

                    // Add remaining columns
                    grandTotalRow.append(`
                        <td class="font-weight-bold" id="grandTotalEmployees">${totalEmployees}</td>
                        <td></td>
                        <td class="font-weight-bold" id="grandTotalAmount">${totalAmount.toFixed(2)}</td>
                        <td></td>
                    `);
                }

                // Helper function to get employees for a specific date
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
                                <div class="employee-list-item selectable" data-index="${index}" data-emp-id="${empId}">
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

                        // Show bulk actions
                        $('#currentBulkActions').show();
                        updateSelectedCount();
                    }

                    $('#currentEmployeeCount').text(employees.length);
                }

                // Update selected employees count and button states
                function updateSelectedCount() {
                    let selected = $('.current-employee-checkbox:checked').length;
                    $('#selectedCount').text(selected + ' selected');

                    // Enable/disable remove button based on selection
                    if (selected > 0) {
                        $('#removeSelectedBtn').prop('disabled', false);
                    } else {
                        $('#removeSelectedBtn').prop('disabled', true);
                    }

                    // Update visual selection
                    $('.employee-list-item').removeClass('selected');
                    $('.current-employee-checkbox:checked').each(function() {
                        $(this).closest('.employee-list-item').addClass('selected');
                    });
                }

                // Select All button click
                $('#selectAllBtn').on('click', function() {
                    $('.current-employee-checkbox').prop('checked', true);
                    updateSelectedCount();
                });

                // Deselect All button click
                $('#deselectAllBtn').on('click', function() {
                    $('.current-employee-checkbox').prop('checked', false);
                    updateSelectedCount();
                });

                // Individual checkbox change
                $(document).on('change', '.current-employee-checkbox', function() {
                    updateSelectedCount();
                });

                // Click on employee list item to toggle checkbox
                $(document).on('click', '.employee-list-item', function(e) {
                    // Don't toggle if clicking on remove button or checkbox itself
                    if ($(e.target).hasClass('remove-employee-btn') || $(e.target).hasClass(
                            'employee-select-checkbox')) {
                        return;
                    }

                    let checkbox = $(this).find('.current-employee-checkbox');
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    updateSelectedCount();
                });

                // Remove selected employees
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

                    // Sort indices in descending order to remove from the end first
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

                            // Update employee details for current date
                            employeeDetails[currentModalContext.tradeId][currentModalContext.date] =
                                employees;

                            // Remove from all other dates for this trade
                            let allDates = selectedDates || [];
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

                function updateAllDateCountsForTrade() {
                    let row = $(`#allocationTable tbody tr[data-trade-index="${currentModalContext.rowIndex}"]`);

                    // Update counts for all dates
                    selectedDates.forEach((date, index) => {
                        let employees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, date);
                        let count = employees.length;

                        let cell = row.find(`td:eq(${index + 1})`);
                        cell.find('.employee-count').text(count);
                    });

                    // Update total
                    updateRowTotal(row);
                    updateGrandTotalRow();
                }

                function updateRowTotal(row) {
                    let total = 0;
                    row.find('td').slice(1, selectedDates.length + 1).each(function() {
                        total += parseInt($(this).find('.employee-count').text()) || 0;
                    });

                    row.find('.total-employees').text(total);

                    let rate = parseFloat(row.find('.rate').val()) || 0;
                    let amount = (total * rate).toFixed(2);
                    row.find('.amount').val(amount);
                }

                // Function to check employee attendance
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

                // Function to check employee trade
                function checkEmployeeTrade(empId, tradeId, lineId) {
                    return new Promise((resolve, reject) => {
                        $.ajax({
                            url: "{{ route('check.employee.trade') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                emp_id: empId,
                                trade_id: tradeId,
                                line_id: lineId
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

                // Function to add employee to all dates
                function addEmployeeToAllDates(empId, empName, empDes, allDates) {
                    allDates.forEach(date => {
                        if (!employeeDetails[currentModalContext.tradeId]) {
                            employeeDetails[currentModalContext.tradeId] = {};
                        }

                        // Get current employees for this date or initialize empty array
                        let dateEmployees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, date);

                        // Check if employee already exists for this date
                        let exists = dateEmployees.some(emp =>
                            emp.associate_id === empId
                        );

                        // Add employee if not exists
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

                    // Remove from search results if present
                    $(`.add-employee-btn[data-emp-id="${empId}"]`).closest('.employee-list-item').remove();

                    let remainingResults = $('#searchResults .employee-list-item').length;
                    if (remainingResults === 0) {
                        $('#searchResults').html(
                            '<div class="text-success text-center p-3"><i class="fa fa-check fa-2x mb-2"></i><br>All employees added</div>'
                        );
                    }
                }

                // Function to add employee only for present dates
                function addEmployeeForPresentDates(empId, empName, empDes, allDates, presentDates) {
                    presentDates.forEach(date => {
                        if (!employeeDetails[currentModalContext.tradeId]) {
                            employeeDetails[currentModalContext.tradeId] = {};
                        }

                        // Get current employees for this date or initialize empty array
                        let dateEmployees = getCurrentEmployeesArrayForDate(currentModalContext.tradeId, date);

                        // Check if employee already exists for this date
                        let exists = dateEmployees.some(emp =>
                            emp.associate_id === empId
                        );

                        // Add employee if not exists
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

                    // Remove from search results if present
                    $(`.add-employee-btn[data-emp-id="${empId}"]`).closest('.employee-list-item').remove();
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

                // Remove single employee button click
                $(document).on('click', '.remove-employee-btn', function(e) {
                    e.stopPropagation(); // Prevent event bubbling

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
                                // Remove from current date
                                employees.splice(index, 1);
                                employeeDetails[currentModalContext.tradeId][currentModalContext.date] =
                                    employees;

                                // Remove from all other dates for this trade
                                let allDates = selectedDates || [];
                                allDates.forEach(date => {
                                    if (date !== currentModalContext.date &&
                                        employeeDetails[currentModalContext.tradeId] &&
                                        employeeDetails[currentModalContext.tradeId][date]) {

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

                // Search employee button click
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

                // Add employee button click
                $(document).on('click', '.add-employee-btn', async function() {
                    let empId = $(this).data('emp-id');
                    let empName = $(this).data('emp-name');
                    let empDes = $(this).data('emp-des');
                    let allDates = selectedDates || [];
                    let tradeId = currentModalContext.tradeId;
                    let lineId = $('#line_id').val();

                    // Show loading state
                    let originalText = $(this).html();
                    $(this).prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin"></i> Checking...');

                    try {
                        // First check if employee's trade matches
                        let tradeCheck = await checkEmployeeTrade(empId, tradeId, lineId);

                        if (!tradeCheck.success) {
                            let errorTitle = '';
                            let errorIcon = '';
                            let errorMessage = '';

                            // Check error type from response
                            if (tradeCheck.error_type === 'trade_mismatch') {
                                errorTitle = 'Trade Mismatch';
                                errorIcon = 'fa-exchange-alt';
                                errorMessage = tradeCheck.message ||
                                    'Employee trade does not match the selected trade';
                            } else if (tradeCheck.error_type === 'line_mismatch') {
                                errorTitle = 'Line Restriction';
                                errorIcon = 'fa-map-marker-alt';
                                errorMessage = tradeCheck.message ||
                                    'Employee can only work on their assigned line';
                            } else {
                                errorTitle = 'Cannot Add Employee';
                                errorIcon = 'fa-exclamation-triangle';
                                errorMessage = tradeCheck.message || 'Employee cannot be added';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: errorTitle,
                                html: `
            <div class="text-center">
                <i class="fa ${errorIcon} text-danger mb-3" style="font-size: 3rem;"></i>
                <h5 class="text-danger">Employee cannot be added!</h5>
                <p class="mb-2"><strong>${empName}</strong> (${empId})</p>
                <div class="mt-3 p-3 bg-light rounded text-start">
                    ${errorMessage.replace(/\n/g, '<br>')}
                </div>
            </div>
        `,
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: 'OK'
                            });

                            // Reset button
                            $(this).prop('disabled', false).html(originalText);
                            return;
                        }

                        // Check attendance for all dates
                        let attendanceCheck = await checkEmployeeAttendance(empId, allDates);

                        if (!attendanceCheck.success) {
                            // Show absent dates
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
                                confirmButtonText: '<i class="fa fa-plus"></i> Add for Present Dates',
                                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                                confirmButtonColor: '#28a745',
                                cancelButtonColor: '#6c757d'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Add employee only for present dates
                                    addEmployeeForPresentDates(empId, empName, empDes, allDates,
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
                                // Reset button
                                $(this).prop('disabled', false).html(originalText);
                            });
                        } else {
                            // Employee present on all dates, proceed with addition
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
                                    // Add employee to ALL selected dates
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
                                // Reset button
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
                        // Reset button
                        $(this).prop('disabled', false).html(originalText);
                    }
                });

                // Save employees button click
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

                // Update button click
                $('#updateBtn').on('click', function() {
                    if ($('#allocationTable tbody tr').length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Data',
                            text: 'No allocation data to update',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    let allocations = [];

                    $('#allocationTable tbody tr').each(function() {
                        let tradeId = $(this).data('trade-id');
                        let tradeName = $(this).find('td:first').text();
                        let total = parseInt($(this).find('.total-employees').text()) || 0;
                        let rate = parseFloat($(this).find('.rate').val()) || 0;
                        let amount = parseFloat($(this).find('.amount').val()) || 0;
                        let remark = $(this).find('.remark').val();

                        selectedDates.forEach((date, index) => {
                            let employeeCount = parseInt($(this).find('td').eq(index + 1).find(
                                '.employee-count').text()) || 0;

                            if (employeeCount > 0) {
                                let employeesForDate = [];
                                if (employeeDetails[tradeId] && employeeDetails[tradeId][
                                        date
                                    ]) {
                                    employeesForDate = getCurrentEmployeesArrayForDate(tradeId,
                                        date);
                                }

                                allocations.push({
                                    name: tradeName,
                                    trade_id: tradeId,
                                    amount: amount,
                                    date: date,
                                    employee_count: employeeCount,
                                    rate: rate,
                                    remark: remark,
                                    total_employees: employeeCount,
                                    employees: employeesForDate,
                                    buyers: buyers,
                                    style_nos: style_nos
                                });
                            }
                        });
                    });

                    if (allocations.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Valid Data',
                            text: 'No valid allocation data to update',
                            confirmButtonColor: '#089bab'
                        });
                        return;
                    }

                    Swal.fire({
                        title: '<div class="text-center"><i class="fa fa-save text-warning mb-3" style="font-size: 3rem;"></i></div>',
                        html: `
                            <div class="text-start">
                                <h4 class="text-center text-warning mb-4">Update Allocation Data?</h4>
                                <div class="confirmation-section mb-4 p-4 border rounded" style="background: linear-gradient(135deg, #fff3cd 0%, #ffe69b 100%);">
                                    <h6 class="text-secondary mb-3"><i class="fa fa-info-circle"></i> Update Details</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="detail-item mb-2">
                                                <strong class="text-muted">Allocation ID:</strong>
                                                <span class="float-right text-dark">${allocationListId}</span>
                                            </div>
                                            <div class="detail-item mb-2">
                                                <strong class="text-muted">Total Records:</strong>
                                                <span class="float-right text-dark">${allocations.length}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="detail-item mb-2">
                                                <strong class="text-muted">Trades:</strong>
                                                <span class="float-right text-dark">${$('#allocationTable tbody tr').length}</span>
                                            </div>
                                            <div class="detail-item mb-2">
                                                <strong class="text-muted">Dates:</strong>
                                                <span class="float-right text-dark">${selectedDates.length}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa fa-save"></i> Yes, Update Data',
                        cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                        confirmButtonColor: '#ffc107',
                        cancelButtonColor: '#6c757d',
                        width: '650px',
                        customClass: {
                            popup: 'border-warning',
                            title: 'text-warning fw-bold'
                        },
                        background: '#ffffff',
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('.spinner').show();

                            $.ajax({
                                url: "{{ route('employee.allocations.update') }}",
                                type: "POST",
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    allocation_list_id: allocationListId,
                                    allocations: allocations,
                                    unit_id: $('#unit_id').val(),
                                    line_id: $('#line_id').val(),
                                    dates: selectedDates,
                                    bill_date: $('#bill_date').val(),
                                    shift: $('#shift').val()
                                },
                                success: function(response) {
                                    $('.spinner').hide();
                                    if (response.success) {
                                        Swal.fire({
                                            title: '<div class="text-center"><i class="fa fa-check-circle text-success mb-3" style="font-size: 4rem;"></i></div>',
                                            html: `
                                                <div class="text-center">
                                                    <h4 class="text-success mb-3">Allocation Updated Successfully!</h4>
                                                    <div class="mt-4 p-4 border rounded bg-light">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="text-center">
                                                                    <div class="h2 text-primary">${response.data.updated || 0}</div>
                                                                    <small class="text-muted">Records Updated</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="mt-4 text-muted">Allocation #${allocationListId} has been updated.</p>
                                                </div>
                                            `,
                                            confirmButtonText: '<i class="fa fa-thumbs-up"></i> Great!',
                                            confirmButtonColor: '#28a745',
                                            width: '550px',
                                            background: '#ffffff',
                                            showClass: {
                                                popup: 'animate__animated animate__bounceIn'
                                            },
                                            timer: 2000,
                                            timerProgressBar: true
                                        }).then(() => {
                                            window.location.href =
                                                "{{ route('incentive.allocations.list') }}";
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: response.message ||
                                                'Error updating data',
                                            confirmButtonColor: '#dc3545'
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    $('.spinner').hide();
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Error updating data. Please try again.',
                                        confirmButtonColor: '#dc3545'
                                    });
                                    console.error('Update error:', xhr.responseText);
                                }
                            });
                        }
                    });
                });

                // Reset selection when modal is closed
                $('#employeeModal').on('hidden.bs.modal', function() {
                    $('#currentBulkActions').hide();
                    $('.current-employee-checkbox').prop('checked', false);
                    updateSelectedCount();
                });

            });
        </script>
    @endpush
@endsection
