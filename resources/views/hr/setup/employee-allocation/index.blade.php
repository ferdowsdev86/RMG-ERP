@extends('hr.layout')
@section('title', 'Employee Allocation')

@section('main-content')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
  .spinner { display:none; text-align:center; padding:20px; }
  .spinner i { font-size:24px; color:#089bab; }
  .modal-body { max-height:70vh; overflow-y:auto; }

  .inline-form-group { display:flex; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:15px; }
  .inline-form-group label { min-width:120px; font-weight:600; }
  select.form-control, input.form-control { min-width:180px; }

  .report-title {
    font-weight:bold;
    font-size:1.5rem;
    color:#343a40;
    text-align:center;
    margin-bottom:10px;
    background: linear-gradient(135deg, #089bab 0%, #28a745 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    padding: 10px;
  }
  .report-info {
      background:#f8f9fa;
      padding:15px 20px;
      border-radius:10px;
      margin-bottom:20px;
      border-left:4px solid #089bab;
      display:flex;
      justify-content:space-between;
      font-weight:500;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  #efficiency-details .eff-block {
    display:block;
    padding:8px 12px;
    border:1px solid #089bab;
    border-radius:6px;
    margin-bottom:5px;
    background: white;
    font-weight: 500;
  }

  table#allocationTable { width:100%; table-layout:auto; border-radius: 8px; overflow: hidden; }
  table#allocationTable th, table#allocationTable td { text-align:center; vertical-align:middle; white-space:nowrap; padding: 12px 8px; }
  table#allocationTable thead {
    background: linear-gradient(135deg, #089bab 0%, #17a2b8 100%);
    color:#fff;
    font-weight: 600;
  }
  table#allocationTable tbody tr:nth-child(even) { background-color: #f8f9fa; }
  table#allocationTable tbody tr:hover { background-color: #e3f2fd; }

  .spinner { text-align:center; padding:20px; }

  .save-section {
    background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
    padding: 20px;
    border-radius: 10px;
    margin: 25px 0;
    border-left: 4px solid #28a745;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
    box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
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
  .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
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
</style>
@endpush

<div class="main-content">
  <div class="main-content-inner">
    <div class="page-content">

      <div class="page-content mx-3">
        <div class="row mb-4 p-3 border rounded selection-row">
            <div class="col-md-2">
                <div class="form-group">
                    <label for="global_unit" class="text-primary"><i class="fa fa-building"></i> Select Unit</label>
                    <select id="global_unit" class="form-control required">
                        <option value="">- Select Unit -</option>
                        @foreach($units as $unit)
                        <option value="{{$unit->hr_unit_id}}">{{$unit->hr_unit_short_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <label for="global_line" class="text-primary"><i class="fa fa-layer-group"></i> Select Line</label>
                    <select id="global_line" class="form-control required">
                        <option value="">- Select Line -</option>
                    </select>
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <label for="dates" class="text-primary"><i class="fa fa-calendar"></i> Select Dates</label>
                    <input type="text" id="dates" class="form-control" placeholder="Select multiple dates">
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

            <div class="col-md-2" style="margin-top:30px">
                <button type="button" id="syncBtn" class="btn btn-primary w-100 py-2">
                    <i class="las la-sync"></i> Process Data
                </button>
            </div>
        </div>
      </div>

      <div class="report-title">Production Incentive Bill</div>
      <div class="report-info">
        <div style="width:70%">
              <div class="d-flex gap-1">
                <i class="fa fa-industry text-primary"></i>
                Line No: <span id="line_no_display" class="text-success">-</span> <div id="line_type"></div>
              </div>
            <div><i class="fa fa-users text-primary"></i> Buyer Name: <span id="buyers" class="text-success">-</span></div>
            <div><i class="fa fa-tag text-primary"></i> Style No: <span id="style_nos" class="text-success">-</span></div>
            <div><i class="fa fa-calendar text-primary"></i> Bill Period: <span id="bill_period_display" class="text-success">-</span></div>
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
        <h5 class="modal-title">
          <i class="fa fa-users"></i> Manage Employees -
          <span id="modalTradeName" class="font-weight-bold"></span> -
          <span id="modalDate" class="font-weight-bold"></span>
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">

        <div class="mb-4">
          <h6 class="text-primary"><i class="fa fa-list"></i> Current Employees (<span id="currentEmployeeCount" class="badge bg-primary">0</span>)</h6>
          <div id="currentEmployeesList" class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
          </div>
        </div>


        <div class="search-section">
          <h6 class="text-info"><i class="fa fa-search"></i> Search & Add Employees</h6>
          <div class="row">
            <div class="col-md-8">
              <input type="text" id="employeeSearch" class="form-control" placeholder="Search by Associate ID or Name">
            </div>
            <div class="col-md-4">
              <button type="button" id="searchEmployeeBtn" class="btn btn-info w-100">
                <i class="fa fa-search"></i> Search Employees
              </button>
            </div>
          </div>

          <div class="mt-3">
            <div class="spinner" id="searchSpinner">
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
<script>
$(document).ready(function () {
  let selectedDates = [];
  let currentData = {};
  let employeeDetails = {};
  let buyers = ''
  let style_nos = ''


  let currentModalContext = {
    tradeId: null,
    tradeName: null,
    date: null,
    rowIndex: null,
    cellIndex: null
  };


  $('#dates').datepicker({
    multidate: true,
    format: 'yyyy-mm-dd',
    autoclose: false,
    todayHighlight: true
  });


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


  $('#syncBtn').on('click', function () {
      let unit = $('#global_unit').val();
      let line = $('#global_line').val();
      let shift = $('#shift').val();
      let dates = $('#dates').val();

      let datesArray = dates ? dates.split(',') : [];

      if (!unit || !line || !dates || !shift) {
          Swal.fire({
              icon: 'warning',
              title: 'Missing Information',
              text: 'Please select unit, line, shift, and dates',
              confirmButtonColor: '#089bab',
              background: '#f8f9fa',
              iconColor: '#089bab'
          });
          return;
      }

      if (datesArray.length !== 3) {
          Swal.fire({
              icon: 'warning',
              title: 'Invalid Dates',
              text: 'You must select exactly 3 dates',
              confirmButtonColor: '#089bab',
              background: '#f8f9fa',
              iconColor: '#089bab'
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


      let month = new Date(selectedDates[0]).toLocaleString('default', { month: 'short' });
      let dayList = selectedDates.map(d => new Date(d).getDate());
      let year = new Date(selectedDates[0]).getFullYear();
      $('#bill_period_display').text(`${month}(${dayList.join(',')}) ${year}`);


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


      $.get("{{ route('get.trades') }}", { unit_id: unit }, function (trades) {

          $.get("{{ route('get.employees') }}", { unit_id: unit, line_id: line, dates: dates, shift:shift }, function (data) {

              let empData = {};
              employeeDetails = {};

              data.employees.forEach(item => {
                  if(!empData[item.trade_id]) empData[item.trade_id] = {};
                  if(!employeeDetails[item.trade_id]) employeeDetails[item.trade_id] = {};

                  empData[item.trade_id][item.date] = parseInt(item.total_employees);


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


              let avgRate = 0;

              let operationType = data.operationType;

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

                  effHtml += `<div class="eff-block"><strong>Average Efficiency:</strong> ${avgRate}%</div>`;
                  $('#efficiency-details').html(effHtml);
                  buyers = data.efficiencyData[0].buyers
                  style_nos = data.efficiencyData[0].style_nos
                  $('#style_nos').html(style_nos);
                  $('#buyers').html(buyers);
              }

              if (parseInt(data.operationType) === 2) {
                  $("#line_type").text("(Sewing)");
              } else if (parseInt(data.operationType) === 3) {
                  $("#line_type").text("(Finishing)");
              }


              // trades.forEach((trade, tradeIndex) => {
              //     let tradeLevel = data.tradeLevel;
              //     let rateAmount = 0;
              //     let tradeRows = tradeLevel[parseInt(trade.id)] || [];
              //     avgRate = Math.ceil(parseFloat(avgRate));

              //     tradeRows.forEach(val => {
              //         let start = parseFloat(val.percent_start);
              //         let end = parseFloat(val.percent_end);
              //         if (avgRate >= start && avgRate <= end) {

              //           if (parseInt(data.operationType) === 2) {
              //             console.log({val})
              //               rateAmount = parseFloat(val.sewing_amount);
              //               $("#line_type").text("(Sewing)");
              //           } else if (parseInt(data.operationType) === 3) {
              //               $("#line_type").text("(Finishing)");
              //               rateAmount = parseFloat(val.finishing_amount);
              //           }
              //         }
              //     });
              //     console.log({rateAmount});
              //     let total = 0;
              //     let row = `<tr data-trade-id="${trade.id}" data-trade-index="${tradeIndex}"><td class="font-weight-bold">${trade.name}</td>`;

              //     selectedDates.forEach((date, dateIndex) => {
              //         let count = 0;
              //         if(empData[trade.id] && empData[trade.id][date]) count = empData[trade.id][date];
              //         total += count;


              //         row += `
              //           <td>
              //             <div class="employee-count-container">
              //               <span class="employee-count">${count}</span>
              //               <button type="button" class="edit-employee-btn"
              //                       data-trade-id="${trade.id}"
              //                       data-trade-name="${trade.name}"
              //                       data-date="${date}"
              //                       data-row-index="${tradeIndex}"
              //                       data-cell-index="${dateIndex + 1}">
              //                 <i class="fa fa-edit"></i>
              //               </button>
              //             </div>
              //           </td>`;
              //     });

              //     let amount = (total * rateAmount).toFixed(2);

              //     row += `
              //         <td class="font-weight-bold text-primary">${total}</td>
              //         <td><input type="number" class="form-control rate" value="${rateAmount}" name="rate[${trade.id}]" step="0.01"></td>
              //         <td><input type="number" class="form-control amount" value="${amount}" name="amount[${trade.id}]" readonly></td>
              //         <td><input type="text" class="form-control remark" name="remark[${trade.id}]" placeholder="Enter remark"></td>
              //     </tr>`;

              //     $('#allocationTable tbody').append(row);
              // });


              avgRate = Math.ceil(parseFloat(avgRate)) || 0;

              avgRate = Math.ceil(parseFloat(avgRate)) || 0;

              trades.forEach((trade, tradeIndex) => {
                  let tradeLevel = data.tradeLevel;
                  let rateAmount = 0;
                  let tradeRows = tradeLevel[parseInt(trade.id)] || [];


                  let matchedRate = tradeRows.find(val => {
                      let start = parseFloat(val.percent_start) || 0;
                      let end = parseFloat(val.percent_end) || 0;
                      return avgRate >= start && avgRate <= end;
                  });

                  if (matchedRate) {
                      if (parseInt(data.operationType) === 2) {
                          rateAmount = parseFloat(matchedRate.sewing_amount) || 0;
                          $("#line_type").text("(Sewing)");
                      } else if (parseInt(data.operationType) === 3) {
                          rateAmount = parseFloat(matchedRate.finishing_amount) || 0;
                          $("#line_type").text("(Finishing)");
                      }
                  }

                  rateAmount = rateAmount/datesArray.length
                  // Generate table row
                  let total = 0;
                  let row = `<tr data-trade-id="${trade.id}" data-trade-index="${tradeIndex}">
                              <td class="font-weight-bold">${trade.name}</td>`;

                  selectedDates.forEach((date, dateIndex) => {
                      let count = (empData[trade.id] && empData[trade.id][date]) ? empData[trade.id][date] : 0;
                      // total += count;
                       total = count;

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




              $(document).on('input', '.rate', function () {
                  let row = $(this).closest('tr');
                  let total = parseInt(row.find('td').eq(selectedDates.length + 1).text());
                  let rate = parseFloat($(this).val()) || 0;
                  row.find('.amount').val((total * rate).toFixed(2));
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
          });
      });
  });


  $(document).on('click', '.edit-employee-btn', function () {
    currentModalContext.tradeId = $(this).data('trade-id');
    currentModalContext.tradeName = $(this).data('trade-name');
    currentModalContext.date = $(this).data('date');
    currentModalContext.rowIndex = $(this).data('row-index');
    currentModalContext.cellIndex = $(this).data('cell-index');


    $('#modalTradeName').text(currentModalContext.tradeName);
    $('#modalDate').text(currentModalContext.date);


    loadCurrentEmployees();


    $('#searchResults').html('<div class="text-muted text-center p-3">Search for employees to add</div>');
    $('#employeeSearch').val('');

    $('#employeeModal').modal('show');
  });


  function loadCurrentEmployees() {
    let employees = getCurrentEmployeesArray();

    let employeesList = $('#currentEmployeesList');
    employeesList.empty();

    if (employees.length === 0) {
      employeesList.html('<div class="text-muted text-center p-3"><i class="fa fa-users fa-2x mb-2"></i><br>No employees assigned</div>');
    } else {
      employees.forEach((emp, index) => {

        let empId = emp.associate_id || emp.id || 'N/A';
        let empName = emp.as_name || emp.name || 'Unknown';

        employeesList.append(`
          <div class="employee-list-item">
            <div>
              <strong class="text-primary">${empId}</strong> - ${empName}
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


  function getCurrentEmployeesArray() {
    if (!employeeDetails[currentModalContext.tradeId] ||
        !employeeDetails[currentModalContext.tradeId][currentModalContext.date]) {
      return [];
    }

    let employees = employeeDetails[currentModalContext.tradeId][currentModalContext.date];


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


  $(document).on('click', '.remove-employee-btn', function () {
    let index = $(this).data('index');
    let employees = getCurrentEmployeesArray();

    if (index >= 0 && index < employees.length) {
      employees.splice(index, 1);


      if (!employeeDetails[currentModalContext.tradeId]) {
        employeeDetails[currentModalContext.tradeId] = {};
      }
      employeeDetails[currentModalContext.tradeId][currentModalContext.date] = employees;

      loadCurrentEmployees();
      updateEmployeeCountInTable();
    }
  });


  $('#searchEmployeeBtn').on('click', function () {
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
                <strong class="text-success">${empId}</strong> - ${empName}
                ${emp.unit_name ? `<br><small class="text-muted"><i class="fa fa-building"></i> ${emp.unit_name}</small>` : ''}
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
        $('#searchResults').html('<div class="text-danger text-center p-3"><i class="fa fa-search fa-2x mb-2"></i><br>No employees found</div>');
      }
    }).fail(function () {
      $('#searchSpinner').hide();
      $('#searchResults').html('<div class="text-danger text-center p-3"><i class="fa fa-exclamation-triangle fa-2x mb-2"></i><br>Error searching employees</div>');
    });
  });


  $(document).on('click', '.add-employee-btn', function () {
    let empId = $(this).data('emp-id');
    let empName = $(this).data('emp-name');


    if (!employeeDetails[currentModalContext.tradeId]) {
      employeeDetails[currentModalContext.tradeId] = {};
    }

    let currentEmployees = getCurrentEmployeesArray();


    let exists = currentEmployees.some(emp =>
      (emp.associate_id === empId || emp.id === empId)
    );

    if (!exists) {

      currentEmployees.push({
        associate_id: empId,
        as_name: empName
      });


      employeeDetails[currentModalContext.tradeId][currentModalContext.date] = currentEmployees;

      loadCurrentEmployees();
      updateEmployeeCountInTable();


      $(this).closest('.employee-list-item').remove();


      let remainingResults = $('#searchResults .employee-list-item').length;
      if (remainingResults === 0) {
        $('#searchResults').html('<div class="text-success text-center p-3"><i class="fa fa-check fa-2x mb-2"></i><br>All employees added</div>');
      }


      Swal.fire({
          icon: 'success',
          title: 'Employee Added',
          text: `${empName} (${empId}) added successfully`,
          confirmButtonColor: '#28a745',
          timer: 1500,
          showConfirmButton: false
      });
    } else {
      Swal.fire({
          icon: 'warning',
          title: 'Already Added',
          text: 'Employee is already in the list',
          confirmButtonColor: '#ffc107'
      });
    }
  });


  function updateEmployeeCountInTable() {
    let employees = getCurrentEmployeesArray();
    let count = employees.length;


    let row = $(`#allocationTable tbody tr[data-trade-index="${currentModalContext.rowIndex}"]`);
    let cell = row.find(`td:eq(${currentModalContext.cellIndex})`);
    cell.find('.employee-count').text(count);


    updateRowTotal(row);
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


  $('#saveEmployeesBtn').on('click', function () {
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


  $('#saveBtn').on('click', function () {
      if (!currentData.unit_id || !currentData.line_id || !currentData.dates) {
          Swal.fire({
              icon: 'warning',
              title: 'Incomplete Data',
              text: 'Please process data first using the Process button',
              confirmButtonColor: '#089bab',
              background: '#f8f9fa'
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


      let allocations = [];

      $('#allocationTable tbody tr').each(function() {
          let tradeId = $(this).data('trade-id');
          let tradeName = $(this).find('td:first').text();
          let total = parseInt($(this).find('td').eq(selectedDates.length + 1).text());
          let rate = parseFloat($(this).find('.rate').val()) || 0;
          let amount = parseFloat($(this).find('.amount').val()) || 0;
          let remark = $(this).find('.remark').val();


          selectedDates.forEach((date, index) => {
              let employeeCount = parseInt($(this).find('td').eq(index + 1).find('.employee-count').text()) || 0;

              if (employeeCount > 0) {

                  let employeesForDate = [];
                  if (employeeDetails[tradeId] && employeeDetails[tradeId][date]) {
                    employeesForDate = getEmployeesArray(tradeId, date);
                  }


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
          Swal.fire({
              icon: 'warning',
              title: 'No Valid Data',
              text: 'No valid allocation data to save',
              confirmButtonColor: '#089bab'
          });
          return;
      }


      let dateCount = selectedDates.length;
      let tradeCount = $('#allocationTable tbody tr').length;
      let employeeRecordCount = allocations.length;
      let totalAmount = allocations.reduce((sum, alloc) => sum + parseFloat(alloc.amount), 0);

      Swal.fire({
          title: '<div class="text-center"><i class="fa fa-save text-primary mb-3" style="font-size: 3rem;"></i></div>',
          html: `
              <div class="text-start">
                  <h4 class="text-center text-primary mb-4">Save Allocation Data?</h4>
                  <div class="confirmation-section mb-4 p-4 border rounded" style="background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);">
                      <h6 class="text-secondary mb-3"><i class="fa fa-info-circle"></i> Allocation Details</h6>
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
                          </div>
                          <div class="col-6">
                              <div class="detail-item mb-2">
                                  <strong class="text-muted">Period:</strong>
                                  <span class="float-right text-dark">${$('#bill_period_display').text()}</span>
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
                            showClass: {
                            popup: 'animate__animated animate__bounceIn'
                            },
                            timer: 2000, // ⏱ auto-close after 2 seconds
                            timerProgressBar: true, // optional progress bar
                        });

                        } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Error saving data',
                            confirmButtonColor: '#dc3545',
                            timer: 2000, // auto-close for error too
                        });
                        }

                  },
                  error: function(xhr) {
                      $('.spinner').hide();
                      Swal.fire({
                          icon: 'error',
                          title: 'Error',
                          text: 'Error saving data. Please try again.',
                          confirmButtonColor: '#dc3545'
                      });
                      console.error('Save error:', xhr.responseText);
                  }
              });
          }
      });
  });


  function getEmployeesArray(tradeId, date) {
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

});
</script>
@endpush
@endsection