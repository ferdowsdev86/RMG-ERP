<template>
    <div>
        <div v-if="loader">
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
        <div v-else>
            <!-- Start :: Import Due Summary Report -->
            <div v-if="fields.report_type === 'cash_point'">
                <div class="row" v-if="loader">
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
                <div v-else class="row">
                    <div class="col-sm-12" id="printCashPointArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <table class="table table-borderless table-sm" width="100%">
                                        <tr>
                                            <td width="15%">
                                                <button
                                                type="button"
                                                class="btn btn-sm btn-primary hidden-print"
                                                @click="printCashPoint()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print hidden-print"></i>
                                            </button>
                                            </td>
                                            <td width="70%" style="text-align:center;"><h3 style="font-weight:bold;">ADVANCE TO CASH POINT</h3></td>
                                            <td width="15%"></td>
                                        </tr>
                                        <tr><td></td><td style="text-align:center;"><b>Date: </b>{{ this.getData.date_range }}</td><td></td></tr>
                                    </table>

                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div :class="fields.child_code.length > 0 ? 'col-md-8 offset-md-2' : 'col-md-6'">
                                                <table class="table table-bordered table-sm" width="100%">
                                                    <tbody>
                                                        <template v-for="(treansaction,i) in resultData.transactions">
                                                            <tr><td colspan="3" class="bg-primary"><b>{{ treansaction.child_name }}</b></td></tr>
                                                            <tr :key="i+'_1'"><td><b>Opening Balance</b></td><td style="text-align: right;"><b>{{ treansaction.opening_balance }}</b></td></tr>
                                                            <tr :key="i+'_2'">
                                                                <td>+ Total Cash Receipts</td>
                                                                <td style="text-align: right;">{{ treansaction.total_received }}</td>
                                                                <td style="text-align: right;">Number: {{ treansaction.total_received_count }}</td>
                                                            </tr>
                                                            <tr :key="i+'_3'">
                                                                <td style="border-bottom: 2px solid black;">- Total Cash Payments</td>
                                                                <td style="text-align: right;border-bottom: 2px solid black;">{{ treansaction.total_paid }}</td>
                                                                <td style="text-align: right;">Number: {{ treansaction.total_paid_count }}</td>
                                                            </tr>
                                                            <tr :key="i+'_4'"><td><b>= Closing Balance</b></td><td style="text-align: right;"><b>{{ treansaction.closing_balance }}</b></td></tr>
                                                            <tr :key="i+'_5'"><td colspan="3" :style="(resultData.transactions.length - 1) === i ? 'border-bottom:1px solid white;' : ''" style="height:25px;border-left:1px solid white;border-right:1px solid white;"></td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div :class="fields.child_code.length > 0 ? 'd-none' : 'col-md-6'">
                                                <table class="table table-bordered table-sm" width="100%">
                                                    <tbody>
                                                        <tr><td colspan="3" class="bg-primary"><b>Summary</b></td></tr>
                                                        <tr><td><b>Opening Balance</b></td><td style="text-align: right;"><b>{{ resultData.opening_balance }}</b></td></tr>
                                                        <tr>
                                                            <td>+ Total Cash Receipts</td>
                                                            <td style="text-align: right;">{{ resultData.total_received }}</td>
                                                            <td style="text-align: right;">Number: {{ resultData.total_received_count }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border-bottom: 2px solid black;">- Total Cash Payments</td>
                                                            <td style="text-align: right;border-bottom: 2px solid black;">{{ resultData.total_paid }}</td>
                                                            <td style="text-align: right;">Number: {{ resultData.total_paid_count }}</td>
                                                        </tr>
                                                        <tr><td><b>= Closing Balance</b></td><td style="text-align: right;"><b>{{ resultData.closing_balance }}</b></td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Import Due Summary Report -->

            <div v-else>
                <div class="row" v-if="loader">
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
                <div v-else class="row">
                    <div
                        class="pr-0"
                        :class="
                            availableColumnSection === true ? 'col-md-2' : ''
                        "
                        v-if="availableColumnSection"
                    >
                        <div class="panel" style="height: 98%">
                            <div class="panel-body">
                                <div
                                    class="form-group mb-2 report-section-fixed"
                                >
                                    <label for="" class="m-0 fwb"
                                        ><h5>Available Column</h5></label
                                    >
                                    <hr class="mt-2" />
                                    <div
                                        class="custom-control custom-checkbox custom-checkbox-color-check"
                                        v-for="column in availcolumn"
                                        :key="column.sl"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="fields.columns"
                                            :value="column"
                                            :id="column.sl"
                                            checked="checked"
                                            class="custom-control-input bg-primary sta"
                                            @change="availableColumnChagne"
                                        />
                                        <label
                                            :for="column.sl"
                                            class="custom-control-label capitalize"
                                            v-html="columnName(column)"
                                        ></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        :class="
                            availableColumnSection === true
                                ? 'col-md-10'
                                : 'col-md-12'
                        "
                    >
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left">
                                            <button type="button" class="btn btn-sm btn-success hidden-print" @click="
                                                    availableColumnSection =
                                                        !availableColumnSection
                                                " data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Available Column" style="font-size: 14px">
                                                <i class="las la-bars"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary hidden-print"
                                                onclick="printDiv('report-section')" data-toggle="tooltip"
                                                data-placement="top" title="" data-original-title="Print Report"
                                                style="font-size: 14px">
                                                <i class="las la-print"></i>
                                            </button>

                                            <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print"
                                                id="excel" data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Excel Download"><i
                                                    class="fa fa-file-excel-o"></i></a>
                                        </div>
                                        <div class="col-sm-6" style="width: 50%; float: left">
                                            <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                ">
                                                {{ reportName }} Report
                                            </h4>
                                            <h5 v-if="
                                                    (fields.report_type ===
                                                    'import_bill_due_monitoring' || fields.report_type === 'export_bill_receive') && getData.date_range
                                                " style="text-align: center">
                                                Date
                                                <b>:
                                                    {{ getData.date_range }}</b>
                                            </h5>
                                            <h5 v-if="
                                                    fields.report_type ===
                                                    'import_bill_due_monitoring' || fields.report_type === 'export_bill_receive'
                                                " style="text-align: center">
                                                Total Value
                                                <b>:
                                                    $ {{ getData.total_value }}</b>
                                            </h5>

                                        </div>
                                        <div class="col-sm-3" style="width: 25%; float: left"></div>
                                        <div class="col-md-12" v-if="
                                                fields.report_type ===
                                                'shipment_schedule'
                                            ">
                                            <div class="row">
                                                <div class="col-md-4 text-left">
                                                    <b>Unit: </b>
                                                    <b v-if="getData.unit">{{
                                                        getData.unit
                                                    }}</b>
                                                    <b v-else>ALL Unit</b>
                                                </div>
                                                <div v-if="
                                                        getData.input
                                                            .date_type ===
                                                        'month'
                                                    " class="col-md-4 text-center">
                                                    <b>Month: </b><b v-if="getData.month">{{
                                                        getData.month
                                                    }}</b><b v-else>ALL Month</b>
                                                </div>
                                                <div v-else class="col-md-4 text-center">
                                                    <template v-if="
                                                            getData.input
                                                                .from_date &&
                                                            getData.input
                                                                .to_date
                                                        ">
                                                        <b>From: </b><b v-if="
                                                                getData.input
                                                                    .from_date
                                                            ">{{
                                                                getData.input
                                                                    .from_date
                                                            }}
                                                            , </b><b v-else>
                                                            &nbsp;&nbsp;&nbsp;&nbsp;,
                                                        </b>
                                                        <b>To: </b><b v-if="
                                                                getData.input
                                                                    .to_date
                                                            ">{{
                                                                getData.input
                                                                    .to_date
                                                            }}</b><b v-else>&nbsp;&nbsp;&nbsp;&nbsp;</b>
                                                    </template>
                                                </div>
                                                <div v-if="
                                                        getData.input
                                                            .date_type ===
                                                        'month'
                                                    " class="col-md-4 text-right">
                                                    <b>Year: </b><b v-if="getData.year">{{
                                                        getData.year
                                                    }}</b><b v-else>ALL</b>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mb-3" v-if="
                                                fields.report_type ===
                                                    'style_details' ||
                                                fields.report_type ===
                                                    'production_status' ||
                                                fields.report_type ===
                                                    'order_details' ||
                                                fields.report_type ===
                                                    'shipment_schedule'
                                            ">
                                            <div class="icon-input">
                                                <input class="form-control float-right" style="width: 250px" type="text"
                                                    v-model="searchValue" @input="
                                                        setSearchBoxTextToUrlParam
                                                    " />
                                                <i class="fa fa-search"></i>
                                            </div>

                                            <!-- <input type="text" v-model="searchValue" @input="setSearchBoxTextToUrlParam" class="form-control float-right" style="width:250px;" /> -->
                                        </div>
                                    </div>
                                </div>

                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head" style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0;
                                            font-size: 14px;
                                            text-align: left;
                                        " border="1" cellpadding="5">
                                        <thead>
                                            <tr>
                                                <th v-for="(
                                                        col, key
                                                    ) in columnSequence" :key="key"
                                                    class="capitalize cursor-pointer text-center"
                                                    @click="sortBy(col.name)">
                                                    <span v-html="columnName(col)"></span>
                                                    <span class="dataTables_filter">
                                                        <i :class="
                                                                sort.field ===
                                                                    col.name &&
                                                                sort.desc
                                                                    ? 'las la-sort-amount-down'
                                                                    : 'las la-sort-amount-up'
                                                            "></i>
                                                    </span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(d, key) in sortedData" :key="key">
                                                <td v-for="(
                                                        col, key2
                                                    ) in columnSequence" :key="key2">
                                                    <p>
                                                        {{ d[col.name] }}
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr v-if="resultData.length === 0">
                                                <td :colspan="
                                                        fields.columns.length
                                                    ">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Dynamic Report Builder-->
        </div>
    </div>

</template>
<script>
import moment from "moment";

export default {
    name: "filterReport",
    components: {},
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            bfloader: false,
            availableColumnSection: false,
            resultData: [],
            getData: [],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            urldata: "",
            staticReports: [
                "cash_point",

            ],
            start_date:"",
            end_date:"",
        };
    },
    props: ["attributes", "fields", "availcolumn"],

    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        slide1image() {
            var base_url = window.location.origin;
        },
        sortedData: function () {
            let self = this;
            let field = self.sort.field;
            // if (field === "designation") {
            //   field = "grade_sequence";
            // } else if (field === "unit") {
            //   field = "unit_sequence";
            // } else if (field === "service_length") {
            //   field = "service_count";
            // }
            $(".app-loader").hide();
            this.$nextTick(() => {
                $('[data-toggle="tooltip"]').tooltip();
            });
            try {
                let resultArray = $.map(
                    self.resultData,
                    function (value, index) {
                        return [value];
                    }
                );

                $(".app-loader").hide();
                return resultArray.sort((a, b) => {
                    let modifier = 1;
                    if (self.sort.desc) modifier = -1;
                    if (self.sort.format === "digit") {
                        if (self.sort.desc) {
                            return a[field] - b[field];
                        } else {
                            return b[field] - a[field];
                        }
                    } else {
                        if (a[field] < b[field]) return -1 * modifier;
                        if (a[field] > b[field]) return 1 * modifier;
                        return 0;
                    }
                });
            } catch (error) {
                console.log(error);
            }
        },
        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
    },

    methods: {
        reportPreview() {
            console.log('report');
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );

            let self = this;
            self.fields.export = "";
            self.reportShow = true;
            self.loader = true;
            axios
                .get("/finance/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.availableColumnChagne();
                            self.getData = response.data;
                            self.resultData = response.data.data;
                            self.loader = false;

                            var query = $.param(self.fields);
                            self.urldata =
                                "/finance/reports/builder/data?" +
                                query +
                                "&global_search=" +
                                encodeURIComponent(this.searchValue) +
                                "&export=excel";

                            if (
                                self.staticReports.includes(
                                    self.getData.input.report_type
                                )
                            ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }

                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        availableColumnChagne() {
            $(".app-loader").show();
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/finance/reports/builder/data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue) +
                "&export=excel";
        },
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        sortBy: function (field) {
            $(".app-loader").show();

            if (field == this.sort.field) {
                this.sort.desc = !this.sort.desc;
            } else {
                this.sort.field = field;
                this.sort.desc = true;
            }
        },
        onScroll: function (event) {

        },
        dateFormat(date = null) {
            let formatedDate = "";
            if (date) {
                var datePart = date.match(/\d+/g),
                    year = datePart[0],
                    month = datePart[1],
                    day = datePart[2];
                formatedDate = day + "-" + month + "-" + year;
            }
            return formatedDate;
        },

        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        printCashPoint()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/finance/cash-point-report.css",
                ],
            });

            print.render(document.getElementById("printCashPointArea"));
        }
    },
    mounted() {
        this.loader = true;
        this.reportPreview();
    },
};
</script>
<style scoped>
/* table,
th,
tr,
td {
    border: 1px solid black;
} */
.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.custom-table td{
    white-space:nowrap;
}
</style>
