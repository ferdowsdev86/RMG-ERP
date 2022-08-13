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
                                <div class="row" style="position:relative;">
                                    <div
                                        class="col-md-3 hidden-print"
                                        style="width: 100%; float: left;position: absolute;top: 0;left: 0;z-index:9;"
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
                                        <a :href="excel_urldata"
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
                                        <a :href="pdf_urldata"
                                            target="_blank"
                                            class="btn btn-sm btn-danger hidden-print"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="PDF Download"
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                    </div>
                                    <div class="col-md-12" style="width: 100%;margin-bottom:15px;">
                                        <h4
                                            style="
                                                margin: 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            Document Management Report
                                        </h4>
                                        <div style="width:100%;text-align:right;">
                                            <span style="background: #fc9e5b;
                                                padding: 5px;
                                                color: white;
                                                font-weight: bold;font-size: 10px;" data-toggle="tooltip"
                                            data-placement="top" title="Expire Within Next 15 Days"
                                            data-original-title="Expire Within Next 15 Days">Expire Soon</span>
                                            <span style="background: red;
                                                padding: 5px;
                                                color: white;
                                                font-weight: bold;font-size: 10px;">Expired</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-section-fixed" v-on:scroll="onScroll" style="width:100%;">
                                <table class="table table-bordered table-head" style="width:100%;" border="1" cellpadding="5">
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
                                                    <td colspan="6" style="background-color: #00c6db !important;color:white;"><b>{{unit.unit_name}}</b></td>
                                                </tr>
                                                <template v-for="(sub_category,skey) in unit.sub_categories">
                                                    <tr :key="skey+key+unit.unit_name">
                                                        <td colspan="6" ><b>{{sub_category.name}} - (Category)</b></td>
                                                    </tr>
                                                    <tr :key="skey+'1'+unit.unit_name" v-if="parseInt(skey) === 0 && parseInt(key) === 0" style="background:rgb(229 223 223);" class="sticky-heading">
                                                        <td width="5%" style="text-align:center;"><b>SL</b></td>
                                                        <td width="40%" style="text-align:left;"><b>Document Type</b></td>
                                                        <td width="15%" style="text-align:center;"><b>Issue Date</b></td>
                                                        <td width="15%" style="text-align:center;"><b>Expire Date</b></td>
                                                        <td width="15%" style="text-align:center;"><b>Responsible Department</b></td>
                                                        <td width="10%" style="text-align:center;"><b>Action</b></td>
                                                    </tr>
                                                    
                                                    <template v-for="(item, ikey) in sub_category.items">
                                                                <tr :key="key+skey+ikey+item.item_id" style="cursor:pointer;" @click="showDependentDcouments(unit,item)">
                                                                    <td width="5%" style="text-align:center;position:relative;">{{ ikey+1 }}</td>
                                                                    <td width="40%" style="text-align:left;"><i data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Dependent Documents"
                                                                        data-original-title="Dependent Documents"  :class="parseInt(item.total_dependencies) > 0  ? dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()) ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-primary' : ''"></i> {{ item.item_name }}</td>
                                                                    <td width="15%" style="text-align:center;">{{ item.renewal_date ? item.renewal_date : 'na' }}</td>
                                                                    <td width="15%" style="text-align:center;" :style="item.bg_color ? `background:${item.bg_color};color:white;` : ''">{{ item.expiry_date ? item.expiry_date : 'na' }}</td>
                                                                    <td width="15%" style="text-align:center;">{{ item.department }}</td>
                                                                    <td width="10%" style="text-align:center;"><a :href="item.file_path" v-if="item.file_path" download class="btn btn-sm btn-success"><i
                                                                                class="ace-icon fa fa-download"></i></a>
                                                                    </td>
                                                                </tr>

                                                                <tr v-if="parseInt(item.total_dependencies) > 0 && dependency_data.includes(item.item_id+unit.unit_name.toLowerCase())" :key="key+skey+ikey+`${item.item_id}`+6">
                                                                    <td colspan="7" style="padding:0;">
                                                                        <table class="table table-bordered" style="width:100%;margin:0;">
                                                                            <tbody>
                                                                                <template v-for="(dependency,i) in item.dependencies">
                                                                                    <template v-if="parseInt(i) === 2">
                                                                                        <template v-for="(ditem, k) in dependency">
                                                                                            <tr :key="i+k"  @click="showSubDependentDcouments(unit,item,ditem)">
                                                                                                <!-- <td width="5%" style="background-color: #fff !important;color:white;border-right:0px !important;"></td>
                                                                                                <td width="5%" style="text-align:center;border-left:0px !important;">{{ ikey+1 }}.{{ k+1 }}</td> -->
                                                                                                <td width="45%" style="text-align:left;padding-left:6%;">{{ ikey+1 }}.{{ k+1 }}
                                                                                                    <i data-toggle="tooltip"
                                                                                                    data-placement="top"
                                                                                                    title="Dependent Documents"
                                                                                                    data-original-title="Dependent Documents"  :class="parseInt(ditem.total_dependencies) > 0 ? sub_dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()+ditem.id) ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-primary' : ''"></i> 
                                                                                                    {{ ditem.name }}
                                                                                                </td>
                                                                                                <td width="15%" style="text-align:center;">{{ ditem.renewal_date ? ditem.renewal_date : 'na' }}</td>
                                                                                                <td width="15%" style="text-align:center;" :style="ditem.bg_color ? `background:${ditem.bg_color};color:white;` : ''">{{ ditem.expiry_date ? ditem.expiry_date : 'na' }}</td>
                                                                                                <td width="15%" style="text-align:center;">{{ ditem.department }}</td>
                                                                                                <td width="10%" style="text-align:center;"><a :href="ditem.file_path" v-if="ditem.file_path" download class="btn btn-sm btn-success"><i
                                                                                                            class="ace-icon fa fa-download"></i></a>
                                                                                                </td>
                                                                                            </tr>

                                                                                            <!-- Start :: Sub Sub Item-->
                                                                                            
                                                                                            <tr v-if="parseInt(ditem.total_dependencies) > 0 && sub_dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()+ditem.id)" :key="key+skey+ikey+k+`${ditem.id}`+89">
                                                                                                <td colspan="7" style="padding:0;">
                                                                                                    <table class="table table-bordered" style="width:100%;margin:0;">
                                                                                                        <tbody>
                                                                                                            <template v-for="(sdependency,si) in ditem.dependencies">
                                                                                                                <template v-if="parseInt(si) === 2">
                                                                                                                    <template v-for="(sditem, sk) in sdependency">
                                                                                                                        <tr :key="i+k+si+sk">
                                                                                                                            <!-- <td width="10%" style="background-color: #fff !important;color:white;border-right:0px !important;"></td>
                                                                                                                            <td width="5%" style="text-align:center;border-left:0px !important;">{{ ikey+1 }}.{{ k+1 }}.{{ sk+1 }}</td> -->
                                                                                                                            <td width="45%" style="text-align:left;padding-left:8.2%;">{{ ikey+1 }}.{{ k+1 }}.{{ sk+1 }} {{ sditem.name }}</td>
                                                                                                                            <td width="15%" style="text-align:center;">{{ sditem.renewal_date ? sditem.renewal_date : 'na' }}</td>
                                                                                                                            <td width="15%" style="text-align:center;" :style="sditem.bg_color ? `background:${sditem.bg_color};color:white;` : ''">{{ sditem.expiry_date ? sditem.expiry_date : 'na' }}</td>
                                                                                                                            <td width="15%" style="text-align:center;">{{ sditem.department }}</td>
                                                                                                                            <td width="10%" style="text-align:center;"><a :href="sditem.file_path" v-if="sditem.file_path" download class="btn btn-sm btn-success"><i
                                                                                                                                        class="ace-icon fa fa-download"></i></a>
                                                                                                                            </td>
                                                                                                                        </tr>
                                                                                                                    </template>
                                                                                                                </template>
                                                                                                            </template>
                                                                                                            <template v-for="(sdependency,si) in ditem.dependencies">
                                                                                                                <template v-if="parseInt(si) === 1">
                                                                                                                    <tr :key="si+i+k">
                                                                                                                        <td width="10%" style="background-color: #fff !important;color:white;"></td>
                                                                                                                        <td width="5%" style="text-align:center;"><b>SL</b></td>
                                                                                                                        <td width="30%" style="text-align:left;"><b>Type</b></td>
                                                                                                                        <td width="15%" style="text-align:center;"><b>Paid Date</b></td>
                                                                                                                        <td width="15%" style="text-align:center;"><b>Paid Amount</b></td>
                                                                                                                        <td width="15%" style="text-align:center;"><b>Responsible Department</b></td>
                                                                                                                        <td width="10%" style="text-align:center;"><b></b></td>
                                                                                                                    </tr>
                                                                                                                    <template v-for="(sditem, sk) in sdependency">
                                                                                                                        <tr :key="i+k+sk+si">
                                                                                                                            <td width="10%" style="background-color: #fff !important;color:white;"></td>
                                                                                                                            <td width="5%" style="text-align:center;">{{ ikey+1 }}.{{ k+1 }}.{{ sk+1 }}</td>
                                                                                                                            <td width="30%" style="text-align:left;">{{ sditem.name }}</td>
                                                                                                                            <td width="15%" style="text-align:center;">{{ sditem.paid_date ? sditem.paid_date : 'na' }}</td>
                                                                                                                            <td width="15%" style="text-align:right;">{{ sditem.paid_amount ? parseFloat(sditem.paid_amount).toFixed(2) : '0.00' }}</td>
                                                                                                                            <td width="15%" style="text-align:center;">{{ sditem.department }}</td>
                                                                                                                            <td width="10%" style="text-align:center;"></td>
                                                                                                                        </tr>
                                                                                                                    </template>
                                                                                                                </template>
                                                                                                            </template>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </td>
                                                                                            </tr>

                                                                                            <!-- End :: Sub Sub Item-->




                                                                                        </template>
                                                                                    </template>
                                                                                </template>
                                                                                <template v-for="(dependency,i) in item.dependencies">
                                                                                    <template v-if="parseInt(i) === 1">
                                                                                        <tr :key="i">
                                                                                            <td width="5%" style="background-color: #fff !important;color:white;"></td>
                                                                                            <td width="5%" style="text-align:center;"><b>SL</b></td>
                                                                                            <td width="35%" style="text-align:left;"><b>Type</b></td>
                                                                                            <td width="15%" style="text-align:center;"><b>Paid Date</b></td>
                                                                                            <td width="15%" style="text-align:center;"><b>Paid Amount</b></td>
                                                                                            <td width="15%" style="text-align:center;"><b>Responsible Department</b></td>
                                                                                            <td width="10%" style="text-align:center;"><b></b></td>
                                                                                        </tr>
                                                                                        <template v-for="(ditem, k) in dependency">
                                                                                            <tr :key="i+k">
                                                                                                <td width="5%" style="background-color: #fff !important;color:white;"></td>
                                                                                                <td width="5%" style="text-align:center;">{{ ikey+1 }}.{{ k+1 }}</td>
                                                                                                <td width="35%" style="text-align:left;">{{ ditem.name }}</td>
                                                                                                <td width="15%" style="text-align:center;">{{ ditem.paid_date ? ditem.paid_date : 'na' }}</td>
                                                                                                <td width="15%" style="text-align:right;">{{ ditem.paid_amount ? parseFloat(ditem.paid_amount).toFixed(2) : '0.00' }}</td>
                                                                                                <td width="15%" style="text-align:center;">{{ ditem.department }}</td>
                                                                                                <td width="10%" style="text-align:center;"></td>
                                                                                            </tr>
                                                                                        </template>
                                                                                    </template>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            <!-- </template>
                                                        </accordion> -->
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
            excel_urldata: "",
            pdf_urldata: "",
            item: "",
            unit: "",
            dependency_data: [],
            sub_dependency_data: [],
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
                            self.excel_urldata = response.data.url_data+"&excel=download";
                            self.pdf_urldata = response.data.url_data+"&pdf=download";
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

        showDependentDcouments(unit,item)
        {
            if(this.dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()))
            {
                const index = this.dependency_data.indexOf(item.item_id+unit.unit_name.toLowerCase());
                if (index > -1) { // only splice array when item is found
                    this.dependency_data.splice(index, 1); // 2nd parameter means remove one item only
                }

            }else{
                this.dependency_data.push(item.item_id+unit.unit_name.toLowerCase());
            }
            console.log(this.dependency_data);
        },
        showSubDependentDcouments(unit,item,sub_item)
        {
            if(this.sub_dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()+sub_item.id))
            {
                const index = this.sub_dependency_data.indexOf(item.item_id+unit.unit_name.toLowerCase()+sub_item.id);
                if (index > -1) { // only splice array when item is found
                    this.sub_dependency_data.splice(index, 1); // 2nd parameter means remove one item only
                }

            }else{
                this.sub_dependency_data.push(item.item_id+unit.unit_name.toLowerCase()+sub_item.id);
            }
            console.log(this.sub_dependency_data);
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
.accordion-icon{
    position: absolute;
    left: 10px;
    top: 6px;
    font-size: 15px;
}
.sticky-heading{
    position: sticky;
    top:0;
    z-index: 99;

}

</style>
