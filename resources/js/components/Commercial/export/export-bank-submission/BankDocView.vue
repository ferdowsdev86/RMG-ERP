<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-6 d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Anti Mold Bags Statement">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Bank & Collection Doc Submission</h5>
                        </div>
                        <div class="col-md-6 text-right">
                            <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Close </a>
                            <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0"><i class="fa fa-print"></i> Print</button>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" id="cfCertificateReport">
                                    <div class="col-md-12 letter-container border" :style="`background-image: url(${url}/assets/images/letterheads/${item.hr_unit_short_name}.png);background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding-top: 150px;margin-top: 0px;`">
                                        <div class="fixed-a4-height" style="width:90%;margin: 0 auto;">
                                            <div class="col" v-if="parseInt(item.type) === 1">
                                                <p>Inv no. {{item.invoice}}</p>
                                                <p>DT. {{item.date}}</p>
                                                <br />
                                                <p><b>The Manager</b></p>
                                                <p><b style="text-transform: uppercase;">{{item.bank_name}}</b></p>
                                                <p><b v-html="item.bank_address"></b></p>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50px;padding:0;vertical-align: top;">Subject:</td>
                                                            <td style="vertical-align: top; text-decoration: underline;"><b>Submission of documents against EXP Form no. {{ item.exp_no }} for US$ {{ item.total_value }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p style="margin-bottom: 10px;">
                                                    We got certified of EXP form no. <b>{{ item.exp_no }}</b>. Payment <b>will be received</b> by T.T. for <b>US$ {{ item.total_value }}</b>, Now we are submitting herewith the following shipping docs against T.T. payment, kindly update your record accordingly.

                                                </p>

                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr v-for="(heading,i) in JSON.parse(item.documents_headings)" :key="i">
                                                            <td width="60%" style="padding:3px !important;">{{ i+1 }}. {{heading.name}}</td>
                                                            <td width="40%" style="text-align: center !important;padding:3px !important;">{{heading.copies}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p style="margin-top:10px;" v-if="parseInt(item.ship_mode) === 1">As per requirement of the buyer we are required to endorse the subject AWB in favor of <br> <b style="text-decoration: underline;" v-html="item.np_name"></b></p>
                                                <p style="margin-top:10px;" v-if="parseInt(item.ship_mode) === 2">As per requirement of the buyer we are required to endorse the subject B/L in favor of <br> <b style="text-decoration: underline;" v-html="item.np_name"></b></p>
                                                <p style="margin-top:10px;">And also issue the <b>no objection certificate</b> for release of the shipment.</p>
                                                <br />
                                                <br />
                                                <p>Kindly acknowledge receipt.</p>
                                                <p>Thanking you,</p>
                                                <br>
                                                <p>Yours truly,</p>
                                                <p>
                                                    For {{ item.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                            </div>
                                            <div class="col" v-else>
                                                <p><b>INVOICE NO.</b> {{item.invoice}}</p>
                                                <p><b>DATE:</b> {{item.date}}</p>
                                                <br />
                                                <p>The Manager</p>
                                                <p style="text-transform: uppercase;">{{item.bank_name}}</p>
                                                <p v-html="item.bank_address"></p>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50px;padding:0;vertical-align: top;">Subject:</td>
                                                            <td style="vertical-align: top; text-decoration: underline;"><b>Submission of Documents against for collection payment against {{ parseInt(item.type) === 2 ? 'L/C' : 'S/C' }} NO. {{ item.elc_no }} Date {{ item.elc_date }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p style="margin-bottom: 10px;">
                                                    We are submitting herewith the following documents against of our Inv. No. {{ item.invoice.replace(',',' &') }} for US$ {{ item.total_value }}.
                                                </p>

                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr v-for="(heading,i) in JSON.parse(item.documents_headings)" :key="i">
                                                            <td width="60%" style="padding:3px !important;">{{ i+1 }}. {{heading.name}}</td>
                                                            <td width="40%" style="text-align: center !important;padding:3px !important;">{{heading.copies}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p style="margin-top:10px;">
                                                    <b style="text-decoration: underline;">Drawee:</b><br>
                                                    <b v-html="item.buyer_address"></b>
                                                </p>
                                                <p style="margin-top:10px;">
                                                    <b style="text-decoration: underline;">COllecting Bank Name &amp; Address:</b><br>
                                                    <b v-html="item.buyer_bank"></b><br>
                                                    <b v-html="item.buyer_bank_address"></b>
                                                </p>
                                                <br />
                                                <br />
                                                <p>Thanking you,</p>
                                                <p>Yours truly,</p>
                                                <br>
                                                <p>
                                                    For {{ item.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                            </div>
                                        </div>
                                    </div>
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
        name: "BankDocSubmissionReport",
        data() {
            return {
                url: window.location.origin,
                image_src: "",
            };
        },
        props: ["item"],
        created() {

            this.image_src = window.location.origin;
        },
        computed: {},
        methods: {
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
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/letterpad.css"],
                });

                print.render(document.getElementById("cfCertificateReport"));
            },
        },
    };
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.fixed-a4-height {
    margin-top: 150px !important;
}

.letter-container{min-height: 1500px !important;}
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
        /* height: 800px !important;
        min-height: 800px !important; */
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
</style>
