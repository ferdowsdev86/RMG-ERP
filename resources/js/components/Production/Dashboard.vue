<template>
	<div class="row">
        <div class="col">
          <form role="form" method="get" id="formReport">
            <div class="iq-card web-view" id="result-section">
              <div class="iq-card-header d-flex mb-0">
                 <div class="iq-header-title w-100">
                    <div class="row">
                      <div style="width: 15%; float: left; margin-left: 2%;">
                        <div id="result-section-btn">
                          <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="margin-top: 3px;"><i class="las la-print"></i> </button>

                          <button type="button" class="btn btn-sm btn-info hidden-print" @click="excelDownload" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Report" style="margin-top: 3px;"><i class="fa fa-file-excel-o"></i> </button>
                        </div>
                      </div>
                      <div class="text-center" style="width: 20%; float: left">
                          <div id="unitShow" class="sidepanel production-sidepa"> 
                            <div class="row">
                                <div class="col p-0 pr-1" v-for="(unit, key) in attributes.unitList">
                                  <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                    <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" :value="unit" @change="unitChange">
                                    <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                  </div>
                                </div>
                            </div>
                        </div>
                      </div>
                      <div class="text-center" style="width: 34%; float: left">
                        <h4 class="text-center">Group Production Status</h4>
                        <h5 class="text-center">Report Date: {{ fields.report_date }}</h5>
                        <!-- <h4 class="text-center"> Group Production Status</h4> -->
                      </div>
                      <div style="width: 10%;"></div>
                      <div style="width: 15%; float: right;">
                        
                        <div class="form-group has-float-label has-required ">
                          <input type="date" class="report_date form-control month-report" id="date" v-model="fields.report_date" placeholder=" Month-Year" required="required" :max="fields.current_date" autocomplete="off" @change="dateChange">
                          <label for="date">Report Date</label>
                        </div>
                        
                      </div>
                    </div>
                 </div>
              </div>
              <div class="iq-card-body ">
                <div class="pageload" v-if="loader==true">
                    <div class="panel w-100">
                      <div class="panel-body">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                      </div>
                    </div>
                </div>
                <div v-else class="result-data" id="result-data">
                    <h3 class="text-center hidden-act">Group Production Status</h3>
                    <h5 class="text-center hidden-act">Report Date: {{ fields.report_date }}</h5>
                    <div class="section-content fixed_making">
                        <table class="table table-bordered table-hover table-fixed table-head item-table-head1 w-100" style="border:1;">
                            <thead class="">
                                <tr>
                                    <th class="center table-customization">Category</th>
                                    <th class="center table-customization">Report Type</th>
                                    <th colspan="2" class="center table-customization" v-for="(unit, unitKey) in unitColumn">{{ unit }}</th>
                                    <th colspan="2" class="center table-customization">Total</th>
                                </tr>
                            </thead>    
                            <tbody class="attendance-section">
                                <tr>
                                    <td rowspan="7"><h4 class="text-center">Attendance</h4></td>
                                    <td>OT Holder Present</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].worker }}</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.worker }}</b></td>
                                </tr>
                                <tr>
                                    <td>Staff Present</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].staff_mana }}</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.staff_mana }}</b></td>
                                </tr>
                                <tr>
                                    <td>Total Present</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].total }}</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.total }}</b></td>
                                </tr>
                                <tr>
                                    <td>Working Hour</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ numberFormat(resultData[unit].working_hour) }} (Avg OT - {{ resultData[unit].avgOt }} )</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.working_hour }}</b></td>
                                </tr>
                                <tr>
                                    <td>More than 4 hour OT</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">
                                        <a class="text-success" @click="onClickModal(unit, fields.report_date, 'date')">{{ numberFormat(resultData[unit].more_than_ot) }} </a>
                                    </td>
                                    <td colspan="2" class="text-center"><b>
                                        <a class="text-success" @click="onClickModal('all', fields.report_date, 'date')">{{ numberFormat(summary.more_than_ot) }} </a>
                                    </b></td>
                                </tr>
                                
                                <tr>
                                    <td>MMR</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">
                                        <a class="text-success" @click="onClickMmrDetails(resultData[unit], unit)">{{ resultData[unit].mmr }}</a>
                                    </td>
                                    <td colspan="2" class="text-center"><b>{{ summary.mmr }}</b></td>
                                </tr>
                                <tr>
                                    <td>Absent</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].absentPer }} %</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.absentPer }} %</b></td>
                                </tr>
                                
                            </tbody>
                            <tbody class="sah-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">SAH</h4></td>
                                    <td>&nbsp; </td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </template>
                                    <td class="text-center table-info"><b>Daily</b></td>
                                    <td class="text-center table-info"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].sah_plan) }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_sah_plan) }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.sah_plan) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_sah_plan) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].sah_achieve) }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_sah_achieve) }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.sah_achieve) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_sah_achieve) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].sah_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].sah_divi)) }}</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_sah_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_sah_divi)) }}</td>
                                    </template>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].sah_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].sah_divi_per), 2, '.', ',') }}%</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_sah_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_sah_divi_per), 2, '.', ',') }}%</td>
                                    </template>
                                </tr>
                            </tbody>
                            <tbody class="eff-section">
                                <tr>
                                    <td rowspan="4"><h4 class="text-center">Efficiency</h4></td>
                                    <td>&nbsp; </td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </template>
                                    <td class="text-center table-info"><b>Daily</b></td>
                                    <td class="text-center table-info"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].eff_plan, 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_eff_plan, 2, '.', ',') }}</td>
                                    </template>
                                    <!-- <td class="text-center"><b>{{ numberFormat(summary.eff_plan, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_eff_plan, 2, '.', ',') }}</b></td> -->
                                    
                                </tr>
                                <tr>
                                    <td>Actual %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].eff_achieve, 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_eff_achieve, 2, '.', ',') }}</td>
                                    </template>
                                    <!-- <td class="text-center"><b>{{ numberFormat(summary.eff_achieve, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_eff_achieve, 2, '.', ',') }}</b></td> -->
                                    
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].eff_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].eff_divi), 2, '.', ',') }}</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_eff_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_eff_divi), 2, '.', ',') }}</td>
                                    </template>
                                    
                                </tr>
                            </tbody>
                            <tbody class="production-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">Production</h4></td>
                                    <td>&nbsp; </td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </template>
                                    <td class="text-center table-info"><b>Daily</b></td>
                                    <td class="text-center table-info"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.production[unit].prod_plan }}</td>
                                        <td class="text-center">{{ resultData.production[unit].cumulative_prod_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.prod_plan) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_prod_plan) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.production[unit].prod_achieve }}</td>
                                        <td class="text-center">{{ resultData.production[unit].cumulative_prod_achieve }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.prod_achieve) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_prod_achieve) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].prod_divi < 0?'table-danger':'table-success'">{{ Math.abs(resultData.production[unit].prod_divi) }}</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_prod_divi < 0?'table-danger':'table-success'">{{ Math.abs(resultData.production[unit].cumulative_prod_divi) }}</td>
                                    </template>
                                    <td class="text-center fwb" :class="summary.prod_divi < 0?'table-danger':'table-success'"><b>{{ numberFormat(Math.abs(summary.prod_divi)) }}</b></td>
                                    <td class="text-center fwb" :class="summary.cumulative_prod_divi < 0?'table-danger':'table-success'"><b>{{ numberFormat(Math.abs(summary.cumulative_prod_divi)) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].prod_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].prod_divi_per), 2, '.', ',') }}%</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_prod_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_prod_divi_per), 2, '.', ',') }}%</td>
                                    </template>
                                </tr>
                            </tbody>
                            <tbody class="cm-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">CM ($)</h4></td>
                                    <td>&nbsp; </td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </template>
                                    <td class="text-center table-info"><b>Daily</b></td>
                                    <td class="text-center table-info"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cm_plan) }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_cm_plan) }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.cm_plan) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_plan) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cm_achieve) }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_cm_achieve) }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.cm_achieve) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_achieve) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].cm_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cm_divi)) }}</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_cm_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_cm_divi)) }}</td>
                                    </template>
                                    <td class="text-center"><b></b></td>
                                    <td class="text-center" ><b></b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].cm_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cm_divi_per), 2, '.', ',') }}%</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_cm_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_cm_divi_per), 2, '.', ',') }}%</td>
                                    </template>
                                </tr>
                            </tbody>
                            <tbody class="ship-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">Shipment ($)</h4></td>
                                    <td>&nbsp; </td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </template>
                                    <td class="text-center table-info"><b>Daily</b></td>
                                    <td class="text-center table-info"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ shipInfo[unit].ship_plan }} (${{ numberFormat(shipInfo[unit].ship_plan_value, 2, '.', ',') }})</td>
                                        <td class="text-center">{{ shipInfo[unit].cumulative_ship_plan }} (${{ numberFormat(shipInfo[unit].cumulative_ship_plan_value, 2, '.', ',') }})</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.ship_plan) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_plan) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ shipInfo[unit].ship_achieve }} (${{ numberFormat(shipInfo[unit].ship_achieve_value, 2, '.', ',') }})</td>
                                        <td class="text-center">{{ shipInfo[unit].cumulative_ship_achieve }} (${{ numberFormat(shipInfo[unit].cumulative_ship_achieve_value, 2, '.', ',') }})</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(summary.ship_achieve) }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(summary.cumulative_ship_achieve) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="shipInfo[unit].ship_divi < 0?'table-danger':'table-success'">{{ Math.abs(shipInfo[unit].ship_divi) }}</td>
                                        <td class="text-center fwb" :class="shipInfo[unit].cumulative_ship_divi < 0?'table-danger':'table-success'">{{ Math.abs(shipInfo[unit].cumulative_ship_divi) }}</td>
                                    </template>
                                    <td class="text-center"></td>
                                    <td class="text-center" ></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="shipInfo[unit].ship_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(shipInfo[unit].ship_divi_per), 2, '.', ',') }}</td>
                                        <td class="text-center fwb" :class="shipInfo[unit].cumulative_ship_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(shipInfo[unit].cumulative_ship_divi_per), 2, '.', ',') }}</td>
                                    </template>
                                </tr>
                                
                            </tbody>
                            <tbody class="ot-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">OT Hour</h4></td>
                                    <td>&nbsp; </td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </template>
                                    <td class="text-center table-info"><b>Daily</b></td>
                                    <td class="text-center table-info"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.production[unit].hour_plan }}</td>
                                        <td class="text-center">{{ resultData.production[unit].cumulative_hour_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.hour_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_hour_plan }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">
                                            <a class="text-success" @click="onClickModal(unit, fields.report_date, 'date')">{{ numberFormat(resultData.production[unit].hour_achieve) }} </a>
                                            
                                        </td>
                                        <td class="text-center">
                                            <a class="text-success" @click="onClickModal(unit, fields.report_date, 'range')">{{ numberFormat(resultData.production[unit].cumulative_hour_achieve) }} </a>
                                            
                                        </td>
                                    </template>
                                    <td class="text-center"><b>
                                        <a class="text-success" @click="onClickModal('all', fields.report_date, 'date')">{{ numberFormat(summary.hour_achieve) }}</a></b></td>
                                    <td class="text-center"><b><a class="text-success" @click="onClickModal('all', fields.report_date, 'range')">{{ numberFormat(summary.cumulative_hour_achieve) }}</a></b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.production[unit].hour_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].hour_divi)) }}</td>
                                        <td class="text-center" :class="resultData.production[unit].cumulative_hour_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_hour_divi)) }}</td>
                                    </template>
                                    <td class="text-center fwb" :class="summary.hour_divi < 0 ? 'table-danger' : 'table-success'" ><b>{{ numberFormat(Math.abs(summary.hour_divi)) }}</b></td>
                                    <td class="text-center fwb" :class="summary.cumulative_hour_divi < 0 ? 'table-danger' : 'table-success'" ><b>{{ numberFormat(Math.abs(summary.cumulative_hour_divi)) }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center fwb" :class="resultData.production[unit].hour_divi_per < 0 ? 'table-danger' : 'table-success'">{{ resultData.production[unit].hour_divi_per }} %</td>
                                        <td class="text-center fwb" :class="resultData.production[unit].cumulative_hour_divi_per < 0 ? 'table-danger' : 'table-success'">{{ resultData.production[unit].cumulative_hour_divi_per }} %</td>
                                    </template>
                                </tr>
                            </tbody>
                            <tbody v-if="!loaderDetails && !loaderWait">
                                <tr>
                                    <td colspan="10">
                                        <h3 class="text-center"> <a class="btn btn-outline-primary btn-md" @click="loadDetails"><i class="las la-sync-alt"></i> Load Details </a> </h3>
                                    </td>
                                </tr>
                            </tbody>
                            <tbody v-if="loaderWait">
                                <tr>
                                    <td colspan="10">
                                        <h3 class="text-center"> <img :src="base_url+'/assets/img/loader-cycle-old.gif'" alt="" style="height:50px;"> </h3>
                                    </td>
                                </tr>
                            </tbody>
                            <template v-if="loaderDetails">
                                <tbody>
                                    <tr>
                                        <td colspan="10" class="table-secondary auto_fixed_ma">
                                            <h4 class="text-center"> Detail Analysis Reports </h4>
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody class="attendance-section">
                                    <tr>
                                        <td rowspan="21"><h4 class="text-center">Attendance</h4></td>
                                        <td>OT Holder Present Budget</td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>OT Holder Actual </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].worker }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.worker }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].worker }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.worker }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Staff Present Budget</td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Staff Actual </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].staff_mana }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.staff_mana }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].staff_mana }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.staff_mana }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Total Present </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].total }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.total }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Total On Roll  </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">
                                            {{ resultData[unit].total_emp }}
                                        </td>
                                        <td colspan="2" class="text-center"><b>
                                            {{ summary.total_emp }}
                                        </b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">
                                            {{ resultData[unit].total_vari }}
                                        </td>
                                        <td colspan="2" class="text-center"><b>
                                            {{ summary.total_vari }}
                                        </b></td>
                                    </tr>
                                    <tr>
                                        <td>MMR Budget </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>MMR Actual </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].mmr }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.mmr }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].mmr }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.mmr }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Working Hour Plan  </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Working Hour Actual  </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].working_hour }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.working_hour }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation  </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].working_hour }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.working_hour }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Average Monthly Working Hour Budget </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Average Monthly Working Hour Actual  </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].avgWorkingHour }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.avgWorkingHour }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Absent Percentage Target </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Absent Percentage Actual </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].absentPer }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.absentPer }} %</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].absentPer }}</td>
                                        <td colspan="2" class="text-center"><b>{{ summary.absentPer }} %</b></td>
                                    </tr>
                                    
                                </tbody>

                                <tbody>
                                    <tr><td colspan="10">&nbsp;</td></tr>
                                </tbody>
                                <tbody class="production-section">
                                    <tr>
                                        <td rowspan="7"><h4 class="text-center">Production</h4></td>
                                        <td>&nbsp; </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center table-info"><b>Daily</b></td>
                                            <td class="text-center table-info"><b>Cumulative</b></td>
                                        </template>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ resultData.production[unit].prod_plan }}</td>
                                            <td class="text-center">{{ resultData.production[unit].cumulative_prod_plan }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.prod_plan) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_prod_plan) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ resultData.production[unit].prod_achieve }}</td>
                                            <td class="text-center">{{ resultData.production[unit].cumulative_prod_achieve }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.prod_achieve) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_prod_achieve) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].prod_divi < 0?'table-danger':'table-success'">{{ Math.abs(resultData.production[unit].prod_divi) }}</td>
                                            <td class="text-center fwb" :class="resultData.production[unit].cumulative_prod_divi < 0?'table-danger':'table-success'">{{ Math.abs(resultData.production[unit].cumulative_prod_divi) }}</td>
                                        </template>
                                        <td class="text-center fwb" :class="summary.prod_divi < 0?'table-danger':'table-success'"><b>{{ numberFormat(Math.abs(summary.prod_divi)) }}</b></td>
                                        <td class="text-center fwb" :class="summary.cumulative_prod_divi < 0?'table-danger':'table-success'"><b>{{ numberFormat(Math.abs(summary.cumulative_prod_divi)) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cm_plan) }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_cm_plan) }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.cm_plan) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_plan) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual CM</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cm_achieve) }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_cm_achieve) }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.cm_achieve) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_achieve) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation CM</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].cm_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cm_divi)) }}</td>
                                            <td class="text-center fwb" :class="resultData.production[unit].cumulative_cm_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_cm_divi)) }}</td>
                                        </template>
                                        <td class="text-center"><b></b></td>
                                        <td class="text-center" ><b></b></td>
                                    </tr>
                                </tbody>
                                
                                <tbody v-for="(week, i) in resultData.weeks">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(resultData.production[unit].prod_week[i].plan, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(resultData.production[unit].prod_week[i].achieve, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].prod_week[i].divi < 0?'table-danger':'table-success'" colspan="2" >
                                                {{ numberFormat(Math.abs(resultData.production[unit].prod_week[i].divi), 0, '.', ',') }}  
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    
                                </tbody>
                                <tbody>
                                    <tr><td colspan="10">&nbsp;</td></tr>
                                </tbody>
                                <tbody class="sah-section">
                                    <tr>
                                        <td rowspan="5"><h4 class="text-center">SAH</h4></td>
                                        <td>&nbsp; </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center table-info"><b>Daily</b></td>
                                            <td class="text-center table-info"><b>Cumulative</b></td>
                                        </template>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].sah_plan) }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_sah_plan) }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.sah_plan) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_sah_plan) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].sah_achieve) }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_sah_achieve) }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.sah_achieve) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_sah_achieve) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].sah_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].sah_divi)) }}</td>
                                            <td class="text-center fwb" :class="resultData.production[unit].cumulative_sah_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_sah_divi)) }}</td>
                                        </template>
                                    </tr>
                                    <tr>
                                        <td>Variation %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].sah_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].sah_divi_per), 2, '.', ',') }}%</td>
                                            <td class="text-center fwb" :class="resultData.production[unit].cumulative_sah_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_sah_divi_per), 2, '.', ',') }}%</td>
                                        </template>
                                    </tr>
                                </tbody>
                                
                                <tbody v-for="(week, i) in resultData.weeks">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(resultData.production[unit].sah_week[i].plan, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(resultData.production[unit].sah_week[i].achieve, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].sah_week[i].divi < 0?'table-danger':'table-success'" colspan="2" >
                                                {{ numberFormat(Math.abs(resultData.production[unit].sah_week[i].divi), 0, '.', ',') }}  
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    
                                </tbody>
                                <tbody>
                                    <tr><td colspan="10">&nbsp;</td></tr>
                                </tbody>
                                <tbody class="eff-section">
                                    <tr>
                                        <td rowspan="4"><h4 class="text-center">Efficiency</h4></td>
                                        <td>&nbsp; </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center table-info"><b>Daily</b></td>
                                            <td class="text-center table-info"><b>Cumulative</b></td>
                                        </template>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].eff_plan, 2, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_eff_plan, 2, '.', ',') }}</td>
                                        </template>
                                        <!-- <td class="text-center"><b>{{ numberFormat(summary.eff_plan, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_eff_plan, 2, '.', ',') }}</b></td> -->
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].eff_achieve, 2, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_eff_achieve, 2, '.', ',') }}</td>
                                        </template>
                                        <!-- <td class="text-center"><b>{{ numberFormat(summary.eff_achieve, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_eff_achieve, 2, '.', ',') }}</b></td> -->
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].eff_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].eff_divi), 2, '.', ',') }}</td>
                                            <td class="text-center fwb" :class="resultData.production[unit].cumulative_eff_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_eff_divi), 2, '.', ',') }}</td>
                                        </template>
                                        
                                    </tr>
                                </tbody>
                                <tbody v-for="(week, i) in resultData.weeks">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(resultData.production[unit].eff_week[i].plan, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(resultData.production[unit].eff_week[i].achieve, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].eff_week[i].divi < 0?'table-danger':'table-success'" colspan="2" >
                                                {{ numberFormat(Math.abs(resultData.production[unit].eff_week[i].divi), 0, '.', ',') }}  
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    
                                </tbody>
                                <tbody>
                                    <tr><td colspan="10">&nbsp;</td></tr>
                                </tbody>
                                <tbody class="ship-section">
                                    <tr>
                                        <td rowspan="7"><h4 class="text-center">Shipment ($)</h4></td>
                                        <td>&nbsp; </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center table-info"><b>Daily</b></td>
                                            <td class="text-center table-info"><b>Cumulative</b></td>
                                        </template>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ shipInfo[unit].ship_plan }} (${{ numberFormat(shipInfo[unit].ship_plan_value, 2, '.', ',') }})</td>
                                            <td class="text-center">{{ shipInfo[unit].cumulative_ship_plan }} (${{ numberFormat(shipInfo[unit].cumulative_ship_plan_value, 2, '.', ',') }})</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.ship_plan) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_plan) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ shipInfo[unit].ship_achieve }} (${{ numberFormat(shipInfo[unit].ship_achieve_value, 2, '.', ',') }})</td>
                                            <td class="text-center">{{ shipInfo[unit].cumulative_ship_achieve }} (${{ numberFormat(shipInfo[unit].cumulative_ship_achieve_value, 2, '.', ',') }})</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.ship_achieve) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_ship_achieve) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="shipInfo[unit].ship_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(shipInfo[unit].ship_divi_per), 2, '.', ',') }}</td>
                                            <td class="text-center fwb" :class="shipInfo[unit].cumulative_ship_divi_per < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(shipInfo[unit].cumulative_ship_divi_per), 2, '.', ',') }}</td>
                                        </template>
                                    </tr>
                                    <tr>
                                        <td>Planned CM</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cm_plan) }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_cm_plan) }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.cm_plan) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_plan) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual CM</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cm_achieve) }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.production[unit].cumulative_cm_achieve) }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(summary.cm_achieve) }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(summary.cumulative_cm_achieve) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation CM</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="resultData.production[unit].cm_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cm_divi)) }}</td>
                                            <td class="text-center fwb" :class="resultData.production[unit].cumulative_cm_divi < 0?'table-danger':'table-success'">{{ numberFormat(Math.abs(resultData.production[unit].cumulative_cm_divi)) }}</td>
                                        </template>
                                        <td class="text-center"><b></b></td>
                                        <td class="text-center" ><b></b></td>
                                    </tr>
                                </tbody>
                                
                                <tbody v-for="(week, i) in resultData.weeks">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(shipInfo[unit].ship_week[i].plan, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(shipInfo[unit].ship_week[i].achieve, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center fwb" :class="shipInfo[unit].ship_week[i].divi < 0?'table-danger':'table-success'" colspan="2" >
                                                {{ numberFormat(Math.abs(shipInfo[unit].ship_week[i].divi), 0, '.', ',') }}  
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b></b></td>
                                    </tr>
                                    
                                </tbody>
                            </template>
                        </table>
                    </div>  
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal right fade" id="right_modal_lg" tabindex="-1" role="dialog" aria-labelledby="right_modal_lg">
            <div class="modal-dialog modal-lg right-modal-width" role="document" > 
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view " data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right-extra"> OT Hour Report &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </h5>
                        
                        &nbsp; &nbsp; &nbsp; 
                        <button type="button" class="btn btn-sm btn-success hidden-print"
                            @click="excelDownloadModal()" data-toggle="tooltip" data-placement="top"
                            title="Download Details" data-original-title="Excel Download"
                            style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        
                        <div class="modal-content-result-extra" id="content-result-extra">
                            <div v-if="emp_data.loader">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                            <div v-else class="panel panel-info">
                                <!-- summary -->
                                <h4 class="text-center"> More Than 4 Hour OT Report </h4>
                                <br>
                                <div style="display: flex;">
                                    <div style="width:40%">
                                        <p class="flex"><b class="subhead-left-text">Unit : </b> <span class="subhead-right-text text-primary"> &nbsp; &nbsp; {{ emp_data.data.summary.units }} </span> </p>
                                        <p class="flex"><b class="subhead-left-text">Date : </b> 
                                            <span class="subhead-right-text text-primary"> &nbsp; &nbsp; {{ emp_data.data.summary.start_date }} </span> 
                                            <span v-if="emp_data.category != 'date'" class="subhead-right-text text-primary"> &nbsp; &nbsp;To &nbsp; {{ emp_data.data.summary.end_date }} </span> 
                                        </p>
                                    </div>
                                    <div style="width:60%">
                                        <table class="table table-bordered" style="border:none;">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th class="center">Unit Name</th>
                                                    <th class="center">Total Employee</th>
                                                    <th class="center">Total OT Hours</th>
                                                    <th class="center">Total > 4 OT Hours</th>
                                                </tr>
                                                
                                            </thead>
                                            <tbody>
                                                <tr v-for="(unit_data, ukey) in emp_data.data.unit_summary">
                                                    <td class="center">{{ ukey }}</td>
                                                    <td class="center">{{ unit_data.total_emp }}</td>
                                                    <td class="center">{{ unit_data.total_ot }}</td>
                                                    <td class="center">{{ unit_data.more_than_ot }}</td>
                                                </tr>
                                                <tr v-if="emp_data.unit == 'all'">
                                                    <td class="text-center fwb">Total</td>
                                                    <td class="center fwb">{{ emp_data.data.summary.total_emp }}</td>
                                                    <td class="center fwb">{{ emp_data.data.summary.total_ot }}</td>
                                                    <td class="center fwb">{{ emp_data.data.summary.more_than_ot }}</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                                <div class="iq-accordion career-style mat-style  ">
                                    <div class="iq-card iq-accordion-block accordion-active" id="ot-summary">
                                       <div class="active-mat clearfix">
                                          <div class="container-fluid">
                                             <div class="row">
                                                <div class="col-sm-12"><a class="accordion-title"><span class="header-title">  Department/Section Wise Summary </span> </a></div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="accordion-details">
                                          <div class="panel-body table-responsive pb-0">
                                            <table class="table table-bordered">
                                              <thead class="table-success">
                                                 <tr>
                                                    <th class="sticky-head" scope="col">Department</th>
                                                    <th class="sticky-head" scope="col">4 > 5</th>
                                                    <th class="sticky-head" scope="col">5 - 6</th>
                                                    <th class="sticky-head" scope="col">6 - 7</th>
                                                    <th class="sticky-head" scope="col">8 ∞ </th>
                                                    <th class="sticky-head" scope="col" width="10">Total&nbsp;Employees</th>
                                                 </tr>
                                              </thead>
                                              <tbody>
                                                <template v-for="(dep_emp,key) in emp_data.data.department_summary">
                                                    <tr class="dept-title cursor-pointer text-primary" :class="dep_emp.section_status == 1?'bg-custom':''">
                                                        <td>
                                                            <a href="#ot-details" @click="getSeeEmployeeList(dep_emp.department_name,'department_id', [dep_emp.data.department_id], 'all')">
                                                                {{ dep_emp.department_name }}
                                                            </a>
                                                            
                                                        </td>
                                                        <td>
                                                            <a href="#ot-details" v-if="dep_emp.data.greater_than_four > 0" @click="getSeeEmployeeList(dep_emp.department_name, 'department_id',[dep_emp.data.department_id], '4')">
                                                                {{ dep_emp.data.greater_than_four }}
                                                            </a>
                                                            <p class="text-black fwn" v-else>{{ dep_emp.data.greater_than_four }}</p>
                                                        </td>
                                                        <td>
                                                            <a href="#ot-details" v-if="dep_emp.data.five_to_six > 0" @click="getSeeEmployeeList(dep_emp.department_name, 'department_id',[dep_emp.data.department_id], '5')">
                                                                {{ dep_emp.data.five_to_six }}
                                                            </a>
                                                            <p class="text-black fwn" v-else>{{ dep_emp.data.five_to_six }}</p>
                                                        </td>
                                                        <td>
                                                            <a href="#ot-details" v-if="dep_emp.data.six_to_seven > 0" @click="getSeeEmployeeList(dep_emp.department_name, 'department_id',[dep_emp.data.department_id], '6')">
                                                                {{ dep_emp.data.six_to_seven }}
                                                            </a>
                                                            <p class="text-black fwn" v-else>{{ dep_emp.data.six_to_seven }}</p>
                                                        </td>
                                                        <td>
                                                            <a href="#ot-details" v-if="dep_emp.data.eight_plus > 0" @click="getSeeEmployeeList(dep_emp.department_name, 'department_id',[dep_emp.data.department_id], '8')">
                                                                {{ dep_emp.data.eight_plus }}
                                                            </a>
                                                            <p class="text-black fwn" v-else>{{ dep_emp.data.eight_plus }}</p>
                                                        </td>
                                                        
                                                        <td>
                                                            <a href="#ot-details" @click="getSeeEmployeeList(dep_emp.department_name,'department_id', dep_emp.data.department_id, 'all')">
                                                                {{ dep_emp.data.total_emp }}
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <template v-if="dep_emp.section_status == 1" v-for="(section_emp,key) in dep_emp.section_info">
                                                        <tr class="sec-title cursor-pointer text-primary" :class="section_emp.sub_section_status == 1?'bg-default':''">
                                                            <td>
                                                                <a href="#ot-details" @click="getSeeEmployeeList(section_emp.section_name,'section_id', [section_emp.data.section_id], 'all')">
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ section_emp.section_name }} <span v-if="section_emp.sub_section_status == 1"> (Sub -Total) </span>
                                                                </a>
                                                                
                                                            </td>
                                                            <td>
                                                                <a href="#ot-details" v-if="section_emp.data.greater_than_four > 0" @click="getSeeEmployeeList(section_emp.section_name,'section_id', [section_emp.data.section_id], '4')">
                                                                    {{ section_emp.data.greater_than_four }}
                                                                </a>
                                                                <p class="text-black fwn" v-else>{{ section_emp.data.greater_than_four }}</p>
                                                            </td>
                                                            <td>
                                                                <a href="#ot-details" v-if="section_emp.data.five_to_six > 0" @click="getSeeEmployeeList(section_emp.section_name,'section_id', [section_emp.data.section_id], '5')">
                                                                    {{ section_emp.data.five_to_six }}
                                                                </a>
                                                                <p class="text-black fwn" v-else>{{ section_emp.data.five_to_six }}</p>
                                                            </td>
                                                            <td>
                                                                <a href="#ot-details" v-if="section_emp.data.six_to_seven > 0" @click="getSeeEmployeeList(section_emp.section_name,'section_id', [section_emp.data.section_id], '6')">
                                                                    {{ section_emp.data.six_to_seven }}
                                                                </a>
                                                                <p class="text-black fwn" v-else>{{ section_emp.data.six_to_seven }}</p>
                                                            </td>
                                                            <td>
                                                                <a href="#ot-details" v-if="section_emp.data.eight_plus > 0" @click="getSeeEmployeeList(section_emp.section_name,'section_id', [section_emp.data.section_id], '8')">
                                                                    {{ section_emp.data.eight_plus }}
                                                                </a>
                                                                <p class="text-black fwn" v-else>{{ section_emp.data.eight_plus }}</p>
                                                            </td>
                                                            <td>
                                                                <a href="#ot-details" @click="getSeeEmployeeList(section_emp.section_name,'section_id', [section_emp.data.section_id], 'all')">
                                                                    {{ section_emp.data.total_emp }}
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <template v-if="section_emp.sub_section_status == 1" v-for="(subsection_emp,key) in section_emp.sub_suction_info">
                                                            <tr >
                                                                <td class="cursor-pointer text-primary">
                                                                    <a href="#ot-details" @click="getSeeEmployeeList(section_emp.section_name+' > '+subsection_emp.sub_section_name,'sub_section_id', [subsection_emp.sub_section_id], 'all', section_emp.data.section_id)">
                                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ subsection_emp.sub_section_name }}
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    <a href="#ot-details" v-if="subsection_emp.greater_than_four > 0" @click="getSeeEmployeeList(section_emp.section_name+' > '+subsection_emp.sub_section_name,'sub_section_id', [subsection_emp.sub_section_id], '4', section_emp.data.section_id)">
                                                                        {{ subsection_emp.greater_than_four }}
                                                                    </a>
                                                                    <p class="text-black fwn" v-else>{{ subsection_emp.greater_than_four }}</p>
                                                                </td>
                                                                <td>
                                                                    <a href="#ot-details" v-if="subsection_emp.five_to_six > 0" @click="getSeeEmployeeList(section_emp.section_name+' > '+subsection_emp.sub_section_name,'sub_section_id', [subsection_emp.sub_section_id], '5', section_emp.data.section_id)">
                                                                        {{ subsection_emp.five_to_six }}
                                                                    </a>
                                                                    <p class="text-black fwn" v-else>{{ subsection_emp.five_to_six }}</p>
                                                                </td>
                                                                <td>
                                                                    <a href="#ot-details" v-if="subsection_emp.six_to_seven > 0" @click="getSeeEmployeeList(section_emp.section_name+' > '+subsection_emp.sub_section_name,'sub_section_id', [subsection_emp.sub_section_id], '6', section_emp.data.section_id)">
                                                                        {{ subsection_emp.six_to_seven }}
                                                                    </a>
                                                                    <p class="text-black fwn" v-else>{{ subsection_emp.six_to_seven }}</p>
                                                                </td>
                                                                <td>
                                                                    <a href="#ot-details" v-if="subsection_emp.eight_plus > 0" @click="getSeeEmployeeList(section_emp.section_name+' > '+subsection_emp.sub_section_name,'sub_section_id', [subsection_emp.sub_section_id], '8', section_emp.data.section_id)">
                                                                        {{ subsection_emp.eight_plus }}
                                                                    </a>
                                                                    <p class="text-black fwn" v-else>{{ subsection_emp.eight_plus }}</p>
                                                                </td>
                                                                <td>
                                                                    <a href="#ot-details" @click="getSeeEmployeeList(section_emp.section_name+' > '+subsection_emp.sub_section_name,'sub_section_id', [subsection_emp.sub_section_id], 'all', section_emp.data.section_id)">
                                                                        {{ subsection_emp.total_emp }}
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </template>

                                                </template>
                                                <tr v-if="emp_data.data.department_summary.length === 0">
                                                    <td class="text-center" colspan="6">No data found!</td>
                                                </tr>
                                                <tr v-else>
                                                    <td class="text-center fwb" colspan="5">Total</td>
                                                    <td class="fwb text-success">
                                                        <a href="#ot-details" @click="getSeeAllEmployeeList()">
                                                            {{ emp_data.data.summary.total_emp }}
                                                        </a>
                                                    </td>
                                                </tr>
                                              </tbody>
                                           </table>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="iq-card iq-accordion-block accordion-active" id="ot-details">
                                       <div class="active-mat clearfix">
                                          <div class="container-fluid">
                                             <div class="row">
                                                <div class="col-sm-12">
                                                    
                                                    <a class="accordion-title">
                                                        <span class="header-title">Details - {{ ot_emp_data.name }}</span>
                                                    </a> 
                                                    <h4 class="text-center d-inline">Total Employees: {{ ot_emp_data.total_emp }}</h4>
                                                    &nbsp; &nbsp; &nbsp;
                                                    <a class="view" data-toggle="tooltip" data-placement="top" title="" data-original-title="Back to summary" href="#ot-summary">
                                                        <i class="las la-chevron-up"></i>
                                                    </a>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="accordion-details">
                                          <div class="panel-body table-responsive" style="height:500px;overflow:auto">
                                            <table class="table table-striped table-bordered">
                                              <thead class="table-dark">
                                                 <tr>
                                                    <th class="sticky-head-no-bg" scope="col">#</th>
                                                    <th class="sticky-head-no-bg" scope="col">Unit</th>
                                                    <th class="sticky-head-no-bg" scope="col">Associate ID</th>
                                                    <th class="sticky-head-no-bg" scope="col">Name</th>
                                                    <th class="sticky-head-no-bg" scope="col">Department</th>
                                                    <th class="sticky-head-no-bg" scope="col">Section</th>
                                                    <th class="sticky-head-no-bg" scope="col">Sub&nbsp;Section</th>
                                                    <th class="sticky-head-no-bg" scope="col">Floor</th>
                                                    <th class="sticky-head-no-bg" scope="col">Line</th>
                                                    <th class="sticky-head-no-bg" scope="col">
                                                        <p v-if="emp_data.category != 'date'">Day</p>
                                                        <p v-else>
                                                            Days
                                                        </p>
                                                    </th>
                                                    <th class="sticky-head-no-bg" scope="col">OT&nbsp;Hour</th>
                                                    <th class="sticky-head-no-bg" scope="col"> >&nbsp;4&nbsp;OT&nbsp;Hour</th>
                                                    
                                                 </tr>
                                              </thead>
                                              <tbody>
                                                <tr v-if="ot_emp_data.loader">
                                                    <td colspan="12" class="text-center">
                                                        <img :src="base_url+'/images/loader.gif'" alt="">
                                                    </td>
                                                </tr>
                                                <template v-else>
                                                    <tr v-for="(emp,key) in ot_emp_data.values">
                                                        <td>{{ ++key }}</td>
                                                        <td>{{ emp.unit_name }}</td>
                                                        <td>
                                                            <a class="text-success" @click="onClickJobCard(emp.associate_id, emp_data.data.year_month)">{{ emp.associate_id }}</a>
                                                        </td>
                                                        <td>{{ emp.as_name }}</td>
                                                        <td>{{ emp.department_name }}</td>
                                                        <td>{{ emp.section_name }}</td>
                                                        <td>{{ emp.sub_section_name }}</td>
                                                        <td>{{ emp.floor_name }}</td>
                                                        <td>{{ emp.line_name }}</td>
                                                        <td>{{ emp.total_days }}</td>
                                                        <td>{{ emp.ot_hours_clock }}</td>
                                                        <td>{{ emp.more_than_ot_clock }}</td>
                                                    </tr>
                                                    <tr v-if="ot_emp_data.values.length === 0">
                                                        <td class="text-center" colspan="12">No data found!</td>
                                                    </tr>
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
            </div>
        </div>
        <!-- job card info -->
        <div class="modal right fade" id="right_modal_jobcard" tabindex="-1" role="dialog" aria-labelledby="right_modal_jobcard">
          <div class="modal-dialog modal-lg right-modal-width" role="document" > 
            <div class="modal-content">
              <div class="modal-header">
                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
              <i class="las la-chevron-left"></i>
            </a>
                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Job card </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body" style="padding-top: 0;">
                <div v-if="empModalFlag">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
                <div v-else class="col-12 h-min-400">
                  <div class="modal-content-result" id="content-result-jobcard" v-html="job_card_info"></div>
                </div>
              </div>
              
            </div>
          </div>
        </div>
        <div class="modal fade apps-modal" id="mmr-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:450px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 200px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-center">{{ mmr_info.unit }} - MMR Employee Details</h4>
                    </div>
                    <div id="po-priority" class="pb-1" style="overflow:auto">
                        <div class="panel">
                            <div class="panel-body">
                                <table class="table table-bordered table-hover" style="width:100%">
                                    <tr>
                                        <th class="text-center">SL</th>
                                        <th class="text-center">Label</th>
                                        <th class="text-center">Employee</th>
                                    </tr>

                                    <tr v-for="(opr, i) in mmr_info.values">
                                        <td class="text-center">{{ ++i }}</td>
                                        <td class="text-left">{{ opr.label }}</td>
                                        <td class="text-center">{{ opr.count }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="text-center">Total</td>
                                        <td class="text-center">{{ mmr_info.total_opr }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
  name: "DailyProductionDashboard",
  data() {
    return {
      	base_url: window.location.origin,
        errors:[],
        loader:true,
        loaderDetails:false,
        loaderWait:false,
        fields: {
           	current_date: '',
           	report_date: '',
            unit:[]
        },
        column: {
            MBM: true,
            CEIL: true,
            AQL: true,
        },
        attInfo:[],
        prodInfo:[],
        shipInfo:[],
        resultData:[],
        summary:[],
        empModalFlag: false,
        job_card_info: null,
        emp_data:{
            loader: true,
            unit: '',
            category: 'date',
            year_month: '',
            data:[]
        },
        ot_emp_data:{
            loader: true,
            name:'All',
            total_emp:0,
            values:[]
        },
        mmr_info:{
            unit:'',
            total_opr:0,
            values:[]
        }
    };
  },
  props: ["attributes"],
  created() {
    this.fields.current_date = this.attributes.current_date;
    this.fields.report_date = this.attributes.report_date;
    let unitList = Object.values(this.attributes.unitList)
    if(unitList.includes('MBM')){
        this.column.MBM = true;
    }else{
        this.column.MBM = false;
    }
    if(unitList.includes('CEIL')){
        this.column.CEIL = true;
    }else{
        this.column.CEIL = false;
    }
    if(unitList.includes('AQL')){
        this.column.AQL = true;
    }else{
        this.column.AQL = false;
    }
    this.loadProduction();

  },
  computed: {
    unitColumn(){
        return $.map(this.column, function(value, index) { 
            if(value){
                return [index]; 
            }
        });
    }
  },
  methods: {
    onClickModal(unit, date, category){
        // console.log(category)
        this.emp_data = {
            unit: unit,
            loader: true,
            category: category,
            data:{}
        };
        $('#right_modal_lg').modal('show');
        axios.get(this.base_url+'/production/more-than-ot-data', {
            params: {
                unit_name: unit,
                date: date,
                category: category
            }
        })
        .then(response => {
            if(response.data.type == 'success'){
                this.emp_data.loader = false;
                this.emp_data.data = response.data.values;
                this.getSeeAllEmployeeList();
            }else{
                $.notify(response.data.message, response.data.type)
            }
        })
        .catch(error => {
            console.log(error)
        })
    },
    onClickJobCard(associate_id, year_month){
        this.empModalFlag = true;
        this.job_card_info = null;
        $('#right_modal_jobcard').modal('show');
        axios.get(this.base_url+'/hr/reports/job-card-report', {
            params: {
                associate: associate_id,
                month_year: year_month
            }
        })
        .then(response => {

            this.empModalFlag = false;
            this.job_card_info = response.data;
        })
        .catch(error => {
            console.log(error)
        })
    },
  	unitChange(){
        if(this.fields.unit.length === 0){
            this.column.MBM = true;
            this.column.CEIL = true;
            this.column.AQL = true;
        }else{
            if(this.fields.unit.includes('MBM')){
                this.column.MBM = true;
            }else{
                this.column.MBM = false;
            }
            if(this.fields.unit.includes('CEIL')){
                this.column.CEIL = true;
            }else{
                this.column.CEIL = false;
            }
            if(this.fields.unit.includes('AQL')){
                this.column.AQL = true;
            }else{
                this.column.AQL = false;
            }
        }
        this.summaryProcess()
        this.summaryShipmentProcess()
  	},
  	dateChange(){
  		this.loadProduction()
  	},
  	async loadProduction(){
        this.loader = true;
        this.shipInfo = [];
        await axios.get(this.base_url+'/production/group-status-prod-report', {
            params: {
                date: this.fields.report_date
            }
        })
        .then(response => {
            if(response.data.type === 'success') {
                this.resultData = response.data.value;
                this.shipInfo = this.resultData.shipment;
                this.summaryProcess();
                this.loadShipment();
                setTimeout(() => this.loader = false, 200);
            } else {
              $.notify(response.data.message, response.data.type);
              setTimeout(() => this.loader = false, 500);
            }
        })
        .catch(error => {
            console.log(error)
        })
  	},
    
    async loadShipment(){
        await axios.get(this.base_url+'/production/group-status-shipment-report', {
            params: {
                date: this.fields.report_date
            }
        })
        .then(response => {
            if(response.data.type === 'success') {
                this.shipInfo = response.data.value;
                this.summaryShipmentProcess();
            } else {
              $.notify(response.data.message, response.data.type);
            }
        })
        .catch(error => {
            console.log(error)
        })
    },
    summaryShipmentProcess(){
        // ship
        let data = this.shipInfo;
        this.summary.ship_achieve = parseInt(this.column.MBM?data.MBM.ship_achieve:0) + parseInt(this.column.CEIL?data.CEIL.ship_achieve:0) + parseInt(this.column.AQL?data.AQL.ship_achieve:0);
        this.summary.cumulative_ship_achieve = parseInt(this.column.MBM?data.MBM.cumulative_ship_achieve:0) + parseInt(this.column.CEIL?data.CEIL.cumulative_ship_achieve:0) + parseInt(this.column.AQL?data.AQL.cumulative_ship_achieve:0);
        this.summary.ship_value = parseInt(this.column.MBM?data.MBM.ship_achieve_value:0) + parseInt(this.column.CEIL?data.CEIL.ship_achieve_value:0) + parseInt(this.column.AQL?data.AQL.ship_achieve_value:0);
        this.summary.cumulative_ship_value = parseInt(this.column.MBM?data.MBM.cumulative_ship_achieve_value:0) + parseInt(this.column.CEIL?data.CEIL.cumulative_ship_achieve_value:0) + parseInt(this.column.AQL?data.AQL.cumulative_ship_achieve_value:0);
        this.summary['ship_plan'] = parseInt(this.column.MBM?data.MBM['ship_plan']:0) + parseInt(this.column.CEIL?data.CEIL['ship_plan']:0) + parseInt(this.column.AQL?data.AQL['ship_plan']:0);
        this.summary['cumulative_'+'ship_plan'] = parseInt(this.column.MBM?data.MBM['cumulative_'+'ship_plan']:0) + parseInt(this.column.CEIL?data.CEIL['cumulative_'+'ship_plan']:0) + parseInt(this.column.AQL?data.AQL['cumulative_'+'ship_plan']:0);
    },
    summaryProcess(){
        let mbmcol = this.column.MBM?1:0;
        let ceilcol = this.column.CEIL?1:0;
        let aqlcol = this.column.AQL?1:0;
        let totalcol = parseInt(mbmcol)+parseInt(ceilcol)+parseInt(aqlcol);
        let data = this.resultData;
        this.summary.worker = parseInt(this.column.MBM?data.MBM.worker:0) + parseInt(this.column.CEIL?data.CEIL.worker:0) + parseInt(this.column.AQL?data.AQL.worker:0);
        this.summary.total_emp = parseInt(this.column.MBM?data.MBM.total_emp:0) + parseInt(this.column.CEIL?data.CEIL.total_emp:0) + parseInt(this.column.AQL?data.AQL.total_emp:0);
        this.summary.total_vari = parseInt(this.column.MBM?data.MBM.total_vari:0) + parseInt(this.column.CEIL?data.CEIL.total_vari:0) + parseInt(this.column.AQL?data.AQL.total_vari:0);
        this.summary.more_than_ot = parseInt(this.column.MBM?data.MBM.more_than_ot:0) + parseInt(this.column.CEIL?data.CEIL.more_than_ot:0) + parseInt(this.column.AQL?data.AQL.more_than_ot:0);
        this.summary.staff_mana = parseInt(this.column.MBM?data.MBM.staff_mana:0) + parseInt(this.column.CEIL?data.CEIL.staff_mana:0) + parseInt(this.column.AQL?data.AQL.staff_mana:0);
        this.summary.working_hour = parseInt(this.column.MBM?data.MBM.working_hour:0) + parseInt(this.column.CEIL?data.CEIL.working_hour:0) + parseInt(this.column.AQL?data.AQL.working_hour:0);
        
        let toWorkHour = parseInt(this.column.MBM?data.MBM.avgWorkingHour:0) + parseInt(this.column.CEIL?data.CEIL.avgWorkingHour:0) + parseInt(this.column.AQL?data.AQL.avgWorkingHour:0);
        this.summary.avgWorkingHour = parseInt((toWorkHour === 0?1:toWorkHour)/totalcol);
        this.summary.total = parseInt(this.column.MBM?data.MBM.total:0) + parseInt(this.column.CEIL?data.CEIL.total:0) + parseInt(this.column.AQL?data.AQL.total:0);
        let avgOt = parseFloat(this.column.MBM?data.MBM.avgOtHour:0) + parseFloat(this.column.CEIL?data.CEIL.avgOtHour:0) + parseFloat(this.column.AQL?data.AQL.avgOtHour:0);
        this.summary.avgOtHour = parseFloat(avgOt/totalcol).toFixed(2);
        let mmr = parseFloat(this.column.MBM?data.MBM.mmr:0) + parseFloat(this.column.CEIL?data.CEIL.mmr:0) + parseFloat(this.column.AQL?data.AQL.mmr:0);
        this.summary.mmr = parseFloat(mmr/totalcol).toFixed(2);
        let absent = parseFloat(this.column.MBM?data.MBM.absentPer:0) + parseFloat(this.column.CEIL?data.CEIL.absentPer:0) + parseFloat(this.column.AQL?data.AQL.absentPer:0);
        this.summary.absentPer = parseFloat(absent/totalcol).toFixed(2);

        this.typeWiseSummary('prod', 'positive');
        this.typeWiseSummary('cm', 'positive');
        this.typeWiseSummary('sah', 'positive');
        this.typeWiseSummary('eff', 'positive');
        this.typeWiseSummary('hour', 'negative');

        // recruit
        /*this.summary.requirement = parseInt(this.column.MBM?data.production.MBM.requirement:0) + parseInt(this.column.CEIL?data.production.CEIL.requirement:0) + parseInt(this.column.AQL?data.production.AQL.requirement:0);
        this.summary.cumulative_requirement = parseInt(this.column.MBM?data.production.MBM.cumulative_requirement:0) + parseInt(this.column.CEIL?data.production.CEIL.cumulative_requirement:0) + parseInt(this.column.AQL?data.production.AQL.cumulative_requirement:0);
        // lefty
        this.summary.lefty = parseInt(this.column.MBM?data.production.MBM.lefty:0) + parseInt(this.column.CEIL?data.production.CEIL.lefty:0) + parseInt(this.column.AQL?data.production.AQL.lefty:0);
        this.summary.cumulative_lefty = parseInt(this.column.MBM?data.production.MBM.cumulative_lefty:0) + parseInt(this.column.CEIL?data.production.CEIL.cumulative_lefty:0) + parseInt(this.column.AQL?data.production.AQL.cumulative_lefty:0);*/


        // console.log(this.summary)
    },
    typeWiseSummary(cat, type){
        let data = this.resultData;
        this.summary[cat+'_plan'] = parseFloat(this.column.MBM?data.production.MBM[cat+'_plan']:0) + parseFloat(this.column.CEIL?data.production.CEIL[cat+'_plan']:0) + parseFloat(this.column.AQL?data.production.AQL[cat+'_plan']:0);
        this.summary['cumulative_'+cat+'_plan'] = parseFloat(this.column.MBM?data.production.MBM['cumulative_'+cat+'_plan']:0) + parseFloat(this.column.CEIL?data.production.CEIL['cumulative_'+cat+'_plan']:0) + parseFloat(this.column.AQL?data.production.AQL['cumulative_'+cat+'_plan']:0);
        this.summary[cat+'_achieve'] = parseFloat(this.column.MBM?data.production.MBM[cat+'_achieve']:0) + parseFloat(this.column.CEIL?data.production.CEIL[cat+'_achieve']:0) + parseFloat(this.column.AQL?data.production.AQL[cat+'_achieve']:0);
        this.summary['cumulative_'+cat+'_achieve'] = parseFloat(this.column.MBM?data.production.MBM['cumulative_'+cat+'_achieve']:0) + parseFloat(this.column.CEIL?data.production.CEIL['cumulative_'+cat+'_achieve']:0) + parseFloat(this.column.AQL?data.production.AQL['cumulative_'+cat+'_achieve']:0);
        if(type === 'positive'){
            this.summary[cat+'_divi'] = this.summary[cat+'_achieve'] - this.summary[cat+'_plan'];
            this.summary['cumulative_'+cat+'_divi'] = this.summary['cumulative_'+cat+'_achieve'] - this.summary['cumulative_'+cat+'_plan'];
        }else{
            this.summary[cat+'_divi'] = this.summary[cat+'_plan'] - this.summary[cat+'_achieve'];
            this.summary['cumulative_'+cat+'_divi'] = this.summary['cumulative_'+cat+'_plan'] - this.summary['cumulative_'+cat+'_achieve'];
        }
        // console.log(this.summary)
    },
    differenceValue(val1, val2){
        return parseFloat(val1 - val2);
    },
    
    excelDownload() {
        var url =
            "data:application/vnd.ms-excel," +
            encodeURIComponent($("#result-data").html());
        location.href = url;
        return false;
    },
    printReport(){
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [
                // base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/production.css",
            ],
        });
        print.render(document.getElementById("result-data"));
    },
    loadDetails(){
        this.loaderWait = true;
        // setTimeout(() => this.loaderDetails = true, 3000);
        setTimeout(() => {
            this.loaderWait = false;
            this.loaderDetails = true;
        }, 500);
    },
    excelDownloadModal() {
        var myBlob =  new Blob( [$("#content-result-extra").html()] , {type:'application/vnd.ms-excel'});
        var url = window.URL.createObjectURL(myBlob);
        var a = document.createElement("a");
        document.body.appendChild(a);
        a.href = url;
        a.download = "more-than-ot-hour.xls";
        a.click();
        setTimeout(function() {window.URL.revokeObjectURL(url);},0);
    },
    async getSeeEmployeeList(name, category, category_id, hours, ref_category=null){
        this.ot_emp_data.loader = true;
        this.ot_emp_data.name = name;
        let data = {};
        data.values = JSON.parse(JSON.stringify(this.emp_data.data.values));
        data.category = category;
        data.category_id = category_id;
        data.hours = hours;
        data.ref_category = ref_category;
        
        await axios.post(this.base_url+'/production/filter-ot-data-employee', data)
        .then(response => {
            if(response.data.type === 'success'){
                this.ot_emp_data.values = response.data.values.data;
                this.ot_emp_data.total_emp = response.data.values.total_emp;
                this.ot_emp_data.loader = false;
            }else{
                $.notify(response.data.message, response.data.type)
            }
        })
        .catch(error => {
            console.log(error)
        })
    },
    getSeeAllEmployeeList(){
        let details_data = JSON.parse(JSON.stringify(this.emp_data.data));
        this.ot_emp_data = {
            'loader': false,
            'name':'All',
            'total_emp': details_data.summary.total_emp,
            'values': details_data.values,
        };
    },
    onClickMmrDetails(summary, unitName) {
        this.mmr_info.unit = unitName;
        this.mmr_info.total_opr = summary.total_opr;
        this.mmr_info.values = summary.mmr_details;
        $('#mmr-modal').modal('show');
    }
  },
  mounted(){
    // this.loadAttendanceInfo()
  }
};
</script>

<style scoped>
    html {
      scroll-behavior: smooth;
    }
    .table-bordered thead th, .table-bordered thead td {
        padding: 7px;
    }
    .hidden-act{
        display: none;
    }
    .fixed_making{
        height: calc(100vh - 305px);
        overflow: auto;
    }
    .auto_fixed_ma{
        position: sticky;
        top: 36px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .auto_fixed_sec{
        position: sticky;
        top: 67px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .td-fields-text{
        padding: 3px 4px !important;
    }
    .table-customization{
        color: #fff;
        background: linear-gradient(to right,#089bab 0,#0db5c8 100%);
        padding: 8px;
    }
    .red-bold{
        color: red;
        font-weight: bold;
    }
    table.table-head th {
        top: -1px;
    }
    .table-info b{
        font-weight: 700;
        color: #535353;
    }
    .sticky-head-no-bg {
        position: sticky;
        top: -16px;
        background: black;
        z-index:5;
    }
    .bg-custom{
        background: #d5edf0;
    }
    .dept-title{
        text-align: left;
        font-weight: bold;
    }
    .sec-title{
        font-weight: 600;
        color: #2995e2 !important
    }
</style>