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
                            Apparel Payment Release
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
                <form id="sampleModal" >
                    <div class="modal-body" style="padding: 10px 0 0 0;">
                        <div class="container-fluid pt-3" style="position: relative;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="item.code" id="code" readonly class="form-control">
                                        <label for="code">Reference Code</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="item.paid_date" readonly id="paid_date"
                                            class="form-control">
                                        <label for="paid_date">Date</label>
                                    </div>
                                </div>

                            </div>
                            <div class="row" id="printarea">
                                <div class="col-md-12 py-0" style="height: 550px;overflow: scroll;">
                                    <table class="table table-sm table-bordered m-0" id="invoiceTable" border="1" style="width: 100% !important;">
                                        <thead>
                                            <tr class="text-center sticky-head">
                                                <th class="bg-primary">Unit</th>
                                                <th class="bg-primary">Bank</th>
                                                <th class="bg-primary"></th>
                                                <th class="bg-primary">File No</th>
                                                <th class="bg-primary">Ref. Code</th>
                                                <th class="bg-primary">Invoice No</th>
                                                <th class="bg-primary">Country</th>
                                                <th class="bg-primary">ETA</th>
                                                <th class="bg-primary">Claimed <br>Value</th>
                                                <th class="bg-primary">Inc. (+)/Dec. (-)</th>
                                                <th class="bg-primary">Buyer Adjustment <br>Value</th>
                                                <th class="bg-primary">Buyer Approved <br>Value</th>
                                                <th class="bg-primary">IFC Release <br>Value</th>
                                                <th class="bg-primary">IFC Charge <br>Value</th>
                                                <th class="bg-primary">Custom <br>Value</th>
                                                <th class="bg-primary">Inc. (+)/Dec. (-)</th>
                                                <th class="bg-primary">Apparel <br>Adjustment Value</th>
                                                <th class="bg-primary">Paid Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="$parent.loader">
                                                <tr>
                                                    <td colspan="18" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="Object.keys(invoices).length > 0">
                                                    <template v-for="(unit,i) in invoices">
                                                        <template v-for="(bank,j) in unit.banks">
                                                            <tr v-for="(inv,k) in bank.invoices" :key="`${i}_${j}_${k}`">
                                                                <td class="text-center" :rowspan="unit.total_invoice+unit.banks.length" v-if="j===0&&k===0">{{ unit.name }}</td>
                                                                <td class="text-center" :rowspan="bank.total_invoice" v-if="k===0">{{ bank.name }}</td>
                                                                <td class="text-center">{{ k+1 }}</td>
                                                                <td class="text-center">{{ inv.file_no }}</td>
                                                                <td class="text-center">{{ inv.code }}</td>
                                                                <td class="text-center">{{ inv.invoice_no }}</td>
                                                                <td class="text-center">{{ inv.cnt_name }}</td>
                                                                <td class="text-center">{{ inv.eta_destination_date }}</td>
                                                                <td class="text-right">{{ inv.total_actual_invoice_value }}</td>
                                                                <td class="text-center">({{ parseInt(inv.buyer_adjustment_type) === 1 ? '+' : '-' }})</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ inv.buyer_adjustment_value }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ inv.buyer_approved_value }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ inv.ifc_received_value }}</td>
                                                                <td style="text-align: right;white-space: nowrap;">{{ inv.ifc_charge_value }}</td>
                                                                <td class="text-right">{{ inv.total_invoice_value }}</td>
                                                                <td class="text-center">({{ parseInt(inv.apparel_adjustment_type) === 1 ? '+' : '-' }})</td>
                                                                <td class="text-right">{{ inv.apparel_adjustment_value }}</td>
                                                                <td class="text-right">{{ inv.apparel_paid_value }}</td>
                                                            </tr>
                                                            <tr :key="`${i}_${j}`">
                                                                <td colspan="13"><b>{{ bank.name }} Total</b></td>
                                                                <td><b>{{ bank.custom_value }}</b></td>
                                                                <td colspan="2"></td>
                                                                <td><b>{{ bank.total_paid }}</b></td>
                                                            </tr>
                                                        </template>
                                                        <tr :key="`${i}`">
                                                            <td colspan="14"><b>{{ unit.name }} Total</b></td>
                                                            <td><b>{{ unit.custom_value }}</b></td>
                                                            <td colspan="2"></td>
                                                            <td><b>{{ unit.total_paid }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                        <td colspan="14"><b>Grand Total</b></td>
                                                        <td><b>{{ parseFloat(invoices.reduce((total,{custom_value}) => parseFloat(total)+parseFloat(custom_value||0),0)).toFixed(2) }}</b></td>
                                                        <td colspan="2"></td>
                                                        <td><b>{{ parseFloat(invoices.reduce((total,{total_paid}) => parseFloat(total)+parseFloat(total_paid||0),0)).toFixed(2) }}</b></td>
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
    name:"ViewDetails",
    props:['item'],
    data() {
        return {
            invoices:[],
        }
    },
    computed:{

    },
    mounted() {
        this.getInvoices();
    },
    methods: {
        excelDownload() {
            var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "export-apparel-payment-"+this.item.code+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },


        async getInvoices()
        {
            this.$parent.loader = true;
            await axios
                .get('/commercial/bank/apparel-payment-release/'+this.item.id)
                .then((res) => {
                    this.invoices = res.data;
                    this.$parent.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },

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
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #089bab;
    color:white;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 74px;
    background: white;
    z-index: 999;
}
#invoiceTable tbody td{white-space: nowrap !important;}
#invoiceTable th,
#invoiceTable td{font-size:12px !important;}
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
    margin: 0;
    vertical-align: middle;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>
