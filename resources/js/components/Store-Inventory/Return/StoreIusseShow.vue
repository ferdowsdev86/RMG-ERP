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
                        <div class="container ">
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
                                </div>
                                <div class="col-3 text-right">
                                    <p><b>RETURN NO :</b> &nbsp; {{ tableData.issue_no }}</p>
                                    <p><b>DATE OF ISSUE :</b> &nbsp; {{ tableData.issue_date }}</p>
                                    <p><b>DATE :</b> &nbsp;{{currentDate()}}</p>
                                </div>
                            </div>
                          

                            <div class="row web-view ">
                                <div class="col" style="padding:0px; margin:0px;">
                                    <!-- <div class="table-responsive" > -->
                                    <table class="table table-bordered" style="width:100%;">
                                        <thead class="table-head">
                                            <tr>
                                                <th rowspan="2" class="vertical-align text-center">SL&nbsp;No </th>
                                                <th rowspan="2" class="vertical-align text-center">Description</th>
                                                <th colspan="3" class="vertical-align text-center">Return</th>
                                                <th colspan="3" class="vertical-align text-center">Balance</th>
                                                <th rowspan="2" class="vertical-align text-center">Remarks</th>
                                            </tr>
                                            <tr>
                                                <th class="vertical-align text-center">Inventory</th>
                                                <th class="vertical-align text-center">Stock</th>
                                                <th class="vertical-align text-center">LeftOver</th>
                                                <th class="vertical-align text-center">Inventory</th>
                                                <th class="vertical-align text-center">Stock</th>
                                                <th class="vertical-align text-center">LeftOver</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr v-for="(data, k) in items" :key="k">
                                                <td class="text-center">
                                                    {{ items.indexOf(data) + 1 }}
                                                </td>
                                                <td class="text-center">
                                                    {{ data.item_name }}
                                                    <br>
                                                    {{ data.description }}
                                                </td>
                                                
                                                <td class="text-center">
                                                    {{ data.inventory_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{ data.stock_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.leftover_qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{data.total_inventory }}
                                                </td>
                                                <td class="text-center">
                                                    {{data.total_stock }}
                                                </td>
                                                <td class="text-center">
                                                    {{data.total_leftover }}
                                                </td>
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
                                                {{ dbdata?.created_by?.name??''}}
                                                <br />

                                                {{ dbdata?.created_by?.designation_name??''}}
                                                -
                                                <span>
                                                    {{ dbdata?.created_by?.department_name??''}}
                                                </span>
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Created By</b>
                                            </div>

                                            <div class="col text-center">
                                                {{ dbdata?.approve_by?.name??''}}
                                                <br />

                                                {{ dbdata?.approve_by?.designation_name??''}}
                                                -
                                                <span>
                                                    {{ dbdata?.approve_by?.department_name??''}}
                                                </span>
                                                <div class="border-bottom"></div>
                                                <br />
                                                <b>Approve By</b>
                                            </div>

                                            <div class="col text-center">
                                                {{ dbdata?.issued_by?.name??''}}
                                                <br />

                                                {{ dbdata?.issued_by?.designation_name??''}}
                                                -
                                                <span>
                                                    {{ dbdata?.issued_by?.department_name??''}}
                                                </span>
                                                <div class="border-bottom"></div>
                                                <br />

                                                <b>Issued By</b>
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
        name: "StoreReturnShow",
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
