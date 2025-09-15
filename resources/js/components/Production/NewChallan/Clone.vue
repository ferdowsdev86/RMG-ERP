<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div v-if="loader" class="modal-content">

                <div class="row">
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
            </div>
            <div v-else class="modal-content">
                <div class="modal-header py-1">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Challan List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Challan Clone
                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <form id="sampleModal">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="challan_type" v-model="inputField.challan_type_name" class="form-control" autocomplete="off" readonly="readonly" />
                                        <label for="challan_type">Challan Type</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.unit"
                                            :options="Object.values($parent.attributes.unit)" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..." disabled></v-select>
                                        <label for="unit">{{ inputField.challan_type && [2,4,5].includes(parseInt(inputField.challan_type)) ? 'From Unit' : 'Unit' }}</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && [1,2,4,5].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label" :class="[1,2,4,5].includes(parseInt(inputField.challan_type)) ? 'has-required' : ''">
                                        <v-select id="unit" class="select-data" v-model="inputField.to_unit" @input="checkSameUnit"
                                            :options="toUnits" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="unit">To Unit</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,4].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="destination" class="form-control" v-model="inputField.destination"
                                            placeholder="Enter Destination..."  autocomplete="off" />
                                        <label for="destination">Destination</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,4].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="to_address" v-model="inputField.to_address"
                                            placeholder="Enter To Address..." class="form-control" />
                                        <label for="to_address">To Address</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.to_unit) === -1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="to_address" v-model="inputField.to_address"
                                            placeholder="Enter To Address..." class="form-control" />
                                        <label for="to_address">To Address</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="![1,2,4,5].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="buyer" class="select-data" v-model="inputField.buyer"
                                            @input="refreshOrder" :options="Object.values($parent.attributes.buyer)
                                                " label="label" :reduce="(buyer) => buyer.value"
                                            placeholder="Select Buyer..." disabled></v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="challan_no" v-model="inputField.challan_no"
                                            class="form-control" autocomplete="off" placeholder="Enter Challan Number"
                                            readonly="readonly" />
                                        <label for="challan_no">Challan Number</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input :type="parseInt(inputField.challan_type) === 0 ? 'text' : 'date'" v-model="inputField.challan_date"
                                            class="datepicker form-control" id="challan_date" autocomplete="off" :readonly="parseInt(inputField.challan_type) === 0 ? true : false"
                                             />
                                        <label for="challan_date">Challan Date</label>
                                    </div>
                                </div>


                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input v-if="inputField.challan_type == 1 ||
                                            Object.values(transports)
                                                .length == 0
                                            " type="text" id="transport_name" v-model="inputField.transport_name"
                                            class="form-control" autocomplete="off" placeholder="Enter Transport Name" />
                                        <v-select v-else id="transport_name" class="select-data" @input="get_transport_sl"
                                            v-model="inputField.transport_name" :options="Object.values(transports)"
                                            label="transport_name" :reduce="(transport_name) =>
                                                    transport_name.transport_name
                                                " placeholder="Select Transport Name..."></v-select>
                                        <label for="transport_name">Transport Name</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1"  v-if="inputField.challan_type != 1 && Object.values(transports).length != 0">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select id="vehicle_sl" class="select-data" v-model="inputField.tracking_id"
                                            :options="Object.values(transports_sl)" label="vehicle_sl"
                                            :reduce="(vehicle_sl) => vehicle_sl.id"
                                            placeholder="Select Vehicle SL..."></v-select>
                                        <label for="vehicle_sl">Vehicle SL</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="vehicle_no" v-model="inputField.vehicle_no"
                                            class="form-control" autocomplete="off" placeholder="Enter Vehicle Number" />
                                        <label for="vehicle_no">Vehicle Number</label>
                                    </div>
                                </div>

                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="ship_mode" class="select-data" v-model="inputField.ship_mode"
                                            :options="Object.values($parent.attributes.ship_mode)" label="label"
                                            :reduce="(ship_mode) => ship_mode.value"
                                            placeholder="Select Ship Mode..."></v-select>
                                        <label for="ship_mode">Ship Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="driver_name" v-model="inputField.driver_name"
                                            class="form-control" autocomplete="off" placeholder="Enter Driver Name" />
                                        <label for="driver_name">Driver Name</label>
                                    </div>
                                </div>

                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="licence_no" v-model="inputField.licence_no"
                                            class="form-control" autocomplete="off" placeholder="Enter Licence Number" />
                                        <label for="licence_no">Licence Number</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">

                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="contact" v-model="inputField.contact" class="form-control"
                                            autocomplete="off" placeholder="Enter Contact" />
                                        <label for="contact">Contact</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" id="transport_in_date" v-model="inputField.transport_in_date"
                                            class="form-control" autocomplete="off" placeholder="Enter Date" />
                                        <label for="transport_in_date">Transport In Date</label>
                                    </div>
                                </div>

                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="lock_no" v-model="inputField.lock_no" class="form-control"
                                            autocomplete="off" placeholder="Enter Lock Number" />
                                        <label for="lock_no">Lock Number</label>
                                    </div>
                                </div>

                                <div class="col-md-4 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <textarea id="remarks" v-model="inputField.remarks"
                                            placeholder="Enter remarks..." style="
                                                border-radius: 6px;
                                                border: 1px solid #d7dbda;
                                                height: 35px;
                                                border-color: #d7dbda;
                                                width: 100%;
                                                padding: 5px 12px;
                                            " autocomplete="off" rows="1"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>
                            </div>

                            <template v-if="inputField.challan_type == 0">
                               <div class="row">
                                <div class="col-md-4 mb-4">
                                        <input type="checkbox" v-model="inputField.is_hub" /> Challan for HUB
                                    </div>
                                <div class="col-md-8 text-right p-0 mb-4">
                                    <a class="btn btn-primary btn-sm" @click="addOrder" style="color: white">
                                        <i class="las la-plus-circle"></i> Add Order
                                    </a>
                                </div>
                               </div>
                                <div class="row" style="height: 100vh">
                                    <div class="px-3 w-100 table-responsive"
                                        style="max-height: calc(100vh - 345px); z-index: 0">
                                        <table class="table table-sm table-bordered table-hover" style="display: table">
                                            <thead>
                                                <tr class="sticky-top" style="background: aliceblue;">
                                                    <th scope="col">Po NO</th>
                                                    <th scope="col">Order Code</th>
                                                    <th scope="col" style="width: 95px">Style No</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Color</th>
                                                    <th scope="col">Po Qty</th>
                                                    <th scope="col">Country</th>
                                                    <th scope="col" style="width: 82px">Ship Qty</th>
                                                    <th scope="col">UOM</th>
                                                    <th scope="col" style="width: 62px">PKG Qty</th>
                                                    <th scope="col">UOM</th>
                                                    <th scope="col" style="width: 110px">Invoice No</th>
                                                    <th scope="col" style="width: 110px">Invoice Qty</th>
                                                    <th scope="col" style="width: 110px">Remarks</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="14" style="text-align: center;" v-if="inputField.order.length == 0">No PO Found</td>
                                                </tr>
                                                <tr v-for="(order_item, index) in inputField.order" :key="index">
                                                    <td>{{ order_item.po_no }}</td>
                                                    <td>{{  order_item.order_code }}</td>
                                                    <td>{{ order_item.stl_no }}</td>
                                                    <td>{{ order_item.stl_description }}</td>
                                                    <td>{{ order_item.clr_name }}</td>
                                                    <td>{{ order_item.po_qty }}</td>
                                                    <td>
                                                        <v-select style="width: 100px" class="select-data"
                                                            v-model="order_item.po_delivery_country"
                                                            :options="Object.values($parent.attributes.country)"
                                                            label="label" :reduce="(country) => country.value"
                                                            placeholder="Country"></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input type="number" v-model="order_item.shift_qty"
                                                            class="form-control p-0" style=" text-align: center; "
                                                            autocomplete="off" />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select style="width: 80px" class="select-data"
                                                            v-model="order_item.shift_uom_id"
                                                            :options="Object.values($parent.attributes.uom)" label="label"
                                                            :reduce="(uom) => uom.value"
                                                            placeholder="UOM"></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input type="number" v-model="order_item.carton_qty" class="form-control p-0" style="text-align: center;" autocomplete="off" />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select style="width: 80px" class="select-data"
                                                            v-model="order_item.uom_id" :options="Object.values($parent.attributes.uom)"
                                                            label="label"
                                                            :reduce="(uom) => uom.value"
                                                            placeholder="UOM"></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        {{ order_item.invoice }}
                                                    </td>
                                                    <td class="p-1">
                                                        {{ order_item.inv_qty }}
                                                    </td>
                                                    <td class="p-1">
                                                        <textarea class="p-0"
                                                            v-model="order_item.remarks"
                                                            style="border-radius: 6px; border: 1px solid #d7dbda; height: 35px; border-color: #d7dbda; width: 100%; padding: 5px 12px!important;"
                                                            autocomplete="off"
                                                            rows="1"></textarea>
                                                    </td>
                                                    <td class="p-1" style="
                                                            text-align: center;
                                                        ">
                                                        <div class="d-flex flex-row">
                                                            <div class="pr-1">
                                                                <a type="button"
                                                                    class="btn btn-xs btn-primary"
                                                                    @click="copyExportOrder(order_item, index)">
                                                                    <i class="ace-icon fa fa-files-o"></i>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <a type="button"
                                                                    class="btn btn-xs btn-danger"
                                                                    @click="removeExportOrder(order_item.po_id, index)">
                                                                    <i class="ace-icon fa fa-trash"></i>
                                                                </a>
                                                            </div>
                                                        </div>

                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                            <template v-if="inputField.challan_type == 1">
                                <div class="row mt-3">
                                    <div class="btn-group column-hide-show" role="group" style="margin-left:15px;">
                                        <button id="per-page-dropdown" type="button"
                                            class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius:5px !important;">
                                            <i class="lar la-eye-slash"></i> Column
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
                                                            v-for="(column, column_index) in challan_table_columns"
                                                            :key="column_index"
                                                            style="padding-bottom: 0px; padding-top: 3px">

                                                        <h6>{{ column.title }}</h6>

                                                        <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                            <input type="checkbox"
                                                                class="custom-control-input bg-primary float-right"
                                                                :id="'column_' + column.key"
                                                                v-model="column.isVisible">
                                                            <label class="custom-control-label" style="min-width: 0px;" :for="'column_' + column.key"></label>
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
                                    <div class="px-3 w-100 table-responsive"
                                        style="height: calc(100vh - 345px); z-index: 0">
                                        <table class="table table-sm table-bordered table-hover" style="display: table">
                                            <thead>
                                                <tr class="sticky-top" style="background: aliceblue;">
                                                     <template v-for="(column,i) in challan_table_columns">
                                                        <th scope="col" class="bg-primary" :key="i" v-if="column.isVisible" :style="{textAlign: column.textAlign}">{{ column.title }}</th>
                                                    </template>
                                                    <th style="text-align: center;width: 50px;" class="bg-primary">
                                                        <i class="fa fa-trash"></i>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(order_item, index) in inputField.order" :key="index">
                                                    <template v-for="(column,i) in challan_table_columns">
                                                        <td class="p-1" v-if="column.key === 'item' && column.isVisible" :key="index+'_'+i">
                                                            <!-- <v-select :id="`item_${index}_${i}`" class="select-data w-100"
                                                                v-model="order_item.item" :options="Object.values(cat_item)"
                                                                label="item_name" :reduce="(item_name) => item_name.id"
                                                                placeholder="Item..."></v-select> -->
                                                            <input type="text" :id="`item_${index}_${i}`" v-model="order_item.item"
                                                            class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'buyer_id' && column.isVisible" :key="index+'_'+i">
                                                                <v-select :id="`buyer_id_${index}_${i}`" class="select-data w-100" v-model="order_item.buyer_id"
                                                                :options="Object.values($parent.attributes.buyer)
                                                                    " label="label" :reduce="(buyer) => buyer.value"
                                                                placeholder="Select Buyer..."></v-select>
                                                        </td>

                                                        <td class="p-1" v-if="column.key === 'br_id' && column.isVisible" :key="index+'_'+i">
                                                                <v-select :id="`br_id_${index}_${i}`" class="select-data w-100" v-model="order_item.brand"
                                                                :options="Object.values($parent.attributes.brand).filter((brand) => parseInt(brand.b_id) === parseInt(order_item.buyer_id))
                                                                    " label="br_name" :reduce="(brand) => brand.br_id"
                                                                placeholder="Select Brand..." :disabled="!order_item.buyer_id"></v-select>
                                                        </td>


                                                        <td class="p-1" v-if="column.key === 'stl_no' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`stl_no_${index}_${i}`" v-model="order_item.stl_no
                                                                " class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'order_code' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`order_code_${index}_${i}`" v-model="order_item.order_code
                                                                " class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'po_no' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`po_no_${index}_${i}`" v-model="order_item.po_no
                                                                " class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'stl_description' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`stl_description_${index}_${i}`" class="remarks form-control" v-model="order_item.stl_description" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'clr_name' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`clr_name_${index}_${i}`" v-model="order_item.clr_name
                                                                " class="form-control" autocomplete="off" />
                                                        </td>

                                                        <td class="p-1" v-if="column.key === 'po_qty' && column.isVisible" :key="index+'_'+i">
                                                            <input type="number" :min="0" :id="`po_qty_${index}_${i}`" v-model="order_item.po_qty
                                                                " class="form-control text-center" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'shift_qty' && column.isVisible" :key="index+'_'+i">
                                                            <input type="number" :id="`shift_qty_${index}_${i}`" v-model="order_item.shift_qty
                                                                " class="form-control text-center" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'shift_uom_id' && column.isVisible" :key="index+'_'+i" style="width: 85px">
                                                            <v-select :id="`uom_${index}_${i}`" class="select-data"
                                                                v-model="order_item.shift_uom_id"
                                                                :options="Object.values($parent.attributes.uom)" label="label"
                                                                :reduce="(uom) => uom.value" placeholder="UOM"></v-select>
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'carton_qty' && column.isVisible" :key="index+'_'+i">
                                                            <input type="number" v-model="order_item.carton_qty
                                                                " class="form-control " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'uom' && column.isVisible" :key="index+'_'+i" style="width: 85px">
                                                            <v-select style="width: 80px" class="select-data"
                                                                v-model="order_item.uom"
                                                                :options="Object.values($parent.attributes.uom)" label="label"
                                                                :reduce="(uom) => uom.value" placeholder="UOM"></v-select>
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'invoice' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" v-model="order_item.invoice
                                                                " class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'rmks' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" class="remarks form-control" v-model="order_item.rmks" />
                                                        </td>
                                                    </template>
                                                    <td class="p-1" style="
                                                            text-align: center;
                                                        ">
                                                        <a type="button"
                                                            class="btn btn-xs btn-danger btn-danger" @click="
                                                                removeGeneralOrder(
                                                                    index
                                                                )
                                                            ">
                                                            <i class="ace-icon fa fa-trash text-white">
                                                            </i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td :colspan="challan_table_columns.filter(c => c.isVisible).length + 1">
                                                        <button type="button" class="btn btn-xs btn-outline-success"
                                                            @click="addGeneralOrder">
                                                            <i class="ace-icon fa fa-plus bigger-120"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="modal-footer py-1">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="$emit('hideModal')">
                                <i class="las la-times"></i> Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="save()">
                                <i class="las la-check"></i> Save
                            </button>
                        </div>
                    </form>
                </div>
                <v-app>
                    <!-- start addOrder modal -->
                    <v-dialog v-model="dialog" persistent max-width="960px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <div class="d-flex justify-content-between" style="
                                        align-items: center;
                                        padding-bottom: 5px;
                                        width: 100%;
                                    ">
                                    <div>
                                        <h6>Order</h6>
                                    </div>
                                    <div>
                                        <input type="text"
                                            v-model="search_po_no"
                                            @keyup.enter="addOrder"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Search PO No" />
                                    </div>
                                </div>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container class="px-0">
                                    <div class="w-100 table-responsive" style="height: 385px">
                                        <table class="table table-sm table-bordered table-hover" style="display: table">
                                            <thead>
                                                <tr class="sticky-top" style="background: aliceblue">
                                                    <th scope="col"></th>
                                                    <th scope="col">Po NO</th>
                                                    <th scope="col">Order Code</th>
                                                    <th scope="col">Style</th>
                                                    <th scope="col">Country</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Color</th>
                                                    <th scope="col">Po Qty</th>
                                                    <th scope="col">Invoice No</th>
                                                    <th scope="col">Invoice Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" style="text-align: center" v-if="order.length == 0">
                                                        No Po Found
                                                    </td>
                                                </tr>
                                                <tr v-for="(order_item, index) in filteredPoData" :key="index">
                                                    <td>
                                                        <input type="checkbox"
                                                            v-model="order_item.check"
                                                            @change="toggleChk(order_item)" />
                                                    </td>
                                                    <td>{{ order_item.po_no }}</td>
                                                    <td>{{ order_item.order_code }}</td>
                                                    <td>{{ order_item.stl_no }}</td>
                                                    <td>{{ order_item.cnt_name }}</td>
                                                    <td>{{ order_item.stl_description }}</td>
                                                    <td>{{ order_item.clr_name }}</td>
                                                    <td>{{ order_item.po_qty }}</td>
                                                    <td>{{ order_item.invoice }}</td>
                                                    <td>{{ order_item.inv_qty }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="dialog = false">
                                    Close
                                </v-btn>
                                <v-btn color="blue darken-1" @click="done" style="color: white">
                                    Done
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end addOrder modal -->
                </v-app>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    name: "Challan_Clone",
    props: ["data", "challan_id"],
    data() {
        return {
            loader: true,
            resultData: null,
            // challan_id: null,
            transports: [],
            transports_sl: [],
            inputField: {
                unit: null,
                to_unit: null,
                destination: null,
                buyer: null,
                transport_name: null,
                tracking_id: null,
                challan_no: null,
                challan_date_time: null,
                challan_date: null,
                ship_mode: "",
                challan_type: 0,
                order: [],
                wash_po_data:[],
                remarks:'',
                is_hub:false
            },
            dialog: false,
            order: [],
            selectedOrder: [],
            cat_item: [],
            filter_po_no: "",
            search_po_no: "",
            challan_table_columns: [
                { key: 'item', title: 'Item', isVisible: true },
                { key: 'buyer_id', title: 'Buyer', isVisible: false },
                { key: 'br_id', title: 'Brand', isVisible: false },
                { key: 'stl_no', title: 'Style', isVisible: false },
                { key: 'order_code', title: 'Order Code', isVisible: false },
                { key: 'po_no', title: 'PO No', isVisible: false },
                { key: 'stl_description', title: 'Description', isVisible: true },
                { key: 'clr_name', title: 'Color', isVisible: false },
                { key: 'po_qty', title: 'PO Qty', isVisible: false },
                { key: 'shift_qty', title: 'Transfer Qty', isVisible: true },
                { key: 'shift_uom_id', title: 'Transfer UOM', isVisible: true },
                { key: 'carton_qty', title: 'Carton Qty', isVisible: false },
                { key: 'uom', title: 'PKG UOM', isVisible: false },
                { key: 'invoice', title: 'Invoice', isVisible: false },
                { key: 'rmks', title: 'Remarks', isVisible: true }
            ]
        };
    },
    created() {
        // let self = this;
        this.resultData = [];

        axios
            .get("/production/newchallan/list/" + this.challan_id + "/edit")
            .then((response) => {
                if (response.data.type === "success") {
                    this.resultData = response.data.value;

                    // this.challan_id = this.resultData.challan_id;

                    let master_data = this.resultData.master_data;

                    this.inputField.unit = master_data.unit_id ? parseInt(master_data.unit_id) : null;
                    this.inputField.to_unit = master_data.to_unit_id ? parseInt(master_data.to_unit_id) : null;
                    this.inputField.buyer = master_data.mr_buyer_b_id ?? null;
                    this.inputField.challan_no = null;
                    this.inputField.challan_date = null;
                    this.inputField.ship_mode = master_data.ship_mode_id ?? null;
                    this.inputField.challan_type = parseInt(master_data.challan_type) ?? null;

                    this.inputField.challan_type_name = "General/Get Pass";
                    if (this.inputField.challan_type == 0) {
                        this.inputField.challan_type_name = "Export";
                    }

                    this.inputField.to_address = master_data.to_address ?? null;
                    this.inputField.licence_no = master_data.licence_no ?? null;
                    this.inputField.lock_no = master_data.lock_no ?? null;
                    this.inputField.transport_name = master_data.transport_name ?? null;
                    this.inputField.driver_name = master_data.driver_name ?? null;
                    this.inputField.contact = master_data.contact ?? null;
                    this.inputField.transport_in_date = master_data.transport_in_date ?? null;
                    this.inputField.destination = master_data.destination ?? null;
                    this.inputField.vehicle_no = master_data.vehicle_no ?? null;
                    this.inputField.is_hub = parseInt(master_data.is_hub) === 1 ? true : false;

                    this.generateChallanNo();

                    // this.order = this.resultData.po_order;

                    if (master_data.challan_type != "1") {
                        this.inputField.order = this.resultData.child_data
                    }
                    this.cat_item = this.resultData.cat_item;
                    if (master_data.challan_type == "1") {
                        Object.entries(this.resultData.child_general_data).forEach(
                            ([key, value]) => {
                                this.inputField.order.push({
                                    id: value.id,
                                    item: value.item,
                                    buyer_id: value.buyer_id,
                                    brand: value.brand_id,
                                    po_no: value.po_no,
                                    order_code: value.order_code,
                                    stl_no: value.stl_no,
                                    stl_description: value.stl_description,
                                    clr_name: value.clr_name,
                                    po_qty: value.po_qty,
                                    shift_qty: value.shift_qty,
                                    shift_uom_id: value.shift_uom_id,
                                    carton_qty: value.carton_qty,
                                    uom: value.uom_id,
                                    invoice: value.invoice,
                                    rmks: value.remarks,
                                });
                            }
                        );

                        const keyFieldMap = {
                            // item: 'item_name',
                            // buyer_id: 'buyer_id',
                            stl_no: 'stl_no',
                            order_code: 'order_code',
                            po_no: 'po_no',
                            // stl_description: 'stl_description',
                            clr_name: 'clr_name',
                            po_qty: 'po_qty',
                            // shift_qty: 'shift_qty',
                            // shift_uom_id: 'shift_uom_name',
                            carton_qty: 'carton_qty',
                            uom: 'uom',
                            invoice: 'invoice',
                            // rmks: 'remarks',
                        };

                        this.challan_table_columns.forEach(col => {
                            const field = keyFieldMap[col.key];

                            if (typeof field === 'function') {
                                col.isVisible = this.resultData.child_data.some(field);
                            } else if (typeof field === 'string') {
                                col.isVisible = this.resultData.child_data.some(d => !!d[field]);
                            } else {
                                col.isVisible = true;
                            }
                        });
                    }

                    this.inputField.vehicle_sl = master_data.vehicle_sl;
                    this.inputField.to_address = master_data.to_address;
                    this.inputField.tracking_booking_id = master_data.tracking_booking_id;
                    this.loader = false;
                }
            });


        // this.resultData = this.data;

    },
    mounted() {

    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.order;
            // if (this.filter_po_no && this.filter_po_no.lenght != 0) {
            //     filteredPo = filteredPo.filter((value) => {
            //         return value.po_no.search(this.filter_po_no.trim()) != -1;
            //     });
            // }

            return filteredPo;
        },
        toUnits()
        {
            return this.inputField.challan_type !== 1 ? this.$parent.attributes.unit : [...this.$parent.attributes.unit,{hr_unit_id:-1,hr_unit_short_name:'Others'}]
        }
    },
    methods: {
        generateChallanNo()
        {
            axios.post("/production/newchallan/get-new-challan-no", { 'unit_id': (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.to_unit) === 16 ? this.inputField.to_unit :  this.inputField.unit) })
            .then(res => {
                console.log(res.data.challan_no);
                if (res.data.challan_no) {
                    this.inputField.challan_no = res.data.challan_no;
                }
            })
            .catch(err => console.error(err))

            const d = new Date();
            if(parseInt(this.inputField.challan_type) === 0)
            {
                const currentTime = moment().tz('Asia/Dhaka');
                this.inputField.challan_date = currentTime.format('HH:mm:ss') <= '07:59:59' ? currentTime.subtract(1, 'day').format('YYYY-MM-DD') : currentTime.format('YYYY-MM-DD');
            }else{
                this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
            }
            this.inputField.challan_date_time = new Date().toLocaleString();
        },
        resetColumnHide()
        {
            this.challan_table_columns = [
                { key: 'item', title: 'Item', isVisible: true },
                { key: 'buyer_id', title: 'Buyer', isVisible: false },
                { key: 'br_id', title: 'Brand', isVisible: false },
                { key: 'stl_no', title: 'Style', isVisible: false },
                { key: 'order_code', title: 'Order Code', isVisible: false },
                { key: 'po_no', title: 'PO No', isVisible: false },
                { key: 'stl_description', title: 'Description', isVisible: true },
                { key: 'clr_name', title: 'Color', isVisible: false },
                { key: 'po_qty', title: 'PO Qty', isVisible: false },
                { key: 'shift_qty', title: 'Shift Qty', isVisible: true },
                { key: 'shift_uom_id', title: 'Shift UOM', isVisible: true },
                { key: 'carton_qty', title: 'Carton Qty', isVisible: false },
                { key: 'uom', title: 'PKG UOM', isVisible: false },
                { key: 'invoice', title: 'Invoice', isVisible: false },
                { key: 'rmks', title: 'Remarks', isVisible: true }
            ]
        },
        toggleChk(order) {
            let index = this.selectedOrder.findIndex(odr => {
                return odr.po_id == order.po_id
            })

            if (index > -1) {
                this.selectedOrder.splice(index, 1);
                this.inputField.order.splice(index, 1);
            } else {
                order.check = true;
                this.selectedOrder.push(order);
                this.inputField.order.push(order);
            }
        },
        addOrder() {
            if (this.inputField.unit == null) {
                $.notify("Provide Unit First!", "error");
            } else if (this.inputField.buyer == null) {
                $.notify("Provide Buyer First!", "error");
            } else {
                // if (this.order.length == 0) {
                this.orderLoader = true;
                let data = {};

                if (this.search_po_no.length > 0) {
                    data = { params: { 'po_no': this.search_po_no } }
                }
                axios.get(`/production/newchallan/getPoOrder/${this.resultData.master_data.unit_id}/${this.resultData.master_data.mr_buyer_b_id}`, data)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.order = response.data.value;
                            this.inputField.order.map(odr => {
                                this.order = this.order.map(o => {
                                    if (o.po_id == odr.po_id) {
                                        o.check = true;
                                        this.selectedOrder.push(o)
                                    }
                                    return o;
                                })
                            })
                        } else {
                            this.order = [];
                        }
                        this.orderLoader = false;
                    });
                // }
                this.dialog = true;
            }
        },
        done() {
            // let inputOrderCount = this.inputField.order.length;
            // let po_id = [];
            // Object.entries(this.order).forEach(([key, value]) => {
            //     if (value.check == true) {
            //         if (inputOrderCount == 0) {
            //             this.inputField.order.push(value);
            //         } else {
            //             let match = false;
            //             po_id.push(value.po_id);
            //             Object.entries(this.inputField.order).forEach(
            //                 ([inputkey, inputvalue]) => {
            //                     if (inputvalue.po_id == value.po_id) {
            //                         match = true;
            //                     }
            //                 }
            //             );
            //             if (!match) {
            //                 this.inputField.order.push(value);
            //             }
            //         }
            //     }
            // });
            // if (inputOrderCount != 0) {
            //     Object.entries(this.inputField.order).forEach(
            //         ([ikey, ivalue]) => {
            //             if (po_id.includes(ivalue.po_id) == false) {
            //                 this.inputField.order.splice(this.inputField.order.indexOf(ivalue), 1);
            //             }
            //         }
            //     );
            // }
            this.dialog = false;
        },
        checkSameUnit()
        {
            if(parseInt(this.inputField.to_unit) === parseInt(this.inputField.unit))
            {
                $.notify('From unit To unit must be different','error');
                this.inputField.to_unit = '';
            }
        },
        save() {
            if(this.btnDisable) return;
            if (this.inputField.unit == null) {
                $.notify("Provide Unit First!", "error");
                return;
            } else if (!this.inputField.to_unit && parseInt(this.inputField.challan_type) === 1) {
                $.notify("To unit is required!", "error");
                return;
            } else if (this.inputField.to_unit === -1 && !this.inputField.to_address) {
                $.notify("To address is required!", "error");
                return;
            } else if (this.inputField.buyer == null && ![1,2,4,5,6].includes(parseInt(this.inputField.challan_type))) {
                $.notify("Provide Buyer First!", "error");
                return;
            } else if (this.inputField.challan_type == null) {
                $.notify("Provide Challan Type First!", "error");
                return;
            } else {
                if (this.inputField.challan_type == 1) {
                    this.inputField.tracking_id = null;
                }
                if([2,4,5,6].includes(parseInt(this.inputField.challan_type)))
                {
                    if(!this.inputField.to_unit && !this.inputField.destination)
                    {
                        $.notify("To unit or destination is required!", "error");
                        return;
                    }
                }
            }
            this.btnDisable = this.btnLoader = true;
            axios
                .post(
                    "/production/newchallan/list",
                    this.inputField
                )
                .then((response) => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.$parent.getListData();
                        this.$emit('hideModal');
                        this.$parent.viewChallanModal(response.data.challan_id);
                    }
                });
        },
        addGeneralOrder() {
            this.inputField.order.push({
                id: null,
                item: null,
                po_no: null,
                order_code: null,
                stl_no: null,
                stl_description: null,
                clr_name: null,
                po_qty: null,
                shift_qty: null,
                carton_qty: null,
                uom: null,
                invoice: null,
                rmks: null,
            });
        },
        removeGeneralOrder(index) {
            this.inputField.order.splice(index, 1);
        },
        removeExportOrder(po_id, index) {
            let exist = false;
            this.inputField.order.splice(index, 1);
            this.inputField.order.forEach(val => {
                if (po_id == val.po_id) {
                    exist = true;
                }
            });
            if (!exist) {
                this.order.forEach(orderVal => {
                    if (orderVal.po_id == po_id) {
                        orderVal.check = false;
                    }
                });
            }
        },
        copyExportOrder(orderItem, index) {
            let order_item = JSON.parse(JSON.stringify(orderItem));;
            order_item.id = null;
            order_item.shift_qty = null;
            order_item.shift_uom_id = null;
            order_item.carton_qty = null;
            order_item.uom_id = null;
            order_item.invoice = null;
            order_item.remarks = null;
            order_item.po_delivery_country = null;
            this.inputField.order.splice(index + 1, 0, order_item);
            this.inputField.order = JSON.parse(JSON.stringify(this.inputField.order));
        }
    },
};
</script>

<style scoped>
.remarks {
    border-radius: 6px !important;
    border: 1px solid #d7dbda !important;
    height: 35px;
    border-color: #d7dbda !important;
}

.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

.form-control {
    height: 35px !important;
    width: 100% !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
}
</style>
