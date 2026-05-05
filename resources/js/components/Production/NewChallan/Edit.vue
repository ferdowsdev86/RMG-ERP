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
                    <div class="col-md-6 d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Challan Edit
                        </h5>
                    </div>
                    <div class="col-md-6 text-right">
                        <button type="button" id="splTrackDone" class="btn btn-warning btn-sm text-white  mr-2"
                            @click="save(3)" :disabled="btnDisable" v-if="inputField.challan_type === 2 || (inputField.challan_type === 3 && [1,2].includes(parseInt(inputField.material_type))) && parseInt(inputField.to_unit) === 16 && inputField.os_unit_id">
                            <i class="fa fa-spinner fa-spin" v-if="btnLoader && btnType === 3"></i><i v-else class="fa fa-file"></i> Draft
                        </button>
                        <button type="button" :disabled="btnDisable" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            @click="save(1)">
                            <i class="fa fa-spinner fa-spin" v-if="btnLoader && btnType === 1"></i><i v-else class="fa fa-save"></i> Save
                        </button>
                    </div>
                    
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
                                 <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 3">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="category" class="select-data" v-model="inputField.rm_garment"
                                            :options="rm_garments" label="label" :reduce="(item) => item.value"
                                            placeholder="Select Category..." disabled></v-select>
                                        <label for="category">Category</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.rm_garment && parseInt(inputField.rm_garment) === 1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="item" class="select-data" v-model="inputField.material_type"
                                            :options="material_types" label="label" :reduce="(item) => item.value"
                                            placeholder="Select Item..." disabled></v-select>
                                        <label for="item">Item</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.unit"
                                            :options="Object.values($parent.attributes.unit)" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..." disabled></v-select>
                                        <label for="unit">{{ inputField.challan_type && [1,2,3].includes(parseInt(inputField.challan_type)) ? 'From Unit' : 'Unit' }} </label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && [1,2,3].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label" :class="[1,2,3].includes(parseInt(inputField.challan_type)) ? 'has-required' : ''">
                                        <v-select id="unit" class="select-data" v-model="inputField.to_unit" @input="checkSameUnit"
                                            :options="toUnits" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..." disabled></v-select>
                                        <label for="unit">To Unit</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 2">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="wash_type" class="select-data" v-model="inputField.wash_type" disabled
                                            :options="![8,17].includes(inputField.unit) ? wash_types : wash_types.filter(wt => parseInt(wt.value) !== 4)" label="label" :reduce="(wash) => wash.value"
                                            placeholder="Select Wash Type..."></v-select>
                                        <label for="wash_type">Wash Type</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 2 && [4,5].includes(Number(inputField.wash_type))">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="wash_type" class="select-data" v-model="inputField.wash_return_type" disabled
                                            :options="wash_return_types" label="label" :reduce="(wash) => wash.value"
                                            placeholder="Select Return Type..."></v-select>
                                        <label for="return_type">Return Type</label>
                                    </div>
                                </div>
                                 <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 3 && inputField.to_unit && parseInt(inputField.to_unit) === 16">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <v-select id="os_unit_id" class="select-data" v-model="inputField.os_unit_id"
                                            :options="Object.values($parent.attributes.os_units)" label="name"
                                             :reduce="(unit) => unit.id"
                                            placeholder="Select Unit..." disabled></v-select>
                                        <label for="os_unit_id">GSL Unit</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,3].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="destination" class="form-control" v-model="inputField.destination"
                                            placeholder="Enter Destination..."  autocomplete="off" />
                                        <label for="destination">Destination</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,3].includes(parseInt(inputField.challan_type))">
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
                                <div class="col-md-2 pb-1" v-if="![1,2,3].includes(parseInt(inputField.challan_type))">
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

                                <div class="col-md-2 pb-1" v-if="![8,17].includes(Number(inputField.unit))">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select id="ship_mode" class="select-data" v-model="inputField.ship_mode"
                                            :options="Object.values($parent.attributes.ship_mode)" label="label"
                                            :reduce="(ship_mode) => ship_mode.value"
                                            placeholder="Select Ship Mode..."></v-select>
                                        <label for="ship_mode">Ship Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="[8,17].includes(Number(inputField.unit))">
                                        <div class="form-group mb-0 has-float-label">
                                            <v-select id="send_by" class="select-data" v-model="inputField.send_by"
                                                :options="$parent.attributes.wash_sender_list" 
                                                placeholder="Select Please..."></v-select>
                                            <label for="send_by">Send By</label>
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
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) !== 2">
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
                                                                <v-select :id="`br_id_${index}_${i}`" class="select-data w-100" v-model="order_item.brand_id"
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
                            <template v-if="parseInt(inputField.challan_type) === 2">
                                <div class="col-md-12 text-right p-0 mb-4">
                                    <a class="btn btn-primary btn-sm" @click="addOrder" style="color: white">
                                        <i class="las la-plus-circle"></i> Add Order
                                    </a>
                                </div>
                                <div class="col-md-12 p-0">
                                    <div class="w-100 table-responsive"
                                        style="max-height: calc(100vh - 220px); z-index: 99;">
                                        <table class="table table-sm table-bordered table-hover">
                                            <thead>
                                                <tr class="sticky-top">
                                                    <th class="bg-primary sticky-head text-center">Sl</th>
                                                    <th class="bg-primary sticky-head text-center">Buyer</th>
                                                    <th class="bg-primary sticky-head text-center">Style</th>
                                                    <th class="bg-primary sticky-head text-center">Order</th>
                                                    <th class="bg-primary sticky-head text-center">Color</th>
                                                    <th class="bg-primary sticky-head text-center">PO No</th>
                                                    <!-- <th class="bg-primary sticky-head text-center" v-if="Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1">PO No</th> -->
                                                    <th class="bg-primary sticky-head text-center">Ex-Fty</th>
                                                    <th class="bg-primary sticky-head text-center">Qty</th>
                                                    <template>
                                                        <template v-if="[8,17].includes(inputField.unit)">
                                                            <th class="bg-primary sticky-head text-center">Receive Qty</th>
                                                            <th class="bg-primary sticky-head text-center">Delivery Qty</th>
                                                        </template>
                                                        <template v-else>
                                                            <th class="bg-primary sticky-head text-center">Sent Qty</th>
                                                            <th class="bg-primary sticky-head text-center">Receive Qty</th>
                                                        </template>
                                                        
                                                        <th class="bg-primary sticky-head text-center">Balance Qty</th>
                                                        <th class="bg-primary sticky-head text-center">{{ Number(inputField.unit) === 3 || Number(inputField.to_unit) === 3 ? 'Cutting Qty' : 'Sewing Qty'}}</th>
                                                    </template>
                                                    <th class="bg-primary sticky-head text-center">Transfer Qty</th>
                                                    <th class="bg-primary sticky-head text-center" v-if="[8,17].includes(inputField.unit)">Reject Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Remarks</th>
                                                    <th class="bg-primary sticky-head text-center"><button type="button" class="btn btn-xs btn-danger" @click="removeAll"><i class="fa fa-trash"></i></button></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="inputField.order.length > 0">
                                                    <tr>
                                                        <td class="sticky-head2 text-right" colspan="12"><b>Total</b></td>
                                                        <!-- <td class="sticky-head2 text-right" :colspan="Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1 ? 12 : 11"><b>Total</b></td> -->
                                                        <td class="sticky-head2 text-center"><b>{{ inputField.order.reduce((total,item) => parseInt(total) + parseInt(item.transfer_qty||0),0) }}</b></td>
                                                        <td class="sticky-head2 text-center" v-if="[8,17].includes(inputField.unit)"><b>{{ inputField.order.reduce((total,item) => parseInt(total) + parseInt(item.reject_qty||0),0) }}</b></td>
                                                        <td class="sticky-head2" colspan="2"></td>
                                                    </tr>
                                                    <tr v-for="(po,i) in inputField.order" :key="i">
                                                        <td class="text-center">{{i+1}}</td>
                                                        <td class="text-center" style="white-space:nowrap;max-width: 150px;overflow: hidden;text-overflow: ellipsis;">{{po.b_name}}</td>
                                                        <td class="text-center" style="white-space:nowrap;max-width: 150px;overflow: hidden;text-overflow: ellipsis;">{{po.stl_no}}</td>
                                                        <td class="text-center" style="white-space:nowrap;max-width: 150px;overflow: hidden;text-overflow: ellipsis;">{{po.order_code}}</td>
                                                        <td class="text-center" style="white-space:nowrap;max-width: 150px;overflow: hidden;text-overflow: ellipsis;">{{po.clr_name}}</td>
                                                        <td class="text-center" style="white-space:nowrap;max-width: 150px;overflow: hidden;text-overflow: ellipsis;">{{po.po_no}}</td>
                                                        <!-- <td class="text-center" style="white-space:nowrap;max-width: 150px;overflow: hidden;text-overflow: ellipsis;" v-if="Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1">{{po.po_no}}</td> -->
                                                        <td class="text-center" style="white-space:nowrap;">{{po.po_ex_fty}}</td>
                                                        <td class="text-center">{{ Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1 ? po.po_qty : po.clr_qty}}</td>
                                                        <td class="text-center"  style="background-color: #F3E5F5;">{{ po.wash_receive_qty }}</td>
                                                        <td class="text-center"  style="background-color: #B2EBF2;">{{ po.wash_delivery_qty }}</td>
                                                        <td class="text-center"  style="background-color: #FFD54F;">{{ po.balance_qty }}</td>
                                                        <td class="text-center table-success">{{Number(inputField.unit) === 3 || Number(inputField.to_unit) === 3 ? po.cutting_qty : po.sewing_qty}}</td>
                                                        <td class="text-center">
                                                            <input type="text" class="form-control text-center" v-model="po.transfer_qty" @input="onTransferQtyInput(po)" :id="`transfer_qty_${po.po_id}`">
                                                        </td>
                                                        <td class="text-center" v-if="[8,17].includes(inputField.unit)">
                                                            <input type="text" class="form-control text-center" v-model="po.reject_qty" :id="`reject_qty_${po.po_id}`">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" class="form-control text-center" v-model="po.remarks" :id="`remarks_${po.po_id}`">
                                                        </td>
                                                        <td class="text-center"><button type="button" class="btn btn-xs btn-danger"  @click="inputField.order.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                                    </tr>

                                                </template>
                                                <template v-else>
                                                    <tr><td :colspan="[8,17].includes(inputField.unit) ? 14 : 13" class="text-center text-danger font-weight-bold">No Data Available</td></tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                             <!--START :: GSL FABRIC CHALLAN-->
                            <template v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && parseInt(inputField.to_unit) === 16)">
                                 <div class="col-md-12 px-0 text-right">
                                    <button type="button" class="btn btn-sm btn-outline-success" @click="rollModal()"><i class="fa fa-plus-circle"></i>Add Roll</button>
                                </div>
                                <div class="px-0 w-100 table-responsive"
                                    style="max-height: calc(100vh - 220px); z-index: 0">
                                    <table class="table table-sm table-bordered table-hover">
                                        <thead>
                                            <tr class="sticky-top" style="background: aliceblue;">
                                                <th class="bg-primary sticky-head text-center"><i class="fa fa-trash text-white"></i></th>
                                                <th class="bg-primary sticky-head text-center">Sl</th>
                                                <th class="bg-primary sticky-head text-center">Challan No.</th>
                                                <th class="bg-primary sticky-head text-center">Roll No.</th>
                                                <th class="bg-primary sticky-head text-center">Supplier Roll No.</th>
                                                <th class="bg-primary sticky-head text-center">GSL Order</th>
                                                <th class="bg-primary sticky-head text-center">GSL Style</th>
                                                <th class="bg-primary sticky-head text-center">Order</th>
                                                <th class="bg-primary sticky-head text-center">Style</th>
                                                <th class="bg-primary sticky-head text-center">Color</th>
                                                <th class="bg-primary sticky-head text-center">Article</th>
                                                <th class="bg-primary sticky-head text-center">Pkg</th>
                                                <th class="bg-primary sticky-head text-center">Qty (Yds)</th>
                                                <th class="bg-primary sticky-head text-center">Transfer Qty (Yds)</th>
                                                <th class="bg-primary sticky-head text-center">Shade</th>
                                                <th class="bg-primary sticky-head text-center">Pattern</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-if="inputField.rolls.length > 0">
                                                <tr v-for="(roll,i) in inputField.rolls" :key="i">
                                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger"  @click="removeRoll(i)"><i class="fa fa-trash"></i></button></td>
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ roll.challan_no }}</td>
                                                    <td class="text-center">{{ roll.roll_no }}</td>
                                                    <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                    <td class="text-center">{{ roll.os_order_code }}</td>
                                                    <td class="text-center">{{ roll.style }}</td>
                                                    <td class="text-center">{{ roll.order_code }}</td>
                                                    <td class="text-center">{{ roll.stl_no }}</td>
                                                    <td class="text-center">{{ roll.clr_name }}</td>
                                                    <td class="text-center">{{ roll.art_name }}</td>
                                                    <td class="text-center">{{ roll.package }}</td>
                                                    <td class="text-center">{{ roll.actual_qty }}</td>
                                                    <td class="text-center">
                                                        <input type="number" min="0" class="form-control text-center" v-model.trim="roll.transfer_qty" @input="checkQtyCrossed(roll)" :max="roll.actual_qty" :id="`transfer_qty_${i}`" />
                                                    </td>
                                                    <td class="text-center">{{ roll.shade }}</td>
                                                    <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                </tr>
                                                <tr class="sticky-footer">
                                                    <td class="sticky-foot text-right" colspan="12"><b>Total</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.actual_qty||0),0) }}</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.transfer_qty||0),0) }}</b></td>
                                                    <td class="sticky-foot" colspan="2"></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="15" class="text-center text-danger font-weight-bold">No Data Available</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                             <!--END :: GSL FABRIC CHALLAN-->
                            <!--START :: GSL ACCESSORIES CHALLAN-->    
                             <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">
                                <div class="row mb-2">
                                    <div  class="col-md-12 text-right">
                                        <button type="button" class="btn btn-sm btn-outline-success" @click="accessoriesModal()"><i class="fa fa-plus-circle"></i> Add Item</button>
                                    </div>
                                    <div class="px-0 w-100" :style="{overflow: inputField.custom_data === 2 ? 'scroll' : 'visible'}">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr class="text-center bg-primary text-white">
                                                    <th><i class="fa fa-trash text-white"></i></th>
                                                    <th>Sl</th>
                                                    <th v-if="inputField.custom_data === 2">Buyer</th>
                                                    <th v-if="inputField.custom_data === 2">Challan No</th>
                                                    <th v-if="inputField.custom_data === 2">Acc Code</th>
                                                    <th>Item</th>
                                                    <th v-if="parseInt(inputField.to_unit) === 16">GSL Style</th>
                                                    <th v-if="parseInt(inputField.to_unit) === 16">GSL Order No</th>
                                                    <th>Style</th>
                                                    <th>Order No.</th>
                                                    <template v-if="accessories_columns.length > 0">
                                                        <th v-for="(column,l) in accessories_columns" :key="l" v-show="column.visible">{{ column.value }}</th>
                                                    </template>
                                                    <th v-if="inputField.custom_data === 2">BIN Status</th>
                                                    <th>UOM</th>
                                                    <th v-if="inputField.custom_data === 2">Stock Qty</th>
                                                    <th>Transfer Qty <button type="button" class="btn btn-sm btn-warning" @click="copyAccData()"><i class="fa fa-clone" aria-hidden="true"></i></button></th>
                                                    <th>Carton Qty</th>
                                                    <th>Remarks</th>
                                                </tr>
                                                <tr v-if="inputField.custom_data === 1" class="table-warning">
                                                    <td colspan="2"></td>
                                                    <td>
                                                        <v-select :options="$parent.attributes.items" @input="updateItem" label="name" :reduce="b => b.id"></v-select>
                                                    </td>
                                                    <td v-if="parseInt(inputField.to_unit) === 16">
                                                        <input type="text" @input="updateGslStyleNo" class="form-control bg-white" />
                                                    </td>
                                                    <td v-if="parseInt(inputField.to_unit) === 16">
                                                        <input type="text" @input="updateGslOrderNo" class="form-control bg-white" />
                                                    </td>
                                                    <td colspan="2"></td>
                                                    <template v-if="accessories_columns.length > 0">
                                                        <td v-for="(column,l) in accessories_columns" :key="l" v-show="column.visible">
                                                            <input type="text" @input="updateColumnValue($event,column.key)" class="form-control bg-white" />
                                                        </td>
                                                    </template>
                                                    <td>
                                                        <v-select @input="updateUom" :options="Object.values($parent.attributes.uom)" label="label" :reduce="(u => u.value)"></v-select>
                                                    </td>
                                                    <td colspan="3"></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="inputField.accessories.length">
                                                    <tr v-for="(acc,i) in inputField.accessories" :key="i">
                                                        <td><button type="button" class="btn btn-sm btn-danger" @click="inputField.accessories.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" v-if="inputField.custom_data === 2">{{ acc.b_name }}</td>
                                                        
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" v-if="inputField.custom_data === 2">{{ acc.challan_no }}</td>
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" v-if="inputField.custom_data === 2">{{ acc.barcode }}</td>
                                                        <td class="text-center">
                                                            <template v-if="inputField.custom_data === 2">
                                                                {{ acc.item_name }}
                                                            </template>
                                                            <template v-else>
                                                                <v-select v-model="acc.mr_cat_item_id" :options="$parent.attributes.items" @input="setItemName(acc)" label="name" :reduce="b => b.id" :id="`item_id_${i}`"></v-select>
                                                            </template>
                                                            
                                                        </td>
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;"  v-if="parseInt(inputField.to_unit) === 16">
                                                            <input type="text" v-model="acc.style" style="min-width:100px;" class="form-control" :id="`style_${i}`" />
                                                        </td>
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;"  v-if="parseInt(inputField.to_unit) === 16">
                                                            <input type="text" v-model="acc.os_order_code" style="min-width:100px;" class="form-control" :id="`os_order_code_${i}`" />
                                                        </td>
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                            <input type="text" v-model="acc.stl_no" style="min-width:100px;" :readonly="inputField.custom_data === 2 ? true : false" class="form-control" :id="`stl_no_${i}`" />
                                                        </td>
                                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                            <input type="text" v-model="acc.order_code" style="min-width:100px;" :readonly="inputField.custom_data === 2 ? true : false" class="form-control" :id="`order_code_${i}`" />
                                                        </td>
                                                        <template v-if="accessories_columns.length > 0">
                                                            <template v-if="inputField.custom_data === 2">
                                                                <td v-for="(column,l) in accessories_columns" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" :key="`${column.key}_${i}_${l}`" v-show="column.visible" :title="acc[column.key]">{{ acc[column.key] }}</td>
                                                            </template>
                                                            <template v-else>
                                                                <td v-for="(column,l) in accessories_columns" :key="`${i}_${l}`"  v-show="column.visible">
                                                                    <input type="text" v-model="acc[column.key]" class="form-control" style="min-width:100px;" :id="`${column.key}_${i}_${l}`" >
                                                                </td>
                                                            </template>
                                                        </template>
                                                        <td  class="text-center" v-if="inputField.custom_data === 2"><span class="badge" :class="`${acc.bin_id ? 'badge-success' : 'badge-danger'}`">{{ acc.bin_id ? 'Yes' : 'No' }}</span></td>
                                                        <td  class="text-center" v-if="inputField.custom_data === 2">{{ acc.uom_id ? $parent.attributes.uom[acc.uom_id]?.label : '' }}</td>
                                                        <td  class="text-center" v-else>
                                                            <v-select v-model="acc.uom_id" :options="Object.values($parent.attributes.uom)" label="label" :reduce="(u => u.value)" :id="`uom_id_${i}`"></v-select>
                                                        </td>
                                                        <td  class="text-center" v-if="inputField.custom_data === 2">{{ acc.stock_qty }}</td>
                                                        <td>
                                                            <input type="number" v-model.number="acc.transfer_qty" min="1" style="min-width:100px;"
                                                            :ref="`acc_transfer_qty_${i}`" @input="checkAccQty(acc)"
                                                            @keydown.enter.prevent="focusNext('acc_transfer_qty',i)"
                                                            @keydown.up.prevent="focusPrev('acc_transfer_qty', i)"
                                                            @keydown.down.prevent="focusNext('acc_transfer_qty', i)"
                                                            @keydown.left.prevent="focusSameRow('acc_transfer_qty', i)"
                                                            @keydown.right.prevent="focusSameRow('acc_ctn_qty',i)"
                                                            :id="`acc_transfer_qty_${i}`" class="form-control text-center" />
                                                        </td>
                                                        <td>
                                                            <input type="number" v-model.number="acc.ctn_qty" min="1" style="min-width:100px;"
                                                            :ref="`acc_ctn_qty_${i}`" @input="checkAccQty(acc)"
                                                            @keydown.enter.prevent="focusNext('acc_ctn_qty',i)"
                                                            @keydown.up.prevent="focusPrev('acc_ctn_qty', i)"
                                                            @keydown.down.prevent="focusNext('acc_ctn_qty', i)"
                                                            @keydown.left.prevent="focusSameRow('acc_transfer_qty', i)"
                                                            @keydown.right.prevent="focusSameRow('acc_remarks',i)"
                                                            :id="`acc_ctn_qty_${i}`" class="form-control text-center" />
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="acc.remarks" style="min-width:100px;" :ref="`acc_remarks_${i}`"
                                                            @keydown.enter.prevent="focusNext('acc_remarks',i)"
                                                            @keydown.up.prevent="focusPrev('acc_remarks', i)"
                                                            @keydown.down.prevent="focusNext('acc_remarks', i)"
                                                            @keydown.left.prevent="focusSameRow('acc_ctn_qty', i)"
                                                            @keydown.right.prevent="focusSameRow('acc_remarks',i)"
                                                            :id="`acc_remarks_${i}`" class="form-control text-center" />
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        
                                        </table>

                                    </div>
                                </div>
                             </template>
                             <!--START :: GSL ACCESSORIES CHALLAN-->  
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

        <div id="splTrack-modal" v-if="dialog2" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
                    <div role="document" class="modal-dialog modal-lg fixed-modal">
                        <div class="modal-content">
                            <div class="modal-header pb-0">
                                <div class="col-md-5 d-flex pt-0">
                                     <a class="view prev_btn-job" @click="dialog2=false" data-toggle="tooltip" data-dismiss="modal"
                                        data-placement="top" title="" data-original-title="Challan List">
                                        <i class="las la-chevron-right"></i>
                                    </a>
                                    <h4 class="modal-title text-primary ml-2" v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1)">Fabric Roll Information</h4>
                                    <h4 class="modal-title text-primary ml-2" v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">Accessries Information</h4>
                                    <h4 class="modal-title text-primary ml-2" v-else>{{ parseInt(inputField.challan_type) !== 2 ? 'PO Information' : 'Color Information' }}</h4>
                                </div>
                                <div class="col-md-7">
                                    <div class="row" v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && (parseInt(inputField.material_type) === 1 || parseInt(inputField.material_type) === 2))">
                                         <div class="col-md-2 py-0" v-if="parseInt(inputField.material_type) === 1">
                                            <div class="form-group has-float-label mb-0 mr-2">
                                                <input type="text" id="total_roll" :value="selectedRolls.length" style="width: 120px;"
                                                    class="form-control text-center" readonly>
                                                <label for="total_roll">Total Roll</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 py-0" v-if="parseInt(inputField.material_type) === 1">
                                            <div class="form-group has-float-label mb-0 mr-2">
                                                <input type="text" id="total_roll" :value="selectedRolls.reduce((sum, roll) => parseFloat(sum) + parseFloat(roll.transfer_qty||0), 0)" style="width:150px;"
                                                    class="form-control text-center" readonly>
                                                <label for="total_roll">Total Roll Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-md-5 py-0 offset-md-1" v-if="parseInt(inputField.to_unit) === 16 && inputField.os_unit_id">
                                            <div class="form-group mb-0 has-float-label">
                                                <v-select v-model="os_order_id" :filterable="true"
                                                    :options="orders" label="order_code" :reduce="(order) =>order.id"
                                                    id="os_order_id" @search="onOrderSearch"
                                                    placeholder="Search GSL order No. ...">
                                                    <template slot="no-options">
                                                        Type to search GSL Order No. ...
                                                    </template>
                                                </v-select>
                                                <label for="order_id">GSL Order No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 py-0">
                                            <button type="button" class="btn btn-sm btn-success" @click="parseInt(inputField.material_type) === 1 ? confirmRoll() : confirmAccessories()"><i class="fa fa-check-circle"></i>Confirm</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-body" style="padding: 0px 5px;position: relative;">
                                <div class="container-fluid">
                                    <div class="col-md-12 pt-3" style="padding-bottom: 60px;">
                                        <div class="row">

                                            <template v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && parseInt(inputField.to_unit) === 16 && inputField.os_unit_id)">
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0 has-float-label select-search-group">
                                                        <input type="text" v-model="search_params.challan_no" @keydown.enter="getRollList()" class="form-control">
                                                        <label>Challan No</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group mb-0 has-float-label select-search-group">
                                                        <input type="text" v-model="search_params.package" @keydown.enter="getRollList()" class="form-control">
                                                        <label>Package</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0 has-float-label select-search-group">
                                                        <input type="text" v-model="search_params.roll_no" @keydown.enter="getRollList()" class="form-control">
                                                        <label>Roll No</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0 has-float-label select-search-group">
                                                        <input type="text" v-model="search_params.sup_roll_no"  @keydown.enter="getRollList()"
                                                            class="form-control">
                                                        <label>Supplier Roll No</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group mb-0 has-float-label select-search-group">
                                                        <input type="text" v-model="search_params.clr_name"  @keydown.enter="getRollList()"
                                                            class="form-control">
                                                        <label>Color</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 pb-0 ">
                                                    <div class="form-group mb-0 has-float-label select-search-group">
                                                        <input type="text" v-model="search_params.order_code"  @keydown.enter="getRollList()"
                                                            class="form-control">
                                                        <label>Order No</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-1 pb-0 ">
                                                    <div class="form-group mb-0 has-float-label">
                                                        <button type="button" class="btn btn-sm btn-outline-danger ml-3"
                                                            @click="resetData()"><i class="fa fa-undo"></i></button>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">
                                                <div class="grid-container pt-3">
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <input type="text" v-model="acc_search_params.challan_no" @keydown.enter="getAccList()" class="form-control">
                                                            <label>Challan No</label>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <input type="text" v-model="acc_search_params.package" @keydown.enter="getAccList()" class="form-control">
                                                            <label>Package</label>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <!-- <input type="text" v-model="acc_search_params.buyer" @keydown.enter="getAccList()" class="form-control"> -->
                                                            <v-select v-model="acc_search_params.buyer" :options="Object.values($parent.attributes.buyer)" @input="getAccList()" label="label" :reduce="b=>b.value" id="search_buyer"></v-select>
                                                            <label>Buyer</label>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <!-- <input type="text" v-model="acc_search_params.item"  @keydown.enter="getAccList()"
                                                                class="form-control"> -->
                                                                <v-select v-model="acc_search_params.item" @input="getAccList()" :options="$parent.attributes.items" label="name" :reduce="i => i.id" id="item"></v-select>
                                                            <label>Item</label>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <input type="text" v-model="acc_search_params.stl_no"  @keydown.enter="getAccList()"
                                                                class="form-control">
                                                            <label>Style</label>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <input type="text" v-model="acc_search_params.order_code"  @keydown.enter="getAccList()"
                                                                class="form-control">
                                                            <label>Order No</label>
                                                        </div>
                                                    </div>
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label select-search-group">
                                                            <input type="text" v-model="acc_search_params.clr_name"  @keydown.enter="getAccList()"
                                                                class="form-control">
                                                            <label>Color</label>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="grid-item">
                                                        <div class="form-group mb-0 has-float-label">
                                                            <button type="button" class="btn btn-sm btn-outline-danger ml-3"
                                                                @click="resetAccSearchData()"><i class="fa fa-undo"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="col-md-3" v-if="parseInt(inputField.challan_type) === 2 || (parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 2)">
                                                    <input type="text"
                                                        v-model="search_style_no"
                                                        @keyup.enter="addOrder"
                                                        class="form-control"
                                                        placeholder="Search Style No...">
                                                </div>
                                                <div class="col-md-3" v-if="parseInt(inputField.challan_type) === 2 || (parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 2)">
                                                    <input type="text"
                                                        v-model="search_order_no"
                                                        @keyup.enter="addOrder"
                                                        class="form-control"
                                                        placeholder="Search Order No...">
                                                </div>
                                                <div class="col-md-3" v-if="parseInt(inputField.challan_type) === 2 || (parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 2)">
                                                    <input type="text"
                                                        v-model="search_clr"
                                                        @keyup.enter="addOrder"
                                                        class="form-control"
                                                        placeholder="Search Color...">

                                                </div>
                                                <div class="col-md-3" v-if="parseInt(inputField.challan_type) === 2" :class="![2,3].includes(parseInt(inputField.challan_type)) ? 'offset-md-9':''">
                                                    <input type="text"
                                                        v-model="search_po_no"
                                                        @keyup.enter="addOrder"
                                                        class="form-control"
                                                        placeholder="Search PO No...">
                                                </div>
                                            </template>

                                        </div>

                                        <div class="w-100 table-responsive mt-4" style="height: 400px;">
                                            <marquee behavior="scroll" direction="left" v-if="parseInt(inputField.challan_type) === 0">
                                                <strong class="text-danger font-weight-bold">এক্সপোর্ট চালান করতে হলে অবশ্যই প্রত্যেক  পি.ও. (PO) এর কমার্শিয়াল ইনভয়েস লাগবে অন্যথায় চালান করতে পারবেন না। এক্সপোর্ট চালান করার সময় কোনো পি.ও. (PO) না পাওয়া গেলে কমার্শিয়াল টীমের সাথে যোগাযোগ করুন ইনভয়েস যুক্ত করার জন্য। </strong>
                                            </marquee>
                                            <template v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && parseInt(inputField.to_unit) === 16 && inputField.os_unit_id)">
                                                <table class="table table-sm table-bordered table-hover w-100">
                                                    <thead>
                                                        <tr class="sticky-top bg-primary" style="background: aliceblue">
                                                            <th class="text-center sticky-head" scope="col"
                                                                style="width: 12px;padding: 0 5px;">
                                                                <input style="width: 12px" type="checkbox" v-model="check_all"
                                                                    @click="selectAll()" />
                                                            </th>
                                                            <th class="text-center sticky-head" scope="col">SL</th>
                                                            <th class="text-center sticky-head" scope="col">Buyer</th>
                                                            <th class="text-center sticky-head" scope="col">Challan No</th>
                                                            <th class="text-center sticky-head" scope="col">Roll No</th>
                                                            <th class="text-center sticky-head" scope="col">Supplier Roll No</th>
                                                            <th class="text-center sticky-head" scope="col">Order Code</th>
                                                            <th class="text-center sticky-head" scope="col">Style</th>
                                                            <th class="text-center sticky-head" scope="col">Color</th>
                                                            <th class="text-center sticky-head" scope="col">Article</th>
                                                            <th class="text-center sticky-head" scope="col">Pkg</th>
                                                            <th class="text-center sticky-head" scope="col">Shade</th>
                                                            <th class="text-center sticky-head" scope="col">Pattern</th>
                                                            <th class="text-center sticky-head" scope="col">Qty (Yds)</th>
                                                        </tr>

                                                    </thead>
                                                    <tbody>
                                                        <template v-if="rollLoader">
                                                            <tr>
                                                                <td colspan="14" class="text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i> ...Loading</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="roll_list.length">
                                                                <tr v-for="(roll, index) in roll_list" :key="index">
                                                                    <td>
                                                                        <input type="checkbox" :disabled="inputField.rolls.map(roll => roll.roll_no).includes(roll.roll_no) ? true  : false" v-model="selectedRolls" :value="roll" />
                                                                    </td>
                                                                    <td class="text-center">{{ index+1 }}</td>
                                                                    <td class="text-center">{{ $parent.attributes.buyer[roll.buyer_id]?.label }}</td>
                                                                    <td class="text-center">{{ roll.challan_no }}</td>
                                                                    <td class="text-center">{{ roll.roll_no }}</td>
                                                                    <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                    <td class="text-center">{{ roll.order_code }}</td>
                                                                    <td class="text-center">{{ roll.stl_no }}</td>
                                                                    <td class="text-center">{{ roll.clr_name }}</td>
                                                                    <td class="text-center">{{ roll.art_name }}</td>
                                                                    <td class="text-center">{{ roll.package }}</td>
                                                                    <td class="text-center">{{ roll.shade }}</td>
                                                                    <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                    <td class="text-center">{{ roll.transfer_qty }}</td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr>
                                                                    <td colspan="14" class="text-center text-danger"><b>No Data Available</b></td>
                                                                </tr>
                                                            </template>

                                                        </template>
                                                    </tbody>
                                                </table>
                                            </template>
                                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">
                                                <table class="table table-sm table-bordered table-hover w-100">
                                                    <thead>
                                                        <tr class="sticky-top bg-primary" style="background: aliceblue">
                                                            <th class="text-center sticky-head" scope="col"
                                                                style="width: 12px;padding: 0 5px;">
                                                                <input style="width: 12px" type="checkbox" v-model="check_all"
                                                                    @click="selectAllAccessories()" />
                                                            </th>
                                                            <th class="text-center sticky-head" scope="col">SL</th>
                                                            <th class="text-center sticky-head" scope="col">Buyer</th>
                                                            <th class="text-center sticky-head" scope="col">Challan No</th>
                                                            <th class="text-center sticky-head" scope="col">Package</th>
                                                            <th class="text-center sticky-head" scope="col">Acc Code</th>
                                                            <th class="text-center sticky-head" scope="col">Item</th>
                                                            <th class="text-center sticky-head" scope="col">Style</th>
                                                            <th class="text-center sticky-head" scope="col">Order No.</th>
                                                            <template v-if="accessories_columns.length > 0">
                                                                <th v-for="(column,l) in accessories_columns" :key="l" v-show="column.visible">
                                                                    <input type="search" v-model="column.filter" :id="`column_${l}`" :placeholder="column.value" class="form-control bg-white text-dark search-input" style="min-width: 100px;height:30px;line-height:30px;">
                                                                </th>
                                                            </template>
                                                            <th class="text-center sticky-head" scope="col">BIN Status</th>
                                                            <th class="text-center sticky-head" scope="col">UOM</th>
                                                            <th class="text-center sticky-head" scope="col">Stock Qty</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="rollLoader">
                                                            <tr>
                                                                <td :colspan="12+accessories_columns.length" class="text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i> ...Loading</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="accessoriesList.length">
                                                                <tr v-for="(acc, index) in accessoriesList" :key="index">
                                                                    <td>
                                                                        <input type="checkbox" :disabled="inputField.accessories.map(a => a.barcode).includes(acc.barcode) ? true  : false" v-model="selectedAcc" :value="acc" />
                                                                    </td>
                                                                    <td class="text-center">{{ index+1 }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.b_name }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.challan_no }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.package }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.barcode }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" :title="acc.item_name">{{ acc.item_name }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" :title="acc.stl_no ">{{ acc.stl_no }}</td>
                                                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" :title="acc.order_code">{{ acc.order_code }}</td>
                                                                    <template v-if="accessories_columns.length > 0">
                                                                        <td v-for="(column,l) in accessories_columns" :key="l" v-show="column.visible" class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"  :title="acc[column.key]">{{ acc[column.key] }}</td>
                                                                    </template>
                                                                    <td class="text-center"><span class="badge" :class="`${acc.bin_id ? 'badge-success' : 'badge-danger'}`">{{ acc.bin_id ? 'Yes' : 'No' }}</span></td>
                                                                    <td class="text-center">{{ acc.uom_id ? $parent.attributes.uom[acc.uom_id]?.label : '' }}</td>
                                                                    <td class="text-center">{{ acc.stock_qty }}</td>
                                                                </tr>
                                                            </template>
                                                           

                                                        </template>
                                                    </tbody>
                                                </table>
                                            </template>
                                            <template v-else>
                                                <table class="table table-sm table-bordered table-hover" id="poTable" style="display: table">
                                                    <thead>
                                                        <tr class="sticky-top bg-primary" style="background: aliceblue">
                                                            <th class="text-center sticky-head" scope="col" style="width: 12px;padding: 0 5px;">
                                                                <input style="width: 12px"
                                                                    type="checkbox" v-model="check_all"
                                                                    @click="checkAll"
                                                                    />
                                                            </th>
                                                            <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && ![2,3].includes(parseInt(inputField.challan_type))">Unit</th>
                                                            <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && [2,3].includes(parseInt(inputField.challan_type))">Buyer</th>
                                                            <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && [3].includes(parseInt(inputField.challan_type))">Brand</th>
                                                            <th class="text-center sticky-head" scope="col" >PO NO</th>
                                                            <th class="text-center sticky-head" scope="col">Order Code</th>
                                                            <th class="text-center sticky-head" scope="col">Style No</th>
                                                            <th class="text-center sticky-head" scope="col" v-if="!inputField.os_unit_id">Country</th>
                                                            <th class="text-center sticky-head" scope="col" >Ex-Fty</th>
                                                            <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && ![2,3].includes(parseInt(inputField.challan_type))">Description</th>
                                                            <th class="text-center sticky-head" scope="col">Color</th>
                                                            <th class="text-center sticky-head" scope="col">Po Qty</th>
                                                            <template  v-if="parseInt(inputField.challan_type) === 2">
                                                                
                                                                    <template v-if="[8,17].includes(inputField.unit)">
                                                                        <th class="text-center sticky-head">Recieve Qty</th>
                                                                        <th class="text-center sticky-head">Delivery Qty</th>
                                                                    </template>
                                                                    <template v-else>
                                                                        <th class="text-center sticky-head">Sent Qty</th>
                                                                        <th class="text-center sticky-head">Receive Qty</th>
                                                                    </template>
                                                                    <th class="text-center sticky-head" scope="col">Balance Qty</th>
                                                                    <th class="text-center sticky-head" scope="col">{{ Number(inputField.unit) === 3 || Number(inputField.to_unit) === 3 ? 'Cutting Qty' : 'Sewing Qty'}}</th>
                                                                
                                                            </template>
                                                            

                                                            <th class="text-center sticky-head" scope="col" v-if="![2,3].includes(parseInt(inputField.challan_type))">Invoice No</th>
                                                            <th class="text-center sticky-head" scope="col" v-if="![2,3].includes(parseInt(inputField.challan_type))">Invoice Qty</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="orderLoader">
                                                            <tr>
                                                                <td style="text-align: center" :colspan="parseInt(inputField.challan_type) === 3 ? 12 : (parseInt(inputField.challan_type) === 2 ? 13 : 12)">
                                                                    <i class="fa fa-spinner fa-spin text-primary fa-2x"></i> Loading...
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                        <tr>
                                                            <td :colspan="parseInt(inputField.challan_type) === 3 ? 12 : (parseInt(inputField.challan_type) === 2 ? 13 : 12)" style="text-align: center" v-if="order.length == 0">
                                                                No Data Available
                                                            </td>
                                                        </tr>
                                                        <tr v-for="(order_item, index) in filteredPoData" :key="index" style="font-weight: bold;">
                                                            <td style="width: 12px">
                                                                <input style="width: 12px"
                                                                    type="checkbox"
                                                                    v-model="order_item.check"
                                                                    @change="toggleChk(order_item)" />
                                                            </td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="inputField.challan_type && ![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.prod_unit }}</td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="inputField.challan_type && [2,3].includes(parseInt(inputField.challan_type))">{{ order_item.b_name }}</td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="inputField.challan_type && [3].includes(parseInt(inputField.challan_type))">{{ order_item.br_name }}</td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="Number(inputField.challan_type) === 2">{{ order_item.po_no }}</td>
                                                            <!-- <td style="white-space: nowrap;" class="text-center" v-if="Number(inputField.challan_type) === 2 && Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1">{{ order_item.po_no }}</td> -->
                                                            <td style="white-space: nowrap;" class="text-center">{{ order_item.order_code }}</td>
                                                            <td style="white-space: nowrap;" class="text-center">{{ order_item.stl_no }}</td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="!inputField.os_unit_id">{{ order_item.cnt_name }}</td>
                                                            <td style="white-space: nowrap;" class="text-center">{{ order_item.po_ex_fty }}</td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="inputField.challan_type && ![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.stl_description }}</td>
                                                            <td style="white-space: nowrap;" class="text-center">{{ order_item.clr_name }}</td>
                                                            <td style="white-space: nowrap;" class="text-center">
                                                                <template v-if="Number(inputField.challan_type) === 2">
                                                                    {{ order_item.po_qty }}
                                                                    <!-- {{ Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1 ? order_item.po_qty : order_item.clr_qty }} -->
                                                                </template>
                                                                <template v-else>
                                                                    {{order_item.po_qty}}
                                                                </template>
                                                            </td>
                                                            <template  v-if="parseInt(inputField.challan_type) === 2 && parseInt(inputField.wash_type) !== 3">
                                                                <td class="text-center"  style="background-color: #EDE7F6;">{{ order_item.wash_receive_qty }}</td>
                                                                <td class="text-center"  style="background-color: #FCE4EC;">{{ order_item.wash_delivery_qty }}</td>
                                                                <td class="text-center"  style="background-color: #E1F5FE;">{{ order_item.balance_qty }}</td>
                                                                <td style="white-space: nowrap;" class="text-center table-success">{{ Number(inputField.unit) === 3 || Number(inputField.to_unit) === 3 ? order_item.cutting_qty : order_item.sewing_qty }}</td>
                                                            </template>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.invoice }}</td>
                                                            <td style="white-space: nowrap;" class="text-center" v-if="![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.inv_qty }}</td>
                                                        </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="col-md-12"  style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog2 = false">
                                            <i class="fa fa-times-circle"></i> Close
                                        </button>
                                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="dialog2=false" v-if="(parseInt(inputField.challan_type) !== 3 && parseInt(inputField.rm_garment) !== 1 && parseInt(inputField.material_type) !== 1 && parseInt(inputField.to_unit) !== 16)">
                                            <i class="fa fa-check-circle"></i> Done
                                        </button>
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
    name: "Challan_Edit",
    props: ["data", "challan_id"],
    data() {
        return {
            loader: true,
            resultData: null,
            wash_types:[{label:'Wash',value:1},{label:'Rewash',value:2},{label:'Rhinestone',value:3},{label:'Return Production',value:4}],
            wash_return_types:[{label:'Wash',value:1},{label:'Rhinestone',value:2}],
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
                wash_type: null,
                wash_return_type: null,
                rm_garment: null,
                material_type: null,
                os_unit_id:null,
                challan_type_name: "",
                ship_mode: "",
                challan_type: 0,
                order: [],
                wash_po_data:[],
                rolls:[],
                remarks:'',
                send_by:'',
                is_hub:false
            },
            dialog: false,
            dialog2: false,
            orderLoader: false,
            check_all:false,
            btnDisable:false,
            btnLoader:false,
            btnType:null,
            order: [],
            selectedOrder: [],
            cat_item: [],
            filter_po_no: "",
            search_po_no: "",
            search_style_no: "",
            search_order_no: "",
            search_clr: "",
            rm_garments:[{label:'Raw Material',value:1},{label:'Garments',value:2}],
            material_types:[{label:'Fabric',value:1},{label:'Accessories',value:2}],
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
            ],
            search_params:{
                challan_no:'',
                package:'',
                roll_no:'',
                sup_roll_no:'',
                order_code:'',
                stl_id:'',
                unit_id:'',
                os_unit_id:'',
                clr_name:'',
                stl_no:'',
                po_no:'',
                after_clr_group_name:''
            },
            acc_search_params:{
                challan_no:'',
                package:'',
                buyer:'',
                item:'',
                order_code:'',
                clr_name:'',
                stl_no:'',
                unit_id:'',
            },
            orders: [],
            styles: [],
            delayTimeout:null,
            selectedRolls:[],
            os_order_id:null,
            orders:[],
            selectedAcc:[],
            selected_outside_rolls:null,
            roll_list:[],
            check_all:false,
            rollLoader: false,
            accessories_columns:[],
            accessories:[],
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
                    this.inputField.challan_no = master_data.challan_no ?? null;
                    this.inputField.challan_date = master_data.challan_date ?? null;
                    this.inputField.ship_mode = master_data.ship_mode_id ?? null;
                    this.inputField.challan_type = parseInt(master_data.challan_type) ?? null;
                    this.inputField.rm_garment = parseInt(master_data.rm_garment) ?? null;
                    this.inputField.material_type = parseInt(master_data.material_type) ?? null;
                    this.inputField.os_unit_id = master_data.os_unit_id ?? null;

                    this.inputField.challan_type_name = "General/Get Pass";
                    this.inputField.wash_type = null;
                    if (this.inputField.challan_type == 0) {
                        this.inputField.challan_type_name = "Export";
                    }
                    if (this.inputField.challan_type == 2) {
                        this.inputField.challan_type_name = "Wash";
                        this.inputField.wash_type = parseInt(master_data.wash_type);
                        this.inputField.send_by = master_data.send_by;
                        this.inputField.wash_return_type = master_data.wash_return_type ? parseInt(master_data.wash_return_type) : null;
                    }
                    if (this.inputField.challan_type == 3) {
                        this.inputField.challan_type_name = "RM/Garments";
                        if(this.inputField.rm_garment == 1 && this.inputField.material_type == 1 && this.inputField.os_unit_id){
                            this.inputField.rolls =  this.resultData.rolls;
                        }
                        if(this.inputField.rm_garment == 1 && this.inputField.material_type == 2 && this.inputField.os_unit_id){
                            this.inputField.accessories =  this.resultData.accessories;
                            this.inputField.custom_data = 2;
                            this.accessories_columns = this.resultData.columns;
                        }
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
                    this.inputField.remarks = master_data.remarks ?? null;
                    this.inputField.is_hub = parseInt(master_data.is_hub) === 1 ? true : false;

                    // this.order = this.resultData.po_order;

                    if (master_data.challan_type != "1" && master_data.challan_type != "2") {
                        this.inputField.order = this.resultData.child_data;
                    }
                    if (master_data.challan_type == "2") {
                        this.inputField.order = this.resultData.wash_colors;
                    }
                    this.cat_item = this.resultData.cat_item;
                    if (master_data.challan_type == "1") {
                        Object.entries(this.resultData.child_general_data).forEach(
                            ([key, value]) => {
                                this.inputField.order.push({
                                    id: value.id,
                                    item: value.item,
                                    buyer_id: value.buyer_id,
                                    brand_id: value.brand_id,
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
                            // brand_id: 'brand_id',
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
        },
        accessoriesList()
        {
            let list = this.accessories ?? [];

            // loop over each column that has a filter
            this.accessories_columns.forEach(col => {
            if (col.filter && col.filter.trim() !== "") {
                list = list.filter(acc => {
                const value = acc[col.key] ? acc[col.key].toString().toLowerCase() : "";
                return value.includes(col.filter.toLowerCase());
                });
            }
            });

            return list;
        },
    },
    methods: {
        checkAccQty(acc)
        {
            if(parseFloat(acc.transfer_qty || 0) > parseFloat(acc.stock_qty || 0))
            {
                $.notify(`Transfer quantity cannot be greater than stock quantity for ${acc.item_name}.`,"error");
                acc.transfer_qty = 0;
            }
        },
        copyAccData()
        {
            if(this.inputField.accessories.length)
            {
                this.inputField.accessories.forEach(acc => {
                    acc.transfer_qty = acc.stock_qty;
                });
            }
        },
        selectAllAccessories()
        {
            this.check_all = !this.check_all;
            this.selectedAcc = this.check_all === true ? this.accessoriesList : [];
        },
        accessoriesModal(){
            if(!this.inputField.to_unit)
            {
                $.notify("Please select to unit first","error");
                return
            }
            if(this.inputField.to_unit === 16 && !this.inputField.os_unit_id)
            {
                 $.notify("Please select transfer GSL unit first","error");
                return
            }
            this.dialog2 = true;
            this.os_order_id = null;
        },
         checkQtyCrossed(roll)
        {
            if (parseFloat(roll.transfer_qty || 0) > parseFloat(roll.actual_qty || 0)) {
                $.notify(`Roll ${roll.roll_no} Transfer quantity cannot be greater than available quantity.`,"error");
                roll.transfer_qty = roll.actual_qty;
            }
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.orders = [];
                    axios.get(`/store_inventory/gsl-challan-order-list?order_code=${search}&&os_unit_id=${this.inputField.os_unit_id}`)
                        .then((response) => {
                            this.orders = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
         confirmRoll()
        {
            if(this.os_order_id)
            {
                const gsl_order = this.orders.find(order => parseInt(order.id) === parseInt(this.os_order_id));
                this.selectedRolls.forEach(roll => {
                    roll.os_order_id = this.os_order_id,
                    roll.os_order_code = gsl_order.os_order_code;
                    roll.style = gsl_order.style;
                    roll.season = gsl_order.season;
                });
                if(this.selectedRolls.length > 0)
                {
                    const newRolls = this.selectedRolls.filter(newRoll =>
                        !this.inputField.rolls.some(existingRoll => existingRoll.roll_no === newRoll.roll_no)
                    );
                    this.inputField.rolls.push(...newRolls);
                    this.selectedRolls = [];
                    this.dialog2 = false;
                }else{
                    $.notify("Please select rolls","error");
                }
            }else{
                $.notify("Please select GSL Order for selected rolls","error");
            }
        },
        confirmAccessories()
        {
            if(this.inputField.to_unit === 16 && this.inputField.os_unit_id)
            {
                if(this.os_order_id)
                {
                    const gsl_order = this.orders.find(order => parseInt(order.id) === parseInt(this.os_order_id));
                    this.selectedAcc.forEach(acc => {
                        acc.os_order_id = this.os_order_id,
                        acc.os_order_code = gsl_order.os_order_code;
                        acc.style = gsl_order.style;
                    });
                }else{
                    $.notify("Please select GSL Order for selected accessories","error");
                    return;
                }
            }
            if(this.selectedAcc.length > 0)
            {
                const newAccessories = this.selectedAcc.filter(newAcc =>
                    !this.inputField.accessories.some(existingAcc => existingAcc.barcode === newAcc.barcode)
                );
                this.inputField.accessories.push(...newAccessories);
                this.selectedAcc = [];
                this.dialog2 = false;
            }else{
                $.notify("Please select accessories","error");
            }

        },
        selectAll()
        {
            this.check_all = !this.check_all;
            this.selectedRolls = this.check_all === true ? this.roll_list : [];
        },
        removeRoll(i)
        {
            if(confirm("Are you sure to remove this roll?"))
            {
                this.inputField.rolls.splice(i,1);
            }
        },
        rollModal(){
            if(!this.inputField.os_unit_id)
            {
                $.notify("Please select transfer GSL unit first","error");
                return
            }
            this.dialog2 = true;
            this.os_order_id = null;
        },
        onTransferQtyInput(po)
        {

            if(Number(this.inputField.challan_type) === 2 && [1,3].includes(Number(this.inputField.wash_type)))
            {
               if(Number(this.inputField.unit) !== 1 && Number(this.inputField.to_unit) !== 1) {
                    if([8,17].includes((this.inputField.unit)))
                    {
                        const available_qty = parseFloat(po.wash_receive_qty || 0) - parseFloat(po.wash_delivery_qty || 0);
                        if(parseFloat(po.transfer_qty || 0) > parseFloat(available_qty))
                        {
                            $.notify("Transfer quantity cannot be greater than balance quantity.","error");
                            po.transfer_qty = 0;
                        }
                    }else{
                        let available_qty = 0;
                        if(Number(this.inputField.unit) === 2 || Number(this.inputField.to_unit) === 2) {
                            available_qty = parseFloat(po.sewing_qty || 0) - parseFloat(po.wash_receive_qty || 0);
                            if(parseFloat(po.transfer_qty || 0) > parseFloat(available_qty))
                            {
                                $.notify("Transfer quantity cannot be greater than sewing quantity.","error");
                                po.transfer_qty = 0;
                            }
                        }else if(Number(this.inputField.unit) === 3 || Number(this.inputField.to_unit) === 3){
                            available_qty = parseFloat(po.cutting_qty || 0) - parseFloat(po.wash_receive_qty || 0);
                            if(parseFloat(po.transfer_qty || 0) > parseFloat(available_qty))
                            {
                                $.notify("Transfer quantity cannot be greater than cutting quantity.","error");
                                po.transfer_qty = 0;
                            }
                        }
                    }
                }
            }
        },
        checkAll()
        {
            this.check_all = !this.check_all;
            if(this.check_all)
            {
                this.filteredPoData.forEach(item => {
                    if(!item.check)
                    {
                        item.check = true;
                        this.inputField.order.push(item);
                    }
                });
            }else{
                let po_list = this.inputField.order.filter(o => !this.filteredPoData.some(data => data.po_id === o.po_id && data.check === true));
                this.inputField.order = [];
                this.inputField.order = po_list;
                this.filteredPoData.forEach(item => {
                    item.check = false;
                });
            }
        },
         removeAll()
        {
            if(window.confirm('Are you sure to remove all?'))
            {
                this.inputField.order = [];
            }

        },
        checkSameUnit()
        {
            if(parseInt(this.inputField.to_unit) === parseInt(this.inputField.unit))
            {
                $.notify('From unit To unit must be different','error');
                this.inputField.to_unit = '';
            }
        },
        refreshOrder() {
            if (this.inputField.buyer) {
                if (this.inputField.challan_type == 0) {
                    this.inputField.order = [];
                }
                this.order = [];
            }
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
            if(this.inputField.challan_type && parseInt(this.inputField.challan_type)===2)
            {
                if (this.inputField.unit == null) {
                    $.notify("Provide From Unit First!", "error");
                } else {
                    let data = {};
                    this.order = [];
                    if (this.search_po_no.length > 0 || this.search_clr.length > 0 || this.search_style_no.length > 0 || this.search_order_no.length > 0) {
                        this.orderLoader = true;
                        data = { params: { 'po_no': this.search_po_no,'order_code' : this.search_order_no,'stl_no' : this.search_style_no,'clr_name':this.search_clr,
                        'challan_type':this.inputField.challan_type,'wash_type':this.inputField.wash_type, 'from_unit' : this.inputField.unit, 'challan_date': this.inputField.challan_date,'wash_return_type':this.inputField.wash_return_type } }
                        const unit_id = [8,17].includes(this.inputField.unit) ? this.inputField.to_unit : this.inputField.unit;
                        axios.get(`/production/newchallan/wash-transfer-po-list/${unit_id}`, data)
                        .then((response) => {
                            this.order = response.data;
                            this.inputField.order.map(odr => {
                                this.order = this.order.map(o => {
                                    if (o.po_id == odr.po_id) {
                                        o.check = true;
                                    }
                                    return o;
                                })
                            });
                            this.orderLoader = false;
                        });
                    }

                    this.dialog2 = true;
                }
            }else{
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
            }
        },
        async getRollList() {
            this.check_all = false;
            this.roll_list = [];
            this.search_params.unit_id = this.inputField.unit;
            this.search_params.os_unit_id = this.inputField.os_unit_id;
            const hasFilter = this.search_params.challan_no || this.search_params.package || this.search_params.roll_no || this.search_params.sup_roll_no || this.search_params.order_code || this.search_params.clr_name;
            if (hasFilter) {
                this.rollLoader = true;
                await axios.post(`/store_inventory/gsl-challan-roll-list`,this.search_params)
                    .then((response) => {
                        this.roll_list = response.data;
                        this.rollLoader = false;
                    });
            }else{
                $.notify("Please enter any search data","error");
            }
        },
        async getAccList()
        {
            this.check_all = false;
            this.accessories = [];
            this.accessories_columns = [];
            this.acc_search_params.unit_id = this.inputField.unit;
            const hasFilter = this.acc_search_params.challan_no || this.acc_search_params.package || this.acc_search_params.buyer || this.acc_search_params.item || this.acc_search_params.order_code || this.acc_search_params.clr_name || this.acc_search_params.stl_no;
            if (hasFilter) {
                this.rollLoader = true;
                await axios.post(`/production/newchallan/accessories-data`,this.acc_search_params)
                    .then((response) => {
                        this.accessories = response.data.accessories;
                        this.accessories_columns = response.data.columns;
                        this.rollLoader = false;
                    });
            }else{
                $.notify("Please enter any search data","error");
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
        save(type) {
            if(confirm("Are you sure to save this data?"))
            {
                this.btnType = type;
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
                } else if (this.inputField.buyer == null && ![1,2,3].includes(parseInt(this.inputField.challan_type))) {
                    $.notify("Provide Buyer First!", "error");
                    return;
                } else if (this.inputField.challan_type == null) {
                    $.notify("Provide Challan Type First!", "error");
                    return;
                } else {
                    if (this.inputField.challan_type == 1) {
                        this.inputField.tracking_id = null;
                    }
                    if([2,3].includes(parseInt(this.inputField.challan_type)))
                    {
                        if(!this.inputField.to_unit && !this.inputField.destination)
                        {
                            $.notify("To unit or destination is required!", "error");
                            return;
                        }
                    }
                }
                 if (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 2) {
                    if (this.inputField.accessories.length === 0) {
                        $.notify("Select at least one accessories to transfer!", "error");
                        return;
                    }
                    let uom_missing = 0,
                    transfer_qty_missing = 0,
                    os_order_code_missing = 0;

                    this.inputField.accessories.forEach(acc => {
                        if(!acc.uom_id)
                        {
                            uom_missing++;
                            $.notify(`${acc.item_name} uom is required`, "error");
                            return;
                        }
                        if(!acc.transfer_qty || parseFloat(acc.transfer_qty) <= 0)
                        {
                            transfer_qty_missing++;
                            $.notify(`${acc.item_name} ${this.req_type === 'os' ? 'receive' : 'transfer'} qty is required`, "error");
                            return;
                        }
                        if(parseInt(this.inputField.to_unit) === 16)
                        {
                            if(!acc.os_order_code)
                            {
                                os_order_code_missing++;
                                $.notify(`${acc.item_name} os order code is required`, "error");
                                return;
                            }
                        }
                    });
                    if(uom_missing > 0 || transfer_qty_missing > 0 || os_order_code_missing)
                    {
                        return;
                    }
                }
                this.btnDisable = this.btnLoader = true;
                this.inputField.draft_status = this.btnType === 3 ? 1  : 2;
                axios
                    .put(
                        "/production/newchallan/list/" + this.challan_id,
                        this.inputField
                    )
                    .then((response) => {
                        this.btnDisable = this.btnLoader = false;
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            this.$parent.getListData();
                            this.$emit('hideModal');
                            this.$parent.viewChallanModal(this.challan_id);
                        }
                    });
            }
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
.fixed-modal{
    position: fixed;
    top: 0;
    left: 0%;
    width: 100% !important;
    height: 100vh;
}
.grid-container {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 10px; /* spacing between fields */
    align-items: start;
}

.grid-item {
    width: 100%;
}

.grid-container .form-group {
    width: 100%;
}

.grid-container .form-control,
.grid-container .v-select {
    width: 100%; /* make inputs/selects stretch */
}
</style>
