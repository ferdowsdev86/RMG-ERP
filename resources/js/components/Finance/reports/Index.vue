<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-8 report-top-section">

                    </div>

                    <!-- Left Side End:: Search Input Fileds -->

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

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />
                            <template v-if="fields.report_type === 'consignment_import_monitoring'">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.monitoring_type"
                                        label="key"
                                        :options="monitor_type"
                                        :reduce="(monitor) => monitor.value"
                                        placeholder="Choose Monitoring Type..."
                                        @input="reportChange"
                                    ></v-select>
                                    <label for="unit"> Monitoring Type </label>
                                </div>

                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.delivery_date"
                                        label="key"
                                        :options="delivery_dates"
                                        :reduce="(delivery_date) => delivery_date.value"
                                        placeholder="Choose Delivery Date..."
                                        @input="reportChange"
                                    ></v-select>
                                    <label for="unit"> Delivery Date </label>
                                </div>
                            </template>
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="
                                    fields.report_type ===
                                    'fund_position_summary'
                                "
                            >
                                <v-select
                                    v-model="fields.unit"
                                    multiple
                                    :options="['MBM', 'CEIL', 'AQL', 'HO']"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit"> Unit </label>
                            </div>
                            <div
                                class="form-group has-float-label select-search-group"
                                :class="
                                    this.fields.report_type ===
                                    'dad_transaction'
                                        ? 'has-required'
                                        : ''
                                "
                                v-if="fields.report_type === 'dad_transaction'"
                            >
                                <v-select
                                    v-model="fields.unit"
                                    :options="attributes.units"
                                    label="hr_unit_short_name"
                                    :reduce="(unit) => unit.hr_unit_id"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit"> Unit </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'import_monitoring'"
                            >
                                <v-select
                                    v-model="fields.erp_buyers" multiple
                                    :options="Object.values(attributes.buyers)"
                                    label="b_shortname"
                                    :reduce="(b) => b.b_id"
                                    placeholder="Choose Buyer..."
                                ></v-select>
                                <label for="buyer"> Buyer </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'import_monitoring'"
                            >
                                <v-select
                                    v-model="fields.erp_suppliers" multiple
                                    :options="Object.values(attributes.suppliers)"
                                    label="sup_name"
                                    :reduce="(sup) => sup.sup_id"
                                    placeholder="Choose Supplier..."
                                ></v-select>
                                <label for="supplier"> Supplier </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'import_monitoring'"
                            >
                                <v-select
                                    v-model="fields.item"
                                    :options="Object.values(items)"
                                    label="key"
                                    :reduce="(item) => item.value"
                                    placeholder="Choose Item..."
                                ></v-select>
                                <label for="item"> Item </label>
                            </div>
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="supplierSection"
                            >
                                <v-select
                                    v-model="fields.supplier"
                                    multiple
                                    :filterable="false"
                                    @search="onSearchSupplier"
                                    :options="suppliers"
                                    label="cod" id="supplier"
                                    :reduce="(supplier) => supplier.cod"
                                    placeholder="Type To Search Supplier ..."
                                >
                                    <template slot="no-options"
                                        >Type To Search Supplier ...</template
                                    >
                                </v-select>
                                <label for="supplier">Supplier</label>
                            </div>

                            <div
                                class="form-group has-float-label select-search-group has-required"
                                v-if="
                                    fields.report_type ===
                                        'certificate_of_origin' ||
                                    fields.report_type ===
                                        'chiles_certificate_of_origin' ||
                                    fields.report_type === 'GSP' ||
                                    fields.report_type === 'B255E' ||
                                    fields.report_type ===
                                        'manufacturers_decleration' ||
                                    fields.report_type === 'ldc'
                                "
                            >
                                <v-select
                                    v-model="fields.export_master_id"
                                    :options="attributes.export_master"
                                    label="invoice_no"
                                    :reduce="
                                        (export_master) => export_master.id
                                    "
                                    placeholder="Choose Invoice..."
                                ></v-select>

                                <label for="invoice_no">Invoice </label>
                            </div>
                            <div class="form-group has-float-label select-search-group has-required" v-if="fields.report_type === 'lcaf' || fields.report_type === 'lc'">
                                <v-select
                                    v-model="fields.lc_no"
                                    :options="attributes.lc_no"
                                    label="lc_number"
                                    :reduce="
                                        (lc_number) => lc_number.id
                                    "
                                    placeholder="Choose LC No..."
                                ></v-select>

                                <label for="lc_no">L/C No </label>
                            </div>
                            <div class="form-group has-float-label select-search-group has-required" v-if="fields.report_type === 'lc'">
                                <v-select
                                    v-model="fields.lc_app_type"
                                    :options="[{key:0, value:'Application'},{key:1, value:'Terms & Conditions'}]"
                                    label="value"
                                    id="lc_app_type"
                                    :reduce="
                                        (type) => type.key
                                    "
                                    placeholder="Choose Type..."
                                ></v-select>
                                <label for="lc_app_type">Type</label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'lc'">
                                <input type="text" v-model="fields.from_address" class="form-control" id="from_address" autocomplete="off" />
                                <label for="from_address">From Address </label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'lc'">
                                <input type="text" v-model="fields.to_address" class="form-control" id="to_address" autocomplete="off" />
                                <label for="to_address">To Address </label>
                            </div>
                            <div
                                class="row mt-2"
                                id="range-form"
                                v-if="
                                    fields.report_type ===
                                        'export_bill_receive' ||
                                    fields.report_type ===
                                        'export_bill_receive_summary'
                                "
                            >
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_bill_date"
                                            @change="setFromBillDate"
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
                                            @change="setToBillDate"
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
                            <div
                                class="row mt-2"
                                id="range-form"
                                v-if="
                                    fields.report_type !==
                                        'certificate_of_origin' &&
                                    fields.report_type !==
                                        'chiles_certificate_of_origin' &&
                                    fields.report_type !== 'lc' &&
                                    fields.report_type !== 'lcaf' &&
                                    fields.report_type !== 'GSP' &&
                                    fields.report_type !== 'B255E' &&
                                    fields.report_type !==
                                        'manufacturers_decleration' &&
                                    fields.report_type !== 'ldc' &&
                                    fields.report_type !== 'btb_certificate' &&
                                fields.report_type !== 'Shipping_Guarantee_Submission' &&  fields.report_type !== 'budgeting_and_forcasting' && fields.report_type != 'fund_position_summary' &&
                                fields.report_type !== 'consignment_import_monitoring' && fields.report_type !== 'import_monitoring'
                                "
                            >
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_date"
                                            @change="setFromDate"
                                            class="report_date datepicker form-control"
                                            id="from_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <template
                                            v-if="
                                                fields.report_type ===
                                                    'import_bill_due_monitoring' ||
                                                fields.report_type ===
                                                    'import_bill_due_summary'
                                            "
                                        >
                                            <label for="from_date"
                                                >From Accept Date</label
                                            >
                                        </template>
                                        <template
                                            v-else-if="
                                                fields.report_type ===
                                                    'export_bill_receive' ||
                                                fields.report_type ===
                                                    'export_bill_receive_summary'
                                            "
                                        >
                                            <label for="from_date"
                                                >From Expected Date</label
                                            >
                                        </template>
                                        <template v-else>
                                            <label for="from_date"
                                                >From Date</label
                                            >
                                        </template>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_date"
                                            @change="setToDate"
                                            class="report_date datepicker form-control"
                                            id="to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <template
                                            v-if="
                                                fields.report_type ===
                                                    'import_bill_due_monitoring' ||
                                                fields.report_type ===
                                                    'import_bill_due_summary'
                                            "
                                        >
                                            <label for="to_date"
                                                >To Accept Date</label
                                            >
                                        </template>
                                        <template
                                            v-else-if="
                                                fields.report_type ===
                                                    'export_bill_receive' ||
                                                fields.report_type ===
                                                    'export_bill_receive_summary'
                                            "
                                        >
                                            <label for="to_date"
                                                >To Expected Date</label
                                            >
                                        </template>
                                        <template v-else>
                                            <label for="to_date">To Date</label>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'import_bill_due_summary'">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_due_date"
                                            @change="setFromDueDate"
                                            class="report_date datepicker form-control"
                                            id="from_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_due_date"
                                            >From Due Date</label
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_due_date"
                                            @change="setToDueDate"
                                            class="report_date datepicker form-control"
                                            id="to_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_due_date"
                                            >To Due Date</label
                                        >
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'budgeting_and_forcasting'">
                                <div class="col">
                                    <div class="form-group has-float-label has-required">
                                        <input
                                            type="date"
                                            v-model="fields.from_month_year" @change="setFromMonthDate"
                                            class="report_date datepicker form-control"
                                            id="from_month_year"
                                            autocomplete="off"
                                        />
                                        <label for="from_month_year"
                                            >From Date</label
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required">
                                        <input
                                            type="date"
                                            v-model="fields.to_month_year" @change="setToMonthDate"
                                            class="report_date datepicker form-control"
                                            id="to_month_year"
                                            autocomplete="off"
                                        />
                                        <label for="to_month_year"
                                            >To Date</label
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
            name: "filterFinanceReport",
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
    name: "FinanceReport",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            columnSection: true,
            // showAttributes: {
            //     file_no: { show: false },
            //     supplier: { show: false },
            //     bank: { show: false },
            // },

            dialog:false,
            fields: {
                report_type: "cash_point",
                from_date: "",
                to_date: "",
                head_code:"",
                child_code: "",
                columns: [],

            },
            availableColumn: [],
            reportWiseColumn: [],
            getType: [
                { key: "Cash Point", value: "cash_point" },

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
        //Available Columns Name Replace Special Characters with Space
        //Available Columns Name Replace Special Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            let data = $.param(this.fields);
            let flag = true;
            if (this.fields.report_type === "cash_point") {
                if (!this.fields.head_code) {
                    flag = false;
                    $.notify("Account Head Field Is Required!", "error");
                }else {
                    flag = true;
                }
            }

            if (flag) {
                this.reportShow = true;
                this.$router.push({
                    name: "filterFinanceReport",
                    params: { report_type: data },
                });
            }
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            this.reportShow = false;
            this.columnSection = true;
            this.fields.from_date = "";
            this.fields.to_date = "";

            if (this.fields.report_type === "cash_point") {
                this.fields.columns = [];
                this.columnSection = false;
            }
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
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





    },

    mounted() {
        // this.fields.year = this.attributes.year;
        // this.fields.year_month    = this.attributes.yearMonth;
        // this.brands               = this.attributes.brands;
        this.files = this.attributes.oracle_files;
        // this.styles               = this.attributes.styles;
        // this.orders               = this.attributes.orders;
        // this.fields.ex_factory_date = this.attributes.date;
        if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.fields.report_type = this.attributes.input.report_type;
            this.reportChange();

        } else {
            this.fields.report_type = this.getType[0]["value"];
            this.reportChange();
        }
        // this.supplier_list();
        // this.import_file_list();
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
