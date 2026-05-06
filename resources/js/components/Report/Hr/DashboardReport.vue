<template>
    <div>
        <div class="dh-header" id="breadcrumbs">
            <div class="dh-header-left-accent"></div>
            <div class="dh-header-content">
                <!-- Nav actions -->
                <div class="dh-nav-actions">
                    <a :href="url+'/'" class="dh-icon-btn" title="Home">
                        <i class="fa fa-home"></i>
                    </a>
                    <a @click="onClickOpenNav" class="dh-icon-btn" title="Navigation Menu">
                        <i class="las la-bars"></i>
                    </a>
                </div>

                <!-- Title block -->
                <div class="dh-title-block">
                    <div class="dh-title-icon-wrap">
                        <i class="las la-users"></i>
                    </div>
                    <div>
                        <div class="dh-title-text">HR Dashboard Report</div>
                        <div class="dh-title-sub">Human Resources · Live Analytics</div>
                    </div>
                </div>

                <!-- Date picker (center) -->
                <div class="dh-date-wrap">
                    <i class="las la-calendar dh-date-icon"></i>
                    <input type="date" v-model="fields.report_date" class="dh-date-input" @input="onChangeDate" />
                </div>

                <!-- Right actions -->
                <div class="dh-right-actions">
                    <a v-if="fields.unit.length == 1"
                       @click="openModalAttendance"
                       class="dh-att-btn">
                        <i class="fa fa-file-text-o"></i>
                        <span>{{ selectedUnit?.name }} Attendance</span>
                    </a>
                </div>
            </div>
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <!-- section start -->
            <div class="sc-stats-row">

                <!-- Budget -->
                <div class="sc-stat-card sc-card-teal">
                    <div class="sc-card-icon-wrap sc-icon-teal">
                        <i class="las la-users"></i>
                    </div>
                    <div class="sc-card-body">
                        <div class="sc-card-value">{{ load_data?.summary?.budget || 0 }}</div>
                        <div class="sc-card-label">Budget</div>
                    </div>
                </div>

                <!-- On-Roll -->
                <!-- <div class="sc-stat-card sc-card-blue">
                    <div class="sc-card-icon-wrap sc-icon-blue">
                        <i class="las la-user-shield"></i>
                    </div>
                    <div class="sc-card-split">
                        <div class="sc-split-item sc-split-border">
                            <div class="sc-card-value sc-val-orange">{{ load_data?.summary?.maternity || 0 }}</div>
                            <div class="sc-card-label nowrap">Maternity</div>
                        </div>
                        <div class="sc-split-item">
                            <div class="sc-card-value">{{ load_data?.summary?.employees || 0 }}</div>
                            <div class="sc-card-label">On-Roll</div>
                        </div>
                    </div>
                </div> -->
                <!-- On-Roll -->
                <div class="sc-stat-card sc-card-blue">
                    <div class="sc-card-icon-wrap sc-icon-blue">
                        <i class="las la-user-shield"></i>
                    </div>

                    <div class="sc-card-split" style="flex-direction: column; gap: 0; align-items: flex-start;">

                        <!-- Line 1: TOTAL -->
                        <div style="display: flex; align-items: baseline; gap: 4px; white-space: nowrap; border-bottom: 1px solid #e0e0e0; padding-bottom: 2px; margin-bottom: 2px; width: 100%;">
                            <span style="font-size: 10px; color: #999; letter-spacing: 0.3px;">TOTAL</span>
                            <span class="sc-card-value" style="line-height: 1; font-size: 18px;">
                                {{ (load_data?.summary?.total_employee || 0) }}
                            </span>
                        </div>

                        <!-- Line 2: Maternity | On-Roll -->
                        <div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">

                            <div style="display: flex; flex-direction: column; align-items: center; line-height: 1;">
                                <span class="sc-val-orange" style="font-size: 13px; font-weight: 700;">{{ load_data?.summary?.maternity || 0 }}</span>
                                <span style="font-size: 9px; color: #999;">Maternity</span>
                            </div>

                            <span style="font-size: 14px; color: #ccc; line-height: 1;">|</span>

                            <div style="display: flex; flex-direction: column; align-items: center; line-height: 1;">
                                <span style="font-size: 13px; font-weight: 700;">{{ load_data?.summary?.employees || 0 }}</span>
                                <span style="font-size: 9px; color: #999;">On-Roll</span>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Present -->
                <div class="sc-stat-card sc-card-green">
                    <div class="sc-card-icon-wrap sc-icon-green">
                        <i class="las la-user-check"></i>
                    </div>
                    <div class="sc-card-body">
                        <div class="sc-card-value">{{ load_data?.summary?.present || 0 }}</div>
                        <div class="sc-card-label">Present</div>
                    </div>
                </div>

                <!-- Leave & Holiday -->
                <div class="sc-stat-card sc-card-cyan">
                    <div class="sc-card-icon-wrap sc-icon-cyan">
                        <i class="las la-calendar-minus"></i>
                    </div>
                    <div class="sc-card-body">
                        <div class="sc-card-value">{{ load_data?.summary?.leave_holiday || 0 }}</div>
                        <div class="sc-card-label nowrap">Leave &amp; Holiday</div>
                    </div>
                </div>

                <!-- Absent (split: Night Shift + Absent) -->
                <div class="sc-stat-card sc-card-red">
                    <div class="sc-card-icon-wrap sc-icon-red">
                        <i class="las la-user-times"></i>
                    </div>
                    <div class="sc-card-split">
                        <div v-if="load_data?.summary?.night_absent > 0" class="sc-split-item sc-split-border">
                            <div class="sc-card-value sc-val-red">{{ load_data?.summary?.night_absent || 0 }}</div>
                            <div class="sc-card-label nowrap">Night Shift</div>
                        </div>
                        <div class="sc-split-item">
                            <div class="sc-card-value sc-val-red">{{ load_data?.summary?.absent || 0 }}</div>
                            <div class="sc-card-label cursor-pointer" @click="absentDetails">Absent</div>
                        </div>
                    </div>
                </div>

                <!-- Operator Absent % -->
                <div class="sc-stat-card sc-card-orange">
                    <div class="sc-card-icon-wrap sc-icon-orange">
                        <a @click="onClickOprSummaryModal('absent')" :title="tooltipAbsentText">
                            <i class="las la-users-cog"></i>
                        </a>
                    </div>
                    <div class="sc-card-split">
                        <div class="sc-split-item sc-split-border">
                            <div class="sc-card-value sc-val-orange">{{ load_data?.summary?.operator_absent_percent || 0 }}%</div>
                            <div class="sc-card-label">Operator</div>
                        </div>
                        <div class="sc-split-item">
                            <div class="sc-card-value sc-val-orange">{{ load_data?.summary?.absent_percent || 0 }}%</div>
                            <div class="sc-card-label">Absent</div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- section -->
            <div class="row">
                <div class="col-md-2 col-sm-12 pr-0">

                    <!-- Units Card -->
                    <div class="lp-card">
                        <div class="lp-card-header">
                            <i class="las la-building"></i>
                            <span>Business Units</span>
                            <a @click="unitCheckAllBtn" class="lp-all-btn ms-auto">All</a>
                        </div>
                        <div class="lp-unit-table-wrap">
                            <table class="lp-unit-table">
                                <thead>
                                    <tr>
                                        <th>Unit</th>
                                        <th>Budget</th>
                                        <th>OnRoll</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="unit in filteredUnits" :key="unit.id"
                                        :class="{ 'lp-row-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }"
                                        @click="unitChangeBtn(unit.id)" class="lp-unit-row">
                                        <td class="lp-unit-name">{{ unit.name || '—' }}</td>
                                        <td>{{ load_data?.data?.unitWiseEmp[unit.id]?.budget || 0 }}</td>
                                        <td>{{ load_data?.data?.unitWiseEmp[unit.id]?.employees || 0 }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- MMR Card -->
                    <div class="lp-card lp-mmr-card">
                        <div class="lp-card-header">
                            <i class="las la-chart-pie"></i>
                            <span>MMR</span>
                        </div>
                        <div class="lp-mmr-body">
                            <div class="lp-mmr-stat lp-mmr-border"
                                 @click="onClickOprSummaryModal('mmr')"
                                 :title="'Employees - '+load_data?.summary?.total_mmr_emp+' , Operator - '+load_data?.summary?.present_operator"
                                 data-toggle="tooltip" data-placement="top">
                                <div class="lp-mmr-value lp-val-teal">{{ load_data?.summary?.mmr || 0 }}</div>
                            </div>
                            <!-- <div class="lp-mmr-stat lp-mmr-border"
                                 @click="onClickOprSummaryModal('onroll_mmr')"
                                 :title="'Employees - '+load_data?.summary?.total_mmr_onroll+' , Operator - '+load_data?.summary?.operator"
                                 data-toggle="tooltip" data-placement="top">
                                <div class="lp-mmr-label">On-roll</div>
                                <div class="lp-mmr-value lp-val-teal">{{ load_data?.summary?.onroll_mmr || 0 }}</div>
                            </div>
                            <div class="lp-mmr-stat"
                                 @click="onClickOprSummaryModal('present_mmr')"
                                 :title="'Employees - '+load_data?.summary?.total_mmr_present+' , Operator - '+load_data?.summary?.present_operator"
                                 data-toggle="tooltip" data-placement="top">
                                <div class="lp-mmr-label">Present</div>
                                <div class="lp-mmr-value lp-val-green">{{ load_data?.summary?.present_mmr || 0 }}</div>
                            </div> -->
                        </div>
                    </div>

                </div>
                <!-- Action Buttons Panel -->
                <div class="col-md-2 col-sm-12 pr-0">
                    <div class="lp-card biz-action-side-panel">
                        <div class="lp-card-header">
                            <i class="las la-sliders-h"></i>
                            <span>Quick Actions</span>
                        </div>
                        <div class="biz-side-actions">
                            <a @click="openModalBudgetActualChart" class="biz-side-btn biz-btn-blue">
                                <div class="biz-side-icon"><i class="fa fa-bar-chart"></i></div>
                                <span>Budget VS Actual</span>
                            </a>
                            <a @click="absentDetails" class="biz-side-btn biz-btn-red">
                                <div class="biz-side-icon"><i class="fa fa-table"></i></div>
                                <span>Absent Analysis</span>
                            </a>
                            <a @click="openModalLineChart" class="biz-side-btn biz-btn-green">
                                <div class="biz-side-icon"><i class="fa fa-line-chart"></i></div>
                                <span>Floor Wise</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Chart Panel -->
                <div class="col-md-8 col-sm-12 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="las la-building" style="font-size:17px;"></i>
                                    <span>Employee by Business Unit</span>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div v-if="loadBusinessMode == 'department'">
                                <div class="row">
                                    <div class="col">
                                        <h4 class="text-right text-primary fwb"><i class="fa fa-users"></i> Employees</h4>
                                    </div>
                                    <div class="col">
                                        <h4 class="text-left text-primary fwb" style="margin-left: 75px;">৳ Salary</h4>
                                    </div>
                                </div>
                                <div class="order-table table-responsive" style="max-height: 280px; overflow: auto">
                                    <div ref="departmentChart" class="department-chart-wrapper" style="height: 620px; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 col-sm-12 pr-0">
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
                                            <td class="text-center">
                                                <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.salary?.salary_payable) || 0 }}</template>
                                            </td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.salary_payable_percent || 0 || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Overtime</td>
                                            <td></td>
                                            <td class="text-center">
                                                <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.salary?.ot_amount) || 0 }}</template>
                                            </td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.ot_amount_percent || 0 || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Allowances(Tiff, Din)</td>
                                            <td></td>
                                            <td class="text-center">
                                                <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.salary?.other_amount) || 0 }}</template>
                                            </td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.other_amount_percent || 0 || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Attendance Bonus/Incentives</td>
                                            <td></td>
                                            <td class="text-center">
                                                <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.salary?.incentive_adjust) || 0 }}</template>
                                            </td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.incentive_adjust_percent || 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Other Cost</td>
                                            <td></td>
                                            <td class="text-center">
                                                <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.salary?.remaining_cost) || 0 }}</template>
                                            </td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.remaining_cost_percent || 0 }}%</td>
                                        </tr>
                                        <!-- <tr>
                                            <td class="text-center">Advance Partial Cost</td>
                                            <td></td>
                                            <td class="text-center">{{ numberFormat(load_data?.summary?.salary?.remaining_cost) || 0 }}</td>
                                            <td class="text-center">{{ load_data?.summary?.salary?.remaining_cost_percent || 0 }}%</td>
                                        </tr> -->
                                        
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-center">Total</td>
                                            <td></td>
                                            <td class="text-center">
                                                <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.salary?.total_payable) || 0 }}</template>
                                            </td>
                                            <td class="text-center">100%</td>
                                        </tr>
                                    </tfoot>
                                </table>    
                            </div>        
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Gender</h4></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive text-center">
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
                <div class="col-md-2 col-sm-12 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading pl-2 pr-0"><h5>Employee by OT/Non-OT</h5></div>
                        <div class="panel-body">
                            <div class="order-table table-responsive text-center">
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
                                      <div class="fwb text-primary f-13 nowrap">Non-OT</div>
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
                <div class="col-md-4 col-sm-12 pr-0">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h4>Employee by Location</h4></div>
                        <div class="panel-body">
                            <div ref="locationChart" class="emp-location-chart" style="width:100%;"></div>
                            <div class="location-legend ms-3"></div>        
                        </div>
                        
                    </div>
                </div>
                
            </div>
            <!-- details -->
            <div>
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col">
                                <h4>
                                    <i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="details_expand = !details_expand" :class="details_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Department Wise Details
                                </h4>
                            </div>
                            <div class="col text-right">
                                <a v-if="fields.unit.length == 1" @click="openModalAttendance" class="btn btn-sm btn-outline-success"><i class="fa fa-file" aria-hidden="true"></i> Attendance Report</a>
                            </div>
                        </div>
                    </div>
                    <div v-if="details_expand" class="panel-body">
                        <div class="order-table table-responsive" style="height: 500px;">
                            <table class="table table-bordered" id="main-summary-table">
                                <thead class="table-info sticky-top-operator">
                                    <tr>
                                        <th class="center vertical-align">Unit</th>
                                        <th class="center vertical-align">Department</th>
                                        <th class="center vertical-align">Section</th>
                                        <th class="center vertical-align">Sub-Section</th>
                                        <th class="center vertical-align">Budget</th>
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
                                                <a class="text-primary"
                                                    @click="onClickEmpDetails({
                                                      unitId: unitId
                                                    })"
                                                >
                                                    {{ load_data.data.getDepartmentSummary[unitId].unit_name }}
                                                </a>
                                            </td>

                                            <!-- DEPARTMENT -->
                                            <td
                                              v-if="secIndex === 0 && subIndex === 0"
                                              :rowspan="dept.rowspan"
                                              class="align-middle"
                                            >
                                                <a class="text-primary"
                                                    @click="onClickEmpDetails({
                                                      unitId: unitId,
                                                      department: { id: dept.department_id, name: dept.department_name }
                                                    })"
                                                >
                                                    {{ dept.department_name }}
                                                </a>
                                              
                                            </td>

                                            <!-- SECTION -->
                                            <td
                                              v-if="subIndex === 0"
                                              :rowspan="sec.rowspan"
                                              class="align-middle"
                                            >
                                                <a class="text-primary"
                                                    @click="onClickEmpDetails({
                                                      unitId: unitId,
                                                      department: { id: dept.department_id, name: dept.name },
                                                      section: { id: sec.section_id, name: sec.section_name }
                                                    })"
                                                >
                                                    {{ sec.section_name }}
                                                </a>
                                            </td>

                                            <!-- SUB-SECTION -->
                                            <td>
                                              <a class="text-primary"
                                                @click="onClickEmpDetails({
                                                  unitId: unitId,
                                                  department: { id: dept.department_id, name: dept.name },
                                                  section: { id: sec.section_id, name: sec.name },
                                                  subsection: { id: sub.subsection_id, name: sub.subsection_name }
                                                })"
                                              >
                                                {{ sub.subsection_name }}
                                              </a>
                                            </td>
                                            <td class="text-right">
                                              {{ sub.total_budget }}
                                            </td>
                                            <!-- EMPLOYEE -->
                                            <td class="text-right">
                                              {{ sub.employee }}
                                            </td>

                                            <td class="text-center">{{ sub.ot }}</td>
                                            <td class="text-center">{{ sub.nonot }}</td>
                                            <td class="text-right">
                                                <template v-if="attributes.salary_access">{{ numberFormat(sub.salary) }}</template>
                                            </td>
                                            <td class="text-center">{{ sub.present }}</td>
                                            <td class="text-center">{{ sub.absent }}</td>
                                            <td v-if="nightAllow" class="text-center">{{ sub.night_absent }}</td>
                                            <td class="text-center">{{ sub.holiday_leave }}</td>
                                            <td class="text-center">{{ sub.absent_pct }}</td>
                                            <td class="text-right text-danger">
                                                <template v-if="attributes.salary_access">{{ numberFormat(sub.absent_salary) }}</template>
                                            </td>

                                          </tr>
                                        </template>
                                        <!-- DEPARTMENT TOTAL ROW -->
                                        <tr class="table-secondary font-weight-bold">
                                          <td colspan="3" class="text-right">
                                            Total - {{ dept.name }}
                                          </td>
                                          <td class="text-right">{{ dept.budget }}</td>
                                          <td class="text-right">{{ dept.employee }}</td>
                                          <td class="text-center">{{ dept.ot }}</td>
                                          <td class="text-center">{{ dept.nonot }}</td>
                                          <td class="text-right">
                                            <template v-if="attributes.salary_access">
                                              {{ numberFormat(dept.salary) }}
                                            </template>
                                          </td>
                                          <td class="text-center">{{ dept.present }}</td>
                                          <td class="text-center">{{ dept.absent }}</td>
                                          <td v-if="nightAllow" class="text-center">{{ dept.night_absent }}</td>
                                          <td class="text-center">{{ dept.holiday_leave }}</td>
                                          <td class="text-center">{{ dept.absent_pct }}</td>
                                          <td class="text-right text-danger">
                                            <template v-if="attributes.salary_access">
                                              {{ numberFormat(dept.absent_salary) }}
                                            </template>
                                          </td>
                                        </tr>
                                      </template>
                                    </template>
                                  </template>
                                </tbody>
                                <tfoot class="table-info sticky-bottom">
                                    <tr>
                                        <th class="text-center" colspan="4">Total</th>
                                        <th class="text-center">{{ load_data?.summary?.budget || 0 }}</th>
                                        <th class="text-center">{{ load_data?.summary?.employees || 0 }}</th>
                                        <th class="text-center">{{ otStats.ot.count }}</th>
                                        <th class="text-center">{{ otStats.non_ot.count }}</th>
                                        <th class="text-right">
                                            <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.total_salary) || 0 }}</template>
                                        </th>
                                        <th class="text-center">{{ load_data?.summary?.present || 0 }}</th>
                                        <th class="text-center">{{ load_data?.summary?.absent || 0 }}</th>
                                        <th v-if="nightAllow" class="text-center">{{ load_data?.summary?.night_absent || 0 }}</th>
                                        <th class="text-center">{{ load_data?.summary?.leave_holiday || 0 }}</th>
                                        <th class="text-center">{{ load_data?.summary?.absent_percent || 0 }}</th>
                                        <th class="text-right text-danger">
                                            <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.absent_salary) || 0 }}</template>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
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
                            <template v-if="viewMode === 'subsection'">
                                <a class="view prev_btn-job" data-placement="top" @click="backToSection()" title="Back to Department" data-original-title="Back to Department">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="text-center right-modal-title capitalize"> Section - {{ viewModeName || '' }} Breakdown </h5>
                            </template>
                            <template v-else>
                                <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('chartDetailsModal')" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Department - {{ department_chart_modal?.row?.name || '' }} Breakdown </h5>
                            </template>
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
                              <div ref="pieNest" style="width: 1000px; height: 850px; margin: 0 auto; min-width: 800px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
        <!-- line chart -->
        <div class="modal right fade" id="lineChartDetailsModal" tabindex="-1" role="dialog" aria-labelledby="chartDetailsModal">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 d-flex">
                            <template>
                                <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('lineChartDetailsModal')" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Line Breakdown </h5>
                            </template>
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
                            <div class="sunburst-modal">
                              <div ref="floorChart" class="tree-chart"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
        <!-- attendance summary chart -->
        <div class="modal right fade" id="attendanceDetailsModal" tabindex="-1" role="dialog" aria-labelledby="attendanceDetailsModal">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 d-flex">
                            <template>
                                <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('attendanceDetailsModal')" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Attendance Summary </h5>
                                <a class="btn btn-sm btn-outline-success ml-5 mr-5" @click="printReport('att-result-content')"><i class="fa fa-print"></i> Print</a>
                                <a @click="excelDownload('att-result-content', 'Attendance-Report')" class="btn btn-sm btn-outline-primary ml-5 mr-5"><i class="fa fa-file-excel-o"></i> Excel</a>
                            </template>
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
                    <div v-if="attSummaryModal.loading" class="att_section">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                    <div v-else class="h-min-400">
                        <div class="modal-content-result" id="att-result-content" style="margin-top: 10px;">
                            <div class="container_top_section">
                                <h3 class="text-center">Daily Attendance Summary Report</h3>
                                <div class="row">
                                    <div class="col-4">
                                        <table class="table table-bordered" style="border: 0px;">
                                            <tr>
                                                <td class="table-active fwb">Date</td>
                                                <td><b class="subhead-right-text">{{ fields.report_date }}</b></td>
                                            </tr>
                                            <tr>
                                                <td class="table-active fwb">Unit</td>
                                                <td><b class="subhead-right-text">{{ selectedUnit?.name }}</b></td>
                                            </tr>
                                            <tr>
                                                <td class="table-active fwb">Total Employee</td>
                                                <td><b class="subhead-right-text">{{ load_data?.summary?.total_mmr_emp || 0 }}</b></td>
                                            </tr>
                                            <tr>
                                                <td class="table-active fwb">On-roll Operator</td>
                                                <td><b class="subhead-right-text">{{ load_data?.summary?.operator || 0 }}</b></td>
                                            </tr>
                                            <tr>
                                                <td class="table-active fwb">Present Operator</td>
                                                <td><b class="subhead-right-text">{{ load_data?.summary?.present_operator || 0 }}</b></td>
                                            </tr>
                                            <!-- <tr>
                                                <td class="table-active fwb">On-roll MMR</td>
                                                <td><b class="subhead-right-text">
                                                    <a class="text-primary" @click="onClickOprSummaryModal('onroll_mmr')">{{ load_data?.summary?.onroll_mmr || 0 }}</a>
                                                </b></td>
                                            </tr>
                                            <tr>
                                                <td class="table-active fwb">Present MMR</td>
                                                <td><b class="subhead-right-text">
                                                    <a class="text-primary" @click="onClickOprSummaryModal('present_mmr')">{{ load_data?.summary?.present_mmr || 0 }}</a>
                                                </b></td>
                                            </tr> --> 
                                            <tr>
                                                <td class="table-active fwb">MMR</td>
                                                <td><b class="subhead-right-text">
                                                    <a class="text-primary" @click="onClickOprSummaryModal('present_mmr')">{{ load_data?.summary?.mmr || 0 }}</a>
                                                </b></td>
                                            </tr> 
                                            <tr>
                                                <td class="table-active fwb">Operator Absent(%)</td>
                                                <td><b class="subhead-right-text">{{ load_data?.summary?.operator_absent_percent || 0 }}%</b></td>
                                            </tr> 
                                            <tr>
                                                <td class="table-active fwb">Day Absent(%)</td>
                                                <td><b class="subhead-right-text">{{ absentPercent(attSummaryModal?.summary?.day?.emp, attSummaryModal?.summary?.day?.absent) || 0 }}%</b></td>
                                            </tr> 
                                            <tr>
                                                <td class="table-active fwb">Night Absent(%)</td>
                                                <td><b class="subhead-right-text">{{ absentPercent(attSummaryModal?.summary?.night?.emp, attSummaryModal?.summary?.night?.absent) || 0 }}%</b></td>
                                            </tr> 
                                            <tr>
                                                <td class="table-active fwb">Total Absent(%)</td>
                                                <td><b class="subhead-right-text">{{ load_data?.summary?.absent_percent || 0 }}%</b></td>
                                            </tr>        
                                        </table>
                                        
                                    </div>
                                    <div class="col-8">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="table-success">
                                                  <th class="p-2">OT/NonOT</th>
                                                  <th class="p-2">Shift</th>
                                                  <th class="p-2">Total Employee</th>
                                                  <th class="p-2">Present</th>
                                                  <th class="p-2">Absent</th>
                                                  <th class="p-2">Holiday</th>
                                                  <th class="p-2">Leave</th>
                                                  <th class="p-2">Absent (%)</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                              <!-- LOOP GROUPS (OT / NON-OT) -->
                                              <template v-for="(group, gIndex) in attSummaryModal?.details">

                                                <!-- SHIFT ROWS -->
                                                <tr v-for="(row, index) in group.data" :key="group.name + '-' + index">

                                                    <!-- OT / NON OT -->
                                                    <td v-if="index === 0" :rowspan="group.data.length + 1">
                                                        {{ group.name }}
                                                    </td>

                                                    <!-- SHIFT -->
                                                    <td>{{ row.shift }}</td>

                                                    <td>
                                                        <a v-if="row.emp > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: row.shiftid,
                                                          report_type: null
                                                        })">
                                                            {{ row.emp }}
                                                        </a>
                                                        <p v-else>{{ row.emp }}</p>
                                                    </td>
                                                    <td>
                                                        <a v-if="row.present > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: row.shiftid,
                                                          report_type: 'p'
                                                        })">
                                                            {{ row.present }}
                                                        </a>
                                                        <p v-else>{{ row.present }}</p>
                                                    </td>
                                                    <td>
                                                        <a v-if="row.absent > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: row.shiftid,
                                                          report_type: 'a'
                                                        })">
                                                            {{ row.absent }}
                                                        </a>
                                                        <p v-else>{{ row.absent }}</p>
                                                    </td>
                                                    <td>
                                                        <a v-if="row.holiday > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: row.shiftid,
                                                          report_type: 'h'
                                                        })">
                                                            {{ row.holiday }}
                                                        </a>
                                                        <p v-else>{{ row.holiday }}</p>
                                                    </td>
                                                    <td>
                                                        <a v-if="row.leave > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: row.shiftid,
                                                          report_type: 'l'
                                                        })">
                                                            {{ row.leave }}
                                                        </a>
                                                        <p v-else>{{ row.leave }}</p>
                                                    </td>
                                                    <td>{{ row.absent_pct }}</td>
                                                </tr>

                                                <!-- GROUP TOTAL -->
                                                <tr class="table-info">
                                                    <td><b>Total</b></td>
                                                    
                                                    <td>
                                                        <a v-if="attSummaryModal?.summary?.[group.keyval]?.emp > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: null,
                                                          report_type: null
                                                        })">
                                                            {{ attSummaryModal?.summary?.[group.keyval]?.emp }}
                                                        </a>
                                                        <p v-else>{{ attSummaryModal?.summary?.[group.keyval]?.emp }}</p>
                                                    </td>
                                                    <td>
                                                        <a v-if="attSummaryModal?.summary?.[group.keyval]?.present > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: null,
                                                          report_type: 'p'
                                                        })">
                                                            {{ attSummaryModal?.summary?.[group.keyval]?.present }}
                                                        </a>
                                                        <p v-else>{{ attSummaryModal?.summary?.[group.keyval]?.present }}</p>
                                                    </td>
                                                    <td>
                                                        <a v-if="attSummaryModal?.summary?.[group.keyval]?.absent > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: null,
                                                          report_type: 'a'
                                                        })">
                                                            {{ attSummaryModal?.summary?.[group.keyval]?.absent }}
                                                        </a>
                                                        <p v-else>{{ attSummaryModal?.summary?.[group.keyval]?.absent }}</p>
                                                        
                                                    </td>
                                                    <td>
                                                        <a v-if="attSummaryModal?.summary?.[group.keyval]?.holiday > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: null,
                                                          report_type: 'h'
                                                        })">
                                                            {{ attSummaryModal?.summary?.[group.keyval]?.holiday }}
                                                        </a>
                                                        <p v-else>{{ attSummaryModal?.summary?.[group.keyval]?.holiday }}</p>
                                                        
                                                    </td>
                                                    <td>
                                                        <a v-if="attSummaryModal?.summary?.[group.keyval]?.leave > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: null,
                                                          department: null,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: group.keyid,
                                                          shift_status: null,
                                                          report_type: 'l'
                                                        })">
                                                            {{ attSummaryModal?.summary?.[group.keyval]?.leave }}
                                                        </a>
                                                        <p v-else>{{ attSummaryModal?.summary?.[group.keyval]?.leave }}</p>
                                                        
                                                    </td>
                                                    <td>
                                                        {{ absentPercent(attSummaryModal?.summary?.[group.keyval]?.emp, attSummaryModal?.summary?.[group.keyval]?.absent) }}
                                                        
                                                    </td>
                                                </tr>

                                              </template>

                                              <!--  DAY / NIGHT SUMMARY -->
                                              <tr class="table-secondary">
                                                <td colspan="2"><b>Day Total</b></td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.day?.emp > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '0',
                                                      report_type: null
                                                    })">
                                                        {{ attSummaryModal?.summary?.day?.emp }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.day?.emp }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.day?.present > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '0',
                                                      report_type: 'p'
                                                    })">
                                                        {{ attSummaryModal?.summary?.day?.present }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.day?.present }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.day?.absent > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '0',
                                                      report_type: 'a'
                                                    })">
                                                        {{ attSummaryModal?.summary?.day?.absent }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.day?.absent }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.day?.holiday > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '0',
                                                      report_type: 'h'
                                                    })">
                                                        {{ attSummaryModal?.summary?.day?.holiday }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.day?.holiday }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.day?.leave > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '0',
                                                      report_type: 'l'
                                                    })">
                                                        {{ attSummaryModal?.summary?.day?.leave }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.day?.leave }}</p>
                                                </td>
                                                <td>
                                                    {{ absentPercent(attSummaryModal?.summary?.day?.emp, attSummaryModal?.summary?.day?.absent) }}
                                                </td>
                                              </tr>

                                              <tr class="table-secondary">
                                                <td colspan="2"><b>Night Total</b></td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.night?.emp > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '1',
                                                      report_type: null
                                                    })">
                                                        {{ attSummaryModal?.summary?.night?.emp }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.night?.emp }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.night?.present > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '1',
                                                      report_type: 'p'
                                                    })">
                                                        {{ attSummaryModal?.summary?.night?.present }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.night?.present }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.night?.absent > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '1',
                                                      report_type: 'a'
                                                    })">
                                                        {{ attSummaryModal?.summary?.night?.absent }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.night?.absent }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.night?.holiday > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '1',
                                                      report_type: 'h'
                                                    })">
                                                        {{ attSummaryModal?.summary?.night?.holiday }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.night?.holiday }}</p>
                                                </td>
                                                <td>
                                                    <a v-if="attSummaryModal?.summary?.night?.leave > 0" class="text-primary"
                                                    @click="onClickSummaryEmpDetails({
                                                      unitId: null,
                                                      department: null,
                                                      section: null,
                                                      subsection: null,
                                                      ot_status: null,
                                                      shift_status: '1',
                                                      report_type: 'l'
                                                    })">
                                                        {{ attSummaryModal?.summary?.night?.leave }}
                                                    </a>
                                                    <p v-else>{{ attSummaryModal?.summary?.night?.leave }}</p>
                                                </td>
                                                <td>
                                                    {{ absentPercent(attSummaryModal?.summary?.night?.emp, attSummaryModal?.summary?.night?.absent) }}
                                                </td>
                                              </tr>


                                              <!-- FINAL TOTAL (OPTIONAL if backend provides) -->
                                              <tr class="bg-primary p-1">
                                                <th colspan="2" class="text-center p-2">Grand Total</th>

                                                <th class="p-2">
                                                  {{ attSummaryModal?.summary?.ot?.emp + attSummaryModal?.summary?.non_ot?.emp }}
                                                </th>

                                                <th class="p-2">
                                                  {{ attSummaryModal?.summary?.ot?.present + attSummaryModal?.summary?.non_ot?.present }}
                                                </th>

                                                <th class="p-2">
                                                  {{ attSummaryModal?.summary?.ot?.absent + attSummaryModal?.summary?.non_ot?.absent }}
                                                </th>

                                                <th class="p-2">
                                                  {{ attSummaryModal?.summary?.ot?.holiday + attSummaryModal?.summary?.non_ot?.holiday }}
                                                </th>

                                                <th class="p-2">
                                                  {{ attSummaryModal?.summary?.ot?.leave + attSummaryModal?.summary?.non_ot?.leave }}
                                                </th>

                                                <th class="p-2">
                                                    {{ load_data?.summary?.absent_percent || 0 }}
                                                </th>
                                              </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>                            
                            <div class="container_content_section">
                                <div class="order-table table-responsive print-full-height">
                                    <table class="table table-bordered" id="main-summary-table">
                                        <thead class="table-info sticky-top-operator">
                                            <tr>
                                                <th class="center vertical-align">Unit</th>
                                                <th class="center vertical-align">Department</th>
                                                <th class="center vertical-align">Section</th>
                                                <th class="center vertical-align">Sub-Section</th>
                                                <th class="center vertical-align">Budget</th>
                                                <th class="center vertical-align">Employee</th>

                                                <th class="center vertical-align">OT</th>
                                                <th class="center vertical-align">Non OT</th>
                                                <!-- <th class="center vertical-align">Salary</th> -->
                                                <th class="center vertical-align">Present</th>
                                                <th class="center vertical-align">Absent</th>
                                                <th v-if="nightAllow" class="center vertical-align">Night Shift</th>
                                                <th class="center vertical-align nowrap">Holiday & Leave</th>
                                                <th class="center vertical-align">Absent%</th>
                                                <!-- <th class="center vertical-align nowrap">Salary Absent</th> -->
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
                                                        <a class="text-primary"
                                                            @click="onClickEmpDetails({
                                                              unitId: unitId
                                                            })"
                                                        >
                                                            {{ load_data.data.getDepartmentSummary[unitId].unit_name }}
                                                        </a>
                                                    </td>

                                                    <!-- DEPARTMENT -->
                                                    <td
                                                      v-if="secIndex === 0 && subIndex === 0"
                                                      :rowspan="dept.rowspan"
                                                      class="align-middle"
                                                    >
                                                        <a class="text-primary"
                                                            @click="onClickEmpDetails({
                                                              unitId: unitId,
                                                              department: { id: dept.department_id, name: dept.department_name }
                                                            })"
                                                        >
                                                            {{ dept.department_name }}
                                                        </a>
                                                      
                                                    </td>

                                                    <!-- SECTION -->
                                                    <td
                                                      v-if="subIndex === 0"
                                                      :rowspan="sec.rowspan"
                                                      class="align-middle"
                                                    >
                                                        <a class="text-primary"
                                                            @click="onClickEmpDetails({
                                                              unitId: unitId,
                                                              department: { id: dept.department_id, name: dept.name },
                                                              section: { id: sec.section_id, name: sec.section_name }
                                                            })"
                                                        >
                                                            {{ sec.section_name }}
                                                        </a>
                                                    </td>

                                                    <!-- SUB-SECTION -->
                                                    <td :style="sub.is_operator == 1?'background: #ffabab; color: #000000;':''">
                                                      <a class="text-primary"
                                                        @click="onClickEmpDetails({
                                                          unitId: unitId,
                                                          department: { id: dept.department_id, name: dept.name },
                                                          section: { id: sec.section_id, name: sec.name },
                                                          subsection: { id: sub.subsection_id, name: sub.subsection_name }
                                                        })"
                                                      >
                                                        {{ sub.subsection_name }}
                                                      </a>
                                                    </td>
                                                    <td class="text-right">
                                                      {{ sub.total_budget }}
                                                    </td>
                                                    <!-- EMPLOYEE -->
                                                    <td class="text-right">
                                                      <a class="text-primary"
                                                        @click="onClickEmpDetails({
                                                          unitId: unitId,
                                                          department: { id: dept.department_id, name: dept.name },
                                                          section: { id: sec.section_id, name: sec.name },
                                                          subsection: { id: sub.subsection_id, name: sub.subsection_name }
                                                        })"
                                                      >{{ sub.employee }}</a>
                                                    </td>

                                                    <td class="text-center">
                                                        <a v-if="sub.ot > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: sec.section_id,
                                                          subsection: sub.subsection_id,
                                                          ot_status: '1',
                                                          shift_status: null,
                                                          report_type: null
                                                        })">
                                                            {{ sub.ot }}
                                                        </a>
                                                        <p v-else>{{ sub.ot }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                        <a v-if="sub.nonot > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: sec.section_id,
                                                          subsection: sub.subsection_id,
                                                          ot_status: '0',
                                                          shift_status: null,
                                                          report_type: null
                                                        })">
                                                            {{ sub.nonot }}
                                                        </a>
                                                        <p v-else>{{ sub.nonot }}</p>
                                                    </td>
                                                    <!-- <td class="text-right">
                                                        <template v-if="attributes.salary_access">{{ numberFormat(sub.salary) }}</template>
                                                    </td> -->
                                                    <td class="text-center">
                                                        <a v-if="sub.present > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: sec.section_id,
                                                          subsection: sub.subsection_id,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'p'
                                                        })">
                                                            {{ sub.present }}
                                                        </a>
                                                        <p v-else>{{ sub.present }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                        <a v-if="sub.absent > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: sec.section_id,
                                                          subsection: sub.subsection_id,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'a'
                                                        })">
                                                            {{ sub.absent }}
                                                        </a>
                                                        <p v-else>{{ sub.absent }}</p>
                                                    </td>
                                                    <td v-if="nightAllow" class="text-center">
                                                        <a v-if="sub.night_absent > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: sec.section_id,
                                                          subsection: sub.subsection_id,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'na'
                                                        })">
                                                            {{ sub.night_absent }}
                                                        </a>
                                                        <p v-else>{{ sub.night_absent }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                        <a v-if="sub.holiday_leave > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: sec.section_id,
                                                          subsection: sub.subsection_id,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'hl'
                                                        })">
                                                            {{ sub.holiday_leave }}
                                                        </a>
                                                        <p v-else>{{ sub.holiday_leave }}</p>
                                                    </td>
                                                    <td class="text-center">{{ sub.absent_pct }}</td>
                                                    <!-- <td class="text-right text-danger">
                                                        <template v-if="attributes.salary_access">{{ numberFormat(sub.absent_salary) }}</template>
                                                    </td> -->

                                                  </tr>
                                                </template>
                                                <!-- DEPARTMENT TOTAL ROW -->
                                                <tr class="table-secondary font-weight-bold">
                                                    <td colspan="3" class="text-right">
                                                        Total - {{ dept.name }}
                                                    </td>
                                                    <td class="text-right">{{ dept.budget }}</td>
                                                    <td class="text-right">
                                                        <a v-if="dept.employee > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: null
                                                        })">
                                                            {{ dept.employee }}
                                                        </a>
                                                        <p v-else>{{ dept.employee }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                        <a v-if="dept.ot > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: '1',
                                                          shift_status: null,
                                                          report_type: null
                                                        })">
                                                            {{ dept.ot }}
                                                        </a>
                                                        <p v-else>{{ dept.ot }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                        <a v-if="dept.nonot > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: '0',
                                                          shift_status: null,
                                                          report_type: null
                                                        })">
                                                            {{ dept.nonot }}
                                                        </a>
                                                        <p v-else>{{ dept.nonot }}</p>
                                                    </td>
                                                      
                                                    <td class="text-center">
                                                         <a v-if="dept.present > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'p'
                                                        })">
                                                            {{ dept.present }}
                                                        </a>
                                                        <p v-else>{{ dept.present }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                         <a v-if="dept.absent > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'a'
                                                        })">
                                                            {{ dept.absent }}
                                                        </a>
                                                        <p v-else>{{ dept.absent }}</p>
                                                    </td>
                                                    <td v-if="nightAllow" class="text-center">
                                                         <a v-if="dept.night_absent > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'na'
                                                        })">
                                                            {{ dept.night_absent }}
                                                        </a>
                                                        <p v-else>{{ dept.night_absent }}</p>
                                                    </td>
                                                    <td class="text-center">
                                                         <a v-if="dept.holiday_leave > 0" class="text-primary"
                                                        @click="onClickSummaryEmpDetails({
                                                          unitId: unitId,
                                                          department: dept.department_id,
                                                          section: null,
                                                          subsection: null,
                                                          ot_status: null,
                                                          shift_status: null,
                                                          report_type: 'hl'
                                                        })">
                                                            {{ dept.holiday_leave }}
                                                        </a>
                                                        <p v-else>{{ dept.holiday_leave }}</p>
                                                    </td>
                                                    <td class="text-center">{{ dept.absent_pct }}</td>
                                                  
                                                </tr>
                                              </template>
                                            </template>
                                          </template>
                                        </tbody>
                                        <tfoot class="table-info sticky-bottom">
                                            <tr>
                                                <th class="text-center" colspan="4">Total</th>
                                                <th class="text-center">{{ load_data?.summary?.budget || 0 }}</th>
                                                <th class="text-center">{{ load_data?.summary?.employees || 0 }}</th>
                                                <th class="text-center">{{ otStats.ot.count }}</th>
                                                <th class="text-center">{{ otStats.non_ot.count }}</th>
                                                <!-- <th class="text-right">
                                                    <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.total_salary) || 0 }}</template>
                                                </th> -->
                                                <th class="text-center">{{ load_data?.summary?.present || 0 }}</th>
                                                <th class="text-center">{{ load_data?.summary?.absent || 0 }}</th>
                                                <th v-if="nightAllow" class="text-center">{{ load_data?.summary?.night_absent || 0 }}</th>
                                                <th class="text-center">{{ load_data?.summary?.leave_holiday || 0 }}</th>
                                                <th class="text-center">{{ load_data?.summary?.absent_percent || 0 }}</th>
                                                <!-- <th class="text-right text-danger">
                                                    <template v-if="attributes.salary_access">{{ numberFormat(load_data?.summary?.absent_salary) || 0 }}</template>
                                                </th> -->
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>     
                            </div>                            
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
        <!-- absent details -->
        <div class="modal right fade" id="absentDetailsModal" tabindex="-1" role="dialog" aria-labelledby="absentDetailsModal">
          <div class="modal-dialog modal-lg " :class="{
                    'right-modal-absent': !load_absent_data.display_category,
                    'right-modal-width': load_absent_data.display_category
                  }"
                role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-10 d-flex">
                            <template>
                                <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('absentDetailsModal')" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Absent Summary </h5>
                                <template v-if="!load_absent_data.loader">
                                    <a
                                        @click.prevent="load_absent_data.display_mode !== 'chart' && onClickChangeMode('chart')"
                                        class="btn btn-sm ml-2 mr-2"
                                        :class="load_absent_data.display_mode == 'chart' ? 'btn-success' : 'btn-outline-success'"
                                        :disabled="load_absent_data.display_mode == 'chart'"
                                    >
                                        <i class="fa fa-bar-chart" aria-hidden="true"></i> Chart
                                    </a>

                                    <a
                                        @click.prevent="load_absent_data.display_mode !== 'table' && onClickChangeMode('table')"
                                        class="btn btn-sm ml-2 mr-2"
                                        :class="load_absent_data.display_mode == 'table' ? 'btn-success' : 'btn-outline-success'"
                                        :disabled="load_absent_data.display_mode == 'table'"
                                    >
                                      <i class="fa fa-table" aria-hidden="true"></i> Table
                                    </a>
                                </template>
                            </template>
                        </div>
                        <div class="col-md-2 d-flex justify-content-end">
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div v-if="load_absent_data.loader" class="att_section">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                    <div v-else class="h-min-400">
                        <div class="modal-content-result" id="att-result-content" style="margin-top: 10px;">
                            <div class="filter-content">
                                <div class="row">
                                    <div class="col">
                                        <input type="date" v-model="fields.start_date" class="form-control" placeholder="Enter start date">
                                    </div>
                                    <div class="col">
                                        <input type="date" v-model="fields.end_date" :max="today" class="form-control" placeholder="Enter start date">
                                    </div>
                                    <div class="col-2">
                                        <a @click="loadAbsentData" class="btn btn-sm btn-outline-success"><i class="fa fa-search"></i></a>
                                    </div>
                                    <template v-if="load_absent_data.display_category != null">
                                        <div class="col">
                                            <a
                                              @click.prevent="load_absent_data.display_category !== 'department' && onClickChangeCategory('department')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_absent_data.display_category == 'department' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Department
                                            </a>

                                            <a
                                              @click.prevent="load_absent_data.display_category !== 'floor' && onClickChangeCategory('floor')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_absent_data.display_category == 'floor' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Floor
                                            </a>
                                            <a
                                              @click.prevent="load_absent_data.display_category !== 'line' && onClickChangeCategory('line')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_absent_data.display_category == 'line' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Line
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <br>
                            <div v-if="load_absent_data.display_mode == 'table'" class="load_content">
                                <div style="width: 100%;">
                                    <table class="table table-sm table-bordered w-100 mb-1">
                                        <thead class="table-dark">
                                            <tr class="sticky-head-dark">
                                                <th class="text-center text-white">Date</th>
                                                <th class="text-center text-white">Absent</th>
                                                <th nowrap class="text-center text-white">Absent(%)</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <tr v-if="fields.current_date_status == 1">
                                                <td nowrap class="text-center table-active">
                                                  {{ formatDate(fields.report_date) }}
                                                </td>
                                                <td class="text-center">{{ load_data?.summary?.absent || 0 }}</td>
                                                <td class="text-center">{{ load_data?.summary?.absent_percent || 0 }}%</td>
                                            </tr> -->
                                            <template v-for="(abs, k) in load_absent_data.date_wise_absent_summary">
                                                <tr>
                                                    <td nowrap class="text-center table-active">{{ k }}</td>
                                                    <td class="text-center">{{ abs.absent_count }}</td>
                                                    <td class="text-center">{{ parseFloat(abs.absent_percent).toFixed(2) }}%</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <template v-else>
                                <template v-if="load_absent_data.display_category == null">
                                    <div>
                                        <a
                                          @click.prevent="load_absent_data.display_category !== 'department' && onClickChangeCategory('department')"
                                          class="btn btn-sm ml-2 mr-2"
                                          :class="load_absent_data.display_category == 'department' ? 'btn-primary' : 'btn-outline-primary'"
                                        >
                                          <i class="fa fa-area-chart"></i> Department
                                        </a>

                                        <a
                                          @click.prevent="load_absent_data.display_category !== 'floor' && onClickChangeCategory('floor')"
                                          class="btn btn-sm ml-2 mr-2"
                                          :class="load_absent_data.display_category == 'floor' ? 'btn-primary' : 'btn-outline-primary'"
                                        >
                                          <i class="fa fa-area-chart"></i> Floor
                                        </a>
                                        <a
                                          @click.prevent="load_absent_data.display_category !== 'line' && onClickChangeCategory('line')"
                                          class="btn btn-sm ml-2 mr-2"
                                          :class="load_absent_data.display_category == 'line' ? 'btn-primary' : 'btn-outline-primary'"
                                        >
                                          <i class="fa fa-area-chart"></i> Line
                                        </a>
                                    </div>
                                </template>
                                
                                <!-- TABS -->
                                <div class="mb-3 mt-3">
                                    <button
                                      v-for="(item, index) in load_absent_data.category_wise_data"
                                      :key="(item.floor || item.name) + '-' + index"
                                      @click="activeTab = index"
                                      :class="activeTab === index ? 'btn btn-primary' : 'btn btn-outline-primary'"
                                      class="btn btn-sm mr-2 mb-2"
                                    >
                                      {{ item.floor || item.name }}
                                    </button>
                                </div>

                                <!-- LINE MODE -->
                                <div v-if="load_absent_data.display_category === 'line' && currentItem">

                                    <div
                                      v-for="(line, lIndex) in currentItem.lines"
                                      :key="line.line + '-' + lIndex"
                                      class="mb-5"
                                    >
                                      <h5>Line {{ line.line }}</h5>

                                      <div
                                        :id="'chart-line-' + activeTab + '-' + lIndex"
                                        style="height:300px;"
                                      ></div>
                                    </div>

                                </div>

                                <!-- FLOOR / DEPARTMENT MODE -->
                                <div v-else-if="currentItem">

                                    <div
                                      :id="'chart-main-' + activeTab"
                                      style="height:400px;"
                                    ></div>

                                </div>
                            </template>                           
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
        <!-- budget vs actual details -->
        <div class="modal right fade" id="budgetActualDetailsModal" tabindex="-1" role="dialog" aria-labelledby="budgetActualDetailsModal">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-10 d-flex">
                            <template>
                                <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('budgetActualDetailsModal')" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Budget Vs Actual Summary </h5>
                                
                            </template>
                        </div>
                        <div class="col-md-2 d-flex justify-content-end">
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div v-if="load_budget_actual_data.loader" class="att_section">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                    <div v-else class="h-min-400">
                        <div class="modal-content-result" id="att-result-content" style="margin-top: 10px;">
                            <div class="filter-content">
                                <div class="row">
                                    <template v-if="load_budget_actual_data.activeLevel != null">
                                        <div class="col">
                                            <a v-if="fields?.unit?.length > 1"
                                              @click.prevent="onChangeBudgetActiveLevel('unit')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_budget_actual_data.activeLevel == 'unit' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Unit
                                            </a>
                                            <a v-if="['department', 'section', 'subsection'].includes(load_budget_actual_data.activeLevel)"
                                            @click.prevent="onChangeBudgetActiveLevel('department')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_budget_actual_data.activeLevel == 'department' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Department
                                            </a>

                                            <a v-if="['section', 'subsection'].includes(load_budget_actual_data.activeLevel)"
                                              @click.prevent="onChangeBudgetActiveLevel('section')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_budget_actual_data.activeLevel == 'section' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Section
                                            </a>
                                            <a v-if="load_budget_actual_data.activeLevel == 'subsection'"
                                              @click.prevent="onChangeBudgetActiveLevel('subsection')"
                                              class="btn btn-sm ml-2 mr-2"
                                              :class="load_budget_actual_data.activeLevel == 'subsection' ? 'btn-primary' : 'btn-outline-primary'"
                                            >
                                              <i class="fa fa-area-chart"></i> Sub Section
                                            </a>
                                             
                                        </div>
                                        <div class="col">
                                          <b
                                            class="cursor-pointer text-primary"
                                            @click="onClickChartTitle"
                                          >
                                            {{ chartTitle }}
                                          </b>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <br>
                            <!-- <button
                              v-if="load_budget_actual_data.activeLevel !== 'department'"
                              @click="goBack"
                              class="btn btn-sm btn-secondary mb-2"
                            >
                              ← Back
                            </button> -->

                            <template>
                                <div ref="budgetChart" style="height:600px;"></div>
                            </template>                           
                        </div>
                    </div>
                </div>

            </div>
          </div>
        </div>
        <!-- operator modal department -> section -> subsection mmr/absent -->
        <div class="modal right fade" id="operatorSummaryModal" tabindex="-1" role="dialog" aria-labelledby="operatorSummaryModal">
          <div class="modal-dialog modal-lg right-modal-operator" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" @click="closeModal('operatorSummaryModal')" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> {{ operatorSummaryModal.title }} </h5>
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
                            <div v-if="operatorSummaryModal.loading" class="ot_section">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                            </div>
                            <div v-else >
                                <template v-if="operatorSummaryModal.category == 'absent'">
                                    <div class="row">
                                        <div class="col-8"></div>
                                        <div class="col-4">
                                            <table class="table table-bordered" id="main-summary-table">
                                                <thead class="table-success">
                                                    <tr>
                                                        <th class="center vertical-align">Others</th>
                                                        <th class="center vertical-align">Operator</th>
                                                        <th class="center vertical-align">Operator %</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <td class="center vertical-align">{{ parseInt((load_data?.summary?.absent || 0) - (load_data?.summary?.operator_absent || 0))}}</td>
                                                    <td class="center vertical-align">{{ load_data?.summary?.operator_absent || 0 }}</td>
                                                    <td class="center vertical-align">{{ load_data?.summary?.operator_absent_percent || 0 }}%</td>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="row">
                                        <div class="col-8"></div>
                                        <div class="col-4">
                                            <table class="table table-bordered" id="main-summary-table">
                                                <thead class="table-success">
                                                    <tr>
                                                        <th class="center vertical-align">Employees</th>
                                                        <th class="center vertical-align">Operator</th>
                                                        <th class="center vertical-align">MMR</th>
                                                    </tr>
                                                </thead>
                                                
                                                <tbody>
                                                    <template v-if="operatorSummaryModal.category == 'onroll_mmr'">
                                                        <td class="center vertical-align">{{ load_data?.summary?.total_mmr_onroll }}</td>
                                                        <td class="center vertical-align">{{ load_data?.summary?.operator }}</td>
                                                        <td class="center vertical-align">{{ load_data?.summary?.onroll_mmr || 0 }}</td>
                                                    </template>

                                                    <template v-if="operatorSummaryModal.category == 'present_mmr'">
                                                        <td class="center vertical-align">{{ load_data?.summary?.total_mmr_present }}</td>
                                                        <td class="center vertical-align">{{ load_data?.summary?.present_operator }}</td>
                                                        <td class="center vertical-align">{{ load_data?.summary?.present_mmr || 0 }}</td>
                                                    </template>
                                                    <template v-if="operatorSummaryModal.category == 'mmr'">
                                                        <td class="center vertical-align">{{ load_data?.summary?.total_mmr_emp }}</td>
                                                        <td class="center vertical-align">{{ load_data?.summary?.present_operator }}</td>
                                                        <td class="center vertical-align">{{ load_data?.summary?.mmr || 0 }}</td>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </template>
                                <div class="order-table table-responsive" style="max-height: calc(100vh - 110px)">
                                    
                                    <table class="table table-bordered" id="main-summary-table">
                                        <thead class="table-info">
                                            <tr class="sticky-top-operator">
                                                <th class="center vertical-align">Unit</th>
                                                <th class="center vertical-align">Department</th>
                                                <th class="center vertical-align">Section</th>
                                                <th class="center vertical-align">Sub-Section</th>
                                                <template v-if="operatorSummaryModal.category == 'absent'">
                                                    <th class="center vertical-align">Absent</th>
                                                    <th class="center vertical-align">Absent%</th>
                                                </template>
                                                <template v-else>
                                                    <th class="center vertical-align">Operator</th>
                                                </template>
                                                <template v-if="operatorSummaryModal.category == 'present_mmr'">
                                                    <th class="center vertical-align nowrap">Present Operator</th>
                                                </template>
                                                
                                            </tr>
                                        </thead>

                                        <tbody>
                                          <template v-for="unitId in fields.unit">
                                            <template
                                              v-if="operatorSummaryModal?.data?.[unitId]"
                                            >
                                              <template
                                                v-for="(dept, deptIndex) in operatorSummaryModal?.data?.[unitId].data"
                                                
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
                                                      :rowspan="operatorSummaryModal.data[unitId].rowspan"
                                                      class="center align-middle"
                                                    >
                                                      {{ operatorSummaryModal.data[unitId].name }}
                                                    </td>

                                                    <!-- DEPARTMENT -->
                                                    <td
                                                      v-if="secIndex === 0 && subIndex === 0"
                                                      :rowspan="dept.rowspan"
                                                      class="align-middle"
                                                    >
                                                      {{ dept.name }}
                                                    </td>

                                                    <!-- SECTION -->
                                                    <td
                                                      v-if="subIndex === 0"
                                                      :rowspan="sec.rowspan"
                                                      class="align-middle"
                                                    >
                                                      {{ sec.name }}
                                                    </td>

                                                    <!-- SUB-SECTION -->
                                                    <td :style="sub.is_operator == 1?'background: #ffabab; color: #000000;':''">
                                                        <a
                                                            @click="onClickEmpDetails({
                                                              unitId: unitId,
                                                              department: { id: dept.department_id, name: dept.name },
                                                              section: { id: sec.section_id, name: sec.name },
                                                              subsection: { id: sub.subsection_id, name: sub.name }
                                                            })"
                                                          >
                                                            {{ sub.name }}
                                                        </a>
                                                    </td>
                                                    <template v-if="operatorSummaryModal.category == 'absent'">
                                                        <td class="text-center" :style="sub.is_operator == 1?'background: #ffabab; color: #000000;':''">{{ sub.absent }}</td>
                                                        <td class="text-center" :style="sub.is_operator == 1?'background: #ffabab; color: #000000;':''">{{ sub.absent_pct }}</td>
                                                    </template>
                                                    <template v-else>
                                                        <td class="text-right">
                                                          {{ sub.employee }}
                                                        </td>
                                                    </template>
                                                    <template v-if="operatorSummaryModal.category == 'present_mmr'">
                                                        <td class="text-center">{{ sub.present }}</td>
                                                    </template>

                                                    <!-- EMPLOYEE -->
                                                    <!-- <td class="text-right">
                                                      {{ sub.employee }}
                                                    </td>

                                                    <td class="text-center">{{ sub.ot }}</td>
                                                    <td class="text-center">{{ sub.nonot }}</td>
                                                    <td class="text-right">{{ numberFormat(sub.salary) }}</td>
                                                    <td class="text-center">{{ sub.present }}</td>
                                                    
                                                    <td v-if="nightAllow" class="text-center">{{ sub.night_absent }}</td>
                                                    <td class="text-center">{{ sub.holiday_leave }}</td>
                                                    
                                                    <td class="text-right text-danger">{{ numberFormat(sub.absent_salary) }}</td> -->

                                                  </tr>
                                                </template>
                                              </template>
                                            </template>
                                          </template>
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
                            <a @click="excelDownload('printArea', 'Employee-List')" class="btn btn-sm btn-success"> <i class="fa fa-file-excel-o"></i> Excel</a>
                            &nbsp; &nbsp;
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            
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
                                <div class="order-table table-responsive" id="printArea" style="max-height: calc(100vh - 110px)">
                                    <table class="table table-bordered" id="main-summary-table">
                                        <thead class="table-primary sticky-top">
                                            <tr>
                                                <th class="center vertical-align">SL</th>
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
                                            <tr v-for="(row, i) in employeeModal?.data">
                                                <td>{{ ++i }}</td>
                                                <td>{{ row.unit??(selectedUnit?.name) }}</td>
                                                <td>{{ row.location }}</td>
                                                <td>
                                                    <a class="text-primary" target="_blank" :href="url+'/hr/recruitment/employee/show/'+row.associate_id">{{ row.associate_id }}</a>
                                                </td>
                                                <td>{{ row.as_name }}</td>
                                                <td>{{ row.ot_status??(row.as_ot == 1 ?'OT':'Non-OT') }}</td>
                                                <td>{{ row.gender }}</td>
                                                <td>{{ row.hr_designation_name??row.designation }}</td>
                                                <td>{{ row.hr_department_name??row.department }}</td>
                                                <td>{{ row.hr_section_name??row.section }}</td>
                                                <td>{{ row.hr_subsection_name??row.subsection }}</td>
                                                <td>
                                                    <span v-if="attributes.salary_access">{{ row.gross }}</span>
                                                </td>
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
import * as XLSX from "xlsx-js-style";
import SimplePrint from "simple-print";
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart, CustomChart, SunburstChart, TreeChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
import { GraphicComponent } from 'echarts/components';
echarts.use([BarChart, PieChart, LineChart, CustomChart, SunburstChart, TreeChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent, GraphicComponent ]);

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
            selectedUnit:null,
            today: new Date().toISOString().split('T')[0],
            fields: {
                report_date: '',
                start_date: '',
                end_date: '',
                unit: [],
                current_date_status: 0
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
            viewModeName: '',
            loadBusinessMode: 'department',
            filteredSubsections: [],
            selectedLocation: null,
            selectedDepartment: null,
            selectedSection: null,
            selectedSubSection: null,
            employeeModal: {
                loading: false,
                title: null,
                data: null
            },
            load_absent_data: {
                loader: true,
                date_wise_absent: {},
                date_wise_absent_summary: {},
                display_mode: 'table',
                display_category: null,
                category_wise_data: []
            },
            load_budget_actual_data: {
                loader: false,
                activeLevel: 'department', // default
                unitDept: null,
                selectedDept: null,
                selectedSection: null
            },
            operatorSummaryModal: {
                loading: false,
                title: null,
                category: null,
                data: null
            },
            attSummaryModal: {
                loading: false,
                title: null,
                details: {},
                summary: {},
                data: null,
            },
            collapsedMap: {},
            treeChart: null,
            chartsAbsentFloor: [],
            activeTab: 0
        };
    },
    watch: {
        
        'load_absent_data.category_wise_data'(val) {
            if (val && val.length) {
              this.$nextTick(() => {
                setTimeout(() => {
                  this.renderCharts();
                }, 0);
              });
            }
        },
        activeTab() {
            this.$nextTick(() => {
              setTimeout(() => {
                this.renderCharts();
              }, 0);
            });
        },
        'load_budget_actual_data.activeLevel'() {
            this.$nextTick(() => {
              setTimeout(() => this.renderBudgetChart(), 0);
            });
        }
    },
    beforeDestroy() {
        if (this._deptChartObserver) this._deptChartObserver.disconnect();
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
    computed: {
        filteredUnits() {
            const order = ['MBM', 'CEIL', 'AQL', 'CEW', 'HO'];

            return this.unitList
                .filter(unit => {
                    return this.load_data?.data?.unitWiseEmp?.[unit.id]?.employees > 0;
                })
                .sort((a, b) => {
                    const indexA = order.indexOf(a.name);
                    const indexB = order.indexOf(b.name);
                    return (indexA === -1 ? 999 : indexA) - (indexB === -1 ? 999 : indexB);
                });
        },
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
        chartTitle() {

          const {
            activeLevel,
            unitDept,
            selectedDept,
            selectedSection
          } = this.load_budget_actual_data;

          let parts = [];

          // UNIT LEVEL
          if (activeLevel === 'unit') {
            return 'All Units';
          }

          // DEPARTMENT LEVEL
          if (activeLevel === 'department') {
            if (unitDept?.name) parts.push(unitDept.name);
            return parts.length ? parts.join(' > ') : 'All Departments';
          }

          // SECTION LEVEL
          if (activeLevel === 'section') {
            if (unitDept?.name) parts.push(unitDept.name);
            if (selectedDept?.name) parts.push(selectedDept.name);

            return parts.length ? parts.join(' > ') : 'Sections';
          }

          // SUBSECTION LEVEL
          if (activeLevel === 'subsection') {
            if (unitDept?.name) parts.push(unitDept.name);
            if (selectedDept?.name) parts.push(selectedDept.name);
            if (selectedSection?.name) parts.push(selectedSection.name);

            return parts.length ? parts.join(' > ') : 'Sub Sections';
          }

          return '';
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
                const name = l.name && l.name.trim() ? l.name : '(Blank)';
                const id = l.id ?? 0;
                if (!map[l.name]) {
                  map[l.name] = {
                    name, 
                    id,
                    value: 0
                  };
                }
                map[l.name].value += l.count || 0;
              });
            });

            return Object.values(map);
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
        floorChartData() {
            const children = [];

            this.fields.unit.forEach(unitId => {
              const unitNode = this.load_data?.data?.tree?.children?.[unitId];
              if (unitNode) {
                children.push(unitNode);
              }
            });

            return {
              name: 'All Units',
              children
            };
        },
        nightAllow() {
          const today = new Date()
          const currentDate = today.toISOString().split('T')[0]
          const currentHour = today.getHours()

          return this.fields.report_date === currentDate && currentHour < 22
        },
        tooltipAbsentText() {
            const operatorAbsent = this.load_data?.summary?.operator_absent || 0;
            const totalAbsent = this.load_data?.summary?.absent || 0;
            const otherAbsent = totalAbsent - operatorAbsent;

            return `Operator - ${operatorAbsent} , Other - ${otherAbsent}`;
        },
        /*grand() {
          let sum = { emp: 0, present: 0, absent: 0, holiday: 0, leave: 0, night_absent: 0 };

          Object.values(this.attSummaryModal.summary).forEach(shifts => {
            shifts.forEach(r => {
              sum.emp += r.emp;
              sum.present += r.present;
              sum.absent += r.absent;
              sum.holiday += r.holiday;
              sum.leave += r.leave;
              sum.night_absent += r.night_absent;
            });
          });

          return sum;
        },*/
        grand() {
          let sum = {
            emp: 0,
            present: 0,
            absent: 0,
            holiday: 0,
            leave: 0,
            night_absent: 0
          };

          const summary = this.attSummaryModal.summary || {};

          for (let key in summary) {
            const shifts = summary[key];

            // handle both array and object
            if (Array.isArray(shifts)) {
              shifts.forEach(r => {
                sum.emp += r.emp || 0;
                sum.present += r.present || 0;
                sum.absent += r.absent || 0;
                sum.holiday += r.holiday || 0;
                sum.leave += r.leave || 0;
                sum.night_absent += r.night_absent || 0;
              });
            } else {
              for (let k in shifts) {
                const r = shifts[k];
                sum.emp += r.emp || 0;
                sum.present += r.present || 0;
                sum.absent += r.absent || 0;
                sum.holiday += r.holiday || 0;
                sum.leave += r.leave || 0;
                sum.night_absent += r.night_absent || 0;
              }
            }
          }

          return sum;
        },
        dynamicRoles() {
          const rolesSet = new Set();

          this.load_absent_data.category_wise_data.forEach(floor => {
            floor.lines.forEach(line => {
              line.dates.forEach(d => {
                Object.keys(d.roles || {}).forEach(role => rolesSet.add(role));
              });
            });
          });

          return Array.from(rolesSet);
        },
        currentItem() {
            return this.load_absent_data.category_wise_data[this.activeTab] || null;
        }
    },
    methods: {
        formatDate(date) {
            const d = new Date(date);
            const months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
            return `${months[d.getMonth()]}-${String(d.getDate()).padStart(2, '0')}`;
        },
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
                    total_mmr_present: 0,
                    total_mmr_onroll: 0,
                    total_mmr_emp: 0,
                    budget: 0,
                    maternity: 0,
                    total_employee: 0,
                    total_salary: 0,
                    present_salary: 0,
                    absent_salary: 0,
                    present: 0,
                    operator: 0,
                    present_operator: 0,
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
                        advance_cost: 0,
                        total_payable_percent: 0,
                        salary_payable_percent: 0,
                        attendance_bonus_percent: 0,
                        incentive_adjust_percent: 0,
                        ot_amount_percent: 0,
                        other_amount_percent: 0,
                        remaining_cost_percent: 0,
                        advance_cost_percent: 0,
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

                    summary.total_mmr_present += u.total_mmr_present || 0;
                    summary.total_mmr_onroll  += u.total_mmr_onroll || 0;
                    summary.total_mmr_emp    += u.total_mmr_emp || 0;
                    summary.employees        += u.employees || 0;
                    summary.budget           += parseInt(u.budget) || 0;
                    summary.maternity        += parseInt(u.maternity) || 0;
                    summary.total_employee   += (Number.parseInt(u.employees) || 0) + (Number.parseInt(u.maternity) || 0);
                    summary.total_salary     += u.total_salary || 0;
                    summary.present_salary   += u.present_salary || 0;
                    summary.absent_salary    += u.absent_salary || 0;
                    summary.present          += u.present || 0;
                    summary.operator         += u.operator || 0;
                    summary.present_operator += u.present_operator || 0;
                    summary.absent           += u.absent || 0;
                    summary.operator_absent  += u.operator_absent || 0;
                    summary.total_absent     += u.total_absent || 0;
                    summary.night_absent     += u.night_absent || 0;
                    summary.leave_holiday    += u.leave_holiday || 0;
                    // salary
                    const s = this.load_data.data?.getSalary?.[unit];

                    if(s) {
                        summary.salary.total_payable += s.total_payable || 0;
                        summary.salary.salary_payable += s.salary_payable || 0;
                        summary.salary.attendance_bonus += s.attendance_bonus || 0;
                        summary.salary.incentive_adjust += s.incentive_adjust || 0;
                        summary.salary.ot_amount += s.ot_amount || 0;
                        summary.salary.other_amount += s.other_amount || 0;
                        summary.salary.advance_cost += s.advance_payment || 0;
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
                summary.mmr = summary.total_mmr_emp > 0 & summary.present_operator > 0
                    ? ((summary.total_mmr_emp / summary.present_operator)).toFixed(2)
                    : 0;
                summary.onroll_mmr = summary.total_mmr_onroll > 0 & summary.operator > 0
                    ? ((summary.total_mmr_onroll / summary.operator)).toFixed(2)
                    : 0;
                summary.present_mmr = summary.total_mmr_present > 0 & summary.present_operator > 0
                    ? ((summary.total_mmr_present / summary.present_operator)).toFixed(2)
                    : 0;
                // salary percent
                const totalPayable = (summary.salary.total_payable+summary.salary.advance_cost);
                summary.salary.total_payable_percent = 100;
                summary.salary.remaining_cost = Math.max(0, totalPayable - (summary.salary.salary_payable+summary.salary.ot_amount+summary.salary.other_amount+summary.salary.incentive_adjust+summary.salary.attendance_bonus+summary.salary.advance_cost));

                summary.salary.salary_payable_percent = totalPayable > 0 & summary.salary.salary_payable > 0
                                                        ? ((summary.salary.salary_payable / totalPayable)*100).toFixed(2)
                                                        : 0;
                summary.salary.attendance_bonus_percent = totalPayable > 0 & summary.salary.attendance_bonus > 0
                                                        ? ((summary.salary.attendance_bonus / totalPayable)*100).toFixed(2)
                                                        : 0;
                summary.salary.incentive_adjust_percent = totalPayable > 0 & summary.salary.incentive_adjust > 0
                                                        ? ((summary.salary.incentive_adjust / totalPayable)*100).toFixed(2)
                                                        : 0;
                summary.salary.ot_amount_percent = totalPayable > 0 & summary.salary.ot_amount > 0
                                                        ? ((summary.salary.ot_amount / totalPayable)*100).toFixed(2)
                                                        : 0;
                summary.salary.other_amount_percent = totalPayable > 0 & summary.salary.other_amount > 0
                                                        ? ((summary.salary.other_amount / totalPayable)*100).toFixed(2)
                                                        : 0;
                summary.salary.remaining_cost_percent = totalPayable > 0 & summary.salary.remaining_cost > 0
                                                        ? ((summary.salary.remaining_cost / totalPayable)*100).toFixed(2)
                                                        : 0;

                this.load_data.summary = summary;
            }
            // 
            this.$nextTick(() => {
              this.renderDepartmentChart();
            });
            /*this.$nextTick(() => {
              this.renderFloorChart();
            });*/
            // 
            this.$nextTick(() => {
              this.renderLocationChart();
            });
        },
        openModalLineChart() {
            $('#lineChartDetailsModal')
            .off('shown.bs.modal')
            .on('shown.bs.modal', () => {
                this.renderFloorChart();
            })
            .modal('show');
        },
        
        /*loadBusinessChart(name) {
            this.loadBusinessMode = name;
            if(name == 'department') {
                this.$nextTick(() => {
                  this.renderDepartmentChart();
                });
            } else if(name == 'floor') {
                this.$nextTick(() => {
                  this.renderFloorChart();
                });
            }
        },*/
        getRoleColor(role) {
            const colors = {
              'Operator': '#007bff',
              'IRON': '#28a745',
              'Others': '#ffc107',
              'Assistant': '#6c757d',
              'QUALITY': '#dc3545'
            };
            // fallback random color
            return colors[role] || '#' + Math.floor(Math.random()*16777215).toString(16);
        },
        absentDetails() {
            // console.log(this.fields)
            $("#absentDetailsModal").modal('show');
            const m = moment(this.fields.report_date);
            this.fields.start_date = m.clone().startOf('month').format('YYYY-MM-DD');
            this.fields.end_date = m.format('YYYY-MM-DD');
            this.loadAbsentData();
        },
        async loadAbsentData() {
            this.load_absent_data.loader = true;
            this.load_absent_data.display_mode = 'table';
            this.load_absent_data.display_category = null;
            this.fields.current_date_status = (this.fields.report_date >= this.fields.start_date && this.fields.report_date <= this.fields.end_date) && this.today == this.fields.report_date ? 1 : 0;
            await axios.get(this.url+'/production/hr-report-absent-details', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_absent_data.date_wise_absent = response.data.data;
                    this.loadUnitAbsentLoadWiseData();
                    this.load_absent_data.loader = false;
                }else{
                    // console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_absent_data.loader = false;
            })
        },
        /*loadUnitAbsentLoadWiseData() {
            if (this.fields.unit.length > 0) {

                this.load_absent_data.date_wise_absent_summary = {};

                Object.keys(this.load_absent_data.date_wise_absent).forEach(date => {
                  this.load_absent_data.date_wise_absent_summary[date] = {
                    total_count: 0,
                    absent_count: 0,
                    absent_percent: 0
                  };

                  this.fields.unit.forEach(unit => {
                    const unitData = this.load_absent_data.date_wise_absent[date][unit] || {};

                    this.load_absent_data.date_wise_absent_summary[date].total_count += unitData.total_count || 0;
                    this.load_absent_data.date_wise_absent_summary[date].absent_count += unitData.absent_count || 0;
                  });

                  const summary = this.load_absent_data.date_wise_absent_summary[date];

                  if (summary.total_count > 0) {
                    summary.absent_percent = (
                      (summary.absent_count / summary.total_count) * 100
                    ).toFixed(2); // keeps 2 decimal places
                  } else {
                    summary.absent_percent = 0;
                  }
                });

            }
        },*/
        loadUnitAbsentLoadWiseData() {
            if (!this.fields.unit || this.fields.unit.length === 0) return;

            const units = this.fields.unit;

            // Ensure object exists
            if (!this.load_absent_data.date_wise_absent) {
                this.load_absent_data.date_wise_absent = {};
            }

            // Push today's data
            if (this.fields.current_date_status == 1) {
                const today = this.formatDate(this.fields.report_date);

                if (!this.load_absent_data.date_wise_absent[today]) {
                    this.load_absent_data.date_wise_absent[today] = {};
                }

                units.forEach(unit => {
                    const unitData = this.load_data?.data?.unitWiseEmp?.[unit] || {};

                    this.load_absent_data.date_wise_absent[today][unit] = {
                        total_count: unitData.employees || 0,
                        absent_count: unitData.absent || 0,
                        absent_list: unitData.absent_list || [],
                        absent_percent: unitData.absent_percent || 0,
                        present_count: unitData.present || 0,
                        unit_id: unit,
                        holiday_count: null,
                        leave_count: null,
                    };
                });
            }

            // Summary calculator
            const calculateSummary = (dateData) => {
                let total_count = 0;
                let absent_count = 0;

                units.forEach(unit => {
                    const unitData = dateData?.[unit] || {};
                    total_count += unitData.total_count || 0;
                    absent_count += unitData.absent_count || 0;
                });

                return {
                    total_count,
                    absent_count,
                    absent_percent: total_count > 0
                        ? Number(((absent_count / total_count) * 100).toFixed(2))
                        : 0
                };
            };

            // Convert → sort → rebuild (IMPORTANT FIX)
            const sortedSummary = Object.entries(this.load_absent_data.date_wise_absent || {})
                .sort((a, b) => {
                    //  Ensure your formatDate returns YYYY-MM-DD
                    return new Date(b[0]) - new Date(a[0]); // DESC
                })
                .reduce((acc, [date, dateData]) => {
                    acc[date] = calculateSummary(dateData);
                    return acc;
                }, {});

            // Assign final sorted summary
            this.load_absent_data.date_wise_absent_summary = sortedSummary;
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
        
        renderDepartmentChart() {
            // const chart = echarts.init(this.$refs.departmentChart);
            const el = this.$refs.departmentChart;
            if (!el) return;

            let chart = echarts.getInstanceByDom(el);
            if (chart) {
              chart.dispose();
            }

            chart = echarts.init(el, null, { renderer: 'canvas' });
            this._deptChart = chart;

            // auto-resize when container width changes
            if (this._deptChartObserver) this._deptChartObserver.disconnect();
            this._deptChartObserver = new ResizeObserver(() => { chart.resize(); });
            this._deptChartObserver.observe(el);
            
            /*const formatMoneyShort = (value) => {
              if (value >= 1000) {
                return (value / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
              }
              return value.toString();
            };*/
            const formatMoneyShort = (value) => {
              if (value >= 10000000) {
                // Crore
                return (value / 10000000).toFixed(1).replace(/\.0$/, '') + ' Core';
              }
              if (value >= 100000) {
                // Lakh
                return (value / 100000).toFixed(1).replace(/\.0$/, '') + ' Lac';
              }
              if (value >= 1000) {
                // Thousand
                return (value / 1000).toFixed(1).replace(/\.0$/, '') + ' K';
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
            const make3DFromColor = (baseColor, isLeft = false) => {
              return new echarts.graphic.LinearGradient(
                isLeft ? 1 : 0, 0,
                isLeft ? 0 : 1, 0,
                [
                  { offset: 0.00, color: echarts.color.lift(baseColor, -0.45) }, // deep shadow
                  { offset: 0.35, color: echarts.color.lift(baseColor, -0.15) },
                  { offset: 0.60, color: baseColor },                            // solid body
                  { offset: 1.00, color: echarts.color.lift(baseColor, 0.12) }   // soft edge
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
                '#3b82f6', // modern blue
                '#10b981', // emerald
                '#f59e0b', // amber
                '#ef4444', // red
                '#8b5cf6', // violet
                '#06b6d4', // cyan
                '#f97316', // orange
                '#84cc16', // lime
                '#ec4899', // pink
                '#14b8a6', // teal
                '#6366f1', // indigo
                '#e11d48', // rose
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
                backgroundColor: '#f8fafc',
                axisPointer: {
                  link: [{ yAxisIndex: 'all' }]
                },
                grid: {
                  left: '24%',
                  right: '14%',
                  top: 20,
                  bottom: 20,
                  containLabel: false
                },

                tooltip: {
                  trigger: 'axis',
                  axisPointer: { type: 'none' },
                  backgroundColor: '#1e293b',
                  borderColor: '#334155',
                  borderWidth: 1,
                  textStyle: { color: '#f1f5f9', fontSize: 12 },
                  extraCssText: 'border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.25);padding:10px 14px;',
                  formatter: params => {
                    const r = rows[params[0].dataIndex];
                    return `
                      <div style="font-weight:700;font-size:13px;color:#e2e8f0;margin-bottom:6px;border-bottom:1px solid #334155;padding-bottom:4px">${r.name}</div>
                      <div style="display:flex;gap:16px;margin-top:4px">
                        <div>
                          <div style="color:#94a3b8;font-size:10px;font-weight:600;letter-spacing:.5px">EMPLOYEES</div>
                          <div style="color:#60a5fa;font-size:14px;font-weight:700">${r.emp.toLocaleString()}</div>
                        </div>
                        <div>
                          <div style="color:#94a3b8;font-size:10px;font-weight:600;letter-spacing:.5px">SALARY</div>
                          <div style="color:#34d399;font-size:14px;font-weight:700">৳${formatMoneyShort(r.salary)}</div>
                        </div>
                        <div>
                          <div style="color:#94a3b8;font-size:10px;font-weight:600;letter-spacing:.5px">OT / NON-OT</div>
                          <div style="color:#fbbf24;font-size:13px;font-weight:700">${r.ot} / ${r.nonOt}</div>
                        </div>
                      </div>
                    `;
                  }
                },

                xAxis: {
                  type: 'value',
                  min: -100,
                  max: 100,
                  axisLabel: {
                    formatter: v => Math.abs(v) + '%',
                    fontSize: 11,
                    color: '#94a3b8',
                    fontWeight: '600'
                  },
                  axisTick: { show: false },
                  axisLine: { show: false },
                  splitLine: {
                    show: true,
                    lineStyle: {
                      color: '#e2e8f0',
                      type: 'dashed',
                      width: 1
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
                    margin: 16,
                    fontSize: 11,
                    fontWeight: '700',
                    color: '#475569',
                    formatter: (value, index) => {
                      if (index === hoveredIndex) {
                        return `{active|${value}}`;
                      }
                      return value;
                    },
                    rich: {
                      active: {
                        fontWeight: '800',
                        color: '#0f172a',
                        fontSize: 12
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
                      
                      emphasis: { itemStyle: { opacity: 1, shadowBlur: 14, shadowColor: 'rgba(0,0,0,0.25)' } }, 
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
                           
                            itemStyle: {
                              color: COLORS[i % COLORS.length],
                              borderRadius: [6, 0, 0, 6],

                              // drop shadow (depth)
                              shadowBlur: 12,
                              shadowOffsetX: -4,
                              shadowOffsetY: 4,
                              shadowColor: 'rgba(0,0,0,0.35)',

                              // bevel highlight (TOP edge)
                              borderColor: 'rgba(255,255,255,0.45)',
                              borderWidth: 1
                            }
                            /*itemStyle: {
                              color: make3DFromColor(COLORS[i % COLORS.length], true),
                              borderRadius: [6, 0, 0, 6],

                              // depth shadow
                              shadowBlur: 14,
                              shadowOffsetX: -6,
                              shadowOffsetY: 5,
                              shadowColor: 'rgba(0,0,0,0.4)',

                              // bevel highlight
                              borderColor: 'rgba(255,255,255,0.35)',
                              borderWidth: 1
                            }*/
                            
                        };
                      }),

                      label: {
                        show: true,
                        position: 'left',
                        distance: 8,
                        formatter: p =>
                          `${p.data.emp.toLocaleString()}  (${p.data.percent.toFixed(1)}%)`,
                        fontSize: 11,
                        fontWeight: '700',
                        color: '#334155',
                        fontFamily: 'Inter, system-ui, sans-serif'
                      }
                    },
                  // ================= SALARY (RIGHT) ================= 
                    {
                      name: 'Salary',
                      type: 'bar',
                      
                      emphasis: { itemStyle: { opacity: 1, shadowBlur: 14, shadowColor: 'rgba(0,0,0,0.25)' } }, 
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
                            itemStyle: {
                              color: COLORS[i % COLORS.length],
                              borderRadius: [0, 6, 6, 0],

                              shadowBlur: 12,
                              shadowOffsetX: 4,
                              shadowOffsetY: 4,
                              shadowColor: 'rgba(0,0,0,0.35)',

                              borderColor: 'rgba(255,255,255,0.45)',
                              borderWidth: 1
                            }
                            /*itemStyle: {
                              color: make3DFromColor(COLORS[i % COLORS.length], false),
                              borderRadius: [0, 8, 8, 0],

                              shadowBlur: 14,
                              shadowOffsetX: 6,
                              shadowOffsetY: 5,
                              shadowColor: 'rgba(0,0,0,0.4)',

                              borderColor: 'rgba(255,255,255,0.35)',
                              borderWidth: 1
                            }*/
                            
                          };
                        }),

                      label: {
                        show: true,
                        position: 'right',
                        distance: 8,
                        formatter: p =>
                          `৳${formatMoneyShort(p.data.salary)}  (${p.data.percent.toFixed(1)}%)`,
                        fontSize: 11,
                        fontWeight: '700',
                        color: '#334155',
                        fontFamily: 'Inter, system-ui, sans-serif'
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
                            text: `OT: ${r.ot}  |  Non-OT: ${r.nonOt}`,
                            x,
                            y,
                            fill: 'rgba(255,255,255,0.93)',
                            font: '700 10.5px Inter, system-ui, sans-serif',
                            textAlign: 'left',
                            textVerticalAlign: 'middle',
                            textShadowBlur: 3,
                            textShadowColor: 'rgba(0,0,0,0.3)',
                            textShadowOffsetX: 0,
                            textShadowOffsetY: 1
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
                  z: -10, // behind bars
                  shape: {
                    x: 0,
                    y: gridTop + index * rowHeight,
                    width: chart.getWidth(),
                    height: rowHeight
                  },
                  style: {
                    fill: 'rgba(206,235,238,1)' // 'rgba(59,130,246,0.08)' // background color
                  }
                }]
              });
            };

            const clearLabelHover = () => {
              chart.setOption({
                graphic: [{ id: 'label-row-hover', $action: 'remove' }]
              });
            };

            /*chart.getZr().on('mousemove', e => {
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
            });*/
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
                row.gobalEmp = totalEmp;
                row.gobalSalary = totalSalary;
                this.openSunburstModal(row);
              }
            });
            // window.addEventListener('resize', () => chart.resize());
        },

        /*renderFloorChart() {
            const el = this.$refs.floorChart;
            if (!el) return;

            // dispose if already exists
            let chart = echarts.getInstanceByDom(el);
            if (chart) {
                chart.dispose();
            }

            chart = echarts.init(el);
            chart.showLoading();

            const treeData = this.floorChartData;
            // console.log(treeData)
            if (!treeData || !treeData.children) {
                chart.hideLoading();
                return;
            }
            const UNIT_COLORS = {
              MBM: '#2563eb',   // blue
              CEIL: '#16a34a',  // green
              AQL: '#f97316',   // orange
              'CEW-1': '#7c3aed',
              'FCL-2': '#db2777',
              MIL: '#0f766e'
            };

            const DEFAULT_COLOR = '#9ca3af';
            // treeData.children.forEach((u, i) => {
            //     if (i % 2 === 0) u.collapsed = true;
            // });
            const openUnits = ['MBM', 'CEIL', 'AQL'];

            treeData.children.forEach(u => {
              u.collapsed = true;

              if (openUnits.some(k => u.name.includes(k))) {
                u.collapsed = false;
              }
            });

            chart.hideLoading();

            chart.setOption({
                tooltip: {
                  trigger: 'item',
                  triggerOn: 'mousemove'
                },
                series: [
                  {
                    type: 'tree',
                    data: [treeData],
                    top: '1%',
                    left: '7%',
                    bottom: '1%',
                    right: '20%',
                    symbolSize: 7,
                    lineStyle: {
                        width: 4,
                        color: '#bfc5cc',
                        curveness: 0.45
                    },
                    label: {
                      position: 'left',
                      verticalAlign: 'middle',
                      align: 'right',
                      fontSize: 13
                    },
                    leaves: {
                      label: {
                        position: 'right',
                        verticalAlign: 'middle',
                        align: 'left'
                      }
                    },
                    expandAndCollapse: true,
                    emphasis: {
                      focus: 'descendant'
                    },
                    animationDuration: 550,
                    animationDurationUpdate: 750
                  }
                ]
            });

          window.addEventListener('resize', () => chart.resize());
        },*/
        assignNodeId(node, parentPath = '') {
          const safeName = node.name || 'node';
          node._uid = parentPath ? `${parentPath}/${safeName}` : safeName;

          if (node.children && node.children.length) {
            node.children.forEach(child =>
              this.assignNodeId(child, node._uid)
            );
          }
        },
        renderFloorChart() {
          const el = this.$refs.floorChart;
          if (!el) return;

          let chart = echarts.getInstanceByDom(el);
          if (chart) chart.dispose();
          chart = echarts.init(el);

          // const treeData = JSON.parse(JSON.stringify(this.floorChartData));
          const treeData = this.load_data.data.tree;
          if (!treeData || !treeData.children) return;

          /* ===============================
             ASSIGN UNIQUE IDS (CRITICAL)
          =============================== */
          this.assignNodeId(treeData);

          /* ===============================
             CONFIG
          =============================== */
          const UNIT_COLORS = {
            MBM: '#90b0f5',
            CEIL: '#6bed9b',
            AQL: '#fab27f',
            'CEW-1': '#ba92fc',
            'FCL-2': '#f59ac2',
            MIL: '#b8fff9'
          };
          const moneyBDT = value =>
              new Intl.NumberFormat('en-BD', {
                style: 'currency',
                currency: 'BDT',
                minimumFractionDigits: 0
            }).format(value || 0);

          const DEFAULT_COLOR = '#9ca3af';
          const OPEN_UNITS = ['MBM', 'CEIL', 'AQL'];
            const legendData = Object.keys(UNIT_COLORS);
          /* ===============================
             STYLE TREE
          =============================== */
          const styleTree = (node, color, depth = 0) => {
            node.itemStyle = { color };
            node.lineStyle = {
              color,
              width: depth <= 1 ? 2.5 : 1.5
            };

            if (node.children) {
              node.children.forEach(child =>
                styleTree(child, color, depth + 1)
              );
            }
          };

          const collapseAllChildren = node => {
            if (!node.children) return;
            node.children.forEach(child => {
              this.collapsedMap[child._uid] = true;
              collapseAllChildren(child);
            });
          };

          /* ===============================
             RESTORE COLLAPSE STATE
          =============================== */
          treeData.children.forEach(unit => {
            const color = UNIT_COLORS[unit.name] || DEFAULT_COLOR;

            if (this.collapsedMap.hasOwnProperty(unit._uid)) {
              unit.collapsed = this.collapsedMap[unit._uid];
            } else {
              unit.collapsed = !OPEN_UNITS.includes(unit.name);
            }

            styleTree(unit, color, 1);
          });

          /* ===============================
             ROOT STYLE
          =============================== */
          treeData.symbolSize = 0;
          treeData.label = {
            position: 'left',
            align: 'right',
            verticalAlign: 'middle',
            offset: [-12, 0],
            fontSize: 14,
            fontWeight: 700
          };
          chart.dispatchAction({
              type: 'downplay',
              seriesIndex: 0
            });

          /* ===============================
             SET OPTION (ONCE)
          =============================== */
          chart.setOption({
            tooltip: {
              trigger: 'item',
              triggerOn: 'mousemove',
              enterable: true,
                confine: true,
                triggerOn: 'mousemove',
              formatter: params => {
                const data = params.data;
                if (!data) return '';

                const meta = data.meta || {};
                const level = data.level;

                const emp = meta.count ?? 0;
                const ot = meta.ot_emp ?? 0;
                const nonOt = meta.non_ot_emp ?? 0;
                const salary = meta.salary ?? 0;

                const totalEmp = meta.total_count ?? emp;
                const totalSalary = meta.total_salary ?? salary;

                let html = `<strong>${data.name}</strong>`;
                if (level === 'floor') {
                  html += `<br/>Lines: ${meta.line_count ?? 0}`;
                }

                if (level === 'line') {
                  html += `<br/>Departments: ${meta.department_count ?? 0}`;
                }

                if (level === 'department') {
                  html += `<br/>Sections: ${meta.section_count ?? 0}<br/>`;
                }
                const percent = (v, t) => t ? ((v / t) * 100).toFixed(1) : 0;
                // ================= EMPLOYEES =================
                html += `<br/><b>Employees</b>: ${emp}`;
                html += ` (${percent(emp, totalEmp)}%)`;

                // ================= OT / NON-OT =================
                html += `<br/>OT Employees: ${ot}`;
                html += ` (${percent(ot, emp)}%)`;

                html += `<br/>Non-OT Employees: ${nonOt}`;
                html += ` (${percent(nonOt, emp)}%)`;

                // ================= SALARY =================
                html += `<br/><b>Salary</b>: ${moneyBDT(salary)}`;
                html += ` (${percent(salary, totalSalary)}%)`;

                return html;
              }
            },

            /*legend: {
              orient: 'vertical',
              left: 20,
              top: 'middle',
              icon: 'circle',
              itemWidth: 10,
              itemHeight: 10,
              itemGap: 14,
              data: legendData,
              selectedMode: 'single',
              textStyle: {
                fontSize: 12,
                color: '#374151',
                fontWeight: 500
              }
            },*/
            series: [{
                  type: 'tree',
                  orient: 'LR',
                  data: [treeData],

                  left: 100,
                  right: 150,
                  top: 40,
                  bottom: 40,

                  symbolSize: 6,
                  nodeGap: 120,
                  layerPadding: 160,

                  expandAndCollapse: true,

                  label: {
                      position: 'left',
                      align: 'right',
                      verticalAlign: 'middle',
                      formatter: params => {
                        const data = params.data;
                        const name = data?.name;
                        const level = data?.level;

                        if (!name || !level) return name || '';

                        const firstWord = name.split(/\s+/)[0];

                        if (level === 'line') return `LINE ${firstWord}`;
                        if (level === 'department') return `DEPARTMENT ${firstWord}`;
                        if (level === 'section') return `SECTION ${firstWord}`;

                        return name;
                      }
                    },
                    leaves: {
                      label: {
                        position: 'right',
                        align: 'left',
                        verticalAlign: 'middle',
                        formatter: params => {
                          const data = params.data;
                          const name = data?.name;
                          const level = data?.level;

                          if (!name || !level) return name || '';

                          const firstWord = name.split(/\s+/)[0];

                          if (level === 'line') return `LINE- ${firstWord}`;
                          if (level === 'department') return `DEPARTMENT- ${firstWord}`;
                          if (level === 'section') return `SECTION- ${firstWord}`;

                          return name;
                        }
                      }
                    },

                  /*emphasis: {
                      disabled: true
                    }*/
                  emphasis: {
                    focus: 'ancestor',
                    scale: true,
                    lineStyle: {
                      width: 3,
                      opacity: 1
                    }
                  },
                  blur: {
                    itemStyle: {
                      opacity: 0.2
                    },
                    lineStyle: {
                      opacity: 0.1
                    }
                  },
                lineStyle: {
                  opacity: 0.5,
                  width: 1.5,
                    curveness: 0.5
                }
            }]
          });

          
          window.addEventListener('resize', () => chart.resize());
        },

        /*renderLocationChart() {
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
        },*/
        renderLocationChartOld() {
          const el = this.$refs.locationChart;
          if (!el) return;

          // destroy old instance
          let chart = echarts.getInstanceByDom(el);
          if (chart) chart.dispose();

          chart = echarts.init(el);

          // ===============================
          // OPTION
          // ===============================
          chart.setOption({
            tooltip: {
              trigger: 'item',
              triggerOn: 'mousemove|click',
              confine: true,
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
              legendHoverLink: true,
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
              },

              emphasis: {
                scale: true,
                scaleSize: 8
              }
            }]
          });

          chart.off('click');

            chart.on('click', params => {
                this.selectedLocation = {
                    id: params?.data?.id || null,
                    name: params?.data?.name || null,
                }
                if(params?.data?.id) {
                    this.openEmployeeTable('location');
                }
            });
          // ===============================
          // LEGEND HOVER TOOLTIP (FINAL FIX)
          // ===============================
          const zr = chart.getZr();

          let currentIndex = null;

          zr.on('mousemove', e => {
            const x = e.offsetX;
            const y = e.offsetY;

            const chartWidth = chart.getWidth();
            const chartHeight = chart.getHeight();

            // legend area (tweak if needed)
            const legendX = chartWidth - 160;
            const legendY = chartHeight / 2 - 120;
            const itemHeight = 28;

            // outside legend → clear
            if (x < legendX || y < legendY) {
              if (currentIndex !== null) {
                chart.dispatchAction({ type: 'downplay', seriesIndex: 0 });
                chart.dispatchAction({ type: 'hideTip' });
                currentIndex = null;
              }
              return;
            }

            // detect index (approx)
            const approxIndex = Math.floor((y - legendY) / itemHeight);
            const approxItem = this.locationSummary[approxIndex];

            if (!approxItem) return;

            // FIX: find real index by name (NO mismatch)
            const realIndex = this.locationSummary.findIndex(
              d => d.name === approxItem.name
            );

            if (realIndex === -1) return;

            if (currentIndex !== realIndex) {
              // remove previous
              chart.dispatchAction({
                type: 'downplay',
                seriesIndex: 0
              });

              // highlight correct slice
              chart.dispatchAction({
                type: 'highlight',
                seriesIndex: 0,
                dataIndex: realIndex
              });

              // show correct tooltip
              chart.dispatchAction({
                type: 'showTip',
                seriesIndex: 0,
                dataIndex: realIndex
              });

              currentIndex = realIndex;
            }
          });

          zr.on('mouseout', () => {
            chart.dispatchAction({ type: 'downplay', seriesIndex: 0 });
            chart.dispatchAction({ type: 'hideTip' });
            currentIndex = null;
          });

          // ===============================
          // center graphic (optional)
          // ===============================
          chart.setOption({
            graphic: {
              type: 'image',
              left: '26%',
              top: '50%',
              z: 10
            }
          });

          // ===============================
          // resize
          // ===============================
          window.addEventListener('resize', () => {
            chart.resize();
          });
        },
        renderLocationChart() {
          const el = this.$refs.locationChart;
          if (!el) return;

          // destroy old instance
          let chart = echarts.getInstanceByDom(el);
          if (chart) chart.dispose();

          chart = echarts.init(el);

          // ===============================
          // OPTION
          // ===============================
          chart.setOption({
            tooltip: {
              trigger: 'item',
              triggerOn: 'mousemove|click',
              confine: true,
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
              legendHoverLink: true,

              label: {
                show: true,
                position: 'inside',
                fontSize: 13,
                fontWeight: 'bold',
                color: '#fff',
                formatter: p => (p.percent >= 6 ? `${p.percent}%` : '')
              },

              labelLine: { show: false },

              data: this.locationSummary,

              itemStyle: {
                borderWidth: 2,
                borderColor: '#fff'
              },

              emphasis: {
                scale: true,
                scaleSize: 8
              }
            }]
          });

          // ===============================
          // CLICK EVENT
          // ===============================
          chart.off('click');
          chart.on('click', params => {
            this.selectedLocation = {
              id: params?.data?.id || null,
              name: params?.data?.name || null,
            };

            if (params?.data?.id) {
              this.openEmployeeTable('location');
            }
          });

          // ===============================
          // LEGEND HOVER TOOLTIP (FINAL FIX)
          // ===============================
          const zr = chart.getZr();
          let currentIndex = null;

          zr.on('mousemove', e => {
            const x = e.offsetX;
            const y = e.offsetY;

            const chartWidth = chart.getWidth();
            const chartHeight = chart.getHeight();

            const legendWidth = 160;

            // match legend config
            const itemHeight = 14;
            const itemGap = 14;
            const rowHeight = itemHeight + itemGap;

            const legendX = chartWidth - legendWidth - 10;

            // FIX: rows instead of items
            const totalRows = Math.ceil(this.locationSummary.length / 2);
            const totalHeight = totalRows * rowHeight;

            const legendY = (chartHeight / 2) - (totalHeight / 2);

            // boundary check
            if (
              x < legendX ||
              x > chartWidth ||
              y < legendY ||
              y > legendY + totalHeight
            ) {
              if (currentIndex !== null) {
                chart.dispatchAction({ type: 'downplay', seriesIndex: 0 });
                chart.dispatchAction({ type: 'hideTip' });
                currentIndex = null;
              }
              return;
            }

            // detect row
            const rowIndex = Math.floor((y - legendY) / rowHeight);

            // detect column (left/right)
            const isRightColumn = x > (legendX + legendWidth / 2);

            // correct index
            let realIndex = isRightColumn
              ? rowIndex * 2 + 1
              : rowIndex * 2;

            const item = this.locationSummary[realIndex];
            if (!item) return;

            if (currentIndex !== realIndex) {
              chart.dispatchAction({
                type: 'downplay',
                seriesIndex: 0
              });

              chart.dispatchAction({
                type: 'highlight',
                seriesIndex: 0,
                dataIndex: realIndex
              });

              chart.dispatchAction({
                type: 'showTip',
                seriesIndex: 0,
                dataIndex: realIndex,
                position: [x, y] // ensure correct tooltip
              });

              currentIndex = realIndex;
            }
          });

          zr.on('mouseout', () => {
            chart.dispatchAction({ type: 'downplay', seriesIndex: 0 });
            chart.dispatchAction({ type: 'hideTip' });
            currentIndex = null;
          });

          // ===============================
          // CENTER GRAPHIC (optional)
          // ===============================
          chart.setOption({
            graphic: {
              type: 'image',
              left: '26%',
              top: '50%',
              z: 10
            }
          });

          // ===============================
          // RESIZE
          // ===============================
          window.addEventListener('resize', () => {
            chart.resize();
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
            this.viewModeName = row.name;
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
              this.bindPieClick();
            }

            const totalSalary = this.sections.reduce(
              (sum, i) => sum + Number(i.salary || 0),
              0
            );
            // console.log(this.sections)
            const totalEmp = this.sections.reduce(
              (sum, i) => sum + Number(i.value || 0),
              0
            );

            const totalOtEmp = this.sections.reduce(
              (sum, i) => sum + Number(i.ot_employees || 0),
              0
            );
            const totalNonOtEmp = this.sections.reduce(
              (sum, i) => sum + Number(i.non_ot_employees || 0),
              0
            );

            // ================= TEXT WRAP =================
            function wrapText(text, maxLen = 16) {
              const words = text.split(' ');
              let lines = [];
              let current = '';

              words.forEach(w => {
                if ((current + ' ' + w).trim().length > maxLen) {
                  lines.push(current);
                  current = w;
                } else {
                  current += (current ? ' ' : '') + w;
                }
              });

              if (current) lines.push(current);
              return lines;
            }

            const lines = wrapText(department.name, 16);
            const lineCount = lines.length;

            // ================= DYNAMIC POSITION =================
            let deptTop = 42;
            let fontSize = 16;

            if (lineCount >= 2) {
              deptTop = 39;
              fontSize = 14;
            }
            if (lineCount >= 3) {
              deptTop = 37;
              fontSize = 14;
            }

            if (lineCount >= 4) {
              deptTop = 33;
              fontSize = 13;
            }

            const option = {
              animation: true,
              animationDuration: 600,
              animationEasing: 'cubicOut',

              /* ================= CENTER TEXT ================= */
              title: {
                text: 'Department \n',
                subtext: department.name,
                left: '50%',
                top: `${deptTop}%`, // 40
                textAlign: 'center',
                textVerticalAlign: 'middle',
                textStyle: {
                  fontSize: 15,
                  fontWeight: 'bold',
                  color: '#ffffff'
                },
                subtextStyle: {
                  fontSize: `${fontSize}`,
                  fontWeight: 'bold',
                  color: '#ffffff',
                  width: 150,
                  overflow: 'break',
                  lineHeight: 18
                }
              },

              /* ================= TOP STATIC TEXT ================= */
              graphic: [
                {
                  type: 'text',
                  left: 'center',
                  top: 40,
                  style: {
                    text: `No of Section – ${this.sections.length}`,
                    fontSize: 16,
                    fontWeight: 'bold',
                    fill: '#2f3b52'
                  }
                }
              ],

              tooltip: {
                  trigger: 'item',
                  formatter: p => {
                    const salary = Number(p.data.salary || 0);
                    const emp = Number(p.data.value || 0);
                    const otEmp = Number(p.data.ot_employees || 0);
                    const nonOtEmp = Number(p.data.non_ot_employees || 0);

                    // ================= CHOOSE TOTAL BASE =================
                    let baseTotalEmp;
                    let baseTotalSalary;
                    if (p.seriesId === 'department') {
                      // INNER PIE → department base
                      baseTotalEmp = this.department_chart_modal.row.gobalEmp || 0;
                      baseTotalSalary = this.department_chart_modal.row.gobalSalary || 0;
                    } else {
                      // OUTER PIE → section base
                      baseTotalEmp = totalEmp;
                      baseTotalSalary = totalSalary;
                    }
                    // console.log(baseTotalEmp)
                    const empP = baseTotalEmp
                      ? ((emp / baseTotalEmp) * 100).toFixed(2)
                      : '0.00';

                    const salP = baseTotalSalary
                      ? ((salary / baseTotalSalary) * 100).toFixed(2)
                      : '0.00';

                    const otPercent = emp
                      ? ((otEmp / emp) * 100).toFixed(2)
                      : '0.00';

                    const nonOtPercent = emp
                      ? ((nonOtEmp / emp) * 100).toFixed(2)
                      : '0.00';

                    return `
                      <b>${p.name}</b><br/>
                      Employees: ${emp}<br/>
                      Employees %: ${empP}%<br/>
                      Salary: ৳${salary.toLocaleString()}<br/>
                      Salary %: ${salP}%<br/>
                      OT Emp: ${otEmp} (${otPercent}%)<br/>
                      Non-OT Emp: ${nonOtEmp} (${nonOtPercent}%)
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
                /* ================= INNER PIE ================= */
                {
                  id: 'department',
                  name: 'Department',
                  type: 'pie',
                  radius: [0, '24%'],
                  center: ['50%', '43%'],
                  silent: false,
                  cursor: 'pointer',
                  label: { show: false },
                  labelLine: { show: false },
                  data: [
                    {
                      name: department.name,
                      value: totalEmp,
                      salary: totalSalary,
                      ot_employees: totalOtEmp,
                      non_ot_employees: totalNonOtEmp,
                    }
                  ]
                },

                /* ================= OUTER PIE (SECTIONS) ================= */
                {
                  id: 'section',
                  name: 'Section',
                  type: 'pie',
                  radius: ['29%', '50%'],
                  center: ['50%', '43%'],

                  label: {
                    show: true,
                    alignTo: 'edge',
                    edgeDistance: 20,

                    /* ALWAYS SHOW SLICE COLOR */
                    backgroundColor: '#F6F8FC',
                    borderWidth: 1,
                    borderColor: '#8C8D8E',
                    // backgroundColor: p => p.color,
                    borderRadius: 6,
                    padding: [6, 8],

                    formatter: p => {
                      const salary = Number(p.data.salary || 0);
                      const emp = Number(p.data.value || 0);
                      const empP = totalEmp
                        ? ((emp / totalEmp) * 100).toFixed(2)
                        : '0.00';
                      const salP = totalSalary
                        ? ((salary / totalSalary) * 100).toFixed(2)
                        : '0.00';
                      const otPercent = totalEmp
                        ? ((p.data.ot_employees / totalEmp) * 100).toFixed(2)
                        : '0.00';
                      const nonOtPercent = totalEmp
                        ? ((p.data.non_ot_employees / totalEmp) * 100).toFixed(2)
                        : '0.00';

                      return (
                        `{b|${p.name}}\n` +
                        `{c|Emp: ${emp}} {per|${empP}%}\n` +
                        `{s|৳${salary.toLocaleString()}} {per|${salP}%}\n` +
                        `{o|OT Emp: ${p.data.ot_employees}} {per|${otPercent}%}\n` +
                        `{non|Non-OT Emp: ${p.data.non_ot_employees}} {per|${nonOtPercent}%}`
                      );
                    },

                    rich: {
                      b: {
                        fontSize: 13,
                        fontWeight: 'bold',
                        color: '#000',
                        lineHeight: 20
                      },
                      c: {
                        fontSize: 12,
                        color: '#000',
                        lineHeight: 18
                      },
                      s: {
                        fontSize: 12,
                        color: '#000'
                      },
                      per: {
                        backgroundColor: 'rgba(0,0,0,0.35)',
                        color: '#fff',
                        padding: [2, 4],
                        borderRadius: 4
                      }
                    }
                  },

                  /* KEEP SAME COLOR ON HOVER */
                  emphasis: {
                    label: {
                      backgroundColor: p => p.color,
                      shadowBlur: 10,
                      shadowColor: 'rgba(0,0,0,0.3)'
                    }
                  },

                  /*labelLayout: {
                    hideOverlap: true
                  },*/
                  labelLayout: params => {
                      const chart = this.pieChart;
                      const width = chart.getWidth();
                      const height = chart.getHeight();

                      const isLeft = params.labelRect.x < width / 2;

                      let x = isLeft
                        ? 20
                        : width - 50;

                      let y = params.labelRect.y;

                      // clamp inside safe vertical area
                      const topSafe = 40;
                      const bottomSafe = height - 40;

                      y = Math.max(topSafe, Math.min(bottomSafe, y));

                      return {
                        x,
                        y,
                        align: isLeft ? 'left' : 'right',
                        verticalAlign: 'middle',
                        // hideOverlap: true
                      };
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
        backToSection(){
            this.viewMode = 'section';
            this.viewModeName = '';
            this.selectedSection = null;
            this.selectedSubSection = null;
            this.renderSectionPie(this.selectedDepartment);
        },
        bindPieClick() {
          if (!this.pieChart) return;

          // remove old handlers
          this.pieChart.off('click');

          this.pieChart.on('click', (params) => {
            // console.log(params.event);
            // department click
            if (params.seriesName === 'Department') {
              this.openEmployeeTable(params.seriesName);
              return;
            }
            
            // Section → Subsection/list
            if (this.viewMode === 'section') {
                // console.log(params)
                this.selectedSubSection = null;
                this.selectedSection = {
                    id: params.data.id,
                    name: params.name,
                    gobalEmp: params.value,
                    gobalSalary: params.salary,

                }
                const target = params.event && params.event.target;
                // console.log(target?.type)
                // section and box click
                if ((target?.type == 'rect' || target?.type == 'tspan')) {
                  // clicked label box
                  this.openEmployeeTable(params.seriesName);
                  return;
                }
                this.openSubSection(params.name);
                return;
            }

            // Subsection → Section (click inner ring)
            if (
              this.viewMode === 'subsection' &&
              params.seriesName === 'Section'
            ) {
                this.selectedSubSection = null;
                this.openEmployeeTable(params.seriesName);
                /*this.viewMode = 'section';
                this.viewModeName = '';
                this.selectedSection = null;
                this.selectedSubSection = null;
                this.renderSectionPie(this.selectedDepartment);*/
            }
            if (
              this.viewMode === 'subsection' &&
              params.seriesName === 'Sub Section'
            ) {
                this.selectedSubSection = {
                    id: params.data.id,
                    name: params.name
                }
              this.openEmployeeTable(params.seriesName);
            }
          });
        },
        async openEmployeeTable(clickableParam) {
            if(clickableParam != 'location') {
                this.selectedLocation = null;
            }
            if(clickableParam == 'location') {
                this.selectedDepartment = null;
                this.selectedSection = null;
                this.selectedSubSection = null;
            }

            const payload = {
                unit: this.fields.unit,
                department: this.selectedDepartment?.id ?? null,
                section: this.selectedSection?.id ?? null,
                subsection: this.selectedSubSection?.id ?? null,
                location: this.selectedLocation?.id ?? null,
                report_date: this.fields.report_date
            };
            // console.log(payload)

            if(clickableParam == 'Section' && payload.section == null) {
                payload.section = 0;
            }
            if(clickableParam == 'Sub Section' && payload.subsection == null) {
                payload.subsection = 0;
                if(payload.section == null) {
                    payload.section = 0;
                }
            }
            if(clickableParam == 'location' && payload.location == null) {
                payload.location = 0;
            }

            $('#employeeModal').modal('show');
            this.employeeModal.loading = true;
            if (this.selectedSubSection?.name) {
              this.employeeModal.title =
                `${this.selectedDepartment?.name} > ${this.selectedSection?.name} > ${this.selectedSubSection.name}`;

            } else if (this.selectedSection?.name) {
              this.employeeModal.title =
                `${this.selectedDepartment?.name} > ${this.selectedSection.name}`;

            }  else if (this.selectedLocation?.name) {
              this.employeeModal.title =
                `${this.selectedLocation.name}`;

            } else {
              this.employeeModal.title =
                `${this.selectedDepartment?.name}`;
            }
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
          this.viewModeName = sectionName;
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
            // console.log(this.department_chart_modal)
            const totalSubSalary = subs.reduce(
              (s, i) => s + Number(i.salary || 0), 0
            );

            const totalSubEmp = subs.reduce(
              (s, i) => s + Number(i.value || 0), 0
            );
            const totalOtEmp = subs.reduce(
              (sum, i) => sum + Number(i.ot_employees || 0),
              0
            );
            const totalNonOtEmp = subs.reduce(
              (sum, i) => sum + Number(i.non_ot_employees || 0),
              0
            );

            // ================= TEXT WRAP =================
            function wrapText(text, maxLen = 16) {
              const words = text.split(' ');
              let lines = [];
              let current = '';

              words.forEach(w => {
                if ((current + ' ' + w).trim().length > maxLen) {
                  lines.push(current);
                  current = w;
                } else {
                  current += (current ? ' ' : '') + w;
                }
              });

              if (current) lines.push(current);
              return lines;
            }

            const lines = wrapText(section, 16);
            const lineCount = lines.length;

            // ================= DYNAMIC POSITION =================
            let deptTop = 42;
            let fontSize = 16;

            if (lineCount >= 2) {
              deptTop = 39;
              fontSize = 14;
            }
            if (lineCount >= 3) {
              deptTop = 37;
              fontSize = 14;
            }

            if (lineCount >= 4) {
              deptTop = 33;
              fontSize = 13;
            }

            const option = {
              /*title: {
                text: section,
                left: 'center',
                top: 10
              },*/
              title: {
                text: 'Section',
                subtext: section,
                left: '50%',
                top: `${deptTop}%`,                 // EXACT pie center
                textAlign: 'center',
                textVerticalAlign: 'middle',
                textStyle: {
                  fontSize: 14,
                  fontWeight: 'bold',
                  color: '#ffffff'
                },
                subtextStyle: {
                  fontSize: `${fontSize}`,
                  fontWeight: 'bold',
                  color: '#ffffff',
                  width: 150,
                  overflow: 'break',
                  lineHeight: 18
                }
              },

              /* ================= TOP STATIC TEXT ================= */
              graphic: [
                {
                  type: 'text',
                  left: 'center',
                  top: 40,
                  style: {
                    text: `No of SubSection – ${subs.length}`,
                    fontSize: 16,
                    fontWeight: 'bold',
                    fill: '#2f3b52'
                  }
                }
              ],
              animation: true,
              animationDuration: 600,
              animationEasing: 'cubicOut',
              tooltip: {
                trigger: 'item',
                formatter: (p) => {

                  const salary = Number(p.data.salary || 0);
                  const emp = Number(p.data.value || 0);

                    let baseTotalEmp;
                    let baseTotalSalary;
                    if (p.seriesId === 'section') {
                      // INNER PIE → department base
                      baseTotalEmp = this.department_chart_modal?.row?.emp || 0;
                      baseTotalSalary = this.department_chart_modal?.row?.salary || 0;
                    } else {
                      // OUTER PIE → section base
                      baseTotalEmp = totalSubEmp;
                      baseTotalSalary = totalSubSalary;
                    }
                    // console.log(baseTotalEmp)
                    const empPercent = baseTotalEmp
                      ? ((emp / baseTotalEmp) * 100).toFixed(2)
                      : '0.00';

                    const percent = baseTotalSalary
                      ? ((salary / baseTotalSalary) * 100).toFixed(2)
                      : '0.00';
                    // console.log(percent)
                  /*const percent =
                    p.seriesName === 'Sub Section'
                      ? ((salary / totalSubSalary) * 100).toFixed(2)
                      : 100;*/
                  const otEmp = Number(p.data.ot_employees || 0);
                  const nonOtEmp = Number(p.data.non_ot_employees || 0);
                  /*const empPercent = totalSubEmp
                    ? ((emp / totalSubEmp) * 100).toFixed(2)
                    : '0.00';*/
                  const otPercent = totalSubEmp
                    ? ((otEmp / totalSubEmp) * 100).toFixed(2)
                    : '0.00';
                  const nonOtPercent = totalSubEmp
                    ? ((nonOtEmp / totalSubEmp) * 100).toFixed(2)
                    : '0.00';
                  return `
                    <b>${p.name}</b><br/>
                    Employees: ${emp} (${empPercent}%)<br/>
                    Salary: ৳${salary.toLocaleString()}<br/>
                    Salary %: ${percent}%<br/>
                    OT Emp: ${otEmp} (${otPercent}%)<br/>
                    Non-OT Emp: ${nonOtEmp} (${nonOtPercent}%)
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
                    radius: [0, '24%'],
                    center: ['50%', '43%'],
                    universalTransition: true,
                    /*label: {
                      show: true,
                      position: 'inner',
                      formatter: '{b}',
                      fontSize: 14,
                      color: '#fff'
                    },*/
                    label: { show: false },
                    labelLine: { show: false },
                    data: [{
                        name: section,
                        value: totalSubEmp,
                        salary: totalSubSalary,
                        ot_employees: totalOtEmp,
                        non_ot_employees: totalNonOtEmp,
                    }]
                },

                // OUTER RING — SUBSECTIONS
                {
                    id: 'subsection',
                    name: 'Sub Section',
                    type: 'pie',
                    radius: ['29%', '50%'], 
                    center: ['50%', '43%'],
                    universalTransition: true,
                    label: {
                        alignTo: 'edge',
                        edgeDistance: 20,
                        formatter: (p) => {
                          const salary = Number(p.data.salary || 0);
                          const emp = Number(p.data.value || 0);
                          const empPercent = totalSubEmp
                            ? ((emp / totalSubEmp) * 100).toFixed(2)
                            : '0.00';
                          const otPercent = totalSubEmp
                            ? ((p.data.ot_employees / totalSubEmp) * 100).toFixed(2)
                            : '0.00';
                          const nonOtPercent = totalSubEmp
                            ? ((p.data.non_ot_employees / totalSubEmp) * 100).toFixed(2)
                            : '0.00';
                          const percent = totalSubSalary
                            ? ((salary / totalSubSalary) * 100).toFixed(2)
                            : '0.0';
                          
                          return (
                            `{b|${p.name}}\n` +
                            `{c|Emp: ${emp}} {per|${empPercent}%}\n` +
                            `{s|৳${salary.toLocaleString()}} {per|${percent}%}\n` +
                            `{o|OT Emp: ${p.data.ot_employees}} {per|${otPercent}%}\n` +
                            `{non|Non-OT Emp: ${p.data.non_ot_employees}} {per|${nonOtPercent}%}`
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
            this.selectedUnit = this.attributes.units[unitId];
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
            this.selectedUnit = null;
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

        onClickOprSummaryModal(category) {
          $("#operatorSummaryModal").modal('show');
          this.operatorSummaryModal.loading = true;
          this.operatorSummaryModal.category = category;

          const result = {};

          if (category == 'absent') {
            this.operatorSummaryModal.title = 'Absent summary';
          } else if(category == 'present_mmr') {
            this.operatorSummaryModal.title = 'MMR Present summary';
          } else if(category == 'onroll_mmr') {
            this.operatorSummaryModal.title = 'MMR On-Roll summary';
          } else if(category == 'mmr') {
            this.operatorSummaryModal.title = 'MMR summary';
          }

          this.fields.unit.forEach(unitId => {
          const unitData = this.load_data?.data?.getDepartmentSummary?.[unitId];
          if (!unitData) return;

          const filteredDept = [];
          let unitRowspan = 0; // UNIT ROWSPAN

          unitData.data.forEach(dept => {
            const newDept = { ...dept, data: [] };
            let deptRowspan = 0; // DEPT ROWSPAN

            dept.data.forEach(sec => {
              const newSec = { ...sec, data: [] };

              sec.data.forEach(sub => {
                if (category == 'absent') {
                    if (sub.absent > 0) {
                      newSec.data.push(sub);
                    }
                } else if(category == 'present_mmr') {
                    if (sub.present > 0 && sub.is_operator == 1) {
                      newSec.data.push(sub);
                    }
                } else if(category == 'onroll_mmr') {
                    if (sub.is_operator == 1) {
                      newSec.data.push(sub);
                    }
                } else if(category == 'mmr') {
                    if (sub.present > 0 && sub.is_operator == 1) {
                      newSec.data.push(sub);
                    }
                }
              });

              // SECTION ROWSPAN
              if (newSec.data.length > 0) {
                newSec.rowspan = newSec.data.length;
                deptRowspan += newSec.rowspan;
                newDept.data.push(newSec);
              }
            });

            // DEPARTMENT ROWSPAN
            if (newDept.data.length > 0) {
              newDept.rowspan = deptRowspan;
              unitRowspan += deptRowspan;
              filteredDept.push(newDept);
            }
          });

          // UNIT ROWSPAN
          if (filteredDept.length > 0) {
            result[unitId] = {
              ...unitData,
              data: filteredDept,
              rowspan: unitRowspan
            };
          }
        });

          this.operatorSummaryModal.data = result;
          this.operatorSummaryModal.loading = false;
        },
        excelDownload(id, reportName) {
          const table = document.getElementById(id);
          const worksheet = XLSX.utils.table_to_sheet(table);
          const workbook = XLSX.utils.book_new();

          const range = XLSX.utils.decode_range(worksheet["!ref"]);

          for (let R = range.s.r; R <= range.e.r; ++R) {
            for (let C = range.s.c; C <= range.e.c; ++C) {
              const cellRef = XLSX.utils.encode_cell({ r: R, c: C });
              const cell = worksheet[cellRef];
              if (!cell) continue;

              // ===== STYLE SETTINGS =====
              const baseBorder = {
                top: { style: "thin", color: { rgb: "000000" } },
                bottom: { style: "thin", color: { rgb: "000000" } },
                left: { style: "thin", color: { rgb: "000000" } },
                right: { style: "thin", color: { rgb: "000000" } },
              };

              // Summary header (first row)
              if (R === 0) {
                cell.s = {
                  fill: { fgColor: { rgb: "C6EFCE" } }, // light green
                  font: { bold: true, color: { rgb: "000000" } },
                  alignment: { horizontal: "center", vertical: "center", wrapText: true },
                  border: baseBorder,
                };
              }
              // Body rows
              else {
                cell.s = {
                  border: baseBorder,
                  alignment: { horizontal: "left", vertical: "center" },
                };
              }
            }
          }

          // Optional: Auto column width
          const colCount = range.e.c - range.s.c + 1;
          worksheet["!cols"] = Array.from({ length: colCount }, () => ({ wch: 15 }));

          XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
          XLSX.writeFile(workbook, reportName+".xlsx");
        },

        async onClickEmpDetails({
          unitId,
          department = null,
          section = null,
          subsection = null
        }) {
          const payload = {
            unit: [unitId],
            department: department?.id ?? null,
            section: section?.id ?? null,
            subsection: subsection?.id ?? null,
            report_date: this.fields.report_date
          };
          if(payload.department == '') {
            payload.department = 0;
          }
          if(payload.section == '') {
            payload.section = 0;
          }
          if(payload.subsection == '') {
            payload.subsection = 0;
          }
          console.log(payload)
          // Build title cleanly
          const titleParts = [
            this.load_data.data.getDepartmentSummary[unitId].name,
            department?.name,
            section?.name,
            subsection?.name
          ].filter(Boolean);

          this.employeeModal = {
            ...this.employeeModal,
            loading: true,
            title: titleParts.join(' > '),
            data: null
          };

          $('#employeeModal').modal('show');

          try {
            const { data } = await axios.get(
              `${this.url}/hr/employee-by-subsection`,
              { params: payload }
            );

            if (data.type === 'success') {
              this.employeeModal.data = data.data;
            } else {
              $.notify(data.message, data.type);
            }
          } catch (error) {
            console.error(error);
            $.notify('Something went wrong', 'error');
          } finally {
            this.employeeModal.loading = false;
          }
        },

        openModalAttendance() {
            $("#attendanceDetailsModal").modal('show');
            this.attSummaryModal.loading = true;
            let unit = Object.values(this.fields.unit)[0];
            this.attSummaryModal.summary = this.load_data.data.attSummary[unit]?.summary;
            this.attSummaryModal.details = this.load_data.data.attSummary[unit]?.details;
            this.attSummaryModal.data = this.load_data.data.attSummary[unit]?.data;
            this.attSummaryModal.loading = false;
        },
        /*groupTotal(shifts) {
          return shifts.reduce((sum, r) => {
            sum.emp += r.emp;
            sum.present += r.present;
            sum.absent += r.absent;
            sum.holiday += r.holiday;
            sum.leave += r.leave;
            sum.night_absent += r.night_absent;
            return sum;
          }, { emp: 0, present: 0, absent: 0, holiday: 0, leave: 0, night_absent: 0 });
        },*/
        groupTotal(shifts) {
          let sum = {
            emp: 0,
            present: 0,
            absent: 0,
            holiday: 0,
            leave: 0,
            night_absent: 0
          };

          for (let key in shifts) {
            let r = shifts[key];
            sum.emp += r.emp || 0;
            sum.present += r.present || 0;
            sum.absent += r.absent || 0;
            sum.holiday += r.holiday || 0;
            sum.leave += r.leave || 0;
            sum.night_absent += r.night_absent || 0;
          }

          return sum;
        },
        groupAbsent(shifts) {
          const g = this.groupTotal(shifts);
          const denom = (g.emp - g.night_absent) || 1;
          return ((g.absent / denom) * 100).toFixed(2);
        },
        absentPercent(emp, absent) {
          emp = emp || 0;
          absent = absent || 0;

          if (!emp) return '0.00';

          return ((absent / emp) * 100).toFixed(2);
        },
        printReport(id) {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/hr/custom-report.css",
                ],
                copyTagClasses: true,
            });
            print.render(document.getElementById(id));
        },
        onClickChangeMode(mode) {
            this.load_absent_data.display_mode = mode;
            this.load_absent_data.display_category = null;
            this.load_absent_data.category_wise_data = [];
        },
        async onClickChangeCategory(category) {
            // Prevent duplicate call
            if (this.load_absent_data.display_category === category) return;

            this.load_absent_data.display_category = category;
            try {

                // this.loading = true;

                const response = await axios.post(
                  `${this.url}/hr/absent-chart-category-wise`,
                  {
                    fields: this.fields,
                    category: category,
                    absent_data: this.load_absent_data.date_wise_absent
                  }
                );

                const res = response.data;

                if (res.type !== 'success') {
                  $.notify(res.message || 'Something went wrong', res.type || 'error');
                  return;
                }

                // Store returned data (IMPORTANT — adjust based on API)
                this.load_absent_data.category_wise_data = res.data || [];

            } catch (error) {
                console.error(error);

                let message = 'Failed to load chart data';

                if (error.response?.data?.message) {
                  message = error.response.data.message;
                }

                $.notify(message, 'error');

            } finally {
                // this.loading = false;
            }
        },
        
        /*renderCharts() {

          const type = this.load_absent_data.display_category;
          const item = this.currentItem;

          if (!item) return;

          // COMMON TOOLTIP (WITH TOTAL)
          const tooltipFormatter = {
            trigger: 'axis',
            formatter: function (params) {

              let total = 0;
              let content = params[0].axisValue + '<br/>';

              params.forEach(item => {
                total += item.value;

                content += `
                  <span style="display:inline-block;margin-right:5px;border-radius:10px;width:9px;height:9px;background:${item.color}"></span>
                  ${item.seriesName}: ${item.value}<br/>
                `;
              });

              content += `<b>Total: ${total}</b>`;

              return content;
            }
          };

          // =========================
          // LINE MODE
          // =========================
          if (type === 'line') {

            item.lines.forEach((line, lIndex) => {

              const el = document.getElementById('chart-line-' + this.activeTab + '-' + lIndex);
              if (!el) return;

              let chart = echarts.getInstanceByDom(el);
              if (chart) chart.dispose();

              chart = echarts.init(el);

              const dates = line.dates.map(d => d.date);

              // collect roles
              const rolesSet = new Set();
              line.dates.forEach(d => {
                Object.keys(d.roles || {}).forEach(r => rolesSet.add(r));
              });

              const roles = Array.from(rolesSet);

              const series = roles.map(role => ({
                name: role,
                type: 'bar',
                data: line.dates.map(d => d.roles[role] || 0),
                label: {
                  show: true,
                  position: 'top'
                }
              }));

              // chart.setOption({
              //   tooltip: tooltipFormatter,
              //   legend: { data: roles },
              //   xAxis: { type: 'category', data: dates },
              //   yAxis: { type: 'value' },
              //   series
              // });
              chart.setOption({
                  tooltip: tooltipFormatter,
                  legend: {
                    data: roles,
                    top: 10
                  },
                  grid: {
                    left: 40,
                    right: 20,
                    top: 60,
                    bottom: 80,
                    containLabel: true
                  },
                  // dataZoom: [
                  //   { type: 'inside' },
                  //   { type: 'slider', height: 18, bottom: 10 }
                  // ],
                  xAxis: {
                    type: 'category',
                    data: dates,
                    axisLabel: {
                      interval: 0,
                      rotate: 45,
                      hideOverlap: false
                    }
                  },
                  yAxis: {
                    type: 'value',
                    minInterval: 1
                  },
                  series
                });

            });

          }

          // =========================
          // FLOOR / DEPARTMENT MODE
          // =========================
          else {

            const el = document.getElementById('chart-main-' + this.activeTab);
            if (!el) return;

            let chart = echarts.getInstanceByDom(el);
            if (chart) chart.dispose();

            chart = echarts.init(el);

            const dates = item.dates.map(d => d.date);
            // console.log(dates);
            // collect roles
            const rolesSet = new Set();
            item.dates.forEach(d => {
              Object.keys(d.roles || {}).forEach(r => rolesSet.add(r));
            });

            const roles = Array.from(rolesSet);

            const series = roles.map(role => ({
              name: role,
              type: 'bar',
              data: item.dates.map(d => d.roles[role] || 0),
              label: {
                show: true,
                position: 'top'
              }
            }));

            // chart.setOption({
            //   tooltip: tooltipFormatter,
            //   legend: { data: roles },
            //   xAxis: { type: 'category', data: dates },
            //   yAxis: { type: 'value' },
            //   series
            // });
            chart.setOption({
                  tooltip: tooltipFormatter,
                  legend: {
                    data: roles,
                    top: 10
                  },
                  grid: {
                    left: 40,
                    right: 20,
                    top: 60,
                    bottom: 80,
                    containLabel: true
                  },
                  // dataZoom: [
                  //   { type: 'inside' },
                  //   { type: 'slider', height: 18, bottom: 10 }
                  // ],
                  xAxis: {
                    type: 'category',
                    data: dates,
                    axisLabel: {
                      interval: 0,
                      rotate: 45,
                      hideOverlap: false
                    }
                  },
                  yAxis: {
                    type: 'value',
                    minInterval: 1
                  },
                  series
                });

          }
        },*/
        renderChartsOld() {
          const type = this.load_absent_data.display_category;
          const item = this.currentItem;

          if (!item) return;

          const roleColors = {
            Operator: '#EE6666',
            Assistant: '#5470C6',
            Quality: '#91CC75',
            IRON: '#FAC858',
            Others: '#8f66ee'
          };

          const roleOrder = ['Operator', 'Assistant', 'Quality', 'IRON', 'Others'];

          const tooltipFormatter = {
              trigger: 'axis',
              axisPointer: {
                type: 'shadow'
              },
              formatter: function (params) {
                if (!params || !params.length) return '';

                const sortedParams = [...params].sort((a, b) => (b.value || 0) - (a.value || 0));

                const total = sortedParams.reduce((sum, item) => sum + (Number(item.value) || 0), 0);

                let content = sortedParams[0].axisValue + '<br/>';

                sortedParams.forEach(item => {
                  const value = Number(item.value) || 0;
                  const percent = total > 0 ? ((value / total) * 100).toFixed(2) : '0.00';

                  content += `
                    <span style="display:inline-block;margin-right:5px;border-radius:10px;width:9px;height:9px;background:${item.color}"></span>
                    ${item.seriesName}: <b>${value}</b> (${percent}%)<br/>
                  `;
                });

                content += `<b>Total: ${total}</b>`;
                return content;
              }
            };

          const getOrderedRoles = (rolesSet) => {
            const foundRoles = Array.from(rolesSet);

            return roleOrder.filter(role => foundRoles.includes(role));
          };

          const buildSeries = (roles, sourceDates) => {
            return roles.map(role => ({
              name: role,
              type: 'bar',
              data: sourceDates.map(d => Number((d.roles && d.roles[role]) || 0)),
              itemStyle: {
                color: roleColors[role] || '#999'
              },
              label: {
                show: true,
                position: 'top'
              }
            }));
          };

          const commonOption = (dates, roles, series) => ({
            tooltip: tooltipFormatter,
            legend: {
              data: roles,
              top: 10,
              icon: 'roundRect'
            },
            grid: {
              left: 40,
              right: 20,
              top: 60,
              bottom: 80,
              containLabel: true
            },
            /*dataZoom: [
              { type: 'inside' },
              { type: 'slider', height: 18, bottom: 10 }
            ],*/
            xAxis: {
              type: 'category',
              data: dates,
              axisLabel: {
                interval: 0,
                rotate: 45,
                hideOverlap: false
              }
            },
            yAxis: {
              type: 'value',
              minInterval: 1
            },
            series
          });

          if (type === 'line') {
            item.lines.forEach((line, lIndex) => {
              const el = document.getElementById('chart-line-' + this.activeTab + '-' + lIndex);
              if (!el) return;

              let chart = echarts.getInstanceByDom(el);
              if (chart) chart.dispose();

              chart = echarts.init(el);

              const dates = line.dates.map(d => d.date);

              const rolesSet = new Set();
              line.dates.forEach(d => {
                Object.keys(d.roles || {}).forEach(role => rolesSet.add(role));
              });

              const roles = getOrderedRoles(rolesSet);
              const series = buildSeries(roles, line.dates);

              chart.setOption(commonOption(dates, roles, series));
              window.addEventListener('resize', () => chart.resize());
            });
          } else {
            const el = document.getElementById('chart-main-' + this.activeTab);
            if (!el) return;

            let chart = echarts.getInstanceByDom(el);
            if (chart) chart.dispose();

            chart = echarts.init(el);

            const dates = item.dates.map(d => d.date);

            const rolesSet = new Set();
            item.dates.forEach(d => {
              Object.keys(d.roles || {}).forEach(role => rolesSet.add(role));
            });

            const roles = getOrderedRoles(rolesSet);
            const series = buildSeries(roles, item.dates);

            chart.setOption(commonOption(dates, roles, series));
            window.addEventListener('resize', () => chart.resize());
          }
        },
        renderCharts() {
          const type = this.load_absent_data.display_category;
          const currentItem = this.currentItem;

          if (!currentItem) return;

          const roleColors = {
            Operator: '#EE6666',
            Assistant: '#5470C6',
            Quality: '#91CC75',
            IRON: '#FAC858',
            Others: '#8f66ee'
          };

          const roleOrder = ['Operator', 'Assistant', 'Quality', 'IRON', 'Others'];

          const getOrderedRoles = (rolesSet) => {
            const foundRoles = Array.from(rolesSet);
            return roleOrder.filter(role => foundRoles.includes(role));
          };

          const getCategoryTitle = (category) => {
            if (category === 'floor') return 'Floor';
            if (category === 'department') return 'Department';
            if (category === 'line') return 'Line';
            return 'Category';
          };

          const getCategoryLabel = (row, category) => {
            if (!row) return 'Unknown';

            if (category === 'floor') {
              return row.floor || row.name || 'Unknown';
            }

            if (category === 'department') {
              return row.name || row.department || 'Unknown';
            }

            if (category === 'line') {
              return row.line || row.name || 'Unknown';
            }

            return row.name || row.floor || row.line || 'Unknown';
          };

          const buildSeries = (roles, sourceDates) => {
            return roles.map(role => ({
              name: role,
              type: 'bar',
              data: sourceDates.map(d => Number((d.roles && d.roles[role]) || 0)),
              itemStyle: {
                color: roleColors[role] || '#999'
              },
              label: {
                show: true,
                position: 'top'
              }
            }));
          };

          const makeTooltipFormatter = (chartItem, allData, displayCategory) => {
              return {
                trigger: 'item',
                axisPointer: {
                  type: 'shadow'
                },
                formatter: (param) => {
                  if (!param) return '';

                  const hoverDate = param.name;
                  const hoverRole = param.seriesName;

                  const matchedDate = (chartItem.dates || []).find(d => d.date === hoverDate) || {};
                  const currentRoles = matchedDate.roles || {};

                  const categoryLabel = getCategoryTitle(displayCategory);
                  const currentLabel = getCategoryLabel(chartItem, displayCategory);

                  if (['floor', 'department', 'line'].includes(displayCategory)) {
                    const roleAllCategoryTotalMap = {};

                    roleOrder.forEach(role => {
                      let total = 0;

                      allData.forEach(row => {
                        const rowDate = (row.dates || []).find(d => d.date === hoverDate);
                        total += Number((rowDate && rowDate.roles && rowDate.roles[role]) || 0);
                      });

                      roleAllCategoryTotalMap[role] = total;
                    });

                    const leftRows = roleOrder.map(role => {
                      const value = Number(currentRoles[role] || 0);
                      const allCategoryTotal = roleAllCategoryTotalMap[role] || 0;

                      const allCategoryPercent = allCategoryTotal > 0
                        ? ((value / allCategoryTotal) * 100).toFixed(2)
                        : '0.00';

                      return {
                        role,
                        value,
                        color: roleColors[role] || '#ccc',
                        allCategoryPercent
                      };
                    });

                    const leftTotal = leftRows.reduce((sum, row) => sum + row.value, 0);

                    let leftHtml = `
                      <div style="min-width:240px;">
                        <div style="font-weight:bold; margin-bottom:6px;">
                          ${hoverDate} (${currentLabel})
                        </div>
                    `;

                    leftRows.forEach(row => {
                      const percent = leftTotal > 0
                        ? ((row.value / leftTotal) * 100).toFixed(2)
                        : '0.00';

                      leftHtml += `
                        <div>
                          <span style="display:inline-block;margin-right:5px;border-radius:10px;width:9px;height:9px;background:${row.color}"></span>
                          ${row.role}: <b>${row.value}</b> (${percent}%) | <b>${row.allCategoryPercent}%</b>
                        </div>
                      `;
                    });

                    leftHtml += `<div style="margin-top:6px;"><b>Total: ${leftTotal}</b></div></div>`;

                    const allCategoryRows = allData
                      .map(row => {
                        const label = getCategoryLabel(row, displayCategory);
                        const rowDate = (row.dates || []).find(d => d.date === hoverDate);
                        const value = Number((rowDate && rowDate.roles && rowDate.roles[hoverRole]) || 0);

                        return { label, value };
                      })
                      .filter(row => row.value > 0)
                      .sort((a, b) => b.value - a.value);

                    const rightTotal = allCategoryRows.reduce((sum, row) => sum + row.value, 0);

                    const allRolesGrandTotal = allData.reduce((sum, row) => {
                      const rowDate = (row.dates || []).find(d => d.date === hoverDate);
                      const rolesObj = (rowDate && rowDate.roles) || {};

                      return sum + roleOrder.reduce((roleSum, role) => {
                        return roleSum + Number(rolesObj[role] || 0);
                      }, 0);
                    }, 0);

                    const rightTotalPercent = allRolesGrandTotal > 0
                      ? ((rightTotal / allRolesGrandTotal) * 100).toFixed(2)
                      : '0.00';

                    let rightHtml = `
                      <div style="min-width:220px; padding-left:16px; border-left:1px solid #999;">
                        <div style="font-weight:bold; margin-bottom:6px;">
                          ${hoverRole} - All ${categoryLabel}
                        </div>
                    `;

                    allCategoryRows.forEach(row => {
                      const percent = rightTotal > 0
                        ? ((row.value / rightTotal) * 100).toFixed(2)
                        : '0.00';

                      rightHtml += `
                        <div>
                          ${row.label} - <b>${row.value}</b> (${percent}%)
                        </div>
                      `;
                    });

                    rightHtml += `
                      <div style="margin-top:6px;">
                        <b>Total: ${rightTotal} / ${allRolesGrandTotal} (${rightTotalPercent}%)</b>
                      </div>
                    </div>`;

                    return `
                      <div style="display:flex; gap:16px;">
                        ${leftHtml}
                        ${rightHtml}
                      </div>
                    `;
                  }

                  const rows = roleOrder.map(role => ({
                    role,
                    value: Number(currentRoles[role] || 0),
                    color: roleColors[role] || '#ccc'
                  }));

                  const total = rows.reduce((sum, row) => sum + row.value, 0);

                  let html = `
                    <div style="min-width:220px;">
                      <div style="font-weight:bold; margin-bottom:6px;">
                        ${hoverDate}
                      </div>
                  `;

                  rows.forEach(row => {
                    const percent = total > 0
                      ? ((row.value / total) * 100).toFixed(2)
                      : '0.00';

                    html += `
                      <div>
                        <span style="display:inline-block;margin-right:5px;border-radius:10px;width:9px;height:9px;background:${row.color}"></span>
                        ${row.role}: <b>${row.value}</b> (${percent}%)
                      </div>
                    `;
                  });

                  html += `<div style="margin-top:6px;"><b>Total: ${total}</b></div></div>`;

                  return html;
                }
              };
            };
          const commonOption = (dates, roles, series, tooltip) => ({
            tooltip,
            legend: {
              data: roles,
              top: 10,
              icon: 'roundRect'
            },
            grid: {
              left: 40,
              right: 20,
              top: 60,
              bottom: 80,
              containLabel: true
            },
            xAxis: {
              type: 'category',
              data: dates,
              axisLabel: {
                interval: 0,
                rotate: 45,
                hideOverlap: false
              }
            },
            yAxis: {
              type: 'value',
              minInterval: 1
            },
            series
          });

          const initChart = (el, chartItem, allDataSource, displayCategory) => {
            if (!el) return;

            let chart = echarts.getInstanceByDom(el);
            if (chart) chart.dispose();

            chart = echarts.init(el);

            const dates = (chartItem.dates || []).map(d => d.date);

            const rolesSet = new Set();
            (chartItem.dates || []).forEach(d => {
              Object.keys(d.roles || {}).forEach(role => rolesSet.add(role));
            });

            const roles = getOrderedRoles(rolesSet);
            const series = buildSeries(roles, chartItem.dates || []);
            const tooltip = makeTooltipFormatter(chartItem, allDataSource, displayCategory);

            chart.setOption(commonOption(dates, roles, series, tooltip));
            chart.resize();

            return chart;
          };

          if (type === 'line') {
            (currentItem.lines || []).forEach((line, lIndex) => {
              const el = document.getElementById('chart-line-' + this.activeTab + '-' + lIndex);
              initChart(el, line, currentItem.lines || [], 'line');
            });
          } else {
            const el = document.getElementById('chart-main-' + this.activeTab);
            initChart(el, currentItem, this.load_absent_data.category_wise_data || [], type);
          }
        },
        goBack() {

          if (this.load_budget_actual_data.activeLevel === 'subsection') {
            this.load_budget_actual_data.activeLevel = 'section';
            this.selectedSection = null;
          } else if (this.load_budget_actual_data.activeLevel === 'section') {
            this.load_budget_actual_data.activeLevel = 'department';
            this.load_budget_actual_data.selectedDept = null;
          }

          this.renderBudgetChart();
        },
        openModalBudgetActualChart() {
            this.load_budget_actual_data.unitDept = null;
            this.load_budget_actual_data.selectedDept = null;
            this.load_budget_actual_data.selectedSection = null;
            if(this.fields?.unit?.length > 1) {
                this.load_budget_actual_data.activeLevel = 'unit';
            } else {
                this.load_budget_actual_data.activeLevel = 'department';
            }
            $('#budgetActualDetailsModal')
                .off('shown.bs.modal')
                .on('shown.bs.modal', () => {
                  setTimeout(() => this.renderBudgetChart(), 100);
                })
                .modal('show');
        },
        getBudgetActualChartData() {

          const unitObj = this.load_data?.data?.getDepartmentSummary || {};

          const unit = this.fields.unit
            .map(id => unitObj[id])
            .filter(Boolean);

          if (!unit.length) return [];

          const {
            activeLevel,
            unitDept,
            selectedDept,
            selectedSection
          } = this.load_budget_actual_data;

          // UNIT
          if (activeLevel === 'unit') {
            return unit.map(d => ({
              id: d.unit_id,
              name: d.name,
              ot: Number(d.ot || 0),
              nonot: Number(d.nonot || 0),
              ot_budget: Number(d.ot_budget || 0),
              non_ot_budget: Number(d.non_ot_budget || 0)
            }));
          }

          // DEPARTMENT
          if (activeLevel === 'department') {

            if (unitDept?.id) {
              return unit
                .filter(u => u.unit_id === unitDept.id)   // 
                .flatMap(u => u.data || []);
            }

            return unit.flatMap(u => u.data || []);
          }

          // SECTION
          if (activeLevel === 'section') {

            if (!selectedDept?.id) return [];

            return unit
              .filter(u => !unitDept?.id || u.unit_id === unitDept.id)  // 
              .flatMap(u => (u.data || []))
              .filter(d => d.department_id === selectedDept.id)        // 
              .flatMap(d => d.data || []);
          }

          // SUBSECTION
          if (activeLevel === 'subsection') {

            if (!selectedDept?.id || !selectedSection?.id) return [];

            return unit
              .filter(u => !unitDept?.id || u.unit_id === unitDept.id) // 
              .flatMap(u => (u.data || []))
              .filter(d => d.department_id === selectedDept.id)       // 
              .flatMap(d => (d.data || []))
              .filter(sec => sec.section_id === selectedSection.id)   // 
              .flatMap(sec => sec.data || []);
          }

          return [];
        },
        scaleValue(v) {
            if (!v) return 0;

            if (v <= 10) return v * 5;
            if (v <= 50) return v * 3;
            if (v <= 100) return v * 2;
            if (v <= 500) return v * 1.2;

            return v; // big values unchanged
        },
        /*scaleY(v) {
          if (!v) return 0;

          //  0–10 → expand (step 5 feel)
          if (v <= 10) return v * 2;

          // 10–50 → medium (step 10 feel)
          if (v <= 50) return 20 + (v - 10) * 1;

          // 50–100 → expand (step 20 feel)
          if (v <= 100) return 50 + (v - 50) * 1.5;

          // 100+ → compress (step 500 feel)
          return 125 + (v - 100) * 0.1;
        },
        
        reverseScaleY(v) {
            if (v <= 20) return v / 2;

            if (v <= 60) return 10 + (v - 20) / 1;

            if (v <= 50) return 50 + (v - 60) / 0.2;

            if (v <= 125) return 50 + (v - 50) / 1.5;

            return 100 + (v - 125) / 0.1;
        },*/
        /*scaleY(v) {
            if (!v) return 0;

            if (v <= 10) return v * 2;

            if (v <= 50) return 20 + (v - 10) * 1;

            if (v <= 100) return 60 + (v - 50) * 1.5;

            return 135 + (v - 100) * 0.1;
        },

        reverseScaleY(v) {
            if (v <= 20) return v / 2;

            if (v <= 60) return 10 + (v - 20);

            if (v <= 135) return 50 + ((v - 60) / 1.5);

            return 100 + ((v - 135) / 0.1);
        },
        renderBudgetChart() {

            this.$nextTick(() => {

              const el = this.$refs.budgetChart;
              if (!el) return;

              const data = this.getBudgetActualChartData();
              if (!data.length) return;

              let chart = echarts.getInstanceByDom(el);
              if (chart) chart.dispose();

              chart = echarts.init(el);
              const stackedMax = Math.max(
                  ...data.map(d => {
                    const budgetTotal = (d.ot_budget || 0) + (d.non_ot_budget || 0);
                    const actualTotal = (d.ot || 0) + (d.nonot || 0);

                    return Math.max(budgetTotal, actualTotal);
                  })
                );

                const scaledMax = this.scaleY(stackedMax);
                const budgetSeries = data.map(d => {
                const total = (d.ot_budget || 0) + (d.non_ot_budget || 0);
                const scaledTotal = this.scaleY(total);

                return {
                    ot: total ? (scaledTotal * d.ot_budget) / total : 0,
                    nonot: total ? (scaledTotal * d.non_ot_budget) / total : 0
                };
            });

            const actualSeries = data.map(d => {
                const total = (d.ot || 0) + (d.nonot || 0);
                const scaledTotal = this.scaleY(total);

                return {
                    ot: total ? (scaledTotal * d.ot) / total : 0,
                    nonot: total ? (scaledTotal * d.nonot) / total : 0
                };
            });
              const option = {

                tooltip: {
                  trigger: 'axis',
                  formatter: (params) => {

                    let content = params[0].axisValue + '<br/>';
                    let budget = 0;
                    let actual = 0;

                    params.forEach(p => {

                      const raw = data[p.dataIndex];
                      let value = 0;

                      if (p.seriesName === 'OT Budget') value = raw.ot_budget;
                      if (p.seriesName === 'Non-OT Budget') value = raw.non_ot_budget;
                      if (p.seriesName === 'OT Actual') value = raw.ot;
                      if (p.seriesName === 'Non-OT Actual') value = raw.nonot;

                      content += `${p.marker} ${p.seriesName}: ${value}<br/>`;

                      if (p.seriesName.includes('Budget')) budget += value;
                      else actual += value;
                    });

                    content += `<br/><b>Budget: ${budget}</b>`;
                    content += `<br/><b>Actual: ${actual}</b>`;

                    return content;
                  }
                },

                legend: {
                  data: ['OT Budget', 'Non-OT Budget', 'OT Actual', 'Non-OT Actual']
                },
                
                xAxis: {
                  type: 'category',
                  data: data.map(d => d.name),
                  name: this.getXAxisLabel(),
                  nameLocation: 'start',
                  nameGap: 25,
                  // axisLabel: { rotate: 30 }
                  axisLabel: {
                    rotate: 20,
                    interval: 0,
                    margin: 15,
                    formatter: function (value) {
                        if (value.length > 13) {
                          return value.slice(0, 13) + '...';
                        }
                        return value;
                    }
                  }
                },

                
                yAxis: {
                    type: 'value',
                    min: 0,
                    max: scaledMax,
                    name: 'No. of Employees',
                    nameLocation: 'middle',
                    nameGap: 50,
                    splitNumber: 6,
                    axisLabel: {
                        formatter: (value) => {
                            const real = this.reverseScaleY(value);

                            if (real >= 1000) {
                                return (real / 1000).toFixed(1).replace('.0', '') + 'k';
                            }

                            return Math.round(real);
                        }
                    }
                },

                series: [
                  {
                    name: 'OT Budget',
                    type: 'bar',
                    stack: 'budget',
                    data: budgetSeries.map(d => d.ot),
                    barMinHeight: 5
                  },
                  {
                    name: 'Non-OT Budget',
                    type: 'bar',
                    stack: 'budget',
                    data: budgetSeries.map(d => d.nonot),
                    barMinHeight: 5
                  },
                  {
                    name: 'OT Actual',
                    type: 'bar',
                    stack: 'actual',
                    data: actualSeries.map(d => d.ot),
                    barMinHeight: 5
                  },
                  {
                    name: 'Non-OT Actual',
                    type: 'bar',
                    stack: 'actual',
                    data: actualSeries.map(d => d.nonot),
                    barMinHeight: 5
                  }
                ]
              };
              chart.on('click', (params) => {
                  const item = data[params.dataIndex];
                  const name = params.name;

                  // Unit → Department
                  if (this.load_budget_actual_data.activeLevel === 'unit') {
                    this.load_budget_actual_data.unitDept = {id: item.id, name: item.name };
                    this.load_budget_actual_data.activeLevel = 'department';
                    this.renderBudgetChart();
                    return;
                  }

                  // Department → Section
                  if (this.load_budget_actual_data.activeLevel === 'department') {
                    this.load_budget_actual_data.selectedDept = {id: item.department_id, name: item.name};
                    this.load_budget_actual_data.activeLevel = 'section';
                    this.renderBudgetChart();
                    return;
                  }

                  // Section → Subsection
                  if (this.load_budget_actual_data.activeLevel === 'section') {
                    this.load_budget_actual_data.selectedSection = {id: item.section_id, name: item.name};;
                    this.load_budget_actual_data.activeLevel = 'subsection';
                    this.renderBudgetChart();
                    return;
                  }
                  if (this.load_budget_actual_data.activeLevel === 'subsection') {
                    let unitId = this.load_budget_actual_data.unitDept?.id ?? this.selectedUnit?.id;
                    // send full context
                    this.onClickEmpDetails({
                      unitId: unitId,
                      department: this.load_budget_actual_data.selectedDept,
                      section: this.load_budget_actual_data.selectedSection,
                      subsection: { id: item.subsection_id, name: item.name }
                    });
                    return;
                  }

                });
              chart.setOption(option);

            });
        },*/
        scaleY(v) {
            if (!v) return 0;

            if (v <= 5) return v * 4;               // 0-5
            if (v <= 10) return 20 + (v - 5) * 2;   // 5-10
            if (v <= 50) return 30 + (v - 10) * 1;  // 10-50
            if (v <= 100) return 70 + (v - 50) * 0.8; // 50-100
            if (v <= 500) return 110 + (v - 100) * 0.2; // 100-500
            return 190 + (v - 500) * 0.05;          // 500+
        },

        renderBudgetChart() {
            this.$nextTick(() => {
                const el = this.$refs.budgetChart;
                if (!el) return;

                const data = this.getBudgetActualChartData();
                if (!data.length) return;

                let chart = echarts.getInstanceByDom(el);
                if (chart) {
                    chart.off('click');
                    chart.dispose();
                }

                chart = echarts.init(el);

                const gridLeft = 80;
                const gridRight = 30;
                const gridTop = 50;
                const gridBottom = 100;

                const yTickValues = [0, 5, 10, 50, 100, 500, 1000, 1500, 2000, 2500];

                const maxTotal = Math.max(
                    ...data.map(d => {
                        const budgetTotal = (Number(d.ot_budget) || 0) + (Number(d.non_ot_budget) || 0);
                        const actualTotal = (Number(d.ot) || 0) + (Number(d.nonot) || 0);
                        return Math.max(budgetTotal, actualTotal);
                    }),
                    0
                );

                const finalTickValues = [...yTickValues];
                let lastTick = finalTickValues[finalTickValues.length - 1];

                while (lastTick < maxTotal) {
                    lastTick += 500;
                    finalTickValues.push(lastTick);
                }

                const finalTickScaled = finalTickValues.map(v => this.scaleY(v));
                const scaledMax = finalTickScaled[finalTickScaled.length - 1];

                const budgetSeries = data.map(d => {
                    const ot = Number(d.ot_budget) || 0;
                    const nonot = Number(d.non_ot_budget) || 0;
                    const total = ot + nonot;
                    const scaledTotal = this.scaleY(total);

                    return {
                        ot: total ? (scaledTotal * ot) / total : 0,
                        nonot: total ? (scaledTotal * nonot) / total : 0
                    };
                });

                const actualSeries = data.map(d => {
                    const ot = Number(d.ot) || 0;
                    const nonot = Number(d.nonot) || 0;
                    const total = ot + nonot;
                    const scaledTotal = this.scaleY(total);

                    return {
                        ot: total ? (scaledTotal * ot) / total : 0,
                        nonot: total ? (scaledTotal * nonot) / total : 0
                    };
                });

                const formatTickLabel = (value) => {
                    if (value >= 1000) {
                        return (value / 1000).toFixed(value % 1000 === 0 ? 0 : 1) + 'k';
                    }
                    return String(value);
                };

                const buildCustomGraphics = () => {
                    const graphics = [];
                    const chartWidth = chart.getWidth();
                    const lineWidth = chartWidth - gridLeft - gridRight;

                    finalTickScaled.forEach((scaled, index) => {
                        let y;
                        try {
                            y = chart.convertToPixel({ yAxisIndex: 0 }, scaled);
                        } catch (e) {
                            return;
                        }

                        if (!Number.isFinite(y)) return;

                        graphics.push({
                            type: 'line',
                            left: gridLeft,
                            top: y,
                            shape: {
                                x1: 0,
                                y1: 0,
                                x2: lineWidth,
                                y2: 0
                            },
                            style: {
                                stroke: '#e5e7eb',
                                lineWidth: 1
                            },
                            silent: true
                        });

                        graphics.push({
                            type: 'text',
                            left: 10,
                            top: y,
                            style: {
                                text: formatTickLabel(finalTickValues[index]),
                                fill: '#666',
                                font: '12px sans-serif',
                                textAlign: 'right',
                                textVerticalAlign: 'middle'
                            },
                            silent: true
                        });
                    });

                    // Custom X-axis title under 0
                    graphics.push({
                        type: 'text',
                        left: gridLeft - 80,
                        bottom: 52,
                        style: {
                            text: this.getXAxisLabel(),
                            fill: '#666',
                            font: 'bold 13px sans-serif',
                            textAlign: 'left',
                            textVerticalAlign: 'top'
                        },
                        silent: true
                    });

                    return graphics;
                };

                let rafId = null;

                const applyCustomGraphics = () => {
                    if (chart.isDisposed()) return;

                    if (rafId) {
                        cancelAnimationFrame(rafId);
                    }

                    rafId = requestAnimationFrame(() => {
                        if (chart.isDisposed()) return;

                        chart.setOption(
                            {
                                graphic: buildCustomGraphics()
                            },
                            { replaceMerge: ['graphic'] }
                        );
                    });
                };

                const option = {
                    animation: true,
                    animationDuration: 400,
                    animationDurationUpdate: 400,
                    animationEasing: 'cubicOut',
                    animationEasingUpdate: 'cubicOut',

                    tooltip: {
                        trigger: 'axis',
                        formatter: (params) => {
                            let content = params[0].axisValue + '<br/>';
                            let budget = 0;
                            let actual = 0;

                            params.forEach(p => {
                                const raw = data[p.dataIndex];
                                let value = 0;

                                if (p.seriesName === 'OT Budget') value = Number(raw.ot_budget) || 0;
                                if (p.seriesName === 'OT Actual') value = Number(raw.ot) || 0;
                                if (p.seriesName === 'Non-OT Budget') value = Number(raw.non_ot_budget) || 0;
                                
                                if (p.seriesName === 'Non-OT Actual') value = Number(raw.nonot) || 0;

                                content += `${p.marker} ${p.seriesName}: ${value}<br/>`;

                                if (p.seriesName.includes('Budget')) {
                                    budget += value;
                                } else {
                                    actual += value;
                                }
                            });

                            content += `<br/><b>Budget: ${budget}</b>`;
                            content += `<br/><b>Actual: ${actual}</b>`;

                            return content;
                        }
                    },

                    legend: {
                        data: ['OT Budget', 'OT Actual', 'Non-OT Budget', 'Non-OT Actual']
                    },

                    grid: {
                        left: gridLeft,
                        right: gridRight,
                        top: gridTop,
                        bottom: gridBottom,
                        containLabel: false
                    },

                    xAxis: {
                        type: 'category',
                        data: data.map(d => d.name),
                        axisLine: {
                            show: true
                        },
                        axisTick: {
                            alignWithLabel: true
                        },
                        axisLabel: {
                            rotate: 20,
                            interval: 0,
                            margin: 15,
                            formatter: function (value) {
                                if (value.length > 13) {
                                    return value.slice(0, 13) + '...';
                                }
                                return value;
                            }
                        }
                    },

                    yAxis: {
                        type: 'value',
                        min: 0,
                        max: scaledMax,
                        name: 'No. of Employees',
                        nameLocation: 'middle',
                        nameGap: 25,
                        axisLine: {
                            show: true
                        },
                        axisTick: {
                            show: false
                        },
                        axisLabel: {
                            show: false
                        },
                        splitLine: {
                            show: false
                        }
                    },

                    series: [
                        {
                            name: 'OT Budget',
                            type: 'bar',
                            stack: 'budget',
                            data: budgetSeries.map(d => d.ot),
                            barMinHeight: 3
                        },
                        {
                            name: 'OT Actual',
                            type: 'bar',
                            stack: 'actual',
                            data: actualSeries.map(d => d.ot),
                            barMinHeight: 3
                        },
                        {
                            name: 'Non-OT Budget',
                            type: 'bar',
                            stack: 'budget',
                            data: budgetSeries.map(d => d.nonot),
                            barMinHeight: 3
                        },
                        
                        {
                            name: 'Non-OT Actual',
                            type: 'bar',
                            stack: 'actual',
                            data: actualSeries.map(d => d.nonot),
                            barMinHeight: 3
                        }
                    ],

                    graphic: []
                };

                chart.on('click', (params) => {
                    const item = data[params.dataIndex];

                    if (this.load_budget_actual_data.activeLevel === 'unit') {
                        this.load_budget_actual_data.unitDept = { id: item.id, name: item.name };
                        this.load_budget_actual_data.activeLevel = 'department';
                        this.renderBudgetChart();
                        return;
                    }

                    if (this.load_budget_actual_data.activeLevel === 'department') {
                        this.load_budget_actual_data.selectedDept = {
                            id: item.department_id,
                            name: item.name
                        };
                        this.load_budget_actual_data.activeLevel = 'section';
                        this.renderBudgetChart();
                        return;
                    }

                    if (this.load_budget_actual_data.activeLevel === 'section') {
                        this.load_budget_actual_data.selectedSection = {
                            id: item.section_id,
                            name: item.name
                        };
                        this.load_budget_actual_data.activeLevel = 'subsection';
                        this.renderBudgetChart();
                        return;
                    }

                    if (this.load_budget_actual_data.activeLevel === 'subsection') {
                        const unitId = this.load_budget_actual_data.unitDept?.id ?? this.selectedUnit?.id;

                        this.onClickEmpDetails({
                            unitId: unitId,
                            department: this.load_budget_actual_data.selectedDept,
                            section: this.load_budget_actual_data.selectedSection,
                            subsection: { id: item.subsection_id, name: item.name }
                        });
                    }
                });

                chart.setOption(option);

                setTimeout(() => {
                    applyCustomGraphics();
                }, 0);

                if (this._budgetChartResizeHandler) {
                    window.removeEventListener('resize', this._budgetChartResizeHandler);
                }

                this._budgetChartResizeHandler = () => {
                    if (chart.isDisposed()) return;
                    chart.resize();

                    setTimeout(() => {
                        applyCustomGraphics();
                    }, 0);
                };

                window.addEventListener('resize', this._budgetChartResizeHandler);
                this._budgetChartInstance = chart;
            });
        },
        
        getXAxisLabel() {

            const level = this.load_budget_actual_data.activeLevel;

            if (level === 'unit') return 'Unit';
            if (level === 'department') return 'Department';
            if (level === 'section') return 'Section';
            if (level === 'subsection') return 'Sub Section';

            return '';
        },
        onChangeBudgetActiveLevel(level) {

          this.load_budget_actual_data.activeLevel = level;

          if (level === 'department') {
            this.load_budget_actual_data.selectedSection = null;
          }

          if (level === 'unit') {
            this.load_budget_actual_data.unitDept = null; // add this
            this.load_budget_actual_data.selectedDept = null;
            this.load_budget_actual_data.selectedSection = null;
          }
        },
        onClickChartTitle() {

            const {
              activeLevel,
              unitDept,
              selectedDept,
              selectedSection
            } = this.load_budget_actual_data;

            const unitId = this.load_budget_actual_data.unitDept?.id ?? this.selectedUnit?.id;

            // CALL BASED ON LEVEL
            // unit level
            if (activeLevel === 'unit') {
              this.onClickEmpDetails({
                unitId: unitId
              });
              return;
            }
            // Department level
            if (activeLevel === 'department') {
              this.onClickEmpDetails({
                unitId: unitId,
                department: this.load_budget_actual_data.selectedDept
              });
              return;
            }

            // Section level
            if (activeLevel === 'section') {
              this.onClickEmpDetails({
                unitId: unitId,
                department: this.load_budget_actual_data.selectedDept,
                section: this.load_budget_actual_data.selectedSection,
              });
              return;
            }

            // Subsection level
            if (activeLevel === 'subsection') {
              this.onClickEmpDetails({
                unitId: unitId,
                department: this.load_budget_actual_data.selectedDept,
                section: this.load_budget_actual_data.selectedSection,
              });
              return;
            }

        },
        async onClickSummaryEmpDetails(fields) {
          console.log(fields);

          this.employeeModal.loading = true;

          try {
            $('#employeeModal').modal('show');

            const payload = {
              ...fields,
              data: this.attSummaryModal?.data || {}
            };

            const { data } = await axios.post(
              `${this.url}/hr/employee-by-summary-details`,
              payload
            );

            if (data.type === 'success') {
              this.employeeModal.data = data.data;
            } else {
              $.notify(data.message, data.type);
            }

          } catch (error) {
            console.error(error);
            $.notify('Something went wrong', 'error');

          } finally {
            this.employeeModal.loading = false;
          }
        }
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
    .tree-chart{
        width: 1000px; height: 900px; margin: 0 auto;
    }
    .right-modal-operator{
        width: 65% !important;
    }
    .right-modal-absent{
        width: 35% !important;
    }
    .sticky-top-operator {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: #d6e9f9;
    }

    .sticky-top {
        z-index: 1 !important;
    }
    .sticky-bottom{
        position: sticky;
        bottom: 0;
        background: #d6e9f9;
        z-index: 1;
    }
    .print-full-height {
        height: 500px;
    }
    /*.tree-chart {
      width: 100%;
      height: 80vh;
    }*/
    .emp-location-chart{
        height: 200px;
    }
    .report-width {
        width: 40%;
    }
    .att-report-width {
        width: 30%;
    }
    /* Tablet */
    @media (max-width: 1024px) {
        .emp-location-chart{
            height: 300px;
        }
    }

    /* Mobile */
    @media (max-width: 768px) {
        .emp-location-chart{
            height: 300px;
        }
    }

    /* Small Mobile */
    @media (max-width: 480px) {
        .emp-location-chart{
            height: 300px;
        }
        .report-width {
            width: 100%;
        }
        .att-report-width {
            width: 100%;
        }
    }

    /* ===================== MODERNIZED STYLES ===================== */

    /* Summary stat cards */
    .card {
        border-radius: 14px !important;
        border: none !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.09) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.14) !important;
    }
    .card-body {
        padding: 1rem 1.1rem;
    }
    .card-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
        flex-shrink: 0;
    }
    .card-icon i {
        font-size: 30px;
        padding: 0;
    }

    /* Panel modernization */
    .panel {
        border-radius: 14px;
        border: none;
        box-shadow: 0 3px 16px rgba(0, 0, 0, 0.08);
        margin-bottom: 16px;
        background: #fff;
        overflow: visible;
    }
    .panel-heading {
        padding: 11px 18px;
        background: linear-gradient(135deg, #3db8c8 0%, #0796a6 55%, #056975 100%);
        color: #fff;
        border-radius: 12px;
        margin: 8px 8px 0 8px;
        box-shadow: 0 4px 14px rgba(7, 150, 166, 0.30);
    }
    .panel-heading h4,
    .panel-heading h5 {
        color: #fff;
        margin: 0;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.3px;
    }
    .panel-body {
        padding: 10px 12px;
        background: #fff;
        border-radius: 0 0 14px 14px;
    }

    /* Table header gradient */
    .bg-custom {
        background: linear-gradient(135deg, #0796a6 0%, #056975 100%) !important;
        padding-left: 6px;
        padding-right: 6px;
        font-weight: 600;
        letter-spacing: 0.2px;
        font-size: 11.5px;
    }

    /* Table row hover */
    .table tbody tr {
        transition: background-color 0.15s ease;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(7, 150, 166, 0.04);
    }
    .table tbody tr:hover {
        background-color: rgba(7, 150, 166, 0.09) !important;
    }

    /* Date input */
    .top-search-month {
        border-radius: 8px !important;
        border: 1.5px solid #0796a6 !important;
        box-shadow: 0 2px 8px rgba(7, 150, 166, 0.18) !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        padding: 5px 10px !important;
        background: #f0fbfc !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .top-search-month:focus {
        outline: none;
        border-color: #056975 !important;
        box-shadow: 0 0 0 3px rgba(7, 150, 166, 0.2) !important;
    }

    /* Nav unit buttons */
    .nav-year {
        border-radius: 6px;
        min-width: 65px;
        text-align: center;
        border: 1px solid #b8d8dc;
        transition: all 0.15s ease;
        font-size: 12px;
        font-weight: 500;
        padding: 3px 8px;
        display: inline-block;
    }
    .nav-year:hover {
        background: #e0f5f7;
        color: #0796a6;
        text-decoration: none;
        border-color: #0796a6;
    }

    /* Button modernization */
    .btn-sm {
        border-radius: 7px !important;
        font-weight: 500;
        font-size: 12px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-sm:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.14);
    }

    /* Summary card subtle background upgrades */
    .bg-primary-subtle {
        background: linear-gradient(135deg, #ceebee 0%, #b8e3e8 100%) !important;
    }
    .bg-warning-subtle {
        background: linear-gradient(135deg, #fce1d1 0%, #f9cdb5 100%) !important;
    }
    .bg-danger-subtle {
        background: linear-gradient(135deg, #fbdddd 0%, #f8c8c8 100%) !important;
    }
    .bg-success-subtle {
        background: linear-gradient(135deg, #1ec48e 0%, #17a878 100%) !important;
    }
    .bg-dark-subtle {
        background: linear-gradient(135deg, #4dd2e1 0%, #2dbece 100%) !important;
    }
    .bg-light-subtle {
        background: linear-gradient(135deg, #70afee 0%, #4d97e3 100%) !important;
    }

    /* Sticky header for dept table */
    .sticky-top-operator {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: linear-gradient(135deg, #0796a6 0%, #056975 100%);
        color: #fff;
    }
    .sticky-top-operator th {
        color: #fff;
        font-weight: 600;
        font-size: 12px;
    }
    .sticky-bottom {
        position: sticky;
        bottom: 0;
        background: linear-gradient(135deg, #d6e9f9 0%, #c3ddf5 100%);
        z-index: 1;
    }

    /* Page section spacing */
    .row.mt-2 {
        margin-top: 10px !important;
    }

    /* ── Dashboard Header ── */
    .dh-header {
        display: flex;
        align-items: stretch;
        background: #fff;
        border-radius: 12px;
        margin-bottom: 12px;
        box-shadow: 0 4px 20px rgba(7, 150, 166, 0.13), 0 1px 4px rgba(0,0,0,0.06);
        overflow: hidden;
        min-height: 56px;
    }
    .dh-header-left-accent {
        width: 6px;
        flex-shrink: 0;
        background: linear-gradient(180deg, #0db5c8 0%, #056975 100%);
        border-radius: 12px 0 0 12px;
    }
    .dh-header-content {
        flex: 1;
        display: flex;
        align-items: center;
        padding: 8px 14px;
        gap: 12px;
    }
    .dh-nav-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }
    .dh-icon-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #f0fbfc;
        border: 1.5px solid #c6eaee;
        color: #0796a6 !important;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s, border-color 0.15s, transform 0.15s;
        flex-shrink: 0;
    }
    .dh-icon-btn:hover {
        background: #0796a6;
        border-color: #0796a6;
        color: #fff !important;
        transform: scale(1.06);
        text-decoration: none;
    }
    .dh-title-block {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }
    .dh-title-icon-wrap {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0db5c8, #056975);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(7, 150, 166, 0.35);
    }
    .dh-title-icon-wrap i {
        font-size: 20px;
        color: #fff;
    }
    .dh-title-text {
        font-size: 15px;
        font-weight: 700;
        color: #1a3c42;
        letter-spacing: 0.3px;
        line-height: 1.2;
    }
    .dh-title-sub {
        font-size: 11px;
        color: #7ab5bc;
        font-weight: 500;
        letter-spacing: 0.2px;
        margin-top: 1px;
    }
    .dh-right-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .dh-att-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 8px;
        background: linear-gradient(135deg, #0db5c8, #0796a6);
        color: #fff !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(7, 150, 166, 0.35);
        transition: box-shadow 0.18s, transform 0.15s;
        white-space: nowrap;
    }
    .dh-att-btn:hover {
        box-shadow: 0 6px 18px rgba(7, 150, 166, 0.45);
        transform: translateY(-1px);
        color: #fff;
        text-decoration: none;
    }
    .dh-date-wrap {
        display: flex;
        align-items: center;
        gap: 7px;
        background: #f0fbfc;
        border: 1.5px solid #c6eaee;
        border-radius: 9px;
        padding: 5px 12px;
        transition: border-color 0.18s, box-shadow 0.18s;
        flex-shrink: 0;
    }
    .dh-date-wrap:focus-within {
        border-color: #0796a6;
        box-shadow: 0 0 0 3px rgba(7, 150, 166, 0.15);
    }
    .dh-date-icon {
        font-size: 17px;
        color: #0796a6;
        flex-shrink: 0;
    }
    .dh-date-input {
        border: none;
        background: transparent;
        font-size: 13px;
        font-weight: 700;
        color: #1a3c42;
        outline: none;
        cursor: pointer;
        min-width: 130px;
    }

    /* ── Summary Stat Cards ── */
    .sc-stats-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .sc-stat-card {
        flex: 1;
        min-width: 130px;
        background: #fff;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        border: 1.5px solid transparent;
        transition: transform 0.18s, box-shadow 0.18s;
        overflow: hidden;
        position: relative;
    }
    .sc-stat-card::before {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 0 0 14px 14px;
    }
    .sc-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    /* per-card accent color */
    .sc-card-teal  { border-color: #c8eef2; } .sc-card-teal::before  { background: linear-gradient(90deg,#0db5c8,#0796a6); }
    .sc-card-blue  { border-color: #c2d8f8; } .sc-card-blue::before  { background: linear-gradient(90deg,#3b82f6,#1d4ed8); }
    .sc-card-green { border-color: #bbf0d8; } .sc-card-green::before { background: linear-gradient(90deg,#10b981,#059669); }
    .sc-card-cyan  { border-color: #a5e4ec; } .sc-card-cyan::before  { background: linear-gradient(90deg,#06b6d4,#0891b2); }
    .sc-card-red   { border-color: #fcc2c2; } .sc-card-red::before   { background: linear-gradient(90deg,#ef4444,#dc2626); }
    .sc-card-orange{ border-color: #fdd8b0; } .sc-card-orange::before{ background: linear-gradient(90deg,#f97316,#ea580c); }

    /* icon circle */
    .sc-card-icon-wrap {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .sc-card-icon-wrap i,
    .sc-card-icon-wrap a i { font-size: 22px; color: #fff; }
    .sc-card-icon-wrap a   { display: flex; align-items: center; justify-content: center; }
    .sc-icon-teal   { background: linear-gradient(135deg,#0db5c8,#0796a6); box-shadow: 0 4px 12px rgba(7,150,166,.35); }
    .sc-icon-blue   { background: linear-gradient(135deg,#3b82f6,#1d4ed8); box-shadow: 0 4px 12px rgba(59,130,246,.35); }
    .sc-icon-green  { background: linear-gradient(135deg,#10b981,#059669); box-shadow: 0 4px 12px rgba(16,185,129,.35); }
    .sc-icon-cyan   { background: linear-gradient(135deg,#06b6d4,#0891b2); box-shadow: 0 4px 12px rgba(6,182,212,.35); }
    .sc-icon-red    { background: linear-gradient(135deg,#ef4444,#dc2626); box-shadow: 0 4px 12px rgba(239,68,68,.35); }
    .sc-icon-orange { background: linear-gradient(135deg,#f97316,#ea580c); box-shadow: 0 4px 12px rgba(249,115,22,.35); }

    /* value + label */
    .sc-card-body   { flex: 1; text-align: right; }
    .sc-card-value  { font-size: 22px; font-weight: 800; color: #1e293b; line-height: 1.1; letter-spacing: -0.5px; font-family: Inter,system-ui,sans-serif; }
    .sc-card-label  { font-size: 11px; font-weight: 600; color: #94a3b8; letter-spacing: 0.4px; text-transform: uppercase; margin-top: 2px; }
    .sc-val-red     { color: #ef4444; }
    .sc-val-orange  { color: #f97316; }

    /* split cards (Absent / Operator) */
    .sc-card-split  { display: flex; align-items: center; gap: 8px; flex: 1; justify-content: flex-end; }
    .sc-split-item  { text-align: center; flex: 1; }
    .sc-split-border{ border-right: 1.5px solid #f1f5f9; padding-right: 8px; }

    /* ── Left Panel (Units + MMR) ── */
    .lp-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,0.07);
        overflow: hidden;
        margin-bottom: 10px;
        border: 1.5px solid #e8f4f6;
    }
    .lp-card-header {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        background: linear-gradient(135deg, #0796a6 0%, #056975 100%);
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.3px;
    }
    .lp-card-header i { font-size: 15px; opacity: 0.9; }
    .lp-all-btn {
        margin-left: auto;
        background: rgba(255,255,255,0.2);
        color: #fff !important;
        border-radius: 6px;
        padding: 2px 10px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
        text-decoration: none;
    }
    .lp-all-btn:hover { background: rgba(255,255,255,0.35); text-decoration: none; }

    .lp-unit-table-wrap { max-height: 210px; overflow-y: auto; }
    .lp-unit-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11.5px;
    }
    .lp-unit-table thead tr {
        background: #f0fbfc;
        position: sticky;
        top: 0;
        z-index: 1;
    }
    .lp-unit-table thead th {
        padding: 6px 8px;
        color: #0796a6;
        font-weight: 700;
        font-size: 11px;
        text-align: center;
        border-bottom: 2px solid #c8eef2;
        letter-spacing: 0.3px;
    }
    .lp-unit-row {
        cursor: pointer;
        transition: background 0.13s;
    }
    .lp-unit-row td {
        padding: 6px 8px;
        text-align: center;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
    }
    .lp-unit-name { font-weight: 700 !important; color: #1e293b !important; }
    .lp-unit-row:hover td { background: #f0fbfc; color: #0796a6; }
    .lp-row-active td {
        background: linear-gradient(90deg, #e0f7fa, #f0fbfc) !important;
        color: #0796a6 !important;
        font-weight: 700 !important;
    }
    .lp-row-active .lp-unit-name { color: #056975 !important; }

    /* MMR */
    .lp-mmr-body {
        display: flex;
        align-items: stretch;
        padding: 12px 10px;
        gap: 0;
    }
    .lp-mmr-stat {
        flex: 1;
        text-align: center;
        cursor: pointer;
        padding: 6px 8px;
        border-radius: 10px;
        transition: background 0.15s;
    }
    .lp-mmr-stat:hover { background: #f0fbfc; }
    .lp-mmr-border { border-right: 2px solid #e8f4f6; }
    .lp-mmr-label {
        font-size: 10.5px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 4px;
    }
    .lp-mmr-value {
        font-size: 22px;
        font-weight: 800;
        font-family: Inter, system-ui, sans-serif;
        letter-spacing: -0.5px;
        line-height: 1;
    }
    .lp-val-teal  { color: #0796a6; }
    .lp-val-green { color: #10b981; }

    /* ── Quick Actions Side Panel ── */
    .biz-action-side-panel { height: 100%; }
    .biz-side-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 12px 10px;
    }
    .biz-side-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        color: #fff !important;
        transition: transform 0.18s, box-shadow 0.18s, opacity 0.15s;
        border: none;
        width: 100%;
    }
    .biz-side-btn:hover {
        transform: translateY(-2px);
        opacity: 0.92;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(0,0,0,0.18);
    }
    .biz-side-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(255,255,255,0.22);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 14px;
    }
    .biz-side-btn.biz-btn-blue  { background: linear-gradient(135deg, #3b82f6, #1d4ed8); box-shadow: 0 3px 10px rgba(59,130,246,0.35); }
    .biz-side-btn.biz-btn-red   { background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 3px 10px rgba(239,68,68,0.35); }
    .biz-side-btn.biz-btn-green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 3px 10px rgba(16,185,129,0.35); }

    /* ── Business Unit Panel Heading ── */
    .biz-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 16px;
        background: #fff;
        border-bottom: 2px solid #e8f7f9;
        flex-wrap: wrap;
        gap: 10px;
    }
    .biz-panel-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .biz-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        border: 2px solid transparent;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .biz-action-btn i {
        font-size: 13px;
    }
    .biz-btn-blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 3px 10px rgba(59,130,246,0.35);
    }
    .biz-btn-blue:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
        box-shadow: 0 6px 16px rgba(59,130,246,0.45);
        transform: translateY(-2px);
        text-decoration: none;
    }
    .biz-btn-red {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 3px 10px rgba(239,68,68,0.35);
    }
    .biz-btn-red:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: #fff;
        box-shadow: 0 6px 16px rgba(239,68,68,0.45);
        transform: translateY(-2px);
        text-decoration: none;
    }
    .biz-btn-green {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 3px 10px rgba(16,185,129,0.35);
    }
    .biz-btn-green:hover {
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff;
        box-shadow: 0 6px 16px rgba(16,185,129,0.45);
        transform: translateY(-2px);
        text-decoration: none;
    }
    .biz-panel-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #1a3c42;
        letter-spacing: 0.3px;
    }
    .biz-panel-title i {
        font-size: 18px;
        color: #0796a6;
    }
    /* ============================================================= */
</style>
