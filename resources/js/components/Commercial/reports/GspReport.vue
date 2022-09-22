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
                                    style="width: 50%; float: left">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printGSP()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                        <h4 class="text-center">GSP Report</h4>
                        <hr>
                        <div class="report-gsp-fixed"
                            id="printArea">
                            <table class="table table-borderless unitAddress" :class="data.country_name === 'india'?'unitTopExIn':data.country_name === 'korea'?'unitTopExKor':''" style="width: 30%;margin-left:42px;margin-top:10px;">
                                <tr>
                                    <th>{{ data.unit_name }}</th>
                                    <th style="width: 25%">EPB REGN</th>
                                </tr>
                                <tr>
                                    <th>{{ data.unit_address }}</th>
                                    <th style="width: 25%">NO.BD05326</th>
                                </tr>
                            </table>

                            <table class="table table-borderless issuedAddress" :class="data.country_name === 'india'?'issuedTopExIn':data.country_name === 'korea'?'issuedTopExKor':''" style="width: 5%;margin-left:42px;">
                                <tr>
                                    <th>BANGLADESH</th>
                                </tr>
                            </table>

                            <table class="table table-borderless consignedAddress" :class="data.country_name === 'india'?'consignedTopExIn':data.country_name === 'korea'?'consignedTopExKor':''" style="width: 45%;margin-left:42px;">
                                <tr>
                                    <th >
                                        {{ data.address }}
                                    </th>
                                </tr>
                            </table>

                            <table class="table table-borderless transportAddress" :class="data.country_name === 'india'?'transportTopExIn':data.country_name === 'korea'?'transportTopExKor':''" style="width: 45%;margin-left:42px;">
                                <tr>
                                    <th>{{ data.port_of_loading }} BY {{ data.ship_name }}</th>
                                </tr>
                                <tr>
                                    <th>
                                        B/L NO: {{ data.bl_no }}
                                        &nbsp;&nbsp;  <span v-if="data.country_name === 'australia' || data.country_name === 'korea' || data.country_name === 'india'">ON BOARD</span>
                                        <span v-else>SAILING</span>
                                        DT.{{ data.vessel_sail }}
                                    </th>
                                </tr>
                                <tr>
                                    <th>F/VESSEL: {{ data.feeder_vessel }}</th>
                                </tr>
                                <tr v-if="data.mr_buyer_b_id === '68'">
                                    <th>CONTAINER NO: {{ data.container_no }}</th>
                                </tr>
                            </table>

                            <table v-if="data.country_name === 'india' || data.country_name ==='korea'" class="table table-borderless tableAddress"
                                style="width: 95%;margin-left:42px;">
                                <tr v-for="(item, k) in data.po_info">
                                    <th class="th-ind-first" style="text-align: left; text-transform: uppercase">
                                        <p>{{ item.hs_code }}</p> 
                                        <br />
                                        <br />

                                    </th>
                                    <th class="th-ind-sec" style="text-align: left; text-transform: uppercase">
                                        <p>{{ item.carton_qty }} <span v-if="item.carton_qty > 1">CTNS</span><span v-else>CTN</span></p>
                                        <br />
                                    </th>
                                    <th class="th-ind-thir" style="position:relative; text-align: left; text-transform: uppercase ">
                                        
                                        <p>{{ item.garment_description }}</p>
                                        <br />
                                        
                                        <p >ORDER:{{ item.po_no }}</p>
                                        
                                    </th>
                                    <th :class="data.country_name === 'korea'?'th-ko-fou':'th-ind-fou'"style="text-align: center;">
                                        "B" <br> 48 %
                                    </th>
                                    <th :class="data.country_name === 'korea'?'th-ko-fi':'th-ind-fi'" style="text-align: center;">
                                        <p style="text-align: center">
                                            {{ item .inv_qty }}
                                        </p>
                                        &nbsp; ({{ item.qty_word }})
                                        <br /> PCS ONLY.
                                        <div v-if="data.country_name === 'korea'">
                                            <br>
                                            <p style="text-align: center">
                                                N. WEIGHT: <br> {{ data.net_weight }} KG
                                            </p>
                                        </div>
                                    </th>
                                    <th class="th-ind-six" style="text-align: center;">
                                        
                                    </th>
                                    <th v-if="data.country_name === 'india'" class="th-ind-sev">
                                        <p>US$ {{ item.po_value }} <br />(US DOLLARS <br>{{ item.value_word }})</p>
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>

                                    <th class="th-ind-thir2">
                                        
                                        <p>CONTRACT NO.:<br> {{ data.lc_contract_no }}</p><br>
                                        <p>DT. {{ data.contract_issue_date }}</p>
                                        <p>EXP NO. : <br>{{ data.exp_no }}</p><br>
                                        <p>DT. {{ data.exp_date }}</p>
                                        
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th class="th-ind-six" style=" text-align: center; position: relative; bottom: 60px;">
                                        {{ data.invoice_no }} <br />DT.{{ data.invoice_date }}
                                    </th>
                                    <th v-if="data.country_name === 'india'">
                                        
                                    </th>
                                </tr>
                            </table>
                            <table v-else class="table table-borderless tableAddress"
                                style="width: 95%;margin-left:42px;">
                                <tr v-for="(item, k) in data.po_info">
                                    <th style="width: 20%; text-align: left; text-transform: uppercase">
                                        <div v-if="data.country_name === 'korea' || data.country_name === 'india'">
                                            <p>{{ item.hs_code }}</p> 
                                        </div>
                                        <div v-else>
                                            <p>{{ k+1 }}</p><p style="text-transform: uppercase">({{ item.sl_word }})</p> 
                                        </div>
                                        <br />
                                        <br />
                                    </th>

                                    <th style="width: 30%">
                                        <p>{{ item.carton_qty }} <span v-if="item.carton_qty > 1">CTNS</span><span v-else>CTN</span></p>
                                        <br />
                                        <p>{{ item.garment_description }}</p>
                                        <br />
                                        <p v-if="data.mr_buyer_b_id==='68'">
                                            P.O. NO.:{{ item.po_no }}
                                            <br>
                                            STYLE NO: {{ item.material }}
                                        </p>
                                        <p v-else>AS PER ORDER NO.:{{ item.po_no }}</p>
                                        <p>CAT NO. : {{ item.cat_no }}</p>
                                        
                                    </th>
                                    <th style="width: 12%; text-align: center;">
                                        <div v-if="data.country_name === 'korea' || data.country_name === 'india'">
                                            "B" <br> 48 %
                                        </div>
                                        <div v-else>
                                            <p>"W"</p>
                                            <p>{{ item.hs_code }}</p>
                                        </div>
                                    </th>
                                    <th style="width: 12%; text-align: center;">
                                        <p style="text-align: center">
                                            {{ item .inv_qty }}
                                        </p>
                                        &nbsp; ({{ item.qty_word }})
                                        <br /> PCS ONLY.
                                        <div v-if="data.country_name === 'korea'">
                                            <br>
                                            <p style="text-align: center">
                                                N. WEIGHT: <br> {{ data.net_weight }} KG
                                            </p>
                                        </div>
                                    </th>
                                    <th style="width: 12%; text-align: center;">
                                        
                                    </th>
                                </tr>
                                <tr>
                                    <th style="width: 20%; text-align: left">
                                        <br />
                                        <br />
                                        <div v-if="data.mr_buyer_b_id === '68'" style="margin-left:15px;">
                                            <p>LOT NO.</p>
                                            <p style="text-transform:uppercase">TO: {{ data.warehouse_name }}</p>
                                            <p><u>SIDE MARK</u></p>
                                            <p>G.W.:</p>
                                            <p>N.W. :</p>
                                            <p>MEAS :</p>
                                        </div>
                                        <div v-else>
                                            <p>TO: {{ data.dc_code }}</p>
                                            <p>ORDER NO.:{{ data.po_no }}</p>
                                            <p>SIZE: </p>
                                            <p>COLOUR :</p>
                                            <p>NO. OF PCS IN CRTN :</p>
                                            <p>CRTN NO.:</p>
                                            <p>CRTN MSRMMNT:</p>
                                        </div>
                                    </th>

                                    <th style="width: 30%">
                                        <br />
                                        <br />
                                        <p>CONTRACT NO.:{{ data.lc_contract_no }}</p>
                                        <p>DT. {{ data.contract_issue_date }}</p>
                                        <p>EXP NO. : {{ data.exp_no }}</p>
                                        <p>DT. {{ data.exp_date }}</p>
                                        <br />
                                        <p>BGMEA REG NO. : 4477</p>
                                        <p>BIN NO. : 18101016106</p>
                                        <p>S/B NO.:{{ data.shipping_bill_no }}</p>
                                        <p>DT : {{ data.shipping_bill_date }}</p>
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th>
                                        
                                    </th>
                                    <th style="width: 12%; text-align: center; position: relative; bottom: 60px;">
                                        {{ data.invoice_no }} <br />DT.{{ data.invoice_date }}
                                    </th>
                                </tr>
                            </table>

                            <table class="table table-borderless "
                                style="width: 10%" :class="data.country_name !== 'india'?data.country_name !== 'korea' ?'declarationdateddress':'declarationLeftAddressKor':'declarationLeftAddress'">
                                <tr>
                                    <th>BANGLADESH</th>
                                </tr>
                            </table>

                            <table class="table table-borderless" :class="(data.country_name !== 'korea' && data.country_name !== 'india')?'declarationdateddress':'declarationdLeftateddress'" style="width: 20%">
                                <tr>
                                    <th>
                                        <p style="text-transform:uppercase">{{ data.country_name }}</p>
                                        <p>DHAKA, {{ data.current_date }}</p>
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
