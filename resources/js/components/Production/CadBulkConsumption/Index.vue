<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list">
                <DataTable :dataUrl="dataUrl" :columns="columns" ref="inside" :exports="exports" />
            </div>
        </div>
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-5 d-flex p-0">
                            <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Freight Certificate">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">Order Bulk
                                Consumption
                            </h5>
                        </div>
                        <div class="col-md-7 d-flex p-0" style="justify-content: end;">
                            <button type="button" class="btb btn-sm btn-primary" :disabled="btnDisable"
                                @click="updateBulkConsumption">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o"
                                    aria-hidden="true"></i>
                                Save
                            </button>
                        </div>
                    </div>
                    <form style="position: relative;">
                        <div class="modal-body">
                            <div class="modal-content-result content-result" id="body_result_section">
                                <div class="panel">
                                    <div class="row" v-if="loader">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div class="pageload report-section-fixed">
                                                        <div class="animationLoading">
                                                            <div id="container-loader">
                                                                <div id="one"></div>
                                                                <div id="two"></div>
                                                                <div id="three"></div>
                                                            </div>
                                                            <div id="four"></div>
                                                            <div id="five"></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel-body p-0" v-else>
                                        <div class="container-fluid">
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered table-sm" id="cut-table"
                                                    style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td><b>Order No.</b></td>
                                                            <td><b>: </b>{{ fields.order_code }}</td>
                                                            <td><b>Order Unit.</b></td>
                                                            <td><b>:
                                                                </b>{{ unit_list[fields.unit_id].hr_unit_short_name }}
                                                            </td>
                                                            <td><b>Production Unit</b></td>
                                                            <td><b>:
                                                                </b>{{ unit_list[fields.prod_unit].hr_unit_short_name }}
                                                            </td>
                                                            <td><b>Order Qty</b></td>
                                                            <td class="font-weight-bold"><b>: </b>{{ fields.order_qty }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Buyer</b></td>
                                                            <td><b>: </b>{{ buyer_list[fields.mr_buyer_b_id]?.b_name }}
                                                            </td>
                                                            <td><b>Brand</b></td>
                                                            <td><b>: </b>{{ brand_list[fields.mr_brand_br_id]?.br_name }}
                                                            </td>
                                                            <td><b>Style</b></td>
                                                            <td><b>: </b>{{ fields.style?.stl_no }}</td>
                                                            <td><b>Cost. Consumption</b></td>
                                                            <td class="font-weight-bold"><b>: </b>{{ fields.cost_cons }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Season</b></td>
                                                            <td><b>:
                                                                </b>{{ season_list[fields.mr_season_se_id]?.se_name }}
                                                            </td>
                                                            <td><b>Order Delivery Date</b></td>
                                                            <td><b>: </b>{{ fields.order_delivery_date }}</td>
                                                            <td><b>Booking Width</b></td>
                                                            <td><b>: </b>{{ fields.booking_width }}</td>
                                                            <td><b>Bulk Consumption</b></td>
                                                            <td class="font-weight-bold"><b>: </b>{{ avgBulkConumption
                                                                }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>PCD</b></td>
                                                            <td><b>: </b>{{ fields.pcd }}</td>
                                                            <td><b>Total</b></td>
                                                            <td><b>: </b>{{ fields.total_po }}</td>
                                                            <td colspan="4"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-start">
                                                <div class="card border flex-grow-1 m-2"
                                                    v-for="(color, i) in fields.colors" :key="i"
                                                    style="min-width: 300px;">

                                                    <div class="card-header"
                                                        style="background: #e3e8ed;position: relative;">

                                                        <div class="d-flex justify-content-between">
                                                            <div class="font-weight-bold">Color: {{ color.name }}</div>
                                                            <div class="font-weight-bold">Total PO Qty:
                                                                {{color.sizes.reduce((total, { size_order_qty }) =>
                                                                parseInt(total) + parseInt(size_order_qty||0),0)}}</div>
                                                            <div>
                                                                <div class="form-group has-float-label mb-0">
                                                                    <input type="text" min="0" :id="`con_${i}`"
                                                                        class="form-control text-right bg-white"
                                                                        style="height: 25px !important;"
                                                                        placeholder="Bulk Consumption"
                                                                        v-model="color.bulk_consumption" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-bordered table-sm" id="cut-table"
                                                            style="width:100%;margin: 0 auto;">
                                                            <thead>
                                                                <tr
                                                                    v-if="typeof color.size_category !== 'undefined' && Object.values(color.size_category).length > 1">
                                                                    <th colspan="3" class="text-right sticky-head">
                                                                        &nbsp;</th>
                                                                    <th class="text-center sticky-head" :colspan="cols"
                                                                        v-for="(cols, k) in color.size_colspan"
                                                                        :style="k === 'REG' ? 'background:#fffbe6; border:1px solid #d7cc88' : 'background:#e6e8ff; border: 1px solid #a8ade3'"
                                                                        :key="k">{{ k }}</th>
                                                                </tr>
                                                                <tr v-if="Object.values(color.inseams).length > 0">
                                                                    <th colspan="3" class="text-right sticky-head">
                                                                        <b>Inseam</b>
                                                                    </th>
                                                                    <th v-for="(inseam, i) in color.inseams" :key="i"
                                                                        :colspan="inseam.colspan"
                                                                        class="text-center sticky-head">
                                                                        {{ inseam.group_no }}</th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="3"
                                                                        class="text-right sticky-head1  bg-primary">
                                                                        <b>Size</b>
                                                                    </th>
                                                                    <th v-for="(size, i) in color.sizes" :key="i"
                                                                        class="text-center sticky-head1  bg-primary">
                                                                        {{ size.size_no }}</th>
                                                                </tr>
                                                                <tr v-if="color.sizes.length == 0">
                                                                    <td class="text-center"><h4>No size found!</h4></td>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="3" class="text-right sticky-head1">
                                                                        <b>Quantity</b>
                                                                    </th>
                                                                    <td v-for="(size, i) in color.sizes" :key="i"
                                                                        class="text-center sticky-head1">
                                                                        {{ size.size_order_qty }}</td>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Other BOM Items Section -->
                                            <div v-if="fields.others_ord_bom_cost_bk && Object.keys(fields.others_ord_bom_cost_bk).length > 0"
                                                class="mt-4">
                                                <h5 class="mb-2"
                                                    style="background: #f0f0f0; padding: 8px; border-left: 4px solid #007bff;">
                                                    Others</h5>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-sm" style="width:100%;">
                                                        <thead>
                                                            <tr class="bg-primary text-white text-center">
                                                                <th width="5%">#</th>
                                                                <th width="25%">Item Name</th>
                                                                <th width="20%">Supplier</th>
                                                                <th width="15%">Article</th>
                                                                <th width="15%">Unit Consumption</th>
                                                                <th width="20%">Bulk Consumption</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(item, index) in Object.values(fields.others_ord_bom_cost_bk)"
                                                                :key="item.bom_cost_bk_id">
                                                                <td class="text-center">{{ index + 1 }}</td>
                                                                <td class="text-center">{{ item.item_name }}</td>
                                                                <td class="text-center">{{ item.sup_name }}</td>
                                                                <td class="text-center">{{ item.art_name }}</td>
                                                                <td class="text-center">{{
                                                                    parseFloat(item.unit_consumption).toFixed(4) }}</td>
                                                                <td class="text-center">
                                                                    <input type="number" step="any" min="0"
                                                                        class="form-control form-control-sm text-right"
                                                                        style="width: 200px; margin: 0 auto;"
                                                                        v-model="item.bulk_consumption"
                                                                        placeholder="Bulk Consumption" />
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot v-if="totalOtherBomQty > 0">
                                                            <tr class="bg-light">
                                                                <td colspan="5" class="text-right font-weight-bold">
                                                                    Total Bulk Quantity:</td>
                                                                <td class="text-right font-weight-bold">{{
                                                                    totalOtherBomQty.toFixed(4) }}</td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>


                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "CadBulkConsumption",
    components: {
        DataTable
    },
    props: [
        'unit_list',
        'buyer_list',
        'brand_list',
        'season_list'
    ],
    data() {
        return {
            base_url: window.location.origin,
            loader: false,
            dialog: false,
            btnDisable: false,
            btnLoader: false,
            modalType: 'Add',
            modalTitle: '',
            selectedOrderID: '',
            fields: { sizes: [], bulk_consumption: '' },
            dataUrl: "/production/cad-bulk-consumption-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Order No",
                    type: "text",
                    key: "order_consumption_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => row.unit_id ? this.unit_list[row.unit_id]?.hr_unit_short_name : null
                },
                {
                    title: "Prod Unit",
                    type: "select",
                    options: [],
                    key: "prod_unit",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => row.prod_unit ? this.unit_list[row.prod_unit]?.hr_unit_short_name : null
                },
                {
                    title: "Buyer",
                    type: "select",
                    options: [],
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.buyer_list[row.mr_buyer_b_id]?.b_name
                },
                {
                    title: "Brand",
                    type: "select",
                    options: [],
                    key: "mr_brand_br_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.brand_list[row.mr_brand_br_id]?.br_name
                },
                {
                    title: "Season",
                    type: "select",
                    options: [],
                    key: "mr_season_se_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.season_list[row.mr_season_se_id]?.se_name
                },

                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.style?.stl_no
                },
                {
                    title: "Qty",
                    type: "text",
                    key: "order_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                },
                {
                    title: "ODD",
                    type: "daterange",
                    key: "order_delivery_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                // {
                //     title: "PCD",
                //     type: "daterange",
                //     key: "pcd",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '90px',
                // },
                {
                    title: "Bulk Consumption",
                    type: "text",
                    key: "bulk_consumption",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                    //                     render: row => row?.bulk_consumption.length > 0 ? row.color_bulk_consumption.map(item => parseFloat(item.pivot.bulk_consumption))
                    //   .filter(consumption => consumption > 0)
                    //   .reduce((acc, value, _, array) => parseFloat(acc) + parseFloat(value) / array.length, 0) : null
                },
                {
                    title: "Status",
                    type: "custom-html",
                    key: "bulk_consumption",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                    render: row => row?.color_bulk_consumption.length > 0 ? '<span class="badge badge-success">Complete</span>' : '<span class="badge badge-warning">Pending</span>'
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            viewMenu: false,
            top: '0px',
            left: '0px',
            index: ''

        };
    },
    created() {
        const unitOptions = Object.values(this.unit_list).map((item) => ({ value: item.hr_unit_id, label: item.hr_unit_short_name }));
        const buyerOptions = Object.values(this.buyer_list).map((item) => ({ value: item.b_id, label: item.b_name }));
        const brandOptions = Object.values(this.brand_list).map((item) => ({ value: item.br_id, label: item.br_name }));
        const seasonOptions = Object.values(this.season_list).map((item) => ({ value: item.se_id, label: item.se_name }));
        const unitColumn = this.columns.find(column => column.key === 'unit_id');
        const prodUnitColumn = this.columns.find(column => column.key === 'prod_unit');
        const buyerUnitColumn = this.columns.find(column => column.key === 'mr_buyer_b_id');
        const brandUnitColumn = this.columns.find(column => column.key === 'mr_brand_br_id');
        const seasonUnitColumn = this.columns.find(column => column.key === 'mr_season_se_id');
        if (unitColumn) {
            unitColumn.options = unitOptions;
        }
        if (prodUnitColumn) {
            prodUnitColumn.options = unitOptions;
        }
        if (buyerUnitColumn) {
            buyerUnitColumn.options = buyerOptions;
        }
        if (brandUnitColumn) {
            brandUnitColumn.options = brandOptions;
        }
        if (seasonUnitColumn) {
            seasonUnitColumn.options = seasonOptions;
        }
    },
    computed: {
        /*avgBulkConumption() {
            const total = this.fields.colors.filter(item => parseFloat(item.bulk_consumption) > 0).length;
            if (total > 0) {
                let total_clr_qty = 0, total_fab_qty = 0;
                this.fields.colors.filter(item => parseFloat(item.bulk_consumption) > 0).forEach(color => {
                    let clr_qty = parseInt(color.sizes.reduce((total, { size_order_qty }) => parseInt(total) + parseInt(size_order_qty || 0), 0));
                    total_clr_qty += parseInt(clr_qty);
                    total_fab_qty += parseInt(Math.round(parseInt(clr_qty) * parseFloat(color.bulk_consumption || 0)));
                });
                console.log(total_clr_qty, total_fab_qty);

                this.fields.bulk_consumption = parseInt(total_fab_qty) > 0 && parseInt(total_clr_qty) > 0 ? (parseInt(total_fab_qty) / parseInt(total_clr_qty)).toFixed(3) : 0;
                return this.fields.bulk_consumption;
            }
            return 0;
        }*/
        avgBulkConumption() {
            const validColors = this.fields.colors.filter(
                item => item.bulk_consumption !== null && item.bulk_consumption !== undefined && item.bulk_consumption !== ""
            );

            const total = validColors.length;

            if (total === 0) {
                this.fields.bulk_consumption = 0;
                return 0;
            }

            const sum = validColors.reduce((acc, item) => {
                return acc + parseFloat(item.bulk_consumption || 0);
            }, 0);

            this.fields.bulk_consumption = (sum / total).toFixed(3);
            return this.fields.bulk_consumption;
        }
          
    },
    methods: {

        // async showOrderPOSize(order,index)
        // {
        //     this.dialog = true;
        //     this.loader = true;
        //     this.btnDisable = this.btnLoader = false;
        //     await axios
        //         .get(`/production/cad-bulk-consumption-order-data/${order.order_id}`)
        //         .then((response) => {
        //             this.index = index;
        //             this.fields = {...order,bulk_consumption:order.bulk_consumption,cost_cons:response.data.cost_cons,colors:response.data.colors,booking_width:response.data.booking_width,total_po:response.data.total_po, others_ord_bom_cost_bk:response.data.others_ord_bom_cost_bk};
        //             delete this.fields.actions;

        //             this.loader = false;
        //         });
        // },
        async showOrderPOSize(order, index) {
            this.dialog = true;
            this.loader = true;
            this.btnDisable = this.btnLoader = false;
            await axios
                .get(`/production/cad-bulk-consumption-order-data/${order.order_id}`)
                .then((response) => {
                    this.index = index;
                    this.fields = {
                        ...order,
                        bulk_consumption: order.bulk_consumption,
                        cost_cons: response.data.cost_cons,
                        colors: response.data.colors,
                        booking_width: response.data.booking_width,
                        total_po: response.data.total_po,
                        others_ord_bom_cost_bk: response.data.others_ord_bom_cost_bk || {}
                    };

                    // Initialize bulk_consumption for colors if not set
                    if (this.fields.colors && this.fields.colors.length) {
                        this.fields.colors.forEach(color => {
                            if (!color.bulk_consumption) {
                                color.bulk_consumption = '';
                            }
                        });
                    }

                    // Initialize bulk_consumption for other BOM items if not set
                    if (this.fields.others_ord_bom_cost_bk) {
                        Object.values(this.fields.others_ord_bom_cost_bk).forEach(item => {
                            if (!item.bulk_consumption) {
                                item.bulk_consumption = '';
                            }
                        });
                    }

                    delete this.fields.actions;
                    this.loader = false;
                })
                .catch((error) => {
                    this.loader = false;
                    $.notify('Error loading order data', 'error');
                });
        },
        // async updateBulkConsumption() {
        //     if (this.btnDisable) {
        //         return;
        //     }
        //     this.btnDisable = this.btnLoader = true;
        //     const empty_consumption = this.fields.colors.filter(item => parseFloat(item.bulk_consumption) <= 0 || !item.bulk_consumption).length;
        //     // if(empty_consumption > 0)
        //     // {
        //     //     $.notify('Please enter consumption','error');
        //     // }else{
        //     await axios
        //         .post(`/production/cad-bulk-consumption-update`, { order_id: this.fields.order_id, bulk_consumption: this.fields.bulk_consumption, colors: this.fields.colors.map(item => ({ clr_id: item.clr_id, bulk_consumption: item.bulk_consumption, item_id: item.mr_cat_item_id })) })
        //         .then((response) => {
        //             this.btnDisable = this.btnLoader = false;
        //             $.notify(response.data.message, response.data.status);
        //             if (response.data.status === 'success') {
        //                 this.$refs.inside.getListData();
        //                 this.dialog = false;
        //             }
        //         });
        //     // }

        // }

        async updateBulkConsumption()
        {
            if(this.btnDisable)
            {
                return;
            }
            this.btnDisable = this.btnLoader = true;
            
            // Prepare the data for API call
            const payload = {
                order_id: this.fields.order_id,
                bulk_consumption: this.fields.bulk_consumption,
                colors: this.fields.colors.map(color => ({
                    clr_id: color.clr_id,
                    item_id: color.item_id,
                    bulk_consumption: color.bulk_consumption
                    // Remove item_id from here as it's not needed for colors
                }))
            };
            
            // If you have other BOM items to save
            if (this.fields.others_ord_bom_cost_bk && Object.keys(this.fields.others_ord_bom_cost_bk).length > 0) {
                payload.other_items = Object.values(this.fields.others_ord_bom_cost_bk).map(item => ({
                    bom_cost_bk_id: item.bom_cost_bk_id,
                    item_id: item.mr_cat_item_id,
                    bulk_consumption: item.bulk_consumption
                }));
            }
            
            await axios
                .post(`/production/cad-bulk-consumption-update`, payload)
                .then((response) => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(response.data.message, response.data.status);
                    if(response.data.status === 'success')
                    {
                        this.$refs.inside.getListData();
                        this.dialog = false;
                    }
                })
                .catch((error) => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify('An error occurred while saving', 'error');
                });
        }
    }
};
</script>
<style scoped>
#operationModal .modal-content {
    box-shadow: none !important;
}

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

.card {
    flex: 1 1 auto;
    margin: 10px;
}

#cut-table th,
#cut-table td,
#cut-table th b,
#cut-table td b {
    font-size: 10px;
}

.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: #723131;
    padding: 0px 5px;
    color: white;
    border-radius: 3px;
}
</style>
