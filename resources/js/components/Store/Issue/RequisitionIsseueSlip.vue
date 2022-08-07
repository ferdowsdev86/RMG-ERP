<template>
    <div class="isseueslip w-100" id="printArea">
        <div
            class="card mb-3 "
            style=" border: 1px dashed black"
        >
            <div class="card-header bg-transparent border-success text-center">
                MBM ERP
            </div>
            <div class="card-body text-success">
                <h5 class="card-title">
                    <table>
                        <tr>
                            <td class="font-weight-bold pr-2">
                                Requisition&nbsp;By
                            </td>
                            <td>{{ tableData.created_by.name }}</td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold">Department</td>
                            <td>{{ tableData.department_name }}</td>
                        </tr>
                    </table>
                </h5>
                <table class="table table-bordered" style="width:100%;border:1px solid #000;font-size:10px;display: block;overflow-x: auto;white-space: nowrap;" cellpadding="2" cellspacing="0" border="1">
                    <thead class="table-head">
                        <tr>
                            <th class="text-110 w-10">SL</th>
                            <th class="text-110 w-50">Item</th>
                            <th class="text-110 w-20">Qty</th>
                            <th class="text-110 w-20">UOM</th>
                        </tr>
                    </thead>
                    <tbody class="text-95 text-secondary-d3">
                        <tr
                            v-for="(item, index) in tableData.details"
                            :key="index"
                        >
                            <td>{{ index+1 }}</td>
                            <td><div class="pre-formatted">{{ item.item_id }}-{{ item.item_name }}</div></td>
                            <td class="text-right">{{ item.qty }}</td>
                            <td>{{ item.uom_name }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Total</th>
                            <th class="text-right" v-html="totalQty()">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer bg-transparent border-success text-center">
                <barcode
                    style="height: 100px !important"
                    :value="tableData.requisition_no"
                    tag="svg"
                    :options="{
                        height: 20,
                        width: 1,
                        displayValue: false,
                    }"
                ></barcode>
            </div>
        </div>
        <div class="pagebreak"> </div>
    </div>
</template>

<script>
export default {
    name: "RequisitionIsseuSlip",
    data() {
        return {};
    },
    props: ["dbdata"],
    mounted() {
        var base_url = window.location.origin;

        var print = new SimplePrint({
            styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/print/store/issueslip.css",
            ],
        });

        print.render(document.getElementById("printArea"));
    },
    created() {
        this.tableData = this.dbdata;
    },
    computed: {},
    methods: {
        totalQty() {
            var totalQty = 0;
            Object.values(this.tableData.details).forEach((val) => {
                totalQty += parseInt(val.qty);
            });
            return totalQty;
        },
    },
};
</script>

<style scoped>
    .pre-formatted {
        white-space: pre;
    }
    @media print {
                
        .pagebreak {
            page-break-before: always !important;
        }
        .pre-formatted {
            white-space: pre;
        }

    }
</style>
