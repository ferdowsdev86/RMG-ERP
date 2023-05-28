<template>
    <div class="isseueslip" id="printArea" style="height: 25mm; width: 40mm;position: relative;">
        <div class="text-center" style="position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            ">
            <barcode :value="data" tag="svg" :options="{
                height: 25,
                width: 1.2,
                displayValue: false,
            }"></barcode>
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
    created() { },
    computed: {},
    methods: {},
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
