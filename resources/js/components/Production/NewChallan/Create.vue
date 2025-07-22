<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">

        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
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
                    <div class="col-md-2 text-left d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Challan Create
                        </h5>
                    </div>
                    <div class="col-md-7 text-right">
                        <marquee behavior="scroll" direction="left" v-if="parseInt(inputField.challan_type) === 0">
                            <strong class="text-danger font-weight-bold">এক্সপোর্ট চালান এর তারিখ প্রতিদিন সকাল ৮ টা থেকে পরের দিন সকাল ৭.৫৯ টা পর্যন্ত একই তারিখ থাকবে।</strong>
                        </marquee>
                    </div>
                    <div class="col-md-3 text-right">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="$emit('hideModal')">
                            <i class="las la-times"></i> Close
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            @click="save()" :disabled="btnDisable">
                            <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i v-else class="las la-check"></i> Save
                        </button>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <form id="sampleModal">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <v-select id="challan_type" class="select-data has-required"
                                            @input="changeChalanType" v-model="inputField.challan_type" :options="[
                                                {
                                                    value: 0,
                                                    label: 'Export',
                                                },
                                                {
                                                    value: 1,
                                                    label: 'General',
                                                },
                                                {
                                                    value: 2,
                                                    label: [8,17].includes(parseInt($parent.attributes.user_unit_id)) ? 'Wash Plant' : 'Wash Factory',
                                                },
                                                {
                                                    value: 4,
                                                    label: [8,17].includes(parseInt($parent.attributes.user_unit_id)) ? 'Rewash Plant' : 'Rewash Factory',
                                                },
                                                {
                                                    value: 5,
                                                    label: 'GSL production',
                                                },
                                                {
                                                    value: 6,
                                                    label: 'Outside Wash',
                                                }
                                            ]" label="label" :reduce="(label) => label.value"
                                            placeholder="Select Challan Type..."></v-select>
                                        <label for="challan_type">Challan Type</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.unit"
                                            :options="Object.values($parent.attributes.unit)" label="hr_unit_short_name"
                                            @input="get_challan_no()" :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="unit">{{ inputField.challan_type && [2,4,5].includes(parseInt(inputField.challan_type)) ? 'From Unit' : 'Unit' }}</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1" v-if="inputField.challan_type && [1,2,4,5].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label" :class="[1,2,4,5].includes(parseInt(inputField.challan_type)) ? 'has-required' : ''">
                                        <v-select id="unit" class="select-data" v-model="inputField.to_unit" @input="checkSameUnit"
                                            :options="toUnits" label="hr_unit_short_name"
                                             :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="unit">To Unit</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,4].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="destination" class="form-control" v-model="inputField.destination"
                                            placeholder="Enter Destination..."  autocomplete="off" />
                                        <label for="destination">Destination</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,4].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="to_address" v-model="inputField.to_address"
                                            placeholder="Enter To Address..." class="form-control" />
                                        <label for="to_address">To Address</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1" v-if="parseInt(inputField.to_unit) === -1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="to_address" v-model="inputField.to_address"
                                            placeholder="Enter To Address..." class="form-control" />
                                        <label for="to_address">To Address</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1" v-if="![1,2,4,5,6].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="buyer" class="select-data" v-model="inputField.buyer"
                                            @input="refreshOrder" :options="Object.values($parent.attributes.buyer)
                                                " label="label" :reduce="(buyer) => buyer.value"
                                            placeholder="Select Buyer..."></v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="challan_no" v-model="inputField.challan_no"
                                            class="form-control" autocomplete="off" placeholder="Enter Challan Number"
                                            readonly="readonly" />
                                        <label for="challan_no">Challan Number</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input :type="parseInt(inputField.challan_type) === 0 ? 'text' : 'date'" v-model="inputField.challan_date"
                                            class="datepicker form-control" id="challan_date" autocomplete="off" :readonly="parseInt(inputField.challan_type) === 0 ? true : false"
                                             />
                                        <label for="challan_date">Challan Date</label>
                                    </div>
                                </div>
                                <!-- <div class="col-md-3 pb-1" v-else>
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" v-model="inputField.challan_date_time"
                                            class="datepicker form-control" id="challan_date" autocomplete="off"
                                            readonly="readonly" />
                                        <label for="challan_date">Challan Date</label>
                                    </div>
                                </div> -->

                                <div class="col-md-3 pb-1">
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
                                <div class="col-md-3 pb-1"  v-if="inputField.challan_type != 1 && Object.values(transports).length != 0">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select id="vehicle_sl" class="select-data" v-model="inputField.tracking_id"
                                            :options="Object.values(transports_sl)" label="vehicle_sl"
                                            :reduce="(vehicle_sl) => vehicle_sl.id"
                                            placeholder="Select Vehicle SL..."></v-select>
                                        <label for="vehicle_sl">Vehicle SL</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="vehicle_no" v-model="inputField.vehicle_no"
                                            class="form-control" autocomplete="off" placeholder="Enter Vehicle Number" />
                                        <label for="vehicle_no">Vehicle Number</label>
                                    </div>
                                </div>

                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="ship_mode" class="select-data" v-model="inputField.ship_mode"
                                            :options="Object.values($parent.attributes.ship_mode)" label="label"
                                            :reduce="(ship_mode) => ship_mode.value"
                                            placeholder="Select Ship Mode..."></v-select>
                                        <label for="ship_mode">Ship Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="driver_name" v-model="inputField.driver_name"
                                            class="form-control" autocomplete="off" placeholder="Enter Driver Name" />
                                        <label for="driver_name">Driver Name</label>
                                    </div>
                                </div>

                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="licence_no" v-model="inputField.licence_no"
                                            class="form-control" autocomplete="off" placeholder="Enter Licence Number" />
                                        <label for="licence_no">Licence Number</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">

                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="contact" v-model="inputField.contact" class="form-control"
                                            autocomplete="off" placeholder="Enter Contact" />
                                        <label for="contact">Contact</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="date" id="transport_in_date" v-model="inputField.transport_in_date"
                                            class="form-control" autocomplete="off" placeholder="Enter Date" />
                                        <label for="transport_in_date">Transport In Date</label>
                                    </div>
                                </div>

                                <div class="col-md-3 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <input type="text" id="lock_no" v-model="inputField.lock_no" class="form-control"
                                            autocomplete="off" placeholder="Enter Lock Number" />
                                        <label for="lock_no">Lock Number</label>
                                    </div>
                                </div>

                                <div class="col-md-3 pb-1">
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
                            <hr class="my-1" />
                            <template v-if="inputField.challan_type == 0">
                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <input type="checkbox" v-model="inputField.is_hub" /> <b>Challan for HUB</b>
                                    </div>
                                    <div class="col-md-8 text-right mb-4">
                                        <a class="btn btn-primary btn-sm" @click="addOrder" style="color: white">
                                            <i class="las la-plus-circle"></i> Add Order
                                        </a>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="px-3 w-100 table-responsive"
                                        style="max-height: calc(100vh - 345px);">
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
                                                    <td>{{ order_item.order_code }}</td>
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
                                                            class="form-control p-0" style="text-align: center;"
                                                            autocomplete="off" />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select style="width: 80px" class="select-data"
                                                            v-model="order_item.shift_uom_id"
                                                            :options="Object.values($parent.attributes.uom)" label="label"
                                                            :reduce="(uom) => uom.value" placeholder="UOM"></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input type="number" v-model="order_item.carton_qty"
                                                            class="form-control p-0" style="text-align: center;"
                                                            autocomplete="off" />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select style="width: 80px" class="select-data" v-model="order_item.uom
                                                            " :options="Object.values($parent.attributes.uom)"
                                                            label="label" :reduce="(uom) => uom.value"
                                                            placeholder="UOM"></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        {{order_item.invoice}}
                                                    </td>
                                                    <td>{{ order_item.inv_qty }}</td>
                                                    <td class="p-1">
                                                        <textarea class="p-0 remarks" v-model="order_item.rmks
                                                            " style="
                                                                border-radius: 6px;
                                                                border: 1px
                                                                    solid
                                                                    #d7dbda;
                                                                height: 35px;
                                                                border-color: #d7dbda;
                                                            " autocomplete="off" rows="1"></textarea>
                                                    </td>
                                                    <td class="p-1" style="
                                                            text-align: center;
                                                        ">
                                                        <div class="d-flex flex-row">
                                                            <div class="pr-1">
                                                                <a type="button"
                                                                    class="btn btn-xs btn-primary btn-outline-primary"
                                                                    @click="
                                                                        copyExportOrder(order_item, index)
                                                                        ">
                                                                    <i class="ace-icon fa fa-files-o text-white"></i>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <a type="button"
                                                                    class="btn btn-xs btn-danger btn-outline-danger" @click="
                                                                        removeExportOrder(order_item.po_id, index)
                                                                        ">

                                                                    <i class="ace-icon fa fa-trash text-white"></i>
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
                                    <div class="btn-group column-hide-show" role="group">
                                        <button id="per-page-dropdown" type="button"
                                            class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="lar la-eye-slash"></i>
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
                                    <div class="px-3 w-100 table-responsive" style="height: calc(100vh - 345px); z-index: 0">
                                        <table class="table table-sm table-bordered table-hover" style="display: table">
                                            <thead>
                                                <tr class="sticky-top" style="background: aliceblue;">
                                                    <template v-for="(column,i) in challan_table_columns">
                                                        <th scope="col" :key="i" v-if="column.isVisible">{{ column.title }}</th>
                                                    </template>
                                                    <th style="text-align: center;width: 50px;">
                                                        <a type="button" class="btn btn-xs btn-outline-success"
                                                            @click="addGeneralOrder">
                                                            <i class="ace-icon fa fa-plus bigger-120"></i>
                                                        </a>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="( order_item, index) in inputField.order" :key="index">
                                                    <template v-for="(column,i) in challan_table_columns">


                                                        <td class="p-1" v-if="column.key === 'item' && column.isVisible" :key="index+'_'+i">
                                                            <v-select :id="`item_${index}_${i}`" class="select-data w-100"
                                                                v-model="order_item.item" :options="Object.values(cat_item)"
                                                                label="item_name" :reduce="(item_name) => item_name.id"
                                                                placeholder="Item..."></v-select>
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'buyer_id' && column.isVisible" :key="index+'_'+i">
                                                                <v-select :id="`buyer_id_${index}_${i}`" class="select-data w-100" v-model="order_item.buyer_id"
                                                                :options="Object.values($parent.attributes.buyer)
                                                                    " label="label" :reduce="(buyer) => buyer.value"
                                                                placeholder="Select Buyer..."></v-select>
                                                        </td>


                                                        <td class="p-1" v-if="column.key === 'stl_no' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`stl_no_${index}_${i}`" v-model="order_item.stl_no
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'order_code' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`order_code_${index}_${i}`" v-model="order_item.order_code
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'po_no' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`po_no_${index}_${i}`" v-model="order_item.po_no
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'stl_description' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`stl_description_${index}_${i}`" class="p-0 remarks form-control" v-model="order_item.stl_description" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'clr_name' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`clr_name_${index}_${i}`" v-model="order_item.clr_name
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>

                                                        <td class="p-1" v-if="column.key === 'po_qty' && column.isVisible" :key="index+'_'+i">
                                                            <input type="number" :min="0" :id="`po_qty_${index}_${i}`" v-model="order_item.po_qty
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'shift_qty' && column.isVisible" :key="index+'_'+i">
                                                            <input type="number" :id="`shift_qty_${index}_${i}`" v-model="order_item.shift_qty
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'shift_uom_id' && column.isVisible" :key="index+'_'+i" style="width: 85px">
                                                            <v-select :id="`uom_${index}_${i}`" class="select-data"
                                                                v-model="order_item.shift_uom_id"
                                                                :options="Object.values($parent.attributes.uom)" label="label"
                                                                :reduce="(uom) => uom.value" placeholder="UOM"></v-select>
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'carton_qty' && column.isVisible" :key="index+'_'+i">
                                                            <input type="number" v-model="order_item.carton_qty
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'uom' && column.isVisible" :key="index+'_'+i" style="width: 85px">
                                                            <v-select style="width: 80px" class="select-data"
                                                                v-model="order_item.uom"
                                                                :options="Object.values($parent.attributes.uom)" label="label"
                                                                :reduce="(uom) => uom.value" placeholder="UOM"></v-select>
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'invoice' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" v-model="order_item.invoice
                                                                " class="form-control p-0" style="
                                                                    text-align: center;
                                                                " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'rmks' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" class="p-0 remarks form-control" v-model="order_item.rmks" />
                                                        </td>
                                                    </template>
                                                    <td class="p-1" style="
                                                            text-align: center;
                                                        ">
                                                        <button type="button" class="btn btn-xs btn-danger btn-danger"
                                                            @click="removeGeneralOrder(index)">
                                                            <i class="fa fa-trash text-white"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                            <template v-else-if="[2,4,5,6].includes(parseInt(inputField.challan_type))">
                                <div class="col-md-12 text-right p-0 mb-4">
                                    <a class="btn btn-primary btn-sm" @click="addOrder" style="color: white">
                                        <i class="las la-plus-circle"></i> Add Order
                                    </a>
                                </div>
                                <div class="col-md-12">

                                    <div class="w-100 table-responsive"
                                        style="max-height: calc(100vh - 220px); z-index: 99;">
                                        <table class="table table-sm table-bordered table-hover">
                                            <thead>
                                                <tr class="sticky-top" style="background: aliceblue;">
                                                    <th class="bg-primary sticky-head text-center">Sl</th>
                                                    <th class="bg-primary sticky-head text-center">Buyer</th>
                                                    <th class="bg-primary sticky-head text-center">Style</th>
                                                    <th class="bg-primary sticky-head text-center">Order</th>
                                                    <th class="bg-primary sticky-head text-center">PO No.</th>
                                                    <th class="bg-primary sticky-head text-center">Country</th>
                                                    <th class="bg-primary sticky-head text-center">Color</th>
                                                    <th class="bg-primary sticky-head text-center">PO Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Transfer Qty</th>
                                                    <th class="bg-primary sticky-head text-center" v-if="[8,17].includes(inputField.unit)">Reject Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Remarks</th>
                                                    <th class="bg-primary sticky-head text-center"><button type="button" class="btn btn-sm btn-danger" @click="removeAll"><i class="fa fa-trash"></i></button></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="inputField.order.length > 0">
                                                    <tr>
                                                        <td class="sticky-head2 text-right" colspan="8"><b>Total</b></td>
                                                        <td class="sticky-head2 text-center"><b>{{ inputField.order.reduce((total,item) => parseInt(total) + parseInt(item.transfer_qty||0),0) }}</b></td>
                                                        <td class="sticky-head2 text-center" v-if="[8,17].includes(inputField.unit)"><b>{{ inputField.order.reduce((total,item) => parseInt(total) + parseInt(item.reject_qty||0),0) }}</b></td>
                                                        <td class="sticky-head2" colspan="2"></td>
                                                    </tr>
                                                    <tr v-for="(po,i) in inputField.order" :key="i">
                                                        <td class="text-center">{{i+1}}</td>
                                                        <td class="text-center">{{po.b_name}}</td>
                                                        <td class="text-center">{{po.stl_no}}</td>
                                                        <td class="text-center">{{po.order_code}}</td>
                                                        <td class="text-center">{{po.po_no}}</td>
                                                        <td class="text-center">{{po.cnt_name}}</td>
                                                        <td class="text-center">{{po.clr_name}}</td>
                                                        <td class="text-center">{{po.po_qty}}</td>
                                                        <td class="text-center">
                                                            <input type="text" class="form-control text-center" v-model="po.transfer_qty" :id="`wash_qty_${po.po_id}`">
                                                        </td>
                                                        <td class="text-center" v-if="[8,17].includes(inputField.unit)">
                                                            <input type="text" class="form-control text-center" v-model="po.reject_qty" :id="`wash_qty_${po.po_id}`">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" class="form-control text-center" v-model="po.remarks" :id="`remarks_${po.po_id}`">
                                                        </td>
                                                        <td><button type="button" class="btn btn-sm btn-danger"><i class="fa fa-trash" @click="inputField.order.splice(i,1)"></i></button></td>
                                                    </tr>

                                                </template>
                                                <template v-else>
                                                    <tr><td :colspan="[8,17].includes(inputField.unit) ? 12 : 11" class="text-center text-danger font-weight-bold">No Data Available</td></tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>

                <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
                    <div role="document" class="modal-dialog modal-lg" style="position: absolute;top: 70px;left: 0%;width: 95% !important;height: 600px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-primary">
                                    PO Information
                                </h4>
                            </div>
                            <div class="modal-body" style="padding: 0px 5px;position: relative;">
                                <div class="container-fluid">
                                    <div class="col-md-12 pt-3" style="padding-bottom: 60px;">
                                        <div class="row">

                                            <div class="col-md-3" v-if="[2,4,5,6].includes(parseInt(inputField.challan_type))">
                                                <input type="text"
                                                    v-model="search_style_no"
                                                    @keyup.enter="addOrder"
                                                    class="form-control"
                                                    placeholder="Search Style No...">
                                            </div>
                                            <div class="col-md-3" v-if="[2,4,5,6].includes(parseInt(inputField.challan_type))">
                                                <input type="text"
                                                    v-model="search_order_no"
                                                    @keyup.enter="addOrder"
                                                    class="form-control"
                                                    placeholder="Search Order No...">
                                            </div>
                                            <div class="col-md-3" v-if="[2,4,5,6].includes(parseInt(inputField.challan_type))">
                                                <input type="text"
                                                    v-model="search_clr"
                                                    @keyup.enter="addOrder"
                                                    class="form-control"
                                                    placeholder="Search Color...">

                                            </div>
                                            <div class="col-md-3" :class="![2,4,5,6].includes(parseInt(inputField.challan_type)) ? 'offset-md-9':''">
                                                <input type="text"
                                                    v-model="search_po_no"
                                                    @keyup.enter="addOrder"
                                                    class="form-control"
                                                    placeholder="Search PO No...">
                                            </div>

                                        </div>
                                        <div v-if="orderLoader" class="modal-content">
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
                                        <div v-else class="w-100 table-responsive mt-4" style="height: 400px;">
                                            <marquee behavior="scroll" direction="left" v-if="parseInt(inputField.challan_type) === 0">
                                                <strong class="text-danger font-weight-bold">এক্সপোর্ট চালান করতে হলে অবশ্যই প্রত্যেক  পি.ও. (PO) এর কমার্শিয়াল ইনভয়েস লাগবে অন্যথায় চালান করতে পারবেন না। এক্সপোর্ট চালান করার সময় কোনো পি.ও. (PO) না পাওয়া গেলে কমার্শিয়াল টীমের সাথে যোগাযোগ করুন ইনভয়েস যুক্ত করার জন্য। </strong>
                                            </marquee>
                                            <table class="table table-sm table-bordered table-hover" id="poTable" style="display: table">
                                                <thead>
                                                    <tr class="sticky-top bg-primary" style="background: aliceblue">
                                                        <th class="text-center sticky-head" scope="col" style="width: 12px;padding: 0 5px;">
                                                            <input style="width: 12px"
                                                                type="checkbox" v-model="check_all"
                                                                @click="checkAll"
                                                                 />
                                                        </th>
                                                        <th class="text-center sticky-head" scope="col">Unit</th>
                                                        <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && [2,4,5,6].includes(parseInt(inputField.challan_type))">Buyer</th>
                                                        <th class="text-center sticky-head" scope="col">PO NO</th>
                                                        <th class="text-center sticky-head" scope="col">Order Code</th>
                                                        <th class="text-center sticky-head" scope="col">Style No</th>
                                                        <th class="text-center sticky-head" scope="col">Country</th>
                                                        <th class="text-center sticky-head" scope="col">Ex-Fty</th>
                                                        <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && ![2,4,5,6].includes(parseInt(inputField.challan_type))">Description</th>
                                                        <th class="text-center sticky-head" scope="col">Color</th>
                                                        <th class="text-center sticky-head" scope="col">Po Qty</th>
                                                        <th class="text-center sticky-head" scope="col" v-if="![2,4,5,6].includes(parseInt(inputField.challan_type))">Invoice No</th>
                                                        <th class="text-center sticky-head" scope="col" v-if="![2,4,5,6].includes(parseInt(inputField.challan_type))">Invoice Qty</th>
                                                        <!-- <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && [2,4,5].includes(parseInt(inputField.challan_type))">Transferable Qty</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td :colspan="inputField.challan_type && [2,4,5,6].includes(parseInt(inputField.challan_type)) ? 11 : 8" style="text-align: center" v-if="order.length == 0">
                                                            No Po Found
                                                        </td>
                                                    </tr>
                                                    <tr v-for="(order_item, index) in filteredPoData" :key="index">
                                                        <td style="width: 12px">
                                                            <input style="width: 12px"
                                                                type="checkbox"
                                                                v-model="order_item.check"
                                                                @change="toggleChk(order_item)" />
                                                        </td>
                                                        <td class="text-center">{{ order_item.prod_unit }}</td>
                                                        <td class="text-center" v-if="inputField.challan_type && [2,4,5].includes(parseInt(inputField.challan_type))">{{ order_item.b_name }}</td>
                                                        <td class="text-center">{{ order_item.po_no }}</td>
                                                        <td class="text-center">{{ order_item.order_code }}</td>
                                                        <td class="text-center">{{ order_item.stl_no }}</td>
                                                        <td class="text-center">{{ order_item.cnt_name }}</td>
                                                        <td class="text-center">{{ dateFormat(order_item.po_ex_fty) }}</td>
                                                        <td class="text-center" v-if="inputField.challan_type && ![2,4,5].includes(parseInt(inputField.challan_type))">{{ order_item.stl_description }}</td>
                                                        <td class="text-center">{{ order_item.clr_name }}</td>
                                                        <td class="text-center">{{ order_item.po_qty }}</td>
                                                        <td class="text-center" v-if="![2,4,5].includes(parseInt(inputField.challan_type))">{{ order_item.invoice }}</td>
                                                        <td class="text-center" v-if="![2,4,5].includes(parseInt(inputField.challan_type))">{{ order_item.inv_qty }}</td>
                                                        <!-- <td class="text-center" v-if="inputField.challan_type && [2,4,5].includes(parseInt(inputField.challan_type))">{{ order_item.wash_qty }}</td> -->
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                            @click="dialog = false">
                                            <i class="fa fa-times-circle"></i> Close
                                        </button>
                                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                            @click="done">
                                            <i class="fa fa-check-circle"></i> Done
                                        </button>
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
import moment from 'moment-timezone';
export default {
    name: "Challan_Create",
    props: ["data"],
    data() {
        return {
            orderLoader: false,
            loader: true,
            btnLoader: false,
            btnDisable: false,
            transports: [],
            transports_sl: [],
            resultData: null,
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
            poLoader: false,
            dialog: false,
            order: [],
            selectedOrder: [],
            cat_item: [],
            filter_po_no: "",
            search_po_no: "",
            search_style_no: "",
            search_order_no: "",
            search_clr: "",
            po_data:[],
            check_all:false,
            challan_table_columns: [
                { key: 'item', title: 'Item', isVisible: true },
                { key: 'buyer_id', title: 'Buyer', isVisible: false },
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
        };
    },
    created() {
        this.loader = false;
        // this.resultData = [];
        // axios.get("/production/newchallan/list/create").then((response) => {
        //     // console.log(response.data.type)
        //     if (response.data.type === "success") {
        //         this.resultData = response.data.data.value;
        //         this.loader = false;
        //     }
        // });
        // this.resultData = this.data;
        // this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
        if(parseInt(this.inputField.challan_type) === 0)
        {
            const currentTime = moment().tz('Asia/Dhaka');
            this.inputField.challan_date = currentTime.format('HH:mm:ss') <= '07:59:59' ? currentTime.subtract(1, 'day').format('YYYY-MM-DD') : currentTime.format('YYYY-MM-DD');
        }else{
            this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
        }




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
        resetColumnHide()
        {
            this.challan_table_columns = [
                { key: 'item', title: 'Item', isVisible: true },
                { key: 'buyer_id', title: 'Buyer', isVisible: false },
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
        checkTransferQty(po){
            if(parseFloat(po.transfer_qty) > 0 && (parseFloat(po.transfer_qty) > parseFloat(po.wash_qty)))
            {
                $.notify(`Transfer qty can't be gerater then  ${po.wash_qty}`,'error');
                po.transfer_qty = po.wash_qty;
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
        get_challan_no() {
            this.transports = [];
            this.inputField.transport_name = null;
            this.inputField.tracking_id = null;
            if (this.inputField.unit) {
                if (this.inputField.challan_type == 0) {
                    this.inputField.order = [];
                }
                this.order = [];
                // this.inputField.challan_no =
                //     this.resultData.unit[
                //         this.inputField.unit
                //     ].hr_unit_short_name;
                // this.inputField.challan_no += this.resultData.challan_no;

                axios.post("/production/newchallan/get-new-challan-no", { 'unit_id': this.inputField.unit })
                    .then(res => {
                        // console.log(res.data.challan_no);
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

                axios.get(`/production/newchallan/getTransport/${this.inputField.unit}/${this.inputField.challan_date}`)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.transports = response.data.value;
                        }
                    });

            }
        },

        get_transport_sl() {
            this.transports_sl = [];
            this.inputField.tracking_id = null;
            if (this.inputField.transport_name) {
                axios
                    .get(
                        "/production/newchallan/getTransportSl/" +
                        this.inputField.unit +
                        "/" +
                        this.inputField.challan_date +
                        "/" +
                        this.inputField.transport_name
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.transports_sl = response.data.value;
                        }
                    });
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
        addOrder() {
            if(this.inputField.challan_type && [2,4,5,6].includes(parseInt(this.inputField.challan_type)))
            {
                if (this.inputField.unit == null) {
                    $.notify("Provide From Unit First!", "error");
                } else {
                    let data = {};
                    this.order = [];
                    if (this.search_po_no.length > 0 || this.search_clr.length > 0 || this.search_style_no.length > 0 || this.search_order_no.length > 0) {
                        this.orderLoader = true;
                        data = { params: { 'po_no': this.search_po_no,'order_code' : this.search_order_no,'stl_no' : this.search_style_no,'clr_name':this.search_clr,'challan_type':this.inputField.challan_type, 'challan_date': this.inputField.challan_date } }
                        axios.get(`/production/newchallan/wash-transfer-po-list/${this.inputField.unit}`, data)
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

                    this.dialog = true;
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
                    axios.get(`/production/newchallan/getPoOrder/${this.inputField.unit}/${this.inputField.buyer}`, data)
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.order = response.data.value;
                                this.inputField.order.map(odr => {
                                    this.order = this.order.map(o => {
                                        if (o.po_id == odr.po_id) {
                                            o.check = true;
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
        async save() {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if (this.inputField.unit == null) {
                flag = true;
                $.notify("Provide Unit First!", "error");
            } else if (!this.inputField.to_unit && parseInt(this.inputField.challan_type) === 1) {
                flag = true;
                $.notify("To unit is required!", "error");
            } else if (this.inputField.buyer == null && ![1,2,4,5,6].includes(parseInt(this.inputField.challan_type))) {
                flag = true;
                $.notify("Provide Buyer First!", "error");
            } else if (this.inputField.challan_type == null) {
                flag = true;
                $.notify("Provide Challan Type First!", "error");
            } else {
                if (this.inputField.challan_type == 1) {
                    this.inputField.tracking_id = null;
                }
                if([2,4,5,6].includes(parseInt(this.inputField.challan_type)))
                {
                    if(!this.inputField.to_unit && !this.inputField.destination)
                    {
                        flag = true;
                        $.notify("To unit or destination is required!", "error");
                    }
                }
                if(!flag)
                {
                    this.btnDisable = true;
                    this.btnLoader = true;
                    try {
                        await axios
                            .post("/production/newchallan/list", this.inputField)
                            .then((response) => {
                                this.btnDisable = false;
                                this.btnLoader = false;
                                $.notify(response.data.message, response.data.type);
                                if (response.data.type === "success") {
                                    this.$parent.getListData();
                                    this.$emit('hideModal');
                                    this.$parent.viewChallanModal(response.data.challan_id);
                                }

                            });
                    } catch (e) {
                        console.log(e);
                    }
                }

            }
        },
        changeChalanType() {
            this.inputField.order = [];
            if (
                this.inputField.challan_type == 1 &&
                this.cat_item.length == 0
            ) {
                axios
                    .get("/production/newchallan/getCatItem/")
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.cat_item = response.data.value;
                        } else {
                            this.cat_item = [];
                        }
                    });
                this.inputField.order.push({
                    item: null,
                    po_no: null,
                    buyer_id: null,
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
            }

            if([2,4,5].includes(parseInt(this.inputField.challan_type)))
            {
               this.inputField.unit = parseInt(this.$parent.attributes.user_unit_id);
               this.get_challan_no();
            }
            if(parseInt(this.inputField.challan_type) === 0)
            {
                const currentTime = moment().tz('Asia/Dhaka');
                this.inputField.challan_date = currentTime.format('HH:mm:ss') <= '07:59:59' ? currentTime.subtract(1, 'day').format('YYYY-MM-DD') : currentTime.format('YYYY-MM-DD');
            }else{
                this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
            }

        },
        addGeneralOrder() {
            this.inputField.order.push({
                item: null,
                po_no: null,
                buyer_id: null,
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
            let order_item = JSON.parse(JSON.stringify(orderItem));
            order_item.shift_qty = null;
            order_item.shift_uom_id = null;
            order_item.carton_qty = null;
            order_item.uom_id = null;
            order_item.invoice = null;
            order_item.remarks = null;
            order_item.po_delivery_country = null;
            this.inputField.order.splice(index + 1, 0, order_item);
            this.inputField.order = JSON.parse(JSON.stringify(this.inputField.order));
        },
        removeAll()
        {
            if(window.confirm('Are you sure to remove all?'))
            {
                this.inputField.order = [];
            }

        },
        checkQty(po,i)
        {
            if(parseInt(po.transfer_qty) > parseInt(po.wash_qty))
            {
                po.transfer_qty = po.wash_qty;
                $.notify(`Transfer qty can\'t be greater than transferable qty ${po.wash_qty}`,'error');
            }
        },
        checkRejectQty(po,i)
        {
            if(parseInt(po.reject_qty) > 0)
            {
                if((parseInt(po.transfer_qty||0) + parseInt(po.reject_qty||0)) > parseInt(po.wash_qty))
                {
                    po.reject_qty = null;
                    $.notify(`Transfer & Reject total qty can\'t be greater than transferable qty ${po.wash_qty}`,'error');
                }
            }
        },
        dateFormat(value)
        {
            return moment(value).format('DD-MMM-YYYY');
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
.sticky-top{
    z-index: 999 !important;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    /* display: flex;
    align-items: flex-start;
    justify-content: space-between; */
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
#poTable .sticky-head{
    position: sticky;
    top: 0;
    background:#089bab;
    color:white;
    z-index: 999;
}
.sticky-head2 {
    position:sticky;
    top: 42px;
    background: white;
}
</style>
