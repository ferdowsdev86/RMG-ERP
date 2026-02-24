<template>
    <div>
        <div class="row">
            <div class="col">
                <h3 class="text-center">Interest Payment</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <label for="loan-type"><strong>Loan</strong></label>                
                <v-select
                    v-model="fields.loan"
                    label="label"
                    :reduce="item => item.value"
                    :options="attributes.stls"
                    id="loan_type"
                    placeholder="Type to search Loan"
                    @input="loanChanged"
                >
                </v-select>
            </div>
        </div>

        <div class="row pt-5" v-if="loading" style="min-height: 300px;">
            <div class="col">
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
            
        </div>
        <div class="row pt-5" v-if="loan != null">
            <div class="col">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th colspan="4" class="text-center">
                                <h2>Loan Details</h2>
                            </th>
                        </tr>
                        <tr>
                            <th>Bank</th>
                            <td>: {{ loan.bank_account?.bank_name }}</td>
                            <th>Acc</th>
                            <td>: {{ loan.bank_account?.number }}</td>
                        </tr>
                        <tr>
                            <th>Loan Ref</th>
                            <td>: {{ loan.name }}</td>
                            <th>Code</th>
                            <td>: {{ loan.code }}</td>
                        </tr>
                        <tr>
                            <th>Draw Date</th>
                            <td>: {{ loan.draw_date }}</td>
                            <th>Maturity Date</th>
                            <td>: {{ loan.maturity_date }}</td>
                        </tr>
                        <tr>
                            <th>Settlement Date</th>
                            <td>: {{ loan.satelment_date }}</td>
                            <th>Method Actual</th>
                            <td>: {{ loan.method_actual }}</td>
                        </tr>
                        <tr>
                            <th>Principle Amount</th>
                            <td>: {{ loan.principal }}</td>
                            <th>Interest Rate</th>
                            <td>: {{ loan.interest_rate }}%</td>
                        </tr>
                        <tr>
                            <th>Interest Amount</th>
                            <td>: {{ loan.interest_amount }}</td>
                            <th>Daily Interest Amount</th>
                            <td>: {{ loan.daily_interest_rate }}</td>
                        </tr>
                        
                    </thead>
                </table>
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" colspan="6">
                                <h3>Monthly Interest Provisioned</h3>
                            </th>
                        </tr>
                        <tr>
                            <th>Installment #</th>
                            <th>Date</th>
                            <th>Number of Days</th>
                            <th>Interest Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="monthlyProvisions.length > 0">
                            <tr v-for="(interest, i) in monthlyProvisions" :key="i">
                                <td>{{ interest.installment_no }}</td>
                                <td>{{ interest.installment_at }}</td>
                                <td>{{ interest.num_of_days }}</td>
                                <td>{{ interest.interest_amount }}</td>
                                <td>{{ interest.journal_status.toUpperCase() }}</td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="5" class="text-center">Monthly Interest Found.</td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                
                <table class="table table-sm table-bordered" v-if="loan != null">
                    <thead>
                        <tr>
                            <th colspan="2"><h3>Partial Payment <a class="text-primary" @click="confirmPartialPayment"><i class="fa fa-plus-circle"></i> New Payment</a></h3></th>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Previous Principal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="parseFloat(partial_payments.length) > 0">
                            <tr v-for="(dt, i) in partial_payments" :key="i">
                                <td>{{ dt.payment_date }}</td>
                                <td>{{ dt.amount }}</td>
                                <td>{{ dt.current_principal_amount }}</td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="3" class="text-danger text-center">No Records Found</td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" colspan="6">
                                <h3>Quarterly Interest Payment</h3>
                            </th>
                        </tr>
                        <tr>
                            <th>Installment #</th>
                            <th>Date</th>
                            <th>Number of Days</th>
                            <th>Interest Amount</th>
                            <th>Payment Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="quarterlyInterests.length > 0">
                            <tr v-for="(interest, i) in quarterlyInterests" :key="i">
                                <td>{{ interest.installment_no }}</td>
                                <td>{{ interest.installment_at }}</td>
                                <td>{{ interest.num_of_days }}</td>
                                <td>{{ interest.interest_amount }}</td>
                                <td>{{ interest.payment_amount }}</td>
                                <td>{{ interest.journal_status.toUpperCase() }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm" v-if="interest.journal_status == 'draft'" @click="confirmPayment(interest)">Payment</button>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="5" class="text-center">No Quarterly Interest Found.</td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade apps-modal apps-data-modal" id="partialPaymentConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 50%; left: 17%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <div class="content-area p-4" id="printable-area">
                        <h4 class="font-weight-bold text-center">Partial Payment</h4>
                        <hr>
                        <div id="loaded-content">
                            <div class="item_section">
                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <label class="mb-0"><strong>Date</strong></label>
                                        <input type="date" class="form-control" v-model="partial.date">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="mb-0"><strong>Amount</strong></label>
                                        <input type="number" class="form-control" v-model="partial.amount">
                                    </div>
                                    <div class="col-md-4">
                                        <br>
                                        <button class="btn btn-danger btn-sm mr-3" @click="partialPaymentCancelConfirmation">Cancel</button>
                                        <button class="btn btn-success btn-sm" @click="partialPaymentConfirmation" :disabled="partialPaymentSubmitBtn">
                                            <i class="fa fa-spin fa-spinner" v-if="partialPaymentSubmitBtn"></i>
                                            Confirm
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="installment" class="modal fade apps-modal apps-data-modal" id="paymentConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 50%; left: 17%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <!-- <button type="button" class="close" aria-label="Close" @click="cancelConfirmation"><i class="fa fa-times"></i></button> -->
                    <div class="content-area p-4" id="printable-area">
                        <h4 class="font-weight-bold text-center">{{ fields.loan_type == 1 ? 'Quarterly' : fields.loan_type == 3 ? 'Monthly' : '' }} Interest Payment</h4>
                        <hr>
                        <div id="loaded-content">
                            <div class="item_section">
                                <div class="row">
                                    <div class="col pt-0" style="height:auto; overflow:auto; text-align: center;">Are you sure, you want to payment the interest amount <strong>{{ currencyFormat(installment.interest_amount, 'BDT', 'en-US') }}</strong> for installment <strong>{{ installment.installment_no }}</strong> of <strong>{{ loan.code }} ({{ loan.name }})</strong></div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4 form-group">
                                        <label for="bankPaymentAmount"><strong>Bank Payment Amount</strong></label>
                                        <input class="form-control" id="bankPaymentAmount" v-model="bankPaymentAmount">
                                    </div>
                                </div>
                                <template v-if="modalLoading">
                                    <div class="col text-center">
                                        <h4>Please wait...</h4>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="row mt-5">
                                        <div class="col"></div>
                                        <div class="col">
                                            <button class="btn btn-danger btn-sm mr-3" style="min-width: 75px;" @click="cancelConfirmation">No</button>
                                            <button class="btn btn-success btn-sm" style="min-width: 75px;" @click="acceptConfirmation">Confirm</button>
                                        </div>
                                        <div class="col"></div>
                                    </div>
                                </template>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="loan" class="modal fade apps-modal apps-data-modal" id="sattlementConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 50%; left: 17%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <!-- <button type="button" class="close" aria-label="Close" @click="cancelConfirmation"><i class="fa fa-times"></i></button> -->
                    <div class="content-area p-4" id="printable-area">
                        <h4 class="font-weight-bold text-center">Early Sattlement</h4>
                        <hr>
                        <div id="loaded-content">
                            <div class="item_section">
                                <div class="row">
                                    <div class="col pt-0" style="height:auto; overflow:auto; text-align: center;" v-text="`Are you sure, you want to settle ${loan.code } ( ${loan.name} )`"></div>

                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-3 pt-2">
                                        <label for="settlement-date"><strong>Settlement Date</strong></label>
                                    </div>
                                    <div class="col-md-3 pt-2">
                                        <input type="date" v-model="fields.settlementDate" class="form-control" id="settlement-date" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 pt-2">
                                        <label for="excise-duty"><strong>Excise Duty</strong></label>
                                    </div>
                                    <div class="col-md-3 pt-2">
                                        <input type="text" v-model="fields.exciseDuty" class="form-control" id="excise-duty" />
                                    </div>
                                </div>
                                <template v-if="modalLoading">
                                    <div class="col text-center">
                                        <h4>Please wait...</h4>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="row mt-5">
                                        <div class="col"></div>
                                        <div class="col">
                                            <button class="btn btn-danger btn-sm mr-3" style="min-width: 75px;" @click="cancelEarlySattlement">No</button>
                                            <button class="btn btn-success btn-sm" style="min-width: 75px;" @click="acceptEarlySattlement">Confirm</button>
                                        </div>
                                        <div class="col"></div>
                                    </div>
                                </template>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-5" v-if="loan != null">
            <div class="col">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" colspan="6">
                                <h3>Principal Amount Payment</h3>
                            </th>
                        </tr>
                        <tr>
                            <th>Loan Ref</th>
                            <th>Code</th>
                            <th>Principal Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       <tr>
                            <td>{{ loan.name }}</td>
                            <td>{{ loan.code }}</td>
                            <td>{{ loan.principal }}</td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm" v-if="loan.is_sattle == '0' && isPrincipalPayable" @click="confirmPayment(interest)">Payment</button>
                                <button type="button" class="btn btn-success btn-sm" v-if="loan.is_sattle == '0'" @click="confirmEarlySattlement">Early Sattlement</button>
                            </td>
                       </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "QuarterlyLoanProcessIndex",
    data() {
        return {
            base_url: window.location.origin,
            partialPaymentSubmitBtn: false,
            fields: {
                loan_type: null,
                loan: null,
                settlementDate: null,
                exciseDuty: null,
            },
            partial: {
                loan_id: null,
                principal: 0,
                daily_interest_rate: 0,
                interest_amount: 0,
                date: null,
                amount: null
            },
            loans: [],
            partial_payments: [],
            loan: null,
            loading: false,
            modalLoading: false,
            installment: null,
            monthlyProvisions: [],
            quarterlyInterests: [],
        };
    },
    props: ["attributes"],
    computed: {
        isPrincipalPayable() {
            if (this.quarterlyInterests.length > 0) {
                let index = this.quarterlyInterests.findIndex(interest => {
                    return interest.quarterlyInterests == 'draft';
                });

                return index != -1 ? true : false;
            }
            
            return false;
        }
    },
    methods: {
        // loanTypeChanged() {
        //     this.fields.loan = null;
        //     this.loan = null;
        //     // if (this.fields.loan_type == '1') {
        //         axios.post('/accounting/get-loans-by-type', { type: this.fields.loan_type })
        //             .then(response => {
        //                 this.loans = response.data;
        //             })
        //             .catch(error => console.log(error));
        //     // }
        // },
        loanChanged() {
            this.loan = null;
            this.loading = true;

            // if (this.fields.loan_type == '1') {
                axios.post('/accounting/get-quarterly-interests', { loan: this.fields.loan })
                    .then(response => {
                        this.loan = response.data;
                        this.partial_payments = this.loan.partial_payments;
                        this.partial.loan_id = this.loan.id;
                        this.partial.principal = this.loan.principal;
                        this.partial.daily_interest_rate = this.loan.daily_interest_rate;
                        this.partial.interest_amount = this.loan.interest_amount;

                        console.log(this.loan);
                        this.monthlyProvisions = this.loan.interests.monthly != undefined ? this.loan.interests.monthly : [];
                        this.quarterlyInterests = this.loan.interests.quarterly != undefined ? this.loan.interests.quarterly : [];

                        this.loading = false;
                    })
                    .catch(error => {
                        console.log(error);

                        this.loading = false;
                    });
            // }
        },
        confirmPayment(interest) {
            this.installment = interest
            this.bankPaymentAmount = interest.interest_amount
            this.$nextTick(() => {
                $("#paymentConfirmationModal").modal('show');
            });            
        },
        confirmPartialPayment(){
            this.partial.loan_id = this.loan.id;
            this.partial.principal = this.loan.principal;
            this.partial.daily_interest_rate = this.loan.daily_interest_rate;
            this.partial.interest_amount = this.loan.interest_amount;
            this.$nextTick(() => {
                $("#partialPaymentConfirmationModal").modal('show');
            });
        },
        partialPaymentCancelConfirmation() {
            this.partial = {
                loan_id: null,
                principal: 0,
                daily_interest_rate: 0,
                interest_amount: 0,
                date: null,
                amount: null,
            };
            $("#partialPaymentConfirmationModal").modal('hide');
        },
        partialPaymentConfirmation(){
            this.partialPaymentSubmitBtn = true;
            axios.post('/accounting/partial-payment', this.partial)
            .then(response => {
                console.log(response.data);
                if (response.data.type == 'success') {                    
                    // console.log(response.data.message, response.data.type)
                    this.loanChanged();
                    $("#partialPaymentConfirmationModal").modal('hide');
                    $.notify(response.data.message, response.data.type);
                    this.partialPaymentSubmitBtn = false;
                }
            })
            .catch(error => {
                // console.log(error.response.data.message)
                this.partialPaymentSubmitBtn = false;
                if (error.response && error.response.data && error.response.data.message) {
                    $.notify(error.response.data.message, "error");
                }
            });
        },
        acceptConfirmation() {
            this.modalLoading = true;
            axios.post('/accounting/stl-quarterly-interest-payment', { interest: this.installment.id, bankPaymentAmount: this.bankPaymentAmount })
                .then(response => {
                    // console.log(response.data)
                    if (response.data.type == 'success') {
                        // console.log(response.data.message, response.data.type)
                        this.loanChanged()
                        $("#paymentConfirmationModal").modal('hide');
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    // console.log(error.response.data.message)
                    this.modalLoading = false;
                    if (error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                });
        },
        cancelConfirmation() {
            this.installment = null;
            $("#paymentConfirmationModal").modal('hide');
        },

        confirmEarlySattlement() {
            this.$nextTick(() => {
                $("#sattlementConfirmationModal").modal('show');
            });
        },
        acceptEarlySattlement() {
            this.modalLoading = true;
            axios.post('/accounting/early-sattlement', this.fields)
                .then(response => {
                    // console.log(response.data)
                    if (response.data.type == 'success') {
                        // console.log(response.data.message, response.data.type)
                        this.loanChanged()
                        $("#sattlementConfirmationModal").modal('hide');
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    // console.log(error.response.data.message)
                    this.modalLoading = false;
                    if (error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                });
        },
        cancelEarlySattlement() {
            this.fields.exciseDuty = null;
            this.fields.settlementDate = null;

            $("#sattlementConfirmationModal").modal('hide');
        },
    }
};
</script>
<style scoped>
/* table,
th,
tr,
td {
    border: 1px solid black;
} */
.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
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
.custom-table td{
    white-space:nowrap;
}

.btn {
    cursor: pointer;
    border-radius: 4px;
}

.btn-info {
    background: #02d1ff;
}
</style>
