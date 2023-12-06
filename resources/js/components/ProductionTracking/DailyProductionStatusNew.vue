<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title"> Daily Production Status</span>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.unit_id"
                                    label="hr_unit_short_name"
                                    :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                    :filterable="false"
                                    :options="attributes.units"
                                    id="unit"
                                    placeholder="Type to search unit ..."
                                >
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.production_date" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                                &nbsp;&nbsp; &nbsp;&nbsp; 
                                <a v-if="tableData.length > 0" :href="urldata" target="_blank" class="btn btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                    <i class="fa fa-file-excel-o"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body pt-0">
                        <div v-if="fields.unit_id === null">
                            <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                        </div>
                        <div v-if="isNoDataFound">
                            <h3 class="text-warning text-center">No Data Found! Please make sure production and plan are exist. Thank you.</h3>
                        </div>
                        <div v-else>
                            <div v-if="loading" class="animationLoading" id="report">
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
                            <div v-else class="">
                                <div class="headline">
                                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ headerData.unit_name }} </h4>
                                    <div class="row" v-if="tableData.length > 0">
                                        <div class="col-sm-3 pb-0" style="width: 25%; float: left;">
                                            <!-- <a :href="urldata" target="_blank" class="btn btn-xs btn-success hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a> -->
                                            <h5 style="text-align: left; ">
                                                Day Input: <strong>{{ summary.in_qty }}</strong> <br />
                                                Achieved : <strong>{{ summary.out_qty }}</strong>
                                            </h5>
                                        </div>
                                        <div class="col-sm-6 pb-0" style="width: 50%; float: left;">
                                            
                                            <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                                                Daily Production Status <br />
                                                Date : {{ headerData.production_date }}
                                            </h5>
                                        </div>
                                        <div class="col-sm-3 pb-0" style="width: 25%; float: left;">
                                            <h5 style="text-align: left; ">
                                                Short / Excess Qty: <strong :class="parseInt(summary.short_qty > 0)?'text-success':'text-danger'">{{ Math.abs(summary.short_qty) }}</strong> <br />
                                                Target Efficiency : <strong>{{ summary.avg }} %</strong>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                                <br />
                                <div class="cost_making">
                                    <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                        <thead>
                                            <tr>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;"  width="6%">Floor Name</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Line</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Style Status</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Buyer</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Style</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">MBM NO</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">PO NO</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Color Code</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Color Qty</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                    Allocated <br />
                                                    Qty for Line
                                                    
                                                </th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Day Plan <br/>Target</th>
                                                <!-- <th style="vertical-align: middle;" width="6%">Plan Target</th> -->
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Day Input</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Floor Line Target</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Hrs</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Achieved</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                    Short / Excess<br />
                                                    from Plan Tgt
                                                </th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">SMV</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                    Target <br>
                                                    Efficiency
                                                </th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                    Achieved <br />
                                                    Efficiency
                                                </th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                    No. of days<br />
                                                    Running
                                                </th>
                                                <th style="vertical-align: middle; text-align: center;  background-color: white; border: none;" width="2%"></th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;"  width="6%">
                                                    <!-- Total Plan <br />
                                                    Target till <br />
                                                    today -->
                                                    Plan Target<br />
                                                     till today
                                                </th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                    Total Achv.<br />
                                                    till today
                                                </th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Variation</th>
                                            </tr>
                                        </thead>
                                        <template v-for="(floorData, key1) in tableData">
                                            <tbody>
                                                <template v-for="(lineData, key2) in floorData">
                                                    <!-- <template v-if="parseInt(lineData.newValue.row_count) == 0">
                                                        <tr>          
                                                            <td style="vertical-align: middle; text-align: center;" rowspan="2">{{ lineData.floor_name }}</td>
                                                            <td style="vertical-align: middle; text-align: center;" rowspan="2">{{ lineData.line_name }}</td>
                                                            <td style="vertical-align: middle; text-align: center;">Running</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{ lineData.allocated_qty }}</td>
                                                
                                                            <td style="vertical-align: middle; text-align: center;">{{ lineData.plan_target }}</td>

                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{ lineData.target_qty }}</td>
                                                            
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                        
                                                            <td style="vertical-align: middle; text-align: center; font-weight:bold;">{{ Math.abs(lineData.short_qty) }}</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>

                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                            <td style="vertical-align: middle; text-align: center;">&nbsp;</td>
                                                        </tr>
                                                    </template> -->
                                                    
                                                    <template v-if="parseInt(lineData.newValue.row_count) > 0" v-for="(buyerData, key4) in lineData.newValue.value">
                                                        <template v-for="(styleData, key5) in buyerData.value">
                                                            <template v-for="(orderData, key6) in styleData.value">
                                                                <template v-for="(poData, key7) in orderData.value">
                                                                    <tr>
                                                                        
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count+1">{{ lineData.floor_name }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count+1">{{ lineData.line_name }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count">Running</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0" :rowspan="buyerData.row_count">{{ poData.b_shortname }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0" :rowspan="styleData.row_count">{{ poData.stl_no }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0" :rowspan="orderData.row_count">{{ poData.order_code }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.po_no }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.clr_name }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.clr_qty }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count+1">{{ lineData.allocated_qty }}</td>
                                                            
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count+1">{{ lineData.plan_target }}</td>

                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.in_qty }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count+1">{{ lineData.target_qty }}</td>
                                                                        
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.hour}}</td>
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.out_qty }}</td>
                                                                    
                                                                        <td style="vertical-align: middle; text-align: center; font-weight:bold;" :style="lineData.short_qty > 0?'color:red;':'color:#25874e;'" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count+1">{{ Math.abs(lineData.short_qty) }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.stl_smv }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;">
                                                                            <span v-if="poData.line_loading_plan!=null">{{ poData.line_loading_plan.plan_eff }}%</span>
                                                                        </td>
                                                                        <td style="vertical-align: middle; text-align: center;">{{ poData.average }}%</td>
                                                                        <td style="vertical-align: middle; text-align: center;">
                                                                            {{ poData.countDay == 0 ? 1 : poData.countDay }}
                                                                            <div class="tooltip2">
                                                                                <i class="las la-info-circle" style="font-size: 16px;"></i>
                                                                                <span class="tooltiptext">Sewing In: {{ poData.first_sewing_in }} <br />Sewing Out: {{ poData.last_sewing_out }}</span>
                                                                            </div>
                                                                        </td>
                                                                        <td style="vertical-align: middle; text-align: center;"></td>

                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count">{{ poData.linePlan }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count">{{ poData.lineProduction }}</td>
                                                                        <td style="vertical-align: middle; text-align: center;" v-if="key7 == 0 && key6 == 0 && key5 == 0 && key4 == 0" :rowspan="lineData.newValue.row_count">{{ poData.lineVariation }}</td>
                                                                    </tr>
                                                                </template>
                                                            </template>
                                                        </template>
                                                    </template>
                                                    
                                                    <tr>
                                                        <td class="total-sub-td">Total</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="total-sub-td">
                                                            <!-- clr qty -->
                                                            {{ lineData.clr_qty }}
                                                        </td>
                                                        <td class="total-sub-td">
                                                            <!-- day input -->
                                                            {{ lineData.in_qty }}
                                                        </td>
                                                        <td></td>
                                                        <td class="total-sub-td">
                                                            <!-- achieved qty -->
                                                            {{ lineData.out_qty }}
                                                        </td>
                                                        <td class="total-sub-td" colspan="2">
                                                            <!-- Target efficiency -->
                                                            <!-- {{ lineData.plan_eff }} % -->
                                                        </td>
                                                        <td class="total-sub-td">
                                                            <!-- Achieved efficiency -->
                                                            {{ lineData.avg }} %
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="vertical-align: middle; background-color: #ceebee;" colspan="10"></td>
                                                    <td style="vertical-align: middle; background-color: #ceebee;">{{ floorWiseTotalPlan(floorData) }}</td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ floorWiseTotalIn(floorData) }}</td>
                                                    <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ floorWiseTotalOut(floorData) }}</td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;" v-html="floorWiseTotalShortQty(floorData)"></td>
                                                    <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;font-weight:bold">{{ floorWiseArchEff(floorData) }} %</td>
                                                    <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ floorWiseTotalTillTodayIn(floorData) }}</td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ floorWiseTotalTillTodayOut(floorData) }}</td>
                                                    <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ floorWiseTotalVariation(floorData) }}</td>
                                                </tr>
                                                
                                                <br />
                                            </tbody>
                                        </template>
                                        <tbody>
                                            <tr>
                                                <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                <td style="vertical-align: middle; background-color: #ceebee;"><strong>Grand Total</strong></td>
                                                <td style="vertical-align: middle; background-color: #ceebee;" colspan="7"></td>
                                                <td style="vertical-align: middle; background-color: #ceebee;">{{ grandTotalPlan() }}</td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ grandTotalIn() }}</td>
                                                <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ grandTotalOut() }}</td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;" v-html="grandTotalShortQty()"></td>
                                                <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;font-weight:bold">{{ grandArchEff() }} %</td>
                                                <td style="vertical-align: middle; background-color: #ceebee;" colspan="2"></td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ grandTotalTillTodayIn() }}</td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ grandTotalTillTodayOut() }}</td>
                                                <td style="vertical-align: middle; text-align: center; background-color: #ceebee;">{{ grandTotalVariation() }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <hr />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "DailyProductionStatusNew",
        props: ["attributes"],
        data() {
            return {
                url: window.location.origin,
                loading: false,
                po_loading: false,
                fields: {
                    unit_id: null,
                    production_date: "",
                },
                summary:{},
                tableData: [],
                headerData: [],
                urldata: "",
                floorWiseTotalVariationSum: 0,
                totalVariationSummary: 0,
                totalInSummary: 0,
                totalOutSummary: 0,
                totalTillTodayInSummary: 0,
                totalTillTodayOutSummary: 0,
                totalShortQtySummary: 0,

                isNoDataFound: false,
            };
        },
        computed: {
        },
        created() {
            this.fields.production_date = this.attributes.current_date;
        },
        methods: {
            filter() {
                const query = $.param(this.fields);
                if (this.fields.unit_id === null) {
                    $.notify("Please Select Unit", "error");
                } else {
                    this.loading = true;
                    this.isNoDataFound = false;
                    axios
                        .post(this.url + "/production-tracking/daily-production-status-new", this.fields)
                        .then((response) => {
                            if (response.data.type === "success") {
                                if (response.data.value && response.data.value.length == 0 || (response.data.value.length > 0 && response.data.value[0].length == 0)) {
                                    this.isNoDataFound = true
                                } 
                                this.tableData = response.data.value;
                                this.summary = response.data.summary;
                                this.headerData = response.data.heading;
                                (this.totalVariationSummary = 0),
                                    (this.totalInSummary = 0),
                                    (this.totalOutSummary = 0),
                                    (this.totalTillTodayInSummary = 0),
                                    (this.totalTillTodayOutSummary = 0),
                                    (this.totalShortQtySummary = 0),
                                    // console.log(this.tableData);
                                this.loading = false;
                                this.urldata = this.url + "/production-tracking/daily-production-status-new?&" + query;
                                //   setTimeout(function(){
                                //   		$('html, body').animate({
                                //             scrollTop: $("#report").offset().top
                                //         }, 2000);
                                //   	}, 400);
                            } else {
                                this.loading = false;
                                $.notify(response.data.message, response.data.type);
                            }
                        })
                        .catch((error) => {
                            this.loading = false;
                            if (error.response && error.response.data && error.response.data.message) {
                                $.notify(error.response.data.message);
                            }
                            this.errors = true;
                        });
                }
            },
            floorPlan(data){
                // console.log(data);
                return Object.values(data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.total_plan_target) && value.total_plan_target != null && value.total_plan_target != "" ? value.total_plan_target : 0), 0);
            },
            floorWiseTotalVariation(floorData) {
                return Object.values(floorData).reduce((total, value) => {
                    if (value.newValue != undefined 
                            && value.newValue.value != undefined 
                            && value.newValue.value != undefined
                            && value.newValue.value[0] != undefined
                            && value.newValue.value[0].value != undefined
                            && value.newValue.value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value != undefined
                            && value.newValue.value[0].value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value[0].value != undefined
                            && value.newValue.value[0].value[0].value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value[0].value[0].linePlan != undefined) {
                                return parseInt(total) + parseInt(value.newValue.value[0].value[0].value[0].value[0].lineVariation);
                        }
                        return 0;
                }, 0);
            },

            grandTotalVariation() {
                let total = 0;
                this.tableData.map(floorData => {
                    total += this.floorWiseTotalVariation(floorData);
                });

                return total;
            },
            floorWiseTotalPlan(floorData) {
                return Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.plan_target) && value.plan_target != null && value.plan_target != "" ? value.plan_target : 0), 0);
            },
            grandTotalPlan() {
                let total = 0;
                this.tableData.map(floorData => {
                    total += this.floorWiseTotalPlan(floorData);
                });

                return total;
            },
            floorWiseTotalIn(floorData) {
                var floorWiseTotalInSum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
                // this.totalInSummary = parseInt(this.totalInSummary) + parseInt(floorWiseTotalInSum);
                return floorWiseTotalInSum;
            },
            grandTotalIn() {
                let total = 0;
                this.tableData.map(floorData => {
                    total += this.floorWiseTotalIn(floorData);
                });

                return total;
            },
            floorWiseTotalOut(floorData) {
                var floorWiseTotalOutSum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
                // this.totalOutSummary = parseInt(this.totalOutSummary) + parseInt(floorWiseTotalOutSum);
                return floorWiseTotalOutSum;
            },
            grandTotalOut() {
                let total = 0;
                this.tableData.map(floorData => {
                    total += this.floorWiseTotalOut(floorData);
                });

                return total;
            },
            floorWiseArchEff(floorData) {
                var avg = Object.values(floorData).reduce(
                    (total, value) => parseFloat(total) + parseFloat(!isNaN(value.avg) && value.avg != null && value.avg != "" ? value.avg : 0),
                    0
                );
                var avgTotal = parseFloat(avg/floorData.length).toFixed(2);
                // console.log(avg, floorData.length)
                return avgTotal;
            },
            grandArchEff() {
                let total = 0;
                this.tableData.map(floorData => {

                    var avg = Object.values(floorData).reduce(
                        (total, value) => parseFloat(total) + parseFloat(!isNaN(value.avg) && value.avg != null && value.avg != "" ? value.avg : 0),
                        0
                    );
                    total += parseFloat(avg/floorData.length);
                });

                return total.toFixed(2);
            },
            floorWiseTotalTillTodayIn(floorData) {
                // console.log(floorData);
                // floorData.map((d) => {
                //     console.log(parseInt(d.newValue.value[0].value[0].value[0].value[0].linePlan));
                // })
                var floorWiseTotalTillTodayInSum = Object.values(floorData).reduce(
                    (total, value) => {
                        if (value.newValue != undefined 
                            && value.newValue.value != undefined 
                            && value.newValue.value != undefined
                            && value.newValue.value[0] != undefined
                            && value.newValue.value[0].value != undefined
                            && value.newValue.value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value != undefined
                            && value.newValue.value[0].value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value[0].value != undefined
                            && value.newValue.value[0].value[0].value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value[0].value[0].linePlan != undefined) {
                                return parseInt(total) + parseInt(value.newValue.value[0].value[0].value[0].value[0].linePlan);
                        }
                        return 0;
                    },
                    0
                );
                // this.totalTillTodayInSummary = parseInt(this.totalTillTodayInSummary) + parseInt(floorWiseTotalTillTodayInSum);
                return floorWiseTotalTillTodayInSum;
            },
            grandTotalTillTodayIn() {
                let total = 0;
                this.tableData.map(floorData => {
                    total += this.floorWiseTotalTillTodayIn(floorData);
                });

                return total;
            },
            floorWiseTotalTillTodayOut(floorData) {
                var floorWiseTotalTillTodayOutSum = Object.values(floorData).reduce(
                    (total, value) => {
                        if (value.newValue != undefined 
                            && value.newValue.value != undefined 
                            && value.newValue.value != undefined
                            && value.newValue.value[0] != undefined
                            && value.newValue.value[0].value != undefined
                            && value.newValue.value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value != undefined
                            && value.newValue.value[0].value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value[0].value != undefined
                            && value.newValue.value[0].value[0].value[0].value[0] != undefined
                            && value.newValue.value[0].value[0].value[0].value[0].linePlan != undefined) {
                                return parseInt(total) + parseInt(value.newValue.value[0].value[0].value[0].value[0].lineProduction);
                        }
                        return 0;
                    },
                    0
                );
                // this.totalTillTodayOutSummary = parseInt(this.totalTillTodayOutSummary) + parseInt(floorWiseTotalTillTodayOutSum);
                return floorWiseTotalTillTodayOutSum;
            },
            grandTotalTillTodayOut() {
                let total = 0;
                this.tableData.map(floorData => {
                    total += this.floorWiseTotalTillTodayOut(floorData);
                });

                return total;
            },
            floorWiseTotalShortQty(floorData) {
                var floorWiseTotalShortQtySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.short_qty) && value.short_qty != null && value.short_qty != "" ? value.short_qty : 0), 0);
                // this.totalShortQtySummary = parseInt(this.totalShortQtySummary) + parseInt(floorWiseTotalShortQtySum);
                let color = '#25874e';
                if(floorWiseTotalShortQtySum > 0){
                    color = 'red';
                }
                return '<b style="color:'+color+'">'+Math.abs(floorWiseTotalShortQtySum)+'</b>';
            },
            grandTotalShortQty() {
                let total = 0;
                this.tableData.map(floorData => {
                    var floorWiseTotalShortQtySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.short_qty) && value.short_qty != null && value.short_qty != "" ? value.short_qty : 0), 0);
                    // this.totalShortQtySummary = parseInt(this.totalShortQtySummary) + parseInt(floorWiseTotalShortQtySum);
                    // let color = '#25874e';
                    // if(floorWiseTotalShortQtySum > 0){
                    //     color = 'red';
                    // }
                    total += floorWiseTotalShortQtySum;
                });

                let color = '#25874e';
                if(total > 0){
                    color = 'red';
                }

                console.log(total)
                return '<b style="color:'+color+'">'+Math.abs(total)+'</b>';
                // return total;
            },
            
        },
    };
</script>
<style scoped>
    .add-new-line {
        padding-top: 4px !important;
    }
    .prod-relative {
        position: relative;
    }
    .prod-relative button {
        position: absolute;
        left: -8px;
        top: 7px;
        color: #089bab;
        cursor: pointer;
    }

    .table-quick thead tr th {
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .auto_fixed_sec {
        position: sticky;
        top: 45px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        background: #f9f9f9;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .cost_making {
        height: calc(100vh - 305px);
        overflow: auto;
    }
    th {
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
    .total-sub-td{
        vertical-align: middle; text-align: center; background-color: rgb(247, 247, 247);color: blue; font-weight:bold
    }

    .tooltip2 {
        position: relative;
        display: inline-block;
    }

    .tooltip2 .tooltiptext {
        visibility: hidden;
        width: 200px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 8px;
        word-wrap: break-word;

        /* Position the tooltip */
        position: absolute;
        z-index: 1;
    }

    .tooltip2:hover .tooltiptext {
        visibility: visible;
    }
</style>
