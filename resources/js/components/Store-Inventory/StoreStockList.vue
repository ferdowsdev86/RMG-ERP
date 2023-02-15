<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Store Stock List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify mr-2" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                        <v-spacer></v-spacer>
                                        <a target="_blank" class="btn btn-sm btn-info hidden-print m-1 text-white" id="excel" data-toggle="tooltip" data-placement="top" @click="excelDownload" title="" data-original-title="Excel Download">
                                            <i class="fa fa-file-excel-o"></i>
                                        </a>

                                        <a target="_blank" class="btn btn-sm btn-danger hidden-print text-white" id="pdf" data-toggle="tooltip" data-placement="top" title="" @click="printReport" data-original-title="PDF Download">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>

                                    </v-card-title>
                                </div>

                                <div class="panel-body approval-panel-body mobile-view" style="display:none ;" id="printArea">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4 text-center">
                                        <div style="text-align: center; width: 100%;" class="report-header">
                                            <h5 style="margin: 0;"><b>Store Stock Report</b></h5>
                                            <b>Date:{{ currentDate() }}</b>
                                        </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-12">
                                        <table class="table table-bordered text-center" id="printExcel">
                                            <thead>
                                                <tr>
                                                    <th scope="col">SL</th>
                                                    <th scope="col">Buyer</th>
                                                    <th scope="col">Style</th>
                                                    <th scope="col">Order</th>
                                                    <th scope="col">Item</th>
                                                    <th scope="col">Qty</th>
                                                    <th scope="col">Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(data, k) in resultMobileViewData" :key="k">
                                                    <td >{{k+1}}</td>
                                                    <td >{{data.b_name}}</td>
                                                    <td >{{data.stl_no}}</td>
                                                    <td >{{data.order_code}}</td>
                                                    <td >{{data.item_name}}</td>
                                                    <td >{{data.qty}}</td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="panel-body web-view" id="printArea">
                                    <!-- <div class="col-md-12">
                                        <div style="text-align: center; width: 100%;" class="report-header">
                                            <h5 style="margin: 0;"><b>Store Stock Report</b></h5>
                                            <b>Date:{{ currentDate() }}</b>
                                        </div>
                                    </div> -->
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :items-per-page="15"
                                        :search="search"
                                        class="elevation-2 table table-bordered table-hover table-head"
                                        id="printTable"
                                        style="width: 100%; border: 1px solid #ccc !important; margin-bottom: 0; font-size: 14px; text-align: left;"
                                    >
                                        <template v-slot:item.total_qty="{ item }">
                                            <div class="w-100 p-0 m-0 h-100 d-flex justify-content-center stock_qty" style="align-items: center;" :class="item.total_qty < 10 ? 'bg-danger' : ''">{{item.total_qty}}</div>
                                        </template>
                                        <template v-slot:item.stock_value="{ item }">
                                            {{ (item.total_qty * item.price).toFixed(2) }}
                                        </template>
                                        <template v-slot:item.loan_value="{ item }">
                                            {{ item.loan_qty * item.price}}
                                        </template>

                                        <template v-slot:item.total_value="{ item }">
                                            {{ ((item.total_qty * item.price) + (item.loan_qty * item.price)).toFixed(2) }}
                                        </template>

                                        <template v-slot:header.item.item_name="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterItemInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterItemInput" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterItemInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:header.rack_name="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterRackInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterRackInput" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterRackInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <!-- <template #item.qty="{ item }">

                                                    </template> -->
                                        <template v-slot:item.qty="{ item }">
                                            <a class="btn btn-xs btn-link" @click="itemListViewMethod(item, tableData.indexOf(item))">{{item.qty}}</a>  <small v-if="item.item_type === '1'">(Total Roll: {{ item.total_roll }})</small>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a type="button" class="btn btn-xs btn-primary text-white article-update" @click="View(item, tableData.indexOf(item))"><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteIssue(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>

                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
            <!-- edit modal -->
            <v-row justify="center">
                <v-dialog v-if="itemModalZipper" v-model="itemModalZipper" persistent max-width="600px">
                    <v-card>
                        <v-card-title class="modal-card-title d-flex justify-content-between">
                            <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                            <span class="btn btn-link" @click="closeZipperModal()"><i class="las la-times"></i></span>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row">
                                    <div class="col">
                                        <div class="row" id="address">
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col">
                                                        <table class="table table-bordered table-sm text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Measurement</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(item,i) in binList" :key="i">
                                                                    <td>{{i=i+1}}</td>
                                                                    <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                    <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                    <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                    <td>{{item.size_length !=null ? item.size_length:''}}</td>
                                                                    <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                </tr>
                                                                <tr v-if="binList != 0">
                                                                    <td colspan="5"><b>Total</b></td>
                                                                    <td>{{total !=null ? total:''}}</td>
                                                                </tr>
                                                                <tr v-if="binList == 0">
                                                                    <td colspan="6">No Record Found</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                            <v-btn color="blue darken-1" text @click="closeZipperModal()">
                                Close
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>

                <v-dialog v-else-if="itemModalFabric" v-model="itemModalFabric" persistent max-width="700px">
                    <v-card>
                        <v-card-title class="modal-card-title d-flex justify-content-between">
                            <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                            <span class="btn btn-link" @click="closeFabricModal()"><i class="las la-times"></i></span>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row">
                                    <div class="col">
                                        <div class="row" id="address">
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col">
                                                        <table class="table table-bordered table-sm text-center" style="white-space: nowrap">
                                                            <thead>
                                                            <tr>
                                                                <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                <th scope="col" style="background-color: #e5faff;">Factory Roll No</th>
                                                                <th scope="col" style="background-color: #e5faff;">Supplier Roll No</th>
                                                                <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr v-for="(item,i) in binList" :key="i">
                                                                <td>{{i=i+1}}</td>
                                                                <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                <td>{{item.roll !=null ? item.roll:''}}</td>
                                                                <td>{{ item.sup_roll_no != null ? item.sup_roll_no : '' }}</td>
                                                                <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                            </tr>
                                                            <tr v-if="binList != 0">
                                                                <td colspan="6"><b>Total</b></td>
                                                                <td>{{total !=null ? total:''}}</td>
                                                            </tr>
                                                            <tr v-if="binList == 0">
                                                                <td colspan="7">No Record Found</td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                            <v-btn color="blue darken-1" text @click="closeFabricModal()">
                                Close
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>

                <v-dialog v-else-if="itemModalThread" v-model="itemModalThread" persistent max-width="600px">
                    <v-card>
                        <v-card-title class="modal-card-title d-flex justify-content-between">
                            <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                            <span class="btn btn-link" @click="closeThreadModal()"><i class="las la-times"></i></span>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row">
                                    <div class="col">
                                        <div class="row" id="address">
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col">
                                                        <table class="table table-bordered table-sm text-center" style="white-space: nowrap">
                                                            <thead>
                                                            <tr>
                                                                <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                <th scope="col" style="background-color: #e5faff;">Shade</th>
                                                                <th scope="col" style="background-color: #e5faff;">Tex</th>
                                                                <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr v-for="(item,i) in binList" :key="i">
                                                                <td>{{i=i+1}}</td>
                                                                <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                <td>
                                                                    {{item.shade_name !=null ? item.shade_name:''}}
                                                                </td>
                                                                <td>
                                                                    {{item.tex_name !=null ? item.tex_name:''}}
                                                                </td>
                                                                <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                            </tr>
                                                            <tr v-if="binList != 0">
                                                                <td colspan="6"><b>Total</b></td>
                                                                <td>{{total !=null ? total:''}}</td>
                                                            </tr>
                                                            <tr v-if="binList == 0">
                                                                <td colspan="7">No Record Found</td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                            <v-btn color="blue darken-1" text @click="closeThreadModal()">
                                Close
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>

                <v-dialog v-else-if="itemListView" v-model="itemListView" persistent max-width="600px">
                    <v-card>
                        <v-card-title class="modal-card-title d-flex justify-content-between">
                            <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                            <span class="btn btn-link" @click="closeAction()"><i class="las la-times"></i></span>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row">
                                    <div class="col">
                                        <div class="row" id="address">
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col">
                                                        <table class="table table-bordered table-sm text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Bin No</th>
<!--                                                                    <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Shade</th>-->
                                                                    <th scope="col" style="background-color: #e5faff;">Size Name</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(item,i) in binList" :key="i">
                                                                    <td>{{i=i+1}}</td>
                                                                    <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                    <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
<!--                                                                    <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                    <td>{{item.shade !=null ? item.shade:''}}</td>-->
                                                                    <td>{{item.mr_product_pallete_name !=null ? item.mr_product_pallete_name:''}}</td>
                                                                    <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                </tr>
                                                                <tr v-if="binList != 0">
                                                                    <td colspan="4"><b>Total</b></td>
                                                                    <td>{{total !=null ? total:''}}</td>
                                                                </tr>
                                                                <tr v-if="binList == 0">
                                                                    <td colspan="5">No Record Found</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                            <v-btn color="blue darken-1" text @click="closeAction()">
                                Close
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
            </v-row>
            <!-- Edit modal -->
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
    export default {
        name: "StoreStockList",
        data() {
            return {
                filterItemInput: "",
                filterRackInput: "",
                itemListView: false,
                itemModalZipper: false,
                itemModalFabric: false,
                itemModalThread: false,
                stockType: false,
                total: "",
                binList: "",
                itemDelete: {
                    id: "",
                },
                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        width: "5%",
                        divider: true,
                        class: "custom-header",
                    },
                    { text: "Buyer", value: "b_name", align: "center", width: "15%", filterable: true, divider: true },

                    { text: "Style", value: "stl_no", align: "center", width: "10%", filterable: true, divider: true },

                    { text: "Order", value: "order_code", align: "center", width: "10%", filterable: true, divider: true },

                    { text: "Item", value: "item_name", align: "center", width: "10%", filterable: true, divider: true },

                    { text: "Qty", value: "qty", align: "center", width: "10%", filterable: true, divider: true },
                ],
                tableData: [],
            };
        },
        props: ["dbdata"],
        mounted() {
            console.log(this.dbdata);
        },
        created() {
            this.tableData = this.dbdata.regular;
            // console.log(this.tableData);
        },
        computed: {
            filteredData() {
                let conditions = [];

                if (this.filterItemInput) {
                    conditions.push(this.filterItem);
                }
                if (this.filterRackInput) {
                    conditions.push(this.filterRack);
                }

                if (conditions.length > 0) {
                    return this.tableData.filter((data) => {
                        return conditions.every((condition) => {
                            return condition(data);
                        });
                    });
                }

                return this.tableData;
            },

            resultMobileViewData: function () {
                let filteredPo = this.tableData;
                if (this.search && this.search.lenght != 0) {
                    filteredPo = filteredPo.filter((value) => {
                        return value.item_name?.toLowerCase().includes(this.search.toLowerCase().trim());
                    });
                }
                return filteredPo;
            },
        },
        methods: {
            itemListViewMethod(item, index) {
                console.log(item)
                axios
                    .get("/store_inventory/stock_qty_list", {
                        params: {
                            order_id: item.order_id,
                            item_id: item.item_id,
                        },
                    })
                    .then((response) => {
                        this.total = response.data.sum;
                        this.binList = response.data.value;
                        if (item.item_name === 'Zipper'){
                            this.itemModalZipper = true
                        }else if (item.item_name === "Thread"){
                            this.itemModalThread = true
                        }else if (item.item_name === "Shell" || item.item_name === "Fabric"){
                            this.itemModalFabric = true
                        }else {
                            this.itemListView = true;
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },

            closeZipperModal() {
                this.itemModalZipper = false;
                this.binList = [];
            },
            closeThreadModal() {
                this.itemModalThread = false;
                this.binList = [];
            },
            closeFabricModal() {
                this.itemModalFabric = false;
                this.binList = [];
            },
            closeAction() {
                this.itemListView = false;
                this.binList = [];
            },
            currentDate() {
                const current = new Date();
                const date = `${current.getDate()}-${current.getMonth() + 1}-${current.getFullYear()}`;
                return date;
            },
            printReport() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/store/stock.css"],
                });
                print.render(document.getElementById("printArea"));
            },
            excelDownload() {
                var tab_text = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
                tab_text = tab_text + "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
                tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
                tab_text = tab_text + "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
                tab_text = tab_text + "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
                tab_text = tab_text + "<table border='1px'>";
                var exportTable = $("#printExcel").clone();
                exportTable.find("input").each(function (index, elem) {
                    $(elem).remove();
                });
                tab_text = tab_text + exportTable.html();
                tab_text = tab_text + "</table></body></html>";
                var fileName = "Store Stock Report.xlsx";

                //Save the file
                var blob = new Blob([tab_text], {
                    type: "application/vnd.ms-excel;charset=utf-8",
                });

                var link = window.URL.createObjectURL(blob);
                window.location = link;
            },
        },
    };
</script>

<style>
    .stock_regular {
        color: white !important;
        background: #0692a2 !important;
    }
    .text-white {
        color: white !important;
    }
    .elevation-2 td:nth-child(5) {
        padding: 0 !important;
    }
</style>
