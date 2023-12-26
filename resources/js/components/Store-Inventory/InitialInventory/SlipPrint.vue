<template>
    <div class="isseueslip" id="printArea" style="width: 72mm;position: relative;">
        <div class="text-center"style="position: absolute;margin:5px; margin-top:20px;">
            <table class="table table-bordered" style="width:72mm; border:1px solid #000;">
                <tr>
                    <td colspan="2" style="text-align:center;"> <b style="font-size:14px;">{{ data.gate_in_data.hr_unit_short_name }} </b></td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>
                            Supplier: {{
                                data.gate_in_data.sup_name && data.gate_in_data.sup_name.length > 25
                                    ? `${data.gate_in_data.sup_name.substring(0, 25)}...`
                                    : data.gate_in_data.sup_name || ''
                            }}
                        </b>
                    </td>
                    <td class="w-50">
                        <b>Composition: {{ data.roll.composition && data.roll.composition.length > 25
                                    ? `${data.roll.composition.substring(0, 25)}...`
                                    : data.roll.composition || ''
                                }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Invoice: {{ data.gate_in_data.inv_no }}</b>
                    </td>
                    <td class="w-50">
                        <b>Package: {{ data.gate_in_data.package }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Style/Color: {{data.roll.stl_no}} {{ (data.roll.stl_no && data.color) ? '/' : '' }} {{data.color}} <span v-if="data.roll.clr_code || data.roll.clr_addt_name">({{data.roll.clr_code || data.roll.clr_addt_name}})</span></b>
                    </td>
                    <td class="w-50">
                        <b>Color code:
                        {{ data.roll.clr_code }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Actual&nbsp;Width:
                        {{ data.roll.act_width }}</b>
                    </td>
                    <td class="w-50">
                        <b>Article:
                        {{ data.roll.article }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Supp. Roll:
                        {{ data.sup_roll_no }}</b>
                    </td>
                    <td class="w-50">
                        <b>Roll Qty:
                        {{ data.roll.inv_yds }} {{ data.roll.uom }}</b>
                    </td>
                </tr>

                <tr>
                    <td class="w-50">
                        <b>Order&nbsp;No:
                        {{ data.roll.order_code }}</b>
                    </td>
                    <td class="w-50">
                        <b>Order&nbsp;Qty:
                        {{ data.roll.order_qty }}</b>
                    </td>
                </tr>
                
                
                <tr>
                    <td colspan="2" style="text-align:center;">
                        <barcode :value="data.roll_no" tag="svg" :options="{
                            height: 25,
                            width: 1.5,
                            displayValue: true,
                        }"></barcode>
                    </td>
                </tr>
            </table>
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
