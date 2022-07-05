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
                          <button type="button" class="btn btn-sm btn-primary hidden-print" @click="excelDownload" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Report" style="margin-top: 3px;"><i class="fa fa-file-excel-o"></i> </button>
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
              <div class="iq-card-body no-padding">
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
                    <div class="section-content">
                        <table class="table table-bordered table-hover table-fixed table-head item-table-head" style="border:1;">
                            <thead class="bg-warning-t">
                                <tr>
                                    <th class="center">Category</th>
                                    <th class="center">Report Type</th>
                                    <th colspan="2" class="center" v-if="column.MBM">MBM</th>
                                    <th colspan="2" class="center" v-if="column.CEIL">CEIL</th>
                                    <th colspan="2" class="center" v-if="column.AQL">AQL</th>
                                    <!-- <th colspan="2" class="center">Total</th> -->
                                </tr>
                            </thead>    
                            <tbody class="attendance-section">
                                <tr>
                                    <td rowspan="6"><h4 class="text-center">Attendance</h4></td>
                                    <td>Workers</td>
                                    <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.MBM.worker }}</td>
                                    <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.CEIL.worker }}</td>
                                    <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.AQL.worker }}</td>
                                </tr>
                                <tr>
                                    <td>Staff/Management</td>
                                    <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.MBM.staff_mana }}</td>
                                    <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.CEIL.staff_mana }}</td>
                                    <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.AQL.staff_mana }}</td>
                                </tr>
                                <tr>
                                    <td>Total Employees</td>
                                    <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.MBM.total }}</td>
                                    <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.CEIL.total }}</td>
                                    <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.AQL.total }}</td>
                                </tr>
                                <tr>
                                    <td>OT</td>
                                    <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.MBM.ot }}(w- {{ resultData.MBM.worker }} , Avg- {{ resultData.MBM.avgOt }} )</td>
                                    <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.CEIL.ot }}(w- {{ resultData.CEIL.worker }} , Avg- {{ resultData.CEIL.avgOt }} )</td>
                                    <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.AQL.ot }}(w- {{ resultData.AQL.worker }} , Avg- {{ resultData.AQL.avgOt }} )</td>
                                </tr>
                                <tr>
                                    <td>MMR</td>
                                    <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.MBM.mmr }}</td>
                                    <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.CEIL.mmr }}</td>
                                    <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.AQL.mmr }}</td>
                                </tr>
                                <tr>
                                    <td>Absent</td>
                                    <td colspan="2" class="text-center" v-if="column.MBM">{{ resultData.MBM.absentPer }} %</td>
                                    <td colspan="2" class="text-center" v-if="column.CEIL">{{ resultData.CEIL.absentPer }} %</td>
                                    <td colspan="2" class="text-center" v-if="column.AQL">{{ resultData.AQL.absentPer }} %</td>
                                </tr>
                                
                            </tbody>
                            <tbody class="production-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">Production</h4></td>
                                    <td>&nbsp; </td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.prod_plan }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.prod_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.prod_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.prod_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.prod_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.prod_plan }}</td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.prod_achive }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.prod_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.prod_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.prod_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.prod_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.prod_achive }}</td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.daily.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.prod_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.cumulative.prod_divi < 0 ? 'bg-danger' : 'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.prod_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.daily.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.prod_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.cumulative.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.prod_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.daily.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.prod_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.cumulative.prod_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.prod_divi }}</td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.prod_divi_per }} %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.prod_divi_per }} %</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.prod_divi_per }} %</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.prod_divi_per }} %</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.prod_divi_per }} %</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.prod_divi_per }} %</td>
                                    
                                </tr>
                            </tbody>
                            <tbody class="sah-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">SAH</h4></td>
                                    <td>&nbsp; </td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.sah_plan }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.sah_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.sah_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.sah_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.sah_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.sah_plan }}</td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.sah_achive }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.sah_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.sah_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.sah_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.sah_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.sah_achive }}</td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.daily.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.sah_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.cumulative.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.sah_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.daily.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.sah_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.cumulative.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.sah_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.daily.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.sah_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.cumulative.sah_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.sah_divi }}</td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.sah_divi_per }} %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.sah_divi_per }} %</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.sah_divi_per }} %</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.sah_divi_per }} %</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.sah_divi_per }} %</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.sah_divi_per }} %</td>
                                    
                                </tr>
                            </tbody>
                            <tbody class="eff-section">
                                <tr>
                                    <td rowspan="4"><h4 class="text-center">Efficiency</h4></td>
                                    <td>&nbsp; </td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.eff_plan }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.eff_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.eff_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.eff_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.eff_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.eff_plan }}</td>
                                    
                                </tr>
                                <tr>
                                    <td>Actual %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.eff_achive }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.eff_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.eff_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.eff_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.eff_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.eff_achive }}</td>
                                    
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.daily.eff_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.eff_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.cumulative.eff_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.eff_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.daily.eff_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.eff_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.cumulative.eff_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.eff_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.daily.eff_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.eff_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.cumulative.eff_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.eff_divi }}</td>
                                    
                                </tr>
                            </tbody>
                            <tbody class="ship-section">
                                <tr>
                                    <td rowspan="3"><h4 class="text-center">Shipment</h4></td>
                                    <td>&nbsp; </td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Quantity</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.daily_pcs }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.cumulative_pcs }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.daily_pcs }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.cumulative_pcs }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.daily_pcs }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.cumulative_pcs }}</td>
                                    
                                </tr>
                                <tr>
                                    <td>Values</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.daily_value }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.ship.MBM.cumulative_value }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.daily_value }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.ship.CEIL.cumulative_value }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.daily_value }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.ship.AQL.cumulative_value }}</td>
                                </tr>
                                
                            </tbody>
                            <tbody class="ot-section">
                                <tr>
                                    <td rowspan="5"><h4 class="text-center">OT Hour</h4></td>
                                    <td>&nbsp; </td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Plan</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.hour_plan }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.hour_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.hour_plan }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.hour_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.hour_plan }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.hour_plan }}</td>
                                </tr>
                                <tr>
                                    <td>Actual</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.hour_achive }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.hour_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.hour_achive }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.hour_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.hour_achive }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.hour_achive }}</td>
                                </tr>
                                <tr>
                                    <td>Variation</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.daily.hour_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.hour_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.MBM.cumulative.hour_divi < 0?'bg-danger':'bg-success'" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.hour_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.daily.hour_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.hour_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.CEIL.cumulative.hour_divi < 0?'bg-danger':'bg-success'" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.hour_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.daily.hour_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.hour_divi }}</td>
                                    <td class="text-center" :class="resultData.prodSta.AQL.cumulative.hour_divi < 0?'bg-danger':'bg-success'" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.hour_divi }}</td>
                                </tr>
                                <tr>
                                    <td>Variation %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.hour_divi_per }} %</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.hour_divi_per }} %</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.hour_divi_per }} %</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.hour_divi_per }} %</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.hour_divi_per }} %</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.hour_divi_per }} %</td>
                                    
                                </tr>
                            </tbody>
                            <tbody class="other-section">
                                <tr>
                                    <td rowspan="3"><h4 class="text-center">Employee <br>(Recruit & Lefty)</h4></td>
                                    <td>&nbsp; </td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.MBM"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.CEIL"><b>Cumulative</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Daily</b></td>
                                    <td class="text-center bg-custom" v-if="column.AQL"><b>Cumulative</b></td>
                                </tr>
                                <tr>
                                    <td>Recruitment</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.requirement }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.requirement }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.requirement }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.requirement }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.requirement }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.requirement }}</td>
                                    
                                </tr>
                                <tr>
                                    <td>Lefty</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.daily.lefty }}</td>
                                    <td class="text-center" v-if="column.MBM">{{ resultData.prodSta.MBM.cumulative.lefty }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.daily.lefty }}</td>
                                    <td class="text-center" v-if="column.CEIL">{{ resultData.prodSta.CEIL.cumulative.lefty }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.daily.lefty }}</td>
                                    <td class="text-center" v-if="column.AQL">{{ resultData.prodSta.AQL.cumulative.lefty }}</td>
                                    
                                </tr>
                                
                            </tbody>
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
        resultData:[]
    };
  },
  props: ["attributes"],
  created() {
    this.fields.current_date = this.attributes.current_date;
    this.fields.report_date = this.attributes.report_date;
  },
  computed: {},
  methods: {
  	unitChange(){
        console.log(this.fields.unit)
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
                setTimeout(() => this.loader = false, 500);
            }else{
              $.notify(response.data.message, response.data.type);
            }
        })
        .catch(error => {
            console.log(error)
        })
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
    }
  },
  mounted(){
    this.loadProductionInfo()
  }
};
</script>

<style scoped>

</style>