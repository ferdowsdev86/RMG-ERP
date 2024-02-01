<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">ERP Stock Report</span>
                        </div>

                    </div>
                    <div class="row">

                        <div class="col pb-0">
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

                        <div class="col pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.category"
                                    label="label"
                                    :reduce="category => category.value"
                                    :filterable="false"
                                    :options="categories"
                                    id="category"
                                    placeholder="Category"
                                    @input="getItems"
                                >
                                </v-select>
                                <label for="category">Category</label>
                            </div>
                        </div>

                        <div class="col pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.item"
                                    label="label"
                                    :reduce="item => item.value"
                                    :filterable="false"
                                    :options="items"
                                    id="item"
                                    placeholder="Item"
                                    @search="itemSearch"
                                >
                                </v-select>
                                <label for="item">Item</label>
                            </div>
                        </div>
                     
                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="getReport('web', 1)"><i class="fa fa-cogs" aria-hidden="true"></i>Generate</button>
                                &nbsp;&nbsp; &nbsp;&nbsp; 
                                <button   @click="getReport('excel')" target="_blank" class="btn btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                    <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.product_id === null || fields.store_month === null">
                            <h4 v-if="fields.store_month === null" class="text-center text-red">Please Select Month</h4>
                            <h4 v-if="fields.product_id === null" class="text-center text-red">Please Select Type</h4>
                        </div>
                        <!-- <div v-else-if="po_loading">
                            <h4 class="text-center text-red">No Data Found</h4>
                        </div> -->
                        <div v-else>
                            <div class="row">
                                <div class="col-md-8">
                                    <h1 class="display-5">{{ summery.title }}</h1>
                                </div>
                                <!-- <div class="col-md-4">
                                    <input type="search" class="form-control pull-right" placeholder="Type here to search" v-model="search" @keyup.enter="page = 1; getReport()" />
                                </div> -->
                            </div>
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
                            <div v-else class="">
                                
                                <div class="row" id="printArea">
                                    <div class="col" style="height: calc(100vh - 200px); overflow: auto; margin-top: 5px; padding-top: 0px;">
                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                            <thead>
                                                <tr v-if="headerData.length > 0">
                                                    <th v-for="(col, k) in headerData" :key="k" style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">
                                                        <span :style="col.searchable ? 'display: inline-flex; position: relative': ''">
                                                            <template v-if="col.searchable && col.searchable != null">
                                                                <template v-if="col.searchable.type == 'text'">
                                                                    <input 
                                                                        type="text" 
                                                                        :name="col.key" 
                                                                        v-model="headerData[k].searchable.value" 
                                                                        @keyup.enter="getReport('web', 1)"
                                                                        :placeholder="col.name"
                                                                        style="background-color: #fff; width: 120px;">
                                                                        <span style="position: absolute; top: 4px; right: 5px; cursor: pointer; color: black;" 
                                                                            v-if="headerData[k].searchable.value && headerData[k].searchable.value.length > 0" 
                                                                            @click="headerData[k].searchable.value = null;getReport('web', 1);">
                                                                            <i class="las la-times"></i>
                                                                        </span>
                                                                </template>
                                                                <!-- <template v-if="col.searchable.type == 'datepicker'">
                                                                    <input 
                                                                        type="date" 
                                                                        :name="col.key" 
                                                                        v-model="headerData[k].searchable.value" 
                                                                        :placeholder="col.name"
                                                                        style="background-color: #fff; color: #757575;">
                                                                </template> -->
                                                                <!-- <template v-if="col.searchable.type == 'select'">
                                                                    <div style="min-width: 150px;">
                                                                        <v-select 
                                                                            v-model="headerData[k].searchable.value"
                                                                            label="label"
                                                                            :reduce="(item) => item.value"
                                                                            :options="col.searchable.options"
                                                                            @input="getReport('web')"
                                                                            placeholder="Type to search ...">
                                                                        </v-select>
                                                                    </div>
                                                                </template> -->
                                                            </template>
                                                            <template v-else><span class="text-white">{{ col.name }}</span></template>
                                                            <!-- <template v-if="column.orderable">
                                                                    <span class="ml-2 pull-right cursor-pointer text-white"
                                                                        v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                        @click.prevent="orderable(column)">
                                                                        &#8595;
                                                                    </span>
                                                                <span class="ml-2 pull-right cursor-pointer text-white"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                        &#8593;
                                                                    </span>
                                                                <span class="ml-2 pull-right cursor-pointer text-white"
                                                                    v-else
                                                                    @click.prevent="orderable(column)">
                                                                        &#8593;
                                                                        &#8595;
                                                                    </span>
                                                            </template> -->

                                                        </span>    
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="tableData.length > 0">
                                                    <tr v-for="(data, d) in tableData" :key="d">
                                                        <td v-for="(col, e) in headerData" :key="e">{{ data[col.key] }}</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td :colspan="headerData.length" class="text-center">No Record Found!</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>

                                        <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getPaginate"/>
                                    </div>
                                    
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
    import Pagination from 'vue-pagination-2';

    export default {
        name: "ERPStockReport",
        components: { Pagination },
        props: ["attributes"],
        data() {
            return {
                url: window.location.origin,
                loading: false,
                po_loading: false,
                colSearch: {},
                search: '',
                fields: {
                    report_type: 2,
                    type: null,
                    category: null,
                    item: null,
                    unit: null,
                    store_month: "",
                    start_date: "",
                    end_date: ""
                },
                report_type: [
                    {'label': 'With Specific Date', 'value': 1},
                    {'label': 'With Date Range', 'value': 2},
                    {'label': 'As off', 'value': 3}
                ],
                categories: [{"label":"Fabric", "value": "1"}, {"label": "Accessories", "value": "2"}],
                items: [],
                summery: { title: "ERP Stock Report" },
                tableData: [],
                _tableData: [],
                headerData: [
                    {'name': 'Serial', 'key': 'serial', 'searchable': null },
                    {
                        'name': 'Unit', 
                        'key': 'unit',
                        'searchable': null
                    },
                    {
                        'name': 'Category', 
                        'key': 'itemtype', 
                        'searchable': {
                            'title': 'Category',
                            'type': 'text',
                            // 'type': 'select',
                            // 'options': [
                            //     { 'label': 'Fabrics', 'value': 1 },
                            //     { 'label': 'Accessories', 'value': 2 },
                            // ],
                            'key': 'itemtype',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Buyer', 
                        'key': 'buyer',
                        'searchable': {
                            'title': 'Buyer',
                            'type': 'text',
                            'key': 'buyer',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Order', 
                        'key': 'order', 
                        'searchable': {
                            'title': 'Order',
                            'type': 'text',
                            'key': 'order',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Color', 
                        'key': 'color', 
                        'searchable': {
                            'title': 'Color',
                            'type': 'text',
                            'key': 'color',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Article', 
                        'key': 'article', 
                        'searchable': {
                            'title': 'Article',
                            'type': 'text',
                            'key': 'article',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Item Name', 
                        'key': 'item_name', 
                        'searchable': {
                            'title': 'Item Name',
                            'type': 'text',
                            'key': 'item_name',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Item Code', 
                        'key': 'item_code',  
                        'searchable': {
                            'title': 'Item Code',
                            'type': 'text',
                            'key': 'item_code',
                            'value': null,
                        }
                    },
                    {
                        'name': 'UOM', 
                        'key': 'uom',  
                        'searchable': {
                            'title': 'UOM',
                            'type': 'text',
                            'key': 'uom',
                            'value': null,
                        }
                    },
                    {
                        'name': 'Quantity', 
                        'key': 'qty',  
                        'searchable': null
                    },
                ],
                links: {},
                meta: {
                    per_page: 14,
                    total: 0
                },
                page: 1,
                floors: [],
                urldata: "",
                renderHtml: "",
            };
        },
        computed: {},
        created() {
             this.fields.store_month = this.attributes.current_date;
        },
        methods: {

            itemSearch(search, loading) {
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);

                        this.fields.item = null;
                        this.items = [];
                        this.page = 1;
                        
                        axios.get(`${this.url}/store_inventory/xhr-get-erp-stock-items`, { params: { 'unit': this.fields.unit, 'type': this.fields.type, 'category': this.fields.category, search: search } })
                            .then(res => {
                                this.items = res.data;
                            })
                            .catch(err => {
                                console.log(err)
                                $.notify("Something wrong, please try again!", "error");
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
                
            },
            checkReportType() {
                if (this.fields.report_type == 3) {
                    this.fields.start_date = this.attributes.current_date;
                    // this.fields.end_date = this.attributes.end_date;
                }
                if (this.fields.report_type == 1) {
                    this.fields.start_date = this.attributes.end_date;
                }
                if (this.fields.report_type == 2) {
                    this.fields.start_date = this.attributes.start_date;
                    this.fields.end_date = this.attributes.end_date;
                }
            },
            getItems() {
                this.fields.item = null;
                this.items = [];

                axios.get(`${this.url}/store_inventory/xhr-get-erp-stock-items`, { params: { 'unit': this.fields.unit, 'type': this.fields.type, 'category': this.fields.category } })
                    .then(res => {
                        this.items = res.data;
                    })
                    .catch(err => {
                        console.log(err)
                        $.notify("Something wrong, please try again!", "error");
                    });
            },
            getSubCategories() {
                this.fields.category = null;
                this.categories = [];
                this.fields.item = null;
                this.items = [];

                axios.get(`${this.url}/direct-inventory/get-sub-categories`, { params: { 'type': this.fields.type } })
                    .then(res => {
                        this.categories = res.data;
                    })
                    .catch(err => {
                        console.log(err)
                        $.notify("Something wrong, please try again!", "error");
                    });
            },
            getPaginate(page) {
                this.getReport('web');
            },
            getReport(action, page = false) {
                if (page) {
                    this.page = page;
                }
                let searchables = new Object();
                this.headerData.filter(col => {
                    return col.searchable
                }).map(col => {
                    searchables[col.searchable.key] = col.searchable.value
                });

                let report_type = this.fields.report_type;
                let start_date = this.fields.start_date;
                let end_date = this.fields.end_date;
                let store_month = this.fields.store_month;
                let type = this.fields.type;
                let data = action != 'web' ? 
                                        {action: action, store_month: store_month, type: type, unit: this.fields.unit, category: this.fields.category, item: this.fields.item, report_type: report_type, start_date: start_date, end_date: end_date, searchables} : 
                                        {store_month: store_month, type: type, unit: this.fields.unit, category: this.fields.category, item: this.fields.item, report_type: report_type, start_date: start_date, end_date: end_date, searchables}
                data.page = this.page;
                data.search = this.search;

                if (action != 'web') {
                    const query = $.param(data);
                    window.open(`${this.url}/store_inventory/erp-inventory-stock?${query}`, '_blank');
                } else {
                    this.loading = true;
                    
                    axios.post(this.url + "/store_inventory/erp-inventory-stock", data)
                        .then((response) => {
                            if (response.data.message) {
                                $.notify(response.data.message, 'error');
                            }

                            if (action == 'excel' && response.data.download) {
                                $.notify("Downloading...", 'success');
                                window.open(response.data.download, '_blank');
                            }

                            if (response.data.columns) {
                                this.headerData = response.data.columns;
                            }

                            if (response.data.data) {
                                this.tableData = response.data.data.data;
                            }

                            this.tableData = Object.values(this.tableData);
                            this.links = response.data.data.links;
                            this.meta = response.data.data.meta;

                            if (response.data.summery) {
                                this.summery = response.data.summery;
                            }

                            this.loading = false;
                        })
                        .catch((error) => {
                            $(".app-loader").hide();
                            if (error && error.response && error.response.data && error.response.data.message) {
                                $.notify(error.response.data.message, "error");
                            } else {
                                $.notify("Something wrong, please try again!", "error");
                            }

                            this.loading = false;
                        });
                }
            }
        },
    };
</script>
<style scoped>
    .add-new-line {
        padding-top: 4px !important;
    }
    .prod-relative {
        position: relative;
    }
    .prod-relative button {
        position: absolute;
        left: -8px;
        top: 7px;
        color: #089bab;
        cursor: pointer;
    }

    .table-quick thead tr th {
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .auto_fixed_sec {
        position: sticky;
        top: 45px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        background: #f9f9f9;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .cost_making {
        height: calc(100vh - 305px);
        overflow: auto;
    }
    th {
        /* white-space: nowrap !important; */
        word-wrap: break-word;
    }
    td {
        /* white-space: nowrap !important; */
        word-wrap: break-word;
    }
</style>
