<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <router-link :to="{ name: 'os-transfer-order' }" tag="a" class="btn btn-sm btn-primary text-white"><i class="las la-plus"></i> Transfer Order </router-link>
            <router-link :to="{ name: 'os-po-list' }" tag="a" class="btn btn-sm btn-warning text-white"><i class="las la-list-ol"></i> Order PO List </router-link>
            <router-link :to="{ name: 'os-order-color' }" tag="a" class="btn btn-sm btn-success text-white"><i class="las la-list-ol"></i> Order Color List </router-link>
        </div>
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
            <!-- order transfer modal -->
            <div class="modal right fade" id="order-transfer-modal" tabindex="-1" role="dialog"
                aria-labelledby="order-transfer-modal" aria-hidden="true" data-backdrop="false">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center text-capitalize" id="modal-title-right">Order {{ order_transfer.category }} - {{ order_transfer.order_info.os_order_code }} </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div v-if="order_transfer.loader" class="animationLoading">
                                <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div><div id="seven"></div>
                            </div>
                            <div v-else class="modal-content-result" id="content-result">
                                <template v-if="order_transfer.category == 'transfer'">
                                    <div v-if="order_transfer.other_info.trans_order" class="row">
                                        <div class="offset-1 col-10">
                                            <div class="row">
                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                        <v-select v-model="order_transfer.other_info.trans_order.type" :options="order_transfer.other_info.order_stage" placeholder="Choose Type..." id="transfer-type" @input="onChangeType"></v-select>
                                                        <label for="transfer-type" > Transfer Type </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                        <v-select v-model="order_transfer.other_info.trans_order.os_unit_id" :options="attributes.unit_select_list" label="shortcode" :reduce="(unit) => unit.id" placeholder="Choose GSL unit..." id="gsl-unit"></v-select>
                                                        <label for="gsl-unit"> GSL Unit </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="os_style" placeholder="Style No" :value="order_transfer.order_info.style" readonly />
                                                        <label for="os_style" >Style No </label>
                                                    </div>
                                                </div>

                                            </div>
                                            <template v-if="order_transfer.other_info.order && typeof order_transfer.other_info.order !== 'undifined'">
                                                <div class="row">
                                                    <div class="col-sm-6 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" class="form-control" id="original_os_style" placeholder="Style No" :value="order_transfer.order_info.style" readonly />
                                                            <label for="original_os_style" >Original Style No </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" class="form-control" id="seanson-name" placeholder="Season Name" v-model="order_transfer.order_info.season" autocomplete="off" readonly />
                                                            <label for="seanson-name" > Season </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" class="form-control" id="product-number" v-model="order_transfer.order_info.product_type" placeholder="Product" autocomplete="off" readonly />
                                                            <label for="product-number" > Product </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="month" class="form-control" id="mr-year-month-order" v-model="order_transfer.other_info.order.ord_month_year" placeholder="Month-Year"required="required" autocomplete="off" readonly />
                                                            <label for="mr-year-month-order" > Prod Month </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="date" class="form-control" id="mr-order-delivery-date" v-model="order_transfer.other_info.order.order_delivery_date" placeholder=" Month-Year"required="required" autocomplete="off" readonly />
                                                            <label for="mr-order-delivery-date" > Delivery Date </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" class="form-control" id="mr-cm" v-model="order_transfer.other_info.order.cm" placeholder=" Month-Year"required="required" autocomplete="off" readonly />
                                                            <label for="mr-cm" > CM </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="text" class="form-control" id="spent-cm" v-model="order_transfer.other_info.spentCm" placeholder=" Month-Year"required="required" autocomplete="off" readonly />
                                                            <label for="spent-cm" >CM has already been spent</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-float-label">
                                                            <input type="date" id="mr-pcd" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="order_transfer.other_info.order.pcd" readonly />
                                                            <label for="mr-pcd" > PCD </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="month" class="form-control" id="gsl-year-month-order" v-model="order_transfer.other_info.trans_order.month_year" placeholder=" Month-Year" required="required" autocomplete="off" :min="order_transfer.other_info.trans_order.min_month_year" :max="order_transfer.other_info.trans_order.max_month_year" />
                                                            <label for="gsl-year-month-order" > GSL Prod Month </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="date" class="form-control" id="gsl-delivery-ex-factory" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order_transfer.other_info.trans_order.order_delivery_date" autocomplete="off" />
                                                            <label for="gsl-delivery-ex-factory" > GSL Delivery Date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="number" id="gsl-cm" placeholder="Enter GSL CM" class="form-control" autocomplete="off" v-model="order_transfer.other_info.trans_order.cm" required />
                                                            <label for="gsl-cm" > GSL CM </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                            <div v-if="!transferTypeLoader" class="info-box1 has-float-text">
                                                                <a v-if="order_transfer.other_info.trans_order.type !== null" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show" class="number fwb" @click="onClickOrderSplit(order_transfer.clr_info, order_transfer.order_info, 'master')">{{ order_transfer.other_info.trans_order.order_qty }}</a>
                                                                <a v-else class="number fwb"> - </a>
                                                                <p>Order Quantity</p>
                                                            </div>
                                                            <div v-else style="margin: 7px;">
                                                                <a class="number fwb">
                                                                    <i class="las la-spinner f-25"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 pr-0">
                                                        <div class="form-group">
                                                            <button @click="updateTransferOrder" class="btn btn-outline-success pull-right" type="button">
                                                                <i class="fa fa-save"></i> Update
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            <div class="w-100 text-center">
                                                <h5 class="text-red">{{ order_transfer.other_info.error_msg }}</h5>
                                            </div>

                                        </div>
                                    </div>
                                </template>
                                <template v-if="order_transfer.category == 'edit'">
                                    <div class="row">
                                        <div class="offset-1 col-10">
                                            <div class="row">
                                                
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                        <v-select v-model="order_transfer.order_info.os_unit_id" :options="attributes.unit_select_list" label="shortcode" :reduce="(unit) => unit.id" placeholder="Choose GSL unit..." id="gsl-unit"></v-select>
                                                        <label for="gsl-unit"> GSL Unit </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="os_style" placeholder="Style No" :value="order_transfer.order_info.style" readonly />
                                                        <label for="os_style" >Style No </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="original_os_style" placeholder="Style No" :value="order_transfer.order_info.style" readonly />
                                                        <label for="original_os_style" >Original Style No </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="seanson-name" placeholder="Season Name" v-model="order_transfer.order_info.season" autocomplete="off" readonly />
                                                        <label for="seanson-name" > Season </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="product-number" v-model="order_transfer.order_info.product_type" placeholder="Product" autocomplete="off" readonly />
                                                        <label for="product-number" > Product </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="month" class="form-control" id="gsl-year-month-order" v-model="order_transfer.order_info.month_year" placeholder=" Month-Year" />
                                                        <label for="gsl-year-month-order" > GSL Prod Month </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="date" id="mr-pcd" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="order_transfer.order_info.pcd" />
                                                        <label for="mr-pcd" > PCD </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div v-if="order_transfer.order_info.master_order_id == null" class="form-group has-required has-float-label select-search-group">
                                                        <v-select v-model="order_transfer.order_info.type" :options="attributes.all_stage" placeholder="Choose Type..." id="transfer-type" ></v-select >
                                                        <label for="transfer-type" > Transfer Type </label>
                                                    </div>
                                                    <div v-else class="info-box1 has-float-text">
                                                        <a>{{ order_transfer.order_info.type }}</a>
                                                        <p>Transfer Type</p>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="date" class="form-control" id="gsl-delivery-ex-factory" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order_transfer.order_info.odd" autocomplete="off" />
                                                        <label for="gsl-delivery-ex-factory" >Delivery Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="number" id="gsl-cm" placeholder="Enter GSL CM" class="form-control" autocomplete="off" v-model="order_transfer.order_info.cm" required />
                                                        <label for="gsl-cm" > GSL CM </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                        <div class="info-box1 has-float-text">
                                                            <a v-if="order_transfer.order_info.master_order_id == null" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show" class="number fwb" @click="onClickOrderSplit(order_transfer.clr_info, order_transfer.order_info, 'master')">{{ order_transfer.order_info.order_qty }}</a>
                                                            <a v-else>{{ order_transfer.order_info.order_qty }}</a>
                                                            <p>Order Quantity</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col pr-0">
                                                    <div class="form-group">
                                                        <button @click="updateOrder" class="btn btn-outline-success pull-right" type="button">
                                                            <i class="fa fa-save"></i> Update
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="parseInt(order_transfer.order_info.order_qty) != parseInt(order_transfer.order_info.previous_qty)" class="create_new_order">
                                    <hr>
                                    <div class="panel panel-info border-panel">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <div class="col text-left pa-7">
                                                    <a @click="addNewBucket('new')" type="button" class="btn btn-sm btn-outline-primary"> <i class="fa fa-plus"></i> Add New</a>
                                                    
                                                    &nbsp; &nbsp; <a class="text-primary">Remaining Qty : {{ remainingLiability }}</a>
                                                    <!-- &nbsp; &nbsp;
                                                    <a class="text-red">Adjust Liability: {{ parseInt(adjustLiability) }}</a>
                                                    &nbsp; &nbsp;
                                                    <a class="text-red" v-if="liability_flag == 1">Adjust Qty is not equal!</a> -->
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body" v-if="remaining_bucket.length > 0" style="height: calc(70vh)">
                                            <div v-for="(ord, i) in remaining_bucket" class="panel panel-success mb-0">
                                                <div class="panel-heading text-capitalize">
                                                    <button class="btn btn-sm btn-outline-danger" @click="removeBucket(i)"><i class="las la-trash f-16"></i> Remove Order</button>
                                                </div>
                                                <div class="panel-body">
                                                    <div class="offset-1 col-10">
                                                        <div class="row">
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-required has-float-label select-search-group">
                                                                    <v-select v-model="ord.type" :options="order_transfer.other_info.order_stage" placeholder="Choose Type..." id="transfer-type" disabled></v-select>
                                                                    <label for="transfer-type" > Transfer Type </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" class="form-control" id="os_style" placeholder="Style No" :value="ord.style" readonly />
                                                                    <label for="os_style" >Style No </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" class="form-control" id="original_os_style" placeholder="Style No" :value="ord.style" readonly />
                                                                    <label for="original_os_style" >Original Style No </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" class="form-control" id="seanson-name" placeholder="Season Name" v-model="ord.season" autocomplete="off" readonly />
                                                                    <label for="seanson-name" > Season </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" class="form-control" id="product-number" v-model="ord.product_type" placeholder="Product" autocomplete="off" readonly />
                                                                    <label for="product-number" > Product </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-float-label">
                                                                    <input type="date" id="mr-pcd" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="ord.pcd" readonly />
                                                                    <label for="mr-pcd" > PCD </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3 pr-0">
                                                                <div class="form-group has-required has-float-label select-search-group">
                                                                    <v-select v-model="ord.os_unit_id" :options="attributes.unit_select_list" label="shortcode" :reduce="(unit) => unit.id" placeholder="Choose GSL unit..." id="gsl-unit"></v-select>
                                                                    <label for="gsl-unit"> GSL Unit </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="month" class="form-control" id="gsl-year-month-order" v-model="ord.month_year" placeholder=" Month-Year" required="required" autocomplete="off" :min="ord.min_month_year" :max="ord.max_month_year" />
                                                                    <label for="gsl-year-month-order" > GSL Prod Month </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-3 pr-0">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="date" class="form-control" id="gsl-delivery-ex-factory" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="ord.odd" autocomplete="off" />
                                                                    <label for="gsl-delivery-ex-factory" > GSL Delivery Date</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-required has-float-label">
                                                                    <input type="number" id="gsl-cm" placeholder="Enter GSL CM" class="form-control" autocomplete="off" v-model="ord.cm" required />
                                                                    <label for="gsl-cm" > GSL CM </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 pr-0">
                                                                <div class="form-group has-required has-float-label">
                                                                    <div class="info-box1 has-float-text">
                                                                        <a v-if="ord.os_unit_id != null" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show" class="number fwb" @click="onClickOrderSplit(ord.po_info, ord, 'child')">{{ ord.order_qty }}</a>
                                                                        <a v-else class="number fwb"> - </a>
                                                                        <p>Order Quantity</p>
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
                                </template>
                                
                                <div class="">
                                    <hr>
                                    <div class="panel panel-info border-panel">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <div class="col text-left pa-7">
                                                    <a class="outline-primary"> <i class="fa fa-list"></i> Order History</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body" style="height: calc(70vh)">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-sm custom-table">
                                                    <thead>
                                                        <tr class="bg-primary sticky-top">
                                                            <th class="capitalize cursor-pointer text-center bg-custom">SL</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">GSL Unit</th>
                                                            <th class="capitalize cursor-pointer text-center bg-custom">Buyer</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">GSL Order No</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Original Style No</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">GSL Style No</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Season</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Product</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Order Qty</th>
                                                            <th class="capitalize cursor-pointer text-center bg-custom">Prod Stage</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">GSL CM</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Month Year</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">ODD</th>
                                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">PCD</th>
                                                            <!-- <th nowrap class="capitalize cursor-pointer text-center bg-custom">Status</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template>
                                                            <tr v-for="(item,i) in order_transfer.other_info.getOsOrders" :key="i">
                                                                <td class="text-center">
                                                                    {{ ++i }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ attributes.unit_list[item.os_unit_id] || null }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ attributes.buyer_list[item.buyer_id] || null }}
                                                                </td>
                                                                <td class="text-center">{{ item.os_order_code }}</td>
                                                                <td class="text-center"> {{ item.modify_style }} </td>
                                                                <td class="text-center"> {{ item.style }} </td>
                                                                <td class="text-center"> {{ item.season }} </td>
                                                                <td class="text-center"> {{ item.product_type }} </td>
                                                                <td class="text-center"> {{ item.order_qty }} </td>
                                                                <td class="text-center"> {{ item.type }} </td>
                                                                <td class="text-center"> {{ item.cm }} </td>
                                                                <td class="text-center"> {{ item.month_year }} </td>
                                                                <td class="text-center"> {{ item.odd }} </td>
                                                                <td class="text-center"> {{ item.pcd }} </td>
                                                                <!-- <td class="text-center"> {{ item.pcd }} </td> -->
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                    <!-- <tfoot>
                                                        <tr class="tsticky-bottom">
                                                            <td colspan="7"><h5 class="text-right">Total Order Qty</h5></td>
                                                            <td><h5 class="text-right">{{ total_order_qty }}</h5></td>
                                                            <td colspan="5"></td>
                                                        </tr>
                                                    </tfoot> -->
                                                </table>
                                            </div>      
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- order split -->
            <div class="modal fade apps-modal apps-data-modal" id="orderClrModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-dialog-centered" role="document" v-if="order_transfer.clr_info && order_transfer.clr_info.length > 0">
                    <div class="modal-content" style="height:auto;left:5%;width: 65%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                        <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center"> Order Split - {{ po_breakdown.info.os_order_code }}</h4>
                            <hr>
                            <div class="item_section row">
                                <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                    <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                        <thead>
                                            <tr class="table-success sticky-top">
                                                <th nowrap="">PO No</th>
                                                <th nowrap="">Delivery Date</th>
                                                <th nowrap="">Color Name</th>
                                                <th nowrap="">Qty</th>
                                                <th nowrap="">Already Transfer</th>
                                                <th nowrap="">Available Qty</th>
                                                <th nowrap="">
                                                    {{ order_transfer.category == 'edit' ?'PO': 'Transfer' }} 
                                                Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="typeof po_breakdown.data !== 'undefined' && po_breakdown.data.length > 0">
                                                <tr v-for="(clr, index) in po_breakdown.data">
                                                    <td nowrap="">{{ clr.po_no }}</td>
                                                    <td nowrap="">{{ clr.delivery_date }}</td>
                                                    <td nowrap="">
                                                        <!-- {{ attributes.color_list[clr.clr_id] }} -->
                                                        {{ clr.clr_id }}
                                                    </td>
                                                    <td>{{ clr.clr_qty }}</td>
                                                    <td>{{ clr.already_transfer }}</td>
                                                    <td>
                                                        <a v-if="clr.max_transfer_qty > 0 && po_breakdown.category === 'child'" @click="fillPOQty(index)" style="cursor: pointer; color: blue;">{{ clr.max_transfer_qty }}</a>
                                                        <p v-else>{{ clr.max_transfer_qty }}</p>
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model.lazy="clr.remaining_transfer" @change="onChangeTransQty(po_breakdown.data, po_breakdown.info)" :disabled="clr.max_transfer_qty > 0 ? false : true" class="form-control" />
                                                    </td>
                                                </tr>
                                                <tr class="tsticky-bottom">
                                                    <td colspan="6"><h4 class="text-center">Total</h4></td>
                                                    <td><h4>{{ po_breakdown.info.order_qty }}</h4></td>
                                                </tr>
                                            </template>
                                            <tr v-else>
                                                <td colspan="7" class="text-center">No Color found!</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                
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
        </div>
    </div>
</template>
<script>
import moment from 'moment'
import DataTable from '../../DataTable.vue';
export default {
    name: "OsOrderList",
    components: {
        DataTable,
    },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            transferTypeLoader: false,
            dialog: false,
            updateBtn: false,
            modalType:'Add',
            modalTitle:'',
            order_po_list:[],
            adjustLiability:0,
            remainingLiability:0,
            liability_flag:1,
            role:'Developer',
            po_breakdown: {
                category: '',
                info: {},
                data:[]
            }, 
            order_transfer:{
                loader: false,
                category: 'transfer',
                order_info: {},
                other_info:{},
                clr_info:[],
            },
            remaining_bucket:[],
            order_edit:{
                loader: false,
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
            dataUrl: "/os-orders-list",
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
                    key: "ref_order_no",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "OS Order No",
                    type: "custom-html",
                    key: "os_order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderOrderNo,
                },
                {
                    title: "Type",
                    type: "text",
                    key: "type",
                    isVisible: true,
                    isFilter: false,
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
                    width: '60px',
                    render: row => this.attributes.unit_list[row.os_unit_id]
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px',
                    render: row => this.attributes.buyer_list[row.buyer_id]
                },
                {
                    title: "Original Style",
                    type: "text",
                    key: "mr_style",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "Plan Style",
                    type: "text",
                    key: "modify_style",
                    isVisible: false,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',
                },
                {
                    title: "GSL Style",
                    type: "text",
                    key: "style",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "ODD",
                    type: "text",
                    key: "odd",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
                },
                {
                    title: "PCD",
                    type: "text",
                    key: "pcd",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '90px',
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
                    title: "CM",
                    type: "text",
                    key: "cm",
                    isVisible: false,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '42px',
                },
                {
                    title: "Season",
                    type: "text",
                    key: "season",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "Product",
                    type: "text",
                    key: "product_type",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '60px',
                },
                {
                    title: "App. Status",
                    type: "custom-html",
                    key: "order_status",
                    isVisible: false,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                },
                // {
                //     title: "FOB",
                //     type: "text",
                //     key: "order_fob",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '42px',
                // },
                {
                    title: "Month Year",
                    type: "text",
                    key: "month_year",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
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
                        // {
                        //     label: "Order Transfer",
                        //     icon: "fa-eye",
                        //     action: this.orderQuickView,
                        //     disabled: () => true
                        // },
                        {
                            label: "Order Transfer",
                            icon: "fa-folder-open",
                            action: this.orderTransfer,
                            disabled: () => false
                            // disabled: row => {
                            //     if (row.order_transfer_status == 0){
                            //         return true;
                            //     }else{
                            //         return false;
                            //     }
                            // }
                        },
                        {
                            label: "Order Edit",
                            icon: "fa-edit",
                            action: this.orderEdit,
                            disabled: () => false
                            // disabled: row => {
                            //     if (row.master_order_id != null){
                            //         return true;
                            //     }else{
                            //         return false;
                            //     }
                            // }
                        },
                        // {
                        //     label: "PO List",
                        //     icon: "fa-list",
                        //     action: this.poList,
                        //     disabled: () => false
                        // },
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
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
    created() {
        this.loadAttributes();
    },
    computed: {
        // 
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/os-orders-list-attributes`)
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
        renderStatus(row) {
            let costingStatus = "";
            if (row.order_status == 'Approval Pending') {
                costingStatus = '<i class="las la-recycle text-yellow f-25"></i>';
            } else{
                costingStatus = '<i class="las la-check-circle text-green f-25"></i>';
            }
            return `<a class="tooltip-container" onClick="showApprovalHistory(${row.order_id}, 1)">
                ${costingStatus}
                <span class="tooltip-text">${row.order_status}</span>
            </a>`;
        },
        loadHeaderItem(){
            const unitOptions = Object.keys(this.attributes.unit_list).map(key => ({ value: key, label: this.attributes.unit_list[key] }));
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }
            
        },
        
        renderOrderNo(row) {
            let bgClr = row.master_order_id !== null ? 'text-warning-color' : '';
            let masterText = row.master_order_id !== null ? `<br> M>${row.master_order_code}` : '';
            return `<a href="#" class="add-new ${bgClr}">
                        ${row.os_order_code}${masterText}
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
        poList(row) {
            console.log(row)
            this.showModal("PO List");
            const url = `/merch/orders/order-wise-po-info/${row.mr_order_id}`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        orderQuickView(row) {
            this.showModal("Order View");
            const url = `/merch/orders/${row.order_id}?view_type=Order%20View`;
            this.fetchDataAndShowModal(url, this.updateModalContent, this.showErrorModalContent);
        },
        orderTransfer(row) {
            this.order_transfer.category = 'transfer';
            this.orderModal(row);
        },
        async orderModal(row) {
            this.transfer_reset();
            $('#order-transfer-modal').modal('show');
            this.order_transfer.loader = true;
            this.order_transfer.order_info = JSON.parse(JSON.stringify(row));
            
            await axios.get(this.base_url+'/os-orders-transfer-create', {
                params: {
                    os_order_id: row.os_order_id,
                    master_order_id: row.master_order_id != null?row.master_order_id:row.os_order_id,
                    // master_order_id: row.os_order_id,
                    mr_order_id: row.mr_order_id,
                    order_qty: row.order_qty,
                    order_type: row.type,
                }
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    this.order_transfer.other_info = response.data.data;
                    this.order_transfer.loader = false;
                    if(this.order_transfer.category == 'edit') {
                        this.onChangeType();
                    }
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                this.order_transfer.loader = false;
            })
        },
        async updateTransferOrder(){
            let flag = 0;
            let msg = '';
            if(parseFloat(this.order_transfer.other_info.trans_order.cm) == 0){
                flag = 1;
                msg = 'GSL CM can not be null';
            }
            if(this.order_transfer.other_info.trans_order.os_unit_id == null){
                flag = 1;
                msg = 'GSL Unit can not be null';
            }
            if(this.order_transfer.other_info.trans_order.month_year == null){
                flag = 1;
                msg = 'GSL Production month can not be null';
            }
            if(this.order_transfer.other_info.trans_order.order_delivery_date == null){
                flag = 1;
                msg = 'GSL delivery date can not be null';
            }
            if(flag === 0){
                $('.app-loader').show();
                let data = {
                    master_order_info: this.order_transfer.order_info,
                    order_info: this.order_transfer.other_info.trans_order,
                    clr_info: this.order_transfer.clr_info
                };
                await axios.post(this.base_url+'/os-orders-transfer-store', data)
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type === 'success'){
                        $('#order-transfer-modal').modal('hide');
                        this.$refs.inside.reset();
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                })
            } else{
                $.notify(msg, 'error');
            }
        },
        async updateOrder(){
            let flag = 0;
            let msg = '';
            if(parseFloat(this.order_transfer.order_info.cm) == 0){
                flag = 1;
                msg = 'GSL CM can not be null';
            }
            if(this.order_transfer.order_info.type == null){
                flag = 1;
                msg = 'Transfer Type can not be null';
            }
            if(this.order_transfer.order_info.odd == null){
                flag = 1;
                msg = 'GSL delivery date can not be null';
            }
            if(flag === 0){
                $('.app-loader').show();
                // await axios.post(this.base_url+'/os-orders-transfer-store', this.order_transfer.order_info)
                await axios.post(this.base_url+'/os-orders/' + this.order_transfer.order_info.os_order_id, {
                    _method: 'PUT',
                    order_data: this.order_transfer.order_info,
                    order_po_info: this.order_transfer.clr_info,
                    bucket: this.remaining_bucket
                })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type === 'success'){
                        $('#order-transfer-modal').modal('hide');
                        this.$refs.inside.reset();
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                })
            } else{
                $.notify(msg, 'error');
            }
        },
        okModal(){
            $('#orderClrModal').modal('hide');
            if(this.order_transfer.category == 'edit') {
                this.onChangeQty();
            }
        },
        orderEdit(row) {
            this.order_transfer.category = 'edit';
            this.orderModal(row);
        },
        async onChangeType() {
            this.transferTypeLoader = true;
            if(this.order_transfer.other_info.trans_order.type != null || this.order_transfer.category == 'edit'){
                await axios.get(this.base_url+'/os-orders-transfer-color-info', {
                    params: {
                        // os_order_id: this.order_transfer.order_info.os_order_id,
                        // master_order_id: this.order_transfer.order_info.master_order_id != null?this.order_transfer.order_info.master_order_id:this.order_transfer.order_info.os_order_id,
                        master_order_id: this.order_transfer.order_info.os_order_id,
                        // mr_order_id: this.order_transfer.order_info.mr_order_id,
                        // order_qty: this.order_transfer.order_info.order_qty,
                        order_type: this.order_transfer.other_info.trans_order.type,
                    }
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.order_transfer.clr_info = response.data.data.clr_data;
                        this.order_transfer.other_info.trans_order.order_qty = response.data.data.clr_total;
                        this.transferTypeLoader = false;

                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    this.order_transfer.loader = false;
                })
            }
        },
        onClickOrderSplit(data, info, category) {
            this.po_breakdown = { category, info, data };

            if (category === 'child') {
                const clrInfo = this.order_transfer.clr_info;

                this.po_breakdown.data.forEach((value, index) => {
                    const clr = clrInfo[index] || {};

                    const maxTransfer = Number(clr.max_transfer_qty) || 0;
                    const remainingTransfer = Number(clr.remaining_transfer) || 0;
                    const bucketTransfer = Number(clr.bucket_transfer_qty) || 0;
                    const valueRemaining = Number(value.remaining_transfer) || 0;
                    value.max_transfer_qty = (maxTransfer + valueRemaining) - (remainingTransfer + bucketTransfer);
                });
            }
            $('#orderClrModal').modal('show');

        },
        transfer_reset() {
            this.transferTypeLoader = false;
        },
        onChangeTransQty(clrData, ord_info) {
            let total = 0;
            clrData.forEach(val => {
                let transferQty = Number(val.remaining_transfer) || 0;
                let maxTransferQty = this.po_breakdown.category === 'master'
                    ? (Number(val.max_transfer_qty) || 0) - (Number(val.bucket_transfer_qty) || 0)
                    : Number(val.max_transfer_qty) || 0;

                if (transferQty > maxTransferQty && maxTransferQty > 0) {
                    transferQty = maxTransferQty;
                    val.remaining_transfer = transferQty;
                }

                if (transferQty > 0) {
                    total += transferQty;
                }
            });

            if (this.po_breakdown.category === 'child') {
                const po_wise_qty = {};

                this.remaining_bucket.forEach(po => {
                    po.po_info.forEach(value => {
                        if (!po_wise_qty[value.po_id]) {
                            po_wise_qty[value.po_id] = 0;
                        }
                        po_wise_qty[value.po_id] += parseInt(value.remaining_transfer);
                    });
                });
                // console.log(po_wise_qty)
                this.order_transfer.clr_info.forEach(value => {
                    if (po_wise_qty[value.po_id] || po_wise_qty[value.po_id] == 0) {
                        value.bucket_transfer_qty = po_wise_qty[value.po_id];
                    }
                });
            } else {
                this.order_transfer.other_info.trans_order.order_qty = total;
            }

            ord_info.order_qty = total;
        },

        onChangeQty(){
            let liability = parseInt(this.order_transfer.order_info.order_qty) + parseInt(this.order_transfer.order_info.liability_qty);
            let remainingLiability = liability - parseInt(this.order_transfer.order_info.previous_qty);
            this.remainingLiability = remainingLiability;
            if(remainingLiability > 0){
                this.updateBtn = false;
                this.remainingFlag = true;
            }else{
                this.remainingFlag = false;
                this.updateBtn = true;
            }
        },
        addNewBucket(type) {
            let order_info = JSON.parse(JSON.stringify(this.order_transfer.order_info));
            order_info.order_qty = 0;
            order_info.os_unit_id = null;
            let poInfo = JSON.parse(JSON.stringify(this.order_transfer.clr_info));
            poInfo.map(function(value) {
                let maxQty = parseInt(value.max_transfer_qty) - (parseInt(value.remaining_transfer) + parseInt(value.bucket_transfer_qty));
                value.remaining_transfer = 0;
                value.max_transfer_qty = maxQty;
            });
            order_info.po_info = poInfo;
            this.remaining_bucket.push(order_info);
            // this.onChangeTransQty(poInfo, order_info)
        },
        removeBucket(index) {
            if (index > -1 && index < this.remaining_bucket.length) {
                this.remaining_bucket.splice(index, 1);
            }
            this.onChangeNewQty();
            const po_wise_qty = {};
            this.remaining_bucket.forEach(po => {
                po.po_info.forEach(value => {
                    if (!po_wise_qty[value.po_id]) {
                        po_wise_qty[value.po_id] = 0;
                    }
                    po_wise_qty[value.po_id] += parseInt(value.remaining_transfer);
                });
            });
            // console.log(po_wise_qty)
            this.order_transfer.clr_info.forEach(value => {
                if (po_wise_qty[value.po_id]) {
                    value.bucket_transfer_qty = po_wise_qty[value.po_id];
                }
            });
        },
        onChangeNewQty(){
            let adjust = 0;
            $.each(this.remaining_bucket, function(key, val){
                adjust += parseInt(val.order_qty) > 0?parseInt(val.order_qty):0;
            });
            this.adjustLiability = adjust;
            if(this.adjustLiability < this.remainingLiability){
                this.liability_flag = 1;
            }else{
                this.liability_flag = 0;
            }
        },
        fillPOQty(index) {
            const selected = this.po_breakdown.data[index];
            if (selected && selected.max_transfer_qty > 0) {
              this.po_breakdown.data[index].remaining_transfer = selected.max_transfer_qty;
              this.onChangeTransQty(this.po_breakdown.data, this.po_breakdown.info);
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
    .info-box1 {
        width: 100px;
        border: 1px solid #d1d1d1;
        border-radius: 5px;
        padding: 5px;
        text-align: center;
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
    .text-warning-color {
        color: #77663b !important;
    }
    @media (max-width: 479px) {
        div#breadcrumbs {
            margin-top: -20px !important;
        }
        .column-hide-show {
            display: none;
        }
    }
</style>
