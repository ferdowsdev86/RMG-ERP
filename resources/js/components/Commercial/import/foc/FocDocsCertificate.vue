<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="FOC DOCS Certificate"
                    >
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    ></h5>
                    <button
                        type="button"
                        class="close"
                        @click="$emit('hideModal')"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div
                        class="modal-content-result content-result"
                        id="body_result_section"
                    >
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row" id="printAreaOdc">
                                    <div  class="col">
                                        <div class="row">
                                            <div class="col">
                                                <div
                                                    style="
                                                        text-align: right !important;
                                                    "
                                                >
                                                    <img
                                                        class=""
                                                        :src="image_src"
                                                        alt="Image Not Found"
                                                        style="height: 120px"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <p>{{ item.code }}</p><br>
                                                <p>
                                                {{ item.current_date }}
                                                </p>
                                                <br />
                                                <p>The Manager,</p>
                                                <p>{{item.bank_name}}</p>
                                                <p>{{ item.address}}</p>
                                                <br />
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="80px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top;"><b>FOC (FREE OF COST) CERTIFICATE</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <p>Dear Sir,</p>
                                                <br />
                                                <p style="text-align:justify;">
                                                    We need a certificate on your letter head as per enclosed draft. This is required for goods clearance purpose.
                                                </p>
                                                <br><br>
                                                <p>
                                                    We shall appriciate if you kindly issue the same at the earliest.
                                                </p>
                                                <br />
                                                <br />
                                                <p>Thanking you,</p>
                                                <br />
                                                <p>Yours truly,</p>
                                                <p>
                                                    For {{ item.hr_unit_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)<br>
                                                </p>
                                                <p>
                                                    Enclose: <span style="text-decoration:underline;">As Stated</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p style="font-family: 'Italianno', cursive; color: #d0a446; font-weight: bolder;">
                                                    {{ item.hr_unit_name }}
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                <div class="col br-2">
                                                    <p>
                                                        <span style="font-weight: 700;">Factory:</span> {{
                                                            item.hr_unit_address
                                                        }}
                                                    </p>
                                                    <p>
                                                        {{
                                                            item.hr_unit_telephone
                                                        }}
                                                    </p>
                                                    <p>
                                                        Email:mbmcomm@mbmdhaka.com
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        <span style="font-weight: 700;">Corporate Office:</span> Plot:
                                                        # 1358, Road # 50
                                                        (old),9 (new)
                                                    </p>
                                                    <p>
                                                        Avenue # 11, Mirpur
                                                        DOHS,Dhaka, PABX:
                                                        +8809611 411 411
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
                    <a
                        class="prev_btn btn btn-danger btn-sm"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        @click="$emit('hideModal')"
                        ><i class="las la-times"></i> Cancel
                    </a>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="printFunction()"
                        tabindex="0"
                    >
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "FocCertificate",
    data() {
        return {
            image_src: "",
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
    props: ["item"],
    created() {
        this.image_src = window.location.origin + this.item.hr_unit_logo;
    },
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/odc-from-bank.css",
                    base_url + "/assets/css/print/commercial/footer.css",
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
table.subject td{padding: 0px !important;}
</style>
