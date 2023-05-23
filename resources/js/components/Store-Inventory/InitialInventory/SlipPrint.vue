<template>
    <div class="isseueslip" id="printArea" style="height: 25mm; width: 40mm;position: relative;">
        <div
            class="text-center"
            style="position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            "
        >
            <barcode
                :value="data.roll_no"
                tag="svg"
                :options="{
                    height:25,
                    width: 1.2,
                    displayValue: false,
                }"
            ></barcode>
            <p style="font-size:10px;text-align: center;">{{ data.roll_no }}</p>
            <table class="table table-bordered" style="widht:36mm">
                <tr>
                    <td>S. R.: {{ data.sup_roll_no }}</td>
                    <td>Yds: {{ data.inv_yds }}</td>
                </tr>
                <!-- <tr>
                    <td colspan="2">Pack: {{ data.inv_yds }}</td>
                </tr>
                <tr>
                    <td colspan="2">Art: {{ data.inv_yds }}</td>
                </tr> -->
            </table>
            <!-- <small style="font-size:10px;">S. R.: {{ data.sup_roll_no }},</small>
            <small style="font-size:10px;">Yds: {{ data.inv_yds }}</small>
            <p>Package: 123</p>
            <p>Art: 123</p> -->
        </div>
    </div>
</template>

<script>
export default {
    name: "Roll_Slip",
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
