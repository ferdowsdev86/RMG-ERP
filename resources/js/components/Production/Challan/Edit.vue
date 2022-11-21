<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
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
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Challan List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Challan Edit
                    </h5>
                    <button
                        type="button"
                        class="close"
                        @click="$emit('hideModal')"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <form id="sampleModal">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-3 py-2">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="challan_no"
                                            v-model="inputField.unit"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="unit">Unit</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="challan_type"
                                            v-model="
                                                inputField.challan_type_name
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />

                                        <label for="challan_type"
                                            >Challan Type</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="transport_name"
                                            v-model="inputField.transport_name"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="transport_name"
                                            >Transport Name</label
                                        >
                                    </div>
                                    <div
                                        class="form-group has-float-label"
                                        v-if="
                                            inputField.challan_type != 1 &&
                                            inputField.vehicle_sl
                                        "
                                    >
                                        <input
                                            type="text"
                                            id="vehicle_sl"
                                            v-model="inputField.vehicle_sl"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="vehicle_sl"
                                            >Vehicle SL</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="vehicle_no"
                                            v-model="inputField.vehicle_no"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Enter Vehicle Number"
                                        />
                                        <label for="vehicle_no"
                                            >Vehicle Number</label
                                        >
                                    </div>
                                </div>
                                <div class="col-md-3 py-2">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="challan_no"
                                            v-model="inputField.buyer"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="buyer">Buyer</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <v-select
                                            class="select-data"
                                            v-model="inputField.ship_mode"
                                            :options="resultData.ship_mode"
                                            label="shipping_mode_name"
                                            :reduce="
                                                (shipping_mode_name) =>
                                                    shipping_mode_name.id
                                            "
                                            placeholder="Choose Ship Mode..."
                                        ></v-select>

                                        <label for="ship_mode">
                                            Ship Mode
                                        </label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="driver_name"
                                            v-model="inputField.driver_name"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Enter Driver Name"
                                        />
                                        <label for="driver_name"
                                            >Driver Name</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <textarea
                                            id="destination"
                                            v-model="inputField.destination"
                                            placeholder="Enter Destination..."
                                            style="
                                                border-radius: 6px;
                                                border: 1px solid #d7dbda;
                                                height: 35px;
                                                border-color: #d7dbda;
                                                width: 100%;
                                                padding: 5px 12px;
                                            "
                                            autocomplete="off"
                                            rows="1"
                                        ></textarea>
                                        <label for="destination"
                                            >Destination</label
                                        >
                                    </div>
                                </div>
                                <div class="col-md-3 py-2">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="challan_no"
                                            v-model="inputField.challan_no"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="challan_no"
                                            >Challan Number</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="licence_no"
                                            v-model="inputField.licence_no"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Enter Licence Number"
                                        />
                                        <label for="licence_no"
                                            >Licence Number</label
                                        >
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="contact"
                                            v-model="inputField.contact"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Enter Contact"
                                        />
                                        <label for="contact">Contact</label>
                                    </div>
                                </div>
                                <div class="col-md-3 py-2">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.challan_date_time"
                                            class="datepicker form-control"
                                            id="challan_date"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="challan_date"
                                            >Challan Date</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            id="lock_no"
                                            v-model="inputField.lock_no"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Enter Lock Number"
                                        />
                                        <label for="lock_no">Lock Number</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <textarea
                                            id="to_address"
                                            v-model="inputField.to_address"
                                            placeholder="Enter To Address..."
                                            style="
                                                border-radius: 6px;
                                                border: 1px solid #d7dbda;
                                                height: 35px;
                                                border-color: #d7dbda;
                                                width: 100%;
                                                padding: 5px 12px;
                                            "
                                            autocomplete="off"
                                            rows="1"
                                        ></textarea>
                                        <label for="to_address"
                                            >To Address</label
                                        >
                                    </div>
                                </div>
                            </div>
                            <hr class="my-1" />
                            <template v-if="inputField.challan_type == 0">
                                <div class="col-md-12 text-right p-0 mb-4">
                                    <a
                                        class="btn btn-primary btn-sm"
                                        @click="dialog = true"
                                        style="color: white"
                                    >
                                        <i class="las la-plus-circle"></i> Add
                                        Order
                                    </a>
                                </div>
                                <div class="row">
                                    <div
                                        class="px-3 w-100 table-responsive"
                                        style="max-height: calc(100vh - 345px); z-index: 0"
                                    >
                                        <table
                                            class="table table-sm table-bordered table-hover"
                                            style="display: table"
                                        >
                                            <thead>
                                                <tr
                                                    class="sticky-top"
                                                    style="
                                                        background: aliceblue;
                                                    "
                                                >
                                                    <th scope="col">Po NO</th>
                                                    <th scope="col">
                                                        Order Code
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 95px"
                                                    >
                                                        Style No
                                                    </th>
                                                    <th scope="col">
                                                        Description
                                                    </th>
                                                    <th scope="col">Color</th>
                                                    <th scope="col">Po Qty</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 82px"
                                                    >
                                                        Shift Qty
                                                    </th>
                                                    <th scope="col">UOM</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 62px"
                                                    >
                                                        PKG Qty
                                                    </th>
                                                    <th scope="col">UOM</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Invoice
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Remarks
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td
                                                        colspan="12"
                                                        style="
                                                            text-align: center;
                                                        "
                                                        v-if="
                                                            inputField.order
                                                                .length == 0
                                                        "
                                                    >
                                                        No Po Found
                                                    </td>
                                                </tr>
                                                <tr
                                                    v-for="(
                                                        order_item, index
                                                    ) in inputField.order"
                                                    :key="index"
                                                >
                                                    <td>
                                                        {{ order_item.po_no }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            order_item.order_code
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ order_item.stl_no }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            order_item.stl_description
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            order_item.clr_name
                                                        }}
                                                    </td>

                                                    <td>
                                                        {{ order_item.po_qty }}
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="number"
                                                            v-model="
                                                                order_item.shift_qty
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select
                                                            style="width: 80px"
                                                            class="select-data"
                                                            v-model="
                                                                order_item.shift_uom_id
                                                            "
                                                            :options="
                                                                resultData.uomList
                                                            "
                                                            label="measurement_short_name"
                                                            :reduce="
                                                                (
                                                                    measurement_short_name
                                                                ) =>
                                                                    measurement_short_name.id
                                                            "
                                                            placeholder="UOM"
                                                        ></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="number"
                                                            v-model="
                                                                order_item.carton_qty
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select
                                                            style="width: 80px"
                                                            class="select-data"
                                                            v-model="
                                                                order_item.uom_id
                                                            "
                                                            :options="
                                                                resultData.uomList
                                                            "
                                                            label="measurement_short_name"
                                                            :reduce="
                                                                (
                                                                    measurement_short_name
                                                                ) =>
                                                                    measurement_short_name.id
                                                            "
                                                            placeholder="UOM"
                                                        ></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                order_item.invoice
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1">
                                                        <textarea
                                                            class="p-0"
                                                            v-model="
                                                                order_item.remarks
                                                            "
                                                            style="
                                                                border-radius: 6px;
                                                                border: 1px
                                                                    solid;
                                                                height: 35px;
                                                                border-color: #d7dbda;
                                                            "
                                                            autocomplete="off"
                                                            rows="1"
                                                        ></textarea>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                            <template v-if="inputField.challan_type == 1">
                                <div class="row mt-3">
                                    <div
                                        class="px-3 w-100 table-responsive"
                                        style="height: calc(100vh - 345px); z-index: 0"
                                    >
                                        <table
                                            class="table table-sm table-bordered table-hover"
                                            style="display: table"
                                        >
                                            <thead>
                                                <tr
                                                    class="sticky-top"
                                                    style="
                                                        background: aliceblue;
                                                    "
                                                >
                                                    <th scope="col" style="width: 115px;">Item</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Po&nbsp;NO
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Order Code
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 95px"
                                                    >
                                                        Style No
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Description
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Color
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Po&nbsp;Qty
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 82px"
                                                    >
                                                        Shift Qty
                                                    </th>
                                                    <th scope="col">UOM</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 62px"
                                                    >
                                                        PKG Qty
                                                    </th>
                                                    <th scope="col">UOM</th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Invoice
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        style="width: 110px"
                                                    >
                                                        Remarks
                                                    </th>
                                                    <th
                                                        style="
                                                            text-align: center;width: 50px;
                                                        "
                                                    >
                                                        <a
                                                            type="button"
                                                            class="btn btn-xs btn-outline-success"
                                                            @click="
                                                                addGeneralOrder
                                                            "
                                                        >
                                                            <i
                                                                class="ace-icon fa fa-plus bigger-120"
                                                            ></i>
                                                        </a>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        order_item, index
                                                    ) in inputField.order"
                                                    :key="index"
                                                >
                                                    <td class="p-1">
                                                        <v-select
                                                            id="item"
                                                            style="width: 135px"
                                                            class="select-data"
                                                            v-model="
                                                                order_item.item
                                                            "
                                                            :options="
                                                                Object.values(
                                                                    cat_item
                                                                )
                                                            "
                                                            label="item_name"
                                                            :reduce="
                                                                (item_name) =>
                                                                    item_name.id
                                                            "
                                                            placeholder="Item..."
                                                        ></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                order_item.po_no
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                order_item.order_code
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                order_item.stl_no
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1">
                                                        <textarea
                                                            class="p-0 remarks"
                                                            v-model="
                                                                order_item.stl_description
                                                            "
                                                            style="
                                                                border-radius: 6px;
                                                                border: 1px
                                                                    solid
                                                                    #d7dbda;
                                                                height: 35px;
                                                                border-color: #d7dbda;
                                                            "
                                                            autocomplete="off"
                                                            rows="1"
                                                        ></textarea>
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                order_item.clr_name
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>

                                                    <td class="p-1">
                                                        <input
                                                            type="number"
                                                            v-model="
                                                                order_item.po_qty
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="number"
                                                            v-model="
                                                                order_item.shift_qty
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select
                                                            style="width: 80px"
                                                            class="select-data"
                                                            v-model="
                                                                order_item.shift_uom_id
                                                            "
                                                            :options="
                                                                resultData.uomList
                                                            "
                                                            label="measurement_short_name"
                                                            :reduce="
                                                                (
                                                                    measurement_short_name
                                                                ) =>
                                                                    measurement_short_name.id
                                                            "
                                                            placeholder="UOM"
                                                        ></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="number"
                                                            v-model="
                                                                order_item.carton_qty
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1" style="width: 85px">
                                                        <v-select
                                                            style="width: 80px"
                                                            class="select-data"
                                                            v-model="
                                                                order_item.uom
                                                            "
                                                            :options="
                                                                resultData.uomList
                                                            "
                                                            label="measurement_short_name"
                                                            :reduce="
                                                                (
                                                                    measurement_short_name
                                                                ) =>
                                                                    measurement_short_name.id
                                                            "
                                                            placeholder="UOM"
                                                        ></v-select>
                                                    </td>
                                                    <td class="p-1">
                                                        <input
                                                            type="text"
                                                            v-model="
                                                                order_item.invoice
                                                            "
                                                            class="form-control p-0"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            autocomplete="off"
                                                        />
                                                    </td>
                                                    <td class="p-1">
                                                        <textarea
                                                            class="p-0 remarks"
                                                            v-model="
                                                                order_item.rmks
                                                            "
                                                            style="
                                                                border-radius: 6px;
                                                                border: 1px
                                                                    solid
                                                                    #d7dbda;
                                                                height: 35px;
                                                                border-color: #d7dbda;
                                                            "
                                                            autocomplete="off"
                                                            rows="1"
                                                        ></textarea>
                                                    </td>
                                                    <td
                                                        class="p-1"
                                                        style="
                                                            text-align: center;
                                                        "
                                                    >
                                                        <a
                                                            type="button"
                                                            class="btn btn-xs btn-outline-danger"
                                                            @click="
                                                                removeGeneralOrder(
                                                                    index
                                                                )
                                                            "
                                                        >
                                                            <i
                                                                class="ace-icon fa fa-trash"
                                                            >
                                                            </i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="modal-footer py-1">
                            <button
                                type="button"
                                data-dismiss="modal"
                                class="btn btn-danger btn-sm text-white mr-2"
                                @click="$emit('hideModal')"
                            >
                                <i class="las la-times"></i> Close
                            </button>
                            <button
                                type="button"
                                id="splTrackDone"
                                class="btn btn-primary btn-sm text-white"
                                @click="update()"
                            >
                                <i class="las la-check"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
                <v-app>
                    <!-- start addOrder modal -->
                    <v-dialog v-model="dialog" persistent max-width="800px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <div
                                    class="d-flex justify-content-between"
                                    style="
                                        align-items: center;
                                        padding-bottom: 5px;
                                        width: 100%;
                                    "
                                >
                                    <div>
                                        <h6>Order</h6>
                                    </div>
                                    <div>
                                        <input
                                            v-model="filter_po_no"
                                            type="text"
                                            name="filter"
                                            id="filter_po_no"
                                            class="form-control"
                                            autocomplete="off"
                                            placeholder="Filter Po No"
                                        />
                                    </div>
                                </div>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container class="px-0"
                                    ><div
                                        class="w-100 table-responsive"
                                        style="height: 385px"
                                    >
                                        <table
                                            class="table table-sm table-bordered table-hover"
                                            style="display: table"
                                        >
                                            <thead>
                                                <tr
                                                    class="sticky-top"
                                                    style="background: aliceblue"
                                                >
                                                    <th scope="col"></th>
                                                    <th scope="col">Po NO</th>
                                                    <th scope="col">Order Code</th>
                                                    <th scope="col" style="width: 95px">
                                                        Style No
                                                    </th>
                                                    <th scope="col">Country</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Color</th>
                                                    <th scope="col">Po Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td
                                                        colspan="8"
                                                        style="text-align: center"
                                                        v-if="order.length == 0"
                                                    >
                                                        No Po Found
                                                    </td>
                                                </tr>
                                                <tr
                                                    v-for="(
                                                        order_item, index
                                                    ) in filteredPoData"
                                                    :key="index"
                                                >
                                                    <td>
                                                        <input
                                                            type="checkbox"
                                                            v-model="order_item.check"
                                                        />
                                                    </td>
                                                    <td>{{ order_item.po_no }}</td>
                                                    <td>{{ order_item.order_code }}</td>
                                                    <td>{{ order_item.stl_no }}</td>
                                                    <td>
                                                        {{ order_item.cnt_name }}
                                                    </td>
                                                    <td>
                                                        {{ order_item.stl_description }}
                                                    </td>
                                                    
                                                    <td>{{ order_item.clr_name }}</td>

                                                    <td>{{ order_item.po_qty }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn
                                    color="blue darken-1"
                                    text
                                    @click="dialog = false"
                                >
                                    Close
                                </v-btn>
                                <v-btn
                                    color="blue darken-1"
                                    @click="done"
                                    style="color: white"
                                >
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
    name: "Challan_Edit",
    props: ["data","challan_id"],
    data() {
        return {
            loader: true,
            resultData: null,
            // challan_id: null,
            transports: [],
            transports_sl: [],
            inputField: {
                unit: "",
                buyer: "",
                ship_mode: "",
                challan_type: "",
                transport_name: null,
                tracking_id: null,
                order: [],
            },
            dialog: false,
            order: [],
            cat_item: [],
            filter_po_no: "",
        };
    },
    created() {
        // let self = this;
        this.resultData  = [];
        
        axios
            .get("/production/challan/list/" + this.challan_id + "/edit")
            .then((response) => {
                if (response.data.type === "success") {
                    this.resultData = response.data;

                    // this.challan_id = this.resultData.challan_id;

                    let master_data = this.resultData.master_data;
                    this.inputField.unit = master_data.hr_unit_short_name ?? null;
                    this.inputField.buyer = master_data.b_name ?? null;
                    this.inputField.challan_no = master_data.challan_no ?? null;
                    this.inputField.challan_date = master_data.challan_date ?? null;
                    this.inputField.ship_mode = master_data.ship_mode_id ?? null;
                    this.inputField.challan_type =
                        parseInt(master_data.challan_type) ?? null;

                    this.inputField.challan_type_name = "General";
                    if (this.inputField.challan_type == 0) {
                        this.inputField.challan_type_name = "Export";
                    }

                    this.inputField.licence_no = master_data.licence_no ?? null;
                    this.inputField.lock_no = master_data.lock_no ?? null;
                    this.inputField.transport_name = master_data.transport_name ?? null;
                    this.inputField.driver_name = master_data.driver_name ?? null;
                    this.inputField.contact = master_data.contact ?? null;
                    this.inputField.destination = master_data.destination ?? null;
                    this.inputField.vehicle_no = master_data.vehicle_no ?? null;

                    this.order = this.resultData.po_order;
                    this.inputField.order = this.resultData.child_data;
                    this.cat_item = this.resultData.cat_item;
                    Object.entries(this.resultData.child_general_data).forEach(
                        ([key, value]) => {
                            this.inputField.order.push({
                                id: value.id,
                                item: value.mr_cat_item_id,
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
            if (this.filter_po_no && this.filter_po_no.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                    return value.po_no.search(this.filter_po_no.trim()) != -1;
                });
            }

            return filteredPo;
        },
    },
    methods: {
        done() {
            let inputOrderCount = this.inputField.order.length;
            let po_id = [];
            Object.entries(this.order).forEach(([key, value]) => {
                if (value.check == true) {
                    if (inputOrderCount == 0) {
                        this.inputField.order.push(value);
                    } else {
                        let match = false;
                        po_id.push(value.po_id);
                        Object.entries(this.inputField.order).forEach(
                            ([inputkey, inputvalue]) => {
                                if (inputvalue.po_id == value.po_id) {
                                    match = true;
                                }
                            }
                        );
                        if (!match) {
                            this.inputField.order.push(value);
                        }
                    }
                }
            });
            if (inputOrderCount != 0) {
                Object.entries(this.inputField.order).forEach(
                    ([ikey, ivalue]) => {
                        if (po_id.includes(ivalue.po_id) == false) {
                            this.inputField.order.splice(ikey, 1);
                        }
                    }
                );
            }
            this.dialog = false;
        },
        update() {
            axios
                .put(
                    "/production/challan/list/" + this.challan_id,
                    this.inputField
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);

                        setTimeout(() => {
                            window.location.href = "/production/challan/list";
                        }, 50);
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
