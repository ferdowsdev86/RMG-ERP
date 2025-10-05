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

  /* Save button styling */
  .save-section {
    background: #e8f5e8;
    padding: 15px;
    border-radius: 5px;
    margin: 20px 0;
    border-left: 4px solid #28a745;
    text-align: center;
  }

  /* Employee count with edit icon */
  .employee-count-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .employee-count {
    font-weight: bold;
    font-size: 16px;
  }
  .edit-employee-btn {
    background: none;
    border: none;
    color: #089bab;
    cursor: pointer;
    font-size: 14px;
    padding: 2px 6px;
    border-radius: 3px;
    transition: all 0.3s;
  }
  .edit-employee-btn:hover {
    background: #089bab;
    color: white;
  }

  /* Employee list in modal */
  .employee-list-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    margin-bottom: 5px;
    background: #f8f9fa;
  }
  .employee-list-item:hover {
    background: #e9ecef;
  }
  .remove-employee-btn {
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 3px;
    padding: 2px 8px;
    cursor: pointer;
    font-size: 12px;
  }
  .remove-employee-btn:hover {
    background: #c82333;
  }

  /* Search section */
  .search-section {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    border-left: 4px solid #17a2b8;
  }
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

      <!-- Save Section -->
      <div class="save-section">
        <button type="button" id="saveBtn" class="btn btn-success btn-lg">
          <i class="fa fa-save"></i> Save Allocation
        </button>
        <p class="text-muted mt-2">Save the allocation data to database</p>
      </div>

    </div>
  </div>
</div>

<!-- Employee Management Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">
          <i class="fa fa-users"></i> Manage Employees - 
          <span id="modalTradeName"></span> - 
          <span id="modalDate"></span>
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <!-- Current Employees Section -->
        <div class="mb-4">
          <h6>Current Employees (<span id="currentEmployeeCount">0</span>)</h6>
          <div id="currentEmployeesList" class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
            <!-- Employee list will be populated here -->
          </div>
        </div>

        <!-- Search and Add Employees Section -->
        <div class="search-section">
          <h6>Search & Add Employees</h6>
          <div class="row">
            <div class="col-md-8">
              <input type="text" id="employeeSearch" class="form-control" placeholder="Search by Associate ID or Name">
            </div>
            <div class="col-md-4">
              <button type="button" id="searchEmployeeBtn" class="btn btn-info w-100">
                <i class="fa fa-search"></i> Search
              </button>
            </div>
          </div>
          
          <div class="mt-3">
            <div class="spinner" id="searchSpinner">
              <i class="fa fa-spinner fa-spin"></i> Searching...
            </div>
            <div id="searchResults" class="mt-2" style="max-height: 200px; overflow-y: auto;">
              <!-- Search results will be populated here -->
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
<script>
$(document).ready(function () {
  let selectedDates = [];
  let currentData = {};
  let employeeDetails = {}; 
  let buyers = ''
  let style_nos = ''

  // Current modal context
  let currentModalContext = {
    tradeId: null,
    tradeName: null,
    date: null,
    rowIndex: null,
    cellIndex: null
  };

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
      selectedDates = dates.split(',');

      // Store current data for saving
      currentData = {
        unit_id: unit,
        line_id: line,
        dates: selectedDates
      };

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
              employeeDetails = {}; // Reset employee details
              
              data.employees.forEach(item => {
                  if(!empData[item.trade_id]) empData[item.trade_id] = {};
                  if(!employeeDetails[item.trade_id]) employeeDetails[item.trade_id] = {};
                  
                  empData[item.trade_id][item.date] = parseInt(item.total_employees);
                  
                  // Ensure employees is always an array
                  let employeesArray = [];
                  if (item.employees) {
                      try {
                          employeesArray = typeof item.employees === 'string' 
                              ? JSON.parse(item.employees) 
                              : item.employees;
                      } catch (e) {
                          console.error('Error parsing employees:', e);
                          employeesArray = [];
                      }
                  }
                  employeeDetails[item.trade_id][item.date] = employeesArray;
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
                  buyers = data.efficiencyData[0].buyers
                  style_nos = data.efficiencyData[0].style_nos
                  $('#style_nos').html(style_nos);
                  $('#buyers').html(buyers);
              }

              trades.forEach((trade, tradeIndex) => {
                  let tradeLevel = data.tradeLevel;
                  let rateAmount = 0;
                  let tradeRows = tradeLevel[parseInt(trade.id)] || [];
                  avgRate = Math.ceil(parseFloat(avgRate));

                  tradeRows.forEach(val => {
                      let start = parseFloat(val.percent_start);
                      let end = parseFloat(val.percent_end);
                      if (avgRate >= start && avgRate <= end) {
                          rateAmount = parseFloat(val.amount);
                      }
                  });

                  let total = 0;
                  let row = `<tr data-trade-id="${trade.id}" data-trade-index="${tradeIndex}"><td>${trade.name}</td>`;

                  selectedDates.forEach((date, dateIndex) => {
                      let count = 0;
                      if(empData[trade.id] && empData[trade.id][date]) count = empData[trade.id][date];
                      total += count;
                      
                      // Add edit icon next to employee count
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
                      <td>${total}</td>
                      <td><input type="number" class="form-control rate" value="${rateAmount}" name="rate[${trade.id}]"></td>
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

  // Open Employee Management Modal
  $(document).on('click', '.edit-employee-btn', function () {
    currentModalContext.tradeId = $(this).data('trade-id');
    currentModalContext.tradeName = $(this).data('trade-name');
    currentModalContext.date = $(this).data('date');
    currentModalContext.rowIndex = $(this).data('row-index');
    currentModalContext.cellIndex = $(this).data('cell-index');

    // Update modal title
    $('#modalTradeName').text(currentModalContext.tradeName);
    $('#modalDate').text(currentModalContext.date);

    // Load current employees
    loadCurrentEmployees();

    // Clear search results
    $('#searchResults').html('<div class="text-muted text-center">Search for employees to add</div>');
    $('#employeeSearch').val('');

    $('#employeeModal').modal('show');
  });

  // Load current employees for the selected trade and date
  function loadCurrentEmployees() {
    let employees = getCurrentEmployeesArray();
    
    let employeesList = $('#currentEmployeesList');
    employeesList.empty();

    if (employees.length === 0) {
      employeesList.html('<div class="text-muted text-center">No employees assigned</div>');
    } else {
      employees.forEach((emp, index) => {
        // Handle both object formats
        let empId = emp.associate_id || emp.id || 'N/A';
        let empName = emp.as_name || emp.name || 'Unknown';
        
        employeesList.append(`
          <div class="employee-list-item">
            <div>
              <strong>${empId}</strong> - ${empName}
            </div>
            <button type="button" class="remove-employee-btn" data-index="${index}">
              <i class="fa fa-trash"></i> Remove
            </button>
          </div>
        `);
      });
    }

    $('#currentEmployeeCount').text(employees.length);
  }

  // Helper function to get current employees as array
  function getCurrentEmployeesArray() {
    if (!employeeDetails[currentModalContext.tradeId] || 
        !employeeDetails[currentModalContext.tradeId][currentModalContext.date]) {
      return [];
    }
    
    let employees = employeeDetails[currentModalContext.tradeId][currentModalContext.date];
    
    // Ensure it's an array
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

  // Remove employee from current list
  $(document).on('click', '.remove-employee-btn', function () {
    let index = $(this).data('index');
    let employees = getCurrentEmployeesArray();
    
    if (index >= 0 && index < employees.length) {
      employees.splice(index, 1);
      
      // Update the employee details
      if (!employeeDetails[currentModalContext.tradeId]) {
        employeeDetails[currentModalContext.tradeId] = {};
      }
      employeeDetails[currentModalContext.tradeId][currentModalContext.date] = employees;
      
      loadCurrentEmployees();
      updateEmployeeCountInTable();
    }
  });

  // Search employees
  $('#searchEmployeeBtn').on('click', function () {
    let searchTerm = $('#employeeSearch').val().trim();
    
    if (!searchTerm) {
      alert('Please enter search term');
      return;
    }

    $('#searchSpinner').show();
    $('#searchResults').empty();

    $.get("{{ route('search.employees') }}", { search: searchTerm }, function (response) {
      $('#searchSpinner').hide();
      
      if (response.success && response.employees && response.employees.length > 0) {
        let resultsHtml = '';
        response.employees.forEach(emp => {
          let empId = emp.associate_id || emp.id;
          let empName = emp.as_name || emp.name;
          
          resultsHtml += `
            <div class="employee-list-item">
              <div>
                <strong>${empId}</strong> - ${empName}
              </div>
              <button type="button" class="btn btn-success btn-sm add-employee-btn" 
                      data-emp-id="${empId}" 
                      data-emp-name="${empName}">
                <i class="fa fa-plus"></i> Add
              </button>
            </div>
          `;
        });
        $('#searchResults').html(resultsHtml);
      } else {
        $('#searchResults').html('<div class="text-danger text-center">No employees found</div>');
      }
    }).fail(function () {
      $('#searchSpinner').hide();
      $('#searchResults').html('<div class="text-danger text-center">Error searching employees</div>');
    });
  });

  // Add employee to current list
  $(document).on('click', '.add-employee-btn', function () {
    let empId = $(this).data('emp-id');
    let empName = $(this).data('emp-name');

    // Initialize if not exists
    if (!employeeDetails[currentModalContext.tradeId]) {
      employeeDetails[currentModalContext.tradeId] = {};
    }
    
    let currentEmployees = getCurrentEmployeesArray();

    // Check if employee already exists
    let exists = currentEmployees.some(emp => 
      (emp.associate_id === empId || emp.id === empId)
    );

    if (!exists) {
      // Add new employee
      currentEmployees.push({
        associate_id: empId,
        as_name: empName
      });

      // Update the employee details
      employeeDetails[currentModalContext.tradeId][currentModalContext.date] = currentEmployees;

      loadCurrentEmployees();
      updateEmployeeCountInTable();
      
      // Remove from search results
      $(this).closest('.employee-list-item').remove();
      
      // Update search results count
      let remainingResults = $('#searchResults .employee-list-item').length;
      if (remainingResults === 0) {
        $('#searchResults').html('<div class="text-muted text-center">No more search results</div>');
      }
    } else {
      alert('Employee already added');
    }
  });

  // Update employee count in the table
  function updateEmployeeCountInTable() {
    let employees = getCurrentEmployeesArray();
    let count = employees.length;

    // Update the cell in the table
    let row = $(`#allocationTable tbody tr[data-trade-index="${currentModalContext.rowIndex}"]`);
    let cell = row.find(`td:eq(${currentModalContext.cellIndex})`);
    cell.find('.employee-count').text(count);

    // Update total for the row
    updateRowTotal(row);
  }

  // Update row total
  function updateRowTotal(row) {
    let total = 0;
    row.find('td').slice(1, selectedDates.length + 1).each(function() {
      total += parseInt($(this).find('.employee-count').text()) || 0;
    });
    
    // Update total cell
    row.find(`td:eq(${selectedDates.length + 1})`).text(total);
    
    // Update amount
    let rate = parseFloat(row.find('.rate').val()) || 0;
    let amount = (total * rate).toFixed(2);
    row.find('.amount').val(amount);
  }

  // Save employee changes
  $('#saveEmployeesBtn').on('click', function () {
    $('#employeeModal').modal('hide');
  });

  // Save/Update Allocation Data
  $('#saveBtn').on('click', function () {
      if (!currentData.unit_id || !currentData.line_id || !currentData.dates) {
          alert("Please process data first using the Process button");
          return;
      }

      if ($('#allocationTable tbody tr').length === 0) {
          alert("No allocation data to save");
          return;
      }

      // Collect all allocation data - Date-wise and Employee-wise
      let allocations = [];
      
      $('#allocationTable tbody tr').each(function() {
          let tradeId = $(this).data('trade-id');
          let tradeName = $(this).find('td:first').text();
          let total = parseInt($(this).find('td').eq(selectedDates.length + 1).text());
          let rate = parseFloat($(this).find('.rate').val()) || 0;
          let amount = parseFloat($(this).find('.amount').val()) || 0;
          let remark = $(this).find('.remark').val();

          // Create allocation records for each date
          selectedDates.forEach((date, index) => {
              let employeeCount = parseInt($(this).find('td').eq(index + 1).find('.employee-count').text()) || 0;
              
              if (employeeCount > 0) {
                  // Get employee details for this trade and date
                  let employeesForDate = [];
                  if (employeeDetails[tradeId] && employeeDetails[tradeId][date]) {
                    employeesForDate = getEmployeesArray(tradeId, date);
                  }
                  
                  // Calculate amount per employee
                  let amountPerEmployee = employeeCount > 0 ? (amount / employeeCount) : 0;

                  allocations.push({
                      name: tradeName,
                      unit_id: currentData.unit_id,
                      trade_id: tradeId,
                      line_id: currentData.line_id,
                      emp_id: null,
                      emp_name: null,
                      amount: amountPerEmployee * employeeCount,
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
          alert("No valid allocation data to save");
          return;
      }

      // Show confirmation with detailed breakdown
      let dateCount = selectedDates.length;
      let tradeCount = $('#allocationTable tbody tr').length;
      let employeeRecordCount = allocations.length;
      
      if (!confirm(`Are you sure you want to save?\n\n- Dates: ${dateCount}\n- Trades: ${tradeCount}\n- Employee Records: ${employeeRecordCount}`)) {
          return;
      }

      $('.spinner').show();

      // Send data to server
      $.ajax({
          url: "{{ route('employee.allocations.store') }}",
          type: "POST",
          data: {
              _token: "{{ csrf_token() }}",
              allocations: allocations,
              unit_id: currentData.unit_id,
              line_id: currentData.line_id,
              dates: currentData.dates
          },
          success: function(response) {
              $('.spinner').hide();
              if (response.success) {
                  alert(response.message);
                  console.log('Saved/Updated records:', response.data);
              } else {
                  alert('Error: ' + response.message);
              }
          },
          error: function(xhr) {
              $('.spinner').hide();
              alert('Error saving data. Please try again.');
              console.error('Save error:', xhr.responseText);
          }
      });
  });

  // Helper function to get employees array for any trade and date
  function getEmployeesArray(tradeId, date) {
    if (!employeeDetails[tradeId] || !employeeDetails[tradeId][date]) {
      return [];
    }
    
    let employees = employeeDetails[tradeId][date];
    
    // Ensure it's an array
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

});
</script>
@endpush
@endsection