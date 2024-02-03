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
                                        RTGS List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">

                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template #item.gate_in_code="{ item }">
                                            <a
                                                @click="
                                                    color_wise_insertion(item)
                                                "
                                                style="color: #3490dc;"
                                            >
                                                {{ item.gate_in_code }}
                                            </a>
                                        </template>

                                        <template v-slot:item.actions="{ item }">
                                            <div class="btn-group">
                                                <a type="button" class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    title="Action">
                                                    <i class="las la-cog action-icon-group"></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a type="button"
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
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-3 col-sm-4 px-1 py-0 pb-3" v-if="modalType === 'Add'">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.from_bank_id" @input="checkSameBank();setBranchList();" :options="attributes.banks" label="bank_name"
                                                            :reduce="from_bank=>from_bank.id" id="from_bank_id" placeholder="Type to search bank ...">
                                                        <template slot="no-options">
                                                        Type to search bank ...
                                                        </template>
                                                        </v-select>
                                                        <label for="from_bank_id" >From Bank</label>
                                                        <small v-if="errors.from_bank_if" class="text-danger">{{ errors.from_bank_if[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-4 px-1 py-0 pb-3" v-else>
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control" id="from_bank_name" v-model="fields.from_bank_name" readonly>
                                                        <label for="from_bank_name" >From Bank</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.fbb_id" :options="fbb" label="branch_name"
                                                            :reduce="bb=>bb.id" id="bank_branch_id" placeholder="Type to search bank branch ...">
                                                        <template slot="no-options">
                                                        Type to search bank branch ...
                                                        </template>
                                                        </v-select>
                                                        <label for="bank_branch_id" >From Bank Branch</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-4 px-1 py-0 pb-3" v-if="modalType === 'Add'">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.to_bank_id" @input="checkSameBank();getFromBankInvoices()" :options="attributes.banks" label="bank_name"
                                                            :reduce="to_bank=>to_bank.id" id="to_bank_id" placeholder="Type to search bank ...">
                                                        <template slot="no-options">
                                                        Type to search bank ...
                                                        </template>
                                                        </v-select>
                                                        <label for="to_bank_id" >To Bank</label>
                                                        <small v-if="errors.to_bank_if" class="text-danger">{{ errors.to_bank_if[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-4 px-1 py-0 pb-3" v-else>
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control" id="to_bank_name" v-model="fields.to_bank_name" readonly>
                                                        <label for="to_bank_name" >To Bank</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control" id="from_bank_ac" v-model="fields.from_bank_ac">
                                                        <label for="from_bank_ac" >From Bank A/C No.</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control" id="to_bank_ac" v-model="fields.to_bank_ac">
                                                        <label for="to_bank_ac" >To Bank A/C No.</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="date" class="form-control" id="date" v-model="fields.date">
                                                        <label for="date" >Date</label>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-sm" id="invoice_table">
                                                <thead>
                                                    <th class="bg-primary text-white font-weight-bold text-center">Action</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center">Swift Ref</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center">File No.</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center">Contract/ELC No.</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center">Invoice No.</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center">Exp No.</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center">Invoice Value</th>
                                                    <th class="bg-primary text-white font-weight-bold text-center" style="width:155px;">TT Received</th>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(sr,i) in fields.invoice_list">
                                                        <tr v-for="(invoice,j) in sr.invoices"  :key="i+'_'+j">
                                                            <td v-if="j === 0" :rowspan="sr.invoices.length">
                                                                <button type="button" class="btn btn-xs btn-primary text-white mr-2"
                                                                    data-toggle="tooltip" data-placement="top" title="Invoice List"
                                                                    @click="showInvoiceList(i)"><i class="ace-icon fa fa-th-list bigger-120"></i>
                                                                </button>
                                                                <button type="button" v-if="i !== 0"  data-toggle="tooltip"
                                                                data-placement="top"
                                                                title="Remove"
                                                                data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeSwiftRef(i)">
                                                                <i class="ace-icon fa fa-trash"> </i>
                                                                </button>

                                                            </td>
                                                            <td v-if="j === 0" :rowspan="sr.invoices.length"><input type="text" class="form-control" v-model="sr.swift_ref" :id="`swift_ref_${i}`"></td>
                                                            <td>{{ invoice.file_no }}</td>
                                                            <td>{{ invoice.sc_no }}</td>
                                                            <td>{{ invoice.invoice_no }}</td>
                                                            <td>{{ invoice.exp_no }}</td>
                                                            <td class="text-right">$ {{ invoice.amount }}</td>
                                                            <td v-if="j === 0" class="text-center" :rowspan="sr.invoices.length"><input type="text" @input="calculateGrandTotalValue" v-model="sr.total_amount" class="form-control text-right" style="width:150px;margin: 0 auto;" /></td>

                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <td>
                                                            <button type="button" :disabled="invoices.length > 0 ? false : true"
                                                            class="btn btn-xs btn-success"
                                                            @click="AddMoreSwiftRef"
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title="Show Invo List"
                                                            data-original-title="Show PI List"
                                                            >
                                                            <i class="ace-icon fa fa-plus-circle"></i>
                                                            </button>
                                                        </td>
                                                        <td class="text-right font-weight-bold" colspan="6">Issue RTGS</td>
                                                        <td class="text-center font-weight-bold"><input type="text" v-model="fields.total_amount" class="form-control text-right" style="width:150px;margin: 0 auto;" /></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="row" v-for="(attention,i) in fields.attention" :key="i">
                                                <div class="col-md-5 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control" :id="`name_${i}`" v-model="attention.name">
                                                        <label :for="`name_${i}`"  v-if="i === 0">Attention</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-1 col-sm-4 px-1 py-0 pb-3" v-if="i !== 0">
                                                    <div class="form-group has-required has-float-label">
                                                        <button type="button" @click="removeAttention(i)" class="btn btn-sm btn-danger"><i class="fa fa-minus-circle"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group has-required has-float-label">
                                                    <button type="button" @click="addAttention" class="btn btn-sm btn-success"><i class="fa fa-plus-circle"></i></button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 p-0 mt-3"><label for="address" class="p-0">Short Notes</label></div>
                                                <div class="col-md-12 px-0">
                                                    <div class="form-group has-float-label">
                                                        <Editor v-model="fields.description"
                                                                    api-key="faf0twj1mmowjxpb93929wl92zrhfrz3fk7q13nb8546k86o"
                                                                    :init="{
                                                                        height: 250,
                                                                        menubar: false,
                                                                        plugins: [
                                                                        'advlist autolink lists link charmap print preview anchor',
                                                                        'searchreplace visualblocks code fullscreen',
                                                                        'insertdatetime media table paste code help wordcount','table advtable tableofcontents'
                                                                        ],
                                                                        toolbar:
                                                                        'undo redo | formatselect | bold italic backcolor | \
                                                                        alignleft aligncenter alignright alignjustify | \
                                                                        bullist numlist outdent indent | removeformat | help | table tableofcontents'
                                                                    }"
                                                                    />

                                                    </div>
                                                </div>
                                            </div>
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
                                    @click="save()">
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

         <!-- Start :: PI List Modal -->
         <div id="splTrack-modal" v-if="invoice_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0 bg-primary">
                        <div class="col-md-8 p-0 m-0">
                            <h4 class="modal-title text-white">Invoice List</h4>
                        </div>
                        <div class="icon-input col-md-4 p-0 m-0">
                            <input class="form-control float-right bg-white" style="width: 250px" type="text"
                                v-model="searchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px;height: 50vh;overflow: scroll;">
                            <div class="container p-o">
                                <table class="table table-bordered m-0 c-table table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center sticky-head bg-primary" width="25px">SL</th>
                                            <th class="text-center sticky-head bg-primary">File No.</th>
                                            <th class="text-center sticky-head bg-primary">Buyer</th>
                                            <th class="text-center sticky-head bg-primary">Contract/ELC No.</th>
                                            <th class="text-center sticky-head bg-primary">Invoice No.</th>
                                            <th class="text-center sticky-head bg-primary">Exp No.</th>
                                            <th class="text-center sticky-head bg-primary">Invoice Value</th>
                                            <th class="text-center sticky-head bg-primary" style="padding-bottom: 0px;">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll()' />
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!invoices.length">
                                            <td colspan="8" class="text-center text-danger">
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr v-show="invoices.length" v-for="(invoice, i) in invoiceList" :key="i">
                                            <td class="text-center">{{ i + 1 }}</td>
                                            <td class="text-left">{{ invoice.file_no }}</td>
                                            <td class="text-left">{{ invoice.buyer }}</td>
                                            <td class="text-left">{{ invoice.sc_no }}</td>
                                            <td class="text-left">{{ invoice.invoice_no }}</td>
                                            <td class="text-left">{{ invoice.exp_no }}</td>
                                            <td class="text-right">{{ parseFloat(invoice.amount).toFixed(2) }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" v-model="checkedInvoice" :value="invoice.export_master_id"
                                                 @change="updateCheckAll" :id="`invoice_${invoice.export_master_id}`" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <table class="table table-borderless m-0 c-table table-sm">
                                <tbody>
                                    <tr>
                                        <td width="25%"></td>
                                        <td width="50%">
                                            <div class="col-md-12 p-0">
                                                <div class="row">
                                                    <div class="col-md-5"></div>
                                                    <div class="col-md-2"></div>
                                                    <div class="col-md-5">
                                                        <div class="form-group has-float-label m-0">
                                                            <label for="total_qty" >Total Value</label>
                                                            <input type="text" id="total_qty" class="form-control text-right" v-model="total_invoice_value" autocomplete="off" readonly />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td width="25%">
                                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                @click="invoice_dialog = false">
                                                Close
                                            </button>
                                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                @click="confirmSelectedInvoice()">
                                                Confirm
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: PI List Modal -->

        <ViewModal
            v-if="viewModal"
            :item="viewData"
            @hideModal="viewModal = false"/>
    </div>
    <!-- /.page-content -->
</template>

<script>
import Editor from '@tinymce/tinymce-vue'
import ViewModal from "./ViewModal.vue";
export default {
    name: "RTGS",
    components: {
        ViewModal,Editor
    },
    data() {
        return {
            loading:false,
            loader: true,
            invoice_dialog: false,
            viewModal: false,
            totalDesserts: 0,
            options: {},
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            searchValue: "",
            fields: {},
            errors: {},
            tableData: [],
            files: [],
            consignments: [],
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
                    value: "code",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "From Bank",
                    value: "from_bank",
                    align: "left",
                    // width: "20%",
                    filterable: false,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "To Bank",
                    value: "to_bank",
                    align: "left",
                    // width: "20%",
                    filterable: false,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Amount",
                    value: "total_amount",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Date",
                    value: "date",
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
            invoices:[],
            checkedInvoice:[],
            editIndex:'',
            viewData:{},
            index:'',
            swift_ref_index:0,
            total_invoice_value:0,
            isCheckAll:false,
            fbb:[],//From Bank Branch
        };
    },
    props: ["attributes"],
    watch: {
        options: {
            handler() {
                this.getDataLoad();
            },
            deep: true,
        },
        search() {
            this.getDataLoad();
        },
    },
    computed: {
        filteredData() {
            return this.tableData;
        },
        invoiceList() {
            let resultArray = this.invoices;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.file_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.buyer?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.sc_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.invoice_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.exp_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
    },

    methods: {
        getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get("/commercial/bank/rtgs-list", {
                    params: {
                        search: self.search,
                        columns: self.headers,
                        sortBy: sortBy[0],
                        sortDesc: sortDesc[0],
                        page: page,
                        itemsPerPage: itemsPerPage,
                    },
                })
                .then((response) => {
                    // console.log(response.data);
                    self.tableData = response.data.data;
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                    if(self.search.trim().length === 9 && self.tableData.length === 1){
                        let item = self.tableData[0];
                        this.color_wise_insertion(item);
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        getFromBankInvoices(){
            this.invoices = [];
            this.fields.invoice_list = [];
            this.AddMoreSwiftRef();
            axios.get(`/commercial/bank/rtgs-bank-invoice-list/${this.fields.to_bank_id}`)
            .then(response => {
                this.invoices = response.data;
                if(this.invoices.length > 0)
                {
                    this.swift_ref_index = 0;
                    this.showInvoiceList(0);
                }
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },
        addAttention()
        {
            this.fields.attention.push({name:""});
        },
        checkSameBank(){
            if(this.fields.from_bank_id && this.fields.to_bank_id)
            {
                if(parseInt(this.fields.from_bank_id) === parseInt(this.fields.to_bank_id))
                {
                    this.fields.to_bank_id = '';
                    $.notify('From bank and to bank must be different!','error');
                }
            }
        },
        setBranchList()
        {
            if(this.fields.from_bank_id)
            {
                this.fields.fbb_id = '';
                this.fbb = [];
                this.fbb = this.attributes.bank_branches[this.fields.from_bank_id];
                this.fields.fbb_id = this.fbb.length === 1 ? this.fbb[0].id : '';
            }
        },
        removeAttention(i)
        {
            if (this.fields.attention.length !== 1) {
                this.fields.attention.splice(i, 1);
            }
        },
        AddMoreSwiftRef(){
            this.fields.invoice_list.push({
                id:"",
                swift_ref:"",
                invoices:[{
                    file_id:"",file_no:"",buyer:"",sc_no:"",export_master_id:"",invoice_no:"",
                    exp_no:"",amount:0
                }],
                total_amount:0
            });
            let index = parseInt(this.fields.invoice_list.length) - 1;
            if(index !== 0)
            {
                if(!this.fields.invoice_list[index - 1].swift_ref)
                {
                    this.removeSwiftRef(index);
                    $.notify('Please fillup swift ref information!','error');
                }
            }

        },
        removeSwiftRef(i)
        {
            if (this.fields.invoice_list.length !== 1) {
                this.fields.invoice_list.splice(i, 1);
            }
        },
        showInvoiceList(i)
        {
            this.isCheckAll = false;
            this.total_invoice_value = 0;
            this.swift_ref_index = i;
            this.checkedInvoice = [];
            Object.values(this.fields.invoice_list[i].invoices).forEach((item) => {
                if(item.export_master_id)
                {
                    this.checkedInvoice.push(item.export_master_id);
                }
            });
            if(this.invoices.length === this.checkedInvoice.length){
                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
            this.invoice_dialog = true;
            if(this.checkedInvoice.length > 0)
            {
                this.calculateCheckedInvoiceValue();
            }

        },

        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedInvoice = [];
            if(this.isCheckAll){ // Check all
                Object.values(this.invoices).forEach((item) => {
                    if(item.export_master_id)
                    {
                        this.checkedInvoice.push(item.export_master_id);
                    }
                });
            }else{
                this.checkedInvoice = [];
            }
            this.calculateCheckedInvoiceValue();
        },
        updateCheckAll()
        {
            if(this.invoices.length === this.checkedInvoice.length){
                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
            this.calculateCheckedInvoiceValue();
        },
        calculateCheckedInvoiceValue()
        {
            let total_invoice_value = 0;
            if (this.checkedInvoice.length > 0) {
                Object.values(this.checkedInvoice).forEach((item) => {
                    let invoice_data = this.invoices.filter((invoice) => {
                        return parseInt(invoice.export_master_id) == parseInt(item);
                    })[0];
                    total_invoice_value += invoice_data.amount ? parseFloat(invoice_data.amount) : 0;
                });
            }
            this.total_invoice_value = (total_invoice_value).toFixed(2);
        },
        confirmSelectedInvoice() {

            if (this.checkedInvoice.length > 0) {
                this.fields.invoice_list[this.swift_ref_index].invoices = [];
                let total_amount = 0;
                Object.values(this.checkedInvoice).forEach((item) => {
                    let invoice_data = this.invoices.filter((invoice) => {
                        return parseInt(invoice.export_master_id) == parseInt(item);
                    })[0];
                    this.fields.invoice_list[this.swift_ref_index].invoices.push(invoice_data);
                    total_amount += parseFloat(invoice_data.amount);
                });
                this.fields.invoice_list[this.swift_ref_index].total_amount = parseFloat(total_amount).toFixed(2);
                this.checkedInvoice = [];
                this.calculateTotalValue();
                this.invoice_dialog = false;
            } else {
                $.notify("Please checked at least one PI!", "error");
            }
        },


        calculateTotalValue()
        {
            let grand_total_amount = 0;
            Object.values(this.fields.invoice_list).forEach((item) => {
                let total_amount = 0;
                Object.values(item.invoices).forEach((invoice) => {
                    total_amount += invoice.amount ? parseFloat(invoice.amount) : 0;
                });
                item.total_amount = total_amount.toFixed(2);
                grand_total_amount += total_amount;
            });
            this.fields.total_amount = parseFloat(grand_total_amount).toFixed(2);
            this.fields.rtgs_amount = parseFloat(grand_total_amount).toFixed(2);
        },

        calculateGrandTotalValue()
        {
            let grand_total_amount = 0;
            Object.values(this.fields.invoice_list).forEach((item) => {
                grand_total_amount +=  item.total_amount ? parseFloat(item.total_amount) : 0;
            });
            this.fields.total_amount = parseFloat(grand_total_amount).toFixed(2);
            this.fields.rtgs_amount = parseFloat(grand_total_amount).toFixed(2);
        },

        addItem() {
            this.loader = true;
            this.fields = {
                id: "",
                from_bank_id:"",
                fbb_id:"",
                from_bank_ac:"",
                to_bank_id:"",
                to_bank_ac:"",
                attention: [{name:""}],
                description: "",
                date: this.attributes.current_date,
                invoice_list: [{
                    id:"",
                    swift_ref:"",
                    invoices:[{
                        file_id:"",file_no:"",buyer:"",sc_no:"",export_master_id:"",invoice_no:"",
                        exp_no:"",amount:0
                    }],
                    total_amount:0
                }],
                rtgs_amount: 0,
                total_amount: 0,
            };
            this.swift_ref_index = 0;
            setTimeout(() => {
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `RTGS Add`;
                this.errors = {};
                this.loader = false;
            }, 1000);

        },

        save() {
            if(!this.fields.from_bank_id){
                $.notify('From bank is required','error');
            }else if(!this.fields.fbb_id){
                 $.notify('From Bank Branch is required','error');
            }else if(!this.fields.to_bank_id){
                 $.notify('To Bank is required','error');
            }else if(!this.fields.from_bank_ac){
                 $.notify('From Bank A/C No. is required','error');
            }else if(!this.fields.to_bank_ac){
                 $.notify('To Bank A/C No. is required','error');
            }else if(!this.fields.date){
                 $.notify('Date is required','error');
            }else if(parseFloat(this.fields.total_amount) <= 0){
                 $.notify('Total Issue RTGS must be greater than 0!','error');
            }else{
                axios
                .post("/commercial/bank/rtgs", this.fields)
                .then((res) => {
                    console.log(res.data,this.modalType);
                    if (res.data.type === 'success') {
                        if(this.modalType === 'Add')
                        {
                            location.reload();
                            // this.filteredData.push(res.data.value);
                        }else{
                            let data = res.data.value;
                            this.filteredData[this.editIndex].id = data.id;
                            this.filteredData[this.editIndex].code = data.code;
                            this.filteredData[this.editIndex].from_bank = data.from_bank;
                            this.filteredData[this.editIndex].fbb_id = data.fbb_id;
                            this.filteredData[this.editIndex].to_bank = data.to_bank;
                            this.filteredData[this.editIndex].total_amount = data.total_amount;
                            this.filteredData[this.editIndex].date = data.date;
                        }
                        this.dialog = false;
                    }
                    $.notify(res.data.message,res.data.type);
                }).catch((err) => {
                    console.log(err);
                });
            }
        },

        editItem(item,index)
        {
            this.editIndex = index;
            this.loader = true;
            this.invoices = [];
            this.fields = {};
            this.fbb = [];
            axios
                .get(`/commercial/bank/rtgs/${item.id}/edit`)
                .then((response) => {

                    if(response.data.type === 'success')
                    {
                        // const invoice_list = response.data.data;

                        this.fbb = this.attributes.bank_branches[item.from_bank_id];
                        this.fields = {
                            id: item.id,
                            from_bank_id: item.from_bank_id,
                            fbb_id: item.fbb_id,
                            from_bank_name: item.from_bank,
                            from_bank_ac: item.from_bank_ac,
                            to_bank_id: item.to_bank_id,
                            to_bank_name: item.to_bank,
                            to_bank_ac: item.to_bank_ac,
                            attention: JSON.parse(item.attention),
                            description: item.description,
                            date: this.attributes.current_date,
                            invoice_list: response.data.rtgs_ref,
                            rtgs_amount: item.rtgs_amount,
                            total_amount: item.total_amount,
                        };
                        this.invoices = response.data.invoices;
                        this.dialog = true;
                        this.modalType = "Edit";
                        this.modalTitle = `${item.code} - RTGS Edit`;
                        this.errors = {};
                        this.loader = false;
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }
                })
                .catch((error) => {
                    this.errors = true;
                });
        },

        viewItem(item)
        {
            this.viewData = {};
            try {
                axios
                    .get("/commercial/bank/rtgs/" + item.id)
                    .then((response) => {
                        this.viewData = response.data.master_data;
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
#invoice_table th,.c-table th,
#invoice_table td,.c-table td{
    white-space: nowrap;
}
.input_size{
    font-size:10px;
    height:30px !important;
}

#application,.tox-tinymce{padding-top: 5px !important;}
</style>
