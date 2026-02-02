<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-heading" style="padding: 0; border: 0;">
                        <a @click="relocationModal = true" class="btn btn-sm btn-success top-right-btn" title="Roll relocation another challan">
                            <i class="fa fa-exchange"></i> Order Sync
                        </a>
                    </div>
                <div class="panel-body">
                    <div class="row">
                        
                        <div class="col-sm-10 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.orders" :filterable="false"
                                    :options="orderList" label="order_code" :reduce="(order) => order.order_id" multiple
                                    @search="onOrderSearch"
                                    placeholder="Search order No. ...">
                                </v-select>
                                <label for="order">Order</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-2 pb-0">
                            <button type="button" class="btn btn-outline-success btn-sm" @click="getOrdersInfo" :disabled="disableBtn"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="resultFlag" class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
            <div v-else class="panel">
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm c-table table-striped" id="app-table">
                            <thead class="text-center">
                                <tr>
                                    <th rowspan="2" class="vertical-align bg-primary">Item</th>
                                    <th colspan="4" class="text-center bg-success">Inventory Table</th>
                                    <th colspan="4" class="text-center bg-warning">Stock Table</th>
                                    <th rowspan="2" class="vertical-align bg-primary">Action</th>
                                </tr>
                                <tr>
                                    <th nowrap class="bg-success">Inv Qty</th>
                                    <th nowrap class="bg-success">Stock Qty</th>
                                    <th nowrap class="bg-success">Booking Qty</th>
                                    <th nowrap class="bg-success">LeftOver Qty</th>
                                    <th nowrap class="bg-warning">Inv Qty</th>
                                    <th nowrap class="bg-warning">Stock Qty</th>
                                    <th nowrap class="bg-warning">Booking Qty</th>
                                    <th nowrap class="bg-warning">LeftOver Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="order in resultData">
                                    <tr>
                                        <td colspan="10"><h4>Order No: {{ order.order_code }}, Order Qty: {{ order.order_qty }}</h4></td>
                                    </tr>
                                    <tr v-for="item in order.items">
                                        <td>{{ item.item_name }}</td>
                                        <td :class="parseFloat(item.inv_qty) !== parseFloat(item.st_inv_qty)?'bg-danger':''">{{ item.inv_qty }}</td>
                                        <td :class="parseFloat(item.stock_qty) !== parseFloat(item.st_stock_qty)?'bg-danger':''">{{ item.stock_qty }}</td>
                                        <td :class="(parseFloat(item.booking_qty) > 0 || parseFloat(item.st_booking_qty) > 0) && parseFloat(item.booking_qty) !== parseFloat(item.st_booking_qty)?'bg-danger':''">{{ item.booking_qty }}</td>
                                        <td :class="parseFloat(item.leftover_qty) !== parseFloat(item.st_leftover_qty)?'bg-danger':''">{{ item.leftover_qty }}</td>
                                        <td>{{ item.st_inv_qty }}</td>
                                        <td>{{ item.st_stock_qty }}</td>
                                        <td>{{ item.st_booking_qty }}</td>
                                        <td>{{ item.st_leftover_qty }}</td>
                                        <td>
                                            <!-- action -->
                                            <a @click="itemSync(item)" class="btn btn-sm btn-outline-success"><i class="fa fa-refresh" aria-hidden="true"></i> Sync</a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</template>

<script>
    
    export default {
        name: "SyncOrder",
        components: { 
            // 
        },
        data() {
            return {
                pageLoader: false,
                resultFlag: false,
                disableBtn: false,
                orderList: [],
                fields: {
                    orders: null
                },
                resultData: null
            };
        },

        created() {
            //
        },

        methods: {
            onOrderSearch(search, loading) {
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.orderList = [];
                        axios.get(`/merch/search/buyer-order-info-list`, {
                                params: {
                                    search_text: search,
                                    in_orders: this.fields.orders
                                }
                            })
                            .then((rsp) => {
                                this.orderList = rsp.data;
                                // console.log(this.orderList);
                            })
                            .catch((error) => {
                                console.log(error);
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            getOrdersInfo() {
                if(this.fields.orders.length > 0) {
                    this.resultFlag = true;
                    axios.get(`/store_inventory/support/sync-order-info`, {
                        params: {
                            order_ids: this.fields.orders
                        }
                    })
                    .then((response) => {
                        if(response.data.type == 'success') {
                            this.resultData = response.data.values;
                            this.resultFlag = false;
                        }else{
                            $.notify(response.data.message, response.data.type)
                        }
                    })
                }else{
                    $.notify('Please choose order', 'error');
                }
            }, 
            itemSync(item) {
                $('.app-loader').show();
                axios.post(`/store_inventory/support/sync-order-item`, item)
                .then((response) => {
                    $('.app-loader').hide();
                    // console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type == 'success') {
                        this.getOrdersInfo();
                    }
                })
            }
        },
    };
</script>
<style scoped>
    
</style>
