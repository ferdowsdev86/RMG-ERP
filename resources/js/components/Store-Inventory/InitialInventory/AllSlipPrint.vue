<template>
    <div id="printArea2">
        <template v-for="(item, item_index) in data">
            <template v-for="(roll,i) in item.rolls">
                <div class="isseueslip" style="height: 100%; width: 500px;position: relative;">
                <div
                    class="text-center"
                    style="position: absolute;
                    top: 50%;
                    left: 70%;"
                >
                <barcode
                    :value="roll.roll_no"
                    tag="svg"
                    :options="{
                    height:25,
                    width: 1.2,
                    displayValue: false,
                }"
                ></barcode>
                    <p style="font-size:10px;text-align: center;">{{ roll.roll_no }}</p>
                </div>
                </div>
            </template>
        </template>
    </div>
</template>

<script>
export default {
    name: "AllSlipPrint",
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

        print.render(document.getElementById("printArea2"));
    },
    created() {},
    computed: {},
    methods: {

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
