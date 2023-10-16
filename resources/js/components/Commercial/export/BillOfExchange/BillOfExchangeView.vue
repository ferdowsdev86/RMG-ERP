<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;">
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
                                <div class="row" id="billOfExchangeReport">
                                    <div class="col">
                                        <!-- <div class="row">
                                            <div class="col">
                                                <div style="text-align: right !important;">
                                                    <img class="" :src="item[0]?image_src+item[0].hr_unit_logo:''" alt="Image Not Found" style="max-height: 90px;" />
                                                </div>
                                            </div>
                                        </div> -->
                                        <section>
                                            <div class="boe-content pb-5 mt-5 clearfix">
                                                <div class="text-uppercase">
                                                    <div>
                                                        <h3 class="text-center pb-5">Bill of Exchange</h3>
                                                        <div class="d-flex justify-content-between" style="font-size: 12px; line-height: 16px;">
                                                            <p>For US{{ currencyAsUsd(item.total_value) }}</p>
                                                            <p style="width: 300px;">
                                                                Invoice No: {{ item.invoices }}<br />
                                                                Date: {{ item.today }}
                                                            </p>
                                                        </div>
                                                    </div> <!-- Header -->

                                                    <div class="bill-content" style="font-size: 12px; line-height: 16px;">
                                                        <p style="text-align: justify;">
                                                            <span v-if="parseInt(item.buyer_id) === 162">
                                                            Cash against documents (CAD) {{ item.ageing }} days of
                                                            </span>
                                                            <span v-else>
                                                                {{ item.ageing }} days end of the month after shipment date of
                                                            </span>


                                                            this first bill of exchange (second being unpaid) Pay to {{ item.lean_bank }}, {{ item.lean_bank_address }}. Or order the sum of</p>
                                                        <p>U.S. {{ item.total_value_in_words }} </p>
                                                        <p style="text-align: justify;">Value received and charge the same to account of {{ item.address }} <br />Drawn under: {{ item.buyer_bank }}, {{ item.buyer_bank_address }}</p>
                                                        <div style="margin-left: 100px;">
                                                            <table>
                                                                <tbody>
                                                                    <template v-for="(lc, k) in item.lc_no">
                                                                    <tr :key="k">
                                                                        <td style="padding: 5px 28px">{{parseInt(item.lc_type) === 2 ? 'L/C' : 'Contract'}} No. {{ item.lc_no[k] }}</td>
                                                                        <td style="padding: 10px 8px">Dated {{ item.lc_date[k] }}</td>
                                                                    </tr>
                                                                    </template>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <p>To: {{ item.buyer_bank }}, {{ item.buyer_bank_address }}</p>
                                                    </div><!-- body -->
                                                </div>

                                                <div class="float-right text-right" style="font-size: 12px; line-height: 16px;">
                                                    <p class="pb-5" style="text-align: right;">{{ item.unit }}</p>
                                                    <p style="text-align: right;">Authorized Signature.</p>
                                                </div><!-- Signature -->
                                            </div>
                                            <div style="border-bottom: 1px dashed #555"></div>
                                            <div class="boe-content pt-5 clearfix">
                                                <div class="text-uppercase">
                                                    <div>
                                                        <h3 class="text-center pb-5">Bill of Exchange</h3>
                                                        <div class="d-flex justify-content-between" style="font-size: 12px; line-height: 16px;">
                                                            <p>For US{{ currencyAsUsd(item.total_value) }}</p>
                                                            <p style="width: 300px;">
                                                                Invoice No: {{ item.invoices }}<br />
                                                                Date: {{ item.today }}
                                                            </p>
                                                        </div>
                                                    </div> <!-- Header -->

                                                    <div class="bill-content" style="font-size: 12px; line-height: 16px;">
                                                        <p style="text-align: justify;">
                                                            <span v-if="parseInt(item.buyer_id) === 162">
                                                            Cash against documents (CAD) {{ item.ageing }} days of
                                                            </span>
                                                            <span v-else>
                                                                {{ item.ageing }} days end of the month after shipment date of
                                                            </span> this second bill of exchange (first being unpaid) Pay to {{ item.lean_bank }}, {{ item.lean_bank_address }}. Or order the sum of
                                                        </p>
                                                        <p>U.S. {{ item.total_value_in_words }} </p>
                                                        <p style="text-align: justify;">Value received and charge the same to account of {{ item.address }} <br />Drawn under: {{ item.buyer_bank }}, {{ item.buyer_bank_address }}</p>
                                                        <div style="margin-left: 100px;">
                                                            <table>
                                                                <tbody>
                                                                    <template v-for="(lc, k) in item.lc_no">
                                                                    <tr :key="k">
                                                                        <td style="padding: 5px 28px">{{parseInt(item.lc_type) === 2 ? 'L/C' : 'Contract'}} No. {{ item.lc_no[k] }}</td>
                                                                        <td style="padding: 10px 8px">Dated {{ item.lc_date[k] }}</td>
                                                                    </tr>
                                                                    </template>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <p>To: {{ item.buyer_bank }}, {{ item.buyer_bank_address }}</p>
                                                    </div><!-- body -->
                                                </div>

                                                <div class="float-right" style="font-size: 12px; line-height: 16px;">
                                                    <p class="pb-5" style="text-align: right;">{{ item.unit }}</p>
                                                    <p style="text-align: right;">Authorized Signature.</p>
                                                </div><!-- Signature -->
                                            </div>
                                        </section>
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
        name: "BillOfExchangeView",
        mounted() {
            this.image_src = window.location.origin;
        },
        data() {
            return {
                image_src: "",
            };
        },
        props: ["item"],
        created() {
            this.image_src = window.location.origin;
        },
        computed: {},
        methods: {
            currencyAsUsd(number) {
                return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', currencySign: 'accounting' }).format(number);
            },
            currentDate() {
                const current = new Date();
                let ye = new Intl.DateTimeFormat("en", { year: "numeric" }).format(current);
                let mo = new Intl.DateTimeFormat("en", { month: "short" }).format(current);
                let da = new Intl.DateTimeFormat("en", { day: "2-digit" }).format(current);
                console.log(`${da}-${mo}-${ye}`);
                return `${da}-${mo}-${ye}`;
            },

            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/bill-of-exchange-report.css"],
                });

                print.render(document.getElementById("billOfExchangeReport"));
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
        font-size: 9pt !important;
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
    .c-table td {
        white-space: nowrap;
    }

    .bill-content > p {
        margin-top: 10px;
        margin-bottom: 10px;
    }
</style>
