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
                                <div class="row" id="printLodingAdvice">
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
                                            <div class="col text-center">
                                                <h3>{{item.hr_unit_name}}</h3>
                                                <p>{{item.hr_unit_address}}</p>
                                                <br />
                                                <h6 class="text-center">LODING ADVICE</h6>
                                                <p class="text-center"><b>TO: OVS-SPA-OVS ITAY</b></p>

                                                <br />
                                                <table class="table table-borderless subject text-left">
                                                    <tbody>
                                                        <tr>
                                                            <td>S/NAME.</td>
                                                            <td>:&nbsp;{{item.hr_unit_name}}</td>
                                                            <td>Buyer Name</td>
                                                            <td>:&nbsp;OVS-SPA-OVS ITAY</td>
                                                        </tr>
                                                        <tr>
                                                            <td>H B/L</td>
                                                            <td>:&nbsp;MLL2602662</td>
                                                            <td>Booking Date</td>
                                                            <td>:&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                            <td>C/Inv No</td>
                                                            <td>:&nbsp;<b>{{item.invoice_no}}</b></td>
                                                            <td>C/Inv Date</td>
                                                            <td>:&nbsp;<b>{{item.invoice_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>L/C No.</td>
                                                            <td>:&nbsp;<b>{{item.lc_contract_no}}</b></td>
                                                            <td>L/C Date</td>
                                                            <td>:&nbsp;<b>{{item.contract_issue_date}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOS</td>
                                                            <td><b>:&nbsp;Freight {{item.feeder_mode}}</b></td>
                                                            <td>Dischg Port</td>
                                                            <td>:&nbsp;{{item.port_name}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PL.OF.DEL</td>
                                                            <td>:&nbsp;LA SPEZIA</td>
                                                            <td>Date of Del</td>
                                                            <td>:&nbsp;</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PROJ. F/VSL</td>
                                                            <td>:&nbsp;{{item.feeder_vessel}}</td>
                                                            <td>Voyage :</td>
                                                            <td><b>:&nbsp;{{item.feeder_voyage_no}}W</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>ETD-CHITTAGONG</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.etd_hub_date)}}</b></td>
                                                            <td>ETA :</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.eta_feeder)}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>PROJ.M/VSL:</td>
                                                            <td>: {{item.mother_vessel}}</td>
                                                            <td>Voyage :</td>
                                                            <td><b>:&nbsp;{{item.mother_voyage_no}}W</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>ETD</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.etd_feeder)}}</b></td>
                                                            <td>ETA-LA SPEZIA :</td>
                                                            <td><b>:&nbsp;{{dateFormat(item.eta_destination_date)}}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Load Port</td>
                                                            <td>: CHATTOGRAM</td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br />
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Style No</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Order No</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Colour</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Container No</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Size</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Seal</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Stuffing Date</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Mode</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">PCS</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">CBM</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">CTNS</th>
                                                            <th style="font-weight: bold; font-size: 11px; border: 1px solid black;">Weight(kgs)</th>
                                                        </tr>

                                                        <tr v-for="(po,i) in item.packing_data" :key="i">
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{po.style}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{po.po_no}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{item.contianer.container_no}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{item.contianer.size}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{item.contianer.container_sl}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{item.staffing_date}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{item.ship_mode}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{po.qty}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{po.cbm}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{po.carton}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{po.net_weight}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: left;">TOTAL</td>

                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{totalPCS.toFixed(2)}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{totalCBM.toFixed(2)}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{totalcarton.toFixed(2)}}</td>
                                                            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{totalNetWeight.toFixed(2)}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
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
        name: "FocCertificate",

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
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/exportEntry/loding-advice.css"],
                });

                print.render(document.getElementById("printLodingAdvice"));
            },
        },
        computed: {
            totalPCS: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.qty);
                });

                return sum;
            },
            totalCBM: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.cbm);
                });

                return sum;
            },
            totalcarton: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.carton);
                });

                return sum;
            },
            totalNetWeight: function () {
                let sum = 0;
                this.item.packing_data.forEach(function (item) {
                    sum += parseFloat(item.net_weight);
                });

                return sum;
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
