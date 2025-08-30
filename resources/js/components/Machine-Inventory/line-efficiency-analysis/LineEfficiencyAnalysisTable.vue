<template>
    <div>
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
                    <th scope="col" class="t_head">Mode</th>
                    <th scope="col" class="t_head">Remarks</th>
                </tr>

            </thead>
            <tbody>
                <tr v-if="data.length == 0">
                    <td colspan="11">No Data Found!</td>
                </tr>
                <template v-else>
                    <template v-for="(_data, idx) in data">
                        <tr v-if="idx == 0" :key="idx">
                            <th scope="row" :rowspan="data.length">{{ _data.hr_floor_name }}</th>
                            <td :rowspan="data.length">{{ _data.hr_line_name }}</td>
                            <td>{{ _data.production_date }}</td>
                            <td>{{ _data.plan_man_hrs }}</td>
                            <td>{{ _data.total_man_hrs }}</td>
                            <td>{{ _data.plan_sah }}</td>
                            <td>{{ _data.sah }}</td>
                            <td>{{ _data.plan_eff + '%' }}</td>
                            <td>{{ _data.efficiency_percentage }}%</td>
                            <td>{{ _data.plan_target }}</td>
                            <td>{{ _data.output_qty }}</td>
                            <td :data-snapshot-by="_data.meta ?? 'not-yet'">{{ _data.mode }}</td>
                            <td>{{ _data.remarks }}</td>
                        </tr>
                        <tr v-else :key="idx">
                            <td>{{ _data.production_date }}</td>
                            <td>{{ _data.plan_man_hrs }}</td>
                            <td>{{ _data.total_man_hrs }}</td>
                            <td>{{ _data.plan_sah }}</td>
                            <td>{{ _data.sah }}</td>
                            <td>{{ _data.plan_eff + '%' }}</td>
                            <td>{{ _data.efficiency_percentage }}%</td>
                            <td>{{ _data.plan_target }}</td>
                            <td>{{ _data.output_qty }}</td>
                            <td :data-snapshot-by="_data.meta ?? 'not-yet'">{{ _data.mode }}</td>
                            <td>{{ _data.remarks }}</td>
                        </tr>
                    </template>
                    <tr v-if="summary != null">
                        <td colspan="3" class="text-left"><b>Total</b></td>
                        <td><b>{{ summary.plan_man_hrs }}</b></td>
                        <td><b>{{ summary.total_man_hrs }}</b></td>
                        <td><b>{{ summary.plan_sah }}</b></td>
                        <td><b>{{ summary.sah }}</b></td>
                        <td><b>{{ summary.plan_eff + '%' }}</b></td>
                        <td><b>{{ summary.efficiency_percentage }}%</b></td>
                        <td><b>{{ summary.plan_target }}</b></td>
                        <td><b>{{ summary.output_qty }}</b></td>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</template>

<script>
export default {
    name: "LineEfficiencyAnalysisTable",
    props: ["data", "summary"],
    data() {
        return {
            //
        };
    },

    mounted() {
        // 
    },
    watch: {
    },
    created() {
        //
    },
    mounted() {
        //
    },
    computed: {
        //
    },
    methods: {
        //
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