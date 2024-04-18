<template>
    <div class="isseueslip" id="printArea" style="width: 72mm;position: relative;">
        <div class="text-center"style="position: absolute;margin:5px; margin-top:20px;">
            <table class="table table-bordered" style="width:72mm; border:1px solid #000;">
                <tr>
                    <td colspan="2" style="text-align:center;"> 
                        <b style="font-size:14px;">{{ data.gate_in_data != undefined ? data.gate_in_data.hr_unit_short_name : '' }} - {{ data.buyer }} - Bin: {{ data.roll.bin_name }} </b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                            Supplier: {{ data.gate_in_data != undefined ? data.gate_in_data.sup_name : "" }}
                        </b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"> 
                        <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                            Composition: {{ data.roll.composition }}
                        </b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <template v-if="data.gate_in_data != undefined">
                            <b v-if="data.gate_in_data.inv_no != null">Invoice: {{ data.gate_in_data.inv_no }}</b>
                            <b v-else>Challan: {{ data.gate_in_data.challan_no }}</b>
                        </template>
                    </td>
                    <td class="w-50">
                        <b>Package: {{ data.gate_in_data != undefined ? data.gate_in_data.package : "" }}</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 2;">
                            Style/Color: {{data.roll.stl_no}} {{ (data.roll.stl_no && data.color) ? '/' : '' }} {{data.color}} <span v-if="data.roll.clr_code || data.roll.clr_addt_name">({{data.roll.clr_code || data.roll.clr_addt_name}})</span>
                        </b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Actual&nbsp;Width:
                        {{ data.roll.act_width }}</b>
                    </td>
                    <td class="w-50">
                        <b>Art.:
                        {{ data.article }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Supp. Roll:
                        {{ data.sup_roll_no }}</b>
                    </td>
                    <td class="w-50">
                        <b>Roll Qty:
                        {{ data.gate_in_data && data.gate_in_data.inv_yds ? data.gate_in_data.inv_yds + ' yd' : 0 }} {{ data.gate_in_data && data.gate_in_data.inv_mtr ? ' | ' + data.gate_in_data.inv_mtr + ' m' : '' }}</b>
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
                <tr v-if="data.roll.shade != '' && data.roll.shade != null">
                    <td colspan="2" class="w-50" style="position: relative">
                        <b style="border: 1px solid #000; border-radius: 30px; padding: 5px;">Shade : {{ data.roll.shade }}</b> <b style="border: 1px solid #000; border-radius: 30px; padding: 5px;">SG#:{{ data.roll.shrinkage_group }}</b> <b style="border: 1px solid #000; border-radius: 30px; padding: 5px">{{ data.gate_in_data != undefined ? data.gate_in_data.monthyear : '' }} </b><b style="margin-left: 10px; font-size:18px; font-weight: 700; color:green; border: 1px solid green; border-radius: 120px; padding: 12px 5px; position: absolute; top: 35px; right: 2px;"> Pass </b>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="2" style="text-align:center;">
                        <barcode :value="data.roll_no" tag="svg" :options="{
                            height: 20,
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
