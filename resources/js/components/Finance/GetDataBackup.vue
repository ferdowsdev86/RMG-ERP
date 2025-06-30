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
                                <tr class="text-center" v-if="j_log?.date">
                                    <td>Backup-0(log)</td>
                                    <td>{{ j_log?.date }}</td>
                                    <td>{{ j_log?.code }}</td>
                                    <td>{{ j_log?.debit }}</td>
                                    <td>{{ j_log?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="entry_restore(j_log.entry_id, 'pms.entries_logs', 'pms.entry_items_logs')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-if="j_27?.date">
                                    <td>Backup-1(27)</td>
                                    <td>{{ j_27?.date }}</td>
                                    <td>{{ j_27?.code }}</td>
                                    <td>{{ j_27?.debit }}</td>
                                    <td>{{ j_27?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="entry_restore(j_27.id, 'pms_27.entries', 'pms_27.entry_items')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-if="j_old?.date">
                                    <td>Backup-2(old)</td>
                                    <td>{{ j_old?.date }}</td>
                                    <td>{{ j_old?.code }}</td>
                                    <td>{{ j_old?.debit }}</td>
                                    <td>{{ j_old?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="entry_restore(j_old.id, 'pms_old.entries', 'pms_old.entry_items')">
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
                                <tr class="text-center bg-success" v-for="(s1, i1) in sup1" :key="i1">
                                    <td>Original</td>
                                    <td>{{ s1?.date }}</td>
                                    <td>{{ s1?.debit }}</td>
                                    <td>{{ s1?.credit }}</td>
                                    <td><i class="fa fa-check"></i></td>
                                </tr>
                                <tr class="text-center" v-for="(s2, i2) in sup2" :key="i2">
                                    <td>Backup-0(log)</td>
                                    <td>{{ s2?.date }}</td>
                                    <td>{{ s2?.debit }}</td>
                                    <td>{{ s2?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="ledger_restore(s2, 'pms.supplier_ledgers_180525')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-for="(s3, i3) in sup3" :key="i3">
                                    <td>Backup-1(27)</td>
                                    <td>{{ s3?.date }}</td>
                                    <td>{{ s3?.debit }}</td>
                                    <td>{{ s3?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="ledger_restore(s3, 'pms_27.supplier_ledgers')">
                                            <i class="fa fa-reply"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center" v-for="(s4, i4) in sup4" :key="i4">
                                    <td>Backup-1(old)</td>
                                    <td>{{ s4?.date }}</td>
                                    <td>{{ s4?.debit }}</td>
                                    <td>{{ s4?.credit }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" @click="ledger_restore(s4, 'pms_old.supplier_ledgers')">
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
            j_one: '',
            j_log: '',
            j_27: '',
            j_old: '',
            sup1: [],
            sup2: [],
            sup3: [],
            sup4: [],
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
                console.log(rsp);
                this.po_info = rsp.data.po_info;
                this.j_one = rsp.data.j_one;
                this.j_log = rsp.data.j_log;
                this.j_27 = rsp.data.j_27;
                this.j_old = rsp.data.j_old;

                this.sup1 = rsp.data.sup1;
                this.sup2 = rsp.data.sup2;
                this.sup3 = rsp.data.sup3;
                this.sup4 = rsp.data.sup4;
                // console.log(this.sup1);
                // console.log(this.sup2);
                // console.log(this.sup3);
                // console.log(this.sup4);

                this.btnLoader = this.btnDisable = false;
            })
            .catch((error) => {
                console.log(error);
                this.btnLoader = this.btnDisable = false;
            });
        },
        entry_restore(id, entries, entry_items){
            console.log(id, entries, entry_items);
            axios.post('/accounting/data-backup-restore', {
                params: {
                    id: id,
                    entries: entries,
                    entry_items: entry_items
                }
            })
            .then(rsp => {
                console.log(rsp);
                this.getData();
            })
            .catch((error) => {
                console.log(error);
            });
        },
        ledger_restore(dt, backup_table){
            // console.log(dt.id, entries);
            axios.post('/accounting/supplier-ledger-backup-restore', {
                params: {
                    entry_id: dt.entry_id,
                    backup_table: backup_table
                }
            })
            .then(rsp => {
                console.log(rsp);
                this.getData();
            })
            .catch((error) => {
                console.log(error);
            });
        }
    }
}
</script>