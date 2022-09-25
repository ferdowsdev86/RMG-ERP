<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-3">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                id="unit"
                                class="select-data"
                                v-model="inputField.unit"
                                :options="Object.values(resultData.unit)"
                                label="hr_unit_short_name"
                                :reduce="
                                    (hr_unit_short_name) =>
                                        hr_unit_short_name.hr_unit_id
                                "
                                placeholder="Select Unit..."
                            ></v-select>
                            <label for="unit">Unit</label>
                        </div>
                        <div class="form-group has-float-label">
                            <v-select
                                class="select-data"
                                v-model="inputField.packing_type"
                                :options="[
                                    { label: 'Initial', value: 1 },
                                    { label: 'Shortage', value: 2 },
                                    { label: 'All', value: 3 },
                                ]"
                                label="label"
                                :reduce="(label) => label.value"
                                placeholder="Choose Packing Type..."
                            ></v-select>

                            <label for="packing_type">Packing Type</label>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group has-required has-float-label">
                            <v-select
                                id="buyer"
                                class="select-data"
                                v-model="inputField.buyer"
                                :options="Object.values(resultData.buyer)"
                                label="b_name"
                                :reduce="(b_name) => b_name.b_id"
                                placeholder="Select Buyer..."
                            ></v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                    </div>
                    <div class="col-3">
                        <div
                            class="d-flex"
                            style="
                                justify-content: space-evenly;
                                margin-top: 5px;
                            "
                        >
                            <div class="custom-control custom-radio">
                                <input
                                    type="radio"
                                    id="form-week"
                                    class="date_type custom-control-input"
                                    v-model="inputField.date_type"
                                    value="week"
                                    checked
                                />
                                <label
                                    class="custom-control-label cursor-pointer"
                                    for="form-week"
                                >
                                    Week
                                </label>
                            </div>

                            <div class="custom-control custom-radio">
                                <input
                                    type="radio"
                                    id="form-range"
                                    class="date_type custom-control-input"
                                    v-model="inputField.date_type"
                                    value="range"
                                />
                                <label
                                    class="custom-control-label cursor-pointer"
                                    for="form-range"
                                >
                                    Range
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div
                            class="form-group has-required has-float-label"
                            v-if="inputField.date_type === 'week'"
                        >
                            <input
                                type="week"
                                id="week"
                                v-model="inputField.week"
                                placeholder="Enter week"
                                required="required"
                                autocomplete="off"
                                class="form-control"
                            />
                            <label for="week">Week</label>
                        </div>
                        <div
                            id="range-form"
                            v-if="inputField.date_type === 'range'"
                        >
                            <div class="row">
                                <div class="col-6" style="padding-right: 2px">
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <input
                                            type="date"
                                            v-model="inputField.from_date"
                                            @change="setFromDate"
                                            class="report_date datepicker form-control"
                                            id="from_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_date">From Date</label>
                                    </div>
                                </div>
                                <div class="col-6" style="padding-left: 2px">
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <input
                                            type="date"
                                            v-model="inputField.to_date"
                                            @change="setToDate"
                                            class="report_date datepicker form-control"
                                            id="to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_date">To Date</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row m-0">
                            <div class="col p-0">
                                <div class="form-group text-center pull-right">
                                    <button
                                        type="button"
                                        class="btn btn-success"
                                        @click="generate"
                                    >
                                        <i class="fa fa-search"></i> Generate
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-12">
                        <div class="panel-heading p-0">
                            <div
                                class="d-flex justify-content-between"
                                style="align-items: center; padding-bottom: 5px"
                            >
                                <div>
                                    <h6>Po List</h6>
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
                        </div>
                        <div class="panel-body px-0">
                            <div class="row" v-if="loader">
                                <div class="col">
                                    <div class="panel">
                                        <div class="panel-body pt-5">
                                            <div
                                                class="pageload report-section-fixed"
                                            >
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
                            <div
                                v-else
                                class="table-responsive"
                                style="max-height: calc(100vh - 450px)"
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
                                                z-index: 0;
                                            "
                                        >
                                            <th scope="col">Po NO</th>
                                            <th scope="col">Order Code</th>
                                            <th scope="col" style="width: 95px">
                                                Style No
                                            </th>
                                            <th scope="col">Country</th>
                                            <th scope="col">Color</th>

                                            <th scope="col">
                                                Po Delivery Date
                                            </th>
                                            <th scope="col">Po Qty</th>
                                            <th scope="col">
                                                Final Qty
                                                <i class="fa fa-plus"></i>
                                            </th>
                                            <th scope="col">Difference</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="po_data.length == 0">
                                            <td
                                                colspan="9"
                                                style="text-align: center"
                                            >
                                                No Po Found
                                            </td>
                                        </tr>
                                        <tr
                                            v-for="(
                                                po, index
                                            ) in filteredPoData"
                                            :key="index"
                                        >
                                            <td>{{ po.po_no }}</td>
                                            <td>{{ po.order_code }}</td>
                                            <td>{{ po.stl_no }}</td>
                                            <td>
                                                {{
                                                    po.po_delivery_country_name
                                                }}
                                            </td>
                                            <td>{{ po.color }}</td>

                                            <td>{{ po.po_ex_fty }}</td>
                                            <td>{{ po.po_qty }}</td>
                                            <td
                                                @click="
                                                    getPoSizeqty(
                                                        po.po_id,
                                                        index,
                                                        po.total_packing_qty
                                                    )
                                                "
                                                style="text-align: center"
                                            >
                                                <a href="#">
                                                    {{ po.total_packing_qty }}
                                                </a>
                                            </td>
                                            <td>
                                                {{
                                                    po.po_qty -
                                                    po.total_packing_qty
                                                }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="row m-0"
                    v-if="
                        Object.keys(inputField.final_size_qty_and_carton_info)
                            .length != 0
                    "
                >
                    <div class="col p-0">
                        <div class="form-group text-center pull-right">
                            <button
                                type="button"
                                class="btn btn-success"
                                @click="store"
                            >
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app>
            <!-- size qty modal for all -->
            <v-dialog v-model="all_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Po Size Qty
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div
                                class="row"
                                v-if="
                                    selected_po_id != null &&
                                    inputField.po_carton_info[selected_po_id]
                                "
                            >
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].carton_qty
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="carton_qty"
                                            >Carton Qty</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].cbm
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="cbm">CBM</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].net_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="net_weight"
                                            >Net Weight</label
                                        >
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].carton_size
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="carton_size"
                                            >Carton Size</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].gross_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="gross_weight"
                                            >Gross Weight</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].net_net_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="net_net_weight"
                                            >Net Net Weight</label
                                        >
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive" style="height: 245px">
                                <table
                                    class="table table-sm table-bordered table-hover"
                                    style="display: table"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col">Size</th>
                                            <th scope="col">Qty</th>
                                            <th
                                                v-if="
                                                    previous_packing_qty_column
                                                "
                                                scope="col"
                                                style="width: 82px"
                                            >
                                                Previous Packing Qty
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Packing Qty
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(item, key) in inputField
                                                .po_size_qty[selected_po_id]"
                                            :key="key"
                                        >
                                            <td>
                                                {{
                                                    item.mr_product_pallete_name
                                                }}
                                            </td>

                                            <td>{{ item.qty }}</td>
                                            <td
                                                v-if="
                                                    previous_packing_qty_column
                                                "
                                            >
                                                {{ item.previous_packing_qty }}
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.packing_qty"
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    "
                                                />
                                            </td>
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
                            @click="all_dialog = false"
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
            <!-- size qty modal for all -->
            <!-- size qty modal for Levies -->
            <v-dialog v-model="dialog" persistent max-width="900px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Po Size Qty
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div
                                class="row"
                                v-if="
                                    selected_po_id != null &&
                                    inputField.po_carton_info[selected_po_id]
                                "
                            >
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            readonly="readonly"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].carton_qty
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="carton_qty"
                                            >Carton Qty</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            readonly="readonly"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].net_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="net_weight"
                                            >Net Weight</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].cbm
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="cbm">CBM</label>
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            id="carton_weight"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].carton_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="carton_weight"
                                            >Carton Weight</label
                                        >
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            readonly="readonly"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].gross_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="gross_weight"
                                            >Gross Weight</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].net_net_weight
                                            "
                                            readonly="readonly"
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="net_net_weight"
                                            >Net Net Weight</label
                                        >
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].carton_size
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="carton_size"
                                            >Carton Size</label
                                        >
                                    </div>

                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            id="other_weight"
                                            v-model="
                                                inputField.po_carton_info[
                                                    selected_po_id
                                                ].other_weight
                                            "
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="other_weight"
                                            >Other Weight</label
                                        >
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive" style="height: 245px">
                                <table
                                    class="table table-sm table-bordered table-hover"
                                    style="display: table"
                                >
                                    <thead>
                                        <tr>
                                            <th scope="col">Size</th>
                                            <th scope="col">Qty</th>
                                            <th
                                                v-if="
                                                    previous_packing_qty_column
                                                "
                                                scope="col"
                                                style="width: 82px"
                                            >
                                                Previous Packing Qty
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Pcs/Ctn
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Carton
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Packing Qty
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Balance
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Gross Weight
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Net Weight
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Net Net Weight
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Total Weight
                                            </th>
                                            <th
                                                scope="col"
                                                style="width: 100px"
                                            >
                                                Total Net Weight
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(item, key) in inputField
                                                .po_size_qty[selected_po_id]"
                                            :key="key"
                                        >
                                            <td>
                                                {{
                                                    item.mr_product_pallete_name
                                                }}
                                            </td>

                                            <td>{{ item.qty }}</td>
                                            <td
                                                v-if="
                                                    previous_packing_qty_column
                                                "
                                            >
                                                {{ item.previous_packing_qty }}
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.pcs_per_ctn"
                                                    @input="
                                                        calculate_carton_and_packing_qty(
                                                            item
                                                        )
                                                    "
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.carton"
                                                    @input="
                                                        calculate_packing_qty_and_balance(
                                                            item
                                                        )
                                                    "
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.packing_qty"
                                                    readonly="readonly"
                                                    @change="
                                                        calculate_total_weight_and_net_total_weight(
                                                            item
                                                        )
                                                    "
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    "
                                                    :style="
                                                        item.packing_qty >
                                                        parseFloat(item.qty) +
                                                            parseFloat(
                                                                item.qty
                                                            ) *
                                                                0.05
                                                            ? 'background:red'
                                                            : 'background:#e9ecef'
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.balance"
                                                    readonly="readonly"
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.gross_weight"
                                                    @input="
                                                        calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
                                                            item
                                                        )
                                                    "
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.net_weight"
                                                    readonly="readonly"
                                                    @input="
                                                        calculate_total_weight_and_net_total_weight(
                                                            item
                                                        )
                                                    "
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        item.net_net_weight
                                                    "
                                                    readonly="readonly"
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="item.total_weight"
                                                    readonly="readonly"
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        item.total_net_weight
                                                    "
                                                    readonly="readonly"
                                                    style="
                                                        width: 100%;
                                                        border: 1px solid
                                                            cadetblue;
                                                        border-radius: 5px;
                                                        text-align: center;
                                                        background-color: #e9ecef;
                                                        opacity: 1;
                                                    "
                                                />
                                            </td>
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
            <!-- size qty modal for Levies -->
        </v-app>
    </div>
</template>

<script>
export default {
    name: "Packing_list",
    data() {
        return {
            loader: false,
            selected_buyer_id: null,
            resultData: null,
            filter_po_no: "",
            inputField: {
                unit: null,
                buyer: null,
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                packing_type: 1,
                po_size_qty: {},
                po_carton_info: {},
                final_size_qty_and_carton_info: {},
            },
            selectedModel: [],
            dialog: false,
            all_dialog: false,
            po_data: [],
            selected_po_id: null,
            selected_po_index: null,
            previous_packing_qty_column: false,
        };
    },

    props: ["data"],
    mounted() {},
    created() {
        this.resultData = this.data;
        this.inputField.packing_type = 1;

        // current week number calculation
        let currentDate = new Date();
        let startDate = new Date(currentDate.getFullYear(), 0, 1);
        let days = Math.floor(
            (currentDate - startDate) / (24 * 60 * 60 * 1000)
        );
        let weekNumber = Math.ceil(days / 7);

        this.inputField.week = currentDate.getFullYear() + "-W" + weekNumber;
    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.po_data;
            if (this.filter_po_no && this.filter_po_no.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                    return value.po_no.search(this.filter_po_no) != -1;
                });
            }

            return filteredPo;
        },
    },
    methods: {
        setFromDate() {
            if (this.inputField.from_date) {
                this.inputField.to_date = this.inputField.from_date;
            }
        },
        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (
                    Date.parse(this.inputField.to_date) <
                    Date.parse(this.inputField.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        generate() {
            this.inputField.final_size_qty_and_carton_info = {};
            if (!this.inputField.unit) {
                $.notify("Unit is required", "error");
            } else if (!this.inputField.buyer) {
                $.notify("Buyer is required", "error");
            } else if (
                this.inputField.date_type == "week" &&
                this.inputField.week == ""
            ) {
                $.notify("Week is required", "error");
            } else if (
                this.inputField.date_type == "range" &&
                (this.inputField.from_date == "" ||
                    this.inputField.to_date == "")
            ) {
                if (this.inputField.from_date == "") {
                    $.notify("From Date is required", "error");
                } else if (this.inputField.to_date == "") {
                    $.notify("To Date is required", "error");
                }
            } else {
                this.selected_buyer_id = this.inputField.buyer;
                this.loader = true;
                if (this.inputField.packing_type == null) {
                    this.inputField.packing_type = 1;
                }
                axios
                    .get("/production/packing/getPackingPoData", {
                        params: {
                            unit: this.inputField.unit,
                            buyer: this.inputField.buyer,
                            date_type: this.inputField.date_type,
                            week: this.inputField.week,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                            packing_type: this.inputField.packing_type,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.po_data = response.data.value;
                        } else {
                            this.po_data = [];
                        }
                        this.loader = false;
                    });
            }
        },
        getPoSizeqty(po_id, index, total_packing_qty) {
            this.selected_po_id = po_id;
            this.selected_po_index = index;
            Object.values(this.po_data).find((value, index) => {
                if (value.po_id == po_id) {
                    this.selected_po_index = index;
                }
            });

            this.previous_packing_qty_column = true;

            if (total_packing_qty == 0) {
                this.previous_packing_qty_column = false;
            }

            if (typeof this.inputField.po_size_qty[po_id] == "undefined") {
                axios
                    .get("/production/packing/entry/" + po_id + "/edit")
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.inputField.po_size_qty[po_id] =
                                response.data.value;

                            // if (this.selected_buyer_id == 68) {
                            Object.values(
                                this.inputField.po_size_qty[po_id]
                            ).forEach(function (val) {
                                val.packing_qty = val.qty;
                            });
                            // }
                            this.selectedModel = Object.values(
                                response.data.value
                            );
                            // packing_qty
                            this.inputField.po_carton_info[po_id] = {
                                carton_size: this.po_data[index].carton_size,
                                carton_qty: this.po_data[index].carton_qty,
                                cbm: this.po_data[index].cbm,
                                net_weight: this.po_data[index].net_weight,
                                gross_weight: this.po_data[index].gross_weight,
                                net_net_weight:
                                    this.po_data[index].net_net_weight,
                            };
                            // if (this.selected_buyer_id == 68) {
                            //     this.dialog = true;
                            // } else {
                            this.all_dialog = true;
                            // }
                        }
                    });
            } else {
                // if (this.selected_buyer_id == 68) {
                //     this.dialog = true;
                // } else {
                this.all_dialog = true;
                // }
            }
        },
        done() {
            let overed_qty = false;
            Object.values(
                this.inputField.po_size_qty[this.selected_po_id]
            ).forEach(function (val) {
                if (
                    val.packing_qty >
                    parseFloat(val.qty) + parseFloat(val.qty) * 0.05
                ) {
                    overed_qty = true;
                }
            });

            if (overed_qty) {
                $.notify("Maximum Shift Qty 5%", "error");
            } else {
                this.inputField.final_size_qty_and_carton_info[
                    this.selected_po_id
                ] = {
                    carton_information:
                        this.inputField.po_carton_info[this.selected_po_id],
                    size_information:
                        this.inputField.po_size_qty[this.selected_po_id],
                };
                let total_packing_qty = 0;
                this.inputField.po_size_qty[this.selected_po_id].forEach(
                    function (val) {
                        if (val.packing_qty) {
                            total_packing_qty += parseFloat(
                                val.packing_qty ?? 0
                            );
                        }
                    }
                );
                // console.log(
                //     total_packing_qty,
                //     this.selected_po_index,
                //     this.po_data[this.selected_po_index].total_packing_qty
                // );
                this.po_data[this.selected_po_index].total_packing_qty =
                    total_packing_qty;

                this.all_dialog = false;
                this.dialog = false;
            }
        },
        calculate_carton_and_packing_qty(item) {
            item.carton = Math.floor(item.qty / item.pcs_per_ctn);
            this.calculate_packing_qty_and_balance(item);
            this.calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
                item
            );
            this.calculate_total();
        },
        calculate_packing_qty_and_balance(item) {
            item.packing_qty = item.carton * item.pcs_per_ctn;
            item.balance = item.qty - item.packing_qty;
            this.calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
                item
            );
            this.calculate_total();
        },
        calculate_net_weight_and_net_net_weight_and_total_weight_and_net_total_weight(
            item
        ) {
            if (
                typeof this.inputField.po_carton_info[this.selected_po_id]
                    .carton_weight == "undefined" ||
                this.inputField.po_carton_info[this.selected_po_id]
                    .carton_weight == ""
            ) {
                item.gross_weight = null;
                item.net_weight = null;
                item.net_net_weight = null;
                $.notify("Carton Weight is required", "error");
            } else if (
                typeof this.inputField.po_carton_info[this.selected_po_id]
                    .other_weight == "undefined" ||
                this.inputField.po_carton_info[this.selected_po_id]
                    .other_weight == ""
            ) {
                item.gross_weight = null;
                item.net_weight = null;
                item.net_net_weight = null;
                $.notify("Other Weight is required", "error");
            } else {
                item.net_weight =
                    item.gross_weight -
                    this.inputField.po_carton_info[this.selected_po_id]
                        .carton_weight;

                item.net_net_weight =
                    item.gross_weight -
                    this.inputField.po_carton_info[this.selected_po_id]
                        .other_weight;

                this.calculate_total_weight_and_net_total_weight(item);
                this.calculate_total();
            }
        },
        calculate_total_weight_and_net_total_weight(item) {
            item.total_net_weight = (
                item.packing_qty * item.net_weight
            ).toFixed(2);
            item.total_weight = (item.packing_qty * item.gross_weight).toFixed(
                2
            );
        },
        calculate_total() {
            let total_carton_qty = 0;
            let total_gross_weight = 0;
            let total_net_weight = 0;
            let total_net_net_weight = 0;

            Object.values(
                this.inputField.po_size_qty[this.selected_po_id]
            ).forEach(function (val) {
                if (val.carton) {
                    total_carton_qty += parseFloat(val.carton ?? 0);
                }
                if (val.gross_weight) {
                    total_gross_weight += parseFloat(val.gross_weight ?? 0);
                }
                if (val.net_weight) {
                    total_net_weight += parseFloat(val.net_weight ?? 0);
                }
                if (val.net_net_weight) {
                    total_net_net_weight += parseFloat(val.net_net_weight ?? 0);
                }
            });
            this.inputField.po_carton_info[this.selected_po_id].carton_qty =
                total_carton_qty.toFixed(2);
            this.inputField.po_carton_info[this.selected_po_id].gross_weight =
                total_gross_weight.toFixed(2);
            this.inputField.po_carton_info[this.selected_po_id].net_weight =
                total_net_weight.toFixed(2);
            this.inputField.po_carton_info[this.selected_po_id].net_net_weight =
                total_net_net_weight.toFixed(2);
        },
        store() {
            try {
                axios
                    .post("/production/packing/entry", {
                        field: this.inputField.final_size_qty_and_carton_info,
                    })
                    .then(function (response) {
                        if (response.data.type === "success") {
                            $.notify(response.data.message, response.data.type);

                            setTimeout(() => {
                                window.location.href =
                                    "/production/packing/list";
                            }, 50);
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>
<style>
.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
}

#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results
    .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
