<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Anti Mold Bags Statement">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" id="apmReport">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col"></div>
                                        </div>

                                        <div class="row fixed-a4-height">
                                            <div class="col-12 mt-3">
                                                <h5 class="text-center" style="font-weight: bold !important;">{{item[0]?item[0].b_shortname:''}} Freight Breakdown</h5>
                                                <b style="font-size: 8pt !important;">Report Print Date & Time : {{ currentDate() }}</b>
                                                <hr id="linecolor" style="border: 1px solid black !important;" />
                                                <table class="table table-bordered subject text-center" style="padding: 0.25rem !important; font-size: 8pt !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">SL</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">FNO</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Invoice No</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Invoice Value</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Item</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Ship Date</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Qty PCS</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Freight Taka</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Exchange Rate</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Freight Usd</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Freight Rcv Pcs</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Freight Rcv Usd</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Carrier</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Country</td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{ i+1 }}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.file_no}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.invoice_no}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">${{parseFloat(inv.total_invoice_value).toFixed(2)}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.item}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.vessel_sail}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">{{inv.total_invoice_qty}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">Tk&nbsp;{{parseFloat(inv.feeder_amount).toFixed(2)}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">{{parseFloat(inv.feeder_exc_rate).toFixed(2)}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">${{parseFloat(inv.feeder_dollar_amount).toFixed(2)}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">${{parseFloat(inv.freight_rcv_usd).toFixed(2)}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: right !important;">${{parseFloat(inv.total_freight_rcv).toFixed(2) }}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.shipping_company_name}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.country_name}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important; font-size: 8pt !important;">Total :</td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important; font-size: 8pt !important;">
                                                                ${{new Intl.NumberFormat('en-IN').format(total_invoice_value)}}
                                                            </td>
                                                            <td colspan="2" style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important; font-size: 8pt !important;">{{total_qty_pcs }}</td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important; font-size: 8pt !important;">
                                                                Tk&nbsp;{{new Intl.NumberFormat('en-IN').format(total_freight_taka)}}
                                                            </td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important; font-size: 8pt !important;">
                                                                ${{new Intl.NumberFormat('en-IN').format(total_freight_usd)}}
                                                            </td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: right !important; padding: 0.25rem !important; font-size: 8pt !important;">
                                                                ${{new Intl.NumberFormat('en-IN').format(total_freight_rcv_usd)}}
                                                            </td>
                                                            <td colspan="3" style="font-weight: bold !important; text-align: right !important;"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <table class="table table-sm table-bordered table-hover text-center" style="width: 40% !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="2" scope="col" style="font-weight: bold !important; vertical-align: top !important; text-align: center !important; font-size: 8pt !important;">Summary</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-weight: bold !important; text-align: right !important; font-size: 8pt !important;">Total Expenses :</td>
                                                            <td style="font-weight: bold !important; text-align: right !important; font-size: 8pt !important;">
                                                                ${{new Intl.NumberFormat('en-IN').format(Math.round(fields.total_expenses))}}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-weight: bold !important; text-align: right !important; font-size: 8pt !important;">Total Freight Receive :</td>
                                                            <td style="font-weight: bold !important; text-align: right !important; font-size: 8pt !important;">${{new Intl.NumberFormat('en-IN').format(fields.total_freight_receive)}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 70%; font-weight: bold !important; text-align: right !important; border: 1px solid white !important; font-size: 8pt !important;">
                                                                Over Freight Receive From {{item[0]?item[0].b_shortname:''}}:
                                                            </td>
                                                            <td style="width: 30%; font-weight: bold !important; text-align: right !important; border: 1px solid white !important; font-size: 8pt !important;">
                                                                ${{new Intl.NumberFormat('en-IN').format(fields.over_freight_receive)}}
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td style="font-weight: bold !important; text-align: right !important; border: 1px solid white !important; font-size: 8pt !important;">Per Pcs Expenses (Freight) :</td>
                                                            <td style="font-weight: bold !important; text-align: right !important; border: 1px solid white !important; font-size: 8pt !important;">${{fields.per_pcs_expenses}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Close </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0"><i class="fa fa-print"></i> Print</button>

                    <a :href="urldata" target="_blank" class="btn btn-success btn-sm" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"> <i class="fa fa-file-excel-o"></i> Excel </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "auditSubmissionReport",
        mounted() {
            this.image_src = window.location.origin;
        },
        data() {
            return {
                image_src: window.location.origin,
                url: window.location.origin,
                fields: {
                    total_expenses: 0,
                    total_freight_receive: 0,
                    over_freight_receive: 0,
                    per_pcs_expenses: 0,
                    date: "",
                    invoices: [],
                },
                total_invoice_value: 0,
                total_qty_pcs: 0,
                total_freight_taka: 0,
                total_freight_usd: 0,
                total_freight_rcv_usd: 0,
            };
        },
        props: ["item"],
        created() {
            this.image_src = window.location.origin;
            this.urldata = this.url + "/commercial/export/audit_submission/view/" + this.item[0].audit_submit_id + "?&type=excel";
            this.setCalculationData();
        },
        computed: {},
        methods: {
            setCalculationData() {
                this.total_invoice_value = 0;
                this.total_qty_pcs = 0;
                this.total_freight_taka = 0;
                this.total_freight_usd = 0;
                this.total_freight_rcv_usd = 0;

                this.fields.total_expenses = 0;
                this.fields.total_freight_receive = 0;
                this.fields.over_freight_receive = 0;
                this.fields.per_pcs_expenses = 0;

                this.item.filter((invoice) => {
                    this.total_invoice_value = !isNaN(invoice.total_invoice_value) && invoice.total_invoice_value != null ? this.total_invoice_value + parseFloat(invoice.total_invoice_value) : this.total_invoice_value;
                    this.total_qty_pcs = !isNaN(invoice.total_invoice_qty) && invoice.total_invoice_qty != null ? this.total_qty_pcs + parseInt(invoice.total_invoice_qty) : this.total_qty_pcs;
                    this.total_freight_taka = !isNaN(invoice.feeder_amount) && invoice.feeder_amount != null ? this.total_freight_taka + parseFloat(invoice.feeder_amount) : this.total_freight_taka;
                    this.total_freight_usd = !isNaN(invoice.feeder_dollar_amount) && invoice.feeder_dollar_amount != null ? this.total_freight_usd + parseFloat(invoice.feeder_dollar_amount) : this.total_freight_usd;
                    this.total_freight_rcv_usd = !isNaN(invoice.total_freight_rcv) && invoice.total_freight_rcv != null ? this.total_freight_rcv_usd + parseFloat(invoice.total_freight_rcv) : this.total_freight_rcv_usd;
                });

                this.total_invoice_value = Math.round(this.total_invoice_value);
                // this.total_qty_pcs = Math.round(this.total_qty_pcs);
                this.total_freight_taka = !isNaN(this.total_freight_taka) ? Math.round(this.total_freight_taka) : 0;
                this.total_freight_usd = !isNaN(this.total_freight_usd) ? Math.round(this.total_freight_usd) : 0;
                this.total_freight_rcv_usd = !isNaN(this.total_freight_rcv_usd) ? Math.round(this.total_freight_rcv_usd) : 0;
                this.total_qty_pcs = !isNaN(this.total_qty_pcs) ? this.total_qty_pcs : 0;

                this.fields.total_expenses = !isNaN(this.total_freight_usd) ? Math.round(this.total_freight_usd) : 0;
                this.fields.total_freight_receive = !isNaN(this.total_freight_rcv_usd) ? Math.round(this.total_freight_rcv_usd) : 0;
                this.fields.over_freight_receive = this.total_freight_rcv_usd - this.total_freight_usd;
                this.fields.per_pcs_expenses = !isNaN(this.total_freight_rcv_usd) && this.total_qty_pcs != 0 ? (this.total_freight_usd / this.total_qty_pcs).toFixed(2) : 0;
                this.fields.per_pcs_expenses = !isNaN(this.fields.per_pcs_expenses) ? this.fields.per_pcs_expenses : 0;
            },

            currentDate() {
                let date = new Date();
                let options = {
                    weekday: "long",
                    year: "numeric",
                    month: "short",
                    day: "numeric",
                    hour: "2-digit",
                    minute: "2-digit",
                };

                return date.toLocaleTimeString("en-us", options);
            },
            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/audit-submission-report.css"],
                });

                print.render(document.getElementById("apmReport"));
            },
        },
    };
</script>

<style scoped>
    .p {
        text-align: justify !important;
    }
    .bt-1 {
        border-top: 1px solid #000;
        width: 137px !important;
    }

    .fixed-a4-height table.table-bordered > tbody > tr > td {
        border: 1px solid #000;
    }

    .bb-2 {
        border-bottom: 2px solid #000;
    }

    .bb-1 {
        border-bottom: 1px solid #000;
        font-size: 8pt !important;
    }
    .bb-2 p {
        margin-left: 10px !important;
        font-family: "Z003";
        font-size: 20px !important;
    }

    .br-2 {
        border-right: 3px solid #000;
        margin-top: 5px;
    }

    .fixed-a4-height {
        height: 800px !important;
        min-height: 800px !important;
    }

    .modal-footer {
        position: sticky;
        bottom: 0;
        background-color: inherit; /* [1] */
        z-index: 1055; /* [2] */
    }
    span {
        font-size: 12px;
    }
    table.subject td {
        padding: 0px !important;
    }
    .download-table td {
        border: 1px solid #dee2e6 !important;
    }
    .download-table th {
        color: white !important;
    }
    .custom-table {
        margin: 0 !important;
        color: black !important;
    }
    .custom-table {
        border: 0px !important;
    }
    .custom-table th,
    .custom-table td {
        border: 1px solid black;
    }
    td {
        white-space: nowrap !important;
    }
</style>
