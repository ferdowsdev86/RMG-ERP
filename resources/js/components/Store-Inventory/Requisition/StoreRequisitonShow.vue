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

                            <a target="_blank" class="btn btn-sm btn-danger ml-3" :href="`/store_inventory/requisition/requisition-operation-slip-download/${dbdata.id}`"><i class="fa fa-file-pdf-o text-white"></i></a>
                        </div>
                    </div>
                    <div class="row" id="printArea">
                        <div class="container-fluid">
                            <div class="row mb-2">
                                <div class="col text-center">
                                    <h3>{{tableData.unit_name}}</h3>
                                    <p>{{tableData.unit_address}}</p>
                                </div>
                            </div>

                            <div class="row mb-1" style="background-color: #eeeeee; border-radius: 5px; padding:7px;">
                                <div class="col-4">
                                    <p><b>Buyer Name :</b>&nbsp;{{tableData.buyer_name}}</p>
                                    <p><b>STYLE : </b> &nbsp;{{tableData.style_no}}</p>
                                    <p><b>ORDER : </b>&nbsp; {{tableData.order_code}}</p>
                                    <p v-if="tableData.ref_order_code != ''"><b>Ref. ORDER : </b>&nbsp; {{tableData.ref_order_code}}</p>
                                    <p></p>
                                </div>
                                <div class="col-5 text-center">
                                    <h4><b>Requisition for: {{ tableData.requisition_category }}, {{ tableData.requisition_item }}</b></h4>
                                </div>
                                <div class="col-3 text-right">
                                    <p><b>Date of Issue :</b> &nbsp; {{ dbdata.issue_date }}</p>
                                    <p><b>REQ#NO :</b> &nbsp;{{tableData.requisition_no}}</p>
                                    <p><b>DATE :</b> &nbsp;{{currentDate()}}</p>
                                </div>
                            </div>

                            <div class="row mobile-view" style="display: none;">
                                <div class="col">
                                    <!-- <div class="table-responsive" > -->
                                    <table class="table table-bordered" style="width: 100%; display: table;">
                                        <thead class="table-head">
                                            <tr>
                                                <th class="text-50 text-center">
                                                    Item
                                                </th>
                                                <th class="text-50 text-center">
                                                    Machine
                                                </th>
                                                <th class="text-50 text-center" style="width: 30px;">
                                                    Quantity
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody class="text-50 text-secondary-d3">
                                            <tr></tr>
                                            <tr v-if="table_length < 1">
                                                <td colspan="7">
                                                    <h4 class="text-center">
                                                        No Data Found
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr v-for="(data, k) in items" :key="k" v-else>
                                                <td>
                                                    {{ data.item_name }}
                                                </td>
                                                <td>
                                                    {{ data.machine_name }}
                                                </td>

                                                <td>
                                                    {{ data.qty }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row web-view ">
                                <div class="col-12" style="padding:0px; margin:0px;">
                                    <!-- <div class="table-responsive" > -->
                                    <table class="table table-bordered table-responsive" style="width:100%;">
                                        <thead class="table-head">
                                            <tr>
                                                <th class="text-center" style="width: 5% !important;">
                                                    SL&nbsp;No
                                                </th>
                                                <!-- <th class="text-center" style="width: 7% !important;">
                                                    Item
                                                </th> -->
                                                <th class="text-center" style="width: 15% !important;">
                                                   Item Description
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Article
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Order Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Require Garment
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Require Qty
                                                </th>
                                                <!-- <th class="text-center" style="width: 7% !important;">
                                                    Issue Qty
                                                </th> -->
                                                <th class="text-center" style="width: 7% !important;">
                                                    Balance Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Approved Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Total issued
                                                </th>
                                                <!-- <th v-if="tableData.item_type== 1" class="text-center" style="width: 7% !important;">
                                                    Roll Qty
                                                </th> -->
                                                <th v-if="tableData.item_type== 1" class="text-center" style="width: 7% !important;">
                                                    Shrinkage
                                                </th>
                                                
                                                <th v-if="tableData.item_type== 1" class="text-center" style="width: 7% !important;">
                                                    Width
                                                </th>
                                                <th v-if="tableData.item_type== 1" class="text-center" style="width: 7% !important;">
                                                    Shade
                                                </th>
                                                <th class="text-center" v-if="tableData.item_type== 1" style="width: 7% !important;">
                                                    Booking consumption
                                                </th>
                                                <th class="text-center" v-if="tableData.item_type== 1" style="width: 7% !important;">
                                                    Approved Consumption
                                                </th>
                                                <th class="text-center" v-if="tableData.item_type== 1" style="width: 7% !important;">
                                                    Cutting Percentage
                                                </th>
                                                <!-- <th class="text-center" style="width: 7% !important;">
                                                    Remarks
                                                </th> -->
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
                                                <!-- <td class="text-center">
                                                    {{ data.item_name }}
                                                </td> -->

                                                <td class="text-center">
                                                    {{ data.description }}
                                                </td>
                                                <td class="text-center">{{ data.art_name }}</td>
                                                <td class="text-center">
                                                    {{ data.garment_qty}}
                                                </td>
                                                <td class="text-center">{{ data.require_garment }}</td>
                                                <td class="text-center">
                                                    {{data.total_require_qty}}
                                                </td>
                                                <!-- <td class="text-center">
                                                    {{data.total_issue_qty}}
                                                </td> -->
                                                <td class="text-center">
                                                    {{data.available_qty}}
                                                </td>

                                                <td class="text-center">
                                                    {{ data.qty }}
                                                </td>
                                                
                                                <td class="text-center">{{ data.issue_qty }}</td>
                                                <!-- <td class="text-center"></td> -->
                                                <td class="text-center" v-if="tableData.item_type== 1">{{ data.shrinkage }}</td>
                                                
                                                <td class="text-center" v-if="tableData.item_type== 1">{{ data.width }}</td>
                                                <td class="text-center" v-if="tableData.item_type== 1">{{ data.shade }}</td>
                                                <td class="text-center" v-if="tableData.item_type== 1"> {{ data.unit_consumption }}</td>
                                                <td class="text-center" v-if="tableData.item_type== 1"> {{ data.approved_consumption}}</td>
                                                <td class="text-center" v-if="tableData.item_type== 1"> {{ data.cutting_percentage}}</td>
                                               
                                                <!-- <td class="text-center "></td> -->
                                                
                                            </tr>
                                            <tr v-if="table_length > 1">
                                                <td colspan="5" class="text-center"><b>Total</b></td>
                                                <td class="text-center"><b>{{ dbdata.total_require_qty }}</b></td>
                                                <td></td>
                                                <td class="text-center"><b>{{ dbdata.total_approved_qty }}</b></td>
                                                <td class="text-center"><b>{{ dbdata.total_issue_qty }}</b></td>
                                                <td colspan="6" class="text-center"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-if="tableData.remarks != ''" class="col-12">
                                    <h5 class="fwb">Remarks: {{ tableData.remarks }}</h5>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="print-bottom-part1">
                                        <div class="row mt-5 d-flex justify-content-between">
                                            <!-- <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Receive&nbsp;By</b>
                                            </div> -->

                                            <div class="col text-center">
                                                <div class="border-bottom" style="min-height: 22.59px;">{{ dbdata.created_by && dbdata.created_by.name ? dbdata.created_by.name : '' }}</div>
                                                <br />
                                                <b>Cutting In Charge</b>
                                            </div>

                                            <div class="col text-center">
                                                <div class="border-bottom" style="min-height: 22.59px;">{{ dbdata.approve_by && dbdata.approve_by.name ? dbdata.approve_by.name : '' }}</div>
                                                <br />

                                                <b>Approved By</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom" style="min-height: 22.59px;">{{ dbdata.received_by }}</div>
                                                <br />

                                                <b>Received By</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom" style="min-height: 22.59px;">{{ dbdata.issued_by }}</div>
                                                <br />

                                                <b>Issued By</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom" style="min-height: 22.59px;"></div>
                                                <br />

                                                <b>Store Manager</b>
                                            </div>
                                            <!-- <div class="col text-center">
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Merchandiser</b>
                                            </div> -->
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
        name: "StoreRequisitionShow",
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
