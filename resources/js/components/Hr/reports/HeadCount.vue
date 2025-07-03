<template>
    <div class="col-sm-12" id="printarea">
        <div class="panel">
            <div class="panel-body" id="report-section">
                <div class="headline">
                    <div class="row">
                        <div class="col-sm-3" style="width: 25%; float: left">
                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                                @click="printFunction()" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                            <button type="button" class="btn btn-sm summary-btn hidden-print"
                                @click="summary = !summary" data-toggle="tooltip" data-placement="top" title="Summary"
                                data-original-title="Summary" style="font-size: 14px">
                                <i class="fa" :class="summary === true ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                {{ summary === true ? 'Hide Details' : 'Show Details' }}
                            </button>
                        </div>
                        <div class="col-sm-6" style="width: 50%; float: left">
                            <h4 style="margin: 4px 10px;font-weight: bold;text-align: center;text-transform: capitalize;">
                                {{ item.unit }}
                            </h4>
                            <h5 style="margin: 4px 10px;font-weight: bold;text-align: center;text-transform: capitalize;">
                                Head Count Report
                            </h5>
                            <p style="margin: 4px 10px;font-weight: bold;text-align: center;text-transform: capitalize;">
                                <template v-if="item.date_type === 'month'">{{ item.month }}</template>
                                <template v-else>{{ item.date_range }}</template>
                            </p>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
                <div class="report-section-fixed" v-on:scroll="onScroll">
                    <table class="table table-bordered table-sm" style="width: 100%;" border="1">
                        <tbody>
                            <template v-for="(result,i) in item.report_data">
                                <tr><td colspan="27" style="background: #e9ffe9;"><b style="font-size: 14px;">Date: {{ result.date }}</b></td></tr>
                                <tr :key="`${i}_one`">
                                    <th style="text-align: center;background: #fff1c3;" rowspan="2">Floor</th>
                                    <th style="text-align: center;background: #fff1c3;" rowspan="2">Line</th>
                                    <th style="text-align: center;background: #fff1c3;" rowspan="2">Leave</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Onroll Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Budget Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Present Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Short/Access Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="3">Absent Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" rowspan="2">Total Absent</th>
                                    <th style="text-align: center;background: #fff1c3;">%</th>
                                    <th style="text-align: center;background: #fff1c3;">%</th>
                                    <th style="text-align: center;background: #fff1c3;">%</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" rowspan="2">Total Absent %</th>
                                </tr>
                                <tr :key="`${i}_one_b`">
                                    <th style="text-align: center;background: #fff1c3;">OP</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">LIM</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">OP</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">LIM</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">OP</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">LIM</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">OP</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">LIM</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">OP</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">LIM</th>
                                    <th style="text-align: center;background: #fff1c3;">OP</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">LIM</th>
                                </tr>
                                <template v-for="(floor,f) in result['Sewing'].floors">
                                    <tr v-for="(line,l) in floor.lines"  :key="`${i}_${f}_${l}_one`" v-show="floor.expand">
                                        <td style="text-align: center;white-space: nowrap;vertical-align: top;" :rowspan="floor.lines.length+1" v-if="l===0">{{ floor.name }}</td>
                                        <td style="text-align: center;" class="line-name">{{ line.line_name }}</td>
                                        <td style="text-align: center;" class="leave">{{ line.total_leave }}</td>

                                        <td style="text-align: center;" class="onroll_mp_op">{{ line.onroll_mp['op'] }}</td>
                                        <td style="text-align: center;" class="onroll_mp_hp">{{ line.onroll_mp['hp'] }}</td>
                                        <td style="text-align: center;" class="onroll_mp_lim">{{ line.onroll_mp['lim'] }}</td>
                                        <td style="text-align: center;" class="onroll_mp_total">{{ line.onroll_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.budget_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ line.budget_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.budget_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ line.budget_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.present_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ line.present_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.present_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ line.present_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.short_access_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ line.short_access_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.short_access_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ line.short_access_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.absent_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ line.absent_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.absent_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ line.absent_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.total_op_pctg }}%</td>
                                        <td style="text-align: center;">{{ line.total_hp_pctg }}%</td>
                                        <td style="text-align: center;">{{ line.total_lim_pctg }}%</td>
                                        <td style="text-align: center;">{{ line.total_absent_pctg }}%</td>
                                    </tr>
                                    <tr  :key="`${i}_${f}_nrs`" v-show="floor.expand">
                                        <td style="text-align: center;" class="line-name">New Recruitment</td>
                                        <td style="text-align: center;" class="leave">{{ floor.new_recruitment.total_leave }}</td>

                                        <td style="text-align: center;" class="onroll_mp_op">{{ floor.new_recruitment.onroll_mp['op'] }}</td>
                                        <td style="text-align: center;" class="onroll_mp_hp">{{ floor.new_recruitment.onroll_mp['hp'] }}</td>
                                        <td style="text-align: center;" class="onroll_mp_lim">{{ floor.new_recruitment.onroll_mp['lim'] }}</td>
                                        <td style="text-align: center;" class="onroll_mp_total">{{ floor.new_recruitment.onroll_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['op'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['lim'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.total_op_pctg }}%</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_hp_pctg }}%</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_lim_pctg }}%</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_absent_pctg }}%</td>
                                    </tr>
                                    <tr :key="`${i}_${f}_one_t`">
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;white-space: nowrap;" :colspan="2"><b><i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                        :class="floor.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                        @click="floor.expand = !floor.expand"></i> {{ floor.name }} Total</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_leave }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['op'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['hp'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['lim'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['total'] }}</b></td>

                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['op'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['hp'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['lim'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['total'] }}</b></td>

                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['op'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['hp'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['lim'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['total'] }}</b></td>

                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['op'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['hp'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['lim'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['total'] }}</b></td>

                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['op'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['hp'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['lim'] }}</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['total'] }}</b></td>

                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_op_pctg }}%</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_hp_pctg }}%</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_lim_pctg }}%</b></td>
                                        <td  :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_pctg }}%</b></td>
                                    </tr>
                                </template>
                                <tr :key="`${i}_two`"><td colspan="27" style="height: 20px;"></td></tr>
                                <tr  :key="`${i}_three`">
                                    <th style="text-align: center;background: #fff1c3;" rowspan="2">Section</th>
                                    <th style="text-align: center;background: #fff1c3;" rowspan="2">Line</th>
                                    <th style="text-align: center;background: #fff1c3;" rowspan="2">Leave</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Onroll Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Budget Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Present Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="4">Short/Access Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" colspan="3">Absent Manpower</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" rowspan="2">Total Absent</th>
                                    <th style="text-align: center;background: #fff1c3;">%</th>
                                    <th style="text-align: center;background: #fff1c3;">%</th>
                                    <th style="text-align: center;background: #fff1c3;">%</th>
                                    <th style="text-align: center;background: #fff1c3;white-space: nowrap;" rowspan="2">Total Absent %</th>
                                </tr>
                                 <tr :key="`${i}_three_b`">
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">QI</th>
                                    <th style="text-align: center;background: #fff1c3;">OTHERS</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">QI</th>
                                    <th style="text-align: center;background: #fff1c3;">OTHERS</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">QI</th>
                                    <th style="text-align: center;background: #fff1c3;">OTHERS</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">QI</th>
                                    <th style="text-align: center;background: #fff1c3;">OTHERS</th>
                                    <th style="text-align: center;background: #fff1c3;">TOTAL</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">QI</th>
                                    <th style="text-align: center;background: #fff1c3;">OTHERS</th>
                                    <th style="text-align: center;background: #fff1c3;">HP</th>
                                    <th style="text-align: center;background: #fff1c3;">QI</th>
                                    <th style="text-align: center;background: #fff1c3;">OTHERS</th>
                                </tr>
                                <template v-for="(floor,f) in result['Finishing'].floors">
                                    <tr v-for="(line,l) in floor.lines"  :key="`${i}_${f}_${l}_three`"  v-show="floor.expand">
                                        <td style="text-align: center;white-space: nowrap;vertical-align: top;" :rowspan="floor.lines.length+1" v-if="l===0">{{ floor.name }}</td>
                                        <td style="text-align: center;">{{ line.line_name }}</td>
                                        <td style="text-align: center;">{{ line.total_leave }}</td>
                                        <td style="text-align: center;">{{ line.onroll_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.onroll_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ line.onroll_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ line.onroll_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.budget_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.budget_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ line.budget_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ line.budget_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.present_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.present_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ line.present_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ line.present_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.short_access_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.short_access_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ line.short_access_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ line.short_access_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.absent_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ line.absent_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ line.absent_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ line.absent_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ line.total_hp_pctg }}%</td>
                                        <td style="text-align: center;">{{ line.total_qi_pctg }}%</td>
                                        <td style="text-align: center;">{{ line.total_other_pctg }}%</td>
                                        <td style="text-align: center;">{{ line.total_absent_pctg }}%</td>
                                    </tr>
                                    <tr :key="`${i}_${f}_nrf`"  v-show="floor.expand">
                                        <td style="text-align: center;">New Recruitment</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_leave }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.onroll_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.onroll_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.onroll_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.onroll_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.budget_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.present_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.short_access_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['hp'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['qi'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['other'] }}</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.absent_mp['total'] }}</td>

                                        <td style="text-align: center;">{{ floor.new_recruitment.total_hp_pctg }}%</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_qi_pctg }}%</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_other_pctg }}%</td>
                                        <td style="text-align: center;">{{ floor.new_recruitment.total_absent_pctg }}%</td>
                                    </tr>
                                    <tr :key="`${i}_${f}_three_t`">
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;white-space: nowrap;" :colspan="2"><b><i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                        :class="floor.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                        @click="floor.expand = !floor.expand"></i>{{ floor.name }} Total</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_leave }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['hp'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['qi'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['other'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_onroll_mp['total'] }}</b></td>

                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['hp'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['qi'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['other'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_budget_mp['total'] }}</b></td>

                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['hp'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['qi'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['other'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_present_mp['total'] }}</b></td>

                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['hp'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['qi'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['other'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.short_access_mp['total'] }}</b></td>

                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['hp'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['qi'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['other'] }}</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_mp['total'] }}</b></td>

                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_hp_pctg }}%</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_qi_pctg }}%</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_other_pctg }}%</b></td>
                                        <td :style="floor.expand ? 'background:#cff3ff;' : ''" style="text-align: center;"><b>{{ floor.total_absent_pctg }}%</b></td>
                                    </tr>
                                </template>
                                <tr :key="`${i}_four`"><td colspan="27" style="height: 20px;"></td></tr>
                                <tr :key="`${i}_five`">
                                    <th style="text-align: center;" colspan="2">Section</th>
                                    <th style="text-align: center;">Leave</th>
                                    <th style="text-align: center;white-space: nowrap;" colspan="2">Onroll Manpower</th>
                                    <th style="text-align: center;white-space: nowrap;" colspan="2">Budget Manpower</th>
                                    <th style="text-align: center;white-space: nowrap;" colspan="2">Present Manpower</th>
                                    <th style="text-align: center;white-space: nowrap;" colspan="2">Absent Manpower</th>
                                    <th style="text-align: center;white-space: nowrap;" colspan="2">Total Absent %</th>
                                </tr>
                                <tr v-for="(floor,f) in result['Cutting'].floors"  :key="`${i}_${f}_five`">
                                    <td style="text-align: center;" colspan="2"><b>{{ floor.name }}</b></td>
                                    <td style="text-align: center;"><b>{{ floor.total_leave }}</b></td>
                                    <td style="text-align: center;" colspan="2"><b>{{ floor.total_onroll_mp }}</b></td>
                                    <td style="text-align: center;" colspan="2"><b>{{ floor.total_budget_mp }}</b></td>
                                    <td style="text-align: center;" colspan="2"><b>{{ floor.total_present_mp }}</b></td>
                                    <td style="text-align: center;" colspan="2"><b>{{ floor.total_absent_mp }}</b></td>
                                    <td style="text-align: center;" colspan="2"><b>{{ floor.total_absent_pctg }}</b>%</td>
                                </tr>
                                <tr :key="`${i}_five_t`"><td colspan="27" style="height: 30px;border-left: none;border-right:none;"></td></tr>
                            </template>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name:"HeadCount",
        props: ["item"],
        data() {
            return {
                base_url: window.location.origin,
                summary:false
            };
        },
        computed:{

        },
        watch:{
            'summary': function(newVal, oldVal) {
                this.item.report_data.forEach(result=>{
                    result['Sewing'].floors.forEach(floor => floor.expand = newVal);
                    result['Finishing'].floors.forEach(floor => floor.expand = newVal);
                });
            }
        },
        methods: {
            onScroll: function (event) {

            },
            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url +
                            "/assets/css/print/hr/head-count-report.css",
                    ],
                });

                print.render(document.getElementById("printarea"));
            },

            excelDownload() {
                var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "head-count-report.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
        },
    }
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.fs-18{font-size: 18px;}
</style>
