@extends('hr.layout')
@section('title', 'Incentive Audit Approval List')

@section('main-content')
    @push('css')
        <style>
            .report-title {
                font-weight: bold;
                font-size: 1.5rem;
                color: #343a40;
                text-align: left;
                background: linear-gradient(135deg, #089bab 0%, #28a745 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                padding: 10px;
            }

            .filter-section {
                background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #17a2b8;
            }

            .filter-card {
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .filter-label {
                font-weight: 600;
                color: #495057;
                margin-bottom: 8px;
                font-size: 0.9rem;
            }

            .filter-select,
            .filter-input {
                border: 1px solid #ced4da;
                border-radius: 4px;
                padding: 8px 12px;
                width: 100%;
                transition: all 0.3s;
            }

            .filter-select:focus,
            .filter-input:focus {
                border-color: #17a2b8;
                outline: none;
                box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
            }

            .btn-filter {
                background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
                color: white;
                border: none;
                padding: 8px 12px;
                border-radius: 4px;
                cursor: pointer;
                transition: all 0.3s;
                font-weight: 600;
            }

            .btn-filter:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }

            .btn-reset {
                background: #6c757d;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                transition: all 0.3s;
                font-weight: 600;
            }

            .btn-reset:hover {
                background: #5a6268;
            }

            table#incentiveListTable {
                width: 100%;
                table-layout: auto;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            table#incentiveListTable th,
            table#incentiveListTable td {
                text-align: center;
                vertical-align: middle;
                padding: 12px 8px;
            }

            table#incentiveListTable thead {
                background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
                color: #fff;
                font-weight: 600;
            }

            table#incentiveListTable tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            table#incentiveListTable tbody tr:hover {
                background-color: #e3f2fd;
            }

            .badge {
                font-size: 0.75em;
                padding: 0.4em 0.6em;
                border-radius: 4px;
            }

            .empty-state {
                text-align: center;
                padding: 40px 20px;
                color: #6c757d;
            }

            .empty-state i {
                font-size: 3rem;
                margin-bottom: 15px;
                opacity: 0.5;
            }

            .btn-view {
                background: #17a2b8;
                color: white;
                border: none;
                border-radius: 4px;
                padding: 4px 8px;
                font-size: 12px;
                cursor: pointer;
                transition: all 0.3s;
                margin: 2px;
            }

            .btn-view-1 {
                background: #17a2b8;
                color: white;
                border: none;
                border-radius: 4px;
                padding: 6px 12px;
                font-size: 12px;
                cursor: pointer;
                transition: all 0.3s;
                margin: 2px;
            }

            .btn-stage {
                background: #28a745;
                color: white;
                border: none;
                border-radius: 4px;
                padding: 4px 12px;
                font-size: 12px;
                cursor: pointer;
                transition: all 0.3s;
                margin: 2px;
            }

            .btn-view:hover,
            .btn-stage:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }

            .status-badge {
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 0.75rem;
                font-weight: bold;
                display: inline-block;
                margin: 2px;
            }

            .status-pending {
                background-color: #fff3cd;
                color: #856404;
            }

            .status-confirmed {
                background-color: #d1edff;
                color: #004085;
            }

            .status-rejected {
                background-color: #f8d7da;
                color: #721c24;
            }

            .pagination-wrapper {
                margin-top: 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
            }

            .pagination-info {
                color: #6c757d;
                font-size: 14px;
            }

            .per-page-selector {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .per-page-selector select {
                padding: 6px 12px;
                border: 1px solid #ced4da;
                border-radius: 4px;
                cursor: pointer;
                background: white;
            }

            .per-page-selector select:focus {
                outline: none;
                border-color: #17a2b8;
                box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
            }

            .pagination-links {
                display: flex;
                gap: 5px;
            }

            .pagination-links .page-link {
                padding: 8px 12px;
                border: 1px solid #dee2e6;
                color: #17a2b8;
                background: white;
                border-radius: 4px;
                text-decoration: none;
                transition: all 0.3s;
            }

            .pagination-links .page-link:hover {
                background: #e3f2fd;
                border-color: #17a2b8;
            }

            .pagination-links .active .page-link {
                background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
                color: white;
                border-color: #17a2b8;
            }

            .pagination-links .disabled .page-link {
                color: #6c757d;
                pointer-events: none;
                background: #f8f9fa;
            }

            .stage-history-section {
                border: 1px solid #dee2e6;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 15px;
                background: #f8f9fa;
            }

            .stage-history-section h6 {
                color: #495057;
                border-bottom: 2px solid #17a2b8;
                padding-bottom: 8px;
                margin-bottom: 15px;
            }

            .disabled-section {
                opacity: 0.6;
                pointer-events: none;
            }

            /* SweetAlert customization */
            .swal2-popup {
                font-size: 0.875rem !important;
            }

            /* View Options Modal */
            .view-option-card {
                cursor: pointer;
                transition: all 0.3s;
                border: 2px solid transparent;
                border-radius: 10px;
                padding: 20px;
                text-align: center;
                background: #f8f9fa;
            }

            .view-option-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                border-color: #17a2b8;
                background: #fff;
            }

            .view-option-card i {
                font-size: 48px;
                color: #17a2b8;
                margin-bottom: 15px;
            }

            .view-option-card h4 {
                color: #343a40;
                margin-bottom: 10px;
                font-weight: 600;
            }

            .view-option-card p {
                color: #6c757d;
                font-size: 14px;
                margin-bottom: 0;
            }

            /* Loading Spinner */
            .line-loading {
                display: none;
                position: absolute;
                right: 25px;
                top: 35px;
                color: #17a2b8;
            }

            /* Table responsive */
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        </style>
    @endpush

    <div class="main-content">
        <div class="main-content-inner">
            <div class="page-content">

                <div class="report-title">Incentive Audit Approval List</div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <div class="filter-card">
                        <form method="GET" action="{{ route('incentive.allocations.auditList') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="filter-label">Unit</div>
                                    <select name="unit_id" class="filter-select" id="unit_id">
                                        <option value="">All Units</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->hr_unit_id }}"
                                                {{ request('unit_id') == $unit->hr_unit_id ? 'selected' : '' }}>
                                                {{ $unit->hr_unit_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <div class="filter-label">Floor</div>
                                    <select name="floor_id" class="filter-select" id="floor_id">
                                        <option value="">All Floors</option>
                                        @if (request('unit_id') && isset($floors) && count($floors) > 0)
                                            @foreach ($floors as $floor)
                                                <option value="{{ $floor->hr_floor_id }}"
                                                    {{ request('floor_id') == $floor->hr_floor_id ? 'selected' : '' }}>
                                                    {{ $floor->hr_floor_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3" style="position: relative;">
                                    <div class="filter-label">Line</div>
                                    <select name="line_id" class="filter-select" id="line_id">
                                        <option value="">All Lines</option>
                                        @foreach ($lines as $line)
                                            <option value="{{ $line->hr_line_id }}"
                                                {{ request('line_id') == $line->hr_line_id ? 'selected' : '' }}>
                                                {{ $line->hr_line_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="line-loading" id="lineLoading">
                                        <i class="fa fa-spinner fa-spin"></i> Loading...
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="filter-label">Shift</div>
                                    <select name="shift" class="filter-select">
                                        <option value="">All Shifts</option>
                                        <option value="1" {{ request('shift') == '1' ? 'selected' : '' }}>Day</option>
                                        <option value="2" {{ request('shift') == '2' ? 'selected' : '' }}>Night
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <div class="filter-label">Bill Date From</div>
                                    <input type="date" name="bill_date_from" class="filter-input"
                                        value="{{ request('bill_date_from') }}">
                                </div>

                                <div class="col-md-2">
                                    <div class="filter-label">Bill Date To</div>
                                    <input type="date" name="bill_date_to" class="filter-input"
                                        value="{{ request('bill_date_to') }}">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12 text-right">
                                    <button type="submit" class="btn-filter" id="filterSubmitBtn">
                                        <i class="fa fa-search"></i> Filter
                                    </button>
                                    <a href="{{ route('incentive.allocations.auditList') }}" class="btn-reset">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="incentiveListTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Unit Name</th>
                                <th>Shift</th>
                                <th>Line ID</th>
                                <th>Bill Date</th>
                                <th>Total Employees</th>
                                <th>Dates</th>
                                <th>Total Amount</th>
                                <th>Buyer</th>
                                <th>Stage Status</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lists as $index => $list)
                                <tr>
                                    <td>{{ $lists->firstItem() + $index }}</td>
                                    <td>{{ $list->unit_name ?? 'N/A' }}</td>
                                    <td>{{ $list->shift == 2 ? 'Night' : 'Day' }}</td>
                                    <td>{{ $list->hr_line_name ?? 'N/A' }}</td>
                                    <td>
                                        @if (isset($list->bill_date) && $list->bill_date)
                                            {{ \Carbon\Carbon::parse($list->bill_date)->format('M d, Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{ $list->total_employee ?? 0 }}
                                    </td>
                                    <td>
                                        {{ $list->dates ?? 0 }}
                                    </td>
                                    <td>
                                        @if (isset($list->total_amount) && $list->total_amount)
                                            ৳ {{ number_format($list->total_amount, 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $list->buyers ?? '-' }}</td>
                                    <td>
                                        @if ($list->is_hr_confirm && $list->is_hr_confirm != 'pending')
                                            <span class="status-badge status-{{ $list->is_hr_confirm ?? 'pending' }}">
                                                HR: {{ ucfirst($list->is_hr_confirm ?? 'pending') }}
                                            </span>
                                            <br>
                                            <span class="status-badge status-{{ $list->is_audit_confirm ?? 'pending' }}">
                                                Audit: {{ ucfirst($list->is_audit_confirm ?? 'pending') }}
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">Not Started</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (isset($list->created_at) && $list->created_at)
                                            {{ \Carbon\Carbon::parse($list->created_at)->format('M d, Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn-view view-allocation"
                                            data-id="{{ $list->id }}" data-unit="{{ $list->unit_name }}"
                                            data-line="{{ $list->hr_line_name }}" data-bill-date="{{ $list->bill_date }}">
                                            <i class="fa fa-eye"></i> View
                                        </button>
                                        {{-- edit option --}}
                                        @if (
                                            (auth()->user()->id == $list->created_by && $list->is_hr_confirm != 'confirmed') ||
                                                auth()->user()->hasRole('Super Admin'))
                                            <a href="{{ route('employee.allocations.edit', $list->id) }}"
                                                class="btn-view-1" style="background: #ffc107; color: #000;">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                        @endif
                                        @if ((auth()->user()->id == 458 && $list->is_hr_confirm != 'confirmed') || auth()->user()->hasRole('Super Admin'))
                                            <a href="javascript:void(0);" class="btn-view-1 delete-allocation"
                                                style="background: #d34141; color: #fff;" data-id="{{ $list->id }}">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        @endif
                                        <button type="button" class="btn-stage manage-stage" data-id="{{ $list->id }}"
                                            data-unit="{{ $list->unit_name }}" data-line="{{ $list->hr_line_name }}"
                                            data-stage-data="{{ $list->is_hr_confirm
                                                ? json_encode([
                                                    'is_hr_confirm' => $list->is_hr_confirm,
                                                    'hr_confirm_comment' => $list->hr_confirm_comment,
                                                    'hr_confirm_date' => $list->hr_confirm_date,
                                                    'is_audit_confirm' => $list->is_audit_confirm,
                                                    'audit_confirm_comment' => $list->audit_confirm_comment,
                                                    'audit_confirm_date' => $list->audit_confirm_date,
                                                ])
                                                : '{}' }}">
                                            <i class="fa fa-cog"></i> Stage
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12">
                                        <div class="empty-state">
                                            <i class="fa fa-inbox"></i>
                                            <h4>No Data Found</h4>
                                            <p>No incentive allocations match your filter criteria.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($lists->count() > 0)
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $lists->firstItem() }} to {{ $lists->lastItem() }} of {{ $lists->total() }}
                            entries
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <!-- Per Page Selector -->
                            <div class="per-page-selector">
                                <span>Show:</span>
                                <select id="perPage" onchange="changePerPage(this.value)">
                                    <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20
                                    </option>
                                    <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                <span>per page</span>
                            </div>

                            <!-- Pagination Links -->
                            <div class="pagination-links">
                                {{ $lists->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <!-- View Options Modal -->
    <div class="modal fade" id="viewOptionsModal" tabindex="-1" role="dialog" aria-labelledby="viewOptionsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%); color: white;">
                    <h5 class="modal-title" id="viewOptionsModalLabel">Select View Type</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <strong>Allocation Information:</strong>
                        <span id="modalAllocationInfo"></span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="view-option-card" id="viewSummaryOption">
                                <i class="fa fa-file-text-o"></i>
                                <h4>Bill View</h4>
                                <p>View consolidated bill of incentive allocation with grouped data and totals</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="view-option-card" id="viewSheetOption">
                                <i class="fa fa-table"></i>
                                <h4>Sheet View</h4>
                                <p>View detailed sheet with all employee-wise incentive breakdown</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stage History Modal -->
    <div class="modal fade" id="stageHistoryModal" tabindex="-1" role="dialog"
        aria-labelledby="stageHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%); color: white;">
                    <h5 class="modal-title" id="stageHistoryModalLabel">Manage Stage History</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="stageHistoryForm">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="line_incentive_list_id" id="line_incentive_list_id">

                        <div class="alert alert-info">
                            <strong>Allocation Info:</strong>
                            <span id="allocationInfo"></span>
                        </div>

                        <!-- HR Confirmation Section -->
                        @if (auth()->user()->can('Incentive Bonus HR Approver'))
                            <div class="stage-history-section" id="hrSection">
                                <h6>HR Confirmation</h6>
                                <div class="form-group">
                                    <label for="is_hr_confirm">HR Status</label>
                                    <select class="form-control" name="is_hr_confirm" id="is_hr_confirm">
                                        <option value="pending">Pending</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="hr_confirm_comment">HR Comment</label>
                                    <textarea class="form-control" name="hr_confirm_comment" id="hr_confirm_comment" rows="3"
                                        placeholder="Enter HR comments..."></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="hr_confirm_date">HR Confirmation Date</label>
                                    <input type="date" class="form-control" name="hr_confirm_date"
                                        id="hr_confirm_date" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        @endcan

                        @if (auth()->user()->can('Incentive Bonus Audit Approver'))
                            <!-- Audit Confirmation Section -->
                            <div class="stage-history-section" id="auditSection">
                                <h6>Audit Confirmation</h6>
                                <div class="form-group">
                                    <label for="is_audit_confirm">Audit Status</label>
                                    <select class="form-control" name="is_audit_confirm" id="is_audit_confirm">
                                        <option value="pending">Pending</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="audit_confirm_comment">Audit Comment</label>
                                    <textarea class="form-control" name="audit_confirm_comment" id="audit_confirm_comment" rows="3"
                                        placeholder="Enter audit comments..."></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="audit_confirm_date">Audit Confirmation Date</label>
                                    <input type="date" class="form-control" name="audit_confirm_date"
                                        id="audit_confirm_date" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        @endcan

                        <!-- Existing Stage History Display -->
                        <div id="existingStageHistory" style="display: none;">
                            <h6>Current Stage Status</h6>
                            <div class="row">
                                @if (auth()->user()->can('Incentive Bonus HR Approver'))
                                    <div class="col-md-6">
                                        <strong>HR Status:</strong>
                                        <span id="currentHrStatus" class="status-badge status-pending"></span>
                                        <br>
                                        <strong>HR Date:</strong> <span id="currentHrDate"></span>
                                        <br>
                                        <strong>HR Comment:</strong> <span id="currentHrComment"></span>
                                    </div>
                                @endcan
                                @if (auth()->user()->can('Incentive Bonus Audit Approver'))
                                    <div class="col-md-6">
                                        <strong>Audit Status:</strong>
                                        <span id="currentAuditStatus"
                                            class="status-badge status-pending"></span>
                                        <br>
                                        <strong>Audit Date:</strong> <span id="currentAuditDate"></span>
                                        <br>
                                        <strong>Audit Comment:</strong> <span id="currentAuditComment"></span>
                                    </div>
                                @endcan
                    </div>
                </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save Stage History</button>
    </div>
</form>
</div>
</div>
</div>

@push('js')
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Function to load floors based on unit selection
        function loadFloors(unitId, selectedFloorId) {
            var floorSelect = $('#floor_id');
            var floorLoading = $('#floorLoading');
            
            if (unitId) {
                floorSelect.html('<option value="">Loading...</option>');
                floorSelect.prop('disabled', true);
                floorLoading.show();

                $.ajax({
                    url: "{{ route('get.floors') }}",
                    type: "GET",
                    data: { unit_id: unitId },
                    dataType: 'json',
                    success: function(response) {
                        floorSelect.html('<option value="">All Floors</option>');
                        
                        if (response && response.length > 0) {
                            $.each(response, function(index, floor) {
                                var selected = (selectedFloorId && selectedFloorId == floor.hr_floor_id) ? 'selected' : '';
                                floorSelect.append('<option value="' + floor.hr_floor_id + '" ' + selected + '>' + floor.hr_floor_name + '</option>');
                            });
                            floorSelect.prop('disabled', false);
                        } else {
                            floorSelect.append('<option value="">No floors found</option>');
                            floorSelect.prop('disabled', true);
                        }
                        
                        floorLoading.hide();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading floors:', error);
                        floorSelect.html('<option value="">Error loading floors</option>');
                        floorSelect.prop('disabled', false);
                        floorLoading.hide();
                        showToast('error', 'Failed to load floors. Please try again.');
                    }
                });
            } else {
                floorSelect.html('<option value="">All Floors</option>');
                floorSelect.prop('disabled', false);
            }
        }

        // Function to load lines based on unit and floor selection
        function loadLines(unitId, floorId, selectedLineId) {
            var lineSelect = $('#line_id');
            var lineLoading = $('#lineLoading');
            
            lineSelect.html('<option value="">Loading...</option>');
            lineSelect.prop('disabled', true);
            lineLoading.show();

            $.ajax({
                url: "{{ route('get.lines') }}",
                type: "GET",
                data: { 
                    unit_id: unitId,
                    floor_id: floorId 
                },
                dataType: 'json',
                success: function(response) {
                    lineSelect.html('<option value="">All Lines</option>');
                    
                    if (response && response.length > 0) {
                        $.each(response, function(index, line) {
                            var selected = (selectedLineId && selectedLineId == line.id) ? 'selected' : '';
                            lineSelect.append('<option value="' + line.id + '" ' + selected + '>' + line.name + '</option>');
                        });
                        lineSelect.prop('disabled', false);
                    } else {
                        lineSelect.append('<option value="">No lines found</option>');
                        lineSelect.prop('disabled', true);
                    }
                    
                    lineLoading.hide();
                },
                error: function(xhr, status, error) {
                    console.error('Error loading lines:', error);
                    lineSelect.html('<option value="">Error loading lines</option>');
                    lineSelect.prop('disabled', false);
                    lineLoading.hide();
                    showToast('error', 'Failed to load lines. Please try again.');
                }
            });
        }

        // Unit change event - Load floors and lines
        $('#unit_id').on('change', function() {
            var unitId = $(this).val();
            var selectedFloorId = $('#floor_id').val();
            var selectedLineId = $('#line_id').val();
            
            // Reset floor and line selects
            $('#floor_id').html('<option value="">All Floors</option>').prop('disabled', false);
            $('#line_id').html('<option value="">All Lines</option>').prop('disabled', false);
            
            if (unitId) {
                // Load floors for selected unit
                loadFloors(unitId, null);
                // Load lines for selected unit (without floor filter initially)
                loadLines(unitId, null, null);
            } else {
                // If no unit selected, load all lines
                loadLines(null, null, null);
                $('#floor_id').html('<option value="">All Floors</option>');
            }
        });

        // Floor change event - Load lines based on selected floor
        $('#floor_id').on('change', function() {
            var floorId = $(this).val();
            var unitId = $('#unit_id').val();
            var selectedLineId = $('#line_id').val();
            
            if (unitId) {
                // Load lines filtered by unit and floor
                loadLines(unitId, floorId, selectedLineId);
            } else if (floorId) {
                // If no unit selected but floor is selected, show message
                $('#line_id').html('<option value="">Please select a unit first</option>').prop('disabled', true);
                showToast('warning', 'Please select a unit first to filter lines by floor');
            }
        });

        // Initial load on page ready
        var initialUnitId = $('#unit_id').val();
        var initialFloorId = '{{ request('floor_id') }}';
        var initialLineId = '{{ request('line_id') }}';
        
        if (initialUnitId) {
            loadFloors(initialUnitId, initialFloorId);
            loadLines(initialUnitId, initialFloorId, initialLineId);
        } else {
            // Load all lines if no unit selected
            loadLines(null, null, initialLineId);
        }

        // Form submission
        $('#filterForm').on('submit', function(e) {
            // All fields are optional, allow submission
            return true;
        });

        // View button click - Show options modal
        $(document).on('click', '.view-allocation', function() {
            selectedAllocationId = $(this).data('id');
            selectedUnitName = $(this).data('unit');
            selectedLineName = $(this).data('line');
            const billDate = $(this).data('bill-date');

            $('#modalAllocationInfo').text(selectedUnitName + ' - Line: ' + selectedLineName +
                (billDate ? ' | Bill Date: ' + billDate : ''));

            $('#viewOptionsModal').modal('show');
        });

        // Summary View Option Click
        $('#viewSummaryOption').on('click', function() {
            if (selectedAllocationId) {
                window.location.href = "{{ url('/incentive-allocation/view') }}/" + selectedAllocationId;
            }
            $('#viewOptionsModal').modal('hide');
        });

        // Sheet View Option Click
        $('#viewSheetOption').on('click', function() {
            if (selectedAllocationId) {
                window.location.href = "{{ url('/hr/payroll/incentive-allocations-sheet') }}/" + selectedAllocationId;
            }
            $('#viewOptionsModal').modal('hide');
        });

        // Delete allocation with confirmation
        $(document).on('click', '.delete-allocation', function(e) {
            e.preventDefault();
            const allocationId = $(this).data('id');
            const row = $(this).closest('tr');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: "{{ route('employee.allocations.delete', '') }}/" + allocationId,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                row.fadeOut(500, function() {
                                    $(this).remove();
                                    if ($('#incentiveListTable tbody tr:visible').length === 0) {
                                        location.reload();
                                    }
                                });
                                return response;
                            } else {
                                throw new Error(response.message || 'Failed to delete allocation');
                            }
                        },
                        error: function(xhr) {
                            let errorMsg = 'An error occurred while deleting the allocation.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            throw new Error(errorMsg);
                        }
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: result.value.message || 'The incentive allocation has been deleted successfully.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        });

        // Stage History Modal functionality
        $(document).on('click', '.manage-stage', function() {
            const allocationId = $(this).data('id');
            const unitName = $(this).data('unit');
            const lineName = $(this).data('line');
            const stageData = $(this).data('stage-data');

            $('#line_incentive_list_id').val(allocationId);
            $('#allocationInfo').text(unitName + ' - ' + 'Line - ' + lineName);

            $('#stageHistoryForm')[0].reset();
            $('#hr_confirm_date').val('{{ date('Y-m-d') }}');
            $('#audit_confirm_date').val('{{ date('Y-m-d') }}');

            $('#hrSection .alert, #auditSection .alert').remove();

            if (stageData && Object.keys(stageData).length > 0) {
                $('#is_hr_confirm').val(stageData.is_hr_confirm || 'pending').trigger('change');
                $('#hr_confirm_comment').val(stageData.hr_confirm_comment || '');
                $('#hr_confirm_date').val(stageData.hr_confirm_date || '{{ date('Y-m-d') }}');

                $('#is_audit_confirm').val(stageData.is_audit_confirm || 'pending').trigger('change');
                $('#audit_confirm_comment').val(stageData.audit_confirm_comment || '');
                $('#audit_confirm_date').val(stageData.audit_confirm_date || '{{ date('Y-m-d') }}');

                $('#currentHrStatus').text(stageData.is_hr_confirm || 'pending')
                    .removeClass().addClass('status-badge status-' + (stageData.is_hr_confirm || 'pending'));
                $('#currentHrDate').text(stageData.hr_confirm_date || 'Not set');
                $('#currentHrComment').text(stageData.hr_confirm_comment || 'No comment');

                $('#currentAuditStatus').text(stageData.is_audit_confirm || 'pending')
                    .removeClass().addClass('status-badge status-' + (stageData.is_audit_confirm || 'pending'));
                $('#currentAuditDate').text(stageData.audit_confirm_date || 'Not set');
                $('#currentAuditComment').text(stageData.audit_confirm_comment || 'No comment');

                $('#existingStageHistory').show();
                checkPermissions(stageData);
            } else {
                $('#existingStageHistory').hide();
                @can('Incentive Bonus Audit Approver')
                    $('#auditSection').addClass('disabled-section');
                    $('#is_audit_confirm').prop('disabled', true);
                    $('#auditSection').prepend('<div class="alert alert-warning">Please wait for HR confirmation before proceeding with audit.</div>');
                @endcan
            }

            $('#stageHistoryModal').modal('show');
        });

        // Function to check permissions and enable/disable sections
        function checkPermissions(stageData) {
            const hasHrConfirm = stageData.is_hr_confirm && stageData.is_hr_confirm !== 'pending';
            const isHrRejected = stageData.is_hr_confirm === 'rejected';

            @can('Incentive Bonus Audit Approver')
                if (!hasHrConfirm || isHrRejected) {
                    $('#auditSection').addClass('disabled-section');
                    $('#is_audit_confirm').prop('disabled', true);
                    if (!hasHrConfirm) {
                        $('#auditSection').prepend('<div class="alert alert-warning">Please wait for HR confirmation before proceeding with audit.</div>');
                    } else if (isHrRejected) {
                        $('#auditSection').prepend('<div class="alert alert-danger">HR has rejected this allocation. Audit confirmation is not available.</div>');
                    }
                } else {
                    $('#auditSection').removeClass('disabled-section');
                    $('#is_audit_confirm').prop('disabled', false);
                }
            @endcan

            @can('Incentive Bonus HR Approver')
                if (hasHrConfirm) {
                    $('#hrSection').prepend('<div class="alert alert-info">HR confirmation already completed.</div>');
                }
            @endcan
        }

        // Form submission for stage history
        $('#stageHistoryForm').on('submit', function(e) {
            e.preventDefault();

            const formData = $(this).serialize();
            const submitBtn = $(this).find('button[type="submit"]');

            @can('Incentive Bonus Audit Approver')
                const hrStatus = $('#is_hr_confirm').val();
                const auditStatus = $('#is_audit_confirm').val();

                if ((hrStatus === 'pending' || hrStatus === 'rejected') && auditStatus !== 'pending') {
                    showToast('error', 'HR must confirm the allocation before Audit can proceed.');
                    return false;
                }
            @endcan

            submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                url: "{{ route('hr.save-stage-history') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    showToast('success', response.message);
                    $('#stageHistoryModal').modal('hide');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred while saving stage history.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showToast('error', errorMessage);
                    submitBtn.prop('disabled', false).html('Save Stage History');
                }
            });
        });

        // HR status change event
        $('#is_hr_confirm').on('change', function() {
            const hrStatus = $(this).val();

            @can('Incentive Bonus Audit Approver')
                if (hrStatus === 'confirmed') {
                    $('#auditSection').removeClass('disabled-section');
                    $('#is_audit_confirm').prop('disabled', false);
                    $('#auditSection .alert').remove();
                } else if (hrStatus === 'rejected' || hrStatus === 'pending') {
                    $('#auditSection').addClass('disabled-section');
                    $('#is_audit_confirm').prop('disabled', true);
                    $('#auditSection .alert').remove();

                    if (hrStatus === 'rejected') {
                        $('#auditSection').prepend('<div class="alert alert-danger">HR has rejected this allocation. Audit confirmation is not available.</div>');
                    } else {
                        $('#auditSection').prepend('<div class="alert alert-warning">Please wait for HR confirmation before proceeding with audit.</div>');
                    }
                }
            @endcan
        });

        // SweetAlert toast function
        function showToast(type, message) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: type,
                title: message
            });
        }
    });

    // Per page change function
    function changePerPage(value) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('per_page', value);
        urlParams.set('page', 1);
        window.location.href = window.location.pathname + '?' + urlParams.toString();
    }
</script>
@endpush
@endsection
