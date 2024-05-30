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
                                        @click="printDetailsReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center font-weight-bold">
                            UPDATED ROLL DETAILS
                        </h4>
                        <div class="report-fixed" id="printArea"   style="height: calc(100vh - 185px);overflow: scroll;">
                            <table class="table table-bordered table-sm custom-table" border="1">
                                <thead>
                                    <tr class="text-center sticky-head">
                                        <th  class="bg-primary text-center">SL</th>
                                        <th  class="bg-primary text-center">Buyer</th>
                                        <th  class="bg-primary text-center">Style</th>
                                        <th  class="bg-primary text-center">Order</th>
                                        <th  class="bg-primary text-center">Article</th>
                                        <!-- <th  class="bg-primary text-center">PO</th> -->
                                        <th  class="bg-primary text-center">Roll No</th>
                                        <th  class="bg-primary text-center">Qty (Yds)</th>
                                        <th  class="bg-primary text-center">Stock Qty (Yds)</th>
                                        <th  class="bg-primary text-center">Color</th>
                                        <th  class="bg-primary text-center">Shade</th>
                                        <th  class="bg-primary text-center">Length</th>
                                        <th  class="bg-primary text-center">Width</th>
                                        <th  class="bg-primary text-center">Shrinkage Group</th>
                                        <th  class="bg-primary text-center">Shrinkage Length</th>
                                        <th  class="bg-primary text-center">Shrinkage Width</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="items.rolls.length === 0">
                                        <tr><td colspan="15" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(item,i) in items.rolls" :key="i">
                                            <td class="text-center">{{ ++i }}</td>
                                            <td class="text-center">{{ items.orders[item.order_id].b_shortname }}</td>
                                            <td class="text-center" style="overflow: hidden;text-overflow: ellipsis;max-width: 180px;white-space: nowrap;">{{ items.orders[item.order_id].stl_no }}</td>
                                            <td class="text-center">{{ items.orders[item.order_id].order_code }}</td>
                                            <!-- <td class="text-center">{{ item.po_no }}</td> -->
                                            <td class="text-center" style="overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;">{{ item.art_name }}</td>
                                            <td class="text-center">{{ item.roll }}</td>
                                            <td class="text-center">{{ item.inv_yds }}</td>
                                            <td class="text-center">{{ item.remaining_qty }}</td>
                                            <td class="text-center" style="overflow: hidden;text-overflow: ellipsis;max-width: 180px;white-space: nowrap;">{{ item.clr_name+(item.clr_code ? ' | '+item.clr_code : '')+(item.clr_addt_name ? ' | '+item.clr_addt_name : '') }}</td>
                                            <td class="text-center">{{ item.shade }}</td>
                                            <td class="text-center">{{ item.fabric_length }}</td>
                                            <td class="text-center">{{ item.fabric_width }}</td>
                                            <td class="text-center">{{ item.shrinkage_group }}</td>
                                            <td class="text-center">{{ parseFloat(item.shrinkage_length).toFixed(2) }}%</td>
                                            <td class="text-center">{{ parseFloat(item.shrinkage_width).toFixed(2) }}%</td>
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
    name: "UpdatedRollDetails",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
        };
    },
    props: ["items", "fields","attributes"],

    created() {},

    computed: {

    },

    methods: {
        onScroll: function (event) {},

        excelDownload() {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "updated-roll-details.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        printDetailsReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css"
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
