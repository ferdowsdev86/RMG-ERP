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
                                        Gate In To Inventroy
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <div class="row">

                                        <div class="col-md-2 pb-0">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <v-select
                                                    v-model="fields.unit"
                                                    label="label"
                                                    :reduce="unit => unit.value"
                                                    :filterable="false"
                                                    :options="attributes.units"
                                                    id="unit"
                                                    placeholder="Unit"
                                                >
                                                </v-select>
                                                <label for="unit">Unit</label>
                                            </div>
                                        </div>

                                        <div class="col-md-2 pb-0">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <v-select
                                                    v-model="fields.category"
                                                    label="label"
                                                    :reduce="category => category.value"
                                                    :filterable="false"
                                                    :options="attributes.categories"
                                                    id="category"
                                                    placeholder="Category"
                                                >
                                                </v-select>
                                                <label for="category">Category</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6"></div>

                                        <div class="col-md-2 pb-0">
                                            <div class="form-group text-center pull-right">
                                                <button type="button" class="btn btn-success" @click="getReport('web', 1, true);"><i class="fa fa-cogs" aria-hidden="true"></i>Generate</button>
                                                &nbsp;&nbsp; &nbsp;&nbsp; 
                                                <button   @click="getReport('excel')" target="_blank" class="btn btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                    <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 120px;">Serial</th>
                                                    <th>Buyer</th>
                                                    <th>Unit</th>
                                                    <th style="width: 120px; position: relative">
                                                        <input type="text" v-model="search.order_code" @keyup.enter="getReport('web', 1, true)" class="form-control" placeholder="Order Code" />
                                                        <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.order_code && search.order_code.length > 0" @click="search.order_code = null; getReport('web', 1, true)" class="las la-times-circle"></i>
                                                    </th>
                                                    <th>Order Month Year</th>
                                                    <th>PCD</th>
                                                    <th>Ex Factory Date</th>
                                                    <th>Order Qty.</th>
                                                    <th>Color</th>
                                                    <th>Article</th>
                                                    <th>PI</th>
                                                    <th>Gate In</th>
                                                    <th>Item</th>
                                                    <th>UOM</th>
                                                    <th>Stock</th>
                                                    <th>Incomplete Stock</th>
                                                    <th>Stock Qty.</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <div v-if="loading" class="animationLoading" id="report">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                    <div id="five"></div>
                                                    <div id="six"></div>
                                                    <div id="seven"></div>
                                                </div>
                                                <template v-else>
                                                    <template v-if="summary != null">
                                                        <tr>
                                                            <td colspan="7">&nbsp;</td>
                                                            <th class="text-right">{{ numberFormat(summary.order_qty, 2, '.', ',') }}</th>
                                                            <td colspan="7">&nbsp;</td>
                                                            <th class="text-right">{{ numberFormat(summary.incomplete_stock_qty, 2, '.', ',') }}</th>
                                                            <th class="text-right">{{ numberFormat(summary.stock_qty, 2, '.', ',') }}</th>
                                                        </tr>
                                                    </template>
                                                    <template v-if="tableData.length > 0">
                                                        <tr v-for="data in tableData">
                                                            <td>{{ data.serial }}</td>
                                                            <td>{{ data.buyer }}</td>
                                                            <td>{{ data.unit }}</td>
                                                            <td>{{ data.order_code }}</td>
                                                            <td>{{ data.order_month }}, {{ data.order_year }}</td>
                                                            <td>{{ data.pcd }}</td>
                                                            <td>{{ data.ex_factory_date }}</td>
                                                            <td class="text-right">{{ numberFormat(data.order_qty, 2, '.', ',') }}</td>
                                                            <td>{{ data.color }}</td>
                                                            <td>{{ data.art_name }}</td>
                                                            <td>
                                                                <a :href="`pi/view/${data.pi_id}/?view_type=store_view`" target="_blank">{{ data.pi_no }}</a>
                                                            </td>
                                                            <td>{{ data.gate_in_code }}</td>
                                                            <td>{{ data.item_name }}</td>
                                                            <td>Yard</td>
                                                            <td>{{ data.stock }}</td>
                                                            <td class="text-right">{{ numberFormat(data.incomplete_stock_qty, 2, '.', ',') }}</td>
                                                            <td class="text-right">{{ numberFormat(data.stock_qty, 2, '.', ',') }}</td>
                                                        </tr>
                                                    </template>
                                                    <tr v-else>
                                                        <td colspan="17" class="text-center">
                                                            <div class="alert alert-primary" role="alert">
                                                                <div class="iq-alert-text">{{ fallbackMessge }}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>

                                        <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getPaginate"/>
                                    </div>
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
    <!-- /.page-content -->
</template>

<script>
    import { http } from "@/http";
    import Pagination from 'vue-pagination-2';

    export default {
        name: "GateInToInventoryReport",
        components: { Pagination },
        data() {
            return {
                loading: false,
                tableData: [],
                summary: null,
                fields: {
                    category: null,
                    unit: null
                },
                links: {},
                meta: {
                    per_page: 14,
                    total: 0
                },
                page: 1,
                search: {
                    order_code: ''
                },
                // units: this.attributes.units,
                // categories: this.attributes.categories,
            };
        },
        props: ["attributes"],
        computed: {
            fallbackMessge() {
                if (this.tableData.length == 0) {
                    return "No Data Found!";
                }

                return 'Please fill up the form and click on generate button to view report!'
            }
        },
        methods: {
            getPaginate(page) {
                this.getReport('web');
            },
            async getReport(action, page = false, c) {

                if (this.fields.unit == null || this.fields.category == null) {
                    $.notify("Please select both company and category.")
                } else {
                    if (page) {
                        this.page = page;
                    }

                    let data = action != 'web' ? 
                                            {action: action, unit: this.fields.unit, category: this.fields.category} : 
                                            {unit: this.fields.unit, category: this.fields.category}

                    data.page = this.page;
                    data.search = this.search;

                    if (action != 'web') {
                        const query = $.param(data);

                        window.open(`/store_inventory/gate-in-to-inventory-report?${query}`);
                    } else {
                        this.loading = true;

                        await http.get("/store_inventory/gate-in-to-inventory-report", {
                                        params: data
                                    })
                                    .then(res => {
                                        if (res.data.data) {
                                            this.tableData = res.data.data.data;
                                            this.summary = res.data.summary;
                                        }

                                        this.tableData = Object.values(this.tableData);
                                        this.links = res.data.data.links;
                                        this.meta = res.data.data.meta;

                                        this.loading = false;
                                        console.log(res.data);
                                        // this.tableData = res.data
                                    })
                    }
                }  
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
