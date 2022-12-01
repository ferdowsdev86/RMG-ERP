<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Beneficiary's Statement">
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
                                <div class="row" id="printBeneficiarysStatement">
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
                                                <h6>{{item.hr_unit_name}}</h6>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <br />

                                                <h4 class="text-center">BENEFICIARY'S STATEMENT</h4>
                                                <p id="dateCertificate">DATE: 08-OCT-22</p>

                                                <br />

                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>INV NO. <b>{{item.invoice_no}}</b></td>
                                                            <td>DATE: <b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C NO. <b>{{item.lc_contract_no}}</b></td>
                                                            <td>DATE: <b>{{item.contract_issue_date}}</b></td>
                                                        </tr>

                                            <template v-for="(po,i) in item.packing_data">
                                            <template v-for="(po_item,k) in po.list">
                                                
                                            <tr :key="i+'_'+k">
                                                          <td v-if="(i==0 && k==0)">STLYE NO.</td>
                                                          <td v-else></td>
                                                          <td><b>{{po.style}}</b></td>
                                             </tr>
                                            
                                            </template>
                                            </template>

                                                        <tr>
                                                            <td>QTY</td>
                                                            <td><b>{{item.total_invoice_qty}}&nbsp;PCS</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>REX REG. NO.:</td>
                                                            <td><b>{{item.decleration_data.rex_no}}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <p>
                                                    THIS IS TO CERTIFY THAT REX REG. NO. <b>{{item.decleration_data.rex_no}}</b> DATED <b>{{item.decleration_data.rex_date}}</b> FOR THE ITEM OF MENS SHIRTS, CAT-08, HAS BEEN ISSUED BY THE COMPETENT AUTHORITY IN BANGLADESH AND IT COMPLYES WITH THE
                                                    ORIGIN REQUIREMENTS SPECIFIED FORTHOSE GOODS IN THE GSP CERTIFICATE FOR GOODS EXPORTED TO ITALY
                                                </p>
                                                <br />
                                                <p>WE DECLARE THE FULL VALIDITY OF THE ABOVE MENTIONED REX NUMBER AND THEREFORE THEY COULD BE USED FOR OBTAINING THE DUTY EXEMPTION DURING THE CLEARING OPERATIONS OF GOODS IN ITALY.</p>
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
        name: "beneficiarysStatement",
        data() {
            return {
                a:0,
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
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/exportEntry/beneficiarys-statement.css"],
                });

                print.render(document.getElementById("printBeneficiarysStatement"));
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
