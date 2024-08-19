<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print float-right"
                                @click="printFunction()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px;"
                            >
                                <i class="las la-print"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row" id="printArea">
                        <div class="container-fluid ">
                            <div class="row mb-2">
                                <div class="col text-center">
                                    <h3>{{tableData.unit_name}}</h3>
                                    <p>{{tableData.unit_address}}</p>
                                </div>
                            </div>

                            <div class="row mb-1" style="background-color: #eeeeee; border-radius: 5px;">
                                <div class="col-9">
                                    <p><b>BUYER NAME :</b>&nbsp;{{tableData.buyer_name}}</p>
                                    <p><b>PO/STYLE : </b> &nbsp;{{tableData.style_no}}</p>
                                    <p><b>ORDER NO : </b> &nbsp;{{tableData.order_no}}</p>
                                    <!-- <p><b>PO. NO : </b>&nbsp; {{tableData.po_no}}</p> -->
                                    <p></p>
                                </div>
                                <div class="col-3 text-right">
                                    <p><b>ISSUE NO. :</b> &nbsp; {{ tableData.issue_no }}</p>
                                    <p><b>DATE OF ISSUE :</b> &nbsp; {{ tableData.issue_date }}</p>
                                    <p><b>REQ#NO :</b> &nbsp;{{tableData.requisition[0].requisition_no}}</p>
                                    <!-- <p><b>DATE :</b> &nbsp;{{currentDate()}}</p> -->
                                </div>
                            </div>
                          

                            <div class="row web-view ">
                                <div class="col" style="padding:0px; margin:0px;">
                                    <!-- <div class="table-responsive" > -->
                                    <table class="table table-bordered" style="width:100%;">
                                        <thead class="table-head">
                                            <tr>
                                                <th class="text-center" style="width: 5% !important;">
                                                    SL&nbsp;No
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                   Description
                                                </th>

                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Shrinkage
                                                </th>
                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Width
                                                </th>
                                                <th class="text-center"  style="width: 7% !important;">
                                                    Order Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Act Con
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Req.Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Issue Inventory
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Issue Stock
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Balance Inventory
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Balance Stock
                                                </th>
                                                <!-- <th class="text-center" style="width: 7% !important;">
                                                    Balance Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Today Req
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Today Issue
                                                </th> -->
                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Roll Qty
                                                </th>
                                                <!-- <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Shade
                                                </th> -->
                                                <th v-if="tableData.type== 2" class="text-center" style="width: 7% !important;">
                                                    Tape Color
                                                </th>
                                                <th v-if="tableData.type== 2" class="text-center" style="width: 7% !important;">
                                                    Measurement Size
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Remarks
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody >
                                            
                                            <tr v-if="table_length < 1">
                                                <td colspan="13">
                                                    <h4 class="text-center">
                                                        No Data Found
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr v-for="(data, k) in items" :key="k" v-else>
                                                <td class="text-center">
                                                    {{ items.indexOf(data) + 1 }}
                                                </td>
                                                <td class="text-center">
                                                    {{ data.item_name }}
                                                    <br>
                                                    {{ data.description }}
                                                </td>

                                                <td v-if="tableData.type== 1" class="text-center">
                                                    {{ data.shrinkage }}
                                                </td>
                                                <td v-if="tableData.type== 1" class="text-center">
                                                    {{ data.width }}
                                                </td>
                                                <td class="text-center" >
                                                    {{ data.order_qty}}
                                                </td>
                                                <td class="text-center">
                                                 {{ data.approved_consumption }}
                                                </td>
                                                <td class="text-center">
                                                    {{ data.issue_req_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.stock}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.balance_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.balance_stock}}
                                                </td>
                                                <!-- <td class="text-center">
                                                    {{data.available_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.total_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{ data.today_issue }}
                                                </td> -->
                                                <td class="text-center" v-if="tableData.type== 1">{{ data.roll_qty }}</td>
                                                <!-- <td class="text-center" v-if="tableData.type== 1">{{data.shade_name}}</td> -->
                                                <td class="text-center" v-if="tableData.type== 2">{{ data.tape_color}}</td>
                                                <td class="text-center" v-if="tableData.type== 2">{{ data.size_length}}</td>
                                                <td class="text-center">{{data.remarks}}</td>
                                             
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="print-bottom-part">
                                        <div class="row mt-5 d-flex justify-content-between">
                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Receive&nbsp;By</b>
                                            </div>

                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />
                                                <b>Cutting In Charge</b>
                                            </div>

                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Cutting Manager</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Fab Ins Team</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Store in Charge</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Store Manager</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Merchandiser</b>
                                            </div>
                                        </div>
                                        <div style="border-top: 3px solid black;" class="mt-5 print_footer_address">
                                            <div class="row mt-1">
                                                <!-- <div
                                                    class="col-6"
                                                    style="
                                                        border-right: 3px solid
                                                            black;
                                                    "
                                                >
                                                    {{ tableData.unit_address }}
                                                    <br />
                                                    Phone:
                                                    {{
                                                        tableData.unit_telephone
                                                    }}
                                                </div> -->
                                                <!-- <div class="col-6">
                                                    Corporate Office: Plot:
                                                    1358, Road: 50 (Old), 9
                                                    (New)
                                                    <br />
                                                    Avenue: 11, DOHS, Mirpur-12,
                                                    Dhaka-1216
                                                    <br />
                                                    Website: www.mbm.group
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- panel body  -->
            </div>
            <!-- panel  -->
        </div>
    </div>
    <!-- /.page-content -->
</template>
<style>
    .unit-logo {
        height: 60px;
    }
    .print_footer_address {
        display: none;
    }
</style>
<script>
    import SimplePrint from "simple-print";
    export default {
        name: "StoreInventoryRequisitionShow",
        data() {
            return {
                fields: {
                    total: 0,
                },
                table_length: "",
                tableData: "",
                items: [],
                request_send_from: "",
            };
        },
        props: ["dbdata"],

        mounted() {
            console.log(this.request_send_from);
            // console.log(this.dbdata);
        },

        created() {
            const queryString = window.location.search;
            const urlParams = new URLSearchParams(queryString);
            this.request_send_from = urlParams.get("send");

            this.tableData = this.dbdata;
            this.table_length = this.tableData.details.length;
            this.items = this.tableData.details;
            // calculate total
            let total = 0;

            this.fields.total = total;
        },
        computed: {},
        methods: {
            currentDate() {
                const current = new Date();
                const date = `${current.getDate()}-${current.getMonth() + 1}-${current.getFullYear()}`;
                return date;
            },
            printFunction() {
                var base_url = window.location.origin;
                console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/store_inventory/requisitionview.css"],
                });

                print.render(document.getElementById("printArea"));
            },
        },
    };
</script>
