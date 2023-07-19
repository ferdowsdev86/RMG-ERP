<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">Wash Production Report</span>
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
                                            <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ headerData.unit_name }} <br /></h4>
                                            <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                                                Wash Production Report<br />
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
                                                <th style="vertical-align: middle; text-align: center;" width="6%">Floor Name</th>
                                                <th style="vertical-align: middle; text-align: center;" width="6%">Line</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12%">Style</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12.5%">Color</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12.5%">PO No</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12.5%">PO Qty</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12.5%">Send To Wash</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12.5%">Receive To Wash</th>
                                                <th style="vertical-align: middle; text-align: center;" width="12%">Balance</th>
                                            </tr>
                                        </thead>
                                        <template v-for="(floorData, key1) in tableData">
                                            <tbody>
                                                <template v-for="(lineData, key2) in floorData">
                                                    <template v-for="(styleData, key3) in lineData.value">
                                                        <tr>
                                                            <td style="vertical-align: middle; text-align: center;">{{lineData.floor_name}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{lineData.line_name}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.stl_no}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.clr_name}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.po_no}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.po_qty}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.in_qty}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.out_qty}}</td>
                                                            <td style="vertical-align: middle; text-align: center;">{{styleData.balance}}</td>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;"></td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;"></td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;"></td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;"></td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;"></td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;"></td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;">{{lineData.in_qty}}</td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue;">{{lineData.out_qty}}</td>
                                                            <td style="vertical-align: middle; text-align: center; font-weight: bold; background-color: aliceblue; ">{{lineData.balance}}</td>
                                                        </tr>
                                                </template>

                                                <br />
                                            </tbody>
                                        </template>
                                        <tbody></tbody>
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
        name: "WashProductionReport",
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
                tableData: [],
                headerData: [],
                urldata: "",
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
                } else {
                    this.loading = true;

                    axios
                        .post(this.url + "/production-tracking/wash_production_report", this.fields)
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.tableData = response.data.value;
                                this.headerData = response.data.heading;
                                this.loading = false;
                                this.urldata = this.url + "/production-tracking/wash_production_report/report-data-excel?&" + query;
                                //   setTimeout(function(){
                                //   		$('html, body').animate({
                                //             scrollTop: $("#report").offset().top
                                //         }, 2000);
                                //   	}, 400);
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
