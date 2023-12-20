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
                                <div class="row" id="cifCptCertificateReport">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <div style="text-align: right !important;">
                                                    <img class="" :src="item[0]?image_src+item[0].hr_unit_logo:''" alt="Image Not Found" style="max-height: 90px;" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height">
                                            <div class="col mt-3">
                                                <p>
                                                    <b>{{item[0]?item[0].hr_unit_short_name:''}}/{{item[0]?item[0].file_no:''}}</b>
                                                </p>
                                                <br />

                                                <p>
                                                    <b style="text-transform: uppercase;">{{currentDate()}}</b>
                                                </p>
                                                <br />
                                                <p><b style="text-transform: uppercase;">{{item[0]?item[0].negotiating_bank:''}}</b></p>
                                                <p><b style="text-transform: uppercase;">{{item[0]?item[0].lc_bank_branch_address:''}}</b></p>

                                                <br />
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top; text-decoration: underline;">
                                                                <!-- <b style="margin-left:5px;">Issue the {{parseInt(item[0].ship_mode_id) == 2 ? 'CIF':''}}{{parseInt(item[0].ship_mode_id) == 1 ? 'CPT':''}} Certificate</b> -->
                                                                <b style="margin-left: 5px;">Issue the {{parseInt(item[0].type) == 1 ? 'CIF':''}}{{parseInt(item[0].type) == 2 ? 'CPT':''}} Certificate</b>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p>
                                                    Kindly issue the {{parseInt(item[0].type) == 1 ? 'CIF' : '' }}{{ parseInt(item[0].type) == 2 ? 'CPT' : ''}} certificate against following EXP Form:
                                                </p>
                                                <br />
                                                <br />
                                                <table class="table table-bordered table-sm subject" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">Exp No</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">Freight Forwarder<br> License No.</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">Freight Forwarder<br> Name</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;" v-html="parseInt(item[0].type) == 1 ? 'Name of <br>Shipping Line' : 'Name of <br>Airline'"></td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">{{ parseInt(item[0].type) == 1 ? 'MBL No.' : 'MAW BL No.' }}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">{{ parseInt(item[0].type) == 1 ? 'MBL Date' : 'MAW BL Date' }}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">{{ parseInt(item[0].type) == 1 ? 'HBL No.' : 'HAW BL No.' }}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">{{ parseInt(item[0].type) == 1 ? 'HBL Date' : 'HAW BL Date' }}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">Incoterm</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">Freight & Other<br> Charge FC</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;font-weight: bold !important;">Freight & Other<br> Charge BDT</td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{inv.exp_no}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{inv.license_no}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;padding:5px !important;">{{inv.forwarder_name}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;padding:5px !important;">{{inv.ship_company_name}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{inv.mbl_no}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{inv.mbl_date}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{inv.bl_no}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{inv.bl_date}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;padding:5px !important;">{{parseInt(item[0].type) == 1 ? 'CIF':'CPT'}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;">{{inv.freight_charge_usd}}</td>
                                                            <td style="font-size: 6.5pt !important;text-align:center;white-space: nowrap;">{{inv.freight_charge_bdt}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <br />
                                                <br />
                                                <br />

                                                <p>Kindly acknowledge receipt</p>
                                                <p>Thanking you,</p>
                                                <br />
                                                <br />

                                                <p>Yours truly,</p>
                                                <p style="margin-top: 5px;"><b> For {{ item[0]?item[0].hr_unit_name:'' }}</b></p>
                                                <br />
                                                <br />
                                                <br />
                                                <br />
                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                            </div>
                                        </div>

                                        <div class="content-footer-part">
                                            <div class="row bb-2" style="font-style: italic;">
                                                <p>
                                                    {{ item[0]?item[0].hr_unit_name:'' }}
                                                </p>
                                            </div>
                                            <div class="row footer-address-section">
                                                <div class="col br-2">
                                                    <p>
                                                        Factory: {{ item[0]?item[0].hr_unit_address:'' }}
                                                    </p>
                                                    <p>
                                                        {{ item[0]?item[0].hr_unit_telephone:'' }}
                                                    </p>
                                                    <p>
                                                        Email:mbmcomm@mbmdhaka.com
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)
                                                    </p>
                                                    <p>
                                                        Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411
                                                    </p>
                                                    <p>
                                                        Email:info@mbmdhaka.com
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
        name: "cifCptCertificateReport",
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
            currentDate() {
                const current = new Date();
                let ye = new Intl.DateTimeFormat("en", { year: "numeric" }).format(current);
                let mo = new Intl.DateTimeFormat("en", { month: "short" }).format(current);
                let da = new Intl.DateTimeFormat("en", { day: "2-digit" }).format(current);
                return `${mo} ${da}, ${ye}`;
            },

            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/cif-cpt-certificate-report.css"],
                });

                print.render(document.getElementById("cifCptCertificateReport"));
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
</style>
