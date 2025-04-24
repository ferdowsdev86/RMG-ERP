<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title">Inventory Transaction Report</span>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.report_type"
                                    label="label"
                                    :reduce="item => item.value"
                                    :filterable="false"
                                    :options="report_type"
                                    id="report_type"
                                    placeholder="Report Type"
                                    @input="checkReportType"
                                >
                                </v-select>
                                <label for="report_type">Report Type</label>
                            </div>
                        </div>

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
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.start_date" class="form-control" id="start-date" required />
                                <label for="start-date" v-text="fields.report_type == 2 ? 'Start Date' : fields.report_type == 3 ? 'End Date' : 'Date'"></label>
                            </div>
                        </div>

                        <div class="col pb-0" v-if="fields.report_type == 2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.end_date" class="form-control" id="end-date" required />
                                <label for="end-date">End Date</label>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.type"
                                    label="label"
                                    :reduce="type => type.value"
                                    :filterable="false"
                                    :options="attributes.types"
                                    id="type"
                                    placeholder="Stock Type"
                                    @input="getSubCategories"
                                >
                                </v-select>
                                <label for="type">Stock Type</label>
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
                                <button type="button" class="btn btn-success" @click="getReport('web')"><i class="fa fa-cogs" aria-hidden="true"></i>Generate</button>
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
                                <div class="row" v-if="tableData.length > 0">
                                    <div class="col-md-3" >
                                        <table class="table">
                                            <tr style="border-top: 1px solid #000;">
                                                <td class="border-bottom-black border-bootom-grey text-left" style="width:100%;font-size:14px;font-weight:bold;border-top: 1px solid #ffffff;padding-top: 0px;">Opeing Yds:</td>
                                                <td class="text-right" style="font-size:16px;border-top: 1px solid #ffffff;padding-top: 0px;"> {{ summery.totalOpeing }}</td>
                                            </tr>
                                            <tr >
                                                <td class="border-bottom-black border-bootom-grey text-left" style="width:100%;font-size:14px;font-weight:bold;">Received Yds(+):</td>
                                                <td class="text-right" style="font-size:16px;"> {{ summery.totalReceived }}</td>
                                            </tr>
                                            <tr >
                                                <td class="border-bottom-black border-bootom-grey text-left" style="width:100%;font-size:14px;font-weight:bold;">Return Yds(+):</td>
                                                <td class="text-right" style="font-size:16px;"> {{ summery.totalRetunQty }}</td>
                                            </tr>
                                            <tr >
                                                <td class="border-bottom-black border-bootom-grey text-left" style="width:100%;font-size:14px;font-weight:bold;">Issue Yds(-):</td>
                                                <td class="text-right" style="font-size:16px;"> {{ summery.totalIssue }}</td>
                                            </tr>
                                            <tr  style="border: 1px solid #ffffff;border-bottom: 1px solid #000;">
                                                <td class="text-right" colspan="2" style="margin-top: 0px;  margin-bottom: 0px;border-top: 2px solid #212529;">  </td>
                                            </tr>
                                            <tr style="border-top: 1px solid #000;">
                                                <td class="border-bottom-black border-bootom-grey text-left" style="width:100%;font-size:14px;font-weight:bold;    border-top: 1px solid #ffffff;padding-top: 0px;">Closing Balance:</td>
                                                <td class="text-right" style="font-size:14px; font-weight:bold;    border-top: 1px solid #ffffff;padding-top: 0px;" > {{ summery.totalClosing }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <div class="row" id="printArea">
                                    <div class="col">
                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick no-wrap-text">
                                            <thead v-if="fields.category == 1">
                                                <tr v-if="headerData.length > 0">
                                                    <th v-for="(col, k) in headerData" :key="k" style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;" width="6%">{{ col.name }}</th>
                                                </tr>
                                            </thead>
                                            <thead v-if="fields.category == 2">
                                                <tr class="bg-primary">
                                                    <th class="vertical-align">SL</th>
                                                    <th class="vertical-align">Unit</th>
                                                    <th class="vertical-align">Category</th>
                                                    <th class="vertical-align">Buyer</th>
                                                    <th class="vertical-align">Order</th>
                                                    <th class="vertical-align">Order Qty</th>
                                                    <th class="vertical-align">Style</th>
                                                    <th class="vertical-align">Color</th>
                                                    <th class="vertical-align">Item</th>
                                                    <th class="vertical-align">UOM</th>
                                                    <th class="vertical-align">Op. Qty</th>
                                                    <th class="vertical-align">RCV Qty</th>
                                                    <th class="vertical-align">Issue Qty</th>
                                                    <th class="vertical-align">RTN Qty</th>
                                                    <th class="vertical-align">Cl. Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="fields.category == 1">
                                                <template v-if="tableData.length > 0">
                                                    <tr v-for="(data, d) in tableData" :key="d">
                                                        <td v-for="(col, e) in headerData" :key="e" :style="col.style && col.style.align ? 'text-align: ' + col.style.align + ';' : 'text-align: left;'">{{ data[col.key] }}</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td :colspan="headerData.length" class="text-center">No Record Found!</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                            <tbody v-if="fields.category == 2">
                                                <template v-if="tableData.length > 0">
                                                    <tr v-for="(data, key) in tableData" :key="key">
                                                        <td>{{ (meta?.current_page * meta?.per_page) - meta?.per_page + key + 1  }}</td>
                                                        <td class="text-center">{{ data.unit }}</td>
                                                        <td class="text-center">Accessories</td>
                                                        <td class="text-center">{{ data.buyer }}</td>
                                                        <td class="text-center">{{ data.order_code }}</td>
                                                        <td class="text-right">{{ numberFormat(data.order_qty, 0, '.', ',') }}</td>
                                                        <td class="text-center">{{ data.stl_no }}</td>
                                                        <td class="text-center">{{ data.color }}</td>
                                                        <td class="text-center">{{ data.item_name }}</td>
                                                        <td class="text-center">{{ data.uom ?? 'Yard' }}</td>
                                                        <td class="text-right">{{ data.inventory_qty + data.stock_qty + data.leftover }}</td>
                                                        <td class="text-right">{{ numberFormat(data.receive, 2, '.', ',') }}</td>
                                                        <td class="text-right">{{ numberFormat(data.issue, 2, '.', ',') }}</td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right">
                                                            {{ (data.inventory_qty + data.stock_qty + data.leftover - data.receive - data.issue) > 0 ? data.inventory_qty + data.stock_qty + data.leftover - data.receive - data.issue : 0 }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td :colspan="headerData.length" class="text-center">No Record Found!</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                        <pagination v-model="page" :records="meta?.total" :per-page="meta?.per_page" @paginate="getPaginate"/>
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
                search: '',
                fields: {
                    report_type: 2,
                    type: null,
                    category: null,
                    item: null,
                    unit: null,
                    store_month: "",
                    start_date: this.attributes.start_date,
                    end_date: this.attributes.end_date
                },
                report_type: [
                    {'label': 'With Specific Date', 'value': 1},
                    {'label': 'With Date Range', 'value': 2},
                    {'label': 'As off', 'value': 3}
                ],
                categories: [],
                items: [],
                summery: [],
                tableData: [],
                _tableData: [],
                headerData: [
                    {'name': 'Serial', 'key': 'serial', },
                    {'name': 'Category', 'key': 'category', },
                    {'name': 'Buyer', 'key': 'buyer', },
                    {'name': 'Order', 'key': 'order_code', },
                    {'name': 'Item Name', 'key': 'item_name', },
                    {'name': 'Receive', 'key': 'receive', },
                    {'name': 'Issue', 'key': 'issue', },
                    {'name': 'Closing Balance', 'key': 'closing',},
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
        computed: {
            fallbackMessge() {
                if (this.tableData.length == 0) {
                    return "No Data Found!";
                }

                return 'Please fill up the form and click on generate button to view report!'
            },
        },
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

                        axios.get(`${this.url}/store_inventory/get-erp-stock-items`, { params: { 'unit': this.fields.unit, 'type': this.fields.type, 'category': this.fields.category, search: search } })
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
            getReport(action) {
                let report_type = this.fields.report_type;
                let start_date = this.fields.start_date;
                let end_date = this.fields.end_date;
                let store_month = this.fields.store_month;
                let type = this.fields.type;
                let data = action != 'web' ?
                                        {action: action, store_month: store_month, type: type, unit: this.fields.unit, category: this.fields.category, item: this.fields.item, report_type: report_type, start_date: start_date, end_date: end_date} :
                                        {store_month: store_month, type: type, unit: this.fields.unit, category: this.fields.category, item: this.fields.item, report_type: report_type, start_date: start_date, end_date: end_date}
                data.page = this.page;
                data.search = this.search;
                console.log(data);
                if (action != 'web') {
                    const query = $.param(data);
                    window.open(`${this.url}/store_inventory/xhr-inventory-transaction?${query}`, '_blank');
                } else {
                    this.loading = true;
                    let src_url = "/store_inventory/xhr-inventory-transaction";
                    let met = "";
                    if(this.fields.category == 2){
                        data.nuk = 1;
                        src_url = "/store_inventory/gate-in-to-inventory-report";
                        met = axios.get(this.url + src_url, {
                            params: data
                        });
                    } else {
                        met = axios.post(this.url + src_url, data);
                    }
                    
                    met.then((response) => {
                            if (response.data.message) {
                                $.notify(response.data.message, 'error');
                            }

                            if (action == 'excel' && response.data.download) {
                                $.notify("Downloading...", 'success');
                                window.open(response.data.download, '_blank');
                            }
                            
                            if(this.fields.category == 2){                                
                                this.tableData = response.data.data;
                                console.log(this.tableData);
                                let sumr = response.data.summary;
                                this.summery.totalReceived = sumr.receive
                                this.summery.totalIssue = sumr.issue;

                                this.links = response.data.data2.links;
                                this.meta = response.data.data2.meta;
                            } else {
                                if (response.data.columns) {
                                    this.headerData = response.data.columns;
                                }

                                if (response.data.data) {
                                    this.tableData = response.data.data.data;
                                }

                                this.links = response.data.data.links;
                                this.meta = response.data.data.meta;
                            }

                            this.tableData = Object.values(this.tableData);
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
    .no-wrap-text th, .no-wrap-text td{
        text-wrap: nowrap;
    }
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
