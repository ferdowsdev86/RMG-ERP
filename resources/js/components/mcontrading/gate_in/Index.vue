<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list p-1">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-9">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button"
                                        class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{
                                            checkPerPage !== '' ? checkPerPage : options.request.per_page
                                        }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                            :key="show_per_page_index" class="dropdown-item"
                                            @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <div class="btn-group column-hide-show" role="group">
                                    <button id="per-page-dropdown" type="button"
                                        class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="lar la-eye-slash"></i>
                                    </button>
                                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                        style="padding: 25px">
                                        <div class="dropdown-item">
                                            <h6 class="bold">
                                                You can show or hide your specific column
                                            </h6>
                                        </div>
                                        <hr>
                                        <div class="dropdown-item scroll">
                                            <div class="row pt-2">
                                                <div class="col-12 d-flex justify-content-between"
                                                    v-for="(column, column_index) in options.columns" :key="column_index"
                                                    style="padding-bottom: 0px; padding-top: 3px">
                                                    <h6>{{ column.title }}</h6>
                                                    <div
                                                        class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                        <input type="checkbox"
                                                            class="custom-control-input bg-primary float-right"
                                                            @change="column.isVisible = !column.isVisible"
                                                            :id="column_index" :checked="column.isVisible">
                                                        <label class="custom-control-label" style="min-width: 0px;"
                                                            :for="column_index"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="dropdown-item">
                                            <button class="btn btn-sm btn-default float-right" type="button"
                                                @click="resetColumnHide">Clear
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                                    <a href="javascript:void(0)" v-if="export_info === 'csv'"
                                        @click="exportData(options.exports[export_info], export_info)"
                                        class="btn btn-outline-success btn-sm rounded-pill mr-1">{{
                                            export_info.toUpperCase()
                                        }}</a>

                                    <a href="javascript:void(0)" v-else-if="export_info === 'excel'"
                                        @click="exportData(options.exports[export_info], export_info)"
                                        class="btn btn-outline-warning btn-sm rounded-pill mr-1">{{
                                            export_info.toUpperCase()
                                        }}</a>

                                    <a href="javascript:void(0)" v-else-if="export_info === 'pdf'"
                                        @click="exportData(options.exports[export_info], export_info)"
                                        class="btn btn-outline-primary btn-sm rounded-pill mr-1">{{
                                            export_info.toUpperCase()
                                        }}</a>

                                    <a href="javascript:void(0)" v-else-if="export_info === 'print'"
                                        @click="exportData(options.exports[export_info], export_info)"
                                        class="btn btn-outline-secondary btn-sm rounded-pill mr-1">{{
                                            export_info.toUpperCase()
                                        }}</a>

                                    <a href="javascript:void(0)" v-else
                                        @click="exportData(options.exports[export_info], export_info)"
                                        class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{ export_info.toUpperCase()
                                        }}</a>

                                </template>
                                <a href="javascript:void(0)" @click.prevent="refreshTable"
                                    class="btn btn-primary btn-sm rounded-pill mr-1">
                                    <i class="la la-refresh"></i> Refresh
                                </a>
                                <!-- <a href="/store_inventory/gate_in/download-details" target="_blank"
                                    class="btn btn-outline-dark btn-sm rounded-pill" @click="downloanDetails">
                                    <i class="las la-cloud-download-alt"></i>
                                    EXCEL DETAILS
                                </a> -->
                            </div>
                            <div class="col-sm-12 col-md-3">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input clearable"
                                        v-model.lazy="options.request.search" autofocus
                                        placeholder="Type here to search...">
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12 p-1 pt-3">
                                    <div class="table-container">
                                        <table class="table table-striped table-hover table-bordered" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center table-title"
                                                        v-for="(column, index) in options.columns" v-if="column.isVisible"
                                                        :key="index">
                                                        <template v-if="column.key == 'lc_number'">
                                                            <input
                                                                style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                                v-model="options.filter.lc_number"
                                                                @keyup.enter="getListData()"
                                                                type="text" class="form-control"
                                                                placeholder="Import LC No.">
                                                        </template>
                                                        <template v-else-if="column.key == 'inv_no'">
                                                            <input
                                                                style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                                v-model="options.filter.inv_no"
                                                                @keyup.enter="getListData()"
                                                                type="text" class="form-control" placeholder="Invoice No.">
                                                        </template>
                                                        <template v-else-if="column.key == 'challan_no'">
                                                            <input
                                                                style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                                v-model="options.filter.challan_no"
                                                                @keyup.enter="getListData()"
                                                                type="number" class="form-control" placeholder="Challan No">
                                                        </template>
                                                        <template v-else-if="column.key == 'sup_name'">
                                                            <input
                                                                style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                                v-model="options.filter.sup_name"
                                                                @keyup.enter="getListData()"
                                                                type="text" class="form-control" placeholder="Supplier.">
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                        </template>

                                                        <template
                                                            v-if="column.key == 'lc_number' || column.key == 'inv_no' || column.key == 'package' || column.key == 'transp_doc_no1'">
                                                            <template v-if="column.orderable">
                                                                <span class="pull-right cursor-pointer"
                                                                    style="position: absolute; top: 16px; right: 5px"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right cursor-pointer"
                                                                    style="position: absolute; top: 16px; right: 5px"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right cursor-pointer"
                                                                    style="position: absolute; top: 16px; right: 5px" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                    &#8595;
                                                                </span>
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="column.orderable">
                                                                <span class="pull-right cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                    &#8595;
                                                                </span>
                                                            </template>
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <!--                            @contextmenu.prevent="openAction(row_index)"-->
                                                <!--                            @click="closeAction"-->
                                                <template v-else>
                                                    <template v-if="options.responseData.length > 0">
                                                        <tr v-for="(row, row_index) in options.responseData"
                                                            :key="row_index">
                                                            <td class="text-center"
                                                                v-for="(column, column_index) in options.columns"
                                                                v-if="column.isVisible" :key="column_index">
                                                                <template v-if="column.type === 'sl'">
                                                                    {{ (parseInt(row_index) + parseInt(1)) }}
                                                                </template>
                                                                <template v-else-if="column.type === 'text'">
                                                                    {{ row[column.key] }}
                                                                </template>
                                                                <template v-else-if="column.type === 'link'">
                                                                    <a :href="column.url">{{ row[column.key] }}</a>
                                                                </template>
                                                                <template v-else-if="column.type === 'object'">
                                                                    {{ column.modifier(row[column.key], row) }}
                                                                </template>
                                                                <template v-else-if="column.type === 'component'">
                                                                    <component :is="column.componentName"
                                                                        :value="row[column.key]" :item="row" />
                                                                </template>
                                                                <template v-else-if="column.type === 'label'">
                                                                    <span class="badge" :class="row[column.value] == 1?'bg-success':'bg-warning'">{{ row[column.key] }}</span>
                                                                </template>
                                                                <template v-else-if="column.type === 'action'">
                                                                    <component :is="column.componentName" :item="row"
                                                                        :value="row[column.key]" :row_index="row_index" />
                                                                </template>
                                                                <template v-else-if="column.type === 'custom-html'">
                                                                    <span :class="column.className"
                                                                        v-html="column.modifier(row[column.key], row)"></span>
                                                                </template>

                                                                <template v-else-if="column.type === 'button'">
                                                                    <a style="color: #3490dc" @click="onClickReceive(row)">{{
                                                                        row[column.key] }}</a>
                                                                </template>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row row-pagination" v-if="options.loader === false">
                                <div class="col-sm-12 col-md-12">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination justify-content-end">
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                    <i class="las la-angle-double-left"></i> First
                                                </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                    title="Previous">
                                                    <i class="las la-angle-left"></i>
                                                </a>
                                            </li>

                                            <template
                                                v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                <li class="page-item"
                                                    :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                    <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                        {{ pagination.label }}
                                                    </a>
                                                </li>
                                            </template>


                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" title="Next"
                                                    @click.prevent="getListData(options.links.next)">
                                                    <i class="las la-angle-right"></i>
                                                </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.last)">
                                                    Last <i class="las la-angle-double-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                        </template>
                    </div>
                </div>
            </div>
        </div>
        <!-- Show Modal -->
        <div class="modal fade apps-modal apps-data-modal" id="itemsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;left:5%;width: 65%; border-radius: 10px;min-height: 200px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Challan Details - {{ challan_data.title }} </h4>
                        <hr>
                        <div class="item_section row">
                            <div class='col app-bom-table table-custom-scrollbar' id="po-list-section">
                                <div v-if="challan_data.loader" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                </div>
                                <table v-else class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                    <thead>
                                        <tr class="text-white">
                                            <th>SL</th>
                                            <th>Item Name</th>
                                            <th>Challan Qty</th>
                                            <th>Challan UOM</th>
                                            <th>Weight Qty</th>
                                            <th>Weight UOM</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, k) in challan_data.items">

                                            <td>{{ ++k }}</td>
                                            <td>{{ item.product_name }}</td>
                                            <td class="text-right">{{ item.challan_qty }}</td>
                                            <td>{{ challan_data.uom_list[item.uom_id] || null }}</td>
                                            <td class="text-right">{{ item.weight_qty }}</td>
                                            <td>{{ challan_data.uom_list[item.weight_uom] || null }}</td>
                                        </tr>
                                        <tr v-if="challan_data.items.length > 1">
                                            <td colspan="2" class="text-center"><h4 class="text-center">Total</h4></td>
                                            <td class="text-right"><h4 class="fwb">{{ challan_data.challan.challan_qty }}</h4></td>
                                            <td colspan="3"></td>
                                        </tr>
                                        <tr v-if="challan_data.items.length === 0">
                                            <td colspan="6" class="text-center">No items found!</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div v-if="typeof challan_data.challan !== 'undefined' && challan_data.challan.gate_in_status == 0" class="row">
                            <div class="col pl-0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="storeReceive"> <i class="fa fa-check"></i> Submit &nbsp; </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>

import { http } from "@/http";
export default {
    name: "GateInChallan",
    data() {
        return {
            imageData: [],
            btnLoader: false,
            dialog: false,
            printDialog: false,
            selectedItem: null,
            isLoading: false,
            link: '#',
            challan_data: {
                title: null,
                loader: false,
                challan: {},
                items: [],
                uom_list: []
            },
            errors: {},
            slip_data: {},

            url: window.location.origin,
            dataUrl: window.location.origin + '/mcontrading/gate-in-challan-list-data',
            viewMenu: false,
            top: '0px',
            left: '0px',
            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 20, 30, 50, 100, 'All'
            ],
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Challan No',
                        type: 'text',
                        key: 'challan_no',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Challan Date',
                        type: 'text',
                        key: 'challan_date',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Challan Qty',
                        type: 'button',
                        key: 'challan_qty',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Status',
                        type: 'label',
                        key: 'receive_status',
                        value: 'gate_in_status',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'LC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Gate In No',
                        type: 'text',
                        key: 'gate_in_no',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Gate In Date',
                        type: 'text',
                        key: 'gate_in_date',
                        isVisible: true,
                        orderable: true
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    // csv: window.location.origin + '/store_inventory/gate_in/gate-in-export-csv',
                    // excel: window.location.origin + '/store_inventory/gate_in/gate-in-export-excel',
                    // pdf: window.location.origin + '/store_inventory/gate_in/gate-in-export-pdf',
                    // print: window.location.origin + '/store_inventory/gate_in/gate-in-export-print',
                },
                filter: {
                    lc_no: null,
                    inv_no: null,
                    package: null,
                    bill_no: null
                },
            },
            records: [],
        };
    },
    props: ["data"],
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
        this.getListData()
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function () {
            this.getListData()
        },
    },
    methods: {
        // async downloanDetails() {
        //     await axios.get('store_inventory/gate_in/download-details')

        // },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = Object.values(res.data.data)
                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        },
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request)
            };

            if (type === 'print') {
                this.printFunction(url + '?q=' + JSON.stringify(params))
            } else {
                window.open(url + '?q=' + JSON.stringify(params), '_blank')
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === 'status') {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = '';
                    }
                }
            }
        },
        orderable(column) {
            if (this.defaultOrder === '') {
                this.defaultOrder = 'desc';
                this.setOrderable(column.key, this.defaultOrder)
            } else if (this.defaultOrder === 'desc') {
                this.defaultOrder = 'asc';
                this.setOrderable(column.key, this.defaultOrder)
            } else {
                this.defaultOrder = '';
                this.setOrderable(column.key, this.defaultOrder)
            }
        },
        onClickReceive(item) {
            $('#itemsModal').modal('show');
            this.challan_data = {
                loader: true,
                title: item.challan_no,
                challan: item
            };

            axios.get(this.url + "/mcontrading/gate-in-challan/create", {
                params: { challan_id: item.id }
            })
            .then((response) => { // Use arrow function here
                if (response.data.type === 'success') {
                    this.challan_data.items = response.data.values;
                    this.challan_data.uom_list = response.data.uom_list;
                    this.challan_data.loader = false;
                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch(err => {
                console.log(err);
            });
        },
        storeReceive() {
            if(confirm("Are you sure to receive this challan?"))
            {
                $('.app-loader').show();
                axios.post(this.url + '/mcontrading/gate-in-store', {
                    challan_items: this.challan_data.items,
                    challan_id: this.challan_data.challan.id,
                })
                .then(rsp => {
                    $('.app-loader').hide();
                    if(rsp.data.err == 'success'){
                        $('#itemsModal').modal('hide');
                        this.getListData();
                    }
                    $.notify(rsp.data.msg, rsp.data.err);
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify(error, 'error');
                    console.error(error);
                });
            }
        },
    },
};
</script>
<style scoped>
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
    }

    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }

    .table-title {
        background-color: #089bab;
        color: #ffffff
    }

    .per_page {
        border: 1px solid #089bab;
    }

    .has-search {
        margin-bottom: -5px !important;
    }

    .has-search .form-control-feedback {
        position: absolute;
        z-index: 2;
        display: block;
        width: 2.7rem;
        height: 2.7rem;
        line-height: 2.7rem;
        text-align: center;
        pointer-events: none;
        color: #aaa;
    }

    .has-search .form-control-clear {
        position: relative;
        z-index: 2;
        display: block;
        width: 27.375rem;
        height: 0;
        text-align: center;
        pointer-events: none;
        color: #aaa;
    }

    .search-input {
        border-radius: 20px !important;
        padding-left: 30px !important;
    }
    .app-bom-table{
        min-height: 200px;
        overflow: auto;
    }

    #per-page-dropdown:hover {
        background-color: #089bab !important;
        color: #ffffff !important;
    }

    .scroll {
        height: 140px;
        width: 100%;
        overflow-y: auto;
    }

    .scroll:active::-webkit-scrollbar-thumb,
    .scroll:focus::-webkit-scrollbar-thumb,
    .scroll:hover::-webkit-scrollbar-thumb {
        visibility: visible;
    }

    .scroll::-webkit-scrollbar-thumb {
        background-color: darkgrey;
        visibility: hidden;
    }

    .scroll::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    .row-pagination {
        margin-top: 0px
    }




    /*Scrollable and fixed column table*/

    .table-container {
        width: 100%;
        height: 500px;
        overflow: scroll;
    }

    table th,
    table td {
        white-space: nowrap;
    }

    table tr th {
        position: sticky;
        top: 0;
        z-index: 9;
        background: #089bab;
    }
</style>
