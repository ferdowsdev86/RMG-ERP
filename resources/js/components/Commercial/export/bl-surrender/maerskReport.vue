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
                                        <template  v-if="parseInt(item[0].forwarded_id) === 1">
                                        <div class="fixed-a4-height" style="width:90%;margin: 0 auto;">
                                            <div class="col">

                                                <p style="margin-bottom: 10px;">To : CMA CGM, 4 Quai d'Arenc - 13002 Marseille, France</p>
                                                <p style="margin-bottom: 10px;">Date: <span style="text-transform: uppercase;">{{item[0].submission_date}}</span></p>
                                                <p style="margin-bottom: 10px;">Vessel: {{ item[0].feeder_vessel }} Voyage No. {{ item[0].feeder_voyage_no }}</p>
                                                <p>Port of loading: <span style="text-transform: uppercase;">{{ item[0].port_of_loading }}</span></p>
                                                <p style="margin-bottom: 10px;">Port of discharge: {{ item[0].port_name+', '+item[0].cnt_name }}</p>
                                                <p>Container number(s): {{ containers.join(', ') }}</p>
                                                <p style="margin-bottom: 10px;">Goods description: Ready Made Garments</p>
                                                <p style="margin-bottom: 10px;">B/L No: {{ item.map(item => item.bl_no).join(', ') }}</p>

                                                <p style="text-align: justify;">
                                                    Dear Sirs,<br>
                                                    The above goods were shipped on the above vessel by Messrs <b>{{item[0]?item[0].hr_unit_name:''}}</b>
                                                    and consigned to Messrs: <b>{{item[0]?item[0].notify_party_name :''}}</b>. The relevant full set of original bills of lading No {{ item.map(item => item.bl_no).join(', ') }}
                                                    have been surrendered in CMA CGM S. A. / APL (Bangladesh) Pvt. Ltd. As agents for the carrier CMA CGM S. A.<br><br>
                                                    We here by confirming that the value of the cargo above referred, has been fully paid as per terms of sales agreed between parties.
                                                    <br>
                                                    <br>
                                                    We confirm having read and accepted the terms and conditions of the CMA CGM bill of lading which are located on the CMA CGM Web
                                                    site at the following address: <br><a href="http://www.cma-cgm.com/ProductsServices/ContainerShipping/ShippingGuide/BLClauses.aspx">
                                                    http://www.cma-cgm.com/ProductsServices/ContainerShipping/ShippingGuide/BLClauses.aspx</a>
                                                    <br>
                                                    <br>
                                                    We hereby undertake to hold Messrs. CMA CGM, its underwriters, subsidiaries, agencies, sub-agencies,
                                                    all their representative directors and employees harmless in respect of any liability, loss or damage of
                                                    whatsoever nature which you may sustain in respect with your complying with our instruction and that we
                                                    shall not make any claim, nor issue any proceedings, for wrongful delivery of cargo.
                                                </p>
                                                <br />
                                                <br />

                                                <p>
                                                    {{ item[0]?item[0].hr_unit_name:'' }}
                                                </p>
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)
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
                                    </template>
                                    <template v-else>
                                        <div class="fixed-a4-height" style="width:90%;margin: 0 auto;">
                                            <div class="col" v-if="parseInt(item[0].buyer_id) === 44">
                                                <p>Date: <span style="text-transform: uppercase;">{{item[0].submission_date}}</span></p>
                                                <h4 style="text-decoration: underline;font-size: 17px;text-align: center;font-weight: bold;">TO WHOM IT MAY CONCERN</h4>
                                                <br>
                                                <p style="text-align: justify;">
                                                    This is to certify that We {{item[0]?item[0].hr_unit_name:''}}
                                                    Address: {{ item[0]?item[0].hr_unit_address:'' }} has exported
                                                    Readymade Garments per Cont. No: {{ Array.from(new Set(item.map(el => el.elc_no))).toString() }}. Carrier’s B/L No:
                                                </p>
                                                <br />
                                                <table class="table table-bordered subject text-center" style="padding: 2px !important; font-size: 8pt !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;text-align: center;">INV NO.</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;text-align: center;">EXP NO</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;text-align: center;">B/L NO</td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="padding: 2px !important; font-size: 8pt !important;text-align: center;">{{inv.invoice_no}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;text-align: center;">{{inv.exp_no}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;text-align: center;">{{inv.bl_no}}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p style="text-align: justify;">
                                                    We hereby confirm received full amount for the sales proceed for the said consignment.
                                                    We have no objection to release goods directly to the consignee as we have already got
                                                    the sales proceed. Carrier or its agent will be not liable or responsible to release goods
                                                    directly to the consignee / buyer as per our Bank’s instruction. We therefore, indemnify
                                                    the carrier and its agent from all the risks and responsibilities to follow our said instruction.
                                                </p>
                                                <br />
                                                <br />
                                                <p>Sincerely Yours,</p>
                                                <p>Thanking You.</p>
                                                <p>
                                                    {{ item[0]?item[0].hr_unit_name:'' }}
                                                </p>
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p style="margin-top: 10px;">
                                                    {{ item[0]?item[0].user_name:'' }}<br />
                                                    {{ item[0]?item[0].designation_name:'' }}, Commercial
                                                </p>
                                            </div>
                                            <div class="col mt-3" v-else>
                                                <p>Date: <span style="text-transform: uppercase;">{{item[0].submission_date}}</span></p>
                                                <br />
                                                <p>To,</p>
                                                <p style="text-transform: uppercase;">{{item[0]?item[0].forwarded_name:''}}</p>
                                                <p style="text-transform: uppercase;margin-bottom: 10px;" v-html="item[0].forwarded_address"></p>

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
                                                <p style="margin-top: 10px;">
                                                    Dear Sir, <br />
                                                    This is to certify that we have already received the Full payment against below shipment from c'nee <br />
                                                    <b>{{item[0]?item[0].notify_party_name:''}}</b>
                                                </p>
                                                <br />
                                                <p style="margin-bottom: 1px;">
                                                    <b>
                                                        Now we are surrender the following original bank endorse B/L and NOC to your office.
                                                    </b>
                                                </p>
                                                <table class="table table-bordered subject text-center" style="padding: 2px !important; font-size: 8pt !important;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">INV NO.</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">CTNS</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">B/L NO</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">B/L DATE</td>
                                                        </tr>
                                                        <tr v-for="(inv,i) in item" :key="i">
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.invoice_no}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.export_qty}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.bl_no}}</td>
                                                            <td style="padding: 2px !important; font-size: 8pt !important;">{{inv.bl_date}}</td>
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
                                                <br>
                                                <p>
                                                    {{ item[0]?item[0].hr_unit_name:'' }}
                                                </p>
                                                <br />
                                                <br />

                                                <p class="bt-1">
                                                    (Authorized Signature)
                                                </p>
                                                <p style="margin-top: 10px;">
                                                    {{ item[0]?item[0].user_name:'' }}<br />
                                                    ({{ item[0]?item[0].designation_name:'' }})
                                                </p>
                                                <br />
                                            </div>
                                        </div>
                                    </template>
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
        name: "maerskReport",
        mounted() {
            this.image_src = window.location.origin;
        },
        data() {
            return {
                url: window.location.origin,
                image_src: "",
                item:[],
                containers:[]
            };
        },
        props: ["export_data"],
        created() {
            this.image_src = window.location.origin;
            this.item = this.export_data.export_master;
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
