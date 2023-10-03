<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col pb-0">
                        <span class="header-title">Day Efficiency</span>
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
                <p style="text-align: center;">
                    <b>Unit : {{ input_field.unit_name }}</b>
                </p>
                <p style="text-align: center;">
                    <b>Date : {{ input_field.production_date }}</b>
                </p>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head" colspan="6">Order Details</th>
                                <th scope="col" class="t_head" colspan="2">SMV</th>
                                <th scope="col" class="t_head" colspan="7">Plan</th>
                                <th scope="col" class="t_head" colspan="7">Total Worker Present</th>
                                <th scope="col" class="t_head" :colspan="7 + input_field.count_man_hours">
                                    Productivity & Efficiency
                                </th>
                                <th scope="col" class="t_head" colspan="5">Profit Margin</th>
                            </tr>
                            <tr class="sticky-top">
                                <th scope="col" class="t_head">Floor</th>
                                <th scope="col" class="t_head">Sewing Line No</th>
                                <th scope="col" class="t_head">Buyer</th>
                                <th scope="col" class="t_head">Order No/Style</th>
                                <th scope="col" class="t_head">Product Category</th>
                                <th scope="col" class="t_head">MBM Order No.</th>
                                <th scope="col" class="t_head">Sewing SMV</th>
                                <th scope="col" class="t_head">Costing SMV</th>
                                <th scope="col" class="t_head">Plan MP</th>
                                <th scope="col" class="t_head">Plan Target</th>
                                <th scope="col" class="t_head">Plan WH</th>
                                <th scope="col" class="t_head">Plan Man Hour</th>
                                <th scope="col" class="t_head">Plan SAH</th>
                                <th scope="col" class="t_head">Plan Target Effi %</th>
                                <th scope="col" class="t_head">Product CM ($)</th>
                                <th scope="col" class="t_head">MO</th>
                                <th scope="col" class="t_head">HP</th>
                                <th scope="col" class="t_head">IM</th>
                                <th scope="col" class="t_head">Total Manpower</th>
                                <th scope="col" class="t_head">Plan Vs Present MP</th>
                                <th scope="col" class="t_head">Day Working Hour</th>
                                <th scope="col" class="t_head" v-for="man_hours_index in input_field.count_man_hours"
                                    :key="man_hours_index">
                                    {{ 7 + man_hours_index }} th
                                </th>
                                <th scope="col" class="t_head">Input Qty (Pcs)</th>
                                <th scope="col" class="t_head">Total Output Qty (Pcs)</th>
                                <th scope="col" class="t_head">WIP</th>
                                <th scope="col" class="t_head">Sewing Start Date</th>
                                <th scope="col" class="t_head">Running Days</th>
                                <th scope="col" class="t_head">Day Man Hour</th>
                                <th scope="col" class="t_head">Day SAH</th>
                                <th scope="col" class="t_head">Efficiency %</th>
                                <th scope="col" class="t_head">CPM ($)</th>
                                <th scope="col" class="t_head">Line Cost as per CPM</th>
                                <th scope="col" class="t_head">Line Earn as per CM</th>
                                <th scope="col" class="t_head">Profit/Loss</th>
                                <th scope="col" class="t_head">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="input_field.data.length == 0">
                                <td colspan="35">No Data Found!</td>
                            </tr>
                            <tr v-for="(item, index) in input_field.data" :key="index">
                                <th scope="row">{{ item.hr_floor_name }}</th>
                                <td>{{ item.hr_line_name }}</td>
                                <td>{{ item.buyer }}</td>
                                <td>{{ item.stl_no }}</td>
                                <td>{{ item.prd_type_name }}</td>
                                <td>{{ item.order_code }}</td>
                                <td>{{ item.stl_smv }}</td>
                                <td>{{ item.production_smv }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>${{ item.cm }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td v-for="man_hours_index in input_field.count_man_hours" :key="man_hours_index">{{
                                    item.man_hrs_data[man_hours_index + 7].worker }}</td>
                                <td>
                                    <span v-if="item.d_p_status=='In'"></span>
                                    {{ item.d_p_status }}
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row my-0">
                    <div class="col-sm-12 py-0">
                        <div class="submit-invoice invoice-save-btn pull-right">
                            <button type="button" class="btn btn-outline-success">
                                <i class="fa fa-save"></i>
                                Update
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>


export default {
    name: "IE_Day_Efficiency_List",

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
                count_man_hours: 1,
                data: [],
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
            this.input_field.count_man_hours = 1;
            if (this.fields.unit_id && this.fields.production_date) {
                await axios
                    .get(`/ind_eng/day_efficiency/${this.fields.unit_id}/edit`, {
                        params: {
                            fields: this.fields,
                        }
                    })
                    .then(function (response) {
                        self.input_field.unit_name = response.data.unit_name;
                        self.input_field.production_date = response.data.production_date;
                        self.input_field.count_man_hours = response.data.count_man_hours;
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
    height: calc(100vh - 370px);
    text-align: center;
    white-space: nowrap;
}

.sticky-top {
    z-index: 0 !important;
}
</style>