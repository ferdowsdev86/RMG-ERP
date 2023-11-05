<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.order_id" :options="attributes.order_list" label="order_code" :reduce="order => order.order_id" multiple placeholder="Choose Order..." id="order"> </v-select>
                                <label for="order">Order</label>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i>Generator</button>
                        </div>
                    </div>
                </div>
            </div>

            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div v-if="fields.order_id === 0">
                            <h4 v-if="fields.order_id === 0" class="text-center text-red">Please Select Order</h4>
                        </div>
                        <div v-else-if="po_loading">
                            <h4 class="text-center text-red">No Data Found</h4>
                        </div>
                        <div v-else>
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
                                    <div class="col-12">
                                        <div class="table-responsive" id="printArea">
                                            <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                                                <template v-for="( order, o_key ) in resultData">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" colspan="4" class="bg-primary">ORDER NO: {{ order.order_code }}</th>
                                                            <th scope="col" colspan="3" class="bg-primary">ORDER QTY:{{ order.order_qty }}</th>
                                                            <th scope="col" colspan="3" class="bg-primary">BUYER: {{ order.buyer }}</th>
                                                            <th scope="col" colspan="4" class="bg-primary">STYLE: {{ order.stl_no }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th scope="col" class="bg-info text-center" width="2%">SL.</th>
                                                            <th scope="col" class="bg-info" width="10%">ITEM</th>
                                                            <th scope="col" class="bg-info" width="15%">UOM</th>
                                                            <th scope="col" class="bg-info" width="15%">TOTAL CONSUMPTION</th>
                                                            <th scope="col" class="bg-info" width="15%">SUPPLIER NANE</th>
                                                            <th scope="col" class="bg-info" width="15%">BOOKING STATUS</th>
                                                            <th scope="col" class="bg-info" colspan="7" width="25%">DEPEND ON</th>
                                                            <th scope="col" class="bg-info text-center" width="3%">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-for="( bm_data, b_key ) in order.ord_bom_cost_bk">
                                                            <tr>
                                                                <th scope="row" class="text-center">{{ b_key + 1 }}</th>
                                                                <td>{{ bm_data.item_name }}</td>
                                                                <td>{{ bm_data.uom }}</td>
                                                                <td>
                                                                    {{ parseFloat(parseFloat(bm_data.consumption) + parseFloat(parseFloat(parseFloat(bm_data.consumption) * parseFloat(parseFloat(bm_data.extra_percent) / 100)))).toFixed(2) }}
                                                                </td>
                                                                <td>{{ bm_data.supplier_name }}</td>
                                                                <td>
                                                                    <template v-if="bm_data.booking_status==0">Full</template>
                                                                    <template v-if="bm_data.booking_status==2">Partial</template>
                                                                    <template v-if="bm_data.booking_status==1">Initial</template>
                                                                </td>
                                                                <td colspan="7">
                                                                    <v-select v-model="bm_data.depends_on" :options="dependency" label="value" :reduce="types=>types.key" id="depend_on_id"> </v-select>
                                                                </td>
                                                                <td class="text-center">
                                                                    <input type="checkbox" v-model="select_bom" :value="bm_data" />
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </template>
                                                <br>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-12 text-center" v-if="select_bom.length !== 0">
                                        <button type="button" class="btn btn-info btn-md" @click="bookingStatusUpdate(0)">Full</button>
                                        <button type="button" class="btn btn-danger btn-md" @click="bookingStatusUpdate(2)">Partial</button>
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
    export default {
        name: "support_bom",
        components: {},
        props: ["attributes"],
        data() {
            return {
                po_loading: false,
                loading: false,
                fields: {
                    order_id: [],
                },
                saveAllData: {
                    select_bom: [],
                    booking_status: "",
                },
                select_bom: [],
                resultData: [],
                dependency: [
                    { key: "0", value: "None" },
                    { key: "1", value: "Color" },
                    { key: "2", value: "Size" },
                    { key: "3", value: "Color & Size" },
                    { key: "4", value: "Country" },
                    { key: "5", value: "PO" },
                    { key: "6", value: "Waist Wise" },
                ],
            };
        },

        computed: {},
        created() {},
        methods: {
            bookingFilter() {
                let flag = 0;
                let message = "Something wrong, please try again!";
                if (this.fields.order_id.length === 0) {
                    flag = 1;
                    message = "Order fields is required";
                }
                if (flag === 0) {
                    this.filterBookSearch();
                } else {
                    $.notify(message, "error");
                }
            },
            filterBookSearch() {
                this.loading = true;
                axios
                    .get("/merch/support/support_bom_data", {
                        params: this.fields,
                    })
                    .then((response) => {
                        this.resultData = response.data;
                        this.loading = false;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            },
            bookingStatusUpdate(booking_status) {
                let flag = 0;
                let message = "Something wrong, please try again!";
                if (this.select_bom.length === 0) {
                    flag = 1;
                    message = "Selected Item Empty";
                }
                if (flag === 0) {
                    this.loading = true;
                    this.saveAllData.select_bom = this.select_bom;
                    this.saveAllData.booking_status = booking_status;
                    console.log(this.saveAllData);
                    axios.post("/merch/support/support_bom", this.saveAllData).then((response) => {
                        this.loading = false;
                        if (response.data.status === true) {
                            this.filterBookSearch();
                        }
                        this.saveAllData = {
                            select_bom: [],
                            booking_status: "",
                        };

                        this.select_bom = [];

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } else {
                    $.notify(message, "error");
                }
            },
        },
        mounted() {},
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
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
</style>
