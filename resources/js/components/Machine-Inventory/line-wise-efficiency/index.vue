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
                <div class="row">
                    <div class="col-4"></div>
                    <div class="col-4">
                        <p style="text-align: center;">
                            <b>Unit : {{ input_field.unit_name }}</b>
                        </p>
                        <p style="text-align: center;">
                            <b>Date : {{ input_field.production_date }}</b>
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="d-flex flex-row-reverse bd-highlight w-100">
                            <div class="bd-highlight">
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

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm" id="printArea">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head">Floor</th>
                                <th scope="col" class="t_head">Line</th>
                                <th scope="col" class="t_head">Plan Man Hours</th>
                                <th scope="col" class="t_head">Actual Man Hours</th>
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
                                            <td>{{ item.hr_line_name }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                <!-- smv: {{ item.stl_smv }} | target: {{ item.plan_target }} -->
                                                {{
                                                    parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                        parseFloat(item.production_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                                <!-- {{ summary.line_sah[item.hr_line_id] }} -->
                                            </td>
                                            <td>
                                                <!-- smv: {{ item.production_smv }} | target: {{ item.plan_target }} -->
                                                {{ numberFormat(item.actual_sah, 2, '.', ',') }} 
                                                <!-- {{
                                                    parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
                                                        0 : parseFloat(item.output_qty)) *
                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                            parseFloat(item.production_smv))) / 60).toFixed(2)
                                                }} -->
                                            </td>
                                            <td>
                                                <!-- {{ numberFormat((summary.line_sah[item.hr_line_id] / (item.number_worker * item.hour)) * 100, 2, '.', ',') }}% -->
                                                <!-- {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }} -->
                                                <!-- {{
                                                    parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                        parseFloat(item.production_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }} / {{
                                                    parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour))).toFixed(2)
                                                }} * 100 -->
                                                {{
                                                    (
                                                    (
                                                        (
                                                        parseFloat(item.production_smv || 0) *
                                                        parseFloat(item.plan_target || 0)
                                                        ) / 60
                                                    ) /
                                                    (
                                                        parseFloat(item.number_worker || 0) *
                                                        parseFloat(item.hour || 0)
                                                    ) * 100
                                                    ).toFixed(2)
                                                }}%
                                            </td>
                                            <td>{{ item.efficiency_percentage }}%</td>
                                            <td>
                                                <!-- {{ summary.line_plan_target[item.hr_line_id] }} -->
                                                {{ item.plan_target }}
                                            </td>
                                            <td>{{ item.output_qty }}</td>
                                            <td>{{ item.remarks }}</td>
                                        </tr>
                                        <tr v-else>
                                            <td>{{ item.hr_line_name }}</td>
                                            <td>
                                                {{
                                                    parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 :
                                                        parseFloat(item.number_worker)) *
                                                        (item.hour == null || isNaN(item.hour) ? 0 :
                                                            parseFloat(item.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ item.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                        parseFloat(item.production_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                                <!-- {{ summary.line_sah[item.hr_line_id] }} -->
                                            </td>
                                            <td>
                                                {{ numberFormat(item.actual_sah, 2, '.', ',') }}
                                                <!-- {{
                                                    parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
                                                        0 : parseFloat(item.output_qty)) *
                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                            parseFloat(item.production_smv))) / 60).toFixed(2)
                                                }} -->
                                            </td>
                                            <td>
                                                <!-- {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }} -->
                                                <!-- {{ numberFormat((summary.line_sah[item.hr_line_id] / (item.number_worker * item.hour)) * 100, 2, '.', ',') }}% -->
                                                {{
                                                    (
                                                    (
                                                        (
                                                        parseFloat(item.production_smv || 0) *
                                                        parseFloat(item.plan_target || 0)
                                                        ) / 60
                                                    ) /
                                                    (
                                                        parseFloat(item.number_worker || 0) *
                                                        parseFloat(item.hour || 0)
                                                    ) * 100
                                                    ).toFixed(2)
                                                }}%
                                            </td>
                                            <td>{{ item.efficiency_percentage }}%</td>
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
                                    <tr>
                                        <th scope="row" class="t-total" colspan="2">Total/Avg</th>
                                        <td class="t-total" v-html="calculate_plan_man_hours(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_man_hours(line_data)"></td>
                                        <!-- <td class="t-total" v-html="summary.floor_sah[line_data[0].hr_floor_id]"></td> -->
                                        <td class="t-total" v-html="calculate_plan_sah(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_sah(line_data)"></td>
                                        <!-- <td class="t-total" v-html="numberFormat((summary.floor_sah[line_data[0].hr_floor_id]/calculate_plan_man_hours(line_data)) * 100, 2, '.', ',') + '%'"></td> -->
                                        <td class="t-total" v-html="calculate_plan_efficiency(line_data)"></td>
                                        <td class="t-total" v-html="calculate_efficiency(line_data, true, true)"></td>
                                        <!-- <td class="t-total" v-html="summary.floor_plan_target[line_data[0].hr_floor_id]"></td> -->
                                        <td class="t-total" v-html="calculate_plan_target(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_output(line_data)"></td>
                                        <td class="t-total"></td>
                                    </tr>
                                </template>
                                <tr class="t-footer">
                                    <th scope="row" class="t-total" colspan="2">{{ input_field.unit_name }} Total/Avg</th>
                                    <td class="t-total" v-html="calculate_grant_plan_man_hours(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_man_hours(input_field.data)"></td>
                                    <!-- <td class="t-total" v-html="summary.total_sah"></td> -->
                                    <td class="t-total" v-html="calculate_grant_plan_sah(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_sah(input_field.data)"></td>
                                    <!-- <td class="t-total" v-html="numberFormat((summary.total_sah/calculate_grant_plan_man_hours(input_field.data)) * 100, 2, '.', ',') + '%'"></td> -->
                                    <td class="t-total" v-html="calculate_grant_plan_efficiency(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_efficiency(input_field.data, true, true)"></td>
                                    <!-- <td class="t-total" v-html="summary.total_plan_target"></td> -->
                                    <td class="t-total" v-html="calculate_grant_plan_target(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_output(input_field.data)"></td>
                                    <td class="t-total"></td>
                                </tr>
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
    name: "IE_Line_Wise_Efficiency_List",

    data() {
        return {
            yesterday: null,
            fields: {
                unit_id: null,
                production_date: null,
            },
            input_field: {
                unit_name: null,
                production_date: null,
                unit_id: null,
                data: [],
            },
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
        async getListData() {
            let self = this;
            this.input_field.unit_name = null;
            this.input_field.production_date = null;
            this.input_field.data = [];
            if (this.fields.unit_id && this.fields.production_date) {
                await axios
                    .get(`/ind_eng/line_wise_efficiency/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.production_date = response.data.production_date;
                        self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
                        // self.summary = response.data.summary ?? {
                        //     line_plan_target: null,
                        //     floor_plan_target: null,
                        //     total_plan_target: null,
                        //     line_sah: null,
                        //     floor_sah: null,
                        //     total_sah: null,
                        // };
                    });

            }
        },
        calculate_plan_man_hours(line_data) {
            let total_plan_man_hours = 0;
            Object.values(line_data).forEach((item) => {

                total_plan_man_hours += parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 : parseFloat(item.number_worker)) *
                    (item.hour == null || isNaN(item.hour) ? 0 : parseFloat(item.hour)));
            });
            return parseFloat(total_plan_man_hours).toFixed(2);
        },
        calculate_grant_plan_man_hours(data) {
            let total_plan_man_hours = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    total_plan_man_hours += parseFloat((item.number_worker == null || isNaN(item.number_worker) ? 0 : parseFloat(item.number_worker)) *
                        (item.hour == null || isNaN(item.hour) ? 0 : parseFloat(item.hour)));
                });
            });
            return parseFloat(total_plan_man_hours).toFixed(2);
        },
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
        calculate_plan_sah(line_data, fixed = true) {
            let plan_sah = 0;
            Object.values(line_data).forEach((item) => {
                plan_sah += parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                    parseFloat(item.production_smv)) *
                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                        parseFloat(item.plan_target))) / 60);
            });
            if (fixed) {
                return parseFloat(plan_sah).toFixed(2);
            }
            return parseFloat(plan_sah);
        },
        calculate_grant_plan_sah(data) {
            let totalPlanSah = 0;
            data.map(floorWise => {
                totalPlanSah += this.calculate_plan_sah(floorWise, false)
            });
            return totalPlanSah.toFixed(2);
            let plan_sah = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    plan_sah += parseFloat(((item.stl_smv == null || isNaN(item.stl_smv) ? 0 :
                        parseFloat(item.stl_smv)) *
                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                            parseFloat(item.plan_target))) / 60);
                });
            });
            return parseFloat(plan_sah).toFixed(2);
        },
        calculate_actual_sah(line_data, isNumberFormat = true, forEfficiency = false) {
            // let actual_sah = 0;
            
            let actual_sah = !forEfficiency 
                                ? Object.values(line_data).reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.actual_sah), 0) 
                                : Object.values(line_data)
                                        .filter(lineData => parseFloat(lineData.total_man_hrs) > 0)
                                        .reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.actual_sah), 0);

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
            let actual_sah = 0;
            Object.values(data).forEach((line_data) => {
                actual_sah += !forEfficiency 
                                ? this.calculate_actual_sah(line_data, false) 
                                : this.calculate_actual_sah(line_data, false, true);
            });

            if (isNumberFormat) {
                return this.numberFormat(actual_sah, 2, '.', ',');
            }

            return actual_sah;
            // return parseFloat(actual_sah).toFixed(2);
        },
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
        calculate_actual_output(line_data) {
            let actual_output = 0;
            Object.values(line_data).forEach((item) => {

                actual_output += parseFloat((item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)));
            });
            return parseFloat(actual_output).toFixed(2);
        },
        calculate_grant_actual_output(data) {
            let actual_output = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    actual_output += parseFloat((item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)));
                });
            });
            return parseFloat(actual_output).toFixed(2);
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
</style>