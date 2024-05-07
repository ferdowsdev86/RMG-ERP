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
                                    <button type="button" @click="excelDownload()" class="inline btn btn-success btn-sm"
                                    data-toggle="tooltip"
                                    data-placement="top" title="" data-original-title="Order Po Booking" target="_blank">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="printArea">
                            <h4 style=" margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">Challan Received Report </h4>
                            <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;" v-if="fields.from_date">
                                ( From {{ fields.from_date }} To {{ fields.to_date }} )
                            </h6>
                            <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                Total Challan : {{ data['fabCount'] }}
                            </h6>
                            <div v-if="fields.category == 1 || fields.category == '' || fields.category == null">
                                <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                    Category : Fabric
                                </h6>
                                <div class="report-gsp-fixed chalan-received-table table-responsive" style="height: 400px;">
                                    <table class="table table-bordered table-sm mb-0" border="1">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="sticky-head bg-primary">Received Date</th>
                                                <th class="sticky-head bg-primary">Supplier</th>
                                                <th class="sticky-head bg-primary">Buyer</th>
                                                <th class="sticky-head bg-primary">Invoice/ Challan</th>
                                                <th class="sticky-head bg-primary">Style</th>
                                                <th class="sticky-head bg-primary">PO/PI</th>
                                                <th class="sticky-head bg-primary">LC No</th>
                                                <th class="sticky-head bg-primary">Order No</th>
                                                <th class="sticky-head bg-primary">Garm. Ex Fty</th>
                                                <th class="sticky-head bg-primary">File No</th>
                                                <th class="sticky-head bg-primary">Grn No</th>
                                                <th class="sticky-head bg-primary">Item Name</th>
                                                <th class="sticky-head bg-primary">Description</th>
                                                <th class="sticky-head bg-primary">Color</th>
                                                <th class="sticky-head bg-primary">Fabric Article</th>
                                                <th class="sticky-head bg-primary">Type</th>
                                                <th class="sticky-head bg-primary">Roll</th>
                                                <th class="sticky-head bg-primary">PKG</th>
                                                <th class="sticky-head bg-primary">UOM</th>
                                                <th class="sticky-head bg-primary">Invoice/Challan Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(challanData,i) in data['fab']">
                                                <template v-if="challanData.visible">
                                                    <tr v-for="(item,j) in challanData.items" :key="i+'_fab_'+j" :class="excelGenerate == true ? 'excel-generate' : ''">
                                                        <td><i v-if="j === 0" class="fa fa-minus-square mr-3 text-danger fa-2x" @click="challanData.visible  = !challanData.visible;excelGenerate = !excelGenerate;"></i> {{ item.receive_date }}</td>
                                                        <td>{{ item.sup_name }}</td>
                                                        <td>{{ item.b_shortname }}</td>
                                                        <td>{{ item.challan_no }}</td>
                                                        <td>{{ item.stl_no }}</td>
                                                        <td>{{ item.pi_no }}</td>
                                                        <td>{{ item.lc_number }}</td>
                                                        <td>{{ item.order_code }}</td>
                                                        <td>{{ item.order_delivery_date }}</td>
                                                        <td>{{ item.file_no }}</td>
                                                        <td>{{ item.gate_in_code }}</td>
                                                        <td>{{ item.item_name }}</td>
                                                        <td>{{ item.description }}</td>
                                                        <td>{{ item.clr_name }}</td>
                                                        <td>{{ item.art_name }}</td>
                                                        <td>{{ item.direct_status }}</td>
                                                        <td>{{ item.roll_count }}</td>
                                                        <td>{{ item.package }}</td>
                                                        <td>{{ item.pkg_uom }}</td>
                                                        <td>{{ parseInt(item.challan_qty) > 0 ? item.challan_qty : 'Pending' }}</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <template v-for="(item,j) in challanData.items">
                                                        <tr v-if="j === 0" :key="i+'_fab_'+j">
                                                            <td><i v-if="challanData.items.length > 1" class="fa fa-plus-square mr-3 text-primary fa-2x" @click="challanData.visible  = !challanData.visible;excelGenerate = !excelGenerate;"></i>{{ item.receive_date }}</td>
                                                            <td>{{ item.sup_name }}</td>
                                                            <td>{{ item.b_shortname }}</td>
                                                            <td>{{ item.challan_no }}</td>
                                                            <td>{{ item.stl_no }}</td>
                                                            <td>{{ item.pi_no }}</td>
                                                            <td>{{ item.lc_number }}</td>
                                                            <td>{{ item.order_code }}</td>
                                                            <td>{{ item.order_delivery_date }}</td>
                                                            <td>{{ item.file_no }}</td>
                                                            <td>{{ item.gate_in_code }}</td>
                                                            <td>{{ item.item_name }}</td>
                                                            <td>{{ item.description }}</td>
                                                            <td>{{ item.clr_name }}</td>
                                                            <td>{{ item.art_name }}</td>
                                                            <td>{{ item.direct_status }}</td>
                                                            <td>{{ item.roll_count }}</td>
                                                            <td>{{ item.package }}</td>
                                                            <td>{{ item.pkg_uom }}</td>
                                                            <td>{{ parseInt(item.challan_qty) > 0 ? item.challan_qty : 'Pending' }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>                            
                                </div>
                            </div>
                            <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                Total Challan : {{ data['accCount'] }}
                            </h6>
                            <div v-if="fields.category == 2 || fields.category == '' || fields.category == null">
                                <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                    Category : Accessories
                                </h6>
                                <div class="report-gsp-fixed chalan-received-table table-responsive" style="height: 400px;">
                                    <table class="table table-bordered table-sm mb-0" border="1">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="sticky-head bg-primary">Unit</th>
                                                <th class="sticky-head bg-primary">Received Date</th>
                                                <th class="sticky-head bg-primary">Supplier</th>
                                                <th class="sticky-head bg-primary">Buyer</th>
                                                <th class="sticky-head bg-primary">Invoice/ Challan</th>
                                                <th class="sticky-head bg-primary">Style</th>
                                                <th class="sticky-head bg-primary">PO/PI</th>
                                                <th class="sticky-head bg-primary">Order No</th>
                                                <th class="sticky-head bg-primary">File No</th>
                                                <th class="sticky-head bg-primary">Grn No</th>
                                                <th class="sticky-head bg-primary">Item Name</th>
                                                <th class="sticky-head bg-primary">Color</th>
                                                <th class="sticky-head bg-primary">Fabric Article</th>
                                                <th class="sticky-head bg-primary">UOM</th>
                                                <th class="sticky-head bg-primary">Invoice/Challan Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(challanData,i) in data['acc']">
                                                <template v-if="challanData.visible">
                                                    <tr v-for="(item,j) in challanData.items" :key="i+'_fab_'+j" :class="excelGenerate === true ? 'excel-generate' : ''">
                                                        <td><i v-if="j === 0" class="fa fa-minus-square mr-3 text-danger fa-2x" @click="challanData.visible  = !challanData.visible;excelGenerate = !excelGenerate;"></i> {{ item.hr_unit_short_name }}</td> 
                                                        <td>{{ item.receive_date }}</td>
                                                        <td>{{ item.sup_name }}</td>
                                                        <td>{{ item.b_shortname }}</td>
                                                        <td>{{ item.challan_no }}</td>
                                                        <td>{{ item.stl_no }}</td>
                                                        <td>{{ item.pi_no }}</td>
                                                        <td>{{ item.order_code }}</td>
                                                        <td>{{ item.file_no }}</td>
                                                        <td>{{ item.gate_in_code }}</td>
                                                        <td>{{ item.item_name }}</td>
                                                        <td>{{ item.clr_name }}</td>
                                                        <td>{{ item.art_name }}</td>
                                                        <td>{{ item.pkg_uom }}</td>
                                                        <td>{{ parseInt(item.receive_qty) > 0 ? item.receive_qty : 'Pending' }}</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <template v-for="(item,j) in challanData.items">
                                                        <tr v-if="j === 0" :key="i+'_fab_'+j">
                                                            <td><i v-if="challanData.items.length > 1" class="fa fa-plus-square mr-3 text-primary fa-2x" @click="challanData.visible  = !challanData.visible;excelGenerate = !excelGenerate;"></i>{{ item.hr_unit_short_name }}</td>
                                                            <td>{{ item.receive_date }}</td>
                                                            <td>{{ item.sup_name }}</td>
                                                            <td>{{ item.b_shortname }}</td>
                                                            <td>{{ item.challan_no }}</td>
                                                            <td>{{ item.stl_no }}</td>
                                                            <td>{{ item.pi_no }}</td>
                                                            <td>{{ item.order_code }}</td>
                                                            <td>{{ item.file_no }}</td>
                                                            <td>{{ item.gate_in_code }}</td>
                                                            <td>{{ item.item_name }}</td>
                                                            <td>{{ item.clr_name }}</td>
                                                            <td>{{ item.art_name }}</td>
                                                            <td>{{ item.pkg_uom }}</td>
                                                            <td>{{ parseInt(item.receive_qty) > 0 ? item.receive_qty : 'Pending' }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>                            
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
    name: "ChallanReceivedReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            excelGenerate: false,
        };
    },
    props: ["data", "fields", "attributes"],

    created() { },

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

        excelDownload() {
            this.excelGenerate = false;
            this.data.fab.map(val => val.visible = val.items.length > 1 ? true : false);
            this.data.acc.map(val => val.visible = val.items.length > 1 ? true : false);

            const executeSubsequentCode = () => {
                var contentClone = $("#printArea").clone();
                var excelContent = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:x='urn:schemas-microsoft-com:office:excel' xmlns='http://www.w3.org/TR/REC-html40'>";
                excelContent += "<head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Sheet 1</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>";
                excelContent += "<body>";
                excelContent += contentClone.html();
                excelContent += "</body></html>";
                var blob = new Blob([excelContent], { type: 'application/vnd.ms-excel' });
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement("a");
                a.href = url;
                a.download = "challan-receive-report.xls";
                document.body.appendChild(a);
                a.click();
                setTimeout(function () { window.URL.revokeObjectURL(url); }, 0);
                document.body.removeChild(a);
            };
            setTimeout(() => {
                executeSubsequentCode();
            }, 3000);
            this.excelGenerate = true;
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
.chalan-received-table td {
    font-size: 10px;
}
.excel-generate {
    background:#e2fde2;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #089bab;
    color:white;
}
</style>
