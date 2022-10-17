<template>
    <div class="isseueslip" id="printArea" style="height: 25mm; width: 40mm;position: relative;">
        <div
            class="text-center"
            style="
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            "
        >
            <barcode
                :value="data.gate_in_code"
                tag="svg"
                :options="{
                    height:25,
                    width: 1.2,
                    displayValue: false,
                }"
            ></barcode>
            <p style="font-size: 10px;text-align: center;">{{ data.challan_no }}</p>
        </div>
        <!-- <div class="card mb-3" style="border: 1px dashed black">
            <div class="card-header bg-transparent border-success text-center">
                Gate In Slip
            </div>
            <div class="card-body text-success">
                <table class="w-100" style="color: black; background: #eeeeee">
                    <tr>
                        <td class="font-weight-bold pl-2 " style="border-right: 1px solid black;width:50%">
                            Gate In&nbsp;No:&nbsp;{{ data.master_data.gate_in_code }}
                            <br />
                            Invoice&nbsp;No:&nbsp;{{ data.master_data.inv_no }}
                            <br />
                            Invoice&nbsp;Date:&nbsp;{{
                                data.master_data.inv_date
                            }}
                            <br />
                            Challan&nbsp;No:&nbsp;{{
                                data.master_data.challan_no
                            }}
                            <br />
                            PI&nbsp;No:&nbsp;{{ data.master_data.pi_no }}
                        </td>
                        <td class="font-weight-bold pr-2" style="width:50%">
                            <div
                                class=" text-center"
                            >
                                <barcode
                                    style="height: 100px !important"
                                    :value="data.master_data.challan_no"
                                    tag="svg"
                                    :options="{
                                        height: 20,
                                        width: 1.5,
                                        displayValue: false,
                                    }"
                                ></barcode>
                            </div>
                        </td>
                    </tr>
                </table>
                <table
                    class="table table-bordered"
                    style="
                        width: 100%;
                        border: 1px solid #000;
                        font-size: 10px;
                        white-space: nowrap;
                    "
                    cellpadding="2"
                    cellspacing="0"
                    border="1"
                >
                    <thead class="table-head">
                        <tr>
                            <th class="text-110 w-10">SL</th>
                            <th class="text-110 w-50">Color</th>
                            <th class="text-110 w-20">Qty</th>
                            <th class="text-110 w-20">UOM</th>
                        </tr>
                    </thead>
                    <tbody class="text-95 text-secondary-d3">
                        <tr
                            v-for="(item, index) in data.child_data"
                            :key="index"
                        >
                            <td>{{ index + 1 }}</td>
                            <td>
                                {{ item.clr_name }}
                            </td>
                            <td class="text-right">{{ item.challan_qty }}</td>
                            <td>{{ item.measurement_short_name }}</td>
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
                <p style="text-align:end; font-size:8px">
                    power by MBM ERP
                </p>
            </div>
        </div> -->
        <!-- <div class="pagebreak"></div> -->
    </div>
</template>

<script>
export default {
    name: "RequisitionIsseuSlip",
    data() {
        return {};
    },
    props: ["data"],
    mounted() {
        var base_url = window.location.origin;

        var print = new SimplePrint({
            styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/print/store_inventory/gate_in_slip.css",
            ],
        });
        console.log(
            base_url + "/assets/css/print/store_inventory/gate_in_slip.css"
        );

        print.render(document.getElementById("printArea"));
    },
    created() {},
    computed: {},
    methods: {
        // totalQty() {
        //     var totalQty = 0;
        //     Object.values(this.data.child_data).forEach((val) => {
        //         totalQty += parseInt(val.challan_qty);
        //     });
        //     return totalQty;
        // },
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
