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
  }

  .btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }
</style>
@endpush

<div class="main-content">
  <div class="main-content-inner">
    <div class="page-content">

      <div class="report-title">Incentive Allocations List</div>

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
              <th>Created At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($lists as $index => $list)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $list->unit_name ?? 'N/A' }}</td>
                <td>{{ $list->shift ==  2 ? 'Night' : 'Day' }}</td>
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
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="10">
                <div class="empty-state">
                  <i class="fa fa-inbox"></i>
                  <h4>No Data Found</h4>
                  <p>No incentive allocations have been created yet.</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($lists->count() > 0)
      <div class="row mt-3">
        <div class="col-md-6">
          <div class="dataTables_info">
            Showing {{ $lists->count() }} entries
          </div>
        </div>
      </div>
      @endif

    </div>
  </div>
</div>

@push('js')
<script>
$(document).ready(function () {
  // View button functionality
  $(document).on('click', '.view-allocation', function() {
    const allocationId = $(this).data('id');
    const unitName = $(this).data('unit');
    const lineName = $(this).data('line');
    const billDate = $(this).data('bill-date');

    // Redirect to view page with allocation ID
    window.location.href = "{{ url('/incentive-allocation/view') }}/" + allocationId;
  });
});
</script>
@endpush
@endsection