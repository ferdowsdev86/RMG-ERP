<template>
    <div>
        <div class="card mb-3">
            <div class="card-header py-1">
                <h3 class="card-title mb-0 font-weight-bold">
                    <i class="fa fa-list"></i> PO Bills 
                </h3>
            </div>
            <!-- Table -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <v-select multiple v-model="filter.unit_id" :options="attrs.units"
                                label="hr_unit_short_name" :reduce="u => u.hr_unit_id" placeholder="Select Units" />
                            <label>Units</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <v-select multiple v-model="filter.supplier_id" :options="attrs.suppliers"
                                label="name" :reduce="s => s.id" placeholder="Select Supplier" />
                            <label>Suppliers</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <input class="form-control" v-model="filter.bill_no">
                            <label>Bill No</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <input class="form-control" v-model="filter.amount">
                            <label>Amount</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success btn-sm" @click="getList(1)">
                            <i class="fa fa-search"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" @click="getList(2)">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="col-md-2" v-if="multipleBills">
                        <button class="btn btn-success btn-sm" @click="doApprove" :disabled="btnLoader"><i class="fa fa-spin fa-spinner" v-if="btnLoader"></i> Approve</button>
                    </div>
                </div>
                
                <div v-if="loading" class="animationLoading">
                    <div id="container-loader">
                        <div id="one"></div>
                        <div id="two"></div>
                        <div id="three"></div>
                    </div>
                    <div id="four"></div>
                    <div id="five"></div>
                    <div id="six"></div>
                    <div id="seven"></div>
                </div>
                <template v-else>
                    <div v-if="rspData.length" class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0 nowrap">
                                    <thead class="bg-primary text-center text-white sticky-head">
                                        <tr>
                                            <th>Sl</th>
                                            <th>
                                                <input type="checkbox" v-model="allChecked" @change="toggleAll">
                                            </th>
                                            <th>Unit</th>
                                            <th>Department</th>
                                            <th>Supplier</th>
                                            <th>PO No</th>
                                            <th>Bill No</th>
                                            <th>Amount</th>
                                            <th>Bill Date</th>
                                            <th>Input Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in rspData" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" v-model="dt.checked">
                                            </td>
                                            <td class="text-center">{{ dt.unit }}</td>
                                            <td>{{ dt.dept }}</td>
                                            <td>{{ dt.supplier }}</td>
                                            <td>
                                                <a class="text-primary" @click="po_view(dt)">
                                                    {{ dt.po_no }}
                                                </a>
                                            </td>
                                            <td class="text-center">{{ dt.bill_no }}</td>
                                            <td class="text-right">
                                                {{ numberFormat(dt.bill_amount) }}
                                            </td>
                                            <td class="text-center">{{ dt.bill_date }}</td>
                                            <td class="text-center">{{ dt.created_at }}</td>
                                        </tr>
                                        <tr v-if="rspData.length == 0">
                                            <td colspan="9" class="text-danger text-center">
                                                No Record Found
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </template>                
            </div>
        </div>

        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">PO Details</h4>
                        <button @click="confirmDialog = false" type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <label class="col-lg-2 font-weight-bold">Supplier</label>
                            <div class="col-lg-4">{{ poInfo.supplier }}</div>
                            <label class="col-lg-2 font-weight-bold text-right">PO No</label>
                            <div class="col-lg-4">{{ poInfo.po_no }}</div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="bg-primary text-center">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">Item</th>
                                            <th class="py-1">Unit Price</th>
                                            <th class="py-1">Qty</th>
                                            <th class="py-1">Sub Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt,i) in poItems" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td>{{ dt.item }}</td>
                                            <td class="text-right">
                                                {{ numberFormat(dt.unit_price) }}
                                            </td>
                                            <td class="text-center">{{ dt.qty }}</td>
                                            <td class="text-right">
                                                {{ numberFormat(dt.sub_total) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th class="py-1 text-right" colspan="3">Gross Total</th>
                                            <th class="py-1 text-center">
                                                {{ numberFormat(total_qty) }}
                                            </th>
                                            <th class="py-1 text-right">
                                                {{ numberFormat(total_sub) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="py-1 text-right" colspan="3">(-) Discount</th>
                                            <th class="py-1 text-center"></th>
                                            <th class="py-1 text-right">
                                                {{ numberFormat(poInfo.discount) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="py-1 text-right" colspan="3">(+) VAT</th>
                                            <th class="py-1 text-center"></th>
                                            <th class="py-1 text-right">
                                                {{ numberFormat(poInfo.vat) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="py-1 text-right" colspan="3">Net Total</th>
                                            <th class="py-1 text-center"></th>
                                            <th class="py-1 text-right">
                                                {{ numberFormat(Number(total_sub) + Number(poInfo.vat) - Number(poInfo.discount)) }}
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <!-- <div class="container">
                            <div class="row">
                                <div class="col-3 text-right">
                                    <b>Bill Approve &nbsp;&nbsp;: </b>
                                </div>

                                <div class="col-2 text-right mr-0 pr-1">
                                    <b class="text-success">Approve </b>
                                </div>

                                <div class="col-1 mt-1 ml-0 pl-0">
                                    <input type="checkbox" v-model="fields.bill_approve" @change="approveChanged">
                                </div>

                                <div class="col-2 text-right mr-0 pr-1">
                                    <b class="text-danger">Reject </b>
                                </div>

                                <div class="col-1 mt-1 ml-0 pl-0">
                                    <input type="checkbox" v-model="fields.bill_reject" @change="rejectChanged">
                                </div>
                                <div class="col-12 mt-2">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <textarea class="form-control" rows="2" v-model="fields.comment" id="comment"></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    <!-- <div class="modal-footer text-right">
                        <button type="button" class="btn btn-danger btn-sm text-white" @click="confirmDialog = false"><i class="fa fa-times" aria-hidden="true"></i> Close</button>
                        <button  type="button" class="btn btn-success btn-sm text-white" @click="statusChange(1)" :disabled="btnLoader">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> Confirm
                        </button>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { filter } from 'lodash';

export default {
    name: "LocalBills",
    props: ["attrs"],
    data() {
        return {
            url: window.location.origin,
            loading: false,
            confirmDialog: false,
            btnLoader: false,
            allChecked: false,
            multipleBills: false,

            rspData: [],
            poItems: [],
            poInfo: {},
            fields: {
                bill_approve: false,
                bill_reject: false,
                comment: "",
                bill_id: "",
                selectedBills: []
            },
            filter: {
                unit_id: [],
                bill_no: '',
                amount: '',
                supplier_id: ''
            },
        };
    },
    computed: {
        total_qty(){
            return this.poItems.reduce((sum, item) => {
                return sum + Number(item.qty);
            }, 0);
        },
        total_sub(){
            return this.poItems.reduce((sum, item) => {
                return sum + Number(item.sub_total);
            }, 0);
        }
    },
    created(){
        this.getList();
    },
    watch: {
        rspData: {
            handler(val) {
                this.allChecked = val.every(item => item.checked);
                // at least one checked
                this.multipleBills = val.some(item => item.checked);
            },
            deep: true
        }
    },
    methods: {
        po_view(dt){
            this.poInfo = dt;
            this.confirmDialog = true;
            this.poItems = Object.values(dt.po_items);
            console.log(dt);
        },
        doApprove(){
            this.fields.selectedBills = this.rspData.filter(item => item.checked);
            this.statusChange();
        },
        toggleAll() {
            this.rspData.forEach(item => {
                item.checked = this.allChecked;
            });
        },
        approveChanged() {
            if (this.fields.bill_approve) {
                this.fields.bill_reject = false;
            }
        },
        rejectChanged() {
            if (this.fields.bill_reject) {
                this.fields.bill_approve = false;
            }
        },
        statusChange(){
            if(this.btnLoader){
                return;
            }
            this.btnLoader =true;
            axios.post("/pms/management/local-bill-status", this.fields).then((response) => {
                this.btnLoader  = false;
                $.notify(response.data.message,response.data.type);
                if (response.data.type === 'success') {
                    this.getList();
                    this.fields = {
                        bill_approve: false,
                        bill_reject: false,
                        comment: "",
                        bill_id: "",
                        selectedBills: []
                    };
                    this.confirmDialog = false;
                }
            });
        },
        approveBill(dt){
            this.confirmDialog = true;
            this.fields.bill_id = dt.id;
        },
        getList(val = null) {
            this.loading = true;
            this.rspData = [];
            if(val == 2){
                this.filter = {
                    unit_id: [],
                    bill_no: '',
                    amount: '',
                    supplier_id: ''
                };
            }

            axios
            .get('/pms/management/local-bills-data', {params: this.filter})
            .then(res => {
                this.loading = false;
                this.rspData = res.data.map(item => ({
                    ...item,
                    checked: false
                }));
                console.log(this.rspData);
                console.log(this.rspData.length);
            })
            .catch(() => {
                this.loading = false;
                $.notify("Failed to load data", "error");
            });
        },
        numberFormat(val) {
            let num = Number(val);

            if (isNaN(num)) {
                num = 0;
            }

            return num.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        }
    }
};
</script>

<style scoped>
.sticky-head {
    position: sticky;
    top: 0;
    z-index: 5;
}

.has-float-label label {
    font-size: 12px;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.text-right {
    text-align: right !important;
}
input.form-control{
    height: 28px !important;
    border-radius: 4px !important;
}
</style>