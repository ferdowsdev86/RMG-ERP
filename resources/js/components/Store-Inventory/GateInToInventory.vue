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
                                        Gate In To Inventory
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

                                        <div class="col-md-1">
                                            <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                                <input type="checkbox" id="has_incomplete" class="custom-control-input bg-primary unit" v-model="fields.has_incomplete" value="1">
                                                <label for="has_incomplete" class="custom-control-label">In&nbsp;process</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                                <input type="checkbox" id="has_inventory" class="custom-control-input bg-primary unit" v-model="fields.has_inventory" value="1">
                                                <label for="has_inventory" class="custom-control-label">Inventory</label>
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                                <input type="checkbox" id="has_stock" class="custom-control-input bg-primary unit" v-model="fields.has_stock" value="1">
                                                <label for="has_stock" class="custom-control-label">Stock</label>
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                                <input type="checkbox" id="has_leftover" class="custom-control-input bg-primary unit" v-model="fields.has_leftover" value="1">
                                                <label for="has_leftover" class="custom-control-label">Leftover</label>
                                            </div>
                                        </div>

                                        <div class="col-md-1">&nbsp;</div>

                                        <div class="col-md-3 pb-0">
                                            <div class="form-group text-center pull-right">
                                                <button type="button" class="btn btn-sm btn-success" @click="getReport('web', 1, true);"><i class="fa fa-cogs" aria-hidden="true"></i>Generate</button>
                                                &nbsp;&nbsp; &nbsp;&nbsp; 
                                                <button   @click="getReport('excel')" target="_blank" class="btn btn-sm btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                    <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered  table-hover table-fixed item-table-head">
                                                <thead>
                                                    <tr class="bg-primary">
                                                        <th class="vertical-align" rowspan="2" style="width: 40px;">SL</th>
                                                        <th class="vertical-align" rowspan="2">Buyer</th>
                                                        <th class="vertical-align" rowspan="2">Order Unit</th>
                                                        <th class="vertical-align" rowspan="2" style="width: 120px; position: relative; padding: 5px 3px;">
                                                            <input type="text" v-model="search.order_code" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Order Code" /><i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" v-if="search.order_code && search.order_code.length > 0" @click="search.order_code = null; getReport('web', 1, true)" class="las la-times-circle"></i>
                                                        </th>
                                                        <!-- <th class="vertical-align" rowspan="2">Order Month Year</th> -->
                                                        <th class="vertical-align" rowspan="2">PCD</th>
                                                        <!-- <th class="vertical-align" rowspan="2">Ex Factory Date</th> -->
                                                        <th class="vertical-align" rowspan="2">Order Qty.</th>
                                                        <th class="vertical-align" rowspan="2">Color</th>
                                                        <th class="vertical-align" rowspan="2">Style</th>
                                                        <th class="vertical-align" rowspan="2">Article</th>
                                                        <th class="vertical-align" rowspan="2">Composition</th>
                                                        <!-- <th class="vertical-align" rowspan="2">Construction</th> -->
                                                        <th class="vertical-align" rowspan="2">PI</th>
                                                        <th class="vertical-align" rowspan="2">Gate In</th>
                                                        <th class="vertical-align" rowspan="2">Item</th>
                                                        <th class="vertical-align" rowspan="2">UOM</th>
                                                        
                                                        <th colspan="2" class="text-center">Inventory</th>
                                                        <th colspan="2" class="text-center">Stock</th>
                                                    </tr>
                                                    <tr class="bg-primary">
                                                        <th>In&nbsp;process</th>
                                                        <th>Inventory</th>
                                                        <th>Stock</th>
                                                        <th>Leftover</th>
                                                    </tr>
                                                </thead>
                                                <tbody v-if="loading" style="position: relative; width: 100%; height: 400px;">
                                                    <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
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
                                                </tbody>
                                                <tbody v-else>
                                                    <template>
                                                        <template v-if="summary != null">
                                                            <tr>
                                                                <td colspan="14">&nbsp;</td>
                                                                <th class="text-right"><template v-if="prev_request && prev_request.has_incomplete == 'true'">{{ numberFormat(summary.incomplete_stock_qty, 0, '.', ',') }}</template></th>
                                                                <th class="text-right"><template v-if="prev_request && prev_request.has_inventory == 'true'">{{ numberFormat(summary.inventory_qty, 0, '.', ',') }}</template></th>
                                                                <th class="text-right"><template v-if="prev_request && prev_request.has_stock == 'true'">{{ numberFormat(summary.stock_qty, 0, '.', ',') }}</template></th>
                                                                <th class="text-right"><template v-if="prev_request && prev_request.has_leftover == 'true'">{{ numberFormat(summary.leftover, 0, '.', ',') }}</template></th>
                                                                
                                                            </tr>
                                                        </template>
                                                        <template v-if="tableData.length > 0">
                                                            <tr v-for="(data, key) in tableData" :key="key">
                                                                <td>{{ (meta.current_page * meta.per_page) - meta.per_page + key + 1  }}</td>
                                                                <td>{{ data.buyer }}</td>
                                                                <td>{{ data.unit }}</td>
                                                                <td>{{ data.order_code }}</td>
                                                                <!-- <td>{{ data.order_month }}, {{ data.order_year }}</td> -->
                                                                <td>{{ data.pcd }}</td>
                                                                <!-- <td>{{ data.ex_factory_date }}</td> -->
                                                                <td class="text-right">{{ numberFormat(data.order_qty, 2, '.', ',') }}</td>
                                                                <td>{{ data.color }}</td>
                                                                <td>{{ data.stl_no }}</td>
                                                                <td>
                                                                    <template v-if="data.art_name">
                                                                        {{ data.art_name }}
                                                                    </template>
                                                                    <template v-else>-</template>
                                                                </td>
                                                                <td>
                                                                    <template v-if="data.composition">
                                                                        {{ data.composition }}
                                                                    </template>
                                                                    <template v-else>-</template>
                                                                </td>
                                                                <!-- <td>
                                                                    <template v-if="data.construction">
                                                                        {{ data.construction }}
                                                                    </template>
                                                                    <template v-else>-</template>
                                                                </td> -->
                                                                <td>
                                                                    <a :href="`pi/view/${data.pi_id}/?view_type=store_view`" target="_blank">{{ data.pi_no }}</a>
                                                                </td>
                                                                <td>{{ data.gate_in_code }}</td>
                                                                <td>{{ data.item_name }}</td>
                                                                <td>Yard</td>
                                                                <td class="text-right">
                                                                    <span class="hover-text-primary" style="cursor: pointer;" @click="openTimeLine(data)">{{ numberFormat(data.incomplete_stock_qty, 2, '.', ',') }}</span>
                                                                </td>
                                                                <td class="text-right">{{ numberFormat(data.inventory_qty, 2, '.', ',') }}</td>
                                                                <td class="text-right">{{ numberFormat(data.stock_qty, 2, '.', ',') }}</td>
                                                                <td class="text-right">{{ numberFormat(data.leftover, 2, '.', ',') }}</td>
                                                            </tr>
                                                        </template>
                                                        <tr v-else>
                                                            <td colspan="18" class="text-center">
                                                                <div class="alert alert-primary" role="alert">
                                                                    <div class="iq-alert-text">{{ fallbackMessge }}</div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>

                                        <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getPaginate"/>
                                    </div>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>

                        <!-- </v-container> -->
                    </v-main>
                    
                    <!-- receive  modal -->
                    <v-dialog v-model="dialog" persistent max-width="700px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6 class="font-weight-bold modal-h4 text-center">
                                    Gate In to Bin Tracking
                                </h6>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row" style="margin-top: 20px; margin-bottom: 20px;">
                                        <div class="col-12" v-if="dialogLoading">
                                            <!-- <template> -->
                                                <div class="animationLoading" id="report" style="height: 100px; width: 100%; padding: 0; margin: 0;">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                </div>
                                            <!-- </template> -->
                                        </div>
                                        <div class="col-12 timeline-area" v-else>
                                            <!-- <template> -->
                                                <template v-if="dialogData">
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.gate_in_status == 'Yes' ? '#43a047' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                <i class="las la-people-carry" style="font-size: 38px; color: #43a047c4;"></i>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                            <h5>Gate IN</h5>
                                                            <small style="font-size: 12px;">{{ dialogData.gate_in_date }}</small>
                                                            <p style="font-size: 14px;">Total Roll Qty: {{ dialogData.gate_in_qty }} Length: {{ numberFormat(dialogData.gate_in_yds, 2, '.', ',') }} Yds</p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.shade_shrinkage_status == 'Yes' ? '#089bab' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                <i class="lab la-readme" style="font-size: 38px; color: #089babc4;"></i>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                            <h5>Shade Shrinkage</h5>
                                                            <small style="font-size: 12px;">{{ dialogData.inspection_date }}</small>
                                                            <p style="font-size: 14px;">{{ numberFormat(dialogData.shade_shrinkage_percent, 2, '.', ',') }}% for {{ dialogData.shade_shrinkage_count }} rolls</p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.four_point_status == 'Yes' ? '#7c43a0' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                <i class="las la-border-all" style="font-size: 38px; color: #7c43a0c4;"></i>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                            <h5>Four Point</h5>
                                                            <small style="font-size: 12px;">{{ dialogData.inspection_date }}</small>
                                                            <p style="font-size: 14px;">{{ numberFormat(dialogData.four_point_percent, 2, '.', ',') }}% for {{ dialogData.four_point_count }} rolls</p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.bin_status == 'Yes' ? '#35b2e5' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                <i class="las la-boxes" style="font-size: 38px; color: #35b2e5c4;"></i>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                            <h5>Bin</h5>
                                                            <small style="font-size: 12px;">{{ dialogData.bin_date }}</small>
                                                            <p style="font-size: 14px;">{{ numberFormat(dialogData.bin_percentages, 2, '.', ',') }}%</p>
                                                        </div>
                                                    </div>
                                                </template>
                                                

                                                <!-- <div class="flex-parent">
                                                    <div class="input-flex-container" v-if="dialogData != null">
                                                        <div class="input has-value" v-if="dialogData.gate_in_status">
                                                            <span data-year="Gate In" :data-info="`Total Roll Qty: ${dialogData.gate_in_qty} Length: ${dialogData.gate_in_yds} Yds`"></span>
                                                        </div>
                                                        <div class="input" v-if="dialogData.shade_shrinkage_status" :class="`${dialogData.shade_shrinkage_percent == 0 ? 'has-zero' : 'has-value'}`" :style="`background-color: ${dialogData.shade_shrinkage_percent == 0 ? '#e1e1e1' : '#2C3E50'}`">
                                                            <span data-year="Shade Shrinkage" :data-info="`${numberFormat(dialogData.shade_shrinkage_percent, 2, '.', ',')}% for ${dialogData.shade_shrinkage_count} rolls`"></span>
                                                        </div>
                                                        <div class="input" v-if="dialogData.four_point_status" :class="`${dialogData.four_point_percent == 0 ? 'has-zero' : 'has-value'}`" :style="`background-color: ${dialogData.four_point_percent == 0 ? '#e1e1e1' : '#2C3E50'}`">
                                                            <span data-year="Four Point" :data-info="`${numberFormat(dialogData.four_point_percent, 2, '.', ',')}% for ${dialogData.four_point_count} rolls`"></span>
                                                        </div>
                                                        <div class="input" v-if="dialogData.bin_status" :class="`${dialogData.bin_percentages == 0 ? 'has-zero' : 'has-value'}`" :style="`background-color: ${dialogData.bin_percentages == 0 ? '#e1e1e1' : '#2C3E50'}`">
                                                            <span data-year="Bin" :data-info="`${numberFormat(dialogData.bin_percentages, 2, '.', ',')}%`"></span>
                                                        </div>
                                                    </div>
                                                </div> -->
                                            <!-- </template> -->
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <!-- <button class="btn btn-sm btn-info">Details</button> -->
                                <button type="button" class="btn btn-outline-success mb-3" @click="details(dialogOpenFor)">Details</button>
                                <!-- <v-btn color="green darken-1" elevated >
                                    Details
                                </v-btn> -->
                                <v-spacer></v-spacer>
                                <button type="button" class="btn btn-outline-danger mb-3" @click="modalClose">Close</button>
                                <!-- <v-btn color="red darken-1" elevated @click="modalClose" >
                                    Close
                                </v-btn> -->
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end receive modal -->
                </v-app>
            </div>
        </div>
        <FabricInspectionDetails v-if="fabricInspectionModal" :item="fabricInspectionData"
            @hideModal="fabricInspectionModal = false; modalClose(); getReport('web', 1, true)" :unit="fields.unit" />
    </div>
    <!-- /.page-content -->
</template>

<script>
    import FabricInspectionDetails from "./FabricInspectionDetails";
    import { http } from "@/http";
    import Pagination from 'vue-pagination-2';

    export default {
        name: "GateInToInventoryReport",
        components: { Pagination, FabricInspectionDetails },
        data() {
            return {
                loading: false,
                tableData: [],
                summary: null,
                prev_request: null,
                fields: {
                    category: null,
                    unit: null,
                    has_incomplete: true,
                    has_inventory: true,
                    has_stock: true,
                    has_leftover: true,
                },
                links: {},
                meta: {
                    per_page: 14,
                    total: 0
                },
                page: 1,
                search: {
                    order_code: null
                },
                dialog: false,
                dialogData: null,
                dialogLoading: false,
                dialogOpenFor: {},
                fabricInspectionData: null,
                fabricInspectionModal: false,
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
                    data.has_incomplete = this.fields.has_incomplete;
                    data.has_inventory = this.fields.has_inventory;
                    data.has_stock = this.fields.has_stock;
                    data.has_leftover = this.fields.has_leftover;

                    if (action != 'web') {
                        const query = decodeURI($.param(data));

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
                                            this.prev_request = res.data.prev_request;
                                        }

                                        this.tableData = Object.values(this.tableData);
                                        this.links = res.data.data.links;
                                        this.meta = res.data.data.meta;

                                        this.loading = false;
                                        // console.log(res.data);
                                        // this.tableData = res.data
                                    })
                    }
                }  
            },
            async openTimeLine(data) {
                // if (data.incomplete_stock_qty > 0) {
                    // if (data.inspection_id != undefined && data.gi_child_id != undefined) {
                        this.dialogOpenFor = data;

                        data = {
                            "inspection_id": data.inspection_id,
                            "gi_child_id": data.gi_child_id,
                            "after_clr_group_id": data.after_clr_group_id,
                            "order_id": data.order_id,
                            "art_id": data.art_id,
                            "item_id": data.item_id,
                            "stock": data.bin_qty ?? 0
                        }

                        this.dialog = true;
                        this.dialogLoading = true;

                        await http.get("/store_inventory/open-time-line", { params: data })
                            .then(res => {
                                this.dialogLoading = false;
                                this.dialogData = res.data;
                            })
                    // } else {
                    //     $.notify("This record is directly inserted into stock", 'info');
                    // }
                    
                // } else {
                //     $.notify("This value is 0", 'error');
                // }
                
            },
            modalClose() {
                this.dialogData = null;
                this.dialog = false;
            },
            async details(data) {
                if (data.clr_id == null || data.clr_id.length == 0) {
                    $.notify('Color not yet defined by Fabric Inspection Team.', 'warning');
                } else {
                    await http.get("/store_inventory/details-from-inspection", { params: data }).then(res => {
                        this.fabricInspectionData = res.data.tableData[0];
                        this.fabricInspectionModal = true;
                        // console.log(this.fabricInspectionData);
                    });
                }
                
            }
        },
    };
</script>

<style scoped>
    .stock_regular {
        color: white !important;
        background: #0692a2 !important;
    }
    .vertical-align{
        padding: 5px 3px;
        text-align:center;
    }
    .table thead th {
        padding: 5px;
    }
    .text-white {
        color: white !important;
    }
    .elevation-2 td:nth-child(5) {
        padding: 0 !important;
    }
    
    .v-btn__content {
        color: white !important;
    }

    .timeline-area:before {
        content: '';
        position: absolute;
        left: 46px;
        transform: translateX(-50%);
        width: 4px;
        height: 320px;
        background-color: #ccc;
    }

    .iq-timeline0 li .timeline-dots1 {
        position: absolute;
        top: 0;
        left: 0;
        border: 3px solid #05bbc9;
        border-radius: 90px;
        padding: 5px;
        background: white;
        height: 2.5rem;
        width: 2.5rem;
        line-height: 25px;
        text-align: center;
    }

    .hover-text-primary:hover {
        color: #0cb0c2;
    }

    .v-dialog.v-dialog--active.v-dialog--persistent {
        width: 900px;
    }

    .flex-parent {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 100%;
      height: 100%;
    }

    .input-flex-container {
      display: flex;
      justify-content: space-around;
      align-items: center;
      width: 20vw;
      height: 100px;
      max-width: 1000px;
      position: relative;
      z-index: 0;
    }

    .input {
      width: 25px;
      height: 25px;
      background-color: #2C3E50;
      position: relative;
      border-radius: 50%;
    }
    .input:hover {
      cursor: pointer;
    }

    .input::after {
      content: "";
      display: block;
      position: absolute;
      z-index: -1;
      top: 50%;
      transform: translateY(-50%);
      width: 4vw;
      height: 5px;
      max-width: 50px;
    }

    .input:last-child::after {
      content: "";
      display: block;
      position: absolute;
      z-index: -1;
      top: 50%;
      transform: translateY(-50%);
      width: 0;
      height: 0;
      max-width: 0;
    }

    .input.has-value::before, 
    .input.has-value::after {
      background-color: #2C3E50;
    }
    .input::before {
      left: calc(-4vw + 12.5px);
    }
    .input::after {
      right: calc(-4vw + 12.5px);
    }
    .input.active {
      background-color: #2C3E50;
    }
    .input.active::before {
      background-color: #2C3E50;
    }
    .input.active::after {
      background-color: #AEB6BF;
    }
    .input.active span {
      font-weight: 700;
    }
    .input.active span::before {
      font-size: 13px;
    }
    .input.active span::after {
      font-size: 15px;
    }
    .input.active ~ .input, 
    .input.active ~ .input::before, 
    .input.active ~ .input::after {
      background-color: #AEB6BF;
    }
    .input span {
      width: 1px;
      height: 1px;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      visibility: hidden;
    }
    .input span::before, 
    .input span::after {
      visibility: visible;
      position: absolute;
      left: 50%;
    }
    .input span::after {
      content: attr(data-year);
      top: 25px;
      transform: translateX(-50%);
      font-size: 14px;
    }
    .input span::before {
      content: attr(data-info);
      top: -70px;
      width: 97px;
      transform: translateX(-5px) rotateZ(-45deg);
      font-size: 12px;
      text-indent: -10px;
    }

    .input.has-zero::before, 
    .input.has-zero::after {
      background-color: #e1e1e1;
    }

    .description-flex-container {
      width: 80vw;
      font-weight: 400;
      font-size: 22px;
      margin-top: 100px;
      max-width: 1000px;
    }
    .description-flex-container p {
      margin-top: 0;
      display: none;
    }
    .description-flex-container p.active {
      display: block;
    }


</style>
