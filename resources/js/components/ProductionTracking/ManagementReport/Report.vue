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

           <!-- Start :: Shipment Plan Report ()-->
            <div v-if="fields.report_type === 'cutting_to_ship'">
                <div class="row">
                    <div class="col-sm-12" id="printarea">
                        <div class="panel">
                            <div class="panel-body table-responsive" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3"
                                            style="width: 25%; float: left">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary hidden-print"
                                                @click="printFunction()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>

                                            <a
                                                :href="urldata"
                                                target="_blank"
                                                class="btn btn-sm btn-info hidden-print"
                                                id="excel"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                ><i class="fa fa-file-excel-o"></i
                                            ></a>
                                            <!-- <a
                                                :href="urldata + '&export_type=pdf'"
                                                target="_blank"
                                                class="btn btn-sm btn-danger hidden-print"
                                                id="pdf"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="PDF Download"
                                                ><i class="fa fa-file-pdf-o"></i>
                                            </a> -->
                                        </div>
                                        <div class="col-sm-6" style="width: 50%; float: left">
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                        </div>
                                    </div>
                                    <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                        {{ parseInt(resultData.category) === 1 ? 'Order Delivery ': 'PO Ex-Fty ' }} Date: {{ fields.from_date }} To {{ fields.to_date }}
                                    </h6>
                                </div>

                                <table class="table table-bordered table-hover table-sm example-test" border="1" cellpadding="5" id="example">
                                    <thead>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Unit</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Buyer</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Style</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Order No.</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Order Delivery Date</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Order Qty</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">PO No.</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">PO Ex-Fty Date</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;" v-if="resultData.category === '2'">PO Qty</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Cutting</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Sweing</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Wash</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Finishing</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Packing</th>
                                            <th class="sticky-head bg-primary" style="text-align:center;">Ship</th>
                                    </thead>
                                    <tbody>


                                        <template v-if="resultData.master_data.length > 0">
                                            <template v-if="parseInt(resultData.category) === 1">
                                                <template v-for="(order,i) in resultData.master_data">
                                                    <tr :key="i" :style="order.bg_color">
                                                        <td style="text-align:center;">{{ order.unit }}</td>
                                                        <td style="text-align:center;">{{ order.buyer }}</td>
                                                        <td>{{ order.stl_no }}</td>
                                                        <td style="text-align:center;">{{ order.order_no }}</td>
                                                        <td style="text-align:center;">{{ order.order_delivery_date }}</td>
                                                        <td style="text-align:center;">{{ order.order_qty }}</td>
                                                        <td style="text-align:center;">{{ order.order_cutting > 0 ? order.order_cutting : 0 }}</td>
                                                        <td style="text-align:center;">{{ order.order_sewing > 0 ? order.order_sewing : 0 }}</td>
                                                        <td style="text-align:center;">{{ order.order_wash > 0 ? order.order_wash : 0 }}</td>
                                                        <td style="text-align:center;">{{ order.order_finishing > 0 ? order.order_finishing : 0 }}</td>
                                                        <td style="text-align:center;">{{ order.order_packing > 0 ? order.order_packing : 0 }}</td>
                                                        <td style="text-align:center;">{{ order.order_ship_qty > 0 ? order.order_ship_qty : 0 }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <template v-for="(order,i) in resultData.master_data">
                                                    <tr v-for="(po,j) in order.po_list" :key="i+'_'+j">
                                                        <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.unit }}</td>
                                                        <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.buyer }}</td>
                                                        <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;">{{ order.stl_no }}</td>
                                                        <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_no }}</td>
                                                        <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_delivery_date }}</td>
                                                        <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_qty }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_no }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">
                                                            {{ po.po_ex_fty }}
                                                            <!-- <br>BF1-{{ po.before_one_day }}<br>PD-{{ po.po_packing_date }} -->
                                                        </td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_qty }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_cutting > 0 ? po.po_cutting : 0 }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_sewing > 0 ? po.po_sewing : 0 }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_wash > 0 ? po.po_wash : 0 }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_finishing > 0 ? po.po_finishing : 0 }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_packing > 0 ? po.po_packing : 0 }}</td>
                                                        <td style="text-align:center;" :style="po.bg_color">{{ po.po_ship_qty > 0 ? po.po_ship_qty : 0 }}</td>
                                                    </tr>
                                                </template>
                                            </template>

                                        </template>
                                        <template v-else>
                                            <tr><td style="text-align:center;" :colspan="resultData.category === '1' ? 11 : 12">No Data Found</td></tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Shipment Plan Report -->

            <!-- Start :: Dynamic Report Builder (Arman)-->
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
                                        ><h6 class="font-weight-bold">Available Column</h6></label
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
                                            <button type="button" class="btn btn-sm btn-primary hidden-print" @click="
                                                    availableColumnSection =
                                                        !availableColumnSection
                                                " data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Available Column" style="font-size: 14px">
                                                <i :class="availableColumnSection ? 'las la-times' : 'las la-bars'"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                                                @click="printDynamicReport()" data-toggle="tooltip"
                                                data-placement="top" title="" data-original-title="Print Report"
                                                style="font-size: 14px">
                                                <i class="las la-print"></i>
                                            </button>

                                            <a :href="urldata" target="_blank" class="btn btn-sm btn-success hidden-print"
                                                id="excel" data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Excel Download"><i
                                                    class="fa fa-file-excel-o"></i></a>
                                        </div>
                                        <div class="col-sm-6 report-title" :class="fields.report_type === 'po_wise_ex_fty' || fields.report_type === 'po_wise_ex_bd' || fields.report_type === 'export_history' ? 'w-100 text-center' : ''" style="width: 50%; float: left;">
                                            <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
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
                                        <div class="w-100 col-md-12" style="margin-bottom: 10px;">
                                            <div style="width:50%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                            <div style="width:50%;float:left;text-align: right;text-transform: uppercase;"><b>Generated By:</b> {{ attributes.generator_name }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head table-sm" style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0;
                                            font-size: 14px;
                                            text-align: left;
                                        " border="1" cellpadding="5">
                                        <thead>
                                            <th v-for="(col, key) in columnSequence" :key="key"
                                                class="cursor-pointer text-center bg-primary text-white" style="white-space: nowrap;"
                                                @click="sortBy(col.name)">
                                                <span :style="fields.report_type === 'export_history' ? 'text-transform:uppercase;' : 'text-transform:capitalize;'" v-html="columnName(col)"></span>
                                                <span class="dataTables_filter" style="position: absolute;right: 0;">
                                                    <i :class="
                                                            sort.field ===
                                                                col.name &&
                                                            sort.desc
                                                                ? 'las la-sort-amount-down'
                                                                : 'las la-sort-amount-up'
                                                        "></i>
                                                </span>
                                            </th>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(d, key) in sortedData" :key="key">
                                                <td  style="white-space: nowrap;" :style="numeric_columns.includes(col.name) ? 'text-align:right;' : (center_columns.includes(col.name) ? 'text-align:center;' : 'text-align:left;') " v-for="(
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
    name: "filterProductionManagementReport",
    components: {
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            availableColumnSection: false,
            resultData: [],
            getData: [],
            numeric_columns:[],
            center_columns:[],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            urldata: "",
            sc_data:{},
            received_data:{},
            sc_report_type:'',
            imp_exp:''
        };
    },
    props: ["attributes", "fields", "availcolumn","static_reports"],

    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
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
            this.previous_balance = 0;
            this.current_balance = 0;
            this.deposit_balance = 0;
            this.withdrawl_balance = 0;
            axios
                .get("/commercial/management-reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.availableColumnChagne();
                            self.getData = response.data;
                         //  console.log(Object.values(response.data));
                            self.resultData = response.data.data;
                            self.loader = false;
                            self.dataCount = self.dataLimit;

                            var query = $.param(self.fields);
                            self.urldata =
                                "/commercial/management-reports/builder/data?" +
                                query +
                                "&global_search=" +
                                encodeURIComponent(this.searchValue) +
                                "&export=excel";

                            if (
                                self.static_reports.includes(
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
                "/commercial/management-reports/builder/data?" +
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
            // let content = event.target;
            // let st = content.scrollTop;
            // let sh = content.scrollHeight;
            // let ch = content.clientHeight;
            // let scrollHeight = Math.ceil(st + ch);
            // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
            //     this.clientHeight = scrollHeight;
            //     this.infinityScroll();
            // }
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

        getDateTime() {
            var now     = new Date();
            var year    = now.getFullYear();
            var month   = now.getMonth()+1;
            var day     = now.getDate();
            var hour    = now.getHours();
            var minute  = now.getMinutes();
            var second  = now.getSeconds();
            let mon = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
            if(month.toString().length == 1) {
                month = mon[month];
            }
            if(day.toString().length == 1) {
                day = '0'+day;
            }
            if(hour.toString().length == 1) {
                hour = '0'+hour;
            }
            if(minute.toString().length == 1) {
                minute = '0'+minute;
            }
            if(second.toString().length == 1) {
                second = '0'+second;
            }
            var dateTime = day+'-'+month+'-'+year+' '+hour+':'+minute+':'+second;
            return dateTime;
        },
        buyer_sales_contract(unit_name,data,type,imp_exp){
            this.sc_data = {
                unit:unit_name,
                data:data
            };
            this.sc_report_type = type;
            this.imp_exp = imp_exp;
            this.BSCDetails = true;
        },
        monthlyReceivedDetailsReport(unit,bank,buyer,file,show_type,report_type)
        {
            this.received_data = {
                unit:unit,
                bank:bank,
                buyer:buyer,
                file:file,
                show_type:show_type,
                report_type:report_type,
                month:this.fields.month,
                data:{}
            };
            this.MonthlyReceivedDetails = true;
            this.subloader = true;
            axios.get("/commercial/management-reports/monthly-received-details-report", {params:{
                unit:unit,
                bank:bank,
                buyer:buyer,
                file:file,
                show_type:show_type,
                report_type:report_type,
                month:this.fields.month
            }})
            .then((response) => {
                this.subloader = false;

                this.received_data.data = response.data;

                console.log(this.received_data);

            })
            .catch((error) => {
                console.log(error);
            });
        },
        printCustomReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        countDays(exp_date)
        {
            var now = moment(new Date()); //todays date
            var end = moment(exp_date); // another date
            var duration = moment.duration(now.diff(end));
            var days = duration.asDays();
            return parseInt(days);
        }
    },
    mounted() {
        this.loader = true;
        console.log(this.fields);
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

.cash-incentive-section{
    overflow: auto;
    top: 0;
    max-height: 500px;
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
.sticky-head2 {
    position: sticky;
    top: 25px;
    background: white;
}
.sticky-head4 {
    position: sticky;
    top: 29px;
    background: white;
}
.sticky-head3 {
    position: sticky;
    top: 50px;
    background: white;
}
.sticky-footer {
    position: sticky;
    bottom: 0px;
    left:0px;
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
.fund-report td{
    white-space:nowrap;
}
.hover-bg:hover{
    background: rgb(255,255,0,0.5);
    cursor: pointer;
}
.nav-pills .nav-link {
    color: #089bab;
    background: #ceebee;
    border-radius: 25px;
}
.nav-pills .nav-link.active, .nav-pills .show>.nav-link,.nav-pills .nav-link:hover {
    color: #ffffff;
    background: #099fb0;
    border-radius: 25px;
    box-shadow: 0px 0px 5px rgba(0,0,0,0.5);
}
.table-footer{
    position: sticky;
    bottom: -10px;
    z-index: 99;
}
</style>
