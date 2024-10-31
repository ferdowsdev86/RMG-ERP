<template>
    <div id="printArea2">
        <!-- <template v-for="(item, item_index) in data"> -->
        <template v-for="(roll, i) in item.rolls">
            <div class="isseueslip" style="width: 72mm;position: relative;">
                <div class="text-center" style="margin:5px; margin-top:20px;">
                    <table class="table table-bordered" style="width:72mm; border:1px solid #000">
                        <tr>
                            <td colspan="2" class="text-center"> <b style="font-size:14px;"> {{
                                gate_in_data.hr_unit_short_name }} - {{ roll.buyer_name }} </b>
                                
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                                    Supplier: {{ gate_in_data.sup_name }}
                                </b>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">Composition: {{ roll.composition }}</b>
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                <b v-if="gate_in_data.inv_no != null">Invoice: {{ gate_in_data.inv_no }}</b>
                                <b v-else>Challan: {{ gate_in_data.challan_no }}</b>
                            </td>
                            <td class="w-50">
                                <b>Package: {{ gate_in_data.package }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 2;">
                                    Style/Color: {{roll.stl_no}} / {{ roll.ref_clr_name }} 
                                    <span v-if="item && (item.clr_code || (item.color && item.color.hasOwnProperty('clr_addt_name')))">
                                        ({{ roll.clr_code || (roll.color && roll.color.clr_addt_name) }})
                                    </span>
                                </b>
                            </td>
                        </tr>

                        <tr>
                            <td class="w-50">
                                <b>Actual&nbsp;Width:
                                {{ roll.act_width }}</b>
                            </td>
                            <td class="w-50">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">Art.:
                                {{ roll.article }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td class="w-50">
                                <b>Supp. Roll: {{ roll.sup_roll_no }}</b>
                            </td>

                            <td class="w-50">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">Roll Qty:
                                    {{ roll.inv_yds ? roll.inv_yds + ' yd' : 0 }} {{ roll.inv_mtr ? ' | ' + roll.inv_mtr + ' m' : '' }}</b>
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">Order&nbsp;No:
                                    {{ roll.order_code }}</b>
                            </td>
                            <td class="w-50">
                                <b>Order&nbsp;Qty:
                                    {{ roll.order_qty }}</b>
                            </td>
                        </tr>
                        <tr v-if="roll.shade != '' && roll.shade != null">
                            <td colspan="2" class="w-50" style="position: relative">
                                <b style="border: 1px solid #000; border-radius: 30px; padding: 5px;">Shade : {{ roll.shade }}</b> <b style="border: 1px solid #000; border-radius: 30px; padding: 5px;">SG#:{{ roll.shrinkage_group }}</b> <b v-if="gate_in_data.monthyear" style="border: 1px solid #000; border-radius: 30px; padding: 5px;">{{ gate_in_data.monthyear }} </b>
                                <b style="margin-left: 10px; font-size:18px; font-weight: 700; color:green; border: 1px solid green; border-radius: 120px; padding: 12px 5px; position: absolute; top: 35px; right: 2px;"> Pass </b>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-center">
                                <barcode :value="roll.roll_no" tag="svg" :options="{
                                    height: 20,
                                    width: 1.5,
                                    displayValue: true,
                                }"></barcode>
                            </td>
                        </tr>
                    </table>
                </div>
                <!-- <div class="text-center" style="position: absolute;
                    top: 50%;
                    left: 70%;">
                        <barcode :value="roll.roll_no" tag="svg" :options="{
                            height: 25,
                            width: 1.2,
                            displayValue: false,
                        }"></barcode>
                        <p style="font-size:10px;text-align: center;">{{ roll.roll_no }}</p>
                    </div> -->
            </div>
            <div style="break-after:page;"></div>
        </template>
        <!-- </template> -->
    </div>
</template>

<script>
export default {
    name: "AllSlipPrint",
    data() {
        return {};
    },
    props: ["item", "gate_in_data", "gi_type"],
    mounted() {
        var base_url = window.location.origin;

        var print = new SimplePrint({
            styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/print/store_inventory/gate_in_slip.css",
            ],
        });

        print.render(document.getElementById("printArea2"));

        setTimeout(() => {
            this.$parent.closePrint();
        }, 1000);
    },
    created() {
        console.log("this.item", this.item);
     },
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
