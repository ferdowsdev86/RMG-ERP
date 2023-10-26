<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">Defect Report</span>
                        </div>

                        <div class="col pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.production_date" @input="getFloorsData" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Date</label>
                            </div>
                        </div>

                        <div class="col pb-0 pr-0">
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

                        <div class="col pb-0 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select required v-model="fields.floor_id" :options="floors" label="hr_floor_name" :reduce="floor=>floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ..."  @input="getStylePo">
                                    <template slot="no-options">
                                        Type to search unit floor ...
                                    </template>
                                </v-select>
                                <label for="unit_floor">Unit Floors <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <!-- <div class="col pb-0 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select  v-model="fields.stl_ids" :options="styleList" multiple label="stl_no" :reduce="style=>style.stl_id" id="style_id" placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="style_id">Style</label>
                            </div>
                        </div> -->

                        <!-- <div class="col pb-0 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select  v-model="fields.po_ids" :options="poList" multiple label="full_name" :reduce="po=>po.po_id" id="po_id" placeholder="Type to search po ...">
                                    <template slot="no-options">
                                        Type to search po ...
                                    </template>
                                </v-select>
                                <label for="po_id">PO</label>
                            </div>
                        </div> -->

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
                        <div v-if="fields.unit_id === null">
                            <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                            <h4 v-if="fields.floor_id === null" class="text-center text-red">Please Select Floor</h4>
                        </div>
                        <div v-else-if="fields.floor_id === null">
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
                            <div class="row" id="printArea">
                                <!-- <div class="col-12 pt-0 pb-0"> <a :href="urldata" target="_blank" class="btn btn-xs btn-success hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a></div> -->
                                <!-- <div class="col-12 pt-0 pb-0">
                                    <button class="btn btn-sm btn-success" onclick="printMe('print-area')"><i class="fa fa-print"></i></button>
                                </div> -->
                                <div class="col-12 pt-0" v-html="renderHtml" id="print-area"></div>
                            </div>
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
        name: "DefectProductionReport",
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
                    stl_ids:[],
                    po_ids:[]
                },
                tableData: [],
                headerData: [],
                floors: [],
                urldata: "",
                renderHtml: "",
                floorWiseTotalVariationSum: 0,
                totalVariationSummary: 0,
                totalInSummary: 0,
                totalOutSummary: 0,
                totalTillTodayInSummary: 0,
                totalTillTodayOutSummary: 0,
                totalShortQtySummary: 0,
                styleList:[],
                poList:[]
                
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

                    axios.get(this.url + "/production-tracking/reports/defect-production-report", {
                          params: this.fields
                        })
                        .then((response) => {
                            console.log(response);
                            if (response.data.type === "success") {
                                this.renderHtml = response.data.value;
                                var query = $.param(this.fields);
                                console.log(query,this.fields);
                             // this.urldata = this.url+"/production-tracking/cutting_production_excel_report?"+query;
                               this.urldata = this.url+"/production-tracking/cutting_production_excel_report?unit_id=" + this.fields.unit_id + "&production_date=" + this.fields.production_date+"&stl_ids="+this.fields.stl_ids+"&po_ids="+this.fields.po_ids; 
                            
                                this.loading = false;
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

            getStylePo() {

                let unit_id = this.fields.unit_id;
                let production_date = this.fields.production_date;
                let floor_id = this.fields.floor_id;

                this.styleList = [];
                this.poList = [];

               
                if (unit_id !== null) {
                    axios.get(this.url + "/production-tracking/get-style-po-list?unit_id=" + unit_id + "&production_date=" + production_date+ "&floor_id=" +floor_id+"")
                        .then((response) => {

                            // console.log(response.data);

                            this.styleList = response.data.styles;
                            this.poList = response.data.po_list;

                            /*if(this.styleList.length == 0)
                            {
                                $.notify("Style Data Empty", "error");
                            }

                            if(this.poList.length == 0)
                            {
                                $.notify("PO Data Empty", "error");
                            }*/
                           
                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }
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
