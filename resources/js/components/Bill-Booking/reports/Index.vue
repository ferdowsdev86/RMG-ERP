<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-8 report-top-section">
                       
                        <!-- End :: Bill Type Select Box -->
                        <div
                            class="row" >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('bill_type', 'click')"
                                    @mouseover="openNav('bill_type', 'mouseover')"
                                    @mouseleave="openNav('bill_type', 'mouseleave')"
                                >
                                    Bill Type
                                </button>
                            </div>
                            <div class="col-sm-9 input-col z-index-3">
                                <div
                                    class="form-group has-float-label"
                                    v-if="showAttributes.bill_type.show"
                                >
                                    <v-select
                                        
                                        v-model="fields.bill_types" multiple
                                        :options="bill_types"
                                        label="bill_type"
                                        :reduce="(bill) => bill.id"
                                        placeholder="Choose Bill Type..."
                                    ></v-select>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Bill Type Select Box -->

                        <!-- End :: Supplier Select Box -->
                        <div class="row" >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('supplier', 'click')"
                                    @mouseover="openNav('supplier', 'mouseover')"
                                    @mouseleave="openNav('supplier', 'mouseleave')"
                                >
                                    Supplier
                                </button>
                            </div>
                            <div class="col-sm-9 input-col z-index-2">
                                <div
                                    class="form-group has-float-label"
                                    v-if="showAttributes.supplier.show"
                                >
                                    <v-select
                                        
                                        v-model="fields.suppliers" multiple
                                        :options="transportName"
                                        label="transport_name"
                                        :reduce="(transport) => transport.id"
                                        placeholder="Choose Supplier..."
                                    ></v-select>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Supplier Select Box -->
                        <!-- End :: Department Select Box -->
                        <div class="row" >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('department', 'click')"
                                    @mouseover="openNav('department', 'mouseover')"
                                    @mouseleave="openNav('department', 'mouseleave')"
                                >
                                    Department
                                </button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div
                                    class="form-group has-float-label"
                                    v-if="showAttributes.department.show">
                                    <v-select
                                        
                                        v-model="fields.department" multiple
                                        :options="attributes.department"
                                        label="hr_department_name"
                                        :reduce="(hr_department_name) => hr_department_name.hr_department_id"
                                        placeholder="Choose Department..."
                                    ></v-select>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Supplier Select Box -->
        
                         <!-- Start :: Invoice Select Box -->
                        <div  class="row">
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('invoice', 'click')"
                                    @mouseover="openNav('invoice', 'mouseover')"
                                    @mouseleave="
                                        openNav('invoice', 'mouseleave')
                                    "
                                >
                                    Invoice
                                </button>
                            </div>
                            <div class="col-sm-9 input-col z-index-1">
                                <div
                                    class="form-group has-float-label"
                                    v-if="showAttributes.invoice.show"
                                >
                                    <v-select v-model="fields.invoices"
                                        multiple
                                        :options="invoices"
                                        :filterable="false"
                                        @search="onSearchInvoice"
                                        label="invoice_no"
                                        :reduce="(invoice) => invoice.id"
                                        placeholder="Type To Search Invoice No. ..."
                                    >
                                        <template slot="no-options"
                                            >Type To Search Invoice No.
                                            ...</template
                                        >
                                    </v-select>

                                </div>
                            </div>
                        </div>
                        <!-- End :: Invoice Select Box -->
                    </div>

                    <!-- Left Side End:: Search Input Fields -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-4">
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

                        <div class="row">
                            <div class="col-md-3">
                                <div style="margin-left: 20px;" class="custom-control custom-checkbox custom-checkbox-color custom-control-inline p-0 form-group">
                                    <input type="checkbox" class="form-check-input bg-primary border-0" id="customCheck-11" v-model="fields.is_freight">
                                    <label class="form-check-label" for="customCheck-11">Freight Bill </label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div
                                    class="form-group has-float-label"
                                    v-if="fields.is_freight"
                                >
                                    <v-select
                                        multiple
                                        v-model="fields.freight_bill"
                                        :options="attributes.freight_bills"
                                        label="label"
                                        :reduce="(mode) => mode.value"
                                        placeholder="Choose Freight Bills..."
                                    ></v-select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div
                                    class="form-group has-float-label"
                                    v-if="fields.is_freight"
                                >
                                    <v-select
                                        multiple
                                        v-model="fields.freight_modes"
                                        :options="attributes.freight_modes"
                                        label="label"
                                        :reduce="(mode) => mode.value"
                                        placeholder="Choose Freight Mode..."
                                    ></v-select>
                                </div>
                            </div>
                        </div>

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />


                            <div class="row mt-2" id="range-form">
                                <div class="col-12" v-if="fields.report_type=='trial_balance'">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'grn-no'" v-model="fields.grn_no" placeholder="GRN No" autocomplete="off" required />
                                            <label :for="'grn-no'">GRN No</label>
                                        </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_bill_date"
                                            @change="setFromDate"
                                            class="report_date datepicker form-control"
                                            id="from_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_bill_date"
                                            >From Bill Date</label
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_bill_date"
                                            @change="setToDate"
                                            class="report_date datepicker form-control"
                                            id="to_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_bill_date"
                                            >To Bill Date</label
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="column_section" v-if="columnSection">
                                <hr class="mt-2" />
                                <v-expansion-panels>
                                    <v-expansion-panel>
                                        <v-expansion-panel-header
                                            >Available
                                            Column</v-expansion-panel-header
                                        >
                                        <v-expansion-panel-content>
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check pl-2"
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
                        </div>
                        <!-- End :: Available Columns Checkbox -->

                        <div class="form-group text-center pull-right mt-5">
                            <button
                                type="button"
                                class="btn btn-success"
                                @click="filter()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>
            </div>
        </div>
       
        <div class="report-section" id="report-section-container">
            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
                v-if="reportShow"
            >
            </router-view>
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
            name: "filterBillTrackingReport",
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
    name: "BillTrackingReport",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            monthSection: false,
            yearSection: true,
            supplierSection: false,
            columnSection: true,
            showAttributes: {
                bill_type: { show: false },
                supplier: { show: false },
                invoice: { show: false },
                department: { show: false },
            },
            bill_types: [],
            suppliers: [],
            transportName: [],
            invoices: [],
            dialog:false,
            fields: {
                report_type: "bill_receive",
                is_freight: false,
                freight_bills: [],
                freight_modes: [],
                bill_types: [],
                suppliers: [],
                invoices: [],
                grn_no:"",
                from_bill_date: "",
                to_bill_date: "",
                columns: [
                    { sl: 1, name: "invoice_no" },
                    { sl: 2, name: "bill_type" },
                    { sl: 3, name: "supplier" },
                    { sl: 4, name: "department" },
                    { sl: 5, name: "bill_date" },
                    { sl: 6, name: "status" },
                    { sl: 7, name: "amount" },
                ],
            },
            availableColumn: [
                { sl: 1, name: "invoice_no" },
                { sl: 2, name: "bill_type" },
                { sl: 3, name: "supplier" },
                { sl: 4, name: "department" },
                { sl: 5, name: "bill_date" },
                { sl: 6, name: "status" },
                { sl: 7, name: "amount" },
            ],
            reportWiseColumn: [],
            getType: [
                {
                    key: "Bill Receive",
                    value: "bill_receive",
                },
                {
                    key: "Trial Balance",
                    value: "trial_balance",
                },
            ],
        };
    },
    props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        filteredLcData: function () {
            let filteredLc = this.btb;
            if (this.filter_lc_no && this.filter_lc_no.lenght != 0) {
                filteredLc = filteredLc.filter((value) => {
                    return value.lc_number.search(this.filter_lc_no.trim()) != -1;
                });
            }

            return filteredLc;
        },
    },
    created() {
        this.bill_types = this.attributes.bill_types;
        this.suppliers = this.attributes.suppliers;
        this.transportName = this.attributes.transportName;
        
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
        //Available Columns Name Replace Special Characters with Space
        //Available Columns Name Replace Special Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            let data = $.param(this.fields);
            let flag = true;

            if (flag) {
                this.reportShow = true;
                this.$router.push({
                    name: "filterBillTrackingReport",
                    params: { report_type: data },
                });
            }
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            this.reportShow = false;
            this.columnSection = true;
            this.invoices = [];

            this.fields.bill_types = [];
            this.fields.suppliers = [];
            this.fields.invoices = [];
            this.fields.from_bill_date = "";
            this.fields.to_bill_date = ""; 
            this.availableColumn = this.fields.columns;
            
        },
        setFromDate() {
            if (this.fields.from_bill_date) {
                this.fields.to_bill_date = this.fields.from_bill_date;
            }
        },
        setToDate() {
            if (this.fields.from_bill_date && this.fields.to_bill_date) {
                if (
                    Date.parse(this.fields.to_bill_date) <
                    Date.parse(this.fields.from_bill_date)
                ) {
                    $.notify(
                        "To bill date must be greater than or equal from bill date",
                        "error"
                    );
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
        onSearchInvoice(search, loading) {
            loading(true);
            axios
                .get(
                    `/bill_tracking/reports/invoices?search_text=${search}`
                )
                .then((response) => {
                    this.invoices = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },

    },

    mounted() {

        if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.reportChange();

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
}
.form-group.required label::after {
    content: "*";
    color: red;
}
</style>
