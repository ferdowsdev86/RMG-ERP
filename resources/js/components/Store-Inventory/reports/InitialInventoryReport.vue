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
                        <h4 style=" margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">Initial Inventory Report </h4>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                            ( For {{ fields.from_date }} To {{ fields.to_date }} )
                        </h6>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                            Total Challan : {{ data.length }}
                        </h6>
                        <div v-for="challanData in data" class="report-gsp-fixed" id="printArea">
                            <table class="table table-bordered table-sm mb-0">
                                <thead class="bg-primary">
                                    <tr>
                                        <td>Challan/Invoice No : {{ challanData.challan_no }}</td>
                                        <td>Unit : {{ challanData.unit }}</td>
                                        <td>Supplier : {{ challanData.supplier_name }}</td>
                                        <td>Buyer : {{ challanData.buyer_name }}</td>
                                        <td>User : {{ challanData.user }}</td>
                                        <td>Date : {{ challanData.receive_date }}</td>
                                    </tr>
                                </thead>
                            </table>
                            <div v-for="info in challanData.value" class="panel-body p-0">
                                <table class="table table-bordered table-sm mb-0">
                                    <tr class="sticky-top table-primary" style="top:45px;height: 35px; z-index: 0;">
                                        <th scope="col" style="">
                                            Item: {{ info.item_name }}
                                        </th>
                                        <th scope="col"  style="">
                                            Order: {{ info.order_code }}
                                        </th>
                                        <th scope="col" style="">
                                            Style: {{ info.stl_no }}
                                        </th>
                                        <th scope="col" style=" text-align:right">
                                            Qty: {{ info.total_qty }} /  {{ info.uom }}
                                        </th>
                                    </tr>
                                </table>
                                <template v-if="info.details_count > 0">
                                    <table v-if="info.mr_cat_id == 1" class="table table-bordered table-sm">
                                        <thead class="">
                                            <tr class="text-center table-secondary text-center">
                                                <!-- <th>SL</th> -->
                                                <th>Roll No</th>
                                                <th>Sup Roll</th>
                                                <th>Shade/Shrinkage</th>
                                                <th class="text-right">Qty</th>
                                                <th>Inspection</th>
                                                <th>Bin</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="q in info.details" v-if="q.inv_yds > 0">
                                                <td>{{ q.roll_no }}</td>
                                                <td>{{ q.sup_roll_no }}</td>
                                                <td>Shade: {{ q.shade }}, SG#{{ q.shrinkage_group }}</td>
                                                <td style="text-align:right">{{ q.inv_yds }} /  {{ info.uom }}</td>
                                                <td>
                                                    <span v-if="q.shade != ''">Done</span>
                                                    <span v-else>Pending</span>
                                                </td>
                                                <td>
                                                    <span v-if="typeof info.fib_bin[q.roll_no] !== 'undefined'">Done</span>
                                                    <span v-else>Pending</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table v-else class="table table-bordered table-sm">
                                        <thead class="">
                                            <tr class="text-center table-secondary text-center">
                                                <!-- <th>SL</th> -->
                                                <th colspan="3">Item description</th>
                                                <th class="text-right">Qty</th>
                                                <th>Inspection</th>
                                                <th>Bin</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="q in info.details">
                                                <td colspan="3">
                                                    <span v-if="q.clr_id != '' && q.clr_id != null">
                                                        #Color-{{ attributes.colors[q.clr_id].clr_name }} | {{ attributes.colors[q.clr_id].clr_addt_name }}
                                                    </span>
                                                    <span v-if="q.tex_id != '' && q.tex_id != null">
                                                        #Tex-{{ attributes.texs[q.tex_id].tex_name }}
                                                    </span>
                                                    <span v-if="q.size_id != '' && q.size_id != null">
                                                        #Size-{{ attributes.sizes[q.size_id].mr_product_pallete_name }}
                                                    </span>
                                                    <span v-if="q.size_length != '' && q.size_length != null">
                                                        #Length-{{ q.size_length }}
                                                    </span>
                                                </td>
                                                <td style="text-align:right">{{ q.qty }} /  {{ info.uom }}</td>
                                                <td>{{ info.acc_inspection }}</td>
                                                <td>{{ info.acc_bin }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </template>
                                
                            </div>
                            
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
    name: "InitalInventoryReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
        };
    },
    props: ["data", "fields", "attributes"],

    created() {},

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
<style scoped></style>
