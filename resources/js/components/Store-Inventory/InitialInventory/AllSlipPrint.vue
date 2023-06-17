<template>
    <div id="printArea2">
        <template v-for="(item, item_index) in data">
            <template v-for="(roll, i) in item.rolls">
                <div class="isseueslip" style=" width: 76.2mm;position: relative; top: 0%;
                left: 50%;
                transform: translate(-50%, 50%);">
                    <table class="table table-bordered" style="width:76.2mm; ">
                        <tr>
                            <td colspan="2" class="text-center"> {{ gate_in_data.hr_unit_short_name }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-left">
                                Supplier:<br>
                                {{ gate_in_data.sup_name }}
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                Invoice&nbsp;NO: <br>
                                {{ gate_in_data.inv_no }}
                            </td>
                            <td class="w-50">
                                Package&nbsp;QTY: <br>
                                {{ gate_in_data.package }}
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                Factory&nbsp;Roll: <br>
                                {{ roll.roll_no }}
                            </td>
                            <td class="w-50">
                                Supplier&nbsp;Roll: <br>
                                {{ roll.sup_roll_no }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-left">
                                Style/Color:<br>
                                {{ roll.stl_no }}/{{ item.color.reference_clr_name ? item.color.reference_clr_name : '' +
                                    item.color.clr_name ? item.color.clr_name : '' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                Order&nbsp;No: <br>
                                {{ roll.order_code }}
                            </td>
                            <td class="w-50">
                                Order&nbsp;QTY: <br>
                                {{ roll.order_qty }}
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                Actual&nbsp;Width: <br>
                                {{ roll.act_width }}
                            </td>
                            <td class="w-50">
                                Article: <br>
                                {{ item.color.article_name }}
                            </td>
                        </tr>
                        <tr>
                            <td class="w-50">
                                LOT&nbsp;NO: <br>
                                {{ roll.lot_no }}
                            </td>
                            <td class="w-50">
                                Roll&nbsp;QTY: <br>
                                {{ roll.inv_yds }}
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
                <div style="break-after:page"></div>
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
    props: ["data", "gate_in_data"],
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
    created() { },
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
