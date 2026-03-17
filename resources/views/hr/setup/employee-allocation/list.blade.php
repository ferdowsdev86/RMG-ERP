@extends('hr.layout')
@section('title', 'Incentive Allocations List')

@section('main-content')
@push('css')
<style>
  .report-title {
    font-weight:bold;
    font-size:1.5rem;
    color:#343a40;
    text-align:left;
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .filter-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    font-size: 0.9rem;
  }

  .filter-select, .filter-input {
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 8px 12px;
    width: 100%;
    transition: all 0.3s;
  }

  .filter-select:focus, .filter-input:focus {
    border-color: #17a2b8;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
  }

  .btn-filter {
    background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
    font-weight: 600;
  }

  .btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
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
    width:100%;
    table-layout:auto;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  table#incentiveListTable th,
  table#incentiveListTable td {
    text-align:center;
    vertical-align:middle;
    padding: 12px 8px;
  }

  table#incentiveListTable thead {
    background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
    color:#fff;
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
    padding: 6px 12px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s;
    margin: 2px;
  }

  .btn-view:hover, .btn-stage:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }

  .status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: bold;
    display: inline-block;
    margin: 2px;
  }

  .status-pending { background-color: #fff3cd; color: #856404; }
  .status-confirmed { background-color: #d1edff; color: #004085; }
  .status-rejected { background-color: #f8d7da; color: #721c24; }

  .pagination-wrapper {
    margin-top: 20px;
    display: flex;
    justify-content: flex-end;
  }

  .pagination-info {
    margin-top: 10px;
    color: #6c757d;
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
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
</style>
@endpush

<div class="main-content">
  <div class="main-content-inner">
    <div class="page-content">

      <div class="report-title">Incentive Allocations List</div>

      <!-- Filter Section -->
      <div class="filter-section">
        <div class="filter-card">
          <form method="GET" action="{{ route('incentive.allocations.list') }}" id="filterForm">
            <div class="row">
              <div class="col-md-3">
                <div class="filter-label">Unit</div>
                <select name="unit_id" class="filter-select" id="unit_id">
                  <option value="">All Units</option>
                  @foreach($units as $unit)
                    <option value="{{ $unit->hr_unit_id }}" {{ request('unit_id') == $unit->hr_unit_id ? 'selected' : '' }}>
                      {{ $unit->hr_unit_name }}
                    </option>
                  @endforeach
                </select>
              </div>
              
              <div class="col-md-3">
                <div class="filter-label">Line</div>
                <select name="line_id" class="filter-select" id="line_id">
                  <option value="">All Lines</option>
                  @foreach($lines as $line)
                    <option value="{{ $line->hr_line_id }}" {{ request('line_id') == $line->hr_line_id ? 'selected' : '' }}>
                      {{ $line->hr_line_name }}
                    </option>
                  @endforeach
                </select>
              </div>
              
              <div class="col-md-2">
                <div class="filter-label">Shift</div>
                <select name="shift" class="filter-select">
                  <option value="">All Shifts</option>
                  <option value="1" {{ request('shift') == '1' ? 'selected' : '' }}>Day</option>
                  <option value="2" {{ request('shift') == '2' ? 'selected' : '' }}>Night</option>
                </select>
              </div>
              
              <div class="col-md-2">
                <div class="filter-label">Bill Date From</div>
                <input type="date" name="bill_date_from" class="filter-input" value="{{ request('bill_date_from') }}">
              </div>
              
              <div class="col-md-2">
                <div class="filter-label">Bill Date To</div>
                <input type="date" name="bill_date_to" class="filter-input" value="{{ request('bill_date_to') }}">
              </div>
            </div>
            
            <div class="row mt-3">
              <div class="col-md-12 text-right">
                <button type="submit" class="btn-filter">
                  <i class="fa fa-search"></i> Filter
                </button>
                <a href="{{ route('incentive.allocations.list') }}" class="btn-reset">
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
                @if(isset($list->bill_date) && $list->bill_date)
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
                  @if(isset($list->total_amount) && $list->total_amount)
                    ৳ {{ number_format($list->total_amount, 2) }}
                  @else
                    -
                  @endif
              </td>
              <td>{{ $list->buyers ?? '-' }}</td>
              <td>
                @if($list->is_hr_confirm && $list->is_hr_confirm != 'pending')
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
                @if(isset($list->created_at) && $list->created_at)
                  {{ \Carbon\Carbon::parse($list->created_at)->format('M d, Y') }}
                @else
                  -
                @endif
              </td>
              <td>
                <button type="button" class="btn-view view-allocation"
                        data-id="{{ $list->id }}"
                        data-unit="{{ $list->unit_name }}"
                        data-line="{{ $list->hr_line_name }}"
                        data-bill-date="{{ $list->bill_date }}">
                  <i class="fa fa-eye"></i> View
                </button>
                {{-- edit option --}}
                <a href="{{ route('employee.allocations.edit', $list->id) }}" class="btn-view" style="background: #ffc107; color: #000;">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <button type="button" class="btn-stage manage-stage"
                        data-id="{{ $list->id }}"
                        data-unit="{{ $list->unit_name }}"
                        data-line="{{ $list->hr_line_name }}"
                        data-stage-data="{{ $list->is_hr_confirm ? json_encode([
                            'is_hr_confirm' => $list->is_hr_confirm,
                            'hr_confirm_comment' => $list->hr_confirm_comment,
                            'hr_confirm_date' => $list->hr_confirm_date,
                            'is_audit_confirm' => $list->is_audit_confirm,
                            'audit_confirm_comment' => $list->audit_confirm_comment,
                            'audit_confirm_date' => $list->audit_confirm_date,
                        ]) : '{}' }}">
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

      @if($lists->count() > 0)
      <div class="row">
        <div class="col-md-6 pagination-info">
          <div class="dataTables_info">
            Showing {{ $lists->firstItem() }} to {{ $lists->lastItem() }} of {{ $lists->total() }} entries
          </div>
        </div>
        <div class="col-md-6 pagination-wrapper">
          {{ $lists->links() }}
        </div>
      </div>
      @endif

    </div>
  </div>
</div>

<!-- View Options Modal -->
<div class="modal fade" id="viewOptionsModal" tabindex="-1" role="dialog" aria-labelledby="viewOptionsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%); color: white;">
        <h5 class="modal-title" id="viewOptionsModalLabel">Select View Type</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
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
              <h4>Summary View</h4>
              <p>View consolidated summary of incentive allocation with grouped data and totals</p>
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
<div class="modal fade" id="stageHistoryModal" tabindex="-1" role="dialog" aria-labelledby="stageHistoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%); color: white;">
        <h5 class="modal-title" id="stageHistoryModalLabel">Manage Stage History</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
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
          @if(auth()->user()->can("Incentive Bonus HR Approver"))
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
              <textarea class="form-control" name="hr_confirm_comment" id="hr_confirm_comment" rows="3" placeholder="Enter HR comments..."></textarea>
            </div>
            <div class="form-group">
              <label for="hr_confirm_date">HR Confirmation Date</label>
              <input type="date" class="form-control" name="hr_confirm_date" id="hr_confirm_date" value="{{ date('Y-m-d') }}">
            </div>
          </div>
          @endcan

          @if(auth()->user()->can("Incentive Bonus Audit Approver"))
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
              <textarea class="form-control" name="audit_confirm_comment" id="audit_confirm_comment" rows="3" placeholder="Enter audit comments..."></textarea>
            </div>
            <div class="form-group">
              <label for="audit_confirm_date">Audit Confirmation Date</label>
              <input type="date" class="form-control" name="audit_confirm_date" id="audit_confirm_date" value="{{ date('Y-m-d') }}">
            </div>
          </div>
          @endcan

          <!-- Existing Stage History Display -->
          <div id="existingStageHistory" style="display: none;">
            <h6>Current Stage Status</h6>
            <div class="row">
              @if(auth()->user()->can("Incentive Bonus HR Approver"))
              <div class="col-md-6">
                <strong>HR Status:</strong>
                <span id="currentHrStatus" class="status-badge status-pending"></span>
                <br>
                <strong>HR Date:</strong> <span id="currentHrDate"></span>
                <br>
                <strong>HR Comment:</strong> <span id="currentHrComment"></span>
              </div>
              @endcan
               @if(auth()->user()->can("Incentive Bonus Audit Approver"))
              <div class="col-md-6">
                <strong>Audit Status:</strong>
                <span id="currentAuditStatus" class="status-badge status-pending"></span>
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
$(document).ready(function () {
  // Dynamic line loading based on unit selection
  $('#unit_id').on('change', function() {
    var unitId = $(this).val();
    var lineSelect = $('#line_id');
    
    if (unitId) {
      $.ajax({
        url: "{{ route('get.lines') }}",
        type: "GET",
        data: { unit_id: unitId },
        success: function(response) {
          lineSelect.empty();
          lineSelect.append('<option value="">All Lines</option>');
          
          $.each(response, function(key, line) {
            lineSelect.append('<option value="' + line.id + '">' + line.name + '</option>');
          });
          
          // Restore selected line if exists in request
          var selectedLine = "{{ request('line_id') }}";
          if (selectedLine) {
            lineSelect.val(selectedLine);
          }
        }
      });
    } else {
      // Load all lines if no unit selected
      $.ajax({
        url: "{{ route('get.lines') }}",
        type: "GET",
        data: {},
        success: function(response) {
          lineSelect.empty();
          lineSelect.append('<option value="">All Lines</option>');
          
          $.each(response, function(key, line) {
            lineSelect.append('<option value="' + line.id + '">' + line.name + '</option>');
          });
          
          // Restore selected line if exists in request
          var selectedLine = "{{ request('line_id') }}";
          if (selectedLine) {
            lineSelect.val(selectedLine);
          }
        }
      });
    }
  });

  let selectedAllocationId = null;
  let selectedUnitName = null;
  let selectedLineName = null;

  // View button click - Show options modal
  $(document).on('click', '.view-allocation', function() {
    selectedAllocationId = $(this).data('id');
    selectedUnitName = $(this).data('unit');
    selectedLineName = $(this).data('line');
    const billDate = $(this).data('bill-date');

    // Set allocation info in modal
    $('#modalAllocationInfo').text(selectedUnitName + ' - Line: ' + selectedLineName + 
                                   (billDate ? ' | Bill Date: ' + billDate : ''));

    // Show the view options modal
    $('#viewOptionsModal').modal('show');
  });

  // Summary View Option Click
  $('#viewSummaryOption').on('click', function() {
    if (selectedAllocationId) {
      // Redirect to summary view
      window.location.href = "{{ url('/incentive-allocation/view') }}/" + selectedAllocationId;
    }
    $('#viewOptionsModal').modal('hide');
  });

  // Sheet View Option Click
  $('#viewSheetOption').on('click', function() {
    if (selectedAllocationId) {
      // Redirect to sheet view
      window.location.href = "{{ url('/hr/payroll/incentive-allocations-sheet') }}/" + selectedAllocationId;
    }
    $('#viewOptionsModal').modal('hide');
  });

  // Function to check permissions and enable/disable sections
  function checkPermissions(stageData) {
    const hasHrConfirm = stageData.is_hr_confirm && stageData.is_hr_confirm !== 'pending';
    const isHrRejected = stageData.is_hr_confirm === 'rejected';

    // If user has audit permission but HR hasn't confirmed yet, disable audit section
    @can("Incentive Bonus Audit Approver")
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

    // If user has HR permission and HR is already confirmed, show info
    @can("Incentive Bonus HR Approver")
    if (hasHrConfirm) {
      $('#hrSection').prepend('<div class="alert alert-info">HR confirmation already completed.</div>');
    }
    @endcan
  }

  // Stage History Modal functionality
  $(document).on('click', '.manage-stage', function() {
    const allocationId = $(this).data('id');
    const unitName = $(this).data('unit');
    const lineName = $(this).data('line');
    const stageData = $(this).data('stage-data');

    // Set allocation info
    $('#line_incentive_list_id').val(allocationId);
    $('#allocationInfo').text(unitName + ' - ' + 'Line - '+ lineName);

    // Reset form and set default dates
    $('#stageHistoryForm')[0].reset();
    $('#hr_confirm_date').val('{{ date('Y-m-d') }}');
    $('#audit_confirm_date').val('{{ date('Y-m-d') }}');

    // Remove any existing alerts
    $('#hrSection .alert, #auditSection .alert').remove();

    // Populate existing data if available
    if (stageData && Object.keys(stageData).length > 0) {
      // Set select values and ensure they are selected
      $('#is_hr_confirm').val(stageData.is_hr_confirm || 'pending').trigger('change');
      $('#hr_confirm_comment').val(stageData.hr_confirm_comment || '');
      $('#hr_confirm_date').val(stageData.hr_confirm_date || '{{ date('Y-m-d') }}');

      $('#is_audit_confirm').val(stageData.is_audit_confirm || 'pending').trigger('change');
      $('#audit_confirm_comment').val(stageData.audit_confirm_comment || '');
      $('#audit_confirm_date').val(stageData.audit_confirm_date || '{{ date('Y-m-d') }}');

      // Show existing stage history
      $('#currentHrStatus').text(stageData.is_hr_confirm || 'pending')
                          .removeClass().addClass('status-badge status-' + (stageData.is_hr_confirm || 'pending'));
      $('#currentHrDate').text(stageData.hr_confirm_date || 'Not set');
      $('#currentHrComment').text(stageData.hr_confirm_comment || 'No comment');

      $('#currentAuditStatus').text(stageData.is_audit_confirm || 'pending')
                             .removeClass().addClass('status-badge status-' + (stageData.is_audit_confirm || 'pending'));
      $('#currentAuditDate').text(stageData.audit_confirm_date || 'Not set');
      $('#currentAuditComment').text(stageData.audit_confirm_comment || 'No comment');

      $('#existingStageHistory').show();

      // Check permissions and enable/disable sections based on workflow
      checkPermissions(stageData);
    } else {
      $('#existingStageHistory').hide();

      // For new allocations, disable audit section until HR confirms
      @can("Incentive Bonus Audit Approver")
      $('#auditSection').addClass('disabled-section');
      $('#is_audit_confirm').prop('disabled', true);
      $('#auditSection').prepend('<div class="alert alert-warning">Please wait for HR confirmation before proceeding with audit.</div>');
      @endcan
    }

    $('#stageHistoryModal').modal('show');
  });

  // Form submission
  $('#stageHistoryForm').on('submit', function(e) {
    e.preventDefault();

    const formData = $(this).serialize();
    const submitBtn = $(this).find('button[type="submit"]');

    // Validate HR confirmation before allowing audit confirmation
    @can("Incentive Bonus Audit Approver")
    const hrStatus = $('#is_hr_confirm').val();
    const auditStatus = $('#is_audit_confirm').val();

    if ((hrStatus === 'pending' || hrStatus === 'rejected') && auditStatus !== 'pending') {
      showToast('error', 'HR must confirm the allocation before Audit can proceed.');
      return false;
    }
    @endcan

    // Disable submit button and show loading
    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

    $.ajax({
      url: "{{ route('hr.save-stage-history') }}",
      type: "POST",
      data: formData,
      success: function(response) {
        showToast('success', response.message);
        $('#stageHistoryModal').modal('hide');

        // Reload page to reflect changes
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

    @can("Incentive Bonus Audit Approver")
    if (hrStatus === 'confirmed') {
      // Enable audit section when HR confirms
      $('#auditSection').removeClass('disabled-section');
      $('#is_audit_confirm').prop('disabled', false);
      $('#auditSection .alert').remove();
    } else if (hrStatus === 'rejected' || hrStatus === 'pending') {
      // Disable audit section when HR rejects or is pending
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

  // Alternative method for larger notifications
  function showAlert(type, message) {
    Swal.fire({
      icon: type,
      title: type === 'success' ? 'Success!' : 'Error!',
      text: message,
      confirmButtonColor: type === 'success' ? '#28a745' : '#dc3545',
      timer: type === 'success' ? 2000 : 3000,
      showConfirmButton: false
    });
  }
});
</script>
@endpush
@endsection