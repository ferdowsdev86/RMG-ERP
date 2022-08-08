<template>
    <div>
        <div>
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
                <div class="col-sm-12" id="printArea">
                    <div class="panel">
                        <div class="panel-body" id="report-section">
                            <div class="headline">
                                <div class="row">
                                    <div
                                        class="col-md-12"
                                        style="width: 100%; float: left"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary hidden-print"
                                            @click="printReport()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <a :href="urldata"
                                            target="_blank"
                                            class="btn btn-sm btn-info hidden-print"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Excel Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="width: 100%;margin-bottom:15px;">
                                        <h4
                                            style="
                                                margin: 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            Document Details Report
                                        </h4>
                                        <div style="width:100%;text-align:right;">
                                            <span style="background: red;
                                                padding: 5px;
                                                color: white;
                                                font-weight: bold;">Expire With In Next 15 Days</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-section-fixed" v-on:scroll="onScroll" style="width:100%;">
                                <table class="table table-bordered table-hover table-head" style="width:100%;" border="1" cellpadding="5">
                                    <tbody>
                                        <tr v-if="resultData.length === 0">
                                            <td colspan="4">
                                                <p class="text-center">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>
                                        <template v-else>
                                            <template v-for="(unit, key) in resultData">
                                                <tr :key="key">
                                                    <td colspan="4" style="background-color: #6c757d !important;color:white;"><b>{{unit.unit_name}}</b></td>
                                                </tr>
                                                <template v-for="(sub_category,skey) in unit.sub_categories">
                                                    <tr :key="skey+key+'1'">
                                                        <td colspan="4"><b>Category: {{sub_category.name}}</b></td>
                                                    </tr>
                                                    <tr :key="skey+'1'">
                                                        <td style="text-align:center;"><b>SL</b></td>
                                                        <td style="text-align:left;"><b>Document Type</b></td>
                                                        <td style="text-align:center;"><b>Renewal Date</b></td>
                                                        <td style="text-align:center;"><b>Expiry Date</b></td>
                                                    </tr>
                                                    <template v-for="(item, ikey) in sub_category.items">
                                                        <tr :key="key+skey+ikey" @click="showDependency(unit.unit_name,item.item_id,item.item_name)" style="cursor:pointer;">
                                                            <td style="text-align:center;">{{ ikey+1 }}</td>
                                                            <td style="text-align:left;">{{ item.item_name }}</td>
                                                            <td style="text-align:center;">{{ item.renewal_date }}</td>
                                                            <td style="text-align:center;" :style="item.bg_color === true ? 'background:red;color:white;' : ''">{{ item.expiry_date }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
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

       <div id="right_modal_item" v-if="dependencyModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-6 text-left d-flex">
                                <a class="view prev_btn-job" @click="dependencyModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h4 class="modal-title right-modal-title text-left capitalize text-primary">{{ item }} Dependent Documents</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <button
                                    type="button"
                                    class="btn btn-md btn-primary hidden-print"
                                    @click="printDependencyReport"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    
                                >
                                    <i class="las la-print"></i>
                                </button>

                                <button type="button"
                                    @click="excelDependencyReport"
                                    target="_blank"
                                    class="btn btn-md btn-info hidden-print"
                                    id="excel"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Excel Download"
                                    ><i class="fa fa-file-excel-o"></i
                                ></button>
                            </div>
                        </div>
                        
                        
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div style="width:100%;" id="printarea">
                            <table class="table table-borderless" style="width:100%;">
                                <tbody>
                                    <tr><td style="text-align:center;" colspan="4"><h4 style="font-weight:bold;margin:0;text-align:center;">{{ item }} Dependent Documents</h4></td></tr>
                                    <tr><td style="text-align:center;" colspan="4"><h5 style="font-weight:bold;margin:0;text-align:center;">Unit: {{ unit }}</h5></td></tr>
                                    <tr><td colspan="4"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered" style="width:100%;">
                                <tbody>
                                     <template v-for="(dependency,i) in dependency_data">
                                        <template v-if="parseInt(i) === 2">
                                            <tr :key="i">
                                                <td style="text-align:center;background-color: #6c757d !important;color:white;"><b>SL</b></td>
                                                <td style="text-align:left;background-color: #6c757d !important;color:white;"><b>Document Type</b></td>
                                                <td style="text-align:center;background-color: #6c757d !important;color:white;"><b>Renewal Date</b></td>
                                                <td style="text-align:center;background-color: #6c757d !important;color:white;"><b>Expiry Date</b></td>
                                            </tr>
                                            <template v-for="(item, k) in dependency">
                                                <tr :key="i+k">
                                                    <td style="text-align:center;">{{ k+1 }}</td>
                                                    <td style="text-align:left;">{{ item.name }}</td>
                                                    <td style="text-align:center;">{{ item.renewal_date }}</td>
                                                    <td style="text-align:center;" :style="item.bg_color === true ? 'background:red;color:white;' : ''">{{ item.expiry_date }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                            <table class="table table-borderless" style="width:100%;">
                                <tbody>
                                    <tr><td colspan="4"></td></tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered" style="width:100%;margin-top:25px;">
                                <tbody>
                                     <template v-for="(dependency,i) in dependency_data">
                                        <template v-if="parseInt(i) === 1">
                                            <tr :key="i">
                                                <td style="text-align:center;background-color: #6c757d !important;color:white;"><b>SL</b></td>
                                                <td style="text-align:left;background-color: #6c757d !important;color:white;"><b>Type</b></td>
                                                <td style="text-align:center;background-color: #6c757d !important;color:white;"><b>Paid Date</b></td>
                                                <td style="text-align:center;background-color: #6c757d !important;color:white;"><b>Paid Amount</b></td>
                                            </tr>
                                            <template v-for="(item, k) in dependency">
                                                <tr :key="i+k">
                                                    <td style="text-align:center;">{{ k+1 }}</td>
                                                    <td style="text-align:left;">{{ item.name }}</td>
                                                    <td style="text-align:center;">{{ item.paid_date }}</td>
                                                    <td style="text-align:right;">{{ item.paid_amount }}</td>
                                                </tr>
                                            </template>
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
</template>
<script>
import moment from "moment";
export default {
    name: "filterComplianceReport",
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            dependencyModal: false,
            resultData: [],
            getData: [],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            dataCount: 0,
            dataLimit: 100,
            clientHeight: 0,
            urldata: "",
            item: "",
            unit: "",
            dependency_data: [],
        };
    },
    props: ["attributes", "fields"],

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
                .get("/compliance/details-report/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.getData = response.data;
                            // self.resultData = response.data.data.slice(0, self.dataLimit);
                            self.resultData = response.data.data;
                            // console.log(self.getData.view);
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            self.urldata = response.data.url_data;
                                //Check report name exist
                            $(".app-loader").hide();

                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },

        sortBy: function (field) {
            $(".app-loader").show();
            // if (this.fields.report_type === "style_details") {
            //     if (["year", "smv"].includes(field)) {
            //         this.sort.format = "digit";
            //     } else {
            //         this.sort.format = "text";
            //     }
            // }
            // if (this.fields.report_type === "production_status") {
            //     if (
            //         [
            //             "year",
            //             "po_no",
            //             "ex_factory_date",
            //             "po_quantity",
            //             "total_cutting",
            //             "total_sewing",
            //             "total_wash_send",
            //             "total_wash_receive",
            //             "total_finishing",
            //             "total_packing",
            //             "total_ship",
            //         ].includes(field)
            //     ) {
            //         this.sort.format = "digit";
            //     } else {
            //         this.sort.format = "text";
            //     }
            // }
            // if (this.fields.report_type === "order_details") {
            //     if (
            //         [
            //             "year",
            //             "order_qty",
            //             "pcd_date",
            //             "ex_factory_date",
            //             "smv",
            //             "cm",
            //             "wash_cm",
            //             "total_fob",
            //             "sah",
            //         ].includes(field)
            //     ) {
            //         this.sort.format = "digit";
            //     } else {
            //         this.sort.format = "text";
            //     }
            // }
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
        dateFormat(date = null)
        {
            let formatedDate = '';
            if(date)
            {
                var datePart = date.match(/\d+/g), year = datePart[0], month = datePart[1], day = datePart[2];
                formatedDate = day+'-'+month+'-'+year;
            }
            return formatedDate;

        },

        printReport() {
            var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store/compliance.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },

        showDependency(unit,item_id,item_name)
        {
            this.item = item_name;
            this.unit = unit;
            const params = {
                unit:unit,
                item_id:item_id,
            }
            axios.post(`/compliance/details-report-document-dependency`,params)
                .then(response => {
                    if(response.data.type == 'success')
                    {
                        this.dependency_data = response.data.value;
                        this.dependencyModal = true;
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },
        printDependencyReport()
        {
            var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store/compliance.css",
                ],
            });
            print.render(document.getElementById("printarea"));
        },
        excelDependencyReport()
        {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        }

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
</style>
