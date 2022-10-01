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
                        data-original-title="FOC Certificate"
                    >
                        <i class="las la-chevron-right"></i>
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
                                                    <!-- <img
                                                        class=""
                                                        :src="image_src"
                                                        alt="Image Not Found"
                                                        style="max-height: 70px"
                                                    /> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col" style="margin-top:10mm;3">
                                                <p>
                                                {{ item.current_date }}
                                                </p>
                                                <br />
                                                <p>The Chairman,</p>
                                                <p>Utilization Declaration Committee</p>
                                                <p>BGMEA Complex, 7/7 A, Sector-17</p>
                                                <p>Block-H1, Uttara</p>
                                                <p>Dhaka</p>
                                                <br />
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="80px;padding:0;vertical-align: top;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top;"><b>Utilization Declaration Certificate against Contract No. {{ item.sc_no_date }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <br />
                                                <p>Dear Sir/Madam,</p>
                                                <br />
                                                <p style="text-align:justify;">
                                                    This is to certify that we have lien Export Contract No. {{ item.sc_no_date_value }} on account of our values client {{ item.hr_unit_name }}, {{ item.hr_unit_address }} for export UD purpose only.
                                                    For this purpose, they have arranged to import accessories are (free of cost) Invoice No. {{ item.invoice_no }} dated {{ item.doc_date }} value {{ item.currency_symbol }}{{ item.value }} from the supplier {{ item.sup_name }}
                                                    <br><br>
                                                    The certificate issued at the request of {{ item.hr_unit_name }} without any obligation on the part of the {{ item.bank_name }} or its officials and/or informants.

                                                </p>
                                                <br />
                                                <br />
                                                <p>Thanking you,</p>
                                                <br />
                                                <p>Yours truly,</p>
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
