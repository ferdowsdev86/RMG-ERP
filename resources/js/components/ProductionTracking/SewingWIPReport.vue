<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">Sewing WIP Report</span>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.production_date" @input="getFloorsData" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.unit_id"
                                    label="hr_unit_short_name"
                                    :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                    @input="getFloors"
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
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select required v-model="fields.floor_id" :options="floors" label="hr_floor_name" :reduce="floor=>floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ...">
                                    <template slot="no-options">
                                        Type to search unit floor ...
                                    </template>
                                </v-select>
                                <label for="unit_floor">Unit Floors <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.unit_id === null || fields.floor_id === null">
                            <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                            <h4 v-if="fields.floor_id === null" class="text-center text-red">Please Select Floor</h4>
                        </div>
                        <div v-else-if="po_loading">
                            <h4 class="text-center text-red">No Data Found</h4>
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
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left;">
                                            <a :href="urldata" target="_blank" class="btn btn-xs btn-success hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a>
                                        </div>
                                        <div class="col-sm-6" style="width: 50%; float: left;">
                                            <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ headerData.unit_name }} ({{ headerData.floor_name}}) <br /></h4>
                                            <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                                                Daily Sewing Line Input Output Status <br />
                                                Date : {{ headerData.production_date }}
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                                <br />
                                <div class="cost_making">
                                    <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                        <thead>
                                            <tr>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Line</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Buyer</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Style</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">PO NO</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">Color</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">OR/Qty</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">D/INPUT</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">T/INPUT</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">D/OUTPUT</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">T/OUTPUT</th>
                                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">WIP</th>
                                            </tr>
                                        </thead>
                                        <template v-for="(floorData, key) in tableData">
                                            <tbody>
                                                <template v-for="(lineData, key2) in floorData">
                                                    <template v-for="(styleData, key3) in lineData.value">
                                                        <tr>
                                                            <td v-if=" key3==0" :rowspan="parseInt(lineData.row_count)" style="vertical-align: middle; text-align: center;">{{lineData.line_name}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.b_shortname }}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.stl_no}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.po_no }}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.clr_name}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.clr_qty}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.in_qty }}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.totalInQty}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.out_qty }}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.totalOutQty}}</td>
                                                            <td style="vertical-align: middle; text-align: center; color: green;" v-if="styleData.variation>=0">{{styleData.variation}}</td>
                                                            <td style="vertical-align: middle; text-align: center; color: red;" v-else>{{styleData.variation}}</td>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <td style="vertical-align: middle; background-color: #f7f7f7;" :colspan="6"><b>Total</b></td>
                                                        <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{lineData.in_qty}}</b></td>
                                                        <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{lineData.total_in_qty}}</b></td>
                                                        <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{lineData.out_qty}}</b></td>
                                                        <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{lineData.total_out_qty}}</b></td>
                                                        <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{lineData.variation}}</b></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="vertical-align: middle; background-color: #ffffff;" :colspan="11"></td>
                                                </tr>
                                             
                                                <tr >
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; color: blue;" :colspan="6"><b>TOTAL ({{floorData[0].floor_name}}) </b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{totalInSummary(floorData)}} </b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{totalTillTodayInSummary(floorData)}}</b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{totalOutSummary(floorData) }}</b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{totalTillTodayOutSummary(floorData)}}</b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{totalVariationSummary(floorData)}}</b></td>
                                                </tr>
                                            </tbody>
                                        </template>
                                        <tbody>
                                            <tr>
                                                <td style="vertical-align: middle; background-color: #ffffff; color: blue;" :colspan="11"></td>
                                                 
                                            </tr>
                                            <tr >
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; color: blue;" :colspan="6"><b>GRAND TOTAL </b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{grandTotalInSummary}} </b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{grandTotalTillTodayInSummary}}</b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{grandtotalOutSummary}}</b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{grandTotalTillTodayOutSummary}}</b></td>
                                                    <td style="vertical-align: middle; background-color: #f7f7f7; text-align: center;"><b>{{grandTotalVariationSummary}}</b></td>
                                                   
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
        name: "SewingWIPReport",
        props: ["attributes"],
        data() {
            return {
                url: window.location.origin,
                loading: false,
                po_loading: false,
                fields: {
                    unit_id: null,
                    production_date: "",
                    floor_id: null,
                },
                tableData: [],
                headerData: [],
                floors: [],
                urldata: "",
                floorWiseTotalVariationSum: 0,
                 grandTotalVariationSummary: 0,
                 grandTotalInSummary: 0,
                 grandtotalOutSummary: 0,
                 grandTotalTillTodayInSummary: 0,
                 grandTotalTillTodayOutSummary: 0,
                
            };
        },
        computed: {},
        created() {
            this.fields.production_date = this.attributes.current_date;
        },
        methods: {
            filter() {
                const query = $.param(this.fields);
                if (this.fields.unit_id === null) {
                    $.notify("Please Select Unit", "error");
                } else if (this.fields.floor_id === null) {
                    $.notify("Please Select Floor", "error");
                } else {
                    this.loading = true;
                    this.po_loading = false;

                    axios
                        .post(this.url + "/production-tracking/sewing_wip_report", this.fields)
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.tableData = response.data.value;
                                this.headerData = response.data.heading;
                                // this.totalVariationSummary = 0;
                                // this.totalInSummary = 0;
                                // this.totalOutSummary = 0;
                                // this.totalTillTodayInSummary = 0;
                                // this.totalTillTodayOutSummary = 0;
                                this.grandTotalVariationSummary= 0;
                                this.grandTotalInSummary= 0;
                                this.grandtotalOutSummary= 0;
                                this.grandTotalTillTodayInSummary= 0;
                                this.grandTotalTillTodayOutSummary= 0;
                            

                                if (Object.values(this.tableData).length > 0) {
                                   this.floorWiseTotalDataCalculation(this.tableData);
                                } else {
                                    $.notify("No Data Found", "error");
                                    this.po_loading = true;
                                }

                                this.loading = false;
                                this.urldata = this.url + "/production-tracking/sewing_wip_report/report-data-excel?&" + query;
                            } else {
                                $.notify(response.data.message, response.data.type);
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
                }
            },
            getFloors() {
                this.floors = [];
                this.fields.floor_id = null;
                let unit_id = this.fields.unit_id;
                let production_date = this.fields.production_date;
                this.floors = [];
                
                if (unit_id !== null) {
                    axios
                        .get(this.url + "/production-tracking/date-wise-floors?unit_id=" + unit_id + "&production_date=" + production_date+"&operation=2")
                        .then((response) => {
                            this.floors = response.data;
                            if(this.floors.length == 0)
                            {
                                $.notify("Floor Data Empty", "error");
                            }
                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }
            },

            getFloorsData() {
                if (this.fields.unit_id) {
                    this.getFloors();
                }
            },

            totalInSummary(floorData) {
                var totalInSummarySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
             
                return totalInSummarySum;
            },
            totalOutSummary(floorData) {
                var totalOutSummarySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
           
                return totalOutSummarySum;
            },
            totalTillTodayInSummary(floorData) {
                var totalTillTodayInSummarySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.total_in_qty) && value.total_in_qty != null && value.total_in_qty != "" ? value.total_in_qty : 0), 0);
            
                return totalTillTodayInSummarySum;
            },
            totalTillTodayOutSummary(floorData) {
                var totalTillTodayOutSummarySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.total_out_qty) && value.total_out_qty != null && value.total_out_qty != "" ? value.total_out_qty : 0), 0);
            
                return totalTillTodayOutSummarySum;
            },
            totalVariationSummary(floorData) {
                var totalVariationSummarySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.variation) && value.variation != null && value.variation != "" ? value.variation : 0), 0);
       
                return totalVariationSummarySum;
            },
            
            floorWiseTotalDataCalculation(tableData) {
              
                    Object.values(tableData).forEach((item) => {

                        var grandTotalInSummarySum = Object.values(item).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
                        var grandTotalOutSummarySum  = Object.values(item).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
                        var grandTotalTillTodayInSummarySum  = Object.values(item).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.total_in_qty) && value.total_in_qty != null && value.total_in_qty != "" ? value.total_in_qty : 0), 0);
                        var grandTotalTillTodayOutSummarySum  = Object.values(item).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.total_out_qty) && value.total_out_qty != null && value.total_out_qty != "" ? value.total_out_qty : 0), 0);
                        var grandTotalVariationSummarySum  = Object.values(item).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.variation) && value.variation != null && value.variation != "" ? value.variation : 0), 0);
                        
                        this.grandTotalVariationSummary = this.grandTotalVariationSummary + grandTotalVariationSummarySum;
                        this.grandTotalInSummary = this.grandTotalInSummary + grandTotalInSummarySum;
                        this.grandtotalOutSummary = this.grandtotalOutSummary + grandTotalOutSummarySum;
                        this.grandTotalTillTodayInSummary = this.grandTotalTillTodayInSummary +  grandTotalTillTodayInSummarySum;
                        this.grandTotalTillTodayOutSummary =  this.grandTotalTillTodayOutSummary + grandTotalTillTodayOutSummarySum;
                  
                });
              
               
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
</style>
