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
                            <v-select @change="getLines" v-model="fields.shift_id" label="label"
                                :reduce="item => item.value" :filterable="true"
                                :options="[{value: 1, label: 'Day'}, {value: 2, label: 'Night'}]" id="shift" placeholder="Select a Shift">
                            </v-select>
                            <label for="shift">Shift</label>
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
                <template v-else>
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
                                    <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                    <!-- <a type="button" class="btn btn-success btn-sm"
                                        :href="'/ind_eng/line_wise_efficiency_excel_data/' + fields.unit_id + '/' + fields.line_id + '/' + fields.start_date + '/' + fields.end_date"
                                        tabindex="0" style="color: white;" target="_blank">
                                        <i class="fa fa-file-excel-o"></i>
                                    </a> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive" id="printArea">
                        <LineEfficiencyAnalysisTable :data="input_field.data" :summary="input_field.summary"></LineEfficiencyAnalysisTable>
                        <!-- <table class="table table-hover table-bordered table-sm">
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
                                        <tr v-if="line_index == 0">
                                            <th scope="row" :rowspan="input_field.data.length">{{ line_data.hr_floor_name }}</th>
                                            <td :rowspan="input_field.data.length">{{ line_data.hr_line_name }}</td>
                                            <td>{{ line_data.production_date }}</td>
                                            <td>{{ line_data.plan_man_hrs }}</td>
                                            <td>{{ line_data.total_man_hrs }}</td>
                                            <td>{{ line_data.plan_sah }}</td>
                                            <td>{{ line_data.sah }}</td>
                                            <td>{{ line_data.plan_eff + '%' }}</td>
                                            <td>{{ line_data.efficiency_percentage }}%</td>
                                            <td>{{ line_data.plan_target }}</td>
                                            <td>{{ line_data.output_qty }}</td>
                                            <td>{{ line_data.remarks }}</td>
                                        </tr>
                                        <tr v-else>
                                            <td>{{ line_data.production_date }}</td>
                                            <td>{{ line_data.plan_man_hrs }}</td>
                                            <td>{{ line_data.total_man_hrs }}</td>
                                            <td>{{ line_data.plan_sah }}</td>
                                            <td>{{ line_data.sah }}</td>
                                            <td>{{ line_data.plan_eff + '%' }}</td>
                                            <td>{{ line_data.efficiency_percentage }}%</td>
                                            <td>{{ line_data.plan_target }}</td>
                                            <td>{{ line_data.output_qty }}</td>
                                            <td>{{ line_data.remarks }}</td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table> -->
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

<script>
import LineEfficiencyAnalysisTable from './LineEfficiencyAnalysisTable.vue';

export default {
    name: "Ie_Line_Efficiency_Analysis",

    data() {
        return {
            yesterday: null,
            fields: {
                unit_id: null,
                shift_id: null,
                line_id: null,
                start_date: null,
                end_date: null,
            },
            input_field: {
                unit_name: null,
                production_date: null,
                unit_id: null,
                data: [],
                summary: null
            },
            lines: [],
            loading: false,
        };
    },

    props: ["data"],

    components: { LineEfficiencyAnalysisTable },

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
        excelDownload() {
            this.isDownload = true;
            setTimeout(function() {
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "Day-efficiency-report.xls";
                a.click();
            }, 200);

            setTimeout(function() { window.URL.revokeObjectURL(url); }, 300);

            let self = this;
            setTimeout(function() {
                self.isDownload = false;
            }, 500);
        },
        async getLines() {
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
            self.loading = true;
            // console.log(this.fields.unit_id, this.fields.line_id, this.fields.start_date, this.fields.end_date );
            if (this.fields.unit_id != null && this.fields.line_id != null && this.fields.start_date != null && this.fields.end_date != null ) {
                await axios
                    .get(`/ind_eng/line_efficiency_analysis/get_data`, { 
                        params: {
                            fields:  this.fields
                        }
                    })
                    .then(function (response) {
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.start_date = response.data.start_date;
                        self.input_field.end_date = response.data.end_date;
                        // self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
                        self.input_field.summary = response.data.summary;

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