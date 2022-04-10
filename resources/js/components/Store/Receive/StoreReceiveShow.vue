<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">
                <div class="panel-body">
                    <div id="printExcell">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div
                                                class="panel-heading"
                                                style="
                                                    border: 1px solid #d9d9d9;
                                                    border-radius: 5px;
                                                "
                                            >
                                                <h4 class="text-center">
                                                    Store Receive Information
                                                </h4>
                                                <div class="float-right"
                                                    style="
                                                        margin-top: -24px !important;
                                                    "
                                                >
                                                    <!-- <a type="button"
                                                        class="btn btn-xs btn-primary text-white article-update"
                                                        ><i class="ace-icon fa fa-print bigger-120"
                                                        ></i
                                                    ></a> -->
                                                    <button type="button" class="btn btn-xs btn-primary hidden-print"
                                                    onclick="printDiv('printExcell')" data-toggle="tooltip"
                                                    data-placement="top" title=""
                                                    data-original-title="Print Invoice" style="font-size: 14px;"><i
                                                    class="las la-print"></i></button>
                                                    <button type="button" class="btn btn-xs btn-success hidden-print"
                                                    onclick="printDiv('printBarcode')" data-toggle="tooltip"
                                                    data-placement="top" title=""
                                                    data-original-title="Print Barcode" style="font-size: 14px;"><i
                                                    class="las la-print"></i></button>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br />

                                <div class="row">
                                    <div class="col-md-12">
                                        <div
                                            class=""
                                            style="
                                                border: 1px solid #d9d9d9;
                                                border-radius: 5px;
                                            "
                                        >
                                            <table
                                                class="table custom-font-table"
                                                width="50%"
                                                cellpadding="0"
                                                cellspacing="0"
                                                border="0"
                                            >
                                                <tr>
                                                    <th>Challan No</th>
                                                    <td>
                                                        {{ tableData.challan_no }}
                                                    </td>
                                                    <th>GRN NO</th>
                                                    <td>{{ tableData.grn_no }}</td>
                                                    <th>Invoice No</th>
                                                    <td>
                                                        {{ tableData.invoice_no }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Unit</th>
                                                    <td>
                                                        {{ tableData.unit_name }}
                                                    </td>
                                                    <th>Supplier</th>
                                                    <td>
                                                        {{
                                                            tableData.supplier_name
                                                        }}
                                                    </td>
                                                    <th>Invoice Date</th>
                                                    <td>
                                                        {{ tableData.invoice_date }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- end col-md-9 -->
                                </div>
                            </div>
                            <!-- end row -->
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Basic Information -->
                                <div class="panel panel-default printArea">
                                    <div class="panel-collapse" style="">
                                        <div class="table-responsive">
                                            <div
                                                id="printReport"
                                                style="
                                                    border-radius: 5px;
                                                    width: 100%;
                                                "
                                            >
                                                <table
                                                    class="custom-font-table table table-bordered"
                                                >
                                                    <thead>
                                                        <tr>
                                                            <th>SL No</th>
                                                            <th>Item</th>
                                                            <th>Rack Name</th>
                                                            <th>UOM</th>
                                                            <th>Quantity</th>
                                                            <th>Price</th>
                                                            <th>Value</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-if="table_length < 1">
                                                            <td colspan="7">
                                                                <h4
                                                                    class="text-center"
                                                                >
                                                                    No Data Found
                                                                </h4>
                                                            </td>
                                                        </tr>
                                                        <tr
                                                            v-for="(
                                                                data, k
                                                            ) in items"
                                                            :key="k"
                                                            v-else
                                                        >
                                                            <td>
                                                                {{
                                                                    items.indexOf(
                                                                        data
                                                                    ) + 1
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{ data.item_name }}
                                                            </td>
                                                            <td>
                                                                {{ data.rack_name }}
                                                            </td>
                                                            <td>
                                                                {{ data.uom_name }}
                                                            </td>
                                                            <td>{{ data.qty }}</td>
                                                            <td>
                                                                {{ data.price }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    data.qty *
                                                                    data.price
                                                                }}
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td
                                                                class="text-right"
                                                                colspan="6"
                                                            >
                                                                Total
                                                            </td>
                                                            <td>
                                                                {{
                                                                    this.fields
                                                                        .total
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                    </div>
                                </div>

                                <!-- Advance Information -->
                            </div>
                            <!-- END col md 12 -->
                        </div>
                    </div>
                    
                    <!-- end row -->

                    <div v-if="fields.isHidden" id="printBarcode" class="row" style="display:none">
                        <div class="col-md-12">
                            <!-- Basic Information -->
                            <div class="panel panel-default printArea">
                                <div class="panel-collapse" style="">
                                    <div  class="table-responsive">
                                        <div
                                            
                                            style="
                                                border-radius: 5px;
                                                width: 100%;
                                            "
                                        >
                                            <table
                                                class="custom-font-table table table-bordered"
                                            >
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <barcode v-for="(data, k) in items" :key="k" :value="data.item_code" tag="svg" 
                                                            ></barcode>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- /.col -->
                                    </div>
                                </div>
                            </div>

                            <!-- Advance Information -->
                        </div>
                        <!-- END col md 12 -->
                    </div>
                    <!-- end row -->
                </div>
                <!-- panel body  -->
            </div>
            <!-- panel  -->
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "StoreReceiveShow",
    data() {
        return {
            fields: {
                total: 0,
                isHidden: true,
            },
            table_length: "",
            tableData: "",
        };
    },
    props: ["dbdata"],
    mounted() {
        // console.log(this.dbdata);
    },
    created() {
        this.tableData = this.dbdata;
        this.table_length = this.tableData.details.length;
        this.items = this.tableData.details;
        let total = 0;
        $.each(this.items, function (index, val) {
            if (val.value !== "") {
                total += val.qty * val.price;
            }
        });

        this.fields.total = total;
    },
    computed: {},
    methods: {
        printBarcode() {
            let prtContent = document.getElementById("printBarcode");
        },
    },
};
</script>

<style >

</style>
