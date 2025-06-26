<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Freight Certificate">
                        <i class="las la-chevron-right"></i>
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
                                <div class="row" id="printAreaOdc">
                                    <div class="col-md-12 letter-container" :style="`background-image: url(${url}/assets/images/letterheads/${item.unit?.hr_unit_short_name}.png);background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding-top: 150px;margin-top: 0px;`">
                                        <div class="row fixed-a4-height" style="width:80%;margin: 0 auto;">
                                            <div class="col">

                                                <p>
                                                    Date: {{ date.getDate() }}-{{ date.getMonth() + 1 }}-{{ date.getFullYear()
                                                    }}
                                                </p>
                                                <br />
                                                <p>The Manager,</p>
                                                <p>{{ item.import_master.bank_name }}</p>
                                                <p>
                                                    <span v-html="item.import_master
                                                            .bank_address"></span>
                                                </p>
                                                <br />
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="80px;padding:0;vertical-align: top;"><b>Subject: </b>
                                                            </td>
                                                            <td style="vertical-align: top;"><b>Application for issuance
                                                                    freight certificate against FOB shipment of LC No. {{
                                                                        item.import_master.lc_number }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <br />
                                                <p>Dear Sir,</p>
                                                <br />
                                                <p>
                                                    Kindly issue a freight certificate for the attached FOB shipment and
                                                    deliver to us. We have attached freight invoice &amp; BL copy for your
                                                    reference only.
                                                </p>
                                                <br />
                                                <br />
                                                <p>Thanking you,</p>
                                                <br />
                                                <p>Yours faithfully,</p>
                                                <p>
                                                    For {{ item.unit.hr_unit_name }}
                                                </p>
                                                <br />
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
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "FreightCertificate",
    data() {
        return {
            url: window.location.origin,
            date: new Date(),
            image_src: "",
            shipping_guarantee_mode: "",
            month: [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ],
        };
    },
    filters: {
        currency(value) {
            return new Intl.NumberFormat("en-US", {
                style: "currency",
                currency: "USD",
            }).format(value);
        },
    },
    props: ["item"],
    mounted() {
        this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
    },
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    // base_url + "/assets/css/print/commercial/odc-from-bank.css",
                    // base_url + "/assets/css/print/commercial/footer.css",
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/letterpad.css",
                ],
            });

            print.render(document.getElementById("printAreaOdc"));
        },
    },
};
</script>

<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.fixed-a4-height {
    margin-top: 150px !important;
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

/* .fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
} */

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}

table.subject td {
    padding: 0px !important;
}
</style>
