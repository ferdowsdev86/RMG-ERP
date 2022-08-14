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
                <div class="col-sm-12" id="printArea" style="margin:0;">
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
                                    <div class="col-md-12" style="width: 100%;margin-bottom:15px;" v-if="parseInt(fields.report_type) === 1">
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
                                    <div class="col-md-12" v-else>
                                        <h4
                                            style="
                                                margin: 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            "
                                        >
                                            Document For New Entity
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="report-section-fixed" v-on:scroll="onScroll" style="width:100%;">
                                <table class="table table-bordered table-head" v-if="parseInt(fields.report_type) === 1" style="width:100%;margin:0;" border="1" cellpadding="5">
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
                                                    <td colspan="6" style="background-color: #00c6db !important;color:#fff !important;"><b style="color:white;">{{unit.unit_name}}</b></td>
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
                                                        <td width="10%" style="text-align:center;" class="hidden-print"><b>Action</b></td>
                                                    </tr>
                                                    
                                                    <template v-for="(item, ikey) in sub_category.items">
                                                     
                                                                <tr :key="key+skey+ikey+item.item_id" style="cursor:pointer;" @click="showDependentDcouments(unit,item)">
                                                                    <td width="5%" style="text-align:center;position:relative;">{{ ikey+1 }}</td>
                                                                    <td width="40%" style="text-align:left;"><i data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Dependent Documents"
                                                                        data-original-title="Dependent Documents"  :class="parseInt(item.total_dependencies) > 0  ? dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()) ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-primary' : ''" ></i> <span :style="parseInt(item.total_dependencies_expired) > 0 ? 'font-weight:bold;' : ''">{{ item.item_name }}</span></td>
                                                                    <template v-if="!item.renewal_date && item.renewal_bg_color === 'yellow'">
                                                                        <td width="30%" colspan="2" style="text-align:center;" :style="item.renewal_bg_color ? `background:${item.renewal_bg_color};color:black;` : ''">{{ item.renewal_date ? item.renewal_date : 'Not Registered Yet' }}</td>
                                                                    </template>
                                                                    <template v-else>
                                                                        <td width="15%" style="text-align:center;" :style="item.renewal_bg_color ? `background:${item.renewal_bg_color};color:black;` : ''">{{ item.renewal_date ? item.renewal_date : 'Not Registered Yet' }}</td>
                                                                        <td width="15%" style="text-align:center;" :style="item.expiry_bg_color ? `background:${item.expiry_bg_color};color:white;` : ''">{{ item.expiry_date ? item.expiry_date : (!item.renewal_date ? '': 'na') }}</td>
                                                                    </template>
                                                                    
                                                                    <td width="15%" style="text-align:center;">{{ item.department }}</td>
                                                                    <td width="10%" style="text-align:center;" class="hidden-print"><a :href="item.file_path" v-if="item.file_path" download class="btn btn-sm btn-success"><i
                                                                                class="ace-icon fa fa-download"></i></a>
                                                                    </td>
                                                                </tr>
                                                         
                                                                <tr v-if="parseInt(item.total_dependencies) > 0 && dependency_data.includes(item.item_id+unit.unit_name.toLowerCase())" :key="key+skey+ikey+`${item.item_id}`+6">
                                                                    <td colspan="6" style="padding:0;">
                                                                        <table class="table table-bordered" style="width:100%;margin:0;">
                                                                            <tbody>
                                                                                <template v-for="(dependency,i) in item.dependencies">
                                                                                    <template v-if="parseInt(i) === 2">
                                                                                     
                                                                                        <template v-for="(ditem, k) in dependency">
                                                                                            <tr :key="i+k" @click="showSubDependentDcouments(unit,item,ditem)">
                                                                                               
                                                                                                <td width="45%" style="text-align:left;padding-left:6%;">{{ ikey+1 }}.{{ k+1 }}.
                                                                                                    <i data-toggle="tooltip"
                                                                                                    data-placement="top"
                                                                                                    title="Dependent Documents"
                                                                                                    data-original-title="Dependent Documents"  :class="parseInt(ditem.total_dependencies) > 0 && parseInt(ditem.is_approval) === 1 ? sub_dependency_data.includes(item.item_id+unit.unit_name.toLowerCase()+ditem.id) ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-primary' : ''"></i> 
                                                                                                    {{ ditem.name }}
                                                                                                </td>
                                                                                                <template v-if="!ditem.renewal_date && ditem.renewal_bg_color === 'yellow'">
                                                                                                    <td width="30%" colspan="2" style="text-align:center;" :style="ditem.renewal_bg_color ? `background:${ditem.renewal_bg_color};color:black;` : ''">{{ ditem.renewal_date ? ditem.renewal_date : 'Not Registered Yet' }}</td>
                                                                                                </template>
                                                                                                <template v-else>
                                                                                                    <td width="15%" style="text-align:center;" :style="ditem.renewal_bg_color ? `background:${ditem.renewal_bg_color};color:black;` : ''">{{ ditem.renewal_date ? ditem.renewal_date : 'Not Registered Yet' }}</td>
                                                                                                    <td width="15%" style="text-align:center;" :style="ditem.expiry_bg_color ? `background:${ditem.expiry_bg_color};color:white;` : ''">{{ ditem.expiry_date ? ditem.expiry_date : (!ditem.renewal_date ? '' : 'na') }}</td>
                                                                                                </template>
                                                                                                
                                                                                                <td width="15%" style="text-align:center;">{{ ditem.department }}</td>
                                                                                                <td width="10%" style="text-align:center;" class="hidden-print"><a :href="ditem.file_path" v-if="ditem.file_path" download class="btn btn-sm btn-success"><i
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
                                                                                                                            <td width="45%" style="text-align:left;padding-left:8.2%;">{{ ikey+1 }}.{{ k+1 }}.{{ sk+1 }}. {{ sditem.name }}</td>
                                                                                                                             <template v-if="!sditem.renewal_date && sditem.renewal_bg_color === 'yellow'">
                                                                                                                                <td width="30%" colspan="2" style="text-align:center;" :style="sditem.renewal_bg_color ? `background:${sditem.renewal_bg_color};color:black;` : ''">{{ sditem.renewal_date ? sditem.renewal_date : 'Not Registered Yet' }}</td>
                                                                                                                            </template>
                                                                                                                            <template v-else>
                                                                                                                                <td width="15%" style="text-align:center;" :style="sditem.renewal_bg_color ? `background:${sditem.renewal_bg_color};color:black;` : ''">{{ sditem.renewal_date ? sditem.renewal_date : 'Not Registered Yet' }}</td>
                                                                                                                                <td width="15%" style="text-align:center;" :style="sditem.expiry_bg_color ? `background:${sditem.expiry_bg_color};color:white;` : ''">{{ sditem.expiry_date ? sditem.expiry_date : (!sditem.renewal_date ? '' : 'na') }}</td>
                                                                                                                            </template>
                                                                                                                            
                                                                                                                            <td width="15%" style="text-align:center;">{{ sditem.department }}</td>
                                                                                                                            <td class="hidden-print" width="10%" style="text-align:center;"><a :href="sditem.file_path" v-if="sditem.file_path" download class="btn btn-sm btn-success"><i
                                                                                                                                        class="ace-icon fa fa-download"></i></a>
                                                                                                                            </td>
                                                                                                                        </tr>
                                                                                                                    </template>
                                                                                                                </template>
                                                                                                            </template>
                                                                                                            <template v-for="(sdependency,si) in ditem.dependencies">
                                                                                                                <template v-if="parseInt(si) === 1">
                                                                                                                    <tr :key="si+i+k">
                                                                                                                        <!-- <td width="10%" style="background-color: #fff !important;color:white;"></td>
                                                                                                                        <td width="5%" style="text-align:center;"><b>SL</b></td> -->
                                                                                                                        <td width="45%" style="text-align:left;"><b>Payment For</b></td>
                                                                                                                        <td width="30%" colspan="2" style="text-align:center;"><b>Payment Date</b></td>
                                                                                                                        <!-- <td width="15%" style="text-align:center;"><b>Paid Amount</b></td> -->
                                                                                                                        <td width="15%" style="text-align:center;"><b>Responsible Department</b></td>
                                                                                                                        <td width="10%" style="text-align:center;" class="hidden-print"><b></b></td>
                                                                                                                    </tr>
                                                                                                                    <template v-for="(sditem, sk) in sdependency">
                                                                                                                        <tr :key="i+k+sk+si">
                                                                                                                            <!-- <td width="10%" style="background-color: #fff !important;color:white;"></td>
                                                                                                                            <td width="5%" style="text-align:center;"></td> -->
                                                                                                                            <td width="45%" style="text-align:left;">{{ ikey+1 }}.{{ k+1 }}.{{ sk+1 }}. {{ sditem.name }}</td>
                                                                                                                            <td width="30%" colspan="2" style="text-align:center;">{{ sditem.paid_date ? sditem.paid_date : 'na' }}</td>
                                                                                                                            <!-- <td width="15%" style="text-align:right;">{{ sditem.paid_amount ? parseFloat(sditem.paid_amount).toFixed(2) : '0.00' }}</td> -->
                                                                                                                            <td width="15%" style="text-align:center;">{{ sditem.department }}</td>
                                                                                                                            <td width="10%" style="text-align:center;" class="hidden-print"></td>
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
                                                                                            <!-- <td width="5%" style="background-color: #00c6db !important;color:white;"></td>
                                                                                            <td width="5%" style="text-align:center;"><b>SL</b></td> -->
                                                                                            <td width="45%" style="text-align:left;padding-left:6%;"><b>Payment For</b></td>
                                                                                            <td colspan="2" width="30%" style="text-align:center;"><b>Payment Date</b></td>
                                                                                            <!-- <td width="15%" style="text-align:center;"><b>Paid Amount</b></td> -->
                                                                                            <td width="15%" style="text-align:center;"><b>Responsible Department</b></td>
                                                                                            <td width="10%" style="text-align:center;" class="hidden-print"><b></b></td>
                                                                                        </tr>
                                                                                        <template v-for="(ditem, k) in dependency">
                                                                                            <tr :key="i+k">
                                                                                                <!-- <td width="5%" style="background-color: #00c6db !important;color:white;"></td>
                                                                                                <td width="5%" style="text-align:center;">{{ k+1 }}</td> -->
                                                                                                <td width="45%" style="text-align:left;padding-left:6%;">{{ ikey+1 }}.{{ k+1 }}. {{ ditem.name }}</td>
                                                                                                <td width="30%" colspan="2" style="text-align:center;">{{ ditem.paid_date ? ditem.paid_date : 'na' }}</td>
                                                                                                <!-- <td width="15%" style="text-align:right;">{{ ditem.paid_amount ? parseFloat(ditem.paid_amount).toFixed(2) : '0.00' }}</td> -->
                                                                                                <td width="15%" style="text-align:center;">{{ ditem.department }}</td>
                                                                                                <td width="10%" style="text-align:center;" class="hidden-print"></td>
                                                                                            </tr>
                                                                                        </template>
                                                                                    </template>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>

                                <!-- Start :: Document For New Entity -->
                                 <table class="table table-bordered table-head" v-else style="width:100%;margin:0;" border="1" cellpadding="5">
                                    <tbody>
                                        <tr style="background:rgb(229 223 223);" class="sticky-heading">
                                            <td width="70%" style="text-align:left;"><b>Document Type</b></td>
                                            <td width="30%" style="text-align:center;"><b>Responsible Department</b></td>
                                        </tr>
                                        <tr v-if="resultData.length === 0">
                                            <td colspan="4">
                                                <p class="text-center">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>
                                        <template v-else>
                                             <template v-for="(item, ikey) in resultData">
                                                <tr :key="ikey+item.id" style="cursor:pointer;" @click="showNewDependentDcouments(item)">
                                                    <td width="70%" style="text-align:left;">{{ ikey+1 }}. <i data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Dependent Documents"
                                                        data-original-title="Dependent Documents"  :class="parseInt(item.total_dependencies) > 0  ? new_dependency_data.includes(item.id) ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-primary' : ''" ></i> {{ item.name }}</td>
                                                    <td width="30%" style="text-align:center;">{{ item.department }}</td>
                                                </tr>
                                                <tr v-if="parseInt(item.total_dependencies) > 0 && new_dependency_data.includes(item.id)" :key="ikey+`${item.id}`+2">
                                                    <td colspan="6" style="padding:0;">
                                                        <table class="table table-bordered" style="width:100%;margin:0;">
                                                            <tbody>
                                                                <template v-for="(dependency,i) in item.dependencies">
                                                                    <tr :key="ikey+i+dependency.id" @click="showNewSubDependentDcouments(item,dependency)">
                                                                        <td width="70%" style="text-align:left;padding-left:50px;">{{ ikey+1 }}.{{ i+1 }}. <i data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Dependent Documents"
                                                        data-original-title="Dependent Documents"  :class="parseInt(dependency.total_dependencies) > 0 ? new_sub_dependency_data.includes(item.id+'_'+dependency.id) ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-primary' : ''" ></i> 
                                                                                {{ dependency.name }}</td>
                                                                        <td width="30%" style="text-align:center;">{{ dependency.department }}</td>
                                                                    </tr>
                                                                     <template  v-if="parseInt(dependency.total_dependencies) > 0 && new_sub_dependency_data.includes(item.id+'_'+dependency.id)" >
                                                                        <tr v-for="(sdependency,si) in dependency.dependencies" :key="ikey+i+si+sdependency.id">
                                                                            <td width="70%" style="text-align:left;padding-left:50px;">{{ ikey+1 }}.{{ i+1 }}.{{ si+1 }}. {{ sdependency.name }}</td>
                                                                            <td width="30%" style="text-align:center;">{{ sdependency.department }}</td>
                                                                        </tr>
                                                                        
                                                                    </template>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                    </tbody>
                                 </table>
                                 <!-- End :: Document For New Entity -->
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
            sub_dependency_data:[],
            new_dependency_data: [],
            new_sub_dependency_data:[]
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
        },
        showNewDependentDcouments(item)
        {
            if(this.new_dependency_data.includes(item.id))
            {
                const index = this.new_dependency_data.indexOf(item.id);
                if (index > -1) { // only splice array when item is found
                    this.new_dependency_data.splice(index, 1); // 2nd parameter means remove one item only
                }

            }else{
                this.new_dependency_data.push(item.id);
            }
        },
        showNewSubDependentDcouments(item,sub_item)
        {
            if(this.new_sub_dependency_data.includes(item.id+'_'+sub_item.id))
            {
                const index = this.new_sub_dependency_data.indexOf(item.id+'_'+sub_item.id);
                if (index > -1) { // only splice array when item is found
                    this.new_sub_dependency_data.splice(index, 1); // 2nd parameter means remove one item only
                }

            }else{
                this.new_sub_dependency_data.push(item.id+'_'+sub_item.id);
            }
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
    z-index: 999;

}
.fa{
    cursor: pointer;
}
</style>
