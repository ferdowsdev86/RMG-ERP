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
                    <div class="col-md-6 text-right d-flex justify-content-center">
                        <marquee behavior="scroll" direction="left" v-if="parseInt(inputField.challan_type) === 0">
                            <strong class="text-danger font-weight-bold">এক্সপোর্ট চালান এর তারিখ প্রতিদিন সকাল ৮ টা থেকে পরের দিন সকাল ৭.৫৯ টা পর্যন্ত একই তারিখ থাকবে।</strong>
                        </marquee>
                        <template v-if="parseInt(inputField.challan_type) === 3 && parseInt(inputField.material_type) === 1 && [1,2,3].includes(parseInt(inputField.to_unit))">
                            <div class="form-group has-float-label mb-0 mr-2">
                                <input type="text" id="total_roll" :value="totalRoll" style="width: 120px;"
                                    class="form-control text-center" readonly>
                                <label for="total_roll">Total Roll</label>
                            </div>
                            <div class="form-group has-float-label mb-0 mr-2">
                                <input type="text" id="total_roll" :value="totalRollQuantity" style="width:150px;"
                                    class="form-control text-center" readonly>
                                <label for="total_roll">Total Roll Qty</label>
                            </div>
                        </template>
                    </div>
                    <div class="col-md-4 text-right">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="$emit('hideModal')">
                            <i class="fa fa-times"></i> Close
                        </button>
                        
                        <button type="button" id="splTrackDone" class="btn btn-warning btn-sm text-white  mr-2"
                            @click="save(3)" :disabled="btnDisable" v-if="inputField.challan_type === 2 || (inputField.challan_type === 3 && [1,2].includes(parseInt(inputField.material_type))) && parseInt(inputField.to_unit) === 16 && inputField.os_unit_id">
                            <i class="fa fa-spinner fa-spin" v-if="btnLoader && btnType === 3"></i><i v-else class="fa fa-file"></i> Draft
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="save(1)" v-if="parseInt(inputField.challan_type) !== 4" :disabled="btnDisable">
                                <i class="fa fa-spinner fa-spin" v-if="btnLoader && btnType === 1"></i><i v-else class="fa fa-save"></i> Save
                            </button>
                        <button v-if="parseInt(inputField.challan_type) === 4" type="button" class="btn btn-primary btn-sm text-white" @click="createFinishingChallan()">Create Finishing Challan</button>
                        <template v-if="parseInt(inputField.challan_type) === 3 && parseInt(inputField.material_type) === 1 && [1,2,3].includes(parseInt(inputField.to_unit)) && inputField.req_type !== 'os'">
                            <button v-if="this.hasPermission('Transfer Inventory With Existing Data')" type="button" id="splTrackDone" class="btn btn-success btn-sm text-white ml-2" :disabled="btnDisableTransfer"
                                @click="save(2)">
                                <i class="fa fa-spinner fa-spin" v-if="btnLoaderTransfer"></i><i class="fa fa-check-circle" v-else></i> Transfer With Current Data
                            </button>
                        </template>

                    </div>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <form id="sampleModal">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <v-select id="challan_type" class="select-data has-required"
                                            @input="changeChalanType" v-model="inputField.challan_type" :options="inputField.req_type === 'os' ? [
                                                 {
                                                    value: 1,
                                                    label: 'General/Get Pass',
                                                },
                                                {
                                                    value: 3,
                                                    label: 'RM/Garments',
                                                }
                                            ] : [
                                                {
                                                    value: 0,
                                                    label: 'Export',
                                                },
                                                {
                                                    value: 1,
                                                    label: 'General/Get Pass',
                                                },
                                                {
                                                    value: 2,
                                                    label: [8,17].includes(parseInt($parent.attributes.user_unit_id)) ? 'Wash Plant' : 'Wash Factory',
                                                },
                                                {
                                                    value: 3,
                                                    label: 'RM/Garments',
                                                },
                                                {
                                                    value: 4,
                                                    label: 'Finish',
                                                }
                                            ]" label="label" :reduce="(label) => label.value"
                                            placeholder="Select Challan Type..."></v-select>
                                        <label for="challan_type">Challan Type</label>
                                    </div>
                                </div>
                               
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 3">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="category" class="select-data" v-model="inputField.rm_garment" @input="gslChallanDate"
                                            :options="rm_garments" label="label" :reduce="(item) => item.value"
                                            placeholder="Select Category..."></v-select>
                                        <label for="category">Category</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.rm_garment && parseInt(inputField.rm_garment) === 1">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="item" class="select-data" v-model="inputField.material_type"  @input="gslChallanDate"
                                            :options="material_types" label="label" :reduce="(item) => item.value"
                                            placeholder="Select Item..."></v-select>
                                        <label for="item">Item</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1">
                                    <div v-if="this.$parent.attributes.req_type == 'os'" class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.os_unit_id"
                                            :options="Object.values($parent.attributes.os_units)" label="name"
                                            @input="get_challan_no()" :reduce="(unit) => unit.id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="unit">{{ inputField.challan_type && [1,2,3].includes(parseInt(inputField.challan_type)) ? 'From Unit' : 'Unit' }}</label>
                                    </div>
                                    <div v-else class="form-group mb-0 has-required has-float-label">
                                        <v-select id="unit" class="select-data" v-model="inputField.unit"
                                            :options="Object.values($parent.attributes.unit)" label="hr_unit_short_name"
                                            @input="get_challan_no();getFinishLines();" :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="unit">{{ inputField.challan_type && [1,2,3].includes(parseInt(inputField.challan_type)) ? 'From Unit' : 'Unit' }}</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && [1,2,3].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label" :class="[1,2,3].includes(parseInt(inputField.challan_type)) ? 'has-required' : ''">
                                        <v-select id="to_unit" class="select-data" v-model="inputField.to_unit" @input="checkSameUnit();gslChallanDate();"
                                            :options="toUnits" label="hr_unit_short_name"
                                             :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="to_unit">To Unit</label>
                                    </div>
                                </div>
                                 <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 2">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="wash_type" class="select-data" v-model="inputField.wash_type" @input="inputField.order = []"
                                            :options="![8,17].includes(inputField.unit) ?  wash_types.filter(wt => parseInt(wt.value) !== 5) : wash_types.filter(wt => parseInt(wt.value) !== 4)" label="label" :reduce="(wash) => wash.value"
                                            placeholder="Select Wash Type..."></v-select>
                                        <label for="wash_type">Wash Type</label>
                                    </div>
                                </div>
                                 <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 2 && [4,5].includes(Number(inputField.wash_type))">
                                    <div class="form-group mb-0 has-required has-float-label">
                                        <v-select id="wash_type" class="select-data" v-model="inputField.wash_return_type"
                                            :options="wash_return_types" label="label" :reduce="(wash) => wash.value"
                                            placeholder="Select Return Type..."></v-select>
                                        <label for="return_type">Return Type</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-4 px-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 3 && inputField.to_unit && parseInt(inputField.to_unit) !== 16 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && !inputField.os_unit_id">
                                    <div class="form-group has-required has-float-label mb-0" >
                                        <v-select v-model="inputField.gi_ids" :filterable="false" @input="getChallanRollList" :options="challans" label="challan_no"
                                            :reduce="challan=>challan.id" @search="onSearch" id="challan_no" placeholder="Type to search challan ..." multiple>
                                        <template slot="no-options">
                                        Type to search challan ...
                                        </template>
                                        </v-select>
                                        <label for="challan_no" >Challan</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="inputField.challan_type && parseInt(inputField.challan_type) === 3 && inputField.to_unit && parseInt(inputField.to_unit) === 16">
                                    <div class="form-group mb-0 has-float-label has-required">
                                        <v-select id="os_unit_id" class="select-data" v-model="inputField.os_unit_id"
                                            :options="Object.values($parent.attributes.os_units)" label="name"
                                             :reduce="(unit) => unit.id" @input="gslChallanDate()"
                                            placeholder="Select Unit..."></v-select>
                                        <label for="os_unit_id">GSL Unit</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,3,4].includes(parseInt(inputField.challan_type))">
                                    <div class="form-group mb-0 has-float-label">
                                        <input id="destination" class="form-control" v-model="inputField.destination"
                                            placeholder="Enter Destination..."  autocomplete="off" />
                                        <label for="destination">Destination</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-1" v-if="parseInt(inputField.challan_type) >= 0 && ![1,2,3,4].includes(parseInt(inputField.challan_type))">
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
                                            placeholder="Select Buyer..."></v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div v-if="inputField.challan_type == 3 && inputField.rm_garment == 1 && inputField.material_type == 2 && inputField.to_unit == 16" class="col-md-2 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select id="challan_source" class="select-data" v-model="inputField.challan_source"
                                            :options="[{ value: 1, label: 'Store Challan' }, { value: 2, label: 'Purchase Challan' }]" label="label" :reduce="(buyer) => buyer.value"
                                            placeholder="Select a Source"></v-select>
                                        <label for="challan_source">Challan Source</label>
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
                                        <input :type="parseInt(inputField.challan_type) === 0 || (parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && (inputField.os_unit_id || ([1,2,3].includes(Number(inputField.unit)) && [1,2,3].includes(Number(inputField.to_unit))))) ? 'text' : 'date'" v-model="inputField.challan_date"
                                            class="form-control text-right" id="challan_date" autocomplete="off" :readonly="parseInt(inputField.challan_type) === 0 || (parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && (inputField.os_unit_id || ([1,2,3].includes(Number(inputField.unit)) && [1,2,3].includes(Number(inputField.to_unit))))) ? true : false"
                                             />
                                        <label for="challan_date">Challan Date</label>
                                    </div>
                                </div>

                                <template v-if="inputField.challan_type != 4">

                                    <div class="col-md-2 pb-1">
                                        <div class="form-group mb-0 has-float-label">
                                            <input type="text" id="transport_name" v-model="inputField.transport_name"
                                                class="form-control" autocomplete="off" placeholder="Enter Transport Name" />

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
                                        <div class="form-group mb-0 has-float-label has-required">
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
                                    <div class="col-md-2 pb-1" v-if="inputField.challan_type !== 2">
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
                                </template>

                                <div class="col-md-4 pb-1">
                                    <div class="form-group mb-0 has-float-label">
                                        
                                        <v-select v-if="this.$parent.attributes.req_type == 'os'"
                                            id="remarks" 
                                            v-model="inputField.remarks" 
                                            :options="remarks_types" 
                                            placeholder="Select Remarks...">
                                        </v-select>

                                        <textarea v-else id="remarks" v-model="inputField.remarks"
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

                            <template v-if="inputField.challan_type == 4">
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-primary btn-sm" @click="selectPO" style="color: white">
                                            <i class="las la-plus-circle"></i> Select PO
                                        </a>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="px-3 w-100 table-responsive"
                                        style="max-height: calc(100vh - 345px);">
                                        <table class="table table-sm table-bordered table-hover">
                                            <thead>
                                                <tr class="sticky-top">
                                                <th class="bg-primary">Serial</th>
                                                <th class="bg-primary">Style</th>
                                                <th class="bg-primary">Order</th>
                                                <th class="bg-primary" style="width: 95px">PO</th>
                                                <th class="bg-primary">Color</th>
                                                <th class="bg-primary">Po Qty</th>
                                                <th class="bg-primary" style="width: 82px">Size</th>
                                                <th class="bg-primary">Size Qty.</th>
                                                <th class="bg-primary" style="width: 62px">Line</th>
                                                <th class="bg-primary">Production Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Loop through only CHECKED POs -->
                                                <template v-for="(po, groupIndex) in checkedPOs">
                                                <tr v-for="(sizeData, sizeName) in po.sizes" :key="`${groupIndex}_${sizeName}`">

                                                    <td class="text-center align-middle">
                                                    {{ groupIndex + 1 }}
                                                    </td>

                                                    <td class="align-middle text-center font-weight-bold bg-light">
                                                    {{ po.stl_no }}
                                                    </td>

                                                    <td>
                                                    {{ po.order_code }}
                                                    </td>

                                                    <td class="text-center">
                                                    {{ po.po_no }}
                                                    </td>

                                                    <td>
                                                    {{ po.clr_name }}<br>
                                                    <small class="text-muted">{{ po.clr_addt_name || '' }}</small>
                                                    </td>

                                                    <td class="text-center font-weight-bold text-primary">
                                                    {{ po.po_qty }}
                                                    </td>

                                                    <td class="text-center font-weight-bold">{{ sizeData.mr_product_pallete_name }}</td>
                                                    <td class="text-center">{{ sizeData.qty }}</td>

                                                    <!-- Line Selection - NOW WORKS -->
                                                    <td>
                                                    <v-select
                                                        v-model="sizeData.line_id"
                                                        :options="finishingLines"
                                                        label="label"
                                                        :reduce="item => item.value"
                                                        placeholder="Line"
                                                        class="small-select">
                                                    </v-select>
                                                    </td>

                                                    <!-- Production Qty - NOW WORKS -->
                                                    <td>
                                                    <input
                                                        type="number"
                                                        class="form-control form-control-sm text-center"
                                                        v-model.number="sizeData.prod_qty"
                                                        :max="sizeData.qty"
                                                        min="1"
                                                        placeholder="Qty">
                                                    </td>
                                                </tr>
                                                </template>

                                                <tr v-if="checkedPOs.length === 0">
                                                <td colspan="10" class="text-center text-muted py-4">
                                                    No PO selected yet. Please check POs from the search table above.
                                                </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>

                            <template v-if="inputField.challan_type == 0">
                                <div class="row">
                                    <div class="col-md-12 text-right">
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
                                                <tr class="sticky-top">
                                                    <th class="bg-primary" scope="col">Po NO</th>
                                                    <th class="bg-primary" scope="col">Order Code</th>
                                                    <th class="bg-primary" scope="col" style="width: 95px">Style No</th>
                                                    <th class="bg-primary" scope="col">Description</th>
                                                    <th class="bg-primary" scope="col">Color</th>
                                                    <th class="bg-primary" scope="col">Po Qty</th>
                                                    <th class="bg-primary" scope="col">Country</th>
                                                    <th class="bg-primary" scope="col" style="width: 82px">Ship Qty</th>
                                                    <th class="bg-primary" scope="col">UOM</th>
                                                    <th class="bg-primary" scope="col" style="width: 62px">PKG Qty</th>
                                                    <th class="bg-primary" scope="col">UOM</th>
                                                    <th class="bg-primary" scope="col" style="width: 110px">Invoice No</th>
                                                    <th class="bg-primary" scope="col" style="width: 110px">Invoice Qty</th>
                                                    <th class="bg-primary" scope="col" style="width: 110px">Remarks</th>
                                                    <th class="bg-primary" scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="15" class="text-center text-danger font-weight-bold" v-if="inputField.order.length == 0">No Data Selected</td>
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
                            <template v-else-if="inputField.challan_type == 1">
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
                                                    @click="resetColumnHide()">Clear
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-3 w-100 table-responsive" style="height: calc(100vh - 345px); z-index: 0">
                                        <table class="table table-sm table-bordered table-hover" style="display: table">
                                            <thead>
                                                <tr class="sticky-top" style="background: aliceblue;">
                                                    <template v-for="(column,i) in challan_table_columns">
                                                        <th scope="col" :key="i" v-if="column.isVisible" class="text-center bg-primary">{{ column.title }}</th>
                                                    </template>
                                                    <th style="text-align: center;width: 50px;" class="bg-primary">
                                                        <i class="fa fa-trash"></i>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="( order_item, index) in inputField.order" :key="index">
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
                                                            <v-select style="width: 120px" class="select-data"
                                                                v-model="order_item.brand"
                                                                :options="Object.values($parent.attributes.brand).filter((brand) => Number(brand.b_id) === Number(order_item.buyer_id))"
                                                                label="br_name"
                                                                :reduce="(brand) => brand.br_id"
                                                                placeholder="Select Brand..." :disabled="!order_item.buyer_id">
                                                            </v-select>

                                                        </td>

                                                        <td class="p-1" v-if="column.key === 'stl_no' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`stl_no_${index}_${i}`" v-model="order_item.stl_no
                                                                " class="form-control " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'order_code' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`order_code_${index}_${i}`" v-model="order_item.order_code
                                                                " class="form-control " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'po_no' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`po_no_${index}_${i}`" v-model="order_item.po_no
                                                                " class="form-control " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'stl_description' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`stl_description_${index}_${i}`" class=" remarks form-control" v-model="order_item.stl_description" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'clr_name' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" :id="`clr_name_${index}_${i}`" v-model="order_item.clr_name
                                                                " class="form-control " autocomplete="off" />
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
                                                                " class="form-control " autocomplete="off" />
                                                        </td>
                                                        <td class="p-1" v-if="column.key === 'rmks' && column.isVisible" :key="index+'_'+i">
                                                            <input type="text" class=" remarks form-control" v-model="order_item.rmks" />
                                                        </td>
                                                    </template>
                                                    <td class="p-1 text-center">
                                                        <button type="button" class="btn btn-xs btn-danger btn-danger"
                                                            @click="removeGeneralOrder(index)">
                                                            <i class="fa fa-trash text-white"></i>
                                                        </button>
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
                            <template v-else-if="parseInt(inputField.challan_type) === 2">
                                <div class="col-md-12 text-right p-0 mb-4">
                                    <a class="btn btn-primary btn-sm" @click="addOrder" style="color: white" :disabled="inputField.unit && inputField.to_unit && inputField.wash_type ? false : true">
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
                                                        <th class="bg-primary sticky-head text-center">{{Number(inputField.unit) === 2 || Number(inputField.to_unit) === 2 ? 'Sewing Qty' : 'Cutting Qty'}}</th>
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
                                                        <td class="text-center table-success">{{ Number(inputField.unit) === 2 || Number(inputField.to_unit) === 2 ? po.sewing_qty : po.cutting_qty}}</td>
                                                        <td class="text-center">
                                                            <input type="number" class="form-control text-center" v-model.trim="po.transfer_qty" @input="onTransferQtyInput(po)" :id="`transfer_qty_${po.po_id}`">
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
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                            <!--START :: GSL GARMENTS CHALLAN-->
                            <template v-else-if="parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 2">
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
                                                    <th class="bg-primary sticky-head text-center">PO No.</th>
                                                    <!-- <th class="bg-primary sticky-head text-center">Country</th> -->
                                                    <th class="bg-primary sticky-head text-center">Color</th>
                                                    <th class="bg-primary sticky-head text-center">PO Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Sewing Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Challan Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Balance</th>
                                                    <th class="bg-primary sticky-head text-center">Transfer Qty</th>
                                                    <th class="bg-primary sticky-head text-center" v-if="[8,17].includes(inputField.unit)">Reject Qty</th>
                                                    <th class="bg-primary sticky-head text-center">Remarks</th>
                                                    <th class="bg-primary sticky-head text-center"><button type="button" class="btn btn-xs btn-danger" @click="removeAll"><i class="fa fa-trash"></i></button></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="inputField.order.length > 0">
                                                    <tr>
                                                        <td class="sticky-head2 text-right" colspan="10"><b>Total</b></td>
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
                                                        <!-- <td class="text-center">{{po.cnt_name}}</td> -->
                                                        <td class="text-center">{{po.clr_name}}</td>
                                                        <td class="text-center">{{ Number(po.po_qty) }}</td>
                                                        <td class="text-center">{{ Number(po.sewing_qty) }}</td>
                                                        <td class="text-center">{{ Number(po.challan_qty) }}</td>
                                                        <td class="text-center">{{ Number(po.balance) }}</td>
                                                        <td class="text-center">
                                                            <input type="text" class="form-control text-center" v-model="po.transfer_qty" :id="`wash_qty_${po.po_id}`" @input="transfer_qty_ck(po)" >
                                                        </td>
                                                        <td class="text-center" v-if="[8,17].includes(inputField.unit)">
                                                            <input type="text" class="form-control text-center" v-model="po.reject_qty" :id="`wash_qty_${po.po_id}`">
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
                             <!--END :: GSL GARMENTS CHALLAN-->

                              <!--START :: GSL FABRIC CHALLAN-->
                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && parseInt(inputField.to_unit) === 16)">
                                 <div class="col-md-12 px-0 text-right">
                                    <button type="button" class="btn btn-sm btn-outline-success" @click="rollModal()"><i class="fa fa-plus-circle"></i>Add Roll</button>
                                </div>
                                <div class="px-0 w-100 table-responsive"
                                    style="max-height: calc(100vh - 220px); z-index: 0">
                                    <table class="table table-sm table-bordered fabric-table">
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
                                                <th class="bg-primary sticky-head text-center">Qty (Mtr)</th>
                                                <th class="bg-primary sticky-head text-center" style="    overflow: visible !important;">Transfer Qty (Yds)</th>
                                                <th class="bg-primary sticky-head text-center">Shade</th>
                                                <th class="bg-primary sticky-head text-center">Pattern</th>
                                            </tr>
                                             <tr class="sticky-total">
                                                    <td class="sticky-foot text-right" colspan="12"><b>Total</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ (inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.actual_qty||0),0)).toFixed(2) }}</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ (inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.inv_mtr||0),0)).toFixed(2) }}</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ (inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.transfer_qty||0),0)).toFixed(2) }}</b></td>
                                                    <td class="sticky-foot" colspan="2"></td>
                                                </tr>
                                        </thead>
                                        <tbody>

                                            <template v-if="inputField.rolls.length > 0">
                                                <tr v-for="(roll,i) in inputField.rolls" :key="i">
                                                    <td class="text-center"><button type="button" class="btn btn-xs btn-danger"  @click="removeRoll(i)"><i class="fa fa-trash"></i></button></td>
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ roll.challan_no }}</td>
                                                    <td class="text-center">{{ roll.roll_no+(roll.ref_roll_no ? `(${roll.ref_roll_no})` : '') }}</td>
                                                    <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                    <td class="text-center">{{ roll.os_order_code }}</td>
                                                    <td class="text-center">{{ roll.style }}</td>
                                                    <td class="text-center">{{ roll.order_code }}</td>
                                                    <td class="text-center">{{ roll.stl_no }}</td>
                                                    <td class="text-center">{{ roll.clr_name }}</td>
                                                    <td class="text-center">{{ roll.art_name }}</td>
                                                    <td class="text-center">{{ roll.package }}</td>
                                                    <td class="text-center">{{ roll.actual_qty }}</td>
                                                    <td class="text-center">{{ roll.inv_mtr }}</td>
                                                    <td class="text-center" :class="Number(roll.transfer_qty) > 0 ? 'table-success' : 'table-danger'">
                                                        <input type="number" min="0" class="form-control form-control-sm text-center bg-white" v-model.trim="roll.transfer_qty" @input="checkQtyCrossed(roll)" :max="roll.actual_qty"
                                                         :id="`fab_transfer_qty_${i}`" :ref="`fab_transfer_qty_${i}`"
                                                         @keydown.enter.prevent="focusNext('fab_transfer_qty',i)"
                                                            @keydown.up.prevent="focusPrev('fab_transfer_qty', i)"
                                                            @keydown.down.prevent="focusNext('fab_transfer_qty', i)" />
                                                    </td>
                                                    <td class="text-center">{{ roll.shade }}</td>
                                                    <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                </tr>
                                               
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="16" class="text-center text-danger font-weight-bold">No Data Available</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                             <!--END :: GSL FABRIC CHALLAN-->

                              <!--START :: INTERNAL FABRIC CHALLAN-->
                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && parseInt(inputField.to_unit) !== 16 && !inputField.os_unit_id)">
                                <table class="table table-sm table-bordered table-hover mt-2">
                                    <thead>
                                        <tr class="sticky-top" style="background: aliceblue;">
                                            <th class="bg-primary sticky-head text-center">Check</th>
                                            <th class="bg-primary sticky-head text-center">Sl</th>
                                            <th class="bg-primary sticky-head text-center">Roll No.</th>
                                            <th class="bg-primary sticky-head text-center">Supplier Roll No.</th>
                                            <th class="bg-primary sticky-head text-center">Order</th>
                                            <th class="bg-primary sticky-head text-center">Style</th>
                                            <th class="bg-primary sticky-head text-center">PO No.</th>
                                            <th class="bg-primary sticky-head text-center">Supplier Color</th>
                                            <th class="bg-primary sticky-head text-center">Color</th>
                                            <th class="bg-primary sticky-head text-center">Qty (Yds)</th>
                                            <th class="bg-primary sticky-head text-center">Transferable (Yds)</th>
                                            <th class="bg-primary sticky-head text-center">Transfering (Yds)</th>
                                            <th class="bg-primary sticky-head text-center">Four Point</th>
                                            <th class="bg-primary sticky-head text-center">Fabric Inspection</th>
                                            <th class="bg-primary sticky-head text-center">BIN</th>
                                        </tr>
                                        <tr>
                                            <td class="sticky-head2 text-center"><input type="checkbox" :checked="check_all" @change="checkAllRolls" /></td>
                                            <td class="sticky-head2"></td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="roll_no"
                                                   v-model="search_params.roll_no" autocomplete="off" />
                                            </td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="sup_roll_no"
                                                   v-model="search_params.sup_roll_no" autocomplete="off" />
                                            </td>
                                            <td class="sticky-head2">
                                                <!-- <input type="text" class="form-control bg-white" style="width:120px;" id="order_code"
                                                   v-model="search_params.order_code" autocomplete="off" /> -->
                                                <v-select v-model="search_params.order_code" :filterable="false" :options="orderList" label="label"
                                                    :reduce="color=>color.value" id="order_code" placeholder="Select orders">
                                                    <template slot="no-options">
                                                    Select Orders
                                                    </template>
                                                </v-select>
                                            </td>
                                            <td class="sticky-head2">
                                                <!-- <input type="text" class="form-control bg-white" style="width:120px;" id="stl_no"
                                                   v-model="search_params.stl_no" autocomplete="off" /> -->
                                                <v-select v-model="search_params.stl_no" :filterable="false" :options="styleList" label="label"
                                                    :reduce="color=>color.value" id="style_no" placeholder="Select style">
                                                    <template slot="no-options">
                                                    Select Style
                                                    </template>
                                                </v-select>
                                            </td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="po_no"
                                                   v-model="search_params.po_no" autocomplete="off" />
                                            </td>
                                            <!-- <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="clr_name"
                                                   v-model="search_params.clr_name" autocomplete="off" />
                                            </td> -->
                                            <td class="sticky-head2">
                                                <!-- <input type="text" class="form-control bg-white" style="width:120px;" id="clr_name"
                                                   v-model="search_params.clr_name" autocomplete="off" /> -->
                                                <v-select v-model="search_params.clr_name" :filterable="false" :options="colors" label="label"
                                                    :reduce="color=>color.value" id="color_name" placeholder="Select color ...">
                                                    <template slot="no-options">
                                                    Select Color
                                                    </template>
                                                </v-select>
                                                <!-- <label for="challan_no" >Challan</label> -->
                                            </td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:100%;" id="after_clr_group_name"
                                                   v-model="search_params.after_clr_group_name" autocomplete="off" />
                                            </td>
                                            <td class="sticky-head2" colspan="4"></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="rollLoader">
                                            <tr><td colspan="13" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="rollListData.length > 0">
                                                <template v-for="(rollList,i) in rollListData">
                                                    <tr v-for="(roll,j) in rollList" :key="i+'_'+j" :style="`background:${roll.checked ? '#c6e7c6' : ''}`">
                                                        <td class="text-center">
                                                            <template v-if="roll.transferable_qty != 0">
                                                                <input type="checkbox" :id="`bci_id_${roll.id}`" :name="`roll_id_${roll.id}`" v-model="roll.checked" @change="selectRoll()" :checked="roll.checked" />
                                                            </template>
                                                        </td>
                                                        <td class="text-center">{{ roll.serial }}</td>
                                                        <td class="text-center">{{ roll.roll_no }}</td>
                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                        <td class="text-center">{{ roll.order_code ?? roll.gi_order_code }}</td>
                                                        <td class="text-center">{{ roll.stl_no }}</td>
                                                        <td class="text-center">{{ roll.po_no }}</td>
                                                        <td class="text-center">{{ roll.clr_name }}</td>
                                                        <td class="text-center">{{ roll.after_clr_group_name }}</td>
                                                        <td class="text-center">{{ roll.inv_yds }}</td>
                                                        <td class="text-center">{{ roll.transferable_qty }}</td>
                                                        <td class="text-center">
                                                            <input v-if="roll.checked" class="form-control" style="    border: 1px solid #efefef; background: beige;" type="number" v-model="roll.transfering_qty" :id="`transfering_qty_${i}_${j}`" />
                                                            <template v-else>{{ roll.transfering_qty }}</template>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(roll.fp_status) === 1 ? 'bg-success' : 'bg-danger'">{{ parseInt(roll.fp_status) === 1 ? 'Yes' : 'No' }}</td>
                                                        <td class="text-center" :class="parseInt(roll.wash_shrinkage_status) === 1 ? 'bg-success' : 'bg-danger'">{{ parseInt(roll.wash_shrinkage_status) === 1 ? 'Yes' : 'No' }}</td>
                                                        <td class="text-center" :class="roll.bin_id ? 'bg-success' : 'bg-danger'">{{ roll.bin_id ? 'Yes' : 'No' }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else><tr><td colspan="13" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>
                                        </template>
                                    </tbody>
                                </table>
                            </template>
                             <!--END :: INTERNAL FABRIC CHALLAN-->

                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2) && parseInt(inputField.challan_source) === 1">
                                 <!--START :: GSL ACCESSORIES RECEIVE CHALLAN-->
                                <template v-if="$parent.attributes.req_type == 'os'">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group has-float-label">
                                                <label>Receive Type</label>
                                                <div class="custom-input-div">
                                                    <input type="radio" class="mr-2" v-model="inputField.outside_receive_type" :value="1" /> Challan Wise Receive
                                                    <input type="radio" class="ml-3 mr-2" v-model="inputField.outside_receive_type" :value="2" /> Custom Receive
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <template v-if="parseInt(inputField.outside_receive_type) === 1">
                                            <div class="col-md-2">
                                                <div class="form-group mb-0 has-float-label">
                                                    <v-select v-model="challan_id" :filterable="true"
                                                        :options="challan_list" label="challan_no" :reduce="(challan) =>challan.id"
                                                        id="challan_id" @search="onChallanSearch" @input="getChallanInformation()"
                                                        placeholder="Search Challan No.">
            
                                                    </v-select>
                                                    <label for="order_id">Challan No.</label>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-else>
                                            <div class="col-md-2">
                                                <div class="form-group mb-0 has-float-label">
                                                    <v-select v-model="buyer_id" :options="Object.values($parent.attributes.buyer)" label="label" :reduce="b=>b.value" id="search_buyer"></v-select>
                                                    <label>Buyer</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group mb-0 has-float-label">
                                                    <v-select v-model="order_id" :filterable="true"
                                                        :options="Object.values(stock_order_list)" label="order_code" :reduce="(o) =>o.order_id"
                                                        id="stock_order_id" @search="onStockOrderSearch" @input="getStockOrderData()"
                                                        placeholder="Search Order No.">
        
                                                    </v-select>
                                                    <label for="order_id">Order No.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-5 text-right">
                                                <div class="btn-group column-hide-show bg-white" role="group">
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
                                                                        v-for="(column, column_index) in accessories_columns"
                                                                        :key="column_index"
                                                                        style="padding-bottom: 0px; padding-top: 3px">

                                                                    <h6>{{ column.value }}</h6>

                                                                    <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                                        <input type="checkbox"
                                                                            class="custom-control-input bg-primary float-right"
                                                                            :id="`${column.key+'_'+column_index}`"
                                                                            v-model="column.visible">
                                                                        <label class="custom-control-label" style="min-width: 0px;" :for="`${column.key+'_'+column_index}`"></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="dropdown-item">
                                                            <button class="btn btn-sm btn-default float-right" type="button"
                                                                @click="resetAccColumnHide()">Clear
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                     <div class="px-0 w-100" :style="{overflow: inputField.custom_data === 2 ? 'scroll' : 'visible'}">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr class="text-center bg-primary text-white">
                                                    <th><i class="fa fa-trash text-white"></i></th>
                                                    <th>Sl</th>
                                                    <th v-if="parseInt(inputField.outside_receive_type) === 1">Buyer</th>
                                                    <th v-if="parseInt(inputField.outside_receive_type) === 1">Challan No</th>
                                                    <th>Item</th>
                                                    <th>GSL Style</th>
                                                    <th>GSL Order No</th>
                                                    <th>Style</th>
                                                    <th>Order No.</th>
                                                    <template v-if="accessories_columns.length > 0">
                                                        <th v-for="(column,l) in accessories_columns" :key="l" v-show="column.visible">{{ column.value }}</th>
                                                    </template>
                                                    <th>UOM</th>
                                                    <th  v-if="parseInt(inputField.outside_receive_type) === 1">Received Qty</th>
                                                    <th>Transfer Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="table_loader">
                                                    <tr><td class="text-center" :colspan="(accessories_columns.length+9)+(parseInt(inputField.outside_receive_type) === 1 ? 2 : 0)"><i class="fa fa-spinner fa-spin"></i></td></tr>
                                                </template>
                                                <template v-else>
                                                    <template v-if="inputField.accessories.length">
                                                        <tr v-for="(acc,i) in inputField.accessories" :key="i">
                                                            <td><button type="button" class="btn btn-sm btn-danger" @click="inputField.accessories.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" v-if="parseInt(inputField.outside_receive_type) === 1">{{ acc.b_name }}</td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" v-if="parseInt(inputField.outside_receive_type) === 1">{{ acc.challan_no }}</td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">
                                                                <input type="text" v-model="acc.item_name" style="min-width:100px;" class="form-control" :id="`item_name_${i}`" />
                                                            </td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                                <input type="text" v-model="acc.style" style="min-width:100px;" class="form-control" :id="`style_${i}`" />
                                                            </td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                                <input type="text" v-model="acc.os_order_code" style="min-width:100px;" class="form-control" :id="`os_order_code_${i}`" />
                                                            </td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                                <input type="text" v-model="acc.stl_no" style="min-width:100px;" :readonly="parseInt(inputField.outside_receive_type) === 1 ? true : false" class="form-control" :id="`stl_no_${i}`" />
                                                            </td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                                <input type="text" v-model="acc.order_code" style="min-width:100px;" :readonly="parseInt(inputField.outside_receive_type) === 1 ? true : false" class="form-control" :id="`order_code_${i}`" />
                                                            </td>
                                                            <template v-if="accessories_columns.length > 0">
                                                                <template v-if="parseInt(inputField.outside_receive_type) === 1">
                                                                    <td v-for="(column,l) in accessories_columns" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" :key="`${column.key}_${i}_${l}`" v-show="column.visible" :title="acc[column.key]">{{ acc[column.key] }}</td>
                                                                </template>
                                                                <template v-else>
                                                                    <td v-for="(column,l) in accessories_columns" :key="`${i}_${l}`"  v-show="column.visible">
                                                                        <input type="text" v-model="acc[column.key]" class="form-control" style="min-width:100px;" :id="`${column.key}_${i}_${l}`" >
                                                                    </td>
                                                                </template>
                                                            </template>
                                                            <td  class="text-center" v-if="parseInt(inputField.outside_receive_type) === 1">{{ acc.uom_id ? $parent.attributes.uom[acc.uom_id]?.label : '' }}</td>
                                                            <td  class="text-center" v-else>
                                                                <v-select v-model="acc.uom_id" :options="Object.values($parent.attributes.uom)" label="label" :reduce="(u => u.value)"></v-select>
                                                            </td>
                                                            <td class="text-center"  v-if="parseInt(inputField.outside_receive_type) === 1">{{acc.sent_qty}}</td>
                                                            <td>
                                                                <input type="number" v-model.number="acc.transfer_qty" min="1" style="min-width:100px;" :id="`acc_${i}`" class="form-control text-center" />
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                    <button v-if="parseInt(inputField.outside_receive_type) === 2" type="button" class="btn btn-sm btn-outline-success" @click="addMoreAccessories()"><i class="fa fa-plus-circle"></i></button>
                                    
                                </template>
                                 <!--END :: GSL ACCESSORIES RECEIVE CHALLAN-->

                                  <!--START :: GSL ACCESSORIES TRANSFER CHALLAN-->
                                <template v-else>
                                    <div class="row mb-2">
                                        <div class="col-md-6 d-flex justify-content-between">
                                            <div class="form-group has-float-label" v-if="inputField.custom_data === 1" style="width:300px;">
                                                <v-select v-model="buyer_id" :options="Object.values($parent.attributes.buyer)" label="label" :reduce="b => b.value"></v-select>
                                                <label>Buyer</label>
                                            </div>
                                            <div class="form-group mb-0 has-float-label"  v-if="inputField.custom_data === 1"  style="width:300px;">
                                                <v-select v-model="order_id" :filterable="true"
                                                    :options="Object.values(buyer_order_list)" label="order_code" :reduce="(o) =>o.order_id"
                                                    id="buyer_order_id" @search="onBuyerOrderSearch" 
                                                    placeholder="Search Order No.">
                                                </v-select>
                                                <label for="order_id">Order No.</label>
                                            </div>
                                        </div>
                                        <div  class="col-md-6 text-right">
                                            <div class="btn-group column-hide-show bg-white" role="group" v-if="inputField.custom_data === 1">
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
                                                                    v-for="(column, column_index) in accessories_columns"
                                                                    :key="column_index"
                                                                    style="padding-bottom: 0px; padding-top: 3px">

                                                                <h6>{{ column.value }}</h6>

                                                                <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input bg-primary float-right"
                                                                        :id="`${column.key+'_'+column_index}`"
                                                                        v-model="column.visible">
                                                                    <label class="custom-control-label" style="min-width: 0px;" :for="`${column.key+'_'+column_index}`"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="dropdown-item">
                                                        <button class="btn btn-sm btn-default float-right" type="button"
                                                            @click="resetAccColumnHide()">Clear
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <button type="button" class="btn btn-sm mx-3" :class="inputField.custom_data === 2 ? 'btn-danger' : 'btn-success'" @click="toggleAccType()"><i class="fa" :class="inputField.custom_data === 2 ? 'fa-toggle-off' : 'fa-toggle-on'"></i> Custom Item</button> -->
                                            <button type="button" class="btn btn-sm btn-outline-success" @click="accessoriesModal()"><i class="fa fa-plus-circle"></i> Add Item</button>
                                        </div>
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
                                    <button v-if="inputField.custom_data === 1" type="button" class="btn btn-sm btn-outline-success" @click="addMoreAccessories()"><i class="fa fa-plus-circle"></i></button>
                                </template>
                                <!--END :: GSL ACCESSORIES TRANSFER CHALLAN-->
                            </template>
                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2) && parseInt(inputField.challan_source) === 2">
                                lorem {{ parseInt(inputField.challan_source) }}
                                  <!--START :: GSL ACCESSORIES TRANSFER CHALLAN-->
                            
                                <div class="row mb-2">
                                    <div  class="col-md-12 text-right">
                                        <button type="button" class="btn btn-sm btn-outline-success" @click="accessoriesModal()"><i class="fa fa-plus-circle"></i> Add Item</button>
                                    </div>
                                </div>
                                <div class="px-0 w-100" :style="{overflow: inputField.custom_data === 2 ? 'scroll' : 'visible'}">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="text-center bg-primary text-white">
                                                <th><i class="fa fa-trash text-white"></i></th>
                                                <th>Sl</th>
                                                <th>Challan No</th>
                                                <th>Item</th>
                                                <th v-if="parseInt(inputField.to_unit) === 16">GSL Style</th>
                                                <th v-if="parseInt(inputField.to_unit) === 16">GSL Order No</th>
                                                <th>Style</th>
                                                <th>Order No.</th>
                                                <th>Description</th>
                                                <th>UOM</th>
                                                <th>Stock Qty</th>
                                                <th>Transfer Qty <button type="button" class="btn btn-sm btn-warning" @click="copyAccData()"><i class="fa fa-clone" aria-hidden="true"></i></button></th>
                                                <th>Carton Qty</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="inputField.purchaseGoods.length">
                                                <tr v-for="(acc,i) in inputField.purchaseGoods" :key="i">
                                                    <td><button type="button" class="btn btn-sm btn-danger" @click="inputField.purchaseGoods.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.challan }}</td>
                                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.item_name }}</td>
                                                    
                                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;"  v-if="parseInt(inputField.to_unit) === 16">
                                                        {{ acc.style }}
                                                    </td>
                                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;"  v-if="parseInt(inputField.to_unit) === 16">
                                                        {{ acc.os_order_code }}
                                                    </td>
                                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                        {{ acc.stl_no }}
                                                    </td>
                                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;">
                                                        {{ acc.order_code }}
                                                    </td>
                                                    
                                                    <td  class="text-center" v-html="acc.description"></td>
                                                    <td  class="text-center">{{ acc.uom }}</td>
                                                    <td  class="text-center">{{ acc.remaining_qty }}</td>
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
                                <button v-if="inputField.custom_data === 1" type="button" class="btn btn-sm btn-outline-success" @click="addMoreAccessories()"><i class="fa fa-plus-circle"></i></button>
                                
                                <!--END :: GSL ACCESSORIES TRANSFER CHALLAN-->
                            </template>
                             <!--START :: GSL FABRIC RECEIVE CHALLAN-->
                            <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1 && inputField.req_type === 'os')">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group mb-0 has-float-label">
                                            <v-select v-model="challan_id" :filterable="true"
                                                :options="challan_list" label="challan_no" :reduce="(challan) =>challan.id"
                                                id="challan_id" @search="onChallanSearch" @input="getChallanInformation()"
                                                placeholder="Search Challan No.">

                                            </v-select>
                                            <label for="order_id">Challan No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group mb-0 has-float-label">
                                            <v-select v-model="selected_outside_rolls" @input="setRollData()"
                                                :options="outside_roll_list" label="title" :reduce="(roll) => roll.id"
                                                id="challan_id" placeholder="Search Roll No.">

                                            </v-select>
                                            <label for="order_id">Roll</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 px-0 w-100 table-responsive" style="max-height: calc(100vh - 220px); z-index: 0">
                                        <table class="table table-sm table-bordered fabric-table">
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
                                                    
                                                    <th class="bg-primary sticky-head text-center">Received Qty (Yds)</th>
                                                    <th class="bg-primary sticky-head text-center">Transfer Qty (Yds)</th>
                                                    <th class="bg-primary sticky-head text-center">Shade</th>
                                                    <th class="bg-primary sticky-head text-center">Pattern</th>
                                                </tr>
                                                 <tr class="sticky-total">
                                                    <td class="sticky-foot text-right" colspan="12"><b>Total</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ (inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.sent_qty||0),0)).toFixed(2) }}</b></td>
                                                    <td class="sticky-foot text-center"><b>{{ (inputField.rolls.reduce((total,roll) => parseFloat(total) + parseFloat(roll.transfer_qty||0),0)).toFixed(2) }}</b></td>
                                                    <td class="sticky-foot" colspan="2"></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                 <template v-if="table_loader">
                                                    <tr><td class="text-center" :colspan="16"><i class="fa fa-spinner fa-spin"></i></td></tr>
                                                </template>
                                                <template v-else>
                                                    <template v-if="inputField.rolls.length > 0">
                                                        <tr v-for="(roll,i) in inputField.rolls" :key="i">
                                                            <td class="text-center"><button type="button" class="btn btn-xs btn-danger"  @click="removeRoll(i)"><i class="fa fa-trash"></i></button></td>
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
                                                          
                                                            <td class="text-center">{{ roll.sent_qty }}</td>
                                                            <td class="text-center" :class="Number(roll.transfer_qty) > 0 ? 'table-success' : 'table-danger'">
                                                                <input type="number" v-model="roll.transfer_qty" class="form-control form-control-sm text-center bg-white" :max="roll.send_qty"  @input="checkQtyCrossed(roll)"
                                                                 :id="`fab_transfer_qty_${i}`" :ref="`fab_transfer_qty_${i}`"
                                                         @keydown.enter.prevent="focusNext('fab_transfer_qty',i)"
                                                            @keydown.up.prevent="focusPrev('fab_transfer_qty', i)"
                                                            @keydown.down.prevent="focusNext('fab_transfer_qty', i)"
                                                                style="min-width:100px;" />
                                                            </td>
                                                              <td class="text-center">{{ roll.shade }}</td>
                                                            <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                             <!--END :: GSL FABRIC RECEIVE CHALLAN-->
                        </div>
                    </form>
                </div>
                
            </div>
        </div>

        <!--START :: PO SEARCH MODAL-->
        <div id="po-modal" v-if="displayPoModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll; z-index:1056" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg fixed-modal">
                <div class="modal-content">
                    <div class="modal-header pb-0">
                        <div class="col-md-5 d-flex pt-0">
                            <a class="view prev_btn-job" @click="displayPoModal=false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                            <h4 class="modal-title text-primary ml-2" v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1)">Fabric Roll Information</h4>
                            <h4 class="modal-title text-primary ml-2" v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">Accessories Information</h4>
                            <h4 class="modal-title text-primary ml-2" v-else>PO Information</h4>
                        </div>
                        <div class="col-md-7">
                            
                        </div>

                    </div>
                    <div class="modal-body" style="padding: 0px 5px;position: relative;">
                        <div class="container-fluid">
                            <div class="col-md-12 pt-3" style="padding-bottom: 60px;">
                                <div class="row">
                                </div>

                                <div class="w-100 table-responsive mt-4" style="height: 500px;">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th colspan="2">&nbsp;</th>
                                                <th><input type="text" v-model="finishInput.style" placeholder="Please enter style"></th>
                                                <th><input type="text" v-model="finishInput.order" placeholder="Please enter order"></th>
                                                <th><input type="text" v-model="finishInput.po" placeholder="Please enter po"></th>
                                                <th><input type="text" v-model="finishInput.color" placeholder="Please enter color"></th>
                                                <th><button class="btn btn-sm btn-primary" @click="getFinishPo">Search</button></th>
                                            </tr>
                                            <tr>
                                                <th>&nbsp;</th>
                                                <th>Serial</th>
                                                <th>Style</th>
                                                <th>Order</th>
                                                <th>PO</th>
                                                <th>Color</th>
                                                <th>PO Qty</th>
                                                <!-- <th>Check</th> -->
                                                <!-- <th>Size</th>
                                                <th>Size Qty.</th> -->
                                                <!-- <th>Line</th>
                                                <th>Prodtion Qty.</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(row, groupIndex) in poDataForFinishProduction">
                                                
                                                <!-- Loop through each size using Object.entries -->
                                                <tr v-for="(entry, sizeIndex) in row.sizes" 
                                                    :key="`${groupIndex}_${sizeIndex}`">

                                                    <td v-if="sizeIndex === 0" 
                                                        :rowspan="Object.keys(row.sizes).length" class="text-center align-middle">
                                                        <input type="checkbox" v-model="row.checked" class="form-check-input" />
                                                    </td>

                                                    <!-- Serial Number -->
                                                    <td v-if="sizeIndex === 0" class="text-center align-middle"
                                                        :rowspan="Object.keys(row.sizes).length">
                                                        {{ groupIndex + 1 }}
                                                        <!-- {{ groupIndex * Object.keys(row.sizes).length + sizeIndex + 1 }} -->
                                                    </td>

                                                    <!-- Style – only show once per group -->
                                                    <td v-if="sizeIndex === 0" 
                                                        :rowspan="Object.keys(row.sizes).length"
                                                        class="align-middle text-center font-weight-bold bg-light">
                                                        {{ row.stl_no }}
                                                    </td>

                                                    <!-- Order -->
                                                    <td v-if="sizeIndex === 0" :rowspan="Object.keys(row.sizes).length" class="align-middle">
                                                        {{ row.order_code }}
                                                    </td>

                                                    <!-- PO -->
                                                    <td v-if="sizeIndex === 0" :rowspan="Object.keys(row.sizes).length" class="align-middle text-center">
                                                        {{ row.po_no }}
                                                    </td>

                                                    <!-- Color -->
                                                    <td v-if="sizeIndex === 0" :rowspan="Object.keys(row.sizes).length" class="align-middle">
                                                        {{ row.clr_name }}
                                                        <br><small class="text-muted">{{ row.clr_addt_name || '' }}</small>
                                                    </td>

                                                    <!-- PO Qty -->
                                                    <td v-if="sizeIndex === 0" :rowspan="Object.keys(row.sizes).length" 
                                                        class="align-middle text-center font-weight-bold text-primary">
                                                        {{ row.po_qty }}
                                                    </td>

                                                    <!-- Checkbox – only once per group -->
                                                    <!-- <td class="text-center align-middle">
                                                        <input type="checkbox" v-model="entry.checked" class="form-check-input" />
                                                    </td> -->

                                                    <!-- Size Name (S, M, L, etc.) -->
                                                    <!-- <td class="text-center align-middle font-weight-bold">
                                                        {{ entry.mr_product_pallete_name }}
                                                    </td> -->

                                                    <!-- Size Quantity -->
                                                    <!-- <td class="text-center align-middle">
                                                        {{ entry.qty }}
                                                    </td> -->
                                                    <!-- <td class="text-center">
                                                        <v-select v-if="entry.checked" v-model="entry.line_id"
                                                            :options="finishingLines" label="label" :reduce="(item) => item.value"
                                                            :id="`finishing_line_${groupIndex}_${sizeIndex}`"
                                                            placeholder="Select Line">
                                                        </v-select>
                                                    </td>

                                                    <td class="text-center">
                                                        <input v-if="entry.checked" class="form-control" type="text" v-model="entry.prod_qty" placeholder="Production quantity" />
                                                    </td> -->
                                                </tr>
                                            </template>

                                            <!-- Empty State -->
                                            <tr v-if="!poDataForFinishProduction || poDataForFinishProduction.length === 0">
                                                <td colspan="9" class="text-center text-muted py-4">No data available</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12"  style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="displayPoModal=false">
                                    <i class="fa fa-times-circle"></i> Close
                                </button>
                                <button type="button" class="btn btn-primary btn-sm text-white" @click="displayPoModal=false">
                                    <i class="fa fa-check-circle"></i> Done
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--END :: PO SEARCH MODAL-->

        <!--START :: STYLE ORDER COLOR PO SEARCH MODAL-->
        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll; z-index:1056" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg fixed-modal">
                <div class="modal-content">
                    <div class="modal-header pb-0">
                        <div class="col-md-5 d-flex pt-0">
                            <a class="view prev_btn-job" @click="dialog=false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                            <h4 class="modal-title text-primary ml-2" v-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 1)">Fabric Roll Information</h4>
                            <h4 class="modal-title text-primary ml-2" v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">Accessories Information</h4>
                            <h4 class="modal-title text-primary ml-2" v-else>PO Information</h4>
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
                                <div class="col-md-2 py-0" :class="parseInt(inputField.material_type) === 2 ? 'offset-md-10' : ''">
                                    <button v-if="inputField.challan_source == 1" type="button" class="btn btn-sm btn-success" @click="parseInt(inputField.material_type) === 1 ? confirmRoll() : confirmAccessories()"><i class="fa fa-check-circle"></i>Confirm</button>
                                    <button v-else type="button" class="btn btn-sm btn-success" @click="confirmPurchaseGoods()"><i class="fa fa-check-circle"></i>Confirm</button>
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
                                                    <input type="text" v-model="acc_search_params.challan_no" @keydown.enter="inputField.challan_source == 1 ? getAccList() : purchaseGoodsList()" class="form-control">
                                                    <label>Challan No</label>
                                                </div>
                                            </div>
                                            <template v-if="inputField.challan_source == 1">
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
                                            </template>
                                            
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
                                        <!-- <div class="col-md-3" v-if="parseInt(inputField.challan_type) == 2 && Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1" :class="![2,3].includes(parseInt(inputField.challan_type)) ? 'offset-md-9':''">
                                            <input type="text"
                                                v-model="search_po_no"
                                                @keyup.enter="addOrder"
                                                class="form-control"
                                                placeholder="Search PO No...">
                                        </div> -->
                                        <div class="col-md-3" v-if="parseInt(inputField.challan_type) == 2" :class="![2,3].includes(parseInt(inputField.challan_type)) ? 'offset-md-9':''">
                                            <input type="text"
                                                v-model="search_po_no"
                                                @keyup.enter="addOrder"
                                                class="form-control"
                                                placeholder="Search PO No...">
                                        </div>
                                        <div class="col-md-3" :class="parseInt(inputField.challan_type) === 0 ? 'offset-md-9' : ''" v-else-if="parseInt(inputField.challan_type) === 3 || parseInt(inputField.challan_type) === 0">
                                            <input type="text"
                                                v-model="search_po_no"
                                                @keyup.enter="addOrder"
                                                class="form-control"
                                                placeholder="Search PO No...">
                                        </div>
                                    </template>

                                </div>

                                <div class="w-100 table-responsive mt-4" style="height: 500px;">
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
                                                    <th class="text-center sticky-head" scope="col">Qty (Mtr)</th>
                                                </tr>

                                            </thead>
                                            <tbody>
                                                <template v-if="rollLoader">
                                                    <tr>
                                                        <td colspan="15" class="text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i> ...Loading</td>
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
                                                            <td class="text-center">{{ roll.roll_no+(roll.ref_roll_no ? `(${roll.ref_roll_no})` : '') }}</td>
                                                            <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                            <td class="text-center">{{ roll.order_code }}</td>
                                                            <td class="text-center">{{ roll.stl_no }}</td>
                                                            <td class="text-center">{{ roll.clr_name }}</td>
                                                            <td class="text-center">{{ roll.art_name }}</td>
                                                            <td class="text-center">{{ roll.package }}</td>
                                                            <td class="text-center">{{ roll.shade }}</td>
                                                            <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                            <td class="text-center">{{ roll.transfer_qty }}</td>
                                                            <td class="text-center">{{ roll.inv_mtr }}</td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="15" class="text-center text-danger"><b>No Data Available</b></td>
                                                        </tr>
                                                    </template>

                                                </template>
                                            </tbody>
                                        </table>
                                    </template>
                                    <template v-else-if="(parseInt(inputField.challan_type) === 3 && parseInt(inputField.rm_garment) === 1 && parseInt(inputField.material_type) === 2)">
                                        <table v-if="inputField.challan_source == 1" class="table table-sm table-bordered table-hover w-100">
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
                                        <table v-else class="table table-sm table-bordered table-hover w-100">
                                            <thead>
                                                <tr class="sticky-top bg-primary" style="background: aliceblue">
                                                    <th class="text-center sticky-head" scope="col"
                                                        style="width: 12px;padding: 0 5px;">
                                                        <input style="width: 12px" type="checkbox" v-model="check_all"
                                                            @click="selectAllPurchaseGoods()" />
                                                    </th>
                                                    <th class="text-center sticky-head" scope="col">SL</th>
                                                    <th class="text-center sticky-head" scope="col">Challan No</th>
                                                    <th class="text-center sticky-head" scope="col">Item</th>
                                                    <th class="text-center sticky-head" scope="col">Order No.</th>
                                                    <th class="text-center sticky-head" scope="col">Description</th>
                                                    <th class="text-center sticky-head" scope="col">UOM</th>
                                                    <th class="text-center sticky-head" scope="col">Stock Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="rollLoader">
                                                    <tr>
                                                        <td :colspan="7" class="text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i> ...Loading</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <template v-if="purchaseGoods.length">
                                                        <tr v-for="(acc, index) in purchaseGoods" :key="index">
                                                            <td>
                                                                <input type="checkbox" v-model="selectedPurchaseGoods" :value="acc" />
                                                            </td>
                                                            <td class="text-center">{{ index+1 }}</td>
                                                            <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.challan }}</td>
                                                            <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.item }}</td>
                                                            <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.order_code }}</td>
                                                            <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center" v-html="acc.description"></td>
                                                            <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.uom }}</td>
                                                            <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 100px;" class="text-center">{{ acc.received_qty }}</td>
                                                            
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
                                                    <th class="text-center sticky-head" scope="col" v-if="Number(inputField.challan_type) === 2">PO NO</th>
                                                    <!-- <th class="text-center sticky-head" scope="col" v-if="Number(inputField.challan_type) === 2 && Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1">PO NO</th> -->
                                                    <th class="text-center sticky-head" scope="col">Order Code</th>
                                                    <th class="text-center sticky-head" scope="col">Style No</th>
                                                    <th class="text-center sticky-head" scope="col" v-if="!inputField.os_unit_id">Country</th>
                                                    <th class="text-center sticky-head" scope="col" >Ex-Fty</th>
                                                    <th class="text-center sticky-head" scope="col" v-if="inputField.challan_type && ![2,3].includes(parseInt(inputField.challan_type))">Description</th>
                                                    <th class="text-center sticky-head" scope="col">Color</th>
                                                    <th class="text-center sticky-head" scope="col">Qty</th>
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
                                                    <!-- <th class="text-center sticky-head" scope="col" v-if="[3].includes(parseInt(inputField.challan_type))">Challan Qty</th>
                                                    <th class="text-center sticky-head" scope="col" v-if="[3].includes(parseInt(inputField.challan_type))">Balance</th> -->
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
                                                    <td style="white-space: nowrap;background: #FBE9E7;" class="text-center">{{ order_item.po_ex_fty }}</td>
                                                    <td style="white-space: nowrap;" class="text-center" v-if="inputField.challan_type && ![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.stl_description }}</td>
                                                    <td style="white-space: nowrap;" class="text-center">{{ order_item.clr_name }}</td>
                                                    <td style="white-space: nowrap;" class="text-center">
                                                        <template v-if="Number(inputField.challan_type) === 2">
                                                            <!-- {{ Number(inputField.unit) !== 1 && Number(inputField.to_unit) !== 1 ? order_item.po_qty : order_item.clr_qty }} -->
                                                            {{ order_item.po_qty }}
                                                        </template>
                                                        <template v-else>
                                                            {{order_item.po_qty}}
                                                        </template>
                                                    </td>
                                                     <template  v-if="parseInt(inputField.challan_type) === 2">
                                                    <td class="text-center"  style="background-color: #F3E5F5;">{{ order_item.wash_receive_qty }}</td>
                                                    <td class="text-center"  style="background-color: #B2EBF2;">{{ order_item.wash_delivery_qty }}</td>
                                                    <td class="text-center"  style="background-color: #FFD54F;">{{ order_item.balance_qty }}</td>
                                                    <td style="white-space: nowrap;" class="text-center table-success">{{ Number(inputField.unit) === 3 || Number(inputField.to_unit) === 3 ? order_item.cutting_qty : order_item.sewing_qty }}</td>
                                                    </template>
                                                    <td style="white-space: nowrap;" class="text-center" v-if="![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.invoice }}</td>
                                                    <td style="white-space: nowrap;" class="text-center" v-if="![2,3].includes(parseInt(inputField.challan_type))">{{ order_item.inv_qty }}</td>

                                                    <!-- <td style="white-space: nowrap;" class="text-center" v-if="[3].includes(parseInt(inputField.challan_type))">{{ order_item.challan_qty }}</td>
                                                    <td style="white-space: nowrap;" class="text-center" v-if="[3].includes(parseInt(inputField.challan_type))">{{ Number(order_item.sewing_qty - order_item.challan_qty) }}</td> -->
                                                </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </template>
                                </div>
                            </div>
                            <div class="col-md-12"  style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false">
                                    <i class="fa fa-times-circle"></i> Close
                                </button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="done" v-if="(parseInt(inputField.challan_type) !== 3 && parseInt(inputField.rm_garment) !== 1 && parseInt(inputField.material_type) !== 1 && parseInt(inputField.to_unit) !== 16)">
                                    <i class="fa fa-check-circle"></i> Done
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--END :: STYLE ORDER COLOR PO SEARCH MODAL-->
    </div>
</template>

<script>
import moment from 'moment-timezone';
export default {
    name: "Challan_Create",
    props: ["data"],
    data() {
        return {
            displayPoModal: false,
            poDataForFinishProduction: [],
            // selectedPos: [],
            finishingLines: [],
            finishInput: {
                style: null,
                order: null,
                po: null,
                color: null,
            },
            orderLoader: false,
            loader: false,
            btnLoader: false,
            btnDisable: false,
            btnType:null,
            transports: [],
            transports_sl: [],
            accessories:[],
            accessories_columns:[],
            resultData: null,
            challan_id:null,
            buyer_id:null,
            order_id:null,
            challan_list:[],
            buyer_order_list:[],
            stock_order_list:[],
            stock_order_data:{},
            outside_roll_list:[],
            inputField: {
                unit: null,
                to_unit: null,
                destination: null,
                buyer: null,
                transport_name: null,
                tracking_id: null,
                challan_no: null,
                gi_id:null,
                gi_ids: [],
                challan_date_time: null,
                challan_date: null,
                ship_mode: "",
                challan_type: 0,
                wash_type: null,
                wash_return_type: null,
                rm_garment: null,
                material_type: null,
                os_unit_id:null,
                order: [],
                rolls:[],
                custom_data:2,
                accessories:[],
                remarks:'',
                total_rolls:0,
                total_roll_qty:0,
                req_type: null,
                send_by: null,
                outside_receive_type:1,
                challan_source: 1,
                purchaseGoods: [],
            },
            wash_types:[{label:'Wash',value:1},{label:'Rewash',value:2},{label:'Rhinestone',value:3},{label:'Return Production',value:4},{label:'Return Sewing',value:5}],
            wash_return_types:[{label:'Wash',value:1},{label:'Rhinestone',value:2}],
            rm_garments:[{label:'Raw Material',value:1},{label:'Garments',value:2}],
            material_types:[{label:'Fabric',value:1},{label:'Accessories',value:2}],
            remarks_types: [
                'Size Set',
                'Wash Goods',
                'In-line Goods',
                'TOP/PS Sample',
                'Lab Test Sample',
                'Wash Approval',
                'PP Sample',
                'Finished Goods'
            ],
            poLoader: false,
            table_loader:false,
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
            rollLoader: false,
            btnLoaderTransfer:false,
            btnDisableTransfer:false,
            roll_list:[],
            challans: [],
            checkedRolls:[],
            selected_rolls:[],
            stock_order_data:[],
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
            selectedAcc:[],
            selected_outside_rolls:null,
            purchaseGoods: [],
            selectedPurchaseGoods: [],
        };
    },
    created() {
        if(parseInt(this.inputField.challan_type) === 0)
        {
            const currentTime = moment().tz('Asia/Dhaka');
            this.inputField.challan_date = currentTime.format('HH:mm:ss') <= '07:59:59' ? currentTime.subtract(1, 'day').format('YYYY-MM-DD') : currentTime.format('YYYY-MM-DD');
        }else{
            this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
        }

        // console.log(this.$parent.attributes.wash_challan);
        if(this.$parent.attributes.req_type == 'os'){
            this.inputField.challan_type = 3;
            this.inputField.req_type = 'os';
        }
        if (this.$parent?.attributes?.wash_challan) {
            this.inputField.challan_type = 2;
            this.inputField.wash_type = 1;
            this.inputField.transport_name = 'MBM TRANSPORT';
            this.inputField.vehicle_no = 'FORK LIFT';
            this.inputField.transport_in_date = this.inputField.challan_date;
            const userUnitId = parseInt(this.$parent.attributes.user_unit_id, 10);
            this.inputField.unit = userUnitId;

            if ([8, 16].includes(userUnitId)) {
                this.inputField.ship_mode = '9';
            } else if(userUnitId == 2){
                this.inputField.ship_mode = '9';
            }

            this.get_challan_no();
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
        // toUnits()
        // {
        //     return this.inputField.challan_type !== 1 ? this.$parent.attributes.unit : [...this.$parent.attributes.unit,{hr_unit_id:-1,hr_unit_short_name:'Others'}]
        // },
        toUnits() {
            const units = this.$parent.attributes.unit;

            if (![1, 3].includes(this.inputField.challan_type)) {
                return units;
            }

            return [...units, { hr_unit_id: -1, hr_unit_short_name: 'Others' }];
        },
        totalRoll() {
            if(parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16)
            {
                return this.inputField.req_type === 'os' ? this.inputField.rolls.length : this.roll_list.filter(x => x.checked).length;
            }else if(parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) === 16)
            {
                return this.inputField.rolls.length;
            }
            return 0;
        },
        totalRollQuantity() {
            if(parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16)
            {
                return this.inputField.req_type === 'os' ?  (this.inputField.rolls.reduce((a, b) => parseFloat(a) + parseFloat(b.transfer_qty||0), 0)).toFixed(2) : this.roll_list.filter(x => x.checked).reduce((a, b) => parseFloat(a) + parseFloat(b.inv_yds||0), 0);
            }else if(parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) === 16)
            {
                return (this.inputField.rolls.reduce((a, b) => parseFloat(a) + parseFloat(b.transfer_qty||0), 0)).toFixed(2);
            }
            return 0;

        },
        rollListData()
        {
            if (this.roll_list.length > 0 && parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16) {
                let rolls = this.roll_list.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if (value) {
                            return value.trim() !== ''
                        }
                        return false;
                    });
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {

                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue && conditionValue.trim() === '') {
                            return true;
                        }
                        return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                    });
                });

                this.totalDisplay = rolls.length;
                // this.checkedRolls = this.selected_rolls.length > 0 && rolls.length > 0 ? rolls.filter(item => this.selected_rolls.includes(item.id)) : [];
                this.checkedRolls = rolls.filter(roll => roll.checked);
                // this.checkAll = this.checkedRolls.length == rolls.length ? true : false;
                this.checkAll = this.checkedRolls.length == rolls.length;

                return _.chunk(rolls,100);
            }
            return [];
        },
        colors() {
            if (this.roll_list.length > 0 && parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16) {
                const rolls = this.roll_list;

                let clrs = Object.values(Object.assign({}, rolls)).map(roll => {
                    return Object.assign({}, roll).clr_name
                }).filter(function (value, index, array) {
                    return array.indexOf(value) === index;
                }).map(x => {
                    return { 'label': x, 'value': x };
                });

                clrs.unshift({ 'label': 'Select a Color', 'value' : '' });

                return clrs;
            }

            return [];
        },

        orderList() {
            if (this.roll_list.length > 0 && parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16) {
                const rolls = this.roll_list;

                let orders = Object.values(Object.assign({}, rolls)).map(roll => {
                    return Object.assign({}, roll).order_code
                }).filter(function (value, index, array) {
                    return array.indexOf(value) === index;
                }).map(x => {
                    return { 'label': x, 'value': x };
                });

                orders.unshift({ 'label': 'Select an Order', 'value' : '' });

                return orders;
            }

            return [];
        },

        styleList() {
            if (this.roll_list.length > 0 && parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16) {
                const rolls = this.roll_list;

                let orders = Object.values(Object.assign({}, rolls)).map(roll => {
                    return Object.assign({}, roll).stl_no
                }).filter(function (value, index, array) {
                    return array.indexOf(value) === index;
                }).map(x => {
                    return { 'label': x, 'value': x };
                });

                orders.unshift({ 'label': 'Select a Style', 'value' : '' });

                return orders;
            }

            return [];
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

        selectedPos() {
            return this.poDataForFinishProduction
            .filter(row => row.checked)
            .map(row => ({
                po_id: row.po_id,
                po_no: row.po_no,
                po_qty: row.po_qty,
                stl_no: row.stl_no,
                order_code: row.order_code,
                clr_name: row.clr_name,
                clr_addt_name: row.clr_addt_name || '',
                sizes: JSON.parse(JSON.stringify(row.sizes)) // important: deep clone
            }));
        },

        selectedCount() {
            return this.selectedPos.length;
        },
        checkedPOs() {
    return this.poDataForFinishProduction.filter(po => po.checked);
  }

    },
    methods: {
        async purchaseGoodsList() {
            this.rollLoader = true;
            await axios.post(`/production/newchallan/purchase-goods`, this.acc_search_params)
                .then((res) => {
                    this.purchaseGoods = res.data.data;
                    this.rollLoader = false;
                });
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
        transfer_qty_ck(po){
            console.log(po);
            let challan_qty = po.challan_qty;
            let ch_sewing_qty = po.sewing_qty;
            let ch_balance = Number(ch_sewing_qty) - Number(challan_qty);
            if((this.inputField.req_type == 'os' && !['F', 'F2P'].includes(po.os_type) && parseFloat(po.transfer_qty) > parseFloat(po.balance)) || parseFloat(po.transfer_qty) > parseFloat(po.balance)){
                $.notify(`Balance not available to do the challan. Balance: `+ch_balance,"error");
                po.transfer_qty = 0;
            }
        },
        checkAccQty(acc)
        {
            if(parseFloat(acc.transfer_qty || 0) > parseFloat(acc.stock_qty || 0))
            {
                $.notify(`Transfer quantity cannot be greater than stock quantity for ${acc.item_name}.`,"error");
                acc.transfer_qty = 0;
            }
        },
        createFinishingChallan() {
            const lines = [];

            this.checkedPOs.forEach(po => {
                Object.entries(po.sizes).forEach(([sizeName, sizeData]) => {
                    console.log(sizeName, sizeData)
                const qty = parseInt(sizeData.prod_qty) || 0;
                if (qty > 0 && sizeData.line_id) {
                    lines.push({
                        stl_id: po.stl_id,
                        stl_no: po.stl_no,
                        order_id: po.order_id,
                        order_code: po.order_code,
                        po_id: po.po_id,
                        po_no: po.po_no,
                        clr_id: po.clr_id,
                        clr_name: po.clr_name,
                        size: sizeName,
                        size_id: sizeData.size_id,
                        size_qty: sizeData.qty,
                        line_id: sizeData.line_id,
                        prod_qty: qty,
                        po_qty: po.po_qty,
                    });
                }
                });
            });

            if (lines.length === 0) {
                $.notify("Please enter production quantity and select line", 'warning');
                // this.$toast.warning("Please enter production quantity and select line");
                return;
            }

            axios.post('/production/newchallan/finishing/store', {
                challan_type: 4,
                lines: lines,
                input_fields: this.inputField
            })
            .then(() => {
                $.notify("Challan created!", 'success');

                this.$parent.getListData();
                this.$emit('hideModal');
                // this.$toast.success("Challan created!");
                // this.$router.push('/production/challans');
            });
        },
        populateSelectedPo() {
            this.selectedPos = this.poDataForFinishProduction
            .filter(row => row.checked) // Only checked ones
            .map(row => ({
                po_id: row.po_id,
                po_no: row.po_no,
                po_qty: row.po_qty,
                stl_no: row.stl_no,
                order_code: row.order_code,
                clr_name: row.clr_name,
                clr_addt_name: row.clr_addt_name || '',
                wash_receivable: row.wash_receivable,
                finish_wip: row.finish_wip,
                sizes: { ...row.sizes } // Clone sizes object
            }));

            // Optional: Show success
            if (this.selectedPos.length > 0) {
                $.notify(`${this.selectedPos.length} PO(s) selected!`, 'success');
                // this.$toast.success(`${this.selectedPos.length} PO(s) selected!`);
            } else {
                $.notify(`No PO selected`, 'warning');
                // this.$toast.warning("No PO selected");
            }

            console.log("Selected POs:", this.selectedPos);
        },
        getFinishPo() {
            axios.get('/production/newchallan/get-po-details', { 
                params: {
                ...this.inputField,
                ...this.finishInput
                }
            })
            .then(res => {
                const newPOs = res.data;

                const checkedPoIds = this.poDataForFinishProduction
                .filter(row => row.checked)
                .map(row => row.po_id);

                this.poDataForFinishProduction = newPOs.map(po => {
                // Keep checked state across searches
                const wasChecked = checkedPoIds.includes(po.po_id);
                
                // Make each size reactive + add line_id & prod_qty
                const reactiveSizes = {};
                Object.entries(po.sizes).forEach(([sizeName, sizeObj]) => {
                    reactiveSizes[sizeName] = {
                    ...sizeObj,
                    line_id: null,      // for v-select
                    // prod_qty: ''        // for input
                    };
                    // Make it reactive
                    this.$set(po.sizes, sizeName, reactiveSizes[sizeName]);
                });

                // Ensure checked is reactive
                this.$set(po, 'checked', wasChecked);

                return po;
                });
            })
            .catch(err => {
                console.log(err);
                this.$toast.error("Failed to load POs");
            });
        },
        selectPO() {
            if (this.inputField.challan_type == 4) {
                this.displayPoModal = true;

                this.getFinishPo();

                // this.show("po-modal");
            }
        },
        checkQtyCrossed(roll)
        {
            if(this.inputField.req_type !== 'os')
            {
                if (parseFloat(roll.transfer_qty || 0) > parseFloat(roll.actual_qty || 0)) {
                    $.notify(`Roll ${roll.roll_no} Transfer quantity cannot be greater than available quantity.`,"error");
                    roll.transfer_qty = roll.actual_qty;
                }
            }else{
                if (parseFloat(roll.transfer_qty || 0) > parseFloat(roll.sent_qty || 0)) {
                    $.notify(`Roll ${roll.roll_no} Transfer quantity cannot be greater than receive quantity.`,"error");
                    roll.transfer_qty = null;
                }
            }
            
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
        updateGslStyleNo(event)
        {
            this.inputField.accessories.forEach(acc => {
                acc.style = event.target.value;
            });
        },
        updateGslOrderNo(event)
        {
           this.inputField.accessories.forEach(acc => {
                acc.os_order_code = event.target.value;
            });
        },
        updateColumnValue(event,key)
        {
            this.inputField.accessories.forEach(acc => {
                acc[key] = event.target.value;
            });
        },
        updateItem(selectedValue)
        {
            const item = this.$parent.attributes.items.find(i => Number(i.id) === Number(selectedValue));
            this.inputField.accessories.forEach(acc => {
                acc.mr_cat_item_id = item.id;
                acc.item_name = item.name;
            });
        },
        updateUom(selectedValue)
        {
            this.inputField.accessories.forEach(acc => {
                acc.uom_id = selectedValue;
            });
        },
        setItemName(acc)
        {
            acc.item_name = this.$parent.attributes.items.find(item => Number(item.id) === Number(acc.mr_cat_item_id))?.name;
        },
        setRollData()
        {
            const selectedId = Number(this.selected_outside_rolls);
            const roll = this.outside_roll_list.find(r => Number(r.id) === selectedId);
            if (roll && !this.inputField.rolls.some(item => Number(item.id) === selectedId)) {
                this.inputField.rolls.push(roll);
            }
            this.selected_outside_rolls = null;
        },
        async onSearch(search, loading){
            if(search.length >= 3) {
                loading(true);
                await axios.post(`/store_inventory/challan-list`,{challan_no:search})
                .then(response => {
                    if (this.inputField.gi_ids.length == 0) {
                        this.challans = response.data;
                    } else {
                        let prevChallans = [];
                        this.inputField.gi_ids.forEach((itm) => {
                            let idx = this.challans.findIndex(item => item.id == itm);

                            if (idx != -1) {
                                prevChallans.push(this.challans[idx]);
                            }
                        })
                        console.log(prevChallans);
                        
                        console.log(this.challans);
                        this.challans = [
                            ...prevChallans,
                            ...response.data
                        ].filter((item, index, self) =>
                            index === self.findIndex(challan => challan.id === item.id)
                        );
                        
                    }
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        async getChallanRollList() {
            this.check_rolls = [];
            this.roll_list = [];
            if (!this.inputField.gi_ids || this.inputField.gi_ids.length === 0) {
                return;
            }

            this.rollLoader = true;

            try {
                const response = await axios.get('/store_inventory/roll-list/get_rolls', {
                    params: {
                        gi_ids: this.inputField.gi_ids, // array
                        unit_id: this.inputField.unit
                    }
                });

                this.roll_list = response.data;
            } catch (error) {
                console.error(error);
            } finally {
                this.rollLoader = false;
            }
            // if (this.inputField.gi_id) {
            //     this.rollLoader = true;
            //     await axios.get(`/store_inventory/roll-list/${this.inputField.gi_id}?unit_id=${this.inputField.unit}`)
            //         .then((response) => {
            //             this.roll_list = response.data;
            //             this.rollLoader = false;
            //         });
            // }
        },
        checkAllRolls()
        {
            this.check_all = !this.check_all;

            if (this.roll_list.length > 0) {
                let rolls = this.roll_list.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if (value) {
                            return value.trim() !== ''
                        }
                        return false;
                    });
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {

                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue && conditionValue.trim() === '') {
                            return true;
                        }
                        return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                    });
                });

                rolls = rolls.map(roll => {
                    roll.checked = this.check_all;

                    return roll;
                })
                this.checkedRolls = this.selected_rolls.length > 0 && rolls.length > 0 ? rolls.filter(item => this.selected_rolls.includes(item.id)) : [];
                this.check_all = this.checkedRolls.length == rolls.length ? true : false;
                return _.chunk(rolls,100);
            }

        },
        selectRoll()
        {
            this.checkAll = this.selected_rolls.length === this.rollListData.flatMap(chunk => chunk).length ? true : false;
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
                    this.dialog = false;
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
                this.dialog = false;
            }else{
                $.notify("Please select accessories","error");
            }

        },
        confirmPurchaseGoods()
        {
            if(this.inputField.to_unit === 16 && this.inputField.os_unit_id) {
            // console.log(this.inputField.to_unit, this.inputField.os_unit_id, this.os_order_id)
                if(this.os_order_id) {
                    const gsl_order = this.orders.find(order => parseInt(order.id) === parseInt(this.os_order_id));
                    // console.log(gsl_order)
                    this.selectedPurchaseGoods.forEach(acc => {
                        acc.os_order_id = this.os_order_id,
                        acc.os_order_code = gsl_order.os_order_code;
                        acc.style = gsl_order.style;
                    });
                } else {
                    $.notify("Please select GSL Order for selected purchase goods","error");
                    return;
                }
            }
            // console.log(this.selectedPurchaseGoods);
            if(this.selectedPurchaseGoods.length > 0) {
                const newGoods = this.selectedPurchaseGoods.filter(newGds =>
                    !this.inputField.purchaseGoods.some(item => item.stock_id === newGds.stock_id)
                );
                this.inputField.purchaseGoods.push(...newGoods);
                this.selectedPurchaseGoods = [];
                this.dialog = false;
            } else {
                $.notify("Please select purchase goods","error");
            }

        },
        selectAll()
        {
            this.check_all = !this.check_all;
            this.selectedRolls = this.check_all === true ? this.roll_list : [];
        },

        rollModal(){
            if(!this.inputField.os_unit_id)
            {
                $.notify("Please select transfer GSL unit first","error");
                return
            }
            this.dialog = true;
            this.os_order_id = null;
        },
        selectAllPurchaseGoods()
        {
            this.check_all = !this.check_all;
            this.selectedPurchaseGoods = this.check_all === true ? this.purchaseGoodsList : [];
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
            this.dialog = true;
            this.os_order_id = null;
        },
        removeRoll(i)
        {
            if(confirm("Are you sure to remove this roll?"))
            {
                this.inputField.rolls.splice(i,1);
            }
        },
        resetData()
        {
            this.search_params = {
                challan_no:'',
                package:'',
                roll_no:'',
                sup_roll_no:'',
                order_code:'',
                stl_id:'',
                unit_id:this.inputField.user_unit_id,
                os_unit_id:'',
                clr_name:'',
                stl_no:'',
                po_no:'',
                after_clr_group_name:''
            };

            this.roll_list = [];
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
        onChallanSearch(search, loading) {
            if (search.length) {
                if(!this.inputField.os_unit_id && !this.inputField.os_unit_id)
                {
                    $.notify("Please select from and to unit first");
                    return;
                }
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.challan_list = [];
                    axios.get(`/production/newchallan/challan-list/${this.inputField.material_type}?challan_no=${search}&os_unit_id=${this.inputField.os_unit_id}&unit_id=${this.inputField.to_unit}`)
                        .then((response) => {
                            this.challan_list = response.data;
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
        getChallanInformation()
        {
            if(this.challan_id)
            {
                this.table_loader = true;
                this.inputField.rolls = [];
                this.inputField.accessories = [];
                this.accessories_columns = [];
                this.outside_roll_list = [];
                axios.get(`/production/newchallan/challan-information/${this.challan_id}?material_type=${this.inputField.material_type}`)
                    .then((response) => {
                        this.table_loader = false;
                        if(parseInt(this.inputField.material_type) === 1)
                        {
                            this.outside_roll_list = response.data.rolls;
                        }else{
                            this.inputField.accessories = response.data.accessories;
                            this.accessories_columns    = response.data.columns;
                        }
                    })
                    .catch((error) => {
                        this.table_loader = false;
                        this.errors = true;
                    });
            }
        },
        onStockOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.stock_order_list = [];
                    axios.get(`/production/newchallan/buyer-order-list/${this.buyer_id}?order_no=${search}&unit_id=${this.inputField.to_unit}&order_type='stock'`)
                        .then((response) => {
                            this.stock_order_list = response.data;
                            this.accessories_columns = [
                                { primary_key:'art_id',key: 'art_name', value: 'Article', visible: false },
                                { primary_key:'po_id',key: 'po_no', value: 'PO No.', visible: false },
                                { primary_key:'cnt_id',key: 'cnt_name', value: 'Country', visible: false },
                                { primary_key:'clr_id',key: 'clr_name', value: 'Color', visible: false },
                                { primary_key:'size_id',key: 'size_no', value: 'Size', visible: false }, 
                                { primary_key:'tape_id',key: 'tape_color', value: 'Tape Color', visible: false },
                                { primary_key:'size_length',key: 'size_length', value: 'Measurement', visible: false },
                                { primary_key:'shade_id',key: 'shade_name', value: 'Shade', visible: false },
                                { primary_key:'tex_id',key: 'tex_name', value: 'Tex', visible: false },
                                { primary_key:'thread_brand_id',key: 'brand_name', value: 'Brand', visible: false },
                            ];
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
        onBuyerOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.buyer_order_list = [];
                    axios.get(`/production/newchallan/buyer-order-list/${this.buyer_id}?order_no=${search}`)
                        .then((response) => {
                            this.buyer_order_list = response.data;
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

        async getStockOrderData()
        {
            if(this.order_id)
            {
                this.table_loader = true;
                this.stock_order_data = [];
                axios.get(`/production/newchallan/order-information/${this.order_id}`)
                    .then((response) => {
                        this.table_loader = false;
                        this.stock_order_data = response.data;
                    })
                    .catch((error) => {
                        this.table_loader = false;
                        this.errors = true;
                    });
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
            }else{
                if(parseInt(this.inputField.to_unit) === 16) {
                    this.get_challan_no();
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
        async getFinishLines() {
            if (this.inputField.challan_type == 4) {
                await axios.get("/production/newchallan/get-finishing-lines", { 
                        params: { unit_id: this.inputField.unit },
                    })
                    .then(res => {
                        this.finishingLines = res.data;
                    })
            }
            
        },
        get_challan_no() {
            this.transports = [];
            this.inputField.transport_name = null;
            this.inputField.tracking_id = null;
            if (this.inputField.unit || this.inputField.os_unit_id) {
                if (this.inputField.challan_type == 0) {
                    this.inputField.order = [];
                }
                this.order = [];
                // this.inputField.challan_no =
                //     this.resultData.unit[
                //         this.inputField.unit
                //     ].hr_unit_short_name;
                // this.inputField.challan_no += this.resultData.challan_no;

                axios.post("/production/newchallan/get-new-challan-no", { 'unit_id': (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.to_unit) === 16 ? this.inputField.to_unit :  this.inputField.unit) })
                    .then(res => {
                        // console.log(res.data.challan_no);
                        if (res.data.challan_no) {
                            this.inputField.challan_no = res.data.challan_no;
                        }
                    })
                    .catch(err => console.error(err))

                const d = new Date();
                if(parseInt(this.inputField.challan_type) === 0 || (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.rm_garment) === 1 && parseInt(this.inputField.material_type) === 1 && 
                (
                    this.inputField.os_unit_id || 
                    ([1,2,3].includes(Number(this.inputField.unit)) && [1,2,3].includes(Number(this.inputField.to_unit)))
                )))
                {
                    const currentTime = moment().tz('Asia/Dhaka');
                    this.inputField.challan_date = currentTime.format('HH:mm:ss') <= '07:59:59' ? currentTime.subtract(1, 'day').format('YYYY-MM-DD') : currentTime.format('YYYY-MM-DD');
                }else{
                    this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
                }
                this.inputField.challan_date_time = new Date().toLocaleString();

            }
        },
        gslChallanDate()
        {
            if(parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.rm_garment) === 1 && parseInt(this.inputField.material_type) === 1 && (this.inputField.os_unit_id || ([1,2,3].includes(Number(this.inputField.unit)) && [1,2,3].includes(Number(this.inputField.to_unit)))))
            {
                const currentTime = moment().tz('Asia/Dhaka');
                this.inputField.challan_date = currentTime.format('HH:mm:ss') <= '07:59:59' ? currentTime.subtract(1, 'day').format('YYYY-MM-DD') : currentTime.format('YYYY-MM-DD');
            }else{
                this.inputField.challan_date = moment().tz('Asia/Dhaka').format('YYYY-MM-DD');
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
            if(this.inputField.challan_type && parseInt(this.inputField.challan_type)===2)
            {
                 if(Number(this.inputField.challan_type) === 2 && [4,5].includes(Number(this.inputField.wash_type)) && !this.inputField.wash_return_type)
                {
                    $.notify("Please return type!", "error");
                    return;
                } 
                if (this.inputField.unit == null) {
                    $.notify("Provide From Unit First!", "error");
                } else {
                    let data = {};
                    this.order = [];
                    if (this.search_po_no.length > 0 || this.search_clr.length > 0 || this.search_style_no.length > 0 || this.search_order_no.length > 0) {
                        this.orderLoader = true;
                        data = { params: { 'po_no': this.search_po_no,'order_code' : this.search_order_no,'stl_no' : this.search_style_no,'clr_name':this.search_clr,
                        'challan_type':this.inputField.challan_type, 'wash_type':this.inputField.wash_type, 'challan_date': this.inputField.challan_date ,
                        'from_unit' : this.inputField.unit,'wash_return_type':this.inputField.wash_return_type} }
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

                    this.dialog = true;
                }
            } else if(this.inputField.challan_type && parseInt(this.inputField.challan_type) === 3) {
                if (this.inputField.to_unit == null) {
                    $.notify("Provide To Unit First!", "error");
                    return;
                }else{
                    if(parseInt(this.inputField.to_unit) === 16 && !this.inputField.os_unit_id) {
                        $.notify("Provide OS Unit First!", "error");
                        return;
                    }
                }
                let data = {};
                this.order = [];
                // if (this.search_po_no.length > 0 || this.search_clr.length > 0 || this.search_style_no.length > 0 || this.search_order_no.length > 0) {
                    this.orderLoader = true;
                    data = { params: { 'po_no': this.search_po_no,'order_code' : this.search_order_no,'stl_no' : this.search_style_no,'clr_name':this.search_clr,'os_unit_id':this.inputField.os_unit_id,'unit_id':this.inputField.unit,'type':this.inputField.req_type } }
                    axios.get(`/production/newchallan/garments-po-list`, data)
                    .then((response) => {
                        this.order = response.data;
                        console.log(this.order);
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
                // }

                this.dialog = true;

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
        resetAccSearchData()
        {
            this. acc_search_params = {
                challan_no:'',
                package:'',
                buyer:'',
                item:'',
                order_code:'',
                clr_name:'',
                stl_no:'',
                unit_id:'',
            };
        },
        toggleAccType()
        {
            this.inputField.custom_data = this.inputField.custom_data === 2 ? 1 : 2;
            this.inputField.accessories = [];
            if(this.accessories_columns.length === 0)
            {
                this.accessories_columns = [
                    { key: 'art_name', value: 'Article', visible: false },
                    { key: 'po_no', value: 'PO No.', visible: false },
                    { key: 'cnt_name', value: 'Country', visible: false },
                    { key: 'clr_name', value: 'Color', visible: false },
                    { key: 'size_no', value: 'Size', visible: false }, 
                    { key: 'tape_color', value: 'Tape Color', visible: false },
                    { key: 'size_length', value: 'Measurement', visible: false },
                    { key: 'shade_name', value: 'Shade', visible: false },
                    { key: 'tex_name', value: 'Tex', visible: false },
                    { key: 'brand_name', value: 'Brand', visible: false },
                ];
            }
        },
        resetAccColumnHide()
        {
            this.accessories_columns = [
                    { key: 'art_name', value: 'Article', visible: false },
                    { key: 'po_no', value: 'PO No.', visible: false },
                    { key: 'cnt_name', value: 'Country', visible: false },
                    { key: 'clr_name', value: 'Color', visible: false },
                    { key: 'size_no', value: 'Size', visible: false }, 
                    { key: 'tape_color', value: 'Tape Color', visible: false },
                    { key: 'size_length', value: 'Measurement', visible: false },
                    { key: 'shade_name', value: 'Shade', visible: false },
                    { key: 'tex_name', value: 'Tex', visible: false },
                    { key: 'brand_name', value: 'Brand', visible: false },
                ];
        },
        addMoreAccessories()
        {
            if(!this.buyer_id && !this.order_id)
            {
                $.notify("Please select buyer and order first","error");
                return;
            }
            const buyer = this.$parent.attributes.buyer[this.buyer_id] ?? {};
            const order = this.buyer_order_list[this.order_id] ?? this.stock_order_list[this.order_id];
            const newAcc = {
                pr_challan_master_id: null,
                st_acc_details_id: null,
                gate_in_id: null,
                gate_in_details_id: null,
                cm_pi_details_id: null,
                type: null,
                clr_id: null,
                uom_id: null,
                qty: null,
                size: null,
                stock_qty: null,
                mr_cat_item_id: null,
                art_id: null,
                order_id: order?.order_id,
                tape_id: null,
                shade_id: null,
                tex_id: null,
                barcode: null,
                cm_pi_size_details_id: null,
                cm_pi_zipper_details_id: null,
                st_acc_inspection_id: null,
                st_acc_inspection_sum_id: null,
                size_length: null,
                thread_brand_id: null,
                depends_on: null,
                garments_qty: null,
                import_child_pi_id: null,
                import_child_details_id: null,
                consumption: null,
                stl_id: order?.stl_id,
                po_id: null,
                size_id: null,
                unit_id: null,
                receiver_unit_id: null,
                gi_order_id: null,
                bin_id: null,
                cnt_id: null,
                b_id: buyer?.value,
                sup_id: null,
                b_name: buyer?.label,
                sup_name: null,
                st_inv_id: null,
                challan_no: null,
                gate_in_code: null,
                bom_id: null,
                stl_no: order?.stl_no,
                order_code: order?.order_code,
                po_no: null,
                cnt_name: null,
                clr_name: null,
                art_name: null,
                size_no: null,
                tape_color: null,
                shade_name: null,
                tex_name: null,
                brand_name: null,
                item_name: null,
                transfer_qty: null,
                os_order_id: null,
                os_order_code: null,
                style: null,
                remarks:null
            };

            this.inputField.accessories.push(newAcc);
            

        },
        async save(type) {
            if(confirm("Are you sure to save this data?"))
            {
                this.btnType = type;
                
                if(type === 2)
                {
                    if(this.btnDisableTransfer)  return;
                }else{
                    if(this.btnDisable)  return;
                }

                if(parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1 && parseInt(this.inputField.to_unit) !== 16 && !this.inputField.os_unit_id)
                {
                    const hasSearch = this.search_params.roll_no || this.search_params.sup_roll_no || this.search_params.order_code || this.search_params.stl_no || this.search_params.clr_name || this.search_params.after_clr_group_name
                    if(hasSearch)
                    {
                        $.notify("Please clear search fields first!",'error');
                        return;
                    }
                    this.inputField.rolls = this.checkedRolls;
                }

                if(this.$parent.attributes.req_type == 'os' && this.inputField.os_unit_id == null){
                    $.notify("Provide Unit First!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) != 3 && this.inputField.unit == null) {
                    $.notify("Provide Unit First!", "error");
                    return;
                }
                if (!this.inputField.to_unit && [1,2,3].includes(parseInt(this.inputField.challan_type))) {
                    $.notify("To unit is required!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.to_unit) === 16 && !this.inputField.os_unit_id) {
                    $.notify("GSL unit is required!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 1) {
                if (!this.inputField.rolls) {
                        $.notify("Select at least one roll to transfer!", "error");
                        return;
                    }
                }
                if (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.material_type) === 2) {
                    if (this.inputField.challan_source == 1 && this.inputField.accessories.length === 0) {
                        $.notify("Select at least one accessories to transfer!", "error");
                        return;
                    }

                    if (this.inputField.challan_source == 2 && this.inputField.purchaseGoods.length === 0) {
                        $.notify("Select at least one purchased goods to transfer!", "error");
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
                if (parseInt(this.inputField.challan_type) === -1 && !this.inputField.to_address) {
                    $.notify("To address is required!", "error");
                    return;
                }
                
                if (parseInt(this.inputField.challan_type) === 2 && !this.inputField.wash_type) {
                    $.notify("Wash type is required!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 2 && [8,17].includes(Number(this.inputField.unit)) && !this.inputField.send_by) {
                    $.notify("Send By is required!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 2 && [4,5].includes(Number(this.inputField.wash_type)) && !this.inputField.wash_return_type) {
                    $.notify("Return type is required!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 3 && !this.inputField.rm_garment) {
                    $.notify("RM garment is required!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 3 && parseInt(this.inputField.rm_garment) === 1 && !this.inputField.material_type) {
                    $.notify("Material type is required!", "error");
                    return;
                }
                if (this.inputField.buyer == null && ![1,2,3].includes(parseInt(this.inputField.challan_type))) {
                    $.notify("Provide Buyer First!", "error");
                    return;
                }
                if (this.inputField.challan_type == null) {
                    $.notify("Provide Challan Type First!", "error");
                    return;
                }
                if(parseInt(this.inputField.challan_type) === 2 && this.inputField.order.length == 0)
                {
                    $.notify("Please select at least one PO!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 1 && this.inputField.order.length > 0 && this.inputField.order.reduce((total,item) => parseInt(total) + parseInt(item.shift_qty||0),0) <= 0) {
                    $.notify("Transfer Qty must be greater than 0!", "error");
                    return;
                }
                if (parseInt(this.inputField.challan_type) === 2 && this.inputField.order.length > 0 && this.inputField.order.reduce((total,item) => parseInt(total) + parseInt(item.transfer_qty||0),0) <= 0) {
                    $.notify("Transfer Qty must be greater than 0!", "error");
                    return;
                }
                if (this.inputField.challan_type == 1 && this.inputField.order.length == 0) {
                    $.notify("Please insert table data!", "error");
                    return;
                }
                if (this.inputField.challan_type == 1) {
                    this.inputField.tracking_id = null;
                }
                this.inputField.total_rolls = this.totalRoll;
                this.inputField.total_roll_qty = this.totalRollQuantity;
                this.inputField.draft_status = this.btnType === 3 ? 1  : 2;
                if(type === 2)
                {
                    this.inputField.clear_inspection_data = false;
                    this.btnDisableTransfer = this.btnLoaderTransfer = true;
                    
                }else{
                    this.inputField.clear_inspection_data = true;
                    this.btnDisable = this.btnLoader = true;
                }

                try {
                    await axios
                        .post("/production/newchallan/list", this.inputField)
                        .then((response) => {
                            if(type === 1)
                            {
                                this.btnDisable = this.btnLoader = false;
                            }else{
                                this.btnDisableTransfer = this.btnLoaderTransfer = false;
                            }
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                this.inputField.rolls = [];
                                this.inputField.order = [];
                                this.$parent.getListData();
                                this.$emit('hideModal');
                                if(Number(this.inputField.draft_status) === 2)
                                {
                                    this.$parent.viewChallanModal(response.data.challan_id);
                                }
                                
                            }
                        });
                } catch (e) {
                    this.btnDisable = this.btnLoader = this.btnDisableTransfer = this.btnLoaderTransfer = false;
                    console.log(e);
                }
            }

        },
        changeChalanType() {
            this.inputField.order = [];
            if (
                this.inputField.challan_type == 1 &&
                this.cat_item.length == 0
            ) {
            //     axios
            //         .get("/production/newchallan/getCatItem/")
            //         .then((response) => {
            //             if (response.data.type === "success") {
            //                 this.cat_item = response.data.value;
            //             } else {
            //                 this.cat_item = [];
            //             }
            //         });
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
            this.inputField.to_unit = null;
            this.inputField.destination = null;
            this.inputField.to_address = null;
            this.inputField.wash_type = null;
            this.inputField.rm_garment = null;
            this.inputField.material_type = null;
            this.inputField.os_unit_id = null;
            this.inputField.order = [];
            if(parseInt(this.inputField.challan_type)===2)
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
        },
        getRef(name) {
            return Array.isArray(name) ? name[0] : name;
        },
        focusNext(type, i) {
            this.$nextTick(() => {
            const el = this.$refs[`${type}_${i + 1}`];
            if (el) this.getRef(el).focus();
            });
        },

        // ↑ → previous row same column
        focusPrev(type, i) {
            if (i === 0) return;
            this.$nextTick(() => {
            const el = this.$refs[`${type}_${i - 1}`];
            if (el) this.getRef(el).focus();
            });
        },
        focusSameRow(type, i) {
            this.$nextTick(() => {
            const el = this.$refs[`${type}_${i}`];
            if (el) this.getRef(el).focus();
            });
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
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 999 !important;
    background:#089bab;
    color:white;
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
    top: 25px;
    background: white;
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.fixed-modal{
    position: fixed;
    top: 0;
    left: 0%;
    width: 100% !important;
    height: 100vh;
}
.form-check-input {
    position: relative;
}
.form-control-sm{
    height: 25px !important;
    border-radius: 4px;
}
.fabric-table th,
.fabric-table td{
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.sticky-total{
    position: sticky;
    top:25px;
    background: white;
    font-weight: bold;
    z-index: 999;
}
</style>
