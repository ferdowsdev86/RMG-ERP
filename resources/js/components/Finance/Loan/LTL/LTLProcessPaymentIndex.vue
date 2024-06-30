<template>
    <div>
        <div class="row">
            <div class="col">
                <h3 class="text-center">Interest Payment</h3>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col">
                <label for="loan-type">Loan Type</label>
                
                <v-select
                    v-model="fields.loan_type"
                    label="name"
                    :reduce="item => item.value"
                    :options="attributes.loan_types"
                    id="loan_type"
                    placeholder="Type to search Loan Type"
                    @input="loanTypeChanged"
                >
                </v-select>
            </div> -->
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <label for="loan-type"><strong>Loan</strong></label>
                
                <v-select
                    v-model="fields.loan"
                    label="label"
                    :reduce="item => item.value"
                    :options="attributes.ltls"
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
                            <th>Loan Code</th>
                            <td>: {{ loan.code }}</td>
                            <th>Start Date</th>
                            <td>: {{ loan.start_date }}</td>
                        </tr>
                        <tr>
                            <th>Unit</th>
                            <td>: {{ loan.unit_name }}</td>
                            <th>End Date</th>
                            <td>: {{ loan.end_date }}</td>
                        </tr>
                        <tr>
                            <th>Bank Name</th>
                            <td>: {{ loan.bank_name }}</td>
                            <th>Loan Amount</th>
                            <td>: {{ currencyFormat(loan.principal, loan.currency, 'en-US') }}</td>
                        </tr>
                        <tr>
                            <th>Loan Period</th>
                            <td>: {{ loan.loan_period }}</td>
                            <th>Interest Rate</th>
                            <td>: {{ loan.interest_rate }}%</td>
                        </tr>
                        <tr>
                            <th>Grace Period</th>
                            <td>: {{ loan.grace_period }}</td>
                            <th>Interest Amount</th>
                            <td>: {{ currencyFormat(loan.interest_amount, loan.currency, 'en-US') }}</td>
                        </tr>
                        <tr>
                            <th>Only Interest Quarter</th>
                            <td>: {{ loan.grace_period_quarter }}</td>
                            <th>Total Quarter</th>
                            <td>: {{ loan.total_quarter }}</td>
                        </tr>
                        
                    </thead>
                </table>
                <template v-if="loan">
                    <table class="table table-sm table-bordered" v-if="loan.monthly_interests">
                        <thead>
                            <tr>
                                <th class="text-center" colspan="6">
                                    <h3>Monthly Interest Provision</h3>
                                </th>
                            </tr>
                            <tr @click="toggleDetails('intetest')">
                                <th>
                                    <i style="font-size: 14px;" :class="`fa fa-chevron-circle-${opened.includes('intetest') ? 'up text-danger' : 'right text-success'}`"></i> 
                                    Installment #
                                </th>
                                <th>Date</th>
                                <th>Number of Days</th>
                                <th>Interest Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loan.monthly_interests.length > 0">
                                <template v-if="opened.includes('intetest')">
                                    <tr v-for="(interest, i) in loan.monthly_interests" :key="i">
                                        <td>{{ interest.provision_no }}</td>
                                        <td>{{ interest.porvision_date }}</td>
                                        <td>{{ interest.number_of_days }}</td>
                                        <td>{{ currencyFormat(interest.amount, loan.currency, 'en-US') }}</td>
                                        <td>
                                            <span class="badge" :class="`${interest.provision_status== 'Provisioned' ? 'badge-success' :  'badge-warning'}`">{{ interest.provision_status }}</span>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="5" class="text-center">{{ loan.monthly_interests.length == 1 ? '1 record' : `${loan.monthly_interests.length} records` }} found</td>
                                    </tr>
                                </template>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="5" class="text-center">Monthly Interest Not Found.</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <table class="table table-sm table-bordered" v-if="loan.monthly_principals != undefined">
                        <thead>
                            <tr>
                                <th class="text-center" colspan="6">
                                    <h3>Monthly Principal Provision</h3>
                                </th>
                            </tr>
                            <tr @click="toggleDetails('principal')">
                                <th>
                                    <i style="font-size: 14px;" :class="`fa fa-chevron-circle-${opened.includes('principal') ? 'up text-danger' : 'right text-success'}`"></i> 
                                    Installment #
                                </th>
                                <th>Date</th>
                                <th>Number of Days</th>
                                <th>Interest Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loan.monthly_principals.length > 0">
                                <template v-if="opened.includes('principal')">
                                    <tr v-for="(interest, i) in loan.monthly_principals" :key="i">
                                        <td>{{ interest.provision_no }}</td>
                                        <td>{{ interest.porvision_date }}</td>
                                        <td>{{ interest.number_of_days }}</td>
                                        <td>{{ currencyFormat(interest.amount, loan.currency, 'en-US') }}</td>
                                        <td>
                                            <span class="badge" :class="`${interest.provision_status== 'Provisioned' ? 'badge-success' :  'badge-warning'}`">{{ interest.provision_status }}</span>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="5" class="text-center">{{ loan.monthly_interests.length == 1 ? '1 record' : `${loan.monthly_interests.length} records` }} found</td>
                                    </tr>
                                </template>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="5" class="text-center">Monthly Principal Not Found.</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center" colspan="7">
                                    <h3>Quarterly Interest Payment</h3>
                                </th>
                            </tr>
                            <tr>
                                <th>Installment #</th>
                                <th>Date</th>
                                <th>Number of Days</th>
                                <th>Interest Amount</th>
                                <th>Principal Amount</th>
                                <th>Outstanding Balance</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loan.installments.length > 0">
                                <tr v-for="(row, i) in loan.installments" :key="i">
                                    <td>{{ row.installment_no }}</td>
                                    <td>{{ row.installment_date }}</td>
                                    <td>90</td>
                                    <td>
                                        <span class="badge" :class="`${row.interest_provision_status== 'Paid' ? 'badge-success' :  'badge-warning'}`">{{ row.interest_provision_status }}</span>
                                        <span class="pull-right">{{ currencyFormat(row.interest, loan.currency, 'en-US') }}</span>
                                    </td>
                                    <td>
                                        <span class="badge" :class="`${row.principal_provision_status== 'Paid' ? 'badge-success' :  'badge-warning'}`" v-if="row.principal > 0">{{ row.principal_provision_status }}</span>
                                        <span class="pull-right">{{ currencyFormat(row.principal, loan.currency, 'en-US') }}</span>
                                    </td>
                                    <td>
                                        <span class="pull-right">{{ currencyFormat(row.outstanding, loan.currency, 'en-US') }}</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm" v-if="row.interest_journal_master_id ==  null" @click="confirmInterestPayment(row)">Intetest Payment</button>
                                        <button type="button" class="btn btn-success btn-sm" v-if="row.principal > 0 && row.principal_journal_master_id == null" @click="confirmPrincipalPayment(row)">Principal Payment</button>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="7" class="text-center">No Quarterly Interest and Principal Found.</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </template>
                
            </div>
        </div>

        <div v-if="installment && installment.id != undefined" class="modal fade apps-modal apps-data-modal" id="interestPaymentConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 50%; left: 17%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <!-- <button type="button" class="close" aria-label="Close" @click="cancelConfirmation"><i class="fa fa-times"></i></button> -->
                    <div class="content-area p-4" id="printable-area">
                        <h4 class="font-weight-bold text-center">Quarterly Interest Payment</h4>
                        <hr>
                        <div id="loaded-content">
                            <div class="item_section">
                                <div class="row">
                                    <div class="col pt-0" style="height:auto; overflow:auto; text-align: center;">Are you sure, you want to payment the interest amount <strong>{{ currencyFormat(installment.interest, loan.currency, 'en-US') }}</strong> for installment <strong>{{ installment.installment_no }}</strong> of <strong>{{ loan.code }}</strong></div>
                                </div>
                                <table class="table table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Payable Amount</th>
                                            <th>Paying Amount</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ currencyFormat(installment.interest, loan.currency, 'en-US') }}</td>
                                            <td><input type="number" class="form-control" id="bankPaymentAmount" v-model="bankPaymentAmount" style="max-width: 150px; text-align: right;"></td>
                                            <td>{{ currencyFormat(parseFloat(installment.interest) - parseFloat(bankPaymentAmount), loan.currency, 'en-US') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- <div class="row mt-3">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4 form-group">
                                        <label for="bankPaymentAmount"><strong>Bank Payment Amount</strong></label>
                                        <input class="form-control" id="bankPaymentAmount" v-model="bankPaymentAmount" readonly>
                                    </div>
                                </div> -->
                                <template v-if="modalLoading">
                                    <div class="col text-center">
                                        <h4>Please wait...</h4>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="row mt-5">
                                        <div class="col"></div>
                                        <div class="col">
                                            <button class="btn btn-danger btn-sm mr-3" style="min-width: 75px;" @click="cancelInterestConfirmation">No</button>
                                            <button class="btn btn-success btn-sm" style="min-width: 75px;" @click="acceptInterestConfirmation">Confirm</button>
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

        <div v-if="installment && installment.id != undefined" class="modal fade apps-modal apps-data-modal" id="principalPaymentConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 50%; left: 17%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <!-- <button type="button" class="close" aria-label="Close" @click="cancelConfirmation"><i class="fa fa-times"></i></button> -->
                    <div class="content-area p-4" id="printable-area">
                        <h4 class="font-weight-bold text-center">Quarterly Principal Payment</h4>
                        <hr>
                        <div id="loaded-content">
                            <div class="item_section">
                                <div class="row">
                                    <div class="col pt-0" style="height:auto; overflow:auto; text-align: center;">Are you sure, you want to payment the principal amount <strong>{{ currencyFormat(installment.principal, loan.currency, 'en-US') }}</strong> for installment <strong>{{ installment.installment_no }}</strong> of <strong>{{ loan.code }}</strong></div>
                                </div>
                                <table class="table table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Payable Amount</th>
                                            <th>Paying Amount</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ currencyFormat(installment.principal, loan.currency, 'en-US') }}</td>
                                            <td><input type="number" class="form-control" id="bankPaymentAmount" v-model="bankPaymentAmount" style="max-width: 150px; text-align: right;"></td>
                                            <td>{{ currencyFormat(parseFloat(installment.principal) - parseFloat(bankPaymentAmount), loan.currency, 'en-US') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <template v-if="modalLoading">
                                    <div class="col text-center">
                                        <h4>Please wait...</h4>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="row mt-5">
                                        <div class="col"></div>
                                        <div class="col">
                                            <button class="btn btn-danger btn-sm mr-3" style="min-width: 75px;" @click="cancelPrincipalConfirmation">No</button>
                                            <button class="btn btn-success btn-sm" style="min-width: 75px;" @click="acceptPrincipalConfirmation">Confirm</button>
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

        <!-- <div v-if="loan" class="modal fade apps-modal apps-data-modal" id="sattlementConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 50%; left: 17%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    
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
        </div> -->

    </div>
</template>

<script>
export default {
    name: "LTLProcessPaymentIndex",
    data() {
        return {
            base_url: window.location.origin,
            fields: {
                loan_type: null,
                loan: null,
                settlementDate: null,
                exciseDuty: null,
            },
            loan: null,
            loading: false,
            modalLoading: false,
            bankPaymentAmount: 0,
            loans: [],
            installment: {},
            quarterlyInstallments: [],
            monthlyPrincipalProvisions: [],
            monthlyInterestProvisions: [],
            opened: [],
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
        toggleDetails(key) {
            const index = this.opened.indexOf(key);
            if (index > -1) {
                this.opened.splice(index, 1)
            } else {
                this.opened.push(key)
            }
        },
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
                axios.post('/accounting/ltl/get-quarterly-interests', { loan: this.fields.loan })
                    .then(response => {
                        this.loan = response.data.data;
                        // this.monthlyInterestProvisions = this.data.data.monthly_interests
                        // this.monthlyPrincipalProvisions = this.data.data.monthly_principals
                        // this.quarterlyInstallments = this.data.data.installments

                        this.loading = false;
                    })
                    .catch(error => {
                        console.log(error);

                        this.loading = false;
                    });
            // }
        },
        confirmInterestPayment(row) {
            this.installment = row
            this.bankPaymentAmount = row.interest
            this.$nextTick(() => {
                $("#interestPaymentConfirmationModal").modal('show');
            });
            
        },
        confirmPrincipalPayment(row) {
            this.installment = row
            this.bankPaymentAmount = row.principal
            this.$nextTick(() => {
                $("#principalPaymentConfirmationModal").modal('show');
            });
            
        },
        acceptInterestConfirmation() {
            this.modalLoading = true;
            axios.post('/accounting/ltl/quarterly-interest-payment', { installment: this.installment.id, amount: this.bankPaymentAmount })
                .then(response => {
                    // console.log(response.data)
                    if (response.data.type == 'success') {
                        let responseData = response.data.data;
                        let index = this.loan.installments.findIndex(i => i.id == responseData.id)
                        if (index != -1) {
                            this.loan.installments[index] = responseData
                        }
                        // this.loanChanged()
                        $("#interestPaymentConfirmationModal").modal('hide');
                    }
                    $.notify("Quarterly interest amound paid", "success");
                })
                .catch(error => {
                    // console.log(error.response.data.message)
                    this.modalLoading = false;
                    if (error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                });
        },
        cancelInterestConfirmation() {
            this.installment = null;
            $("#interestPaymentConfirmationModal").modal('hide');
        },
        acceptPrincipalConfirmation() {
            this.modalLoading = true;
            axios.post('/accounting/ltl/quarterly-principal-payment', { installment: this.installment.id, amount: this.bankPaymentAmount })
                .then(response => {
                    // console.log(response.data)
                    if (response.data.type == 'success') {
                        // console.log(response.data.message, response.data.type)
                        let responseData = response.data.data;
                        let index = this.loan.installments.findIndex(i => i.id == responseData.id)
                        if (index != -1) {
                            this.loan.installments[index] = responseData
                        }
                        // this.loanChanged()
                        $("#principalPaymentConfirmationModal").modal('hide');
                    }
                    $.notify("Quarterly principal amound paid", "success");
                })
                .catch(error => {
                    // console.log(error.response.data.message)
                    this.modalLoading = false;
                    if (error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                });
        },
        cancelPrincipalConfirmation() {
            this.installment = null;
            $("#principalPaymentConfirmationModal").modal('hide');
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
