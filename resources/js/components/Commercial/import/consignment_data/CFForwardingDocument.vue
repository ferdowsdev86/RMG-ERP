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
                        data-original-title="Freight Certificate"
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
                                                    <img
                                                        class=""
                                                        :src="image_src"
                                                        alt="Image Not Found"
                                                        style="max-height: 70px"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row fixed-a4-height">
                                            <div class="col">

                                                <p>
                                                    {{ item.file_no }}
                                                </p>
                                                <br />
                                                <p>{{ item.unit.hr_unit_name }}</p>
                                                <p>{{item.import_master.bank_name}}</p>
                                                <p>{{ item.import_master.bank_address}}</p>
                                                <p style="margin:15px 0;">Dear Sirs,</p>
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr style="border-bottom:1px solid #ddd;">
                                                            <td width="80px;padding:0;vertical-align: top;padding-bottom:15px !important;"><b>Subject: </b></td>
                                                            <td style="vertical-align: top;padding-bottom:15px !important;">
                                                                <b>Forwarding of shipping documents for clearance of our Import consignment consisting of {{ item.package }} PKG ACC against Import {{ item.lc_number }} under Export L/C # {VFC/GSL-279-FAL18/2018}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p>
                                                    We are forwarding here with the following documents for clearance of our import consignment arrived per : {CATHAY PACIFIC AIRWAYS LTD}
                                                </p>
                                                <table class="table table-borderless subject">
                                                    <tbody>
                                                        <tr>
                                                            <td>1.</td>
                                                            <td colspan="5">1. L.C.A. Form No. {152625}</td>
                                                            <td>1 copy</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2.</td>
                                                            <td colspan="2">Bill of Exchange</td>
                                                            <td colspan="3">Dt.</td>
                                                            <td>1 copy</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3.</td>
                                                            <td>Invoice No. {18/0071A}</td>
                                                            <td style="text-align:left;">Dt. {17-MAR-18}</td>
                                                            <td style="text-align:right;">{$ 1,078.80}</td>
                                                            <td style="text-align:right;">(B.E.)</td>
                                                            <td style="text-align:center;">(1+3)</td>
                                                            <td>4 copies</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4.</td>
                                                            <td colspan="4">Packing List {10} PKG ACC only</td>
                                                            <td style="text-align:center;">(1+2)</td>
                                                            <td>3 copies</td>
                                                        </tr>
                                                        <tr>
                                                            <td rowspan="3">5.</td>
                                                            <td colspan="2">(a) AWB/BL/TR. No. {160 4188 7344}</td>
                                                            <td style="text-align:left;">Dt. {17-MAR-18}</td>
                                                            <td style="text-align:right;">(B.E.)</td>
                                                            <td style="text-align:center;">(1+4)</td>
                                                            <td>5 copy</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">(b) Bank's Letter No.</td>
                                                            <td style="text-align:left;">Dt. </td>
                                                            <td style="text-align:right;">(ORG)</td>
                                                            <td style="text-align:center;"></td>
                                                            <td>1 copy</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">(c) Indemnity Bond/SG #</td>
                                                            <td style="text-align:left;">Dt. </td>
                                                            <td style="text-align:right;"></td>
                                                            <td style="text-align:center;"></td>
                                                            <td>1 copy</td>
                                                        </tr>
                                                         <tr>
                                                            <td rowspan="2">6.</td>
                                                            <td rowspan="2">Proforma Invoice No.</td>
                                                            <td>18/117R</td>
                                                            <td style="text-align:left;">Dt. {17-MAR-18}</td>
                                                            <td style="text-align:right;">(B.C.)</td>
                                                            <td style="text-align:center;"></td>
                                                            <td rowspan="2">5 copy</td>
                                                        </tr>
                                                        <tr>
                                                            <td>18/067</td>
                                                            <td style="text-align:left;">Dt. {19-MAR-18}</td>
                                                            <td style="text-align:right;"></td>
                                                            <td style="text-align:center;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>7.</td>
                                                            <td colspan="2">Import L/C # {411010768736-L}</td>
                                                            <td style="text-align:left;">L.S.D. {17-MAR-18}</td>
                                                            <td colspan="2"></td>
                                                            <td>1 set</td>
                                                        </tr>
                                                        <tr>
                                                            <td>8.</td>
                                                            <td colspan="2">Export L/C # {VFC/GSL-279-FAl}</td>
                                                            <td style="text-align:left;">L.S.D. {17-MAR-18}</td>
                                                            <td colspan="2"></td>
                                                            <td>1 set</td>
                                                        </tr>
                                                        <tr>
                                                            <td>9.</td>
                                                            <td colspan="2">U/D No. {7/2018}</td>
                                                            <td style="text-align:left;">Dt. {17-MAR-18}</td>
                                                            <td colspan="2"></td>
                                                            <td>1 set</td>
                                                        </tr>
                                                        <tr>
                                                            <td>10.</td>
                                                            <td colspan="5">Bill of Entry</td>
                                                            <td>1 set</td>
                                                        </tr>
                                                        <tr>
                                                            <td>11.</td>
                                                            <td colspan="3">Marine cover Note No. {MC- 0366}</td>
                                                            <td style="text-align:right;">(P. COPY)</td>
                                                            <td></td>
                                                            <td>1 copy</td>
                                                        </tr>
                                                        <tr>
                                                            <td>12.</td>
                                                            <td colspan="5">Photocopy of General Bond.</td>
                                                            <td>1 set</td>
                                                        </tr>
                                                        <tr>
                                                            <td>13.</td>
                                                            <td colspan="5">Custom Pass Book Laying with you</td>
                                                            <td>1 set</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="7" style="text-align:justify;">
                                                                We shall highly appreciate if you kindly clear the consignment at the earliest. Please note that it is your responsibility to deliver the consignment at our Factory
                                                            premises.<br>
                                                            Please return all documents specially U/D, L.C.A. Form &amp; Pass Book positively within 2(two) days of clearance of the consignment.
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="7" style="text-align:center">
                                                               <b style="text-decoration:underline;">*Please check and confirm if any discrepency*</b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="7">
                                                                Thanking you<br>
                                                                Yours truly,
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="5"></td>
                                                            <td colspan="2" style="text-align:center;padding-top: 70px !important;"><p class="bt-1" style="margin:0 auto;">
                                                                Prepared By
                                                            </p></td>
                                                        </tr>
                                                    </tbody>
                                                </table>


                                                
                                            </div>
                                        </div>
                                        <div class="content-footer-part">
                                            <div
                                                class="row bb-2"
                                                style="font-style: italic"
                                            >
                                                <p>
                                                    {{ item.unit.hr_unit_name }}
                                                </p>
                                            </div>
                                            <div
                                                class="row footer-address-section"
                                            >
                                                <div class="col br-2">
                                                    <p>
                                                        Factory:{{
                                                            item.unit
                                                                .hr_unit_address
                                                        }}
                                                    </p>
                                                    <p>
                                                        {{
                                                            item.unit
                                                                .hr_unit_telephone
                                                        }}
                                                    </p>
                                                    <p>
                                                        Email:mbmcomm@mbmdhaka.com
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Corporate Office: Plot:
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
    name: "CFForwardingDocument",
    data() {
        return {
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
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/cf_forwarding.css",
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
    /* height: 800px !important; */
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
table.subject td{padding-left: 0px !important;vertical-align: top;}
</style>
