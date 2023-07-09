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
                                    <div class="col-sm-12 col-md-10">
                                        <a href="javascript:void(0)" class="btn btn-outline-success btn-sm rounded-pill mr-1" @click="exportWithCSV()">CSV</a>
                                        <a href="javascript:void(0)" class="btn btn-outline-warning btn-sm rounded-pill mr-1" @click="exportWithExcel()">EXCEL</a>
                                        <!-- <a href="javascript:void(0)" class="btn btn-outline-primary btn-sm rounded-pill mr-1" @click="exportWithPDF()">PDF</a>
                                        <a href="javascript:void(0)" class="btn btn-outline-secondary btn-sm rounded-pill mr-1" @click="print()">PRINT</a> -->
                                        <a href="javascript:void(0)" class="btn btn-primary btn-sm rounded-pill mr-1" @click="getDataLoad()"><i class="la la-refresh"></i> Refresh</a>
                                    </div>
                                    <!-- <div class="col-sm-12 col-md-2">
                                        <div class="form-group has-search" style="position: relative;">
                                            <span class="fa fa-search form-control-feedback" style="position: absolute; right: 10px; top: 10px"></span>
                                            <input type="search" autofocus="autofocus" placeholder="Type here to search..." class="form-control border-primary search-input clearable">
                                        </div>
                                    </div> -->
                                </v-row>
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
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.unit"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Unit"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.unit && search.unit.length > 0" @click="search.unit = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.category"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Category"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.category && search.category.length > 0" @click="search.category = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.buyer"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Buyer"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.buyer && search.buyer.length > 0" @click="search.buyer = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.item"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Item"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.item && search.item.length > 0" @click="search.item = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.style"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Style"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.style && search.style.length > 0" @click="search.style = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.article"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Article"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.article && search.article.length > 0" @click="search.article = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.color"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Color"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.color && search.color.length > 0" @click="search.color = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.order"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Order"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.order && search.order.length > 0" @click="search.order = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="text"
                                                                v-model="search.po"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="PO"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.po && search.po.length > 0" @click="search.po = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center">Size</th>
                                                        <th class="text-center">Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="loading">
                                                        <tr>
                                                            <td colspan="15">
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
                                                                <td class="text-center" v-html="row.art_name"></td>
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
            search: {
                unit: null,
                category: null,
                buyer: null,
                item: null,
                style: null,
                article: null,
                color: null,
                order: null,
                po: null
            },
            loading: true,
            tableData: [],
            isTarget: true,
            // filter: {
            //     unit_name: "",
            //     floor: "",
            //     lines: "",
            //     production_date: ""
            // },
            page: 1,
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
        async exportWithCSV() {
            let action = 'csv'
            await axios.post("/direct-inventory/material-stocks", {'search': this.search, action: 'csv'})
                .then((response) => {
                    if (action == 'csv' && response.data.download) {
                        window.open(response.data.download, '_blank');
                    }
                    
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        async exportWithExcel() {
            let action = 'excel'
            await axios.post("/direct-inventory/material-stocks", {'search': this.search, action: 'excel'})
                .then((response) => {
                    if (action == 'excel' && response.data.download) {
                        window.open(response.data.download, '_blank');
                    }
                    
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        async searchByFilter() {
            this.loading = true;
            let self = this;
            this.page = 1;
            await axios.post("/direct-inventory/material-stocks", {'search': this.search, params: { page: this.page }})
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

        async getDataLoad() {
            this.loading = true;
            let self = this;

            this.search = {
                unit: null,
                category: null,
                buyer: null,
                item: null,
                style: null,
                article: null,
                color: null,
                order: null,
                po: null
            };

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
