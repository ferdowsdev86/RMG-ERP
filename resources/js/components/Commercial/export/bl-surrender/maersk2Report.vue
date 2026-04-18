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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Bank & Collection Doc Submission</h5>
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
                                <div class="row" id="maerskReport">
                                   <div class="col-md-12 letter-container border" :style="`background-image: url(${url}/assets/images/letterheads/${item[0].hr_unit_short_name}.png);background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding-top: 150px;margin-top: 0px;`">

                                        <div class="fixed-a4-height" style="width:90%;margin: 0 auto;">
                                  
                                            <div class="col mt-3">
                                                <p>Date: <span style="text-transform: uppercase;">{{item[0].submission_date}}</span></p>
                                                <br />
                                                <p>To,</p>
                                                <p style="text-transform: uppercase;">
                                                    Maersk  Bangladesh Ltd.<br>
                                                    Gulshan Centre Point, 20th Floor, Plot-23-26, Road-90, <br>
                                                    Gulshan Dhaka-1212, Bangladesh. 
                                                </p>
                                                <br />
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50px;padding:0;vertical-align: top;">Subject:</td>
                                                            <td style="vertical-align: top; text-decoration: underline;">
                                                                <b>Surrender of Original B/L.</b>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p style="margin-top: 10px;">
                                                    Dear Sirs, <br />
                                                   This is to confirm that we have received full export payment form <b>{{item[0]?item[0].notify_party_name:''}}</b> in favor of 
                                                    <b>{{item[0]?item[0].hr_unit_name:''}}</b> against the shipment below, and there is no objection to releasing the container to cargo receiver.

                                                    
                                                </p>
                                                <p style="margin-bottom: 1px;">
                                                    <b>
                                                        Maersk will not be held responsible for any payment related issue in future.
                                                    </b>
                                                </p>
                                                
                                                <br />
                                                <table class="table table-bordered subject text-center" style="padding: 2px !important; font-size: 8pt !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;"><b>SL</b></td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;"><b>BL NO</b></td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;"><b>EXP No & Date</b></td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;"><b>Invoice No & Date</b></td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;"><b>L/C No.</b></td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{i+1}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.bl_no}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.exp_no}} DT. {{ inv.exp_date }}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.invoice_no}} DT. {{ inv.invoice_date }}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.elc_no}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                 
                                                <br />
                                                <p>Thanking you,</p>
                                                <p> Yours faithfully, </p>
                                                 <p> For & on behalf of </p>
                                                <br />
                                                <br />
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    {{ user.user_name }}<br>{{ user.designation_name }}
                                                </p>
                                                <br />
                                                <br />
                                                <br />
                                                <p style="margin-top: 10px;">
                                                   Enclosures:<br>
                                                   &nbsp;&nbsp;&nbsp;&nbsp; 1. Certificate from Bank against Sales proceeds of the goods. <br>
                                                    &nbsp;&nbsp;&nbsp;&nbsp;2. Full set 3/three Original Bills of Lading.

                                                </p>
                                                <br />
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
        name: "maersk2Report",
        mounted() {
            this.image_src = window.location.origin;
        },
        data() {
            return {
                url: window.location.origin,
                image_src: "",
                item:[],
                containers:[],
                user:{}
            };
        },
        props: ["export_data"],
        created() {
            this.image_src = window.location.origin;
            this.item = this.export_data.export_master;
            this.user = this.export_data.user;
            this.containers = this.export_data.containers;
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
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/letterpad.css"],
                });

                print.render(document.getElementById("maerskReport"));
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
