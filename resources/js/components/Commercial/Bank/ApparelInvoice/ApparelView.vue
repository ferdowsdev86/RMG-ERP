<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-6 d-flex py-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Apparel Payment Release Plan
                        </h5>
                    </div>
                    <div class="col-md-6 py-0 text-right">
                        <button type="button" class="btn btn-sm btn-success hidden-print"
                            @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                            data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                    </div>

                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 10px 0 0 0;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col-md-12"  id="printarea" >
                                    <table class="table table-sm table-bordered m-0" border="1" style="width: 100% !important;">
                                        <thead>
                                            <tr>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Unit</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Bank</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;"></th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Invoice No.</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C No.</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C Date</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Country</th>
                                                <th class="sticky-head bg-primary text-white">Claimed <br>Value</th>
                                                <th class="sticky-head bg-primary text-white">Inc. (+)/<br>Dec. (-)</th>
                                                <th class="sticky-head bg-primary text-white">Buyer Adjustment <br>Value</th>
                                                <th class="sticky-head bg-primary text-white">Buyer Approved <br>Value</th>
                                                <th class="sticky-head bg-primary text-white">IFC Release <br> Value</th>
                                                <th class="sticky-head bg-primary text-white">IFC Charge <br>Value</th>
                                                <th class="sticky-head bg-primary text-white">Apparel <br>Value</th>
                                                <th class="sticky-head bg-primary text-white">Inc. (+)/<br>Dec. (-)</th>
                                                <th class="sticky-head bg-primary text-white">Apparel <br>Adjustment Value</th>
                                                <th class="sticky-head bg-primary text-white">RIM Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-if="$parent.loader">
                                                <tr>
                                                    <td colspan="17" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="fields.invoices.length > 0">
                                                    <tr>
                                                        <td colspan="5" style="text-align: left;white-space: nowrap;background: #d6f2d6;"><b>Ref. Code: {{ fields.code }}</b></td>
                                                        <td colspan="4" style="text-align: center;white-space: nowrap;background: #d6f2d6;"><b>TT Charge: {{ numberFormat(fields.tt_charge) }}</b></td>
                                                        <td colspan="4" style="text-align: center;white-space: nowrap;background: #d6f2d6;"><b>TTL Value: {{ numberFormat(fields.total_value) }}</b></td>
                                                        <td colspan="4" style="text-align: right;white-space: nowrap;background: #d6f2d6;"><b>Payment Date: {{ fields.payment_due_date }}</b></td>
                                                    </tr>
                                                    <template v-for="(unit, j) in fields.invoices">
                                                        <template v-for="(bank, k) in unit.banks">
                                                            <tr v-for="(data, l) in bank.invoices" :key="`${j}_${k}_${l}`">
                                                                <td style="text-align: center;white-space: nowrap;">{{ unit.name }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ bank.name }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ l+1 }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ data.invoice_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ data.elc_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ dateFormat(data.elc_date) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ data.cnt_name }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.total_actual_invoice_value).toFixed(2) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">({{ parseInt(data.buyer_adjustment_type) === 1 ? '+' : '-' }})</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.buyer_adjustment_value).toFixed(2) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.buyer_approved_value).toFixed(2) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.ifc_received_value).toFixed(2) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.ifc_charge_value).toFixed(2) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.total_invoice_value).toFixed(2) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">({{ parseInt(data.apparel_adjustment_type) === 1 ? '+' : '-' }})</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.apparel_adjustment_value).toFixed(2) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.apparel_paid_value).toFixed(2) }}</td>
                                                            </tr>
                                                            <tr :key="`${j}_${k}`">
                                                                <td></td>
                                                                <td colspan="6"><b>{{ bank.name }} Total</b></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(bank.total_actual_invoice_value) }}</b></td>
                                                                <td colspan="2"></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(bank.buyer_approved_value) }}</b></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(bank.ifc_received_value) }}</b></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(bank.ifc_charge_value) }}</b></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(bank.total_invoice_value) }}</b></td>
                                                                <td colspan="2"></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(bank.apparel_paid_value) }}</b></td>
                                                            </tr>
                                                        </template>
                                                        <tr :key="`${j}`">
                                                            <td colspan="7"><b>{{ unit.name }} Total</b></td>
                                                            <td style="text-align: right;"><b>{{ numberFormat(unit.total_actual_invoice_value) }}</b></td>
                                                            <td colspan="2"></td>
                                                            <td style="text-align: right;"><b>{{ numberFormat(unit.buyer_approved_value) }}</b></td>
                                                            <td style="text-align: right;"><b>{{ numberFormat(unit.ifc_received_value) }}</b></td>
                                                            <td style="text-align: right;"><b>{{ numberFormat(unit.ifc_charge_value) }}</b></td>
                                                            <td style="text-align: right;"><b>{{ numberFormat(unit.total_invoice_value) }}</b></td>
                                                            <td colspan="2"></td>
                                                            <td style="text-align: right;"><b>{{ numberFormat(unit.apparel_paid_value) }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <td colspan="7" style="background: #b6edff;">
                                                            <b>Grand Total</b>
                                                        </td>
                                                        <td style="text-align: right;background: #b6edff;"><b>{{ fields.invoices.length > 0 ? numberFormat(fields.invoices.reduce((total,{total_actual_invoice_value}) => parseFloat(total)+parseFloat(total_actual_invoice_value||0),0)) : '0.00' }}</b></td>
                                                        <td style="text-align: right;background: #b6edff;" colspan="2"></td>
                                                        <td style="text-align: right;background: #b6edff;"><b>{{ fields.invoices.length > 0 ? numberFormat(fields.invoices.reduce((total,{buyer_approved_value}) => parseFloat(total)+parseFloat(buyer_approved_value||0),0)) : '0.00' }}</b></td>
                                                        <td style="text-align: right;background: #b6edff;"><b>{{ fields.invoices.length > 0 ? numberFormat(fields.invoices.reduce((total,{ifc_received_value}) => parseFloat(total)+parseFloat(ifc_received_value||0),0)) : '0.00' }}</b></td>
                                                        <td style="text-align: right;background: #b6edff;"><b>{{ fields.invoices.length > 0 ? numberFormat(fields.invoices.reduce((total,{ifc_charge_value}) => parseFloat(total)+parseFloat(ifc_charge_value||0),0)) : '0.00' }}</b></td>
                                                        <td style="text-align: right;background: #b6edff;"><b>{{ fields.invoices.length > 0 ? numberFormat(fields.invoices.reduce((total,{total_invoice_value}) => parseFloat(total)+parseFloat(total_invoice_value||0),0)) : '0.00' }}</b></td>
                                                        <td style="text-align: right;background: #b6edff;" colspan="2"></td>
                                                        <td style="text-align: right;background: #b6edff;"><b>{{ fields.invoices.length > 0 ? numberFormat(fields.invoices.reduce((total,{apparel_paid_value}) => parseFloat(total)+parseFloat(apparel_paid_value||0),0)) : '0.00' }}</b></td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name:"ApparelInvoiceView",
    props:['item'],
    data() {
        return {
            fields:{
                id:null,
                code:null,
                payment_due_date:null,
                tt_charge:null,
                total_value:null,
                invoices:[],
            },
        }
    },
    mounted() {

        this.fields.payment_due_date = this.item.payment_due_date;
        this.fields.id =  this.item.id;
        this.fields.code =  this.item.code;
        this.fields.tt_charge =  this.item.tt_charge;
        this.fields.total_value =  this.item.total_value;
        this.fields.invoices =  [];
        this.getInvoices();
    },
    methods: {
        async getInvoices()
        {
            this.$parent.loader = true;
            this.fields.invoices = [];
            await axios
                .get('/commercial/bank/apparel-invoice/' + this.item.id)
                .then((res) => {
                    this.fields.invoices = res.data;
                    this.$parent.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "apparel-payment-release-"+this.item.code+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        }

    },
}
</script>

<style scoped>
 .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.sticky-head{
    position: sticky;
    top: 0;
    background: white;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 999;
}

</style>
