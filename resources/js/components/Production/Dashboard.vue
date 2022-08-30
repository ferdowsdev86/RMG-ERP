<template>
	<div class="row">
        <div class="col">
          <form role="form" method="get" id="formReport">
            <div class="iq-card" id="result-section">
              <div class="iq-card-header d-flex mb-0">
                 <div class="iq-header-title w-100">
                    <div class="row">
                      <div style="width: 10%; float: left; margin-left: 5%;">
                        <div id="result-section-btn">
                          <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="margin-top: 3px;"><i class="las la-print"></i> </button>
                          <button type="button" class="btn btn-sm btn-info hidden-print" @click="excelDownload" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Report" style="margin-top: 3px;"><i class="fa fa-file-excel-o"></i> </button>
                        </div>
                      </div>
                      <div class="text-center" style="width: 65%; float: left">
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
                        <!-- <h4 class="text-center"> Group Production Status</h4> -->
                      </div>

                      <div style="width: 15%; float: right; margin-right:5%">
                        <div class="form-group has-float-label has-required ">
                          <input type="date" class="report_date form-control month-report" id="date" v-model="fields.report_date" placeholder=" Month-Year" required="required" :max="fields.current_date" autocomplete="off" @change="dateChange">
                          <label for="date">Report Date</label>
                        </div>
                        
                      </div>
                    </div>
                 </div>
              </div>
              <div class="iq-card-body">
                <div class="pageload" v-if="loader==true">
                    <div class="panel w-100">
                      <div class="panel-body">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                      </div>
                    </div>
                </div>
                <div v-else class="result-data" id="result-data">
                    <h3 class="text-center">Group Production Status</h3>
                    <h5 class="text-center">Report Date: {{ fields.report_date }}</h5>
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
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].working_hour }}</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.working_hour }}</b></td>
                                </tr>
                                
                                <tr>
                                    <td>MMR</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].mmr }}</td>
                                    <td colspan="2" class="text-center"><b>{{ summary.mmr }}</b></td>
                                </tr>
                                <tr>
                                    <td>Absent</td>
                                    <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">{{ resultData[unit].absentPer }}</td>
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
                                        <td class="text-center">{{ resultData.prodSta[unit].sah_plan }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_sah_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.sah_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_sah_plan }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].sah_achive }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_sah_achive }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.sah_achive }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_sah_achive }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.prodSta[unit].sah_divi < 0?'bg-danger':'bg-success'">{{ resultData.prodSta[unit].sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta[unit].cumulative_sah_divi < 0?'bg-danger':'bg-success'">{{ resultData.prodSta[unit].cumulative_sah_divi }}</td>
                                    </template>
                                    <td class="text-center" :class="summary.sah_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.sah_divi }}</b></td>
                                    <td class="text-center" :class="summary.cumulative_sah_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_sah_divi }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].sah_divi_per }} %</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_sah_divi_per }} %</td>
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
                                        <td class="text-center">{{ resultData.prodSta[unit].eff_plan }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_eff_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.eff_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_eff_plan }}</b></td>
                                    
                                </tr>
                                <tr>
                                    <td>Actual %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].eff_achive }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_eff_achive }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.eff_achive }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_eff_achive }}</b></td>
                                    
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.prodSta[unit].eff_divi < 0?'bg-danger':'bg-success'">{{ resultData.prodSta[unit].eff_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta[unit].cumulative_eff_divi < 0?'bg-danger':'bg-success'">{{ resultData.prodSta[unit].cumulative_eff_divi }}</td>
                                    </template>
                                    <td class="text-center" :class="resultData.prodSta.AQL.cumulative_eff_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_eff_divi }}</td>
                                    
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
                                        <td class="text-center">{{ resultData.prodSta[unit].prod_plan }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_prod_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_prod_plan }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].prod_achive }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_prod_achive }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_prod_achive }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.prodSta[unit].prod_divi < 0 ? 'bg-danger' : 'bg-success'">{{ resultData.prodSta[unit].prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta[unit].cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'">{{ resultData.prodSta[unit].cumulative_prod_divi }}</td>
                                    </template>
                                    <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                    <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].prod_divi_per }} %</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_prod_divi_per }} %</td>
                                    </template>
                                </tr>
                            </tbody>
                            <tbody class="cm-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">CM</h4></td>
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
                                        <td class="text-center">{{ resultData.prodSta[unit].cm_plan }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_cm_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.cm_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_cm_plan }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].cm_achive }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_cm_achive }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.cm_achive }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_cm_achive }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" :class="resultData.prodSta[unit].cm_divi < 0 ? 'bg-danger' : 'bg-success'">{{ resultData.prodSta[unit].cm_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta[unit].cumulative_cm_divi < 0 ? 'bg-danger' : 'bg-success'">{{ resultData.prodSta[unit].cumulative_cm_divi }}</td>
                                    </template>
                                    <td class="text-center" :class="summary.cm_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cm_divi }}</b></td>
                                    <td class="text-center" :class="summary.cumulative_cm_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_cm_divi }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.prodSta[unit].cm_divi_per }} %</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_cm_divi_per }} %</td>
                                    </template>
                                </tr>
                            </tbody>
                            
                            <tbody class="ship-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">Shipment</h4></td>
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
                                        <td class="text-center">{{ resultData.prodSta[unit].ship_plan }}</td>
                                        <td class="text-center">{{ resultData.prodSta[unit].cumulative_ship_plan }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.ship_plan }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_ship_plan }}</b></td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.ship[unit].daily_pcs }}</td>
                                        <td class="text-center">{{ resultData.ship[unit].cumulative_pcs }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.ship_pcs }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_ship_pcs }}</b></td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center" v-html="differenceValue(resultData.ship[unit].daily_pcs, resultData.prodSta[unit].ship_plan)"></td>
                                        <td class="text-center" v-html="differenceValue(resultData.ship[unit].cumulative_pcs, resultData.prodSta[unit].cumulative_ship_plan)"></td>
                                    </template>
                                    <td class="text-center" v-html="differenceValue(summary.ship_pcs, summary.ship_plan)"></td>
                                    <td class="text-center" v-html="differenceValue(summary.cumulative_ship_pcs, summary.cumulative_ship_plan)"></td>
                                </tr>
                                <tr>
                                    <td>Values</td>
                                    <template v-for="(unit, unitKey) in unitColumn">
                                        <td class="text-center">{{ resultData.ship[unit].daily_value }}</td>
                                        <td class="text-center">{{ resultData.ship[unit].cumulative_value }}</td>
                                    </template>
                                    <td class="text-center"><b>{{ summary.ship_value }}</b></td>
                                    <td class="text-center"><b>{{ summary.cumulative_ship_value }}</b></td>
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
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-for="(unit, unitKey) in unitColumn">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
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
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation  </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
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
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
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
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">0</td>
                                        <td colspan="2" class="text-center" v-if="column.CEIL">0</td>
                                        <td colspan="2" class="text-center" v-if="column.AQL">0</td>
                                        <td colspan="2" class="text-center"><b>0</b></td>
                                    </tr>
                                    
                                </tbody>
                                <tbody class="production-section">
                                    <tr>
                                        <td rowspan="7"><h4 class="text-center">Production</h4></td>
                                        <td class="auto_fixed_sec text-center table-info">Production Details </td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.MBM"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.MBM"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.CEIL"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.CEIL"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.AQL"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.AQL"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_plan }}</td>
                                        <td class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_prod_plan }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_achive }}</td>
                                        <td class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_prod_achive }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                    
                                </tbody>
                                <!-- <tbody>
                                    <tr>
                                        <td colspan="10" class="table-success auto_fixed_sec">
                                            <h4 class="text-left"> Production - Weekly Breakdown </h4>
                                        </td>
                                    </tr>
                                </tbody> -->
                                <tbody>
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week 1</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week 2</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                </tbody>
                                <tbody class="sah-section">
                                    <tr>
                                        <td rowspan="4"><h4 class="text-center">SAH</h4></td>
                                        <td class="auto_fixed_sec text-center table-info">SAH Details </td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.MBM"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.MBM"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.CEIL"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.CEIL"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.AQL"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.AQL"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.sah_plan }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_sah_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.sah_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_sah_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.sah_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_sah_plan }}</td>
                                        <td class="text-center"><b>{{ summary.sah_plan }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_sah_plan }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.sah_achive }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_sah_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.sah_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_sah_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.sah_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_sah_achive }}</td>
                                        <td class="text-center"><b>{{ summary.sah_achive }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_sah_achive }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_sah_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_sah_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_sah_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_sah_divi }}</td>
                                        <td class="text-center" :class="summary.sah_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.sah_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_sah_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_sah_divi }}</b></td>
                                    </tr>
                                    
                                </tbody>
                                <!-- <tbody>
                                    <tr>
                                        <td colspan="10" class="table-success auto_fixed_sec">
                                            <h4 class="text-left"> SAH - Weekly Breakdown </h4>
                                        </td>
                                    </tr>
                                </tbody> -->
                                <tbody>
                                    <tr>
                                        <td rowspan="3"><h4 class="text-center">Week 1</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td rowspan="3"><h4 class="text-center">Week 2</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                </tbody>
                                <tbody class="eff-section">
                                    <tr>
                                        <td rowspan="4"><h4 class="text-center">Efficiency</h4></td>
                                        <td class="auto_fixed_sec text-center table-info">Efficiency Details </td>
                                        <td class="text-center table-info" v-if="column.MBM"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.MBM"><b>Cumulative</b></td>
                                        <td class="text-center table-info" v-if="column.CEIL"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.CEIL"><b>Cumulative</b></td>
                                        <td class="text-center table-info" v-if="column.AQL"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.AQL"><b>Cumulative</b></td>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.sah_plan }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_sah_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.sah_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_sah_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.sah_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_sah_plan }}</td>
                                        <td class="text-center"><b>{{ summary.sah_plan }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_sah_plan }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.sah_achive }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_sah_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.sah_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_sah_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.sah_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_sah_achive }}</td>
                                        <td class="text-center"><b>{{ summary.sah_achive }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_sah_achive }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_sah_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_sah_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.sah_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_sah_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_sah_divi }}</td>
                                        <td class="text-center" :class="summary.sah_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.sah_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_sah_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_sah_divi }}</b></td>
                                    </tr>
                                </tbody>
                                <!-- <tbody>
                                    <tr>
                                        <td colspan="10" class="table-success auto_fixed_sec">
                                            <h4 class="text-left"> Efficiency - Weekly Breakdown </h4>
                                        </td>
                                    </tr>
                                </tbody> -->
                                <tbody>
                                    <tr>
                                        <td rowspan="3"><h4 class="text-center">Week 1</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td rowspan="3"><h4 class="text-center">Week 2</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                </tbody>
                                <tbody class="ship-section">
                                    <tr>
                                        <td rowspan="7"><h4 class="text-center">Shipment</h4></td>
                                        <td class="auto_fixed_sec text-center table-info">Shipment Details </td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.MBM"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.MBM"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.CEIL"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.CEIL"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.AQL"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info" v-if="column.AQL"><b>Cumulative</b></td>
                                        <td class="auto_fixed_sec text-center table-info"><b>Daily</b></td>
                                        <td class="auto_fixed_sec text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Plan</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_plan }}</td>
                                        <td class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_prod_plan }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Actual</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_achive }}</td>
                                        <td class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_prod_achive }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                    <!-- <tr>
                                        <td>Quantity</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.daily_pcs }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.cumulative_pcs }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.daily_pcs }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.cumulative_pcs }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.daily_pcs }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.cumulative_pcs }}</td>
                                        <td class="text-center"><b>{{ summary.ship_pcs }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_ship_pcs }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>Values</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.daily_value }}</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.cumulative_value }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.daily_value }}</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.cumulative_value }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.daily_value }}</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.cumulative_value }}</td>
                                        <td class="text-center"><b>{{ summary.ship_value }}</b></td>
                                        <td class="text-center"><b>{{ summary.cumulative_ship_value }}</b></td>
                                    </tr> -->
                                    
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week 1</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week 2</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                </tbody>
                                <!-- <tbody>
                                    <tr>
                                        <td colspan="10" class="table-success auto_fixed_sec">
                                            <h4 class="text-left"> Shipment - Weekly Breakdown </h4>
                                        </td>
                                    </tr>
                                </tbody> -->
                                <!-- <tbody>
                                    <tr>
                                        <td rowspan="6"><h4 class="text-center">Week 1</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                       
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp; </td>
                                        <td class="text-center table-info" v-if="column.MBM"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.MBM"><b>Cumulative</b></td>
                                        <td class="text-center table-info" v-if="column.CEIL"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.CEIL"><b>Cumulative</b></td>
                                        <td class="text-center table-info" v-if="column.AQL"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.AQL"><b>Cumulative</b></td>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td rowspan="7"><h4 class="text-center">Week 2</h4></td>
                                        <td>Weekly Plan </td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_plan }}</td>
                                        
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_plan }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Weekly Achieved</td>
                                        <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_achive }}</td>
                                        
                                        <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_achive }}</td>
                                       
                                        <td colspan="2" class="text-center"><b>{{ summary.prod_achive }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Difference </td>
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        
                                        <td colspan="2" class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        
                                    </tr>
                                    <tr>
                                        <td>&nbsp; </td>
                                        <td class="text-center table-info" v-if="column.MBM"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.MBM"><b>Cumulative</b></td>
                                        <td class="text-center table-info" v-if="column.CEIL"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.CEIL"><b>Cumulative</b></td>
                                        <td class="text-center table-info" v-if="column.AQL"><b>Daily</b></td>
                                        <td class="text-center table-info" v-if="column.AQL"><b>Cumulative</b></td>
                                        <td class="text-center table-info"><b>Daily</b></td>
                                        <td class="text-center table-info"><b>Cumulative</b></td>
                                    </tr>
                                    <tr>
                                        <td>Planned CM </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Actual CM  </td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi_per }} %</td>
                                        <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi_per }} %</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Variation</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.MBM.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.CEIL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.prod_divi }}</td>
                                        <td class="text-center" :class="resultData.prodSta.AQL.cumulative_prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative_prod_divi }}</td>
                                        <td class="text-center" :class="summary.prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.prod_divi }}</b></td>
                                        <td class="text-center" :class="summary.cumulative_prod_divi < 0 ? 'bg-danger' : 'bg-success'" ><b>{{ summary.cumulative_prod_divi }}</b></td>
                                    </tr>
                                </tbody> -->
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
  name: "DailyProductionCreate",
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
            if(response.data.type === 'success'){
                this.resultData = response.data.value;
                this.summaryProcess();
                setTimeout(() => this.loader = false, 500);
            }else{
              $.notify(response.data.message, response.data.type);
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
        this.summary.staff_mana = parseInt(this.column.MBM?data.MBM.staff_mana:0) + parseInt(this.column.CEIL?data.CEIL.staff_mana:0) + parseInt(this.column.AQL?data.AQL.staff_mana:0);
        this.summary.working_hour = parseInt(this.column.MBM?data.MBM.working_hour:0) + parseInt(this.column.CEIL?data.CEIL.working_hour:0) + parseInt(this.column.AQL?data.AQL.working_hour:0);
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
        }, 3000);
    }
  },
  mounted(){
    this.loadProductionInfo()
  }
};
</script>

<style scoped>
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