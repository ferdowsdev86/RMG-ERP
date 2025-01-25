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


            <!-- Start :: Dynamic Report Builder (Arman)-->
            <div v-if="fields.report_type === 'bill_receive' && (fields.is_freight == undefined || fields.is_freight == false)">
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
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                @click="
                                                    availableColumnSection =
                                                        !availableColumnSection
                                                "
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Available Column"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-bars"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary hidden-print"
                                                onclick="printDiv('report-section')"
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
                                                ><i
                                                    class="fa fa-file-excel-o"
                                                ></i
                                            ></a>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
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
                                            <h5
                                                v-if="
                                                    fields.report_type ===
                                                    'bill_receive'
                                                "
                                                style="text-align: center"
                                            >
                                                Total Bill Amount:
                                                    {{ getData.total_amount }}
                                            </h5>
                                            <h5 v-if="getData.date" style="text-align: center">Date: {{ getData.date }}</h5>
                                        </div>
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        ></div>
                                    </div>
                                </div>

                                <div
                                    class="report-section-fixed"
                                    v-on:scroll="onScroll"
                                >
                                    <table
                                        class="table table-bordered table-hover table-head"
                                        style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0;
                                            font-size: 14px;
                                            text-align: left;
                                        "
                                        border="1"
                                        cellpadding="5"
                                    >
                                        <thead>
                                            <tr>
                                                <th
                                                    v-for="(
                                                        col, key
                                                    ) in columnSequence"
                                                    :key="key"
                                                    class="capitalize cursor-pointer text-center"
                                                    @click="sortBy(col.name)"
                                                >
                                                    <span
                                                        v-html="columnName(col)"
                                                    ></span>
                                                    <span
                                                        class="dataTables_filter"
                                                    >
                                                        <i
                                                            :class="
                                                                sort.field ===
                                                                    col.name &&
                                                                sort.desc
                                                                    ? 'las la-sort-amount-down'
                                                                    : 'las la-sort-amount-up'
                                                            "
                                                        ></i>
                                                    </span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(d, key) in sortedData"
                                                :key="key"
                                            >
                                                <td
                                                    v-for="(
                                                        col, key2
                                                    ) in columnSequence"
                                                    :key="key2"
                                                >
                                                    <p v-if="fields.report_type === 'bill_receive' && col.name == 'amount'" style="text-align:right;">
                                                        {{ parseFloat(d[col.name]).toFixed(2) }}
                                                    </p>
                                                    <p v-else>{{ d[col.name] }}</p>
                                                </td>
                                            </tr>
                                            <tr v-if="resultData.length === 0">
                                                <td
                                                    :colspan="
                                                        fields.columns.length
                                                    "
                                                >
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

            <!-- <div v-else-if="fields.report_type == 'bill_receive' && fields.is_freight == 'true'">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>Bill Type</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Bill Date</th>
                            <th>Invoice No</th>
                            <th>Department</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(unitData, uk) in resultData">
                            <tr></tr>
                        </template>
                    </tbody>
                </table>
            </div> -->

            <div v-else-if="fields.report_type == 'bill_receive' && fields.is_freight == true">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>Bill Type</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Bill Date</th>
                            <th>Invoice No</th>
                            <th>Department</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop through each unit -->
                        <template v-for="(unitData, unitKey) in resultData.details">
                            <template v-for="(billData, billKey) in unitData.details">
                                <template v-for="(modeData, modeKey) in billData.details">
                                    <template v-for="(statusData, statusKey) in modeData.details">
                                        <template v-for="(detail, detailKey) in statusData.details">

                                            <tr :key="`${unitKey}_${billKey}_${modeKey}_${statusKey}_${detailKey}`">
                                                <!-- Unit level rowspan -->
                                                <td v-if="billKey === 0 && modeKey === 0 && statusKey === 0 && detailKey === 0" :rowspan="unitData.row_count+unitData.details.length+(unitData.details.reduce((total,billData) => parseInt(total)+parseInt(billData.details.reduce((total,modeData) => parseInt(total)+parseInt(modeData.details.length),0)),0))+unitData.details.reduce((total,billData) => parseInt(total) +  parseInt(billData.details.length),0)" style="writing-mode: sideways-lr; text-align: center;">
                                                    {{ unitData.key }}  
                                                </td>

                                                <!-- Bill Type level rowspan -->
                                                <td v-if="modeKey === 0 && statusKey === 0 && detailKey === 0" :rowspan="billData.row_count+billData.details.length+billData.details.reduce((total,modeData) => parseInt(total)+parseInt(modeData.details.length),0)" style="writing-mode: sideways-lr; text-align: center;">
                                                    {{ billData.key }}
                                                </td>

                                                <!-- Mode level rowspan -->
                                                <td v-if="statusKey === 0 && detailKey === 0" :rowspan="modeData.row_count+modeData.details.length">
                                                    {{ modeData.key }}
                                                </td>

                                                <!-- Status level rowspan -->
                                                <td v-if="detailKey === 0" :rowspan="statusData.row_count">
                                                    {{ statusData.key }}
                                                </td>

                                                <!-- Details for this status -->
                                                <td>{{ statusData.details[0].bill_date }}</td>
                                                <td>{{ statusData.details[0].invoice_no }}</td>
                                                <td>{{ statusData.details[0].department }}</td>
                                                <td class="text-right">{{ statusData.details[0].amount }}</td>
                                            </tr>
                                            
                                        </template>
                                        <tr>
                                            <th colspan="4"><b>Total ({{ statusData.key }})</b></th>
                                            <th><b>{{ statusData.total }}</b></th>
                                        </tr>
                                        <!-- First row for this group -->
                                       
                                        
                                    </template>
                                    <tr>
                                        <th colspan="5">Total ({{ modeData.key }})</th>
                                        <th class="text-right">{{ modeData.total }}</th>
                                    </tr>
                                </template>

                                <tr>
                                    <th colspan="6">Total ({{ billData.key }})</th>
                                    <th class="text-right">{{ billData.total }}</th>
                                </tr>
                            </template>

                            <tr>
                                <th colspan="7">Total ({{ unitData.key }})</th>
                                <th class="text-right">{{ unitData.total }}</th>
                            </tr>
                        </template>

                        <tr>
                            <th colspan="7">Grand Total</th>
                            <th class="text-right">{{ this.numberFormat(resultData.total, 2, '.' , ',') }}</th>
                        </tr>
                    </tbody>
                </table>
            </div>


            <div v-else-if="fields.report_type === 'trial_balance'">
                <Trial_balance_Report
                    :data="getData.data"
                    :fields="fields"
                ></Trial_balance_Report>

            </div>
            <!-- End :: Dynamic Report Builder-->
        </div>
    </div>
</template>
<script>
import moment from "moment";
import Trial_balance_Report from "./Trial_balance";

export default {
    name: "filterReport",
    components: {
        Trial_balance_Report,
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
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
            staticReports: [],
        };
    },
    props: ["attributes", "fields", "availcolumn"],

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

            axios
                .get("/bill_tracking/reports/builder/data", {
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
                            self.dataCount = self.dataLimit;

                            // if (
                            //     self.staticReports.includes(
                            //         self.getData.input.report_type
                            //     )
                            // ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            // }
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
                "/bill_tracking/reports/builder/data?" +
                query +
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


    },
    mounted() {
        this.loader = true;
        this.reportPreview();
    },
};
</script>
<style scoped>

.empty-cell {
    border: none;
    background: white;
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


.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}

.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

</style>
