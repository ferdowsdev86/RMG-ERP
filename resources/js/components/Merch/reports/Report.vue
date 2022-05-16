<template>
    <div>
        <div v-if="fields.report_type === 'po_cutting_sheet'">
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
                <div class="col-sm-2 pr-0">
                    <div class="panel" style="height: 98%">
                        <div class="panel-body">
                            <div class="form-group mb-2 report-section-fixed">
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
                <div class="col-sm-10">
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
                                            ><i class="fa fa-file-excel-o"></i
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
                                                    'order_details' ||
                                                fields.report_type ===
                                                    'order_po_details'
                                            "
                                            style="text-align: center"
                                        >
                                            Total Order
                                            <b>: {{ getData.total_order }}</b>
                                        </h5>
                                    </div>
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    ></div>
                                    <div
                                        class="col-md-12"
                                        v-if="
                                            fields.report_type ===
                                            'shipment_schedule'
                                        "
                                    >
                                        <div class="row">
                                            <div class="col-md-4 text-left">
                                                <b>Unit: </b>{{ getData.unit }}
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <b>Month: </b
                                                >{{ getData.month }}
                                            </div>
                                            <div class="col-md-4 text-right">
                                                <b>Year: </b>{{ getData.year }}
                                            </div>
                                        </div>
                                    </div>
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
                                        <!-- <tr>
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
                                                <span class="dataTables_filter">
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
                                        </tr> -->
                                    </thead>
                                    <tbody>
                                        <!-- <tr
                                            v-for="(d, key) in sortedData"
                                            :key="key"
                                        >
                                            <td
                                                v-for="(
                                                    col, key2
                                                ) in columnSequence"
                                                :key="key2"
                                            >
                                                <p>
                                                    {{ d[col.name] }}
                                                </p>
                                            </td>
                                        </tr>
                                        <tr v-if="resultData.length === 0">
                                            <td
                                                :colspan="fields.columns.length"
                                            >
                                                <p class="text-center">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                <div class="col-sm-2 pr-0">
                    <div class="panel" style="height: 98%">
                        <div class="panel-body">
                            <div class="form-group mb-2 report-section-fixed">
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
                <div class="col-sm-10">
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
                                            ><i class="fa fa-file-excel-o"></i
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
                                                    'order_details' ||
                                                fields.report_type ===
                                                    'order_po_details'
                                            "
                                            style="text-align: center"
                                        >
                                            Total Order
                                            <b>: {{ getData.total_order }}</b>
                                        </h5>
                                    </div>
                                    <div
                                        class="col-sm-3"
                                        style="width: 25%; float: left"
                                    ></div>
                                    <div
                                        class="col-md-12"
                                        v-if="
                                            fields.report_type ===
                                            'shipment_schedule'
                                        "
                                    >
                                        <div class="row">
                                            <div class="col-md-4 text-left">
                                                <b>Unit: </b>{{ getData.unit }}
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <b>Month: </b
                                                >{{ getData.month }}
                                            </div>
                                            <div class="col-md-4 text-right">
                                                <b>Year: </b>{{ getData.year }}
                                            </div>
                                        </div>
                                    </div>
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
                                                <span class="dataTables_filter">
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
                                                <p>
                                                    {{ d[col.name] }}
                                                </p>
                                            </td>
                                        </tr>
                                        <tr v-if="resultData.length === 0">
                                            <td
                                                :colspan="fields.columns.length"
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
    </div>
</template>
<script>
import moment from "moment";

export default {
    name: "filterReport",
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            resultData: [],
            getData: [],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            dataCount: 0,
            dataLimit: 100,
            clientHeight: 0,
            urldata: "",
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
            if (field === "designation") {
                field = "grade_sequence";
            } else if (field === "unit") {
                field = "unit_sequence";
            } else if (field === "service_length") {
                field = "service_count";
            }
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
                .get("/merch/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    // $('.app-loader').hide();
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            self.availableColumnChagne();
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
                "/merch/reports/builder/data?" + query + "&export=excel";
        },
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        sortBy: function (field) {
            $(".app-loader").show();
            if (this.fields.report_type === "style_details") {
                if (["year", "smv"].includes(field)) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "production_status") {
                if (
                    [
                        "year",
                        "po_no",
                        "ex_factory_date",
                        "po_quantity",
                        "total_cutting",
                        "total_sewing",
                        "total_wash_send",
                        "total_wash_receive",
                        "total_finishing",
                        "total_packing",
                        "total_ship",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "order_details") {
                if (
                    [
                        "year",
                        "order_qty",
                        "pcd_date",
                        "ex_factory_date",
                        "smv",
                        "cm",
                        "wash_cm",
                        "total_fob",
                        "sah",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
            if (this.fields.report_type === "order_po_details") {
                if (
                    [
                        "year",
                        "order_qty",
                        "pcd_date",
                        "ex_factory_date",
                        "cm",
                        "wash_cm",
                        "total_fob",
                        "total_po",
                    ].includes(field)
                ) {
                    this.sort.format = "digit";
                } else {
                    this.sort.format = "text";
                }
            }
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

        // infinityScroll(){
        //     let self = this;
        //     if(self.getData.data.length > self.dataCount){
        //         setTimeout(function(){
        //             let start = self.dataCount;
        //             let end = start + self.dataLimit;
        //             let data = self.getData.data.slice(start, end);
        //             self.resultData = self.resultData.concat(data);
        //             self.dataCount = self.resultData.length;
        //         }, 400);
        //     }else{
        //         console.log('No data found!')
        //     }
        // },
    },
    mounted() {
        this.loader = true;
        this.reportPreview();
    },
};
</script>
<style scoped>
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
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
</style>
