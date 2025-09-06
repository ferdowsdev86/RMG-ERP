<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                    <div class="panel-heading d-flex justify-content-between">
                        <h6 >Production</h6>
                        <div class="float-right prod-unit">
                            <label v-for="unit of unitPermission.slice(0, 3)" :key="unit.value">
                                <input type="radio" name="unit" v-model="selectedUnit" :value="unit" @change="handleUnitChange">
                                <span class="p-1">{{ unitList[unit-1] }}</span>
                            </label>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="card-header bg-primary py-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Production</strong>
                                            </div>
                                            <div>
                                                <input type="date" v-model="previous_date" class="form-control bg-white" @change.prevent="dailyProductionReport();loadEffData();getfloorEffData();loadHr();loadAbsent();" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-3 table-responsive" >
                                        <table class="table table-sm table-bordered w-100 mb-1">

                                            <tbody>
                                                <tr class="table-success">
                                                    <th colspan="6" class="text-center"><strong>Daily Production</strong></th>
                                                </tr>
                                                <tr class="text-center bg-primary">
                                                    <th>Type</th>
                                                    <th>Cutting</th>
                                                    <th>Sewing</th>
                                                    <th>Wash</th>
                                                    <th>Finishing</th>
                                                    <th>Shipment</th>
                                                </tr>
                                                <template v-if="load_prod.loader">
                                                    <tr>
                                                        <td colspan="6" class="text-center">Loading...</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr class="text-center">
                                                        <th>Plan</th>
                                                        <td>{{load_prod.summary['cutting'].daily_plan_target}}</td>
                                                        <td>{{load_prod.summary['sewing'].daily_plan_target}}</td>
                                                        <td>{{load_prod.summary['wash'].daily_plan_target}}</td>
                                                        <td>{{load_prod.summary['finishing'].daily_plan_target}}</td>
                                                        <td>{{load_prod.summary['shipment'].daily_plan_target}}</td>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Achieve</th>
                                                        <td class="text-primary cursor-pointer" @click="showProductionDetails('cutting')">{{load_prod.summary['cutting'].daily_prod_qty}}</td>
                                                        <td class="text-primary cursor-pointer" @click="showProductionDetails('sewing')">{{load_prod.summary['sewing'].daily_prod_qty}}</td>
                                                        <td>{{load_prod.summary['wash'].daily_prod_qty}}</td>
                                                        <td class="text-primary cursor-pointer" @click="showProductionDetails('finishing')">{{load_prod.summary['finishing'].daily_prod_qty}}</td>
                                                        <td>{{load_prod.summary['shipment'].daily_prod_qty}}</td>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Achieve (%)</th>
                                                        <td>{{calcAchievePercentage(load_prod.summary['cutting'].daily_plan_target,load_prod.summary['cutting'].daily_prod_qty)}}%</td>
                                                        <td>{{calcAchievePercentage(load_prod.summary['sewing'].daily_plan_target,load_prod.summary['sewing'].daily_prod_qty)}}%</td>
                                                        <td>{{calcAchievePercentage(load_prod.summary['wash'].daily_plan_target,load_prod.summary['wash'].daily_prod_qty)}}%</td>
                                                        <td>{{calcAchievePercentage(load_prod.summary['finishing'].daily_plan_target,load_prod.summary['finishing'].daily_prod_qty)}}%</td>
                                                        <td>{{calcAchievePercentage(load_prod.summary['shipment'].daily_plan_target,load_prod.summary['shipment'].daily_prod_qty)}}%</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                        <table class="table table-sm table-bordered w-100 mb-1">

                                            <tbody>
                                                <tr class="table-info">
                                                    <th 
                                                        :colspan="
                                                        floorEffData.day 
                                                            ? (floorEffData.day.data.length + 2) 
                                                            : floorEffData.night 
                                                            ? (floorEffData.night.data.length + 2) 
                                                            : 6
                                                        " 
                                                        class="text-center"
                                                    >
                                                        <strong>Efficiency</strong>
                                                    </th>
                                                </tr>

                                                <template v-if="!floorEffData.day && !floorEffData.night">
                                                    <tr>
                                                        <td :colspan="6" class="text-center">Loading...</td>
                                                    </tr>
                                                </template>

                                                <template v-else>
                                                    <template v-if="floorEffData.day != undefined">
                                                        <tr class="text-center">
                                                            <th :colspan="2 + (floorEffData.day?.data?.length || 0)">DAY SHIFT</th>
                                                        </tr>
                                                        <tr class="text-center bg-primary">
                                                            <th>Type</th>
                                                            <th>Efficiency</th>
                                                            <th v-for="(item,i) in floorEffData.day.data" :key="i">{{ item.hr_floor_name }}</th>
                                                        </tr>
                                                        <tr class="text-center">
                                                            <th>Plan</th>
                                                            <td>{{ floorEffData.day.total_plan_day_eff }}%</td>
                                                            <td v-for="(item,i) in floorEffData.day.data" :key="i">{{  item.plan_eff_day }}%</td>
                                                        </tr>
                                                        <tr class="text-center">
                                                            <th>Achieve</th>
                                                            <td :class="(parseFloat(floorEffData.day.snap_total.line_efficiency) > 0 ? parseFloat(floorEffData.day.snap_total.line_efficiency) : parseFloat(floorEffData.day.total_day_avg_eff)) >= parseFloat(floorEffData.day.total_plan_day_eff) ? 'text-success' : 'text-danger'">{{parseFloat(floorEffData.day.snap_total.line_efficiency) > 0 ? floorEffData.day.snap_total.line_efficiency : floorEffData.day.total_day_avg_eff}}%</td>
                                                            <td v-for="(item,i) in floorEffData.day.data" :key="i">{{  item.eff_day }}%</td>
                                                        </tr>
                                                    </template>
                                                    <template v-if="floorEffData.night">
                                                        <tr class="text-center">
                                                            <th :colspan="2 + (floorEffData.night?.data?.length || 0)">NIGHT SHIFT</th>
                                                        </tr>
                                                        <tr class="text-center bg-primary">
                                                            <th>Type</th>
                                                            <th>Efficiency</th>
                                                            <th v-for="(item,i) in floorEffData.night.data" :key="i">{{ item.hr_floor_name }}</th>
                                                        </tr>
                                                        <tr class="text-center">
                                                            <th>Plan</th>
                                                            <td>{{ floorEffData.night.total_plan_day_eff }}%</td>
                                                            <td v-for="(item,i) in floorEffData.night.data" :key="i">{{  item.plan_eff_day }}%</td>
                                                        </tr>
                                                        <tr class="text-center">
                                                            <th>Achieve</th>
                                                            <td :class="(parseFloat(floorEffData.night.snap_total.line_efficiency) > 0 ? parseFloat(floorEffData.night.snap_total.line_efficiency) : parseFloat(floorEffData.night.total_day_avg_eff)) >= parseFloat(floorEffData.night.total_plan_day_eff) ? 'text-success' : 'text-danger'">{{parseFloat(floorEffData.night.snap_total.line_efficiency) > 0 ? floorEffData.night.snap_total.line_efficiency : floorEffData.night.total_day_avg_eff}}%</td>
                                                            <td v-for="(item,i) in floorEffData.night.data" :key="i">{{  item.eff_day }}%</td>
                                                        </tr>
                                                    </template>
                                                    <!-- <tr class="text-center bg-primary">
                                                        <th>Type</th>
                                                        <th>Efficiency</th>
                                                        <th v-for="(item,i) in floorEffData.data" :key="i">{{ item.hr_floor_name }}</th>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Plan</th>
                                                        <td>{{ floorEffData.total_plan_day_eff }}%</td>
                                                        <td v-for="(item,i) in floorEffData.data" :key="i">{{  item.plan_eff_day }}%</td>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Achieve</th>
                                                        <td :class="(parseFloat(floorEffData.snap_total.line_efficiency) > 0 ? parseFloat(floorEffData.snap_total.line_efficiency) : parseFloat(floorEffData.total_day_avg_eff)) >= parseFloat(floorEffData.total_plan_day_eff) ? 'text-success' : 'text-danger'">{{parseFloat(floorEffData.snap_total.line_efficiency) > 0 ? floorEffData.snap_total.line_efficiency : floorEffData.total_day_avg_eff}}%</td>
                                                        <td v-for="(item,i) in floorEffData.data" :key="i">{{  item.eff_day }}%</td>
                                                    </tr> -->
                                                </template>
                                            </tbody>
                                        </table>
                                        <table class="table table-sm table-bordered w-100 mb-1">

                                            <tbody>
                                                <tr  class="table-warning"> <th colspan="8" class="text-center">HR</th></tr>
                                                <template v-if="load_data.loader">
                                                    <tr> <td colspan="8" class="text-center">Loading...</td></tr>
                                                </template>
                                                <template v-else>
                                                    <tr class="text-center bg-primary">
                                                        <th>Type</th>
                                                        <th>Budget</th>
                                                        <th>Onroll</th>
                                                        <th>Present</th>
                                                        <th>Leave</th>
                                                        <th>Holiday</th>
                                                        <th>Absent</th>
                                                        <th>Absent (%)</th>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Worker</th>
                                                        <td></td>
                                                        <td>{{load_data.summary.worker_onroll }}</td>
                                                        <td>{{load_data.summary.worker_present }}</td>
                                                        <td>{{load_data.summary.worker_leave }}</td>
                                                        <td>{{load_data.summary.worker_holiday }}</td>
                                                        <td>{{load_data.summary.worker_absent }}</td>
                                                        <td>{{ parseFloat(load_data.summary.worker_onroll) > 0 ? (parseFloat(load_data.summary.worker_absent)/parseFloat(load_data.summary.worker_onroll)*100).toFixed(2) : 0 }}%</td>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Staff</th>
                                                        <td></td>
                                                        <td>{{load_data.summary.staff_onroll }}</td>
                                                        <td>{{load_data.summary.staff_present }}</td>
                                                        <td>{{load_data.summary.staff_leave }}</td>
                                                        <td>{{load_data.summary.staff_holiday }}</td>
                                                        <td>{{load_data.summary.staff_absent }}</td>
                                                         <td>{{ parseFloat(load_data.summary.staff_onroll) > 0 ? (parseFloat(load_data.summary.staff_absent)/parseFloat(load_data.summary.staff_onroll)*100).toFixed(2) : 0 }}%</td>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Total</th>
                                                        <td></td>
                                                        <th>{{load_data.summary.total_onroll }}</th>
                                                        <th>{{load_data.summary.total_present }}</th>
                                                        <th>{{load_data.summary.total_leave }}</th>
                                                        <th>{{load_data.summary.total_holiday }}</th>
                                                        <th>{{load_data.summary.total_absent }}</th>
                                                         <th>{{ parseFloat(load_data.summary.total_onroll) > 0 ? (parseFloat(load_data.summary.total_absent)/parseFloat(load_data.summary.total_onroll)*100).toFixed(2) : 0 }}%</th>
                                                    </tr>
                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12" >
                                <div class="card border">
                                    <div class="card-header bg-primary py-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Weekly Shipment Target Vs Achieve</strong>
                                            </div>
                                            <div class="d-flex">
                                                <input type="date" class="bg-white form-control mr-3" v-model="shipmentTargetFromDate"  @change="changeShipmentWeekDate()" />
                                                <input type="date" class="bg-white form-control" v-model="shipmentTargettoDate" @change="changeShipmentWeekDate()" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer py-2">
                                        <div class="d-flex justify-content-end align-items-center">

                                            <button type="button" class="btn btn-md btn-outline-primary month-btn"  @click="shipmentMonitoringReportData()">
                                                <i class="fa fa-truck" aria-hidden="true"></i>
                                                Shipment Monitoring
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body py-0 table-responsive" style="height:341px;">
                                        <table class="table table-sm table-bordered w-100 mb-1">
                                            <thead>
                                                <tr class="text-center bg-primary">
                                                    <th>Buyer</th>
                                                    <th>Target Qty</th>
                                                    <th>Ship Qty</th>
                                                    <th>Balance</th>
                                                    <th>Early Ship Qty</th>
                                                    <th>Late Ship Qty</th>
                                                    <th>Total Ship Qty</th>
                                                    <th>Percentage</th>
                                                </tr>
                                            </thead>
                                            <template v-if="shipmentTargetAcieveWeek.loader">
                                                <tr><td colspan="7" class="text-center">...Loading</td></tr>
                                            </template>
                                            <template v-else>
                                                <tr v-for="(buyer,i) in shipmentTargetAcieveWeek.data.buyers" :key="i" class="text-center">
                                                    <td>{{ buyer.b_name }}</td>
                                                    <td @click="shipmentTargetAcievePoData('week','target',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.target }}</td>
                                                    <td @click="shipmentTargetAcievePoData('week','shipped',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.shipped }}</td>
                                                    <td>{{ buyer.balance }}</td>
                                                    <td @click="shipmentTargetAcievePoData('week','early_shipped',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.early_shipped }}</td>
                                                    <td @click="shipmentTargetAcievePoData('week','late_shipped',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.late_shipped }}</td>
                                                    <td>{{ buyer.total_shipped }}</td>
                                                    <td>{{ buyer.percentage }}%</td>
                                                </tr>
                                                <tr class="text-center">
                                                    <th>Total</th>
                                                    <th @click="shipmentTargetAcievePoData('week','target')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveWeek.data.total_target }}</th>
                                                    <th @click="shipmentTargetAcievePoData('week','shipped')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveWeek.data.total_shipped }}</th>
                                                    <th>{{ shipmentTargetAcieveWeek.data.total_balance }}</th>
                                                    <th @click="shipmentTargetAcievePoData('week','early_shipped')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveWeek.data.total_early_shipped }}</th>
                                                    <th @click="shipmentTargetAcievePoData('week','late_shipped')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveWeek.data.total_late_shipped }}</th>
                                                    <th>{{ shipmentTargetAcieveWeek.data.grand_total_shipped }}</th>
                                                    <th>{{ shipmentTargetAcieveWeek.data.percentage }}%</th>
                                                </tr>
                                            </template>
                                        </table>
                                    </div>
                                </div>

                            </div>

                            <!--End :: Buyer Wise Daily Production -->
                            <!--Start :: Production Month Wise Buyer Production -->
                            <div class="col-md-6 col-sm-12 col-xs-12" >
                                <div class="car border">
                                    <div class="card-header bg-primary py-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Based On Production {{ basedOnProductionMonthData.length > 0 ? '(Target Qty : '+numberFormat(basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.plan_qty||0),0))+')' : '' }}</strong>
                                            </div>
                                            <div>
                                                <input type="month" class="form-control bg-white" v-model="production_month" @change.prevent="getBasedOnProductionMonthData"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer py-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="text-left">
                                                <button type="button" class="btn btn-md btn-outline-primary month-btn" @click.prevent="getProductionReportDetails(1,21, 0)">
                                                    <i class="fa fa-calendar-o" aria-hidden="true"></i>
                                                    This Month
                                                </button>


                                            </div>
                                            <div class="text-right">
                                                <button type="button" class="btn btn-md btn-outline-primary ml-3 month-btn" @click="getProductionMonthWiseWeeklyData(3)">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                    Previous Week
                                                </button>
                                                <button type="button" class="btn btn-md btn-outline-primary ml-3 month-btn" @click="getProductionMonthWiseWeeklyData(1)">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                    This Week
                                                </button>

                                                <button type="button" class="btn btn-md btn-outline-primary ml-3 month-btn"  @click="getProductionMonthWiseWeeklyData(2)">
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                    Next Week
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body px-1 py-0 table-responsive">
                                         <table class="table table-striped table-sm  table-bordered w-100">
                                            <thead>
                                                <tr class="text-center bg-primary">
                                                    <th>SL</th>
                                                    <th>Buyer</th>
                                                    <th>Contract Qty</th>
                                                    <th>FR Plan</th>
                                                    <th>Cutting</th>
                                                    <th>Sewing</th>
                                                    <th>Washing</th>
                                                    <th>Finishing</th>
                                                    <th>Shipment</th>
                                                    <th>Order Pull Qty</th>
                                                    <th>GSL Plan</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <template  v-if="basedOnProductionLoader">
                                                    <tr>
                                                        <td colspan="11" class="text-center">Loading...</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <template v-if="basedOnProductionMonthData.length > 0">
                                                        <tr v-for="(item, index) in basedOnProductionMonthData" :key="index">
                                                            <td data-label="SL" class="text-center">{{ ++index }}</td>
                                                            <td data-label="Buyer" class="nowrap text-center">{{ item.b_name }}</td>
                                                            <td data-label="Contract Qty" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,22, item.b_id)">{{ item.contract_qty }}</td>
                                                            <!-- <td data-label="ERP Plan" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,0, item.b_id)">{{ item.po_qty }}</td> -->
                                                            <td data-label="FR Plan" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,21, item.b_id)">{{ item.plan_qty }}</td>

                                                            <td data-label="Cutting" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,1, item.b_id)">{{ item.cutting }}</td>
                                                            <td data-label="Sewing" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,2, item.b_id)">{{ item.sewing }}</td>
                                                            <td data-label="Washing" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,9, item.b_id)">{{ item.washing }}</td>
                                                            <td data-label="Finishing" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,3, item.b_id)">{{ item.finishing }}</td>
                                                            <td data-label="Shipment" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,5, item.b_id)">{{ item.shipment }}</td>
                                                            <td data-label="Order Pull Qty" class="text-center cursor-pointer" @click.prevent="getProductionReportDetails(1,20, item.b_id)">{{ item.order_pull_qty }}</td>
                                                            <td data-label="FR Plan" class="text-center cursor-pointer">{{ item.gsl_plan }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" class="font-weight-bold">Total</td>
                                                            <td data-label="Contract Qty" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,22, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.contract_qty||0),0) }}</td>
                                                            <!-- <td data-label="ERP Plan" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,0, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.po_qty||0),0) }}</td> -->
                                                            <td data-label="FR Plan" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,21, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.plan_qty||0),0) }}</td>

                                                            <td data-label="Cutting" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,1, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.cutting||0),0) }}</td>
                                                            <td data-label="Sewing" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,2, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.sewing||0),0) }}</td>
                                                            <td data-label="Washing" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,9, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.washing||0),0) }}</td>
                                                            <td data-label="Finishing" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,3, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.finishing||0),0) }}</td>
                                                            <td data-label="Shipment" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,5, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.shipment||0),0) }}</td>
                                                            <td data-label="Order Pull Qty" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(1,20, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.order_pull_qty||0),0) }}</td>
                                                            <td data-label="FR Plan" class="text-center font-weight-bold" >{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.gsl_plan||0),0) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="4" class="font-weight-bold">Total Previous</td>

                                                            <td data-label="Cutting" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(3,1, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.other_month_cutting||0),0) }}</td>
                                                            <td data-label="Sewing" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(3,2, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.other_month_sewing||0),0) }}</td>
                                                            <td data-label="Washing" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(3,9, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.other_month_washing||0),0) }}</td>
                                                            <td data-label="Finishing" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(3,3, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.other_month_finishing||0),0) }}</td>
                                                            <td data-label="Shipment" class="text-center cursor-pointer font-weight-bold" @click.prevent="getProductionReportDetails(3,5, 0)">{{ basedOnProductionMonthData.reduce((total,b) => parseInt(total)+parseInt(b.other_month_shipment||0),0) }}</td>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="11"></td></tr>
                                                    </template>

                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                            <!--End :: Production Month Wise Buyer Production -->

                            <div class="col-md-6 col-sm-12 col-xs-12" >
                                <div class="card border">
                                    <div class="card-header bg-primary py-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Monthly Shipment Target Vs Achieve</strong>
                                            </div>
                                            <div>
                                                <input type="month" class="bg-white form-control" v-model="shipmentMonth" @change.prevent="shipmentTargetAcieveData('month')" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body table-responsive" style="min-height:190px;">
                                        <table class="table table-sm table-bordered w-100 mb-1">
                                            <thead>
                                                <tr class="text-center bg-primary">
                                                    <th>Buyer</th>
                                                    <th>Target Qty</th>
                                                    <th>Ship Qty</th>
                                                     <th>Balance</th>
                                                    <th>Early Ship Qty</th>
                                                    <th>Late Ship Qty</th>
                                                    <th>Total Ship Qty</th>
                                                    <th>Percentage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="shipmentTargetAcieveMonth.loader">
                                                    <tr><td colspan="7" class="text-center">...Loading</td></tr>
                                                </template>
                                                <template v-else>
                                                    <tr v-for="(buyer,i) in shipmentTargetAcieveMonth.data.buyers" :key="i" class="text-center">
                                                        <td>{{ buyer.b_name }}</td>
                                                        <td @click="shipmentTargetAcievePoData('month','target',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.target }}</td>
                                                        <td @click="shipmentTargetAcievePoData('month','shipped',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.shipped }}</td>
                                                        <td>{{ buyer.balance }}</td>
                                                        <td @click="shipmentTargetAcievePoData('month','early_shipped',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.early_shipped }}</td>
                                                        <td @click="shipmentTargetAcievePoData('month','late_shipped',buyer.b_id)" class="text-primary cursor-pointer">{{ buyer.late_shipped }}</td>
                                                        
                                                        <td>{{ buyer.total_shipped }}</td>
                                                        <td>{{ buyer.percentage }}%</td>
                                                    </tr>
                                                    <tr class="text-center">
                                                        <th>Total</th>
                                                        <th @click="shipmentTargetAcievePoData('month','target')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveMonth.data.total_target }}</th>
                                                        <th @click="shipmentTargetAcievePoData('month','shipped')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveMonth.data.total_shipped }}</th>
                                                        <th>{{ shipmentTargetAcieveMonth.data.total_balance }}</th>
                                                        <th @click="shipmentTargetAcievePoData('month','early_shipped')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveMonth.data.total_early_shipped }}</th>
                                                        <th @click="shipmentTargetAcievePoData('month','late_shipped')" class="text-primary cursor-pointer">{{ shipmentTargetAcieveMonth.data.total_late_shipped }}</th>
                                                        
                                                        <th>{{ shipmentTargetAcieveMonth.data.grand_total_shipped }}</th>
                                                        <th>{{ shipmentTargetAcieveMonth.data.percentage }}%</th>
                                                    </tr>
                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>

                            <!--Start :: Shipment Date Wise Buyer Production -->
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="card border">
                                    <div class="card-header bg-primary py-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Efficiency</strong>
                                            </div>
                                            <div>
                                                <input type="date" class="form-control bg-white" v-model="previous_date"  @change.prevent="dailyProductionReport();loadEffData();" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-3">

                                        <div class="row">

                                            <div class="col-md-6">
                                                <table class="table table-sm table-bordered w-100 mb-1">
                                                    <thead>
                                                        <tr class="text-center  bg-primary">
                                                            <th></th>
                                                            <th>ManPower</th>
                                                            <th>Avg W. H</th>
                                                            <th>Plan</th>
                                                            <th>Achieve</th>
                                                            <th>Man Hours</th>
                                                            <th>Achieve SAH</th>
                                                            <th>
                                                                <a data-toggle="tooltip" data-placement="top" title="Plan Efficiency (%)" data-original-title="Plan Efficiency (%)">Plan Eff.(%)</a>
                                                            </th>
                                                            <th>
                                                                <a data-toggle="tooltip" data-placement="top" title="Achieve Efficiency (%)" data-original-title="Achieve Efficiency (%)">Ach. Eff.(%)</a>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template  v-if="load_prod.loader || eff_data.loader">
                                                            <tr>
                                                                <td colspan="9" class="text-center">Loading...</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td class="text-center"><b>Day</b></td>
                                                                <td class="text-center">{{ eff_data.summary.daily_number_worker }}</td>
                                                                <td class="text-center">{{ eff_data.summary.daily_avg_w_h }}</td>
                                                                <td class="text-center">{{ eff_data.summary.daily_plan_target }}</td>
                                                                <td class="text-center">{{ eff_data.summary.daily_prod_qty }}</td>
                                                                <td class="text-center">{{ eff_data.summary.daily_man_hrs }}</td>
                                                                <td class="text-center">{{ parseFloat(eff_data.summary.daily_actual_sah).toFixed(2) }}</td>
                                                                <td class="text-center">{{ parseFloat(eff_data.summary.daily_plan_eff).toFixed(2) }}%</td>
                                                                <td class="text-center">{{ parseFloat(eff_data.summary.daily_actual_eff).toFixed(2) }}%</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center"><b>MTD</b></td>
                                                                <td class="text-center">{{ eff_data.summary.mtd_number_worker }}</td>
                                                                <td class="text-center">{{ eff_data.summary.mtd_avg_w_h }}</td>
                                                                <td class="text-center">{{ load_prod.summary.sewing.mtd_plan_target }}</td>
                                                                <td class="text-center">{{ load_prod.summary.sewing.mtd_prod_qty }}</td>
                                                                <td class="text-center">{{ eff_data.summary.mtd_man_hrs }}</td>
                                                                <td class="text-center">{{ parseFloat(eff_data.summary.mtd_actual_sah).toFixed(2) }}</td>
                                                                <td class="text-center">{{ parseFloat(eff_data.summary.mtd_plan_eff).toFixed(2) }}%</td>
                                                                <td class="text-center">{{ parseFloat(eff_data.summary.mtd_actual_eff).toFixed(2) }}%</td>
                                                            </tr>
                                                        </template>

                                                    </tbody>
                                                </table>
                                                 <div class="panel-body border w-50" v-if="!eff_data.loader" style="    display: flex;flex-direction: column;justify-content: center;">
                                                    <template v-if="eff_data.summary.lock_status == 0">
                                                        <h4 class="text-red" style="margin:12px;">Efficiency Not Approved </h4>
                                                    </template>
                                                    <div v-else class="top-row">
                                                        <div class="percentage">{{parseFloat(eff_data.summary.daily_actual_eff).toFixed(2)}}%</div>
                                                        <div class="mini-chart">
                                                        <svg width="100%" height="100%" viewBox="0 0 200 40" preserveAspectRatio="none">
                                                            <path d="M0,20
                                                                    L60,18
                                                                    L100,26
                                                                    L140,18
                                                                    L200,20
                                                                    L200,40
                                                                    L0,40
                                                                    Z"
                                                                fill="#003366" :stroke="dayEffVarianceCheck(eff_data.summary) < 0 ? '#25c16f' : '#ff0000'" stroke-width="2"/>
                                                        </svg>
                                                        </div>
                                                    </div>

                                                    <div class="target-row">
                                                        <div class="target-label">Target: <span>{{parseFloat(eff_data.summary.daily_plan_eff).toFixed(2)}}%</span></div>
                                                        <div class="change-box" :style="{background: dayEffVarianceCheck(eff_data.summary) < 0 ? '#25c16f' : '#ff0000'}">
                                                        <i v-if="dayEffVarianceCheck(eff_data.summary) < 0">⬆</i><i v-else>⬇</i> {{Math.abs(dayEffVarianceCheck(eff_data.summary)).toFixed(2)}}%
                                                        </div>
                                                    </div>
                                                    </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="panel-body border">
                                                    <div ref="EfficiencyLineChart" style="width: 100%; height: 214px;"></div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--End :: Shipment Date Wise Buyer Production -->

                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col pl-2 pr-1">
                                        <!-- <div class="panel bg-success-subtle mb-0"><div class="panel-heading text-primary"><h4 class="text-white text-center">Human Resource </h4></div></div> -->
                                        <div class="panel mb-1 mt-2">
                                            <div class="panel-heading nav-year-heading flex items-baseline gap-x-5 bg-primary text-center">
                                                <div class="bg-stroke block h-px flex-1"></div>
                                                <h4 class="font-bold text-balance text-2xl text-white text-uppercase fwb">Human Resource</h4>
                                                <div class="bg-stroke block h-px flex-1"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3 p-2">
                                        <div class="panel mb-0">
                                            <!-- <div class="panel-heading"><h4 class="">Human Resource </h4></div> -->
                                            <div class="panel-body table-responsive p-0">
                                                <div class="position-relative">
                                                    <table class="table table-sm table-bordered w-100 mb-1">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th class="text-center text-white"></th>
                                                                <th class="text-center text-white">Total</th>
                                                                <th nowrap class="text-center text-white">Worker</th>
                                                                <th nowrap class="text-center text-white">Staff</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center table-active">Budget</td>
                                                                <td class="text-center"></td>
                                                                <td class="text-center"></td>
                                                                <td class="text-center"></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center table-active">OnRoll</td>
                                                                <td class="text-center">{{ load_data.summary.total_onroll }}</td>
                                                                <td class="text-center">{{ load_data.summary.worker_onroll }}</td>
                                                                <td class="text-center">{{ load_data.summary.staff_onroll }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td nowrap class="text-center table-active">Present</td>
                                                                <td class="text-center">{{ load_data.summary.total_present }}</td>
                                                                <td class="text-center">{{ load_data.summary.worker_present }}</td>
                                                                <td class="text-center">{{ load_data.summary.staff_present }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td nowrap class="text-center table-active">Absent</td>
                                                                <td class="text-center">{{ load_data.summary.total_absent }}</td>
                                                                <td class="text-center">{{ load_data.summary.worker_absent }}</td>
                                                                <td class="text-center">{{ load_data.summary.staff_absent }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td nowrap class="text-center table-active">Leave</td>
                                                                <td class="text-center">{{ load_data.summary.total_leave }}</td>
                                                                <td class="text-center">{{ load_data.summary.worker_leave }}</td>
                                                                <td class="text-center">{{ load_data.summary.staff_leave }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td nowrap class="text-center table-active">Holiday</td>
                                                                <td class="text-center">{{ load_data.summary.total_holiday }}</td>
                                                                <td class="text-center">{{ load_data.summary.worker_holiday }}</td>
                                                                <td class="text-center">{{ load_data.summary.staff_holiday }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-sm table-bordered w-100 mb-1">
                                                        <tr>
                                                            <td>
                                                                <a @click="hrReportModal=true" class="btn btn-sm btn-primary">Details Report</a>
                                                            </td>
                                                            <td colspan="2" class="text-center">
                                                                <h4 class="text-success">MMR - {{ load_data.summary.mmr }}</h4>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table class="table table-sm table-bordered w-100 mb-1">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th class="text-center text-white">OverTime</th>
                                                                <th class="text-center text-white">Plan</th>
                                                                <th nowrap class="text-center text-white">Actual</th>
                                                                <th nowrap class="text-center text-white">OT Diff.</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center table-active">Day</td>
                                                                <td class="text-center">{{ parseFloat(load_data.summary.day_avg_ot_plan).toFixed(2) }}</td>
                                                                <td class="text-center">
                                                                    <a class="text-primary" @click="otHourDetails('day')">{{ parseFloat(load_data.summary.day_avg_ot_achive).toFixed(2) }}</a>
                                                                </td>
                                                                <td class="text-center">
                                                                    <b :class="getShortfallClass(parseInt(load_data.summary.day_avg_ot_achive)-parseInt(load_data.summary.day_avg_ot_plan))">
                                                                        {{ parseFloat(Math.abs(load_data.summary.day_avg_ot_plan - load_data.summary.day_avg_ot_achive)).toFixed(2) }}
                                                                        <!-- {{ parseFloat(load_data.summary.day_var_ot_hour).toFixed(2) }} -->

                                                                    </b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center table-active">MTD</td>
                                                                <td class="text-center">{{ parseFloat(load_data.summary.mtd_avg_ot_plan).toFixed(2) }}</td>
                                                                <td class="text-center">
                                                                    <a class="text-primary" @click="otHourDetails('month')">{{ parseFloat(load_data.summary.mtd_avg_ot_achive).toFixed(2) }}</a>
                                                                </td>
                                                                <td class="text-center">
                                                                    <b :class="getShortfallClass(parseInt(load_data.summary.mtd_avg_ot_achive)-parseInt(load_data.summary.mtd_avg_ot_plan))">
                                                                        {{ parseFloat(Math.abs(load_data.summary.mtd_avg_ot_plan - load_data.summary.mtd_avg_ot_achive)).toFixed(2) }}
                                                                        <!-- {{ parseFloat(load_data.summary.mtd_var_ot_hour).toFixed(2) }} -->
                                                                    </b>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div v-if="load_data.loader" class="overlay"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-7 position-relative p-2">
                                        <div class="row">
                                            <div class="col-sm-7 p-1">
                                                <div class="panel mb-0">
                                                    <div class="panel-body p-0">
                                                        <div v-if="load_data.date_wise_ot !== null" ref="otLineChart" style="width: 100%; height: 330px;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-5 p-1">
                                                <div class="panel mb-0">
                                                    <div class="panel-body p-0">
                                                        <div v-if="load_data.date_wise_ot !== null" ref="otSectionLineChart" style="width: 100%; height: 330px;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="load_data.loader" class="overlay"></div>
                                    </div>
                                    <div class="col-sm-2 p-2">
                                        <div class="panel mb-0">
                                            <!-- <div class="panel-heading"><h4 class="">Day Wise Absent </h4></div> -->
                                            <div class="panel-body position-relative p-0">
                                                <div style="width: 100%; height: 330px; overflow: auto;">
                                                    <table class="table table-sm table-bordered w-100 mb-1">
                                                        <thead class="table-dark">
                                                            <tr class="sticky-head-dark">
                                                                <th class="text-center text-white">Date</th>
                                                                <th class="text-center text-white">Absent</th>
                                                                <th nowrap class="text-center text-white">Absent(%)</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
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
                                            <div v-if="load_absent_data.loader" class="overlay"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- daily -->
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col pl-2 pr-1">
                                        <div class="panel mb-1 mt-2">
                                            <div class="panel-heading nav-year-heading items-baseline gap-x-5 bg-primary text-center">
                                                <!-- <div class="bg-stroke block h-px flex-1"></div>
                                                <h4 class="font-bold text-balance text-2xl text-white text-uppercase fwb">Hourly Production</h4>
                                                <div class="bg-stroke block h-px flex-1">
                                                    
                                                </div> -->
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h4 class="font-bold text-balance text-2xl text-white text-uppercase fwb">Hourly Production</h4>
                                                    </div>
                                                    <div style="width: 170px; color: black;">
                                                        <div class="form-group form-group-select-option has-float-label select-search-group mb-0">
                                                            <v-select
                                                                v-model="shift"
                                                                label="value"
                                                                :reduce="shift => shift.key"
                                                                :filterable="false"
                                                                :options="shifts"
                                                                id="mobile_shift"
                                                                placeholder="Type to search shift..."
                                                                @input="loadSewingHourlyProdData();"
                                                            ></v-select>
                                                            <label for="mobile_shift">Shift</label>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <input type="date" class="form-control bg-white" v-model="hourly_date" @change.prevent="loadSewingHourlyProdData();" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <!--  sewing data -->
                                    <div class="col-sm-12 sewing_section panel pt-0 mb-0">
                                        <div class="panel-heading p-1" style="border: 1px solid #0aa4b5;">
                                            <strong>Sewing Hourly Production</strong>
                                            
                                        </div>
                                        <div class="panel-body p-0">
                                            <div class="table-responsive" style="min-height:190px;">
                                                <table class="table table-sm table-bordered w-100 mb-1">
                                                    <thead class="prod-head">
                                                        <tr class="hader-row">
                                                            <th>Line<br>No</th>
                                                            <th>Style</th>
                                                            <th>Daily<br>Target</th>
                                                            <th>Working<br>Hour</th>
                                                            <th>Avg Target<br>Per Hour</th>
                                                            <th>Required<br>Target</th>
                                                            <template v-if="!sewing_data.loading" v-for="head in sewing_data.hour_head">
                                                                <th>
                                                                    {{ headName(head.label) }}
                                                                </th>
                                                            </template>
                                                            <th>Total<br>Prod</th>
                                                            <th>Lags Behind<br>The Target</th>
                                                            <th>Short<br>Dev.%</th>
                                                            <th>Balance<br>Prod</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="prod-head">
                                                        <template v-if="sewing_data.loading">
                                                            <td class="text-center" colspan="10">Loading ...</td>
                                                        </template>
                                                        <template v-else>
                                                            <template v-for="(floorData) in sortedSewingFloors">
                                                                <tr v-for="(lData, lKey) in floorData.fData">
                                                                    <td>{{ sewing_data.lines[lData.line_id] }}</td>
                                                                    <td>{{ lData.style_number }}</td>
                                                                    <td>{{ lData.target_quantity }}</td>
                                                                    <td>{{ lData.production_hours }}</td>
                                                                    <td>{{ lData.average_target }}</td>
                                                                    <td>{{ lData.current_target > 0?lData.current_target:0 }}</td>
                                                                    <template v-for="head in sewing_data.hour_head">
                                                                        <td :class="[
                                                                              head.label === 'Break' ? 'bg-indigo-border' : '',
                                                                              lData._hours?.[head.label]?.class || ''
                                                                            ]">
                                                                            {{ lData._hours?.[head.label]?.value || '' }}
                                                                        </td>
                                                                    </template>
                                                                    <td>{{ lData.total_production }}</td>
                                                                    <td>
                                                                        {{ lData.lags_target < 0?0:lData.lags_target }}
                                                                    </td>
                                                                    <td>
                                                                        <b :class="lData.lags_target > 0?'text-red':''">{{ lData.short_dev }}%</b>
                                                                    </td>
                                                                    <td>{{ lData.target_quantity - lData.total_production }}</td>
                                                                </tr>
                                                                <tr class="table-active">
                                                                    <td colspan="2"><b>{{ sewing_data?.floors?.[floorData.fKey] || '' }}</b></td>
                                                                    <td><b>{{ sewing_data.summary.target_qty[floorData.fKey] }}</b></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <template v-for="head in sewing_data.hour_head">
                                                                        <td :class="[
                                                                              head.label === 'Break' ? 'bg-indigo-border' : ''
                                                                            ]">
                                                                            <b>{{ sewing_data.summary.hours[floorData.fKey][head.label] }}</b>
                                                                        </td>
                                                                    </template>
                                                                    <td><b>{{ sewing_data.summary.total_production[floorData.fKey] }}</b></td>
                                                                    <td><b>
                                                                        {{ sewing_data.summary.lags_target[floorData.fKey] }}</b>
                                                                    </td>
                                                                    <td>
                                                                        <b :class="sewing_data.summary.lags_target[floorData.fKey] > 0?'text-red':''">{{ sewing_data.summary.short_dev[floorData.fKey] }}%</b>
                                                                    </td>
                                                                    <td><b>{{ sewing_data.summary.target_qty[floorData.fKey] - sewing_data.summary.total_production[floorData.fKey] }}</b></td>
                                                                </tr>
                                                            </template>
                                                            <tr class="bg-dark text-white">
                                                                <td colspan="2"><b>All Floors</b></td>
                                                                <td><b>{{ sewing_data.summary.total_target_qty }}</b></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <template v-for="head in sewing_data.hour_head">
                                                                    <!-- <td :class="[
                                                                              head.label === 'Break' ? 'bg-indigo-border' : ''
                                                                            ]">
                                                                        <b>{{ sewing_data.summary.total_hours[head.label] }}</b>
                                                                    </td> -->
                                                                    <td>
                                                                        <b>{{ sewing_data.summary.total_hours[head.label] }}</b>
                                                                    </td>
                                                                </template>
                                                                <td><b>{{ sewing_data.summary.total_total_production }}</b></td>
                                                                <td>
                                                                    -
                                                                    <!-- {{ sewing_data.summary.total_target_qty - sewing_data.summary.total_total_production }} -->
                                                                </td>
                                                                <td></td>
                                                                <td><b>{{ sewing_data.summary.total_target_qty - sewing_data.summary.total_total_production }}</b></td>
                                                            </tr>  
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  finishing data -->
                                    <div class="col-sm-12 sewing_section panel pt-0 mb-0">
                                        <div class="panel-heading p-1" style="border: 1px solid #0aa4b5;"><strong>Finishing Hourly Production</strong></div>
                                        <div class="panel-body p-0">
                                            <div class="table-responsive" style="min-height:190px;">
                                                <table class="table table-sm table-bordered w-100 mb-1">
                                                    <thead class="prod-head">
                                                        <tr class="hader-row">
                                                            <th>Line<br>No</th>
                                                            <th>Style</th>
                                                            <th>Daily<br>Target</th>
                                                            <th>Working<br>Hour</th>
                                                            <th>Avg Target<br>Per Hour</th>
                                                            <th>Required<br>Target</th>
                                                            <template v-if="!finishing_data.loading" v-for="head in finishing_data.hour_head">
                                                                <th>
                                                                    {{ headName(head.label) }}
                                                                </th>
                                                            </template>
                                                            <th>Total<br>Prod</th>
                                                            <th>Lags Behind<br>The Target</th>
                                                            <th>Short<br>Dev.%</th>
                                                            <th>Balance<br>Prod</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="prod-head">
                                                        <template v-if="finishing_data.loading">
                                                            <td class="text-center" colspan="10">Loading ...</td>
                                                        </template>
                                                        <template v-else>
                                                            <template v-for="(fData, fKey) in finishing_data.data">
                                                                <tr v-for="(lData, lKey) in fData">
                                                                    <td>{{ finishing_data.lines[lData.line_id] }}</td>
                                                                    <td>{{ lData.style_number }}</td>
                                                                    <td>{{ lData.target_quantity }}</td>
                                                                    <td>{{ lData.production_hours }}</td>
                                                                    <td>{{ lData.average_target }}</td>
                                                                    <td>{{ lData.current_target > 0?lData.current_target:0 }}</td>
                                                                    <template v-for="head in finishing_data.hour_head">
                                                                        <td :class="[
                                                                              head.label === 'Break' ? 'bg-indigo-border' : '',
                                                                              lData._hours?.[head.label]?.class || ''
                                                                            ]">
                                                                            {{ lData._hours?.[head.label]?.value || '' }}
                                                                        </td>
                                                                    </template>
                                                                    <td>{{ lData.total_production }}</td>
                                                                    <td>
                                                                        {{ lData.lags_target }}
                                                                    </td>
                                                                    <td>
                                                                        <b :class="lData.lags_target > 0?'text-red':''">{{ lData.short_dev }}%</b>
                                                                    </td>
                                                                    <td>{{ lData.target_quantity - lData.total_production }}</td>
                                                                </tr>
                                                                <tr class="table-active">
                                                                    <td colspan="2"><b>{{ finishing_data?.floors?.[fKey] || '' }}</b></td>
                                                                    <td><b>{{ finishing_data.summary.target_qty[fKey] }}</b></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <template v-for="head in finishing_data.hour_head">
                                                                        <td :class="[
                                                                              head.label === 'Break' ? 'bg-indigo-border' : ''
                                                                            ]">
                                                                            <b>{{ finishing_data.summary.hours[fKey][head.label] }}</b>
                                                                        </td>
                                                                    </template>
                                                                    <td><b>{{ finishing_data.summary.total_production[fKey] }}</b></td>
                                                                    <td><b>{{ finishing_data.summary.lags_target[fKey] }}</b></td>
                                                                    <td>
                                                                        <b :class="finishing_data.summary.lags_target[fKey] > 0?'text-red':''">{{ finishing_data.summary.short_dev[fKey] }}%</b>
                                                                    </td>
                                                                    <td><b>{{ finishing_data.summary.target_qty[fKey] - finishing_data.summary.total_production[fKey] }}</b></td>
                                                                </tr>
                                                            </template>
                                                            <tr class="bg-dark text-white">
                                                                <td colspan="2"><b>All Floors</b></td>
                                                                <td><b>{{ finishing_data.summary.total_target_qty }}</b></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <template v-for="head in finishing_data.hour_head">
                                                                    <td>
                                                                        <b>{{ finishing_data.summary.total_hours[head.label] }}</b>
                                                                    </td>
                                                                </template>
                                                                <td><b>{{ finishing_data.summary.total_total_production }}</b></td>
                                                                <td>
                                                                    -
                                                                    <!-- {{ finishing_data.summary.total_target_qty - finishing_data.summary.total_total_production }} -->
                                                                </td>
                                                                <td></td>
                                                                <td><b>{{ finishing_data.summary.total_target_qty - finishing_data.summary.total_total_production }}</b></td>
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

            <!-- <div class="col-md-12">
                <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                    <div class="panel-heading d-flex justify-content-between">
                        <h6>Efficiency</h6>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">

                                <div class="d-flex justify-content-between align-items-center ml-3 my-2">
                                    <div class="text-center">
                                        <strong>Plan vs Achieved Effi. Monthly</strong>
                                    </div>
                                    <div class = "mx-md-3">
                                        <p class="rounded border text-center p-1">
                                            <input type="month" v-model="monthlyDate" @change="getMonthlyEfficiency" />
                                        </p>
                                    </div>
                                </div>

                                <div v-if="fourthLoading">
                                    <center>
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </center>
                                </div>

                                <div class= "m-0" ref="lineChartMonthlyEffi" style="width: 100%; height: 300px;"></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <!-- <div class="col-md-12">
                <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                    <div class="panel-heading d-flex justify-content-between">
                        <h6>Manpower</h6>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-8">
                                <p class="justify-content-between">
                                    <span>Daily Attendance</span>
                                    <input type="date" v-model="dailyDateMp" @change="getManpowerData" class="float-right" />
                                </p>

                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white">Emp Type</th>
                                            <th class="text-center bg-custom text-white">Budget</th>
                                            <th class="text-center bg-custom text-white">On Roll</th>
                                            <th class="text-center bg-custom text-white" v-if="shiftCheck">Day Shift</th>
                                            <th class="text-center bg-custom text-white" v-if="shiftCheck">Night Shift</th>
                                            <th class="text-center bg-custom text-white">Present</th>
                                            <th class="text-center bg-custom text-white">Leave</th>
                                            <th class="text-center bg-custom text-white">Holiday</th>
                                            <th class="text-center bg-custom text-white">Absent</th>
                                            <th class="text-center bg-custom text-white">Absent %</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="manPLoading">
                                        <tr>
                                            <td :colspan="shiftCheck ? 10 : 8">
                                                <center>
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Loading...</span>
                                                    </div>
                                                </center>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td >OT</td>
                                            <td data-label="Budget"  class="text-center">0</td>
                                            <td data-label="On Roll"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].t.ids)">{{ manpowerData[1].t.count }}</td>
                                            <td data-label="Day Shift"  class="text-center cursor-pointer" v-if="shiftCheck" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].se.ids)">{{ manpowerData[1].se.count }}</td>
                                            <td data-label="Night Shift"  class="text-center cursor-pointer" v-if="shiftCheck" @click.prevent="tableDetailsTotal('first_attn', dailyDateMp)">{{ manpowerData[1].t.count - manpowerData[1].se.count }}</td>
                                            <td data-label="Present"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].p.ids)">{{ manpowerData[1].p.count }}</td>
                                            <td data-label="Leave"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].l.ids)">{{ manpowerData[1].l.count }}</td>
                                            <td data-label="Holiday"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].h.ids)">{{ manpowerData[1].h.count }}</td>
                                            <td data-label="Absent"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].a.ids)">{{ manpowerData[1].a.count }}</td>
                                            <td data-label="Absent %"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[1].a.ids)">{{ calculateAbsentPercentage(manpowerData[1]) }}</td>
                                        </tr>
                                        <tr>
                                            <td >Non OT</td>
                                            <td data-label="Budget" class="text-center">0</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].t.ids)">{{ manpowerData[0].t.count }}</td>
                                            <td data-label="Day Shift" class="text-center cursor-pointer" v-if="shiftCheck" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].se.ids)">{{ manpowerData[0].se.count }}</td>
                                            <td data-label="Night Shift" class="text-center cursor-pointer" v-if="shiftCheck">{{ manpowerData[0].t.count - manpowerData[0].se.count }}</td>
                                            <td data-label="Present" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].p.ids)">{{ manpowerData[0].p.count }}</td>
                                            <td data-label="Leave" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].l.ids)">{{ manpowerData[0].l.count }}</td>
                                            <td data-label="Holiday" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].h.ids)">{{ manpowerData[0].h.count }}</td>
                                            <td data-label="Absent" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].a.ids)">{{ manpowerData[0].a.count }}</td>
                                            <td data-label="Absent %" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('first_attn', manpowerData[0].a.ids)">{{ calculateAbsentPercentage(manpowerData[0]) }}</td>
                                        </tr>
                                        <tr>
                                            <td data-label="Total" >Total</td>
                                            <td data-label="Budget"  class="text-center">0</td>
                                            <td data-label="On Roll"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('on_roll', dailyDateMp)">{{ manpowerData[0].t.count + manpowerData[1].t.count }}</td>
                                            <td data-label="Day Shift"  class="text-center cursor-pointer" v-if="shiftCheck" @click.prevent="tableDetailsTotal('day_shift', dailyDateMp)">{{ manpowerData[0].se.count + manpowerData[1].se.count }}</td>
                                            <td data-label="Night Shift"  class="text-center cursor-pointer" v-if="shiftCheck" @click.prevent="tableDetailsTotal('night_shift', dailyDateMp)">{{ (manpowerData[0].t.count + manpowerData[1].t.count) - (manpowerData[0].se.count + manpowerData[1].se.count) }}</td>
                                            <td data-label="Present"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('present', dailyDateMp)">{{ manpowerData[0].p.count + manpowerData[1].p.count }}</td>
                                            <td data-label="Leave"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('leave', dailyDateMp)">{{ manpowerData[0].l.count + manpowerData[1].l.count }}</td>
                                            <td data-label="Holiday"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('holiday', dailyDateMp)">{{ manpowerData[0].h.count + manpowerData[1].h.count }}</td>
                                            <td data-label="Absent"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('absent', dailyDateMp)">{{ manpowerData[0].a.count + manpowerData[1].a.count }}</td>
                                            <td data-label="Absent %"  class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('absent', dailyDateMp)">{{ calculateAbsentPercentageTotal({ t: manpowerData[0].se.count + manpowerData[1].se.count, a: manpowerData[0].a.count + manpowerData[1].a.count }) }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <p class="justify-content-between">
                                    <span>Dept wise Daily Attendance</span>
                                    <input type="date" v-model="dailyDateDept" @change="getDeptAttnData" class="float-right" />
                                </p>

                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white">Emp Type</th>
                                            <th class="text-center bg-custom text-white">On Roll</th>
                                            <th class="text-center bg-custom text-white">Cutting</th>
                                            <th class="text-center bg-custom text-white">On Roll</th>
                                            <th class="text-center bg-custom text-white">Sewing</th>
                                            <th class="text-center bg-custom text-white">On Roll</th>
                                            <th class="text-center bg-custom text-white">Finishing</th>
                                            <th class="text-center bg-custom text-white">On Roll</th>
                                            <th class="text-center bg-custom text-white">Others</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="deptAttnLoading">
                                        <tr>
                                            <td colspan="9">
                                                <center>
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Loading...</span>
                                                    </div>
                                                </center>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td >OT</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_cutting_on_roll', dailyDateDept)">{{ deptAttnData[0].cutting.on_roll }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_cutting_present', dailyDateDept)">{{ deptAttnData[0].cutting.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_sewing_on_roll', dailyDateDept)">{{ deptAttnData[0].sewing.on_roll }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_sewing_present', dailyDateDept)">{{ deptAttnData[0].sewing.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_finishing_on_roll', dailyDateDept)">{{ deptAttnData[0].finishing.on_roll }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_finishing_present', dailyDateDept)">{{ deptAttnData[0].finishing.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_others_on_roll', dailyDateDept)">{{ deptAttnData[0].others.on_roll }}</td>
                                            <td data-label="Others" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('ot_dept_others_present', dailyDateDept)">{{ deptAttnData[0].others.count }}</td>
                                        </tr>
                                        <tr>
                                            <td >Non OT</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_cutting_on_roll', dailyDateDept)">{{ deptAttnData[1].cutting.on_roll }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_cutting_present', dailyDateDept)">{{ deptAttnData[1].cutting.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_sewing_on_roll', dailyDateDept)">{{ deptAttnData[1].sewing.on_roll }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_sewing_present', dailyDateDept)">{{ deptAttnData[1].sewing.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_finishing_on_roll', dailyDateDept)">{{ deptAttnData[1].finishing.on_roll }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_finishing_present', dailyDateDept)">{{ deptAttnData[1].finishing.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_others_on_roll', dailyDateDept)">{{ deptAttnData[1].others.on_roll }}</td>
                                            <td data-label="Others" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('not_dept_others_present', dailyDateDept)">{{ deptAttnData[1].others.count }}</td>
                                        </tr>
                                        <tr>
                                            <td >Total</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_cutting_on_roll_total', dailyDateDept)">{{ deptAttnData[0].cutting.on_roll + deptAttnData[1].cutting.on_roll }}</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_cutting_present_total', dailyDateDept)">{{ deptAttnData[0].cutting.count + deptAttnData[1].cutting.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_sewing_on_roll_total', dailyDateDept)">{{ deptAttnData[0].sewing.on_roll + deptAttnData[1].sewing.on_roll }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_sewing_present_total', dailyDateDept)">{{ deptAttnData[0].sewing.count + deptAttnData[1].sewing.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_finishing_on_roll_total', dailyDateDept)">{{ deptAttnData[0].finishing.on_roll + deptAttnData[1].finishing.on_roll }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_finishing_present_total', dailyDateDept)">{{ deptAttnData[0].finishing.count + deptAttnData[1].finishing.count }}</td>
                                            <td data-label="On Roll" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_others_on_roll_total', dailyDateDept)">{{ deptAttnData[0].others.on_roll + deptAttnData[1].others.on_roll }}</td>
                                            <td data-label="Others" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_others_present_total', dailyDateDept)">{{ deptAttnData[0].others.count + deptAttnData[1].others.count }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <p class="justify-content-between">
                                    <span>Dept wise Daily OT Hour</span>
                                    <input type="date" v-model="dailyDateOT" @change="getOTData" class="float-right" />
                                </p>
                                <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white">Type</th>
                                            <th class="text-center bg-custom text-white">Cutting</th>
                                            <th class="text-center bg-custom text-white">Sewing</th>
                                            <th class="text-center bg-custom text-white">Finishing</th>
                                            <th class="text-center bg-custom text-white">Others</th>
                                            <th class="text-center bg-custom text-white">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="deptAttnOTLoading">
                                        <tr>
                                            <td colspan="7">
                                                <center>
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Loading...</span>
                                                    </div>
                                                </center>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td >OT</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_cutting', dailyDateOT)">{{ otData[0].cutting.count }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_sewing', dailyDateOT)">{{ otData[0].sewing.count }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_finishing', dailyDateOT)">{{ otData[0].finishing.count }}</td>
                                            <td data-label="Others" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_others', dailyDateOT)">{{ otData[0].others.count }}</td>
                                            <td data-label="Total" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_total', dailyDateOT)">{{ otData[0].cutting.count + otData[0].sewing.count + otData[0].finishing.count + otData[0].others.count }}</td>
                                        </tr>
                                        <tr>
                                            <td >OT Hour</td>
                                            <td data-label="Cutting" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_cutting', dailyDateOT)">{{ otData[0].cutting.ot_hour.toFixed(2) }}</td>
                                            <td data-label="Sewing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_sewing', dailyDateOT)">{{ otData[0].sewing.ot_hour.toFixed(2) }}</td>
                                            <td data-label="Finishing" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_finishing', dailyDateOT)">{{ otData[0].finishing.ot_hour.toFixed(2) }}</td>
                                            <td data-label="Others" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_others', dailyDateOT)">{{ otData[0].others.ot_hour.toFixed(2) }}</td>
                                            <td data-label="Total" class="text-center cursor-pointer" @click.prevent="tableDetailsTotal('dept_ot_total', dailyDateOT)">{{ getTotalOtHour() }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-4">
                                <div ref="barChartAttn" style="width: 100%; height: 180px;"></div>
                                <div v-if="manPLoading">
                                    <center>
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </center>
                                </div>
                                <p class="text-center">Daily Attendance - <input type="date" v-model="dailyDateMp"
                                        @change="getManpowerData" /></p>
                                <div ref="barChartAttnDept" style="width: 100%; height: 180px;"></div>
                                <div v-if="deptAttnLoading">
                                    <center>
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </center>
                                </div>
                                <p class="text-center">Dept wise Daily Attendance - <input type="date" v-model="dailyDateDept"
                                        @change="getDeptAttnData" /></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <!-- <div class="col-md-6 mbm-erp">
                <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                    <div class="panel-heading d-flex justify-content-between">
                        <h6>Shipment</h6>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="justify-content-between">
                                    <span>Monthly Shipped</span>
                                    <span class="float-right">{{ getMonthName() }}</span>
                                </p>
                                <table class="table table-striped table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white">Unit</th>
                                            <th class="text-center bg-custom text-white">Target</th>
                                            <th class="text-center bg-custom text-white">Achieved</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ units_shipment[selectedUnit].unit_name }}</td>
                                            <td class="text-center cursor-pointer" @click.prevent="getProdDetails(0, 0, units_shipment[selectedUnit].shipped_target_qty)">{{ units_shipment[selectedUnit].shipped_target_qty }}</td>
                                            <td class="text-center cursor-pointer" @click.prevent="getProdDetails(5, 0, units_shipment[selectedUnit].shipped_achieved_qty)">{{ units_shipment[selectedUnit].shipped_achieved_qty }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
        <div v-if="showModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="showModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Sewing {{
                            modalTitle }} Details</h5>

                    </div>
                    <div class="modal-body p-3">
                        <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 custom-modal-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center bg-custom text-white sticky-head">SL</th>
                                    <th class="text-center bg-custom text-white  sticky-head">Line No</th>
                                    <th class="text-center bg-custom text-white  sticky-head">Style</th>
                                    <th class="text-center bg-custom text-white  sticky-head">Color</th>
                                    <th class="text-center bg-custom text-white  sticky-head">Order</th>
                                    <th class="text-center bg-custom text-white  sticky-head">PO</th>
                                    <th class="text-center bg-custom text-white  sticky-head">PO Qty</th>
                                    <th class="text-center bg-custom text-white  sticky-head">{{ modalTitle }} Qty</th>
                                    <th class="text-center bg-custom text-white  sticky-head">Ex-fty</th>
                                </tr>
                            </thead>
                            <tbody v-if="modalLoading">
                                <tr>
                                    <td colspan="9">
                                        <center>
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </center>
                                    </td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr v-for="(item, i) in modalData" :key="i">
                                    <td data-label="SL" class="text-center">{{ i + 1 }}</td>
                                    <td data-label="Line No" class="text-center">{{ item.hr_line_name }}</td>
                                    <td data-label="Style" class="text-center">{{ item.stl_no || '-' }}</td>
                                    <td data-label="Color" class="text-center">{{ item.clr_name || '-' }}</td>
                                    <td data-label="Order" class="text-right">{{ item.order_code || '-'   }}</td>
                                    <td data-label="PO" class="text-center">{{ item.po_no || '-' }}</td>
                                    <td data-label="PO Qty" class="text-center">{{ item.po_qty || '-' }}</td>
                                    <td data-label="Qty" class="text-center">{{ item.qty }}</td>
                                    <td data-label="Ex-fty" class="text-center">{{ item.po_ex_fty || '-' }}</td>
                                </tr>
                                <tr>
                                    <td colspan="6"></td>
                                    <td class="text-center"><strong>Total:</strong></td>
                                    <td class="text-center">{{ totalProdQty }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-danger btn-sm text-white mr-2"
                            @click="showModal = false"><i class="las la-times"></i> Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showEmpModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex py-0">
                            <a class="view prev_btn-job" @click="showEmpModal = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Daily Production Details ({{ opr_type ? operation[opr_type] : ''}})</h5>

                        </div>
                        <div class="col-md-6 text-right py-0">
                            <button type="button" class="btn btn-sm btn-success hidden-print pull-right"
                                @click="excelDownload(`daily_production_${opr_type ? operation[opr_type] : ''}`)" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body p-3">
                        <div class="row pt-2">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="po_search.b_name" :options="buyers"
                                            label="b_shortname" :reduce="(buyer) => buyer.b_shortname" id="buyer" placeholder="Choose Buyer...">
                                        </v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="po_search.style_no" id="style" class="form-control" />
                                        <label for="style">Style</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="po_search.order_no" id="order" class="form-control" />
                                        <label for="order">Order</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="po_search.po_no" id="po" class="form-control" />
                                        <label for="po">PO NO</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="po_search.clr_name" id="color" class="form-control" />
                                        <label for="color">Color</label>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="po_search.po_from_ex_fty" id="color" class="form-control" />
                                        <label for="color">From Ex-Fty</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="po_search.po_to_ex_fty" id="color" class="form-control" />
                                        <label for="color">To Ex-Fty</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetAllPoSearch"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12" :id="`daily_production_${opr_type ? operation[opr_type] : ''}`">
                                <table border="1" class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 custom-modal-table mb-0" >
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white sticky-head">SL</th>
                                            <th class="text-center bg-custom text-white  sticky-head">Line No</th>
                                            <th class="text-center bg-custom text-white  sticky-head">Buyer</th>
                                            <th class="text-center bg-custom text-white  sticky-head">Style</th>
                                            <th class="text-center bg-custom text-white  sticky-head">Order</th>
                                            <th class="text-center bg-custom text-white  sticky-head">PO</th>
                                            <th class="text-center bg-custom text-white  sticky-head">Color</th>
                                            <th class="text-center bg-custom text-white  sticky-head">PO Qty</th>
                                            <th class="text-center bg-custom text-white  sticky-head">{{ opr_type ? operation[opr_type] : ''}} Qty</th>
                                            <th class="text-center bg-custom text-white  sticky-head">Ex-fty</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="modalLoading">
                                        <tr>
                                            <td colspan="10">
                                                <center>
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="sr-only">Loading...</span>
                                                    </div>
                                                </center>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr class="sticky-header2 bg-white">
                                            <td colspan="8" class="text-right"><b>Total:</b></td>
                                            <td class="text-center"><b>{{ dailyProductionData.reduce((total,item) => parseInt(total) + parseInt(item.qty),0) }}</b></td>
                                            <td></td>
                                        </tr>
                                        <tr v-for="(item, i) in dailyProductionData" :key="i">
                                            <td data-label="SL" class="text-center">{{ i + 1 }}</td>
                                            <td data-label="Line No" class="text-center">{{ item.hr_line_name }}</td>
                                            <td data-label="Buyer" class="text-center">{{ item.b_shortname }}</td>
                                            <td data-label="Style" class="text-center">{{ item.stl_no || '-' }}</td>
                                            <td data-label="Order" class="text-right">{{ item.order_code || '-'   }}</td>
                                            <td data-label="PO" class="text-center">{{ item.po_no || '-' }}</td>
                                            <td data-label="Color" class="text-center">{{ item.clr_name || '-' }}</td>
                                            <td data-label="PO Qty" class="text-center">{{ item.po_qty || '-' }}</td>
                                            <td :data-label="opr_type ? operation[opr_type] + ' Qty' : ''" class="text-center">{{ item.qty }}</td>
                                            <!-- <td data-label="Qty" class="text-center">{{ item.qty }}</td> -->
                                            <td data-label="Ex-fty" class="text-center">{{ item.po_ex_fty || '-' }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm text-white mr-2"
                            @click="showEmpModal = false"><i class="las la-times"></i> Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showEffiModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_effi"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="showEffiModal = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Efficiency
                            Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-danger" style="font-size: 30px;"
                                @click="showEffiModal = false">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-3">
                        <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 custom-modal-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center bg-custom text-white sticky-head">Floor</th>
                                    <th class="text-center bg-custom text-white sticky-head">Line</th>
                                    <th class="text-center bg-custom text-white sticky-head">Order No/Style</th>
                                    <th class="text-center bg-custom text-white sticky-head">Order Code</th>
                                    <th class="text-center bg-custom text-white sticky-head">PO No</th>
                                    <th class="text-center bg-custom text-white sticky-head">Color</th>
                                    <th class="text-center bg-custom text-white sticky-head">Target Effi %</th>
                                    <th class="text-center bg-custom text-white sticky-head">SMV</th>
                                    <th class="text-center bg-custom text-white sticky-head">Prod. Qty.</th>
                                    <th class="text-center bg-custom text-white sticky-head">Day Man Hrs</th>
                                    <th class="text-center bg-custom text-white sticky-head">Day SAH</th>
                                    <th class="text-center bg-custom text-white sticky-head">Achieved Effi %</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="efficiencyData.length === 0">
                                    <tr>
                                        <td colspan="12" class="text-center">No data found</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <template v-for="(line_data, line_index) in efficiencyData">
                                        <template v-for="(order_data, order_index) in line_data">
                                            <template v-for="(item, po_index) in order_data">
                                                <tr v-show="item.plan_target_efficiency > 0">
                                                    <td data-label="Floor" >{{ item.hr_floor_name.split(" ")[0] }}</td>
                                                    <td data-label="Line" >{{ item.hr_line_name }}</td>
                                                    <td data-label="Order No/Style" >{{ item.stl_no }}</td>
                                                    <td data-label="Order Code" >{{ item.order_code }}</td>
                                                    <td data-label="PO No" >{{ item.po_no }}</td>
                                                    <td data-label="Color" >{{ item.color_name }}</td>
                                                    <td data-label="Target Effi %" >{{ item.plan_target_efficiency > 0 ? item.plan_target_efficiency +
                                                        '%' : 0 }}</td>
                                                    <td data-label="SMV" >{{ parseInt(item.production_smv) > 0 ? item.production_smv : 'IE INCOMPLETE' }}</td>
                                                    <td data-label="Prod. Qty." >{{ item.out_d_p_prod_qty }}</td>
                                                    <td data-label="Day Man Hrs" >{{ item.total_man_hrs }}</td>
                                                    <td data-label="Day SAH" >{{ numberFormat(parseFloat(item.production_smv) > 0 && parseFloat(item.out_d_p_prod_qty) > 0 ? (parseFloat(item.production_smv) * parseFloat(item.out_d_p_prod_qty)) / 60 : 0.0, 2, '.', ',') }}</td>
                                                    <td data-label="Achieved Effi %" >{{ item.efficiency_percentage > 0 ? item.efficiency_percentage + '%' : 0 }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                    <tr v-if="efficiencyData.length > 0">
                                        <td colspan="6"><strong>Total</strong></td>
                                        <td><strong>{{ efficiencyPieChartData[1].value }}%</strong></td>
                                        <td colspan="4">&nbsp;</td>
                                        <td><strong>{{ this.efficiencyPieChartData[0].value }}%</strong></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm text-white mr-2"
                            @click="showEffiModal = false"><i class="las la-times"></i> Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showAttnModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="showAttnModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Employee Details</h5>
                    </div>
                    <div class="modal-body p-3">
                        <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 custom-modal-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center bg-custom text-white sticky-head">SL</th>
                                    <th class="text-center bg-custom text-white sticky-head">Associate ID</th>
                                    <th class="text-center bg-custom text-white sticky-head">Name</th>
                                    <th class="text-center bg-custom text-white sticky-head">Phone</th>
                                    <th class="text-center bg-custom text-white sticky-head">Designation</th>
                                    <th class="text-center bg-custom text-white sticky-head">Department</th>
                                    <th class="text-center bg-custom text-white sticky-head">Section</th>
                                    <th class="text-center bg-custom text-white sticky-head">Sub Section</th>
                                    <th class="text-center bg-custom text-white sticky-head">Floor</th>
                                    <th class="text-center bg-custom text-white sticky-head">Line</th>
                                    <th class="text-center bg-custom text-white sticky-head">In Time</th>
                                    <th class="text-center bg-custom text-white sticky-head">Out Time</th>
                                </tr>
                            </thead>
                            <tbody v-if="modalLoading">
                                <tr>
                                    <td colspan="12">
                                        <center>
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </center>
                                    </td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr v-for="(item, i) in attnModalData" :key="i">
                                    <td data-label="SL" class="text-center">{{ i + 1 }}</td>
                                    <td data-label="Associate ID" class="text-center">{{ item.as_id }}</td>
                                    <td data-label="Name" class="text-center">{{ item.as_name }}</td>
                                    <td data-label="Phone" class="text-center">{{ item.as_contact }}</td>
                                    <td data-label="Designation" class="text-center">{{ item.hr_designation_name }}</td>
                                    <td data-label="Department" class="text-center">{{ item.hr_department_name }}</td>
                                    <td data-label="Section" class="text-center">{{ item.hr_section_name }}</td>
                                    <td data-label="Sub Section" class="text-center">{{ item.hr_subsec_name }}</td>
                                    <td data-label="Floor" class="text-center">{{ item.hr_floor_name }}</td>
                                    <td data-label="Line" class="text-center">{{ item.hr_line_name }}</td>
                                    <td data-label="In Time" class="text-center">{{ item.in_time }}</td>
                                    <td data-label="Out Time" class="text-center">{{ item.out_time }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button"  class="btn btn-danger btn-sm text-white mr-2"
                            @click="showAttnModal = false"><i class="las la-times"></i> Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showFloorWiseModal" role="dialog" aria-labelledby="right_modal_item" id="floor-wise-modal" class="modal fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <a class="view prev_btn-job" @click="showFloorWiseModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <div class="row">
                            <div class="col-md-10 pb-0">
                                <h5 class="modal-title right-modal-title text-center capitalize w-100" id="modal-title-right">Floor Wise Employee Summary</h5>
                                <a class="text-center" @click.prevent="tableDetails(floorWiseModalData.idList, dailyDateDept)">Total Employee: {{ showFloorWiseModalLoading ? 0 : (floorWiseModalData.count || 0) }}</a>
                            </div>
                            <div class="col-md-2 pb-0">
                                <input type="checkbox" id="lineWise" v-model="lineWise">
                                <label for="lineWise">Line Wise</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body">
                        <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 custom-modal-table mb-0 floor-wise production-dashboard-table-responsive">
                            <thead>
                                <tr>
                                    <th class="text-center bg-custom text-white sticky-head">SL</th>
                                    <th class="text-center bg-custom text-white sticky-head">Floor Name</th>
                                    <th class="text-center bg-custom text-white sticky-head">Floor Emp</th>
                                    <th v-if="lineWise" class="text-center bg-custom text-white sticky-head">Line Name</th>
                                    <th v-if="lineWise" class="text-center bg-custom text-white sticky-head">Line Emp</th>
                                    <th class="text-center bg-custom text-white sticky-head">Emp Count</th>
                                </tr>
                            </thead>
                            <tbody v-if="showFloorWiseModalLoading">
                                <tr>
                                    <td :colspan="lineWise ? 6 : 4">
                                        <center>
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </center>
                                    </td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <template v-for="(floor, floorIndex) in floorWiseModalData.values">
                                    <tr :key="'floor-' + floorIndex" v-if="!lineWise">
                                        <td data-label="SL" class="text-center">{{ floorIndex + 1 }}</td>
                                        <td data-label="Floor Name" class="text-center">{{ floor.floor_name }}</td>
                                        <td data-label="Floor Emp" class="text-center" style="cursor:pointer;" @click.prevent="tableDetails(floor.empIdArray, dailyDateDept)"><a style="cursor:pointer;">{{ floor.total_empCount }}</a></td>
                                        <table class="table table-striped table-sm production-dashboard-table-responsive table-bordered w-100 m-0">
                                            <template v-for="(designation) in floor.designations">
                                                <tr>
                                                    <td data-label="Designation" class="text-center">{{ designation.designation_name }}</td>
                                                    <td data-label="Emp Count" class="text-center" @click.prevent="tableDetails(designation.empIdArray, dailyDateDept)"><a style="cursor:pointer;">{{ designation.empCount }}</a></td>
                                                </tr>
                                            </template>
                                        </table>
                                    </tr>
                                    <template v-if="lineWise">
                                        <tr :key="'floor-' + floorIndex">
                                            <td data-label="SL" class="text-center" :rowspan="floor.lines.length + 1">{{ floorIndex + 1 }}</td>
                                            <td data-label="Floor Name" class="text-center" :rowspan="floor.lines.length + 1">{{ floor.floor_name }}</td>
                                            <td data-label="Floor Emp" class="text-center" :rowspan="floor.lines.length + 1" @click.prevent="tableDetails(floor.empIdArray, dailyDateDept)"><a style="cursor:pointer;">{{ floor.total_empCount }}</a></td>
                                        </tr>
                                        <tr v-for="(line, lineIndex) in floor.lines" :key="'line-' + floorIndex + '-' + lineIndex">
                                            <td data-label="Line Name" class="text-center">{{ line.line_name }}</td>
                                            <td data-label="Emp Count" class="text-center" @click.prevent="tableDetails(line.empIdArray, dailyDateDept)"><a>{{ line.empCount }}</a></td>
                                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 m-0">
                                                <template v-for="(designation) in line.designations">
                                                    <tr>
                                                        <td data-label="Designation" class="text-center">{{ designation.designation_name }}</td>
                                                        <td data-label="Emp Count" class="text-center" style="cursor:pointer;" @click.prevent="tableDetails(designation.empIdArray, dailyDateDept)"><a>{{ designation.empCount }}</a></td>
                                                    </tr>
                                                </template>
                                            </table>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm text-white mr-2" @click="showFloorWiseModal = false">
                            <i class="las la-times"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="shipmentTargetPoModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="shipmentTargetPoModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title capitalize w-100" id="modal-title-right">{{ shipmentPoData.type === 'month' ? 'Monthly' : 'Weekly' }} Shipment Target VS Achieve</h5>

                    </div>
                    <div class="modal-body">
                        <div class="col-md-12 px-0">


                            <table class="table table-striped table-sm production-dashboard-table-responsive  table-bordered w-100 custom-modal-table mb-0 floor-wise production-dashboard-table-responsive">
                                <thead>
                                    <tr class="sticky-head text-center">
                                        <th class="bg-primary text-white">Sl</th>
                                        <th class="bg-primary text-white">Buyer</th>
                                        <th class="bg-primary text-white">Style</th>
                                        <th class="bg-primary text-white">Order No</th>
                                        <th class="bg-primary text-white">PO No</th>
                                        <th class="bg-primary text-white">Country</th>
                                        <th class="bg-primary text-white">Color</th>
                                        <th class="bg-primary text-white">PO Ex-Fty</th>
                                        <th class="bg-primary text-white">PO Qty</th>

                                        <template v-if="['shipped','early_shipped','late_shipped'].includes(shipmentPoData.category)">
                                            <th class="bg-primary text-white">Shipped Qty</th>
                                            <th class="bg-primary text-white">Challan No</th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="Object.keys(shipmentPoData.values).length">
                                        <tr class="text-center">
                                            <th colspan="8" class="text-right">Total</th>
                                            <th>{{(shipmentPoData.values[`${shipmentPoData.category}_po`]).reduce((total,{po_qty}) => parseInt(total)+parseInt(po_qty||0),0)}}</th>
                                            <template v-if="['shipped','early_shipped','late_shipped'].includes(shipmentPoData.category)">
                                            <th>{{(shipmentPoData.values[`${shipmentPoData.category}_po`]).reduce((total,{shipped_qty}) => parseInt(total)+parseInt(shipped_qty||0),0)}}</th>
                                            <th></th>
                                            </template>
                                        </tr>
                                        <tr v-for="(po,i) in shipmentPoData.values[`${shipmentPoData.category}_po`]" :key="i">
                                            <td class="text-center">{{i+1}}</td>
                                            <td class="text-center">{{buyers.find(b => parseInt(b.b_id) === parseInt(po.buyer_id))?.b_shortname}}</td>
                                            <td class="text-left">{{po.stl_no}}</td>
                                            <td class="text-center">{{po.order_code}}</td>
                                            <td class="text-center">{{po.po_no}}</td>
                                            <td class="text-center">{{po.cnt_name}}</td>
                                            <td class="text-center">{{po.clr_name}}</td>
                                            <td class="text-center">{{po.po_ex_fty}}</td>
                                            <td class="text-center">{{po.po_qty}}</td>

                                            <template v-if="['shipped','early_shipped','late_shipped'].includes(shipmentPoData.category)">
                                                <td class="text-center">{{po.shipped_qty}}</td>
                                                <td class="text-center">{{po.challan_no}}</td>
                                            </template>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td :colspan="shipmentPoData.category === 'target' ? 9 : 11" class="text-center"><i class="fa fa-spinner fa-spin"></i></td></tr>
                                    </template>
                                </tbody>

                            </table>
                         </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- ot details -->
        <div class="modal fade apps-modal" id="otDetailsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 480px;left: 15%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center">OT Details</h4>
                        <hr>
                        <div v-if="ot_result.loader" class="ot_section">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                        <div v-else>
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                    <thead>
                                        <tr class="text-center sticky-top active">
                                            <th class="bg-custom text-white">Date</th>
                                            <th class="bg-custom text-white">OT Employee</th>
                                            <th class="bg-custom text-white">OT Hour</th>
                                            <th class="bg-custom text-white">AVG OT</th>
                                        </tr>
                                    </thead>

                                    <tbody class="xyz-body">
                                        <template v-for="(unitOt, key) in ot_result.data">
                                            <tr class="table-active">
                                                <td colspan="4"><h5 class="text-uppercase">{{ key }}</h5></td>
                                            </tr>
                                            <tr v-for="ot in unitOt.data">
                                                <td>{{ ot.in_date }}</td>
                                                <td>{{ ot.ot_emp }}</td>
                                                <td>{{ ot.ot_hour }}</td>
                                                <td>{{ parseFloat(ot.avg_ot).toFixed(2) }}</td>
                                            </tr>
                                            <tr v-if="typeof unitOt.summary != 'undefined'">
                                                <td><h5 class="">Total</h5></td>
                                                <td><h5 class="">{{ unitOt.summary.emp }}</h5></td>
                                                <td><h5 class="">{{ parseFloat(unitOt.summary.ot_hour).toFixed(2) }}</h5></td>
                                                <td>
                                                    <!-- <h5 class="">{{ unitOt.summary.avg_ot }}</h5> -->
                                                </td>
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
        <BuyerWeeklyDataModal v-if="buyerWeeklyModal" :item="buyerWeeklyData" :type="buyerWeeklyModalType" @hideModal="buyerWeeklyModal = false" />
        <ProductionDetailsModal v-if="productionDetailsModal" :production_data="productionDetailsData" :type="productionDetailsType" @hideModal="productionDetailsModal = false" />
        <ProductionMonthWiseWeeklyDataModal v-if="productionMonthWeeklyDetailsModal" :production_data="productionMonthWeeklyDetails" :type="productionMonthWeeklyDetailsType" @hideModal="productionMonthWeeklyDetailsModal = false" />
        <ShipmentMonitoringReport v-if="shipmentMonitoring" :search_data="shipmentMonitoringSearchParams" @hideModal="shipmentMonitoring = false" />
        <HrAttDetails v-if="hrReportModal" :fields="{report_date:previous_date,unit:[selectedUnit]}" @hideModal="hrReportModal = false" />
        <ProductionDetails v-if="productionDetailsModal" :opr="productionOpr" @hideModal="productionDetailsModal = false" />
   </div>
</template>
<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);
import BuyerWeeklyDataModal from './BuyerWeeklyDataModal.vue';
import ProductionDetailsModal from './ProductionDetailsModal.vue';
import ProductionMonthWiseWeeklyDataModal from './ProductionMonthWiseWeeklyDataModal.vue';
import moment from 'moment-timezone';
import ShipmentMonitoringReport from './ShipmentMonitoringReport.vue';
import HrAttDetails from "../Report/HrAttDetails.vue";
import ProductionDetails from '../Report/ProductionDetails.vue';

function makeProductionDashboardTablesResponsive() {
        const tables = document.querySelectorAll('.production-dashboard-table-responsive'); // Select all tables
        console.log(tables);
        tables.forEach(table => {
            if (table.offsetWidth > (window.innerWidth - 30) || table.offsetWidth > (table.parentElement.offsetWidth - 20)) {

                table.classList.add('table-responsive');
            }
            // else {
            //     table.classList.remove('table-responsive');
            // }
        });
    }

    window.onload = makeProductionDashboardTablesResponsive;
    // window.onresize = makeProductionDashboardTablesResponsive;
    // window.onresize = debounce(makeProductionDashboardTablesResponsive, 100);

export default {

    name: "ProductionMain",
    props: ['daily_block', 'weekly_data', 'monthly_effi_data', 'cunit', 'unit_wise_daily_production_target',
    'unit_wise_daily_production_achieved','units_shipment', 'date_wise_prod','current_month','date','previous_date','buyers'],
    components:{
        BuyerWeeklyDataModal,ProductionDetailsModal,ProductionMonthWiseWeeklyDataModal,ShipmentMonitoringReport,HrAttDetails,ProductionDetails
    },
    data() {
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(today.getDate() - 1);
        const year = today.getFullYear();
        const month = today.getMonth() + 1;
        const currentMonth = `${year}-${month.toString().padStart(2, '0')}`;

        return {
            url: window.location.origin,
            shipmentWeek:null,
            shipmentMonth:null,
            shipmentTargetFromDate:null,
            shipmentTargettoDate:null,
            shifts: [
                { key: "1", value: "Day" },
                { key: "2", value: "Night" },
            ],
            shift: '',
            hourly_date: '',
            shipmentTargetAcieveWeek:{
                loader:false,
                data:[]
            },
            shipmentTargetAcieveMonth:{
                loader:false,
                data:[]
            },
            floorEffData:{},
            load_prod: {
                loader: false,
                data: {},
                summary: {}
            },
            ot_result: {
                loader: true,
                data: [],
                summary: {}
            },
            load_data: {
                loader: true,
                data: {},
                summary: {},
                date_wise_ot: {},
                section_wise_ot: {},
                date_wise_ot_summary: {},
                section_wise_ot_summary: {},
                date_wise_absent: {},
                date_wise_absent_summary: {},
            },
            load_absent_data: {
                loader: true,
                date_wise_absent: {},
                date_wise_absent_summary: {},
            },
            eff_data: {
                loader: false,
                data: {},
                summary: {},
                date_wise_data: {},
                date_wise_summary: {},
            },
            pieChartData: [
                { value: 0, name: 'Targ' },
                { value: 0, name: 'Achiv.' },
                { value: 0, name: 'Pln.' }
            ],
            efficiencyPieChartData: [
                { value: 0, name: 'Achiv.' },
                { value: 0, name: 'Plan' }
            ],
            barChartData: [
                { date: yesterday.toISOString().split('T')[0], floor: 'Saturday', plan: 0, target: 0, achieved: 0 },
                { date: yesterday.toISOString().split('T')[0], floor: 'Sunday', plan: 0, target: 0, achieved: 0 },
                { date: yesterday.toISOString().split('T')[0], floor: 'Monday', plan: 0, target: 0, achieved: 0 },
                { date: yesterday.toISOString().split('T')[0], floor: 'Tuesday', plan: 0, target: 0, achieved: 0 },
                { date: yesterday.toISOString().split('T')[0], floor: 'Wednesday', plan: 0, target: 0, achieved: 0 },
                { date: yesterday.toISOString().split('T')[0], floor: 'Thursday', plan: 0, target: 0, achieved: 0 },
                { date: yesterday.toISOString().split('T')[0], floor: 'Friday', plan: 0, target: 0, achieved: 0 },
            ],
            barChartDataAttn: [
                { label: 'Budget', value: 0 },
                { label: 'On Roll', value: 0 },
                { label: 'Present', value: 0 },
                { label: 'Leave', value: 0 },
                { label: 'Holiday', value: 0 },
                { label: 'Absent', value: 0 },
                { label: 'Absent %', value: 0 },
            ],
            barChartDataAttnDept: [
                { label: 'Cutting', dept: 0, roll: 0 },
                { label: 'Sewing', dept: 0, roll: 0 },
                { label: 'Finishing', dept: 0, roll: 0 },
                { label: 'Others', dept: 0, roll: 0 },
            ],
            lineChartDataMonthly: Array.from({ length: 5 }, (_, index) => ({
                floor: `Week ${index + 1}`,
                plan: 0,
                target: 0,
                achieved: 0
            })),
            lineChartDataMonthlyEffi: Array.from({ length: 31 }, (_, index) => ({
                floor: (index + 1).toString(),
                target: 0,
                achieved: 0
            })),
            dailyDate: yesterday.toISOString().slice(0, 10),
            dailyDateOT: yesterday.toISOString().slice(0, 10),
            dailyDateDept: "",
            dailyDateMp: "",
            monthlyDate: currentMonth,
            weeklyDate: this.getCurrentWeek(),
            buyerWiseProductionData: [],
            loading: false,
            modalLoading: false,
            manPLoading: false,
            deptAttnLoading: false,
            deptAttnOTLoading: false,
            showModal: false,
            showEmpModal: false,
            showEffiModal: false,
            modalData: {
                stl_no: 0,
                order_code: 0,
                po_no: 0,
                po_qty: 0,
                clr_name: 0,
                prod_qty: 0,
                po_ex_fty: 0,
                hr_line_name: 0,
            },
            units: ['MBM', 'CEIL', 'AQL'],
            activeTab: 0,
            unitWiseData: [],
            achievedData: [],
            totalProdQty: 0,
            modalTitle: '',
            efficiencyData: [],
            manpowerData: [],
            otData: [],
            deptAttnData: [],
            selectedUnit: this.cunit[0],
            unitPermission: this.cunit,
            colorPlan: '#0796a6',
            colorTarget: '#f27e53',
            colorAchieved: '#afb42f',
            unitList: [
                'MBM',
                'CEIL',
                'AQL',
            ],
            shipmentPoData:{
                loader:false,
                type:null,
                category:null,
                values:[]
            },
            shipmentTargetPoModal:false,
            hrReportModal: false,
            firstLoading: false,
            secondLoading: false,
            thirdLoading: false,
            fourthLoading: false,
            monthlyEffidata: [],
            shiftCheck: true,
            showAttnModal: false,
            showFloorWiseModal: false,
            showFloorWiseModalLoading: false,
            lineWise: false,
            floorWiseModalData: [],
            buyerWeeklyData:[],
            buyerModalLoading:false,
            buyerWeeklyModal:false,
            buyerWeeklyModalType:'',
            basedOnProductionLoader:false,
            basedOnShipmentLoader:false,
            basedOnProductionMonthData:[],
            production_month:'',
            months:[
                {key:'January',value:1},
                {key:'February',value:2},
                {key:'March',value:3},
                {key:'April',value:4},
                {key:'May',value:5},
                {key:'June',value:6},
                {key:'July',value:7},
                {key:'August',value:8},
                {key:'September',value:9},
                {key:'October',value:10},
                {key:'November',value:11},
                {key:'December',value:12},
            ],
            shipmentFromDate:'',
            shipmentToDate:'',
            basedOnShipmentDateData:[],
            productionDetailsModal:false,
            productionDetailsModalLoader:false,
            productionDetailsData:[],
            productionDetailsType:'',
            productionMonthWeeklyDetailsModal:false,
            productionMonthWeeklyDetails:[],
            productionMonthWeeklyDetailsType:'',
            po_search:{
                b_name:'',
                style_no:'',
                order_no:'',
                po_no:'',
                clr_name:'',
                po_from_ex_fty:'',
                po_to_ex_fty:''
            },
            dailyProductionDetails:[],
            opr_type:'',
            operation: {
                1: 'Cutting',
                2: 'Sewing',
                3: 'Finishing',
                5: 'Shipping',
                9: 'Wash'
            },
            eff_date:null,
            weekLabel: '',       // e.g. "Week 28, 2025"
            weekRange: '',       // e.g. "Saturday, July 5 – Friday, July 11"
            shipmentMonitoring:false,
            shipmentMonitoringSearchParams:{},
            productionDetailsModal:false,
            productionOpr:null,
            hourly_fields: {
                unit_id: '',
                floor_id: 'all',
                opr_id: null,
                production_date: "",
                columns:[
                    {'sl':1,'name':'line_no'},{'sl':2,'name':'style_number'},{'sl':3,'name':'daily_target','label':'daily_target'},{'sl':4,'name':'production_hours','label':'working_hour'},{'sl':5,'name':'average_target','label':'avg&nbsp;target_per&nbsp;hour'},{'sl':6,'name':'current_target','label':'required_target'},{'sl':30,'name':'total_prod','label':'total_prod'},{'sl':31,'name':'lags_behind_the_target','label':'lags&nbsp;behind_the&nbsp;target'},{'sl':32,'name':'production_percent','label':'production_percent'},{'sl':33,'name':'balance_prod','label':'balance_prod'}
                ],
                new: true
            },
            sewing_data:{
                hour_head: [],
                loading: true,
                lines: [],
                floors: [],
                data: [],
                summary: [],
                largest_nth_hour: null
            },
            finishing_data:{
                hour_head: [],
                loading: true,
                lines: [],
                floors: [],
                data: [],
                summary: [],
                largest_nth_hour: null
            }
        };
    },
    created() {
        const currentDate = new Date();
        this.dailyDateDept = this.formatDate(currentDate);
        this.dailyDateMp = this.formatDate(currentDate);
        this.pieChartData[0].value = this.daily_block.target || 0;
        this.pieChartData[1].value = this.daily_block.achieved || 0;
        this.pieChartData[2].value = this.daily_block.plan || 0;
        this.barChartData = this.weekly_data;
        this.production_month = this.current_month;
        this.shipmentFromDate = this.date.monthStartDate;
        this.shipmentToDate = this.date.monthEndDate;
        this.previous_date = this.previous_date;
        this.hourly_date = this.previous_date;
        this.shipmentMonth = moment().format('YYYY-MM');
        const today = moment();
        const startOfWeek = today.clone().day(today.day() >= 4 ? 4 : -3);
        const endOfWeek = startOfWeek.clone().add(6, 'days');
        this.shipmentTargetFromDate = startOfWeek.format('YYYY-MM-DD');
        this.shipmentTargettoDate = endOfWeek.format('YYYY-MM-DD');

        // this.eff_date = this.previous_date;
        this.dailyProductionReport();
        this.getfloorEffData();
        this.shipmentTargetAcieveData('week');
        this.shipmentTargetAcieveData('month');
        this.getBasedOnProductionMonthData();
        this.loadHr();
        this.loadAbsent();
        // this.getBasedOnShipmentDateData();
        this.loadEffData();
        this.loadSewingHourlyProdData();

        // this.getMonthlyData();
        // this.getDailyEfficiency();
        // this.getMonthlyEfficiency();
        // this.getManpowerData();
        // this.getDeptAttnData();
        // this.getOTData();

    },
    mounted() {
        //this.pieChart();
        // this.barChart(this.barChartData);
        // this.lineChartMonthly(this.lineChartDataMonthly);
        this.lineChartMonthlyEffi(this.lineChartDataMonthlyEffi);
    },
    methods: {
        urlEncode(){
            const params = new URLSearchParams({
                unit:[this.selectedUnit],
                report_date:this.previous_date
            });
            return params.toString();
        },
        showProductionDetails(opr)
        {
            this.productionOpr = opr;
            this.productionDetailsModal = true;
        },
        changeShipmentWeekDate()
        {
            if(this.shipmentTargetFromDate && this.shipmentTargettoDate)
            {
                this.shipmentTargetAcieveData('week');
            }
        },
        shipmentMonitoringReportData()
        {
            this.shipmentMonitoringSearchParams = {
                unit_id: this.selectedUnit,
                production_month:this.production_month
            };
            this.shipmentMonitoring = true;
        },
        calcAchievePercentage(plan, target) {
            if (plan > 0 && target > 0) {
                return ((target / plan) * 100).toFixed(2);
            }
            return "0.00";
        },
        getShortfallClass(value) {
            if (value > 0) return 'text-red';
            if (value === 0) return '';
            return 'text-success';
        },
        resetAllPoSearch()
        {
            this.po_search = {
                b_name:'',
                style_no:'',
                order_no:'',
                po_no:'',
                clr_name:'',
                po_from_ex_fty:'',
                po_to_ex_fty:''
            };
        },

        getDailyProdDetails(opr_id, b_id, value){
            if(value > 0){
                this.modalLoading = true;
                this.showEmpModal = true;
                this.dailyProductionDetails = [];
                this.opr_type = opr_id;
                axios.get('/production/attnProdDetails', {
                    params: {
                        opr_id: opr_id,
                        b_id: b_id,
                        month: this.monthlyDate,
                        unit: this.selectedUnit,
                        dailyDate: this.previous_date,
                    }
                })
                .then(response => {
                    this.dailyProductionDetails = response.data;
                    this.modalLoading = false;
                })
                .catch(error => {
                })
                .finally(() => {
                    makeProductionDashboardTablesResponsive();
                });
            }
        },
        getProdDetails(opr_id, b_id, value){
            if(value > 0){
                this.modalLoading = true;
                this.showEmpModal = true;
                axios.get('/production/attnProdDetails', {
                    params: {
                        opr_id: opr_id,
                        b_id: b_id,
                        month: this.monthlyDate,
                        unit: this.selectedUnit,
                    }
                })
                .then(response => {
                    this.modalData = response.data;
                    this.modalLoading = false;
                })
                .catch(error => {
                })
                .finally(() => {
                    makeProductionDashboardTablesResponsive();
                });
            }
        },
        tableDetailsNightShift(date1) {
            const param1 = this.manpowerData[1].t.ids.filter(id => !this.manpowerData[1].se.ids.includes(id));
            if(param1.length > 0){
                this.showAttnModal = true;
                this.getAttnDetails(param1, date1);
                makeProductionDashboardTablesResponsive();
            }
        },
        tableDetailsTotal(param1, date1) {
            let idList = [];
            if(param1 == 'first_attn'){
                idList = date1;
            }
            if (param1 === 'on_roll') {
                idList = this.manpowerData[0].t.ids.concat(this.manpowerData[1].t.ids);
            } else if (param1 === 'day_shift') {
                idList = this.manpowerData[0].se.ids.concat(this.manpowerData[1].se.ids);
            } else if (param1 === 'night_shift') {
                const tIdsConcatenated = this.manpowerData[0].t.ids.concat(this.manpowerData[1].t.ids);
                const seIdsConcatenated = this.manpowerData[0].se.ids.concat(this.manpowerData[1].se.ids);
                const nightShiftIds = tIdsConcatenated.filter(id => !seIdsConcatenated.includes(id));
                idList = nightShiftIds;
            } else if (param1 === 'present') {
                idList = this.manpowerData[0].p.ids.concat(this.manpowerData[1].p.ids);
            } else if (param1 == 'leave') {
                idList = this.manpowerData[0].l.ids.concat(this.manpowerData[1].l.ids);
            } else if (param1 == 'holiday') {
                idList = this.manpowerData[0].h.ids.concat(this.manpowerData[1].h.ids);
            } else if (param1 == 'absent') {
                idList = this.manpowerData[0].a.ids.concat(this.manpowerData[1].a.ids);
            } else if (param1 == 'ot_dept_cutting_on_roll') {
                idList = this.deptAttnData[0].cutting.roll;
            } else if (param1 == 'ot_dept_cutting_present') {
                idList = this.deptAttnData[0].cutting.present;
            } else if (param1 == 'ot_dept_sewing_on_roll') {
                idList = this.deptAttnData[0].sewing.roll;
            } else if (param1 == 'ot_dept_sewing_present') {
                idList = this.deptAttnData[0].sewing.present;
            } else if (param1 == 'ot_dept_finishing_on_roll') {
                idList = this.deptAttnData[0].finishing.roll;
            } else if (param1 == 'ot_dept_finishing_present') {
                idList = this.deptAttnData[0].finishing.present;
            } else if (param1 == 'ot_dept_others_on_roll') {
                idList = this.deptAttnData[0].others.roll;
            } else if (param1 == 'ot_dept_others_present') {
                idList = this.deptAttnData[0].others.present;
            } else if (param1 == 'not_dept_cutting_on_roll') {
                idList = this.deptAttnData[1].cutting.roll;
            } else if (param1 == 'not_dept_cutting_present') {
                idList = this.deptAttnData[1].cutting.present;
            } else if (param1 == 'not_dept_sewing_on_roll') {
                idList = this.deptAttnData[1].sewing.roll;
            } else if (param1 == 'not_dept_sewing_present') {
                idList = this.deptAttnData[1].sewing.present;
            } else if (param1 == 'not_dept_finishing_on_roll') {
                idList = this.deptAttnData[1].finishing.roll;
            } else if (param1 == 'not_dept_finishing_present') {
                idList = this.deptAttnData[1].finishing.present;
            } else if (param1 == 'not_dept_others_on_roll') {
                idList = this.deptAttnData[1].others.roll;
            } else if (param1 == 'not_dept_others_present') {
                idList = this.deptAttnData[1].others.present;
            } else if (param1 == 'dept_cutting_on_roll_total') {
                idList = this.deptAttnData[0].cutting.roll.concat(this.deptAttnData[1].cutting.roll);
            } else if (param1 == 'dept_cutting_present_total') {
                idList = this.deptAttnData[0].cutting.present.concat(this.deptAttnData[1].cutting.present);
            } else if (param1 == 'dept_sewing_on_roll_total') {
                idList = this.deptAttnData[0].sewing.roll.concat(this.deptAttnData[1].sewing.roll);
            } else if (param1 == 'dept_sewing_present_total') {
                idList = this.deptAttnData[0].sewing.present.concat(this.deptAttnData[1].sewing.present);
            } else if (param1 == 'dept_finishing_on_roll_total') {
                idList = this.deptAttnData[0].finishing.roll.concat(this.deptAttnData[1].finishing.roll);
            } else if (param1 == 'dept_finishing_present_total') {
                idList = this.deptAttnData[0].finishing.present.concat(this.deptAttnData[1].finishing.present);
            } else if (param1 == 'dept_others_on_roll_total') {
                idList = this.deptAttnData[0].others.roll.concat(this.deptAttnData[1].others.roll);
            } else if (param1 == 'dept_others_present_total') {
                idList = this.deptAttnData[0].others.present.concat(this.deptAttnData[1].others.present);
            } else if (param1 == 'dept_ot_cutting') {
                idList = this.otData[0].cutting.present;
            } else if (param1 == 'dept_ot_sewing') {
                idList = this.otData[0].sewing.present;
            } else if (param1 == 'dept_ot_finishing') {
                idList = this.otData[0].finishing.present;
            } else if (param1 == 'dept_ot_others') {
                idList = this.otData[0].others.present;
            } else if (param1 == 'dept_ot_total') {
                const cuttingPresent = this.otData[0].cutting.present;
                const sewingPresent = this.otData[0].sewing.present;
                const finishingPresent = this.otData[0].finishing.present;
                const othersPresent = this.otData[0].others.present;
                const mergedArray = [...cuttingPresent, ...sewingPresent, ...finishingPresent, ...othersPresent];
                idList = mergedArray;
            }
            if(idList.length > 0) {
                this.showFloorWiseModal = true;
                this.getFloorWiseEmp(idList, date1);
                makeProductionDashboardTablesResponsive();
            }

        },
        getFloorWiseEmp(idList) {
            this.showFloorWiseModalLoading = true;
            axios.post('/production/getFloorWiseEmp', {
                params: {
                    idList: idList,
                }
            })
            .then(response => {
                this.floorWiseModalData = response.data;
                this.showFloorWiseModalLoading = false;
            })
            .catch(error => {
                if (error && error.response && error.response.data && error.response.data.message) {
                    $.notify(error.response.data.message, 'error')
                }
                this.showFloorWiseModalLoading = false;
            })
            .finally(() => {
                this.showFloorWiseModalLoading = false;
                makeProductionDashboardTablesResponsive();
            });

        },
        tableDetails(param1, date1) {
            this.showFloorWiseModalLoading = false;
            if(param1.length > 0){
                this.showAttnModal = true;
                this.getAttnDetails(param1, date1);
                makeProductionDashboardTablesResponsive();
            }

        },
        getAttnDetails(idList, date1) {
            this.modalLoading = true;
            axios.post('/production/attnSummary', {
                params: {
                    idList: idList,
                    unit: this.selectedUnit,
                    date: date1
                }
            })
            .then(response => {
                this.attnModalData = response.data;
                this.modalLoading = false;
            })
            .catch(error => {
                if (error && error.response && error.response.data && error.response.data.message) {
                    $.notify(error.response.data.message, 'error')
                }
                this.modalLoading = false;
            })
            .finally(() => {
                this.loading = false;
                this.firstLoading = false;
                this.secondLoading = false;
                this.modalLoading = false;
                makeProductionDashboardTablesResponsive();
            });

        },
        calculateAbsentPercentageTotal(data) {
            const total = data.t;
            const absent = data.a;
            if (total === 0) {
                return 'N/A';
            } else {
                return ((absent / total) * 100).toFixed(2) + '%';
            }
        },
        sumOfColumn(columnName) {
            if (this.buyerWiseProductionData && this.buyerWiseProductionData.length > 0) {
                return this.buyerWiseProductionData.reduce((total, item) => {
                    return total + (parseInt(item[columnName]) || 0);
                }, 0);
            }
            return 0;
        },
        handleUnitChange(e) {
            e.preventDefault();
            this.dailyProductionReport();
            this.getBasedOnProductionMonthData();
             this.loadEffData();
             this.loadSewingHourlyProdData();
            // this.getBasedOnShipmentDateData();
            this.getDailyProductionTargets();
            this.getfloorEffData();
            this.shipmentTargetAcieveData('week');
            this.shipmentTargetAcieveData('month');
            this.loadHr();
            this.loadAbsent();
            //this.getWeeklyData();
            // this.getMonthlyData();
            // this.getDailyEfficiency();
            // this.getMonthlyEfficiency();
            // this.getManpowerData();
            // this.getDeptAttnData();
            // this.getOTData();
        },
        handleWeekChange(e) {
            e.preventDefault();
            if (!this.weeklyDate) return;

            const [year, weekStr] = this.weeklyDate.split('-W');
            const week = parseInt(weekStr);

            // Get ISO Monday of the selected week
            const base = new Date(year, 0, 1 + (week - 1) * 7);
            const day = base.getDay();
            const monday = new Date(base);
            if (day <= 4) {
                monday.setDate(base.getDate() - day + 1);
            } else {
                monday.setDate(base.getDate() + 8 - day);
            }

            // Custom week: Saturday to Friday
            const saturday = new Date(monday);
            saturday.setDate(monday.getDate() - 2);

            const friday = new Date(saturday);
            friday.setDate(saturday.getDate() + 6);

            // Formatters
            const formatDate = (d) =>
                d.toLocaleDateString('en-US', {
                weekday: 'long',
                month: 'long',
                day: 'numeric'
                });

            const shortFormat = (d) =>
                d.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
                });

            this.weekLabel = `Week ${week}, ${year}`;
            this.weekRange = `${formatDate(saturday)} – ${formatDate(friday)}`;

            // Optional: store start and end dates
            this.weekStartDate = saturday.toISOString().split('T')[0]; // YYYY-MM-DD
            this.weekEndDate = friday.toISOString().split('T')[0];
            this.getWeeklyData();
        },

        formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        getMonthName() {
            const currentDate = new Date();
            const options = { month: 'long' };
            return `${currentDate.toLocaleDateString()} - ${currentDate.toLocaleString('default', options)}`;
        },
        getTotalOtHour() {
            const total = this.otData[0].cutting.ot_hour + this.otData[0].sewing.ot_hour + this.otData[0].finishing.ot_hour + this.otData[0].others.ot_hour;
            return total > 0 ? total.toFixed(2) : 0;
        },
        getDeptAttnData() {
            this.deptAttnLoading = true;
            axios.get('/production/dept-attn-data', {
                params: {
                    unit_id: this.selectedUnit,
                    production_date: this.dailyDateDept
                }
            })
            .then(response => {
                this.deptAttnData = response.data;
                this.barChartDataAttnDept[0].dept = response.data[0].cutting.count + response.data[1].cutting.count;
                this.barChartDataAttnDept[1].dept = response.data[0].sewing.count + response.data[1].sewing.count;
                this.barChartDataAttnDept[2].dept = response.data[0].finishing.count + response.data[1].finishing.count;
                this.barChartDataAttnDept[3].dept = response.data[0].others.count + response.data[1].others.count;

                this.barChartDataAttnDept[0].roll = response.data[0].cutting.on_roll + response.data[1].cutting.on_roll;
                this.barChartDataAttnDept[1].roll = response.data[0].sewing.on_roll + response.data[1].sewing.on_roll;
                this.barChartDataAttnDept[2].roll = response.data[0].finishing.on_roll + response.data[1].finishing.on_roll;
                this.barChartDataAttnDept[3].roll = response.data[0].others.on_roll + response.data[1].others.on_roll;
                this.barChartAttnDept(this.barChartDataAttnDept);
                this.deptAttnLoading = false;
            })
            .catch(error => {
                console.error('API error:', error);
                this.deptAttnLoading = false;
            });
        },
        getOTData() {
            this.deptAttnOTLoading = true;
            axios.get('/production/dept-ot-data', {
                params: {
                    unit_id: this.selectedUnit,
                    production_date: this.dailyDateOT
                }
            })
            .then(response => {
                this.otData = response.data;
                this.deptAttnOTLoading = false;
            })
            .catch(error => {
                console.error('API error:', error);
                this.deptAttnOTLoading = false;
            });
        },
        calculateTotalAbsentEmployees(manpowerData) {
            const otAbsent = manpowerData.total_emp[0] - manpowerData.total_present[0];
            const nonOtAbsent = manpowerData.total_emp[1] - manpowerData.total_present[1];
            if (isNaN(otAbsent) || isNaN(nonOtAbsent)) {
                return 0;
            } else {
                return otAbsent + nonOtAbsent;
            }
        },
        calculateAbsentPercentage(data) {
            const total = data.t.count;
            const absent = data.a.count;
            if (total === 0) {
                return 'N/A';
            } else {
                return ((absent / total) * 100).toFixed(2) + '%';
            }
        },
        getManpowerData() {
            this.manPLoading = true;
            axios.get('/production/daily-manpower-data', {
                params: {
                    unit_id: this.selectedUnit,
                    production_date: this.dailyDateMp
                }
            })
            .then(response => {
                this.manpowerData = response.data;
                this.barChartDataAttn[0].value = 0;
                this.barChartDataAttn[1].value = response.data[0].t.count + response.data[1].t.count;
                this.barChartDataAttn[2].value = response.data[0].p.count + response.data[1].p.count;
                this.barChartDataAttn[3].value = response.data[0].l.count + response.data[1].l.count;
                this.barChartDataAttn[4].value = response.data[0].h.count + response.data[1].h.count;
                this.barChartDataAttn[5].value = response.data[0].a.count + response.data[1].a.count;
                this.barChartDataAttn[6].value = this.calculateAbsentPercentage({ t: response.data[0].t.count + response.data[1].t.count, a: response.data[0].a.count + response.data[1].a.count });
                this.barChartAttn(this.barChartDataAttn);
                this.manPLoading = false;
                if((response.data[0].t.count + response.data[1].t.count) == (response.data[0].se.count + response.data[1].se.count)){
                    this.shiftCheck = false;
                }else{
                    this.shiftCheck = true;
                }
            })
            .catch(error => {
                console.error('API error:', error);
                this.manPLoading = false;
            });
        },
        getMonthlyEfficiency() {
            this.fourthLoading = true;
            axios.get('/production/monthly-efficiency-data', {
                params: {
                    unit_id: this.selectedUnit,
                    selectedMonth: this.monthlyDate
                }
            })
            .then(response => {
                this.monthlyEffidata = response.data;
                if (!Array.isArray(this.lineChartDataMonthlyEffi)) {
                    this.lineChartDataMonthlyEffi = [];
                }
                while (this.lineChartDataMonthlyEffi.length < response.data.length) {
                    this.lineChartDataMonthlyEffi.push({});
                }
                // response.data.forEach((dataPoint, index) => {
                //     this.lineChartDataMonthlyEffi[index].target = dataPoint.target || "0";
                //     this.lineChartDataMonthlyEffi[index].achieved = dataPoint.efficiency || "0";
                // });
                this.lineChartDataMonthlyEffi = response.data;
                this.lineChartMonthlyEffi(this.lineChartDataMonthlyEffi);
                this.fourthLoading = false;
            })
            .catch(error => {
                console.error('API error:', error);
                this.fourthLoading = false;
            });
        },
        getDailyEfficiency() {
            this.thirdLoading = true;
            axios.get('/production/daily-efficiency-data', {
                params: {
                    unit_id: this.selectedUnit,
                    production_date: this.dailyDate
                }
            })
            .then(response => {
                let outPut = response.data.value ? Object.values(response.data.value) : [];
                this.efficiencyData = outPut;
                this.efficiencyPieChartData[1].value = response.data.target || 0;
                this.efficiencyPieChartData[0].value = response.data.achieved || 0;
                this.EfficiencyPieChart(this.efficiencyPieChartData);
                this.thirdLoading = false;
            })
            .catch(error => {
                console.error('API error:', error);
                this.thirdLoading = false;
            });
        },
        getOrdinal(n) {
            const s = ["th", "st", "nd", "rd"],
                    v = n % 100;
            return n + (s[(v - 20) % 10] || s[v] || s[0]);
        },
        lineChartMonthlyEffi(line_chart_data_effi) {
            const lineChartDataEffi = line_chart_data_effi.filter(item => parseFloat(item.target) > 0);
            const chartContainer = this.$refs.lineChartMonthlyEffi;
            const chart = echarts.init(chartContainer);
            const month = moment(this.monthlyDate).format('MMM');
            const options = {
                grid: {
                    top:'3%',
                    bottom: '20%',
                    left:"0",
                    right:"0"
                },
                xAxis: {
                    type: 'category',
                    data: lineChartDataEffi.map(item => item.chart_date),

                    // lineChartDataEffi.map(item => moment(parseInt(item.floor)).format()),
                    axisLabel: {
                        interval: 0,
                        rotate: 0,
                        hideOverlap: true
                    },
                    //  splitLine: { show: false },
                    // axisLabel: { show: false },
                    // axisTick: { show: false },
                    // axisLine: { show: false }
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        interval: 0,
                        formatter: function (value) {
                            return value.toFixed(0);
                        }
                    },
                    //  splitLine: { show: false },
                    //  axisLabel: { show: false },
                },
                legend: {
                    data: ['Plan', 'Achieved'],
                    left: 'center',
                    top: 'bottom',
                },
                series: [
                    {
                        name: 'Plan',
                        type: 'line',
                        data: lineChartDataEffi.map(item => item.target),
                        itemStyle: {
                            color: '#0796a6',
                        },
                        label: {
                            show: true,
                            position: 'top',
                            color: '#0796a6',
                            // backgroundColor: '#fff',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                        },
                        barWidth: 14,
                    },
                    {
                        name: 'Achieved',
                        type: 'bar',
                        data: lineChartDataEffi.map(item => item.achieved),
                        itemStyle: {
                            color: '#f27e53',
                        },
                        label: {
                            show: true,
                             position: 'inside',
                            color: '#fff',
                            rotate: 90,             // rotate text 90 degrees
                            align: 'center',        // horizontal center
                            verticalAlign: 'middle',// vertical center
                            fontSize: 12,
                            // offset: [0, -14],
                        },
                    },
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },
                        option: {
                            xAxis: {
                                axisLabel: {
                                    fontSize: 10, // Adjust font size for smaller screens
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        color: '#444',
                                        offset: [0, -7],
                                    },
                                },
                            ],
                        },
                    },
                ],
            };
            chart.off('click').on('click', params => {
                this.fourthLoading = true;
                const index = line_chart_data_effi.findIndex(item => item.date === lineChartDataEffi[params.dataIndex].date);
                const selectedDate = this.monthlyEffidata[index].date;
                console.log(this.monthlyEffidata);

                this.getSummaryData(selectedDate, params.seriesName, 'efficiency');
            });
            chart.setOption(options);
        },
        lineChartMonthly(line_chart_data) {
            const chartContainer = this.$refs.lineChartMonthly;
            const chart = echarts.init(chartContainer);
            const options = {
                grid: {
                    left: 15,
                    right: 15,
                    bottom: 40
                },
                xAxis: {
                    type: 'category',
                    data: line_chart_data.map(item => item.floor),
                    axisLabel: {
                        interval: 0,
                        rotate: 0,
                        hideOverlap: true
                    },
                },
                yAxis: {
                    type: 'value',
                    position: 'right', // Display y-axis labels on the right side
                    axisLabel: {
                        interval: 0,
                        formatter: function (value) {
                            return '';
                        },
                        hideOverlap: true,
                        interval: 1000 // Adjust this value to add space between the values
                    }
                },
                legend: {
                    top: 'bottom',
                    data: ['Plan', 'Target', 'Achieved'],
                },
                series: [
                    {
                        name: 'Plan',
                        type: 'bar',
                        data: line_chart_data.map(item => item.plan),
                        itemStyle: {
                            color: this.colorPlan,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            color: this.colorPlan,
                            backgroundColor: '#fff',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            formatter: function(params) {
                                if (params.seriesName === 'Target') {
                                    return `{target|${params.value}}`;
                                } else {
                                    return params.value;
                                }
                            }
                        },
                        barWidth: 20,
                    },
                    {
                        name: 'Target',
                        type: 'line',
                        data: line_chart_data.map(item => item.target),
                        itemStyle: {
                            color: this.colorTarget,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            color: this.colorTarget,
                            backgroundColor: '#fff',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                        },
                        barWidth: 20,
                    },
                    {
                        name: 'Achieved',
                        type: 'bar',
                        data: line_chart_data.map(item => item.achieved),
                        itemStyle: {
                            color: this.colorAchieved,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            color: this.colorAchieved,
                            backgroundColor: '#fff',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                        },
                        barWidth: 20,
                    },
                ],
            };
            chart.off('click').on('click', params => {
                this.loading = true;
                const startDate = line_chart_data[params.dataIndex].date;
                this.getSummaryData(startDate, params.seriesName, 'monthlyProduction');
            });
            chart.setOption(options);
        },
        barChart(bar_chart_data) {
            const barChartData = bar_chart_data.filter(item => parseFloat(item.plan) > 0);
            const chartContainer = this.$refs.barChart;
            const chart = echarts.init(chartContainer);
            const options = {

                grid: {

                    bottom: '25%',
                    top: '20%',
                },
                xAxis: {
                    type: 'category',
                    data: barChartData.map(item => item.floor),
                    axisLabel: {
                        interval: 0,
                        rotate: 0,
                    },
                    //splitLine: { show: false },
                    // axisLabel: { show: false },
                    //axisTick: { show: false },
                    //axisLine: { show: false }
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        interval: 0,
                        formatter: function (value) {
                            return value;
                        }
                    },
                    //splitLine: { show: false }
                },
                legend: {
                    top: 'bottom',
                    data: ['Plan', 'Target', 'Achieved'],
                },
                series: [
                    {
                        name: 'Plan',
                        type: 'bar',
                        data: barChartData.map(item => item.plan),
                        itemStyle: {
                            color: this.colorPlan,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            color: this.colorPlan,
                        },
                    },
                    {
                        name: 'Target',
                        type: 'bar',
                        data: barChartData.map(item => item.target),
                        itemStyle: {
                            color: this.colorTarget,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            color: this.colorTarget,
                        },
                    },
                    {
                        name: 'Achieved',
                        type: 'bar',
                        data: bar_chart_data.map(item => item.achieved),
                        itemStyle: {
                            color: this.colorAchieved,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            color: this.colorAchieved,
                        },
                    },
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },
                        option: {
                            xAxis: {
                                axisLabel: {
                                    rotate: 45, // Rotate labels on mobile
                                    fontSize: 10, // Adjust font size for smaller screens
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                            ],
                        },
                    },
                ],
            };
            chart.off('click').on('click', params => {
                this.secondLoading = true;
                const clickedDate = bar_chart_data[params.dataIndex].date;
                this.getSummaryData(clickedDate, params.seriesName, 'production');
            });
            chart.setOption(options);
        },
        barChartAttnDept(bar_chart_data_attn_dept) {
            const chartContainer = this.$refs.barChartAttnDept;
            const chart = echarts.init(chartContainer);
            const options = {
                grid: {
                    top: '20%',
                    bottom: "30%"
                },
                xAxis: {
                    type: 'category',
                    data: bar_chart_data_attn_dept.map(item => item.label),
                    axisLabel: {
                        interval: 0,
                        rotate: 0,
                    },
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        interval: 0,
                        formatter: function (value) {
                            return '';
                        }
                    }
                },
                legend: {
                    data: ['Roll', 'Present'],
                    top: 'bottom',
                },
                series: [
                    {
                        name: 'Roll',
                        type: 'bar',
                        data: bar_chart_data_attn_dept.map(item => item.roll),
                        itemStyle: {
                            color: this.colorTarget,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 0,
                            align: 'center',
                            offset: [0, 0],
                            color: this.colorTarget,
                            // fontSize: 12,
                        },
                        barWidth: 30,
                    },
                    {
                        name: 'Present',
                        type: 'bar',
                        data: bar_chart_data_attn_dept.map(item => item.dept),
                        itemStyle: {
                            color: this.colorAchieved,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 0,
                            align: 'center',
                            offset: [0, 0],
                            color: this.colorAchieved,
                            // fontSize: 12,
                        },
                        barWidth: 30,
                    },
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },

                        option: {
                            grid: {
                                top: '20%',
                                bottom: "50%"
                            },
                            xAxis: {
                                axisLabel: {
                                    // fontSize: 10,
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 10, // Adjust label font size
                                        rotate: 0,
                                        offset: [0, -2],
                                    },
                                    barWidth: 25,
                                },
                                {
                                    label: {
                                        fontSize: 10, // Adjust label font size
                                        rotate: 0,
                                        offset: [0, -2],
                                    },
                                    barWidth: 25,
                                },
                            ],
                        },
                    },
                ],
            };
            chart.off('click').on('click', params => {
                const name = params.name;
                const nameLow = name.toLowerCase();
                const seriesName = params.seriesName;
                const seriesNameLow = seriesName.toLowerCase();
                const otList = this.deptAttnData[0][nameLow][seriesNameLow];
                const nonOtList = this.deptAttnData[1][nameLow][seriesNameLow];
                const idList = otList.concat(nonOtList);
                if(idList.length > 0){
                    // this.showAttnModal = true;
                    this.tableDetailsTotal('first_attn', idList)
                }
            });
            chart.setOption(options);
        },
        barChartAttn(bar_chart_data_attn) {
            const chartContainer = this.$refs.barChartAttn;
            const chart = echarts.init(chartContainer);
            const options = {
                grid: {
                    top: '20%',
                    bottom: '30%'
                },
                xAxis: {
                    type: 'category',
                    data: bar_chart_data_attn.map(item => item.label),
                    axisLabel: {
                        interval: 0,
                        rotate: 0,
                    },
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        interval: 0,
                        formatter: function (value) {
                            return '';
                        }
                    }
                },
                series: [
                    {
                        name: 'Attn',
                        type: 'bar',
                        data: bar_chart_data_attn.map(item => item.value),
                        itemStyle: {
                            color: function(params) {
                                const colorList = ['#c23531', '#28a745', '#61a0a8', '#d48265', '#ff7f0e', '#9467bd', '#1f77b4'];
                                return colorList[params.dataIndex];
                            }
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 0,
                            align: 'center',
                            offset: [0, 0],
                        },
                        barWidth: 20,
                    },
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },

                        option: {
                            grid: {
                                top: '20%',
                                bottom: "40%"
                            },
                            xAxis: {
                                axisLabel: {
                                    fontSize: 9, // Adjust font size for smaller screens
                                    rotate: 45,
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 10, // Adjust label font size
                                    },
                                },
                            ],
                        },
                    },
                ],

            };
            chart.off('click').on('click', params => {
                let list = [];
                if(params.name == 'On Roll'){
                    const otIds = this.manpowerData[0].t.ids;
                    const nonOtIds = this.manpowerData[1].t.ids;
                    list = otIds.concat(nonOtIds);
                } else if(params.name == 'Present') {
                    const otIds = this.manpowerData[0].p.ids;
                    const nonOtIds = this.manpowerData[1].p.ids;
                    list = otIds.concat(nonOtIds);
                } else if(params.name == 'Leave') {
                    const otIds = this.manpowerData[0].l.ids;
                    const nonOtIds = this.manpowerData[1].l.ids;
                    list = otIds.concat(nonOtIds);
                } else if(params.name == 'Absent') {
                    const otIds = this.manpowerData[0].a.ids;
                    const nonOtIds = this.manpowerData[1].a.ids;
                    list = otIds.concat(nonOtIds);
                } else if(params.name == 'Holiday') {
                    const otIds = this.manpowerData[0].h.ids;
                    const nonOtIds = this.manpowerData[1].h.ids;
                    list = otIds.concat(nonOtIds);
                }
                if(list.length > 0){
                    // this.showAttnModal = true;
                    this.tableDetailsTotal('first_attn', list);
                }
            });
            chart.setOption(options);
        },
        pieChart() {
            const chartContainer = this.$refs.pieChart;
            const chart = echarts.init(chartContainer);
            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                grid: {
                    top: '10%',  // Adjusts top margin
                    bottom: '30%', // Adjusts bottom margin to accommodate legends
                },
                legend: {
                    type: 'scroll',
                    orient: 'horizontal',
                    left: 'center',
                    top: 'bottom',
                    data: this.pieChartData.map(item => item.name),
                },
                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: '80%',
                        center: ['50%', '50%'],
                        data: this.pieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: this.formatCurrency(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => {
                                if (params.name === 'Achiv.') {
                                    const plnItem = this.pieChartData.find(item => item.name === 'Pln.' && item.value >= 0);
                                    const plnPercentage = (params.value / plnItem.value) * 100;
                                    return (plnItem.value > 0 && plnPercentage > 0) ? `${params.data.formattedValue} \n (${plnPercentage.toFixed(2)}%)` : `${params.name} : ${params.data.formattedValue}`;
                                } else if (params.name === 'Targ') {
                                    const plnItem = this.pieChartData.find(item => item.name === 'Pln.' && item.value >= 0);
                                    const plnPercentage = (params.value / plnItem.value) * 100;
                                    return (plnItem.value > 0 && plnPercentage > 0) ? `${params.data.formattedValue} \n (${plnPercentage.toFixed(2)}%)` : `${params.name} : ${params.data.formattedValue}`;
                                } else {
                                    return `${params.value}`;
                                }
                            },
                            position: 'inside',
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: [this.colorTarget, this.colorAchieved, this.colorPlan]
                    },
                ],
            };
            chart.on('click', params => {
                this.firstLoading = true;
                this.getSummaryData(this.previous_date, params.name, 'production');
                return false;
            });
            chart.setOption(options);
        },
        EfficiencyPieChart() {
            const effiChartContainer = this.$refs.EfficiencyPieChart;
            const chart = echarts.init(effiChartContainer);
            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                grid: {
                    top: '10%',  // Adjusts top margin
                    bottom: '30%', // Adjusts bottom margin to accommodate legends
                },
                legend: {
                    type: 'scroll',
                    orient: 'horizontal',
                    left: 'center',
                    top: 'bottom',
                    data: this.efficiencyPieChartData.map(item => item.name),
                },
                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: '80%',
                        center: ['50%', '50%'],
                        data: this.efficiencyPieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: this.formatCurrency(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => {
                                return `${params.value} %`;
                            },
                            position: 'inside',
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#eb9f5b', '#1e78b4']
                    },
                ],
            };
            chart.off('click').on('click', params => {
                this.thirdLoading = true;
                this.getSummaryData(this.dailyDate, params.name, 'efficiency');
            });
            chart.setOption(options);
        },
        formatCurrency(value) {
            return value;
            // return new Intl.NumberFormat('en-US', {
            //     style: 'currency',
            //     currency: 'USD',
            // }).format(value);
        },
        getCurrentWeek() {
            const today = new Date();
            const year = today.getFullYear();
            const weekNumber = this.getWeekNumber(today);
            return `${year}-W${weekNumber.toString().padStart(2, '0')}`;
        },
        getWeekNumber(date) {
            const d = new Date(date);
            d.setHours(0, 0, 0, 0);
            d.setDate(d.getDate() + 3 - (d.getDay() + 6) % 7);
            const week1 = new Date(d.getFullYear(), 0, 4);
            return 1 + Math.round(((d - week1) / 86400000 - 3 + (week1.getDay() + 6) % 7) / 7);
        },
        handleDateChange(e) {
            e.preventDefault();
            this.getDailyProductionTargets();
            // this.getDailyEfficiency();
            this.getManpowerData();
        },
        getDailyProductionTargets() {
            this.firstLoading = true;
            axios.get('/production', {
                params: {
                    dailyDate: this.previous_date,
                    unit_id: this.selectedUnit,
                    changed_date_status:'no'
                }
            })
                .then(response => {
                    this.pieChartData[0].value = response.data.target || "0";
                    this.pieChartData[1].value = response.data.achieved || "0";
                    this.pieChartData[2].value = response.data.plan || "0";
                    // this.pieChart();
                    this.modalData = response.data;
                    this.firstLoading = false;
                    this.date_wise_prod = response.data.prod_data // develop
                    this.previous_date = response.data.previousDate;
                    this.dailyDate = response.data.previousDate;
                })
                .catch(error => {
                    console.error('API error:', error);
                    this.firstLoading = false;
                });
        },
        async getfloorEffData()
        {

            const fields = {
                production_date: this.previous_date,
                unit_id: [this.selectedUnit]
            };
            this.floorEffData = {};
            await axios.get(`/ind_eng/top_sheet_data?${$.param(fields)}`)
                                    .then(res => {
                                        this.floorEffData = Object.values(res.data).map(item => {
                                             if (item.day != undefined) {
                                                item.day.data = item.day.value ? Object.values(item.day.value) : [];
                                                item.day.summary = item.day.summary;
                                                item.day.snap_total = item.day.snapshot_total;
                                            }

                                            if (item.night != undefined) {
                                                if (item.night.unit_id == 2) {
                                                    let idx = item.night.value.findIndex(v => {
                                                        return parseInt(v.floor_id) == 90;
                                                    });

                                                    if (idx != -1) {
                                                        item.night.data = Object.values(item.night.value);
                                                    } else {
                                                        item.night.data = [];
                                                    }
                                                }
                                                item.night.summary = item.night.summary;
                                                item.night.snap_total = item.night.snapshot_total;
                                            }
                                            // console.log(item)
                                            // item.data = item.value ? Object.values(item.value) : [];
                                            // item.summary = item.summary;
                                            // item.snap_total = item.snapshot_total;
                                            return item;
                                        })[0];
                                        console.log( this.floorEffData);
                                    });
        },
        async loadHr() {
            const fields = {
                report_date: this.previous_date,
                unit: [this.selectedUnit]
            }
            this.load_data.loader = true;
            await axios.get(this.url+'/production/overall-hr-data', {
                params: fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_data.data = response.data.values;
                    this.load_data.date_wise_ot = response.data.date_ot;
                    this.load_data.section_wise_ot = response.data.section_ot;
                    // this.load_data.date_wise_absent = response.data.date_absent;
                    this.loadUnitLoadWiseData();
                    setTimeout(() => {
                      this.otLineChart();
                      this.otSectionLineChart();
                    }, 1000);
                    this.load_data.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_data.loader = false;
            })
        },
        async loadAbsent() {
            const fields = {
                report_date: this.previous_date,
                unit: [this.selectedUnit]
            }
            this.load_absent_data.loader = true;
            await axios.get(this.url+'/production/overall-hr-absent-data', {
                params: fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_absent_data.date_wise_absent = response.data.data;
                    this.loadUnitAbsentLoadWiseData();
                    this.load_absent_data.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_absent_data.loader = false;
            })
        },
        async shipmentTargetAcievePoData(type,category,b_id=null)
        {
            this.shipmentTargetPoModal = true;
            this.shipmentPoData.loader = true;
            this.shipmentPoData.category = category;
            this.shipmentPoData.type = type;
            this.shipmentPoData.values = {};
            let fields = {};
            fields.unit_id = this.selectedUnit;
            fields.b_id = b_id;
            if(type === 'month')
            {
                fields.production_month = this.shipmentMonth;
            }else{
                fields.from_date = this.shipmentTargetFromDate;
                fields.to_date = this.shipmentTargettoDate;
            }

            await axios.get('/production/shipment-target-achieve-po-data', {
                params: fields
            })
            .then(response => {
                 this.shipmentPoData.values = response.data;
                 this.shipmentPoData.loader = false;
            });
        },
        async shipmentTargetAcieveData(type)
        {
            let fields = {};
            if(type === 'month')
            {
                fields.production_month = this.shipmentMonth;
                fields.unit_id = this.selectedUnit;
                this.shipmentTargetAcieveMonth.loader = true;
            }else{
                fields.unit_id = this.selectedUnit;
                fields.from_date = this.shipmentTargetFromDate;
                fields.to_date = this.shipmentTargettoDate;
                this.shipmentTargetAcieveWeek.loader = true;
            }


            await axios.get('/production/shipment-target-achieve-data', {
                params: fields
            })
            .then(response => {
                 if(type === 'month')
                {
                    this.shipmentTargetAcieveMonth.data = response.data;
                    this.shipmentTargetAcieveMonth.loader = false;
                }else{
                    this.shipmentTargetAcieveWeek.data = response.data;
                    this.shipmentTargetAcieveWeek.loader = false;
                }
            });

        },
        async dailyProductionReport()
        {
            const fields = {
                report_date: this.previous_date,
                unit: [this.selectedUnit]
            }
            this.load_prod.loader = true;
            await axios.get('/production/overall-production-data', {
                params: fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_prod.data = response.data.data.values;
                    this.loadUnitProdLoadWiseData();
                    this.load_prod.loader = false;
                    this.pageLoader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_prod.loader = false;
            })
        },

        loadUnitProdLoadWiseData() {
            const unit = [this.selectedUnit];
            if (unit.length > 0) {
                this.load_prod.summary = {};

                unit.forEach(unit => {
                    const unitData = this.load_prod.data[unit] || {};

                    Object.keys(unitData).forEach(key => {
                        const item = unitData[key];
                        if (typeof item === 'object' && item !== null && !Array.isArray(item)) {
                            if (!this.load_prod.summary[key]) {
                                this.load_prod.summary[key] = {};
                            }

                            Object.keys(item).forEach(subKey => {
                                const subItem = item[subKey];
                                if (typeof subItem === 'object' && subItem !== null && !Array.isArray(subItem)) {
                                    if (!this.load_prod.summary[key][subKey]) {
                                        this.load_prod.summary[key][subKey] = {};
                                    }

                                    Object.keys(subItem).forEach(innerKey => {
                                        const value = parseFloat(subItem[innerKey]) || 0;
                                        this.load_prod.summary[key][subKey][innerKey] =
                                            (this.load_prod.summary[key][subKey][innerKey] || 0) + value;
                                    });
                                } else {
                                    const value = parseFloat(subItem) || 0;
                                    this.load_prod.summary[key][subKey] =
                                        (this.load_prod.summary[key][subKey] || 0) + value;
                                }
                            });

                        } else {
                            const value = parseFloat(item) || 0;
                            this.load_prod.summary[key] = (this.load_prod.summary[key] || 0) + value;
                        }
                    });
                });

                if (this.load_prod.summary.mmr > 0 && unit.length > 1) {
                    this.load_prod.summary.mmr = parseFloat(this.load_prod.summary.mmr / unit.length).toFixed(2);
                }
            }
        },
        loadUnitLoadWiseData() {
             const unit = [this.selectedUnit];
            if (unit.length > 0) {

                this.load_data.summary = {};

                unit.forEach(unit => {
                    const unitData = this.load_data.data[unit] || {};

                    Object.keys(unitData).forEach(key => {
                        const item = unitData[key];
                        if (typeof item === 'object' && item !== null && !Array.isArray(item)) {
                            if (!this.load_data.summary[key]) {
                                this.load_data.summary[key] = {};
                            }

                            Object.keys(item).forEach(subKey => {
                                const subItem = item[subKey];
                                if (typeof subItem === 'object' && subItem !== null && !Array.isArray(subItem)) {
                                    if (!this.load_data.summary[key][subKey]) {
                                        this.load_data.summary[key][subKey] = {};
                                    }

                                    Object.keys(subItem).forEach(innerKey => {
                                        const value = parseFloat(subItem[innerKey]) || 0;
                                        this.load_data.summary[key][subKey][innerKey] =
                                            (this.load_data.summary[key][subKey][innerKey] || 0) + value;
                                    });
                                } else {
                                    const value = parseFloat(subItem) || 0;
                                    this.load_data.summary[key][subKey] =
                                        (this.load_data.summary[key][subKey] || 0) + value;
                                }
                            });

                        } else {
                            const value = parseFloat(item) || 0;
                            this.load_data.summary[key] = (this.load_data.summary[key] || 0) + value;
                        }
                    });
                });
                const validUnits = unit.filter(v => v !== undefined && v !== 8);
                if (this.load_data.summary.mmr > 0 && validUnits.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr / validUnits.length).toFixed(2);
                }
                if (this.load_data.summary.day_var_ot_hour > 0 && unit.length > 1) {
                    this.load_data.summary.day_var_ot_hour = parseFloat(this.load_data.summary.day_var_ot_hour / unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_var_ot_hour > 0 && unit.length > 1) {
                    this.load_data.summary.mtd_var_ot_hour = parseFloat(this.load_data.summary.mtd_var_ot_hour / unit.length).toFixed(2);
                }
                if (this.load_data.summary.day_avg_ot_achive > 0 && unit.length > 1) {
                    this.load_data.summary.day_avg_ot_achive = parseFloat(this.load_data.summary.day_avg_ot_achive / unit.length).toFixed(2);
                }
                if (this.load_data.summary.day_avg_ot_plan > 0 && unit.length > 1) {
                    this.load_data.summary.day_avg_ot_plan = parseFloat(this.load_data.summary.day_avg_ot_plan / unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_avg_ot_achive > 0 && unit.length > 1) {
                    this.load_data.summary.mtd_avg_ot_achive = parseFloat(this.load_data.summary.mtd_avg_ot_achive / unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_avg_ot_plan > 0 && unit.length > 1) {
                    this.load_data.summary.mtd_avg_ot_plan = parseFloat(this.load_data.summary.mtd_avg_ot_plan / unit.length).toFixed(2);
                }
            }
        },
        loadUnitAbsentLoadWiseData() {
            const unit = [this.selectedUnit];
            if (unit.length > 0) {

                // absent count
                this.load_absent_data.date_wise_absent_summary = {};
                Object.keys(this.load_absent_data.date_wise_absent).forEach(date => {
                  if (!this.load_absent_data.date_wise_absent_summary[date]) {
                    this.load_absent_data.date_wise_absent_summary[date] = { absent_count: 0, absent_percent: 0 };
                  }

                  unit.forEach(unit => {
                    const unitData = this.load_absent_data.date_wise_absent[date][unit] || {};
                    this.load_absent_data.date_wise_absent_summary[date].absent_count += unitData.absent_count || 0;
                    this.load_absent_data.date_wise_absent_summary[date].absent_percent += unitData.absent_percent || 0;
                  });

                  const unitCount = unit.length;
                  if (unitCount > 0) {
                    this.load_absent_data.date_wise_absent_summary[date].absent_percent = parseFloat(
                      (this.load_absent_data.date_wise_absent_summary[date].absent_percent / unitCount).toFixed(2)
                    );
                  }
                });

            }
        },
        otLineChart() {
            const unit = [this.selectedUnit];
            const otChartContainer = this.$refs.otLineChart;
            if (!otChartContainer) return;
            if (this.otChart) {
              this.otChart.dispose();
            }
            const chart = echarts.init(otChartContainer);

            this.load_data.date_wise_ot_summary = {};

            Object.keys(this.load_data.date_wise_ot).forEach(date => {
              if (!this.load_data.date_wise_ot_summary[date]) {
                this.load_data.date_wise_ot_summary[date] = { plan_avg_ot: 0, achieve_avg_ot: 0 };
              }

              unit.forEach(unit => {
                const unitData = this.load_data.date_wise_ot[date][unit] || {};
                this.load_data.date_wise_ot_summary[date].plan_avg_ot += parseFloat(unitData.plan_avg_ot) || 0;
                this.load_data.date_wise_ot_summary[date].achieve_avg_ot += parseFloat(unitData.achieve_avg_ot) || 0;
              });

              const unitCount = unit.length;
              if (unitCount > 0) {
                this.load_data.date_wise_ot_summary[date].plan_avg_ot = parseFloat(
                  (this.load_data.date_wise_ot_summary[date].plan_avg_ot / unitCount).toFixed(2)
                );
                this.load_data.date_wise_ot_summary[date].achieve_avg_ot = parseFloat(
                  (this.load_data.date_wise_ot_summary[date].achieve_avg_ot / unitCount).toFixed(2)
                );
              }
            });

            const labels = Object.keys(this.load_data.date_wise_ot_summary).sort();

            const planOtData = labels.map(date => this.load_data.date_wise_ot_summary[date].plan_avg_ot);
            const actualOtData = labels.map(date => this.load_data.date_wise_ot_summary[date].achieve_avg_ot);

            const options = {
              tooltip: {
                trigger: 'axis',
                formatter: params => {
                  let tooltip = `${params[0].axisValue}<br/>`;
                  params.forEach(item => {
                    tooltip += `${item.marker} ${item.seriesName}: ${item.data}<br/>`;
                  });
                  return tooltip;
                }
              },
              legend: {
                data: ['Planned AVG OT', 'Actual AVG OT', 'Red Alert']
              },
              grid: {
                left: '5%',
                right: '4%',
                bottom: '3%',
                containLabel: true
              },
              xAxis: {
                type: 'category',
                boundaryGap: false,
                data: labels,
                axisLabel: {
                    rotate: 60,
                    formatter: val => {
                      const [year, month, day] = val.split('-');
                      const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                      return `${monthNames[parseInt(month, 10) - 1]}-${day}`;
                    }
                }
              },
              yAxis: {
                type: 'value',
                name: 'OT AVG Value',
                min: 0,
                // max: 10,
                // interval: 1,
                nameTextStyle: {
                    padding: [0, 0, 0, 10] // [top, right, bottom, left]
                }
              },
              series: [
                {
                    name: 'Planned AVG OT',
                    type: 'line',
                    data: planOtData,
                    smooth: true,
                    lineStyle: { color: '#2196F3' },
                    itemStyle: { color: '#2196F3' }
                },
                {
                    name: 'Actual AVG OT',
                    type: 'line',
                    data: actualOtData,
                    smooth: true,
                    lineStyle: { color: '#4CAF50' },
                    itemStyle: { color: '#4CAF50' },
                    markLine: {
                    silent: false,
                    symbol: 'none',
                    data: [
                      {
                        yAxis: 4,
                        lineStyle: {
                          color: 'red',
                          type: 'dashed',
                          width: 2
                        },
                        label: {
                          formatter: 'Varier 4',
                          position: 'end',
                          color: 'red',
                          fontWeight: 'bold'
                        }
                      }
                    ]
                  }
                },
                {
                    name: 'Red Alert',
                    type: 'line',
                    data: new Array(labels.length).fill(4),  // constant value
                    lineStyle: {
                      color: 'red',
                      type: 'dashed',
                      width: 2
                    },
                    itemStyle: { color: 'red' },
                    symbol: 'none',
                    // symbol: 'circle',
                    symbolSize: 1,
                    label: {
                        show: true,
                        position: 'right',
                        formatter: (params) => {
                          return params.dataIndex === labels.length - 1 ? `Varier ${params.value}` : '';
                        },
                        color: 'red',
                        fontWeight: 'bold',
                        fontSize: 10,
                        rotate: 75
                    },
                    tooltip: {
                      show: false
                    },
                    z: 1
                }
              ]
            };

            chart.setOption(options);
            this.otChart = chart;
            this.$nextTick(() => {
                chart.resize();
            });
            window.addEventListener('resize', () => chart.resize());
        },
        otSectionLineChart() {
            const unit = [this.selectedUnit];
            const otSectionChartContainer = this.$refs.otSectionLineChart;
            if (!otSectionChartContainer) return;
            if (this.otSectionChart) {
              this.otSectionChart.dispose();
            }
            const chart = echarts.init(otSectionChartContainer);

            this.load_data.section_wise_ot_summary = {};

            Object.keys(this.load_data.section_wise_ot).forEach(section => {
              if (!this.load_data.section_wise_ot_summary[section]) {
                this.load_data.section_wise_ot_summary[section] = { plan_ot_hour: 0, achive_ot_hour: 0 };
              }

              unit.forEach(unit => {
                const unitData = this.load_data.section_wise_ot[section][unit] || {};
                this.load_data.section_wise_ot_summary[section].plan_ot_hour += parseFloat(unitData.plan_ot_hour) || 0;
                this.load_data.section_wise_ot_summary[section].achive_ot_hour += parseFloat(unitData.achive_ot_hour) || 0;
              });

              const unitCount = unit.length;
              if (unitCount > 0) {
                this.load_data.section_wise_ot_summary[section].plan_ot_hour = parseFloat(
                  (this.load_data.section_wise_ot_summary[section].plan_ot_hour / unitCount).toFixed(2)
                );
                this.load_data.section_wise_ot_summary[section].achive_ot_hour = parseFloat(
                  (this.load_data.section_wise_ot_summary[section].achive_ot_hour / unitCount).toFixed(2)
                );
              }
            });

            const labels = Object.keys(this.load_data.section_wise_ot_summary).sort();

            const planOtData = labels.map(section => this.load_data.section_wise_ot_summary[section].plan_ot_hour);
            const actualOtData = labels.map(section => this.load_data.section_wise_ot_summary[section].achive_ot_hour);

            const options = {
              tooltip: {
                trigger: 'axis',
                formatter: params => {
                  let tooltip = `${params[0].axisValue}<br/>`;
                  params.forEach(item => {
                    tooltip += `${item.marker} ${item.seriesName}: ${item.data}<br/>`;
                  });
                  return tooltip;
                }
              },
              legend: {
                data: ['Planned OT', 'Actual OT', 'Red Alert']
              },
              grid: {
                left: '8%',
                right: '4%',
                bottom: '3%',
                containLabel: true
              },
              xAxis: {
                type: 'category',
                boundaryGap: false,
                data: labels,
                axisLabel: {
                    rotate: 60,
                }
              },
              yAxis: {
                type: 'value',
                name: 'OT Value',
                min: 0,
                // interval: 1,
                nameTextStyle: {
                    padding: [10, 10, 10, 10] // [top, right, bottom, left]
                }
              },
              series: [
                {
                    name: 'Planned OT',
                    type: 'bar',
                    data: planOtData,
                    smooth: true,
                    barWidth: 5,
                    lineStyle: { color: '#2196F3' },
                    itemStyle: { color: '#2196F3' }
                },
                {
                    name: 'Actual OT',
                    type: 'bar',
                    data: actualOtData,
                    smooth: true,
                    barWidth: 5,
                    lineStyle: { color: '#4CAF50' },
                    itemStyle: { color: '#4CAF50' }
                },
                {
                    name: 'Red Alert',
                    type: 'line',
                    data: new Array(labels.length).fill(4),  // constant value
                    lineStyle: {
                      color: 'red',
                      type: 'dashed',
                      width: 2
                    },
                    itemStyle: { color: 'red' },
                    symbol: 'none',
                    // symbol: 'circle',
                    symbolSize: 1,
                    label: {
                        show: true,
                        // position: 'end',
                        // formatter: 'Varier 4',
                        position: 'right',
                        formatter: (params) => {
                          return params.dataIndex === labels.length - 1 ? `Varier ${params.value}` : '';
                        },
                        color: 'red',
                        fontWeight: 'bold',
                        fontSize: 10,
                        rotate: 75
                    },
                    tooltip: {
                      show: false
                    },
                    z: 1
                }
              ]
            };

            chart.setOption(options);
            this.otSectionChart = chart;
            this.$nextTick(() => {
                chart.resize();
            });
            window.addEventListener('resize', () => chart.resize());
        },
        async loadEffData() {
            const fields = {
                report_date: this.previous_date,
                unit: [this.selectedUnit]
            }
            this.eff_data.loader = true;
            await axios.get('/production/overall-eff-data', {
                params: fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.eff_data.data = response.data.data.summary;
                    this.eff_data.date_wise_data = response.data.data.date_wise;
                    this.loadUnitEffWiseData();
                    this.eff_data.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.eff_data.loader = false;
            })
        },
        async loadSewingHourlyProdData() {
            this.sewing_data.loading = true;
            let data = {
                new: true,
                production_date: this.hourly_date,
                unit_id: this.selectedUnit,
                floor_id: 'all',
                opr_id: 2,
                shift: this.shift
            };
            axios
            .post(this.url + "/production-tracking/hourly-production-status", data)
                .then((response) => {
                    if(response.data.type == 'success') {
                        this.sewing_data.hour_head = response.data.hour_head;
                        this.sewing_data.lines = response.data.lines;
                        this.sewing_data.floors = response.data.floors;
                        this.sewing_data.summary = response.data.summary;
                        this.sewing_data.largest_nth_hour = response.data.largest_nth_hour;
                        this.sewing_data.data = response.data.value;
                        this.sewing_data.loading = false;
                        this.loadFinishingHourlyProdData();
                    }
                })
                .catch((error) => {
                    console.log(error)
                });
        },
        async loadFinishingHourlyProdData() {
            this.finishing_data.loading = true;
            let data = {
                new: true,
                production_date: this.hourly_date,
                unit_id: this.selectedUnit,
                floor_id: 'all',
                opr_id: 3,
                shift: this.shift
            };
            axios
            .post(this.url + "/production-tracking/hourly-production-status", data)
                .then((response) => {
                    if(response.data.type == 'success') {
                        this.finishing_data.hour_head = response.data.hour_head;
                        this.finishing_data.lines = response.data.lines;
                        this.finishing_data.floors = response.data.floors;
                        this.finishing_data.summary = response.data.summary;
                        this.finishing_data.largest_nth_hour = response.data.largest_nth_hour;
                        this.finishing_data.data = response.data.value;
                        this.finishing_data.loading = false;
                    }
                })
                .catch((error) => {
                    console.log(error)
                });
        },
        headName(nthHr) {
            let key = '';
            if(nthHr > 0){
                key = nthHr == 1 ? 'st' : nthHr == 2 ? 'nd' : nthHr == 3? 'rd' : 'th';
            }
            return nthHr+key;
        },
        loadUnitEffWiseData() {
             const units = [this.selectedUnit];
            if (units.length > 0) {
                this.eff_data.summary = {};
                units.forEach(unit => {
                    let unitData = this.eff_data.data[unit] || {};  // Default to an empty object if data is missing
                    Object.keys(unitData).forEach((key) => {
                        if (!this.eff_data.summary[key]) {
                            this.eff_data.summary[key] = 0;
                        }

                        this.eff_data.summary[key] += (unitData[key]);
                    });
                });
                if(this.eff_data.summary.daily_plan_eff > 0 && units.length > 1) {
                    this.eff_data.summary.daily_plan_eff = (this.eff_data.summary.daily_plan_eff/units.length);
                }
                if(this.eff_data.summary.mtd_plan_eff > 0 && units.length > 1) {
                    this.eff_data.summary.mtd_plan_eff = (this.eff_data.summary.mtd_plan_eff/units.length);
                }
                if(this.eff_data.summary.daily_actual_eff > 0 && units.length > 1) {
                    this.eff_data.summary.daily_actual_eff = (this.eff_data.summary.daily_actual_eff/units.length);
                }
                if(this.eff_data.summary.mtd_actual_eff > 0 && units.length > 1) {
                    this.eff_data.summary.mtd_actual_eff = (this.eff_data.summary.mtd_actual_eff/units.length);
                }
                if(this.eff_data.summary.daily_avg_man_hrs > 0 && units.length > 1) {
                    this.eff_data.summary.daily_avg_man_hrs = parseFloat(this.eff_data.summary.daily_avg_man_hrs/units.length).toFixed(2);
                }
                if(this.eff_data.summary.mtd_avg_man_hrs > 0 && units.length > 1) {
                    this.eff_data.summary.mtd_avg_man_hrs = parseFloat(this.eff_data.summary.mtd_avg_man_hrs/units.length).toFixed(2);
                }
                if(this.eff_data.summary.daily_avg_w_h > 0 && units.length > 1) {
                    this.eff_data.summary.daily_avg_w_h = parseFloat(this.eff_data.summary.daily_avg_w_h/units.length).toFixed(2);
                }
                if(this.eff_data.summary.mtd_avg_w_h > 0 && units.length > 1) {
                    this.eff_data.summary.mtd_avg_w_h = parseFloat(this.eff_data.summary.mtd_avg_w_h/units.length).toFixed(2);
                }

                this.efficiencyLineChart();
            }
        },
        efficiencyLineChart() {
            const units = [this.selectedUnit];
            const effiChartContainer = this.$refs.EfficiencyLineChart;
            if (!effiChartContainer) return;

            const chart = echarts.init(effiChartContainer);

            this.eff_data.date_wise_summary = {};

            Object.keys(this.eff_data.date_wise_data).forEach(date => {
                if (!this.eff_data.date_wise_summary[date]) {
                    this.eff_data.date_wise_summary[date] = {
                        plan_eff: 0,
                        actual_eff: 0,
                    };
                }

                units.forEach(unit => {
                    const unitData = this.eff_data.date_wise_data[date][unit] || {};
                    this.eff_data.date_wise_summary[date].plan_eff += unitData.plan_eff || 0;
                    this.eff_data.date_wise_summary[date].actual_eff += unitData.actual_eff || 0;
                });

                const unitCount = units.length;
                if (unitCount > 0) {
                    this.eff_data.date_wise_summary[date].plan_eff = parseFloat(
                        (this.eff_data.date_wise_summary[date].plan_eff / unitCount).toFixed(2)
                    );
                    this.eff_data.date_wise_summary[date].actual_eff = parseFloat(
                        (this.eff_data.date_wise_summary[date].actual_eff / unitCount).toFixed(2)
                    );
                }
            });

            const labels = Object.keys(this.eff_data.date_wise_summary).sort();

            const actualData = labels.map(date => this.eff_data.date_wise_summary[date].actual_eff);
            const planData = labels.map(date => this.eff_data.date_wise_summary[date].plan_eff);

            const options = {
              tooltip: {
                trigger: 'axis',
                formatter: params => {
                  let tooltip = `${params[0].axisValue}<br/>`;
                  params.forEach(item => {
                    tooltip += `${item.marker} ${item.seriesName}: ${item.data}%<br/>`;
                  });
                  return tooltip;
                }
              },
              legend: {
                data: ['Actual Efficiency', 'Planned Efficiency']
              },
              grid: {
                left: '3%',
                right: '12%',
                bottom: '3%',
                containLabel: true
              },
              xAxis: {
                type: 'category',
                boundaryGap: false,
                data: labels,
                axisLabel: {
                  rotate: 60,
                  formatter: val => val.split('-')[2]
                }
              },
              yAxis: {
                type: 'value',
                name: 'Efficiency %',
                min: 0,
                max: 100
              },
              series: [
                {
                  name: 'Actual Efficiency',
                  type: 'line',
                  data: actualData,
                  smooth: true,
                  lineStyle: { color: '#4CAF50' },
                  markLine: {
                    silent: false,
                    symbol: 'none',
                    data: [
                      {
                        yAxis: 80,
                        lineStyle: {
                          color: 'red',
                          type: 'dashed',
                          width: 2
                        },
                        label: {
                          formatter: 'Target 80%',
                          position: 'end',
                          color: 'red',
                          fontWeight: 'bold'
                        }
                      }
                    ]
                  }
                },
                {
                  name: 'Planned Efficiency',
                  type: 'line',
                  data: planData,
                  smooth: true,
                  lineStyle: { color: '#2196F3' }
                }
              ]
            };

            chart.setOption(options);
            this.effiChart = chart;

            window.addEventListener('resize', () => chart.resize());
        },
        getWeeklyData() {
            this.secondLoading = true;
            axios.get('/production/weekly-target-data', {
                params: {
                    weeklyDate: this.weeklyDate,
                    unit_id: this.selectedUnit
                }
            })
            .then(response => {
                this.barChart(response.data.weeklyData);
                this.secondLoading = false;
            })
            .catch(error => {
                console.error('API error:', error);
                this.secondLoading = false;
            });
        },
        getMonthlyData() {
            this.loading = true;
            axios.get('/production/monthly-target-data', {
                params: {
                    selectedMonth: this.monthlyDate,
                    unit_id: this.selectedUnit
                }
            })
            .then(response => {
                // this.lineChartMonthly(response.data.monthlyData);
                this.buyerWiseProductionData = response.data.monthlyProd;
                this.loading = false;
            })
            .catch(error => {
                console.error('API error:', error);
                this.loading = false;
            });
        },
        getSummaryData(param1, param2, summaryType) {
            if(summaryType == 'efficiency'){
                axios.get('/production/daily-efficiency-data', {
                    params: {
                        unit_id: this.selectedUnit,
                        production_date: param1
                    }
                })
                .then(response => {
                    let outPut = response.data.value ? Object.values(response.data.value) : [];
                    this.efficiencyData = outPut;
                    this.efficiencyPieChartData[1].value = response.data.target || 0;
                    this.efficiencyPieChartData[0].value = response.data.achieved || 0;
                    this.fourthLoading = false;
                    this.thirdLoading = false;
                    this.showEffiModal = true;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            } else {
                this.showModal = false;
                axios.get('/production/modalSummary', {
                    params: {
                        dailyDate: param1,
                        paramName: param2,
                        unit_id: this.selectedUnit,
                        summaryType: summaryType
                    }
                })
                .then(response => {
                    this.modalData = response.data.summaryDetails;
                    this.totalProdQty = response.data.totalQty;
                    this.modalLoading = false;
                    this.modalTitle = param2;
                    this.showModal = true;
                })
                .catch(error => {
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error')
                    }
                    this.modalLoading = false;
                })
                .finally(() => {
                    this.loading = false;
                    this.firstLoading = false;
                    this.secondLoading = false;
                    this.thirdLoading = false;
                    this.fourthLoading = false;
                    makeProductionDashboardTablesResponsive();
                });
            }

        },
        getBuyerWeeklyData(type) {
            this.buyerModalLoading = true;
            this.buyerWeeklyData   = [];
            this.buyerWeeklyModal = true;
            this.buyerWeeklyModalType = type;
            axios.get('/production/buyer-wise-weekly-production-data', {
                params: {
                    unit_id: this.selectedUnit,
                    type:type
                }
            }).then(response => {
                this.buyerWeeklyData   = response.data;
                this.buyerModalLoading = false;
                makeProductionDashboardTablesResponsive();
            }).catch(error => {
                console.error('API error:', error);
                this.buyerModalLoading = false;
            });

        },
        getBasedOnProductionMonthData() {
            if(this.production_month && this.selectedUnit)
            {
                this.basedOnProductionLoader = true;
                this.basedOnProductionMonthData   = [];
                axios.get('/production/production-month-wise-buyer-production-data', {
                    params: {
                        unit_id: this.selectedUnit,
                        production_month:this.production_month
                    }
                }).then(response => {
                    this.basedOnProductionMonthData   = response.data;
                    this.basedOnProductionLoader = false;
                }).catch(error => {
                    console.error('API error:', error);
                    this.basedOnProductionLoader = false;
                });
            }
        },
        getProductionMonthWiseWeeklyData(type)
        {
            this.productionDetailsModalLoader = true;
            this.productionMonthWeeklyDetails   = [];
            this.productionMonthWeeklyDetailsModal = true;
            this.productionMonthWeeklyDetailsType = type;
            axios.get('/production/production-month-wise-weekly-data', {
                params: {
                    unit_id: this.selectedUnit,
                    type:type
                }
            }).then(response => {
                this.productionMonthWeeklyDetails   = response.data;
                this.productionDetailsModalLoader = false;
                makeProductionDashboardTablesResponsive();
            }).catch(error => {
                console.error('API error:', error);
                this.productionDetailsModalLoader = false;
            });

        },
        getBasedOnShipmentDateData() {
            if(this.shipmentFromDate && this.shipmentToDate && this.selectedUnit)
            {
                this.basedOnShipmentLoader = true;
                this.basedOnShipmentDateData   = [];
                axios.get('/production/shipment-date-wise-buyer-production-data', {
                    params: {
                        unit_id: this.selectedUnit,
                        from_date:this.shipmentFromDate,
                        to_date:this.shipmentToDate,
                    }
                }).then(response => {
                    this.basedOnShipmentDateData   = response.data;
                    this.basedOnShipmentLoader = false;
                }).catch(error => {
                    console.error('API error:', error);
                    this.basedOnShipmentLoader = false;
                });
            }
        },
        getProductionReportDetails(type,opr_id,b_id = 0)
        {
            let search_data = {};
            if(type == 1 || type == 3)
            {
                if(this.production_month && this.selectedUnit)
                {
                    search_data = {
                        unit_id: this.selectedUnit,
                        production_month:this.production_month,
                        type:type,
                        opr_id:opr_id,
                        b_id:b_id
                    };
                }
            }else{
                if(this.shipmentFromDate && this.shipmentToDate && this.selectedUnit)
                {
                    search_data = {
                        unit_id: this.selectedUnit,
                        from_date:this.shipmentFromDate,
                        to_date:this.shipmentToDate,
                        type:type,
                        opr_id:opr_id,
                        b_id:b_id
                    };
                }
            }

            if(JSON.stringify(search_data) !== '{}')
            {
                this.productionDetailsType = type;
                this.productionDetailsModalLoader = true;
                this.productionDetailsModal = true;
                this.productionDetailsData =[];
                axios.get('/production/production-details-data', {
                    params: search_data
                }).then(response => {
                    this.productionDetailsData   = response.data;
                    this.productionDetailsModalLoader = false;
                    makeProductionDashboardTablesResponsive();
                }).catch(error => {
                    console.error('API error:', error);
                    this.productionDetailsModalLoader = false;
                });
            }

        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        dateFormat(value)
        {
            return moment(value).format('DD-MMM-YYYY');
        },
        excelDownload(section) {
            var myBlob =  new Blob( [$(`#${section}`).html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = `${section}.xls`;
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        dayEffVarianceCheck(value)
        {
           return parseFloat(value.daily_plan_eff)-parseFloat(value.daily_actual_eff);
        },
        async otHourDetails(type) {
            $("#otDetailsModal").modal('show');
            this.ot_result.loader = true;
            const fields = {
                report_date: this.previous_date,
                unit: [this.selectedUnit]
            }
            let data = {
                type: type,
                fields: fields
            };
            await axios.get(this.url+'/production/overall-ot-details-report', {
                params: data
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.ot_result.data = response.data.values;
                    this.ot_result.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_prod.loader = false;
            })
        }
    },

    computed:{
        dailyProductionData()
        {
            let detailsData = JSON.parse(JSON.stringify(this.dailyProductionDetails.get));
            console.log(detailsData);
            if(detailsData.length > 0)
            {
                return  Object.values(detailsData).filter(order => {
                    const matchesOrderFields = (
                    (!this.po_search.b_name || order.b_shortname.includes(this.po_search.b_name)) &&
                    (!this.po_search.style_no || order.stl_no.includes(this.po_search.style_no)) &&
                    (!this.po_search.order_no || order.order_code.includes(this.po_search.order_no)) &&
                    (!this.po_search.po_no || order.po_no.includes(this.po_search.po_no)) &&
                    (!this.po_search.clr_name || order.clr_name.includes(this.po_search.clr_name)) &&
                    (!this.po_search.po_from_ex_fty || new Date(order.po_ex_fty) >= new Date(this.po_search.po_from_ex_fty)) &&
                    (!this.po_search.po_to_ex_fty || new Date(order.po_ex_fty) <= new Date(this.po_search.po_to_ex_fty))
                    );
                    if (!matchesOrderFields) {
                        return false;
                    }
                    return true;
                });
            }

            return [];

        },
        sortedSewingFloors() {
            const floorEntries = Object.entries(this.sewing_data.data);

            // Sort based on min line_serial inside each floor group
            return floorEntries
              .map(([fKey, fData]) => {
                const lines = Object.values(fData);
                const minSerial = Math.min(...lines.map(l => l.line_serial));
                return { fKey, fData, minSerial }; // <-- keep fKey as string
              })
              .sort((a, b) => a.minSerial - b.minSerial);
        }
    }
};
</script>
<style scoped>
div#floor-wise-modal {
    z-index: 111;
}
.floor-wise .sticky-head {
    top: 0;
}
div#floor-wise-modal .sticky-head {
    top: -17px;
}
#floor-wise-modal .modal-body {
    height: 400px;
    overflow-y: scroll;
}
.modal-content {
    overflow: hidden;
    height: 80vh;
}
.chart-caption {
    margin: 0 auto;
}

.table-bordered thead th,
.table-bordered thead td {
    text-wrap: nowrap;
}

#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
    justify-content: flex-start;
}

#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

#right_modal_effi .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

#right_modal_effi .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

#right_modal_effi .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

#right_modal_effi .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

.sticky-head {
    position: sticky;
    top: 63px;
}

#right_modal_item  .modal-body {
    margin-bottom: 63px;
}
.prod-unit label {
    display: inline-flex;
}
.bg-custom {
    background: #0796a6;
}
.font-bold {
    font-weight: 500;
}
.sticky-header2{
    position: sticky;
    top:95px;
    z-index: 999;
    background: white;
}
.table-indigo {
        background-color: #bfa8ea;
        color: #fff;
    }
    .middle-tr td {
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .month-btn{
        font-size: 10px;
        font-weight: bold;
        white-space: nowrap;
    }
@media (max-width: 768px) {
    .sticky-header2{
        position: sticky;
        z-index: 999;
        background: white;
        top:auto;
    }

    .modal-header{
        position: relative!important;
    }

    .table-responsive {
        max-height: 70%;
    }
    .sticky-head {
        position: sticky;
        top:auto;
    }

/* Hide the modals when in mobile */
    .modal
    {
        display: none !important;
    }
}

/* Unfold Table rows on mobile. This uses the data-label attribute */
/*
@media (max-width: 768px) {
    table {
        border: 0;
    }
    table thead {
        display: none;
    }
    table tr {
        display: block;
        margin-bottom: 1rem;
    }
    table td {
        display: block;
        text-align: left;
        padding-left: 0.5rem;
        position: relative;
    }
    table td::before {
        content: attr(data-label);
        position: absolute;
        left: 0;
        width: 50%;
        padding-left: 0.5rem;
        font-weight: bold;
        text-align: left;
    }
}
*/
.eff-card {
      background: #fff;
      width: 280px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .top-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .percentage {
      font-size: 24px;
      font-weight: bold;
      color: #003366;
      flex-shrink: 0;
      margin-right: 10px;
    }

    .mini-chart {
      width: 100%;
      height: 60px;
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
      background: #f0f0f0;
      padding: 5px 10px;
      border-radius: 4px;
      font-size: 14px;
      color: #555;
    }

    .target-label span {
      color: red;
      font-weight: bold;
    }

    .change-box {
      color: #fff;
      font-weight: bold;
      border-radius: 4px;
      padding: 5px 12px;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .change-box i {
      font-style: normal;
      font-size: 14px;
    }
    .table-bordered th,
    .table-bordered td{
        font-family: Calibri, Candara, Segoe, Segoe UI, Optima, Arial, sans-serif;
        padding: 1px 2px !important;
    }
    .prod-head tr th, .prod-head tr td{
        vertical-align: middle;
        text-align: center;
    }
    .hader-row>th {
        background: #089bab;
        color: #fff;
        border: 1px solid #a79f9f;
    }
</style>
