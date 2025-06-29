<template>
    <div>
        <div class="card">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> Get Data Backup</h3>
                <div class="card-tool">
                    
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="form-group has-float-label">
                            <input type="text" class="form-control" placeholder="Enter PO Number..." v-model="fields.po_no" autocomplete="off">
                            <label>PO No</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group has-float-label">
                            <input type="text" class="form-control" placeholder="Enter Bill Number..." v-model="fields.bill_no" autocomplete="off">
                            <label>Bill No</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group has-float-label">
                            <input type="text" class="form-control" placeholder="Enter Bill Number..." v-model="fields.journal_code" autocomplete="off">
                            <label>Journal Code</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <button class="btn btn-primary btn-sm" @click="getData" :disabled="btnDisable">
                            <i class="fa fa-spin fa-spinner" v-if="btnLoader"></i>
                            <i class="fa fa-search" v-else></i>
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="text-center">PO Info</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-aliceblue">
                                    <th>PO No</th>
                                    <th>Total Price</th>
                                    <th>VAT</th>
                                    <th>Gross Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="po_info">
                                    <td class="py-1">{{ po_info?.reference_no }}</td>
                                    <td class="py-1 text-right">{{ po_info?.total_price }}</td>
                                    <td class="py-1 text-right">{{ po_info?.vat }}</td>
                                    <td class="py-1 text-right">{{ po_info?.gross_price }}</td>
                                </tr>
                                <tr v-else>
                                    <td colspan="4">No PO Data Found</td>
                                </tr>
                            </tbody>
                        </table>
                        <h3 class="text-center">Bill Info</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-aliceblue">
                                    <th>Bill No</th>
                                    <th>Bill Date</th>
                                    <th>Audit Date</th>
                                    <th>Bill Amount</th>
                                    <th>VAT</th>
                                    <th>TAX</th>
                                    <th>Sub Total</th>
                                    <th>Paid Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(b, i) in po_info.bills" :key="i">
                                    <td class="py-1">{{ b.bill_no }}</td>
                                    <td class="py-1 text-center">{{ b.bill_date }}</td>
                                    <td class="py-1 text-center">{{ b.audit_date }}</td>
                                    <td class="py-1 text-right">{{ b.bill_amount }}</td>
                                    <td class="py-1 text-right">{{ b.vat_amount }}</td>
                                    <td class="py-1 text-right">{{ b.tax_amount }}</td>
                                    <td class="py-1 text-right">{{ b.sub_total_amount }}</td>
                                    <td class="py-1 text-right">{{ b.paid_amount }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <h3 class="text-center">Payable Journals</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-aliceblue">
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Code</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center bg-success" v-if="j_one?.date">
                                    <td>Original</td>
                                    <td>{{ j_one?.date }}</td>
                                    <td>{{ j_one?.code }}</td>
                                    <td>{{ j_one?.debit }}</td>
                                    <td>{{ j_one?.credit }}</td>
                                    <td><i class="fa fa-check"></i></td>
                                </tr>
                                <tr class="text-center bg-danger" v-else>
                                    <td>Original</td>
                                    <td>{{ j_one?.date }}</td>
                                    <td>{{ j_one?.code }}</td>
                                    <td>{{ j_one?.debit }}</td>
                                    <td>{{ j_one?.credit }}</td>
                                    <td><i class="fa fa-times text-white font-weight-bold"></i></td>
                                </tr>
                                <tr class="text-center" v-if="j_log?.date">
                                    <td>Log</td>
                                    <td>{{ j_log?.date }}</td>
                                    <td>{{ j_log?.code }}</td>
                                    <td>{{ j_log?.debit }}</td>
                                    <td>{{ j_log?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="restore(j_log, 'log')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-if="j_27?.date">
                                    <td>Backup-1</td>
                                    <td>{{ j_27?.date }}</td>
                                    <td>{{ j_27?.code }}</td>
                                    <td>{{ j_27?.debit }}</td>
                                    <td>{{ j_27?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="restore(j_27, '27')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-if="j_old?.date">
                                    <td>Backup-2</td>
                                    <td>{{ j_old?.date }}</td>
                                    <td>{{ j_old?.code }}</td>
                                    <td>{{ j_old?.debit }}</td>
                                    <td>{{ j_old?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="restore(j_old, 'old')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <h3 class="text-center">Supplier Ledger</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-aliceblue">
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center bg-success" v-if="j_one?.date">
                                    <td>Original</td>
                                    <td>{{ j_one?.date }}</td>
                                    <td>{{ j_one?.code }}</td>
                                    <td>{{ j_one?.debit }}</td>
                                    <td>{{ j_one?.credit }}</td>
                                    <td><i class="fa fa-check"></i></td>
                                </tr>
                                <tr class="text-center bg-danger" v-else>
                                    <td>Original</td>
                                    <td>{{ j_one?.date }}</td>
                                    <td>{{ j_one?.code }}</td>
                                    <td>{{ j_one?.debit }}</td>
                                    <td>{{ j_one?.credit }}</td>
                                    <td><i class="fa fa-times text-white font-weight-bold"></i></td>
                                </tr>
                                <tr class="text-center" v-if="j_log?.date">
                                    <td>Log</td>
                                    <td>{{ j_log?.date }}</td>
                                    <td>{{ j_log?.code }}</td>
                                    <td>{{ j_log?.debit }}</td>
                                    <td>{{ j_log?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="restore(j_log, 'log')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-if="j_27?.date">
                                    <td>Backup-1</td>
                                    <td>{{ j_27?.date }}</td>
                                    <td>{{ j_27?.code }}</td>
                                    <td>{{ j_27?.debit }}</td>
                                    <td>{{ j_27?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="restore(j_27, '27')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-if="j_old?.date">
                                    <td>Backup-2</td>
                                    <td>{{ j_old?.date }}</td>
                                    <td>{{ j_old?.code }}</td>
                                    <td>{{ j_old?.debit }}</td>
                                    <td>{{ j_old?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="restore(j_old, 'old')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "GetDataBackup",
    props: [],
    data() {
        return {
            btnLoader: false,
            btnDisable: false,
            pageLoader: true,
            po_info: {},
            j_one: {},
            j_log: {},
            j_27: {},
            j_old: {},
            supplier_ledger: [],
            fields: {
                po_no: '',
                bill_no: '',
                journal_code: ''
            }
        }
    },
    methods:{
        getData(){
            this.btnLoader = this.btnDisable = true;
            axios.get('/accounting/get-data-backup-info', {
                params: {
                    po_no: this.fields.po_no,
                    bill_no: this.fields.bill_no,
                    code: this.fields.journal_code
                }
            })
            .then(rsp => {
                // console.log(rsp);
                this.po_info = rsp.data.po_info;
                this.j_one = rsp.data.j_one;
                this.j_log = rsp.data.j_log;
                this.j_27 = rsp.data.j_27;
                this.j_old = rsp.data.j_old;

                this.btnLoader = this.btnDisable = false;
            })
            .catch((error) => {
                console.log(error);
            });
        }
    }
}
</script>