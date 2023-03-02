<template>
    <div class="">
        <div class="row mt-3 border-bottom">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-12">
                        <div class="row my-auto border-bottom">
                            <div class="col-sm-12 col-md-4 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.fields.style_info_details[0].mr_operation_type_id"
                                              :options="$parent.operation_types"
                                              label="opr_name"
                                              :reduce="operation_type=>operation_type.opr_id"
                                              id="mr_operation_type_id"
                                              placeholder="Type to search type ..."
                                              required
                                              @input="setWashingType($parent.fields.style_info_details[0],0)"
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="mr_operation_type_id">Operation Type <span
                                        class="text-danger">*</span></label>
                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.mr_operation_type_id`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.mr_operation_type_id`][0]
                                        }}</small>
                                </div>
                            </div>
                            <div v-if="checkIsWash($parent.fields.style_info_details[0])"
                                 class="col-sm-12 col-md-6">
                                <div
                                    class="form-group d-flex">
                                    <label>Washing Status : </label>
                                    <div class="ml-3">
                                        <div class="form-check form-check-inline">
                                            <input v-model="$parent.fields.style_info_details[0].washing_status"
                                                   class="form-check-input" type="radio"
                                                   id="Send" value="Send" checked
                                                   style="pointer-events: none;">
                                            <label class="form-check-label">Send</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input v-model="$parent.fields.style_info_details[0].washing_status"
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
                                    <!--                                                                          @input=" $parent.errors[`style_info_details.${0}.status`]=[]">-->
                                    <!--                                                                    <template slot="no-options">-->
                                    <!--                                                                        Type to search Status ...-->
                                    <!--                                                                    </template>-->
                                    <!--                                                                </v-select>-->

                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.washing_status`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.washing_status`][0]
                                        }}</small>
                                </div>
                            </div>
                            <div v-else class="col-sm-12 col-md-6 my-auto">
                                <div
                                    class="form-group d-flex my-auto">
                                    <label>Status : </label>
                                    <div class="ml-3">
                                        <div class="form-check form-check-inline">
                                            <input v-model="$parent.fields.style_info_details[0].status"
                                                   class="form-check-input" type="radio"
                                                   id="In" value="In"
                                                   style="pointer-events: none;">
                                            <label class="form-check-label">In</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input v-model="$parent.fields.style_info_details[0].status"
                                                   class="form-check-input" type="radio"
                                                   id="Out" value="Out"
                                                   style="pointer-events: none;">
                                            <label class="form-check-label">Out</label>
                                        </div>

                                    </div>
                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.washing_status`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.washing_status`][0]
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
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-striped">
                                    <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Style</th>
                                        <th scope="col">PO</th>
                                        <th scope="col">Order</th>
                                        <th scope="col">Color</th>
                                        <th scope="col">Color Qty</th>
                                        <th scope="col">Total Prod Qty</th>
                                        <th scope="col">Remain Qty</th>
                                        <th scope="col">Production Qty</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(style_info, index) in $parent.fields.style_info_details" :key="index">

                                        <td>
                                            <a @click="styleModalOpen(style_info,index)" href="javascript:void(0)"
                                               v-if=" style_info.style && style_info.style.stl_id">{{
                                                    style_info.style ? style_info.style.stl_no : ''
                                                }}</a>
                                            <button type="button" @click="styleModalOpen(style_info,index)" v-else
                                                    :disabled="!$parent.fields.style_info_details[0].mr_operation_type_id"
                                                    class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>
                                            </button>
                                        </td>
                                        <td>{{
                                                style_info.po_id ? style_info.purchase_order.po_no : ''
                                            }}
                                        </td>
                                        <td>{{
                                                style_info.order_id ? style_info.order.order_code : ''
                                            }}
                                        </td>
                                        <td>{{
                                                style_info.clr_id ? style_info.material_color.clr_name : ''
                                            }}
                                        </td>
                                        <td>{{ style_info.clr_qty }}</td>
                                        <td>{{ style_info.totalProdQty }}</td>
                                        <td :class="style_info.remainQty < 0 ? 'text-danger' : ''">
                                            {{ style_info.remainQty }}
                                        </td>
                                        <td>
                                            <div class="form-group m-0 has-float-label">
                                                <input
                                                    @input="remainQtyCalculation(style_info,index)"
                                                    type="number"
                                                    v-model="style_info.prod_qty"
                                                    class="form-control"
                                                    :id="`prod_qty-${$parent.fields.style_info_details.length}-${index}`"
                                                    min="1"
                                                    required
                                                    :class="style_info.remainQty < 0 ? 'text-danger' : ''"
                                                />
                                                <small
                                                    v-if="$parent.errors[`style_info_details.${index}.prod_qty`]"
                                                    class="text-danger">{{
                                                        $parent.errors[`style_info_details.${index}.prod_qty`][0]
                                                    }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <button
                                                class="btn btn-sm btn-outline-danger"
                                                type="button"
                                                @click="removeAddNewStyleDetails(style_info,index)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="col-sm-12 pl-0">
                                    <button
                                        class="btn btn-sm btn-outline-primary"
                                        type="button"
                                        @click="addNewStyleDetails()">
                                        <i class="fa fa-plus"></i> Add
                                    </button>
                                </div>
                            </div>

                            <!--                                                    <div class="col-sm-12 col-md-6 px-1">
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
                                                                                <div class="col-sm-12 col-md-2 px-1">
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
                                                                                </div>-->
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-8 text-right"><b>Total Quantity : </b>
                    </div>
                    <div class="col-4"><b>{{ totalQty }}</b></div>
                </div>
            </div>
        </div>
        <div id="select-style-modal" v-if="showStyleModal" role="dialog" aria-labelledby="sizeLabel"
             class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5);"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-lg modal-dialog-scrollable" style="min-width : 90%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Select Style wise Color</h4>
                        <button type="button" class="close" @click="showStyleModal=false">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-sm-12 px-1">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group m-0 has-float-label">
                                        <input
                                            style="min-width: 200px;max-width: 200px"
                                            v-model="filter.from_date"
                                            type="text"
                                            class="form-control font-weight-bolder"
                                            placeholder="From Production Date"
                                            autocomplete="off"
                                            onfocus="(this.type='date')"
                                            onblur="(this.type='text')"
                                            @input="dateFilter()"
                                            id="from-production-date"
                                        />
                                        <label for="from-production-date">From Ex-Factory Date</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group m-0 has-float-label">
                                        <input
                                            style="min-width: 200px;max-width: 200px"
                                            v-model="filter.to_date"
                                            type="text"
                                            class="form-control font-weight-bolder"
                                            placeholder="To Production Date"
                                            autocomplete="off"
                                            onfocus="(this.type='date')"
                                            onblur="(this.type='text')"
                                            @input="dateFilter()"
                                            id="to-production-date"
                                        />
                                        <label for="to-production-date">To Ex-Factory Date</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select v-model="styleWiseObject.stl_id"
                                                  :options="mr_styles"
                                                  label="stl_no"
                                                  @input="getStyleWiseColorInfo(styleWiseObject,styleWiseObject.index)"
                                                  :reduce="mr_style=>mr_style.stl_id"
                                                  id="stl_id"
                                                  placeholder="Type to search style ..."
                                                  required
                                        >
                                            <template slot="no-options">
                                                Type to search style ...
                                            </template>
                                        </v-select>
                                        <label for="stl_id">Styles <span
                                            class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-1">
                                    <button @click="resetFilter"
                                            type="reset"
                                            class="btn btn-sm btn-outline-success ml-md-4"><i
                                        class="fa fa-refresh"></i></button>
                                </div>
                            </div>
                        </div>
                        <div style="height: 100%;overflow-y: auto">
                            <div v-if="showStyleLoader" class="animationLoading">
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
                            <table v-else class="table table-striped">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col">Style</th>
                                    <th scope="col">Order</th>
                                    <th scope="col">PO</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">Color</th>
                                    <th scope="col">Color Qty</th>
                                    <th scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <template v-for="(style_info, index) in styleWiseData">
                                    <tr v-for="(po, poIndex) in style_info.purchase_order">
                                        <td>
                                            {{
                                                style_info.mr_style_stl_id ? style_info.style.stl_no : ''
                                            }}

                                        </td>
                                        <td>{{
                                                style_info.order_id ? style_info.order_code : ''
                                            }}
                                        </td>
                                        <td>{{
                                                po.po_id ? po.po_no : ''
                                            }}
                                        </td>
                                        <td>
                                            
                                        </td>
                                        <td>{{
                                                po.material_color ? po.material_color.clr_name : ''
                                            }}
                                        </td>
                                        <td>{{ po.po_qty }}</td>
                                        <td>
                                            <button @click="addToProductionList(style_info,po)"
                                                    class="btn btn-sm btn-outline-success"
                                                    type="button">
                                                <i class="fa fa-check"></i> Select
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-if="styleWiseData.length === 0 || styleWiseData[0].purchase_order.length === 0">
                                    <td colspan="6" class="text-center">No data found...</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-danger" @click="showStyleModal = false;">
                            <i class="fa fa-close"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "AddDailyProduction",
    data() {
        return {
            showStyleModal: false,
            styleWiseObject: {},
            styleWiseData: [],
            filter: {
                from_date: "",
                to_date: ""
            },
            mr_styles : [],
            showStyleLoader: true
        }
    },
    props:['fields'],
    computed: {
        totalQty() {
            return this.$parent.fields.style_info_details.reduce((total, style_info_detail) => parseInt(total) + parseInt(style_info_detail.prod_qty ? style_info_detail.prod_qty : 0), 0)
        },
    },
    methods: {
        setWashingType(style_info, index) {
            this.$parent.errors[`style_info_details.${index}.mr_operation_type_id`] = [];
            style_info.washing_status = style_info.status == 'In' ? 'Received' : 'Send';

            if (this.$parent.operation_types.find(ot => ot.opr_id == style_info.mr_operation_type_id).opr_name == 'Cutting' && style_info.status == 'In') {
                $.notify(`You don't need to store Cutting In.`, 'error');
            }

            this.$parent.fields.style_info_details.map(style_info_detail => {
                style_info_detail.mr_operation_type_id = this.$parent.fields.style_info_details[0].mr_operation_type_id;
                style_info_detail.washing_status = this.checkIsWash(this.$parent.fields.style_info_details[0]) ? this.$parent.fields.style_info_details[0].status === 'In' ? 'Received' : 'Send' : '';
                return style_info_detail;
            })
        },
        addNewStyleDetails() {
            this.$parent.fields.style_info_details.push({
                stl_id: "",
                mr_operation_type_id: this.$parent.fields.style_info_details.length ? this.$parent.fields.style_info_details[0].mr_operation_type_id : '',
                status: this.$parent.fields.style_info_details.length ? this.$parent.fields.style_info_details[0].status : 'In',
                order_id: "",
                po_id: "",
                clr_id: "",
                prod_qty: 0,
                clr_qty: 0,
                remainQty: 0,
                totalProdQty: 0,
                prod_qty_duplicate: 0,
                orders: [],
                purchase_orders: [],
                colors: [],
                washing_status: this.checkIsWash(this.$parent.fields.style_info_details[0]) ? this.$parent.fields.style_info_details[0].status === 'In' ? 'Received' : 'Send' : '',
            })
            let index = this.$parent.fields.style_info_details.length - 1;
            this.styleModalOpen(this.$parent.fields.style_info_details[index], index)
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
        remainQtyCalculation(style_info, index) {
            this.$parent.errors[`style_info_details.${index}.prod_qty`] = []
            const remainQty = parseInt(style_info.clr_qty) - parseInt(style_info.totalProdQty);
            style_info.remainQty = style_info.prod_qty ? ((parseInt(style_info.prod_qty_duplicate) - parseInt(style_info.prod_qty)) + remainQty) : 0;
        },
        styleModalOpen(style_info, index) {
            this.styleWiseObject = style_info
            this.styleWiseObject.index = index
            this.showStyleModal = true;
            this.getStyles()
            this.getStyleWiseColorInfo(style_info, index)
        },
        dateFilter() {
            if (this.filter.from_date && this.filter.to_date) {
                this.getStyleWiseColorInfo()
            }
        },
        getStyleWiseColorInfo() {
            axios.get('/production-tracking/style-wise-color/' + this.$parent.fields.unit_id,
                {
                    params: {
                        stl_id: this.styleWiseObject.stl_id,
                        from_date: this.filter.from_date,
                        to_date: this.filter.to_date
                    }
                })
                .then(response => {
                    console.log(response.data)
                    this.styleWiseData = response.data
                    this.showStyleLoader = false;
                })
                .catch(err => {
                    $.notify(err.response.data.message, 'error');
                })
        },
        addToProductionList(style_info, po) {
            let payload = {
                'stl_id': style_info.style.stl_id,
                'order_id': style_info.order_id,
                'po_id': po.po_id,
                'clr_id': po.clr_id,
                'mr_operation_type_id': this.styleWiseObject.mr_operation_type_id,
                'status': this.styleWiseObject.status,
                'washing_status': this.$parent.fields.style_info_details[0].washing_status,
                'unit_id': this.$parent.fields.unit_id,
            }

            axios.post(`/production-tracking/colors-qty`, payload)
                .then(response => {
                    let styleInfo = this.$parent.fields.style_info_details[this.styleWiseObject.index];
                    styleInfo.clr_id = po.clr_id;
                    styleInfo.clr_qty = response.data.clr_qty;
                    styleInfo.hr_unit_id = this.$parent.fields.unit_id;
                    styleInfo.material_color = po.material_color;
                    styleInfo.mr_operation_type_id = this.styleWiseObject.mr_operation_type_id;
                    styleInfo.order = {order_id: style_info.order_id, order_code: style_info.order_code};
                    styleInfo.order_id = style_info.order_id;
                    styleInfo.po_id = po.po_id;
                    styleInfo.prod_qty = 0;
                    styleInfo.prod_qty_duplicate = 0;
                    styleInfo.pt_daily_line_target_id = this.$parent.fields.pt_daily_line_target_id;
                    styleInfo.purchase_order = {po_id: po.po_id, po_no: po.po_no};
                    styleInfo.remainQty = parseInt(response.data.clr_qty) - parseInt(response.data.totalProdQty);
                    styleInfo.status = this.styleWiseObject.status;
                    styleInfo.stl_id = style_info.style.stl_id;
                    styleInfo.style = {
                        stl_id: style_info.style.stl_id,
                        stl_no: style_info.style.stl_no
                    };
                    styleInfo.totalProdQty = parseInt(response.data.totalProdQty);
                    styleInfo.washing_status = this.$parent.fields.style_info_details[0].washing_status;

                    this.showStyleModal = false;
                })
                .catch(err => {
                    console.log(err)
                    $.notify(err.response.data.message, 'error');
                })

        },
        resetFilter() {
            this.filter.from_date = "";
            this.filter.to_date = "";
            this.styleWiseObject.stl_id = "";
            this.getStyleWiseColorInfo()
        },
        getStyles(){
            axios.get('/production-tracking/style/' + this.$parent.fields.unit_id)
                .then(response => {
                    this.mr_styles = response.data
                })
                .catch(err => {
                    $.notify(err.response.data.message, 'error');
                })
        }
    },
    mounted(){
        // console.log(this.fields.item);
    }
}
</script>

<style scoped>

</style>
