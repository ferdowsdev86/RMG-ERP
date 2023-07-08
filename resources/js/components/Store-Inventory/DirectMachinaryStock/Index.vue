<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store Inventory</a>
                </li>
                <li class="active">Direct Machinary Stocks</li>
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
                                                Machinary Inventory Stocks
                                    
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
                                                        <th class="text-center">Item</th>
                                                        <th class="text-center">Model</th>
                                                        <th class="text-center">Type</th>
                                                        <th class="text-center">UOM</th>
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
                                                                <td class="text-center" v-html="row.category"></td>
                                                                <td class="text-center" v-html="row.item_name"></td>
                                                                <td class="text-center" v-html="row.model"></td>
                                                                <td class="text-center" v-html="row.type"></td>
                                                                <td class="text-center" v-html="row.uom"></td>
                                                                <td class="text-center" v-html="row.stock_qty"></td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="7" class="text-center">No record found!</td>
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
    name: "DirectMachinaryStock",
    components: { Pagination },
    props: ['data'],
    data() {
        return {
            itemLoading: false,
            search: "",
            loading: true,
            tableData: [],
            isTarget: true,
            page: 1,
            tableData: [],
            links: {},
            meta: {
                per_page: 10,
                total: 0,
            }
        }
    },
    created() {
        this.hr_units = this.data.hr_units;
        this.operation_types = this.data.operation_types;
        this.tableData = this.data.daily_line_targets;
        this.operationtype = this.data.operationtypes;

        this.getDataLoad()
    },
    watch: {
        //
    },
    computed: {
        //
    },
    methods: {
        
        async getDataLoad() {
            this.loading = true;
            let self = this;

            await axios.post("/direct-inventory/machinary-stocks", {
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
