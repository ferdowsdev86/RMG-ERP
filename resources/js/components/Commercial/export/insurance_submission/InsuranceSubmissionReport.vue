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
                                <div class="row" id="insuranceSubmissionReport">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col"></div>
                                        </div>

                                        <div class="row fixed-a4-height">
                                            <div class="col-12 mt-3">
                                                <h6 class="text-center" style="font-weight: bold !important;">BGIC INSURANCE SUBMIT TO ACCOUNTS</h6>
                                                <h6 class="text-center" style="font-weight: bold !important;">DATE : {{currentDate()}}</h6>

                                                <table class="table table-bordered subject text-center" style="padding: 0.25rem !important; font-size: 8pt !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">SL</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Invoice No</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Value&nbsp;$</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">BGIC No:</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Date</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; font-weight: bold !important;">Premium TK</td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{ i+1 }}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">{{inv.invoice_no}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">${{parseFloat(inv.total_invoice_value).toFixed(2)}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; text-transform: uppercase;">{{inv.insurance_no}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important; text-transform: uppercase;">{{inv.ex_factory_date?dateFormat(inv.ex_factory_date):''}}</td>
                                                            <td style="padding: 0.25rem !important; font-size: 8pt !important; text-align: center !important;">TK {{inv.insurance_charge?new Intl.NumberFormat('en-IN').format(inv.insurance_charge):0}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-weight: bold !important; text-align: center !important; padding: 0.25rem !important; font-size: 8pt !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: center !important; padding: 0.25rem !important; font-size: 8pt !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: center !important; padding: 0.25rem !important; font-size: 8pt !important;">
                                                                ${{new Intl.NumberFormat('en-IN').format(total_invoice_value)}}
                                                            </td>
                                                            <td style="font-weight: bold !important; text-align: center !important; padding: 0.25rem !important; font-size: 8pt !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: center !important; padding: 0.25rem !important; font-size: 8pt !important;"></td>
                                                            <td style="font-weight: bold !important; text-align: center !important; padding: 0.25rem !important; font-size: 8pt !important;">
                                                                Tk&nbsp;{{new Intl.NumberFormat('en-IN').format(total_freight_taka)}}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <table class="table table-borderless" style="width: 100%;">
                                                    <tr >
                                                        <td  style="width: 20px !important;">
                                                            <br />
                                                            <u style="font-weight: bold !important; text-align: left !important; padding: 0.25rem !important; font-size: 8pt !important; font-style: oblique !important;">
                                                                Signature :
                                                            </u>
                                                            <br />
                                                            <br />
                                                            <br />
                                                        </td>
                                                        <td style="width: 60px !important;">
                                                        &nbsp;
                                                        </td>
                                                        <td style="width: 20px !important;" >
                                                            <br />
                                                            <u style="font-weight: bold !important; text-align: left !important; padding: 0.25rem !important; font-size: 8pt !important; font-style: oblique !important;">
                                                                Reseived By Signature : 
                                                            </u>
                                                            <br />
                                                            <br />
                                                            <br />
                                                        </td>
                                                    </tr>
                                                    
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
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "insuranceSubmissionReport",
        mounted() {
            this.image_src = window.location.origin;
        },
        data() {
            return {
                image_src: "",
                fields: {
                    total_invoice_value: 0,
                    total_freight_taka: 0,
                    date: "",
                    invoices: [],
                },
                total_invoice_value: 0,
                total_freight_taka: 0,
            };
        },
        props: ["item"],
        created() {
            this.image_src = window.location.origin;
            this.setCalculationData();
        },
        computed: {},
        methods: {
            setCalculationData() {
                this.total_invoice_value = 0;
                this.total_freight_taka = 0;
                this.fields.total_invoice_value = 0;
                this.fields.total_freight_taka = 0;

                this.item.filter((invoice) => {
                    this.total_invoice_value = !isNaN(invoice.total_invoice_value) && invoice.total_invoice_value != null ? this.total_invoice_value + parseFloat(invoice.total_invoice_value) : this.total_invoice_value;
                    this.total_freight_taka = !isNaN(invoice.insurance_charge) && invoice.insurance_charge != null ? this.total_freight_taka + parseFloat(invoice.insurance_charge) : this.total_freight_taka;
                });

                this.fields.total_invoice_value = this.total_invoice_value;
                this.fields.total_freight_taka = this.total_freight_taka;
            },

            currentDate() {
                // let msec = Date.parse(this.item.submission_date);
                const current = new Date(this.item[0].submission_date?this.item[0].submission_date:'');
                console.log(current,'current');
                let ye = new Intl.DateTimeFormat("en", { year: "numeric" }).format(current);
                let mo = new Intl.DateTimeFormat("en", { month: "long" }).format(current);
                let da = new Intl.DateTimeFormat("en", { day: "2-digit" }).format(current);
                console.log(`${da}-${mo}-${ye}`);
                return `${da}-${mo}-${ye}`;
            },
            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/insurance-submission-report.css"],
                });

                print.render(document.getElementById("insuranceSubmissionReport"));
            },
            dateFormat(date) {
              
              const current = new Date(date);
                let ye = new Intl.DateTimeFormat("en", { year: "numeric" }).format(current);
                let mo = new Intl.DateTimeFormat("en", { month: "short" }).format(current);
                let da = new Intl.DateTimeFormat("en", { day: "2-digit" }).format(current);
                return `${da}-${mo}-${ye}`;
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
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        background-color: inherit;
        z-index: 1055;
        background: #fff;
    }
    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
        z-index: 99999;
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
