<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> MCon Trading TT Payment List</h3>
                <div class="card-tool">
                    <a @click="new_payment" class="btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i> New Payment</a>
                </div>
            </div>
            <div class="card-body">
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
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Bank Charge</th>
                                    <th></th> 
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="10"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{  dt.ref_no }}</td>
                                    <td>{{ dt.pi_master.file_info?.bank?.bank_name }}</td>
                                    <td>{{ dt.pi_master.file_info?.file_no }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="10"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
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
                        <h5 class="modal-title">New Payment</h5>
                        <button type="button" class="close" @click="modalDataLoading = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="overflow-x: scroll;">
                        <div class="row">
                            <label class="col-lg-4">TT Number</label>
                            <div class="col-lg-8 text-right">
                                <input v-model="fields.tt_number" class="form-control" placeholder="TT Number">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4">Date</label>
                            <div class="col-lg-8 text-right">
                                <input v-model="fields.tt_date" class="form-control" placeholder="TT Date">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4">Amount</label>
                            <div class="col-lg-8 text-right">
                                <input v-model="fields.tt_amount" class="form-control" placeholder="TT Amount">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4">Bank Charge</label>
                            <div class="col-lg-8 text-right">
                                <input v-model="fields.bank_charge" class="form-control" placeholder="Bank Charge">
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
            btnLoader: true,
            dataLoading: false,
            modalDataLoading: false,
            rspData: [],
            fields: {
                tt_number: '',
                tt_date: '',
                tt_amount: '',
                bank_charge: ''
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
        new_payment(){
            this.modalDataLoading = true;
        },
        save(){

        }
    },
    watch: {
        
    }
}
</script>