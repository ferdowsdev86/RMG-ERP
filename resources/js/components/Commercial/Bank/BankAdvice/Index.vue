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
                    <div class="modal-header d-flex">
                        <div class="col-md-7 p-0 d-flex">
                            <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                {{ modalTitle }}
                            </h5>
                        </div>
                        <div class="col-md-5 p-0 text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog = false">
                                    <i class="las la-times"></i> Close
                                </button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" :disabled="btnLoader"
                                    @click="
                                        modalType === 'Add' ? save() : update()
                                    ">
                                    <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-check-circle'"></i>
                                    {{
                                        modalType === "Add" ? "Save" : "Update"
                                    }}
                                </button>
                            </div>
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
                                    <div class="panel" v-else>
                                        <div class="com-md-12">
                                            <table class="table table-bordered table-sm w-100">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th>Bill No</th>
                                                        <th>Bank</th>
                                                        <th>File No.</th>
                                                        <th>FC (%)</th>
                                                        <th>CD (%)</th>
                                                        <th>FCY (%)</th>
                                                        <th>Tax Rate (%)</th>
                                                        <th>RMG (%)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <template v-if="modalType === 'Add'">
                                                                <v-select v-model="fields.bill_no" :filterable="false" @input="getBankAdviceData" :options="bankAdvices" label="bank_bill_no"
                                                                :reduce="(bank_advice) => bank_advice.bank_bill_no" @search="onSearch" id="file_no" style="width:200px;" placeholder="Search Bill No. ...">
                                                                    <template slot="no-options">Type To Search Bill No. ...</template>
                                                                </v-select>
                                                            </template>
                                                            <template v-else>
                                                                <input type="text" id="bill_no" class="form-control text-left" v-model="fields.bill_no" readonly />
                                                            </template>
                                                        </td>
                                                        <td><input type="text" id="bank_name" class="form-control" v-model="fields.bank_name" readonly /></td>
                                                        <td><input type="text" id="file_no" class="form-control" v-model="fields.file_no" readonly /></td>
                                                        <td><input type="text" id="fc_percentage" class="form-control text-right" @input="fcPercentage()" v-model="fields.fc_percentage" autocomplete="off" /></td>
                                                   
                                                        <td><input type="text" id="cd_percentage" class="form-control text-right" @input="cdPercentage(fields)" v-model="fields.cd_percentage" autocomplete="off" /></td>
                                                        
                                                        <td><input type="text" id="fcy_percentage" class="form-control text-right" @input="fcyPercentage(fields)" v-model="fields.fcy_percentage" autocomplete="off" /></td>
                                                        
                                                        <td> <input type="text" id="tax_rate" class="form-control text-right" @input="taxRate(fields)" v-model="fields.tax_rate" autocomplete="off" /></td>
                                                      
                                                        <td> <input type="text" id="rmg_percentage" class="form-control text-right" @input="rmgPercentage(fields)" v-model="fields.rmg_percentage" autocomplete="off" /></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="com-md-12">
                                            <table class="table table-bordered table-sm  w-100" id="invoice_table" >
                                                <thead>
                                                    <tr class="text-center sticky-head">
                                                        <th>SL.</th>
                                                        <th>Invoice No.</th>
                                                        <th>Value <br>($)</th>
                                                        <th>Rim Value <br>($)</th>
                                                        <th>Fc Amount <br>($)</th>
                                                        <th>Cd Amount <br>($)</th>
                                                        <th>FCY Amount <br>($)</th>
                                                        <th>Tax At <br>Source (৳)</th>
                                                        <th>Rmg Fund <br>(৳)</th>
                                                        <th>Fcc Charge <br>($)</th>
                                                        <th>Discount/RF Amount <br>($)</th>
                                                        <th>Discount/RF <br>Settlement <br>Amount ($)</th>
                                                        <th>Int. Rate (%) <br>($)</th>
                                                        <th>Int. Amount <br>($)</th>
                                                        <th>Stl Amount <br>($)</th>
                                                        <th>Bank Charge <br>($)</th>
                                                        <th>Dad Amount <br>($)</th>
                                                        <th>Rate <br>(৳)</th>
                                                        <th>RDT</th>
                                                    </tr>
                                                    <tr class="sticky-head2">
                                                        <td class="py-0 px-2">
                                                            <div class="form-check"  v-if="modalType === 'Add'">
                                                            <input class="form-check-input" type="checkbox" v-model="isCheckAll" @click='checkAll()' id="defaultCheck1">
                                                            <label class="form-check-label" for="defaultCheck1"></label>
                                                            </div>
                                                        </td>
                                                        <th class="py-0 px-2">Total</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_invoice_value }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_rim_value }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_fc_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_cd_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_fcy_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_tax_at_source }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_rmg_fund }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_fcc_charge }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_discount_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_discount_settlement_amount }}</th>
                                                        <th></th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_interest_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_stl_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_bank_charge_amount }}</th>
                                                        <th class="text-right py-0 px-2">{{ fields.total_dad_amount }}</th>
                                                        
                                                        <th class="py-2 px-2">
                                                            <input type="text" id="dollar_rate" style="width: 45px;" class="form-control text-right" @input="dollarRate(fields)" v-model="fields.dollar_rate" autocomplete="off" />
                                                        </th>
                                                        <th class="py-2 px-2">
                                                            <input type="date" id="date" class="form-control" style="width: 100px;" v-model="fields.date" @change="setRDT" autocomplete="off" />
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-show="invoice_data.length" v-for="(invoice,i) in invoice_data" :key="i">
                                                        <td class="text-center" >
                                                            <div class="form-check"  v-if="modalType === 'Add'">
                                                            <input class="form-check-input" type="checkbox" v-model="invoice_list" @change="updateCheckAll()" :value="invoice.planning_child_id" :id="`flexCheckDefault_${i}`">
                                                            <label class="form-check-label" :for="`flexCheckDefault_${i}`">{{ i+1 }}</label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" style="white-space: nowrap;">{{ invoice.invoice_no }} {{ Number(invoice.type) === 2 ? ' (Discount)' : Number(invoice.type) === 3 ? ' (RF)' : ''}}</td>
                                                        <td class="text-right">{{ invoice.invoice_value }}</td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.rim_value" @input="calculateFccValue(invoice)" class="text-right form-control" :id="`rim_value_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.fc_amount" @input="calculateDadValue(invoice)" class="text-right form-control" :id="`fc_amount_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.cd_amount" @input="calculateDadValue(invoice)" class="text-right form-control" :id="`cd_amount_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.fcy_amount" @input="calculateDadValue(invoice)" class="text-right form-control" :id="`fcy_amount_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.tax_at_source" @input="calculateTotalValue()" class="text-right form-control" :id="`tax_at_source_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.rmg_fund" @input="calculateTotalValue()" class="text-right form-control" :id="`rmg_fund_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.fcc_charge" @input="calculateTotalValue()" class="text-right form-control" :id="`fcc_charge_${i}`">
                                                        </td>

                                                        <td class="text-right py-0 px-2">
                                                            {{ invoice.discount_amount }}
                                                        </td>
                                                        <td class="text-right table-info py-0 px-2">
                                                            <input type="text" v-model="invoice.discount_settlement_amount" @input="calculateDadValue(invoice)" class="text-right form-control bg-white" :id="`discount_settlement_amount_${i}`">
                                                        </td>
                                                        <td class="text-right">
                                                            <input type="text" v-model="invoice.interest_rate" @input="calculateTotalValue()" class="text-right form-control" :id="`interest_rate_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2" style="background: #fff8b6;">
                                                            <input type="text" v-model="invoice.interest_amount" @input="calculateDadValue(invoice)" class="text-right form-control bg-white" :id="`interest_amount_${i}`">
                                                        </td>
                                                       
                                                        <td class="py-0 px-2"  style="background: #f7c6c5;">
                                                            <input type="text" v-model="invoice.stl_amount" @input="calculateDadValue(invoice)" class="text-right form-control bg-white" :id="`stl_amount_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2"  style="background: #c8c5f7;">
                                                            <input type="text" v-model="invoice.bank_charge_amount" @input="calculateDadValue(invoice)" class="text-right form-control bg-white" :id="`bank_charge_amount_${i}`">
                                                        </td>
                                                         <td class="py-0 px-2" style="background:#c7eed8;">
                                                            <input type="text" v-model="invoice.dad_amount" @input="calculateTotalValue()" class="text-right form-control bg-white" :id="`dad_amount_${i}`">
                                                        </td>
                                                        <td class="py-0 px-2">
                                                            <input type="text" v-model="invoice.rate" style="width: 45px;" class="text-right form-control" :id="`rate_${i}`">
                                                        </td>
                                                        <td class="text-center" style="white-space: nowrap;width: 100px;">
                                                            <input type="date" v-model="invoice.rdt" :id="`rdt_${i}`" :max="current_date" class="text-right form-control">
                                                        </td>
                                                        
                                                    </tr>
                                                    <tr v-show="!fields.invoice_list.length">
                                                        <td :colspan="modalType === 'Add' ? 18 : 17" class="text-center text-danger">No Data Available</td>
                                                    </tr>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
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
import moment from "moment-timezone";
import ViewModal from "./ViewModal.vue";
import { max } from "lodash";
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
            error_msg:"",
            current_date:null,
        };
    },
    props: ["attributes"],

    created() {
        this.tableData = this.attributes.bank_advice;
        this.current_date = moment().format('YYYY-MM-DD');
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
                            console.log(bill.invoice_list);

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
                total_discount_settlement_amount: 0,
                total_stl_amount: 0,
                total_bank_charge_amount: 0,

            };
            this.btnDisable = this.btnLoader = false;
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Bank Advice Add`;
            this.errors = {};
            this.loader = false;
        },
        dadAmount(item)
        {
            item.dad_amount = (parseFloat(item.rim_value||0) - (parseFloat(item.fc_amount||0)+parseFloat(item.cd_amount||0)+parseFloat(item.fcy_amount||0)+parseFloat(item.discount_settlement_amount||0)+parseFloat(item.interest_amount||0)+parseFloat(item.stl_amount||0)+parseFloat(item.bank_charge_amount||0))).toFixed(2);
        },
        fcPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.fc_amount = parseFloat(item.rim_value * (this.fields.fc_percentage/100)).toFixed(2);
                this.dadAmount(item);
            });
            this.calculateTotalValue();
        },
        cdPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.cd_amount = parseFloat(item.rim_value * (this.fields.cd_percentage/100)).toFixed(2);
                this.dadAmount(item);
            });
            this.calculateTotalValue();
        },
        fcyPercentage()
        {
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.fcy_amount = parseFloat(item.rim_value * (this.fields.fcy_percentage/100)).toFixed(2);
                this.dadAmount(item);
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
            invoice.fcc_charge = (parseFloat(invoice.invoice_value||0) - parseFloat(invoice.rim_value||0)).toFixed(2);
            invoice.fc_amount = parseFloat(invoice.rim_value * ((this.fields.fc_percentage||0)/100)).toFixed(2);
            invoice.cd_amount = parseFloat(invoice.rim_value * ((this.fields.cd_percentage||0)/100)).toFixed(2);
            invoice.fcy_amount = parseFloat(invoice.rim_value * ((this.fields.fcy_percentage||0)/100)).toFixed(2);

            this.calculateDadValue(invoice);
        },
        calculateDadValue(item)
        {
            item.dad_amount = (parseFloat(item.rim_value||0) - (parseFloat(item.fc_amount||0)+parseFloat(item.cd_amount||0)+parseFloat(item.fcy_amount||0)+parseFloat(item.discount_settlement_amount||0)+parseFloat(item.interest_amount||0)+parseFloat(item.stl_amount||0)+parseFloat(item.bank_charge_amount||0))).toFixed(2);
            this.calculateTotalValue();
        },

        calculateTotalValue() {
            const totalFields = {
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
                total_discount_settlement_amount: 0,
                total_stl_amount: 0,
                total_bank_charge_amount: 0,
            };

            const keysMap = {
                total_invoice_value: 'invoice_value',
                total_rim_value: 'rim_value',
                total_fc_amount: 'fc_amount',
                total_cd_amount: 'cd_amount',
                total_fcy_amount: 'fcy_amount',
                total_tax_at_source: 'tax_at_source',
                total_rmg_fund: 'rmg_fund',
                total_fcc_charge: 'fcc_charge',
                total_dad_amount: 'dad_amount',
                total_interest_amount: 'interest_amount',
                total_discount_amount: 'discount_amount',
                total_discount_settlement_amount: 'discount_settlement_amount',
                total_stl_amount: 'stl_amount',
                total_bank_charge_amount: 'bank_charge_amount',
            };

            Object.values(this.fields.invoice_list).forEach(item => {
                if (item.checked === true) {
                    for (const [totalKey, fieldKey] of Object.entries(keysMap)) {
                        totalFields[totalKey] += parseFloat(item[fieldKey] || 0);
                    }
                }
            });

            // Assign totals to this.fields with formatting
            for (const key in totalFields) {
                this.fields[key] = totalFields[key].toFixed(2);
            }
        },
        setRDT(){
            Object.values(this.fields.invoice_list).forEach((item) => {
                item.rdt = this.fields.date;
            });
        },
        save() {

            if(this.btnLoader)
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
                this.fields.invoice_list.forEach(item => {
                    if(item.checked)
                    {
                        checked_count++;
                    }
                });
                if(checked_count === 0)
                {
                    $.notify("Please checked invoice",'error');
                }


                if(checked_count > 0)
                {
                    this.btnLoader = true;
                    axios
                    .post("/commercial/bank/bank-advice", this.fields)
                    .then((res) => {
                        this.btnLoader = false;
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

#invoice_table th{
    white-space:nowrap !important;
    padding: 2px !important;
    vertical-align: middle !important;
}
.sticky-head{
    position:sticky;
    left:0;
    top:0;
    background: #fff;
    color:black;
}
.sticky-head2{
    position:sticky;
    left:0;
    top:25px;
    background: #fff;
    color:black;
}
.input-box{
    border-radius: 5px;
    border: none;
    background: #f5f9ff;
    box-shadow: inset 4px 4px 6px #c8ccd1, inset -4px -4px 6px #f0f5fa;
    padding: 3px;
    margin: 3px;
    width: 90%;
}
.form-control{
    height: 25px !important;
    border-radius: 5px !important;
    line-height: 35px;
    font-size: 11px;
    color: #000;
    padding: 2px;
    font-weight: 500;
}
.table th,.table td{font-size: 11px !important;}
.table td{font-weight: 500;}
</style>
