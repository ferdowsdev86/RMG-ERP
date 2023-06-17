<template>
    <div class="isseueslip" id="printArea" style="width: 72mm;position: relative;">
        <div class="text-center"style="position: absolute;margin:5px; margin-top:20px;">
            <table class="table table-bordered" style="width:72mm; border:1px solid #000">
                <tr>
                    <td colspan="2" class="text-center"> <b style="font-size:14px;">{{ data.gate_in_data.hr_unit_short_name }} </b></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-left">
                        <b>Supplier: {{ data.gate_in_data.sup_name }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Invoice&nbsp;NO: <br>
                        {{ data.gate_in_data.inv_no }}</b>
                    </td>
                    <td class="w-50">
                        <b>Package&nbsp;QTY: <br>
                        {{ data.gate_in_data.package }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Factory&nbsp;Roll:
                        {{ data.roll_no }}</b>
                    </td>
                    <td class="w-50">
                        <b>Supplier&nbsp;Roll:
                        {{ data.sup_roll_no }}</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="text-left">
                        <b>Style/Color: {{ data.roll.stl_no }}/{{ data.color }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Order&nbsp;No: 
                        {{ data.roll.order_code }}</b>
                    </td>
                    <td class="w-50">
                        <b>Order&nbsp;QTY: 
                        {{ data.roll.order_qty }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>Actual&nbsp;Width: 
                        {{ data.roll.act_width }}</b>
                    </td>
                    <td class="w-50">
                        <b>Article: 
                        {{ data.article }}</b>
                    </td>
                </tr>
                <tr>
                    <td class="w-50">
                        <b>LOT NO: 
                        {{ data.roll.lot_no }}</b>
                    </td>
                    <td class="w-50">
                        <b>Roll QTY: 
                        {{ data.roll.inv_yds }} </b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <barcode :value="data.roll_no" tag="svg" :options="{
                            height: 25,
                            width: 1.5,
                            displayValue: true,
                        }"></barcode>
                    </td>
                </tr>
            </table>




            <!-- <barcode :value="data.roll_no" tag="svg" :options="{
                height: 25,
                width: 1.2,
                displayValue: true,
            }"></barcode>
            <p style="font-size:10px;text-align: center;">{{ data.roll_no }}</p> -->
            <!-- <table class="table table-bordered" style="widht:36mm">
                <tr>
                    <td>S. R.: {{ data.sup_roll_no }}</td>
                    <td>Yds: {{ data.inv_yds }}</td>
                </tr> -->
                <!-- <tr>
                    <td colspan="2">Pack: {{ data.inv_yds }}</td>
                </tr>
                <tr>
                    <td colspan="2">Art: {{ data.inv_yds }}</td>
                </tr> -->
            <!-- </table> -->
            <!-- <small style="font-size:10px;">S. R.: {{ data.sup_roll_no }},</small>
            <small style="font-size:10px;">Yds: {{ data.inv_yds }}</small>
            <p>Package: 123</p>
            <p>Art: 123</p> -->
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
