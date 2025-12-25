<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-8 report-top-section">
                        <!-- Start :: Unit Select Box -->
                        <div class="row">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p btn-outline-primary" :class="fields.unit.length > 0
                                        ? 'btn-outline-success'
                                        : 'btn-outline-primary'
                                    " @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')"
                                    @mouseleave="openNav('unit', 'mouseleave')">
                                    Unit
                                </button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                    <div class="row" style="padding-left: 15px" v-if="showAttributes.unit.show">
                                        <div class="col p-0 pr-1" v-for="(
                                                unit, key
                                            ) in attributes.unitList" :key="key">
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                                <input type="checkbox" class="custom-control-input bg-primary unit"
                                                    :id="'unit-' + key" v-model="fields.unit" :value="key" />
                                                <label class="custom-control-label" :for="'unit-' + key">
                                                    <p>{{ unit }}</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Unit Select Box -->
                    </div>

                    <!-- Left Side End:: Search Input Fields -->
                    <div class="col-sm-4">
                        <div v-if="attributes.lastSegment === 'builder'"
                            class="form-group has-float-label select-search-group capitalize">
                            <v-select v-model="fields.report_type" :options="getType" label="key"
                                :reduce="(report_type) => report_type.value" placeholder="Choose report type..."
                                @input="reportChange">
                            </v-select>
                            <label for="report_type">Report Type </label>
                        </div>
                        <!-- Start :: PO Number Input Box -->
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select 
                                @search="searchPoNumbers"
                                v-model="selectedPo" 
                                :options="poList" 
                                label="reference_no" 
                                multiple 
                                placeholder="Choose PO..." 
                                @input="handlePoChange"
                            ></v-select>
                            <label for="po_id">PO/IJO No.</label>
                        </div>
                        <!-- End :: PO Number Input Box -->
                         <!-- Start :: PO Number Input Box -->
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select v-model="fields.product_id" :options="shortProductList" label="shortLabel"
                                placeholder="Choose Product..." @search="searchProducts"
                                :reduce="rows => rows"></v-select>
                            <label for="product_id">Product</label>
                        </div>
                        <!-- End :: PO Number Input Box -->
                         <!-- Start :: PO Number Input Box -->
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select 
                                v-model="fields.gate_in" 
                                :options="gateInList" 
                                label="reference_no"
                                placeholder="Choose Gate In..." 
                                @search="searchGateIn"
                                :reduce="item => item"
                            ></v-select>
                            <label for="gate_in">Gate In</label>
                        </div>
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select 
                                v-model="fields.bill_id"
                                :options="billList" 
                                label="bill_no"
                                placeholder="Choose Bill..." 
                                @search="searchBills"
                                :reduce="item => item"
                            ></v-select>
                            <label for="bill_id">Bill</label>
                        </div>
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select 
                                v-model="fields.supplier_id"
                                :options="supplierList" 
                                label="name"
                                placeholder="Choose supplier..." 
                                @search="searchSuppliers"
                                :reduce="item => item"
                            ></v-select>
                            <label for="supplier_id">Supplier</label>
                        </div>
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select 
                                v-model="fields.local_supplier_id"
                                :options="localSupplierList" 
                                label="name"
                                placeholder="Choose local supplier..." 
                                @search="searchLocalSuppliers"
                                :reduce="item => item"
                            ></v-select>
                            <label for="local_supplier_id">Local Supplier</label>
                        </div>
                        <div class="form-group m-0 has-float-label select-search-group mb-3">
                            <v-select 
                                v-model="fields.user_id"
                                :options="userList" 
                                label="label"
                                placeholder="Choose User..." 
                                @search="searchUsers"
                                :reduce="item => item"
                            ></v-select>
                            <label for="user_id">User</label>
                        </div>
                        <!-- End :: PO Number Input Box -->
                        <!-- <div
                            class="form-group has-float-label select-search-group capitalize"
                        >
                            <v-select
                                v-model="fields.summary_type"
                                :options="getSummaryType"
                                label="key"
                                :reduce="(summary_type) => summary_type.value"
                                placeholder="Choose summary type..."
                            >
                            </v-select>
                            <label for="report_type">Summary Type </label>
                        </div> -->
                        <div>
                            <div class="row" id="range-form">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.from_date" @change="setFromDate"
                                            class="report_date form-control" id="from_date" placeholder="Y-m-d"
                                            autocomplete="off" />
                                        <label for="from_date">From Date</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.to_date" @change="setToDate"
                                            class="report_date form-control" id="to_date" placeholder="Y-m-d"
                                            autocomplete="off" />
                                        <label for="to_date">To Date</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="filter()">
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view :key="$route.path" :attributes="attributes" :fields="fields" v-if="reportShow">
            </router-view>
        </div>
    </div>
</template>
<script>
import VueRouter from "vue-router";
import Report from "./Report";
import PurchaseTrackingReport from "./PurchaseTrackingReport";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "?:report_type",
            name: "filterReport",
            component: Report,
            props: true,
        },
        {
            path: "?:report_type",
            name: "purchaseTrackingReport",
            component: PurchaseTrackingReport,
            props: true,
        }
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
            reportShow: true,
            monthSection: false,
            yearSection: true,
            buyerSection: false,
            styleSection: false,
            orderSection: false,
            multipleOrderSection: false,
            brandSection: false,
            prodTypeSection: false,
            productTypeSection: false,
            garmentTypeSection: false,
            exFactoryDateSection: false,
            columnSection: true,
            poSection: false,
            showAttributes: {
                unit: { show: false },
            },
            fields: {
                report_type: "grn_summary",
                unit: [],
                year: "",
                po_id: [],
                product_id: "",
                gate_in: "",
                bill_id: "",
                supplier_id: "",
                local_supplier_id: "",
                year_month: "",
                from_date: "",
                to_date: "",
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
            export_dates_checked: [],
            export_search_dates: [
                { key: 'Invoice Date', value: 'invoice_date' },
                { key: 'Ex Factory Date', value: 'ex_factory_date' },
                { key: 'Vsl Sail', value: 'vessel_sail' },
                { key: 'RDT', value: 'rdt' }
            ],
            reportWiseColumn: [],
            getType: [
                { key: "GRN Summary", value: "grn_summary" },
                { key: "Purchase Tracking Report", value: "purchase_tracking_report" },
            ],
            getSummaryType: [
                { key: "Gate In", value: "gate_in" },
                { key: "GRN", value: "grn" },
            ],
            poList: [],
            selectedPo: [],
            selectedPoIds: [],
            productList: [],
            gateInList: [],
            billList: [],
            userList: [],
            supplierList: [],
            localSupplierList: [],
        };
    },
    props: ["attributes"],
    router,
    created() { },
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        shortProductList() {
            return this.productList.map(product => {
                return {
                    ...product,
                    shortLabel: product.label.length > 65 ? product.label.substring(0, 65) + '...' : product.label,
                };
            });
        },
    },
    methods: {
        handlePoChange(value) {
            this.selectedPoIds = value.map(po => po.id);
        },
        searchGateIn(value) {
            if (value.length > 2 && this.fields.po_id.length == 0) {
                this.gateInList = [];
                axios
                    .get('/pms/reports-gate-in', { params: { gate_in: value } })
                    .then(response => {
                        this.gateInList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching gate in data:', error);
                    });
            }
        },
        searchProducts(product) {
            if (product.length > 2 && this.fields.po_id.length == 0) {
                this.productList = [];
                axios
                    .get('/pms/reports-product', { params: { product: product } })
                    .then(response => {
                        this.productList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching products:', error);
                    });
            }
        },
        searchPoNumbers(search) {
            if (search.length > 2) {
                this.poList = [];
                axios
                    .get('/pms/reports-po', { params: { query: search } })
                    .then(response => {
                        this.poList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching PO numbers:', error);
                    });
            }
        },
        searchBills(search) {
            if (search.length > 2) {
                this.billList = [];
                axios
                    .get('/pms/reports-bill', { params: { query: search } })
                    .then(response => {
                        this.billList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching bill:', error);
                    });
            }
        },
        searchSuppliers(search) {
            if (search.length > 2) {
                this.supplierList = [];
                axios
                    .get('/pms/reports-supplier', { params: { query: search } })
                    .then(response => {
                        this.supplierList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching bill:', error);
                    });
            }
        },
        searchLocalSuppliers(search) {
            if (search.length > 2) {
                this.localSupplierList = [];
                axios
                    .get('/pms/reports-local-supplier', { params: { query: search } })
                    .then(response => {
                        this.localSupplierList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching bill:', error);
                    });
            }
        },
        searchUsers(search) {
            if (search.length > 2) {
                this.userList = [];
                axios
                    .get('/pms/reports-user', { params: { query: search } })
                    .then(response => {
                        this.userList = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching bill:', error);
                    });
            }
        },

        setExportSearchDates() {
            this.fields.export_search_dates = [];
            Object.values(this.export_dates_checked).forEach((item) => {
                let date = this.export_search_dates.filter((date) => {
                    return (date.value === item);
                })[0];
                let from_date_key = 'From ' + date.key;
                let to_date_key = 'To ' + date.key;
                this.fields.export_search_dates.push({ search_key: date.value, from_key: from_date_key, to_key: to_date_key, from_value: '', to_value: '' });
            });
        },
        setExportFromDate(i) {
            if (this.fields.export_search_dates[i].from_value) {
                this.fields.export_search_dates[i].to_value = this.fields.export_search_dates[i].from_value;
            }
        },
        setExportToDate(i) {
            if (this.fields.export_search_dates[i].from_value && this.fields.export_search_dates[i].to_value) {
                if (
                    Date.parse(this.fields.export_search_dates[i].to_value) <
                    Date.parse(this.fields.export_search_dates[i].from_value)
                ) {
                    $.notify(`${fields.export_search_dates[i].to_key} must be greater than or equal ${fields.export_search_dates[i].from_key}`, "error");
                }
            }
        },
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
        //Available Columns Name Replace Special Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        getDependentData(type) {
            if (type === "buyer") {
                // this.brands = [];
                this.styles = [];
                this.orders = [];
            }
            if (type === "brand") {
                this.styles = [];
                this.orders = [];
            }
            if (type === "product_type") {
                this.styles = [];
                this.garment_types = [];
            }
            if (type === "garment_type") {
                this.styles = [];
            }
            if (type === "style") {
                this.orders = [];
            }
            axios
                .post("/pms/reports/builder/get_dependent_data", {
                    buyer: this.fields.buyer,
                    brand: this.fields.brand,
                    product_type: this.fields.product_type,
                    garment_type: this.fields.garment_type,
                    style: this.fields.style,
                    type: type,
                    report_type: this.fields.report_type,
                })
                .then((response) => {
                    if (type === "buyer") {
                        this.brands = response.data.brands;
                        this.styles = response.data.styles;
                        this.orders = response.data.orders;
                    }
                    if (type === "brand") {
                        this.styles = response.data.styles;
                        this.orders = response.data.orders;
                    }
                    if (type === "product_type") {
                        this.garment_types = response.data.garment_types;
                        this.styles = response.data.styles;
                    }
                    if (type === "garment_type") {
                        this.styles = response.data.styles;
                    }
                    if (type === "style") {
                        this.orders = response.data.orders;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        filter() {
            this.fields.selectedPoIds = this.selectedPoIds;
            let data = $.param(this.fields);
            if (this.fields.report_type === "grn_summary") {
                this.reportShow = true;
                this.$router.push({
                    name: "filterReport",
                    params: { report_type: data },
                });
            }else if (this.fields.report_type === "purchase_tracking_report") {
                this.reportShow = true;
                this.$router.push({
                name: "purchaseTrackingReport",
                params: { report_type: data },
                query: {
                    ...this.fields,
                    unit: JSON.stringify(this.fields.unit),
                    selectedPoIds: JSON.stringify(this.selectedPoIds)
                }
            });
            }
        },
        reportChange() {
            this.fields.unit = [];
            this.fields.year = "";
            this.fields.from_date = "";
            this.fields.to_date = "";
            this.fields.po_id = "";
            this.fields.product_id = "";
            this.fields.gate_in = "";
            this.fields.bill_id = "";
            this.fields.user_id = "";
            this.fields.supplier_id = "";
            this.fields.local_supplier_id = "";
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        dateChange(from, to) {
            let self = this;
            self.fields[to] = self.fields[from];
        },
        select_monitoring_type() {
            this.monthSection = false;
            this.multipleOrderSection = false;
            if (this.fields.monitoring_type == 'ORDER') {
                this.monthSection = true;
                this.multipleOrderSection = true;
            }

        }
    },
    mounted() {
        if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.fields.report_type = this.attributes.input.report_type;
            this.reportChange();
            if (this.fields.report_type === 'capacity_utilization') {
                this.filter();
            }
            // console.log(this.fields);
        } else {
            this.fields.report_type = this.getType[0]["value"];
            this.reportChange();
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

.form-group.required label::after {
    content: "*";
    color: red;
}
</style>