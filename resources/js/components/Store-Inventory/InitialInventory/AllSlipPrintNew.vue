<template>
    <div id="printArea2">
        <!-- <template v-for="(item, item_index) in data"> -->
        <template v-for="(roll, i) in item.rolls">
            <!-- <div class="isseueslip" style="width: 72mm;position: relative;">
                <div class="text-center" style="margin:5px; margin-top:20px;">
                    <table class="table table-bordered" style="width:72mm; border:1px solid #000">
                        <tr>
                            <td colspan="2" class="text-center"> <b style="font-size:14px;"> {{
                                roll.hr_unit_short_name }} - {{ roll.buyer_name }} </b>
                                
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                                    Supplier: {{ roll.sup_name }}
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
                                <b v-if="roll.inv_no != null">Invoice: {{ roll.inv_no }}</b>
                                <b v-else>Challan: {{ roll.challan_no }}</b>
                            </td>
                            <td class="w-50">
                                <b>Package: {{ roll.package }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 2;">
                                    Style/Color: {{roll.stl_no}} / {{ roll.ref_clr_name }}
                                    <span v-if="roll.aw_clr_addt_name">
                                        <strong>({{ roll.aw_clr_addt_name }})</strong>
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
                                <b style="border: 1px solid #000; border-radius: 30px; padding: 5px;">Shade : {{ roll.shade }}</b> <b style="border: 1px solid #000; border-radius: 30px; padding: 5px;">SG#:{{ roll.shrinkage_group }}</b> <b v-if="roll.monthyear" style="border: 1px solid #000; border-radius: 30px; padding: 5px;">{{ roll.monthyear }} </b>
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
            </div> -->
            <div class="text-center"style="margin:5px; margin-top:15px;">
                <table class="table table-bordered" style="width:72mm; border:1px solid #000;">
                    <tr>
                        <td class="w-50" style="text-align:center; vertical-align:middle; padding:2px 5px;">
                            <b style="font-size:10px;">{{ gate_in_data.hr_unit_short_name }} - {{ roll.buyer_name }}</b>
                        </td>
                        <td class="w-50" style="text-align:right; padding:2px; 5px;"> 
                            <b v-if="roll.shade != '' && roll.shade != null" style="text-align:right; font-size:25px; padding:0px; margin:0px; font-weight: 700; color:green; float:right;"> PASS </b>
                            
                        </td>
                    </tr>
                    <tr v-if="roll.shade != '' && roll.shade != null">
                        <td colspan="2" style="padding:2px; 5px;">
                            <table class="table table-bordered" style="padding:0px; margin:0px; border:1px solid #000;">
                                <tr>
                                    <th style="font-size:18px; font-weight:bold; text-align:center; padding:0px 2px;">SHADE</th>
                                    <th style="font-size:18px; font-weight:bold; text-align:center; padding:0px 2px;">SG#</th>
                                    <th style="font-size:18px; font-weight:bold; text-align:center; padding:0px 2px;">WIDTH</th>
                                </tr>
                                <tr>
                                    <td style="text-align:center; padding:0px 1px;">
                                        <b style="font-size:40px; text-align:center;">{{ roll.shade }}</b>
                                    </td>
                                    <td style="text-align:center;  padding:0px 1px;">
                                        <b style="font-size:40px; text-align:center;">{{ roll.shrinkage_group }}</b>
                                    </td>
                                    <td style="text-align:center;  padding:0px 1px;">
                                        <b style="font-size:40px; text-align:center;">{{ roll.act_width }}</b>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:63%; padding:2px; 5px;">
                            
                            <b style="display:block; font-size:7px; line-height:13px;">S.Roll:{{ roll.sup_roll_no }},Pkg:{{ gate_in_data.package }}</b>
                            <b style="display:block; font-size:8px; line-height:13px;">Art.: {{ roll.article.length > 20 ? roll.article.slice(0, 20) + '..' : roll.article }}, {{ roll.composition ? (roll.composition.length > 28 ? roll.composition.slice(0,28)+'..' : roll.composition) : '' }}</b>
                            <b style="display:block; font-size:7px; line-height:13px;">Qty:
                            {{ roll.inv_yds ? roll.inv_yds + 'yd' : 0 }}{{ roll.inv_mtr ? '|' + roll.inv_mtr + 'm' : '' }}</b>
                            <b style="display:block; font-size:8px; line-height:13px;">Order&nbsp;No: {{ roll.order_code }}</b>
                            <b style="display:block; font-size:7px; line-height:13px;">Order&nbsp;Qty: {{ roll.order_qty }}</b>
                        </td>
                        <td style="width:37%; padding:2px; 5px;">
                            <!-- <div class="qr-box" style="width:80px; height:80px;display: block;">
                                <qrcode-vue
                                  :value="String(roll.roll_no)"
                                  :size="80"
                                  level="M"
                                  render-as="svg"
                                />
                            </div> -->
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data='+roll.roll_no" rel="nofollow" alt="qr code" style="height: 80px;text-align:center;margin:0 auto; width: 80px;">
                            <b style="display:block; font-size:11px; line-height:11px;">{{ roll.roll_no }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding:2px; 5px;">
                            <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                                Supplier: {{ gate_in_data.sup_name }}
                            </b>
                        </td>
                    </tr>
                    <!-- <tr>
                        <td colspan="2" style="padding:2px; 5px;"> 
                            <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                                
                                {{ roll.composition ? (roll.composition.length > 28 ? roll.composition.slice(0,28)+'..' : roll.composition) : '' }}
                            </b>
                        </td>
                    </tr> -->
                    <tr>
                        <td class="w-50" style="padding:2px; 5px;">
                            <b v-if="gate_in_data.inv_no != null">Invoice: 
                                <!-- {{ gate_in_data.inv_no.length > 16 ? gate_in_data.inv_no.slice(0, 16) + '..' : gate_in_data.inv_no }} -->
                                  {{ gate_in_data.inv_no ? (gate_in_data.inv_no.length > 16 ? gate_in_data.inv_no.slice(0,16)+'..' : gate_in_data.inv_no) : '' }}
                            </b>
                            <b v-else>Challan: {{ gate_in_data.challan_no.length > 16 ? gate_in_data.challan_no.slice(0, 16) + '..' : gate_in_data.challan_no }}</b>
                        </td>
                        <td class="w-50" style="padding:2px; 5px;">
                            <b v-if="gate_in_data.monthyear" style="border: 1px solid #000; border-radius: 30px; padding: 2px">{{ gate_in_data.monthyear }} </b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 2px 5px;">
                            <b style="display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; -webkit-line-clamp: 2;">
                            Style/Color:{{ roll.stl_no }}<span v-if="roll.stl_no && roll.color">/</span>{{ roll.color }}
                            <span v-if="roll.aw_clr_name">
                                (
                                {{ roll.aw_clr_name }}
                                <span v-if="roll.aw_clr_addt_name"> / {{ roll.aw_clr_addt_name }}</span>
                                )
                            </span>
                            </b>
                        </td>
                    </tr>

                    <!-- <tr>
                        <td colspan="2" style="padding:2px; 5px;">
                            <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 2;">
                                Style/Color: {{ roll.stl_no }} {{ (roll.stl_no && roll.color) ? '/' : '' }} {{ roll.color }} <span v-if="roll.aw_clr_name">({{ roll.aw_clr_name + roll.aw_clr_addt_name.length > 0 ? '/ ' + roll.aw_clr_addt_name : '' }})</span>
                            </b>
                        </td>
                    </tr> -->
                    
                    <!-- <tr>
                        <td class="w-50" style="padding:2px; 5px;">
                            <b style="display:block; font-size:8px; line-height:16px;">Art.: {{ roll.article.length > 20 ? roll.article.slice(0, 20) + '..' : roll.article }}</b>
                        </td>
                        <td class="w-50" style="padding:2px; 5px;">
                            <b style="display:block; font-size:7px; line-height:16px;">Qty:
                            {{ roll.inv_yds ? roll.inv_yds + 'yd' : 0 }}{{ roll.inv_mtr ? '|' + roll.inv_mtr + 'm' : '' }}</b>
                        </td>
                    </tr>

                    <tr>
                        <td class="w-50" style="padding:2px; 5px;">
                            <b style="display:block; font-size:8px; line-height:16px;">Order&nbsp;No: {{ roll.order_code }}</b>
                        </td>
                        <td class="w-50" style="padding:2px; 5px;">
                            <b style="display:block; font-size:7px; line-height:16px;">Order&nbsp;Qty: {{ roll.order_qty }}</b>
                        </td>
                    </tr> -->
                    
                </table>
            </div>
            <div style="break-after:page;"></div>
        </template>
        <!-- </template> -->
    </div>
</template>

<script>
import QrcodeVue from 'qrcode.vue'
export default {
    name: "AllSlipPrintNew",
    components: {
        QrcodeVue
    },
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

<style>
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
    svg {
        max-width: 100% !important;
        max-height: 100% !important;
        overflow: visible !important;
    }
}
.w-65{
    width:65%;
}
.w-35{
    width:35%;
}

</style>
