<template>
    <div>
        <template v-if="details_data.day != undefined">
            <div class="row" v-if="details_data.day">
                <div class="col-md-12 pb-1">
                    <div class="panel" style="border:1px solid #dee2e6;border-radius:0 !important;">
                        <div class="panel-heading text-center bg-primary">
                            <h3 class="font-weight-bold text white">{{ details_data.day.unit_name }}</h3>
                            <h4 class="font-weight-bold text-white">Sewing Production & Efficiency Dashboard ({{ details_data.day.production_date ? dateFormat(details_data.day.production_date) : '' }}) | DAY SHIFT</h4>
                        </div>
                        <div class="panel-body py-0" style="border-radius:0 !important;">
                            <div class="row" style="margin-left:-20px !important;margin-right:-20px !important;" :id="`graph_content_${uk}`" :ref="`graph_content_${uk}`">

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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;">{{ numberFormat(details_data.day.total_day_plan_target, 2, '.', ',') }}</b>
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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;">{{ numberFormat(details_data.day.total_day_output, 2, '.', ',') }}</b>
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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;" :class="details_data.day.total_day_output - details_data.day.total_day_plan_target < 0 ? 'text-danger': 'text-success'">{{ numberFormat((details_data.day.total_day_output - details_data.day.total_day_plan_target), 2, '.', ',') }}</b>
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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;" v-text="`${parseFloat(details_data.day.snap_total.line_efficiency) > 0 ? details_data.day.snap_total.line_efficiency : details_data.day.total_day_avg_eff}%`"></b>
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
                                                        <div class="panel-body" style="height: 230px;">
                                                            <div ref="barChartDay" style="width: 100%; height: 210px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-2" style="width:30%;">
                                                    <div class="panel"
                                                        style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                        <div class="panel-heading  bg-primary text-center"
                                                            style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                            <h6 class="mb-3 font-weight-bold text-white" style="font-size: 12px;color: black;">MTD Earn vs Cost ({{ details_data.day.unit_name }})</h6>
                                                        </div>
                                                        <div class="panel-body" style="height: 230px;">
                                                            <div ref="pieChartDay" style="width: 100%; height: 210px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-2" style="width:25%;">
                                                    <div class="panel"  style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                        <div class="panel-heading  bg-primary text-center"
                                                            style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                            <h6 class="mb-3 font-weight-bold text-white" style="font-size: 12px;color: black;">Floor Wise Eff. Achievement</h6>
                                                        </div>
                                                        <div class="panel-body" style="display: flex;flex-wrap: wrap;justify-content: center;gap: 1rem;height: 230px;">
                                                            <template v-if="details_data.day.data.length > 0">
                                                                <template v-for="(item, i) in details_data.day.data">
                                                                    <div :key="i" style="flex: 0 0 calc(33.333% - 1rem);box-sizing: border-box;">
                                                                        <div
                                                                            class="circular-progress"
                                                                            :style="`--value: ${item.eff_day}; --color: #089bab;--size:70px;--border:10px;`">
                                                                            <span style="font-size: small;">{{item.eff_day}}%</span>
                                                                        </div>
                                                                        {{ item.hr_floor_name }}
                                                                    </div>
                                                                </template>
                                                            </template>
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
                </div>

                <div class="table-responsive" style="padding: 0 15px 0 15px;">
                    <div class="col-md-12 text-right">
                        
                    </div>
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head" rowspan="2">Floor</th>
                                <th scope="col" class="t_head" rowspan="2">Present MP</th>
                                <th scope="col" class="t_head" colspan="2">W. Hour</th>
                                <th scope="col" class="t_head" colspan="3">Day Qty.</th>
                                <th scope="col" class="t_head" colspan="3">Month Qty</th>
                                <th scope="col" class="t_head" colspan="4">Efficiency (%)</th>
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
                                <th scope="col" class="t_head">Plan Day%</th>
                                <th scope="col" class="t_head">Plan MTD %</th>
                                <th scope="col" class="t_head">Achieve Day%</th>
                                <th scope="col" class="t_head">Achieve MTD %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="details_data.day.data.length == 0">
                                <td colspan="21">No Data Found!</td>
                            </tr>
                            <template v-for="(item, line_index) in details_data.day.data">
                                <tr>
                                    <th scope="row" style="font-weight: 700; color: #559aa9; cursor: pointer;" @click="floor_id=item.floor_id;floor_eff_modal=true;">{{ item.hr_floor_name }}</th>
                                    <td>{{ item.present_mp }}</td>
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
                                    <td style="background-color:#fffacc;">{{ item.plan_eff_day }}%</td>
                                    <td style="background-color:#fffacc;">{{ item.plan_eff_mtd }}%</td>
                                    <td style="background-color: #c7eed8;">{{ item.eff_day }}%</td>
                                    <td style="background-color: #c7eed8;">{{ numberFormat(item.eff_mtd, 2, '.', ',') }}%</td>
                                </tr>
                            </template>
                            <tr>
                                <td style="font-weight: 700;">Total</td>
                                <td style="font-weight: 700;" v-text="totalPresentManPower(details_data.day.data)"></td>
                                <td style="font-weight: 700;" v-text="totalPresentManPower(details_data.day.data) > 0 ? numberFormat(details_data.day.summary.total_day_man_hrs / totalPresentManPower(details_data.day.data), 2, '.', ',') : 0"></td>
                                <td style="font-weight: 700;" v-text="totalMtdManPower(details_data.day.data) > 0 ? numberFormat(details_data.day.summary.mtd_total_day_man_hrs / totalMtdManPower(details_data.day.data), 2, '.', ',') : 0"></td>
                                <td style="font-weight: 700;" v-text="details_data.day.summary.total_plan_target"></td>
                                <td style="font-weight: 700;" v-text="totalOutputQty(details_data.day.data)"></td>
                                <td style="font-weight: 700;" v-html="totalDayDeviation(details_data.day.data)"></td>
                                <td style="font-weight: 700;" v-text="totalMonthlyPlanTarget(details_data.day.data)"></td>
                                <td style="font-weight: 700;" v-text="totalMonthlyOutputQty(details_data.day.data)"></td>
                                <td style="font-weight: 700;" v-html="totalMonthlyDeviation(details_data.day.data)"></td>
                                <td style="font-weight: 700;background-color:#fffacc;" v-text="`${details_data.day.total_plan_day_eff}%`"></td>
                                <td style="font-weight: 700;background-color:#fffacc;" v-text="`${details_data.day.total_plan_month_eff}%`"></td>
                                <td style="font-weight: 700;background-color: #c7eed8;" v-text="`${parseFloat(details_data.day.snap_total.line_efficiency) > 0 ? details_data.day.snap_total.line_efficiency : details_data.day.total_day_avg_eff}%`"></td>
                                <td style="font-weight: 700;background-color: #c7eed8;" v-text="`${numberFormat(totalMonthlyAchieveSah(details_data.day.data, false) / totalMtdHrs(details_data.day.data, false) * 100, 2, '.', ',')}%`"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <FloorEfficiencyReport v-if="floor_eff_modal" :unit_id="details_data.day.unit_id" :shift="1" :production_date="details_data.day.production_date" :floor_id="floor_id" @hideModal="floor_eff_modal=false" />
        </template>

        <template v-if="details_data.night != undefined">
            <div class="row" v-if="details_data.night">
                <div class="col-md-12 pb-1">
                    <div class="panel" style="border:1px solid #dee2e6;border-radius:0 !important;">
                        <div class="panel-heading text-center bg-primary">
                            <h3 class="font-weight-bold text white">{{ details_data.night.unit_name }}</h3>
                            <h4 class="font-weight-bold text-white">Sewing Production & Efficiency Dashboard ({{ details_data.night.production_date ? dateFormat(details_data.night.production_date) : '' }}) | NIGHT SHIFT</h4>
                        </div>
                        <div class="panel-body py-0" style="border-radius:0 !important;">
                            <div class="row" style="margin-left:-20px !important;margin-right:-20px !important;" :id="`graph_content_${uk}`" :ref="`graph_content_${uk}`">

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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;">{{ numberFormat(details_data.night.total_day_plan_target, 2, '.', ',') }}</b>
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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;">{{ numberFormat(details_data.night.total_day_output, 2, '.', ',') }}</b>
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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;" :class="details_data.night.total_day_output - details_data.night.total_day_plan_target < 0 ? 'text-danger': 'text-success'">{{ numberFormat((details_data.night.total_day_output - details_data.night.total_day_plan_target), 2, '.', ',') }}</b>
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
                                                    style="padding-top: 5px;height: 30px;"><b
                                                        style="font-size:12px;" v-text="`${parseFloat(details_data.night.snap_total.line_efficiency) > 0 ? details_data.night.snap_total.line_efficiency : details_data.night.total_day_avg_eff}%`"></b>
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
                                                        <div class="panel-body" style="height: 230px;">
                                                            <div ref="barChartNight" style="width: 100%; height: 210px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-2" style="width:30%;">
                                                    <div class="panel"
                                                        style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                        <div class="panel-heading  bg-primary text-center"
                                                            style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                            <h6 class="mb-3 font-weight-bold text-white" style="font-size: 12px;color: black;">MTD Earn vs Cost ({{ details_data.night.unit_name }})</h6>
                                                        </div>
                                                        <div class="panel-body" style="height: 230px;">
                                                            <div ref="pieChartNight" style="width: 100%; height: 210px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-2" style="width:25%;">
                                                    <div class="panel"  style="box-shadow: 0 1px 3px 0 rgba(0,0,0,0.5);border-radius: 10px;">
                                                        <div class="panel-heading  bg-primary text-center"
                                                            style="padding-top: 10px;height: 40px;border-radius: 10px 10px 0 0;">
                                                            <h6 class="mb-3 font-weight-bold text-white" style="font-size: 12px;color: black;">Floor Wise Eff. Achievement</h6>
                                                        </div>
                                                        <div class="panel-body" style="display: flex;flex-wrap: wrap;justify-content: center;gap: 1rem;height: 230px;">
                                                            <template v-if="details_data.night.data.length > 0">
                                                                <template v-for="(item, i) in details_data.night.data">
                                                                    <div v-if="parseInt(item.floor_id) == 90" :key="i" style="flex: 0 0 calc(33.333% - 1rem);box-sizing: border-box;">
                                                                        <div
                                                                            class="circular-progress"
                                                                            :style="`--value: ${item.eff_day}; --color: #089bab;--size:70px;--border:10px;`">
                                                                            <span style="font-size: small;">{{item.eff_day}}%</span>
                                                                        </div>
                                                                        {{ item.hr_floor_name }}
                                                                    </div>
                                                                </template>
                                                            </template>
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
                </div>

                <div class="table-responsive" style="padding: 0 15px 0 15px;">
                    <div class="col-md-12 text-right">
                    </div>
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head" rowspan="2">Floor</th>
                                <th scope="col" class="t_head" rowspan="2">Present MP</th>
                                <th scope="col" class="t_head" colspan="2">W. Hour</th>
                                <th scope="col" class="t_head" colspan="3">Day Qty.</th>
                                <th scope="col" class="t_head" colspan="3">Month Qty</th>
                                <th scope="col" class="t_head" colspan="4">Efficiency (%)</th>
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
                                <th scope="col" class="t_head">Plan Day%</th>
                                <th scope="col" class="t_head">Plan MTD %</th>
                                <th scope="col" class="t_head">Achieve Day%</th>
                                <th scope="col" class="t_head">Achieve MTD %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="details_data.night.data.length == 0">
                                <td colspan="21">No Data Found!</td>
                            </tr>
                            <template v-for="(item, line_index) in details_data.night.data">
                                <tr v-if="item.floor_id == '90'">
                                    <th scope="row" style="font-weight: 700; color: #559aa9; cursor: pointer;" @click="floor_id=item.floor_id;floor_eff_modal=true;">{{ item.hr_floor_name }}</th>
                                    <td>{{ item.present_mp }}</td>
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
                                    <td style="background-color:#fffacc;">{{ item.plan_eff_day }}%</td>
                                    <td style="background-color:#fffacc;">{{ item.plan_eff_mtd }}%</td>
                                    <td style="background-color: #c7eed8;">{{ item.eff_day }}%</td>
                                    <td style="background-color: #c7eed8;">{{ numberFormat(item.eff_mtd, 2, '.', ',') }}%</td>
                                </tr>
                            </template>
                            <tr>
                                <td style="font-weight: 700;">Total</td>
                                <td style="font-weight: 700;" v-text="totalPresentManPower(details_data.night.data)"></td>
                                <td style="font-weight: 700;" v-text="totalPresentManPower(details_data.night.data) > 0 ? numberFormat(details_data.night.summary.total_day_man_hrs / totalPresentManPower(details_data.night.data), 2, '.', ',') : 0"></td>
                                <td style="font-weight: 700;" v-text="totalMtdManPower(details_data.night.data) > 0 ? numberFormat(details_data.night.summary.mtd_total_day_man_hrs / totalMtdManPower(details_data.night.data), 2, '.', ',') : 0"></td>
                                <td style="font-weight: 700;" v-text="details_data.night.summary.total_plan_target"></td>
                                <td style="font-weight: 700;" v-text="totalOutputQty(details_data.night.data)"></td>
                                <td style="font-weight: 700;" v-html="totalDayDeviation(details_data.night.data)"></td>
                                <td style="font-weight: 700;" v-text="totalMonthlyPlanTarget(details_data.night.data)"></td>
                                <td style="font-weight: 700;" v-text="totalMonthlyOutputQty(details_data.night.data)"></td>
                                <td style="font-weight: 700;" v-html="totalMonthlyDeviation(details_data.night.data)"></td>
                                <td style="font-weight: 700;background-color:#fffacc;" v-text="`${details_data.night.total_plan_day_eff}%`"></td>
                                <td style="font-weight: 700;background-color:#fffacc;" v-text="`${details_data.night.total_plan_month_eff}%`"></td>
                                <td style="font-weight: 700;background-color: #c7eed8;" v-text="`${parseFloat(details_data.night.snap_total.line_efficiency) > 0 ? details_data.night.snap_total.line_efficiency : details_data.night.total_day_avg_eff}%`"></td>
                                <td style="font-weight: 700;background-color: #c7eed8;" v-text="`${numberFormat(totalMonthlyAchieveSah(details_data.night.data, false) / totalMtdHrs(details_data.night.data, false) * 100, 2, '.', ',')}%`"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <FloorEfficiencyReport v-if="floor_eff_modal" :unit_id="details_data.night.unit_id" :shift="2" :production_date="details_data.night.production_date" :floor_id="floor_id" @hideModal="floor_eff_modal=false" />
        </template>
    </div>
</template>

<script>
    import * as echarts from 'echarts/core';
    import { BarChart } from 'echarts/charts';
    import { PieChart } from 'echarts/charts';
    import { TooltipComponent, GridComponent,TitleComponent,LegendComponent  } from 'echarts/components';
    import { CanvasRenderer } from 'echarts/renderers';
    import FloorEfficiencyReport from './FloorEfficiencyReport.vue';
    // Register the necessary components
    echarts.use([BarChart, PieChart, TooltipComponent, GridComponent, CanvasRenderer,TitleComponent,LegendComponent  ]);

    export default {
        name: 'TopSheetDetails',
        props: [ 'details_data', 'uk', 'download_link'],
        components:{FloorEfficiencyReport},
        data() {
            return {
                loading:false,
                yesterday: null,
                fields: {
                    unit_id: null,
                    production_date: null,
                },
                floor_id:null,
                floor_eff_modal:false,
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
                },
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
                },
                snap_total: null,
            }
        },
        mounted() {
            const date = new Date();
            const yesterday = new Date(date.getTime());
            yesterday.setDate(date.getDate() - 1);

            this.yesterday = yesterday.toISOString().slice(0, 10);
            this.fields.production_date = this.yesterday;
            this.fields.unit_id = this.uk;
            // console.log(this.details_data.bar_chart);
            this.barChartDay(this.details_data.day.bar_chart);
            this.pieChartDay();

            if (this.details_data.night != undefined) {
                this.barChartNight(this.details_data?.night?.bar_chart);
                this.pieChartNight();
            }
            
            // this.getListData();
            // this.barChart();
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
            getGraphElement() {
                return this.$refs['graph_content_' + this.uk]; // Dynamic ref access
            },

            totalPresentManPower(data) {
                return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.present_mp) && value.present_mp != null && value.present_mp != "" ? value.present_mp : 0), 0);
            },

            totalMtdManPower(data) {
                return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.mtd_present_mp) && value.mtd_present_mp != null && value.mtd_present_mp != "" ? value.mtd_present_mp : 0), 0);
            },
            totalDay(data) {
                let _data = Object.values(data);

                let total = 0;
                _data.map(d => {
                    total += parseFloat(d.day_man_hrs) / parseFloat(d.present_mp);
                });
                return this.numberFormat(total / _data.length, 2, '.', ',');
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
            barChartDay(bar_chart_data) {
                // Get the chart container element
                const chartContainer = this.$refs.barChartDay;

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
            barChartNight(bar_chart_data) {
                // Get the chart container element
                const chartContainer = this.$refs.barChartNight;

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
            pieChartDay() {

                let pieChartData = [
                    { value: this.details_data.day.total_earn_mtd, name: 'Earn' },
                    { value: this.details_data.day.total_cost_mtd, name: 'Cost' }
                ];
                // Get the chart container element
                const chartContainer = this.$refs.pieChartDay;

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
            pieChartNight() {

                let pieChartData = [
                    { value: this.details_data.night.total_earn_mtd, name: 'Earn' },
                    { value: this.details_data.night.total_cost_mtd, name: 'Cost' }
                ];
                // Get the chart container element
                const chartContainer = this.$refs.pieChartNight;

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
        }
    }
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
    .circular-progress {
  --size: 120px;
  --border: 12px;
  --value: 0;
  --color: #4caf50;

  width: var(--size);
  height: var(--size);
  border-radius: 50%;
  background: conic-gradient(var(--color) calc(var(--value) * 1%), #e0e0e0 0%);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  transition: background 0.4s ease;
  margin: 0 auto;
}

.circular-progress::before {
  content: "";
  position: absolute;
  width: calc(100% - var(--border) * 2);
  height: calc(100% - var(--border) * 2);
  background: #fff;
  border-radius: 50%;
}

.circular-progress span {
  position: relative;
  font-weight: bold;
  color: black;
  font-size: 0.6em;
}
</style>