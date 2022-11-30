<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="FOC Certificate">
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
                                <div class="row" id="printStatementOfAcceptance">
                                    <div class="col">
                                        <div class="row">
                                            <!-- <div class="col">
                                                <div
                                                    style="
                                                        text-align: left !important;
                                                    "
                                                >
                                                  

                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">
                                                <h3 class="text-center">CUTTING EDGE INDUSTRIES LTD.</h3>
                                                <p class="text-center">1612, DAKHIN SALNA,SALNA BAZAR, GAZIPUR SADAR, GAZIPUR-1702, BANGLADESH</p>
                                                <br />
                                                <p>
                                                    TO <br />
                                                    OVS SPA <br />
                                                    OVIESSE <br />
                                                    VIA TRRRAGLIO, 17 30174 <br />
                                                    MESTRE-VENEZIA VE <br />
                                                    ITALY <br />
                                                </p>

                                                <h6 class="text-center">STATEMENT OF ACCEPTANCE OF RESTRICTIONS</h6>
                                                <h6 class="text-center">ON THE USE OF CHEMICALS</h6>
                                                <p class="text-center">For textile, apparel, accessories and footwear</p>
                                                <br />
                                                <p>
                                                    We would like to hereby confirm that our products named as L/C No - 411011454773 DT: 30.05.2022 and INVOLCE No. 465223214 in all their elements have been produced in compliance with the
                                                    restrictions our <b>"CHEMICAL SAFETY REQUIREDMENTS"</b>
                                                </p>
                                                <br />
                                                <p>We also confirm that you will be entitled to check our products, by any method, at every stage of the production cycle</p>
                                                <br />
                                                <p>
                                                    You will be entitled to cancel your order or to sent back the already delivered goods in case there was some evidence that the goods contain the chemical substances over the allowed limit
                                                    foreseen by our <b>"CHEMICAL SAFETY REQUIREDMENTS".</b>
                                                </p>
                                                <br />
                                                <p>You will be entitled to obtain from us Test Reports issued by the official appointed institutes.</p>
                                                <br />
                                                <p>We will be responsible for any problem caused by the use of products in case they contain dangerous substances over the defined limits</p>
                                            </div>
                                        </div>

                                        <!-- <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p>
                                                    {{ item.hr_unit_name }}
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Cancel </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0"><i class="fa fa-print"></i> Print</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "StatementOfAcceptance",

        data() {
            return {
                image_src: "",
                month: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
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
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/exportEntry/statement-of-acceptance.css"],
                });

                print.render(document.getElementById("printStatementOfAcceptance"));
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
</style>
