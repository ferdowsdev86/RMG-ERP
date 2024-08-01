<template>
    <div class="panel panel-info"> 
        <div class="panel-body">
            
            <!-- <DataTable
                :dataUrl="dataUrl"
                :columns="columns"
                ref="inside"
                :exports="exports"
            >
                <template #header_btn>
                    <a href="javascript:void(0)" class="btn btn-primary btn-sm ml-2 text-white" @click="eableGrpShadeShrinkage"><i class="las la-layer-group"></i> Group Shade Strinkage </a>
                </template>
            </DataTable> -->
            <div class="iq-card iq-accordion-block accordion-active">
                <div class="active-mat clearfix">
                    <div class="container-fluid">
                        <div class="accordion-title">
                            <div class="row">
                                <div class="col-2 pb-0 pr-0">
                                    <span class="header-title"> Shade Shrinkage List </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="accordion-details">
                    <div class="panel">
                        <div class="panel-head"></div>
                        <div class="panel-body">
                            <div class="row mt-2">
                                <div class="col-sm-12 col-md-12">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-7">
                                            <div class="btn-group" role="group">
                                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    {{ options.meta && options.meta.per_page && options.meta.per_page !== '' ? options.meta.per_page : options.request.per_page }}
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index"
                                                        class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page
                                                        }}</a>
                                                </div>
                                            </div>
                                            <div class="btn-group column-hide-show" role="group">
                                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="lar la-eye-slash"></i>
                                                </button>
                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                                    <div class="dropdown-item">
                                                        <h6 class="bold">
                                                            You can show or hide your specific column
                                                        </h6>
                                                    </div>
                                                    <hr />
                                                    <div class="dropdown-item scroll">
                                                        <div class="row pt-2">
                                                            <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                                <h6>{{ column.title }}</h6>
                                                                <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                                    <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                                    <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                    <div class="col-6"><button class="btn btn-sm btn-default " type="button" @click="clearColumnHide">Uncheck All</button></div>
                                                    <div class="col-6"><button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0)" v-show="exports.excel" @click.prevent="exportData('excel')" class="btn btn-outline-warning btn-sm mr-1">
                                                <i class="la la-file-excel"></i> EXCEL
                                            </a>
                                            <a href="javascript:void(0)" v-show="exports.print" @click.prevent="exportData('print')" class="btn btn-outline-secondary btn-sm mr-1">
                                                <i class="la la-print"></i> PRINT
                                            </a>
                                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2 text-white"><i class="la la-refresh"></i> Refresh </a>
                                        </div>
                                        <!-- <div class="col-sm-12 col-md-5">
                                            <div v-html="`${checkedOrds.length > 0 ? '<b>Order for Shade Shrinkage</b>: ' + checkedOrds.join(', ') : '' }`"></div>
                                            <button type="button" class="btn btn-primary btn-sm ml-2 text-white" v-if="checkedOrds.length > 0"><i class="las la-clipboard-list btn text-green"></i> Shade Shrinkage</button>
                                        </div> -->
                                        <div class="col-sm-12 col-md-5">
                                            <a href="javascript:void(0)" class="btn btn-primary btn-sm ml-2 text-white" @click="groupShadeSirinkage ? disableGrpShadeShrinkage() : eableGrpShadeShrinkage()"><i class="las la-layer-group"></i> {{ groupShadeSirinkage ? 'Back Group Shade Shrinkage' : 'Group Shade Shrinkage' }} </a>
                                            <div class="form-group has-search" style="width: 300px; float: right; position: relative;">
                                                <span class="fa fa-search form-control-feedback" style="position: absolute; top: 12px; right: 12px;"></span>
                                                <input type="search" class="form-control border-primary search-input filter-input" @input.prevent="search($event.target.value)"
                                                    autofocus placeholder="Type here to search..." />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-container" ref="scrollableElement">
                                        <table class="table table-striped table-bordered table-sm datatable-custom-grid" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center table-title pr-4" v-for="(column, index) in columns"
                                                        v-if="column.isVisible" :key="index" :style="{ width: column.width || 'unset' }">

                                                        <template v-if="column.isFilter">
                                                            <input
                                                                v-if="column.type === 'text' || column.type === 'date'" 
                                                                :type="column.type"
                                                                :placeholder="column.title" 
                                                                :style="{ width: column.width || '100%' }"
                                                                class="bg-white filter-input" 
                                                                @input="filter(column.key, $event.target.value)"
                                                                ref="inputRef"
                                                            />
                                                            <input
                                                                v-else-if="column.type === 'custom-link' || column.type === 'custom-html'"
                                                                type="text"
                                                                :placeholder="column.title" 
                                                                :style="{ width: column.width || '100%' }"
                                                                class="bg-white filter-input" 
                                                                @input="filter(column.key, $event.target.value)"
                                                                ref="inputRef"
                                                            />
                                                            <v-select
                                                                v-else-if="column.type === 'select'"
                                                                :options="column.options"
                                                                label="label"
                                                                :placeholder=column.title
                                                                class="table-select text-custom"
                                                                @input="filter(column.key, $event ? $event.value : null)"
                                                                :style="{ width: column.width || '100%' }"
                                                                v-model="column.selectedValue"
                                                            ></v-select>
                                                            <div class="btn-group column-hide-show" role="group" v-else-if="column.type === 'daterange'">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from" name="from" v-model="daterange.from" @change="dateRangeFrom($event)">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to" name="to" v-model="daterange.to">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="filterRange(column.title)">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                        </template>
                                                        
                                                        <template v-if="column.orderable">
                                                            <span class="pull-right cursor-pointer position-absolute"
                                                                v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer position-absolute"
                                                                v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer position-absolute" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody :style="`height: ${parseFloat(rowHeight)} * ${parseFloat(options.data.length)}`">
                                                <loader v-if="options.loader" :columns="columns" :height="parseFloat(rowHeight) * parseFloat(options.data.length)" />
                                                <tr v-else v-for="(row, row_index) in options.data" :id="row.order_id ? 'id_' + row.order_id : (row.id ? 'id_' + row.id : undefined)" :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign || 'center'}`" v-for="(column, column_index) in columns" v-if="column.isVisible" :key="column_index">
                                                        <!-- <template v-if="column.type === 'sl'">
                                                            {{ options.meta.current_page > 1 ? options.meta.per_page * (options.meta.current_page - 1) + row_index + 1 : row_index + 1 }}
                                                        </template> -->
                                                        <template v-if="column.type === 'serial'">
                                                            {{ row[column.key] }}
                                                        </template>
                                                        <template v-else-if="column.key === 'lock_status'">
                                                            <i class="las f-25"
                                                                :class="row[column.key] ? 'la-check-circle text-green' : 'la-exclamation-triangle text-yellow'"></i>
                                                        </template>
                                                        <template v-else-if="column.key === 'paths'">
                                                            <span type="span" class="badge badge-sm "
                                                                :class="row[column.key] ? 'badge-success' : 'badge-danger'">{{
                                                                    row[column.key] ? 'Exist' :
                                                                    'Not Exist'
                                                                }}</span>
                                                        </template>
                                                        <template v-else-if="column.type === 'text' || column.type === 'select' || column.type === 'daterange'|| column.type === 'date'">
                                                            <span :class="[column.className, column.key]" v-if="typeof column.render === 'function'" v-html="column.render(row)"
                                                            ></span>
                                                            <span :class="[column.className, column.key]" v-else-if="column.limit">
                                                                {{ row[column.key] ? (row[column.key].length > column.limit ? row[column.key].substring(0, column.limit) + '...' : row[column.key]) : '' }}
                                                            </span>
                                                            <span :class="[column.className, column.key]" v-else
                                                            >{{ row[column.key] }}</span>
                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'image'">
                                                            <img v-if="row[column.key]" :src="row[column.key]"
                                                                onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                                                                alt="Image" width="30" height="40">
                                                            <img v-else :src="row[column.key]" src="/assets/files/style/placeholder.png"
                                                                onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                                                                alt="Image" width="30" height="40">
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'component'">
                                                            <component :is="column.componentName" :value="row[column.key]" :data="{'type': 'order_code', 'value': row['order_code']}" />
                                                        </template>
                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true" title="Action">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu" :id="'open-dropdown-' + row_index">
                                                                    <div class="text-black" v-for="(action, action_index) in column.actions" :key="action_index">
                                                                        <a  
                                                                            v-if="(typeof action.visible === 'function' ? action.visible(row) : true) && action.url" :href="baseUrl + '/' + action.url(row)"
                                                                            :target="action.target || '_self'"
                                                                            class="dropdown-item btn btn-sm hidden-print"
                                                                            :class="action.disabled(row)"
                                                                            :disabled="action.disabled(row)"
                                                                            @click.stop=""
                                                                        >
                                                                            <i class="text-primary ace-icon fa" :class="action.icon"></i>
                                                                            <span class="text-black">{{ typeof action.label === 'function' ? action.label(row) : action.label }}</span>
                                                                        </a>
                                                                        <a v-else-if="action.action" class="dropdown-item btn btn-sm hidden-print" @click="action.action(row, row_index)" :disabled="action.disabled(row)">
                                                                            <i class="text-primary ace-icon fa" :class="action.icon"></i>
                                                                            <span class="text-black">{{ typeof action.label === 'function' ? action.label(row) : action.label }}</span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-link'">
                                                            <a v-if="column.render(row) == 'inspection_fabric'" style="color: #3490dc;" @click.prevent="column.action(row)" class="tooltip-container">
                                                                <i :class="column.icon(row)"></i>
                                                                <span class="tooltip-text-if">Inspection Fabric</span>
                                                            </a>
                                                            <a v-else-if="column.render(row) == 'complain'" style="color: #3490dc;" @click.prevent="column.action(row)" class="tooltip-container">
                                                                <i :class="column.icon(row)"></i>
                                                            </a>
                                                            <a v-else style="color: #3490dc;" @click.prevent="column.action(row)">
                                                                <span v-html="column.render(row)"></span>
                                                            </a>
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                                            <span :class="column.className">
                                                                <template v-if="typeof column.render === 'function'">
                                                                    <span :class="[column.className, column.key]" v-html="column.render(row)"></span>
                                                                </template>
                                                            </span>
                                                        </template>
                                                        <template v-else-if="column.type === 'checkbox'">
                                                            <span :class="column.className">
                                                                <input type="checkbox" v-model="options.data[row_index].checked" @click="updateChecked(options.data[row_index])" />
                                                            </span>
                                                        </template>
                                                    </td>
                                                </tr>
                                                <tr v-if="!options.loader && options.data.length == 0">
                                                    <td :colspan="columns.length">
                                                        <center class="p-2">
                                                            No data found!
                                                        </center>
                                                    </td>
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
            <pagination v-if="options.data.length > 0" v-model="options.request.page" :records="options.meta.total" :per-page="options.meta.per_page" @paginate="getData"/>
            

            <template v-if="groupShadeSirinkage && checkedRows.length > 0">
                <h3 class="header-title mt-3">Selected Rows</h3>
                <button type="button" class="btn btn-sm btn-danger pull-right mb-2" @click="removeAllFromCheckedRows"><i class="las la-times-circle"></i> Remove All</button>
                <button type="button" class="btn btn-sm btn-primary text-white pull-right mb-2 mr-2" @click="fabricInspectionGroupEntry">Open Shade Shrinkage</button>
                <table class="table table-striped table-bordered table-sm datatable-custom-grid" id="group-shrinkage">
                    <thead>
                        <tr>
                            <th>Invoice No.</th>
                            <th>Challan No.</th>
                            <th>Order</th>
                            <th>Color</th>
                            <th>Article</th>
                            <th>Buyer</th>
                            <th>Supplier</th>
                            <th>Package Qty</th>
                            <th>Total Roll</th>
                            <th>Total Inventory Yds.</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(row, row_index) in checkedRows" :id="row.order_id ? 'id_' + row.order_id : (row.id ? 'id_' + row.id : undefined)" :key="row_index"
                            :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                            <td>{{ row.inv_no }}</td>
                            <td>{{ row.challan_no }}</td>
                            <td>{{ row.order_code }}</td>
                            <td>{{ row.after_clr_group_name }}</td>
                            <td>{{ data.articles[row.art_id] }}</td>
                            <td>{{ data.buyers[row.b_id] }}</td>
                            <td>{{ data.suppliers[row.mr_supplier_id] }}</td>
                            <td>{{ row.package }}</td>
                            <td>{{ row.total_roll }}</td>
                            <td>{{ row.total_inv_yds }}</td>
                            <td><button type="button" class="btn btn-sm btn-danger" @click="removeFromCheckedRows(row_index)"><i class="las la-times"></i> Remove</button></td>
                        </tr>
                        <tr v-if="checkedRows.length == 0">
                            <td :colspan="columns.length + 1">
                                <center class="p-2">
                                    No data found!
                                </center>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </template>
            
        </div> 

        <FabricInspectionModal v-if="fabricInspectionModal" :item="fabricInspectionData" @hideModal="fabricInspectionModal = false" />
        <GroupFabricInspectionModal v-if="enableGrpShadeShrinkage" :data="grpShadeShrinkageData" :checked_rows="checkedRows" @hideModal="enableGrpShadeShrinkage = false"></GroupFabricInspectionModal>
    </div>
</template>

<script>
import DataTable from '../../DataTable.vue';
import FabricInspectionModal from "./FabricInspectionModal";
import GroupFabricInspectionModal from './GroupFabricInspectionModal.vue';
import { http } from "@/http";
import Pagination from 'vue-pagination-2';

import MCheckbox from "./MCheckbox.vue";

export default {
    name: "fabric_inspection_List",
    components: {
        DataTable,
        FabricInspectionModal,
        GroupFabricInspectionModal,
        Pagination,
        MCheckbox
    },
    data() {
        return {
            fabricInspectionModal: false,
            fabricInspectionData: null,
            dataUrl: "/store_inventory/inspection/fabric-inspection-data",
            columns: [
                { // value: gate_in_id, after_clr_grp_id, after_color_grp_name, after_color_group, style id
                    title: "Check",
                    type: "checkbox",
                    key: 'checked',
                    isVisible: false,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "SL",
                    type: "serial",
                    key: "serial",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Invoice No.",
                    type: "text",
                    key: "inv_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Challan No",
                    type: "text",
                    key: "challan_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Order No",
                    type: "text",
                    key: "order_code",
                    isVisible: false,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Color",
                    type: "text",
                    key: "ref_clr_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Article",
                    type: "text",
                    key: "art_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.data.articles[row.art_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: "85px",
                    render: row => this.data.buyers[row.mr_buyer_b_id]
                },
                {
                    title: "Supplier",
                    type: "text",
                    key: "mr_supplier_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.data.suppliers[row.mr_supplier_id]
                },
                {
                    title: "Package Qty",
                    type: "text",
                    key: "package",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Total Roll",
                    type: "text",
                    key: "total_roll",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Total Inv Yds",
                    type: "text",
                    key: "total_inv_yds",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => 'inspection_fabric',
                    icon: row => row.inspection_entry_status == '1' ? 'las la-clipboard-list f-25 btn text-green':'las la-clipboard-list f-25 btn text-yellow',
                    action: row => this.inspectionAction(row),
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                loader: false,
                title: "Custom Datatable",
                data: [],
                columns: [],
                meta: {},
                links: {},
                request: {
                    per_page: 10,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    page: 1,
                },
                filter: {},
            },
            checkedRefs: [],
            tableData: [],
            checkedOrders: [],
            rowHeight: 47.77,
            groupShadeSirinkage: false,
            gcas: [],
            checkedRows: [],
            enableGrpShadeShrinkage: false,
            grpShadeShrinkageData: null,
        };
    },

    props: ["data"],
    // mounted() {
    //     // adding eventBus listener
    //     eventBus.$on('checked', (x) => {
            
    //         console.log('checked', x)
    //     })
    //     eventBus.$on('unchecked', (x) => {
            
    //         console.log('unchecned', x)
    //     })
    // },
    // beforeDestroy() {
    //     // removing eventBus listener
    //     eventBus.$off('checked')
    //     eventBus.$off('unchecked')
    // },
    created() {
        this.tableData = this.data.tableData;

        this.getData();
    },
    computed: {

        grpShadeShrinkage() {
            let index = this.columns.findIndex(c => c.key == 'checked'); 
            if (index != -1) {
                return true;
            }
            return false;
        },
        grpShadeShrinkageBtnTxt() {
            let index = this.columns.findIndex(c => c.key == 'checked'); 
            if (index != -1) {
                return 'Back Group Shade Shirnkage';
            }
            return 'Group Shade Shrinkage';
        },
        checkedOrds() {
            let orders = [];
            this.gcas.map(gca => {
                this.checkedRows.map(d => {
                    if (d.gca == gca) {
                        orders.push(d.order_code)
                    }
                })
            })
            return orders;
            // let records = this.options.data;

            // if (records.length > 0) {
            //     let orders = [];
            //     records.map(r => {
            //         if (r.checked) {
            //             orders.push(r.order_code);
            //         }
            //     })
            //     if (orders.length > 0) {
            //         this.checkedOrders = orders
            //         return orders;
            //     }
            // }
            
            // this.checkedOrders = [];
            // return [];
        },
        filteredData() {
            let conditions = [];
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }
            return this.tableData;
        },
    },
    methods: {
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        async exportData(type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request),
                export: type
            };
            // console.log($.param(Object.assign(this.options.request, this.options.filter, { export: type }, { range: this.daterance })))

            let _url = `/store_inventory/inspection/fabric-inspection-data?${$.param(Object.assign(this.options.request, this.options.filter, { export: type }, { range: this.daterance }, {columns: JSON.stringify(this.columns)}))}`;
            console.log(_url);
            if (type === 'print') {
                this.printFunction(_url)
            } else {
                http.get(_url) // download the file
                    // .then(r => {
                    //     console.log(r)
                    //     if (r.data && r.data.download) {
                    //         let link = r.data.download;
                    //         window.open(link, '_blank');
                    //     }
                    // })
                // window.open(_url, '_blank')
            }
        },
        removeAllFromCheckedRows () {
            this.checkedRows = [];
            this.options.data = Object.assign({}, this.options.data.map(_data => {
                _data.checked = false;

                return _data;
            })) 
        },
        removeFromCheckedRows(index) {
            let removableRow = Object.assign({}, this.checkedRows[index]);
            let _index = this.options.data.findIndex(data => {
                return data.ref_code == removableRow.ref_code;
            });

            if (_index != -1) {
                this.options.data[_index].checked = false;
            }

            this.checkedRows.splice(index, 1);
        },
        fabricInspectionGroupEntry() {
            let checkedRows = [];
            this.checkedRows.map(row => {
                let obj = {};
                obj.gate_in_id = row.gate_in_id;
                obj.ref_clr_name = row.ref_clr_name;
                obj.reference_clr_id = row.after_clr_group_id;
                obj.reference_clr_code = row.after_clr_group_code;
                obj.stl_id = row.stl_id;
                obj.art_id = row.art_id;

                checkedRows.push(obj);
            });
            http.get('/store_inventory/inspection/fabric-inspection-group-entry', { params: {'rows': checkedRows} })
                .then(res => {
                    this.enableGrpShadeShrinkage = true;
                    this.grpShadeShrinkageData = res.data;
                })
                .catch(err => {
                    console.log(err)
                })
        },
        updateChecked(row) {
            
            let rowIndex = this.checkedRows.findIndex(x => {
                return x.gca == row.gca;
            })
            // console.log(rowIndex);
            if (rowIndex == -1) {
                this.checkedRows.push(Object.assign({}, row));
            } else {
                this.checkedRows.splice(rowIndex, 1);
            }

            let index = this.gcas.indexOf(row.gca);
            // console.log(index);
            if (index == -1) {
                this.gcas.push(row.gca);
            } else {
                this.gcas.splice(index, 1);
            }
            // this.gcas.push(gca);
            // // console.log(this.gcas, gca);
            // // console.log(gca, this.gcas.indexOf(gca))
            // this.gcas = this.gcas.splice(0, 1);
            // if (this.gcas.includes(gca)) {
            //     let index = this.gcas.findIndex(r => r == gca);
            //     // console.log(index);
            //     // if (index != -1) {
                    
            //         console.log(this.gcas)
            //     // }
            // } else {
            //     this.gcas.push(gca);
            // }
        },
        refreshTable() {
            this.options.request.search = "";
            this.options.request.filter = {};
            let elements = document.getElementsByClassName("filter-input"); 
            for (let i = 0; i < elements.length; i++) {
                elements[i].value = "";
            }
            // this.getData();
        },
        resetColumnHide() {
            this.columns.map((item) => {
                return (item.isVisible = true);
            });
        },
        clearColumnHide() {
            this.columns.map((item) => {
                item.isVisible = false;
            });
        },
        getData() {
            this.options.loader = true;
            this.options.data = [];
            this.options.meta = {};
            this.options.links = {};
            http.get(this.dataUrl, { params: Object.assign(this.options.request, this.options.filter, { export: '' }, { range: this.daterance }) })
                .then(response => {
                    this.options.loader = false;
                    let data = response.data.data;
                    if (this.checkedRows.length > 0) {
                        // console.log('i am here');
                        data = data.map(_data => {
                            let index = this.checkedRows.findIndex(row => {
                                return row.ref_code == _data.ref_code
                            })

                            if (index != -1) {
                                // console.log(data[index]);
                                data[index].checked = true;
                            }

                            // console.log(_data)
                            
                            return _data;
                        })
                    }
                    // data.map(_data => {
                    //     console.log(_data);
                    // });
                    this.options.data = data;
                    this.options.links = response.data.links;
                    this.options.meta = response.data.meta;
                })
                .catch(error => {
                    this.options.loader = false;
                })
        },

        filter(name, value) {
            this.options.request.page = 1;
            // console.log(name, value);
            if (!this.options.request.filter) {
                this.options.request.filter = {};
            }
            this.options.request.filter[name] = value; 
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getData();
            }, 1000);
        },
        search(value) {
            this.options.request.search = value;
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getData();
            }, 1000);
        },
        inspectionAction(item) {
            this.fabricInspectionModal = true;
            this.fabricInspectionData = item;
        },
        eableGrpShadeShrinkage() {
            this.groupShadeSirinkage = true;
            let index = this.columns.findIndex(r => r.key == 'order_code')
            this.columns[index].isVisible = true;
            let checkIndex = this.columns.findIndex(r => r.key == 'checked')
            this.columns[checkIndex].isVisible = true
        },
        disableGrpShadeShrinkage() {
            this.groupShadeSirinkage = false;
            let index = this.columns.findIndex(r => r.key == 'order_code')
            this.columns[index].isVisible = false;
            let checkIndex = this.columns.findIndex(r => r.key == 'checked')
            this.columns[checkIndex].isVisible = false;
        }
    },
};
</script>
<style scoped>
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    table#app-table tr th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #089bab;
    padding: 0.7rem;
}
th.text-center.table-title {
    vertical-align: middle;
}
input.vs__search {
    display: none !important;
}
a#per-page-dropdown {
    padding: 0 5px;
    height: 30px !important;
    border: 1px solid #c4e5e8;
    border-radius: 5px !important;
    line-height: 30px;
}
a#per-page-dropdown:hover {
    background-color: white;
}
.dropdown-menu {
    margin: 0.4rem 0 0;
    padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
    border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
    padding-right: 10px;
    margin: 0;
}
.dropdown-menu span.text-black {
    line-height: 35px;
    font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
    position: absolute;
    right: 0;
    top: 20%;
}
a.dropdown-item.btn:hover {
    background: #f1f1f1;
}
</style>