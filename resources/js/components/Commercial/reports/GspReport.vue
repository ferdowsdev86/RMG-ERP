<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printGSP()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                                <!-- <div
                                    class="col-sm-6"
                                    style="width: 50%; float: left"
                                >
                                    <h4
                                        style="
                                            margin: 15px 10px 30px 10px;

                                            font-weight: bold;
                                            text-align: center;
                                            text-transform: capitalize;
                                        "
                                    >
                                        {{ reportName }} Report
                                    </h4>
                                </div> -->
                            </div>
                        </div>
                        <div
                            class="report-gsp-fixed"
                            v-on:scroll="onScroll"
                            id="printArea"
                        >
                            <table
                                class="table table-borderless unitAddress"
                                style="width: 35%"
                            >
                                <tr>
                                    <th>CUTTING EDGE INDUSTRIES LTD.</th>
                                    <th style="width: 25%">EPB REGN</th>
                                </tr>
                                <tr>
                                    <th>1612, DAHIN SALNA, SALNA BAZAR,</th>
                                    <th style="width: 25%">NO.BD05326</th>
                                </tr>
                                <tr>
                                    <th>
                                        GAZIPUR SAAR, GAZIPUR, BANGLADESH
                                    </th>
                                </tr>
                            </table>

                            <table
                                class="table table-borderless issuedAddress"
                                style="width: 10%"
                            >
                                <tr>
                                    <th>BANGLADESH</th>
                                </tr>
                            </table>

                            <table
                                class="table table-borderless consignedAddress"
                                style="width: 50%"
                            >
                                <tr>
                                    <th>
                                        H&M Hennes & Mauritz Pty Ltd level
                                        4, <br />
                                        414 Kent Street Sydney NSW 200
                                        Australia
                                    </th>
                                </tr>
                            </table>

                            <table
                                class="table table-borderless transportAddress"
                                style="width: 50%"
                            >
                                <tr>
                                    <th>CHITTAGONG BY SEA</th>
                                </tr>
                                <tr>
                                    <th>
                                        B/L NO: CGP7018421
                                        &nbsp;&nbsp;&nbsp;&nbsp; SAILING
                                        DT.23-AUG-22
                                    </th>
                                </tr>
                                <tr>
                                    <th>F/VESSEL: CAPE SYROS V-024E</th>
                                </tr>
                            </table>

                            <table
                                class="table table-borderless tableAddress"
                                style="width: 100%"
                            >
                                <tr>
                                    <th
                                        style="width: 30%; text-align: left"
                                    >
                                        <P>01</P><P>(ONE)</P> <br />
                                        <br />
                                        <P>TO: H&M JP JPW171</P>
                                        <P>ORDER NO.:103100/5767</P>
                                        <P>SIZE:</P>
                                        <P>COLOUR :</P>
                                        <P>NO. OF PCS IN CRTN :</P>
                                        <P>CRTN NO.:</P>
                                        <P>CRTN MSRMMNT:</P>
                                    </th>

                                    <th style="width: 32%">
                                        <P>1 CTN</P>
                                        <br />
                                        <P>MENS 100% COTTON WOVEN SHIRT</P>
                                        <br />
                                        <P>AS PER ORDER NO.:103100/5767</P>
                                        <P>CAT NO. 8</P>
                                        <br />
                                        <br />
                                        <P>AS PER ORDER NO.:103100/5767</P>
                                        <P>CAT NO. 8</P>
                                        <P>AS PER ORDER NO.:103100/5767</P>
                                        <P>CAT NO. 8</P>
                                        <br />
                                        <P>BGMEA REG NO. : 4477</P>
                                        <P>BIN NO. : 18101016106</P>
                                        <P>S/B NO.:C 1485099</P>
                                        <P>DT : 20-09-2019</P>
                                    </th>
                                    <th
                                        style="
                                            width: 12%;
                                            text-align: center;
                                        "
                                    >
                                        <p>"W"</p>
                                        <p>62.05</p>
                                    </th>
                                    <th
                                        style="
                                            width: 12%;
                                            text-align: center;
                                        "
                                    >
                                        <p style="text-align: center">
                                            287
                                        </p>
                                        (TWO HUNDRED <br />EIGHTY SEVEN)
                                    </th>
                                    <th
                                        style="
                                            width: 12%;
                                            text-align: center;
                                        "
                                    >
                                        452223133 <br />DT.2022-08-10
                                    </th>
                                </tr>
                            </table>

                            <table
                                class="table table-borderless declarationAddress"
                                style="width: 10%"
                            >
                                <tr>
                                    <th>BANGLADESH</th>
                                </tr>
                            </table>

                            <table
                                class="table table-borderless declarationdateddress"
                                style="width: 20%"
                            >
                                <tr>
                                    <th>
                                        <P>AUSTRALIA</P>
                                        <P>DHAKA, 20-AUG-2022</P>
                                    </th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from "moment";
export default {
    name: "filterGspReport",
    data() {
        return {
            base_url: window.location.origin,
            
        };
    },
    props: ["data", "fields"],

    methods: {
        
        onScroll: function (event) {
            
        },
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },
        printchCoO() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [base_url + "/assets/css/bootstrap-5-2-0.css"],
            });

            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        printGSP() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/gsp-print-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() {

    },
};
</script>
<style scoped>
table,
th,
tr,
td {
    border: 1px solid black;
}
.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
</style>
