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
                                <div class="row" id="printAntiMoldBagsStatement">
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
                                        <div class="row fixed-a4-height" style="page-break-after: always;">
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <table class="table table-borderless subject" style="width: 35%;" >
                                                   
                                                        <tr>
                                                            <td ><b>INVOICE NO.</b></td>
                                                            <td ><b>:&nbsp;&nbsp;{{item.invoice_no}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>DATE</b></td>
                                                            <td><b>:&nbsp;&nbsp;{{item.invoice_date}}</b></td>
                                                        </tr>
                                                   
                                                </table>

                                                <h4 class="text-center">ANTI-MOLD BAGS STATEMENT</h4>
                                                <p class="text-center">TO WHOM MIGNT BE CONCERNED</p>

                                                <br />
                                                <p>
                                                    WE'D LIKE TO HEREBY DECLARE THAT WE ARE NOT ADDING ANY ANTI-MOLD BAGS (DIMETHYL-FUMARATE,SILICA GEL OR OTHER SIMILAR SUBSTANCES) TO THE GOODS WE ARE PRODUCING AND SHIPPING TO OVIESSE SPA
                                                    AND/OR UPIM
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row fixed-a4-height" >
                                            <div class="col">
                                                <h6>{{item.hr_unit_name }}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <table class="table table-borderless subject" style="width: 35%;" >
                                                   
                                                        <tr>
                                                            <td ><b>INVOICE NO.</b></td>
                                                            <td ><b>:&nbsp;&nbsp;{{item.invoice_no}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>DATE</b></td>
                                                            <td><b>:&nbsp;&nbsp;{{item.invoice_date}}</b></td>
                                                        </tr>
                                                   
                                                </table>

                                                <h4 class="text-center">ANTI-MOLD BAGS STATEMENT</h4>
                                                <p class="text-center">TO WHOM MIGNT BE CONCERNED</p>

                                                <br />
                                                <p>
                                                    WE'D LIKE TO HEREBY DECLARE THAT WE ARE NOT ADDING ANY ANTI-MOLD BAGS (DIMETHYL-FUMARATE,SILICA GEL OR OTHER SIMILAR SUBSTANCES) TO THE GOODS WE ARE PRODUCING AND SHIPPING TO OVIESSE SPA
                                                    AND/OR UPIM
                                                </p>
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
        name: "antiMoldBagsStatement",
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
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/exportEntry/anti-mold-bags-statement.css"],
                });

                print.render(document.getElementById("printAntiMoldBagsStatement"));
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
