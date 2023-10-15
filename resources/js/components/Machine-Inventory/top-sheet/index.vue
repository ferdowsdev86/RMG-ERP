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
                                <a type="button" class="btn btn-success btn-sm"
                                    :href="'/ind_eng/top_sheet_excel_data/' + fields.unit_id + '/' + fields.production_date"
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
                                <th scope="col" class="t_head" rowspan="2">Floor</th>
                                <th scope="col" class="t_head" rowspan="2">Present MP</th>
                                <th scope="col" class="t_head" colspan="2">W. Hour</th>
                                <th scope="col" class="t_head" colspan="3">Day Qty.</th>
                                <th scope="col" class="t_head" colspan="3">Month Qty</th>
                                <th scope="col" class="t_head" colspan="4">SAH Status</th>
                                <th scope="col" class="t_head" colspan="2">Man Hours</th>
                                <th scope="col" class="t_head" colspan="2">Efficiency (%)</th>
                                <th scope="col" class="t_head" colspan="3">Profit/Loss</th>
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
                                <th scope="col" class="t_head">Day%</th>
                                <th scope="col" class="t_head">MTD %</th>
                                <th scope="col" class="t_head">Earn MTD</th>
                                <th scope="col" class="t_head">Cost MTD</th>
                                <th scope="col" class="t_head">P/L- MTD</th>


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
                                    <td>{{ item.day_working_hour }}</td>
                                    <td>{{ item.monthly_day_working_hour }}</td>
                                    <td>{{ item.plan_target }}</td>
                                    <td>{{ item.output_qty }}</td>
                                    <td
                                        :class="(parseFloat(item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)) - parseFloat(item.plan_target == null || isNaN(item.plan_target) ? 0 : parseFloat(item.plan_target))) < 0 ? 'text-danger' : 'text-success'">
                                        {{
                                            parseFloat(item.output_qty == null || isNaN(item.output_qty) ? 0 :
                                                parseFloat(item.output_qty)) -
                                            parseFloat(item.plan_target == null || isNaN(item.plan_target) ? 0 :
                                                parseFloat(item.plan_target))
                                        }}
                                    </td>
                                    <td>{{ item.monthly_plan_target }}</td>
                                    <td>{{ item.monthly_output_qty }}</td>
                                    <td
                                        :class="(parseFloat(item.monthly_output_qty == null || isNaN(item.monthly_output_qty) ? 0 : parseFloat(item.monthly_output_qty)) - parseFloat(item.monthly_plan_target == null || isNaN(item.monthly_plan_target) ? 0 : parseFloat(item.monthly_plan_target))) < 0 ? 'text-danger' : 'text-success'">
                                        {{ parseFloat(item.monthly_output_qty == null || isNaN(item.monthly_output_qty) ? 0
                                            : parseFloat(item.monthly_output_qty)) - parseFloat(item.monthly_plan_target == null
                                                || isNaN(item.monthly_plan_target) ? 0 : parseFloat(item.monthly_plan_target)) }}
                                    </td>
                                    <td>{{ item.plan_day_sah }}</td>
                                    <td>{{ item.day_achieve_sah }}</td>
                                    <td>{{ item.monthly_plan_day_sah }}</td>
                                    <td>{{ item.monthly_day_achieve_sah }}</td>
                                    <td>{{ item.day_man_hrs }}</td>
                                    <td>{{ item.monthly_day_man_hrs }}</td>
                                    <td>
                                        {{
                                            parseFloat(parseFloat(item.day_achieve_sah == null || isNaN(item.day_achieve_sah) ?
                                                0
                                                : parseFloat(item.day_achieve_sah)) /
                                                parseFloat(item.without_minute_day_man_hrs == null ||
                                                    isNaN(item.without_minute_day_man_hrs) ? 0
                                                    : parseFloat(item.without_minute_day_man_hrs)) * 100).toFixed(2)
                                        }}%
                                    </td>
                                    <td>
                                        {{
                                            parseFloat(parseFloat(item.monthly_day_achieve_sah == null ||
                                                isNaN(item.monthly_day_achieve_sah) ?
                                                0
                                                : parseFloat(item.monthly_day_achieve_sah)) /
                                                parseFloat(item.without_minute_monthly_day_man_hrs == null ||
                                                    isNaN(item.without_minute_monthly_day_man_hrs) ? 0
                                                    : parseFloat(item.without_minute_monthly_day_man_hrs)) * 100).toFixed(2)
                                        }}%
                                    </td>
                                    <td>{{ item.earn_mtd }}</td>
                                    <td>{{ item.cost_mtd }}</td>
                                    <td
                                        :class="(parseFloat(item.earn_mtd == null || isNaN(item.earn_mtd) ? 0 : parseFloat(item.earn_mtd)) - parseFloat(item.cost_mtd == null || isNaN(item.cost_mtd) ? 0 : parseFloat(item.cost_mtd))) < 0 ? 'text-danger' : 'text-success'">
                                        {{
                                            parseFloat(parseFloat(item.earn_mtd == null || isNaN(item.earn_mtd) ? 0 :
                                                parseFloat(item.earn_mtd)) -
                                                parseFloat(item.cost_mtd == null || isNaN(item.cost_mtd) ? 0 :
                                                    parseFloat(item.cost_mtd))).toFixed(2)
                                        }}
                                    </td>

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
    name: "IE_Top_Sheet_List",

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
                    .get(`/ind_eng/top_sheet/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.production_date = response.data.production_date;
                        self.input_field.unit_id = self.fields.unit_id;
                        self.input_field.data = response.data.value ? Object.values(response.data.value) : [];
                    });

            }
        },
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
</style>