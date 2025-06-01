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
                                        @click="printIssueReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <a
                                        @click="excelDownload"
                                        class="btn btn-sm btn-info hidden-print"
                                        id="excel"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download 1"

                                        ><i class="fa fa-file-excel-o"></i
                                    ></a>
                                </div>
                            </div>
                        </div>

                        <!-- <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;" >
                            Total Received Qty: {{ new Intl.NumberFormat('en-IN').format(item.total_received_qty) }} &nbsp;&nbsp;&nbsp;&nbsp;
                            Total Issued Qty: {{ new Intl.NumberFormat('en-IN').format(item.total_issued_qty) }}
                        </h6> -->
                        <table class="table table-borderless table-sm" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td :colspan="item.category == 1 ? 27 : 22" style="text-align: center;">
                                        <h4 class="text-center font-weight-bold" style="margin: 0;">{{  item.report_name || ''}}</h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="item.category == 1 ? 27 : 22"  style="text-align: center;">
                                        <h6 style=" font-weight: bold; text-align: center;margin: 0;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                                    </td>
                                </tr>
                                <tr>
                                    <td  :colspan="item.category == 1 ? 13 : 11">
                                        <h6 style=" font-weight: bold; text-align: left; text-transform: capitalize;margin: 0;" >
                            Total Received Qty: {{ new Intl.NumberFormat('en-IN').format(item.total_received_qty) }}
                        </h6>
                                    </td>
                                    <td  :colspan="item.category == 1 ? 14 : 11">
                                        <h6 style=" font-weight: bold; text-align: right; text-transform: capitalize;margin: 0;" >
                             Total Issued Qty: {{ new Intl.NumberFormat('en-IN').format(item.total_issued_qty) }}
                        </h6>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="report-section-fixed table-container" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center sticky-head">
                                        <th class="bg-primary text-white">SL</th>
                                        <th class="bg-primary text-white">Unit</th>
                                        <th class="bg-primary text-white">Warehouse</th>
                                        <th class="bg-primary text-white">Bin</th>
                                        <th class="bg-primary text-white">Receive Date</th>
                                        <th class="bg-primary text-white">Issue Date</th>
                                        <th class="bg-primary text-white">Supplier</th>
                                        <th class="bg-primary text-white">Buyer</th>
                                        <th class="bg-primary text-white">Invoice/Challan</th>
                                        <th class="bg-primary text-white">Style</th>
                                        <th class="bg-primary text-white">Season</th>
                                        <th class="bg-primary text-white">Order</th>
                                        <th class="bg-primary text-white">Garments Qty</th>
                                        <th class="bg-primary text-white">PCD</th>
                                        <th class="bg-primary text-white">DCD</th>
                                        <th class="bg-primary text-white" v-if="item.category == 1">Booking Consumption</th>
                                        <th class="bg-primary text-white">Booking Qty</th>
                                        <th class="bg-primary text-white">PI</th>
                                        <th class="bg-primary text-white">Item</th>
                                        <th class="bg-primary text-white">Color</th>
                                        <th class="bg-primary text-white" v-if="item.category == 1">Fabric Article</th>
                                        <th class="bg-primary text-white" v-if="item.category == 1">Received Roll</th>
                                        <th class="bg-primary text-white" v-if="item.category == 1">Issued Roll</th>
                                        <th class="bg-primary text-white" v-if="item.category == 1">PKG</th>
                                        <th class="bg-primary text-white">UOM</th>
                                        <th class="bg-primary text-white">Received Qty</th>
                                        <th class="bg-primary text-white">Issued Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.values.lenght === 0">
                                        <tr><td colspan="27" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(inv,i) in item.values" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ inv.unit_name }}</td>
                                            <td class="text-center">{{ inv.warehouse }}</td>
                                            <td class="text-center">{{ inv.bin }}</td>
                                            <td class="text-center">{{ inv.receive_date }}</td>
                                            <td class="text-center">{{ inv.issue_date }}</td>
                                            <td class="text-center">{{ inv.supplier }}</td>
                                            <td class="text-center">{{ inv.buyer }}</td>
                                            <td class="text-center">{{ inv.challan_no }}</td>
                                            <td class="text-center">{{ inv.stl_no }}</td>
                                            <td class="text-center">{{ inv.se_id }}</td>
                                            <td class="text-center">{{ inv.order_code }}</td>
                                            <td class="text-center">{{ inv.order_qty }}</td>
                                            <td class="text-center">{{ inv.pcd }}</td>
                                            <td class="text-center">{{ inv.order_delivery_date }}</td>
                                            <td class="text-center" v-if="item.category == 1">{{ inv.consumption }}</td>
                                            <td class="text-center">{{ inv.pi_qty }}</td>
                                            <td class="text-center">{{ inv.pi_no }}</td>
                                            <!-- <td class="text-center">{{ item.gate_in_code }}</td> -->
                                            <td class="text-center">{{ inv.item_name }}</td>
                                            <td class="text-center">{{ inv.color }}</td>
                                            <td class="text-center" v-if="item.category == 1">{{ inv.art_name }}</td>
                                            <td class="text-center" v-if="item.category == 1">{{  inv.roll  }}</td>
                                            <td class="text-center" v-if="item.category == 1">{{  inv.issue_roll  }}</td>
                                            <td class="text-center" v-if="item.category == 1">{{  inv.package  }}</td>
                                            <td class="text-center">{{  inv.uom  }}</td>
                                            <td class="text-center">{{  inv.receive_qty  }}</td>
                                            <td class="text-center">{{  inv.issue_qty  }}</td>
                                        </tr>
                                    </template>
                                </tbody>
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
    name: "ERPReceiveReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
        };
    },
    props: ["item", "fields"],

    created() {},

    computed: {

    },

    methods: {
        onScroll: function (event) {},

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

        // excelDownload() {
        //     var location = 'data:application/vnd.ms-excel;base64,';
        //     var excelTemplate = '<html> ' +
        //         '<head> ' +
        //         '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
        //         '</head> ' +
        //         '<body> ' +
        //         document.getElementById("printArea").innerHTML +
        //         '</body> ' +
        //         '</html>'
        //     window.location.href = location + window.btoa(excelTemplate);
        //     return false;
        // },
        excelDownload() {
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("report-section").innerHTML +
                '</body> ' +
                '</html>';

            // Create a Blob with the HTML content
            var blob = new Blob([excelTemplate], { type: 'application/vnd.ms-excel' });

            // Create a download link
            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'erp-issue-received.xls';

            // Trigger download
            link.click();

            return false;
        },

        // Helper function to convert a UTF-8 string to a binary string
        utf8ToBinaryString(str) {
            var utf8Bytes = new TextEncoder().encode(str);
            let binary = '';
            for (let i = 0; i < utf8Bytes.length; i++) {
                binary += String.fromCharCode(utf8Bytes[i]);
            }
            return binary;
        },

        printIssueReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
    },

    mounted() {
        // this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
    },
};
</script>
<style scoped>
.report-gsp-fixed th, .report-gsp-fixed td {
    text-wrap: nowrap;
}
.table-container {
    overflow-x: auto; /* Enable horizontal scroll */
    width: 100%;
}

table.table.table-bordered.table-sm {
    width: 100%;
    min-width: 800px; /* Adjust this value based on your table's content */
    /* Optional for a cleaner UI */
    table-layout: auto; /* Or fixed, depending on your content */
    white-space: nowrap; /* Prevent text wrapping */
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>
