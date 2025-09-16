<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col pb-0">
                        <span class="header-title">Top Sheet</span>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id" :filterable="true"
                                :options="Object.values(data.units)" id="unit" placeholder="Type to search unit ...">
                            </v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required">
                            <input type="date" v-model="fields.production_date" class="form-control" id="incentive-date"
                                required />
                            <label for="incentive-date">Production Date</label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.shift_id" label="label"
                                :reduce="item => item.value" :filterable="true"
                                :options="[{value: 1, label: 'Day'}, {value: 2, label: 'Night'}]" id="shift" placeholder="Select a Shift">
                            </v-select>
                            <label for="shift">Shift</label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="getListData()">
                                <i class="fa fa-cogs" aria-hidden="true"></i>
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel panel-info" id="report-section-container">
            <div class="panel-body">
                <div class="row" v-if="loading">
                    <div class="col">
                        <div class="panel">
                            <div class="panel-body pt-5">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="row">
                    <div class="col-md-12 pb-1">
                        <div class="panel" style="border:1px solid #dee2e6;border-radius:0 !important;">
                            <div class="panel-heading text-center bg-primary">
                                <h4 class="font-weight-bold text-white">Sewing Production & Efficiency Dashboard</h4>
                            </div>
                            <div class="panel-body" style="border-radius:0 !important;">
                                <div class="row" style="margin-left:-20px !important;margin-right:-20px !important;">

                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="p-2" style="width:10%;display:flex;flex-direction:column;">
                                                <div class="panel text-center"
                                                    style="width:100%;box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                    <div class="panel-heading  bg-primary text-center"
                                                        style="padding-top: 7px;height: 30px;border-radius: 10px 10px 0 0;">
                                                        <h6 class="mb-3 font-weight-bold text-white"
                                                            style="font-size: 10px;color: black; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="Plan Target Qty">Plan Target Qty</h6>
                                                    </div>
                                                    <div class="panel-body text-center"
                                                        style="padding-top: 5px;height: 40px;"><b
                                                            style="font-size:15px;">{{ numberFormat(input_field.total_day_plan_target, 2, '.', ',') }}</b>
                                                    </div>
                                                </div>
                                                <div class="panel text-center"
                                                    style="width:100%;box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                    <div class="panel-heading  bg-primary text-center"
                                                        style="padding-top: 7px;height: 30px;border-radius: 10px 10px 0 0;">
                                                        <h6 class="mb-3 font-weight-bold text-white"
                                                            style="font-size: 10px;color: black; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="Achievement Qty">Achievement Qty</h6>
                                                    </div>
                                                    <div class="panel-body text-center"
                                                        style="padding-top: 5px;height: 40px;"><b
                                                            style="font-size:15px;">{{ numberFormat(input_field.total_day_output, 2, '.', ',') }}</b>
                                                    </div>
                                                </div>
                                                <div class="panel text-center"
                                                    style="width:100%;box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                    <div class="panel-heading  bg-primary text-center"
                                                        style="padding-top: 7px;height: 30px;border-radius: 10px 10px 0 0;">
                                                        <h6 class="mb-3 font-weight-bold text-white"
                                                            style="font-size: 10px;color: black; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="Deviation Qty">Deviation Qty</h6>
                                                    </div>
                                                    <div class="panel-body text-center"
                                                        style="padding-top: 5px;height: 40px;"><b
                                                            style="font-size:15px;" :class="input_field.total_day_output - input_field.total_day_plan_target < 0 ? 'text-danger': 'text-success'">{{ numberFormat((input_field.total_day_output - input_field.total_day_plan_target), 2, '.', ',') }}</b>
                                                    </div>
                                                </div>
                                                <div class="panel text-center"
                                                    style="width:100%;box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                    <div class="panel-heading  bg-primary text-center"
                                                        style="padding-top: 7px;height: 30px;border-radius: 10px 10px 0 0;">
                                                        <h6 class="mb-3 font-weight-bold text-white"
                                                            style="font-size: 10px;color: black; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="Eff. Achievement">Eff. Achievement</h6>
                                                    </div>
                                                    <div class="panel-body text-center"
                                                        style="padding-top: 5px;height: 40px;"><b
                                                            style="font-size:15px;" v-text="`${parseFloat(snap_total.line_efficiency) > 0 ? snap_total.line_efficiency : input_field.total_day_avg_eff}%`"></b>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2" style="width:90%;">
                                                <div class="row px-2">
                                                    <div class="p-2" style="width:45%;">
                                                        <div class="panel"
                                                            style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                            <div class="panel-heading  bg-primary text-center"
                                                                style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                                <h6 class="mb-3 font-weight-bold text-white"
                                                                    style="font-size: 12px;color: black;">Floor wise
                                                                    Production Target vs Achievement</h6>
                                                            </div>
                                                            <div class="panel-body">
                                                                <div ref="barChart" style="width: 100%; height: 257px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-2" style="width:30%;">
                                                        <div class="panel"
                                                            style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                            <div class="panel-heading  bg-primary text-center"
                                                                style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                                <h6 class="mb-3 font-weight-bold text-white" style="font-size: 12px;color: black;">MTD Earn vs Cost ({{ input_field.unit_name }})</h6>
                                                            </div>
                                                            <div class="panel-body">
                                                                <div ref="pieChart" style="width: 100%; height: 257px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="p-2" style="width:25%;">
                                                        <div class="panel"  style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                            <div class="panel-heading  bg-primary text-center"
                                                                style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;"></div>
                                                            <div class="panel-body" style=" height: 287px;">
                                                                <div><b>Month: </b>
                                                                    {{ input_field.production_date ? dateFormatMonth(input_field.production_date) : '' }}
                                                                </div>
                                                                <div><b>Duration:
                                                                    </b>{{ input_field.production_date ? dateFormat(input_field.production_date) : '' }}
                                                                    to
                                                                    {{ input_field.production_date ? dateFormat(input_field.production_date) : '' }}
                                                                </div>
                                                                <div><b>Manpower Budget: </b> Person</div>
                                                                <div><b>Preset: </b> Person</div>
                                                                <div><b>Deviation: </b> Person</div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-0">
                                            <template v-if="input_field.data.length == 0">
                                                <div class="col-md-12"></div>
                                            </template>
                                            <template v-else>
                                                <div class="col-md-12 pt-0 px-2 pb-2"
                                                    style="display:flex;justify-content:space-between;" :style="`${ input_field.data.length > 6 ? 'flex-warp:wrap;' : ''}`">
                                                    <template v-for="(item, i) in input_field.data">
                                                        <div class="text-center font-weight-bold p-0 m-2" :key="i"
                                                            style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;"
                                                            :style="`width:${ input_field.data.length > 6 ? 15 : (100/ input_field.data.length)}%;`">
                                                            <div class="panel">
                                                                <div class="panel-heading bg-primary"
                                                                    style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                                    <h6 class="mb-3 font-weight-bold text-white" style="font-size: 10px;color: black;">Eff. Achievement-{{ item.hr_floor_name }}</h6>
                                                                </div>
                                                                <div class="panel-body">
                                                                    <svg :width="width" :height="height"
                                                                        class="progress-ring">
                                                                        <circle :cx="radius" :cy="radius"
                                                                            :r="radius - strokeWidth / 2"
                                                                            fill="transparent" stroke="#ccc"
                                                                            :stroke-width="strokeWidth"></circle>
                                                                        <circle :cx="radius" :cy="radius"
                                                                            :r="radius - strokeWidth / 2"
                                                                            fill="transparent" :stroke="color"
                                                                            :stroke-width="strokeWidth"
                                                                            :stroke-dasharray="circumference"
                                                                            :stroke-dashoffset="circumference * (1 - item.eff_day/100)">
                                                                        </circle>
                                                                        <text :x="radius" :y="0" text-anchor="middle"
                                                                            dy="1.6em" fill="#333"
                                                                            :style="{ fontSize: '24px' }"
                                                                            transform="rotate(90, 40, 40)">
                                                                            {{ item.eff_day }}%
                                                                        </text>
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>

                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <div class="col-md-12 text-right">
                            <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                            <!-- <a type="button" class="btn btn-success btn-sm"
                                :href="'/ind_eng/top_sheet_excel_data/' + fields.unit_id + '/' + fields.production_date"
                                tabindex="0" style="color: white;" target="_blank">
                                <i class="fa fa-file-excel-o"></i>
                            </a> -->
                        </div>
                        <div id="printArea">
                            <table class="table table-hover table-bordered table-sm" border="1">
                                <thead>
                                    <tr class="sticky-top">
                                        <th scope="col" class="t_head" rowspan="2">Floor</th>
                                        <th scope="col" class="t_head" rowspan="2">Present MP</th>
                                        <th scope="col" class="t_head" colspan="2">W. Hour</th>
                                        <th scope="col" class="t_head" colspan="3">Day Qty.</th>
                                        <th scope="col" class="t_head" colspan="3">Month Qty</th>
                                        <th scope="col" class="t_head" colspan="4">SAH Status</th>
                                        <th scope="col" class="t_head" colspan="2">Man Hours</th>
                                        <th scope="col" class="t_head" colspan="6">Efficiency (%)</th>
                                        <!-- <th scope="col" class="t_head" colspan="3">Profit/Loss</th> -->
                                    </tr>
                                    <tr class="sticky-top">
                                        <th scope="col" class="t_head">Day</th>
                                        <th scope="col" class="t_head">MTD</th>
                                        <th scope="col" class="t_head">Plan Tgt.</th>
                                        <th scope="col" class="t_head">Output</th>
                                        <th scope="col" class="t_head">Devi.</th>
                                        <th scope="col" class="t_head">MTD Plan</th>
                                        <th scope="col" class="t_head">MTD Output</th>
                                        <th scope="col" class="t_head">MTD Devi.</th>
                                        <th scope="col" class="t_head">Plan Day SAH</th>
                                        <th scope="col" class="t_head">Day Achieve SAH</th>
                                        <th scope="col" class="t_head">Plan MTD SAH</th>
                                        <th scope="col" class="t_head">MTD Achieve SAH</th>
                                        <th scope="col" class="t_head">Day Hours</th>
                                        <th scope="col" class="t_head">MTD Hours</th>
                                        <th scope="col" class="t_head">Plan Day%</th>
                                        <th scope="col" class="t_head">Plan MTD %</th>
                                        <template v-if="input_field.costing_effi_displayable">
                                            <th scope="col" class="t_head">Costing Day%</th>
                                            <th scope="col" class="t_head">Costing MTD %</th>
                                        </template>
                                        <th scope="col" class="t_head">Achieve Day%</th>
                                        <th scope="col" class="t_head">Achieve MTD %</th>
                                        <!-- <th scope="col" class="t_head">Earn MTD</th>
                                        <th scope="col" class="t_head">Cost MTD</th>
                                        <th scope="col" class="t_head">P/L- MTD</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="input_field.data.length == 0">
                                        <td colspan="21">No Data Found!</td>
                                    </tr>
                                    <template v-for="(item, line_index) in input_field.data">
                                        <tr>
                                            <th scope="row">{{ item.hr_floor_name }}</th>
                                            <td>{{ item.present_mp }}</td>
                                            <!-- <td>{{ numberFormat(parseFloat(item.day_man_hrs) / parseFloat(item.present_mp), 2, '.', ',')  }}</td> -->
                                            <td>{{ numberFormat(parseFloat(item.day_man_hrs_in_floor), 2, '.', ',') }}</td>
                                            <td>{{ item.monthly_day_working_hour }}</td>
                                            <td>{{ numberFormat(item.plan_target, 0, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.output_qty, 0, '.', ',') }}</td>
                                            <td
                                                :class="(parseFloat(item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)) - parseFloat(item.plan_target == null || isNaN(item.plan_target) ? 0 : parseFloat(item.plan_target))) < 0 ? 'text-danger' : 'text-success'">
                                                {{
                                                    numberFormat(parseFloat(item.output_qty == null || isNaN(item.output_qty) ? 0 :
                                                        parseFloat(item.output_qty)) -
                                                    parseFloat(item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                        parseFloat(item.plan_target)), 0, '.', ',')
                                                }}
                                            </td>
                                            <td>{{ numberFormat(item.monthly_plan_target, 0, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.monthly_output_qty, 0, '.', ',') }}</td>
                                            <td
                                                :class="(parseFloat(item.monthly_output_qty == null || isNaN(item.monthly_output_qty) ? 0 : parseFloat(item.monthly_output_qty)) - parseFloat(item.monthly_plan_target == null || isNaN(item.monthly_plan_target) ? 0 : parseFloat(item.monthly_plan_target))) < 0 ? 'text-danger' : 'text-success'">
                                                {{ numberFormat(parseFloat(item.monthly_output_qty == null || isNaN(item.monthly_output_qty) ? 0
                                                    : parseFloat(item.monthly_output_qty)) - parseFloat(item.monthly_plan_target == null
                                                        || isNaN(item.monthly_plan_target) ? 0 : parseFloat(item.monthly_plan_target)), 0, '.', ',') }}
                                            </td>
                                            <td>{{ numberFormat(item.plan_day_sah, 2, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.day_achieve_sah, 2, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.monthly_plan_day_sah, 2, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.monthly_day_achieve_sah, 2, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.total_man_hrs, 2, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.monthly_day_man_hrs, 2, '.', ',') }}</td>
                                            <td style="background-color: #fffacc;">{{ item.plan_eff_day }}%</td>
                                            <td style="background-color: #fffacc;">{{ item.plan_eff_mtd }}%</td>
                                            <template v-if="input_field.costing_effi_displayable">
                                                <td style="background-color: #ffeaea;" data-formula="COSTING SAH / DAY MAN HRS * 100" :data-calculation="`${item.costing_sah} / ${item.total_man_hrs} * 100`">{{ item.costing_eff_day??0 }}%</td>
                                                <td style="background-color: #ffeaea;">{{ item.costing_eff_mtd??0 }}%</td>
                                            </template>
                                            <td style="background-color: #c7eed8;">{{ item.eff_day }}%</td>
                                            <td style="background-color: #c7eed8;">{{ numberFormat(item.eff_mtd, 2, '.', ',') }}%</td>
                                            <!-- <td>{{ numberFormat(item.earn_mtd, 2, '.', ',') }}</td>
                                            <td>{{ numberFormat(item.cost_mtd, 2, '.', ',') }}</td>
                                            <td
                                                :class="(parseFloat(item.earn_mtd == null || isNaN(item.earn_mtd) ? 0 : parseFloat(item.earn_mtd)) - parseFloat(item.cost_mtd == null || isNaN(item.cost_mtd) ? 0 : parseFloat(item.cost_mtd))) < 0 ? 'text-danger' : 'text-success'">
                                                {{
                                                    numberFormat(parseFloat(parseFloat(item.earn_mtd == null || isNaN(item.earn_mtd) ? 0 :
                                                        parseFloat(item.earn_mtd)) -
                                                        parseFloat(item.cost_mtd == null || isNaN(item.cost_mtd) ? 0 :
                                                            parseFloat(item.cost_mtd))), 2, '.', ',')
                                                }}
                                            </td> -->

                                        </tr>

                                    </template>
                                    <tr>
                                        <td style="font-weight: 700;">Total</td>
                                        <td style="font-weight: 700;" v-text="totalPresentManPower(input_field.data)"></td>
                                        <td
                                            style="font-weight: 700;"
                                            v-if="snap_total.total_day_man_hrs != null && parseInt(snap_total.total_day_man_hrs) > 0"
                                            :data-day-man-hrs="snap_total.total_day_man_hrs"
                                            :data-total-present-man-power="totalPresentManPower(input_field.data)"
                                            v-text="totalPresentManPower(input_field.data) > 0 
                                                ? numberFormat(snap_total.total_day_man_hrs / totalPresentManPower(input_field.data), 2, '.', ',') 
                                                : 0">
                                        </td>

                                        <td
                                            style="font-weight: 700;"
                                            v-else
                                            :data-day-man-hrs="summary.total_day_man_hrs"
                                            :data-total-present-man-power="totalPresentManPower(input_field.data)"
                                            v-text="totalPresentManPower(input_field.data) > 0 
                                                ? numberFormat(summary.total_day_man_hrs / totalPresentManPower(input_field.data), 2, '.', ',') 
                                                : 0">
                                        </td>

                                        <!-- <td style="font-weight: 700;" v-if="snap_total.total_day_man_hrs != undefined && snap_total.total_day_man_hr != null && parseInt(snap_total.total_day_man_hr) > 0" :data-day-man-hrs="snap_total.total_day_man_hrs" :data-total-present-man-power="totalPresentManPower(input_field.data)" v-text="totalPresentManPower(input_field.data) > 0 ? numberFormat(snap_total.total_day_man_hrs / totalPresentManPower(input_field.data), 2, '.', ',') : 0"></td>
                                        <td style="font-weight: 700;" v-else :data-day-man-hrs="summary.total_day_man_hrs" :data-total-present-man-power="totalPresentManPower(input_field.data)" v-text="totalPresentManPower(input_field.data) > 0 ? numberFormat(summary.total_day_man_hrs / totalPresentManPower(input_field.data), 2, '.', ',') : 0"></td> -->
                                        <td style="font-weight: 700;" v-text="totalMtdManPower(input_field.data) > 0 ? numberFormat(summary.mtd_total_day_man_hrs / totalMtdManPower(input_field.data), 2, '.', ',') : 0"></td>
                                        <!-- <td style="font-weight: 700;" v-text="totalMtd(input_field.data)"></td> -->
                                        <td style="font-weight: 700;" v-text="summary.total_plan_target"></td>
                                        <td style="font-weight: 700;" v-text="totalOutputQty(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-html="totalDayDeviation(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-text="totalMonthlyPlanTarget(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-text="totalMonthlyOutputQty(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-html="totalMonthlyDeviation(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-text="summary.total_plan_sah"></td>
                                        <!-- <td style="font-weight: 700;" v-text="totalDayAchieveSah(input_field.data)"></td> -->
                                        <td style="font-weight: 700;" >{{ snap_total.day_sah && snap_total.day_sah > 0 ? snap_total.day_sah : totalDayAchieveSah(input_field.data) }}</td>
                                        <td style="font-weight: 700;" v-text="totalMonthlyPlanSah(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-text="totalMonthlyAchieveSah(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-text="snap_total.total_day_man_hrs ?? summary.total_day_man_hrs"></td>
                                        <!-- <td style="font-weight: 700;" v-text="summary.total_day_man_hrs"></td> -->
                                        <td style="font-weight: 700;" v-text="totalMtdHrs(input_field.data)"></td>
                                        <!-- <td style="font-weight: 700;" v-text="`${input_field.total_day_avg_eff}%`"></td> -->         
                                        <td style="font-weight: 700; background-color:#fffacc;" v-text="`${input_field.total_plan_day_eff}%`"></td>
                                        <td style="font-weight: 700; background-color:#fffacc;" v-text="`${input_field.total_plan_month_eff}%`"></td>
                                        <template v-if="input_field.costing_effi_displayable">
                                            <td style="font-weight: 700; background-color:#ffeaea;" data-formula="COSTING SAH / DAY MAN HRS * 100" :data-calculation="`${input_field.total_costing_sah} / ${snap_total.total_day_man_hrs ?? summary.total_day_man_hrs} * 100`" v-text="`${input_field.total_costing_day_eff??0}%`"></td>
                                            <td style="font-weight: 700; background-color:#ffeaea;" data-formula="MTD COSTING SAH / MTD DAY MAN HRS * 100" :data-calculation="`${input_field.total_costing_sah_mtd} / ${totalMtdHrs(input_field.data)} * 100`" v-text="`${input_field.total_costing_month_eff??0}%`"></td>
                                        </template>
                                        <td style="font-weight: 700; background-color: #c7eed8;" v-text="`${parseFloat(snap_total.line_efficiency) > 0 ? snap_total.line_efficiency : input_field.total_day_avg_eff}%`"></td>
                                        <td style="font-weight: 700; background-color: #c7eed8;" v-text="`${numberFormat(totalMonthlyAchieveSah(input_field.data, false) / totalMtdHrs(input_field.data, false) * 100, 2, '.', ',')}%`"></td>
                                        <!-- <td style="font-weight: 700;" v-text="totalEarnMtd(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-text="totalCostMtd(input_field.data)"></td>
                                        <td style="font-weight: 700;" v-html="totalPLMtd(input_field.data)"></td> -->
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart } from 'echarts/charts';
import { PieChart } from 'echarts/charts';
import { TooltipComponent, GridComponent,TitleComponent,LegendComponent  } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';

// Register the necessary components
echarts.use([BarChart, PieChart, TooltipComponent, GridComponent, CanvasRenderer,TitleComponent,LegendComponent  ]);

export default {
    name: "IE_Top_Sheet_List",

    data() {
        return {
            loading:false,
            yesterday: null,
            fields: {
                unit_id: null,
                production_date: null,
                shift_id: 1,
            },
            input_field: {
                unit_name: null,
                production_date: null,
                unit_id: null,
                data: [],
                total_day_plan_target:0,
                total_day_output:0,
                total_earn_mtd:0,
                total_cost_mtd:0,
                total_day_avg_eff:0,
                unit_day_man_hrs: 0,
                total_costing_day_eff: 0,
                total_costing_month_eff: 0,
                total_costing_sah: 0,
                total_costing_sah_mtd: 0,
                costing_effi_displayable: false,
            },
            snap_total:{},
            width:100,
            height:100,
            size: 80,
            radius: 50,
            strokeWidth: 25,
            color: '#089bab', // Green color, change as needed
            progress: 40, // Change this to update the progress
            summary: {
                floor_plan_target: null,
                total_plan_target: null,
            }

        };
    },

    props: ["data"],

    mounted() {
        const date = new Date();
        const yesterday = new Date(date.getTime());
        yesterday.setDate(date.getDate() - 1);

        this.yesterday = yesterday.toISOString().slice(0, 10);
        this.fields.production_date = this.yesterday;
        this.fields.unit_id = this.data.auth_user_unit ? parseInt(this.data.auth_user_unit) : null;
        this.getListData();
        // this.barChart();
        // this.pieChart();
    },
    watch: {
    },
    created() {

    },
    computed: {
        circumference() {
            return 2 * Math.PI * (this.radius - this.strokeWidth / 2);
        },
        dashOffset() {
            const progress = this.progress / 100;
            return this.circumference * (1 - progress);
        },
    },
    methods: {
        excelDownload() {
            this.isDownload = true;
            setTimeout(function() {
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "TopSheetReport.xls";
                a.click();
            }, 200);

            setTimeout(function() { window.URL.revokeObjectURL(url); }, 300);

            let self = this;
            setTimeout(function() {
                self.isDownload = false;
            }, 500);
        },

        totalPresentManPower(data) {
            return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.present_mp) && value.present_mp != null && value.present_mp != "" ? value.present_mp : 0), 0);
        },

        totalMtdManPower(data) {
            return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.mtd_present_mp) && value.mtd_present_mp != null && value.mtd_present_mp != "" ? value.mtd_present_mp : 0), 0);
        },
        totalDay(data) {
            // // value.day_man_hrs / value.present_mp
            // let _data = Object.values(data);

            // let total = 0;
            // _data.map(d => {
            //     total += parseFloat(d.day_man_hrs) / parseFloat(d.present_mp);
            // });
            // return this.numberFormat(total / _data.length, 2, '.', ',');
            // // return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.day_working_hour) && value.day_working_hour != null && value.day_working_hour != "" ? value.day_working_hour : 0), 0);
            // value.day_man_hrs / value.present_mp
            let _data = Object.values(data);

            let total = 0;
            _data.map(d => {
                total += parseFloat(d.day_man_hrs) / parseFloat(d.present_mp);
            });
            return this.numberFormat(total / _data.length, 2, '.', ',');
            // return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.day_working_hour) && value.day_working_hour != null && value.day_working_hour != "" ? value.day_working_hour : 0), 0);
        },
        totalMtd(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.monthly_day_working_hour) && value.monthly_day_working_hour != null && value.monthly_day_working_hour != "" ? value.monthly_day_working_hour : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total / Object.values(data).length, 2, '.', ',');
            }

            return total;
        },
        totalPlanTarget(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.plan_target) && value.plan_target != null && value.plan_target != "" ? value.plan_target : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalOutputQty(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.output_qty) && value.output_qty != null && value.output_qty != "" ? value.output_qty : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalDayDeviation(data, isNumFormat = true) {
            let deviation = this.totalOutputQty(data, false) - this.totalPlanTarget(data, false);

            if (deviation < 0) {
                if (isNumFormat) {
                    return `<span class="text-danger">${this.numberFormat(deviation, 0, '.', ',')}</span>`;
                }

                return `<span class="text-danger">${deviation}</span>`;
            } else if (deviation > 0) {
                if (isNumFormat) {
                    return `<span class="text-success">${this.numberFormat(deviation, 0, '.', ',')}</span>`;
                }

                return `<span class="text-success">${deviation}</span>`;
            } else {
                if (isNumFormat) {
                    return this.numberFormat(deviation, 0, '.', ',');
                }

                return deviation;
            }
        },
        totalMonthlyPlanTarget(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.monthly_plan_target) && value.monthly_plan_target != null && value.monthly_plan_target != "" ? value.monthly_plan_target : 0), 0);
            if (isNumFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalMonthlyOutputQty(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.monthly_output_qty) && value.monthly_output_qty != null && value.monthly_output_qty != "" ? value.monthly_output_qty : 0), 0);
            if (isNumFormat) {
                return this.numberFormat(total, 0, '.', ',');
            }

            return total;
        },
        totalMonthlyDeviation(data, isNumFormat = true) {
            let deviation = this.totalMonthlyOutputQty(data, false) - this.totalMonthlyPlanTarget(data, false);

            if (deviation < 0) {
                if (isNumFormat) {
                    return `<span class="text-danger">${this.numberFormat(deviation, 0, '.', ',')}</span>`;
                }

                return `<span class="text-danger">${deviation}</span>`;
            } else if (deviation > 0) {
                if (isNumFormat) {
                    return `<span class="text-success">${this.numberFormat(deviation, 0, '.', ',')}</span>`;
                }

                return `<span class="text-success">${deviation}</span>`;
            } else {
                if (isNumFormat) {
                    return this.numberFormat(deviation, 0, '.', ',');
                }

                return deviation;
            }
        },
        totalDayPlanSah(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.plan_day_sah) && value.plan_day_sah != null && value.plan_day_sah != "" ? value.plan_day_sah : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalDayAchieveSah(data, isNumFormat = true) {
            console.log(data);
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.day_achieve_sah) && value.day_achieve_sah != null && value.day_achieve_sah != "" ? value.day_achieve_sah : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalMonthlyPlanSah(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.monthly_plan_day_sah) && value.monthly_plan_day_sah != null && value.monthly_plan_day_sah != "" ? value.monthly_plan_day_sah : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalMonthlyAchieveSah(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.monthly_day_achieve_sah) && value.monthly_day_achieve_sah != null && value.monthly_day_achieve_sah != "" ? value.monthly_day_achieve_sah : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalDayHrs(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.day_man_hrs) && value.day_man_hrs != null && value.day_man_hrs != "" ? value.day_man_hrs : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalMtdHrs(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.monthly_day_man_hrs) && value.monthly_day_man_hrs != null && value.monthly_day_man_hrs != "" ? value.monthly_day_man_hrs : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalEarnMtd(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.earn_mtd) && value.earn_mtd != null && value.earn_mtd != "" ? value.earn_mtd : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalCostMtd(data, isNumFormat = true) {
            let total = Object.values(data).reduce((total, value) => parseFloat(total) + parseFloat(!isNaN(value.cost_mtd) && value.cost_mtd != null && value.cost_mtd != "" ? value.cost_mtd : 0), 0);

            if (isNumFormat) {
                return this.numberFormat(total, 2, '.', ',');
            }

            return total;
        },
        totalPLMtd(data, isNumFormat = true) {
            let deviation = this.totalEarnMtd(data, false) - this.totalCostMtd(data, false);

            if (deviation < 0) {
                if (isNumFormat) {
                    return `<span class="text-danger">${this.numberFormat(deviation, 2, '.', ',')}</span>`;
                }

                return `<span class="text-danger">${deviation}</span>`;
            } else if (deviation > 0) {
                if (isNumFormat) {
                    return `<span class="text-success">${this.numberFormat(deviation, 2, '.', ',')}</span>`;
                }

                return `<span class="text-success">${deviation}</span>`;
            } else {
                if (isNumFormat) {
                    return this.numberFormat(deviation, 2, '.', ',');
                }

                return deviation;
            }
        },

        async getListData() {

            this.input_field.unit_name = null;
            this.input_field.production_date = null;
            this.input_field.data = [];
            this.loading = true;
            let self = this;
            if (this.fields.unit_id && this.fields.production_date) {
                await axios
                    .get(`/ind_eng/top_sheet/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        $("html, body").animate(
                            {
                                scrollTop: $("#report-section-container").offset().top - 50,
                            },
                            1500
                        );
                        if (response.data && response.data.value && response.data.value.length == 0) {
                            $.notify("No Record found.", "info");
                        }
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.production_date = response.data.production_date;
                        self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
                        self.input_field.total_day_plan_target = response.data.total_day_plan_target;
                        self.input_field.total_day_output = response.data.total_day_output;
                        self.input_field.total_earn_mtd = response.data.total_earn_mtd;
                        self.input_field.total_cost_mtd = response.data.total_cost_mtd;
                        self.input_field.total_day_avg_eff = response.data.total_day_avg_eff;
                        self.input_field.total_sah_for_efficienct = response.data.total_sah_for_efficienct;
                        self.input_field.unit_day_man_hrs = response.data.unit_day_man_hrs;
                        self.summary = response.data.summary;
                        self.snap_total = response.data.snapshot_total;
                        self.input_field.total_plan_day_eff = response.data.total_plan_day_eff;
                        self.input_field.total_plan_month_eff = response.data.total_plan_month_eff;
                        self.input_field.total_costing_day_eff = response.data.total_costing_day_eff;
                        self.input_field.total_costing_month_eff = response.data.total_costing_month_eff;
                        self.input_field.total_costing_sah = response.data.total_costing_sah;
                        self.input_field.total_costing_sah_mtd = response.data.total_costing_sah_mtd;
                        self.input_field.costing_effi_displayable = response.data.costing_effi_displayable;
                        self.loading = false;
                        // if(response.data.bar_chart.length > 0)
                        // {
                        setTimeout(() => {
                            self.barChart(response.data.bar_chart);
                            self.pieChart();
                        }, 2000);
                            
                        // }
                        
                    })
                    .catch(function (error) {
                        if (error && error.response && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, "error");
                        }
                        
                        self.loading = false;
                    });

            }
        },
        barChart(bar_chart_data) {
            // Get the chart container element
            const chartContainer = this.$refs.barChart;

            // Initialize ECharts instance
            const chart = echarts.init(chartContainer);

            // Define the chart options
            const options = {
                // title: {
                //     text: 'Bar Chart Example',
                // },
                xAxis: {
                    type: 'category',
                    data: bar_chart_data.map(item => item.floor),
                    // axisLabel: {
                    //     interval: 0, // Show all labels
                    //     rotate: 45, // Rotate labels by 45 degrees
                    // },
                    axisLabel: {
                        interval: 0, // Show all labels
                        rotate: 0, // Default rotation
                        rich: {
                            narrow: {
                                width: 30,
                                align: 'center',
                                verticalAlign: 'middle',
                                text: '\n',
                            },
                        },
                        formatter: function (value) {
                            const labelWidth = chartContainer.clientWidth / 5; // Assume similar width for all labels

                            // If the width is less than a threshold, do not rotate
                            if (labelWidth < 30) {
                                return value;
                            } else {
                                return '{narrow|' + value + '}';
                            }
                        },
                    },
                },
                yAxis: {
                    type: 'value',
                },
                series: [
                    {
                        name: 'Value',
                        type: 'bar',
                        data: bar_chart_data.map(item => item.target),
                        itemStyle: {
                            color: '#089bab',
                        },
                        label: {
                            show: true,
                            position: 'top', // Show labels on top of the bars
                        },
                    },
                    {
                        name: 'Value',
                        type: 'bar',
                        data: bar_chart_data.map(item => item.achieved),
                        itemStyle: {
                            color: '#ffa500',
                        },
                        label: {
                            show: true,
                            position: 'top', // Show labels on top of the bars
                        },
                    },

                ],
            };

            // Set the chart options
            chart.setOption(options);
        },
        pieChart() {

            let pieChartData = [
                { value: this.input_field.total_earn_mtd, name: 'Earn' },
                { value: this.input_field.total_cost_mtd, name: 'Cost' }
            ];
            // Get the chart container element
            const chartContainer = this.$refs.pieChart;

            // Initialize ECharts instance
            const chart = echarts.init(chartContainer);

            // Define the chart options
            const options = {
                // title: {
                //     text: 'Pie Chart Example',
                //     left: 'center',
                // },
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },

                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: '90%', // You can adjust the radius as needed
                        center: ['50%', '50%'],
                        data: pieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: this.formatCurrency(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => `${params.name} : ${params.data.formattedValue} \n (${params.percent}%)`,
                            position: 'inside', // Show labels inside the pie
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#089bab', '#ffa500'], // Change these to your desired colors
                    },
                ],
            };

            // Set the chart options
            chart.setOption(options);
        },
        formatCurrency(value) {
            // Format the number as currency with a dollar sign
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
            }).format(value);
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        dateFormatMonth(date)
        {
            return moment(date).format('MMMM-YYYY');
        }
    },
};
</script>
<style scoped>
.t_head {
    background: linear-gradient(to right, rgb(8, 155, 171) 0px, rgb(13, 181, 200) 100%);
    color: white;
}

.table-responsive {
    height: calc(100vh - 375px);
    text-align: center;
    white-space: nowrap;
}

.sticky-top {
    z-index: 0 !important;
}

.progress-ring {
  transform: rotate(-90deg);
  transform-origin: 50% 50%;
}
</style>
