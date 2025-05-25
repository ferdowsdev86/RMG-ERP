<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> MCon Trading TT Payment List</h3>
                <div class="card-tool">
                    
                </div>
            </div>
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>PI NO</th>
                                    <th>Bank</th>
                                    <th>File No</th>   
                                    <th>Supplier</th>
                                    <th>TT No</th>
                                    <th>Amount</th>
                                    <th>Paid</th>
                                    <th>Due</th>
                                    <th>Bank Charge</th>
                                    <th></th> 
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="11"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.ref_no }}</td>
                                    <td>{{ dt.bank_name }}</td>
                                    <td class="text-center">{{ dt.file_no }}</td>
                                    <td>{{ dt.supplier }}</td>
                                    <td>{{ dt.tt_numbers }}</td>
                                    <td class="text-right">{{ dt.value }}</td>
                                    <td class="text-right">{{ dt.usd }}</td>
                                    <td class="text-right">{{ dt.due }}</td>
                                    <td class="text-right">{{ dt.bank_charge }}</td>
                                    <td class="text-center">
                                        <a v-if="dt.file_no && dt.due > 0" @click="new_payment(dt)" class="btn btn-sm btn-warning">
                                            <i class="fa fa-dollar"></i> Pay Now
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="11"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: modalDataLoading }"
      :style="{ display: modalDataLoading ? 'block' : 'none' }">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">New Payment# PI No: {{ fields.pi_no }}</h5>
                        <button type="button" class="close" @click="modalDataLoading = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="overflow-x: scroll;">
                        <div class="row">
                            <label class="col-lg-4 pb-1">TT Number</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.tt_number" type="text" class="form-control" placeholder="TT Number">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 pb-1">Date</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.tt_date" type="date" class="form-control" placeholder="TT Date">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 pb-1">USD Amount</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.usd" @input="getCalc" type="number" class="form-control" placeholder="USD">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 pb-1">Rate</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.rate" @input="getCalc" type="number" class="form-control" placeholder="Rate">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 pb-1">BDT Amount</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.bdt" type="number" class="form-control" placeholder="BDT" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 pb-1">Bank Charge</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.bank_charge" @input="getCalc" type="number" class="form-control" placeholder="Bank Charge">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 pb-1">Total</label>
                            <div class="col-lg-8 pb-1 text-right">
                                <input v-model="fields.total" type="number" class="form-control" placeholder="Total">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 text-right">
                                <button type="button" class="btn btn-primary" @click="save" :disabled="btnDisable">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                                    <i v-else class="fa fa-save"></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</template> 
 
<script>
export default {
    name: "MConTradingTTPaymentList",
    data() {
        return {
            btnDisable: false,
            btnLoader: false,
            dataLoading: false,
            modalDataLoading: false,
            rspData: [],
            fields: {
                tt_number: '',
                tt_date: '',
                usd: '',
                rate: '',
                bdt: '',
                bank_charge: '',
                pi_id: '',
                cm_pi_master_tt_portion_id: '',
                pi_no: '',
                total: 0
            }
        }
    },
    props: ['attrs'],
    created() { 
        this.rspData = this.attrs.qry;
        console.log(this.rspData);
    },
    computed: {
        
    },
    methods: {
        getBankCharge(dt){
            getBankCharge
        },
        getCalc(){
            this.fields.bdt = this.fields.rate * this.fields.usd;
            this.fields.total = parseFloat(this.fields.bdt) + parseFloat(this.fields.bank_charge);
        },
        new_payment(dt){
            console.log(dt);
            this.fields.pi_no = dt.ref_no;
            this.fields.cm_pi_master_tt_portion_id = dt.id;
            this.fields.pi_id = dt.pi_id;
            this.modalDataLoading = true;
            window.location.reload();
        },
        save(){
            this.btnDisable = this.btnLoader = false;
            axios.post('/commercial/import/mcon-trading-tt-payment', {
                data: this.fields
            })
            .then(rsp => {
                console.log(rsp);
                this.btnDisable = this.btnLoader = false;
                this.modalDataLoading = false;
                // $.notify(rsp.data.msg, rsp.data.err);
                // this.rspData = [];
            })
            .catch(error => {
                this.btnDisable = this.btnLoader = false;
                $.notify(error, 'error');
                console.error(error);
            });
        }
    },
    watch: {
        
    }
}
</script>