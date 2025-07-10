<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem">
                        <i class="las la-plus-circle"></i> Add New
                    </button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Bank Advice List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15"
                                        :search="search" class="v-data-table elevation-2 table table-bordered masterTable">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }" class="hidden-print">
                                            <div class="btn-group">
                                                <a type="button" class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    title="Action">
                                                    <i class="las la-cog action-icon-group"></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <!-- <a v-if="attributes.permissions.bank_advice_edit" type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="
                                                            editItem(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "><i class="ace-icon fa fa-pencil bigger-120"></i>
                                                        <span class="text-black">Edit</span>
                                                    </a> -->
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="viewItem(item)"><i
                                                            class="text-success fa fa-file-text bigger-120"></i>
                                                        <span class="text-black">View</span>
                                                    </a>

                                                </div>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0">
                                <div class="container-fluid pt-3" style="position: relative">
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
                                    <div class="row" v-else>


                                        <div class="com-md-12">
                                            <table class="table table-bordered table-sm" id="invoice_table">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="4" class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3" v-if="modalType === 'Add'">
                                                                <div class="form-group has-required has-float-label">
                                                                    <v-select v-model="fields.bill_no" :filterable="false" @input="getBankAdviceData" :options="bankAdvices" label="bank_bill_no"
                                                                    :reduce="(bank_advice) => bank_advice.bank_bill_no" @search="onSearch" id="file_no" placeholder="Search Bill No. ...">
                                                                        <template slot="no-options">Type To Search Bill No. ...</template>
                                                                    </v-select>
                                                                    <label for="file_no">Bill No.</label>
                                                                    <small v-if="errors.bill_no" class="text-danger">{{ errors.bill_no[0] }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 px-1 pt-0 pb-3" v-else>
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="bill_no" class="form-control text-left" v-model="fields.bill_no" readonly />
                                                                    <label for="bill_no">Bill No.</label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0" colspan="2">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="bank_name" class="form-control" v-model="fields.bank_name" readonly />
                                                                    <label for="bank_name">Bank</label>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="header px-0" :colspan="modalType === 'Add' ? 11 : 10">
                                                            <div v-if="error_msg" class="text-danger font-weight-bold">
                                                                <marquee behavior="scroll" direction="left">{{ error_msg }}</marquee>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="header px-0" colspan="4">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="file_no" class="form-control" v-model="fields.file_no" readonly />
                                                                    <label for="file_no">File No.</label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="fc_percentage" class="form-control text-right" @input="fcPercentage()" v-model="fields.fc_percentage" autocomplete="off" />
                                                                    <label for="fc_percentage">Fc (%)</label>
                                                                    <small v-if="errors.fc_percentage" class="text-danger">{{ errors.fc_percentage[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="cd_percentage" class="form-control text-right" @input="cdPercentage(fields)" v-model="fields.cd_percentage" autocomplete="off" />
                                                                    <label for="cd_percentage">Cd (%)</label>
                                                                    <small v-if="errors.cd_percentage" class="text-danger">{{ errors.cd_percentage[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="fcy_percentage" class="form-control text-right" @input="fcyPercentage(fields)" v-model="fields.fcy_percentage" autocomplete="off" />
                                                                    <label for="fcy_percentage">FCY (%)</label>
                                                                    <small v-if="errors.fcy_percentage" class="text-danger">{{ errors.fcy_percentage[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="tax_rate" class="form-control text-right" @input="taxRate(fields)" v-model="fields.tax_rate" autocomplete="off" />
                                                                    <label for="tax_rate">Tax Rate (%)</label>
                                                                    <small v-if="errors.tax_rate" class="text-danger">{{ errors.tax_rate[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="rmg_percentage" class="form-control text-right" @input="rmgPercentage(fields)" v-model="fields.rmg_percentage" autocomplete="off" />
                                                                    <label for="rmg_percentage">Rmg (%)</label>
                                                                    <small v-if="errors.rmg_percentage" class="text-danger">{{ errors.rmg_percentage[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0"></td>
                                                        <td class="header px-0"></td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="text" id="dollar_rate" class="form-control text-right" @input="dollarRate(fields)" v-model="fields.dollar_rate" autocomplete="off" />
                                                                    <label for="dollar_rate">Rate</label>
                                                                    <small v-if="errors.dollar_rate" class="text-danger">{{ errors.dollar_rate[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="date" id="date" class="form-control" v-model="fields.date" @change="setRDT" autocomplete="off" />
                                                                    <label for="date">Date</label>
                                                                    <small v-if="errors.date" class="text-danger">{{ errors.date[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" v-if="modalType === 'Add'" :colspan="modalType === 'Add' ? 4 : 3" style="border-right:1px solid white;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center"><b>SL.</b></td>
                                                        <td class="text-center"><b>Invoice No.</b></td>
                                                        <td class="text-center"><b>Value ($)</b></td>
                                                        <td class="text-center"><b>Rim Value ($)</b></td>
                                                        <td class="text-center" style="width:95px;"><b>Fc Amount ($)</b></td>
                                                        <td class="text-center" style="width:90px;"><b>Cd Amount ($)</b></td>
                                                        <td class="text-center"><b>FCY Amount ($)</b></td>
                                                        <td class="text-center"><b>Tax At Source (৳)</b></td>
                                                        <td class="text-center"><b>Rmg Fund (৳)</b></td>
                                                        <td class="text-center"><b>Fcc Charge ($)</b></td>
                                                        <td class="text-center"><b>Dad Amount ($)</b></td>
                                                        <td class="text-center" style="width:95px;"><b>Disc. Amount ($)</b></td>
                                                        <td class="text-center" style="width:70px;"><b>Int. Rate (%) ($)</b></td>
                                                        <td class="text-center"><b>Int. Amount ($)</b></td>
                                                        <td class="text-center" style="width:80px;"><b>Rate (৳)</b></td>
                                                        <td class="text-center"><b>RDT</b></td>
                                                        <td class="text-center" v-if="modalType === 'Add'">
                                                            <input type="checkbox" v-model="isCheckAll" @click='checkAll()'>
                                                        </td>
                                                    </tr>
                                                    <tr v-show="invoice_data.length" v-for="(invoice,i) in invoice_data" :key="i">
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td class="text-center" style="white-space: nowrap;">{{ invoice.invoice_no }}</td>
                                                        <td class="text-right">{{ invoice.invoice_value }}</td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.rim_value" @input="calculateFccValue(invoice)" class="form-control text-right input_size bg-white" :id="`rim_value_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.fc_amount" @input="calculateDadValue(invoice)" class="form-control text-right input_size bg-white" :id="`fc_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.cd_amount" @input="calculateDadValue(invoice)" class="form-control text-right input_size bg-white" :id="`cd_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.fcy_amount" @input="calculateDadValue(invoice)" class="form-control text-right input_size bg-white" :id="`fcy_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.tax_at_source" @input="calculateTotalValue()" class="form-control text-right input_size bg-white" :id="`tax_at_source_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.rmg_fund" @input="calculateTotalValue()" class="form-control text-right input_size bg-white" :id="`rmg_fund_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.fcc_charge" @input="calculateTotalValue()" class="form-control text-right input_size bg-white" :id="`fcc_charge_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.dad_amount" @input="calculateTotalValue()" class="form-control text-right input_size bg-white" style="width:80px;" :id="`dad_amount_${i}`">
                                                        </td>
                                                        <td class="text-right">
                                                            {{ invoice.discount_amount }}
                                                        </td>
                                                        <td class="text-right">
                                                            {{ invoice.interest_rate }}
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.interest_amount" @input="calculateTotalValue()" class="form-control text-right input_size bg-white" :id="`dad_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.rate" class="form-control text-right input_size bg-white" :id="`rate_${i}`">
                                                        </td>
                                                        <td class="text-center" style="white-space: nowrap;">{{ invoice.rdt }}</td>
                                                        <td class="text-center" v-if="modalType === 'Add'">
                                                            <input type="checkbox" v-model="invoice_list" :value="invoice.planning_child_id" :id="`check-${invoice.planning_child_id}`" @change="updateCheckAll()">
                                                        </td>
                                                    </tr>
                                                    <tr v-show="!fields.invoice_list.length">
                                                        <td :colspan="modalType === 'Add' ? 17 : 16" class="text-center text-danger">No Data Available</td>
                                                    </tr>


                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="2"><b>Total</b></td>
                                                        <td class="text-right"><b>{{ fields.total_invoice_value }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_rim_value }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_fc_amount }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_cd_amount }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_fcy_amount }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_tax_at_source }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_rmg_fund }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_fcc_charge }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_dad_amount }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_discount_amount }}</b></td>
                                                        <td></td>
                                                        <td class="text-right"><b>{{ fields.total_interest_amount }}</b></td>
                                                        <td :colspan="modalType === 'Add' ? 3 : 2"></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog = false">
                                    <i class="las la-times"></i> Close
                                </button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" :disabled="btnDisable"
                                    @click="
                                        modalType === 'Add' ? save() : update()
                                    ">
                                    <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i>
                                    <i class="las la-check" v-else></i>
                                    {{
                                        modalType === "Add" ? "Save" : "Update"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <ViewModal
            v-if="viewModal"
            :item="viewData"
            @hideModal="viewModal = false"/>
    </div>
    <!-- /.page-content -->
</template>

<script>
import ViewModal from "./ViewModal.vue";
export default {
    name: "BankAdvice",
    components: {
        ViewModal,
    },
    data() {
        return {
            loader: true,
            btnLoader: false,
            btnDisable: false,
            viewModal: false,
            isCheckAll: false,
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            searchValue: "",
            fields: {},
            bankAdvices:[],
            invoice_list:[],
            errors: {},
            tableData: [],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7%",
                    divider: true,
                    class: "custom-header font12",
                },
                {
                    text: "Code",
                    value: "tracking_code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Bank",
                    value: "bank_name",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Bill No.",
                    value: "bank_bill_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "DAD Amount",
                    value: "total_dad_amount",
                    align: "right",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Date",
                    value: "bill_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "20%",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class: "hidden-print font12",
                },
            ],
            editIndex:'',
            viewData:{},
            error_msg:""
        };
    },
    props: ["attributes"],

    created() {
        this.tableData = this.attributes.bank_advice;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },
        invoice_data()
        {
            return this.fields.invoice_list;
        }

    },

    methods: {
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },
        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.invoice_list = [];
            if(this.isCheckAll && this.fields.invoice_list.length > 0){ // Check all
                Object.values(this.fields.invoice_list).forEach((item) => {
                    this.invoice_list.push(item.planning_child_id);
                    item.checked = true;
                });
            }else{
                Object.values(this.fields.invoice_list).forEach((item) => {
                    item.checked = false;
                });
            }
            this.calculateTotalValue();
        },
        updateCheckAll(){
            if(this.invoice_list.length === this.fields.invoice_list.length){

                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
            (this.invoice_list.length > 0)
            {
                 Object.values(this.fields.invoice_list).forEach((item) => {
                    if(this.invoice_list.includes(item.planning_child_id))
                    {
                        item.checked = true;
                    }else{
                        item.checked = false;
                    }
                 });
            }
            this.calculateTotalValue();
        },
        onSearch(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/bank/search-bank-advice-no/${search}`)
                    .then((response) => {
                        this.bankAdvices = response.data;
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
        getBankAdviceData(){
            this.error_msg = "";
             axios
                .get(
                    `/commercial/bank/bank-advice-invoice-list/${this.fields.bill_no}`
                )
                .then((response) => {
                    if (response.data.status === 'success') {
                        let bill                      = response.data.bill;
                        this.fields.bank_name         = bill.bank_name;
                        this.fields.file_no           = bill.file_no;
                        this.fields.dollar_rate       = bill.dollar_rate;
                        this.fields.fc_percentage     = bill.fc_percentage;
                        this.fields.cd_percentage     = bill.cd_percentage;
                        this.fields.fcy_percentage    = '';
                        this.fields.rmg_percentage    = bill.rmg_percentage;
                        this.fields.tax_rate          = bill.tax_rate;
                        this.fields.date              = bill.bl_date;
                        this.fields.currency_id       = bill.currency_id;
                        this.fields.planning_master_id  = bill.planning_master_id;
                        this.fields.invoice_id        = bill.invoice_id;
                        this.fields.invoice_type      = bill.invoice_type;
                        this.fields.invoice_list      = [];
                        if(bill.invoice_list.length)
                        {
                            this.fields.invoice_list = bill.invoice_list;
                            this.checkAll();
                            this.calculateTotalValue();
                        }
                    } else {
                        this.fields.invoice_list = [];
                        $.notify(response.data.message, "error");
                        this.error_msg = response.data.message;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },

        addItem() {
            this.bankAdvices = [];
            this.invoice_list = [];
            this.fields = {
                id: "",
                invoice_id:"",
                invoice_type:"",
                bill_no: "",
                bank_name: "",
                file_no: "",
                dollar_rate: "",
                fc_percentage: "",
                cd_percentage: "",
                fcy_percentage: "",
                rmg_percentage: "",
                tax_rate: "",
                currency_id: "",
                planning_master_id: "",
                date: '',
                invoice_list: [],
                total_invoice_value: 0,
                total_rim_value: 0,
                total_fc_amount: 0,
                total_cd_amount: 0,
                total_fcy_amount: 0,
                total_tax_at_source: 0,
                total_rmg_fund: 0,
                total_fcc_charge: 0,
                total_dad_amount: 0,
                total_interest_amount: 0,
                total_discount_amount: 0,

            };
            this.btnDisable = this.btnLoader = false;
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Bank Advice Add`;
            this.errors = {};
            this.loader = false;
        },

        fcPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.fc_amount = parseFloat(item.rim_value * (this.fields.fc_percentage/100)).toFixed(2);
                item.dad_amount = ((item.rim_value ? parseFloat(item.rim_value) : 0) - ((item.fc_amount ? parseFloat(item.fc_amount) : 0) + (item.cd_amount ? parseFloat(item.cd_amount) : 0) + (item.fcy_amount ? parseFloat(item.fcy_amount) : 0))).toFixed(2);
            });
            this.calculateTotalValue();
        },
        cdPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.cd_amount = parseFloat(item.rim_value * (this.fields.cd_percentage/100)).toFixed(2);
                item.dad_amount = ((item.rim_value ? parseFloat(item.rim_value) : 0) - ((item.fc_amount ? parseFloat(item.fc_amount) : 0) + (item.cd_amount ? parseFloat(item.cd_amount) : 0) + (item.fcy_amount ? parseFloat(item.fcy_amount) : 0))).toFixed(2);
            });
            this.calculateTotalValue();
        },
        fcyPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.fcy_amount = parseFloat(item.rim_value * (this.fields.fcy_percentage/100)).toFixed(2);
                item.dad_amount = ((item.rim_value ? parseFloat(item.rim_value) : 0) - ((item.fc_amount ? parseFloat(item.fc_amount) : 0) + (item.cd_amount ? parseFloat(item.cd_amount) : 0) + (item.fcy_amount ? parseFloat(item.fcy_amount) : 0))).toFixed(2);
            });
            this.calculateTotalValue();
        },
        taxRate()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                let tax = parseFloat(item.invoice_value * (this.fields.tax_rate/100)).toFixed(2);
                item.tax_at_source = this.fields.dollar_rate ? parseFloat(tax * this.fields.dollar_rate).toFixed(2) : tax;
            });
            this.calculateTotalValue();
        },
        rmgPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                let rmg = parseFloat(item.invoice_value * (this.fields.rmg_percentage/100)).toFixed(2);
                item.rmg_fund = this.fields.dollar_rate ? parseFloat(rmg * this.fields.dollar_rate).toFixed(2) : rmg;
            });
            this.calculateTotalValue();
        },
        dollarRate()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.rate = this.fields.dollar_rate;
            });
            this.taxRate();
            this.rmgPercentage();
        },
        calculateFccValue(invoice)
        {
            invoice.fcc_charge = ((invoice.invoice_value ? parseFloat(invoice.invoice_value) : 0) - (invoice.rim_value ? parseFloat(invoice.rim_value) : 0)).toFixed(2);
            invoice.fc_amount = parseFloat(invoice.rim_value * (this.fields.fc_percentage/100)).toFixed(2);
            invoice.cd_amount = parseFloat(invoice.rim_value * (this.fields.cd_percentage/100)).toFixed(2);
            invoice.fcy_amount = parseFloat(invoice.rim_value * (this.fields.fcy_percentage/100)).toFixed(2);

            this.calculateDadValue(invoice);
        },
        calculateDadValue(invoice)
        {
            invoice.dad_amount = ((invoice.rim_value ? parseFloat(invoice.rim_value) : 0) - ((invoice.fc_amount ? parseFloat(invoice.fc_amount) : 0) + (invoice.cd_amount ? parseFloat(invoice.cd_amount) : 0) + (invoice.fcy_amount ? parseFloat(invoice.fcy_amount) : 0))).toFixed(2);
            this.calculateTotalValue();
        },

        calculateTotalValue() {
            let total_invoice_value = 0;
            let total_rim_value = 0;
            let total_fc_amount = 0;
            let total_cd_amount = 0;
            let total_fcy_amount = 0;
            let total_tax_at_source = 0;
            let total_rmg_fund = 0;
            let total_fcc_charge = 0;
            let total_dad_amount = 0;
            let total_interest_amount = 0;
            let total_discount_amount = 0;

            Object.values(this.fields.invoice_list).forEach((item) => {
                if(item.checked === true)
                {
                    total_invoice_value += item.invoice_value ? parseFloat(item.invoice_value) : 0;
                    total_rim_value += item.rim_value ? parseFloat(item.rim_value) : 0;
                    total_fc_amount += item.fc_amount ? parseFloat(item.fc_amount) : 0;
                    total_cd_amount += item.cd_amount ? parseFloat(item.cd_amount) : 0;
                    total_fcy_amount += item.fcy_amount ? parseFloat(item.fcy_amount) : 0;
                    total_tax_at_source += item.tax_at_source ? parseFloat(item.tax_at_source) : 0;
                    total_rmg_fund += item.rmg_fund ? parseFloat(item.rmg_fund) : 0;
                    total_fcc_charge += item.fcc_charge ? parseFloat(item.fcc_charge) : 0;
                    total_dad_amount += item.dad_amount ? parseFloat(item.dad_amount) : 0;
                    total_interest_amount += item.interest_amount ? parseFloat(item.interest_amount) : 0;
                    total_discount_amount += item.discount_amount ? parseFloat(item.discount_amount) : 0;
                }
            });
            this.fields.total_invoice_value = parseFloat(total_invoice_value).toFixed(2);
            this.fields.total_rim_value = parseFloat(total_rim_value).toFixed(2);
            this.fields.total_fc_amount = parseFloat(total_fc_amount).toFixed(2);
            this.fields.total_cd_amount = parseFloat(total_cd_amount).toFixed(2);
            this.fields.total_fcy_amount = parseFloat(total_fcy_amount).toFixed(2);
            this.fields.total_tax_at_source = parseFloat(total_tax_at_source).toFixed(2);
            this.fields.total_rmg_fund = parseFloat(total_rmg_fund).toFixed(2);
            this.fields.total_fcc_charge = parseFloat(total_fcc_charge).toFixed(2);
            this.fields.total_dad_amount = parseFloat(total_dad_amount).toFixed(2);
            this.fields.total_interest_amount = parseFloat(total_interest_amount).toFixed(2);
            this.fields.total_discount_amount = parseFloat(total_discount_amount).toFixed(2);
        },
        setRDT(){
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.rdt = this.fields.date;
            });
        },
        save() {

            if(this.btnDisable)
            {
                return;
            }
            if(!this.fields.bill_no)
            {
                $.notify('Bill No. field is required','error');
            }else if(!this.fields.dollar_rate)
            {
                 $.notify('Rate field is required','error');
            }else if(!this.fields.date)
            {
                 $.notify('Date field is required','error');
            }else{
                let checked_count = 0;
                let interest_count = 0;
                this.fields.invoice_list.forEach(item => {
                    if(!item.checked)
                    {
                        checked_count++;
                    }
                    if(parseFloat(item.discount_amount) > 0 && parseFloat(item.interest_amount) <= 0)
                    {
                        interest_count++;
                        $.notify(`Please enter invoice no. ${item.invoice_no} interest amount for discount loan`,'error');
                    }
                });
                if(checked_count > 0)
                {
                    $.notify("Please checked invoice",'error');
                }
                console.log(`checked_count === ${checked_count} && interest_count === ${interest_count}`);

                if(checked_count === 0 && interest_count === 0)
                {
                    this.btnDisable = this.btnLoader = true;
                    axios
                    .post("/commercial/bank/bank-advice", this.fields)
                    .then((res) => {
                        this.btnDisable = this.btnLoader = false;
                        if (res.data.type === 'success') {
                            this.filteredData.unshift(res.data.value);
                            this.dialog = false;
                        }
                        $.notify(res.data.message,res.data.type);
                    })
                    .catch((err) => {
                        console.log(err);
                    });
                }

            }

        },
        editItem(item,index)
        {
            this.editIndex = index;
            this.loading = true;
            axios
                    .get(`/commercial/bank/bank-advice/${item.id}/edit`)
                    .then((response) => {
                        this.fields = {};
                        if(response.data.type === 'success')
                        {
                            const bill = response.data.bill;
                            this.invoice_list = [];
                            this.fields = {
                                id: bill.bank_advice_master_id,
                                bill_no: bill.bill_no,
                                bank_name: bill.bank_name,
                                file_no: bill.file_no,
                                dollar_rate: bill.dollar_rate,
                                fc_percentage: bill.fc_percentage,
                                cd_percentage: bill.cd_percentage,
                                fcy_percentage: bill.fcy_percentage,
                                rmg_percentage: bill.rmg_percentage,
                                tax_rate: bill.tax_rate,
                                planning_master_id: bill.planning_master_id,
                                date: bill.bl_date,
                                total_invoice_value: bill.total_invoice_value,
                                total_rim_value: bill.total_rim_value,
                                total_fc_amount: bill.total_fc_amount,
                                total_cd_amount: bill.total_cd_amount,
                                total_fcy_amount: bill.total_fcy_amount,
                                total_tax_at_source: bill.total_tax_at_source,
                                total_rmg_fund: bill.total_rmg_fund,
                                total_fcc_charge: bill.total_fcc_charge,
                                total_dad_amount: bill.total_dad_amount,
                                total_interest_amount: bill.total_interest_amount,
                                invoice_list: bill.invoice_list,
                            };
                            this.dialog = true;
                            this.modalType = "Edit";
                            this.modalTitle = `Bank Advice Edit`;
                            this.errors = {};
                            this.loader = false;
                        }else{
                            $.notify(response.data.message,response.data.type);
                        }
                    })
                    .catch((error) => {
                        this.errors = true;
                    })

        },
        update() {
            if(!this.fields.bill_no)
            {
                $.notify('Bill No. field is required','error');
            }else if(!this.fields.dollar_rate)
            {
                 $.notify('Rate field is required','error');
            }else if(!this.fields.date)
            {
                 $.notify('Date field is required','error');
            }else{
                axios
                .put("/commercial/bank/bank-advice/"+this.fields.id, this.fields)
                .then((res) => {
                    if (res.data.type === 'success') {
                         var k = this.editIndex;
                        this.filteredData[k].total_dad_amount = res.data.value.total_dad_amount;
                        this.filteredData[k].date = res.data.value.bill_date;
                        this.dialog = false;
                        this.editIndex = '';
                    }
                    $.notify(res.data.message,res.data.type);
                })
                .catch((err) => {
                    console.log(err);
                });
            }

        },
        viewItem(item)
        {
            this.viewData = {};
            try {
                axios
                    .get("/commercial/bank/bank-advice/" + item.id)
                    .then((response) => {
                        this.viewData = response.data.bill;
                        this.viewModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        }
    },
};
</script>

<style scoped>
.report-header {
    display: none;
}
.wd100 {
    width: 100px !important;
}
.form-control {
    height: 35px !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 16px !important;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
#amendment_section td {
    vertical-align: middle !important;
}
#amendment_section th,
#charge_section td {
    vertical-align: baseline !important;
}
.cancel_section {
    border: 1px solid #eee;
}
.cursor-pointer {
    cursor: pointer;
}
.font12 {
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.form-group {
    margin-bottom: 0px !important;
}
.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}
.w-80px {
    width: 80px !important;
}
.icon-input {
    position: relative;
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
.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

/* This bridges the gap so you can mouse into the tooltip without it disappearing */
.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: 0;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 100%;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

/* CSS Triangles - see Trevor's post */
.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}
.custom-bg {
    background: #e9ecef;
}
#invoice_table .header{
    border: 1px solid white !important;
    padding-top: 15px;
}
#invoice_table td b{
    font-size:10px;
}
#invoice_table th,
#invoice_table th{
    white-space: nowrap;
}
.input_size{
    font-size:10px;
    height:30px !important;
}
</style>
