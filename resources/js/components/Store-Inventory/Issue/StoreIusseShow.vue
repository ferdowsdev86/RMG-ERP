<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <button type="button"
                                class="btn btn-sm btn-primary hidden-print float-right"
                                @click="printFunction('printArea')"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px;">
                                <i class="las la-print"></i>
                            </button>
                            &nbsp; &nbsp;
                            <a class="btn btn-sm btn-success hidden-print"  v-if="parseInt(tableData.type) !== 2"
                                @click="onClickShowRoll()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Roll Details"
                                style="font-size: 14px;">
                                <i class="las la-file-invoice"></i>
                            </a>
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
                                <div class="col-4">
                                    <p><b>BUYER NAME :</b>&nbsp;{{tableData.buyer_name}}</p>
                                    <p><b>PO/STYLE : </b> &nbsp;{{tableData.style_no}}</p>
                                    <p><b>ORDER NO : </b> &nbsp;{{tableData.order_no}}</p>
                                    <p v-if="tableData.order_no != tableData.order_ref_no"><b>Ref ORDER NO : </b>&nbsp; {{tableData.order_ref_no}}</p>
                                    <p></p>
                                </div>
                                <div class="col-5 text-center">
                                    <h4><b>Requisition for: {{ tableData.requisition_category }}, {{ tableData.item_name }}</b></h4>
                                    <h4><b>Issue Floor: {{ tableData.floor_name || null }}</b></h4>
                                    <h4><b>Issue Line: {{ tableData.line_name || null }}</b></h4>
                                </div>
                                <div class="col-3 text-right">
                                    <p><b>ISSUE NO. :</b> &nbsp; {{ tableData.issue_no }}</p>
                                    <p><b>DATE OF ISSUE :</b> &nbsp; {{ tableData.issue_date }}</p>
                                    <p><b>REQ#NO :</b> &nbsp;{{tableData.requisition.requisition_no}}</p>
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
                                                <th class="text-center" :style="dbdata.requisition_item == 'Fabric'?'width: 7%':'width: 17%'">
                                                   Description
                                                </th>

                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Shrinkage
                                                </th>
                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Width
                                                </th>
                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Shade
                                                </th>
                                                <th class="text-center"  style="width: 7% !important;">
                                                    Order Qty
                                                </th>
                                                <th v-if="tableData.type== 1" class="text-center" style="width: 7% !important;">
                                                    Act Con
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Req.Qty
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Issue Inventory
                                                </th>
                                                <!-- <th class="text-center" style="width: 7% !important;">
                                                    Issue Stock
                                                </th> -->
                                                <th class="text-center" style="width: 7% !important;">
                                                    Issue Booking
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Balance Inventory
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Balance Stock
                                                </th>
                                                <th class="text-center" style="width: 7% !important;">
                                                    Balance Booking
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
                                                <!-- <th v-if="tableData.type== 2" class="text-center" style="width: 7% !important;">
                                                    Tape Color
                                                </th>
                                                <th v-if="tableData.type== 2" class="text-center" style="width: 7% !important;">
                                                    Measurement Size
                                                </th> -->
                                                <!-- <th class="text-center" style="width: 7% !important;">
                                                    Remarks
                                                </th> -->
                                                <th v-if="tableData.type== 2" class="text-center" style="width: 7% !important;">
                                                    Ref Order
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
                                                <td v-if="tableData.type== 1" class="text-center">
                                                    {{ data.shade == null?'-':data.shade }}
                                                </td>
                                                <td class="text-center" >
                                                    {{ data.order_qty }}
                                                </td>
                                                <td v-if="tableData.type== 1" class="text-center">
                                                 {{ data.approved_consumption }}
                                                </td>
                                                <td class="text-center">
                                                    {{ data.issue_req_qty}}
                                                    <span v-if="dbdata.requisition_item == 'Fabric'">
                                                        <span v-if="tableData.requisition.requisition_type == 4 || tableData.requisition.requisition_type == 3">
                                                            Roll
                                                        </span>
                                                        <span v-else>Yds</span>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    {{data.total_qty}}
                                                    <span v-if="dbdata.requisition_item == 'Fabric'">
                                                        <span v-if="tableData.requisition.requisition_type == 4 || tableData.requisition.requisition_type == 3">
                                                            Roll
                                                        </span>
                                                        <span v-else>Yds</span>
                                                    </span>
                                                </td>
                                                <!-- <td class="text-center">
                                                    {{data.stock}}
                                                    <span v-if="tableData.requisition.item_type == 1">
                                                        Yds
                                                    </span>
                                                </td> -->
                                                <td class="text-center">
                                                    {{data.booking_qty||0}}
                                                    <span v-if="tableData.requisition.item_type == 1">
                                                        Yds
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    {{data.balance_qty}}
                                                    <span v-if="tableData.requisition.item_type == 1">
                                                        Yds
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    {{data.balance_stock}}
                                                    <span v-if="tableData.requisition.item_type == 1">
                                                        Yds
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    {{data.balance_booking||0}}
                                                    <span v-if="tableData.requisition.item_type == 1">
                                                        Yds
                                                    </span>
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
                                                <!-- <td class="text-center" v-if="tableData.type== 2">{{ data.tape_color}}</td>
                                                <td class="text-center" v-if="tableData.type== 2">{{ data.size_length}}</td> -->
                                                <!-- <td class="text-center">{{data.remarks}}</td> -->
                                                <td class="text-center" v-if="tableData.type== 2">{{ data.ref_order }}</td>

                                            </tr>
                                            <tr v-if="table_length > 1">
                                                <td v-if="dbdata.requisition_item == 'Fabric'" colspan="7" class="text-center"><b>Total</b></td>
                                                <td v-else colspan="4" class="text-center"><b>Total</b></td>
                                                <td class="text-center"><b>{{ items.reduce((total,{issue_req_qty}) => parseFloat(total)+parseFloat(issue_req_qty||0),0) }}</b></td>
                                                <td class="text-center"><b>{{ items.reduce((total,{qty}) => parseFloat(parseFloat(total)+parseFloat(qty||0)).toFixed(2),0) }}</b></td>
                                                <!-- <td class="text-center"><b>{{ items.reduce((total,{stock}) => parseFloat(total)+parseFloat(stock||0),0) }}</b></td> -->
                                                <td class="text-center"><b>{{ items.reduce((total,{booking_qty}) => parseFloat(total)+parseFloat(booking_qty||0),0) }}</b></td>
                                                <td class="text-center"><b>{{ items.reduce((total,{balance_qty}) => parseFloat(total)+parseFloat(balance_qty||0),0) }}</b></td>
                                                <td class="text-center"><b>{{ items.reduce((total,{balance_stock}) => parseFloat(total)+parseFloat(balance_stock||0),0) }}</b></td>
                                                <td class="text-center"><b>{{ items.reduce((total,{balance_booking}) => parseFloat(total)+parseFloat(balance_booking||0),0) }}</b></td>
                                                <!-- <td  v-if="tableData.type== 1" class="text-center"></td> -->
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
                                                <div class="border-bottom">
                                                    {{ tableData.req_created_by }}
                                                </div>
                                                <br />
                                                <b v-if="dbdata.requisition_item == 'Fabric'">Cutting In Charge</b>
                                                <b v-else>Prepared By</b>
                                            </div>

                                            <div class="col text-center">
                                                <div class="border-bottom">
                                                    {{ tableData.approve_by }}
                                                </div>
                                                <br />

                                                <b>Approved By</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom">
                                                    {{ tableData.receive_by }}
                                                </div>
                                                <br />

                                                <b>Received By</b>
                                            </div>
                                            <div class="col text-center">
                                                <div class="border-bottom">
                                                    {{ tableData.issued_by }}
                                                </div>
                                                <br />

                                                <b>Issued By</b>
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
        <!--  -->
        <div class="modal fade apps-modal apps-data-modal" id="sizeQtyModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;left:5%;width: 55%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center">
                         Roll Info
                        <a class="btn btn-sm btn-outline-primary" @click="printFunction('roll-details-data')"><i class="las la-print"></i></a>
                        <a target="_blank" class="btn btn-sm btn-danger ml-3" :href="pdfUrl(dbdata.id)"><i
                    class="fa fa-file-pdf-o text-white"></i></a>
                        </h4>
                        <hr>
                        <div class="item_section row" id="roll-details-data">
                            <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                    <thead>
                                        <tr>
                                            <th>Roll</th>
                                            <th>Sup Roll</th>
                                            <th>Shrinkage</th>
                                            <th>Width</th>
                                            <th>Shade</th>
                                            <th>Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="roll in dbdata.roll_data">
                                            <td>{{ roll.roll??roll.roll_no }}</td>
                                            <td>{{ dbdata.roll_wise_sup_roll[roll.roll]??roll.sup_roll_no }}</td>
                                            <td>{{ roll.shrinkage_group }}</td>
                                            <td>{{ roll.fab_width }}</td>
                                            <td>{{ roll.shade }}</td>
                                            <td>{{ roll.qty }}</td>
                                        </tr>
                                        <tr v-if="dbdata.roll_data.length === 0">
                                            <td colspan="6" class="text-center">No roll found!</td>
                                        </tr>
                                        <tr v-else>
                                            <td class="text-center" colspan="2">Total Rolls</td>
                                            <td class="text-center">{{ dbdata.total_rolls }}</td>
                                            <td colspan="2" class="text-center">Total Yds</td>
                                            <td>{{ parseFloat(dbdata.total_qty).toFixed(2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    import { parseInt } from "lodash";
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
            pdfUrl(id) {
                return `/store_inventory/issue-list-details-pdf-download/${id}`;
            },
            currentDate() {
                const current = new Date();
                const date = `${current.getDate()}-${current.getMonth() + 1}-${current.getFullYear()}`;
                return date;
            },
            printFunction(printArea) {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/store_inventory/requisitionview.css"],
                });

                print.render(document.getElementById(printArea));
            },
            onClickShowRoll(){
                $('#sizeQtyModal').modal('show');
            }
        },
    };
</script>
