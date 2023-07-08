<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store Inventory</a>
                </li>
                <li class="active">Direct Material Stock</li>
            </ul>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                <v-row>
                                    <v-col>
                                        <!-- <v-card> -->
                                        <div class="panel-heading">
                                            <v-card-title class="custom-header">
                                                Direct Material Inventory Stocks
                                                
                                                <v-spacer></v-spacer>

                                                <!-- <v-text-field class="search-modify" v-model="search"
                                                              append-icon="mdi-magnify"
                                                              label="Search" single-line hide-details></v-text-field> -->
                                            </v-card-title>
                                        </div>

                                        <div class="panel-body approval-panel-body web-view">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Unit</th>
                                                        <th class="text-center">Category</th>
                                                        <th class="text-center">Buyer</th>
                                                        <th class="text-center">Item</th>
                                                        <th class="text-center">Style</th>
                                                        <th class="text-center">Color</th>
                                                        <th class="text-center">Order</th>
                                                        <th class="text-center">PO</th>
                                                        <th class="text-center">Size</th>
                                                        <th class="text-center">Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="loading">
                                                        <tr>
                                                            <td colspan="8">
                                                                <div class="panel">
                                                                    <div class="panel-body pt-5">
                                                                        <div class="pageload report-section-fixed">
                                                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </template>

                                                    <template v-else>
                                                        <template v-if="tableData.length > 0">
                                                            <tr v-for="(row, index) in tableData" :key="index">
                                                                <td class="text-center" v-html="row.hr_unit_short_name"></td>
                                                                <td class="text-center" v-html="row.mcat_name"></td>
                                                                <td class="text-center" v-html="row.b_name"></td>
                                                                <td class="text-center" v-html="row.item_name"></td>
                                                                <td class="text-center" v-html="row.mr_style_no"></td>
                                                                <td class="text-center">{{ row.clr_name ? row.clr_name : '-' }}</td>
                                                                <td class="text-center">{{ row.mr_order_no ? row.mr_order_no : '-' }}</td>
                                                                <td class="text-center">{{ row.mr_po_no ? row.mr_po_no : '-' }}</td>
                                                                <td class="text-center">{{ row.size ? row.size : '-' }}</td>
                                                                <td class="text-center" v-html="row.stock_qty"></td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="8" class="text-center">No record found!</td>
                                                            </tr>
                                                        </template>
                                                            
                                                    </template>
                                                </tbody>
                                            </table>
                                            <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getDataLoad"/>
                                        </div>
                                        <!-- </v-card> -->
                                    </v-col>
                                </v-row>
                                <!-- </v-container> -->
                            </v-main>

                        </v-app>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script>

import Pagination from 'vue-pagination-2';

export default {
    name: "DirectMaterialStock",
    components: { Pagination },
    props: ['data'],
    data() {
        return {
            itemLoading: false,
            hr_units: [],
            mr_styles: [],
            purchase_orders: [],
            material_colors: [],
            product_sizes: [],
            lines: [],
            floors: [],
            attributes: {},
            operation_types: [],
            fields: {
                pt_daily_line_target_id: "",
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                hour: 0,
                production_date: "",
                number_worker: 0,
                plan_target: 0,
                monthly_target: 0,
                line_Style_smv: 0,
                act_hour:0,
                act_worker:0,
                style_info_details: [
                    {
                        stl_id: "",
                        mr_operation_type_id: "",
                        status: "",
                        order_id: "",
                        po_id: "",
                        clr_id: "",
                        prod_qty: "",
                        clr_qty: 0,
                        remainQty: 0,
                        totalProdQty: 0,
                        prod_qty_duplicate: 0,
                        orders: [],
                        purchase_orders: [],
                        colors: [],
                        washing_status: "",
                    }
                ],
                item:{},
                totalQty: 0,
            },
            search: "",
            options: {},
            loading: true,
            totalDesserts: 0,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    checked: true,
                    sortable: false,
                    value: "index",
                    divider: true,
                    width: "10%",
                },
                {
                    text: "Unit Name",
                    value: "unit.hr_unit_short_name",
                    align: "center",
                    checked: true,
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Floor",
                    value: "floor.hr_floor_name",
                    align: "center",
                    checked: true,
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Lines",
                    value: "line.hr_line_name",
                    align: "center",
                    checked: true,
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Production Date",
                    value: "production_date",
                    align: "center",
                    checked: true,
                    width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Operation",
                    value: "operation_name",
                    align: "center",
                    checked: true,
                    width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Target Qty",
                    value: "target_qty",
                    align: "center",
                    checked: true,
                    divider: true,
                    //   width: "25%",
                    filterable: true,
                },
                {
                    text: "Hour",
                    value: "hour",
                    align: "center",
                    checked: true,
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Total Input Qty",
                    value: "totalInQty",
                    align: "center",
                    checked: true,
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Total Output Qty",
                    value: "totalOutQty",
                    align: "center",
                    checked: true,
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },

                {
                    text: "Actions",
                    value: "actions",
                    width: "15%",
                    align: "center",
                    checked: true,
                    sortable: false,
                    divider: true
                },
            ],
            tableData: [],
            errors: {},
            dialogDelete: false,
            itemTempId: true,
            isEditMode: false,
            achieveHistory: [],
            operationtype:[],
            poNo: "",
            isTarget: true,
            filter: {
                unit_name: "",
                floor: "",
                lines: "",
                production_date: ""
            },
            page: 1,
            tableData: [],
            links: {},
            meta: {
                per_page: 10,
                total: 0,
            },
        }
    },
    created() {
        this.getDataLoad()
    },
    methods: {
        async getDataLoad() {
            this.loading = true;
            let self = this;

            await axios.post("/direct-inventory/material-stocks", {
                params: {
                    page: this.page
                },
            })
                .then((response) => {
                    this.tableData = response.data.data;
                    this.links = response.data.links;
                    this.meta = response.data.meta;
                    this.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        
    }
}
</script>

<style scoped>
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

.modal-content {
    left: 10% !important;
}

.modal-dialog-right {
    width: 20% !important;
}

.modal-dialog-right-full {
    width: 70% !important;
}

.modal.right .modal-body {
    padding: 15px 15px 0;
}

#content-result{
    height: 85vh;
    overflow-y: auto;
}
th {
    white-space: nowrap;
}

td {
    white-space: nowrap;
    padding: 10px;
}
</style>
