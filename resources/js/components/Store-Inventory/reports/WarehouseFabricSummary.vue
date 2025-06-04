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
                                    <td :colspan="8" style="text-align: center;font-weight: 16px;">
                                        <b>{{ units[fields.unit[0]] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="8" style="text-align: center;font-weight: 14px;">
                                        <b>Warehouse Fabric Summary</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="8"  style="text-align: center;font-weight: 10px;">
                                        <b>Date: {{ fields.from_date }} to {{ fields.to_date }}</b>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <div class="report-section-fixed table-container" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center sticky-head">
                                        <th class="bg-primary text-white">Warehouse</th>
                                        <th class="bg-primary text-white">Buyer</th>
                                        <th class="bg-primary text-white">Day Fabric Received Yds</th>
                                        <th class="bg-primary text-white">Day Cutting Issue Yds</th>
                                        <th class="bg-primary text-white">Day GSL Issue Yds</th>
                                        <th class="bg-primary text-white">Total Day Issue Yds</th>
                                        <th class="bg-primary text-white">Total Inventory Roll</th>
                                        <th class="bg-primary text-white">Total Inventory Yds</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.length === 0">
                                        <tr><td colspan="8" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <template v-for="(warehouse,i) in item">
                                            <tr v-for="(byr,j) in Object.values(warehouse.buyers)" :key="`${i}_${j}`">
                                                <td style="text-align: center;" :rowspan="Object.values(warehouse.buyers).length" v-if="j===0">{{ warehouse.name }}</td>
                                                <td style="text-align: center;">{{ byr.b_name }}</td>
                                                <td style="text-align: center;">{{ numberFormat(byr.received) }}</td>
                                                <td style="text-align: center;">{{ numberFormat(byr.issued) }}</td>
                                                <td style="text-align: center;">{{ numberFormat(byr.gsl_issued) }}</td>
                                                <td style="text-align: center;">{{ numberFormat(byr.total_day_issued) }}</td>
                                                <td style="text-align: center;">{{ numberFormat(byr.inv_roll) }}</td>
                                                <td style="text-align: center;">{{ numberFormat(byr.inv_yds) }}</td>
                                            </tr>
                                            <tr :key="i" style="background: #ffebcc;">
                                                <td colspan="2" style="text-align: center;"><b>{{ warehouse.name }} Total</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_received) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_issued) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_gsl_issued) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_day_issued) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_inv_roll) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_inv_yds) }}</b></td>
                                            </tr>
                                        </template>
                                        <tr style="background: #d5ffd6;">
                                            <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.reduce((total,{total_received}) => parseFloat(total)+parseFloat(total_received||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.reduce((total,{total_issued}) => parseFloat(total)+parseFloat(total_issued||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.reduce((total,{total_gsl_issued}) => parseFloat(total)+parseFloat(total_gsl_issued||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.reduce((total,{total_day_issued}) => parseFloat(total)+parseFloat(total_day_issued||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.reduce((total,{total_inv_roll}) => parseFloat(total)+parseFloat(total_inv_roll||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.reduce((total,{total_inv_yds}) => parseFloat(total)+parseFloat(total_inv_yds||0),0)) }}</b></td>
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
            units:{
                1:"MBM GARMENTS LTD.",
                2:" CUTTING EDGE INDUSTRIES LTD.",
                3:"ABSOLUTE QUALITYWEAR LTD."
            }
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
            link.download = 'warehouse-fabric-summary.xls';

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

        numberFormat(value) {
            return new Intl.NumberFormat('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);
        }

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
