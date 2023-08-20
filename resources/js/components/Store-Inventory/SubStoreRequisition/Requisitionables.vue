<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            <!-- <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left">
                        <button type="button" class="btn btn-sm btn-primary hidden-print" data-toggle="tooltip"
                            @click="printFunction()" data-placement="top" title="" data-original-title="Print Report"
                            style="font-size: 14px">
                            <i class="las la-print"></i>
                        </button> -->
                        <!-- <button type="button" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button> -->
                    <!-- </div>
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            ">
                            Sub Store Requisition
                        </h4>
                    </div>
                </div>
            </div> -->
            <div class="report-section-fixed">
                <div class="" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top" style="height: 45px; z-index: 2;">
                                <th scope="col" class="table-customization-flat text-center">SL.</th>
                                <th scope="col" class="table-customization-flat text-center">Item</th>
                                <th scope="col" class="table-customization-flat text-center">UOM</th>
                                <th scope="col" class="table-customization-flat text-center">Unit Consumption</th>
                                <th scope="col" class="table-customization-flat text-center">Extra %</th>
                                <!-- <th scope="col" class="table-customization-flat text-right">Per Unit Price</th> -->
                                <th scope="col" class="table-customization-flat text-center">Req. Qty.</th>
                                <!-- <th scope="col" class="table-customization-flat text-right">Total Cost</th> -->
                                <th scope="col" class="table-customization-flat text-center">Avail. Qty</th>
                                <th scope="col" class="table-customization-flat text-center">Already Issued</th>
                                <th scope="col" class="table-customization-flat text-center">ISSUE</th>
                                <th scope="col" class="table-customization-flat text-center" style="width: 150px;">Issue</th>
                                <!-- <th scope="col" class="table-customization-flat">PO No.</th> -->
                            </tr>

                        </thead>
                        <template v-for="(order, order_code) in $parent.data.requisitionables">

                            <tbody>
                                <tr class="sticky-top" style="top:45px; height: 50px; z-index: 2;">
                                    <th colspan="8" style="background: darkkhaki;">{{ order_code }}</th>
                                    <th rowspan="1" style="background: darkkhaki;" class="text-center">
                                        <div class="form-check" style="z-index: 1; position: relative;">
                                            <input class="form-check-input" style="position: absolute; top: -10px; width: 25px; height: 25px;" type="checkbox" value="" :id="`checkbox_${order_code}`" @change="toggleCheckNestedAll(order_code)">
                                            <label class="form-check-label" :for="`checkbox_${order_code}`">
                                                &nbsp;
                                            </label>
                                        </div>
                                    </th>
                                    <th style="background: darkkhaki;"></th>
                                </tr>
                                <!-- <tr style="top:45px; height: 35px; z-index: 0;">
                                    <th colspan="8" style="background: darkkhaki;">Trims</th>
                                    <th colspan="2" style="background: darkkhaki;"></th>
                                </tr> -->
                                <!-- <template v-for="(cat, cat_name) in order">
                                    <tr class="sticky-top" style="top:45px;height: 35px; z-index: 0;">
                                        <th colspan="9">{{ cat_name }}</th>
                                    </tr> -->
                                    <template v-for="(item, i) in order">
                                        <tr style="height: 42px;" :style='item.checked?"color: #212529;background-color: rgba(0, 0, 0, 0.075);":""'>
                                            <td>{{ i + 1 }}</td>
                                            <td>{{ item.item_name }}</td>
                                            <td class="text-center">{{ item.uom }}</td>
                                            <td class="text-center">{{ item.consumption }}</td>
                                            <td class="text-center">{{ item.extra_percent }}</td>
                                            <!-- <td class="text-right">{{ currencyFormat(item.per_unit_cost) }}</td> -->
                                            <td class="text-center">{{ item.req_qty }}</td>
                                            <!-- <td class="text-right">{{ currencyFormat(item.total_cost) }}</td> -->
                                            <td class="text-center">
                                                <template v-if="$parent.data.requisitionables[order_code][i].checked">
                                                    <span>{{ item.stock }}</span>
                                                </template>
                                                <template v-else>&nbsp;</template>
                                            </td>
                                            <td class="text-center">{{ item.already_issued }}</td>
                                            <td class="text-center">
                                                <div class="form-check" style="z-index: 1; position: relative;">
                                                    <input class="form-check-input" style="position: absolute; top: -6px; width: 25px; height: 25px;" type="checkbox" v-model="$parent.data.requisitionables[order_code][i].checked" :id="`checkbox_${order_code}_${i}`" @change="showIssueField(order_code, i)">
                                                    <label class="form-check-label" :for="`checkbox_${order_code}_${i}`">
                                                        &nbsp;
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <template v-if="item.checked">
                                                    <input type="number" step="1" class="form-control" v-model="$parent.data.requisitionables[order_code][i].new_issue" :disabled="parseInt(item.stock) == 0 || parseInt(item.already_issued) >= parseInt(item.req_qty)">
                                                </template>
                                                <template v-else>&nbsp;</template>
                                                
                                            </td>
                                            <!-- <td>{{ item.po_no }}</td> -->
                                        </tr>
                                    </template>
                                <!-- </template> -->
                            </tbody>
                        </template>
                    </table>
                    <div class="row">
                        <div class="col">
                            <div class="form-group text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-outline-danger"
                                >
                                    Cancel
                                </button>
                                <button type="button" class="btn btn-outline-success" @click="$emit('save')"><i class="fa fa-save"></i>Save</button>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
        <!-- details modal -->
       
    </div>
</template>

<script>

export default {
    name: "Requisitionables",
    data() {
        return {
            //
        };
    },
    props: ["data"],
    mounted() { },
    methods: {
        toggleCheckNestedAll(a)
        {
            let checked = !this.$parent.data.requisitionables[a][0].checked;
            this.$parent.data.requisitionables[a] = this.$parent.data.requisitionables[a].map(item => {
                item.checked = checked;

                return item;
            });
        },

        showIssueField(a, b) {
            // console.log(this.$parent.data.requisitionables[a][b].checked,a);
            this.$parent.data.requisitionables[a][b].checked = !this.$parent.data.requisitionables[a][b].checked;
            this.$parent.data.requisitionables[a][b].checked != this.$parent.data.requisitionables[a][b].checked 
        },
    },
};
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

table.table-head th {
    position: static !important;
}
.table-customization-flat {
    color: #fff;
    background: #089bab;
}
</style>
