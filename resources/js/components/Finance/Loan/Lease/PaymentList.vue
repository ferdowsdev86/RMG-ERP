<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
        class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white text-left">
                    <div class="col-md-5 d-flex">
                        <a class="view prev_btn-job text-white" @click="hideModal" title="Hide Modal">
                            <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">Payment List</h5>
                    </div>
                </div>
                <div class="modal-body" style="padding: 0px 15px;">
                    <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                        <template v-if="loader">
                            <div class="row">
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
                        </template>
                        <template v-else>
                            <div class="row table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>ERP CODE</th>
                                            <th>REFERENCE CODE</th>
                                            <th>UNIT</th>
                                            <th>ASSET ACCOUNT</th>
                                            <th>LEASE ACCOUNT</th>
                                            <th>LEASE AMOUNT</th>
                                            <th>INTEREST RATE</th>
                                            <th>INSTALLMENT NO</th>
                                            <th>PAYMENT DATE</th>
                                            <th>OPENING AMOUNT</th>
                                            <th>INSTALLMENT AMOUNT</th>
                                            <th>PRINCIPLE AMOUNT</th>
                                            <th>INTEREST AMOUNT</th>
                                            <th>CLOSING AMOUNT</th>
                                            <th>PAYMENT TYPE</th>
                                            <th>PAYMENT FROM BANK</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="paymentList.length > 0">
                                            <tr v-for="(payment,i) in paymentList" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ payment.code }}</td>
                                                <td class="text-center">{{ payment.reference_code }}</td>
                                                <td class="text-center"><span :title="payment.hr_unit_name">{{ payment.hr_unit_short_name }}</span></td>
                                                <td class="text-center">{{ payment.asset_coa }}</td>
                                                <td class="text-center">{{ payment.bank_name+'['+payment.bank_acc_no+']' }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(payment.amount) }}</td>
                                                <td class="text-center">{{ payment.interest_rate }}%</td>
                                                <td class="text-center">{{ payment.serial }}</td>
                                                <td class="text-center">{{ $parent.dateFormat(payment.end_date) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(payment.opening_amount) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(payment.installment_amount) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(payment.principle_amount) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(payment.interest_amount) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(payment.closing_amount) }}</td>
                                                <td class="text-center">
                                                    <v-select style="width:160px;" v-model="payment.payment_type"
                                                        :options="payment_types" label="key"
                                                        :reduce="(payment_type) => payment_type.value" :id="`payment_type_${i}`"
                                                        placeholder="Select Please">
                                                    </v-select>
                                                </td>
                                                <td class="text-center">
                                                    <v-select style="width:250px;" v-model="payment.payee_bank_id"
                                                        :options="payment.unit_id ? Object.values(banks).filter(item => parseInt(item.unit_id) === parseInt(payment.unit_id)) : Object.values(banks)"
                                                        label="bank" :reduce="(bank) => bank.id" :id="`payee_bank_id_${i}`"
                                                        placeholder="Select Please">
                                                    </v-select>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-success" @click="paymentUpdate(payment,i)">
                                                        <i class="fa fa-check-circle-o"></i> Pay Now
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr><td class="text-center text-danger" colspan="18">No Payment Data Found</td></tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                        @click="hideModal"><i class="las la-times"></i> Close</button>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="confirmModal" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;z-index: 99999 !important;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-sm right-modal-width" style="width: 500px !important; height: 120px !important;top: 15%;left: 0%;">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-3">
                                    <h5 class="font-weight-bold">Are your sure to pay Lease <span class="text-primary">{{ updateData.reference_code }}</span> payment?</h5>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm mr-5" @click="confirmModal = false">
                                        <i class="fa fa-window-close"></i> Close
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" @click="update" :disabled="btnDisable">
                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i> Yes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="chequeMsgModal" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;z-index: 999999 !important;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-sm right-modal-width" style="width: 500px !important; height: 120px !important;top: 15%;left: 0%;">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-3 px-0">
                                    <h6 class="font-weight-bold">{{ cheque_msg }}</h6>
                                </div>
                                <div class="col-12 text-center pb-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm" @click="chequeMsgModal = false">
                                        <i class="fa fa-window-close"></i> Close
                                    </button>
                                </div>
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
    name:'LeasePaymentList',
    data() {
        return {
            btnLoader:false,
            btnDisable:false,
            loader:false,
            confirmModal:false,
            chequeMsgModal:false,
            cheque_msg:'',
            paymentData:[],
            search_params:{
                code:'',
                reference_code:'',
                debit_account:'',
                credit_account:'',
            },
            updateIndex:'',
            updateData:{},
            payment_types:[{key:'Cheque',value:1},{key:'Bank Transfer',value:2}]
        }
    },
    props:['banks'],
    created() {
        this.monthlyPaymentModal();
    },
    computed:{
        paymentList()
        {

            if (this.paymentData.length > 0) {
                return Array.from(this.paymentData).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => value.trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue.trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
            }
            return [];
        }
    },
    methods: {
        async monthlyPaymentModal()
        {
            this.loader = true;
            this.paymentData = [];
            await axios.get(`lease-payment-list`)
            .then(res => {
                this.paymentData = res.data;
                this.loader = false;
            })
            .catch(err=>{
                console.log(err);
            });
        },
        paymentUpdate(data,index)
        {
            if(!data.payment_type)
            {
                $.notify('Please select payment type!','error');
            }else if(!data.payee_bank_id)
            {
                $.notify('Please select payment from bank','error');
            }else{
                this.updateData = {};
                this.updateData = {...data};
                this.updateIndex = index;
                this.confirmModal = true;
            }
        },
        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            this.btnDisable = true;
            this.btnLoader = true;
            this.cheque_msg = '';
            await axios.post('lease-payment-update',this.updateData)
            .then(res => {
                this.btnLoader = false;
                this.btnDisable = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {

                    this.paymentData.splice(this.updateIndex,1);

                    this.confirmModal = false;
                    if(parseInt(this.updateData.payment_type) == 1)
                    {
                        this.chequeMsgModal = true;
                        this.cheque_msg = res.data.cheque_msg;
                    }
                    this.updateData = {};
                    this.updateIndex = '';
                    this.$parent.getListData();
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        hideModal()
        {
            this.paymentData = [];
            this.$emit('hideModal');
        }
    },
}
</script>

<style scoped>
table th{
    text-transform: capitalize;
    white-space: nowrap;
    text-align: center;
}
table td{
    white-space: nowrap;
}
</style>
