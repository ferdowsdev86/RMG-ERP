<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                        <v-col>
                            <!-- <v-card> -->

                            <div class="panel-heading">
                            <v-card-title class="custom-header">
                                Import C&F Bill List
                                <v-spacer></v-spacer>
                                <v-text-field
                                class="search-modify"
                                v-model="search"
                                append-icon="mdi-magnify"
                                label="Search"
                                single-line
                                hide-details
                                ></v-text-field>
                            </v-card-title>
                            </div>

                            <div class="panel-body" id="printArea">
                                <div class="col-md-12 report-header">
                                    <div style="text-align:center;width:100%;"><h5 style="margin:0;font-size:16px;"><b>Bank Acceptance Entry List</b></h5></div>
                                </div>
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2 table table-bordered">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }" class="hidden-print">
                                        <div class="btn-group">
                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                                <i class="las la-cog action-icon-group"></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="editItem(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                </a> -->
                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="viewItem(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                </a>
                                                <a class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="deleteItem(item, tableData.indexOf(item))"><i class="fa fa-trash text-danger"></i> <span class="text-black">Delete</span>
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

        <div id="right_modal_item" v-if="showModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="showModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        
                                        <div class="form-group col-md-4 col-sm-4 has-required has-float-label">
                                            <v-select v-model="fields.file_id" :filterable="false" @input="getBillAcceptanceList" :options="fileList" label="file_no" :reduce="file=>file.file_id" @search="onSearchFile" id="lc_number" placeholder="type to search File No. ...">
                                            <template slot="no-options">
                                                Type to search File No. ...
                                            </template>
                                            </v-select>
                                            <label for="bank_id" >File No.</label>
                                            <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-4 col-sm-4 has-required has-float-label">
                                            <input type="text" id="bank_id" class="form-control" v-model="fields.bank" readonly autocomplete="off" />
                                            <label for="bank_id" >Bank</label>
                                            <small v-if="errors.bank" class="text-danger">{{ errors.bank[0] }}</small>
                                        </div>
                                        <div class="form-group col-md-4 col-sm-4 has-required has-float-label">
                                            <input type="text" id="payment_date" class="form-control" v-model="fields.payment_date" readonly autocomplete="off" />
                                            <label for="payment_date" >Date</label>
                                            <small v-if="errors.payment_date" class="text-danger">{{ errors.payment_date[0] }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div class="row mx-1" style="overflow-y:scroll;">
                                        <table class="table table-bordered table-sm">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th class="text-center">Bill No.</th>
                                                    <th class="text-center">L/C No.</th>
                                                    <th class="text-center">BBK Ref. No.</th>
                                                    <th class="text-center">Value</th>
                                                    <th class="text-center wd100">Exchange Rate</th>
                                                    <th class="text-center wd100">Assesment Value</th>
                                                    <th class="text-center wd100">Miscellaneous Cost</th>
                                                    <th class="text-center wd100">C&F Commission</th>
                                                    <th class="text-center wd100">Vat</th>
                                                    <th class="text-center wd100">Part Delivery Charge</th>
                                                    <th class="text-center wd100">Total Amount</th>
                                                    <th class="text-center"><i class="ace-icon fa fa-trash text-white"> </i></th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody>
                                                <tr v-show="fields.dad.length" v-for="(dad,i) in fields.dad" :key="i">
                                                    <td class="text-center">{{ dad.entry_no }}</td>
                                                    <td class="text-left">{{ dad.lc_number }}</td>
                                                    <td class="text-right">{{ dad.bbk_reference_no }}</td>
                                                    <td class="text-right">{{ parseFloat(dad.due_amount).toFixed(2) }}</td>
                                                    <td class="text-right">
                                                        <input type="text" class="form-control text-right" style="margin:0 auto;" v-model="dad.ex_rate">
                                                    </td>
                                                    <td class="text-right">
                                                        <input type="text" @input="calculateTotal(i)" class="form-control text-right" style="margin:0 auto;" v-model="dad.assesment_value">
                                                        <small v-if="errors[`dad.${i}.assesment_value`]" class="text-danger">{{ errors[`dad.${i}.assesment_value`][0] }}</small>
                                                    </td>
                                                    <td class="text-right">
                                                        <input type="text" @input="calculateTotal(i)" class="form-control text-right" style="margin:0 auto;" v-model="dad.miscellaneous_cost">
                                                        <small v-if="errors[`dad.${i}.miscellaneous_cost`]" class="text-danger">{{ errors[`dad.${i}.miscellaneous_cost`][0] }}</small>
                                                    </td>
                                                    <td class="text-right">
                                                        <input type="text" @input="calculateTotal(i)" class="form-control text-right" style="margin:0 auto;" v-model="dad.cnf_commission">
                                                        <small v-if="errors[`dad.${i}.cnf_commission`]" class="text-danger">{{ errors[`dad.${i}.cnf_commission`][0] }}</small>
                                                    </td>
                                                    <td class="text-right">
                                                        <input type="text" @input="calculateTotal(i)" class="form-control text-right" style="margin:0 auto;" v-model="dad.vat">
                                                        <small v-if="errors[`dad.${i}.vat`]" class="text-danger">{{ errors[`dad.${i}.vat`][0] }}</small>
                                                    </td>
                                                    <td class="text-right">
                                                        <input type="text" @input="calculateTotal(i)" class="form-control text-right" style="margin:0 auto;" v-model="dad.part_delivery_charge">
                                                        <small v-if="errors[`dad.${i}.part_delivery_charge`]" class="text-danger">{{ errors[`dad.${i}.part_delivery_charge`][0] }}</small>
                                                    </td>
                                                    
                                                    <td class="text-right">
                                                        <input type="text" class="form-control wd100 text-right" style="margin:0 auto;" v-model="dad.amount" readonly>
                                                        <small v-if="errors[`dad.${i}.amount`]" class="text-danger">{{ errors[`dad.${i}.amount`][0] }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="Remove"
                                                        data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeBillFromPaymentList(i)">
                                                        <i class="ace-icon fa fa-trash"> </i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr v-show="!fields.dad.length"><td colspan="10" class="text-center">No Records</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="showModal = false"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"><i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <!-- Bill List Modal -->
        <div id="splTrack-modal" v-if="billModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title font-weight-bold">File No. {{ fields.file_no }} Bill List</h4>
                        <div class="icon-input">
                            <input
                            class="form-control float-right"
                            style="width: 250px"
                            type="text"
                            v-model="searchValue" placeholder="Search..."
                            />
                            <i class="fa fa-search"></i>
                        </div>

                    </div>
                    <form id="sampleModal">
                        <div class="modal-body p-0">
                            <div class="col-md-12 p-0">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Bill No.</th>
                                            <th class="text-center">L/C No.</th>
                                            <th class="text-center">BBK Reference No.</th>
                                            <th class="text-center">Value</th>
                                            <!-- <th class="text-center">Acc. Date</th>
                                            <th class="text-center">Due Date</th> -->
                                            <!-- <th class="text-center">Diff</th> -->
                                            <th>Check</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!billList.length" colspan="7" class="text-center text-danger">No Bill Found</tr>
                                    
                                        <tr v-show="billList.length" v-for="(bill,index) in bill_list" :key="index">
                                            <td class="text-center">{{ bill.entry_no }}</td>
                                            <td class="text-center">{{ bill.lc_number }}</td>
                                            <td class="text-center">{{ bill.bbk_reference_no }}</td>
                                            <td class="text-right">{{ bill.due_amount }}</td>
                                            <!-- <td class="text-center">{{ bill.acceptance_date }}</td>
                                            <td class="text-center">{{ bill.due_date }}</td>
                                            <td class="text-right">{{ bill.diff }}</td> -->
                                            <td class="text-center cursor-pointer" >
                                                <input type="checkbox" name="bill" :value="bill" v-model="checkedBill" :id="'bill_'+index">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12 text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="billModal = false">Close</button> 
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="confirmBillToPay()">Confirm</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Bill List Modal -->

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"><h6 class="delete_title">Are you sure you want to delete <br> {{ fields.lc_number }}?</h6></v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <button text @click="dialogDelete = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                <button text @click="deleteConfirm" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
       <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false"  />
    </div><!-- /.page-content -->
</template>

<script>
import ViewModal from './ViewModal';
export default {
    name: "BankAcceptanceEntry",
    components: {
        ViewModal
    },
    data() {
        return {
            filterLCNumberInput: "",
            dialogDelete: false,
            dialog: false,
            showModal: false,
            modalType:'Add',
            modalTitle:'',
            viewModal:false,
            editModal:false,
            billModal:false,
            fields:{
                file_id:'',
                file_no:'',
                bank:'',
                payment_date:'',
                dad:[]
            },
            fileList:[],
            billList:[],
            search:'',
            checkedBill:[],
            errors:{},
            searchValue: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bank",
                    value: "bank_name",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "L/C Number",
                    value: "lc_number",
                    align: "left",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Date",
                    value: "transaction_date",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bill No.",
                    value: "entry_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Bill Amount",
                    value: "payable_amount",
                    align: "right",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },

                // {
                //     text: "Acceptance Date",
                //     value: "acceptance_date",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                
                // {
                //     text: "Due Date",
                //     value: "due_date",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                // {
                //     text: "Diff",
                //     value: "diff",
                //     align: "center",
                //     // width: "25%",
                //     filterable: true,
                //     divider: true,
                // },
                {
                    text: "Paid Amount",
                    value: "amount",
                    align: "right",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            viewData:[],
            editData:[],
            editIndex:'',
        };
    },
    props: ['attributes'],

    created() {
        this.tableData = this.attributes.import_bill;
        this.editIndex = '';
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
        bill_list()
        {
            let resultArray = this.billList;
            if (this.searchValue != "" && this.searchValue) {
               resultArray = resultArray.filter((item) => {
                return (
                    item.entry_no
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                    item.lc_number
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                    item.bbk_reference_no
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                    JSON.stringify(item.due_amount)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        )
                    );
                });
            }
            return resultArray;
        }
    },

    methods: {

        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        addItem(){
            this.modalType='Add',
            this.modalTitle='Import C&F Bill',
            this.fileList=[];
            this.billList=[];
            this.checkedBill=[];
            this.errors={};
            this.fields={
                file_id:'',
                file_no:'',
                bank:'',
                payment_date:this.attributes.date,
                dad:[]
            }
            this.showModal = true;
        },

        save(){
            if(this.fields.dad.length > 0)
            {
                axios.post('/commercial/import/import-bill-entry',this.fields)
                .then(res => {
                    if(res.data.status === true)
                    {
                        Object.values(res.data.value).forEach((item) => {
                            this.filteredData.unshift(item);
                        });
                        
                        $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                        this.showModal=false;
                    }else{
                        this.errors = res.data.errors;
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }else{
                $.notify('Please insert bill payment data!','error');
            }
            
        },
        editItem(data, k)
        {
            try{
                axios.get('/commercial/import/import-bill-entry/edit/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.editData = response.data.data;
                            this.editIndex = k;
                            this.editModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        update(data)
        {   
            // axios.post('btb/update',data)
            // .then(res => {
            //     if(res.data.status === true)
            //     {
                    var k = this.editIndex;
                    this.filteredData[k].lc_date = data.value.lc_date;
                    this.filteredData[k].lc_status = data.value.lc_status;
                    this.filteredData[k].lc_currency = data.value.lc_currency;
                    this.filteredData[k].lc_period = data.value.lc_period;
                    this.filteredData[k].from_date_name = data.value.from_date_name;
                    this.filteredData[k].interest = data.value.interest;
                    this.filteredData[k].lc_type_name = data.value.lc_type_name;
                    this.filteredData[k].supplier_period = data.value.supplier_period;
                    this.filteredData[k].bbk_reference_no = data.value.bbk_reference_no;
                    this.filteredData[k].close_date = data.value.close_date;
                    this.editModal=false;
                    // $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    
                // }else{
                //     this.errors = res.data.errors;
                // }
            // })
            // .catch(err=>{
            //     console.log(err);
            // });
        },
        viewItem(data)
        {
            this.viewData = [];
            this.viewData = data;
            this.viewModal = true;
        },

        deleteItem(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.lc_number = data.lc_number;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('btb/delete/'+this.fields.id)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e)
            }
        },

        onSearchFile(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/import/import-bill-entry-file?search=${search}`)
                .then(response => {
                    this.fileList = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        getBillAcceptanceList()
        {
            this.billList = [];
            this.fields.bank = "";
            this.fields.file_no = "";
            this.fields.dad = [];
            
            
            if(this.fileList.length)
            {
                if(this.fields.file_id)
                {
                    if(!this.fileList.filter((item) => parseInt(item.file_id) === parseInt(this.fields.file_id))[0].accept_bills.length)
                    {
                        $.notify('No Data Found For This File','error');
                    }else{
                        this.billList = this.fileList.length > 0 ? this.fileList.filter((item) => parseInt(item.file_id) === parseInt(this.fields.file_id))[0].accept_bills : [];
                        this.fields.file_no = this.fileList.length > 0 ? this.fileList.filter((item) => parseInt(item.file_id) === parseInt(this.fields.file_id))[0].file_no : "";
                        this.fields.bank = this.fileList.length > 0 ? this.fileList.filter((item) => parseInt(item.file_id) === parseInt(this.fields.file_id))[0].bank_name : "";
                        this.billModal = true;
                        this.checkedBill=[];
                    }
                }
                
            }
        },
        confirmBillToPay()
        {
            if(this.checkedBill.length > 0)
            {
                this.fields.dad = this.checkedBill;
                this.billModal = false;
            }else{
                this.fields.dad = [];
                $.notify('Please checked at least one bill to pay','error');
            }
            
        },
        removeBillFromPaymentList(i)
        {
            this.fields.dad.splice(i, 1);
        },
        calculateTotal(i)
        {
            // let total_amount = 0;
            this.fields.dad[i].amount = 0;
            this.fields.dad[i].amount += this.fields.dad[i].assesment_value ? parseFloat(this.fields.dad[i].assesment_value) : 0;
            this.fields.dad[i].amount += this.fields.dad[i].miscellaneous_cost ? parseFloat(this.fields.dad[i].miscellaneous_cost) : 0;
            this.fields.dad[i].amount += this.fields.dad[i].cnf_commission ? parseFloat(this.fields.dad[i].cnf_commission) : 0;
            this.fields.dad[i].amount += this.fields.dad[i].vat ? parseFloat(this.fields.dad[i].vat) : 0;
            this.fields.dad[i].amount += this.fields.dad[i].part_delivery_charge ? parseFloat(this.fields.dad[i].part_delivery_charge) : 0;
            // total_amount = (assesment_value + miscellaneous_cost + cnf_commission + vat + part_delivery_charge);

            // console.log(assesment_value +'\n'+ miscellaneous_cost +'\n'+ cnf_commission +'\n'+ vat +'\n'+ part_delivery_charge+'\n'+total_amount);

            if(this.fields.dad[i].amount > parseFloat(this.fields.dad[i].due_amount))
            {
            //     this.fields.dad[i].amount = total_amount;
            //     console.log(this.fields.dad[i].amount,total_amount);
            // }else{
                this.fields.dad[i].amount = 0;
                $.notify('Toatl amount must be less than or equal to bill value!','error');
            }
        },

    }
};
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
    height: 20px !important;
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
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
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
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
{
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
.form-group{
    margin-bottom: 0px !important;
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
</style>
