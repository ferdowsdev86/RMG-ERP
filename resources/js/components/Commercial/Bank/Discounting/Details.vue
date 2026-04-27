<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                        data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Details
                    </h5>

                </div>
                <div class="modal-body" style="margin-top: 20px;">
                    <div class="row" v-if="loader">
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
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <table class="table table-bordered table-sm w-100">
                                <tbody>
                                    <tr>
                                        <th>Type</th>
                                        <td>{{ field.discounting.type === 2 ? 'Discounting' : 'RF' }}</td>
                                        <th>Date</th>
                                        <td>{{ field.discounting.discount_date }}</td>
                                        <th>Unit</th>
                                        <td>{{ $parent.attributes.units[field.discounting.unit_id]?.name }}</td>
                                        <th>Buyer</th>
                                        <td>{{ $parent.attributes.buyers[field.discounting.buyer_id]?.name }}</td>
                                    </tr>   
                                    <tr>
                                        <th>Bank</th>
                                        <td>{{ $parent.attributes.banks[field.discounting.bank_id]?.name }}</td>
                                        <th>File No.</th>
                                        <td>{{ $parent.attributes.files[field.discounting.file_id]?.name }}</td>
                                        <th>Interest Rate (%)</th>
                                        <td>{{ field.discounting.interest_rate }}</td>
                                        <td colspan="2"></td>
                                    </tr>   
                                </tbody>
                            </table>

                            <table class="table table-bordered table-sm w-100">
                                <thead>
                                    <tr class="bg-primary text-white text-center">
                                        <th>SL</th>
                                        <th>Invoice No</th>
                                        <th>Bank Bill No</th>
                                        <th>Statement Date</th>
                                        <th>Invoice Value</th>
                                        <th>{{ field.type === 2 ? 'Discount' : 'RF' }} Value ($)</th>
                                        <th v-if="Number(field.type) === 3">Bank Charge ($)</th>
                                        <th v-if="Number(field.type) === 3">Prepaid Interest ($)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(invoice, index) in field.invoices" :key="index">
                                        <td class="text-center">{{ index+1 }}</td>
                                        <td class="text-center">{{ invoice.invoice_no }}</td>
                                        <td class="text-center">{{ invoice.bank_bill_no }}</td>
                                        <td class="text-center">{{ invoice.statement_date }}</td>
                                        <td class="text-right">{{ invoice.value }}</td>
                                        <td class="text-right">{{ invoice.discount_value }}</td>
                                        <td class="text-right" v-if="Number(field.type) === 3">{{ invoice.bank_charge }}</td>
                                        <td class="text-right" v-if="Number(field.type) === 3">{{ invoice.prepaid_interest }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-right font-weight-bold">Total</th>
                                        <th class="text-right font-weight-bold">{{ field.discounting.total_value }}</th>
                                        <th class="text-right font-weight-bold">{{ field.discounting.total_discount_value }}</th>
                                        <td class="text-right font-weight-bold" v-if="Number(field.type) === 3">{{ field.discounting.total_bank_charge }}</td>
                                        <td class="text-right font-weight-bold" v-if="Number(field.type) === 3">{{ field.discounting.total_prepaid_interest }}</td>
                                    </tr>
                                </tbody>
                            </table>
                         </div>
                    </div>
                        
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "DiscountingDetails",
    props:['id'],
    data() {
        return {
            loader: false,
            field: {},
        };
    },
    created() {
        this.fetchData();
    },
    methods: {
        fetchData() {
                this.loader = true;
                this.export_invoices = [];
                axios.get(`/commercial/bank/discounting/${this.id}`)
                .then(res => {
                    this.loader = false;
                    this.field = res.data;
                })
                .catch(err => {
                    this.loader = false;
                    console.log(err);
                })
 
        },
    }
}
</script>