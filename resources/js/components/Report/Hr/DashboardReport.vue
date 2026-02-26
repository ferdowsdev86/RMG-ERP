<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
           <ul class="breadcrumb">
                <li>
                   <a :href="url+'/'" class="f-25"><i class="ace-icon fa fa-home home-icon"></i></a>
                </li>
                <li>
                 <div class="main-circle  ml-5">
                     <a @click="onClickOpenNav"><i class="las la-ellipsis-h f-25"></i></a>
                 </div>
                </li>
                <li>
                    <!-- <div id="unitShow" class="sidepanel production-sidepa">
                        <div class="row">
                            <div class="col p-0 mr-1">
                                
                                <a data-toggle="tooltip" @click="unitCheckAllBtn" data-placement="top" title="" data-original-title="ALL Unit" :class="unit_check_all === true?'nav-year-active':''" class="nav-year nav-year-all">
                                    ALL
                                </a>
                            </div>
                            <div class="col p-0 mr-1" v-for="(unit, key) in unitList">
                                
                                <a @click="unitChangeBtn(unit.id)" :class="['nav-year', { 'nav-year-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }]" data-toggle="tooltip" data-placement="top" title="" :data-original-title="unit.name">
                                   {{ unit.name }}
                                </a>
                            </div>
                        </div>
                    </div> -->
                </li>
                <li style="width:70%">
                    <div class="panel-body text-center">
                        <h4 class="text-primary"><i class="fa fa-file"></i> HR Dashboard Report</h4>
                    </div>
                </li>
           </ul>
       </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            
            <div class="month_selection">
                <input type="date" v-model="fields.report_date" class="form-control top-search-month" @input="onChangeDate" style="font-size: 18px; font-weight: bold;" />
            </div>
            <!-- section start -->
            <div class="row mt-2">
                <div class="col pr-1 pb-2">
                    <div class="card bg-primary-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-primary"><i class="las la-users"></i>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-0 text-primary">{{ load_data?.summary?.budget || 0 }}</h3>
                                    <h5 class="text-primary"> Budget</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col pr-1">
                    <div class="card bg-light-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-light1"><i class="las la-user-shield"></i>
                                </div>
                                <div class="text-end text-light1">
                                    <h3 class="mb-0 text-light">{{ load_data?.summary?.employees || 0 }}</h3>
                                    <h5 class="text-light"> On-Roll</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col pr-1 pb-2">
                    <div class="card bg-info-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-info"><i class="las la-file-powerpoint"></i>
                                </div>
                                <div class="text-end text-info1">
                                    <h3 class="mb-0 text-info1">{{ load_data?.summary?.present || 0 }}</h3>
                                    <h5 class="text-info1"> Present</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col pr-1 pb-2">
                    <div class="card bg-danger-subtle ">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-danger"><i class="las la-user-times"></i>
                                </div>
                                <div v-if="load_data?.summary?.night_absent > 0" class="text-center text-danger" style="border-right: 1px solid #ae6d6d; padding-right: 4px;">
                                    <h3 class="mb-0 text-danger">
                                        {{ load_data?.summary?.night_absent || 0 }}
                                    </h3>
                                    <h5 class="text-danger nowrap"> Night Shift</h5>
                                </div>
                                <div class="text-end text-danger">
                                    <h3 class="mb-0 text-danger">
                                        {{ load_data?.summary?.absent || 0 }}
                                    </h3>
                                    <h5 class="text-danger"> Absent</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col pr-1 pb-2">
                    <div class="card bg-dark-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-dark1"><i class="las la-user-minus"></i>
                                </div>
                                <div class="text-end text-white">
                                    <h3 class="mb-0 text-white">{{ load_data?.summary?.leave_holiday || 0 }}</h3>
                                    <h5 class="text-white"> Leave & Holiday</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col pr-1 pb-2">
                    <div class="card bg-warning-subtle">
                        <div class="card-body  ">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="rounded-circle card-icon bg-warning"><i class="las la-users-cog"></i>
                                </div>
                                <div class="text-center text-warning" style="border-right: 1px solid #ae6d6d; padding-right: 4px;">
                                    <h5 class="text-warning nowrap"> Operator</h5>
                                    <h5 class="mb-0 text-warning">
                                        {{ load_data?.summary?.operator_absent_percent || 0 }}%
                                    </h5>
                                </div>
                                <div class="text-end">
                                    <h5 class="text-warning1"> Absent</h5>
                                    <h5 class="mb-0 text-warning1">{{ load_data?.summary?.absent_percent || 0 }}%</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- section -->
            <div class="row">
                <div class="col-2 pr-0">
                    <div class="panel panel-info">
                        <!-- <div class="panel-heading"><h4>Department Wise Details</h4></div> -->
                        <div class="panel-body">
                            <div class="order-table table-responsive" style="max-height: 212px; overflow: auto;">
                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                    <thead class="sticky-top">
                                        <tr>
                                            <th class="text-center bg-custom text-white"><a @click="unitCheckAllBtn" data-placement="top" title="" data-original-title="ALL Unit">All Units</a></th>
                                            <th class="text-center bg-custom text-white">Budget</th>
                                            <th class="text-center bg-custom text-white">OnRoll</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr v-for="(unit, u) in unitList">
                                            <td class="text-center td-padding1"><a @click="unitChangeBtn(unit.id)" :class="['nav-year', { 'nav-year-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }]">{{ unit.name || null }}</a></td>
                                            <td class="text-center td-padding1">{{ load_data?.data?.unitWiseEmp[unit.id]?.budget || 0 }}</td>
                                            <td class="text-center td-padding1">{{ load_data?.data?.unitWiseEmp[unit.id]?.employees || 0 }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>        
                        </div>
                    </div>
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>MMR</h4></div>
                        <div class="panel-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <!-- <div class="rounded-circle card-icon bg-warning"><i class="las la-users-cog"></i>
                                </div> -->
                                <div class="text-center text-warning" style="border-right: 1px solid #0796a6; padding-right: 40px;">
                                    <h5 class="fwb text-primary f-14 nowrap"> On-roll</h5>
                                    <h3 class="mb-0 text-female">
                                        {{ load_data?.summary?.onroll_mmr || 0 }}
                                    </h3>
                                </div>
                                <div class="text-end">
                                    <h5 class="fwb text-primary f-14"> Present</h5>
                                    <h3 class="mb-0 text-female">{{ load_data?.summary?.present_mmr || 0 }}</h3>
                                </div>
                            </div>   
                        </div>
                    </div>
                    
                </div>
                <div class="col-10 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Business Unit</h4></div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col">
                                    <h4 class="text-center text-primary fwb"><i class="fa fa-users"></i> Employees</h4>
                                </div>
                                <div class="col">
                                    <h4 class="text-center text-primary fwb">৳ Salary</h4>
                                </div>
                            </div>
                            <div class="order-table table-responsive" style="max-height: 280px;  overflow: auto">
                                <div ref="departmentChart" class="department-chart-wrapper" style="height: 500px; width: 100%;"></div>    
                            </div>        
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Cost Analysis</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                
                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 mb-1">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white">Cost Head</th>
                                            <th class="text-center bg-custom text-white">Budget</th>
                                            <th class="text-center bg-custom text-white">MTD(BDT)</th>
                                            <th class="text-center bg-custom text-white">% Of Total</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td class="text-center">Salary & Wages</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.salary_payable) || 0 }}</td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.salary_payable_percent || 0 || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Overtime</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.ot_amount) || 0 }}</td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.ot_amount_percent || 0 || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Allowances(Tiff, Din)</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.other_amount) || 0 }}</td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.other_amount_percent || 0 || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Attendance Bonus/Incentives</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.incentive_adjust) || 0 }}</td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.incentive_adjust_percent || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Other Cost</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.remaining_cost) || 0 }}</td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.remaining_cost_percent || 0 }}%</td>
                                        </tr>
                                        
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-center">Total</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.total_payable) || 0 }}</td>
                                            <td class="text-center">100%</td>
                                        </tr>
                                    </tfoot>
                                </table>    
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-2 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Gender</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <!-- Female -->
                                  <div class="row align-items-center mb-3 pb-3">
                                    <div class="col-4 text-center">
                                      <i class="las la-female gender-icon female"></i>
                                      <div class="fwb text-primary f-16">Female</div>
                                    </div>
                                    <div class="col-8">
                                      <h3 class="mb-0 text-female">
                                        {{ genderStats.female.percent }}%
                                      </h3>
                                      <small class="f-12">
                                        {{ genderStats.female.count }} Employees
                                      </small>
                                      
                                    </div>
                                  </div>
                                  <hr>
                                  <!-- Male -->
                                  <div class="row align-items-center pb-3">
                                    <div class="col-4 text-center">
                                      <i class="las la-male gender-icon male"></i>
                                      <div class="fwb text-primary f-16">Male</div>
                                    </div>
                                    <div class="col-8">
                                      <h3 class="mb-0 text-male">
                                        {{ genderStats.male.percent }}%
                                      </h3>
                                      <small class="f-12">
                                        {{ genderStats.male.count }} Employees
                                      </small>
                                      
                                    </div>
                                  </div>        
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-2 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h5>Employee by OT/Non-OT</h5></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive">
                                <!-- OT -->
                                <div class="row align-items-center mb-3 pb-3">
                                    <div class="col-4 text-center pr-0">
                                      <i class="las la-user-clock gender-icon ot"></i>
                                      <div class="fwb text-primary f-16">OT</div>
                                    </div>
                                    <div class="col-8">
                                      <h3 class="mb-0 text-ot">
                                        {{ otStats.ot.percent }}%
                                      </h3>
                                      <small class="f-12">
                                        {{ otStats.ot.count }} Employees
                                      </small>
                                      
                                    </div>
                                </div>
                                <hr>
                                  <!-- Non-OT -->
                                <div class="row align-items-center pb-4">
                                    <div class="col-4 text-center pr-0">
                                      <i class="las la-user gender-icon non-ot"></i>
                                      <div class="fwb text-primary f-13">Non-OT</div>
                                    </div>
                                    <div class="col-8">
                                      <h3 class="mb-0 text-non-ot">
                                        {{ otStats.non_ot.percent }}%
                                      </h3>
                                      <small class="f-12">
                                        {{ otStats.non_ot.count }} Employees
                                      </small>
                                      
                                    </div>
                                </div>
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-4 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Location</h4></div>
                        <div class="panel-body">
                            <div ref="locationChart" style="height:200px; width:100%;"></div>
                            <div class="location-legend ms-3"></div>        
                        </div>
                    </div>
                </div>
            </div>
            <!-- details -->
            <div class="row">
                <div class="col-12">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h4>
                                <i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="details_expand = !details_expand" :class="details_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Department Wise Details
                            </h4>
                        </div>
                        <div v-if="details_expand" class="panel-body">
                            <div class="order-table table-responsive">
                                <table class="table table-bordered" id="main-summary-table">
                                    <thead class="table-info">
                                        <tr>
                                            <th class="center vertical-align">Unit</th>
                                            <th class="center vertical-align">Department</th>
                                            <th class="center vertical-align">Section</th>
                                            <th class="center vertical-align">Sub-Section</th>
                                            <th class="center vertical-align">Employee</th>

                                            <th class="center vertical-align">OT</th>
                                            <th class="center vertical-align">Non OT</th>
                                            <th class="center vertical-align">Salary</th>
                                            <th class="center vertical-align">Present</th>
                                            <th class="center vertical-align">Absent</th>
                                            <th v-if="nightAllow" class="center vertical-align">Night Shift</th>
                                            <th class="center vertical-align nowrap">Holiday & Leave</th>
                                            <th class="center vertical-align">Absent%</th>
                                            <th class="center vertical-align nowrap">Salary Absent</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                      <template v-for="unitId in fields.unit">
                                        <template
                                          v-if="load_data?.data?.getDepartmentSummary?.[unitId]"
                                        >
                                          <template
                                            v-for="(dept, deptIndex) in load_data.data.getDepartmentSummary[unitId].data"
                                            
                                          >
                                            <template
                                              v-for="(sec, secIndex) in dept.data"
                                              
                                            >
                                              <tr
                                                v-for="(sub, subIndex) in sec.data"
                                                
                                              >

                                                <!-- UNIT -->
                                                <td
                                                  v-if="deptIndex === 0 && secIndex === 0 && subIndex === 0"
                                                  :rowspan="load_data.data.getDepartmentSummary[unitId].rowspan"
                                                  class="center align-middle"
                                                >
                                                  {{ load_data.data.getDepartmentSummary[unitId].unit_name }}
                                                </td>

                                                <!-- DEPARTMENT -->
                                                <td
                                                  v-if="secIndex === 0 && subIndex === 0"
                                                  :rowspan="dept.rowspan"
                                                  class="align-middle"
                                                >
                                                  {{ dept.department_name }}
                                                </td>

                                                <!-- SECTION -->
                                                <td
                                                  v-if="subIndex === 0"
                                                  :rowspan="sec.rowspan"
                                                  class="align-middle"
                                                >
                                                  {{ sec.section_name }}
                                                </td>

                                                <!-- SUB-SECTION -->
                                                <td>
                                                  {{ sub.subsection_name }}
                                                </td>

                                                <!-- EMPLOYEE -->
                                                <td class="text-right">
                                                  {{ sub.employee }}
                                                </td>

                                                <td class="text-center">{{ sub.ot }}</td>
                                                <td class="text-center">{{ sub.nonot }}</td>
                                                <td class="text-right">{{ numberFormat(sub.salary) }}</td>
                                                <td class="text-center">{{ sub.present }}</td>
                                                <td class="text-center">{{ sub.absent }}</td>
                                                <td v-if="nightAllow" class="text-center">{{ sub.night_absent }}</td>
                                                <td class="text-center">{{ sub.holiday_leave }}</td>
                                                <td class="text-center">{{ sub.absent_pct }}</td>
                                                <td class="text-right text-danger">{{ numberFormat(sub.absent_salary) }}</td>

                                              </tr>
                                            </template>
                                          </template>
                                        </template>
                                      </template>
                                    </tbody>
                                    <tfoot class="table-info">
                                        <tr>
                                            <th class="text-center" colspan="4">Total</th>
                                            <th class="text-center">{{ load_data?.summary?.employees || 0 }}</th>
                                            <th class="text-center">{{ otStats.ot.count }}</th>
                                            <th class="text-center">{{ otStats.non_ot.count }}</th>
                                            <th class="text-right">{{ numberFormat(load_data?.summary?.total_salary) || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.present || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.absent || 0 }}</th>
                                            <th v-if="nightAllow" class="text-center">{{ load_data?.summary?.night_absent || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.leave_holiday || 0 }}</th>
                                            <th class="text-center">{{ load_data?.summary?.absent_percent || 0 }}</th>
                                            <th class="text-right text-danger">
                                                {{ numberFormat(load_data?.summary?.absent_salary) || 0 }}
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>        
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- department chart modal -->
        <!-- <div class="modal fade apps-modal" id="chartDetailsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content chartModalContent">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center">Department - {{ department_chart_modal?.row?.name || '' }} Breakdown</h4>
                        <hr>
                        <div v-if="department_chart_modal.loader" class="ot_section">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                        <div v-show="!department_chart_modal.loader" class="sunburst-modal" >
                          
                          <div ref="pieNest" style="width: 1000px; height: 600px; margin: 0 auto; min-width: 800px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="modal right fade" id="chartDetailsModal" tabindex="-1" role="dialog" aria-labelledby="chartDetailsModal">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('chartDetailsModal')" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Department - {{ department_chart_modal?.row?.name || '' }} Breakdown </h5>
                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                        <div class="modal-content-result" id="content-result-common">
                            <div v-if="department_chart_modal.loader" class="ot_section">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                            </div>
                            <div v-show="!department_chart_modal.loader" class="sunburst-modal" >
                              <!-- <div
                                ref="sunburstChart"
                                style="width:100%;height:100%"  style="width: 70%; height: 450px; margin: 0 auto;"
                              ></div> -->
                              <div ref="pieNest" style="width: 1000px; height: 600px; margin: 0 auto; min-width: 800px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>

        <!-- department -> section -> subsection employee modal -->
        <div class="modal right fade" id="employeeModal" tabindex="-1" role="dialog" aria-labelledby="employeeModal">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('employeeModal')" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Employee List - {{ employeeModal?.title || '' }} </h5>
                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                        <div class="modal-content-result" id="content-result-common">
                            <div v-if="employeeModal.loading" class="ot_section">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                            </div>
                            <div v-else >
                                <div class="order-table table-responsive" style="max-height: calc(100vh - 110px)">
                                    <table class="table table-bordered" id="main-summary-table">
                                        <thead class="table-primary sticky-top">
                                            <tr>
                                                <th class="center vertical-align">Unit</th>
                                                <th class="center vertical-align">Location</th>
                                                <th class="center vertical-align">ID</th>
                                                <th class="center vertical-align">Name</th>
                                                <th class="center vertical-align">OT Status</th>
                                                <th class="center vertical-align">Gender</th>
                                                <th class="center vertical-align">Designation</th>
                                                <th class="center vertical-align">Department</th>
                                                <th class="center vertical-align">Section</th>
                                                <th class="center vertical-align">Sub-Section</th>
                                                <th class="center vertical-align">Salary</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr v-for="row in employeeModal?.data">
                                                <td>{{ row.unit }}</td>
                                                <td>{{ row.location }}</td>
                                                <td>{{ row.associate_id }}</td>
                                                <td>{{ row.as_name }}</td>
                                                <td>{{ row.ot_status }}</td>
                                                <td>{{ row.gender }}</td>
                                                <td>{{ row.hr_designation_name }}</td>
                                                <td>{{ row.hr_department_name }}</td>
                                                <td>{{ row.hr_section_name }}</td>
                                                <td>{{ row.hr_subsection_name }}</td>
                                                <td>{{ row.gross }}</td>
                                            </tr>
                                            <tr v-if="employeeModal?.data?.length == 0">
                                                <td class="text-center" colspan="11"><h4>No data found!</h4></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment';
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart, CustomChart, SunburstChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
import { GraphicComponent } from 'echarts/components';
echarts.use([BarChart, PieChart, LineChart, CustomChart, SunburstChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent, GraphicComponent ]);

export default {
    name: "HrDashboardReport",
    components: {
        
    },
    props: ["attributes"],
    data() {
        return {
            url: window.location.origin,
            modalLoading:false,
            pageLoader: false,
            details_expand: false,
            unitList: [],
            fields: {
                report_date: '',
                unit: [1,2,3],
            },
            load_data: {
                loader: true,
                data: {},
                summary: {}
            },
            department_chart_modal:{
                loader: false,
                row: null,
                data: null
            },
            unit_check_all: true,
            unitById:[],
            sunburstChart: null,
            sunburstData: null,
            // pie chart
            sections: [],
            subsections: [],
            pieChart: null,
            viewMode: 'section',
            filteredSubsections: [],
            selectedDepartment: null,
            selectedSection: null,
            selectedSubSection: null,
            employeeModal: {
                loading: false,
                title: null,
                data: null
            }
        };
    },
    
    created() {
        this.unitList = this.attributes.unit_list;
        this.fields.unit = this.unitList.map(unit => Number(unit.id));
        var now = moment(new Date());
        var reportDate = moment(now);

        // Check if the day is Friday
        if (reportDate.format('ddd') === 'Fri') {
          reportDate = reportDate.subtract(1, 'day');
        }

        this.fields.report_date = reportDate.format('YYYY-MM-DD');
        this.loadData()
    },
    mounted() {
        
    },
    computed: {
        genderStats() {
            const g = this.load_data.summary.gender || { Male: 0, Female: 0 };
            const total = g.Male + g.Female || 1;

            return {
              female: {
                count: g.Female,
                percent: ((g.Female / total) * 100).toFixed(0)
              },
              male: {
                count: g.Male,
                percent: ((g.Male / total) * 100).toFixed(0)
              }
            };
        },
        otStats() {
            const o = this.load_data.summary.ot || { ot: 0, non_ot: 0 };
            const total = o.ot + o.non_ot || 1;

            return {
              ot: {
                count: o.ot,
                percent: ((o.ot / total) * 100).toFixed(0)
              },
              non_ot: {
                count: o.non_ot,
                percent: ((o.non_ot / total) * 100).toFixed(0)
              }
            };
        },
        /*departmentSummary() {
            const deptMap = {};

            this.fields.unit.forEach(unit => {
              const unitDept = this.load_data.data?.unitWiseDepartment?.[unit];
              if (!unitDept) return;

              Object.values(unitDept).forEach(d => {
                if (!deptMap[d.name]) {
                  deptMap[d.name] = 0;
                }
                deptMap[d.name] += d.count || 0;
              });
            });

            // convert to sorted array (descending)
            return Object.entries(deptMap)
              .map(([name, count]) => ({ name, count }))
              .sort((a, b) => b.count - a.count);
        },*/
        departmentSummary() {
          const deptMap = {};

          this.fields.unit.forEach(unit => {
            const unitDept = this.load_data.data?.unitWiseDepartment?.[unit];
            if (!unitDept) return;

            Object.values(unitDept).forEach(d => {
              const name = d.name && d.name.trim() ? d.name : '(Blank)';
              const id = d.id ?? 0;

              if (!deptMap[name]) {
                deptMap[name] = {
                  name,
                  id,
                  employee_count: 0,
                  salary: 0,
                  ot_count: 0,
                  non_ot_count: 0,
                };
              }

              // aggregate employee count
              deptMap[name].employee_count += d.count || 0;

              // aggregate salary (adjust key if backend uses different name)
              deptMap[name].salary += d.salary || 0;
              deptMap[name].ot_count += d.ot_count || 0;
              deptMap[name].non_ot_count += d.non_ot_count || 0;
            });
          });

          // convert to array & sort (by employee count desc)
          return Object.values(deptMap).sort(
            (a, b) => b.employee_count - a.employee_count
          );
        },
        locationSummary() {
            const map = {};

            this.fields.unit.forEach(unit => {
              const locations = this.load_data.data?.unitWiseLocation?.[unit];
              if (!locations) return;

              Object.values(locations).forEach(l => {
                if (!map[l.name]) {
                  map[l.name] = 0;
                }
                map[l.name] += l.count || 0;
              });
            });

            return Object.entries(map).map(([name, value]) => ({
              name,
              value
            }));
        },
        total_salary(){
            this.fields.unit.forEach(unit => {
                const unitDept = this.load_data.data?.unitWiseDepartment?.[unit];
                if (!unitDept) return;
                // console.log(unitDept);

                // Object.values(unitDept).forEach(d => {
                //     d.sec.forEach(c => {
                //         c.sub.forEach((sum, item) => {
                //             return sum + Number(item.ot || 0);
                //         });
                //     });
                // });
            });
        },
        nightAllow() {
          const today = new Date()
          const currentDate = today.toISOString().split('T')[0]
          const currentHour = today.getHours()

          return this.fields.report_date === currentDate && currentHour < 22
        }
    },
    methods: {

        urlEncode(){
            const params = new URLSearchParams(this.fields);
            return params.toString();
        },
        onClickOpenNav() {
            $('.iq-sidebar').addClass('sidebar-none');
            $('.iq-sidebar').removeClass('hide');
        },
        async loadData(){
            this.pageLoader = true;
            this.load_data.loader = true;
            await axios.get(this.url+'/hr/hr-all-summary-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_data.data = response.data.values;
                    this.load_data.loader = false;
                    this.pageLoader = false;
                    this.loadUnitLoadWiseData();
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_data.loader = false;
            })
        },
        loadUnitLoadWiseData() {
            if (this.fields.unit.length > 0) {
                const summary = {
                    employees: 0,
                    budget: 0,
                    total_salary: 0,
                    present_salary: 0,
                    absent_salary: 0,
                    present: 0,
                    operator: 0,
                    absent: 0,
                    operator_absent: 0,
                    total_absent: 0,
                    night_absent: 0,
                    leave_holiday: 0,
                    absent_percent: 0,
                    operator_absent_percent: 0,
                    // salary
                    salary: {
                        total_payable: 0,
                        salary_payable: 0,
                        attendance_bonus: 0,
                        incentive_adjust: 0,
                        ot_amount: 0,
                        other_amount: 0,
                        remaining_cost: 0,
                        total_payable_percent: 0,
                        salary_payable_percent: 0,
                        attendance_bonus_percent: 0,
                        incentive_adjust_percent: 0,
                        ot_amount_percent: 0,
                        other_amount_percent: 0,
                        remaining_cost_percent: 0,
                    },
                    // other
                    gender: {
                        Male: 0,
                        Female: 0
                    },
                    ot: {
                        ot: 0,
                        non_ot: 0
                    }
                };

                this.fields.unit.forEach(unit => {
                    const u = this.load_data.data?.unitWiseEmp[unit];
                    if (!u) return;

                    summary.employees       += u.employees || 0;
                    summary.budget          += parseInt(u.budget) || 0;
                    summary.total_salary    += u.total_salary || 0;
                    summary.present_salary  += u.present_salary || 0;
                    summary.absent_salary   += u.absent_salary || 0;
                    summary.present         += u.present || 0;
                    summary.operator        += u.operator || 0;
                    summary.absent          += u.absent || 0;
                    summary.operator_absent += u.operator_absent || 0;
                    summary.total_absent    += u.total_absent || 0;
                    summary.night_absent    += u.night_absent || 0;
                    summary.leave_holiday   += u.leave_holiday || 0;
                    // salary
                    const s = this.load_data.data?.getSalary?.[unit];

                    if(s) {
                        summary.salary.total_payable += s.total_payable || 0;
                        summary.salary.salary_payable += s.salary_payable || 0;
                        summary.salary.attendance_bonus += s.attendance_bonus || 0;
                        summary.salary.incentive_adjust += s.incentive_adjust || 0;
                        summary.salary.ot_amount += s.ot_amount || 0;
                        summary.salary.other_amount += s.other_amount || 0;
                    }
                    /* ------------------------------
                     | Gender summary
                     * ------------------------------*/
                    const g = this.load_data.data?.unitWiseGender?.[unit];
                    if (g) {
                        summary.gender.Male += g.Male || 0;
                        summary.gender.Female += g.Female || 0;
                    }

                    /* ------------------------------
                     | OT / Non-OT summary
                     * ------------------------------*/
                    const ot = this.load_data.data?.unitWiseOtNonOt?.[unit];
                    if (ot) {
                        summary.ot.ot     += ot[1] || 0; // OT
                        summary.ot.non_ot += ot[0] || 0; // Non-OT
                    }
                });

                // IMPORTANT: recalculate percent (never sum percent)
                summary.absent_percent = summary.employees > 0
                    ? ((summary.absent / summary.employees) * 100).toFixed(2)
                    : 0;
                summary.operator_absent_percent = summary.employees > 0
                    ? ((summary.operator_absent / summary.employees) * 100).toFixed(2)
                    : 0;

                // onroll_mmr
                summary.onroll_mmr = summary.employees > 0 & summary.operator > 0
                    ? ((summary.employees / summary.operator)).toFixed(2)
                    : 0;
                summary.present_mmr = summary.present > 0 & summary.operator > 0
                    ? ((summary.present / summary.operator)).toFixed(2)
                    : 0;
                // salary percent
                summary.salary.total_payable_percent = 100;
                summary.salary.remaining_cost = (summary.salary.total_payable - (summary.salary.salary_payable+summary.salary.ot_amount+summary.salary.other_amount+summary.salary.incentive_adjust+summary.salary.attendance_bonus));

                summary.salary.salary_payable_percent = summary.salary.total_payable > 0 & summary.salary.salary_payable > 0
                                                        ? ((summary.salary.salary_payable / summary.salary.total_payable)*100).toFixed(2)
                                                        : 0;
                summary.salary.attendance_bonus_percent = summary.salary.total_payable > 0 & summary.salary.attendance_bonus > 0
                                                        ? ((summary.salary.attendance_bonus / summary.salary.total_payable)*100).toFixed(2)
                                                        : 0;
                summary.salary.incentive_adjust_percent = summary.salary.total_payable > 0 & summary.salary.incentive_adjust > 0
                                                        ? ((summary.salary.incentive_adjust / summary.salary.total_payable)*100).toFixed(2)
                                                        : 0;
                summary.salary.ot_amount_percent = summary.salary.total_payable > 0 & summary.salary.ot_amount > 0
                                                        ? ((summary.salary.ot_amount / summary.salary.total_payable)*100).toFixed(2)
                                                        : 0;
                summary.salary.other_amount_percent = summary.salary.total_payable > 0 & summary.salary.other_amount > 0
                                                        ? ((summary.salary.other_amount / summary.salary.total_payable)*100).toFixed(2)
                                                        : 0;
                summary.salary.remaining_cost_percent = summary.salary.total_payable > 0 & summary.salary.remaining_cost > 0
                                                        ? ((summary.salary.remaining_cost / summary.salary.total_payable)*100).toFixed(2)
                                                        : 0;

                this.load_data.summary = summary;
            }
            // 
            this.$nextTick(() => {
              this.renderDepartmentChart();
            });
            // 
            this.$nextTick(() => {
              this.renderLocationChart();
            });
        },
        wrapLabel(text, maxLineLength = 16) {
          if (!text) return '';

          const words = text.split(' ');
          let lines = [];
          let current = '';

          words.forEach(word => {
            if ((current + ' ' + word).trim().length <= maxLineLength) {
              current = (current + ' ' + word).trim();
            } else {
              lines.push(current);
              current = word;
            }
          });

          if (current) lines.push(current);

          return lines.join('\n');
        },
        /*renderDepartmentChart() {
            const chart = echarts.init(this.$refs.departmentChart);
            const COLORS = [
              '#b5c86b', // olive
              '#6db57f', // green
              '#8dbc6f', // light green
              '#ffc94a', // yellow
              '#ff8a5b', // orange
              '#f2d046', // gold
              '#ffa64d', // orange soft
              '#ffd24a', // yellow soft
              '#ff8c5a'
            ];
          const departments = this.departmentSummary.map(d => ({
            name: d.name && d.name.trim() !== '' ? d.name : '(Blank)',
            value: d.count || 0
          }));

          const names = departments.map(d => d.name);
          const values = departments.map(d => d.value);

          chart.setOption({
            grid: {
              left: 220,
              right: 50,
              top: 20,
              bottom: 20
            },

            tooltip: {
              trigger: 'item',
              formatter: ({ name, value }) =>
                `<b>${name}</b><br/>Employees: ${value}`
            },

            xAxis: {
              type: 'value',
              splitLine: {
                show: true,
                lineStyle: {
                  color: '#e5e7eb'
                }
              },
              axisLabel: {
                // formatter: v => v.toLocaleString()
                show: false
              }
            },

            yAxis: {
              type: 'category',
              inverse: true,
              data: names,
              axisTick: { show: false },
              axisLine: { show: false },

              axisLabel: {
                align: 'right',
                width: 210,
                lineHeight: 18,
                overflow: 'truncate',
                formatter: v => v && v.trim() ? v : '(Blank)',
                color: '#6b7280',
                fontSize: 13
              }
            },

            series: [{
              type: 'bar',
              barHeight: 10,

              data: values.map((v, i) => ({
                value: v,
                itemStyle: {
                  // use COLORS array + hide tiny bars
                  color: v <= 1 ? 'transparent' : COLORS[i % COLORS.length]
                }
              })),

              label: {
                show: true,
                position: 'right',
                formatter: p => p.value.toLocaleString(),
                fontWeight: 'bold',
                color: '#374151'
              },

              itemStyle: {
                borderRadius: [0, 6, 6, 0]
              }
            }]
          });

          // Resize safety
          window.addEventListener('resize', () => {
            chart.resize();
          });
        },*/
        /*renderDepartmentChart() {
          const chart = echarts.init(this.$refs.departmentChart);
          const COLORS = [
              '#b5c86b', // olive
              '#6db57f', // green
              '#8dbc6f', // light green
              '#ffc94a', // yellow
              '#ff8a5b', // orange
              '#f2d046', // gold
              '#ffa64d', // orange soft
              '#ffd24a', // yellow soft
              '#ff8c5a'
            ];
          const rows = this.departmentSummary.map(d => ({
            name: d.name && d.name.trim() ? d.name : '(Blank)',
            emp: d.employee_count || 0,
            salary: d.salary || 0
          }));

          const names = rows.map(r => r.name);

          const totalEmp = rows.reduce((s, r) => s + r.emp, 0);
          const totalSalary = rows.reduce((s, r) => s + r.salary, 0);

          chart.setOption({
            backgroundColor: '#ffffff',

            grid: {
              left: 220,
              right: 220,
              top: 30,
              bottom: 20
            },

            tooltip: {
              trigger: 'axis',
              axisPointer: { type: 'shadow' },
              formatter: params => {
                const r = rows[params[0].dataIndex];
                return `
                  <b>${r.name}</b><br/>
                  Employees: ${r.emp.toLocaleString()}<br/>
                  Salary: ৳${r.salary.toLocaleString()}
                `;
              }
            },

            xAxis: {
              type: 'value',
              axisLabel: {
                formatter: v => Math.abs(v)
              },
              splitLine: {
                show: true,
                lineStyle: {
                  color: '#e5e7eb',
                  type: 'dashed'
                }
              }
            },

            yAxis: {
              type: 'category',
              inverse: true,
              data: names,
              axisLine: { show: false },
              axisTick: { show: false },
              axisLabel: {
                color: '#374151',
                fontSize: 14
              }
            },

            series: [
              {
                name: 'Employees',
                type: 'bar',
                barHeight: 24,
                data: rows.map(r => -(r.emp / totalEmp * 100)),
                itemStyle: {
                  color: '#f5c542',
                  borderRadius: [6, 0, 0, 6],
                  decal: {
                    symbol: 'rect',
                    dashArrayX: [6, 2]
                  }
                },
                label: {
                  show: true,
                  position: 'insideLeft',
                  formatter: p => `${Math.abs(p.value).toFixed(1)}%`,
                  color: '#1f2937',
                  fontWeight: 'bold'
                }
              },

              {
                name: 'Salary',
                type: 'bar',
                barHeight: 24,
                data: rows.map(r => (r.salary / totalSalary * 100)),
                itemStyle: {
                  color: '#ffd166',
                  borderRadius: [0, 6, 6, 0],
                  decal: {
                    symbol: 'rect',
                    dashArrayX: [6, 2]
                  }
                },
                label: {
                  show: true,
                  position: 'insideRight',
                  formatter: p => `(${p.value.toFixed(1)}%)`,
                  color: '#1f2937',
                  fontWeight: 'bold'
                }
              }
            ]
          });

          window.addEventListener('resize', () => chart.resize());
        },*/
        // renderDepartmentChart() {
        //     const chart = echarts.init(this.$refs.departmentChart);
            
        //     const formatMoneyShort = (value) => {
        //       if (value >= 1000) {
        //         return (value / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
        //       }
        //       return value.toString();
        //     };
        //     const makeGradient = (color1, color2, isLeft = false) => {
        //       return new echarts.graphic.LinearGradient(
        //         isLeft ? 1 : 0, 0,
        //         isLeft ? 0 : 1, 0,
        //         [
        //           { offset: 0, color: color1 },
        //           { offset: 1, color: color2 }
        //         ]
        //       );
        //     };
        //     const GRADIENTS = [
        //       ['#73efb6', '#29c27b'],
        //       ['#6d91ff', '#8ca7fb'],
        //       ['#f7a277', '#ff8b5c'],
        //       ['#f4cf7d', '#fac858'],
        //       ['#f6a57a', '#ff8a5b'],
        //       ['#4edded', '#0796a6'],
        //       ['#b48ead', '#9f7aea'],
        //       ['#a3d9a5', '#5dbb63'],
        //       ['#fbc531', '#e1a800']
        //     ];
        //     const COLORS = [
        //         '#b5c86b', // olive
        //         '#6db57f', // green
        //         '#8dbc6f', // light green
        //         '#ffc94a', // yellow
        //         '#ff8a5b', // orange
        //         '#f2d046', // gold
        //         '#ffa64d', // orange soft
        //         '#ffd24a', // yellow soft
        //         '#ff8c5a'
        //     ];
            
        //     const rows = this.departmentSummary.map(d => ({
        //       name: d.name && d.name.trim() ? d.name : '(Blank)',
        //       id: d.id || 0,
        //       emp: d.employee_count || 0,
        //       ot: d.ot_count || 0,
        //       nonOt: d.non_ot_count || 0,
        //       salary: d.salary || 0
        //     }));
        //     // console.log(rows)
        //     const names = rows.map(r => r.name);

        //     const totalEmp = rows.reduce((s, r) => s + r.emp, 0);
        //     const totalSalary = rows.reduce((s, r) => s + r.salary, 0);
            
        //     const salaryPercents = rows.map(r =>
        //       totalSalary ? (r.salary / totalSalary) * 100 : 0
        //     );

        //     const maxPercent = Math.max(...salaryPercents, 0);
        //     // employee
        //     const empPercents = rows.map(r =>
        //       totalEmp ? (r.emp / totalEmp) * 100 : 0
        //     );

        //     const maxEmpPercent = Math.max(...empPercents, 0);

        //     const normalizePercent = (p, maxP) => {
        //       if (maxP === 0) return 30; // safe fallback

        //       const MIN = 30;
        //       const MAX = 80;

        //       return MIN + (p / maxP) * (MAX - MIN);
        //     };
        //     const empDisplayPercents = empPercents.map(p =>
        //       normalizePercent(p, maxEmpPercent)
        //     );
        //     // chart start 
        //     let hoveredIndex = null;
        //     chart.setOption({
        //         backgroundColor: '#ffffff',
        //         axisPointer: {
        //           link: [{ yAxisIndex: 'all' }]
        //         },
        //         grid: {
        //           left: 250,
        //           right: 120,
        //           top: 15,
        //           bottom: 20
        //         },

        //         tooltip: {
        //           trigger: 'axis',
        //           axisPointer: { type: 'shadow' },
        //           formatter: params => {
        //             const r = rows[params[0].dataIndex];
        //             return `
        //                 <b>${r.name}</b><br/>
        //                 Employees: ${r.emp.toLocaleString()}<br/>
        //                 Salary: ৳${r.salary.toLocaleString()}<br/>
        //                 OT: ${r.ot.toLocaleString()}<br/>
        //                 Non-OT: ${r.nonOt.toLocaleString()}<br/>
        //             `;
        //           }
        //         },

        //         xAxis: {
        //           type: 'value',
        //           min: -100,
        //           max: 100,
        //           axisLabel: {
        //             formatter: v => Math.abs(v) + '%'
        //           },

        //           axisTick: { show: false },
        //           splitLine: {
        //             show: true,
        //             lineStyle: {
        //               color: '#e5e7eb',
        //               type: 'dashed'
        //             }
        //           }
        //         },

        //         yAxis: {
        //           type: 'category',
        //           inverse: true,
        //           data: names,
        //           axisLine: { show: false },
        //           axisTick: { show: false },

        //           axisLabel: {
        //             margin: 18,
        //             fontSize: 14,
        //             formatter: (value, index) => {
        //               if (index === hoveredIndex) {
        //                 return `{active|${value}}`;
        //               }
        //               return value;
        //             },
        //             rich: {
        //               active: {
        //                 fontWeight: 'bold',
        //                 color: '#111827'
        //               }
        //             }
        //           }
        //         },

        //         series: [
        //           // ================= EMPLOYEES (LEFT) ================= 
        //             {
        //               name: 'Employees',
        //               show: true,
        //               type: 'bar',
        //               /*emphasis: {
        //                   focus: 'series',
        //                   scale: true,
        //                   scaleSize: 6,
        //                   itemStyle: {
        //                     shadowBlur: 18,
        //                     shadowOffsetX: 0,
        //                     shadowOffsetY: 4,
        //                     shadowColor: 'rgba(0,0,0,0.35)',
        //                     opacity: 1
        //                   }
        //                 },
        //                 blur: {
        //                   itemStyle: {
        //                     opacity: 1
        //                   }
        //                 },*/
        //               emphasis: { itemStyle: { opacity: 1, shadowBlur: 14, shadowColor: 'rgba(0,0,0,0.25)' } }, 
        //               blur: { itemStyle: { opacity: 0.3 } },
        //               barHeight: 24,
        //               barWidth: 22,
        //               stack: 'total',
        //               barCategoryGap: '50%',

        //               data: rows.map((r, i) => {
        //                 const realPercent = empPercents[i];
        //                 const displayPercent = normalizePercent(realPercent, maxEmpPercent);

        //                 return {
        //                     value: -displayPercent,
        //                     percent: realPercent,
        //                     emp: r.emp,
        //                     /*itemStyle: {
        //                         color: COLORS[i % COLORS.length],
        //                         borderRadius: [6, 0, 0, 6]
        //                     }*/
        //                     itemStyle: {
        //                       color: makeGradient(
        //                         GRADIENTS[i % GRADIENTS.length][0],
        //                         GRADIENTS[i % GRADIENTS.length][1],
        //                         true // LEFT direction
        //                       ),
        //                       borderRadius: [6, 0, 0, 6]
        //                     }
        //                 };
        //               }),

        //               label: {
        //                 show: true,
        //                 position: 'left',
        //                 distance: 6,
        //                 formatter: p =>
        //                   `${p.data.emp.toLocaleString()} (${p.data.percent.toFixed(1)}%)`,
        //                 fontSize: 11,
        //                 fontWeight: 600,
        //                 color: '#1f2937'
        //               }
        //             },
        //           // ================= SALARY (RIGHT) ================= 
        //             {
        //               name: 'Salary',
        //               type: 'bar',
        //               /*emphasis: {
        //                   focus: 'series',
        //                   scale: true,
        //                   scaleSize: 6,
        //                   itemStyle: {
        //                     shadowBlur: 18,
        //                     shadowOffsetX: 0,
        //                     shadowOffsetY: 4,
        //                     shadowColor: 'rgba(0,0,0,0.35)',
        //                     opacity: 1
        //                   }
        //                 },
        //                 blur: {
        //                   itemStyle: {
        //                     opacity: 1
        //                   }
        //                 },*/
        //               emphasis: { itemStyle: { opacity: 1, shadowBlur: 14, shadowColor: 'rgba(0,0,0,0.25)' } }, 
        //               blur: { itemStyle: { opacity: 0.3 } },
        //               barHeight: 24,
        //               barWidth: 22,
        //               barMinWidth: 12,
        //               barCategoryGap: '50%',
        //               stack: 'total',
        //               data: rows.map((r, i) => {
        //                   const realPercent = salaryPercents[i];
        //                   const displayPercent = normalizePercent(realPercent, maxPercent);

        //                   return {
        //                     value: displayPercent,     // bar width (0–100)
        //                     percent: realPercent,      // real %
        //                     salary: r.salary,
        //                     /*itemStyle: {
        //                       color: COLORS[i % COLORS.length],
        //                       borderRadius: [0, 6, 6, 0]
        //                     }*/
        //                     itemStyle: {
        //                       color: makeGradient(
        //                         GRADIENTS[i % GRADIENTS.length][1],
        //                         GRADIENTS[i % GRADIENTS.length][0],
        //                         false // RIGHT direction
        //                       ),
        //                       borderRadius: [0, 6, 6, 0]
        //                     }
        //                   };
        //                 }),

        //               label: {
        //                 show: true,
        //                 position: 'right',
        //                 distance: 6,
        //                 formatter: p => {
        //                   return `৳${formatMoneyShort(p.data.salary)} (${p.data.percent.toFixed(1)}%)`;
        //                 },
        //                 fontSize: 11,
        //                 fontWeight: 600,
        //                 color: '#1f2937'
        //               }
        //             },

        //             {
        //               name: 'OT-NonOT-Text',
        //               type: 'custom',
        //               emphasis: { itemStyle: { opacity: 1, shadowBlur: 10, shadowColor: 'rgba(0,0,0,0.25)' } }, 
        //               blur: { itemStyle: { opacity: 0.3 } },
        //               z: 100,

        //               renderItem: (params, api) => {
        //                 const i = params.dataIndex;
        //                 const r = rows[i];

        //                 const displayPercent = empDisplayPercents[i];

        //                 // hide if bar is very small visually
        //                 if (displayPercent < 30) return;

        //                 const y = api.coord([0, i])[1];

        //                 // anchor INSIDE employee bar using SAME fake percent
        //                 const x = api.coord(
        //                   [-displayPercent + 3, i]
        //                 )[0];

        //                 return {
        //                   type: 'text',
        //                   style: {
        //                     text: `OT: ${r.ot} | Non-OT: ${r.nonOt}`,
        //                     x,
        //                     y,
        //                     fill: '#000',
        //                     font: '700 10px sans-serif',
        //                     textAlign: 'left',
        //                     textVerticalAlign: 'middle'
        //                   }
        //                 };
        //               },

        //               data: rows.map((_, i) => i)
        //             }
        //         ]
        //     });
            
        //     let activeIndex = null;

        //     const grid = chart.getOption().grid[0];
        //     const gridTop = grid.top;
        //     const gridBottom = grid.bottom;
        //     const gridHeight = chart.getHeight() - gridTop - gridBottom;
        //     const rowHeight = gridHeight / rows.length;
        //     /* ================= FULL ROW HOVER ================= */

        //     chart.getZr().on('mousemove', e => {
        //       const { offsetX: x, offsetY: y } = e;
        //       chart.getDom().style.cursor = 'default';

        //       // LABEL COLUMN ONLY
        //       if (x <= 250 && y >= gridTop && y <= gridTop + gridHeight) {
        //         const index = Math.floor((y - gridTop) / rowHeight);

        //         if (index >= 0 && index < rows.length) {
        //           chart.getDom().style.cursor = 'pointer';

        //           if (activeIndex !== index) {
        //             // downplay previous bar
        //             if (activeIndex !== null) {
        //               chart.dispatchAction({
        //                 type: 'downplay',
        //                 seriesIndex: [0, 1],
        //                 dataIndex: activeIndex
        //               });
        //             }

        //             // highlight new bar
        //             chart.dispatchAction({
        //               type: 'highlight',
        //               seriesIndex: [0, 1],
        //               dataIndex: index
        //             });

        //             hoveredIndex = index;
        //             activeIndex = index;

        //             drawLabelHover(index);
        //             chart.setOption({ yAxis: {} });
        //           }
        //           return;
        //         }
        //       }

        //       // LEAVE LABEL AREA
        //       if (activeIndex !== null) {
        //         chart.dispatchAction({
        //           type: 'downplay',
        //           seriesIndex: [0, 1],
        //           dataIndex: activeIndex
        //         });

        //         hoveredIndex = null;
        //         activeIndex = null;

        //         clearLabelHover();
        //         chart.setOption({ yAxis: {} });
        //       }
        //     });

        //     const drawRowHover = index => {
        //         chart.setOption({
        //           graphic: [{
        //             id: 'row-hover',
        //             type: 'rect',
        //             silent: true,
        //             z: 1,
        //             shape: {
        //               x: 0,
        //               y: gridTop + index * rowHeight,
        //               width: chart.getWidth(),
        //               height: rowHeight
        //             },
        //             style: { fill: 'rgba(59,130,246,0.06)' }
        //           }]
        //         });
        //     };

        //     const clearRowHover = () => {
        //         chart.setOption({
        //           graphic: [{ id: 'row-hover', $action: 'remove' }]
        //         });
        //     };

        //     const drawLabelHover = index => {
        //       chart.setOption({
        //         graphic: [{
        //           id: 'label-row-hover',
        //           type: 'rect',
        //           silent: true,
        //           z: 1, // behind bars
        //           shape: {
        //             x: 0,
        //             y: gridTop + index * rowHeight,
        //             width: chart.getWidth(),
        //             height: rowHeight
        //           },
        //           style: {
        //             fill: 'rgba(59,130,246,0.08)' // 'rgba(59,130,246,0.08)' // background color
        //           }
        //         }]
        //       });
        //     };

        //     const clearLabelHover = () => {
        //       chart.setOption({
        //         graphic: [{ id: 'label-row-hover', $action: 'remove' }]
        //       });
        //     };

        //     chart.getZr().on('mousemove', e => {
        //       const { offsetX: x, offsetY: y } = e;

        //       chart.getDom().style.cursor = 'default';

        //       // left label zone only
        //       if (x <= 250 && y >= gridTop && y <= gridTop + gridHeight) {
        //         const index = Math.floor((y - gridTop) / rowHeight);

        //         if (index >= 0 && index < rows.length) {
        //           chart.getDom().style.cursor = 'pointer';

        //           if (activeIndex !== index) {
        //             if (activeIndex !== null) {
        //               chart.dispatchAction({
        //                 type: 'downplay',
        //                 seriesIndex: [0, 1],
        //                 dataIndex: activeIndex
        //               });
        //             }

        //             chart.dispatchAction({
        //               type: 'highlight',
        //               seriesIndex: [0, 1],
        //               dataIndex: index
        //             });

        //             drawLabelHover(index);
        //             activeIndex = index;
        //           }
        //           return;
        //         }
        //       }

        //       // leave
        //       if (activeIndex !== null) {
        //         chart.dispatchAction({
        //           type: 'downplay',
        //           seriesIndex: [0, 1],
        //           dataIndex: activeIndex
        //         });
        //         clearLabelHover();
        //         activeIndex = null;
        //       }
        //     });
        //     chart.getZr().on('click', e => {
        //       const { offsetX: x, offsetY: y } = e;

        //       // label area only
        //       if (x <= 250 && y >= gridTop && y <= gridTop + gridHeight) {
        //         const index = Math.floor((y - gridTop) / rowHeight);

        //         if (index >= 0 && index < rows.length) {
        //           this.openSunburstModal(rows[index]);
        //         }
        //       }
        //     });

        //     const drawCenterLine = () => {
        //       const xPixel = chart.convertToPixel({ xAxisIndex: 0 }, 0);

        //       chart.setOption({
        //         graphic: [{
        //             id: 'center-line',
        //             type: 'line',
        //             silent: true,
        //             zlevel: 10,
        //             z: 10,  
        //             shape: {
        //                 x1: xPixel,
        //                 y1: chart.getHeight() * 0.08,
        //                 x2: xPixel,
        //                 y2: chart.getHeight() * 0.92
        //             },
        //             style: {
        //                 stroke: '#dfe8e9',
        //                 lineWidth: 2,
        //                 lineDash: [6, 4]
        //             }
        //         }]
        //       });
        //     };

        //     drawCenterLine();
        //     chart.on('resize', drawCenterLine);

        //     chart.off('click');

        //     chart.on('click', params => {
        //       // bar OR custom text
        //       if (
        //         params.seriesType === 'bar' ||
        //         params.seriesType === 'custom'
        //       ) {
        //         const row = rows[params.dataIndex];
        //         this.openSunburstModal(row);
        //       }
        //     });
        //     // window.addEventListener('resize', () => chart.resize());
        // },
        renderDepartmentChart() {
            const chart = echarts.init(this.$refs.departmentChart);
            
            const formatMoneyShort = (value) => {
              if (value >= 1000) {
                return (value / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
              }
              return value.toString();
            };
            const makeGradient = (color1, color2, isLeft = false) => {
              return new echarts.graphic.LinearGradient(
                isLeft ? 1 : 0, 0,
                isLeft ? 0 : 1, 0,
                [
                  { offset: 0, color: color1 },
                  { offset: 1, color: color2 }
                ]
              );
            };
            const make3DGradient = (deep, light, isLeft = false) => {
              return new echarts.graphic.LinearGradient(
                isLeft ? 1 : 0, 0,
                isLeft ? 0 : 1, 0,
                [
                  { offset: 0.0, color: deep },   // depth side
                  { offset: 0.6, color: light },  // main face
                  { offset: 1.0, color: '#ffffffaa' } // bevel highlight
                ]
              );
            };
            const GRADIENTS = [
              ['#73efb6', '#29c27b'],
              ['#6d91ff', '#8ca7fb'],
              ['#f7a277', '#ff8b5c'],
              ['#f4cf7d', '#fac858'],
              ['#4edded', '#0796a6'],
              ['#b48ead', '#9f7aea'],
              ['#f6a57a', '#ff8a5b'],
              ['#a3d9a5', '#5dbb63'],
              ['#fbc531', '#e1a800']
            ];
            const COLORS = [
                '#b5c86b', // olive
                '#6db57f', // green
                '#8dbc6f', // light green
                '#ffc94a', // yellow
                '#ff8a5b', // orange
                '#f2d046', // gold
                '#ffa64d', // orange soft
                '#ffd24a', // yellow soft
                '#ff8c5a'
            ];
            
            const rows = this.departmentSummary.map(d => ({
              name: d.name && d.name.trim() ? d.name : '(Blank)',
              id: d.id || 0,
              emp: d.employee_count || 0,
              ot: d.ot_count || 0,
              nonOt: d.non_ot_count || 0,
              salary: d.salary || 0
            }));
            // console.log(rows)
            const names = rows.map(r => r.name);

            const totalEmp = rows.reduce((s, r) => s + r.emp, 0);
            const totalSalary = rows.reduce((s, r) => s + r.salary, 0);
            
            const salaryPercents = rows.map(r =>
              totalSalary ? (r.salary / totalSalary) * 100 : 0
            );

            const maxPercent = Math.max(...salaryPercents, 0);
            // employee
            const empPercents = rows.map(r =>
              totalEmp ? (r.emp / totalEmp) * 100 : 0
            );

            const maxEmpPercent = Math.max(...empPercents, 0);

            const normalizePercent = (p, maxP) => {
              if (maxP === 0) return 30; // safe fallback

              const MIN = 30;
              const MAX = 80;

              return MIN + (p / maxP) * (MAX - MIN);
            };
            const empDisplayPercents = empPercents.map(p =>
              normalizePercent(p, maxEmpPercent)
            );
            // chart start 
            let hoveredIndex = null;
            chart.setOption({
                backgroundColor: '#ffffff',
                axisPointer: {
                  link: [{ yAxisIndex: 'all' }]
                },
                grid: {
                  left: 250,
                  right: 120,
                  top: 15,
                  bottom: 20
                },

                tooltip: {
                  trigger: 'axis',
                  axisPointer: { type: 'shadow' },
                  formatter: params => {
                    const r = rows[params[0].dataIndex];
                    return `
                        <b>${r.name}</b><br/>
                        Employees: ${r.emp.toLocaleString()}<br/>
                        Salary: ৳${r.salary.toLocaleString()}<br/>
                        OT: ${r.ot.toLocaleString()}<br/>
                        Non-OT: ${r.nonOt.toLocaleString()}<br/>
                    `;
                  }
                },

                xAxis: {
                  type: 'value',
                  min: -100,
                  max: 100,
                  axisLabel: {
                    formatter: v => Math.abs(v) + '%'
                  },

                  axisTick: { show: false },
                  splitLine: {
                    show: true,
                    lineStyle: {
                      color: '#e5e7eb',
                      type: 'dashed'
                    }
                  }
                },

                yAxis: {
                  type: 'category',
                  inverse: true,
                  data: names,
                  axisLine: { show: false },
                  axisTick: { show: false },

                  axisLabel: {
                    margin: 18,
                    fontSize: 14,
                    formatter: (value, index) => {
                      if (index === hoveredIndex) {
                        return `{active|${value}}`;
                      }
                      return value;
                    },
                    rich: {
                      active: {
                        fontWeight: 'bold',
                        color: '#111827'
                      }
                    }
                  }
                },

                series: [
                  // ================= EMPLOYEES (LEFT) ================= 
                    {
                      name: 'Employees',
                      show: true,
                      type: 'bar',
                      /*emphasis: {
                          focus: 'series',
                          scale: true,
                          scaleSize: 6,
                          itemStyle: {
                            shadowBlur: 18,
                            shadowOffsetX: 0,
                            shadowOffsetY: 4,
                            shadowColor: 'rgba(0,0,0,0.35)',
                            opacity: 1
                          }
                        },
                        blur: {
                          itemStyle: {
                            opacity: 1
                          }
                        },*/
                      emphasis: {
                          itemStyle: {
                            shadowBlur: 16,
                            shadowColor: 'rgba(0,0,0,0.35)'
                          }
                        },
                      // emphasis: { itemStyle: { opacity: 1, shadowBlur: 14, shadowColor: 'rgba(0,0,0,0.25)' } }, 
                      blur: { itemStyle: { opacity: 0.3 } },
                      barHeight: 24,
                      barWidth: 22,
                      stack: 'total',
                      barCategoryGap: '50%',

                      data: rows.map((r, i) => {
                        const realPercent = empPercents[i];
                        const displayPercent = normalizePercent(realPercent, maxEmpPercent);

                        return {
                            value: -displayPercent,
                            percent: realPercent,
                            emp: r.emp,
                            /*itemStyle: {
                                color: COLORS[i % COLORS.length],
                                borderRadius: [6, 0, 0, 6]
                            }*/
                            /*itemStyle: {
                              color: makeGradient(
                                GRADIENTS[i % GRADIENTS.length][0],
                                GRADIENTS[i % GRADIENTS.length][1],
                                true // LEFT direction
                              ),
                              borderRadius: [6, 0, 0, 6]
                            }*/
                            itemStyle: {
                              color: make3DGradient(
                                GRADIENTS[i % GRADIENTS.length][0], // deep
                                GRADIENTS[i % GRADIENTS.length][1], // light
                                true
                              ),
                              borderRadius: [10, 0, 0, 10],
                              shadowBlur: 8,
                              shadowOffsetX: -4,
                              shadowColor: 'rgba(0,0,0,0.25)'
                            }
                        };
                      }),

                      label: {
                        show: true,
                        position: 'left',
                        distance: 6,
                        formatter: p =>
                          `${p.data.emp.toLocaleString()} (${p.data.percent.toFixed(1)}%)`,
                        fontSize: 11,
                        fontWeight: 600,
                        color: '#1f2937'
                      }
                    },
                  // ================= SALARY (RIGHT) ================= 
                    {
                      name: 'Salary',
                      type: 'bar',
                      /*emphasis: {
                          focus: 'series',
                          scale: true,
                          scaleSize: 6,
                          itemStyle: {
                            shadowBlur: 18,
                            shadowOffsetX: 0,
                            shadowOffsetY: 4,
                            shadowColor: 'rgba(0,0,0,0.35)',
                            opacity: 1
                          }
                        },
                        blur: {
                          itemStyle: {
                            opacity: 1
                          }
                        },*/
                      emphasis: {
                          itemStyle: {
                            shadowBlur: 16,
                            shadowColor: 'rgba(0,0,0,0.35)'
                          }
                        },
                      // emphasis: { itemStyle: { opacity: 1, shadowBlur: 14, shadowColor: 'rgba(0,0,0,0.25)' } }, 
                      blur: { itemStyle: { opacity: 0.3 } },
                      barHeight: 24,
                      barWidth: 22,
                      barMinWidth: 12,
                      barCategoryGap: '50%',
                      stack: 'total',
                      data: rows.map((r, i) => {
                          const realPercent = salaryPercents[i];
                          const displayPercent = normalizePercent(realPercent, maxPercent);

                          return {
                            value: displayPercent,     // bar width (0–100)
                            percent: realPercent,      // real %
                            salary: r.salary,
                            /*itemStyle: {
                              color: COLORS[i % COLORS.length],
                              borderRadius: [0, 6, 6, 0]
                            }*/
                            /*itemStyle: {
                              color: makeGradient(
                                GRADIENTS[i % GRADIENTS.length][1],
                                GRADIENTS[i % GRADIENTS.length][0],
                                false // RIGHT direction
                              ),
                              borderRadius: [0, 6, 6, 0]
                            }*/
                            itemStyle: {
                              color: make3DGradient(
                                GRADIENTS[i % GRADIENTS.length][0], // deep
                                GRADIENTS[i % GRADIENTS.length][1], // light
                                false
                              ),
                              borderRadius: [0, 10, 10, 0],
                              shadowBlur: 8,
                              shadowOffsetX: 4,
                              shadowColor: 'rgba(0,0,0,0.25)'
                            }
                          };
                        }),

                      label: {
                        show: true,
                        position: 'right',
                        distance: 6,
                        formatter: p => {
                          return `৳${formatMoneyShort(p.data.salary)} (${p.data.percent.toFixed(1)}%)`;
                        },
                        fontSize: 11,
                        fontWeight: 600,
                        color: '#1f2937'
                      }
                    },

                    {
                      name: 'OT-NonOT-Text',
                      type: 'custom',
                      emphasis: { itemStyle: { opacity: 1, shadowBlur: 10, shadowColor: 'rgba(0,0,0,0.25)' } }, 
                      blur: { itemStyle: { opacity: 0.3 } },
                      z: 100,

                      renderItem: (params, api) => {
                        const i = params.dataIndex;
                        const r = rows[i];

                        const displayPercent = empDisplayPercents[i];

                        // hide if bar is very small visually
                        if (displayPercent < 30) return;

                        const y = api.coord([0, i])[1];

                        // anchor INSIDE employee bar using SAME fake percent
                        const x = api.coord(
                          [-displayPercent + 3, i]
                        )[0];

                        return {
                          type: 'text',
                          style: {
                            text: `OT: ${r.ot} | Non-OT: ${r.nonOt}`,
                            x,
                            y,
                            fill: '#000',
                            font: '700 10px sans-serif',
                            textAlign: 'left',
                            textVerticalAlign: 'middle'
                          }
                        };
                      },

                      data: rows.map((_, i) => i)
                    }
                ]
            });
            
            let activeIndex = null;

            const grid = chart.getOption().grid[0];
            const gridTop = grid.top;
            const gridBottom = grid.bottom;
            const gridHeight = chart.getHeight() - gridTop - gridBottom;
            const rowHeight = gridHeight / rows.length;
            /* ================= FULL ROW HOVER ================= */

            chart.getZr().on('mousemove', e => {
              const { offsetX: x, offsetY: y } = e;
              chart.getDom().style.cursor = 'default';

              // LABEL COLUMN ONLY
              if (x <= 250 && y >= gridTop && y <= gridTop + gridHeight) {
                const index = Math.floor((y - gridTop) / rowHeight);

                if (index >= 0 && index < rows.length) {
                  chart.getDom().style.cursor = 'pointer';

                  if (activeIndex !== index) {
                    // downplay previous bar
                    if (activeIndex !== null) {
                      chart.dispatchAction({
                        type: 'downplay',
                        seriesIndex: [0, 1],
                        dataIndex: activeIndex
                      });
                    }

                    // highlight new bar
                    chart.dispatchAction({
                      type: 'highlight',
                      seriesIndex: [0, 1],
                      dataIndex: index
                    });

                    hoveredIndex = index;
                    activeIndex = index;

                    drawLabelHover(index);
                    chart.setOption({ yAxis: {} });
                  }
                  return;
                }
              }

              // LEAVE LABEL AREA
              if (activeIndex !== null) {
                chart.dispatchAction({
                  type: 'downplay',
                  seriesIndex: [0, 1],
                  dataIndex: activeIndex
                });

                hoveredIndex = null;
                activeIndex = null;

                clearLabelHover();
                chart.setOption({ yAxis: {} });
              }
            });

            const drawRowHover = index => {
                chart.setOption({
                  graphic: [{
                    id: 'row-hover',
                    type: 'rect',
                    silent: true,
                    z: 1,
                    shape: {
                      x: 0,
                      y: gridTop + index * rowHeight,
                      width: chart.getWidth(),
                      height: rowHeight
                    },
                    style: { fill: 'rgba(59,130,246,0.06)' }
                  }]
                });
            };

            const clearRowHover = () => {
                chart.setOption({
                  graphic: [{ id: 'row-hover', $action: 'remove' }]
                });
            };

            const drawLabelHover = index => {
              chart.setOption({
                graphic: [{
                  id: 'label-row-hover',
                  type: 'rect',
                  silent: true,
                  z: 1, // behind bars
                  shape: {
                    x: 0,
                    y: gridTop + index * rowHeight,
                    width: chart.getWidth(),
                    height: rowHeight
                  },
                  style: {
                    fill: 'rgba(59,130,246,0.08)' // 'rgba(59,130,246,0.08)' // background color
                  }
                }]
              });
            };

            const clearLabelHover = () => {
              chart.setOption({
                graphic: [{ id: 'label-row-hover', $action: 'remove' }]
              });
            };

            chart.getZr().on('mousemove', e => {
              const { offsetX: x, offsetY: y } = e;

              chart.getDom().style.cursor = 'default';

              // left label zone only
              if (x <= 250 && y >= gridTop && y <= gridTop + gridHeight) {
                const index = Math.floor((y - gridTop) / rowHeight);

                if (index >= 0 && index < rows.length) {
                  chart.getDom().style.cursor = 'pointer';

                  if (activeIndex !== index) {
                    if (activeIndex !== null) {
                      chart.dispatchAction({
                        type: 'downplay',
                        seriesIndex: [0, 1],
                        dataIndex: activeIndex
                      });
                    }

                    chart.dispatchAction({
                      type: 'highlight',
                      seriesIndex: [0, 1],
                      dataIndex: index
                    });

                    drawLabelHover(index);
                    activeIndex = index;
                  }
                  return;
                }
              }

              // leave
              if (activeIndex !== null) {
                chart.dispatchAction({
                  type: 'downplay',
                  seriesIndex: [0, 1],
                  dataIndex: activeIndex
                });
                clearLabelHover();
                activeIndex = null;
              }
            });
            chart.getZr().on('click', e => {
              const { offsetX: x, offsetY: y } = e;

              // label area only
              if (x <= 250 && y >= gridTop && y <= gridTop + gridHeight) {
                const index = Math.floor((y - gridTop) / rowHeight);

                if (index >= 0 && index < rows.length) {
                  this.openSunburstModal(rows[index]);
                }
              }
            });

            const drawCenterLine = () => {
              const xPixel = chart.convertToPixel({ xAxisIndex: 0 }, 0);

              chart.setOption({
                graphic: [{
                    id: 'center-line',
                    type: 'line',
                    silent: true,
                    zlevel: 10,
                    z: 10,  
                    shape: {
                        x1: xPixel,
                        y1: chart.getHeight() * 0.08,
                        x2: xPixel,
                        y2: chart.getHeight() * 0.92
                    },
                    style: {
                        stroke: '#dfe8e9',
                        lineWidth: 2,
                        lineDash: [6, 4]
                    }
                }]
              });
            };

            drawCenterLine();
            chart.on('resize', drawCenterLine);

            chart.off('click');

            chart.on('click', params => {
              // bar OR custom text
              if (
                params.seriesType === 'bar' ||
                params.seriesType === 'custom'
              ) {
                const row = rows[params.dataIndex];
                this.openSunburstModal(row);
              }
            });
            // window.addEventListener('resize', () => chart.resize());
        },
        
        renderLocationChart() {
          const chart = echarts.init(this.$refs.locationChart);

          chart.setOption({
            tooltip: {
              trigger: 'item',
              formatter: ({ name, value, percent }) =>
                `<b>${name}</b><br/>Employees: ${value}<br/>${percent}%`
            },

            legend: {
              orient: 'vertical',
              right: 10,
              top: 'middle',
              width: 140,
              icon: 'rect',
              itemWidth: 14,
              itemHeight: 14,
              itemGap: 14,
              textStyle: {
                fontSize: 14,
                color: '#374151'
              }
            },

            series: [{
              name: 'Employee by Location',
              type: 'pie',
              radius: ['35%', '80%'],
              center: ['32%', '50%'],
              avoidLabelOverlap: true,

              label: {
                show: true,
                position: 'inside',
                fontSize: 13,
                fontWeight: 'bold',
                color: '#fff',
                formatter: p => (p.percent >= 6 ? `${p.percent}%` : '')
              },

              labelLine: {
                show: false
              },

              data: this.locationSummary,

              itemStyle: {
                borderWidth: 2,
                borderColor: '#fff'
              }
            }]
          });

          // Center pin icon (aligned with donut)
          chart.setOption({
            graphic: {
              type: 'image',
              left: '26%',
              top: '50%',
              z: 10,
              // style: {
              //   image: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
              //   width: 36,
              //   height: 36
              // }
            }
          });
        },

        openSunburstModal(row) {
          this.department_chart_modal.loader = true;
          this.department_chart_modal.row = row;
          this.department_chart_modal.data = null;

          $('#chartDetailsModal')
            .off('shown.bs.modal')
            .on('shown.bs.modal', () => {
                // this.initSunburst(row);

                this.loadPieNest(row);
            })
            .modal('show');
        },
        async loadPieNest(row) {
          const res = await axios.get(this.url + '/hr/department-breakdown-data', {
            params: {
              units: this.fields.unit,
              department_id: row.id,
              report_date: this.fields.report_date
            }
          });

          if (res.data.type === 'success') {
            this.sections = res.data.sections;
            this.subsections = res.data.subsections;
            // this.renderPieNest(row.name);
            this.viewMode = 'section';
            this.selectedSection = null;
            this.selectedSubSection = null;
            this.selectedDepartment = {
                name: row.name,
                id: row.id
            };
            this.renderSectionPie(this.selectedDepartment);

          }
        },
        renderSectionPie(department) {
          this.$nextTick(() => {
            if (!this.pieChart) {
              this.pieChart = echarts.init(this.$refs.pieNest);
              this.bindPieClick(); // important
            }
            const totalSalary = this.sections.reduce(
              (sum, i) => sum + Number(i.salary || 0),
              0
            );

            const totalEmp = this.sections.reduce(
              (sum, i) => sum + Number(i.value || 0),
              0
            );

            const option = {
                animation: true,
                animationDuration: 600,
                animationEasing: 'cubicOut',
                tooltip: {
                    trigger: 'item',
                    formatter: (p) => {
                        const salary = Number(p.data.salary || 0);
                        const emp = Number(p.data.value || 0);
                        const percent = totalSalary
                            ? ((salary / totalSalary) * 100).toFixed(2)
                            : '0.00';
                        const emp_percent = p.value
                              ? ((emp / totalEmp) * 100).toFixed(2)
                              : '0.0';

                      return `
                        <b>${p.name}</b><br/>
                        Employees: ${p.value}<br/>
                        Employees %: ${emp_percent}<br/>
                        Salary: ৳${salary.toLocaleString()}<br/>
                        Salary %: ${percent}%
                      `;
                    }
                },

                legend: {
                    type: 'scroll',
                    orient: 'horizontal',
                    top: 0,
                    left: 'center'
                },

                series: [
                    // INNER RING — Department
                    {
                        id: 'department',
                        name: 'Department',
                        type: 'pie',
                        radius: [0, '34%'],
                        center: ['50%', '55%'],
                        universalTransition: true,
                        label: {
                          show: true,
                          position: 'inner',
                          formatter: '{b}',
                          fontSize: 14,
                          color: '#fff'
                        },
                        labelLine: { show: false },
                        data: [{
                            name: department.name,
                            value: totalEmp,
                            salary: totalSalary
                        }]
                    },
                    // section
                    {
                        id: 'section',
                        name: 'Section',
                        type: 'pie',
                        radius: ['40%', '70%'],
                        center: ['50%', '55%'],
                      
                        label: {
                            
                            alignTo: 'edge',
                            edgeDistance: 20,
                            formatter: (p) => {
                                const salary = Number(p.data.salary || 0);
                                const emp = Number(p.data.value || 0);
                                const percent = totalSalary
                                  ? ((salary / totalSalary) * 100).toFixed(2)
                                  : '0.0';
                                const emp_percent = p.value
                                  ? ((emp / totalEmp) * 100).toFixed(2)
                                  : '0.0';

                                return (
                                  `{b|${p.name}}\n` +
                                  `{c|Emp: ${p.value}} {per|${emp_percent}%}\n` +
                                  `{s|৳${salary.toLocaleString()}}  {per|${percent}%}`
                                );
                            },

                            backgroundColor: '#F6F8FC',
                            borderColor: '#8C8D8E',
                            borderWidth: 1,
                            borderRadius: 4,
                            padding: [6, 8],

                            rich: {
                                b: {
                                  fontSize: 13,
                                  fontWeight: 'bold',
                                  lineHeight: 20
                                },
                                c: {
                                  fontSize: 12,
                                  color: '#555',
                                  lineHeight: 18
                                },
                                s: {
                                  fontSize: 12,
                                  color: '#111'
                                },
                                per: {
                                  backgroundColor: '#4C5058',
                                  color: '#fff',
                                  padding: [2, 4],
                                  borderRadius: 4
                                }
                            }
                        },
                        labelLayout: {
                            hideOverlap: true
                        },
                        data: this.sections
                    }
                ]
            };

            this.pieChart.setOption(option, true);
            this.pieChart.resize();
            this.department_chart_modal.loader = false;
          });
        },
        bindPieClick() {
          if (!this.pieChart) return;

          // remove old handlers
          this.pieChart.off('click');

          this.pieChart.on('click', (params) => {
            // Section → Subsection
            if (this.viewMode === 'section') {
                this.selectedSubSection = null;
                this.selectedSection = {
                    id: params.data.id,
                    name: params.name
                }
                this.openSubSection(params.name);
                return;
            }

            // Subsection → Section (click inner ring)
            if (
              this.viewMode === 'subsection' &&
              params.seriesName === 'Section'
            ) {
                this.viewMode = 'section';
                this.selectedSection = null;
                this.selectedSubSection = null;
                this.renderSectionPie(this.selectedDepartment);
            }
            if (
              this.viewMode === 'subsection' &&
              params.seriesName === 'Sub Section'
            ) {
                this.selectedSubSection = {
                    id: params.data.id,
                    name: params.name
                }
              this.openSubSectionEmployeeTable(this.selectedSubSection);
            }
          });
        },
        async openSubSectionEmployeeTable() {
            const payload = {
                unit: this.fields.unit,
                department: this.selectedDepartment.id,
                section: this.selectedSection.id,
                subsection: this.selectedSubSection.id,
                report_date: this.fields.report_date
            };
            $('#employeeModal').modal('show');
            this.employeeModal.loading = true;
            this.employeeModal.title = `${this.selectedDepartment.name} > ${this.selectedSection.name} > ${this.selectedSubSection.name}`;
            this.employeeModal.data = null;
            try {
                const res = await axios.get(
                  this.url + '/hr/employee-by-subsection',
                  { params: payload }
                );

                if (res.data.type === 'success') {
                  this.employeeModal.data = res.data.data;
                }else{
                    $.notify(res.data.message, res.data.type)
                }
            } finally {
                this.employeeModal.loading = false;
            }

        },
        closeModal(id){
            $('#'+id).modal('hide');
        },
        openSubSection(sectionName) {
          this.viewMode = 'subsection';
          // this.selectedSection = sectionName;

          this.filteredSubsections = this.subsections.filter(
            s => s.section === sectionName
          );

          this.renderSubSectionPie(sectionName);
        },
        renderSubSectionPie(section) {
            
          this.$nextTick(() => {
            if (!this.pieChart) {
              this.pieChart = echarts.init(this.$refs.pieNest);
            }

            const subs = this.filteredSubsections;

            const totalSubSalary = subs.reduce(
              (s, i) => s + Number(i.salary || 0), 0
            );

            const totalSubEmp = subs.reduce(
              (s, i) => s + Number(i.value || 0), 0
            );

            const option = {
              title: {
                text: section,
                left: 'center',
                top: 10
              },
              animation: true,
              animationDuration: 600,
              animationEasing: 'cubicOut',
              tooltip: {
                trigger: 'item',
                formatter: (p) => {
                  const salary = Number(p.data.salary || 0);
                  const emp = Number(p.data.value || 0);
                  const percent =
                    p.seriesName === 'Sub Section'
                      ? (salary / totalSubSalary) * 100
                      : 100;

                  return `
                    <b>${p.name}</b><br/>
                    Employees: ${emp}<br/>
                    Salary: ৳${salary.toLocaleString()}<br/>
                    Salary %: ${percent.toFixed(2)}%
                  `;
                }
              },
              legend: {
                  type: 'scroll',
                  orient: 'horizontal',
                  top: 0,
                  left: -1,
                  left: 'left',
                  width: '90%',
                  itemWidth: 18,
                  itemHeight: 12,
                  itemGap: 14,
                  pageIconSize: 12,
                  textStyle: {
                    fontSize: 13
                  }
                },
              series: [
                // INNER RING — SECTION
                {
                    id: 'section',
                    name: 'Section',
                    type: 'pie',
                    radius: [0, '37%'],
                    center: ['50%', '55%'],
                    universalTransition: true,
                    label: {
                      show: true,
                      position: 'inner',
                      formatter: '{b}',
                      fontSize: 14,
                      color: '#fff'
                    },
                    labelLine: { show: false },
                    data: [{
                        name: section,
                        value: totalSubEmp,
                        salary: totalSubSalary
                    }]
                },

                // OUTER RING — SUBSECTIONS
                {
                    id: 'subsection',
                    name: 'Sub Section',
                    type: 'pie',
                    radius: ['45%', '70%'], 
                    center: ['50%', '55%'],
                    universalTransition: true,
                    label: {
                        alignTo: 'edge',
                        edgeDistance: 20,
                        formatter: (p) => {
                          const salary = Number(p.data.salary || 0);
                          const emp = Number(p.data.value || 0);
                          const percent = totalSubSalary
                            ? ((salary / totalSubSalary) * 100).toFixed(2)
                            : '0.0';

                          return (
                            `{b|${p.name}}\n` +
                            `{c|Emp: ${emp}}\n` +
                            `{s|৳${salary.toLocaleString()}} {per|${percent}%}`
                          );
                        },
                        backgroundColor: '#F6F8FC',
                        borderColor: '#8C8D8E',
                        borderWidth: 1,
                        borderRadius: 4,
                        padding: [6, 8],
                        rich: {
                          b: { fontSize: 13, fontWeight: 'bold' },
                          c: { fontSize: 12, color: '#555' },
                          s: { fontSize: 12 },
                          per: {
                            backgroundColor: '#4C5058',
                            color: '#fff',
                            padding: [2, 4],
                            borderRadius: 4
                          }
                        }
                    },
                    labelLayout: { hideOverlap: true },
                    data: subs
                }
              ]
            };

            this.pieChart.setOption(option, true);
            this.pieChart.resize();
          });
        },
        renderPieNest(title) {
          this.$nextTick(() => {
            if (!this.pieChart) {
              this.pieChart = echarts.init(this.$refs.pieNest);
            }
            const totalSubSectionSalary = this.subsections.reduce(
              (sum, i) => sum + Number(i.salary || 0),
              0
            );
            const totalSalary = this.sections.reduce(
              (sum, i) => sum + Number(i.salary || 0),
              0
            );
            const totalEmp = this.subsections.reduce(
              (sum, i) => sum + Number(i.value || 0),
              0
            );
            const option = {
              // title: {
              //   text: `Department – ${title} Breakdown`,
              //   left: 'center',
              //   top: 10
              // },
                tooltip: {
                  trigger: 'item',
                  formatter: (p) => {
                    const salary = Number(p.data.salary || 0);
                    const emp = Number(p.data.value || 0);

                    let salaryPercent = 0;

                    if (p.seriesName === 'Section') {
                      // SECTION % of TOTAL department
                      salaryPercent = totalSalary
                        ? (salary / totalSalary) * 100
                        : 0;
                    } else {
                      // SUB-SECTION % of TOTAL subsections
                      salaryPercent = totalSubSectionSalary
                        ? (salary / totalSubSectionSalary) * 100
                        : 0;
                    }

                    const empPercent = totalEmp
                      ? ((emp / totalEmp) * 100).toFixed(2)
                      : '0.00';

                    return `
                        <b>${p.name}</b><br/>
                        Employees: ${emp}<br/>
                        Employee %: ${empPercent}%<br/>
                        Salary: ৳${salary.toLocaleString()}<br/>
                        Salary %: ${salaryPercent.toFixed(2)}%
                    `;
                  }
                },
                legend: {
                  type: 'scroll',
                  orient: 'horizontal',
                  top: 0,
                  left: -1,
                  left: 'left',
                  width: '90%',
                  itemWidth: 18,
                  itemHeight: 12,
                  itemGap: 14,
                  pageIconSize: 12,
                  textStyle: {
                    fontSize: 13
                  }
                },
              series: [
                // INNER PIE (SECTION)
                {
                  name: 'Section',
                  type: 'pie',
                  radius: [0, '42%'],
                  center: ['50%', '45%'],
                  selectedMode: 'single',
                  label: {
                    position: 'inner',
                    rotate: 'radial',
                    fontSize: 11,
                    formatter: '{b}'
                  },
                  labelLine: { show: false },
                  data: this.sections
                },

                // OUTER PIE (SUB-SECTION)
                {
                  name: 'Sub Section',
                  type: 'pie',
                  radius: ['48%', '68%'],
                  center: ['50%', '45%'],
                  avoidLabelOverlap: true,

                  labelLine: {
                    show: true,
                    length: 30,
                    length2: 18,
                    smooth: false
                  },

                  label: {
                      alignTo: 'edge',
                      edgeDistance: 20,
                      formatter: (p) => {
                        const salary = Number(p.data.salary || 0);
                        const emp = Number(p.data.value || 0);
                        const percent = totalSubSectionSalary
                          ? ((salary / totalSubSectionSalary) * 100).toFixed(2)
                          : '0.0';
                        const emp_percent = p.value
                          ? ((emp / totalEmp) * 100).toFixed(2)
                          : '0.0';

                        return (
                          `{b|${p.name}}\n` +
                          `{c|Emp: ${p.value}} {per|${emp_percent}%}\n` +
                          `{s|৳${salary.toLocaleString()}}  {per|${percent}%}`
                        );
                      },

                      backgroundColor: '#F6F8FC',
                      borderColor: '#8C8D8E',
                      borderWidth: 1,
                      borderRadius: 4,
                      padding: [6, 8],

                      rich: {
                        b: {
                          fontSize: 13,
                          fontWeight: 'bold',
                          lineHeight: 20
                        },
                        c: {
                          fontSize: 12,
                          color: '#555',
                          lineHeight: 18
                        },
                        s: {
                          fontSize: 12,
                          color: '#111'
                        },
                        per: {
                          backgroundColor: '#4C5058',
                          color: '#fff',
                          padding: [2, 4],
                          borderRadius: 4
                        }
                      }
                    },
                  labelLayout: {
                    hideOverlap: true
                  },

                  data: this.subsections
                }
              ]
            };

            // this.pieChart.setOption(option, true);
            this.pieChart.setOption(option);
            this.pieChart.resize();
            this.department_chart_modal.loader = false;
          });
        },
        initSunburst(row) {
          this.$nextTick(() => {
            // dispose old chart safely
            if (this.sunburstChart) {
              this.sunburstChart.dispose();
              this.sunburstChart = null;
            }

            const el = this.$refs.sunburstChart;
            if (!el) return;

            this.sunburstChart = echarts.init(el);

            this.renderSunburst(row);
          });
        },
        async renderSunburst(row) {
          try {
            const response = await axios.get(
              this.url + '/hr/department-breakdown-data',
              {
                params: {
                  units: this.fields.unit,
                  department_id: row.id,
                  report_date: this.fields.report_date
                }
              }
            );

            if (response.data.type !== 'success') {
              $.notify(response.data.message, response.data.type);
              return;
            }

            // store data correctly
            this.sunburstData = {
              name: row.name,
              children: response.data.data
            };
            const option = {
                title: {
                  // text: `Department – ${row.name} Breakdown`,
                  // subtext: 'Section → Sub-section',
                  left: 'center',
                  textStyle: {
                    fontSize: 16,
                    fontWeight: 'bold'
                  }
                },

                /*tooltip: {
                  formatter: d => {
                    if (!d.value) return `<b>${d.name}</b>`;
                    return `<b>${d.name}</b><br/>Employees: ${d.value}`;
                  }
                },*/
                tooltip: {
                  trigger: 'item',
                  formatter: params => {
                    const d = params.data;

                    // show only if total exists
                    if (d && d.total !== undefined) {
                      return `${d.name} : ${d.total}`;
                    }

                    // otherwise show nothing
                    return '';
                  }
                },

                series: [
                  {
                    type: 'sunburst',
                    data: this.sunburstData.children,

                    center: ['55%', '52%'],
                    radius: ['25%', '92%'],

                    nodeClick: 'rootToNode',
                    sort: undefined,

                    emphasis: {
                      focus: 'ancestor'
                    },

                    levels: [
                      {},
                      {
                        r0: '10%',
                        r: '68%',
                        itemStyle: { borderWidth: 2 },
                        label: {
                          // rotate: 'tangential',
                            align: 'right',
                            fontSize: 11
                        }
                      },
                      {
                        r0: '68%',
                        r: '80%',
                        /*label: {
                          position: 'outside',
                          align: 'right',
                          padding: 4,
                          fontSize: 11
                        },*/
                        /*label: {
                          show: true,
                          position: 'outside',
                          minAngle: 6,     // ⬅ hide tiny junk labels
                          padding: [6, 8],
                          width: 140,
                          overflow: 'truncate',
                          backgroundColor: '#F6F8FC',
                          borderColor: '#8C8D8E',
                          borderWidth: 1,
                          borderRadius: 4,

                          formatter: p => {
                            return (
                              `{b|${p.name}}\n` +
                              `{hr|}\n` +
                              `{v|${p.value}}`
                            );
                          },

                          rich: {
                            b: {
                              fontSize: 13,
                              fontWeight: 'bold',
                              color: '#4C5058'
                            },
                            hr: {
                              borderColor: '#8C8D8E',
                              borderWidth: 1,
                              height: 0,
                              width: '100%'
                            },
                            v: {
                              color: '#4C5058',
                              fontSize: 12
                            },
                            p: {
                              color: '#fff',
                              backgroundColor: '#4C5058',
                              padding: [2, 4],
                              borderRadius: 4
                            }
                          }
                        },
                        labelLine: {
                          length: 16,
                          length2: 10,
                          smooth: true
                        }*/
                        label: {
                          position: 'outside',
                          formatter: p => `${p.name}\n${p.data.total}`,
                          fontSize: 12
                        },
                        labelLine: {
                          show: true,
                          length: 18,
                          length2: 10
                        }
                      }
                    ]
                  }
                ]
            };

            this.sunburstChart.setOption(option, true);

            // resize after render
            this.$nextTick(() => {
              setTimeout(() => {
                this.sunburstChart.resize();
              }, 200);
            });

          } catch (error) {
            console.error(error);
            $.notify('Failed to load chart data', 'error');
          } finally {
            this.department_chart_modal.loader = false;
          }
        },
          
        onChangeDate() {
            this.fields.unit = this.unitList.map(unit => Number(unit.id));
            this.unit_check_all = true;
            this.loadData();
        },
        unitChange() {
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitLoadWiseData();
        },
        unitChangeBtn(unitId) {
            this.fields.unit = [unitId];
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitLoadWiseData();
        },
        unitCheckAllBtn() {
            /*if(this.unit_check_all) {
                this.unit_check_all = false;
                this.fields.unit = [];
            } else {
                this.unit_check_all = true;
                this.fields.unit = this.unitList.map(unit => Number(unit.id));
            }*/
            this.unit_check_all = true;
            this.fields.unit = this.unitList.map(unit => Number(unit.id));
            this.loadUnitLoadWiseData();
        },
        unitCheckAll(event) {
            const isChecked = event.target.checked;

            if (isChecked) {
                this.unit_check_all = true;
                this.fields.unit = this.unitList.map(unit => Number(unit.id));

            } else {
                this.unit_check_all = false;
                this.fields.unit = [];
            }
            this.loadUnitLoadWiseData();
        },
        
    },
};
</script>
<style scoped>
    .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 1px;
    }
    .position-relative {
        position: relative !important;
    }
    .overlay {
        position: absolute;
        top: 5px;
        left: 5px;
        z-index: 1;
        width: 99%;
        height: 98%;
        background: #ccc;
        opacity: .6;
    }
    .panel-body {
        padding: 5px 5px;
    }
    .panel-heading {
        padding: 5px 15px;
    }
    .bg-custom {
        background: #0796a6;
        padding-left:5px;
        padding-right:5px;
    }
    .top-search-month{
        width: 200px;
        position: absolute;
        right: 0px;
        margin: 0 auto;
        right: 25px;
        margin-top: -43px;
    }
    .bg-primary-subtle {
        background-color: #ceebee !important;
        color: #089bab;
    }
    .bg-warning-subtle {
        background-color: #fce1d1 !important;
        color: #765b1a !important;
    }
    .bg-danger-subtle {
        background-color: #fbdddd !important;
        color: #eb5757;
    }
    .bg-info-subtle {
        background-color: #9eeaf9 !important;
        color: #089bab;
    }
    .bg-success-subtle {
        background-color: #20c997 !important;
        color: #089bab;
    }
    .bg-dark-subtle {
        background-color: #4dd2e1 !important;
        color: #fff;
    }
    .bg-light-subtle {
        background-color: #70afee !important;
        color: #fff;
    }
    .bg-dark1{
        background-color: #089bab !important;
    }
    .bg-light1 {
        background-color: #05519d !important;
    }
    .card-body {
        padding: 1rem;
    }
    .card-icon i{
        font-size: 40px;
        padding: 7px;
    }

    .bg-custom1 {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
    }
    .production-sidepa {
        margin-left: .5rem !important;
    }
    .efficiency-section {
        min-height: 224px;
    }
    .col-sm-3-5 {
        flex: 0 0 31%;
        max-width: 31%;
    }
    .col-sm-4-5 {
        flex: 0 0 35.65%;
        max-width: 35.65%;
    }
    .prod-min-height {
        min-height: 330px;
    }
    @media (max-width: 479px) {
        .prod-min-height {
            min-height: 70px;
        }
        .col-sm-3-5 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .col-sm-4-5 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .right-modal-width {
            width: 93% !important;
        }
        .top-search-month {
            width: 150px;
            position: absolute;
            margin: 0 auto;
            right: 25px;
            z-index: 1;
            top: 10px;
        }
        .production-sidepa {
            margin-left: 0rem !important;
            margin-bottom: 10px;
        }
        .efficiency-section {
            min-height: 135px;
        }
    }
    .breadcrumb {
        padding: 0.2rem 0.7rem;
        margin-bottom: 0px;

    }
   .breadcrumb>li+li:before {
      display: none;
    }
    .nav-year {
        border-radius: 5px;
        min-width: 65px;
        text-align: center;
    }
    .table-head-menu {
        font-size: 16px;
        padding: 5px;
    }
    .panel {
        border-radius: 7px;
    }
    .table-indigo {
        /*background-color: #b792ff;*/
        background-color: #bfa8ea;
        color: #fff;
        border: 1px solid #b188ff !important;
    }
    .middle-tr td {
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .relative_section {
        position: relative
    }
    .nav-year-active {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
    .nav-year-all:hover {
        background: unset !important;
        color: unset !important;
    }
    .nav-year-all-default {
        background: unset;
        color: #fff;
        border-color: #d3d3d3;
    }
    .nav-year-all-default:hover {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        border-color: #027581;
    }
    .text-warning {
        --bs-text-opacity: 1;
        color: rgba(var(--bs-warning-rgb), var(--bs-text-opacity)) !important;
    }
    .echarts-mark-line path {
      stroke: red !important;
    }
    .row {
        margin-left: 0px;
        margin-right: 0px;
    }
    .bg-light-success-subtle {
        background-color: #bbf2d5db !important;
        color: #089bab;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .sticky-head-sec {
        position: sticky;
        top: 28px;
        background: #c3c3c3;
    }
    .text-black1{
        color: #3d3d3d !important;
    }

    .text-uppercase {
        text-transform: uppercase;
    }

    .gap-x-5 {
        column-gap: calc(var(--spacing) * 5);
    }
    .items-baseline {
        align-items: baseline;
    }
    .text-balance {
        text-wrap: balance;
    }
    .bg-stroke {
        background-color: #dddddd;
    }
    .flex-1 {
        flex: 1;
    }
    .h-px {
        height: 1px;
    }
    .block {
        display: block;
    }
    .nav-year-heading {
        border-radius: 5px;
        width: 100%;
        text-align: center;
        border: 1px solid #a0b6b9;
        box-shadow: 2px 2px 6px 2px #ccc;
        background: #0db5c8;
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
    .nav-year-heading .text-balance {
        color: #067581;
    }
    .sticky-head-dark {
        position: sticky;
        top: 0;
        background: #343a40;
        color: #fff;
    }
    .top-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .percentage {
      font-size: 17px;
      font-weight: bold;
      color: #003366;
      flex-shrink: 0;
      margin-right: 10px;
    }

    .mini-chart {
      width: 100%;
      height: 50px;
      flex-grow: 1;
    }

    .target-row {
      display: flex;
      justify-content: space-between;
      width: 100%;
      margin-top: 5px;
      align-items:center;
    }

    .target-label {
      background: #fff6a0;
      padding: 2px 7px;
      border-radius: 4px;
      font-size: 13px;
      color: #555;
      width:57%;
      border: 1px solid #dedede;
    }

    .target-label span {
      color: red;
      font-weight: bold;
    }
    .change-box {
      color: #fff;
      font-weight: bold;
      border-radius: 4px;
      padding: 1px 12px;
      display: flex;
      align-items: center;
      width:40%;
    }

    .change-box i {
      font-style: normal;
      font-size: 14px;
    }
    .month-btn{
        font-size: 10px;
        font-weight: bold;
        white-space: nowrap;
    }

    .gender-card {
      background: #f7f7f7;
      border-radius: 12px;
      padding: 15px;
    }

    .gender-icon {
      font-size: 48px;
    }

    .female {
      color: #0b7285;
    }

    .male {
      color: #c9b000;
    }

    .ot {
      color: #0b7285;
    }

    .non-ot {
      color: #c9b000;
    }

    .text-female,
    .text-ot {
      color: #0b7285;
      font-weight: bold;
    }

    .text-male,
    .text-non-ot {
      color: #c9b000;
      font-weight: bold;
    }
    .f-12 {
        font-size: 12px;
    }
    .f-13 {
        font-size: 13px;
    }
    .modal-open .apps-modal .modal-dialog {
        max-width: 89%;
        left: 89px;
    }
    .td-padding {
        padding: 7px 10px !important;
    }
    .chartModalContent{
        height:auto;width: 100%;left: 0%;top: 20px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 20px;
    }
    .right-modal-width {
        width: 95% !important;
    }
    .department-chart-wrapper {
          width: 100%;
          overflow-x: hidden;
          overflow-y: hidden;
    }
</style>
