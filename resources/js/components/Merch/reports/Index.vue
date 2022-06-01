<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-9 report-top-section">
                        <!-- Start :: Unit Select Box -->
                        <div
                            class="row"
                            v-if="
                                fields.report_type !== 'po_cutting_sheet' &&
                                fields.report_type !== 'capacity_utilization' &&
                                fields.report_type !== 'load_vs_capacity'
                            "
                        >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    :class="
                                        fields.unit.length > 0
                                            ? 'btn-outline-success'
                                            : 'btn-outline-primary'
                                    "
                                    @click="openNav('unit', 'click')"
                                    @mouseover="openNav('unit', 'mouseover')"
                                    @mouseleave="openNav('unit', 'mouseleave')"
                                >
                                    Unit
                                </button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                    <div
                                        class="row"
                                        v-if="showAttributes.unit.show"
                                    >
                                        <div
                                            class="col p-0 pr-1"
                                            v-for="(
                                                unit, key
                                            ) in attributes.unitList"
                                            :key="key"
                                        >
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check text-left"
                                            >
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input bg-primary unit"
                                                    :id="'unit-' + key"
                                                    v-model="fields.unit"
                                                    :value="
                                                        fields.report_type ==
                                                            'load_vs_capacity' ||
                                                        fields.report_type ==
                                                            'production_status' ||
                                                        fields.report_type ==
                                                            'order_details' ||
                                                        fields.report_type ==
                                                            'order_po_details' ||
                                                        fields.report_type ==
                                                            'shipment_schedule'
                                                            ? unit
                                                            : key
                                                    "
                                                />
                                                <label
                                                    class="custom-control-label"
                                                    :for="'unit-' + key"
                                                >
                                                    <p>{{ unit }}</p></label
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Unit Select Box -->

                        <!-- Start :: Buyer Select Box -->
                        <div
                            class="row pt-4"
                            v-if="
                                fields.report_type !== 'capacity_utilization' &&
                                fields.report_type !== 'load_vs_capacity'
                            "
                        >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('buyer', 'click')"
                                    @mouseover="openNav('buyer', 'mouseover')"
                                    @mouseleave="openNav('buyer', 'mouseleave')"
                                >
                                    Buyer
                                </button>
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div
                                            id="departShow"
                                            class="sidepanel z-index-3 w-100"
                                            v-if="showAttributes.buyer.show"
                                        >
                                            <div
                                                class="form-group has-float-label select-search-group"
                                            >
                                                <v-select
                                                    v-model="fields.buyer"
                                                    multiple
                                                    :options="attributes.buyers"
                                                    label="b_name"
                                                    :reduce="
                                                        (buyer) => buyer.b_id
                                                    "
                                                    placeholder="Choose Buyer..."
                                                ></v-select>
                                                <label for="buyer">Buyer</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Buyer Select Box -->
                    </div>

                    <!-- Left Side End:: Search Input Fileds -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-3">
                        <!-- Start :: Report Type Select Box -->
                        <div
                            v-if="attributes.lastSegment === 'builder'"
                            class="form-group has-float-label select-search-group capitalize"
                        >
                            <v-select
                                v-model="fields.report_type"
                                :options="getType"
                                label="key"
                                :reduce="(report_type) => report_type.value"
                                placeholder="Choose report type..."
                                @input="reportChange"
                            >
                            </v-select>
                            <label for="report_type">Report Type </label>
                        </div>
                        <!-- End :: Report Type Select Box -->

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />

                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'load_vs_capacity'"
                            >
                                <v-select
                                    v-model="fields.LvCunit"
                                    :options="['MBM', 'CEIL', 'AQL']"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <!-- <select
                                    name="unit"
                                    id="unit"
                                    class="form-control"
                                >
                                    <option disabled="" selected="" value="">
                                        Select Unit
                                    </option>
                                    <option value="MBM">MBM</option>
                                    <option value="CEIL">CEIL</option>
                                    <option value="AQL">AQL</option>
                                </select> -->
                                <label for="unit"> Unit </label>
                            </div>


                            <!-- Start :: TNA Buyer Select Box -->
                            <div class="form-group has-float-label select-search-group capitalize required" v-if="fields.report_type === 'tna'">
                                <v-select v-model="fields.tna_buyer" :options="attributes.buyers"
                                    label="b_name" :reduce="(buyer) => buyer.b_id"
                                    placeholder="Choose Buyer..."  @input="getStyleOrderTemplateData"></v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                            <template v-if="fields.report_type === 'tna'">
                            <div class="form-group has-float-label select-search-group required"
                                v-if="fields.tna_buyer">
                                <v-select v-model="fields.tna_type" :options="['Style', 'Order']"
                                    placeholder="Choose Type..." @input="getStyleOrderTemplateData"></v-select>
                                <label for="type">TNA Type</label>
                            </div>
                            <div class="form-group has-float-label select-search-group capitalize" v-if="fields.tna_type == 'Style' || fields.tna_type == 'Style & Order'">
                                <v-select v-model="fields.tna_style" :options="tna_styles"
                                    label="stl_no" :reduce="(style) => style.stl_id"
                                    placeholder="Choose Style..." @input="getStyleWiseOrderData"></v-select>
                                <label for="tna_stl_id">Style</label>
                            </div>
                            
                            <div class="form-group has-float-label select-search-group capitalize" v-if="fields.tna_type == 'Order' || fields.tna_type == 'Style & Order'">
                                <v-select v-model="fields.tna_order" :options="tna_orders"
                                    label="order_code" :reduce="(order) => order.order_id"
                                    placeholder="Choose Order..."></v-select>
                                <label for="tna_order_id">Order</label>
                            </div>
                            <div class="form-group has-float-label select-search-group capitalize required" v-if="fields.tna_type == 'Order' || fields.tna_type == 'Style' || fields.tna_type == 'Style & Order'">
                                <v-select v-model="fields.tna_template" :options="tna_templates"
                                    label="tna_temp_name" :reduce="(template) => template.id"
                                    placeholder="Choose Template..."></v-select>
                                <label for="tna_template_id">Template</label>
                            </div>
                            </template>
                            <!-- End :: TNA Buyer Select Box -->

                            <!-- Start :: Style Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="styleSection"
                            >
                                <v-select
                                    v-model="fields.style"
                                    :options="attributes.styles"
                                    label="stl_no"
                                    :reduce="(style) => style.stl_id"
                                    placeholder="Choose Style..."
                                ></v-select>
                                <label for="style">Style</label>
                            </div>
                            <!-- End :: Style Select Box -->

                            <!-- Start :: Order Delivery Date -->
                            <div
                                v-if="fields.report_type === 'po_cutting_sheet'"
                                class="form-group has-float-label"
                            >
                                <input
                                    type="date"
                                    v-model="fields.delivery_date"
                                    class="report_date datepicker form-control"
                                    id="delivery_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="delivery_date">Delivery Date</label>
                            </div>
                            <!-- End :: Order Delivery Date -->

                            <!-- Start :: Brand Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="brandSection"
                            >
                                <v-select
                                    v-model="fields.brand"
                                    multiple
                                    :options="attributes.brands"
                                    label="br_name"
                                    :reduce="(brand) => brand.br_id"
                                    placeholder="Choose Brand..."
                                ></v-select>
                                <label for="brand">Brand</label>
                            </div>
                            <!-- End :: Brand Select Box -->

                            <!-- Start :: PO Number Input Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="poSection"
                            >
                                <input
                                    type="po_no"
                                    id="po_no"
                                    v-model="fields.po_no"
                                    placeholder="Enter po_no"
                                    required="required"
                                    autocomplete="off"
                                    class="po_no form-control"
                                />
                                <label for="po_no">PO No.</label>
                            </div>
                            <!-- End :: PO Number Input Box -->

                            <div class="month_section" v-if="monthSection">
                                <div class="form-inline mb-3 mt-10">
                                    <div
                                        class="custom-control custom-radio custom-control-inline"
                                        v-if="
                                            fields.report_type !=
                                            'shipment_schedule'
                                        "
                                    >
                                        <input
                                            type="radio"
                                            id="form-year"
                                            class="date_type custom-control-input"
                                            v-model="fields.date_type"
                                            value="year"
                                            checked
                                        />
                                        <label
                                            class="custom-control-label cursor-pointer"
                                            for="form-year"
                                        >
                                            Year
                                        </label>
                                    </div>
                                    <div
                                        class="custom-control custom-radio custom-control-inline"
                                    >
                                        <input
                                            type="radio"
                                            id="form-month"
                                            class="date_type custom-control-input"
                                            v-model="fields.date_type"
                                            value="month"
                                        />
                                        <label
                                            class="custom-control-label cursor-pointer"
                                            for="form-month"
                                        >
                                            Month
                                        </label>
                                    </div>
                                    <div
                                        class="custom-control custom-radio custom-control-inline"
                                        v-if="
                                            fields.report_type !=
                                            'order_details'
                                        "
                                    >
                                        <input
                                            type="radio"
                                            id="form-range"
                                            class="date_type custom-control-input"
                                            v-model="fields.date_type"
                                            value="range"
                                        />
                                        <label
                                            class="custom-control-label cursor-pointer"
                                            for="form-range"
                                        >
                                            Range
                                        </label>
                                    </div>
                                </div>
                                <div
                                    class="form-group has-float-label select-search-group"
                                    v-if="
                                        fields.date_type === 'year' &&
                                        fields.report_type !=
                                            'shipment_schedule'
                                    "
                                >
                                    <input
                                        type="year"
                                        id="year"
                                        v-model="fields.year"
                                        placeholder="Enter year"
                                        required="required"
                                        autocomplete="off"
                                        class="report_date year form-control"
                                    />
                                    <label for="year">Year</label>
                                </div>
                                <div
                                    class="form-group has-float-label"
                                    v-else-if="fields.date_type === 'month'"
                                >
                                    <input
                                        type="month"
                                        id="month"
                                        v-model="fields.year_month"
                                        required="required"
                                        autocomplete="off"
                                        class="report_date month form-control"
                                    />
                                    <label for="month">Month</label>
                                </div>
                                <div class="row" id="range-form" v-else>
                                    <div class="col">
                                        <div
                                            class="form-group has-float-label has-required"
                                        >
                                            <input
                                                type="date"
                                                v-model="fields.from_date"
                                                class="report_date datepicker form-control"
                                                id="from_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="from_date"
                                                >From Date</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div
                                            class="form-group has-float-label has-required"
                                        >
                                            <input
                                                type="date"
                                                v-model="fields.to_date"
                                                class="report_date datepicker form-control"
                                                id="to_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="to_date">To Date</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Start :: Year Input Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="yearSection"
                            >
                                <input
                                    type="year"
                                    id="year"
                                    v-model="fields.year"
                                    placeholder="Enter year"
                                    required="required"
                                    autocomplete="off"
                                    class="report_date year form-control"
                                />
                                <label for="year">Year</label>
                            </div>
                            <!-- End :: Year Input Box -->

                            <!-- Start :: Ex Factory Date Input Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="exFactoryDateSection"
                            >
                                <input
                                    type="date"
                                    v-model="fields.ex_factory_date"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="ex_factory_date"
                                    >Ex Factory Date</label
                                >
                            </div>
                            <!-- End :: Ex Factory Date Input Box -->

                            <div
                                class="column_section"
                                v-if="
                                    columnSection &&
                                    fields.report_type !== 'po_cutting_sheet' &&
                                    fields.report_type !==
                                        'capacity_utilization' &&
                                    fields.report_type !== 'load_vs_capacity'
                                "
                            >
                                <hr class="mt-2" />
                                <v-expansion-panels>
                                    <v-expansion-panel>
                                        <v-expansion-panel-header
                                            >Available
                                            Column</v-expansion-panel-header
                                        >
                                        <v-expansion-panel-content>
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check pl-5"
                                                v-for="column in availableColumn"
                                                :key="column.sl"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="fields.columns"
                                                    :value="column"
                                                    :id="'top-' + column.sl"
                                                    checked="checked"
                                                    class="custom-control-input bg-primary sta"
                                                />
                                                <label
                                                    :for="'top-' + column.sl"
                                                    class="custom-control-label capitalize"
                                                    v-html="columnName(column)"
                                                ></label>
                                            </div>
                                        </v-expansion-panel-content>
                                    </v-expansion-panel>
                                </v-expansion-panels>
                            </div>
                            <!-- <div class="column_section" v-if="columnSection">
                                <div class="form-group mb-2">
                                    <label for="" class="m-0 fwb"><h5>Available Column </h5></label>
                                    <hr class="mt-2">
                                    <div :class="fields.report_type === 'attendance'?'scolumn_section_content':'column_section_content'" id="column-section">
                                        <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column in availableColumn" :key="column.sl">
                                            <input type="checkbox" v-model="fields.columns" :value="column" :id="'top-'+column.sl" checked="checked" class="custom-control-input bg-primary sta">
                                            <label :for="'top-'+column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <!-- End :: Available Columns Checkbox -->
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group text-center pull-right">
                            <button
                                type="button"
                                class="btn btn-success"
                                @click="filter()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
            ></router-view>
        </div>
    </div>
</template>
<script>
import VueRouter from "vue-router";
import Report from "./Report";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "?:report_type",
            name: "filterReport",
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
    name: "Report",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: false,
            monthSection: false,
            yearSection: true,
            styleSection: false,
            brandSection: false,
            exFactoryDateSection: false,
            columnSection: true,
            poSection: false,
            showAttributes: {
                unit: { show: false },
                buyer: { show: false },
            },
            fields: {
                report_type: "style_details",
                unit: [],
                year: "",
                year_month: "",
                buyer: [],
                style: "",
                brand: [],
                ex_factory_date: "",
                from_date: "",
                delivery_date: "",
                to_date: "",
                po_no: "",
                date_type: "year",
                columns: [
                    { sl: 1, name: "buyer" },
                    { sl: 2, name: "style" },
                    { sl: 3, name: "brand" },
                    { sl: 4, name: "product_type" },
                    { sl: 5, name: "garment_type" },
                    { sl: 6, name: "season" },
                    { sl: 7, name: "smv" },
                    { sl: 8, name: "year" },
                    { sl: 9, name: "gender" },
                ],
            },
            availableColumn: [
                { sl: 1, name: "buyer" },
                { sl: 2, name: "style" },
                { sl: 3, name: "brand" },
                { sl: 4, name: "product_type" },
                { sl: 5, name: "garment_type" },
                { sl: 6, name: "season" },
                { sl: 7, name: "smv" },
                { sl: 8, name: "year" },
                { sl: 9, name: "gender" },
                // {'sl':1,'name':'month_year'},
                // {'sl':2,'name':'reserve_planed'},
                // {'sl':3,'name':'grand_total_qty'},
                // {'sl':4,'name':'total_capacity'},
                // {'sl':5,'name':'total_utilised'},
                // {'sl':6,'name':'total_sah'},
                // {'sl':7,'name':'order_no'},
                // {'sl':8,'name':'file_no'},
                // {'sl':9,'name':'buyer'},
                // {'sl':10,'name':'style'},
                // {'sl':11,'name':'style_ref_2'},
                // {'sl':12,'name':'brand'},
                // {'sl':13,'name':'month'},
                // {'sl':14,'name':'year'},
                // {'sl':15,'name':'season'},
                // {'sl':16,'name':'order_quantity'},
                // {'sl':17,'name':'pcd_date'},
                // {'sl':18,'name':'ex_factory_date'},
                // {'sl':19,'name':'smv'},
                // {'sl':20,'name':'sah'},
                // {'sl':21,'name':'cm'},
                // {'sl':22,'name':'wash_cm'},
                // {'sl':23,'name':'total_fob'},
                // {'sl':24,'name':'po_no'},
                // {'sl':25,'name':'po_quantity'},
                // {'sl':26,'name':'po_color'},
                // {'sl':27,'name':'po_ex_factory_date'},
                // {'sl':28,'name':'total_po'},
                // {'sl':29,'name':'product_type'},
                // {'sl':30,'name':'garment_type'},
                // {'sl':31,'name':'gender'},
                // {'sl':32,'name':'style_description'},
                // {'sl':33,'name':'total_cutting'},
                // {'sl':34,'name':'total_sewing'},
                // {'sl':35,'name':'total_wash_send'},
                // {'sl':36,'name':'total_wash_receive'},
                // {'sl':37,'name':'total_finishing'},
                // {'sl':38,'name':'total_packing'},
                // {'sl':39,'name':'total_ship'}
            ],
            reportWiseColumn: [],
            getType: [
                { key: "Style Details", value: "style_details" },
                { key: "Production Status", value: "production_status" },
                { key: "Order Details", value: "order_details" },
                { key: "Order PO Details", value: "order_po_details" },
                { key: "Shipment Schedule", value: "shipment_schedule" },
                { key: "PO Cutting Sheet", value: "po_cutting_sheet" },
                { key: "Capacity Utilization", value: "capacity_utilization" },
                { key: "Load Vs Capacity", value: "load_vs_capacity" },
            ],
        };
    },
    props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
    },
    methods: {
        //On Click, Mouse Over and Mouse Leave Show Hide Search Input Fields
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
        //Available Columns Name Replace Specila Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            let data = $.param(this.fields);
            this.$router.push({
                name: "filterReport",
                params: { report_type: data },
            });
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            let type = this.fields.report_type;
            this.monthSection = false;
            this.yearSection = false;
            this.styleSection = false;
            this.brandSection = false;
            this.exFactoryDateSection = false;
            this.poSection = false;
            if (type === "load_vs_capacity") {
                this.yearSection = true;
            } else if (type === "capacity_utilization") {
                this.fields.columns = [];
            } else if (type === "style_details") {
                this.styleSection = true;
                this.brandSection = true;
                this.fields.columns = [
                    { sl: 1, name: "buyer" },
                    { sl: 2, name: "style" },
                    { sl: 3, name: "brand" },
                    { sl: 4, name: "product_type" },
                    { sl: 5, name: "garment_type" },
                    { sl: 6, name: "season" },
                    { sl: 7, name: "cm" },
                    { sl: 8, name: "wsh" },
                    { sl: 9, name: "fob" },
                    { sl: 10, name: "smv" },
                    { sl: 11, name: "year" },
                    { sl: 12, name: "gender" },
                ];
            } else if (type === "production_status") {
                this.monthSection = true;
                this.styleSection = true;
                this.fields.columns = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "month" },
                    { sl: 3, name: "year" },
                    { sl: 4, name: "order_no" },
                    { sl: 5, name: "buyer" },
                    { sl: 6, name: "style" },
                    { sl: 7, name: "style_description" },
                    { sl: 8, name: "po_no" },
                    { sl: 9, name: "ex_factory_date" },
                    { sl: 10, name: "po_quantity" },
                    { sl: 11, name: "total_cutting" },
                    { sl: 12, name: "total_sewing" },
                    { sl: 13, name: "total_wash_send" },
                    { sl: 14, name: "total_wash_receive" },
                    { sl: 15, name: "total_finishing" },
                    { sl: 16, name: "total_packing" },
                    { sl: 17, name: "total_ship" },
                ];
            } else if (type === "order_details") {
                this.monthSection = true;
                this.styleSection = true;
                this.brandSection = true;
                this.exFactoryDateSection = true;
                this.fields.columns = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "file_no" },
                    { sl: 4, name: "month" },
                    { sl: 5, name: "year" },
                    { sl: 6, name: "buyer" },
                    { sl: 7, name: "brand" },
                    { sl: 8, name: "style" },
                    { sl: 9, name: "season" },
                    { sl: 10, name: "order_qty" },
                    { sl: 11, name: "pcd_date" },
                    { sl: 12, name: "ex_factory_date" },
                    { sl: 13, name: "smv" },
                    { sl: 14, name: "cm" },
                    { sl: 15, name: "wash_cm" },
                    { sl: 16, name: "total_fob" },
                    { sl: 17, name: "sah" },
                ];
            } else if (type === "order_po_details") {
                this.monthSection = true;
                this.styleSection = true;
                this.brandSection = true;
                this.exFactoryDateSection = true;
                this.fields.columns = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "file_no" },
                    { sl: 4, name: "month" },
                    { sl: 5, name: "year" },
                    { sl: 6, name: "buyer" },
                    { sl: 7, name: "brand" },
                    { sl: 8, name: "style" },
                    { sl: 9, name: "style_ref_2" },
                    { sl: 10, name: "season" },
                    { sl: 11, name: "order_qty" },
                    { sl: 12, name: "ex_factory_date" },
                    { sl: 13, name: "pcd_date" },
                    { sl: 14, name: "cm" },
                    { sl: 15, name: "wash_cm" },
                    { sl: 16, name: "total_fob" },
                    { sl: 17, name: "po_no" },
                    { sl: 18, name: "po_color" },
                    { sl: 19, name: "po_ex_factory_date" },
                    { sl: 20, name: "po_quantity" },
                    { sl: 21, name: "total_po" },
                ];
            } else if (type === "shipment_schedule") {
                this.monthSection = true;
                this.fields.date_type = "month";
                this.fields.columns = [
                    // {'sl':1,'name':'unit'},
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "buyer" },
                    { sl: 4, name: "buyer_style" },
                    { sl: 5, name: "po_no" },
                    { sl: 6, name: "country" },
                    { sl: 7, name: "po_qty" },
                    { sl: 8, name: "color_name" },
                    { sl: 9, name: "color_qty" },
                    { sl: 10, name: "final_inspection_date" },
                    { sl: 11, name: "tod" },
                    { sl: 12, name: "cm" },
                    { sl: 13, name: "wsh" },
                    { sl: 14, name: "fob" },
                    { sl: 15, name: "smv" },
                ];
                this.availableColumn = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "buyer" },
                    { sl: 4, name: "buyer_style" },
                    { sl: 5, name: "po_no" },
                    { sl: 6, name: "country" },
                    { sl: 7, name: "po_qty" },
                    { sl: 8, name: "color_name" },
                    { sl: 9, name: "color_qty" },
                    { sl: 10, name: "final_inspection_date" },
                    { sl: 11, name: "tod" },
                    { sl: 12, name: "cm" },
                    { sl: 13, name: "wsh" },
                    { sl: 14, name: "fob" },
                    { sl: 15, name: "smv" },
                ];
            } else if (type === "po_cutting_sheet") {
                this.styleSection = true;
                this.poSection = true;
            }
            if (type !== "shipment_schedule") {
                this.availableColumn = this.fields.columns;
            }
        },
    },
    mounted() {
        // this.fields.year = this.attributes.year;
        this.fields.year_month = this.attributes.yearMonth;
        // this.fields.ex_factory_date = this.attributes.date;
        if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.fields.report_type = this.attributes.input.report_type;
            this.reportChange();
            // this.filter();
            // console.log(this.fields);
        }
    },
};
</script>
<style scoped>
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
.form-control {
    height: 28px;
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
    margin-bottom: 20px;
}
</style>
