<template>
    <div>
        <div class="panel">
            <div class="panel-body py-1">
                <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                    <li v-for="(item, k) in getType" :key="k" class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                        <a @click="reportChange(item.value)" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                            :href="'#tab_' + item.value" :class="item.value === fields.report_type ? 'active' : ''">
                           {{ item.key }}

                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="report-section bg-white" id="report-section-container" style="min-height: 500px;">
            <div class="row px-3">
                <div class="col-md-2 pb-0" v-if="!(['cash_incentive_monitoring','fund_position_summary','overdue_monitoring','import_payment_history','file_wise_bank_account']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.unit_id"
                            :options="attributes.units"
                            label="hr_unit_short_name"
                            :reduce="(unit) => unit.hr_unit_id"
                            placeholder="Choose Unit..."
                        ></v-select>
                        <label for="unit"> Unit </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="(['import_payment_history']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.units" multiple
                            :options="attributes.units"
                            label="hr_unit_short_name"
                            :reduce="(unit) => unit.hr_unit_id"
                            placeholder="Choose Unit..."
                        ></v-select>
                        <label for="unit"> Unit </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="fields.report_type === 'fund_position_summary'">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.units" multiple
                            :options="attributes.units"
                            label="hr_unit_short_name"
                            :reduce="(unit) => unit.hr_unit_short_name"
                            placeholder="Choose Unit..."
                        ></v-select>
                        <label for="unit"> Unit </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="(['fund_position_summary','overdue_monitoring']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.files"
                            multiple
                            :options="Object.values(attributes.files)"
                            placeholder="Type To Search File No. ..."
                        >
                            <template slot="no-options"
                                >Type To Search File No.
                                ...</template
                            >
                        </v-select>
                        <label for="buyer">File No. </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="['cash_incentive_monitoring','import_payment_history','file_wise_bank_account'].includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.file_id" multiple
                            :options="Object.values(attributes.erp_files)"
                            label="file_no"
                                        :reduce="(file) => file.id"
                            placeholder="Type To Search File No. ..."
                        >
                            <template slot="no-options"
                                >Type To Search File No.
                                ...</template
                            >
                        </v-select>
                        <label for="buyer">File No. </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="fields.report_type === 'fund_position_summary'">
                    <div class="form-group has-float-label select-search-group">
                        <v-select  v-model="fields.banks" multiple
                                        :options="attributes.banks"
                                        label="bank"
                                        :reduce="(bank) => bank.bank"
                                        placeholder="Choose Banks..."
                                    ></v-select>
                        <label for="buyer"> Bank </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="fields.report_type === 'import_payment_history'">
                    <div class="form-group has-float-label select-search-group">
                        <v-select  v-model="fields.bank_id" multiple
                                        :options="attributes.erp_banks"
                                        label="short_code"
                                        :reduce="(bank) => bank.id"
                                        placeholder="Choose Banks..."
                                    ></v-select>
                        <label for="buyer"> Bank </label>
                    </div>
                </div>

                <div class="col-md-2 pb-0" v-if="!(['monthly_payable_monitoring','fund_position_summary','import_payment_history','file_wise_bank_account']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.buyers" multiple
                            :options="Object.values(attributes.buyers)"
                            label="b_shortname"
                            :reduce="(b) => b.b_id"
                            placeholder="Choose Buyer..."
                        ></v-select>
                        <label for="buyer"> Buyer </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="['monthly_payable_monitoring','import_payment_history'].includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.suppliers" multiple
                            :options="Object.values(attributes.suppliers)"
                            label="sup_name"
                            :reduce="(sup) => sup.sup_id"
                            placeholder="Choose Supplier..."
                        ></v-select>
                        <label for="supplier"> Supplier </label>
                    </div>
                </div>


                <div class="col-md-2 pb-0" v-if="(['monthly_payable_monitoring','monthly_receivable_monitoring']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.month"
                            :options="Object.values(attributes.months)"
                            placeholder="Choose Month..."
                        ></v-select>
                        <label for="buyer"> Month </label>
                    </div>
                </div>
                <div class="col-md-2" v-if="fields.report_type === 'overdue_monitoring'">
                    <div class="form-group has-float-label">
                        <input type="date" v-model="fields.to_date" id="to_Date" class="form-control">
                        <label for="to_Date">To Expected Date</label>
                    </div>
                </div>
                <div class="col-md-1" v-if="fields.report_type === 'receivable_vs_shipped'">
                    <div class="form-group has-float-label">
                        <input type="radio" v-model="fields.date_type" name="date_type" value="1"> PO<br>
                        <input type="radio" v-model="fields.date_type" name="date_type" value="2"> Invoice
                    </div>
                </div>
                <div class="col-md-4 pb-0 pt-4" v-if="(['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','import_payment_history']).includes(fields.report_type)">
                    <div class="row">
                        <div class="col py-0">
                            <div class="form-group has-float-label">
                                <input
                                    type="date"
                                    v-model="fields.from_date"
                                    @change="setFromDate()"
                                    class="report_date datepicker form-control"
                                    id="from_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="from_date" v-if="fields.report_type === 'receivable_vs_shipped'">From Expected Date</label>
                                <label for="from_date" v-if="fields.report_type === 'import_payment_history'">From Payment Date</label>
                                <label for="from_date" v-if="fields.report_type === 'monthly_receivable_as_per_plan'">From Expected Date</label>
                                <label for="from_date" v-else>From Ex-Fty</label>
                            </div>
                        </div>
                        <div class="col py-0">
                            <div class="form-group has-float-label">
                                <input
                                    type="date"
                                    v-model="fields.to_date"
                                    @change="setToDate()"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="to_date" v-if="fields.report_type === 'receivable_vs_shipped'">To Expected Date</label>
                                <label for="to_date" v-if="fields.report_type === 'import_payment_history'">To Payment Date</label>
                                <label for="to_date" v-if="fields.report_type === 'monthly_receivable_as_per_plan'">To Expected Date</label>
                                <label for="to_date" v-else>To Ex-Fty</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div :class="GenrtBtnClass">
                    <div class="form-group text-center pull-right mt-0">
                        <button
                            type="button"
                            class="btn btn-primary"
                            @click="filter()"
                        >
                            <i class="fa fa-search"></i> Generate
                        </button>
                    </div>
                </div>
            </div>
            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
                :static_reports="static_layout_reports"
                v-if="reportShow">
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
            name: "filterCommercialManagementReport",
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
    name: "CommercialManagementReport",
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
                file_no: { show: false },
                supplier: { show: false },
                bank: { show: false },
                export_invoice: { show: false },
            },
            files: [],
            suppliers: [],
            dialog:false,
            export_invoices:[],
            fields: {
                report_type: "sales_contract_monitoring",
                unit_id:"",
                units:[],
                buyers:[],
                banks:[],
                suppliers:[],
                month:"",
                file_id:[],
                files:[],
                bank_id:[],
                from_date:'',
                to_date:'',
                date_type:1,
                columns: [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "import_l_c_number" },
                    { sl: 3, name: "supplier" },
                    { sl: 4, name: "value" },
                    { sl: 5, name: "item" },
                    { sl: 6, name: "fab_qty" },
                    { sl: 7, name: "inv_no" },
                    { sl: 8, name: "pkg" },
                    { sl: 9, name: "ship_date" },
                    { sl: 10, name: "f_acv_dt" },
                    { sl: 11, name: "mod" },
                    { sl: 12, name: "acpt_date" },
                    { sl: 13, name: "up" },
                    { sl: 14, name: "due_date" },
                ],
            },
            availableColumn: [ ],
            reportWiseColumn: [],
            getType: [
                { key: "Sales Contract Monitoring", value: "sales_contract_monitoring" },
                { key: "Monthly Payable Monitoring", value: "monthly_payable_monitoring"},
                { key: "Import Payment History", value: "import_payment_history"},
                { key: "Monthly Receivable Monitoring", value: "monthly_receivable_monitoring"},
                { key: "Cash Incentive Monitoring", value: "cash_incentive_monitoring"},
                { key: "Fund Position Summary", value: "fund_position_summary" },
                { key: "Overdue Monitoring", value: "overdue_monitoring" },
                { key: "Monthly Plan", value: "monthly_plan" },
                { key: "Monthly Receivable As Per Plan", value: "monthly_receivable_as_per_plan" },
                { key: "Receivable VS Shipped", value: "receivable_vs_shipped" },
                { key: "File Wise Bank Account", value: "file_wise_bank_account" },
            ],
            static_layout_reports:['sales_contract_monitoring','monthly_payable_monitoring','monthly_receivable_monitoring','import_payment_history',
            'cash_incentive_monitoring','fund_position_summary','overdue_monitoring','monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','file_wise_bank_account'],
            dynamic_layout_reports:[]
        };
    },
    props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        GenrtBtnClass()
        {
            let gnrtBtnClass = 'col-md-12 pb-0';
            if((['monthly_payable_monitoring','monthly_receivable_monitoring','fund_position_summary','overdue_monitoring']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-6 pb-0';
            }else if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-3 pb-0';
            }else if((['import_payment_history']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-12 pb-0';
            }else if((['file_wise_bank_account']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-10 pb-0';
            }else{
                gnrtBtnClass = 'col-md-8 pb-0';
            }
            return gnrtBtnClass;
        }
    },
    methods: {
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
            let data = $.param(this.fields);
            let flag = true;

            if(this.fields.report_type == 'file_wise_bank_account' && this.fields.file_id.length == 0)
            {
                flag  = false;
            }
            if (flag) {
                this.reportShow = true;
                this.$router.push({
                    name: "filterCommercialManagementReport",
                    params: { report_type: data },
                });
            }
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange(report_type) {
            this.reportShow = false;
            this.fields.report_type = report_type;
            this.fields.unit_id="";
            this.fields.buyers=[];
            this.fields.units=[];
            this.fields.banks=[];
            this.fields.files=[];
            this.fields.file_id=[];
            this.fields.bank_id=[];


            if(this.static_layout_reports.includes(this.fields.report_type))
            {
                this.columnSection = false;
            }

            if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','import_payment_history']).includes(this.fields.report_type))
            {
                this.fields.date_type = 1;
                this.fields.from_date = this.attributes.from_date;
                this.fields.to_date   = this.attributes.to_date;
            }

            if(this.fields.report_type === 'overdue_monitoring')
            {
                this.fields.to_date   = this.attributes.current_date;
            }

            setTimeout(() => {
                this.fields.month = this.attributes.current_month;
                this.filter();
            }, 500);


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
        onSearchSupplier(search, loading) {
            if(search.length > 0)
            {
                loading(true);
                axios
                    .get(
                        `/commercial/reports/supplier-list/oracle?search_text=${search}`
                    )
                    .then((response) => {
                        this.suppliers = [];
                        this.suppliers = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }

        },

        onSearchFile(search, loading) {
            loading(true);
            let type = "eoracle";
            if (
                this.fields.report_type === "import_bill_due_monitoring" ||
                this.fields.report_type === "import_bill_due_summary" ||
                this.fields.report_type === "bank_advise_monitoring" ||
                this.fields.report_type === "fund_position_summary"
            ) {
                type = "ioracle";
            } else if (
                this.fields.report_type === "dad_transaction" ||
                this.fields.report_type === "btb_certificate" ||
                this.fields.report_type === "Shipping_Guarantee_Submission"
            ) {
                type = "erp";
            }
            axios
                .get(
                    `/commercial/reports/file-list/${type}?search_text=${search}`
                )
                .then((response) => {
                    this.files = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        select_btb_lc() {
            this.fields.btb=[];
            if (this.fields.file_no) {
                // loading(true);
                axios
                    .get(
                        `/commercial/reports/btb-list/${this.fields.file_no}`
                    )
                    .then((response) => {
                        this.btb = response.data;
                        this.dialog = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        // loading(false);
                    });
            }
        },

    },

    mounted() {
        this.fields.month = this.attributes.current_month;
        if (this.attributes.input.report_type !== undefined && this.attributes.input.report_type !== "") {
            this.fields.report_type = this.attributes.input.report_type;
            // this.reportChange(this.fields.report_type);
        } else {
            this.fields.report_type = this.getType[0]["value"];
            // this.reportChange(this.fields.report_type);
        }
        if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped']).includes(this.fields.report_type))
        {
            this.fields.date_type = this.attributes.input.date_type ? this.attributes.input.date_type : 1;
            this.fields.from_date = this.attributes.input.from_date ? this.attributes.input.from_date : this.attributes.from_date;
            this.fields.to_date   = this.attributes.input.to_date ? this.attributes.input.to_date : this.attributes.to_date;
            if(this.fields.report_type === 'monthly_receivable_as_per_plan')
            {
                this.reportChange(this.fields.report_type);
            }
        }

        if(this.fields.report_type === 'overdue_monitoring')
        {
            this.fields.to_date   = this.attributes.input.to_date ? this.attributes.input.to_date : this.attributes.current_date;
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

</style>
