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
                                <div class="row" id="maerskReport">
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
                                                <p>Date: <span style="text-transform: uppercase;">{{currentDate()}}</span></p>
                                                <br />
                                                <p>To,</p>
                                                <p style="text-transform: uppercase;">{{item[0]?item[0].forwarded_name:''}}</p>
                                                <p style="text-transform: uppercase;" v-html="item[0].forwarded_address"></p>

                                                <br />

                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50px;padding:0;vertical-align: top;">Subject:</td>
                                                            <td style="vertical-align: top; text-decoration: underline;">
                                                                <b>No Objection Certificate</b>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />

                                                <p>
                                                    Dear Sir, <br />
                                                    This is to certify that we have already received the Full payment against below shipment from c'nee <br />
                                                    <b>{{item[0]?item[0].notify_party_name:''}}</b>
                                                </p>
                                                <br />
                                                <p style="margin-bottom: 1px;">
                                                    <b>
                                                        Now we are surrender the following original bank endorse B/L to your office.
                                                    </b>
                                                </p>
                                                <table class="table table-bordered subject text-center" style="padding: -0.25rem !important; font-size: 9pt !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">INV NO.</td>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">CTNS</td>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">B/L NO</td>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">B/L DATE</td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">{{inv.invoice_no}}</td>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">{{inv.export_qty}}</td>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">{{inv.bl_no}}</td>
                                                            <td style="padding: -0.25rem !important; font-size: 9pt !important;">{{inv.bl_date}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p>
                                                    In this connection, we have no objection to surrender the original B/L and delivered the goods to c'ne <br />
                                                    <b>{{item[0]?item[0].notify_party_name:''}}</b>
                                                </p>
                                                <br />

                                                <p>We also hereby declare that in the same affair if any claim arises regarding the payment then the the carrier as well as forwarder will not responsible for that.</p>
                                                <br />
                                                <br />
                                                <p>Thanking you,</p>
                                                <p>
                                                    {{ item[0]?item[0].hr_unit_name:'' }}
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
        name: "maerskReport",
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
                let ye = new Intl.DateTimeFormat("en", { year: "2-digit" }).format(current);
                let mo = new Intl.DateTimeFormat("en", { month: "short" }).format(current);
                let da = new Intl.DateTimeFormat("en", { day: "2-digit" }).format(current);
                console.log(`${da}-${mo}-${ye}`);
                return `${da}-${mo}-${ye}`;
            },

            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/maersk-report.css"],
                });

                print.render(document.getElementById("maerskReport"));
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
