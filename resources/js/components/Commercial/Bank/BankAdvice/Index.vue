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
                                        Export Entry List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">
                                    <div class="col-md-12 report-header">
                                        <div style="
                                                text-align: center;
                                                width: 100%;
                                            ">
                                            <h5 style="
                                                    margin: 0;
                                                    font-size: 16px;
                                                ">
                                                <b>Export Entry List</b>
                                            </h5>
                                        </div>
                                    </div>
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
                                                    <a v-if="
                                                            parseInt(
                                                                item.status
                                                            ) === 0
                                                        " type="button"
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
                                                    </a>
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
            <div class="modal-dialog modal-lg right-modal-width" role="document">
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
                                            <table class="table table-bordered" id="invoice_table">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="4" class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <v-select v-model="fields.bill_no" :filterable="false" @input="getBankAdviceData" :options="bankAdvices" label="bl_no"
                                                                    :reduce="(bank_advice) => bank_advice.bl_no" @search="onSearch" id="file_no" placeholder="Search Bill No. ...">
                                                                        <template slot="no-options">Type To Search Bill No. ...</template>
                                                                    </v-select>
                                                                    <label for="file_no">Bill No.</label>
                                                                    <small v-if="errors.bill_no" class="text-danger">{{ errors.bill_no[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0"></td>
                                                        <td class="header px-0">
                                                             <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="text" id="fc_percentage" class="form-control" v-model="fields.fc_percentage" autocomplete="off" />
                                                                    <label for="fc_percentage">Fc (%)</label>
                                                                    <small v-if="errors.fc_percentage" class="text-danger">{{ errors.fc_percentage[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="text" id="cd_percentage" class="form-control" v-model="fields.cd_percentage" autocomplete="off" />
                                                                    <label for="cd_percentage">Cd (%)</label>
                                                                    <small v-if="errors.cd_percentage" class="text-danger">{{ errors.cd_percentage[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="text" id="tax_rate" class="form-control" v-model="fields.tax_rate" autocomplete="off" />
                                                                    <label for="tax_rate">Tax Rate</label>
                                                                    <small v-if="errors.tax_rate" class="text-danger">{{ errors.tax_rate[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="text" id="rmg_percentage" class="form-control" v-model="fields.rmg_percentage" autocomplete="off" />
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
                                                                    <input type="text" id="dollar_rate" class="form-control" v-model="fields.dollar_rate" autocomplete="off" />
                                                                    <label for="dollar_rate">Rate</label>
                                                                    <small v-if="errors.dollar_rate" class="text-danger">{{ errors.dollar_rate[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="header px-0">
                                                            <div class="col-md-12 px-1 pt-0 pb-3">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="date" id="date" class="form-control" v-model="fields.date" autocomplete="off" />
                                                                    <label for="date">Date</label>
                                                                    <small v-if="errors.date" class="text-danger">{{ errors.date[0] }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="bg-primary">
                                                        <td class="text-center"><b>SL.</b></td>
                                                        <td class="text-center"><b>File No.</b></td>
                                                        <td class="text-center"><b>Invoice No.</b></td>
                                                        <td class="text-center"><b>Value</b></td>
                                                        <td class="text-center"><b>Rim Value</b></td>
                                                        <td class="text-center"><b>Fc Amount</b></td>
                                                        <td class="text-center"><b>Cd Amount</b></td>
                                                        <td class="text-center"><b>Tax At Source</b></td>
                                                        <td class="text-center"><b>Rmg Fund</b></td>
                                                        <td class="text-center"><b>Fcc Charge</b></td>
                                                        <td class="text-center"><b>Dad Amount</b></td>
                                                        <td class="text-center" style="width:80px;"><b>Rate</b></td>
                                                        <td class="text-center"><b>RDT</b></td>
                                                    </tr>
                                                    <tr v-show="fields.invoice_list.length" v-for="(invoice,i) in fields.invoice_list" :key="i">
                                                        <td class="text-center">{{ invoice.sl }}</td>
                                                        <td class="text-center">{{ invoice.file_no }}</td>
                                                        <td class="text-center">{{ invoice.invoice_no }}</td>
                                                        <td class="text-right">{{ invoice.invoice_value }}</td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.rim_value" class="form-control text-right input_size bg-white" :id="`rim_value_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.fc_amount" class="form-control text-right input_size bg-white" :id="`fc_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.cd_amount" class="form-control text-right input_size bg-white" :id="`cd_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.tax_at_source" class="form-control text-right input_size bg-white" :id="`tax_at_source_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.rmg_fund" class="form-control text-right input_size bg-white" :id="`rmg_fund_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.fcc_charge" class="form-control text-right input_size bg-white" :id="`fcc_charge_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.dad_amount" class="form-control text-right input_size bg-white" style="width:80px;" :id="`dad_amount_${i}`">
                                                        </td>
                                                        <td class="table-warning">
                                                            <input type="text" v-model="invoice.rate" class="form-control text-right input_size bg-white" :id="`rate_${i}`">
                                                        </td>
                                                        <td>{{ invoice.rdt }}</td>
                                                    </tr>
                                                    <tr v-show="!fields.invoice_list.length">
                                                        <td colspan="13" class="text-center text-danger">No Data Available</td>
                                                    </tr>

                                                    
                                                </tbody>
                                                <tfoot>
                                                    <tr class="bg-primary">
                                                        <td colspan="3"><b>Total</b></td>
                                                        <td class="text-right"><b>{{ fields.total_invoice_value }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_rim_value }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_fc_amount }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_cd_amount }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_tax_at_source }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_rmg_fund }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_fcc_charge }}</b></td>
                                                        <td class="text-right"><b>{{ fields.total_dad_amount }}</b></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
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
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    @click="
                                        modalType === 'Add' ? save() : update()
                                    ">
                                    <i class="las la-check"></i>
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


    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "BankAdvice",
    components: {
        // ViewModal,
    },
    data() {
        return {
            loader: true,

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
            headers: [ ],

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

    },

    methods: {
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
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
             axios
                .get(
                    `/commercial/bank/bank-advice-invoice-list/${this.fields.bill_no}`
                )
                .then((response) => {
                    if (response.data.status === 'success') {
                        this.fields.dollar_rate = response.data.dollar_rate;
                        this.fields.fc_percentage = response.data.fc_percentage;
                        this.fields.cd_percentage = response.data.cd_percentage;
                        this.fields.rmg_percentage = response.data.rmg_percentage;
                        this.fields.tax_rate = response.data.tax_rate;
                        this.fields.date = response.data.bl_date;
                        if(response.data.invoice_list.length)
                        {
                            this.invoice_list = [];
                            this.invoice_list = response.data.invoice_list;
                        }
                        

                    } else {
                        $.notify("No Data Found", "error");
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },

        addItem() {
            this.fields = {
                id: "",
                bill_no: "",
                dollar_rate: "",
                fc_percentage: "",
                cd_percentage: "",
                rmg_percentage: "",
                tax_rate: "",
                date: this.attributes.current_date,
                invoice_list: [{
                    sl:'',file_no:'',file_id:'',bill_no:'',invoice_no:'',invoice_value:'',
                    rim_value:'',fc_amount:'',cd_amount:'',tax_at_source:'',rmg_fund:'',fcc_charge:'',dad_amount:'',rate:'',rdt:'',
                }],

                total_invoice_value: 0,
                total_rim_value: 0,
                total_fc_amount: 0,
                total_cd_amount: 0,
                total_tax_at_source: 0,
                total_rmg_fund: 0,
                total_fcc_charge: 0,
                total_dad_amount: 0,

            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Bank Advice Add`;
            this.errors = {};
            this.loader = false;
        },

        calculateTotalValue() {
            let sum_value = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                sum_value += item.amount ? parseFloat(item.amount) : 0;
            });
            this.fields.total_amend_amount = sum_value;
        },
        editItem(item,index)
        {

        },
        viewItem(item)
        {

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
.input_size{
    font-size:10px;
    height:30px !important;
}
</style>
