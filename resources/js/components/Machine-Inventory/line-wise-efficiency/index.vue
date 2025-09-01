<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col pb-0">
                        <span class="header-title">Line Wise Efficiency</span>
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

        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row" v-if="loading">
                    <div v-if="loading" style="position: relative; width: 100%; height: 400px;">
                        <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
                            <div id="container-loader">
                                <div id="one"></div>
                                <div id="two"></div>
                                <div id="three"></div>
                            </div>
                            <div id="four"></div>
                            <div id="five"></div>
                            <div id="six"></div>
                            <div id="seven"></div>
                        </div>
                    </div>
                </div>
                <div class="row" v-else>
                    <div class="col-4"></div>
                    <div class="col-4">
                        <p style="text-align: center;">
                            <b>Unit : {{ input_field.unit_name }}</b>
                        </p>
                        <p style="text-align: center;">
                            <b>Date : {{ input_field.production_date }}</b>
                        </p>
                    </div>
                    <div class="col-4" :class="dataMode == 'snapshot' ? 'snaphost-by-bg' : ''">
                        <div class="d-flex flex-row-reverse bd-highlight w-100">
                            <div class="bd-highlight">
                                <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                <!-- <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button> -->
                                <!-- <a type="button" class="btn btn-success btn-sm"
                                    :href="'/ind_eng/line_wise_efficiency_excel_data/' + fields.unit_id + '/' + fields.production_date"
                                    tabindex="0" style="color: white;" target="_blank">
                                    <i class="fa fa-file-excel-o"></i>
                                </a> -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" id="printArea">
                    <table class="table table-hover table-bordered table-sm" border="1">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head">Floor</th>
                                <th scope="col" class="t_head">Line</th>
                                <!-- <th scope="col" class="t_head">Costing SMV</th> -->
                                <th scope="col" class="t_head">Sewing SMV</th>
                                <th scope="col" class="t_head">Plan Man Hours</th>
                                <th scope="col" class="t_head">Actual Man Hours</th>
                                <th scope="col" class="t_head" v-if="false">Costing SAH</th>
                                <th scope="col" class="t_head">Plan SAH</th>
                                <th scope="col" class="t_head">Actual SAH</th>
                                <th scope="col" class="t_head">Plan Efficiency</th>
                                <th scope="col" class="t_head">Efficiency</th>
                                <th scope="col" class="t_head">Plan Target</th>
                                <th scope="col" class="t_head">Actual Output</th>
                                <th scope="col" class="t_head">Remarks</th>
                            </tr>

                        </thead>
                        <tbody>
                            <tr v-if="input_field.data.length == 0">
                                <td colspan="11">No Data Found!</td>
                            </tr>
                            <template v-else>
                                <template v-for="(line_data, line_index) in input_field.data">
                                    <template v-for="(item, item_index) in line_data">
                                        <tr v-if="item_index == 0">
                                            <th scope="row" :rowspan="line_data.length">{{ item.hr_floor_name }}</th>
                                            <td><span style="font-weight: 700; color: #559aa9; cursor: pointer;" @click="openLineEfficiencyAnalysisModal(item)">{{ item.hr_line_name }}</span></td>
                                            <!-- <td>{{ numberFormat((item.costing_sah * 60) / item.output_qty, 2, '.', ',') }}</td> -->
                                            <td>{{ numberFormat((item.sah * 60) / item.output_qty, 2, '.', ',') }}</td>
                                            <td>
                                                {{ item.plan_man_hrs }}
                                            </td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td v-if="false">
                                                {{ item.costing_sah }}
                                            </td>
                                            <td>
                                                {{ item.plan_sah }}
                                            </td>
                                            <td>
                                                {{ numberFormat(item.sah, 2, '.', ',') }} 
                                            </td>
                                            <td>
                                                {{ item.plan_eff }}%
                                            </td>
                                            <td>{{ numberFormat(item.efficiency_percentage, 2, '.', ',') }}%</td>
                                            <td>
                                                {{ item.plan_target }}
                                            </td>
                                            <td>{{ item.output_qty }}</td>
                                            <td>{{ item.remarks }}</td>
                                        </tr>
                                        <tr v-else>
                                            <td><span style="font-weight: 700; color: #559aa9; cursor: pointer;" @click="openLineEfficiencyAnalysisModal(item)">{{ item.hr_line_name }}</span></td>
                                            <!-- <td>{{ numberFormat((item.costing_sah * 60) / item.output_qty, 2, '.', ',') }}</td> -->
                                            <td>{{ numberFormat((item.sah * 60) / item.output_qty, 2, '.', ',') }}</td>
                                            <td>
                                                {{ item.plan_man_hrs }}
                                            </td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{ item.plan_sah }}
                                            </td>
                                            <td>
                                                {{ numberFormat(item.sah, 2, '.', ',') }}
                                            </td>
                                            <td>
                                                {{ item.plan_eff }}%
                                            </td>
                                            <td>{{ numberFormat(item.efficiency_percentage, 2, '.', ',') }}%</td>
                                            <td>
                                                <!-- {{ summary.line_plan_target[item.hr_line_id] }} -->
                                                {{ item.plan_target }}
                                            </td>
                                            <td>
                                                {{ item.output_qty }}
                                            </td>
                                            <td>{{ item.remarks }}</td>

                                        </tr>

                                    </template>
                                    <!-- <tr>
                                        <td colspan="10">{{ line_data }}</td>
                                    </tr> -->
                                    <tr>
                                        <th scope="row" class="t-total" colspan="2">Total/Avg</th>
                                        <!-- <td class="t-total" v-html="numberFormat(calculate_costing_sah(line_data, false) * 60 / calculate_actual_output(line_data, false), 2, '.', ',')"></td> -->
                                        <td class="t-total" v-html="numberFormat(calculate_actual_sah(line_data, false) * 60 / calculate_actual_output(line_data, false), 2, '.', ',')"></td>
                                        <td class="t-total" v-html="calculate_plan_man_hours(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_man_hours(line_data)"></td>
                                        <!-- <td class="t-total" v-html="summary.floor_sah[line_data[0].hr_floor_id]"></td> -->
                                        <td class="t-total" v-if="false" v-html="calculate_costing_sah(line_data)"></td>
                                        <td class="t-total" v-html="calculate_plan_sah(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_sah(line_data)"></td>
                                        <!-- <td class="t-total" v-html="numberFormat((summary.floor_sah[line_data[0].hr_floor_id]/calculate_plan_man_hours(line_data)) * 100, 2, '.', ',') + '%'"></td> -->
                                        <!-- <td class="t-total" v-html="`${summary.plan_efficiency_by_floor[line_data[0].hr_floor_id]}%`"></td> -->
                                        <!-- <td class="t-total" v-html="`${summary.plan_efficiency_by_floor?.[String(line_data[0].hr_floor_id)] || 0}%`"></td> -->
                                        <!-- <td class="t-total" v-html="`${numberFormat(calculate_costing_sah(line_data, false) / calculate_actual_man_hours(line_data, false) * 100, 2, '.', ',')}%`"></td> -->
                                        <td class="t-total">{{ summary.plan_efficiency_by_floor[line_data[0].hr_floor_id] }}%</td>
                                        <td class="t-total" v-html="calculate_efficiency(line_data, true, true)"></td>
                                        <!-- <td class="t-total" v-html="summary.floor_plan_target[line_data[0].hr_floor_id]"></td> -->
                                        <td class="t-total" v-if="dataMode == 'generated' && summary.plan_target_by_floor != undefined && summary.plan_target_by_floor[line_data[0].hr_floor_id] != undefined" v-html="summary.plan_target_by_floor[line_data[0].hr_floor_id]"></td>
                                        <td class="t-total" v-else v-html="calculate_plan_target(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_output(line_data)"></td>
                                        <td class="t-total"></td>
                                    </tr>
                                </template>
                                <tr class="t-footer">
                                    <th scope="row" class="t-total" colspan="2">{{ input_field.unit_name }} Total/Avg</th>
                                    <!-- <td class="t-total" v-html="numberFormat(calculate_grant_costing_sah(input_field.data, false) * 60 / calculate_grant_actual_output(input_field.data, false), 2, '.', ',')"></td> -->
                                    <td class="t-total" v-html="numberFormat(calculate_grant_actual_sah(input_field.data, false) * 60 / calculate_grant_actual_output(input_field.data, false), 2, '.', ',')"></td>
                                    <td class="t-total" v-html="calculate_grant_plan_man_hours(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_man_hours(input_field.data)"></td>
                                    <!-- <td class="t-total" v-html="summary.total_sah"></td> -->
                                    <td class="t-total" v-if="false" v-html="calculate_grant_costing_sah(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_plan_sah(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_sah(input_field.data)"></td>
                                    <!-- <td class="t-total" v-html="numberFormat((summary.total_sah/calculate_grant_plan_man_hours(input_field.data)) * 100, 2, '.', ',') + '%'"></td> -->
                                    <td class="t-total" v-html="`${summary.plan_efficiency}%`"></td>
                                    <td class="t-total" v-html="calculate_grant_efficiency(input_field.data, true, true)"></td>
                                    <!-- <td class="t-total" v-html="summary.total_plan_target"></td> -->
                                     <td class="t-total" v-if="summary.total_plan_target != undefined && summary.total_plan_target != null && parseInt(summary.total_plan_target) > 0" v-html="summary.total_plan_target"></td>
                                    <td class="t-total" v-else v-html="calculate_grant_plan_target(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_output(input_field.data)"></td>
                                    <td class="t-total"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <LineEfficiencyAnalysisModal v-if="lineEfficiencyData.length > 0" :data="lineEfficiencyData" :line_name="modalOpendLine" @hideModal="modalOpendLine = null, lineEfficiencyData = []"></LineEfficiencyAnalysisModal>
            </div>
        </div>
    </div>
</template>

<script>
import { number } from 'echarts';

import LineEfficiencyAnalysisModal from './LineEfficiencyAnalysisModal.vue';

export default {
    name: "IE_Line_Wise_Efficiency_List",

    data() {
        return {
            yesterday: null,
            fields: {
                unit_id: null,
                production_date: null,
                shift_id: 1
            },
            input_field: {
                unit_name: null,
                production_date: null,
                unit_id: null,
                data: []
            },
            summary: {
                'plan_efficiency': null,
            },
            lineEfficiencyData: [],
            modalOpendLine: null,
            dataMode: null,
            loading: false,
            // summary: {
            //     line_plan_target: null,
            //     floor_plan_target: null,
            //     total_plan_target: null,
            //     line_sah: null,
            //     floor_sah: null,
            //     total_sah: null,
            // },
        };
    },

    props: ["data"],

    components: { LineEfficiencyAnalysisModal },

    mounted() {
        const date = new Date();
        const yesterday = new Date(date.getTime());
        yesterday.setDate(date.getDate() - 1);

        this.yesterday = yesterday.toISOString().slice(0, 10);
        this.fields.production_date = this.yesterday;
        this.fields.unit_id = this.data.auth_user_unit ? parseInt(this.data.auth_user_unit) : null;
        this.getListData();
    },
    watch: {
    },
    created() {
    },
    computed: {

    },
    methods: {
        async openLineEfficiencyAnalysisModal(item) {
            let self = this;
            // console.log({'line_id': item.hr_line_id}, Object.assign({}, this.fields))
            let formData = {
                line_id: item.hr_line_id,
                unit_id: this.fields.unit_id,
                shift_id: this.fields.shift_id,
                end_date: this.fields.production_date,
            }
            // let self = this;
            // this.input_field.unit_name = null;
            // this.input_field.production_date = null;
            // this.input_field.data = [];
            // // console.log(this.fields.unit_id, this.fields.line_id, this.fields.start_date, this.fields.end_date );
            // if (item.hr_line_id != null && this.fields.line_id != null && this.fields.production_date != null ) {
                await axios
                    .get(`/ind_eng/line_efficiency_analysis/get_data`, { 
                        params: {
                            fields:  formData
                        }
                    })
                    .then(function (response) {
                        self.lineEfficiencyData = response.data.value;
                        self.modalOpendLine = item.hr_line_name;
                        // console.log(response);
                        // self.input_field.unit_name = response.data.unit_name;
                        // self.input_field.start_date = response.data.start_date;
                        // self.input_field.end_date = response.data.end_date;
                        // // self.input_field.unit_id = self.fields.unit_id;
                        // self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
                    });

            // }
        },
        async getListData() {
            let self = this;
            this.input_field.unit_name = null;
            this.input_field.production_date = null;
            this.input_field.data = [];
            self.loading = true;
            if (this.fields.unit_id && this.fields.production_date) {
                await axios
                    .get(`/ind_eng/line_wise_efficiency/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        self.dataMode = response.data.data.mode;
                        self.input_field.unit_name = response.data.data.unit_name;
                        self.input_field.production_date = response.data.data.production_date;
                        self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.data.values ? Object.values(response.data.data.values) : [];
                        self.summary = response.data.data.summary;
                        
                        self.loading = false;
                    })
                    .catch(function (error) {
                        if (error && error.response && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, "error");
                        }
                        
                        self.loading = false;
                    });

            }
        },
        calculate_plan_man_hours(line_data, numberFormat = true) {
            let total_plan_man_hours = 0;
            Object.values(line_data).forEach((item) => {

                total_plan_man_hours += parseFloat(item.plan_man_hrs);
            });
            // console.log(line_data, total_plan_man_hours);
            return numberFormat ? parseFloat(total_plan_man_hours).toFixed(2) : total_plan_man_hours;
        },
        calculate_grant_plan_man_hours(data) {
            let total_plan_man_hours = 0;
            console.log('Input data for calculate_grant_plan_man_hours:', data);
            Object.values(data).forEach((line_data, index) => {
                const line_total = this.calculate_plan_man_hours(line_data, false);
                // console.log(`Line ${index + 1} total:`, line_total);
                total_plan_man_hours += line_total;
            });
            console.log('Total plan man hours before formatting:', total_plan_man_hours);
            return parseFloat(total_plan_man_hours).toFixed(2);
        },
        // calculate_grant_plan_man_hours(data) {
        //     let total_plan_man_hours = 0;
        //     Object.values(data).forEach((line_data) => {
        //         total_plan_man_hours += this.calculate_plan_man_hours(line_data)
        //         // Object.values(line_data).forEach((item) => {

        //         //     total_plan_man_hours += parseFloat(item.plan_man_hrs);
        //         // });
        //     });
        //     return parseFloat(total_plan_man_hours).toFixed(2);
        // },
        calculate_actual_man_hours(line_data) {
            let actual_man_hours = 0;
            Object.values(line_data).forEach((item) => {
                actual_man_hours += parseFloat((item.total_man_hrs == null || isNaN(item.total_man_hrs) ? 0 : parseFloat(item.total_man_hrs)));
            });
            return parseFloat(actual_man_hours).toFixed(2);
        },
        calculate_grant_actual_man_hours(data) {
            let actual_man_hours = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    actual_man_hours += parseFloat((item.total_man_hrs == null || isNaN(item.total_man_hrs) ? 0 : parseFloat(item.total_man_hrs)));
                });
            });
            return parseFloat(actual_man_hours).toFixed(2);
        },
        calculate_costing_sah(line_data, fixed = true) {
            let costing_sah = 0;
            Object.values(line_data).forEach((item) => {
                costing_sah += parseFloat(item.costing_sah??0);
            });
            if (fixed) {
                return parseFloat(costing_sah).toFixed(2);
            }
            return parseFloat(costing_sah);
        },
        calculate_grant_costing_sah(data, numberFormat = true) {
            let totalCostingSah = [];
            data.map(floorWise => {
                if (totalCostingSah[floorWise[0].hr_floor_name] == undefined) {
                    totalCostingSah[floorWise[0].hr_floor_name] = 0;
                }
                totalCostingSah[floorWise[0].hr_floor_name] += this.calculate_costing_sah(floorWise, false)
            });
            
            // Sum all floors' plan_sah
            let grandTotal = Object.values(totalCostingSah).reduce((sum, value) => sum + value, 0);

            if (numberFormat) {
                grandTotal = parseFloat(grandTotal).toFixed(2);
            }

            return grandTotal;
        },
        calculate_plan_sah(line_data, fixed = true) {
            let plan_sah = 0;
            Object.values(line_data).forEach((item) => {
                plan_sah += parseFloat(item.plan_sah);
            });
            // console.log("PlanSah: " + plan_sah);
            if (fixed) {
                return parseFloat(plan_sah).toFixed(2);
            }
            return parseFloat(plan_sah);
        },
        calculate_grant_plan_sah(data, numberFormat = true) {
            let totalPlanSah = [];
            data.map(floorWise => {
                if (totalPlanSah[floorWise[0].hr_floor_name] == undefined) {
                    totalPlanSah[floorWise[0].hr_floor_name] = 0;
                }
                totalPlanSah[floorWise[0].hr_floor_name] += this.calculate_plan_sah(floorWise, false)
            });
            
            // Sum all floors' plan_sah
            let grandTotal = Object.values(totalPlanSah).reduce((sum, value) => sum + value, 0);

            if (numberFormat) {
                grandTotal = parseFloat(grandTotal).toFixed(2);
            }

            return grandTotal;
        },
        calculate_actual_sah(line_data, isNumberFormat = true, forEfficiency = false) {
            // let actual_sah = 0;
            
            let actual_sah = !forEfficiency 
                                ? Object.values(line_data).reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.sah), 0) 
                                : Object.values(line_data)
                                        .filter(lineData => parseFloat(lineData.total_man_hrs) > 0)
                                        .reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.sah), 0);

            if (isNumberFormat) {
                return this.numberFormat(actual_sah, 2, '.', ',');
            }

            return actual_sah;
            // Object.values(line_data).forEach((item) => {
            //     actual_sah += parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
            //         0 : parseFloat(item.output_qty)) *
            //         (item.production_smv == null || isNaN(item.production_smv) ? 0 :
            //             parseFloat(item.production_smv))) / 60);
            // });
            // return parseFloat(actual_sah).toFixed(2);
        },
        calculate_grant_actual_sah(data, isNumberFormat = true, forEfficiency = false) {
            let totalActualSah = [];

            data.map(floorWise => {
                if (totalActualSah[floorWise[0].hr_floor_name] === undefined) {
                    totalActualSah[floorWise[0].hr_floor_name] = 0;
                }
                totalActualSah[floorWise[0].hr_floor_name] += !forEfficiency 
                    ? this.calculate_actual_sah(floorWise, false) 
                    : this.calculate_actual_sah(floorWise, false, true);
            });

            // Sum all floors' actual_sah
            let grandTotal = Object.values(totalActualSah).reduce((sum, value) => sum + value, 0);

            if (isNumberFormat) {
                grandTotal = this.numberFormat(grandTotal, 2, '.', ',');
            }

            return grandTotal;
        },

        // calculate_grant_actual_sah(data, isNumberFormat = true, forEfficiency = false) {
        //     let actual_sah = 0;
        //     Object.values(data).forEach((line_data) => {
        //         actual_sah += !forEfficiency 
        //                         ? this.calculate_actual_sah(line_data, false) 
        //                         : this.calculate_actual_sah(line_data, false, true);
        //     });

        //     if (isNumberFormat) {
        //         return this.numberFormat(actual_sah, 2, '.', ',');
        //     }

        //     return actual_sah;
        //     // return parseFloat(actual_sah).toFixed(2);
        // },
        // calculate_plan_efficiency(line_data) {
        //     let plan_man_hours = this.calculate_plan_man_hours(line_data);
        //     let plan_sah = this.calculate_plan_sah(line_data);

        //     let total = 0;
        //     let count = line_data.length;
        //     line_data.map(data => {
        //         total += parseFloat(data.plan_target_efficiency);
        //     });

        //     return isFinite(total/count) ? (total/count).toFixed(2) + '%' : '0%';

        //     // return isFinite(plan_man_hours / plan_sah) ? parseFloat(plan_man_hours / plan_sah).toFixed(2) + '%' : '0%';
        // },
        calculate_plan_efficiency(line_data) {
            const plan_man_hours = this.calculate_plan_man_hours(line_data);
            const plan_sah = this.calculate_plan_sah(line_data);

            if (!plan_man_hours || !plan_sah || isNaN(plan_man_hours) || isNaN(plan_sah)) {
                return '0%';
            }

            const efficiency = (plan_sah / plan_man_hours) * 100;

            return isFinite(efficiency) ? efficiency.toFixed(2) + '%' : '0%';
        },

        calculate_grant_plan_efficiency(data) {
            let plan_man_hours = this.calculate_grant_plan_man_hours(data);
            let plan_sah = this.calculate_grant_plan_sah(data);

            return ((plan_sah/plan_man_hours)*100).toFixed(2) + '%';

            let total = 0;
            let count = 0;

            data.map(d => {
                d.map(e => {
                    total += parseFloat(e.plan_target_efficiency);
                    count++;
                })
            })

            return isFinite(total/count) ? (total/count).toFixed(2) + '%' : '0%';
            // console.log(totalPlanTargetEfficiency, data.length);
            // return (totalPlanTargetEfficiency / data.length).toFixed(2) + "%";

            // return isFinite(plan_man_hours / plan_sah) ? parseFloat(plan_man_hours / plan_sah).toFixed(2) + '%' : '0%';
        },
        calculate_efficiency(line_data, isNumberFormat = true, showPercentage = false) {
            let actualSah = this.calculate_actual_sah(line_data, false, true);
            let actualManHrs = this.calculate_actual_man_hours(line_data);
            let floorEfficiency = (actualSah / actualManHrs) * 100;

            if (isNumberFormat) {
                floorEfficiency = this.numberFormat(floorEfficiency, 2, '.', ',');
            }

            if (showPercentage) {
                return floorEfficiency + '%';
            }
            
            return floorEfficiency;
        },
        calculate_grant_efficiency(data, isNumberFormat = true, showPercentage) {
            let grandActualManHrs = this.calculate_grant_actual_man_hours(data);
            let grandActualSah = this.calculate_grant_actual_sah(data, false, true);

            let grandEfficiency = (grandActualSah / grandActualManHrs) * 100;

            if (isNumberFormat) {
                grandEfficiency = this.numberFormat(grandEfficiency, 2, '.', ',');
            }

            if (showPercentage) {
                return grandEfficiency + '%';
            }

            return grandEfficiency;
        },
        calculate_plan_target(line_data) {
            let plan_target = 0;
            Object.values(line_data).forEach((item) => {

                plan_target += parseFloat((item.plan_target == null || isNaN(item.plan_target) ? 0 : parseFloat(item.plan_target)));
            });
            return parseFloat(plan_target).toFixed(2);
        },
        calculate_grant_plan_target(data) {
            let plan_target = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    plan_target += parseFloat((item.plan_target == null || isNaN(item.plan_target) ? 0 : parseFloat(item.plan_target)));
                });
            });
            return parseFloat(plan_target).toFixed(2);
        },
        calculate_actual_output(line_data, numberFormat = true) {
            let actual_output = 0;
            Object.values(line_data).forEach((item) => {

                actual_output += parseFloat((item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)));
            });
            return numberFormat ? parseFloat(actual_output).toFixed(2) : actual_output;
        },
        calculate_grant_actual_output(data, numberFormat = false) {
            let actual_output = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    actual_output += parseFloat((item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)));
                });
            });
            return numberFormat ? parseFloat(actual_output).toFixed(2) : actual_output;
        },
        excelDownload() {
            this.isDownload = true;
            setTimeout(function() {
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "Line-wise-efficiency-report.xls";
                a.click();
            }, 200);

            setTimeout(function() { window.URL.revokeObjectURL(url); }, 300);

            let self = this;
            setTimeout(function() {
                self.isDownload = false;
            }, 500);
        },
    },
};
</script>
<style scoped>
.t_head,
.t-total {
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

.t-footer {
    position: sticky;
    bottom: 0;
    z-index: 0 !important;

}

.snaphost-by-bg {
    position: relative;
    padding-left: 2em; /* Adjust for space for the icon */
}

.snaphost-by-bg::before {
    content: "\f030"; /* Unicode for `la-camera` icon */
    font-family: "Line Awesome Free"; /* Line Awesome font */
    font-weight: 900;
    position: absolute;
    right: 60px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 5em;
    color: rgba(0, 0, 0, 0.2); /* Light "background" feel */
    pointer-events: none; /* Let clicks go through */
}
</style>