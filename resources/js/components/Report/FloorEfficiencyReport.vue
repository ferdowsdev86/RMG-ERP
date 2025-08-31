<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index: 9999;">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content" style="position: relative;">
                <div class="modal-header">
                    <div class="row">
                        <div class="col d-flex">
                            <a class="view prev_btn-job"  @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="ml-3 font-weight-bold modal-head-mobile">Floor Efficiency</h5>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary float-right" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                    </div>
                </div>
                <div class="modal-body" id="printarea">
                    <div class="row px-3" v-if="loader">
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
                    <div class="row" v-else>
                        <div class="col-sm-12 p-2">
                            <div class="panel">
                                <div class="panel-body p-0" id="specific-floor-efficiency">
                                    <table class="table table-hover table-bordered table-sm" border="1">
                                        <thead>
                                            <tr class="sticky-top bg-primary text-white">
                                                <th scope="col" class="t_head">Floor</th>
                                                <th scope="col" class="t_head">Line</th>
                                                <th scope="col" class="t_head">Costing SMV</th>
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
                                            <tr v-if="report_data.length == 0">
                                                <td colspan="11">No Data Found!</td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(line_data, line_index) in report_data">
                                                    <template v-for="(item, item_index) in line_data">
                                                        <tr v-if="item_index == 0">
                                                            <th scope="row" :rowspan="line_data.length">{{ item.hr_floor_name }}</th>
                                                            <td><span style="font-weight: 700; color: #559aa9; cursor: pointer;" @click="line_id=item.hr_line_id;line_name=item.hr_line_name;lineModal=true;">{{ item.hr_line_name }}</span></td>
                                                            <td>{{ numberFormat((item.plan_sah * 60) / item.output_qty, 2, '.', ',') }}</td>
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
                                                            <td><span style="font-weight: 700; color: #559aa9; cursor: pointer;" @click="line_id=item.hr_line_id;line_name=item.hr_line_name;lineModal=true;">{{ item.hr_line_name }}</span></td>
                                                            <td>{{ numberFormat((item.plan_sah * 60) / item.output_qty, 2, '.', ',') }}</td>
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
                                                    <tr class="bg-primary text-white">
                                                        <th scope="row" class="t-total" colspan="2">Total/Avg</th>
                                                        <td class="t-total" v-html="numberFormat(calculate_costing_sah(line_data, false) * 60 / calculate_actual_output(line_data, false), 2, '.', ',')"></td>
                                                        <td class="t-total" v-html="numberFormat(calculate_actual_sah(line_data, false) * 60 / calculate_actual_output(line_data, false), 2, '.', ',')"></td>
                                                        <td class="t-total" v-html="calculate_plan_man_hours(line_data)"></td>
                                                        <td class="t-total" v-html="calculate_actual_man_hours(line_data)"></td>
                                                        <!-- <td class="t-total" v-html="summary.floor_sah[line_data[0].hr_floor_id]"></td> -->
                                                        <td class="t-total" v-if="false" v-html="calculate_costing_sah(line_data)"></td>
                                                        <td class="t-total" v-html="calculate_plan_sah(line_data)"></td>
                                                        <td class="t-total" v-html="calculate_actual_sah(line_data)"></td>
                                                        <!-- <td class="t-total" v-html="numberFormat((summary.floor_sah[line_data[0].hr_floor_id]/calculate_plan_man_hours(line_data)) * 100, 2, '.', ',') + '%'"></td> -->
                                                        <!-- <td class="t-total" v-html="`${summary.plan_efficiency_by_floor[line_data[0].hr_floor_id]}%`"></td> -->
                                                        <td class="t-total" v-html="`${summary.plan_efficiency_by_floor?.[String(line_data[0].hr_floor_id)] || 0}%`"></td>
                                                        <!-- <td>{{ Object.keys(summary.plan_efficiency_by_floor[line_data[0].hr_floor_id]) }}</td> -->
                                                        <td class="t-total" v-html="calculate_efficiency(line_data, true, true)"></td>
                                                        <!-- <td class="t-total" v-html="summary.floor_plan_target[line_data[0].hr_floor_id]"></td> -->
                                                        <td class="t-total" v-html="calculate_plan_target(line_data)"></td>
                                                        <td class="t-total" v-html="calculate_actual_output(line_data)"></td>
                                                        <td class="t-total"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <LineEfficiencyAnalysisModal  v-if="lineModal" :unit_id="unit_id" :production_date="production_date" :shift="shift" :line_id="line_id" :line_name="line_name" @hideModal="lineModal=false" />
    </div>
</template>
<script>
import LineEfficiencyAnalysisModal from './LineEfficiencyAnalysisModal.vue';
 export default {
    name:"FloorEfficiencyReport",
    props:['unit_id','production_date','floor_id', 'shift'],
    components:{LineEfficiencyAnalysisModal},
    data() {
        return {
            loader:false,
            fields:{
                unit_id:this.unit_id,
                production_date:this.production_date,
                floor_id:this.floor_id
            },
            unit_name:null,
            report_data:[],
            summary: {
                'plan_efficiency': null
            },
            line_id:null,
            line_name:null,
            lineModal:false
        }
    },
    created() {
        this.fetchData();
    },
    
    methods: {
        async fetchData()
        {
            this.loader=true;
            this.fields.shift_id = this.shift;
            await axios
                .get(`/ind_eng/line_wise_efficiency/${this.fields.unit_id}/edit`, {
                    params: {
                        fields: this.fields,
                    }
                })
                .then(response => {
                    this.loader=false;
                    this.unit_name = response.data.data.unit_name;
                    this.report_data = response.data.data.values ? Object.values(response.data.data.values) : [];
                    this.summary = response.data.data.summary;
                });
        },
         
        calculate_costing_sah(line_data, fixed = true) {
            let costing_sah = 0;
            Object.values(line_data).forEach((item) => {
                costing_sah += item.costing_sah;
            });
            if (fixed) {
                return parseFloat(costing_sah).toFixed(2);
            }
            return parseFloat(costing_sah);
        },
        calculate_actual_output(line_data, numberFormat = true) {
            let actual_output = 0;
            Object.values(line_data).forEach((item) => {

                actual_output += parseFloat((item.output_qty == null || isNaN(item.output_qty) ? 0 : parseFloat(item.output_qty)));
            });
            return numberFormat ? parseFloat(actual_output).toFixed(2) : actual_output;
        },
        calculate_actual_sah(line_data, isNumberFormat = true, forEfficiency = false) {
            let actual_sah = !forEfficiency 
                                ? Object.values(line_data).reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.sah), 0) 
                                : Object.values(line_data)
                                        .filter(lineData => parseFloat(lineData.total_man_hrs) > 0)
                                        .reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.sah), 0);

            if (isNumberFormat) {
                return this.numberFormat(actual_sah, 2, '.', ',');
            }

            return actual_sah;
        },
        calculate_plan_man_hours(line_data, numberFormat = true) {
            let total_plan_man_hours = 0;
            Object.values(line_data).forEach((item) => {

                total_plan_man_hours += parseFloat(item.plan_man_hrs);
            });
            // console.log(line_data, total_plan_man_hours);
            return numberFormat ? parseFloat(total_plan_man_hours).toFixed(2) : total_plan_man_hours;
        },
        calculate_actual_man_hours(line_data) {
            let actual_man_hours = 0;
            Object.values(line_data).forEach((item) => {
                actual_man_hours += parseFloat((item.total_man_hrs == null || isNaN(item.total_man_hrs) ? 0 : parseFloat(item.total_man_hrs)));
            });
            return parseFloat(actual_man_hours).toFixed(2);
        },
         calculate_plan_sah(line_data, fixed = true) {
            let plan_sah = 0;
            Object.values(line_data).forEach((item) => {
                plan_sah += item.plan_sah;
            });
            if (fixed) {
                return parseFloat(plan_sah).toFixed(2);
            }
            return parseFloat(plan_sah);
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
        calculate_plan_target(line_data) {
            let plan_target = 0;
            Object.values(line_data).forEach((item) => {

                plan_target += parseFloat((item.plan_target == null || isNaN(item.plan_target) ? 0 : parseFloat(item.plan_target)));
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
        excelDownload() {
            var myBlob =  new Blob( [$("#specific-floor-efficiency").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "floor-efficiency-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>
