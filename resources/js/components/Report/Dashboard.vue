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
                    <div id="unitShow" class="sidepanel production-sidepa">
                        <div class="row">
                            <div class="col p-0 mr-1">
                                <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                    <input type="checkbox" v-model="unit_check_all" class="custom-control-input bg-primary unit" id="unit_check_all" @change="unitCheckAll($event)">
                                    <label class="custom-control-label" for="unit_check_all"> <p>ALL</p></label>
                                  </div> -->
                                <a data-toggle="tooltip" @click="unitCheckAllBtn" data-placement="top" title="" data-original-title="ALL Unit" :class="unit_check_all === true?'nav-year-active':''" class="nav-year nav-year-all">
                                    ALL
                                </a>
                            </div>
                            <div class="col p-0 mr-1" v-for="(unit, key) in unitList">
                                <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                    <input type="checkbox" v-model="fields.unit" class="custom-control-input bg-primary unit" :id="'unit-'+key" :value="unit.id" @change="unitChange">
                                    <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit.name }}</p></label>
                                </div> -->
                                <!-- fields.unit.includes(unit.id) -->
                                <!-- fields.unit.includes(unit.id) && fields.unit.length !== unitList.length -->
                                <a @click="unitChangeBtn(unit.id)" :class="['nav-year', { 'nav-year-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }]" data-toggle="tooltip" data-placement="top" title="" :data-original-title="unit.name">
                                   {{ unit.name }}
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="panel-body text-center">
                        <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="OverView" class="nav-year bg-primary text-white">
                            <i class="las la-binoculars f-16"></i> OverView
                        </a>  -->
                        <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Production Status" class="nav-year">
                            <i class="lab la-product-hunt f-16"></i> Production Status
                        </a>  -->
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
            <div class="col p-0 pr-1 mr-3" style="position: absolute; top: 20px; left: 45%;">
                <a href="/store_inventory/gate-in-to-inventory" class="btn btn-sm btn-info mr-2" target="_blank">
                    Stock Report
                </a>
                <a href="/cutting-reconciliation-report" class="btn btn-sm btn-success mr-2" target="_blank">
                    Cutting Reconciliation
                </a>
                <a
                :href="`/production/management-reports/builder?unit_id=1&from_date=${startOfTheMonth}&to_date=${currentDate}#tab_cutting_monitoring`"
                class="btn btn-sm btn-warning"
                target="_blank"
                >
                Cutting Monitoring
                </a>
            </div>
            <div class="month_selection">
                <input type="date" v-model="fields.report_date" class="form-control top-search-month" @input="onChangeDate" style="font-size: 18px; font-weight: bold;" />
            </div>
            <div class="top_section mb-3" id="full-dashboard">
                <template v-if="!(fields.unit.length === 1 && fields.unit[0] === '8')">
                    <div class="row">
                        <div class="col pl-2 pr-1">
                            <!-- <div class="panel bg-success-subtle mb-0"><div class="panel-heading text-primary"><h4 class="text-white text-center">Production </h4></div></div> -->
                            <div class="panel mb-1 mt-2">
                                <div class="panel-heading nav-year-heading flex items-baseline gap-x-5">
                                    <div class="bg-stroke block h-px flex-1"></div>
                                    <h4 class="font-bold text-balance text-2xl text-white text-uppercase fwb">Production</h4>
                                    <div class="bg-stroke block h-px flex-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-5 p-1">
                            <div class="panel mb-0">
                                <!-- <div class="panel-heading"><h4 class="">Production </h4></div> -->
                                <div class="panel-body table-responsive pt-0 prod-min-height">
                                    <table class="table table-sm table-bordered w-100 mb-1">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center text-white">Opr</th>
                                                <th class="text-center text-white">Plan</th>
                                                <th nowrap class="text-center text-white">Achieve</th>
                                                <th nowrap class="text-center text-white">
                                                    <!-- Short/Excess -->
                                                    Short/Exc
                                                </th>
                                                <th nowrap class="text-center text-white">Achieve(%)</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="load_prod.summary && Object.keys(load_prod.summary).length > 0">
                                                <template v-for="(prod, opr) in load_prod.summary">
                                                    <tr>
                                                        <td :class="opr == 'cutting'?'table-indigo':opr == 'sewing'?'table-success':'table-warning'" class="text-left" colspan="5" style="border: 1px solid #ccc;"><h5 class="capitalize fwb">{{ opr }}</h5></td>
                                                    </tr>
                                                    <tr class="middle-tr">
                                                        <td class="text-center table-active">Day</td>
                                                        <td class="text-center">{{ prod.daily_plan_target }}</td>
                                                        <td class="text-center">
                                                            <strong class="text-primary link-text" style="cursor: pointer;" @click="showProductionDetails(opr)">{{ prod.daily_prod_qty }}</strong>
                                                            <!-- <strong><a target="_blank" :href="`/production/production-report?${urlEncode()}&opr=${opr}`" class="text-primary link-text">{{ prod.daily_prod_qty }}</a></strong> -->
                                                        </td>
                                                        <td class="text-center">
                                                            <b :class="getShortfallClass(prod.daily_short)">
                                                                {{ Math.abs(prod.daily_short) }}
                                                            </b>
                                                        </td>
                                                        <td class="text-center">{{ calcAchievePercentage(prod.daily_plan_target, prod.daily_prod_qty) }}%</td>
                                                    </tr>
                                                    <tr>
                                                        <td nowrap class="text-center table-active">MTD</td>
                                                        <td class="text-center">{{ prod.mtd_plan_target }}</td>
                                                        <td class="text-center">
                                                            <strong>{{ prod.mtd_prod_qty }}</strong>
                                                        </td>
                                                        <td class="text-center">
                                                            <b :class="getShortfallClass(prod.mtd_short)">
                                                                {{ Math.abs(prod.mtd_short) }}
                                                            </b>
                                                        </td>
                                                        <td class="text-center">{{ calcAchievePercentage(prod.mtd_plan_target, prod.mtd_prod_qty) }}%</td>
                                                    </tr>
                                                    <tr v-if="opr != 'finishing'">
                                                        <td colspan="5" style="padding: 5.5px; border: 0px;"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                  <td colspan="5"><h4 class="text-center">No data found!</h4></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-7 p-1">
                            <div class="panel mb-0 relative_section">
                                <div class="panel-heading" style="background: #343a40; padding: 2px 15px;"><h4 class="text-white">
                                    Target VS Ship
                                    <!-- - ({{ fields.prod_start_date }} TO {{ fields.prod_end_date }})  -->
                                    <a data-toggle="tooltip" @click="onSetDate('month')" data-placement="top" title="" data-original-title="Year Month"  class="nav-year nav-year-all" :class="fields.setModal == 'month'?'nav-year-active':''">
                                        Month
                                    </a>
                                    <a data-toggle="tooltip" @click="onSetDate('range')"  data-placement="top" title="" data-original-title="Date Range"  class="nav-year nav-year-all-default nowrap" :class="fields.setModal == 'range'?'nav-year-active':''">
                                        Date Range
                                    </a>

                                    <button v-if="fields.unit.length === 1 && parseInt(fields.unit[0]) === 1" type="button" class="btn btn-md btn-primary month-btn"  @click="shipmentMonitoringReportData()">
                                        <i class="fa fa-truck" aria-hidden="true"></i>
                                        Shipment Monitoring
                                    </button>
                                    <button type="button" class="nav-year nav-year-all" :class="fields.report_base_unit == 'prod'?'nav-year-active':''" @click="onChangeBaseUnit('prod')">
                                        
                                        Base On Prod
                                    </button>
                                    <button type="button" class="nav-year nav-year-all" :class="fields.report_base_unit == 'contract'?'nav-year-active':''" @click="onChangeBaseUnit('contract')">
                                        
                                        Base On Contract
                                    </button>
                                    <a data-toggle="tooltip" @click="showGSLProd()"  data-placement="top" title="" data-original-title="Date Range"  class="btn btn-xs pull-right" :class="fields.gsl_unit_flag?'btn-success':'btn-outline-success'" style="margin-top:2px;">
                                       &nbsp; GSL &nbsp;
                                    </a>
                                </h4></div>
                                <div class="panel-body" style="padding: 1px; padding-bottom: 5px !important;">
                                    <div style="width: 100%; height: 295px; overflow: auto;">
                                        <table class="table table-sm table-bordered w-100 mb-1">
                                        <thead>
                                              <tr class="sticky-head text-center">
                                                <th class="text-center table-indigo text-black1">Buyer</th>
                                                <th class="text-center table-indigo text-black1">Target</th>
                                                <th class="text-center table-indigo text-black1">Ship</th>
                                                <th nowrap class="text-center table-indigo text-black1">Balance</th>
                                                <th nowrap class="text-center table-indigo text-black1">Early Ship</th>
                                                <th nowrap class="text-center table-indigo text-black1">Late Ship</th>
                                                <th nowrap class="text-center table-indigo text-black1">Total Ship</th>
                                                <th nowrap class="text-center table-indigo text-black1">Ship (%)</th>
                                                <th nowrap class="text-center table-indigo text-black1">Ship Value</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-if="summarizedBuyers.length > 1" class="font-weight-bold bg-info sticky-head-sec bg-info">
                                                    <td class="text-center">Total</td>
                                                    <td class="text-center">
                                                        <!-- {{ numberFormat(totalSummary.target_qty) }} -->
                                                        <a class="fwb text-white" @click="targetShipmentDetails('target', numberFormat(totalSummary.target_qty))">{{ numberFormat(totalSummary.target_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <!-- {{ numberFormat(totalSummary.ship_qty) }} -->
                                                        <a class="fwb text-white" @click="targetShipmentDetails('ship', numberFormat(totalSummary.ship_qty))">{{ numberFormat(totalSummary.ship_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">{{ numberFormat(totalSummary.balance_qty) }}</td>
                                                    <td class="text-center">
                                                        <!-- {{ numberFormat(totalSummary.early_ship_qty) }} -->
                                                        <a class="fwb text-white" @click="targetShipmentDetails('early ship', numberFormat(totalSummary.early_ship_qty))">{{ numberFormat(totalSummary.early_ship_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <!-- {{ numberFormat(totalSummary.late_ship_qty) }} -->
                                                        <a class="fwb text-white" @click="targetShipmentDetails('late ship', numberFormat(totalSummary.late_ship_qty))">{{ numberFormat(totalSummary.late_ship_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <!-- {{ numberFormat(totalSummary.total_ship) }} -->
                                                        <a class="fwb text-white" @click="targetShipmentDetails('total ship', numberFormat(totalSummary.total_ship))">{{ numberFormat(totalSummary.total_ship) }}</a>
                                                    </td>
                                                    <td class="text-center" :class="(totalSummary.target_qty - totalSummary.total_ship) < 0?'text-success':''">
                                                        {{ shipPercentage(totalSummary.target_qty, totalSummary.total_ship) }}
                                                    </td>
                                                    <td class="text-center">${{ numberFormat(Math.round(totalSummary.total_value)) }}</td>
                                                </tr>
                                                <tr v-for="buyer in summarizedBuyers" :key="buyer.buyer_id">
                                                    <td class="table-active">{{ buyer.buyer_name }}</td>
                                                    <td class="text-center">
                                                        <a class="text-primary" @click="targetShipmentDetails('target', numberFormat(buyer.target_qty), buyer.buyer_id, buyer.buyer_name)">{{ numberFormat(buyer.target_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="text-primary" @click="targetShipmentDetails('ship', numberFormat(buyer.ship_qty), buyer.buyer_id, buyer.buyer_name)">{{ numberFormat(buyer.ship_qty) }}</a>
                                                    </td>
                                                    <td class="text-center" :class="buyer.balance_qty < 0?getShortfallClass(buyer.balance_qty):''">{{ numberFormat(Math.abs(buyer.balance_qty)) }}</td>
                                                    <td class="text-center">
                                                        <a class="text-primary" @click="targetShipmentDetails('early ship', numberFormat(buyer.early_ship_qty), buyer.buyer_id, buyer.buyer_name)">{{ numberFormat(buyer.early_ship_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="text-primary" @click="targetShipmentDetails('late ship', numberFormat(buyer.late_ship_qty), buyer.buyer_id, buyer.buyer_name)">{{ numberFormat(buyer.late_ship_qty) }}</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="text-primary" @click="targetShipmentDetails('total ship', numberFormat(buyer.total_ship), buyer.buyer_id, buyer.buyer_name)">{{ numberFormat(buyer.total_ship) }}</a>
                                                    </td>
                                                    <td class="text-center" :class="(buyer.target_qty - buyer.total_ship) < 0?'text-success':''">
                                                        {{ shipPercentage(buyer.target_qty, buyer.total_ship) }}
                                                    </td>
                                                    <td class="text-center">${{ numberFormat(Math.round(buyer.total_value)) }}</td>
                                                </tr>
                                                <tr v-if="summarizedBuyers.length === 0">
                                                    <td colspan="9"><h4 class="text-center">No data found!</h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div v-if="load_tar_arch.loader" class="overlay"></div>
                            </div>
                        </div>
                        <!-- <div class="col-sm-4 p-2">
                            <div class="panel mb-0">
                                <div class="panel-body table-responsive">
                                    <div ref="shipmentBarChart" style="width: 100%; height: 320px; overflow-x:auto;"></div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    <div class="row">
                        <div class="col pl-2 pr-1">
                            <!-- <div class="panel bg-success-subtle mb-0"><div class="panel-heading text-primary"><h4 class="text-white text-center">Efficiency </h4></div></div> -->
                            <div class="panel mb-1 mt-2">
                                <div class="panel-heading nav-year-heading flex items-baseline gap-x-5">
                                    <div class="bg-stroke block h-px flex-1"></div>
                                    <h4 class="font-bold text-balance text-2xl text-white text-uppercase fwb">Efficiency</h4>
                                    <div class="bg-stroke block h-px flex-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 p-2">
                            <div class="relative_section">
                                <div class="panel efficiency-section mb-0" style="">
                                    <!-- <div class="panel-heading"><h4 class="">Efficiency </h4></div> -->
                                    <div class="panel-body table-responsive">
                                        <table class="table table-sm table-bordered w-100 mb-1">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th rowspan="2" class="text-center text-white vertical-align"></th>
                                                    <th rowspan="2" class="text-center text-white vertical-align">ManPower</th>
                                                    <th rowspan="2" nowrap class="text-center text-white vertical-align">Avg W. H</th>
                                                    <th rowspan="2" nowrap class="text-center text-white vertical-align">Plan</th>
                                                    <th rowspan="2" nowrap class="text-center text-white vertical-align">Achieve</th>
                                                    <th rowspan="2" nowrap class="text-center text-white vertical-align">Man Hours</th>
                                                    <th rowspan="2" nowrap class="text-center text-white vertical-align">Achieve SAH</th>
                                                    <th colspan="3" nowrap class="text-center text-white vertical-align">Efficiency(%)</th>
                                                </tr>
                                                <tr>
                                                    <th nowrap class="text-center text-white">
                                                        <a data-toggle="tooltip" data-placement="top" title="Plan Efficiency (%)" data-original-title="Plan Efficiency (%)">Plan</a>
                                                    </th>
                                                    <th nowrap class="text-center text-white">
                                                        <a data-toggle="tooltip" data-placement="top" title="Costing Efficiency (%)" data-original-title="Costing Efficiency (%)">Costing</a>
                                                    </th>
                                                    <th nowrap class="text-center text-white">
                                                        <a data-toggle="tooltip" data-placement="top" title="Achieve Efficiency (%)" data-original-title="Achieve Efficiency (%)">Achieve</a>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="load_prod.summary != null && typeof load_prod.summary !== 'undefined' && typeof load_prod.summary.sewing !== 'undefined'">
                                                <tr>
                                                    <td class="text-center table-active">Day</td>
                                                    <td class="text-center">{{ eff_data.summary.daily_number_worker }}</td>
                                                    <td class="text-center">{{ eff_data.summary.daily_avg_w_h }}</td>
                                                    <td class="text-center">{{ eff_data.summary.daily_plan_target }}</td>
                                                    <td class="text-center">{{ eff_data.summary.daily_prod_qty }}</td>
                                                    <td class="text-center">{{ eff_data.summary.daily_man_hrs }}</td>
                                                    <td class="text-center">{{ parseFloat(eff_data.summary.daily_actual_sah).toFixed(2) }}</td>
                                                    <td class="text-center">{{ parseFloat(eff_data.summary.daily_plan_eff).toFixed(2) }}%</td>
                                                    <td class="text-center">{{ parseFloat(eff_data.summary.daily_costing_eff).toFixed(2) }}%</td>
                                                    <template v-if="parseFloat(eff_data.summary.daily_actual_eff) > 0">
                                                        <td class="text-center">
                                                            <strong class="text-primary link-text" style="cursor: pointer;"  @click="openTopSheetModal">
                                                                {{ parseFloat(eff_data.summary.daily_actual_eff).toFixed(2) }}%
                                                            </strong>
                                                        </td>
                                                    </template>
                                                    <template v-else>
                                                         <td class="text-center">{{ parseFloat(eff_data.summary.daily_actual_eff).toFixed(2) }}%</td>
                                                    </template>
                                                </tr>
                                                <tr>
                                                    <td class="text-center table-active">MTD</td>
                                                    <td class="text-center">{{ eff_data.summary.mtd_number_worker }}</td>
                                                    <td class="text-center">{{ eff_data.summary.mtd_avg_w_h }}</td>
                                                    <td class="text-center">{{ eff_data.summary.mtd_plan_target }}</td>
                                                    <td class="text-center">{{ eff_data.summary.mtd_prod_qty }}</td>
                                                    <td class="text-center">{{ eff_data.summary.mtd_man_hrs }}</td>
                                                    <td class="text-center">{{ parseFloat(eff_data.summary.mtd_actual_sah).toFixed(2) }}</td>
                                                    <td class="text-center">{{ parseFloat(eff_data.summary.mtd_plan_eff).toFixed(2) }}%</td>
                                                    <td class="text-center">{{ parseFloat(eff_data.summary.mtd_costing_eff).toFixed(2) }}%</td>
                                                    <td class="text-center">
                                                        <strong>{{ parseFloat(eff_data.summary.mtd_actual_eff).toFixed(2) }}%</strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <td colspan="8"><h4 class="text-center">No data found!</h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="row">
                                            <div v-for="(effUnit, u) in eff_data.data" class="col-sm-4 p-1">
                                                <div class="panel mb-0" style="align-items: center;">
                                                    <div class="panel-body border h-100" style="display: flex; flex-direction: column; justify-content: center;">
                                                        <h4 class="text-green text-center fwb" style="line-height: 0px; margin-top: 10px;">
                                                            <template v-if="effUnit.unit_id == 1">MBM</template>
                                                            <template v-if="effUnit.unit_id == 2">CEIL</template>
                                                            <template v-if="effUnit.unit_id == 3">AQL</template>
                                                        </h4>
                                                        <template v-if="effUnit.lock_status == 0">
                                                            <h4 class="text-red" style="margin:12px;">Efficiency Not Approved </h4>
                                                        </template>
                                                        <div v-else class="top-row">
                                                            <div class="percentage">{{ effUnit.daily_actual_eff }}%</div>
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
                                                                        fill="#cfd9e6" :stroke="(effUnit.daily_plan_eff - effUnit.daily_actual_eff) < 0 ? '#25c16f' : '#ff6060'" stroke-width="1.5"/>
                                                                </svg>
                                                            </div>
                                                        </div>

                                                        <div class="target-row">
                                                            <div class="target-label">Target: <span>{{ effUnit.daily_plan_eff }}%</span></div>
                                                            <div class="change-box" :style="{background: (effUnit.daily_plan_eff - effUnit.daily_actual_eff) < 0 ? '#53bf82' : '#ff6060'}">
                                                            <i v-if="(effUnit.daily_plan_eff - effUnit.daily_actual_eff) < 0">⬆</i><i v-else>⬇</i> {{Math.abs(effUnit.daily_plan_eff - effUnit.daily_actual_eff).toFixed(2)}}%
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div v-if="eff_data.loader" class="overlay"></div>
                            </div>
                        </div>
                        <div class="col-sm-6 p-2">
                            <div class="panel mb-0">
                                <div class="panel-body position-relative">
                                    <div ref="EfficiencyLineChart" style="width: 100%; height: 232px;"></div>
                                </div>
                                <div v-if="eff_data.loader" class="overlay"></div>
                            </div>
                        </div>
                    </div>
                </template>
                <div class="row">
                    <div class="col pl-2 pr-1">
                        <!-- <div class="panel bg-success-subtle mb-0"><div class="panel-heading text-primary"><h4 class="text-white text-center">Human Resource </h4></div></div> -->
                        <div class="panel mb-1 mt-2">
                            <div class="panel-heading nav-year-heading flex items-baseline gap-x-5">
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
                            <div class="panel-body table-responsive">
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
                                                <td class="text-center">{{ load_data.summary.total_budget }}</td>
                                                <td class="text-center">{{ load_data.summary.total_ot_budget }}</td>
                                                <td class="text-center">{{ load_data.summary.total_non_ot_budget }}</td>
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
                                                <a @click="onClickAttDetails" class="btn btn-sm btn-primary">Details Report</a>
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
                        <!-- <div class="row">
                            <div class="col-sm-4 pr-0">
                                <div class="panel bg-warning-subtle">
                                    <div class="panel-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="rounded-circle card-icon bg-warning"><i class="las la-users"></i>
                                            </div>
                                            <div class="text-end text-warning">
                                                <h3 class="mb-0 text-warning">{{ load_data.summary.total_onroll }}</h3>
                                                <h5 class="text-warning">Man Power</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 pr-0">
                                <div class="panel bg-light-success-subtle">
                                    <div class="panel-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="rounded-circle card-icon bg-success"><h2 class="text-white" style="font-size: 38px; padding: 0px 15px;">৳</h2>
                                            </div>
                                            <div class="text-end text-dark">
                                                <h3 class="mb-0 text-warning">{{ load_data.summary.day_ot_amount }}</h3>
                                                <h5 class="text-warning">Day OT Cost</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="panel bg-primary-subtle">
                                    <div class="panel-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="rounded-circle card-icon bg-primary">
                                                <h2 class="text-white" style="font-size: 38px; padding: 0px 15px;">৳</h2>
                                            </div>
                                            <div class="text-end text-primary">
                                                <h3 class="mb-0 text-primary">{{ load_data.summary.mtd_ot_amount }}</h3>
                                                <h5 class="text-primary">MTD OT Cost</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="row">
                            <div class="col-sm-7 p-1">
                                <div class="panel mb-0">
                                    <div class="panel-body">
                                        <div v-if="load_data.date_wise_ot !== null" ref="otLineChart" style="width: 100%; height: 330px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-5 p-1">
                                <div class="panel mb-0">
                                    <div class="panel-body">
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
                            <div class="panel-body position-relative">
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
                <!-- hourly prod -->
                <div v-if="attributes.hourly_report">
                    <div class="row" v-if="!(fields.unit.length === 1 && fields.unit[0] === '8')">
                        <div class="col pl-2 pr-1">
                            <div class="panel mb-1 mt-2">
                                <div class="panel-heading nav-year-heading items-baseline gap-x-5 bg-primary text-center">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="font-bold text-balance text-2xl text-white text-uppercase fwb">Hourly Production</h4>
                                        </div>
                                        <div class="row">
                                            <div class="col p-0 pr-1 mr-3" v-for="(unit, key) in prod_unit_list">
                                                <a @click="unitChangeHourlyReport(unit.id)" :class="['nav-year', { 'nav-year-active': hourly_data.unit_id == unit.id }]" data-toggle="tooltip" data-placement="top" title="" :data-original-title="unit.name">
                                                   {{ unit.name }}
                                                </a>
                                            </div>
                                        </div>
                                        <div style="width: 170px; color: black;">
                                            <div class="form-group form-group-select-option has-float-label select-search-group mb-0">
                                                <v-select
                                                    v-model="hourly_data.shift"
                                                    label="value"
                                                    :reduce="shift => shift.key"
                                                    :filterable="false"
                                                    :options="shifts"
                                                    id="mobile_shift"
                                                    placeholder="Type to search shift..."
                                                    @input="hourlyProdData();"
                                                ></v-select>
                                                <label for="mobile_shift">Shift</label>
                                            </div>
                                        </div>
                                        <div>
                                            <input type="date" class="form-control bg-white" v-model="hourly_data.production_date" @change.prevent="hourlyProdData();" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="hourly_report_flag">
                        <div v-for="h_report in hourly_reports" class="col-sm-12 sewing_section panel p-1">
                            <HourlyProdReoprt :opr="h_report" :attributes="hourly_data" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade apps-modal" id="dateRangeModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:auto;width: 380px;left: 15%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center">Set Month/Range</h4>
                            <hr>
                            <div v-if="fields.setModal == 'range'" class="row">
                                <div class="col-sm-6 ml-auto mr-auto">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="start_date" v-model="fields.prod_start_date" autocomplete="off" />
                                        <label for="start_date">From Date</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 ml-auto mr-auto">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="end_date" v-model="fields.prod_end_date" autocomplete="off" />
                                        <label for="end_date">To Date</label>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="row">
                                <div class="col ml-auto mr-auto">
                                    <div class="form-group has-float-label">
                                        <input type="month" class="form-control" id="monthYear" v-model="fields.prod_month" autocomplete="off" />
                                        <label for="monthYear">Month Year</label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group text-right">
                                <button type="button" class="btn btn-sm btn-outline-primary" @click="changePreviewProd()"><i class="fa fa-save"></i> Preview</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- short modal -shipment list -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Details Report </h5>
                            </div>
                            <div class="col-md-4 d-flex"></div>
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
                                <div class="panel">
                                    <div v-if="!modal_result.loader" class="panel-body pl-0 pr-0">
                                        <h5 class="text-center font-weight-bold">Buyer - {{ modal_result.title }}  Details Report (<span class="text-capitalize">{{ modal_result.type }}</span>)</h5>
                                        <h5 class="text-center font-weight-bold">Qty - {{ modal_result.total_qty }}</h5>
                                        <template>
                                            <h5 class="text-center font-weight-bold" v-if="fields.setModal == 'month'">Month Of: {{ fields.prod_month }}</h5>
                                            <h5 class="text-center font-weight-bold" v-else>Date: {{ fields.prod_start_date }} to {{ fields.prod_end_date }}</h5>
                                        </template>
                                        <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th class="bg-custom text-white">Order No </th>
                                                    <th nowrap class="bg-custom text-white" style= "width:6% !important">Order Delivery</th>
                                                    <th class="bg-custom text-white">Style</th>
                                                    <!-- <th class="bg-custom text-white">Season </th>
                                                    <th class="bg-custom text-white">Product </th> -->
                                                    <th nowrap class="bg-custom text-white">Order Qty</th>
                                                    <th nowrap class="bg-custom text-white">PO No</th>
                                                    <th class="bg-custom text-white">Color</th>
                                                    <th class="bg-custom text-white">PO Qty</th>
                                                    <th class="bg-custom text-white">PO Ex-fty</th>
                                                    <!-- <th class="bg-custom text-white">FOB</th> -->
                                                    <template v-if="modal_result.type != 'target'">
                                                        <th class="bg-custom text-white">Ship Qty</th>
                                                        <th class="bg-custom text-white">Short/Exc Qty</th>
                                                    </template>
                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <template v-for="item in modal_result.data">
                                                    <tr class="">
                                                        <td nowrap class="bg-custom1 text-center">{{ item.order_code }}</td>
                                                        <td class="bg-custom1">{{ item.order_delivery_date }}</td>
                                                        <td class="bg-custom1" nowrap>
                                                            <a data-toggle="tooltip" data-placement="top" :title="item.stl_no" :data-original-title="item.stl_no">{{ item.stl_no.length >= 25 ? item.stl_no.substring(0,25) + ".." : item.stl_no }}</a>
                                                        </td>

                                                        <td class="bg-custom1 text-center">{{ item.order_qty }}</td>
                                                        <td class="bg-custom1">{{ item.po_no }}</td>
                                                        <td class="bg-custom1">{{ item.clr_name }}</td>
                                                        <td class="bg-custom1 text-center">{{ item.po_qty }}</td>
                                                        <td class="bg-custom1">{{ item.po_ex_fty }}</td>
                                                    <template v-if="modal_result.type != 'target'">
                                                        <td class="bg-custom1 text-center">{{ item.achieve }}</td>
                                                        <td class="bg-custom1 text-center" :class="(item.po_qty - item.achieve) < 0?'text-success':''">{{ Math.abs(item.po_qty - item.achieve) }}</td>
                                                    </template>
                                                    </tr>
                                                </template>

                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                    <div v-else class="panel-body pl-0 pr-0">
                                        <div class="pageload report-section-fixed">
                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
            <!--  -->
            <ProductionDetails v-if="productionDetailsModal" :opr="productionOpr" @hideModal="productionDetailsModal = false" />
        </div>
        <TopSheetModal v-if="topSheetModalDisplay" :top_sheet_req_data="topSheetReqData" :download_link="topSheetDownloadURL" @hideModal="topSheetModalDisplay = false" />
        <HrAttDetails v-if="hrReportModal" :fields="fields" @hideModal="hrReportModal = false" />
        <ShipmentMonitoringReport v-if="shipmentMonitoring" :search_data="shipmentMonitoringSearchParams" @hideModal="shipmentMonitoring = false" />
    </div>
</template>

<script>
import moment from 'moment';
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);

import ProductionDetails from './ProductionDetails.vue';
import TopSheetModal from "./TopSheetModal";
import HrAttDetails from "./HrAttDetails";
import ShipmentMonitoringReport from '../Production/ShipmentMonitoringReport.vue';
import HourlyProdReoprt from '../ProductionTracking/HourlyProdData.vue';
export default {
    name: "OverallGroupStatus",
    components: {
        TopSheetModal,
        HrAttDetails,
        ProductionDetails,
        ShipmentMonitoringReport,
        HourlyProdReoprt
    },
    props: ["attributes"],
    data() {
        return {
            url: window.location.origin,
            modalLoading:false,
            pageLoader: false,
            hrReportModal: false,
            shipmentMonitoring:false,
            shipmentMonitoringSearchParams:{},
            effiChart: null,
            otChart: null,
            otSectionChart: null,
            targetChart: null,
            modal_result: {
                loader: true,
                title: '',
                type: '',
                total_qty: 0,
                data: [],
                summary: {}
            },
            ot_result: {
                loader: true,
                data: [],
                summary: {}
            },
            hourly_reports: [
                { id: 2, name: 'Sewing'},
                { id: 3, name: 'Finishing'},
            ],
            hourly_report_flag: false,
            shifts: [
                { key: "1", value: "Day" },
                { key: "2", value: "Night" },
            ],
            unit_list: [],
            hourly_data: {
                shift: '',
                production_date: '',
                unit_id: ''
            },
            unitList: [],
            fields: {
                report_date: '',
                unit: [1,2,3],
                prod_start_date: '',
                prod_end_date: '',
                prod_month: '',
                setModal: 'month',
                gsl_unit_flag: false,
                report_base_unit: 'prod',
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
            load_prod: {
                loader: true,
                data: {},
                summary: {},
            },
            load_tar_arch: {
                loader: true,
                data: {},
                summary: {},
                buyer_list: [],
                target_data:{},
                target_summary:{},
            },
            eff_data: {
                loader: true,
                data: {},
                summary: {},
                date_wise_data: {},
                date_wise_summary: {},
            },
            totalSummary: {
                target: 0,
                achieve: 0,
                achieve_value: 0,
                short_access: 0
            },
            unit_check_all: true,
            topSheetModalDisplay: false,
            topSheetReqData: {
                unit_id: null,
                production_date: null
            },
            productionDetailsModal:false,
            productionOpr:null,
            startOfTheMonth: '',
            currentDate: ''
        };
    },
    created() {
        this.unitList = this.attributes.unit_list;
        this.fields.unit = this.unitList.map(unit => Number(unit.id));
        if(typeof this.attributes.report_date !== 'undefined') {
            this.fields.report_date = this.attributes.report_date;
        } else {
            var now = moment(new Date());
            var reportDate = moment(now).subtract(1, 'day');

            // Check if the day is Friday
            if (reportDate.format('ddd') === 'Fri') {
              reportDate = reportDate.subtract(1, 'day');
            }

            this.fields.report_date = reportDate.format('YYYY-MM-DD');

        }
        this.fields.prod_end_date = this.fields.report_date;
        this.fields.prod_start_date = moment(this.fields.report_date).startOf('month').format('YYYY-MM-DD');
        this.fields.prod_month = moment(this.fields.report_date).format('YYYY-MM');
        this.hourly_data.production_date = this.fields.report_date;
        this.prod_unit_list = this.attributes.unit_list.filter(unit => unit.id !== "8");
        this.hourly_data.unit_id = this.prod_unit_list[0]?.id ?? null;
        this.loadProdData();
        setTimeout(() => {
          this.hourlyProdData();
        }, 3000);
    },
    mounted() {
        const today = new Date();
        const start = new Date(today.getFullYear(), today.getMonth(), 1);

        // Format to YYYY-MM-DD
        const formatDate = (d) => {
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        };

        this.startOfTheMonth = formatDate(start);
        this.currentDate = formatDate(today);
    },
    computed: {
        summarizedBuyers() {
            const buyers = [];
            const total = {};

            for (const buyer of this.load_tar_arch.buyer_list) {
              const summary = this.load_tar_arch.summary?.[buyer.buyer_id];
              if (!summary) continue;

              // Skip if all values are 0
              const hasData = Object.values(summary).some(
                v => typeof v === 'number' && v !== 0
              );
              if (!hasData) continue;

              // Prepare buyer row
              const buyerSummary = {
                buyer_id: buyer.buyer_id,
                buyer_name: buyer.buyer_name,
                ...summary
              };

              buyers.push(buyerSummary);

              // Accumulate to total dynamically
              for (const key in summary) {
                const value = summary[key];
                if (typeof value === 'number') {
                  total[key] = (total[key] || 0) + value;
                }
              }
            }

            // Save final total
            this.totalSummary = total;
            return buyers.sort((a, b) => (b.target_qty || 0) - (a.target_qty || 0));
            // return buyers;
        },
        topSheetDownloadURL() {
            let reqData = {
                unit_id: this.fields.unit,
                production_date: this.fields.report_date
            }
            
            return `${this.url}/ind_eng/top_sheet_pdf_download?${$.param(reqData)}`;
        }
    },
    methods: {
        openTopSheetPdf() {
            let reqData = {
                unit_id: this.fields.unit,
                production_date: this.fields.report_date
            }
            
            window.open(`${this.url}/ind_eng/top_sheet_pdf_download?${$.param(reqData)}`, "_blank");
        },
        openTopSheetModal() {
            this.topSheetReqData = {
                unit_id: this.fields.unit,
                production_date: this.fields.report_date
            }

            this.topSheetModalDisplay = true;
        },
        // openTopSheetPdf() {
        //     const reqData = {
        //         unit_id: Array.isArray(this.fields.unit) ? this.fields.unit : [this.fields.unit],
        //         production_date: this.fields.report_date
        //     };

        //     const queryString = new URLSearchParams(reqData).toString();

        //     window.open(`${this.url}/ind_eng/top_sheet_pdf_download?${queryString}`, '_blank');
        // },

        showProductionDetails(opr)
        {
            this.productionOpr = opr;
            this.productionDetailsModal = true;
        },
        urlEncode(){
            const params = new URLSearchParams(this.fields);
            return params.toString();
        },
        onClickOpenNav() {
            $('.iq-sidebar').addClass('sidebar-none');
            $('.iq-sidebar').removeClass('hide');
        },
        async loadProdData(){
            this.loadShipment();
            this.pageLoader = true;
            this.load_prod.loader = true;
            await axios.get(this.url+'/production/overall-prod-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_prod.data = response.data.data.values;
                    this.loadUnitProdWiseData();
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
        async loadData(){
            this.load_data.loader = true;
            await axios.get(this.url+'/production/overall-load-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_data.data = response.data.values;
                    this.load_data.date_wise_ot = response.data.date_ot;
                    this.load_data.section_wise_ot = response.data.section_ot;
                    this.load_data.date_wise_absent = response.data.date_absent;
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
        async loadEffData() {
            this.eff_data.loader = true;
            await axios.get(this.url+'/production/overall-eff-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.eff_data.data = response.data.data.summary;
                    this.eff_data.date_wise_data = response.data.data.date_wise;
                    this.loadUnitEffWiseData();

                    this.eff_data.loader = false;
                    this.loadHr();
                    this.loadAbsent();
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.eff_data.loader = false;
            })
        },
        async loadShipment(source = null) {
            if(source == null) {
                this.loadEffData();
            }
            this.load_tar_arch.loader = true;
            await axios.get(this.url+'/production/overall-target-achieve-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_tar_arch.data = response.data.data.values;
                    this.load_tar_arch.buyer_list = response.data.data.buyer_list;
                    this.load_tar_arch.target_data = response.data.data.target_chart;
                    this.loadUnitShipWiseData();
                    // setTimeout(() => {
                    //     this.targetBarChart();
                    // }, 1500);
                    this.load_tar_arch.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_tar_arch.loader = false;
            })
        },
        async loadHr() {
            this.load_data.loader = true;
            await axios.get(this.url+'/production/overall-hr-data', {
                params: this.fields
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
            this.load_absent_data.loader = true;
            await axios.get(this.url+'/production/overall-hr-absent-data', {
                params: this.fields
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
        onChangeDate() {
            this.fields.prod_end_date = this.fields.report_date;
            this.fields.prod_start_date = moment(this.fields.report_date).startOf('month').format('YYYY-MM-DD');
            this.fields.unit = this.unitList.map(unit => Number(unit.id));
            this.unit_check_all = true;
            this.loadProdData();
        },
        unitChange() {
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitWiseData();
        },
        unitChangeBtn(unitId) {
            this.fields.unit = [unitId];
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitWiseData();
        },
        unitCheckAllBtn() {
            if(this.unit_check_all) {
                this.unit_check_all = false;
                this.fields.unit = [];
            } else {
                this.unit_check_all = true;
                this.fields.unit = this.unitList.map(unit => Number(unit.id));
            }

            this.loadUnitWiseData();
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
            this.loadUnitWiseData();
        },
        loadUnitWiseData() {
            this.loadShipment('change');
            this.loadUnitProdWiseData();
            this.loadUnitEffWiseData();
            this.loadUnitShipWiseData();
            this.loadUnitLoadWiseData();
            this.loadUnitAbsentLoadWiseData();
            this.otLineChart();
            this.otSectionLineChart();
            // this.targetBarChart();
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
        loadUnitProdWiseData() {
            if (this.fields.unit.length > 0) {
                this.load_prod.summary = {};
                const validUnits = this.fields.unit.filter(v => v !== undefined && v !== 8);
                validUnits.forEach(unit => {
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
            }
        },
        loadUnitLoadWiseDataOld() {
            /*if (this.fields.unit.length > 0) {
                this.load_data.summary = {};
                this.fields.unit.forEach(unit => {
                    let unitData = this.load_data.data[unit] || {};  // Default to an empty object if data is missing
                    Object.keys(unitData).forEach((key) => {
                        // Initialize summary[key] if it doesn't exist
                        if (!this.load_data.summary[key]) {
                            this.load_data.summary[key] = 0;
                        }
                        // Add the value to the summary
                        this.load_data.summary[key] += unitData[key];
                    });
                });
                if(this.load_data.summary.mmr > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr/this.fields.unit.length).toFixed(2);
                }
            }*/

            if (this.fields.unit.length > 0) {
                this.load_data.summary = {};

                this.fields.unit.forEach(unit => {
                    let unitData = this.load_data.data[unit] || {};

                    Object.keys(unitData).forEach((key) => {
                        if (typeof unitData[key] === 'object' && unitData[key] !== null && !Array.isArray(unitData[key])) {
                            if (!this.load_data.summary[key]) {
                                this.load_data.summary[key] = {};
                            }

                            Object.keys(unitData[key]).forEach(subKey => {
                                let subItem = unitData[key][subKey];
                                if (typeof subItem === 'object' && subItem !== null) {
                                    if (!this.load_data.summary[key][subKey]) {
                                        this.load_data.summary[key][subKey] = {};
                                    }
                                    Object.keys(subItem).forEach(innerKey => {
                                        let value = parseFloat(subItem[innerKey]) || 0;
                                        this.load_data.summary[key][subKey][innerKey] =
                                            (this.load_data.summary[key][subKey][innerKey] || 0) + value;
                                    });
                                } else {
                                    let value = parseFloat(subItem) || 0;
                                    this.load_data.summary[key][subKey] =
                                        (this.load_data.summary[key][subKey] || 0) + value;
                                }
                            });

                        } else {
                            let value = parseFloat(unitData[key]) || 0;
                            this.load_data.summary[key] = (this.load_data.summary[key] || 0) + value;
                        }
                    });
                });
                const validUnits = this.fields.unit.filter(v => v !== undefined && v !== 8);
                if (this.load_data.summary.mmr > 0 && validUnits.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr / validUnits.length).toFixed(2);
                }

            }
        },
        loadUnitLoadWiseData() {
            if (this.fields.unit.length > 0) {

                this.load_data.summary = {};

                this.fields.unit.forEach(unit => {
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
                const validUnits = this.fields.unit.filter(v => v !== undefined && v !== 8);
                if (this.load_data.summary.mmr > 0 && validUnits.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr / validUnits.length).toFixed(2);
                }
                if (this.load_data.summary.day_var_ot_hour > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.day_var_ot_hour = parseFloat(this.load_data.summary.day_var_ot_hour / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_var_ot_hour > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mtd_var_ot_hour = parseFloat(this.load_data.summary.mtd_var_ot_hour / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.day_avg_ot_achive > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.day_avg_ot_achive = parseFloat(this.load_data.summary.day_avg_ot_achive / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.day_avg_ot_plan > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.day_avg_ot_plan = parseFloat(this.load_data.summary.day_avg_ot_plan / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_avg_ot_achive > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mtd_avg_ot_achive = parseFloat(this.load_data.summary.mtd_avg_ot_achive / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_avg_ot_plan > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mtd_avg_ot_plan = parseFloat(this.load_data.summary.mtd_avg_ot_plan / this.fields.unit.length).toFixed(2);
                }
            }
        },
        loadUnitAbsentLoadWiseData() {
            if (this.fields.unit.length > 0) {

                // absent count
                this.load_absent_data.date_wise_absent_summary = {};
                Object.keys(this.load_absent_data.date_wise_absent).forEach(date => {
                  if (!this.load_absent_data.date_wise_absent_summary[date]) {
                    this.load_absent_data.date_wise_absent_summary[date] = { absent_count: 0, absent_percent: 0 };
                  }

                  this.fields.unit.forEach(unit => {
                    const unitData = this.load_absent_data.date_wise_absent[date][unit] || {};
                    this.load_absent_data.date_wise_absent_summary[date].absent_count += unitData.absent_count || 0;
                    this.load_absent_data.date_wise_absent_summary[date].absent_percent += unitData.absent_percent || 0;
                  });

                  const unitCount = this.fields.unit.length;
                  if (unitCount > 0) {
                    this.load_absent_data.date_wise_absent_summary[date].absent_percent = parseFloat(
                      (this.load_absent_data.date_wise_absent_summary[date].absent_percent / unitCount).toFixed(2)
                    );
                  }
                });

            }
        },
        loadUnitShipWiseData() {
            if (!this.fields.unit.length) return;
            this.fields.gsl_unit_flag = false;
            this.load_tar_arch.summary = {};
            const requiredUnits = [1, 2, 3];
            const hasAllUnits = requiredUnits.every(u => this.fields.unit.includes(u));

            const units = [...this.fields.unit]; // create a shallow copy

            if (hasAllUnits) {
                units.push(16);
            }
            for (const buyer in this.load_tar_arch.data) {
                const dailyData = this.load_tar_arch.data[buyer];
                const summary = {};

                for (const unit of units) {
                    const unitData = dailyData?.[unit];
                    if (!unitData) continue;

                    for (const key in unitData) {
                      const value = unitData[key];

                      // Only sum numeric values
                      if (typeof value === 'number') {
                        summary[key] = (summary[key] || 0) + value;
                      }
                    }
                }

                this.load_tar_arch.summary[buyer] = summary;
            }
        },
        showGSLProd() {
            this.load_tar_arch.summary = {};
            this.fields.gsl_unit_flag = true;
            const units = [16];
            for (const buyer in this.load_tar_arch.data) {
                const dailyData = this.load_tar_arch.data[buyer];
                const summary = {};
                for (const unit of units) {
                    const unitData = dailyData?.[unit];
                    if (!unitData) continue;

                    for (const key in unitData) {
                      const value = unitData[key];

                      // Only sum numeric values
                      if (typeof value === 'number') {
                        summary[key] = (summary[key] || 0) + value;
                      }
                    }
                }

                this.load_tar_arch.summary[buyer] = summary;
            }
        },
        loadUnitEffWiseData() {
            if (this.fields.unit.length > 0) {
                this.eff_data.summary = {};
                this.fields.unit.forEach(unit => {
                    let unitData = this.eff_data.data[unit] || {};  // Default to an empty object if data is missing
                    Object.keys(unitData).forEach((key) => {
                        if (!this.eff_data.summary[key]) {
                            this.eff_data.summary[key] = 0;
                        }

                        this.eff_data.summary[key] += (unitData[key]);
                    });
                });
                const validUnits = this.fields.unit.filter(v => v !== undefined && v !== 8);
                // console.log(validUnits, this.eff_data.summary.daily_plan_eff);
                if(this.eff_data.summary.daily_plan_eff > 0 && validUnits.length > 1) {
                    this.eff_data.summary.daily_plan_eff = (this.eff_data.summary.daily_plan_eff/validUnits.length);
                }
                if(this.eff_data.summary.mtd_plan_eff > 0 && validUnits.length > 1) {
                    this.eff_data.summary.mtd_plan_eff = (this.eff_data.summary.mtd_plan_eff/validUnits.length);
                }
                if(this.eff_data.summary.daily_costing_eff > 0 && validUnits.length > 1) {
                    this.eff_data.summary.daily_costing_eff = (this.eff_data.summary.daily_costing_eff/validUnits.length);
                }
                if(this.eff_data.summary.mtd_costing_eff > 0 && validUnits.length > 1) {
                    this.eff_data.summary.mtd_costing_eff = (this.eff_data.summary.mtd_costing_eff/validUnits.length);
                }
                if(this.eff_data.summary.daily_actual_eff > 0 && validUnits.length > 1) {
                    this.eff_data.summary.daily_actual_eff = (this.eff_data.summary.daily_actual_eff/validUnits.length);
                }
                if(this.eff_data.summary.mtd_actual_eff > 0 && validUnits.length > 1) {
                    this.eff_data.summary.mtd_actual_eff = (this.eff_data.summary.mtd_actual_eff/validUnits.length);
                }
                if(this.eff_data.summary.daily_avg_man_hrs > 0 && validUnits.length > 1) {
                    this.eff_data.summary.daily_avg_man_hrs = parseFloat(this.eff_data.summary.daily_avg_man_hrs/validUnits.length).toFixed(2);
                }
                if(this.eff_data.summary.mtd_avg_man_hrs > 0 && validUnits.length > 1) {
                    this.eff_data.summary.mtd_avg_man_hrs = parseFloat(this.eff_data.summary.mtd_avg_man_hrs/validUnits.length).toFixed(2);
                }
                if(this.eff_data.summary.daily_avg_w_h > 0 && validUnits.length > 1) {
                    this.eff_data.summary.daily_avg_w_h = parseFloat(this.eff_data.summary.daily_avg_w_h/validUnits.length).toFixed(2);
                }
                if(this.eff_data.summary.mtd_avg_w_h > 0 && validUnits.length > 1) {
                    this.eff_data.summary.mtd_avg_w_h = parseFloat(this.eff_data.summary.mtd_avg_w_h/validUnits.length).toFixed(2);
                }
                /*setTimeout(() => {
                      this.efficiencyLineChart();
                }, 1500);*/
                this.$nextTick(() => {
                    setTimeout(() => {
                      this.efficiencyLineChart();
                    }, 1200);
                });
            }
        },
        efficiencyLineChart() {

            const effiChartContainer = this.$refs.EfficiencyLineChart;
            if (!effiChartContainer) return;
            if (this.effiChart) {
              this.effiChart.dispose();
            }

            const chart = echarts.init(effiChartContainer);

            this.eff_data.date_wise_summary = {};

            Object.keys(this.eff_data.date_wise_data).forEach(date => {
                if (!this.eff_data.date_wise_summary[date]) {
                    this.eff_data.date_wise_summary[date] = {
                        plan_eff: 0,
                        actual_eff: 0,
                    };
                }
                const validUnits = this.fields.unit.filter(v => v !== undefined && v !== 8);
                validUnits.forEach(unit => {
                    const unitData = this.eff_data.date_wise_data[date][unit] || {};
                    this.eff_data.date_wise_summary[date].plan_eff += unitData.plan_eff || 0;
                    this.eff_data.date_wise_summary[date].actual_eff += unitData.actual_eff || 0;
                });

                // const unitCount = this.fields.unit.length;
                const unitCount = this.fields.unit.filter(v => v !== undefined && v !== 8);
                if (unitCount.length > 0) {
                    this.eff_data.date_wise_summary[date].plan_eff = parseFloat(
                        (this.eff_data.date_wise_summary[date].plan_eff / unitCount.length).toFixed(2)
                    );
                    this.eff_data.date_wise_summary[date].actual_eff = parseFloat(
                        (this.eff_data.date_wise_summary[date].actual_eff / unitCount.length).toFixed(2)
                    );
                }
            });

            const labels = Object.keys(this.eff_data.date_wise_summary).sort();

            const actualData = labels.map(date => this.eff_data.date_wise_summary[date].actual_eff);
            const planData = labels.map(date => this.eff_data.date_wise_summary[date].plan_eff);
            let targetValue = 80;
            if (this.fields.unit[0] === '2' || this.fields.unit[0] === '3') {
              targetValue = 60;
            }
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
                // data: ['Planned Efficiency', 'Actual Efficiency', 'Target Benchmark']
                data: [
                    'Planned Efficiency',
                    'Actual Efficiency',
                    {
                      name: 'Target Benchmark',
                    }
                ],
              },
              grid: {
                left: '3%',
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
                name: 'Efficiency %',
                min: 0,
                max: 100
              },
              series: [
                
                {
                    name: 'Planned Efficiency',
                    type: 'line',
                    data: planData,
                    smooth: true,
                    lineStyle: { color: '#2196F3' },
                    itemStyle: { color: '#2196F3' }
                },
                {
                  name: 'Actual Efficiency',
                  type: 'line',
                  data: actualData,
                  smooth: true,
                  lineStyle: { color: '#4CAF50' },
                  itemStyle: { color: '#4CAF50' },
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
                  name: `Target Benchmark`,
                  type: 'line',
                  data: new Array(labels.length).fill(targetValue),
                  lineStyle: {
                    // color: '#ffcc00',
                    color: '#FFD700',
                    type: 'dashed',
                    width: 2,
                    shadowColor: 'rgba(255, 204, 0, 0.7)',
                    shadowBlur: 6
                  },
                  itemStyle: { color: '#ffcc00' },
                  symbol: 'none',
                  label: {
                    show: true,
                    position: 'end',
                    formatter: params => params.dataIndex === labels.length - 1 ? `Target ${targetValue}%` : '',
                    color: '#ff0000',
                    fontWeight: 'bold',
                    fontSize: 12,
                    backgroundColor: 'rgba(255, 255, 0, 0.8)',
                    padding: [2, 5],
                    borderRadius: 3
                  },
                  tooltip: { show: false },
                  z: 10
                }
                // {
                //     name: 'Target 80%',
                //     type: 'line',
                //     data: new Array(labels.length).fill(80),  // constant value
                //     lineStyle: {
                //       color: '#ffe000',
                //       type: 'dashed',
                //       width: 2
                //     },
                //     symbol: 'none',
                //     label: {
                //       show: true,
                //       position: 'end',
                //       formatter: 'Target 80%',
                //       color: '#ffe000',
                //       fontWeight: 'bold'
                //     },
                //     tooltip: {
                //       show: false
                //     },
                //     z: 1
                // }
                // {
                //   name: `Target ${targetValue}%`,
                //   type: 'line',
                //   data: new Array(labels.length).fill(targetValue),
                //   lineStyle: {
                //     color: '#ffe000',
                //     type: 'dashed',
                //     width: 2
                //   },
                //   symbol: 'none',
                //   symbolSize: 1,
                //   label: {
                //     show: true,
                //     // position: [2, -5],
                //     position: 'end',
                //     formatter: (params) => {
                //       return params.dataIndex === labels.length - 1 ? `Target ${targetValue}%` : '';
                //     },
                //     color: 'red',
                //     fontWeight: 'bold',
                //     fontSize: 12,
                //     rotate: 75
                //   },
                //   tooltip: {
                //     show: false
                //   },
                //   z: 10
                // }
              ]
            };

            chart.setOption(options);
            // this.effiChart = chart;
            setTimeout(() => chart.resize(), 100);
            this.effiChart = chart;
            window.addEventListener('resize', () => chart.resize());
        },
        otLineChart() {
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

              this.fields.unit.forEach(unit => {
                const unitData = this.load_data.date_wise_ot[date][unit] || {};
                this.load_data.date_wise_ot_summary[date].plan_avg_ot += parseFloat(unitData.plan_avg_ot) || 0;
                this.load_data.date_wise_ot_summary[date].achieve_avg_ot += parseFloat(unitData.achieve_avg_ot) || 0;
              });

              const unitCount = this.fields.unit.length;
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

              this.fields.unit.forEach(unit => {
                const unitData = this.load_data.section_wise_ot[section][unit] || {};
                this.load_data.section_wise_ot_summary[section].plan_ot_hour += parseFloat(unitData.plan_ot_hour) || 0;
                this.load_data.section_wise_ot_summary[section].achive_ot_hour += parseFloat(unitData.achive_ot_hour) || 0;
              });

              const unitCount = this.fields.unit.length;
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
        targetBarChart() {
            const shipChartContainer = this.$refs.shipmentBarChart;
            if (!shipChartContainer) return;

            if (this.targetChart) {
                this.targetChart.dispose();
            }
            const chart = echarts.init(shipChartContainer);

            this.load_tar_arch.target_summary = {};

            Object.keys(this.load_tar_arch.target_data).forEach(byr => {
                if (!this.load_tar_arch.target_summary[byr]) {
                  this.load_tar_arch.target_summary[byr] = {b_id: 0, target: 0, deviation: 0 };
                }

                this.fields.unit.forEach(unit => {
                  const unitData = this.load_tar_arch.target_data[byr][unit] || {};
                  this.load_tar_arch.target_summary[byr].b_id = parseFloat(unitData.b_id) || 0;
                  this.load_tar_arch.target_summary[byr].target += parseFloat(unitData.target) || 0;
                  this.load_tar_arch.target_summary[byr].deviation += parseFloat(unitData.deviation || unitData.deviation) || 0;

                });
            });
            const labels = Object.keys(this.load_tar_arch.target_summary).sort();

            const buyerData = labels.map(byr => ({
                buyer: byr,
                b_id: this.load_tar_arch.target_summary[byr].b_id,
                target: this.load_tar_arch.target_summary[byr].target,
                deviation: this.load_tar_arch.target_summary[byr].deviation,
            }))
              // Exclude zero deviation buyers
            .filter(d => d.deviation !== 0)
              // Sort by absolute deviation descending (largest deviation first)
            .sort((a, b) => Math.abs(b.deviation) - Math.abs(a.deviation));
              // Extract arrays for chart
            const filteredLabels = buyerData.map(d => d.buyer);
            const filteredByr = buyerData.map(d => d.b_id);
            const filteredTargetData = buyerData.map(d => d.target);
            const filteredDeviationData = buyerData.map(d => d.deviation);

            const option = {
                title: {
                  text: 'Buyer-wise Shipment Analysis',
                  left: 'center',
                },
                /*tooltip: {
                    trigger: 'axis',
                    axisPointer: { type: 'shadow' },
                    formatter: params => {
                        let tooltip = params[0].name + '<br/>';
                        params.forEach(p => {
                          tooltip += `${p.seriesName}: ${p.value}<br/>`;
                        });
                        return tooltip;
                    },
                },*/
                tooltip: {
                    trigger: 'item',
                    formatter: params => {
                      if (params.seriesName === 'Deviation') {
                        const index = params.dataIndex;
                        const buyer = filteredLabels[index];
                        const target = filteredTargetData[index];
                        const deviation = filteredDeviationData[index];
                        return `
                          Buyer ${buyer}<br/>
                          Target: ${target}<br/>
                          Deviation: ${deviation}
                        `;
                      }
                      return '';
                    },
                },
                // legend: {
                //   data: ['Target', 'Deviation'],
                //   top: 30,
                // },
                grid: {
                  left: '3%',
                  right: '4%',
                  bottom: '10%',
                  containLabel: true,
                },
                xAxis: {
                  type: 'category',
                  // data: labels,
                  data: filteredLabels.map(b => `${b}`),
                  axisLabel: {
                    rotate: 30,
                    interval: 0,
                  },
                },
                yAxis: {
                  type: 'value',
                  name: 'Quantity',
                  splitLine: { show: true },
                  axisLine: { onZero: true },
                },
                series: [
                  // {
                  //   name: 'Target',
                  //   type: 'bar',
                  //   stack: 'total',
                  //   itemStyle: { color: '#5470C6' },
                  //   data: filteredTargetData,
                  //   tooltip: { show: false },
                  // },
                  {
                    name: 'Deviation',
                    type: 'bar',
                    stack: 'total',
                    color: '#EE6666',
                    barMaxWidth: 50,
                    itemStyle: {
                      color: params => (params.value >= 0 ? '#91CC75' : '#EE6666'),
                    },
                    data: filteredDeviationData,
                    tooltip: { show: true },
                  },
                ],
            };

            chart.setOption(option);
            this.targetChart = chart;
            chart.on('click', params => {
                if (params.seriesName === 'Deviation') {
                  const buyerName = filteredLabels[params.dataIndex];
                  const target = filteredTargetData[params.dataIndex];
                  const deviation = filteredDeviationData[params.dataIndex];
                  const bId = filteredByr[params.dataIndex];
                  this.onShipmentBarClick({ bId, buyerName, target, deviation });
                }
            });
            this.$nextTick(() => {
                chart.resize();
            });
            window.addEventListener('resize', () => chart.resize());
        },
        onSetDate(type) {
            this.fields.setModal = type
            $("#dateRangeModal").modal('show')
        },
        async onShipmentBarClick({ bId, buyerName, target, deviation }) {
            this.modal_result.loader = true;
            this.modal_result.title = buyerName;
            $("#right_modal_common").modal('show');
            let data = {
                prod_start_date: this.fields.prod_start_date,
                prod_end_date: this.fields.prod_end_date,
                b_id: bId
            };
            await axios.get(this.url+'/production/buyer-wise-po-list', {
                params: data
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.modal_result.data = response.data.data;
                    this.modal_result.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_data.loader = false;
            })
        },
        changePreviewProd() {
            $("#dateRangeModal").modal('hide')
            if(this.fields.setModal == 'month') {
                if(this.fields.prod_month == null) {
                    return;
                }
                const date = moment(this.fields.prod_month + '-01', 'YYYY-MM-DD');
                if (date.isValid()) {
                    this.fields.prod_start_date = date.startOf('month').format('YYYY-MM-DD');
                    this.fields.prod_end_date = date.endOf('month').format('YYYY-MM-DD');
                }
            }else {
                if(this.fields.prod_start_date == null || this.fields.prod_end_date == null) {
                    return;
                }
            }
            
        },
        onChangeBaseUnit(unit) {
            this.fields.report_base_unit = unit;
            this.loadShipment('change');
        },
        onClickAttDetails() {
            this.hrReportModal = true;
            // $("#hr-report-content").modal('show');
        },
        async targetShipmentDetails(type, total_qty, bId = null, buyerName = null) {
            if(parseInt(total_qty) == 0) {
                return ;
            }
            this.modal_result.loader = true;
            this.modal_result.title = buyerName??'ALL';
            this.modal_result.type = type;
            this.modal_result.total_qty = total_qty;
            $("#right_modal_common").modal('show');
            let data = {
                fields: this.fields,
                type: type,
                b_id: bId
            };
            await axios.get(this.url+'/production/target-shipment-details', {
                params: data
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.modal_result.data = response.data.data;
                    this.modal_result.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_data.loader = false;
            })
        },
        shipPercentage(target, ship) {
            target = Number(target);
            ship = Number(ship);

            if (target > 0) {
                return ((ship / target) * 100).toFixed(2) + '%';
            } else if (target === 0 && ship > 0) {
                return '∞';
            }
            return '0%';
        },
        async otHourDetails(type) {
            $("#otDetailsModal").modal('show');
            this.ot_result.loader = true;
            let data = {
                type: type,
                fields: this.fields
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
        },
        shipmentMonitoringReportData()
        {
            this.shipmentMonitoringSearchParams = {
                unit_id: 1,
                production_month:this.fields.prod_month
            };
            this.shipmentMonitoring = true;
        },
        hourlyProdData() {
            this.hourly_report_flag=false;
            setTimeout(() => {
              this.hourly_report_flag = true;
            }, 500);
        },
        unitChangeHourlyReport(unitId) {
            this.hourly_data.unit_id = unitId;
            this.hourlyProdData();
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
</style>
