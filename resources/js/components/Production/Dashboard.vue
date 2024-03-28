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
                                    <td rowspan="6"><h4 class="text-center">Attendance</h4></td>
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
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].working_hour }}, (Avg OT - {{ resultData[unit].avgOt }} )</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.working_hour }}</b></td>
                                </tr>
                                
                                <tr>
                                    <td>MMR</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].mmr }}</td>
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
                                        <td class="text-center">{{ numberFormat(resultData.sah['plan'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_sah['plan'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.sah['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_sah['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.sah['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_sah['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.sah['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_sah['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.sah['variation'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.sah['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center" :class="resultData.cumulative_sah['variation'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.cumulative_sah['variation'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center" :class="Object.values(resultData.sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    <td class="text-center" :class="Object.values(resultData.cumulative_sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.sah['variation_per_cent'][unitKey+1], 2, '.', ',') }}%</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_sah['variation_per_cent'][unitKey+1], 2, '.', ',') }}%</td>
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
                                        <td class="text-center">{{ numberFormat(resultData.efficiency['plan'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_efficiency['plan'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.efficiency['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.efficiency['plan']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_efficiency['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_efficiency['plan']).length, 2, '.', ',') }}</b></td>
                                    
                                </tr>
                                <tr>
                                    <td>Actual %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.efficiency['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_efficiency['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.efficiency['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.efficiency['achieve']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_efficiency['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_efficiency['achieve']).length, 2, '.', ',') }}</b></td>
                                    
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.efficiency['variation_per_cent'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.efficiency['variation_per_cent'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center" :class="resultData.cumulative_efficiency['variation_per_cent'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.cumulative_efficiency['variation_per_cent'][unitKey+1], 2, '.', ',') }}</td>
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
                                        <td class="text-center">{{ numberFormat(resultData.production_output['plan'][unitKey+1], 0, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_production_output['plan'][unitKey+1], 0, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.production_output['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.production_output['plan']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_production_output['plan']).length, 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production_output['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_production_output['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.production_output['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.production_output['achieve']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_production_output['achieve']).length, 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.production_output['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.production_output['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center" :class="resultData.cumulative_production_output['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_production_output['variation'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center" :class="Object.values(resultData.production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    <td class="text-center" :class="Object.values(resultData.cumulative_production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.production_output['variation_per_cent'][unitKey+1], 2, '.', ',') }}%</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_production_output['variation_per_cent'][unitKey+1], 2, '.', ',') }}%</td>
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
                                        <td class="text-center">{{ numberFormat(resultData.cm['plan'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_cm['plan'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cm['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cm['plan']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_cm['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_cm['plan']).length, 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.cm['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_cm['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cm['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cm['achieve']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_cm['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_cm['achieve']).length, 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.cm['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cm['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center" :class="resultData.cumulative_cm['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_production_output['variation'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center" :class="Object.values(resultData.cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    <td class="text-center" :class="Object.values(resultData.cumulative_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.cm['variation_per_cent'][unitKey+1], 2, '.', ',') }}%</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_cm['variation_per_cent'][unitKey+1], 2, '.', ',') }}%</td>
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
                                        <td class="text-center">{{ numberFormat(resultData.shipment_planning['plan'][unitKey+1], 0, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_planning['plan'][unitKey+1], 0, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.shipment_planning['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.shipment_planning['plan']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_shipment_planning['plan']).length, 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.shipment_planning['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_planning['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.shipment_planning['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.shipment_planning['achieve']).length, 2, '.', ',') }}</b></td>
                                    <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_shipment_planning['achieve']).length, 2, '.', ',') }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.shipment_planning['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.shipment_planning['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center" :class="resultData.cumulative_shipment_planning['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_shipment_planning['variation'][unitKey+1], 2, '.', ',') }}</td>
                                    </template>
                                    <td class="text-center" :class="Object.values(resultData.shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(Object.values(resultData.shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</td>
                                    <td class="text-center" :class="Object.values(resultData.cumulative_shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(Object.values(resultData.cumulative_shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ numberFormat(resultData.shipment_planning['variation_per_cent'][unitKey+1], 2, '.', ',') }}</td>
                                        <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_planning['variation_per_cent'][unitKey+1], 2, '.', ',') }}</td>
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
                                        <td class="text-center">{{ resultData.prodSta[unit].hour_plan }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_hour_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.hour_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_hour_plan }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].hour_achive }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_hour_achive }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.hour_achive }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_hour_achive }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.prodSta[unit].hour_divi < 0?'bg-danger':'bg-success'">{{ resultData.prodSta[unit].hour_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta[unit].cumulative_hour_divi < 0?'bg-danger':'bg-success'">{{ resultData.prodSta[unit].cumulative_hour_divi }}</td>
                                    </template>
                                    <td class="text-center" :class="summary.hour_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.hour_divi }}</b></td>
                                    <td class="text-center" :class="summary.cumulative_hour_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_hour_divi }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].hour_divi_per }} %</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_hour_divi_per }} %</td>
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
                                            <td class="text-center">{{ numberFormat(resultData.production_output['plan'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_production_output['plan'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.production_output['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.production_output['plan']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_production_output['plan']).length, 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production_output['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_production_output['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.production_output['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.production_output['achieve']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_production_output['achieve']).length, 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" :class="resultData.production_output['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.production_output['variation'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center" :class="resultData.cumulative_production_output['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_production_output['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center" :class="Object.values(resultData.production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                        <td class="text-center" :class="Object.values(resultData.cumulative_production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_production_output['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production_cm['plan'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_production_cm['plan'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.production_cm['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.production_cm['plan']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_cm['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_production_cm['plan']).length, 2, '.', ',') }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.production_cm['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_production_cm['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.production_cm['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.production_cm['achieve']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_cm['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_production_cm['achieve']).length, 2, '.', ',') }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation CM  </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" :class="resultData.production_cm['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.production_cm['variation'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center" :class="resultData.cumulative_production_cm['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_production_cm['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center" :class="Object.values(resultData.production_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.production_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                        <td class="text-center" :class="Object.values(resultData.cumulative_production_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_production_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    
                                </tbody>
                                
                                <tbody v-for="(week, i) in resultData.cumulative_production_output.week">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                <!-- {{unit}} | {{unitKey}} -->
                                                {{ numberFormat(Object.values(resultData.cumulative_production_output.week[i].data)[unitKey].plan, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output.week[i].data).reduce((a, b) => a + b.plan, 0), 0, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(Object.values(resultData.cumulative_production_output.week[i].data)[unitKey].achieve, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output.week[i].data).reduce((a, b) => a + b.achieve, 0), 0, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2" :class="Object.values(resultData.cumulative_production_output.week[i].data)[unitKey].difference < 0 ? 'bg-danger' : 'bg-success'">
                                                {{ numberFormat(Object.values(resultData.cumulative_production_output.week[i].data)[unitKey].difference, 0, '.', ',') }}    
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center" :class="Object.values(resultData.cumulative_production_output.week[i].data).reduce((a, b) => a + b.difference, 0) < 0 ? 'bg-danger' : 'bg-success'"><b>{{ numberFormat(Object.values(resultData.cumulative_production_output.week[i].data).reduce((a, b) => a + b.difference, 0), 0, '.', ',') }}</b></td>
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
                                            <td class="text-center">{{ numberFormat(resultData.sah['plan'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_sah['plan'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.sah['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_sah['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.sah['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_sah['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.sah['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_sah['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" :class="resultData.sah['variation'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.sah['variation'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center" :class="resultData.cumulative_sah['variation'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.cumulative_sah['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center" :class="Object.values(resultData.sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                        <td class="text-center" :class="Object.values(resultData.cumulative_sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_sah['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    
                                </tbody>
                                <tbody v-for="(week, i) in resultData.cumulative_sah.week">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                <!-- {{unit}} | {{unitKey}} -->
                                                {{ numberFormat(Object.values(resultData.cumulative_sah.week[i].data)[unitKey].plan, 2, '.', ',') }}
                                            </td>
                                        </template>
                                        
                                        <td colspan="2" class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_sah.week[i].data).reduce((a, b) => a + b.plan, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(Object.values(resultData.cumulative_sah.week[i].data)[unitKey].achieve, 2, '.', ',') }}
                                            </td>
                                        </template>
                                        
                                        <td colspan="2" class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_sah.week[i].data).reduce((a, b) => a + b.achieve, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2" :class="Object.values(resultData.cumulative_sah.week[i].data)[unitKey].difference < 0 ? 'bg-danger' : 'bg-success'">
                                                {{ numberFormat(Object.values(resultData.cumulative_sah.week[i].data)[unitKey].difference, 2, '.', ',') }}    
                                            </td>
                                        </template>
                                        
                                        <td colspan="2" class="text-center" :class="Object.values(resultData.cumulative_sah.week[i].data).reduce((a, b) => a + b.difference, 0) < 0 ? 'bg-danger' : 'bg-success'"><b>{{ numberFormat(Object.values(resultData.cumulative_sah.week[i].data).reduce((a, b) => a + b.difference, 0), 2, '.', ',') }}</b></td>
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
                                            <td class="text-center">{{ numberFormat(resultData.efficiency['plan'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_efficiency['plan'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.efficiency['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.efficiency['plan']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_efficiency['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_efficiency['plan']).length, 2, '.', ',') }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual %</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.efficiency['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_efficiency['achieve'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.efficiency['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.efficiency['achieve']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_efficiency['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_efficiency['achieve']).length, 2, '.', ',') }}</b></td>
                                    </tr>

                                    <tr>
                                        <td>Variation</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" :class="resultData.efficiency['variation_per_cent'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.efficiency['variation_per_cent'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center" :class="resultData.cumulative_efficiency['variation_per_cent'][unitKey+1] < 0?'bg-danger':'bg-success'">{{ numberFormat(resultData.cumulative_efficiency['variation_per_cent'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                    </tr>
                                </tbody>
                                <tbody v-for="(week, i) in resultData.cumulative_efficiency.week">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(Object.values(resultData.cumulative_efficiency.week[i].data)[unitKey].plan, 2, '.', ',') }}%
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center">{{ numberFormat((Object.values(resultData.cumulative_efficiency.week[i].data).reduce((a, b) => a + b.plan, 0) / Object.values(resultData.cumulative_efficiency.week[i].data).length), 2, '.', ',') }}%</td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(Object.values(resultData.cumulative_efficiency.week[i].data)[unitKey].achieve, 2, '.', ',') }}%
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center">{{ numberFormat((Object.values(resultData.cumulative_efficiency.week[i].data).reduce((a, b) => a + b.achieve, 0) / Object.values(resultData.cumulative_efficiency.week[i].data).length), 2, '.', ',') }}%</td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2" :class="Object.values(resultData.cumulative_efficiency.week[i].data)[unitKey].difference < 0 ? 'bg-danger' : 'bg-success'">
                                                {{ numberFormat(Object.values(resultData.cumulative_efficiency.week[i].data)[unitKey].difference, 2, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center" :class="(Object.values(resultData.cumulative_efficiency.week[i].data).reduce((a, b) => a + b.difference, 0) / Object.values(resultData.cumulative_efficiency.week[i].data).length) < 0 ? 'bg-danger' : 'bg-success'">
                                            {{ numberFormat((Object.values(resultData.cumulative_efficiency.week[i].data).reduce((a, b) => a + b.difference, 0) / Object.values(resultData.cumulative_efficiency.week[i].data).length), 2, '.', ',') }}</td>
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
                                            <td class="text-center">{{ numberFormat(resultData.shipment_planning['plan'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_planning['plan'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.shipment_planning['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.shipment_planning['plan']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_shipment_planning['plan']).length, 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.shipment_planning['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_planning['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.shipment_planning['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.shipment_planning['achieve']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_shipment_planning['achieve']).length, 2, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" :class="resultData.shipment_planning['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.shipment_planning['variation'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center" :class="resultData.cumulative_shipment_planning['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_shipment_planning['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center" :class="Object.values(resultData.shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(Object.values(resultData.shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</td>
                                        <td class="text-center" :class="Object.values(resultData.cumulative_shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(Object.values(resultData.cumulative_shipment_planning['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.shipment_cm['plan'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_cm['plan'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.shipment_cm['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.shipment_cm['plan']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_cm['plan']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_shipment_cm['plan']).length, 2, '.', ',') }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center">{{ numberFormat(resultData.shipment_cm['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                            <td class="text-center">{{ numberFormat(resultData.cumulative_shipment_cm['achieve'][unitKey+1], 0, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.shipment_cm['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.shipment_cm['achieve']).length, 2, '.', ',') }}</b></td>
                                        <td class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_cm['achieve']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) / Object.values(resultData.cumulative_shipment_cm['achieve']).length, 2, '.', ',') }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation CM  </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" :class="resultData.shipment_cm['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.shipment_cm['variation'][unitKey+1], 2, '.', ',') }}</td>
                                            <td class="text-center" :class="resultData.cumulative_shipment_cm['variation'][unitKey+1] < 0 ? 'bg-danger' : 'bg-success'">{{ numberFormat(resultData.cumulative_shipment_cm['variation'][unitKey+1], 2, '.', ',') }}</td>
                                        </template>
                                        <td class="text-center" :class="Object.values(resultData.shipment_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.shipment_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                        <td class="text-center" :class="Object.values(resultData.cumulative_shipment_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0) < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_cm['variation']).reduce((accumulator, currentValue) => accumulator + currentValue, 0), 2, '.', ',') }}</b></td>
                                    </tr>
                                </tbody>
                                <tbody v-for="(week, i) in resultData.cumulative_shipment_planning.week">
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week {{ 1+i }}</h4></td>
                                        <td>Weekly Plan </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                <!-- {{unit}} | {{unitKey}} -->
                                                {{ numberFormat(Object.values(resultData.cumulative_shipment_planning.week[i].data)[unitKey].plan, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning.week[i].data).reduce((a, b) => a + b.plan, 0), 0, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2">
                                                {{ numberFormat(Object.values(resultData.cumulative_shipment_planning.week[i].data)[unitKey].achieve, 0, '.', ',') }}
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning.week[i].data).reduce((a, b) => a + b.achieve, 0), 0, '.', ',') }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <template v-for="(unit, unitKey) in unitColumn">
                                            <td class="text-center" colspan="2" :class="Object.values(resultData.cumulative_shipment_planning.week[i].data)[unitKey].difference < 0 ? 'bg-danger' : 'bg-success'">
                                                {{ numberFormat(Object.values(resultData.cumulative_shipment_planning.week[i].data)[unitKey].difference, 0, '.', ',') }}    
                                            </td>
                                        </template>
                                        <td colspan="2" class="text-center" :class="Object.values(resultData.cumulative_shipment_planning.week[i].data).reduce((a, b) => a + b.difference, 0) < 0 ? 'bg-danger' : 'bg-success'"><b>{{ numberFormat(Object.values(resultData.cumulative_shipment_planning.week[i].data).reduce((a, b) => a + b.difference, 0), 0, '.', ',') }}</b></td>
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
        resultData:[],
        summary:[]
    };
  },
  props: ["attributes"],
  created() {
    this.fields.current_date = this.attributes.current_date;
    this.fields.report_date = this.attributes.report_date;
  },
  computed: {
    unitColumn(){
        return $.map(this.column, function(value, index) { 
            if(value){
                return [index]; 
            }
        });

        // return [{ 
        //     data: this.column.filter(option => {
        //         // console.log(option)
        //         return option;
        //     })
        // }];
    }
  },
  methods: {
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
  	},
  	dateChange(){
  		this.loadProductionInfo()
  	},
  	loadProductionInfo(){
        this.loader = true;
        axios.get(this.base_url+'/production/group-status-report', {
            params: {
                date: this.fields.report_date
            }
        })
        .then(response => {
            if(response.data.type === 'success') {
                this.resultData = response.data.value;
                this.summaryProcess();
                setTimeout(() => this.loader = false, 500);
            } else {
              $.notify(response.data.message, response.data.type);
              setTimeout(() => this.loader = false, 500);
            }
        })
        .catch(error => {
            console.log(error)
        })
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

        // ship
        this.summary.ship_pcs = parseInt(this.column.MBM?data.ship.MBM.daily_pcs:0) + parseInt(this.column.CEIL?data.ship.CEIL.daily_pcs:0) + parseInt(this.column.AQL?data.ship.AQL.daily_pcs:0);
        this.summary.cumulative_ship_pcs = parseInt(this.column.MBM?data.ship.MBM.cumulative_pcs:0) + parseInt(this.column.CEIL?data.ship.CEIL.cumulative_pcs:0) + parseInt(this.column.AQL?data.ship.AQL.cumulative_pcs:0);
        this.summary.ship_value = parseInt(this.column.MBM?data.ship.MBM.daily_value:0) + parseInt(this.column.CEIL?data.ship.CEIL.daily_value:0) + parseInt(this.column.AQL?data.ship.AQL.daily_value:0);
        this.summary.cumulative_ship_value = parseInt(this.column.MBM?data.ship.MBM.cumulative_value:0) + parseInt(this.column.CEIL?data.ship.CEIL.cumulative_value:0) + parseInt(this.column.AQL?data.ship.AQL.cumulative_value:0);
        this.summary['ship_plan'] = parseInt(this.column.MBM?data.prodSta.MBM['ship_plan']:0) + parseInt(this.column.CEIL?data.prodSta.CEIL['ship_plan']:0) + parseInt(this.column.AQL?data.prodSta.AQL['ship_plan']:0);
        this.summary['cumulative_'+'ship_plan'] = parseInt(this.column.MBM?data.prodSta.MBM['cumulative_'+'ship_plan']:0) + parseInt(this.column.CEIL?data.prodSta.CEIL['cumulative_'+'ship_plan']:0) + parseInt(this.column.AQL?data.prodSta.AQL['cumulative_'+'ship_plan']:0);
        // recruit
        this.summary.requirement = parseInt(this.column.MBM?data.prodSta.MBM.requirement:0) + parseInt(this.column.CEIL?data.prodSta.CEIL.requirement:0) + parseInt(this.column.AQL?data.prodSta.AQL.requirement:0);
        this.summary.cumulative_requirement = parseInt(this.column.MBM?data.prodSta.MBM.cumulative_requirement:0) + parseInt(this.column.CEIL?data.prodSta.CEIL.cumulative_requirement:0) + parseInt(this.column.AQL?data.prodSta.AQL.cumulative_requirement:0);
        // lefty
        this.summary.lefty = parseInt(this.column.MBM?data.prodSta.MBM.lefty:0) + parseInt(this.column.CEIL?data.prodSta.CEIL.lefty:0) + parseInt(this.column.AQL?data.prodSta.AQL.lefty:0);
        this.summary.cumulative_lefty = parseInt(this.column.MBM?data.prodSta.MBM.cumulative_lefty:0) + parseInt(this.column.CEIL?data.prodSta.CEIL.cumulative_lefty:0) + parseInt(this.column.AQL?data.prodSta.AQL.cumulative_lefty:0);


        // console.log(this.summary)
    },
    typeWiseSummary(cat, type){
        let data = this.resultData;
        this.summary[cat+'_plan'] = parseInt(this.column.MBM?data.prodSta.MBM[cat+'_plan']:0) + parseInt(this.column.CEIL?data.prodSta.CEIL[cat+'_plan']:0) + parseInt(this.column.AQL?data.prodSta.AQL[cat+'_plan']:0);
        this.summary['cumulative_'+cat+'_plan'] = parseInt(this.column.MBM?data.prodSta.MBM['cumulative_'+cat+'_plan']:0) + parseInt(this.column.CEIL?data.prodSta.CEIL['cumulative_'+cat+'_plan']:0) + parseInt(this.column.AQL?data.prodSta.AQL['cumulative_'+cat+'_plan']:0);
        this.summary[cat+'_achive'] = parseInt(this.column.MBM?data.prodSta.MBM[cat+'_achive']:0) + parseInt(this.column.CEIL?data.prodSta.CEIL[cat+'_achive']:0) + parseInt(this.column.AQL?data.prodSta.AQL[cat+'_achive']:0);
        this.summary['cumulative_'+cat+'_achive'] = parseInt(this.column.MBM?data.prodSta.MBM['cumulative_'+cat+'_achive']:0) + parseInt(this.column.CEIL?data.prodSta.CEIL['cumulative_'+cat+'_achive']:0) + parseInt(this.column.AQL?data.prodSta.AQL['cumulative_'+cat+'_achive']:0);
        if(type === 'positive'){
            this.summary[cat+'_divi'] = this.summary[cat+'_achive'] - this.summary[cat+'_plan'];
            this.summary['cumulative_'+cat+'_divi'] = this.summary['cumulative_'+cat+'_achive'] - this.summary['cumulative_'+cat+'_plan'];
        }else{
            this.summary[cat+'_divi'] = this.summary[cat+'_plan'] - this.summary[cat+'_achive'];
            this.summary['cumulative_'+cat+'_divi'] = this.summary['cumulative_'+cat+'_plan'] - this.summary['cumulative_'+cat+'_achive'];
        }
        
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
    }
  },
  mounted(){
    this.loadProductionInfo()
  }
};
</script>

<style scoped>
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
</style>