<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <template v-if="templateType === 'orders-activity'">
                <button
                    v-if="userHasRole('Developer') || userHasRole('Super Admin')"
                    class="btn btn-sm btn-success text-white"
                    @click="templateType = ''">
                    <i class="las la-list-ol"></i> Order List
                </button>
            </template>
            <template v-else>
                <button
                v-if="userHasRole('Developer') || userHasRole('Super Admin')"
                class="btn btn-sm btn-success text-white"
                @click="templateType = 'orders-activity'">
                <i class="las la-eye"></i> Order Activity
                </button>

            </template>

            <button
            class="btn btn-sm btn-primary text-white"
            @click="navigateTo('merch/orders/create')">
            <i class="las la-plus"></i> Create Order
            </button>
        </div>
        <template v-if="templateType === 'orders-activity'">
          <ordersActivitys></ordersActivitys>
        </template>
        <template v-else>
            <div v-if="pageLoader" class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
            <div v-else>
                <div class="panel">
                    <div class="panel-body">
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            ref="inside"
                            :exports="exports"
                            @clicked="handleClickTba"
                        />
                    </div>
                </div>


                <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog"
                    aria-labelledby="right_modal_item">
                    <div class="modal-dialog modal-lg right-modal-width" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center" id="modal-title-right">{{ modalTitle }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="modal-content-result" id="content-result"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- order edit modal -->
                <div class="modal right fade" id="order-edit-modal" tabindex="-1" role="dialog"
                    aria-labelledby="order-edit-modal" aria-hidden="true" data-backdrop="false">
                    <div class="modal-dialog modal-lg right-modal-width" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center" id="modal-title-right">Order {{ order_edit.form_category }} - {{ order_edit.order_info.order_code }} </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div v-if="order_edit.loader" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div><div id="seven"></div>
                                </div>
                                <div v-else class="modal-content-result" id="content-result">
                                    <div class="row">
                                        <div class="offset-1 col-10">
                                            <div class="row">

                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                        <v-select v-model="order_edit.order_info.unit_id" :options="attributes.unit_select_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="order-unit"></v-select>
                                                        <label for="order-unit" > Order Unit Name </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                        <v-select v-model="order_edit.order_info.prod_unit" :options="attributes.prod_unit_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose production unit..." id="prod-unit" :disabled="order_edit.other_info.po_status" @input="onChangeReservation(order_edit.order_info)"></v-select>
                                                        <label for="prod-unit"> Production Unit </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="stl-number" placeholder="Style No" v-model="order_edit.order_info.stl_no" autocomplete="off" readonly />
                                                        <label for="stl-number" > Style No </label>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="byr_name" placeholder="Buyer Name" :value="attributes.buyer_list[order_edit.order_info.mr_buyer_b_id]" readonly />
                                                        <label for="byr_name" >Buyer Name </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input v-if="order_edit.form_category == 'edit'" type="text" class="form-control" id="erp-order" placeholder="Internal Order No" v-model="order_edit.order_info.order_code"autocomplete="off" readonly />
                                                        <input v-if="order_edit.form_category == 'copy'" type="text" class="form-control" id="erp-order" placeholder="An auto number will be generated." value="An auto number will be generated" autocomplete="off" readonly />
                                                        <label for="erp-order" > ERP Order No </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group  has-float-label">
                                                        <input type="text" class="form-control" id="reference-no" placeholder="Reference No" v-model="order_edit.order_info.order_ref_no"autocomplete="off" />
                                                        <label for="reference-no" > Reference No </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control" id="seanson-name" placeholder="Season Name" :value="attributes.season_list[order_edit.order_info.mr_season_se_id]+'-'+order_edit.order_info.order_year" autocomplete="off" readonly />
                                                        <label for="seanson-name" > Season </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="month" class="form-control" id="year-month-order" v-model="order_edit.order_info.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" @input="onChangeReservation(order_edit.order_info)" :min="order_edit.order_info.yr_mon_min" :max="order_edit.order_info.yr_mon_max" />
                                                        <label for="year-month-order" > Production Month </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="date" class="form-control" id="delivery-ex-factory" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order_edit.order_info.order_delivery_date" autocomplete="off" @change="onChangeDeliveryDate(order_edit.order_info)" />
                                                        <label for="delivery-ex-factory" > Order Ex-factory </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="date" id="pcd-date" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="order_edit.order_info.pcd" required :min="order_edit.order_info.pcd_min" :max="order_edit.order_info.pcd_max" />
                                                        <label for="pcd-date" > PCD </label>
                                                    </div>
                                                </div>
                                                <template v-if="order_edit.form_category == 'copy'">
                                                    
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="number" id="order_quantity" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="order_edit.order_info.order_qty" onClick="this.select()" required />
                                                            <label for="order_quantity" > Order Quantity </label>
                                                        </div>
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <div class="col-sm-2 pr-0">
                                                        <div v-if="parseInt(parseInt(order_edit.other_info.garment_qty) + parseInt(order_edit.other_info.liability_qty)) > 0 && (order_edit.other_info.remaining_po_qty > 0 || order_edit.other_info.po_ids.length > 0)" class="form-group has-required has-float-label">
                                                            <div class="info-box1 has-float-text">
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show PO" @click="onClickPoChoose('-1', order_edit.order_info, order_edit.order_info.order_code)" class="number fwb">{{ order_edit.order_info.order_qty }}</a>
                                                                <p>PO Quantity</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="number" id="order_quantity" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="order_edit.order_info.order_qty" onClick="this.select()" @input="onChangeQty" required />
                                                            <label for="order_quantity" > Order Quantity </label>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        <v-select v-model="order_edit.order_info.order_type" :options="order_type" label="key" :reduce="(type) => type.value" placeholder="Choose production type..." id="order-type"></v-select>
                                                        <label for="order-type" > Order Type </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="product-number" v-model="order_edit.order_info.product_no" placeholder="Product No" autocomplete="off" />
                                                        <label for="product-number" > Product No </label>
                                                    </div>
                                                </div>

                                                <div v-if="[68,197,203,215,214].includes(Number(order_edit.order_info.mr_buyer_b_id))" class="col-sm-2 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        <v-select v-model="order_edit.order_info.lsa_status" :options="lsa_type" placeholder="Choose LSA status..." id="lsa-status"></v-select>

                                                        <label for="lsa-status">LSA Status</label>
                                                    </div>
                                                </div>
                                                <template v-if="order_edit.form_category == 'copy'">
                                                    <div class="col-sm-2 pr-0">
                                                        <button v-if="order_edit.order_info.order_qty > 0" @click="copyOrder" class="btn btn-outline-success pull-right" type="button">
                                                            <i class="fa fa-copy"></i> Save
                                                        </button>
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <div class="col-sm-2 pr-0">
                                                        <!-- <div class="form-group has-float-label">
                                                            <input type="number" id="res_quantity" placeholder="Reservation Quantity" class="form-control" readonly v-model="order_edit.order_info.res_qty" />
                                                            <label for="res_quantity" >Reservation Qty </label>
                                                        </div> -->
                                                        <a class="text-red" v-if="order_edit.other_info">Order Liability: {{ parseInt(order_edit.other_info.garment_qty) + parseInt(order_edit.other_info.liability_qty) }}</a>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div v-if="order_edit.order_info.unit_change_status != 1" class="form-group">
                                                            <button v-if="!remainingFlag && updateBtn" @click="updateOrder" class="btn btn-outline-success pull-right" type="button">
                                                                <i class="fa fa-save"></i> Update
                                                            </button>
                                                            <!-- <a class="text-red" v-if="remainingFlag">Order Liability: {{ parseInt(order_edit.other_info.garment_qty) + parseInt(order_edit.other_info.liability_qty) }}</a> -->

                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                            <div class="row">
                                                <div class="col-5">
                                                    <div class="form-group has-float-label select-search-group">
                                                        <v-select v-model="order_edit.order_info.mill" label="sup_name" :reduce="(sup) => sup.sup_name" :options="getSupplier" placeholder="Choose Mill..." id="mill-status"></v-select>

                                                        <label for="mill-status">Mill</label>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group has-float-label select-search-group">
                                                        <v-select v-model="order_edit.order_info.high_priority" label="label" :reduce="(priority) => priority.value" :options="priority_type" placeholder="Choose Priority..." id="priority-status"></v-select>

                                                        <label for="priority-status">Category</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-100 text-center">
                                                <h5 class="text-primary">{{ order_edit.order_info.pcd_msg }}</h5>
                                                <h5 class="text-red">{{ order_edit.order_info.error_msg }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="remainingFlag" class="">
                                        <hr>
                                        <div class="panel panel-info border-panel">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <div class="col text-left pa-7">
                                                        <a @click="addNewBucket('new')" type="button" class="btn btn-sm btn-outline-primary"> <i class="fa fa-plus"></i> Add New Order</a>
                                                        <a @click="addNewBucket('existing')" type="button" class="btn btn-sm btn-outline-success"> <i class="fa fa-plus"></i> Add Existing Order</a>
                                                        &nbsp; &nbsp; <a class="text-primary">Remaining Liability : {{ remainingLiability > 0?remainingLiability:0 }}</a>
                                                        &nbsp; &nbsp;
                                                        <a class="text-red">Adjust Liability: {{ parseInt(adjustLiability) }}</a>
                                                        &nbsp; &nbsp;
                                                        <a class="text-red" v-if="liability_flag == 1">Liability is not equal!</a>
                                                        &nbsp; &nbsp;
                                                        <button v-if="liability_flag == 0" @click="updateOrder" class="btn btn-outline-success pull-right" type="button">
                                                            <i class="fa fa-save"></i> Update
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-body" style="height: calc(70vh)">
                                                <div v-for="(ord, i) in remaining_bucket" class="panel panel-success mb-0">
                                                    <div class="panel-heading text-capitalize">
                                                        <a>
                                                            <!-- <i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa fa-times text-danger"></i>  -->
                                                        {{ ord.title }}</a>
                                                        <button class="btn btn-sm btn-outline-danger" @click="removeBucket(i)"><i class="las la-trash f-16"></i> Remove Order</button>
                                                    </div>
                                                    <div class="panel-body">
                                                        <div v-if="ord.category == 'new'">
                                                            <div class="row">
                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control" :id="'byr_name_stl'+ord.mr_style_stl_id" placeholder="Buyer Name" :value="attributes.buyer_list[ord.mr_buyer_b_id]" readonly />
                                                                        <label :for="'byr_name_stl'+ord.mr_style_stl_id" >Buyer Name </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control" :id="'prod_type_stl'+ord.mr_style_stl_id" placeholder="Product Type" :value="attributes.product_list[ord.prd_type_id]" autocomplete="off" readonly />
                                                                        <label :for="'prod_type_stl'+ord.mr_style_stl_id" > Product Type </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control" :id="'stl_ref_2_stl'+ord.mr_style_stl_id" placeholder="Product Type" v-model="ord.stl_product_name" autocomplete="off" readonly />
                                                                        <label :for="'stl_ref_2_stl'+ord.mr_style_stl_id" >Style Reference 2</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="text" class="form-control" :id="'seanson-name-stl'+ord.mr_style_stl_id" placeholder="Season Name" :value="attributes.season_list[ord.mr_season_se_id]+'-'+ord.stl_year" autocomplete="off" readonly />
                                                                        <label :for="'seanson-name-stl'+ord.mr_style_stl_id" > Season </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group  has-float-label">
                                                                        <input type="text" class="form-control" :id="'reference-no'+ord.mr_style_stl_id" placeholder="Reference No" v-model="ord.order_ref_no" autocomplete="off" />
                                                                        <label :for="'reference-no'+ord.mr_style_stl_id" > Reference No </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label has-required select-search-group">
                                                                        <v-select v-model="ord.order_type" :options="order_type" label="key" :reduce="(type) => type.value" placeholder="Choose production type..." :id="'order-type-stl'+ord.mr_style_stl_id"></v-select>
                                                                        <label :for="'order-type-stl'+ord.mr_style_stl_id" > Order Type </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4 pr-0">
                                                                    <div class="form-group has-required has-float-label select-search-group">
                                                                        <v-select v-model="ord.unit_id" :options="attributes.unit_select_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." :id="'order-unit_stl'+ord.mr_style_stl_id"></v-select>
                                                                        <label :for="'order-unit_stl'+ord.mr_style_stl_id" > Order Unit Name </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4 pr-0">
                                                                    <div class="form-group has-required has-float-label select-search-group">
                                                                        <v-select v-model="ord.prod_unit" :options="attributes.prod_unit_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose production unit..." :id="'prod-unit_stl'+ord.mr_style_stl_id"  @input="onChangeReservation(ord)"></v-select>
                                                                        <label :for="'prod-unit_stl'+ord.mr_style_stl_id"> Production Unit </label>
                                                                    </div>
                                                                </div>

                                                                <div v-if="[68,197,203,215,214].includes(Number(ord.mr_buyer_b_id))" class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label has-required select-search-group">
                                                                        <v-select v-model="ord.lsa_status" :options="lsa_type" placeholder="Choose LSA status..." :id="'lsa-status_stl'+ord.mr_style_stl_id"></v-select>
                                                                        <label :for="'lsa-status_stl'+ord.mr_style_stl_id">LSA Status</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="month" class="form-control" :id="'year-month-order_stl'+ord.mr_style_stl_id" v-model="ord.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" @input="onChangeReservation(ord)" :min="ord.yr_mon_min" :max="ord.yr_mon_max" :readonly="!ord.yr_mon_max" />
                                                                        <label :for="'year-month-order_stl'+ord.mr_style_stl_id" > Production Month </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" class="form-control" :id="'delivery-ex-factory_stl'+ord.mr_style_stl_id" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="ord.order_delivery_date" :min="ord.min_delivery_date" autocomplete="off" @change="onChangeDeliveryDate(ord)" />
                                                                        <label :for="'delivery-ex-factory_stl'+ord.mr_style_stl_id" > Order Ex-factory </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" :id="'pcd-date-new_stl'+ord.mr_style_stl_id" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="ord.pcd" required :min="ord.pcd_min" :max="ord.pcd_max" />
                                                                        <label :for="'pcd-date-new_stl'+ord.mr_style_stl_id" > PCD </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div v-if="order_edit.other_info.remaining_po_qty > 0 || ord.po_ids.length > 0" class="form-group has-required has-float-label">
                                                                        <div class="info-box1 has-float-text">
                                                                            <a v-if="parseInt(ord.res_id) > 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show PO" @click="onClickPoChoose(i, ord, ord.title)" class="number fwb">{{ ord.qty }}</a>
                                                                            <a v-else> - </a>
                                                                            <p>Adjust Quantity</p>
                                                                        </div>
                                                                    </div>
                                                                    <div v-else class="form-group has-required has-float-label">
                                                                        <div class="info-box1 has-float-text">
                                                                            <a v-if="parseInt(ord.res_id) > 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Color" @click="onClickClrChoose(i, ord, ord.title)" class="number fwb">{{ ord.qty }}</a>
                                                                            <a v-else> - </a>
                                                                            <p>Adjust Quantity</p>
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div v-else class="form-group has-required has-float-label">
                                                                        <input type="number" :id="'quantity_stl'+ord.mr_style_stl_id" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="ord.qty" onClick="this.select()" @input="onChangeNewQty" required :readonly="parseInt(ord.res_id) > 0 ? false : true" />
                                                                        <label :for="'quantity_stl'+ord.mr_style_stl_id" > Quantity </label>
                                                                    </div> -->
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="row">
                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control" :id="'byr_name'+ord.order_id" placeholder="Buyer Name" :value="attributes.buyer_list[ord.mr_buyer_b_id]" readonly />
                                                                        <label :for="'byr_name'+ord.order_id" >Buyer Name </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4 pr-0">
                                                                    <div class="form-group has-required has-float-label select-search-group">
                                                                        <v-select v-model="ord.unit_id" :options="attributes.unit_select_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." :id="'order-unit'+ord.order_id"></v-select>
                                                                        <label :for="'order-unit'+ord.order_id" > Order Unit Name </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4 pr-0">
                                                                    <div class="form-group has-required has-float-label select-search-group">
                                                                        <v-select v-model="ord.prod_unit" :options="attributes.prod_unit_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose production unit..." :id="'prod-unit'+ord.order_id" :disabled="order_edit.other_info.po_status" @input="onChangeReservation(ord)"></v-select>
                                                                        <label :for="'prod-unit'+ord.order_id"> Production Unit </label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-sm-2">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="text" class="form-control" :id="'seanson-name'+ord.order_id" placeholder="Season Name" :value="attributes.season_list[ord.mr_season_se_id]+'-'+ord.order_year" autocomplete="off" readonly />
                                                                        <label :for="'seanson-name'+ord.order_id" > Season </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="text" class="form-control" :id="'stl-number'+ord.order_id" placeholder="Style No" v-model="ord.stl_no" autocomplete="off" readonly />
                                                                        <label :for="'stl-number'+ord.order_id" > Style No </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group  has-float-label">
                                                                        <input type="text" class="form-control" :id="'reference-no'+ord.order_id" placeholder="Reference No" v-model="ord.order_ref_no" autocomplete="off" />
                                                                        <label :for="'reference-no'+ord.order_id" > Reference No </label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="number" :id="'order_quantity'+ord.order_id" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="ord.order_qty" @change="onChangeOrdQtyChange(ord)" :min="ord.liability_qty" />
                                                                        <label :for="'order_quantity'+ord.order_id" > Order Quantity </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2 p-0">
                                                                    <div class="info-box1 has-float-text">
                                                                        <a class="number">{{ ord.liability_qty }}</a>
                                                                        <p>Already Liability</p>
                                                                    </div>
                                                                </div>
                                                                <div v-if="[68,197,203,215,214].includes(Number(ord.mr_buyer_b_id))" class="col-sm-2 pr-0">
                                                                    <div class="form-group has-float-label has-required select-search-group">
                                                                        <v-select v-model="ord.lsa_status" :options="lsa_type" placeholder="Choose LSA status..." :id="'lsa-status'+ord.order_id"></v-select>
                                                                        <label :for="'lsa-status'+ord.order_id">LSA Status</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="month" class="form-control" :id="'year-month-order'+ord.order_id" v-model="ord.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" @input="onChangeReservation(ord)" :min="ord.yr_mon_min" :max="ord.yr_mon_max" />
                                                                        <label :for="'year-month-order'+ord.order_id" > Production Month </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" class="form-control" :id="'delivery-ex-factory'+ord.order_id" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="ord.order_delivery_date" autocomplete="off" @change="onChangeDeliveryDate(ord)" />
                                                                        <label :for="'delivery-ex-factory'+ord.order_id" > Order Ex-factory </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-3 pr-0">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" :id="'pcd-date-new'+ord.order_id" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="ord.pcd" required :min="ord.pcd_min" :max="ord.pcd_max" />
                                                                        <label :for="'pcd-date-new'+ord.order_id" > PCD </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-2 pr-0">
                                                                    <div v-if="order_edit.other_info.remaining_po_qty > 0 || ord.po_ids.length > 0" class="form-group has-required has-float-label">
                                                                        <div class="info-box1 has-float-text">
                                                                            <a v-if="parseInt(ord.res_id) > 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show PO" @click="onClickPoChoose(i, ord, ord.title)" class="number fwb">{{ ord.qty }}</a>
                                                                            <a v-else> - </a>
                                                                            <p>Adjust Quantity</p>
                                                                        </div>
                                                                    </div>
                                                                    <div v-else class="form-group has-required has-float-label">
                                                                        <div class="info-box1 has-float-text">
                                                                            <a v-if="parseInt(ord.res_id) > 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Color" @click="onClickClrChoose(i, ord, ord.title)" class="number fwb">{{ ord.qty }}</a>
                                                                            <a v-else> - </a>
                                                                            <p>Adjust Quantity</p>
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div v-else class="form-group has-required has-float-label">
                                                                        <input type="number" :id="'quantity_stl'+ord.mr_style_stl_id" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="ord.qty" onClick="this.select()" @input="onChangeNewQty" required :readonly="parseInt(ord.res_id) > 0 ? false : true" />
                                                                        <label :for="'quantity_stl'+ord.mr_style_stl_id" > Quantity </label>
                                                                    </div> -->
                                                                </div>
                                                                <div class="col-sm-1 p-0">
                                                                    <div class="info-box1 has-float-text">
                                                                        <a class="number">{{ parseInt(ord.order_qty)+(parseInt(ord.qty) > 0?parseInt(ord.qty):0) }}</a>
                                                                        <p>Total Qty</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-5">
                                                                <div>
                                                                    <div class="form-group has-float-label select-search-group">
                                                                        <v-select v-model="ord.mill" label="sup_name" :reduce="(sup) => sup.sup_name" :options="getSupplier" placeholder="Choose Mill..." :id="'mill-status'+i"></v-select>

                                                                        <label :for="'mill-status'+i">Mill</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-group has-float-label select-search-group">
                                                                    <v-select v-model="ord.high_priority" label="label" :reduce="(priority) => priority.value" :options="priority_type" placeholder="Choose Priority..." :id="'priority-status'+i"></v-select>

                                                                    <label :for="'priority-status'+i">Priority</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-group has-float-label select-search-group">
                                                                    <v-select v-model="ord.order_status" label="label" :reduce="(ord_status) => ord_status.value" :options="order_status" placeholder="Choose order status..." :id="'order-status'+i"></v-select>

                                                                    <label :for="'order-status'+i">Order Status</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="w-100 text-center">
                                                            <h5 class="text-primary" v-html="ord.pcd_msg"></h5>
                                                            <h5 class="text-red" v-html="ord.error_msg"></h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- order/style modal -->
                <div class="modal fade apps-modal" id="bucket-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="height:170px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <div class="content-area pt-4 pl-4 pb-0">
                                <h4 class="font-weight-bold text-center text-capitalize">{{ set_bucket.type }} </h4>
                            </div>
                            <div class="panel">
                                <div class="panel-body">
                                    <div v-if="set_bucket.type == 'existing'" class="form-group has-float-label has-required">
                                        <v-select v-model="set_bucket.order" :filterable="false" :options="set_bucket.order_list" label="order_code" :reduce="(order) =>order" id="order_id" @search="onOrderSearch" @input="onSetOrder" placeholder="Search order No. ...">
                                        </v-select>
                                        <label for="order_id">Order No.</label>
                                    </div>
                                    <div v-if="set_bucket.type == 'new'" class="form-group has-float-label has-required">
                                        <v-select v-model="set_bucket.style" :filterable="false" :options="set_bucket.style_list" label="stl_no" :reduce="(style) =>style" id="stl_id" @search="onStyleSearch" placeholder="Search style No. ...">
                                        </v-select>
                                        <label for="stl_id">Style No.</label>
                                    </div>
                                    <hr>
                                    <button v-if="addingSaveFlag" type="button" class="btn btn-primary btn-sm" @click="onClickSetBucket"><i class="fa fa-save"></i> okay</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- order po list -->
                <div class="modal fade apps-modal apps-data-modal" id="orderPoModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="height:auto;left:18%;width: 55%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <div class="content-area p-4">
                                <h4 class="font-weight-bold text-center"> PO/Color Info</h4>
                                <h6>* {{ order_po_data.title }}</h6>
                                <hr>
                                <div class="item_section row">
                                    <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                        <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                            <thead>
                                                <tr>
                                                    <th>

                                                    </th>
                                                    <th nowrap>PO No</th>
                                                    <th>Color</th>
                                                    <th>Country</th>
                                                    <th nowrap>Ex-factory</th>
                                                    <th>Qty</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="order_po_data.category == 1">
                                                <tr v-for="po in order_po_list">
                                                    <td>
                                                        <input v-if="po.position == '' || parseInt(po.position) === parseInt(order_po_data.key)" type="checkbox" v-model="po.checked" :id="'checkbox_'+po.po_id" style="width:20px; height: 20px;" :value="po.po_id" @change="onChangeCheckpo(po)">

                                                    </td>
                                                    <td>{{ po.po_no }}</td>
                                                    <td>{{ po.clr_name }}</td>
                                                    <td>{{ po.country_name }}</td>
                                                    <td>{{ po.po_ex_fty }}</td>
                                                    <td>{{ po.po_qty }}</td>
                                                    <td>{{ po.status }}</td>
                                                </tr>
                                                <tr v-if="order_po_list.length === 0">
                                                    <td colspan="7" class="text-center">No PO found!</td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr v-for="po in order_po_data.po_ids">
                                                    <td>
                                                        -
                                                    </td>
                                                    <td>-</td>
                                                    <td>{{ po.clr_name }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>
                                                        <input type="number" class="form-control" v-model="po.po_qty">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col">
                                        <div class="info-box1 has-float-text">
                                            <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Qty"  class="number">{{ total_roll_yds(roll_info.data) }}</a>
                                            <p>Total Qty</p> -->
                                        </div>
                                    </div>
                                    <div class="col pl-0">
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="okModal"> <i class="fa fa-check"></i> OK &nbsp; </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- order summary -->
                <div class="modal fade apps-modal" id="orderDetailsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="height:auto;width: 480px;left: 15%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <div class="content-area p-4">
                                <h4 class="font-weight-bold text-center">Order details summary</h4>
                                <hr>
                                <div v-if="order_summary.loader" class="ot_section">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th class="bg-custom">Name</th>
                                                    <th class="bg-custom">Com.(%)</th>
                                                    <th class="bg-custom">UOM</th>
                                                    <th class="bg-custom">Unit Price</th>
                                                    <th class="bg-custom">Total Price</th>
                                                </tr>
                                            </thead>

                                            <tbody v-if="order_summary.summary != null">
                                                <tr>
                                                    <td colspan="4"><b>Fabric Cost</b></td>
                                                    <td><b>{{ order_summary.summary.fabric_bom }}</b></td>
                                                </tr>
                                                
                                                <tr>
                                                    <td colspan="4"><b>Trims Cost</b></td>
                                                    <td><b>{{ order_summary.summary.trims_bom }}</b></td>
                                                </tr>
                                                <!-- special operation -->
                                                <tr v-for="(spo,k) in order_summary.value.operation" :key="k" v-if="spo.opr_name != ''">
                                                    <td colspan="2"><b>{{ spo.opr_name }}</b></td>
                                                    <td colspan="2">
                                                        {{ spo.uom }}
                                                    </td>
                                                    <td>
                                                        {{ spo.unit_price }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Testing Cost</b></td>
                                                    <td>
                                                        {{ order_summary.summary.testing_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>CM Cost</b></td>
                                                    
                                                    <td>
                                                        {{ order_summary.summary.cm }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Commercial Cost</b></td>
                                                    
                                                    <td>
                                                        {{ order_summary.summary.commercial_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Inspection Cost</b></td>
                                                    <td>
                                                        {{ order_summary.summary.inspection_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Freight Cost</b></td>
                                                    
                                                    <td>
                                                        {{ order_summary.summary.freight_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Courier Cost</b></td>
                                                    <td>
                                                        {{ order_summary.summary.courier_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Certificate Cost</b></td>
                                                    <td>
                                                        {{ order_summary.summary.certificate_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>Common HO Cost</b></td>
                                                    <td>
                                                        {{ order_summary.summary.common_ho_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><b>TC Cost</b></td>
                                                    <td>
                                                        {{ order_summary.summary.tc_cost }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"><h4 class="fwb">Net FOB</h4></td>
                                                    <td><h4 class="fwb">{{ order_summary.to_summary.net_fob }}</h4></td>
                                                </tr>
                                                <tr>
                                                    <td><b>Buyer FOB</b></td>
                                                    <td>
                                                        {{ order_summary.commission.buyer_comission_percent }}
                                                    </td>
                                                    <td>%</td>
                                                    <td>
                                                        <b>{{ order_summary.to_summary.buyer_per_price }}</b>
                                                    </td>
                                                    <td><b>{{ order_summary.to_summary.buyer_fob }}</b></td>
                                                </tr>
                                                <tr>
                                                    <td><b>Agent FOB</b></td>
                                                    <td>
                                                        {{ order_summary.commission.agent_comission_percent }}
                                                    </td>
                                                    <td>%</td>
                                                    <td><b>{{ order_summary.to_summary.agent_per_price }}</b></td>
                                                    <td><b>{{ order_summary.to_summary.agent_fob }}</b></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="tsticky-bottom"><h4 class="fwb">Total FOB</h4></td>
                                                    <td colspan="2" class="tsticky-bottom"></td>
                                                    <td class="tsticky-bottom"><h4 class="fwb">{{ order_summary.to_summary.total_fob }}</h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- order lock/unlock -->
                <div class="modal fade apps-modal unlock-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                  <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;border-radius: 10px;min-height: 100px;">
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                          <div class="content-area p-4">
                              <div class="col-md-12 text-center">
                                <h5 class="font-weight-bold">Are you sure to unlock this ({{ lock_unlock_info.order_code }}) order</h5>
                              </div>
                              <hr>
                              <div class="submit-invoice invoice-save-btn text-center">
                                <button type="button" onclick="$('.unlock-modal').modal('hide');" class="btn btn-outline-danger mr-3"> <i class="lar la-times-circle"></i> Cancel</button>
                                <button type="button" @click="unlockOrder" class="btn btn-outline-success"> <i class="las la-check-circle"></i> Yes</button>
                              </div>

                            </form>
                          </div>

                      </div>
                  </div>
                </div>
            </div>
        </template>
    </div>
</template>
<script>
import moment from 'moment'
import DataTable from '../../DataTable.vue';
import ordersActivitys from './orderActivity.vue';
export default {
    name: "orderList",
    components: {
        DataTable,
        ordersActivitys
    },
    // props: {
    //     unit_select_list: Array,
    //     unit_list: Object,
    //     prod_unit_list: Array,
    //     buyer_list: Object,
    //     brand_list: Object,
    //     season_list: Object,
    //     product_list: Object,
    //     edit_order: Boolean,
    //     order_to_po: Boolean,
    //     bom_generate: Boolean,
    //     order_view: Boolean,
    //     costing_view: Boolean,
    //     order_copy: Boolean,
    //     unlock_order: Boolean,
    //     order_quick_view: Boolean,
    //     order_costing: Boolean,
    //     place_to_po: Boolean,
    //     order_bom_view: Boolean,
    //     po_list: Boolean,
    //     booking_report: Boolean,
    //     buyer_permission: Array,
    //     lc_contract_no: Object,
    // },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            dialogDelete: false,
            remainingFlag: false,
            addingSaveFlag: true,
            remainingLiability: 0,
            adjustLiability: 0,
            liability_flag: 1,
            templateType: '',
            remaining_bucket:[],
            templateType: '',
            getSupplier: [],
            not_in_orders:[],
            set_bucket:{
                type: '',
                order_list: [],
                style_list: [],
                order: {},
                style: {}
            },
            lock_unlock_info:{
                order_id: null,
                order_code: null
            },
            order_summary:{
                loader: false,
                value: null,
                summary: null,
                to_summary: null,
                commission: null,
            },
            order_type: [{key:"Bulk",value:'1'},{key:"Sample",value:'2'},{key:"Combined",value:'3'},{key:"SMS",value:'5'},{key:"2nd Quality",value:'7'},{key:"Liability",value:'8'},{key:"Excess Quantity",value:'9'},{key:"Replenishment",value:'10'},{key:"Development",value:'11'}],
            priority_type: [{label:"Regular",value:'N'},{label:"High Value",value:'HV'},{label:"Short Lead-time",value:'SL'},{label:"High Value & Short Lead-time",value:'HV_SL'}],
            order_status: [{label:"Active",value:'Active'},{label:"Sewing Completed",value:'Sewing Completed'}],
            updateBtn: true,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            selectedOrderID:'',
            set_position: '',
            order_po_list:[],
            role:'Developer',
            fields: {
                name:""
            },
            getSupplier: [],
            order_edit:{
                loader: false,
                form_category: 'edit',
                order_info: {},
                other_info:{}
            },
            order_po_data:{
                category:'1',
                title:'',
                value:'',
                po_ids:[],
                key:''
            },
            dataUrl: "/merch/orders-list-data-new",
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
                    type: "custom-html",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    rowClass: row => ['HV', 'SL', 'HV_SL'].includes(row.high_priority) ? "bg-gray" : "",
                    render: this.renderOrderNo,
                    stickyLeft: true,
                },
                {
                  title: "Copy",
                  type: "custom-clickable",
                  isVisible: true,
                  orderable: false,
                  render: row => ({
                    icon: 'fa-copy',
                    tooltip: 'Order Copy',
                    class: 'text-success',
                    action: () => this.openOrderModal(row, 'copy'),
                    disabled: () => !this.attributes.edit_order
                  })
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
                    render: row => this.attributes.unit_list[row.unit_id]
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
                    render: row => this.attributes.unit_list[row.prod_unit]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                    render: row => this.attributes.buyer_list[row.mr_buyer_b_id]
                },
                {
                    title: "Brand",
                    type: "text",
                    key: "mr_brand_br_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                    render: row => this.attributes.brand_list[row.mr_brand_br_id]
                },
                {
                    title: "Season",
                    type: "text",
                    key: "mr_season_se_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                    render: row => this.attributes.season_list[row.mr_season_se_id]
                },
                {
                    title: "Product",
                    type: "text",
                    key: "prd_type_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                    render: row => this.attributes.product_list[row.prd_type_id]
                },
                {
                    title: "Category",
                    type: "select",
                    options: [],
                    key: "high_priority_label",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    rowClass: row => ['HV', 'SL', 'HV_SL'].includes(row.high_priority) ? "highlight fwb" : "",
                    width: '90px',
                },
                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    rowClass: row => ['HV', 'SL', 'HV_SL'].includes(row.high_priority) ? "text-underline" : "",
                    textAlign: 'center',
                },
                {
                    title: "Article",
                    type: "text",
                    key: "article",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'left',
                },
                {
                    title: "Mill",
                    type: "text",
                    key: "mill",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '80px'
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
                    title: "Sales Contract No",
                    type: "text",
                    key: "sales_contract_id",
                    // isVisible: this.attributes.buyer_permission.includes('68'),
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => this.attributes.lc_contract_no[row.sales_contract_id]
                },
                {
                    title: "Month Year",
                    type: "text",
                    key: "order_month",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderMonthYear,
                },
                {
                    title: "ODD",
                    type: "column-daterange",
                    key: "order_delivery_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "PCD",
                    type: "column-daterange",
                    key: "pcd",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "FOB",
                    type: "text",
                    key: "order_fob",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '42px',
                },
                {
                    title: "Type",
                    type: "custom-html",
                    key: "order_type",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderOrderType,
                    width: '60px',
                },
                {
                    title: "Affiliate",
                    type: "text",
                    key: "lsa_status",
                    isVisible: true,
                    // isVisible: this.attributes.buyer_permission.includes('68'),
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Cost",
                    type: "custom-html",
                    key: "costing_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderCostingStatus
                },
                {
                    title: "PO",
                    type: "custom-html",
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderPoStatus
                },
                {
                    title: "TBA",
                    type: "custom-click",
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderTBAStatus
                },
                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    actions: [
                        {
                            label: "Order Quick View",
                            icon: "fa-eye",
                            action: this.orderQuickView,
                            disabled: row => !this.attributes.order_quick_view
                        },
                        {
                            label: "Order Edit",
                            icon: "fa-edit",
                            action: this.orderEdit,
                            disabled: row => !this.attributes.edit_order
                        },
                        {
                            label: "Order Copy",
                            icon: "fa-copy",
                            action: this.orderCopy,
                            disabled: row => !this.attributes.edit_order
                        },
                        {
                            label: "Order Costing",
                            icon: "fa-dollar",
                            url: row => `merch/order-costing/${row.order_id}`,
                            disabled: row => !this.attributes.order_costing
                        },
                        {
                            label: "Place To PO",
                            icon: "fa-cart-plus",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => !this.attributes.place_to_po
                        },
                        {
                            label: "Order Summary",
                            icon: "fa-info-circle",
                            action: this.orderSummaryView,
                            disabled: row => !this.attributes.order_quick_view
                        },
                        {
                            label: "Order BOM View",
                            icon: "fa-file",
                            url: row => `merch/po-order?order_id=${row.order_id}`,
                            disabled: row => !this.attributes.order_bom_view
                        },
                        {
                            label: "Order View",
                            icon: "fa-eye",
                            url: row => `merch/orders/${row.order_id}?view_type=view`,
                            disabled: row => !this.attributes.order_view
                        },
                        {
                            label: "Order Costing View",
                            icon: "fa-eye",
                            url: row => `merch/orders/costingView/${row.order_id}/view`,
                            disabled: row => !this.attributes.costing_view
                        },
                        {
                            label: "BOM Generate",
                            icon: "fa-file",
                            url: row => `merch/order/orderSingleview/${row.order_id}`,
                            disabled: row => !this.attributes.bom_generate
                        },
                        {
                            label: "PO List",
                            icon: "fa-list",
                            action: this.poList,
                            disabled: row => {
                                if (row.po_qty == 0){
                                    return true;
                                }else{
                                    return false;
                                }
                            }
                        },
                        {
                            label: "Booking Report",
                            icon: "fa-file",
                            action: this.bookingReport,
                            disabled: row => !this.attributes.booking_report
                        },
                        {
                            label: "Order Unlock",
                            icon: "fa-lock",
                            action: this.showUnlockOrderModal,
                            disabled: row => {
                                if ((row.po_qty > 0 && row.costing_status == '1') || row.costing_status == '0') {
                                    return true;
                                } else {
                                    return false;
                                }
                            }
                        },
                        {
                            label: "Mark as TBA",
                            icon: "fa-lock",
                            action: this.markAsTBA,
                            disabled: row => {
                                if (row.is_tba == 0) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                        {
                            label: "UnMark as TBA",
                            icon: "fa-lock",
                            action: this.unmarkAsTBA,
                            disabled: row => {
                                if (row.is_tba == 1) {
                                    return false;
                                } else {
                                    return true;
                                }
                            }
                        },
                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            lsa_type: ['LSA', 'NON LSA'],
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>',
        };
    },
    created() {
        this.loadAttributes();
    },
    computed: {
        orderTypeMap() {
            // console.log(this.order_type);
            return this.order_type.reduce((map, item) => {
                map[item.value] = item.key;
                return map;
            }, {});
        }
    },
    methods: {
        handleClickTba(row) {
            if(row.is_tba == '0') {
                this.markAsTBA(row);
            } else {
                this.unmarkAsTBA(row);
            }
        },
        markAsTBA(row) {
            if(!this.attributes.tba_access) {
                $.notify('You are not allowed to do this.', 'error');
                return ;
            }
            // this.$refs.inside.closeOption();
            this.$refs.inside.$refs.datatable.click();
            if (confirm(`Are you sure you want to mark '${row.order_code}' as TBA?`)) {
                axios.patch(`/merch/orders/${row.order_id}/mark-as-tba`)
                    .then(res => {
                        if (res.status == 200) {
                            $.notify(res.data.message, res.data.status);
                            let child = this.$refs.inside;
                            child.update(() => {
                                let idx = child.options.responseData.findIndex(i => i.order_id == row.order_id)
                                if (idx !== -1) {
                                    child.options.responseData[idx].is_tba = true; // or false for unmark
                                }
                            });
                        }
                    })
                    .catch(err => {
                        console.log(err)
                        if (err && err.response && err.response.data) {
                            $.notify(err.response.data.message, err.response.data.status);
                        } else {
                            // fallback error message
                            $.notify('Something went wrong', 'error');
                            console.log('event fired');
                        }
                    });
            }
        },
        unmarkAsTBA(row) {
            if(!this.attributes.tba_access) {
                $.notify('You are not allowed to do this.', 'error');
                return ;
            }
            // this.$refs.inside.closeOption();
            this.$refs.inside.$refs.datatable.click();
            if (confirm(`Are you sure you want to unmark '${row.order_code}' from TBA?`)) {
                axios.patch(`/merch/orders/${row.order_id}/unmark-as-tba`)
                    .then(res => {
                        if (res.status === 200) {
                            $.notify(res.data.message, res.data.status);
                            let child = this.$refs.inside;
                            child.update(() => {
                                let idx = child.options.responseData.findIndex(i => i.order_id == row.order_id)
                                if (idx !== -1) {
                                    child.options.responseData[idx].is_tba = false; // or false for unmark
                                }
                            });
                        }
                    })
                    .catch(err => {
                        console.log(err)
                        if (err && err.response && err.response.data) {
                            $.notify(err.response.data.message, err.response.data.status);
                        } else {
                            // fallback error message
                            $.notify('Something went wrong', 'error');
                        }
                    });
            }
        },
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/orders-list-attributes`)
            .then((response) => {
                // console.log(response.data)
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.loadHeaderItem();
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        navigateTo(route) {
             window.location.href = `/${route}`; // Navigates to the specified URL
        },
        userHasRole(role) {
            return this.userRoles = this.role;
        },
        loadHeaderItem(){
            const unitOptions = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            const prodUnitColumn = this.columns.find(column => column.key === 'prod_unit');
            const categoryColumn = this.columns.find(column => column.key === 'high_priority_label');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }
            if (prodUnitColumn) {
                prodUnitColumn.options = unitOptions;
            }
            if (categoryColumn) {
                categoryColumn.options = this.priority_type;
            }
        },
        showUnlockOrderModal(data, k)
        {
            this.lock_unlock_info.order_code = data.order_code;
            this.lock_unlock_info.order_id = data.order_id;
            $('.unlock-modal').modal({
                keyboard: false,
                backdrop: 'static',
            });
        },
        userHasRole(role) {
            return this.userRoles = this.role;
        },
        navigateTo(route) {
             window.location.href = `/${route}`; // Navigates to the specified URL
        },
        async unlockOrder() {
          try {
            const orderId = this.lock_unlock_info.order_id;

            const response = await axios.get(
              `${this.base_url}/merch/orders/unlock-order/${orderId}`
            );

            $.notify(response.data.message, response.data.status);

            if (response.data.status === 'success') {

              // update datatable row
              const child = this.$refs.inside;
              if (child?.options?.responseData) {
                const idx = child.options.responseData.findIndex(
                  i => i.order_id === orderId
                );
                if (idx !== -1) {
                  child.options.responseData[idx].costing_status = 0;
                }
              }

              // reset info AFTER update
              this.lock_unlock_info = {
                order_id: null,
                order_code: null
              };

              $('.unlock-modal').modal('hide');
            }

          } catch (error) {
            console.error(error);
            $.notify('Something went wrong', 'error');
          }
        },
        renderCostingStatus(row) {
            let costingStatus = "";
            let msg = "";
            if (row.bom_status == 1 && row.costing_status == 2) {
                costingStatus = '<i class="las la-recycle text-yellow f-25"></i>';
                msg = "Costing On Process";
            } else if (row.bom_status == 1 && row.costing_status == 1) {
                costingStatus = '<i class="las la-check-circle text-green f-25"></i>';
                msg = "Costing Approved";
            } else if (row.bom_status == 1 && row.costing_status == 3) {
                costingStatus = '<i class="lar la-times-circle text-red f-25"></i>';
                msg = "Costing Rejected";
            } else {
                costingStatus = '<i class="las la-exclamation-triangle text-yellow f-25"></i>';
                msg = "Costing Incomplete";
            }
            return `<a class="tooltip-container" onClick="showApprovalHistory(${row.order_id}, 1)">
                ${costingStatus}
                <span class="tooltip-text">${msg}</span>
            </a>`;
        },
        renderTBAStatus(row) {
            if (row.is_tba == 0) {
                return `<a class="tooltip-container" style="color: gray">
                    <i class="las la-circle f-25"></i>
                    <span class="tooltip-text">Not marked as TBA</span>
                </a>`
            } else {
                return `<a class="tooltip-container">
                    <i class="las la-dot-circle text-green f-25"></i>
                    <span class="tooltip-text">Marked as TBA</span>
                </a>`
            }
        },
        renderCopy(row) {
            return `<a @click="openOrderModal(row, 'copy')" class="tooltip-container text-success">
                <i class="fa fa-copy f-18"></i>
                <span class="tooltip-text">Order Copy</span>
            </a>`
        },
        renderPoStatus(row) {
            if (parseInt(row.po_qty) == 0) {
                return `<a class="tooltip-container">
                    <i class="las la-exclamation-triangle text-yellow f-25"></i>
                    <span class="tooltip-text">PO Not Entry</span>
                </a>`;
            } else if (parseInt(row.po_qty) != parseInt(row.order_qty)) {
                return `<a class="tooltip-container">
                    <i class="lar la-times-circle text-red f-25"></i>
                    <span class="tooltip-text">Order & PO Qty Mismatched, PO won\'t be transferred to planning!</span>
                </a>`;
            } else {
                return `<a class="tooltip-container">
                    <i class="las la-check-circle text-green f-25"></i>
                    <span class="tooltip-text">PO Completed</span>
                </a>`;
            }
        },
        renderMonthYear(row) {
            const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const monthName = months[row.order_month - 1];
            const year = row.order_year.toString().slice(-2);
            return monthName + ' ' + year;
        },
        renderOrderType(row) {
            // const orderTypeMap = {
            //     "1": "Bulk",
            //     "2": "Sample",
            //     "3": "Combine",
            //     "4": "Chemical",
            //     "5": "SMS",
            //     "7": "2nd Quality"
            // };
            // return orderTypeMap[row.order_type] || 'Unknown';
            return this.orderTypeMap[row.order_type] || 'Unknown';
        },
        renderOrderNo(row) {
            let bgClr = row.master_flag === 1 ? 'text-warning' : '';
            
            let masterText = row.master_flag === 1 ? `<br> M>${row.master_order}` : '';
            return `<a href="#" class="add-new ${bgClr}" id="order-view-${row.order_id}"
                     data-orderid="${row.order_id}" data-type="Order View"
                     data-toggle="tooltip" data-placement="top" title="Order View">
                         ${row.order_code}${masterText}
                    </a>`;
        },
        showModal(title) {
            this.modalTitle = title;
            $('#modal-title-right').html(this.modalTitle);
            $("#content-result").empty().html(this.loaderContent);
            $('#right_modal_item').modal('show');
        },
        fetchDataAndShowModal(url, successCallback, errorCallback) {
            axios.get(url)
                .then(response => {
                    if (response.data !== 'error') {
                        successCallback(response.data);
                    } else {
                        errorCallback();
                    }
                })
                .catch(error => {
                    console.log(error);
                    errorCallback();
                });
        },
        updateModalContent(data) {
            $("#content-result").html(data);
        },
        showErrorModalContent() {
            $("#content-result").html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
        },
        async openOrderModal(row, mode) {
            $('#order-edit-modal').modal('show');
            this.remainingFlag = false;
            this.remainingLiability = 0;
            this.adjustLiability = 0;
            this.remaining_bucket = [];
            this.order_edit.loader = true;
            this.order_edit.form_category = mode;
            this.order_edit.order_info = JSON.parse(JSON.stringify(row));
            if(mode === 'copy') {
                this.order_edit.order_info.order_qty = 0;
            }
            this.order_edit.order_info.pcd_msg = '';
            this.order_edit.order_info.pcd_max = '';
            this.order_edit.order_info.pcd_min = '';
            this.order_edit.order_info.yr_mon_min = '';
            this.order_edit.order_info.yr_mon_max = '';
            this.order_edit.order_info.error_msg = '';
            this.order_edit.order_info.previous_prod_unit = this.order_edit.order_info.prod_unit;
            this.resetPcdDate(this.order_edit.order_info);
            this.onChangeReservation(this.order_edit.order_info);
            this.not_in_orders = [this.order_edit.order_info.order_id];
            await axios.get(this.base_url+'/merch/orders-modify-info', {
                params: {
                    order_id: row.order_id,
                    res_id: row.res_id,
                    order_qty: row.order_qty,
                    b_id: row.mr_buyer_b_id,
                }
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    this.order_edit.other_info = response.data.values;
                    this.order_po_list = response.data.values.po_list;
                    this.order_edit.order_info.po_ids = response.data.values.po_ids;
                    this.getSupplier = response.data.values.supllier_list;
                    this.order_edit.loader = false;

                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                this.order_edit.loader = false;
            })
        },
        orderEdit(row) {
            this.openOrderModal(row, 'edit');
        },

        orderCopy(row) {
            this.openOrderModal(row, 'copy');
        },
        async onChangeReservation(order){
            if(!order.yr_mon){
                return;
            }
            this.updateBtn = false;
            let yrMonSplit = order.yr_mon.split('-');
            if(!yrMonSplit[1]){
                $.notify('Production Month not found!', 'error');
                this.updateBtn = false;
                return;
            }
            // else{
            //     this.updateBtn = true;
            // }

            await axios.get(this.base_url+'/merch/unit-reservation-data', {
                params: {
                    buyer_id: order.mr_buyer_b_id,
                    unit_id: order.prod_unit,
                    style_id: order.mr_style_stl_id,
                    year: yrMonSplit[0],
                    month: yrMonSplit[1],
                }
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    order.res_id = response.data.res_id;
                    order.res_qty = response.data.res_qty;
                    order.error_msg = '';
                    this.updateBtn = true;
                }else{
                    $.notify(response.data.message, response.data.type);
                    order.res_id = '';
                    order.res_qty = 0;
                    order.error_msg = order.yr_mon+' - No reservation create!';
                    this.updateBtn = false;
                }

            })
            .finally(error => {
                this.$forceUpdate();
            })
        },
        poList(row) {
            this.showModal("PO List");
            const url = `/merch/orders/order-wise-po-info/${row.order_id}`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        onChangeCheckpo(po){
            if(!po.checked){
                po.status = '';
                po.position = '';
            }else{
                po.status = this.order_po_data.title;
                po.position = this.order_po_data.key;
            }
        },
        bookingReport(row) {
            this.showModal("Booking Report");
            const url = `/merch/orders/order-wise-booking-list/${row.order_id}`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        orderQuickView(row) {
            this.showModal("Order View");
            const url = `/merch/orders/${row.order_id}?view_type=Order%20View`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        async orderSummaryView(row) {
            $("#orderDetailsModal").modal('show');
            this.order_summary.loader = true;
            let data = {
                order_qty: row.order_qty,
                order_id: row.order_id
            };
            await axios.get(this.base_url+'/merch/order-costing-by-single-order', {
                params: data
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.order_summary.value = response.data.value;
                    this.order_summary.summary = response.data.summary;
                    this.order_summary.to_summary = response.data.to_summary;
                    this.order_summary.commission = response.data.commission;
                    this.order_summary.loader = false;
                }else{
                    // console.log(response.data.type);
                }
            })
            .finally(error => {
                this.order_summary.loader = false;
            })
        },
        async updateOrder(){
            let flag = 0;
            let msg = '';
            // check other liability
            let liability = this.order_edit.other_info.liability_qty;
            let totalQty = parseInt(this.order_edit.order_info.order_qty)+parseInt(this.adjustLiability);
            if(liability > totalQty){
                flag = 1;
                msg = 'Liability not equal!';
            }
            // check po qty
            if(parseInt(this.order_edit.other_info.po_qty) > parseInt(totalQty)){
                flag = 1;
                msg = 'PO Quantity '+this.order_edit.other_info.po_qty+' is less than order quantity '+totalQty;
            }

            if(flag === 0){
                $('.app-loader').show();
                let data = {
                    order_info: this.order_edit.order_info,
                    remaining_flag: this.remainingFlag,
                    remaining_qty: this.remainingLiability > 0?this.remainingLiability:0,
                    remaining_bucket: this.remaining_bucket,
                    master_order_id: this.order_edit.other_info.master_order_id
                };
                await axios.post(this.base_url+'/merch/orders-modify-update', data)
                .then(response => {
                    $('.app-loader').hide();
                    if(response.data.type === 'success'){
                        $('#order-edit-modal').modal('hide');
                        this.$refs.inside.reset();
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                })
            } else{
                $.notify(msg, 'error');
            }
        },

        async copyOrder(){
            let flag = 0;
            let msg = '';
            if(flag === 0){
                $('.app-loader').show();
                let data = {
                    order_info: this.order_edit.order_info
                };
                await axios.post(this.base_url+'/merch/orders-copy', this.order_edit.order_info)
                .then(response => {
                    $('.app-loader').hide();
                    if(response.data.type === 'success'){
                        $('#order-edit-modal').modal('hide');
                        window.location.href = response.data.url;
                        // this.$refs.inside.reset();
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                })
            } else{
                $.notify(msg, 'error');
            }
        },
        addNew(type, id, orderCode, header) {
            let url = '';
            switch (type) {
                case 'Order Edit':
                    url = `/merch/orders/${id}/edit`;
                    break;
                case 'Order View':
                    url = `/merch/orders/${id}`;
                    break;
                case 'PO List':
                    url = `/merch/orders/order-wise-po-info/${id}`;
                    break;
                case 'Booking Report':
                    url = `/merch/orders/order-wise-booking-list/${id}`;
                    break;
                default:
                    console.error("Invalid type");
                    return;
            }

            if (url) {
                this.showModal(this, header);
                this.fetchDataAndShowModal(url, (data) => {
                    $('#right_modal_item #content-result').html(data);
                    $('.filter').select2({
                        dropdownParent: $('#right_modal_item')
                    });

                    if (type === 'Order Edit' && $('#ord-type').val() == '2') {
                        $("#size_section").show();
                        setTimeout(setPCDDate, 1000);
                    } else {
                        $("#size_section").hide();
                    }
                }, this.showErrorModalContent);
            }
        },
        resetPcdDate(order) {
            const date = order.order_delivery_date;
            if (!date) {
                return; // Early exit if no date is provided
            }

            const cd = new Date(date);
            const day = cd.getDate();

            // Calculate max and min PCD dates
            const exMaxDate = new Date(cd);
            exMaxDate.setDate(cd.getDate() - 21);
            const maxPcd = moment(exMaxDate).format("YYYY-MM-DD");

            const exMinDate = new Date(cd);
            exMinDate.setDate(cd.getDate() - 60);
            const minPcd = moment(exMinDate).format("YYYY-MM-DD");

            // Get current and previous month-year
            const currentMonthYear = moment(cd).format("YYYY-MM");
            // const previousMonthYear = moment(subtractMonths(cd, 1)).format("YYYY-MM");
            const previousMonthYear = moment(cd).subtract(1, 'months').format("YYYY-MM");

            // Calculate max and min PCD month
            const maxPcdForMonth = day > 10 ? currentMonthYear : previousMonthYear;
            let minPcdForMonth = moment(exMinDate).format("YYYY-MM");

            // Adjust minPcdForMonth if the date is greater than or equal to 25
            if (exMinDate.getDate() >= 25) {
                // minPcdForMonth = moment(addMonths(exMinDate, 1)).format("YYYY-MM");
                minPcdForMonth = moment(exMinDate).add(1, 'months').format("YYYY-MM");
            }

            // Set order info and message
            order.yr_mon = maxPcdForMonth;
            order.pcd_msg = `[N.B.: Your PCD date should be between ${minPcd} and ${maxPcd}, based on the order ex-factory date.]`;

            // Set attributes for date and year-month input fields
            order.yr_mon_max = maxPcdForMonth;
            order.yr_mon_min = minPcdForMonth;
            order.pcd_max = maxPcd;
            order.pcd_min = minPcd;

        },
        onChangeDeliveryDate(order) {
            const date = order.order_delivery_date;
            if (!date) return; // Exit early if no date is provided

            const cd = new Date(date);
            const day = cd.getDate();

            // Calculate max and min PCD dates
            const maxPcdDate = new Date(date);
            maxPcdDate.setDate(cd.getDate() - 21);
            const maxPcd = moment(maxPcdDate).format("YYYY-MM-DD");

            const minPcdDate = new Date(date);
            minPcdDate.setDate(cd.getDate() - 60);
            const minPcd = moment(minPcdDate).format("YYYY-MM-DD");

            // Format month-year values
            const currentMonthYear = moment(cd).format("YYYY-MM");
            // const previousMonthYear = moment(subtractMonths(cd, 1)).format("YYYY-MM");
            const previousMonthYear = moment(cd).subtract(1, 'months').format("YYYY-MM");

            // Calculate max and min PCD month based on the day
            const maxPcdForMonth = day > 10 ? currentMonthYear : previousMonthYear;
            let minPcdForMonth = moment(minPcdDate).format("YYYY-MM");

            // Adjust minPcdForMonth if needed
            if (minPcdDate.getDate() >= 25) {
                // minPcdForMonth = moment(addMonths(minPcdDate, 1)).format("YYYY-MM");
                minPcdForMonth = moment(minPcdDate).add(1, 'months').format("YYYY-MM");
            }
            // Update order info and message
            order.yr_mon = maxPcdForMonth;
            order.pcd = '';
            order.pcd_msg = `[N.B.: Your PCD date should be between ${minPcd} and ${maxPcd}, based on the order ex-factory date.]`;

            // Set attributes for the date and year-month input fields
            order.yr_mon_max = maxPcdForMonth;
            order.yr_mon_min = minPcdForMonth;
            order.pcd_max = maxPcd;
            order.pcd_min = minPcd;
            this.onChangeReservation(order);

        },
        onChangeQty(){
            let liability = parseInt(this.order_edit.other_info.garment_qty) + parseInt(this.order_edit.other_info.liability_qty);
            let remainingLiability = liability - parseInt(this.order_edit.order_info.order_qty);
            this.remainingLiability = remainingLiability;
            if(remainingLiability > 0){
                this.updateBtn = false;
                this.remainingFlag = true;
            }else{
                this.remainingFlag = false;
                this.updateBtn = true;
            }
            this.setInitialBucket();
        },
        setInitialBucket(){
            if (this.remainingFlag) {
                if(this.remaining_bucket.length === 0){
                    const todayDate = moment();
                    const deliveryDate = todayDate.add(21, 'days').format("YYYY-MM-DD");

                    let initialSetData = {
                      ...this.objectOnlyFields(this.order_edit.order_info, [
                        'lsa_status', 'mr_buyer_b_id', 'mr_season_se_id', 'mr_style_stl_id',
                        'order_type', 'prd_type_id', 'stl_no', 'product_no', 'order_year'
                      ]),
                      category: 'new',
                      title: `New - ${this.objectOnlyFields(this.order_edit.order_info, ['stl_no']).stl_no}`,
                      stl_year: this.order_edit.order_info.order_year,
                      stl_product_name: this.order_edit.order_info.product_no,
                      unit_id: null,
                      prod_unit: null,
                      pcd: null,
                      qty: 0,
                      order_status: 'Active',
                      error_msg: null,
                      po_ids: [],
                      clr_ids: JSON.parse(JSON.stringify(this.order_edit.other_info.clr_ids)),
                      min_delivery_date: deliveryDate,
                      order_delivery_date: null
                    };
                    delete initialSetData.order_year;
                    delete initialSetData.product_no;
                    this.remaining_bucket.push(initialSetData);
                }
            }else{
                this.remaining_bucket = [];
            }
        },
        removeBucket(index) {
              if (index > -1 && index < this.remaining_bucket.length) {
                this.remaining_bucket.splice(index, 1); // Remove the item at the given index
              }
            this.onChangeNewQty();
        },
        objectOnlyFields(obj, fields){
            const result = {};
            fields.forEach(field => {
                if (field in obj) {
                  result[field] = obj[field];
                }
            });
            return result;
        },
        onClickPoChoose(position, value, title){
            this.order_po_data = {
                category: 1,
                title: title,
                key: position,
                po_ids: value.po_ids,
                value: value

            };
            $.map(this.order_po_list, function(po) {
                if(value.po_ids.length > 0 && value.po_ids.includes(po.po_id)){
                    po.checked = true;
                    po.status = title;
                }
            });
            $('#orderPoModal').modal('show');
        },
        onClickClrChoose(position, value, title){
            this.order_po_data = {
                category: 2,
                title: title,
                key: position,
                po_ids: value.clr_ids,
                value: value
            };

            $('#orderPoModal').modal('show');
        },
        okModal(){
            let self = this;
            let qty = 0;
            let totalQty = 0;
            let po_list = [];
            if(this.order_po_data.category == 1){
                $.map(this.order_po_list, function(value) {
                    if(value.checked && parseInt(value.po_qty) > 0){
                        totalQty += parseInt(value.po_qty);
                        if(value.position == self.order_po_data.key){
                            qty += parseInt(value.po_qty);
                            po_list.push(value);
                        }

                    }
                });
            }else{
                $.map(this.order_po_data.po_ids, function(value) {
                    if(parseInt(value.po_qty) > 0){
                        totalQty += parseInt(value.po_qty);
                        qty += parseInt(value.po_qty);
                    }
                });
                po_list = this.order_po_data.po_ids;
            }

            if(this.order_po_data.key == '-1'){
                this.order_edit.order_info.order_qty = qty;
                this.order_edit.order_info.po_ids = po_list;
            }else{
                let key = this.order_po_data.key;
                this.remaining_bucket[key].qty = qty;
                if(this.order_po_data.category == 1){
                    this.remaining_bucket[key].po_ids = po_list;
                }
                this.onChangeNewQty();
            }
            this.order_edit.other_info.remaining_po_qty = parseInt(this.order_edit.other_info.po_qty) - parseInt(totalQty);
            this.onChangeQty();
            $('#orderPoModal').modal('hide');
        },
        onChangeNewQty(){
            let adjust = 0;
            $.each(this.remaining_bucket, function(key, val){
                if(parseInt(val.res_id) > 0){
                    adjust += parseInt(val.qty) > 0?parseInt(val.qty):0;
                }
            });
            this.adjustLiability = adjust;
            if(this.adjustLiability < this.remainingLiability){
                this.liability_flag = 1;
            }else{
                this.liability_flag = 0;
            }
        },
        addNewBucket(type){
            this.set_bucket = {
                type: type,
                order_list: [],
                style_list: [],
            };
            $('#bucket-details').modal('show');
        },
        onClickSetBucket(){
            let data = null;
            if(this.set_bucket.type == 'existing' && this.set_bucket.order != null){
                this.set_bucket.order.category = this.set_bucket.type;
                this.set_bucket.order.title = this.set_bucket.type+' - '+this.set_bucket.order.order_code;
                this.not_in_orders.push(this.set_bucket.order.order_id);
                data = JSON.parse(JSON.stringify(this.set_bucket.order));
                data.po_ids = [];
                this.resetPcdDate(data);
            }else if(this.set_bucket.style != null){
                this.set_bucket.style.category = this.set_bucket.type;
                this.set_bucket.style.title = this.set_bucket.type+' - '+this.set_bucket.style.stl_no;
                this.set_bucket.style.unit_id = null;
                this.set_bucket.style.prod_unit = null;
                this.set_bucket.style.order_type = null;
                this.set_bucket.style.pcd = null;
                this.set_bucket.style.order_delivery_date = null;
                data = JSON.parse(JSON.stringify(this.set_bucket.style));
                data.po_ids = [];
            }

            if(data != null){
                // console.log(this.order_edit.other_info.po_ids.length)
                data.order_status = 'Active';
                data.clr_ids = JSON.parse(JSON.stringify(this.order_edit.other_info.clr_ids));
                data.error_msg = '';
                this.remaining_bucket.push(data);
                $('#bucket-details').modal('hide');
            }else{
                $.notify('No data choose', 'error');
            }
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.set_bucket.order_list = [];
                    axios.get(`/merch/search/buyer-order-info-list?search_text=${search}&b_id=${this.order_edit.order_info.mr_buyer_b_id}&not_in_orders=${this.not_in_orders}`)
                        .then((response) => {
                            // console.log(response);
                            this.set_bucket.order_list = response.data;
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
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.set_bucket.style_list = [];
                    axios.get(`/merch/search/buyer-style-info-list?search_text=${search}&b_id=${this.order_edit.order_info.mr_buyer_b_id}&prd_status=1`)
                        .then((response) => {
                            // console.log(response);
                            this.set_bucket.style_list = response.data;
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
        onSetOrder(){
            if(this.set_bucket.order != null){
                this.addingSaveFlag = false;
                $('.app-loader').show();
                let ordId = this.set_bucket.order.order_id;
                axios.get(this.base_url+'/merch/get-order-liability', {
                    params: {
                        order_id: ordId
                    }
                })
                .then(response => {
                    $('.app-loader').hide();
                    if(response.data.type === 'success'){
                        this.addingSaveFlag = true;
                        this.set_bucket.order.liability_qty = response.data.liability_qty;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                })
            }
            // console.log(this.set_bucket)
        },
        onChangeOrdQtyChange(ord){
            if(ord.order_qty < ord.liability_qty){
                $.notify('Order Qty can not be less than liability qty');
                ord.order_qty = ord.liability_qty;
            }
        },
        
    }
};
</script>
<style scoped>
    .has-float-text p {
        top: -5px;
    }
    .info-box1 {
        margin-top: 0;
    }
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
    .text-warning {
        color: #c49090 !important;
    }
    .action-button{
        position: relative;
        top: -63px;
        left: 1.8%;
        background: #00000000;
        /* zoom: 89%; */
    }
    .f-20 {
        font-size: 20px !important;
    }
</style>
