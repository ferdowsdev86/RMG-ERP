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
                                </div>
                            </div>
                        </div>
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
                            <div class="report-gsp-fixed chalan-received-table" id="printArea">
                                <table class="table table-bordered table-sm mb-0">
                                    <thead class="bg-primary">
                                        <tr>
                                            <td>Received Date</td>
                                            <td>Supplier</td>
                                            <td>Buyer</td>
                                            <td>Invoice/ Challan</td>
                                            <td>Style</td>
                                            <td>PO/PI</td>
                                            <td>LC No</td>
                                            <td>Order No</td>
                                            <td>Garm. Ex Fty</td>
                                            <td>File No</td>
                                            <td>Grn No</td>
                                            <td>Item Name</td>
                                            <td>Description</td>
                                            <td>Color</td>
                                            <td>Fabric Article</td>
                                            <td>Type</td>
                                            <td>Roll</td>
                                            <td>PKG</td>
                                            <td>UOM</td>
                                            <td>Invoice/Challan Qty</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="challanData in data['fab']">
                                            <td>{{ challanData.receive_date }}</td>
                                            <td>{{ challanData.sup_name }}</td>
                                            <td>{{ challanData.b_shortname }}</td>
                                            <td>{{ challanData.challan_no }}</td>
                                            <td>{{ challanData.stl_no }}</td>
                                            <td>{{ challanData.pi_no }}</td>
                                            <td>{{ challanData.lc_number }}</td>
                                            <td>{{ challanData.order_code }}</td>
                                            <td>{{ challanData.order_delivery_date }}</td>
                                            <td>{{ challanData.file_no }}</td>
                                            <td>{{ challanData.gate_in_code }}</td>
                                            <td>{{ challanData.item_name }}</td>
                                            <td>{{ challanData.description }}</td>
                                            <td>{{ challanData.clr_name }}</td>
                                            <td>{{ challanData.art_name }}</td>
                                            <td>{{ challanData.direct_status }}</td>
                                            <td>{{ challanData.roll_count }}</td>
                                            <td>{{ challanData.package }}</td>
                                            <td>{{ challanData.pkg_uom }}</td>
                                            <td>{{ challanData.challan_qty || 'Pending' }}</td>
                                        </tr>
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
                            <div class="report-gsp-fixed chalan-received-table" id="printArea">
                                <table class="table table-bordered table-sm mb-0">
                                    <thead class="bg-primary">
                                        <tr>
                                            <td>Unit</td>
                                            <td>Received Date</td>
                                            <td>Supplier</td>
                                            <td>Buyer</td>
                                            <td>Invoice/ Challan</td>
                                            <td>Style</td>
                                            <td>PO/PI</td>
                                            <td>Order No</td>
                                            <td>File No</td>
                                            <td>Grn No</td>
                                            <td>Item Name</td>
                                            <td>Color</td>
                                            <td>Fabric Article</td>
                                            <td>UOM</td>
                                            <td>Invoice/Challan Qty</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="challanDataAcc in data['acc']">
                                            <td>{{ challanDataAcc.hr_unit_short_name }}</td>
                                            <td>{{ challanDataAcc.receive_date }}</td>
                                            <td>{{ challanDataAcc.sup_name }}</td>
                                            <td>{{ challanDataAcc.b_shortname }}</td>
                                            <td>{{ challanDataAcc.challan_no }}</td>
                                            <td>{{ challanDataAcc.stl_no }}</td>
                                            <td>{{ challanDataAcc.pi_no }}</td>
                                            <td>{{ challanDataAcc.order_code }}</td>
                                            <td>{{ challanDataAcc.file_no }}</td>
                                            <td>{{ challanDataAcc.gate_in_code }}</td>
                                            <td>{{ challanDataAcc.item_name }}</td>
                                            <td>{{ challanDataAcc.clr_name }}</td>
                                            <td>{{ challanDataAcc.art_name }}</td>
                                            <td>{{ challanDataAcc.pkg_uom }}</td>
                                            <td>{{ challanDataAcc.challan_qty || 'Pending' }}</td>
                                        </tr>
                                    </tbody>
                                </table>                            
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
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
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
</style>
