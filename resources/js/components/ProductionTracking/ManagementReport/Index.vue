<template>
    <div>
        <div class="panel m-0 border-bottom" v-if="filterSection">
            <div class="panel-body py-1 cusotm-tabs-mobile">
                <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                    <li v-for="(item, k) in getType"
                        :key="k" class="nav-item"
                        style="
                            position:relative;
                            margin-right: 20px;
                            margin-bottom: 10px;"
                    >
                        <a @click="reportChange(item.value)"
                            data-toggle="tab"
                            class="amend-active-tav nav-link"
                            role="tab" aria-controls="home" aria-selected="true"
                            :href="'#tab_' + item.value" :class="item.value === fields.report_type ? 'active' : ''"
                        >
                           {{ item.key }}
                        </a>
                    </li>
                </ul>
            </div>

            <div class="row px-3 pb-4 filter-items-mobile" style="display: grid; grid-template-columns: repeat(6, 1fr);">
                <div class="col pb-0" v-if="fields.report_type != 'cutting_monitoring'">
                    <div v-if="productionDateSection" class="form-group mb-0 has-float-label has-required">
                        <input type="date" v-model="fields.production_date" @input="getFloorsData" class="form-control" id="incentive-date" required />
                        <label for="incentive-date">Production Date</label>
                    </div>
                </div>

                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label has-required select-search-group">
                        <v-select
                            v-model="fields.unit_id"
                            label="hr_unit_short_name"
                            :reduce="unit => unit.hr_unit_id"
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

                <template v-if="fields.report_type != 'cutting_monitoring'">
                    <div class="col pb-0 " v-if="floorSection && mobileFilterSection">
                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                            <v-select required v-model="fields.floor_id" :options="floors" label="hr_floor_name" :reduce="floor=>floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ..."  @input="getStylePo">
                                <template slot="no-options">
                                    Type to search unit floor ...
                                </template>
                            </v-select>
                            <label for="unit_floor">Unit Floors <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col pb-0">
                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                            <v-select  v-model="fields.buyer_id" :options="attributes.buyers" label="b_shortname" :reduce="b=>b.b_id" id="b_id" placeholder="Type to search buyer ...">
                            </v-select>
                            <label for="b_id">Buyer</label>
                        </div>
                    </div>
                </template>

                <div class="col pb-0 " v-if="styleSection && mobileFilterSection">
                    <div class="form-group mb-0 m-0 has-float-label select-search-group">
                        <v-select v-model="fields.stl_ids" :options="styleList" multiple label="stl_no" :reduce="style=>style.stl_id" id="style_id" placeholder="Type to search style ...">
                            <template slot="no-options">
                                Type to search style ...
                            </template>
                        </v-select>
                        <label for="style_id">Style</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="indStyleSection && mobileFilterSection">
                    <div class="form-group mb-0 m-0 has-float-label select-search-group">
                        <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true" :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id" placeholder="Type to search style ...">
                            <template slot="no-options">
                                Type to search style ...
                            </template>
                        </v-select>
                        <label for="ind_style_id">Style</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="indStyleInputSection && mobileFilterSection">
                    <div class="form-group mb-0 has-float-label">
                        <input type="text" v-model="fields.stl_no" class="form-control" id="input_style_no" placeholder="Search Style No" autocomplete="off" />
                        <label for="input_style_no">Style</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="(orderSection && mobileFilterSection) || fields.report_type == 'cutting_monitoring'">
                    <div class="form-group mb-0 has-float-label">
                        <v-select v-model="fields.order_id" :filterable="true" :options="order_list" label="order_code" :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                            <template slot="no-options">
                                Type to search Order No. ...
                            </template>
                        </v-select>
                        <label for="order_id">Order No.</label>
                        <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                    </div>
                </div>
                    
                <template v-if="fields.report_type != 'cutting_monitoring'">
                    <div class="col pb-0 " v-if="orderSection && mobileFilterSection">
                        <div class="form-group mb-0 has-float-label">
                            <v-select v-model="fields.os_order_id" :filterable="true" :options="os_order_list" label="os_order_code" :reduce="(order) =>order.id" id="os_order_id" @search="onGSLOrderSearch" placeholder="Search order No. ...">
                                <template slot="no-options">
                                    Type to search Order No. ...
                                </template>
                            </v-select>
                            <label for="order_id">GSL Order No.</label>
                        </div>
                    </div>
                    <div class="col pb-0 " v-if="poSection && mobileFilterSection">
                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                            <v-select  v-model="fields.po_ids" :options="poList" multiple label="full_name" :reduce="po=>po.po_id" id="po_id" placeholder="Type to search po ...">
                            </v-select>
                            <label for="po_id">PO</label>
                        </div>
                    </div>
                    <div class="col pb-0 " v-if="poInputSection && mobileFilterSection">
                        <div class="form-group mb-0 has-float-label">
                            <input type="text" v-model="fields.po_no" class="form-control" id="input_po_id" placeholder="Search PO" autocomplete="off" />
                            <label for="input_po_id">PO</label>
                        </div>
                    </div>
                    <div class="col pb-0 " v-if="ship_flag && mobileFilterSection">

                        <div class="custom-control custom-switch">
                            <input v-model="fields.shipment_flag" @change="onChangeShipment" type="checkbox" id="ship_flag" class="custom-control-input">
                            <label for="ship_flag" class="custom-control-label">Shipment Date Range</label>
                        </div>
                    </div>
                </template>
                
                <!-- this.fromDate=true;
                this.toDate = true; -->
                <div class="col pb-0 " v-if="dateSection && mobileFilterSection">
                    <div class="form-group mb-0 has-float-label">
                        <input type="date" v-model="fields.from_delivery_date" class="form-control" id="from_delivery_date" autocomplete="off" />
                        <label v-if="fields.report_type == 'cutting_monitoring'" for="from_delivery_date">From Date</label>
                        <label v-else for="from_delivery_date">From Delivery Date</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="dateSection && mobileFilterSection">
                    <div class="form-group mb-0 has-float-label">
                        <input type="date" v-model="fields.to_delivery_date" class="form-control" id="to_delivery_date" autocomplete="off" />
                        <label v-if="fields.report_type == 'cutting_monitoring'" for="to_delivery_date">To Date</label>
                        <label v-else for="to_delivery_date">To Delivery Date</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="shiftSection && mobileFilterSection">
                    <div class="form-group form-group-select-option has-float-label select-search-group">
                        <v-select
                            v-model="fields.shift"
                            label="value"
                            :reduce="shift => shift.key"
                            :filterable="false"
                            :options="shifts"
                            id="mobile_shift"
                            placeholder="Type to search shift..."
                            @input="onChnageShift"
                        ></v-select>
                        <label for="mobile_shift">Shift</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="fields.shipment_flag && mobileFilterSection">
                    <div class="form-group mb-0 has-float-label" style="margin-top: 10px;">
                        <input type="checkbox" v-model="fields.all_po_status" class="form-control" id="all_po" autocomplete="off" style="width:15px; height:15px;" />
                        <label for="all_po" style="margin-left: 10px; margin-top: 7px;">All PO</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="fromDate && mobileFilterSection">
                    <div class="form-group mb-0 has-float-label">
                        <input type="date" v-model="fields.from_date" class="form-control" id="from_date" autocomplete="off" />
                        <label for="from_date">From Date</label>
                    </div>
                </div>
                <div class="col pb-0 " v-if="toDate && mobileFilterSection">
                    <div class="form-group mb-0 has-float-label">
                        <input type="date" v-model="fields.to_date" class="form-control" id="to_date" autocomplete="off" />
                        <label for="to_date">To Date</label>
                    </div>
                </div>
                <div class="col pb-0" style="grid-column: 6/6;">

                    <div class="form-group mb-0 text-center pull-right custom-btn-mobile">
                        <button id="filterButtonMobile" v-if ="fields.isMobile" type="button" class="btn btn-primary"
                            @click="mobileFilterSectionToggele()">
                            <i class="fa fa-filter"></i>
                            Show Filters
                        </button>
                        <button type="button" class="btn btn-primary" @click="filter()">
                            <i class="fa fa-search"></i> Generate
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-section bg-white" id="report-section-container">
            <div class="section border-top mt-1 pt-3">
                <template v-if="['wash_send_receive'].includes(fields.report_type)">
                    <div v-if="loading" class="animationLoading w-100" id="report">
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
                    <div v-else >
                        <div class="row" id="printArea" style="position: relative;" v-if="renderHtml">
                            <button type="button" class="btn btn-sm btn-primary"  style="position: absolute;top: 30px;left: 30px;z-index: 999;"  @click="filterSectionToggle()"><i class="fa" :class="!filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                            <button type="button" @click="excelDownload()"  class="btn btn-sm btn-success hidden-print" style="position: absolute;top: 30px;left: 70px;z-index: 999;"><i class="fa fa-file-excel-o"></i></button>

                            <div class="col-md-12 pt-0" v-html="renderHtml" style="font-family: Poppins, sans-serif;"></div>
                        </div>
                    </div>
                </template>
                <template v-else-if="fields.report_type === 'cutting_daily_production'">
                    <CuttingReport :tableData="tableData" :fields="fields" ref="cutting" />
                </template>
                <template v-else-if="fields.report_type === 'cutting_monitoring'">
                    <CuttingMonitoringReport :tableData="tableData" :fields="fields" ref="cutting-monitoring" />
                </template>
                <template v-else-if="fields.report_type === 'sewing_line_wise'">
                    <SewingWIPReport :tableData="tableData" :fields="fields" ref="sewing" />
                </template>
                <template v-else-if="fields.report_type === 'finishing_line_wise'">
                    <FinishingWIPReport :tableData="tableData" :fields="fields" ref="finishing" />
                </template>
                <template v-else-if="fields.report_type === 'shipment_status'">
                    <ShipmentStatus :tableData="tableData" :headerData="headerData" :by_qr="by_qr" :fields="fields" />
                </template>
                <template v-else-if="fields.report_type === 'monthly_shipment_status'">
                    <!-- {{ tableData }} -->
                    <MonthlyShipmentStatus :tableData="tableData" :by_qr="by_qr" :fields="fields"  :headerData="headerData" />
                    <!-- :by_qr="by_qr" :fields="fields"  -->
                </template>


                <template v-else>
                    <div class="report-section" id="report-section-container">
                        <router-view
                        :key="$route.path"
                        :attributes="attributes"
                        :fields="fields"
                        :availcolumn="availableColumn"
                        :static_reports="static_layout_reports"
                        v-if="reportShow">
                    </router-view>
                    </div>

                </template>

            </div>
        </div>
    </div>
</template>
<script>
import VueRouter from "vue-router";
import Report from "./Report";
import SewingWIPReport from "./SewingWIPReport";
import FinishingWIPReport from "./FinishingWIPReport";
import ShipmentStatus from "./ShipmentStatus";
import CuttingReport from "./CuttingReport";
import CuttingMonitoringReport from "./CuttingMonitoringReport";
import MonthlyShipmentStatus from "./MonthlyShipmentStatus";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "?:report_type",
            name: "filterProductionManagementReport",
            component: Report,
            props: true,
        },
    ],
    linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch((err) => err);
};
export default {
    name: "ProductionManagementReport",
    components:{
        SewingWIPReport,FinishingWIPReport,ShipmentStatus,MonthlyShipmentStatus,CuttingReport, CuttingMonitoringReport
    },
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            loading:false,
            renderHtml:null,
            shifts: [
                { key: "1", value: "Day" },
                { key: "2", value: "Night" },
            ],
            fields: {
                report_type: "cutting_daily_production",
                isMobile: false,
                unit_id: null,
                production_date: "",
                floor_id: null,
                shipment_flag:false,
                stl_ids:[],
                po_ids:[],
                action:'web',
                stl_id:'',
                stl_no:'',
                order_id:'',
                os_order_id:'',
                buyer_id:'',
                po_no:'',
                from_delivery_date:'',
                to_delivery_date:'',
                all_po_status: false,
                from_date:'',
                to_date:'',
                shift: ''
            },
            floors: [],
            styleList:[],
            poList:[],
            order_list:[],
            os_order_list:[],
            tableData: [],
            headerData: [],
            by_qr: [],
            availableColumn: [ ],
            reportWiseColumn: [],
            getType: [
                { key: "Cutting Daily Production Report", value: "cutting_daily_production" },
                { key: "Cutting Monitoring Report", value: "cutting_monitoring" },
                { key: "Sewing Line Wise Report", value: "sewing_line_wise"},
                { key: "Finishing Line Wise Report", value: "finishing_line_wise"},
                { key: "Wash Send & Receive Report", value: "wash_send_receive"},
                { key: "Cut to Ship Report", value: "cut_to_ship"},
                { key: "Color Wise Report", value: "color_wise"},
                { key: "Shipment Status", value: "shipment_status"},
                { key: "Monthly Shipment Status", value: "monthly_shipment_status"},
                { key: "Day Wise Cut to Ship Report", value: "day_wise_cut_to_ship"},
            ],
            static_layout_reports:['cutting_daily_production','sewing_line_wise','finishing_line_wise','wash_send_receive','cut_to_ship','color_wise','shipment_status','monthly_shipment_status', 'monthly_shipment_status', 'day_wise_cut_to_ship'],
            dynamic_layout_reports:[],
            floorSection:true,
            shiftSection:false,
            styleSection:false,
            indStyleSection:false,
            indStyleInputSection:false,
            orderSection:false,
            poInputSection:false,
            poSection:false,
            dateSection:false,
            productionDateSection:true,
            fromDate:false,
            toDate:false,
            ship_flag:false,
            filterSection:false,
            mobileFilterSection:true,
        };
    },
    props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        // GenrtBtnClass()
        // {
        //     let gnrtBtnClass = 'col-md-12 pb-0';
        //     if((['monthly_payable_monitoring','monthly_receivable_monitoring','fund_position_summary']).includes(this.fields.report_type))
        //     {
        //         gnrtBtnClass = 'col-md-6 pb-0';
        //     }else if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped']).includes(this.fields.report_type))
        //     {
        //         gnrtBtnClass = 'col-md-3 pb-0';
        //     }else if((['import_payment_history']).includes(this.fields.report_type))
        //     {
        //         gnrtBtnClass = 'col-md-12 pb-0';
        //     }else{
        //         gnrtBtnClass = 'col-md-8 pb-0';
        //     }
        //     return gnrtBtnClass;
        // }
    },
    created() {
        this.fields.production_date = this.attributes.current_date;
        this.fields.unit_id = this.attributes.unit_id;
        this.indStyleSection=true;
        this.orderSection=true;
        this.poInputSection=true;
        this.dateSection=true;
        this.filterSection = true;
        this.mobilFilterSection = false;
        this.getFloors();
        this.fields.isMobile = window.innerWidth < 768;
    },
    methods: {
        showHideFiltersMobile(){
            const items = document.querySelectorAll('.');
            items.forEach(item => {
                // item.style.display = 'none';
                item.style.display = item.style.display === 'none' ? 'block' : 'none';
            });
        },
        mobileStylings()
        {
            if(this.fields.isMobile)
            {
                // hide filters
                this.mobileFilterSection = false;

                // Style the report options
                const menuItems = document.querySelectorAll('.cusotm-tabs-mobile');
                if(menuItems)
                {
                    menuItems.forEach(item => {
                        const LiItems = item.querySelectorAll('li');
                        LiItems.forEach(LiItem => {
                            LiItem.style.width = '100%';
                            LiItem.style.marginRight = '0px';
                        });
                    });
                }

                // make forms full width
                const filterItems = document.querySelectorAll('.filter-items-mobile');
                if (filterItems)
                {
                    filterItems.forEach(item => {
                        item.removeAttribute('style');
                        const eachColumns = item.querySelectorAll('.col');
                        eachColumns.forEach(column => {
                            column.style.minWidth = '100%';
                        })
                        item.querySelector('.custom-btn-mobile').style.minWidth = '100%';
                    });
                }
            }
        },
        filterSectionToggle()
        {
            this.filterSection=!this.filterSection;
            if(this.filterSection)
            {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        },
        mobileFilterSectionToggele()
        {
            this.mobileFilterSection=!this.mobileFilterSection;
            const filterbutton = document.getElementById('filterButtonMobile')
            if (this.mobileFilterSection) {
                filterbutton.innerHTML = '<i class="fa fa-filter"></i>Hide Filters';
            }
            else {
                filterbutton.innerHTML = '<i class="fa fa-filter"></i>Show Filters';
            }
        },
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },

        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            this.filterSection = false;
            this.fields.action = 'web';
            var query = $.param(this.fields);
            if(['wash_send_receive'].includes(this.fields.report_type))
            {
                let url = '';
                let excel_url = '';
                // if(this.fields.report_type === 'cutting_daily_production')
                // {
                //     url = "/production-tracking/cutting_production_report";
                //     excel_url = "/production-tracking/cutting_production_excel_report?";
                // }else
                 if(this.fields.report_type === 'wash_send_receive')
                {
                    url = "/production-tracking/wash_send_receive_status";
                    excel_url = "/production-tracking/wash_send_receive_excel_report?";
                }
                this.loading = true;
                axios.post(url, this.fields)
                    .then((response) => {
                        this.loading = false;
                        if (response.data.type === "success") {
                            this.renderHtml = response.data.value;
                            this.urldata = excel_url + query;
                            window.scrollTo({
                                top: 200,
                                behavior: 'smooth'
                            });
                        }
                    }).catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }else if(this.fields.report_type === 'cutting_daily_production'){
                this.loading = true;
                axios
                    .post("/production-tracking/cutting_production_report", this.fields)
                    .then((response) => {
                            this.tableData = response.data;
                            this.loading = false;
                            window.scrollTo({
                                top: 300,
                                behavior: 'smooth'
                            });
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }else if(this.fields.report_type === 'cutting_monitoring'){
                this.loading = true;
                axios
                    .post("/production/management-reports/cutting-monitoring-report", this.fields)
                    .then((response) => {
                            this.tableData = response.data;
                            this.loading = false;
                            window.scrollTo({
                                top: 300,
                                behavior: 'smooth'
                            });
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
            else if(this.fields.report_type === 'sewing_line_wise'){
                this.loading = true;
                axios
                    .post("/production-tracking/sewing_wip_report_new", this.fields)
                    .then((response) => {
                        // if (response.data.type === "success") {
                        this.$refs.sewing.summary = false;
                            this.tableData = response.data;
                            // this.headerData = response.data.heading;
                            // this.by_qr = response.data.by_qr;
                            this.loading = false;
                            window.scrollTo({
                                top: 300,
                                behavior: 'smooth'
                            });
                        // } else {
                        //     $.notify(response.data.message, response.data.type);
                        // }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }else if(this.fields.report_type === 'shipment_status'){
                this.loading = true;
                // console.log(this.fields);
                axios
                .get("/production-tracking/shipment_status_report_new", {
                    params: this.fields
                })
                .then((response) => {
                    if (response.data.type === "success") {
                    this.tableData = response.data.value;
                    this.headerData = response.data.heading;
                    this.by_qr = response.data.by_qr;
                    this.loading = false;
                    window.scrollTo({
                        top: 300,
                        behavior: "smooth",
                    });
                    } else {
                    $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });

            }else if(this.fields.report_type === 'monthly_shipment_status'){
                this.loading = true;
                // console.log(this.fields);
                axios
                .get("/production-tracking/monthly_shipment_status_report_new", {
                    params: this.fields
                })
                .then((response) => {
                    if (response.data.type === "success") {
                    this.tableData = response.data;
                    // console.log(this.tableData);
                    this.headerData = response.data.heading;
                    this.by_qr = response.data.by_qr;
                    this.loading = false;
                    window.scrollTo({
                        top: 300,
                        behavior: "smooth",
                    });
                    } else {
                    $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });

            }else if(this.fields.report_type === 'finishing_line_wise'){
                this.loading = true;
                axios
                    .post("/production-tracking/finishing_wip_report", this.fields)
                    .then((response) => {
                        this.loading = false;
                        // if (response.data.type === "success") {
                        this.$refs.finishing.summary = false;
                            this.tableData = response.data;
                            // this.headerData = response.data.heading;
                            // this.by_qr = response.data.by_qr;

                        // } else {
                        //     $.notify(response.data.message, response.data.type);
                        // }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });

            }else{
                let flag = true;
                if (flag) {
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterProductionManagementReport",
                        params: { report_type: query },
                    });
                }
            }

        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange(report_type) {
            this.loading=false;
            this.reportShow = false;
            this.fields.report_type = report_type;
            // this.fields.unit_id =   null;
            // this.fields.production_date =  "";
            // this.fields.floor_id =  null;
            this.fields.buyer_id =  null;
            this.fields.po_no =  null;
            this.fields.stl_ids = [];
            this.fields.po_ids = [];
            // this.floors = [];
            this.styleList = [];
            this.poList = [];
            this.fromDate=false;
            this.toDate = false;
            this.productionDateSection=true;
            this.floorSection=true;
            this.styleSection=false;
            this.indStyleSection=false;
            this.indStyleInputSection=false;
            this.poSection=false;
            this.shiftSection=false;
            this.poInputSection=false;
            this.orderSection=false;
            this.dateSection=false;
            this.renderHtml = null;
            this.tableData= [];
            this.headerData= [];
            this.by_qr= [];
            this.ship_flag = false;
            this.fields.shipment_flag = false;
            // this.fields.unit_id = this.attributes.unit_id;
            this.fields.shift = '';

            if(['cutting_daily_production','sewing_line_wise','finishing_line_wise','wash_send_receive', 'cutting_monitoring'].includes(this.fields.report_type))
            {
                // this.fields.production_date = this.attributes.current_date;
                this.indStyleSection=true;
                this.poInputSection=true;
                this.dateSection=true;
                if(this.fields.report_type === 'cutting_daily_production')
                {
                    this.orderSection=true;
                }

                // this.getFloors();
                // this.filter();
            }else if(['cut_to_ship'].includes(this.fields.report_type))
            {
                this.ship_flag = true;
                this.floorSection=false;
                this.indStyleSection=false;
                this.indStyleInputSection=true;
                this.poInputSection=true;
                this.orderSection=true;
                // this.fields.production_date = this.attributes.today;
                // this.filter();
            }else if(['color_wise'].includes(this.fields.report_type))
            {
                this.floorSection=false;
                this.indStyleSection=true;
                this.poInputSection=true;
                this.orderSection=true;
                // this.fields.production_date = this.attributes.current_date;
                // this.filter();
            }else if(['shipment_status'].includes(this.fields.report_type)){
                this.floorSection=false;
                this.fromDate=true;
                this.toDate = true;
                this.dateSection = false;
                this.indStyleSection=false;
                this.poInputSection=false;
                this.orderSection=false;
                this.productionDateSection=false;
            }else if(['monthly_shipment_status'].includes(this.fields.report_type)){
                this.floorSection=false;
                this.fromDate=true;
                this.toDate = true;
                this.dateSection = false;
                this.indStyleSection=false;
                this.poInputSection=false;
                this.orderSection=false;
                this.productionDateSection=false;
            }else if(['day_wise_cut_to_ship'].includes(this.fields.report_type)){
                this.ship_flag = false;
                this.floorSection=false;
                this.indStyleSection=false;
                this.indStyleInputSection=true;
                this.poInputSection=true;
                this.orderSection=true;
            }else{
                this.styleSection=true;
                this.poSection=true;
                // this.getFloors();
            }
            if(this.static_layout_reports.includes(this.fields.report_type))
            {
                this.columnSection = false;
            }

            if(this.fields.report_type !== 'cut_to_ship')
            {
                // this.fields.production_date = this.attributes.current_date;
            }

            if(['sewing_line_wise','finishing_line_wise'].includes(this.fields.report_type))
            {
                this.shiftSection = true;
            }

            // if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','import_payment_history']).includes(this.fields.report_type))
            // {
            //     this.fields.date_type = 1;
            //     this.fields.from_date = this.attributes.from_date;
            //     this.fields.to_date   = this.attributes.to_date;
            // }
        },
        onChnageShift() {
            this.loading=false;
            this.reportShow = false;
            this.tableData = [];
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = moment(moment(this.fields.from_date).add(1, 'M').format('YYYY-MM-DD')).subtract(1,'d').format('YYYY-MM-DD');;
            }
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
                if (Date.parse(this.fields.to_date) < Date.parse(this.fields.from_date)) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                    this.setFromDate();
                }
            }
        },
        formatDate(input) {
            var datePart = input.match(/\d+/g),
                year = datePart[0], // get only two digits
                month = datePart[1],
                day = datePart[2];
            console.log(month + "/" + day + "/" + year);
            return month + "/" + day + "/" + year;
        },
        getFloors() {
            this.floors = [];
            this.fields.floor_id = null;
            if(this.fields.report_type !== 'cut_to_ship'){
                let unit_id = this.fields.unit_id;
                let production_date = this.fields.production_date;
                this.floors = [];
                let operation = '';
                if(this.fields.report_type == 'cutting_daily_production')
                {
                    operation = 1;
                }else if(this.fields.report_type == 'sewing_line_wise')
                {
                    operation = 2;
                }else if(this.fields.report_type == 'finishing_line_wise')
                {
                    operation = 3;
                }else if(this.fields.report_type == 'wash_send_receive')
                {
                    operation = 9;
                }
                if (unit_id !== null) {
                    axios
                        .get("/production-tracking/date-wise-floors?unit_id=" + unit_id + "&production_date=" + production_date+"&operation="+operation)
                        .then((response) => {
                            this.floors = response.data;
                            this.fields.floor_id = '';
                            // if(this.floors.length == 0)
                            // {
                            //     $.notify("Floor Data Empty", "error");
                            // }

                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }
            }

            if(this.fields.report_type !== 'day_wise_cut_to_ship'){
                let unit_id = this.fields.unit_id;
                let production_date = this.fields.production_date;
                this.floors = [];
                let operation = '';
                if(this.fields.report_type == 'cutting_daily_production')
                {
                    operation = 1;
                }else if(this.fields.report_type == 'sewing_line_wise')
                {
                    operation = 2;
                }else if(this.fields.report_type == 'finishing_line_wise')
                {
                    operation = 3;
                }else if(this.fields.report_type == 'wash_send_receive')
                {
                    operation = 9;
                }
                if (unit_id !== null) {
                    axios
                        .get("/production-tracking/date-wise-floors?unit_id=" + unit_id + "&production_date=" + production_date+"&operation="+operation)
                        .then((response) => {
                            this.floors = response.data;
                            this.fields.floor_id = '';
                            // if(this.floors.length == 0)
                            // {
                            //     $.notify("Floor Data Empty", "error");
                            // }

                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }
            }

        },

        getFloorsData() {
            if (this.fields.unit_id) {
                this.getFloors();
            }
        },
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onGSLOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.os_order_list = [];
                    axios.get(`/production/gsl-order-list?search_text=${search}`)
                        .then((response) => {
                            this.os_order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        getStylePo() {

            let unit_id = this.fields.unit_id;
            let production_date = this.fields.production_date;
            let floor_id = this.fields.floor_id;

            this.styleList = [];
            this.poList = [];


            if (unit_id !== null) {
                axios
                    .get("/production-tracking/get-style-po-list?unit_id=" + unit_id + "&production_date=" + production_date+ "&floor_id=" +floor_id+"")
                    .then((response) => {

                        console.log(response.data);

                        this.styleList = response.data.styles;
                        this.poList = response.data.po_list;

                        if(this.styleList.length == 0)
                        {
                            $.notify("Style Data Empty", "error");
                        }

                        if(this.poList.length == 0)
                        {
                            $.notify("PO Data Empty", "error");
                        }

                    })
                    .catch((err) => {
                        console.error(err);
                    });
            }
        },
        excelDownload(type) {
            var myBlob =  new Blob( [$("#excelArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.fields.report_type+"-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        onChangeShipment(){
            // console.log(this.fields.shipment_flag)
            this.dateSection = this.fields.shipment_flag?true:false;
            this.productionDateSection = this.fields.shipment_flag?false:true;
        }
    },

    mounted() {

        // if(this.fields.report_type !== 'cut_to_ship')
        // {
            this.fields.production_date = this.attributes.current_date;
            // this.filter();
            this.filterSection = true;
        // }
        // this.fields.month = this.attributes.current_month;
        // if (this.attributes.input.report_type !== undefined && this.attributes.input.report_type !== "") {
        //     this.fields.report_type = this.attributes.input.report_type;
        // } else {
        //     this.fields.report_type = this.getType[0]["value"];
        // }
        // if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped']).includes(this.fields.report_type))
        // {
        //     this.fields.date_type = this.attributes.input.date_type ? this.attributes.input.date_type : 1;
        //     this.fields.from_date = this.attributes.input.from_date ? this.attributes.input.from_date : this.attributes.from_date;
        //     this.fields.to_date   = this.attributes.input.to_date ? this.attributes.input.to_date : this.attributes.to_date;
        // }

        this.mobileStylings();

        const hash = window.location.hash;
        // console.log(hash)
        if (!hash) return;

        // console.log(hash);
        if (hash) {
            let targetTab = hash.replace('#tab_', '')
            // console.log(targetTab)
            this.reportChange(targetTab);

            this.fields.report_type = targetTab;

            const tabEl = document.querySelector(`a[href='${hash}']`);
            if (tabEl) {
                // Use Bootstrap's tab API
                $(tabEl).tab('show');
            } else {
                console.warn('No matching tab found for', hash);
            }
        }

        let action = false;
        let params = window.location.search.replace("?", "").split("&").map(i => i.split("="));
        
        if (params.length > 0) {
            params.map(item => {
                if (item[0] == 'from_date') {
                    this.fields.from_delivery_date = item[1]
                }
                else if (item[0] == 'to_date') {
                    this.fields.to_delivery_date = item[1]
                } else {
                    this.fields[item[0]] = item[1]
                }
            });

            action = true;
        }
        
        if (action) {
            this.$nextTick(() => {
                this.filter();
            });
        }
        
    },
};
</script>
<style scoped>
body {
    font-family: Poppins, sans-serif;
        }
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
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
#pills-tab li{
    min-width: 220px;
}
#pills-tab li a{
    text-align: center;
}
#cutting-report table{
    font-size: 10px !important;
}
.sticky-header{
    position: sticky;
    top: 0;
}
.filter-div{
    position: fixed;
    top: 80px;
    right: 0px;
    width: 30px;
    height: 30px;
    background: #2fa360;
    box-shadow: 0 0px 1px rgba(0, 0, 0, 0.5);
    text-align: center;
    padding-top: 0px;
    box-sizing: border-box;
    font-size: 18px;
    color: white;
    border-radius: 3px;
    z-index: 9999;
}

@media (max-width: 768px) {
    .filter-items-mobile {
        all: unset;
    }

    .filter-items-mobile .col .custom-btn-mobile{
        min-width: 100%;
    }
}
</style>
