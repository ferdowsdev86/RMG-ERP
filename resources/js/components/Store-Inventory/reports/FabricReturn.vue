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
                        <table class="table table-borderless table-sm" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td :colspan="10" style="text-align: center;">
                                        <b style="font-size: 17px;">Fabric Return Report</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="10"  style="text-align: center;">
                                        <b style="font-size: 12px;">Date: {{ fields.from_date }} to {{ fields.to_date }}</b>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <div class="report-section-fixed table-container" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center sticky-head">
                                        <th class="bg-primary text-white">SL</th>
                                        <th class="bg-primary text-white">Ref. Code</th>
                                        <th class="bg-primary text-white">Date</th>
                                        <th class="bg-primary text-white">Unit</th>
                                        <th class="bg-primary text-white">Buyer</th>
                                        <th class="bg-primary text-white">Supplier</th>
                                        <th class="bg-primary text-white">Challan</th>
                                        <th class="bg-primary text-white">Package</th>
                                        <th class="bg-primary text-white">Factory Roll No</th>
                                        <!-- <th class="bg-primary text-white">Sup Roll No</th> -->
                                        <!-- <th class="bg-primary text-white">PKG</th> -->
                                        <th class="bg-primary text-white">Style</th>
                                        <th class="bg-primary text-white">Order</th>
                                        <th class="bg-primary text-white">Color</th>
                                        <th class="bg-primary text-white">Article</th>
                                        <!-- <th class="bg-primary text-white">Article</th>
                                        <th class="bg-primary text-white">Stage</th> -->
                                        <th class="bg-primary text-white">Qty (Yds)</th>
                                        <th class="bg-primary text-white">Qty (Mtr)</th>
                                        <!-- <th class="bg-primary text-white">Qty (Mtr)</th> -->
                                        <th class="bg-primary text-white">Created By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.data.length === 0">
                                        <tr><td colspan="10" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr style="background: #d5ffd6;" class="sticky-head2">
                                            <td colspan="13" style="text-align: right;"><b>Total</b></td>
                                            <td style="text-align: center;">
                                                <b>
                                                    {{ 
                                                        flatRollsWithIndex.reduce((sum, row) => sum + (parseFloat(row.roll.qty) || 0), 0).toFixed(2)
                                                    }}
                                                </b>
                                            </td>
                                            <td style="text-align: center;">
                                                <b>
                                                    {{ 
                                                        numberFormat(
                                                            flatRollsWithIndex.reduce((sum, row) => sum + ((parseFloat(row.roll.qty) || 0) * 0.9144), 0),
                                                            2
                                                        )
                                                    }}
                                                </b>
                                            </td>
                                            <td>&nbsp;</td>
                                        </tr>
                                        <tr v-for="(row, index) in flatRollsWithIndex" :key="`${index}_${row.roll.roll_no}`">
                                            <td style="text-align: center;">{{ index + 1 }}</td>
                                            <td style="text-align: center;">{{ row.ord.return_code }}</td>
                                            <td style="text-align: center;">{{ row.ord.return_date }}</td>
                                            <td style="text-align: center;">{{ $parent.attributes.unitList[row.ord.unit_id] }}</td>
                                            <td style="text-align: center;">
                                            {{ $parent.attributes.buyers.find(b => parseInt(b.b_id) === parseInt(row.ord.buyer_id))?.b_name }}
                                            </td>                
                                            <td style="text-align: center;">
                                            {{ row.ord.supplier }}
                                            </td>                               
                                            <td style="text-align: center;">{{ row.roll.challan_no }}</td>
                                            <td style="text-align: center;">{{ row.roll.package }}</td>
                                            <td style="text-align: center;">{{ row.roll.roll_no }}</td>
                                            <!-- <td style="text-align: center;">{{ row.roll.sup_roll_no }}</td>
                                            <td style="text-align: center;">{{ row.ord.package }}</td> -->
                                            <td style="text-align: center;">{{ row.ord.stl_no }}</td>
                                            <td style="text-align: center;">{{ row.ord.order_code }}</td>
                                            <td style="text-align: center;">{{ row.ord.clr_name }}</td>
                                            <td style="text-align: center;">{{ row.roll.art_name }}</td>
                                            <!-- <td style="text-align: center;">{{ row.ord.art_name }}</td>
                                            <td style="text-align: center;">
                                                <span v-if="row.ord.roll_stage == 0">In Process</span>
                                                <span v-else-if="row.ord.roll_stage == 1">Inventory</span>
                                                <span v-else-if="row.ord.roll_stage == 2">Stock</span>
                                                <span v-else-if="row.ord.roll_stage == 3">Leftover</span>
                                                <span v-else-if="row.ord.roll_stage == 99">Issued</span>
                                            </td> -->

                                            <td style="text-align: center;">{{ row.roll.qty }}</td>
                                            <td style="text-align: center;">{{ numberFormat(parseFloat(row.roll.qty) * 0.9144, 2, '.', ',') }}</td>
                                            <!-- <td style="text-align: center;">{{ row.ord.inv_mtr }}</td> -->
                                            <td style="text-align: center;">{{ row.ord.inputBy }}</td>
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
    name: "FabricReturnReport",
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
        flatRollsWithIndex() {
            const result = [];
            this.item.data.forEach((ord) => {
            const rolls = Object.values(JSON.parse(ord.qty_seg));
                rolls.forEach((roll) => {
                    result.push({ ord, roll });
                });
            });
            console.log(result);
            return result;
        },
        totals() {
            return this.flatRollsWithIndex.reduce((acc, row) => {
                const qty = parseFloat(row.roll.qty) || 0;
                const qtyMtr = qty * 0.9144; // Yards to Meters conversion

                acc.total_qty += qty;
                acc.total_qty_mtr += qtyMtr;

                return acc;
            }, { total_qty: 0, total_qty_mtr: 0 });
        }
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
            link.download = 'fabric-return-report.xls';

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
.sticky-head2{
    position: sticky;
    top: 25px;
    z-index: 999;
}
</style>
