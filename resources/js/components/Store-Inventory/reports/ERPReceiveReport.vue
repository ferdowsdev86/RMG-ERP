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
                        <h4 class="text-center font-weight-bold">
                            ERP {{  data.report_name || ''}} RECEIVED REPORT
                        </h4>

                        <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;" >
                            Total Qty: {{ new Intl.NumberFormat('en-IN').format(data.total_qty) }}
                        </h6>
                        <div class="report-gsp-fixed table-container" id="printArea" style="height: 500px; overflow: auto;">
                            <table class="table table-bordered table-sm" border="1" v-if="Number(data.category) == 1">
                                <thead class="bg-primary">
                                    <tr class="text-center sticky-head">
                                        <th>SL</th>
                                        <th>Receive Date</th>
                                        <th>Supplier</th>
                                        <th>Buyer</th>
                                        <th>Invoice/Challan</th>
                                        <th>Style</th>
                                        <th v-if="data.category == 2">PO</th>
                                        <th>PI</th>
                                        <th>LC Number</th>
                                        <th>Season</th>
                                        <th>Order</th>
                                        <th>Garments Qty</th>
                                        <th v-if="data.category == 2">Color</th>
                                        <th>PCD</th>
                                        <th>DCD</th>
                                        <th v-if="data.category == 1">Booking Consumption</th>
                                        <th>Booking Qty</th>
                                        <th>File No</th>
                                        <th>GRN No</th>
                                        <th>Item</th>
                                        <th v-if="data.category == 2">Country</th>
                                        <th v-if="data.category == 2">Article</th>
                                        <th v-if="data.category == 2">Tape Color</th>
                                        <th v-if="data.category == 2">Size</th>
                                        <th v-if="data.category == 2">Length</th>
                                        <th v-if="data.category == 2">Shade</th>
                                        <th v-if="data.category == 2">Tex</th>
                                        <th v-if="data.category == 2">Brand</th>
                                        <!-- <th>Description</th> -->                                       
                                        <th v-if="data.category == 1">Fabric Article</th>
                                        <th v-if="data.category == 1">Color</th>
                                        <th v-if="data.category == 1">Roll</th>
                                        <th v-if="data.category == 1">PKG</th>
                                        <th v-if="data.category == 1">UOM</th>
                                        <th v-if="data.category == 2">UOM</th>
                                        <th>Receive Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="data.values.lenght === 0">
                                        <tr><td colspan="9" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(item,i) in data.values" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ item.receive_date }}</td>
                                            <td class="text-center">{{ item.supplier }}</td>
                                            <td class="text-center">{{ item.buyer }}</td>
                                            <td class="text-center">{{ item.challan_no }}</td>
                                            <td class="text-center">{{ item.stl_no ? item.stl_no : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{item.po_no ? item.po_no : '-'}}</td>
                                            <td class="text-center">{{ item.pi_no ? item.pi_no : '-' }}</td>
                                            <td class="text-center">{{ item.lc_number ? item.lc_number : '-' }}</td>
                                            <td class="text-center">{{ item.se_id ? item.se_id : '-' }}</td>
                                            <td class="text-center">{{ item.order_code ? item.order_code : '-' }}</td>
                                            <td class="text-center">{{ item.order_qty ? item.order_qty : '-' }}</td>
                                            <td class="text-center"  v-if="data.category == 2">{{ item.color ? item.color : '-' }}</td>
                                            <td class="text-center">{{ item.pcd ? item.pcd : '-' }}</td>
                                            <td class="text-center">{{ item.order_delivery_date ? item.order_delivery_date : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{ item.consumption ? item.consumption : '-' }}</td>
                                            <td class="text-center">{{ item.pi_qty ? item.pi_qty : '-' }}</td>
                                            <td class="text-center">{{ item.file_no ? item.file_no : '-' }}</td>
                                            <td class="text-center">{{ item.gate_in_code ? item.gate_in_code : '-' }}</td>
                                            <td class="text-center">{{ item.item_name ? item.item_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.cnt_name ? item.cnt_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.art_name ? item.art_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.tape_color ? item.tape_color : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.size ? item.size : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.size_length ? item.size_length : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.shade_name ? item.shade_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.tex_name ? item.tex_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.brand_name ? item.brand_name : '-' }}</td>
                                            <!-- <td class="text-center"></td> -->
                                            <td class="text-center" v-if="data.category == 1">{{ item.art_name ? item.art_name : '-' }}</td>
                                            <td class="text-center"  v-if="data.category == 1">{{ item.color ? item.color : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{  item.roll ? item.roll : '-'  }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{  item.package ? item.package : '-'  }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{  item.uom ? item.uom : '-'  }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{  item.uom_acc  ? item.uom_acc : '-' }}</td>
                                            <td class="text-center">{{  item.receive_qty ? item.receive_qty : '-' }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>

                            <table class="table table-bordered table-sm" border="1" v-if="Number(data.category) == 2">
                                <thead class="bg-primary">
                                    <tr class="text-center sticky-head">
                                        <th>SL</th>
                                        <th>Receive Date</th>
                                        <th>Supplier</th>
                                        <th>Buyer</th>
                                        <th>Invoice/Challan</th>
                                        <th>Pkg</th>
                                        <th>Style</th>
                                        <th>Season</th>
                                        <th>Order</th>
                                        <th>Garments Qty</th>
                                        <th>PCD</th>
                                        <th>DCD</th>
                                        <th>PI No.</th>
                                        <th>Booking No.</th>
                                        <th>LC No.</th>
                                        <th>File No</th>
                                        <th>Item</th>
                                        <th>Booking Qty</th>
                                        <th>Receive Qty</th>
                                        <th>Article</th>
                                        <th>PO</th>
                                        <th>Country</th>
                                        <th>Color</th>
                                        <th>Tape Color</th>
                                        <th>Size</th>
                                        <th>Length</th>
                                        <th>Shade</th>
                                        <th>Tex</th>
                                        <th>Brand</th>
                                        <th>UOM</th>
                                        <th>Bin No</th>
                                        <th>Warehouse</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="data.total_qty === 0">
                                        <tr><td colspan="32" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(item,i) in data.values.items" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ item.receive_date }}</td>
                                            <td class="text-center">{{ data.values.supplier_data[item.mr_supplier_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.buyer_data[item.mr_buyer_b_id] ?? null }}</td>
                                            <td class="text-center">{{ item.challan_no }}</td>
                                            <td class="text-center">{{ item.package }}</td>
                                            <td class="text-center">{{ data.values.stl_data[item.stl_id]?.stl_no ?? null }}</td>
                                            <td class="text-center">{{ data.values.stl_data[item.stl_id]?.se_name ?? null }}</td>
                                            <td class="text-center">{{ data.values.order_data[item.order_id]?.order_code ?? null }}</td>
                                            <td class="text-center">{{ data.values.order_data[item.order_id]?.order_qty ?? null }}</td>
                                            <td class="text-center">{{ data.values.order_data[item.order_id]?.pcd ?? null }}</td>
                                            <td class="text-center">{{ data.values.order_data[item.order_id]?.order_delivery_date ?? null }}</td>
                                            <td class="text-center">{{ item.pi_no ?? '-' }}</td>
                                            <td class="text-center">{{ item.booking_no ?? '-' }}</td>
                                            <td class="text-center">{{ item.import_master_id ? data.values.lc_data[item.import_master_id]?.lc_number : null }}</td>
                                            <td class="text-center">{{ item.import_master_id ? data.values.lc_data[item.import_master_id]?.file_no : null }}</td>
                                            <td class="text-center">{{ data.values.item_data[item.mr_cat_item_id] ?? null }}</td>
                                            <td class="text-center">{{ item.qty }}</td>
                                            <td class="text-center">{{ item.receive_qty }}</td>
                                            <td class="text-center">{{ data.values.art_data[item.art_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.po_data[item.po_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.cnt_data[item.cnt_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.clr_data[item.clr_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.tape_clr_data[item.tape_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.size_data[item.size_id] ?? null }}</td>
                                            <td class="text-center">{{ item.tex_id ? '' : item.size_length }}</td>
                                            <td class="text-center">{{ data.values.shade_data[item.shade_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.tex_data[item.tex_id] ?? null }}</td>
                                            <td class="text-center">{{ data.values.brand_data[item.brand] ?? null }}</td>
                                            <td class="text-center">{{ data.values.uom[item.pi_uom_id]?.measurement_name ?? null }}</td>
                                            <td class="text-center">{{ data.values.bin_data[item.bin_id]?.bin_name ?? null }}</td>
                                            <td class="text-center">{{ data.values.bin_data[item.bin_id]?.warehouse_name ?? null }}</td>


                                            <!-- <td class="text-center" v-if="data.category == 2">{{item.po_no ? item.po_no : '-'}}</td>
                                            <td class="text-center">{{ item.pi_no ? item.pi_no : '-' }}</td>
                                            <td class="text-center">{{ item.lc_number ? item.lc_number : '-' }}</td>
                                            <td class="text-center">{{ item.se_id ? item.se_id : '-' }}</td>
                                            <td class="text-center">{{ item.order_code ? item.order_code : '-' }}</td>
                                            <td class="text-center">{{ item.order_qty ? item.order_qty : '-' }}</td>
                                            <td class="text-center"  v-if="data.category == 2">{{ item.color ? item.color : '-' }}</td>
                                            <td class="text-center">{{ item.pcd ? item.pcd : '-' }}</td>
                                            <td class="text-center">{{ item.order_delivery_date ? item.order_delivery_date : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{ item.consumption ? item.consumption : '-' }}</td>
                                            <td class="text-center">{{ item.pi_qty ? item.pi_qty : '-' }}</td>
                                            <td class="text-center">{{ item.file_no ? item.file_no : '-' }}</td>
                                            <td class="text-center">{{ item.gate_in_code ? item.gate_in_code : '-' }}</td>
                                            <td class="text-center">{{ item.item_name ? item.item_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.cnt_name ? item.cnt_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.art_name ? item.art_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.tape_color ? item.tape_color : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.size ? item.size : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.size_length ? item.size_length : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.shade_name ? item.shade_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.tex_name ? item.tex_name : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{ item.brand_name ? item.brand_name : '-' }}</td>
                                         
                                            <td class="text-center" v-if="data.category == 1">{{ item.art_name ? item.art_name : '-' }}</td>
                                            <td class="text-center"  v-if="data.category == 1">{{ item.color ? item.color : '-' }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{  item.roll ? item.roll : '-'  }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{  item.package ? item.package : '-'  }}</td>
                                            <td class="text-center" v-if="data.category == 1">{{  item.uom ? item.uom : '-'  }}</td>
                                            <td class="text-center" v-if="data.category == 2">{{  item.uom_acc  ? item.uom_acc : '-' }}</td>
                                            <td class="text-center">{{  item.receive_qty ? item.receive_qty : '-' }}</td> -->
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
    props: ["data", "fields"],

    created() {},

    computed: {
        totalQuantity: function() {
            return this.data.reduce((acc, item) => acc + item.qty, 0);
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
                document.getElementById("printArea").innerHTML +
                '</body> ' +
                '</html>';

            // Create a Blob with the HTML content
            var blob = new Blob([excelTemplate], { type: 'application/vnd.ms-excel' });

            // Create a download link
            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'file.xls';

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

            print.render(document.getElementById("printArea"));
        },
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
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
.sticky-head {
    position:sticky;
    top: 0;
    z-index: 1;
    background:#089bab; 
}
</style>
