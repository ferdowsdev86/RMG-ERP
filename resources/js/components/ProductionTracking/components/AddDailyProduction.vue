<template>
    <div class="">
        <div class="row mt-3 border-bottom"
             v-for="(style_info, index) in $parent.fields.style_info_details" :key="index">
            <div class="col-sm-12 col-md-11">
                <div class="row">
                    <div class="col-sm-12 col-md-6 px-1">
                        <div
                            class="form-group m-0 has-float-label select-search-group">
                            <v-select v-model="style_info.mr_operation_type_id"
                                      :options="$parent.operation_types"
                                      label="opr_name"
                                      :reduce="operation_type=>operation_type.opr_id"
                                      id="mr_operation_type_id"
                                      placeholder="Type to search type ..."
                                      required
                                      @input="setWashingType(style_info,index)"
                            >
                                <template slot="no-options">
                                    Type to search type ...
                                </template>
                            </v-select>
                            <label for="mr_operation_type_id">Operation Type <span
                                class="text-danger">*</span></label>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.mr_operation_type_id`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.mr_operation_type_id`][0]
                                }}</small>
                        </div>
                    </div>
                    <div v-if="checkIsWash(style_info)"
                         class="col-sm-12 col-md-6 my-auto">
                        <div
                            class="form-group d-flex my-auto">
                            <label>Washing Status : </label>
                            <div class="ml-3">
                                <div class="form-check form-check-inline">
                                    <input v-model="style_info.washing_status"
                                           class="form-check-input" type="radio"
                                           id="Send" value="Send" checked
                                           style="pointer-events: none;">
                                    <label class="form-check-label">Send</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input v-model="style_info.washing_status"
                                           class="form-check-input" type="radio"
                                           id="Received" value="Received"
                                           style="pointer-events: none;">
                                    <label class="form-check-label">Received</label>
                                </div>
                            </div>
                            <!--                                                                <v-select v-model="style_info.washing_status"-->
                            <!--                                                                          :options="['Send','Received']"-->
                            <!--                                                                          label="order_code"-->
                            <!--                                                                          :reduce="status=>status"-->
                            <!--                                                                          placeholder="Type to Status ..."-->
                            <!--                                                                          required-->
                            <!--                                                                          @input=" $parent.errors[`style_info_details.${index}.status`]=[]">-->
                            <!--                                                                    <template slot="no-options">-->
                            <!--                                                                        Type to search Status ...-->
                            <!--                                                                    </template>-->
                            <!--                                                                </v-select>-->

                            <small
                                v-if="$parent.errors[`style_info_details.${index}.washing_status`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.washing_status`][0]
                                }}</small>
                        </div>
                    </div>
                    <div v-else class="col-sm-12 col-md-6 my-auto">
                        <div
                            class="form-group d-flex my-auto">
                            <label>Status : </label>
                            <div class="ml-3">
                                <div class="form-check form-check-inline">
                                    <input v-model="style_info.status"
                                           class="form-check-input" type="radio"
                                           id="In" value="In"
                                           style="pointer-events: none;">
                                    <label class="form-check-label">In</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input v-model="style_info.status"
                                           class="form-check-input" type="radio"
                                           id="Out" value="Out"
                                           style="pointer-events: none;">
                                    <label class="form-check-label">Out</label>
                                </div>

                            </div>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.washing_status`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.washing_status`][0]
                                }}</small>
                        </div>
                        <!--                                                            <div-->
                        <!--                                                                class="form-group m-0 has-float-label select-search-group">-->
                        <!--                                                                <v-select v-model="style_info.status"-->
                        <!--                                                                          :options="['In','Out']"-->
                        <!--                                                                          label="order_code"-->
                        <!--                                                                          :reduce="status=>status"-->
                        <!--                                                                          placeholder="Type to Status ..."-->
                        <!--                                                                          required-->
                        <!--                                                                          disabled-->
                        <!--                                                                          @input=" $parent.errors[`style_info_details.${index}.status`]=[]">-->
                        <!--                                                                    <template slot="no-options">-->
                        <!--                                                                        Type to search Status ...-->
                        <!--                                                                    </template>-->
                        <!--                                                                </v-select>-->
                        <!--                                                                <label for="orders">Status <span-->
                        <!--                                                                    class="text-danger">*</span></label>-->
                        <!--                                                                <small-->
                        <!--                                                                    v-if="$parent.errors[`style_info_details.${index}.status`]"-->
                        <!--                                                                    class="text-danger">{{-->
                        <!--                                                                        $parent.errors[`style_info_details.${index}.status`][0]-->
                        <!--                                                                    }}</small>-->
                        <!--                                                            </div>-->
                    </div>

                    <div class="col-sm-12 col-md-6 px-1">
                        <div
                            class="form-group m-0 has-float-label select-search-group">
                            <v-select v-model.trim="style_info.stl_id"
                                      :options="$parent.mr_styles"
                                      label="stl_no"
                                      @input="getPO(style_info,index)"
                                      :reduce="mr_style=>mr_style.stl_id"
                                      id="stl_id"
                                      placeholder="Type to search style ..."
                                      required
                                      :disabled="!style_info.mr_operation_type_id"
                            >
                                <template slot="no-options">
                                    Type to search style ...
                                </template>
                            </v-select>
                            <label for="stl_id">Styles <span
                                class="text-danger">*</span></label>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.stl_id`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.stl_id`][0]
                                }}</small>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 px-1">
                        <div
                            class="form-group m-0 has-float-label select-search-group">
                            <v-select v-model.trim="style_info.po_id"
                                      :disabled="style_info.purchase_orders.length === 0"
                                      :options="style_info.purchase_orders"
                                      label="po_no"
                                      @input="getColorsPOWise(style_info,index)"
                                      :reduce="purchase_order=>purchase_order.po_id"
                                      id="orders" placeholder="Type to po ..."
                                      required

                            >
                                <template slot="no-options">
                                    Type to search po ...
                                </template>
                            </v-select>
                            <label for="orders">PO <span
                                class="text-danger">*</span></label>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.po_id`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.po_id`][0]
                                }}</small>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 px-1">
                        <div
                            class="form-group m-0 has-float-label select-search-group">
                            <v-select v-model="style_info.order_id"
                                      :disabled="style_info.orders.length === 0"
                                      :options="style_info.orders"
                                      label="order_code"
                                      :reduce="order=>order.order_id"
                                      id="orders"
                                      @input="getColorOrderWise(style_info,index)"
                                      placeholder="Type to order ..."
                                      required>
                                <template slot="no-options">
                                    Type to search order ...
                                </template>
                            </v-select>
                            <label for="orders">Orders <span
                                class="text-danger">*</span></label>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.order_id`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.order_id`][0]
                                }}</small>
                        </div>
                    </div>


                    <div class="col-sm-12 col-md-6 px-1">
                        <div
                            class="form-group m-0 has-float-label select-search-group">
                            <v-select v-model="style_info.clr_id"
                                      :disabled="style_info.colors.length === 0"
                                      :options="style_info.colors"
                                      label="clr_name"
                                      @input="getPoQtyColorWise(style_info,index)"
                                      :reduce="material_color=>material_color.clr_id"
                                      id="colors"
                                      placeholder="Type to color ..."
                                      required>
                                <template slot="no-options">
                                    Type to search color ...
                                </template>
                            </v-select>
                            <label for="colors">Colors <span
                                class="text-danger">*</span></label>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.clr_id`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.clr_id`][0]
                                }}</small>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 px-1">
                        <div class="form-group m-0 has-float-label">
                            <input
                                disabled
                                type="text"
                                v-model="style_info.clr_qty"
                                class="form-control"
                                :id="`clr_qty-${index}`"
                            />
                            <label :for="`clr_qty-${index}`">Color Quantity<span
                                class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 px-1">
                        <div class="form-group m-0 has-float-label">
                            <input
                                disabled
                                type="number"
                                v-model="style_info.totalProdQty"
                                class="form-control"
                                :id="`totalProdQty-${index}`"
                                min="1"
                            />
                            <label title="Total Production Quantity"
                                   :for="`totalProdQty-${index}`">Total
                                Production Quantity</label>

                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 px-1">
                        <div class="form-group m-0 has-float-label">
                            <input
                                disabled
                                type="number"
                                class="form-control"
                                :value="style_info.remainQty"
                                :id="`remainQty-${index}`"
                                :class="style_info.remainQty < 0 ? 'text-danger' : ''"
                            />
                            <label :for="`remainQty-${index}`"><span
                                :class="style_info.remainQty < 0 ? 'text-danger' : ''">Remain Quantity </span><span
                                class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 px-1">
                        <div class="form-group m-0 has-float-label">
                            <input
                                @input="remainQtyCalculation(style_info,index)"
                                type="number"
                                v-model="style_info.prod_qty"
                                class="form-control"
                                :id="`prod_qty-${index}`"
                                min="1"
                                required
                                :class="style_info.remainQty < 0 ? 'text-danger' : ''"
                            />
                            <label :for="`prod_qty-${index}`"><span
                                :class="style_info.remainQty < 0 ? 'text-danger' : ''">Production Quantity</span>
                                <span
                                    class="text-danger">*</span></label>
                            <small
                                v-if="$parent.errors[`style_info_details.${index}.prod_qty`]"
                                class="text-danger">{{
                                    $parent.errors[`style_info_details.${index}.prod_qty`][0]
                                }}</small>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-sm-12 col-md-1">
                <button
                    class="btn btn-sm btn-outline-primary pull-right mb-3"
                    type="button"
                    @click="addNewStyleDetails()">
                    <i class="fa fa-plus"></i>
                </button>
                <button
                    class="btn btn-sm btn-outline-danger pull-right"
                    type="button"
                    @click="removeAddNewStyleDetails(style_info,index)">
                    <i class="fa fa-times"></i>
                </button>

            </div>
        </div>
        <div class="row">
            <div class="col-11">
                <div class="row">
                    <div class="col-6 text-right"><h5>Total Quantity : </h5>
                    </div>
                    <div class="col-6"><h5>{{ totalQty }}</h5></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "AddDailyProduction",
    methods: {
        setWashingType(style_info, index) {
            this.$parent.errors[`style_info_details.${index}.mr_operation_type_id`] = [];
            style_info.washing_status = style_info.status == 'In' ? 'Received' : 'Send';

            if (this.$parent.operation_types.find(ot => ot.opr_id == style_info.mr_operation_type_id).opr_name == 'Cutting' && style_info.status == 'Out') {
                $.notify(`You don't need to store Cutting Out.`, 'error');
            }
            // if (this.$parent.operation_types.find(ot => ot.opr_id == style_info.mr_operation_type_id).opr_name == 'Finishing' && style_info.status == 'In') {
            //     $.notify(`You don't need to store Finishing In.`, 'error');
            // }
        },
        addNewStyleDetails() {
            this.$parent.fields.style_info_details.push({
                stl_id: "",
                mr_operation_type_id: "",
                status: this.$parent.fields.style_info_details.length ? this.$parent.fields.style_info_details[0].status : 'In',
                order_id: "",
                po_id: "",
                clr_id: "",
                prod_qty: "",
                clr_qty: 0,
                remainQty: 0,
                totalProdQty: 0,
                prod_qty_duplicate: 0,
                orders: [],
                purchase_orders: [],
                colors: [],
                washing_status: "",
            })
        },
        removeAddNewStyleDetails(style_info, index) {
            const status = style_info.status;
            if (style_info.id) {
                axios.delete('/production-tracking/daily-production-list/' + style_info.id)
                    .then(res => {
                        if (res.data.success === true) {
                            $.notify(res.data.message, 'success');
                            this.$parent.getDataLoad();
                        } else {
                            $.notify('Something went wrong.', 'error');
                        }
                    })
                    .catch(err => {
                        $.notify(err.response.data.message, 'error');
                    })
            }
            this.$parent.fields.style_info_details.splice(index, 1);
            if (this.$parent.fields.style_info_details.length == 0) {
                this.addNewStyleDetails()
                this.$parent.fields.style_info_details[0].status = status;
            }

        },
        checkIsWash(style_info) {
            if (style_info.mr_operation_type_id) {
                return this.$parent.operation_types.find(type => type.opr_id == style_info.mr_operation_type_id).opr_name === 'Wash';
            } else return false;
        },
        async getPO(style_info, index) {
            style_info.po_id = ""
            this.$parent.errors[`style_info_details.${index}.stl_id`] = []
            await axios.get('/production-tracking/po?stl_id=' + style_info.stl_id)
                .then(response => {
                    style_info.purchase_orders = response.data.po
                    style_info.orders = response.data.orders
                    if (response.data.orders.length) {
                        style_info.order_id = response.data.orders[0].order_id
                    }
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getColorsPOWise(style_info, index) {
            style_info.clr_id = ""
            this.$parent.errors[`style_info_details.${index}.po_id`] = [];
            await axios.get('/production-tracking/colors?po_id=' + style_info.po_id)
                .then(response => {
                    style_info.colors = response.data.colors;
                    if (response.data.colors.length) {
                        style_info.clr_id = response.data.colors[0].clr_id
                        this.getPoQtyColorWise(style_info, index)
                    }
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getColorOrderWise(style_info, index) {
            style_info.clr_id = ""
            this.$parent.errors[`style_info_details.${index}.order_id`] = [];
            await axios.get('/production-tracking/orders?order_id=' + style_info.order_id)
                .then(response => {
                    style_info.colors = response.data.colors;
                    if (response.data.colors.length) {
                        style_info.clr_id = response.data.colors[0].clr_id
                        this.getPoQtyColorWise(style_info, index)
                    }
                })
                .catch(err => {
                    console.error(err)
                })
        },
        getPoQtyColorWise(style_info, index) {
            style_info.unit_id = this.$parent.fields.unit_id;
            this.$parent.errors[`style_info_details.${index}.clr_id`] = []
            axios.post(`/production-tracking/colors-qty`, style_info)
                .then(response => {
                    style_info.clr_qty = response.data.clr_qty
                    style_info.totalProdQty = parseInt(response.data.totalProdQty);
                    style_info.remainQty = parseInt(style_info.clr_qty) - parseInt(response.data.totalProdQty);
                })
                .catch(err => {
                    console.error(err)
                })
        },
        remainQtyCalculation(style_info, index) {
            this.$parent.errors[`style_info_details.${index}.prod_qty`] = []
            const remainQty = parseInt(style_info.clr_qty) - parseInt(style_info.totalProdQty);
            style_info.remainQty = (parseInt(style_info.prod_qty_duplicate) - parseInt(style_info.prod_qty)) + remainQty;
        }
    },
    computed: {
        totalQty() {
            return this.$parent.fields.style_info_details.reduce((total, style_info_detail) => parseInt(total) + parseInt(style_info_detail.prod_qty ? style_info_detail.prod_qty : 0), 0)
        },
    }
}
</script>

<style scoped>

</style>
