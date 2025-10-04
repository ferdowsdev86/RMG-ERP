@extends('hr.layout')
@section('title', 'Employee Allocation')

@section('main-content')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}" />
<style>
  .spinner { display:none; text-align:center; padding:20px; }
  .spinner i { font-size:24px; color:#089bab; }
  .modal-body { max-height:70vh; overflow-y:auto; }

  .inline-form-group { display:flex; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:15px; }
  .inline-form-group label { min-width:120px; font-weight:600; }
  select.form-control, input.form-control { min-width:180px; }

  /* Report title & info section */
  .report-title { font-weight:bold; font-size:1.5rem; color:#343a40; text-align:center; margin-bottom:10px; }
  .report-info { 
      background:#f8f9fa; padding:10px 15px; border-radius:5px; margin-bottom:15px; 
      border-left:4px solid #089bab; display:flex; justify-content:space-between; font-weight:500; 
  }
  #efficiency-details .eff-block { display:block; padding:3px 6px; border:1px solid #089bab; border-radius:4px; margin-bottom:3px; }

  /* Table styling */
  table#allocationTable { width:100%; table-layout:auto; }
  table#allocationTable th, table#allocationTable td { text-align:center; vertical-align:middle; white-space:nowrap; }
  table#allocationTable thead { background:#089bab; color:#fff; }

  /* Spinner */
  .spinner { text-align:center; padding:15px; }
</style>
@endpush

<div class="main-content">
  <div class="main-content-inner">
    <div class="page-content"> 

      <!-- Selection Row -->
      <div class="page-content mx-3">
        <div class="row mb-4 p-3 border rounded" style="border-style: dotted;">
            <!-- Select Unit -->
            <div class="col-md-3">
                <div class="form-group">
                    <label for="global_unit">Select Unit</label>
                    <select id="global_unit" class="form-control required">
                        <option value="">- Select Unit -</option>
                        @foreach($units as $unit)
                        <option value="{{$unit->hr_unit_id}}">{{$unit->hr_unit_short_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Select Line -->
            <div class="col-md-3">
                <div class="form-group">
                    <label for="global_line">Select Line</label>
                    <select id="global_line" class="form-control required">
                        <option value="">- Select Line -</option>
                    </select>
                </div>
            </div>

            <!-- Select Dates -->
            <div class="col-md-3">
                <div class="form-group">
                    <label for="dates">Select Dates</label>
                    <input type="text" id="dates" class="form-control" placeholder="Select multiple dates">
                </div>
            </div>

            <!-- Sync Button -->
            <div class="col-md-2" style="margin-top:30px">
                <button type="button" id="syncBtn" class="btn btn-primary w-100">
                    <i class="las la-sync"></i>  Process
                </button>
            </div>
        </div>
      </div>

      <!-- Report Title & Info -->
      <div class="report-title">Production Incentive Bill</div>
      <div class="report-info">
        <div style="width:70%">
            <div>Line No: <span id="line_no_display">-</span></div>
            <div>Buyer Name: <span id="buyers">-</span></div>
            <div>Style No: <span id="style_nos">-</span></div>
            <div>Bill Period: <span id="bill_period_display">-</span></div>
        </div>
        <div id="efficiency-details"></div>
      </div>

      {{-- Spinner --}}
      <div class="spinner"><i class="fa fa-spinner fa-spin"></i> Loading...</div>

      <!-- Allocation Table -->
      <div class="table-responsive">
        <table id="allocationTable" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Trade</th>
              {{-- Dates will be dynamic --}}
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

    </div>
  </div>
</div>

@push('js')
<script src="{{ asset('assets/js/bootstrap-datepicker.min.js') }}"></script>
<script>
$(document).ready(function () {

  // Multiple date picker
  $('#dates').datepicker({
    multidate: true,
    format: 'yyyy-mm-dd',
    autoclose: false
  });

  // Load lines on unit change
  $('#global_unit').on('change', function() {
    let unit = $(this).val();
    if (!unit) {
      $('#global_line').html('<option value=""> - Select Line - </option>');
      return;
    }

    $.get("{{ route('get.lines') }}", { unit_id: unit }, function (lines) {
      let options = '<option value=""> - Select Line - </option>';
      lines.forEach(line => {
        options += `<option value="${line.id}">${line.name}</option>`;
      });
      $('#global_line').html(options);
    });
  });

  // Sync Data
  $('#syncBtn').on('click', function () {
      let unit = $('#global_unit').val();
      let line = $('#global_line').val();
      let dates = $('#dates').val();

      if (!unit || !line || !dates) {
          alert("Please select unit, line and dates");
          return;
      }

      $('.spinner').show();
      let selectedDates = dates.split(',');

      // Display selected Line
      let lineText = $('#global_line option:selected').text();
      $('#line_no_display').text(lineText);

      // Bill period like Aug(16,17,18) 2025
      let month = new Date(selectedDates[0]).toLocaleString('default', { month: 'short' });
      let dayList = selectedDates.map(d => new Date(d).getDate());
      let year = new Date(selectedDates[0]).getFullYear();
      $('#bill_period_display').text(`${month}(${dayList.join(',')}) ${year}`);

      // Reset table headers
      $('#allocationTable thead tr').html('<th class="bg-table-primary">Trade</th>');
      selectedDates.forEach(date => {
          $('#allocationTable thead tr').append(`<th>${date}</th>`);
      });
      $('#allocationTable thead tr').append(`
          <th>Total</th>
          <th>Rate</th>
          <th>Amount</th>
          <th>Remark</th>
      `);

      $('#allocationTable tbody').html('');

      // Fetch Trades
      $.get("{{ route('get.trades') }}", { unit_id: unit }, function (trades) {
          // Fetch Employee data
          $.get("{{ route('get.employees') }}", { unit_id: unit, line_id: line, dates: dates }, function (data) {
              
              let empData = {};
              data.employees.forEach(item => {
                  if(!empData[item.trade_id]) empData[item.trade_id] = {};
                  empData[item.trade_id][item.date] = parseInt(item.total_employees);
              });

              // Compute avgRate safely
              let avgRate = 0;

              // Clear previous efficiency details
              $('#efficiency-details').html('');

              if(data.efficiencyData && data.efficiencyData.length > 0){
                  let effHtml = '';
                  let totalRate = 0;

                  data.efficiencyData.forEach(eff => {
                      let date = eff.report_date;
                      let avgEff = parseFloat(eff.avg_efficiency).toFixed(2);
                      totalRate += parseFloat(eff.avg_efficiency);
                      effHtml += `<div class="eff-block"><strong>${date}:</strong> ${avgEff}%</div>`;
                  });

                  avgRate = (totalRate / data.efficiencyData.length).toFixed(2);

                  effHtml += `<div class="eff-block"><strong>Efficiency:</strong> ${avgRate}%</div>`;
                  $('#efficiency-details').html(effHtml);

                  $('#style_nos').html(data.efficiencyData[0].style_nos);
                  $('#buyers').html(data.efficiencyData[0].buyers);
              }

              trades.forEach(trade => {
                  let total = 0;
                  let row = `<tr><td>${trade.name}</td>`;

                  selectedDates.forEach(date => {
                      let count = 0;
                      if(empData[trade.id] && empData[trade.id][date]) count = empData[trade.id][date];
                      total += count;
                      row += `<td>${count}</td>`;
                  });

                  let amount = (total * avgRate).toFixed(2);

                  row += `
                      <td>${total}</td>
                      <td><input type="number" class="form-control rate" value="${avgRate}" name="rate[${trade.id}]"></td>
                      <td><input type="number" class="form-control amount" value="${amount}" name="amount[${trade.id}]" readonly></td>
                      <td><input type="text" class="form-control remark" name="remark[${trade.id}]"></td>
                  </tr>`;

                  $('#allocationTable tbody').append(row);
              });

              // Update amount if rate changes
              $(document).on('input', '.rate', function () {
                  let row = $(this).closest('tr');
                  let total = parseInt(row.find('td').eq(selectedDates.length + 1).text());
                  let rate = parseFloat($(this).val()) || 0;
                  row.find('.amount').val((total * rate).toFixed(2));
              });

              $('.spinner').hide();
          });
      });
  });

});
</script>
@endpush
@endsection
