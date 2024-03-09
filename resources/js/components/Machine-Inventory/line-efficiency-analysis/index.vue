<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col pb-0">
                        <span class="header-title">Line Efficiency Analysis</span>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id" :filterable="true"
                                :options="Object.values(data.units)" id="unit" placeholder="Type to search unit ..."
                                @input="getLines">
                            </v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>


                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.line_id" label="label"
                                :reduce="line => line.value" :filterable="true"
                                :options="lines" id="line" placeholder="Type to search Line ...">
                            </v-select>
                            <label for="line">Line</label>
                        </div>
                    </div>

                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required">
                            <input type="date" v-model="fields.start_date" class="form-control" id="start-date"
                                required />
                            <label for="start-date">Start Date</label>
                        </div>
                    </div>

                    <div class="col pb-0">
                        <div class="form-group has-float-label has-required">
                            <input type="date" v-model="fields.end_date" class="form-control" id="end-date"
                                required />
                            <label for="end-date">End Date</label>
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
                            <b>Date : {{ input_field.start_date }} To {{ input_field.end_date }}</b>
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="d-flex flex-row-reverse bd-highlight w-100">
                            <div class="bd-highlight">
                                <a type="button" class="btn btn-success btn-sm"
                                    :href="'/ind_eng/line_wise_efficiency_excel_data/' + fields.unit_id + '/' + fields.line_id + '/' + fields.start_date + '/' + fields.end_date"
                                    tabindex="0" style="color: white;" target="_blank">
                                    <i class="fa fa-file-excel-o"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head">Floor</th>
                                <th scope="col" class="t_head">Line</th>
                                <th scope="col" class="t_head">Date</th>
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
                                    <tr>
                                        <!-- <tr v-if="line_index == 0"> -->
                                            <th scope="row">{{ line_data.hr_floor_name }}</th>
                                            <td>{{ line_data.hr_line_name }}</td>
                                            <td>{{ line_data.production_date }}</td>
                                            <td>
                                                {{
                                                    parseFloat((line_data.number_worker == null || isNaN(line_data.number_worker) ? 0 :
                                                        parseFloat(line_data.number_worker)) *
                                                        (line_data.hour == null || isNaN(line_data.hour) ? 0 :
                                                            parseFloat(line_data.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ numberFormat(line_data.man_hrs, 2, '.', ',') }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((line_data.production_smv == null || isNaN(line_data.production_smv) ? 0 :
                                                        parseFloat(line_data.production_smv)) *
                                                        (line_data.plan_target == null || isNaN(line_data.plan_target) ? 0 :
                                                            parseFloat(line_data.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{ numberFormat(line_data.achieve_sah, 2, '.', ',') }}
                                                <!-- {{
                                                    parseFloat(((line_data.output_qty == null || isNaN(line_data.output_qty) ?
                                                        0 : parseFloat(line_data.output_qty)) *
                                                        (line_data.production_smv == null || isNaN(line_data.production_smv) ? 0 :
                                                            parseFloat(line_data.production_smv))) / 60).toFixed(2)
                                                }} -->
                                            </td>
                                            <td>
                                                {{ line_data.plan_target_efficiency ? line_data.plan_target_efficiency + '%' : '' }}
                                            </td>
                                            <td>{{ numberFormat(line_data.efficiency_percentage, 2, '.', ',') }}%</td>
                                            <td>{{ line_data.plan_target }}</td>
                                            <td>{{ line_data.output_qty }}</td>
                                            <td>{{ line_data.remarks }}</td>
                                        </tr>
                                        <!-- <tr v-else>
                                            <td>{{ line_data.hr_line_name }}</td>
                                            <td>
                                                {{
                                                    parseFloat((line_data.number_worker == null || isNaN(line_data.number_worker) ? 0 :
                                                        parseFloat(line_data.number_worker)) *
                                                        (line_data.hour == null || isNaN(line_data.hour) ? 0 :
                                                            parseFloat(line_data.hour))).toFixed(2)
                                                }}
                                            </td>
                                            <td>{{ line_data.total_man_hrs }}</td>
                                            <td>
                                                {{
                                                    parseFloat(((line_data.production_smv == null || isNaN(line_data.production_smv) ? 0 :
                                                        parseFloat(line_data.production_smv)) *
                                                        (line_data.plan_target == null || isNaN(line_data.plan_target) ? 0 :
                                                            parseFloat(line_data.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(((line_data.output_qty == null || isNaN(line_data.output_qty) ?
                                                        0 : parseFloat(line_data.output_qty)) *
                                                        (line_data.production_smv == null || isNaN(line_data.production_smv) ? 0 :
                                                            parseFloat(line_data.production_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{ line_data.plan_target_efficiency ? line_data.plan_target_efficiency + '%' : '' }}
                                            </td>
                                            <td>{{ line_data.efficiency_percentage }}%</td>
                                            <td>{{ line_data.plan_target }}</td>
                                            <td>
                                                {{ line_data.output_qty }}
                                            </td>
                                            <td>{{ line_data.remarks }}</td>

                                        </tr> -->
                                    <!-- </tr> -->
                                    <!-- <template v-for="(item, item_index) in line_data">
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
                                                {{
                                                    parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                        parseFloat(item.production_smv)) *
                                                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                            parseFloat(item.plan_target))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
                                                        0 : parseFloat(item.output_qty)) *
                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                            parseFloat(item.production_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
                                            </td>
                                            <td>{{ item.efficiency_percentage }}%</td>
                                            <td>{{ item.plan_target }}</td>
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
                                            </td>
                                            <td>
                                                {{
                                                    parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
                                                        0 : parseFloat(item.output_qty)) *
                                                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                                                            parseFloat(item.production_smv))) / 60).toFixed(2)
                                                }}
                                            </td>
                                            <td>
                                                {{ item.plan_target_efficiency ? item.plan_target_efficiency + '%' : '' }}
                                            </td>
                                            <td>{{ item.efficiency_percentage }}%</td>
                                            <td>{{ item.plan_target }}</td>
                                            <td>
                                                {{ item.output_qty }}
                                            </td>
                                            <td>{{ item.remarks }}</td>

                                        </tr>

                                    </template> -->
                                    <!-- <tr>
                                        <th scope="row" class="t-total" colspan="2">Total/Avg</th>
                                        <td class="t-total" v-html="calculate_plan_man_hours(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_man_hours(line_data)"></td>
                                        <td class="t-total" v-html="calculate_plan_sah(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_sah(line_data)"></td>
                                        <td class="t-total" v-html="calculate_plan_efficiency(line_data)"></td>
                                        <td class="t-total" v-html="calculate_efficiency(line_data)"></td>
                                        <td class="t-total" v-html="calculate_plan_target(line_data)"></td>
                                        <td class="t-total" v-html="calculate_actual_output(line_data)"></td>
                                        <td class="t-total"></td>
                                    </tr> -->
                                </template>
                                <!-- <tr class="t-footer">
                                    <th scope="row" class="t-total" colspan="2">{{ input_field.unit_name }} Total/Avg</th>
                                    <td class="t-total" v-html="calculate_grant_plan_man_hours(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_man_hours(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_plan_sah(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_sah(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_plan_efficiency(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_efficiency(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_plan_target(input_field.data)"></td>
                                    <td class="t-total" v-html="calculate_grant_actual_output(input_field.data)"></td>
                                    <td class="t-total"></td>
                                </tr> -->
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
    name: "Ie_Line_Efficiency_Analysis",

    data() {
        return {
            yesterday: null,
            fields: {
                unit_id: null,
                line_id: null,
                start_date: null,
                end_date: null,
            },
            input_field: {
                unit_name: null,
                production_date: null,
                unit_id: null,
                data: [],
            },
            lines: [],
        };
    },

    props: ["data"],

    mounted() {
        const date = new Date();
        const yesterday = new Date(date.getTime());
        yesterday.setDate(date.getDate() - 1);

        this.yesterday = yesterday.toISOString().slice(0, 10);
        this.fields.start_date = this.yesterday;
        this.fields.end_date = this.yesterday;
        this.fields.unit_id = this.data.auth_user_unit ? parseInt(this.data.auth_user_unit) : null;
        this.getListData();
    },
    watch: {
    },
    created() {
        
    },
    mounted() {
        if (this.fields.unit_id != null) {
            this.getLines();
        }
    },
    computed: {

    },
    methods: {
        async getLines() {
            console.log('fires');
            await axios.get(`/ind_eng/line_efficiency_analysis/get_lines/${this.fields.unit_id}`)
                        .then(response => {
                            this.lines = response.data
                        })
                        .catch(error => {
                            console.log(error)
                        });
        },

        async getListData() {
            let self = this;
            this.input_field.unit_name = null;
            this.input_field.production_date = null;
            this.input_field.data = [];
            // console.log(this.fields.unit_id, this.fields.line_id, this.fields.start_date, this.fields.end_date );
            if (this.fields.unit_id != null && this.fields.line_id != null && this.fields.start_date != null && this.fields.end_date != null ) {
                await axios
                    .post(`/ind_eng/line_efficiency_analysis/get_data`, { fields: this.fields, })
                    .then(function (response) {
                        console.log(response);
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.start_date = response.data.start_date;
                        self.input_field.end_date = response.data.end_date;
                        // self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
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
        calculate_plan_sah(line_data) {
            let plan_sah = 0;
            Object.values(line_data).forEach((item) => {
                plan_sah += parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                    parseFloat(item.production_smv)) *
                    (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                        parseFloat(item.plan_target))) / 60);
            });
            return parseFloat(plan_sah).toFixed(2);
        },
        calculate_grant_plan_sah(data) {
            let plan_sah = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    plan_sah += parseFloat(((item.production_smv == null || isNaN(item.production_smv) ? 0 :
                        parseFloat(item.production_smv)) *
                        (item.plan_target == null || isNaN(item.plan_target) ? 0 :
                            parseFloat(item.plan_target))) / 60);
                });
            });
            return parseFloat(plan_sah).toFixed(2);
        },
        calculate_actual_sah(line_data) {
            let actual_sah = 0;
            Object.values(line_data).forEach((item) => {
                actual_sah += parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
                    0 : parseFloat(item.output_qty)) *
                    (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                        parseFloat(item.production_smv))) / 60);
            });
            return parseFloat(actual_sah).toFixed(2);
        },
        calculate_grant_actual_sah(data) {
            let actual_sah = 0;
            Object.values(data).forEach((line_data) => {
                Object.values(line_data).forEach((item) => {

                    actual_sah += parseFloat(((item.output_qty == null || isNaN(item.output_qty) ?
                        0 : parseFloat(item.output_qty)) *
                        (item.production_smv == null || isNaN(item.production_smv) ? 0 :
                            parseFloat(item.production_smv))) / 60);
                });
            });
            return parseFloat(actual_sah).toFixed(2);
        },
        calculate_plan_efficiency(line_data) {
            let plan_man_hours = this.calculate_plan_man_hours(line_data);
            let plan_sah = this.calculate_plan_sah(line_data);

            let total = 0;
            let count = line_data.length;
            line_data.map(data => {
                total += parseFloat(data.plan_target_efficiency);
            });

            return isFinite(total/count) ? (total/count).toFixed(2) + '%' : '0%';

            // return isFinite(plan_man_hours / plan_sah) ? parseFloat(plan_man_hours / plan_sah).toFixed(2) + '%' : '0%';
        },
        calculate_grant_plan_efficiency(data) {
            let plan_man_hours = this.calculate_grant_plan_man_hours(data);
            let plan_sah = this.calculate_grant_plan_sah(data);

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
        calculate_efficiency(line_data, showPercentage = true) {
            let plan_man_hours = this.calculate_actual_man_hours(line_data);
            let plan_sah = this.calculate_actual_sah(line_data);

            let output = isFinite(plan_sah / plan_man_hours) ? ((parseFloat(plan_sah / plan_man_hours) * 100) / line_data.length).toFixed(2) : '0';

            return showPercentage ? `${output}%` : output;

            // return isFinite(plan_man_hours / plan_sah) ? parseFloat(plan_man_hours / plan_sah).toFixed(2) + '%' : '0%';
        },
        calculate_grant_efficiency(data) {
            let plan_man_hours = this.calculate_grant_actual_man_hours(data);
            let plan_sah = this.calculate_grant_actual_sah(data);

            let total = 0;
            let count = data.length;

            data.map(d => {
                total += this.calculate_efficiency(d, false);
            })

            return isFinite(total / count) ? parseFloat(total / count).toFixed(2) + '%' : '0%';

            // return isFinite(plan_man_hours / plan_sah) ? parseFloat(plan_man_hours / plan_sah).toFixed(2) + '%' : '0%';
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