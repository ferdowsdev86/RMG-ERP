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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Shipping Document Forward</h5>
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
                                    <div class="col-md-12 letter-container border" :style="`background-image: url(${url}/assets/images/letterheads/${totalUnit > 1 ? 'MBM' : item[0].hr_unit_short_name}.png);background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding-top: 150px;margin-top: 0px;`">
                                        <div class="fixed-a4-height" style="width:90%;margin: 0 auto;">
                                            <div class="col">
                                                <p>
                                                    <b style="text-transform: uppercase;">DT: {{currentDate()}}</b>
                                                </p>
                                                <p style="margin-top: 5px;"><b>To</b></p>
                                                <p><b>{{item[0]?item[0].forwarder_name:''}}</b></p>
                                                <p><b v-html="item[0].forwarder_address"></b></p>
                                                <div style="width:100%;text-align: center;"><p v-if="item[0].attention">Attention: <b>{{item[0]?item[0].attention:''}}</b></p></div>
                                                <p>Documentation</p>
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50px;padding:0;vertical-align: top;">Subject:</td>
                                                            <td style="vertical-align: top; text-decoration: underline;"><b>Shipping Documents Submission</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p>
                                                    Dear Sir,<br />
                                                    We would like to inform you that we are pleased to submit here with the following shipping documents, of which goods already sailed Sea/Air thought
                                                    carrier.
                                                </p>
                                                <table class="table table-bordered subject">
                                                    <tbody>
                                                        <tr>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;"><b>S/L No</b></td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;"><b>Invoiec No</b></td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;"><b>Destination:</b></td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;"><b>BL No.</b></td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;"><b>BL Date</b></td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;"><b>Export Qty(Ctns)</b></td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;">{{ i+1 }}</td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;">{{inv.invoice_no}}</td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;">{{inv.destination }}</td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;">{{inv.bl_no }}</td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;">{{inv.bl_date }}</td>
                                                            <td :style="item.length > 17 ? 'font-size: 10px !important;' : 'font-size: 11px !important;'" style="text-align: center !important;padding: 0px !important;">{{inv.export_qty}}</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                                <p>Related export documents are furnished as below:</p>
                                                <p v-for="(heading,k) in item[0].documents_heading" :key="k">
                                                    {{ k+1 }}.&nbsp;&nbsp;{{heading.name}} {{ heading.copies ? (parseInt(heading.copies) === 1 ? `(${heading.copies} copy)` : `(${heading.copies} copies)`) : '' }}
                                                </p>
                                                <br />
                                                <p>Kindly acknowledge receipt.</p>
                                                <p>Thanking you,</p>
                                                <br />

                                                <p>
                                                    For {{ item[0]?item[0].hr_unit_name:'' }}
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
        name: "exportShippingDocumentReport",
        mounted() {
            this.image_src = window.location.origin;
        },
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
        computed: {
            totalUnit(){
                return new Set(this.item.filter(inv => inv.hr_unit_id).map(inv => inv.hr_unit_id)).size;
            }
        },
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
