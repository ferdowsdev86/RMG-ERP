<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row" style="display: grid; grid-template-columns: repeat(6, 1fr);">
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.type" :options="types"
                                            label="key" :reduce="type=>type.value"
                                            :id="'type'"></v-select>
                                <label :for="'type'">Type</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label mb-0">
                                <v-select v-model="fields.bill_type" :options="bill_types"
                                            label="key" :reduce="type=>type.value"
                                            :id="'bill_type'"></v-select>
                                <label :for="'bill_type'">Bill Type</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.units" @input="getCostCenter"
                                            label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id"
                                            id="unit_id"></v-select>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label mb-0">
                                <v-select v-model="supplier_key" :options="suppliers"
                                            label="name" :reduce="sup=>sup.key"
                                            id="supplier_id" @input="setSupplier"></v-select>
                                <label for="supplier_id">Supplier</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label mb-0">
                                <input class="form-control" id="bill_no" type="text" v-model.lazy="fields.bill_no" />
                                <label for="bill_no">Bill No.</label>
                            </div>
                        </div>


                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required mb-0 text-right">
                                <button type="button" class="btn btn-sm btn-outline-success mr-3" @click="getListData"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger" @click="refreshTable"><i class="fa fa-refresh"></i></button>
                            </div>
                        </div>
                    </div>


                    <div class="row mt-3">
                        <div class="col-md-12 py-0">
                            <div class="table-container bill_section py-0" style="max-height: calc(100vh - 250px);overflow: scroll;">
                                <table class="table table-sm table-bordered my-0 py-0">
                                    <thead class="bg-primary">
                                        <tr class="sticky-header">
                                            <th class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox mr-1">
                                                    <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                    <label class="custom-control-label" for="select_all"></label>
                                                </div>
                                            </th>
                                            <th  class="text-center">SL</th>
                                            <th  class="text-center">Bill Type</th>
                                            <th  class="text-center">Unit</th>
                                            <th  class="text-center">Bill No</th>
                                            <th  class="text-center" v-if="fields.bill_type !== 2">PO No</th>
                                            <th  class="text-center">Supplier</th>
                                            <th  class="text-center">Bill Date</th>
                                            <th  class="text-center">Bill Amount</th>
                                            <th  class="text-center">{{ fields.type === 1 ? 'Vat' : 'Tax' }} Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="loader">
                                            <tr>
                                                <td  :colspan="fields.bill_type !== 2 ? 10 : 9" class="text-center"><i class="fa fa-spinner fa-spin text-primary fa-3x"></i></td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="billList.length > 0">
                                                <tr v-for="(bill,i) in billList" :key="i">
                                                    <td class="text-center">
                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox mr-1">
                                                            <input type="checkbox" class="custom-control-input" :id="`select_all_${bill.key}`" @change="select_single_item()" v-model="fields.bills" :value="bill">
                                                            <label class="custom-control-label" :for="`select_all_${bill.key}`"></label>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">{{ ++i }}</td>
                                                    <td class="text-center">{{ bill.bill_type }}</td>
                                                    <td class="text-center">{{ bill.unit_name }}</td>
                                                    <td class="text-center">{{ bill.bill_no }}</td>
                                                    <td class="text-center" v-if="fields.bill_type !== 2">{{ bill.po_no }}</td>
                                                    <td class="text-center">{{ bill.supplier }}</td>
                                                    <td class="text-center">{{ dateFormat(bill.bill_date) }}</td>
                                                    <td class="text-right">{{ numberFormat(bill.bill_amount) }}</td>
                                                    <td class="text-right">{{ numberFormat(bill.payable_amount) }}</td>
                                                </tr>
                                                <tr class="sticky-footer bg-primary">
                                                    <td :colspan="fields.bill_type !== 2 ? 9 : 8" class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ numberFormat(totalAmount) }}</b></td>
                                                </tr>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-2 pt-3">
                            <div class="form-group has-required has-float-label mb-0">
                                <input class="form-control" id="date" type="date" v-model="fields.date" />
                                <label>Date</label>
                            </div>
                        </div>
                        <div class="col-md-2  pt-3">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.payment_type" :options="payments_types"
                                            label="key" :reduce="type=>type.value"
                                            :id="'payment_type'"></v-select>
                                <label :for="'payment_type'">Payment Method</label>
                            </div>
                        </div>
                        <div class="col-md-3  pt-3" v-if="fields.payment_type && fields.payment_type === 1">
                            <div class="form-group has-float-label has-required mb-0">
                                <select class="form-control" v-model="fields.cash_ledger" placeholder="Select Please..." id="cash_ledger" style="line-height: 25px;">
                                    <option value="">Select Cash Ledger</option>
                                    <optgroup v-for="(option, k) in attributes.cash_ledgers" :key="k" v-bind:label="option.name">
                                        <option v-for="(cl_val, kk) in option.coas" :key="kk" :value="cl_val.id">
                                            [{{ cl_val.code }}] {{ cl_val.name }}
                                        </option>
                                    </optgroup>
                                </select>
                                <label for="cash_ledger">Cash Ledger</label>
                            </div>
                        </div>
                        <div class="col-md-3  pt-3" v-if="fields.payment_type && fields.payment_type === 2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <v-select
                                    v-model="fields.bank_account_id"
                                    :options="attributes.bank_accounts"
                                    label="name" id="bank_account_id"
                                    :reduce="(ba) => ba.id"
                                    placeholder="Select Please..."
                                ></v-select>
                                <label for="bank_account_id">Bank Account</label>
                            </div>
                        </div>
                        <div class="col-md-3  pt-3">
                            <div class="form-group has-float-label select-search-group has-required">
                                <v-select v-model="fields.cost_center_id" :options="cost_center_list" 
                                    id="cost_center_id" label="name"
                                    :reduce="(acc) => acc.id"
                                    placeholder="Select Please...">
                                </v-select>
                                <label for="bank_account_id">Cost Center</label>
                            </div>
                        </div>
                        <div class="text-right pt-3 col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-primary" @click="save"  :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <PaymentJournal v-if="journalModal" :vat_tax="0" :entry_ids="entry_ids" :item="journal_data" @hideModal="journalModal = false" />
    </div>
</template>
<script>
import PaymentJournal from '../../Bill-Booking/PaymentJournal.vue';
export default {
    name: "VatTaxPayment",
    components: {PaymentJournal},
    data() {
        return {
            loader: false,
            btnLoader: false,
            btnDisable: false,
            bill_types:[{key:'Purchase',value:1},{key:'Service',value:2}],
            payments_types:[{key:'Cash',value:1},{key:'Cheque',value:2}],
            types:[{key:'Vat',value:1},{key:'Tax',value:2}],
            journalModal: false,
            journal_data:{},
            entry_ids: [],
            suppliers:[],
            cost_center_list: [],
            fields: {
                type: "",
                unit_id:"",
                bill_type: "",
                payment_type: "",
                supplier_id: "",
                supplier_type: "",
                bill_no: "",
                date: "",
                bills: [],
                total_amount: "",
                bank_account_id:"",
                cash_ledger: "",
                cost_center_id:""
            },
            supplier_key:'',
            bills:[],
            selectAll:false,

        };
    },
    props: ["attributes"],
    created() {
        this.fields.type = 1;
        this.getSupplierList();
    },
    computed:{
        billList()
        {
            let bills = JSON.parse(JSON.stringify(this.bills));
            return bills;
        },
        totalAmount()
        {
            this.fields.total_amount =  this.fields.bills.length > 0 ? Math.ceil(this.fields.bills.reduce((total,item) => parseFloat(total) + parseFloat(item.payable_amount||0),0)) : 0;
            return this.fields.total_amount;
        }
    },
    methods: {
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.fields.bills = [];
            if(this.selectAll && this.billList.length > 0)
            {
                this.fields.bills = this.billList;
            }
        },
        select_single_item()
        {
            this.selectAll = this.fields.bills.length === this.billList.length ? true : false;
        },

        async getCostCenter(){
            this.fields.cost_center_id = "";
            this.cost_center_list = [];
            if(this.fields.unit_id){
                await axios.get('/get-cost-centers/'+this.fields.unit_id)
                .then((rsp) => {
                    console.log(rsp);
                    this.cost_center_list = rsp.data.cost_center;
                })
                .catch((error) => {
                    console.log(error);
                });
            }
        },

        async getListData() {
            if(this.fields.type)
            {
                this.loader = true;
                this.bills = [];
                this.selectedBills = [];
                this.selectAll = false;
                let search_params = {...this.fields};
                delete search_params.bills;
                delete search_params.total_amount;
                await axios
                    .post('/accounting/vat-tax-payment-data', search_params)
                    .then((res) => {
                        this.bills = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }else{
                $.notify('Please select type','error');
            }

        },
        setSupplier()
        {
            if(this.supplier_key)
            {
                const supplier = this.suppliers.find(item => item.key === this.supplier_key);
                this.fields.supplier_id = supplier.id.split('-')[0];
                this.fields.supplier_type = supplier.supplier_type;
            }else{
                this.fields.supplier_id = '';
                this.fields.supplier_type = '';
            }
        },
        async getSupplierList() {
            this.suppliers = [];
            await axios
                .get('/all-supplier-list', {
                    params: {
                        terms: 1
                    }
                })
                .then((res) => {
                    console.log(res);
                    this.suppliers = res.data;
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        refreshTable() {
            this.fields = {
                type: "",
                unit_id:"",
                bill_type: "",
                payment_type: "",
                supplier_id: "",
                bill_no: "",
                date: "",
                bills: [],
                total_amount: "",
                bank_account_id:"",
                cash_ledger: "",
                cost_center_id:""
            };
            this.fields.type = 1;
            this.bills = [];
            this.selectedBills = [];
            this.selectAll = false;
        },

        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.date)
            {
                flag = true;
                $.notify('Please select date!','error');
            }
            if(!this.fields.payment_type)
            {
                flag = true;
                $.notify('Please select payment type!','error');
            }
            if(!this.fields.cost_center_id)
            {
                flag = true;
                $.notify('Please select cost center!','error');
            }
            if(this.fields.payment_type && this.fields.payment_type === 2)
            {
                if(!this.fields.bank_account_id)
                {
                    flag = true;
                    $.notify('Please select bank account!','error');
                }
            }
            if(this.fields.payment_type && this.fields.payment_type === 1)
            {
                if(!this.fields.cash_ledger)
                {
                    flag = true;
                    $.notify('Please select cash ledger!','error');
                }
            }
            if(!this.fields.total_amount && parseFloat(this.fields.total_amount) == 0)
            {
                flag = true;
                $.notify('Total amount must be greater than 0!','error');
            }

            if(this.fields.bills.length == 0)
            {
                flag = true;
                $.notify('Please checked at least one bill!','error');
            }
            if(!flag)
            {
                this.btnDisable = true;
                this.btnLoader =true;
                await axios.post("/accounting/vat-tax-payment-store",this.fields).then((response) => {
                    this.btnDisable = false;
                    this.btnLoader  = false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status === 'success') {
                        this.journal_data = response.data.entry;
                        console.log(this.journal_data);
                        this.journalModal = true;
                        this.refreshTable();
                    }
                });

            }
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
        }

    },
};
</script>
<style scoped>
.sticky-header{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #089bab;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 999;
    background: #089bab;
}
.custom-control-input:checked~.custom-control-label::before{
    border-color: #ff6a00 !important;
    background-color: #ff6a00 !important;
}
</style>
