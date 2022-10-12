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
                :value="data.challan_no"
                tag="svg"
                :options="{
                    height: 30,
                    width: 1.5,
                    displayValue: false,
                }"
            ></barcode>
            <p style="font-size: 12px">{{ data.gate_in_code }}</p>
        </div>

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
