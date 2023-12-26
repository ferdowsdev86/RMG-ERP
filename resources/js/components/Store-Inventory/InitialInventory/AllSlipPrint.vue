<template>
    <div id="printArea2">
        <!-- <template v-for="(item, item_index) in data"> -->
        <template v-for="(roll, i) in item.rolls">
            <div class="isseueslip" style="width: 72mm;position: relative;">
                <div class="text-center" style="margin:5px; margin-top:20px;">
                    <table class="table table-bordered" style="width:72mm; border:1px solid #000">
                        <tr>
                            <td colspan="2" class="text-center"> <b style="font-size:14px;"> {{
                                gate_in_data.hr_unit_short_name }} </b></td>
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
                                <b>Invoice: {{ gate_in_data.inv_no }}</b>
                            </td>
                            <td class="w-50">
                                <b>Package: {{ gate_in_data.package }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 2;">
                                    Style/Color: {{ roll.stl_no }}
                                    <span v-if="parseInt(gi_type) === 2">
                                        <span v-show="roll.stl_no && item.clr_id">/</span>
                                        {{ item.reference_clr_name ? item.reference_clr_name : '' +
                                            item.clr_name ? item.clr_name : '' }}
                                        <span v-show="item.clr_code || item.clr_addt_name">({{ item.clr_code || item.clr_addt_name}})</span>
                                    </span>
                                    <span v-else>
                                        <span v-show="roll.stl_no && item.color.clr_id">/</span>
                                        {{ item.color.reference_clr_name ? item.color.reference_clr_name : '' +
                                            item.color.clr_name ? item.color.clr_name : '' }}
                                        <span v-show="item.color.clr_code || item.color.clr_addt_name">({{item.color.clr_code || item.color.clr_addt_name}})</span>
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
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">Article:
                                {{ roll.article }}</b>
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

                        <tr>
                            <td class="w-50">
                                <b>Actual&nbsp;Width:
                                    {{ roll.act_width }}</b>
                            </td>
                            <td class="w-50">
                                <b>Article:
                                    <span v-if="parseInt(gi_type) === 2">
                                        {{ item.art_name ? item.art_name : '' }}
                                    </span>
                                    <span v-else>
                                        {{ item.color.article_name }}
                                    </span>
                                </b>
                            </td>
                        </tr>

                        <tr>
                            <td class="w-50">
                                <b>Supp. Roll: {{ roll.sup_roll_no }}</b>
                            </td>

                            <td class="w-50">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">Roll Qty:
                                    {{ roll.inv_yds }} {{ roll.uom }}</b>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-center">
                                <barcode :value="roll.roll_no" tag="svg" :options="{
                                    height: 25,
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
