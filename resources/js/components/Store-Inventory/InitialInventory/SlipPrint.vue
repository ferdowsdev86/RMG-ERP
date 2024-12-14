<template>
    <div class="isseueslip" id="printArea" style="width: 72mm;position: relative;">
        <div class="text-center"style="position: absolute;margin:5px; margin-top:15px;">
            <table class="table table-bordered" style="width:72mm; border:1px solid #000;">
                <tr>
                    <td class="w-50" style="text-align:center; padding:2px; 5px;">
                        <b style="font-size:20px;">{{ data.gate_in_data.hr_unit_short_name }} - {{data.roll.buyer_name}} </b>
                    </td>
                    <td class="w-50" style="text-align:right; padding:2px; 5px;"> 
                        <b v-if="data.roll.shade != '' && data.roll.shade != null" style="text-align:right; font-size:25px; padding:0px; margin:0px; font-weight: 700; color:green; float:right;"> PASS </b>
                        
                    </td>
                </tr>
                <tr v-if="data.roll.shade != '' && data.roll.shade != null">
                    <td colspan="2" style="padding:2px; 5px;">
                        <table class="table table-bordered" style="padding:0px; margin:0px; border:1px solid #000;">
                            <tr>
                                <th style="font-size:22px; font-weight:bold; text-align:center; padding:0px 2px;">SHADE</th>
                                <th style="font-size:22px; font-weight:bold; text-align:center; padding:0px 2px;">SG#</th>
                                <th style="font-size:22px; font-weight:bold; text-align:center; padding:0px 2px;">WIDTH</th>
                            </tr>
                            <tr>
                                <td style="text-align:center; padding:0px 1px;">
                                    <b style="font-size:58px; text-align:center;">{{ data.roll.shade }}</b>
                                </td>
                                <td style="text-align:center;  padding:0px 1px;">
                                    <b style="font-size:58px; text-align:center;">{{ data.roll.shrinkage_group }}</b>
                                </td>
                                <td style="text-align:center;  padding:0px 1px;">
                                    <b style="font-size:58px; text-align:center;">{{ data.roll.act_width }}</b>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <!-- <td colspan="2" class="w-50" style="position: relative">
                        <b style="font-size:40px;border: 1px solid #000; border-radius: 30px; padding: 8px 2px;">S#{{ data.roll.shade }}</b> 
                        <b style="font-size:40px;border: 1px solid #000; border-radius: 30px; padding: 8px 2px;">SG#{{ data.roll.shrinkage_group }}</b>
                        <b style="font-size:40px;border: 1px solid #000; border-radius: 30px; padding: 8px 2px;">W#{{ data.roll.act_width }}</b> 
                        
                    </td> -->
                </tr>
                <tr>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b style="display:block; font-size:16px; line-height:16px;">{{ data.roll_no }}</b>
                        <b style="display:block; font-size:9px; line-height:16px;">S.Roll: {{ data.sup_roll_no }}, Pkg: {{ data.gate_in_data.package }}</b>
                    </td>
                    <td class="w-50" style="padding:2px; 5px;">
                        <barcode :value="data.roll_no" tag="svg" :options="{
                            height: 17,
                            width: 1,
                            displayValue: false,
                        }"></barcode>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding:2px; 5px;">
                        <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                            Supplier: {{ data.gate_in_data.sup_name }}
                        </b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding:2px; 5px;"> 
                        <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 1;">
                            Composition: {{ data.roll.composition }}
                        </b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b v-if="data.gate_in_data.inv_no != null">Invoice: {{ data.gate_in_data.inv_no }}</b>
                        <b v-else>Challan: {{ data.gate_in_data.challan_no }}</b>
                    </td>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b v-if="data.gate_in_data.monthyear" style="border: 1px solid #000; border-radius: 30px; padding: 2px">{{ data.gate_in_data.monthyear }} </b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding:2px; 5px;">
                        <b style="display: -webkit-box;-webkit-box-orient: vertical;overflow: hidden;-webkit-line-clamp: 2;">
                            Style/Color: {{data.roll.stl_no}} {{ (data.roll.stl_no && data.color) ? '/' : '' }} {{data.color}} <span v-if="data.roll.clr_code || data.roll.clr_addt_name">({{data.roll.clr_code || data.roll.clr_addt_name}})</span>
                        </b>
                    </td>
                </tr>
                
                <tr>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b>Art.: {{ data.roll.article }}</b>
                    </td>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b>Qty:
                        {{ data.inv_yds ? data.inv_yds + 'yd' : 0 }}{{ data.inv_mtr ? '|' + data.inv_mtr + 'm' : '' }}</b>
                    </td>
                </tr>

                <tr>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b>Order&nbsp;No: {{ data.roll.order_code }}</b>
                    </td>
                    <td class="w-50" style="padding:2px; 5px;">
                        <b>Order&nbsp;Qty: {{ data.roll.order_qty }}</b>
                    </td>
                </tr>
                
                
                <!-- <tr>
                    <td colspan="2" style="text-align:center;">
                        <barcode :value="data.roll_no" tag="svg" :options="{
                            height: 20,
                            width: 1.5,
                            displayValue: true,
                        }"></barcode>
                    </td>
                </tr> -->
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
