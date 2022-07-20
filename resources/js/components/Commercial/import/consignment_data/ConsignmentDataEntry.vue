<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <input
                type="hidden"
                v-model="inputField.import_code"
                autocomplete="off"
            />
            <div class="row">
                <div class="col-sm-5">
                    <div class="row">
                        <div class="col-6 pr-1">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    class="select-data"
                                    v-model="inputField.ilc_nbr"
                                    :options="resultData.btb_list"
                                    label="lc_number"
                                    :reduce="(lc_number) => lc_number.id"
                                    @input="setIlcWiseBtbInfo"
                                    placeholder="Choose ILC Nbr..."
                                ></v-select>

                                <label for="ilc_nbr"> ILC Nbr </label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    class="select-data"
                                    v-model="inputField.country"
                                    :options="resultData.countryList"
                                    label="cnt_name"
                                    :reduce="(cnt_name) => cnt_name.cnt_id"
                                    @input="getCountryWisePortData"
                                    placeholder="Choose Country..."
                                ></v-select>

                                <label for="country"> Country </label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    class="select-data"
                                    v-model="inputField.port"
                                    :options="port_list"
                                    label="port_name"
                                    :reduce="(port_name) => port_name.id"
                                    placeholder="Choose Port..."
                                ></v-select>

                                <label for="port"> Port </label>
                            </div>

                            <div
                                class="form-group has-required has-float-label"
                            >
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

                                <label for="ship_mode"> Ship Mode </label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    class="select-data"
                                    v-model="inputField.ship_co"
                                    :options="resultData.shipping_company"
                                    label="short_name"
                                    :reduce="(short_name) => short_name.id"
                                    placeholder="Choose Ship. Co..."
                                ></v-select>
                                <label for="ship_co">Ship. Co.</label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    class="select-data"
                                    v-model="inputField.freight"
                                    :options="['Collected', 'Prepaid']"
                                    placeholder="Choose Freight..."
                                ></v-select>

                                <label for="freight"> Freight </label>
                            </div>

                            <div class="form-group has-float-label">
                                <v-select
                                    class="select-data"
                                    v-model="inputField.fcl"
                                    :options="[
                                        { label: 'Yes', value: 1 },
                                        { label: 'NO', value: 0 },
                                    ]"
                                    label="label"
                                    :reduce="(label) => label.value"
                                    placeholder="Choose FCL..."
                                ></v-select>

                                <label for="fcl">FCL</label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select
                                    class="select-data"
                                    v-model="inputField.doc_type"
                                    :options="resultData.document_type"
                                    placeholder="Choose Doc Type..."
                                ></v-select>

                                <label for="doc_type">Doc Type </label>
                            </div>
                            <div class="form-group has-float-label">
                                <input
                                    type="date"
                                    v-model="inputField.rcv_date"
                                    class="datepicker form-control"
                                    id="rcv_date"
                                    autocomplete="off"
                                />
                                <label for="rcv_date">Doc Rcv. Date :</label>
                            </div>
                        </div>
                        <div class="col-6 pl-1">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="text"
                                    id="doc_no"
                                    v-model="inputField.transport_doc_no"
                                    class="form-control"
                                    autocomplete="off"
                                    placeholder="Enter Transport Doc No."
                                />
                                <label for="doc_no">Tr.&nbsp;Doc No.</label>
                            </div>
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    id="doc_ref"
                                    v-model="inputField.transport_doc_ref"
                                    class="form-control"
                                    autocomplete="off"
                                    placeholder="Enter Transport Doc Ref."
                                />
                                <label for="doc_ref">Tr.&nbsp;Doc Ref.</label>
                            </div>
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="date"
                                    v-model="inputField.transport_doc_date"
                                    class="datepicker form-control"
                                    id="doc_date"
                                    autocomplete="off"
                                />
                                <label for="doc_date">Tr. Doc Date</label>
                            </div>

                            <div class="row my-0">
                                <div class="col py-0 pr-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.weight"
                                            class="form-control"
                                            id="weight"
                                            autocomplete="off"
                                        />
                                        <label for="weight">Weight(KG)</label>
                                    </div>
                                </div>
                                <div class="col py-0 pl-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="number"
                                            v-model="inputField.cbm"
                                            class="form-control"
                                            id="cbm"
                                            autocomplete="off"
                                        />
                                        <label for="cbm">CBM</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row my-0">
                                <div class="col py-0 pr-1">
                                    <div
                                        class="form-group has-required has-float-label"
                                    >
                                        <input
                                            type="number"
                                            v-model="inputField.package"
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="package">Package</label>
                                    </div>
                                </div>
                                <div class="col py-0 pl-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.voyage_no"
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                        <label for="res_no">voyage No.</label>
                                    </div>
                                </div>
                            </div>
                            <div v-if="Fabric_field">
                                <div class="row my-0">
                                    <div class="col-6 py-0 pr-1">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputField.fab_qty"
                                                class="form-control"
                                                autocomplete="off"
                                            />
                                            <label for="fab_qty">Fab Qty</label>
                                        </div>
                                    </div>
                                    <div class="col-6 py-0 pl-1">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                class="select-data"
                                                v-model="inputField.f_uom"
                                                :options="resultData.uomList"
                                                label="measurement_short_name"
                                                :reduce="
                                                    (measurement_short_name) =>
                                                        measurement_short_name.id
                                                "
                                                placeholder="UOM"
                                            ></v-select>

                                            <label for="f_uom">UOM</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row my-0">
                                    <div class="col-6 py-0 pr-1">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputField.f_value"
                                                class="form-control"
                                                autocomplete="off"
                                            />
                                            <label for="f_value"
                                                >Fab Value</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-6 py-0 pl-1">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                class="select-data"
                                                v-model="inputField.f_currency"
                                                :options="
                                                    resultData.currencyList
                                                "
                                                label="currency_name"
                                                :reduce="
                                                    (currency_name) =>
                                                        currency_name.id
                                                "
                                                placeholder="Currency"
                                            ></v-select>

                                            <label for="f_currency"
                                                >Currency</label
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="Accessories_field">
                                <div class="row my-0">
                                    <div class="col-6 py-0 pr-1">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputField.acc_qty"
                                                class="form-control"
                                                autocomplete="off"
                                            />
                                            <label for="acc_qty">Acc Qty</label>
                                        </div>
                                    </div>
                                    <div class="col-6 py-0 pl-1">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                class="select-data"
                                                v-model="inputField.acc_uom"
                                                :options="resultData.uomList"
                                                label="measurement_short_name"
                                                :reduce="
                                                    (measurement_short_name) =>
                                                        measurement_short_name.id
                                                "
                                                placeholder="UOM"
                                            ></v-select>

                                            <label for="acc_uom">UOM</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row my-0">
                                    <div class="col-6 py-0 pr-1">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputField.acc_value"
                                                class="form-control"
                                                autocomplete="off"
                                            />
                                            <label for="f_value"
                                                >Acc Value</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col-6 py-0 pl-1">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                class="select-data"
                                                v-model="
                                                    inputField.acc_currency
                                                "
                                                :options="
                                                    resultData.currencyList
                                                "
                                                label="currency_name"
                                                :reduce="
                                                    (currency_name) =>
                                                        currency_name.id
                                                "
                                                placeholder="Currency"
                                            ></v-select>

                                            <label for="f_currency"
                                                >Currency</label
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a
                                type="button"
                                class="btn btn-sm btn-primary text-white col-12"
                                @click="dialog = true"
                                >Container & Vessel
                                <i class="ace-icon fa fa-plus bigger-120"></i
                            ></a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-7">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    v-model="inputField.item"
                                    class="form-control"
                                    autocomplete="off"
                                    readonly="readonly"
                                />
                                <label for="item">Item</label>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col pr-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.file"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />

                                        <label for="file"> File </label>
                                    </div>
                                </div>
                                <div class="col pl-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.unit"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="unit">Unit</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col pr-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.supplier"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="supplier">Supplier</label>
                                    </div>
                                </div>
                                <div class="col pl-1">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="text"
                                            v-model="inputField.bank"
                                            class="form-control"
                                            autocomplete="off"
                                            readonly="readonly"
                                        />
                                        <label for="bank">Bank</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="justify-content: center">
                        <div class="form-group has-float-label">
                            <input
                                type="text"
                                v-model="inputField.total_amend_amount"
                                class="form-control"
                                autocomplete="off"
                                readonly="readonly"
                                style="text-align: center"
                            />
                            <label for="bank">Total Qty</label>
                        </div>
                    </div>
                    <hr />
                    <a
                        type="button"
                        class="btn btn-sm btn-outline-success"
                        @click="addPiInfo"
                    >
                        <i class="ace-icon fa fa-plus bigger-120"></i> Add New
                        PI
                    </a>
                    <!-- <a type="button" class="btn btn-sm btn-outline-danger">
                        <i class="ace-icon fa fa-trash"> </i> Delete PI
                    </a> -->
                    <div
                        class="row consignment-pi-table table-responsive mt-1"
                        style="height: 320px; width: auto"
                    >
                        <table
                            class="table table-hover table-sm table-bordered"
                            style="text-align: center"
                        >
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Inv. No.</th>
                                    <th scope="col">Inv. Date</th>
                                    <th scope="col">PI. No.</th>
                                    <th scope="col">U. Price</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">Value</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    v-for="(pi_data, index) in inputField.pi"
                                    :key="index"
                                >
                                    <td>
                                        <button
                                            class="btn btn-xs btn-outline-danger"
                                            @click="removePiRow(index)"
                                        >
                                            <i class="ace-icon fa fa-trash">
                                            </i>
                                        </button>
                                    </td>

                                    <td>
                                        <a
                                            href="#"
                                            @click="editPiInfo(pi_data, index)"
                                        >
                                            {{ pi_data.inv_no }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ pi_data.inv_date }}
                                    </td>
                                    <td>
                                        {{ pi_data.pi_no }}
                                    </td>
                                    <td>
                                        {{ pi_data.u_price }}
                                    </td>

                                    <td>
                                        {{ pi_data.f_qty }}
                                    </td>

                                    <td>
                                        {{ pi_data.value }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- <table
                            class="table table-hover table-sm table-bordered"
                            style="text-align: center"
                        >
                            <thead>
                                <tr>
                                    <th scope="col">
                                        <button
                                            class="btn btn-xs btn-outline-success"
                                            @click="addPiRow"
                                        >
                                            <i class="ace-icon fa fa-plus"></i>
                                        </button>
                                    </th>
                                    <th scope="col">Inv. No.</th>
                                    <th scope="col">Inv. Date</th>
                                    <th scope="col">PI. No.</th>
                                    <th scope="col">U. Price</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">Value</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    v-for="(pi_data, index) in inputField.pi"
                                    :key="index"
                                >
                                    <td>
                                        <button
                                            class="btn btn-xs btn-outline-danger"
                                            @click="removePiRow(index)"
                                        >
                                            <i class="ace-icon fa fa-trash">
                                            </i>
                                        </button>
                                    </td>

                                    <td>
                                        <input
                                            type="text"
                                            v-model="pi_data.inv_no"
                                            class="form-control"
                                            autocomplete="off"
                                            style="width: 50px"
                                        />
                                    </td>
                                    <td>
                                        <input
                                            type="date"
                                            v-model="pi_data.inv_date"
                                            class="form-control"
                                            autocomplete="off"
                                        />
                                    </td>
                                    <td>
                                        <vue-autosuggest
                                            v-model="pi_data.pi_no"
                                            :suggestions="filteredOptions"
                                            @focus="focusMe"
                                            @click="clickHandler"
                                            @input="onInputChange"
                                            @selected="onSelected(pi_data)"
                                            :get-suggestion-value="
                                                getSuggestionValue
                                            "
                                            :input-props="{
                                                id: 'autosuggest__input',
                                                class: 'form-control',
                                                style: 'width: 80px;',
                                            }"
                                        >
                                            <div
                                                slot-scope="{ suggestion }"
                                                style="
                                                    display: flex;
                                                    align-items: center;
                                                "
                                            >
                                                <div
                                                    style="{ display: 'flex', color: 'navyblue'}"
                                                >
                                                    {{ suggestion.item.pi_no }}
                                                </div>
                                            </div>
                                        </vue-autosuggest>
                                    </td>
                                    <td>
                                        <input
                                            type="number"
                                            v-model="pi_data.u_price"
                                            class="form-control"
                                            autocomplete="off"
                                            style="width: 70px"
                                        />
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            v-model="pi_data.f_qty"
                                            class="form-control"
                                            autocomplete="off"
                                            style="width: 70px"
                                        />
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            v-model="pi_data.value"
                                            class="form-control"
                                            autocomplete="off"
                                            style="width: 70px"
                                        />
                                    </td>
                                </tr>
                            </tbody>
                        </table> -->
                    </div>
                </div>
            </div>

            <div class="row my-0">
                <div class="col-sm-12 py-0">
                    <div class="submit-invoice invoice-save-btn pull-right">
                        <button
                            type="button"
                            class="btn btn-outline-success"
                            @click="save"
                        >
                            <i class="fa fa-save"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <v-app>
            <!-- container and vessel modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Container and Vessel Information
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    v-model="inputField.container1"
                                    class="form-control"
                                    id="container1"
                                    autocomplete="off"
                                    placeholder="Enter Container 1"
                                />
                                <label for="inv_no">Container 1</label>
                            </div>
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    v-model="inputField.container2"
                                    class="form-control"
                                    id="container2"
                                    autocomplete="off"
                                    placeholder="Enter Container 2"
                                />
                                <label for="container2">Container 2</label>
                            </div>
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    v-model="inputField.container3"
                                    class="form-control"
                                    id="container3"
                                    autocomplete="off"
                                    placeholder="Enter Container 3"
                                />
                                <label for="container3">Container 3</label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select
                                    class="select-data"
                                    v-model="inputField.mother_vessel"
                                    :options="resultData.vesselList"
                                    label="vessel_name"
                                    :reduce="(vessel_name) => vessel_name.id"
                                    placeholder="Choose Mother Vessel..."
                                ></v-select>

                                <label for="mother_vessel">Mother Vessel</label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select
                                    class="select-data"
                                    v-model="inputField.mother_vessel1"
                                    :options="resultData.vesselList"
                                    label="vessel_name"
                                    :reduce="(vessel_name) => vessel_name.id"
                                    placeholder="Choose Feeder Vessel..."
                                ></v-select>

                                <label for="mother_vessel1"
                                    >Feeder Vessel</label
                                >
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
                        <v-btn color="blue darken-1" @click="dialog = false">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- container and vessel modal -->
            <!-- PI modal -->
            <v-dialog v-model="pi_dialog" persistent max-width="900px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            {{ pi_dialog_header_title }}
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row" style="margin-top: 0px;">
                                <div class="col-6 border-right" style="padding-top: 0px;">
                                    <div class="row" style="margin-top: 8px;">
                                        <div class="col-4">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="text"
                                                    v-model="pi_input.inv_no"
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                                <label for="inv_no"
                                                    >Inv. No.</label
                                                >
                                            </div>
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="date"
                                                    v-model="pi_input.inv_date"
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                                <label for="inv_date"
                                                    >Inv. Date</label
                                                >
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <vue-autosuggest
                                                    v-model="pi_input.pi_no"
                                                    :suggestions="
                                                        filteredOptions
                                                    "
                                                    @focus="focusMe"
                                                    @click="clickHandler"
                                                    @input="onInputChange"
                                                    @selected="onSelected"
                                                    :get-suggestion-value="
                                                        getSuggestionValue
                                                    "
                                                    :input-props="{
                                                        id: 'autosuggest__input',
                                                        class: 'form-control',
                                                        // style: 'width: 80px;',
                                                    }"
                                                >
                                                    <div
                                                        slot-scope="{
                                                            suggestion,
                                                        }"
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                        "
                                                    >
                                                        <div
                                                            style="{ display: 'flex', color: 'navyblue'}"
                                                        >
                                                            {{
                                                                suggestion.item
                                                                    .pi_no
                                                            }}
                                                        </div>
                                                    </div>
                                                </vue-autosuggest>
                                                <label for="pi_no"
                                                    >PI. No.</label
                                                >
                                            </div>
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="number"
                                                    v-model="pi_input.f_qty"
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                                <label for="f_qty">Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="number"
                                                    v-model="pi_input.u_price"
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                                <label for="u_price"
                                                    >Unit Price</label
                                                >
                                            </div>
                                            <div
                                                class="form-group has-float-label"
                                            >
                                                <input
                                                    type="number"
                                                    v-model="pi_input.value"
                                                    class="form-control"
                                                    autocomplete="off"
                                                />
                                                <label for="value">Value</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6" style="padding-top: 0px;">
                                    <div
                                        class="row consignment-pi-table table-responsive mt-1"
                                        style="height: 220px; width: auto"
                                    >
                                        <table
                                            class="table table-hover table-sm table-bordered"
                                            style="text-align: center"
                                        >
                                            <thead>
                                                <tr>
                                                    <th scope="col">DESC.</th>
                                                    <th scope="col">CONS.</th>
                                                    <th scope="col">
                                                        U. PRICE
                                                    </th>
                                                    <th scope="col">QTY</th>
                                                    <th scope="col">VALUE</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        pi_info_data, index
                                                    ) in pi_information"
                                                    :key="index"
                                                >
                                                    <td>
                                                        {{
                                                            pi_info_data.stl_description
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            pi_info_data.construction
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            pi_info_data.pi_unit_price
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            pi_info_data.pi_qty
                                                        }}
                                                    </td>

                                                    <td>
                                                        {{
                                                            pi_info_data.pi_value
                                                        }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="pi_dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            v-if="pi_dialog_done_btn_for_add"
                            @click="savePiInfo"
                        >
                            Done
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            v-if="pi_dialog_done_btn_for_edit"
                            @click="updatePiInfo"
                        >
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- PI modal -->
        </v-app>
    </div>

    <!-- /.page-content -->
</template>

<script>
export default {
    name: "Consignment_Data_Entry",
    data() {
        return {
            dialog: false,
            pi_dialog: false,
            pi_dialog_header_title: "",
            pi_dialog_done_btn_for_add: false,
            pi_dialog_done_btn_for_edit: false,
            pi_field_edit_index: false,
            resultData: [],
            port_list: [],
            pi_information: [],
            inputField: {
                import_code: "",
                pi: [
                    // {
                    //     inv_no: "",
                    //     inv_date: "",
                    //     // item: "",
                    //     // mbm_order: "",
                    //     // cm_pi_details_id: "",
                    //     pi_no: "",
                    //     u_price: "",
                    //     // p_date: "",
                    //     // color: "",
                    //     f_qty: "",
                    //     // unit: "",
                    //     // byrRef1: "",
                    //     // byrRef2: "",
                    //     value: "",
                    // },
                ],
            },
            pi_input: [
                {
                    inv_no: "",
                    inv_date: "",
                    // item: "",
                    // mbm_order: "",
                    // cm_pi_details_id: "",
                    pi_no: "",
                    u_price: "",
                    // p_date: "",
                    // color: "",
                    f_qty: "",
                    // unit: "",
                    // byrRef1: "",
                    // byrRef2: "",
                    value: "",
                },
            ],
            query: "",
            selected: false,
            selected_pi_no: "",
            // selected_cm_pi_details_id: "",
            suggestions: { data: [] },
            Fabric_field: false,
            Accessories_field: false,
        };
    },

    props: ["data"],

    mounted() {},
    created() {
        this.resultData = this.data;
        this.inputField.import_code = this.resultData.importCode;
        this.inputField.rcv_date = new Date().toISOString().slice(0, 10);
    },
    computed: {
        filteredOptions() {
            return [
                {
                    data: this.suggestions.data.filter((option) => {
                        return (
                            option.pi_no
                                .toLowerCase()
                                .indexOf(this.query.toLowerCase()) > -1
                        );
                    }),
                },
            ];
        },
    },
    methods: {
        clickHandler(item) {
            // event fired when clicking on the input
            if (typeof this.inputField.ilc_nbr == "undefined") {
                $.notify("Please select ILC Nbr. First!", "error");
            } else {
                axios
                    .get(
                        "/commercial/import/local_chalan/getPiDataAtSuggestions",
                        {
                            params: {
                                // pi_no: text,
                                btb_id: this.inputField.ilc_nbr,
                            },
                        }
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.suggestions.data = response.data.value;
                        } else {
                            this.suggestions.data = [];
                        }
                    });
            }
        },
        onSelected(item) {
            this.pi_input.pi_no = item.item.pi_no;
            this.getPiInformation(item.item.pi_no);
        },
        // onSelected(pi_data) {
        //     this.selected = true;
        //     // var count_pi_data = 0;

        //     Object.values(this.suggestions.data).forEach((val) => {
        //         // console.log(val, "ssss");
        //         if (val.pi_no == this.selected_pi_no) {
        //             // if (count_pi_data == 0) {
        //             // pi_data.cm_pi_details_id = val.cm_pi_details_id;
        //             pi_data.pi_no = val.pi_no;
        //             // pi_data.item = val.item_name;
        //             // pi_data.mbm_order = val.order_code;
        //             // pi_data.p_date = val.pi_date;
        //             // pi_data.color = val.clr_name;
        //             pi_data.f_qty = val.f_qty;
        //             // pi_data.unit = val.unit_id ? parseInt(val.unit_id) : "";
        //             // pi_data.byrRef1 = val.byr_ref1;
        //             // pi_data.byrRef2 = val.byr_ref2;
        //             pi_data.value = val.value;
        //             pi_data.u_price = val.u_price;
        //             // } else {
        //             // this.inputField.pi.push({
        //             // inv_no: "",
        //             // inv_date: "",
        //             // item: val.item_name,
        //             // mbm_order: val.order_code,
        //             // cm_pi_details_id: val.cm_pi_details_id,
        //             // pi_no: val.pi_no,
        //             // p_date: val.pi_date,
        //             // color: val.clr_name,
        //             // f_qty: val.f_qty,
        //             // unit: val.unit_id ? parseInt(val.unit_id) : "",
        //             // byrRef1: val.byr_ref1,
        //             // byrRef2: val.byr_ref2,
        //             // value: val.value,
        //             // u_price: val.u_price,
        //             // });
        //             // }
        //             // count_pi_data++;
        //         }
        //     });
        // },
        onInputChange(text) {
            // event fired when the input changes
            text = text.trim();
            // if (text.length !== 0) {
            //     axios
            //         .get(
            //             "/commercial/import/local_chalan/getPiDataAtSuggestions",
            //             {
            //                 params: {
            //                     pi_no: text,
            //                     btb_id: this.inputField.ilc_nbr,
            //                 },
            //             }
            //         )
            //         .then((response) => {
            //             if (response.data.type === "success") {
            //                 this.suggestions.data = response.data.value;
            //             } else {
            //                 this.suggestions.data = [];
            //             }
            //         });
            // } else {
            //     this.suggestions.data = [];
            // }
            this.query = text;
        },
        /**
         * This is what the <input/> value is set to when you are selecting a suggestion.
         */
        getSuggestionValue(suggestion) {
            this.selected_pi_no = suggestion.item.pi_no;
            // this.selected_pi_no = suggestion.item.cm_pi_details_id;
            // console.log(suggestion);
            return suggestion.item.pi_no;
        },
        focusMe(e) {
            // FocusEvent
            // console.log(e);
        },

        addPiInfo() {
            this.pi_input.inv_no = "";
            this.pi_input.inv_date = "";
            this.pi_input.pi_no = "";
            this.pi_input.u_price = "";
            this.pi_input.f_qty = "";
            this.pi_input.value = "";
            this.pi_information = [];
            if (
                typeof this.inputField.ilc_nbr == "undefined" ||
                this.inputField.ilc_nbr == null
            ) {
                $.notify("Please select ILC Nbr. First!", "error");
            } else {
                this.pi_dialog_header_title = "Add New Item for PI";
                this.pi_dialog_done_btn_for_add = true;
                this.pi_dialog_done_btn_for_edit = false;
                this.pi_dialog = true;
            }
        },
        editPiInfo(pi_data, index) {
            this.pi_input.inv_no = pi_data.inv_no;
            this.pi_input.inv_date = pi_data.inv_date;
            this.pi_input.pi_no = pi_data.pi_no;
            this.pi_input.u_price = pi_data.u_price;
            this.pi_input.f_qty = pi_data.f_qty;
            this.pi_input.value = pi_data.value;

            this.pi_dialog_header_title = "Edit Item for PI";
            this.pi_dialog_done_btn_for_add = false;
            this.pi_dialog_done_btn_for_edit = true;
            this.pi_field_edit_index = index;
            this.getPiInformation(pi_data.pi_no);
            this.pi_dialog = true;
        },
        savePiInfo() {
            if (
                this.pi_input.inv_no.trim() != "" &&
                this.pi_input.pi_no.trim() != ""
            ) {
                this.inputField.pi.push({
                    inv_no: this.pi_input.inv_no.trim(),
                    inv_date: this.pi_input.inv_date,
                    pi_no: this.pi_input.pi_no,
                    f_qty: this.pi_input.f_qty,
                    value: this.pi_input.value,
                    u_price: this.pi_input.u_price,
                });
                this.pi_dialog = false;
            } else {
                $.notify("Provide Inv. No. and  PI. No.!", "error");
            }
        },
        updatePiInfo() {
            if (
                this.pi_input.inv_no.trim() != "" &&
                this.pi_input.pi_no.trim() != ""
            ) {
                this.inputField.pi[this.pi_field_edit_index].inv_no =
                    this.pi_input.inv_no.trim();
                this.inputField.pi[this.pi_field_edit_index].inv_date =
                    this.pi_input.inv_date;
                this.inputField.pi[this.pi_field_edit_index].pi_no =
                    this.pi_input.pi_no;
                this.inputField.pi[this.pi_field_edit_index].f_qty =
                    this.pi_input.f_qty;
                this.inputField.pi[this.pi_field_edit_index].value =
                    this.pi_input.value;
                this.inputField.pi[this.pi_field_edit_index].u_price =
                    this.pi_input.u_price;
                this.pi_dialog = false;
            } else {
                $.notify("Provide Inv. No. and  PI. No.!", "error");
            }
        },
        addPiRow() {
            if (typeof this.inputField.ilc_nbr == "undefined") {
                $.notify("Please select ILC Nbr. First!", "error");
            }
            if (this.selected) {
                this.inputField.pi.push({
                    inv_no: "",
                    inv_date: "",
                    // item: "",
                    // mbm_order: "",
                    // cm_pi_details_id: "",
                    pi_no: "",
                    // p_date: "",
                    f_qty: "",
                    // unit: "",
                    // byrRef1: "",
                    // byrRef2: "",
                    value: "",
                    u_price: "",
                });
            }
            this.selected = false;
        },
        removePiRow(index) {
            this.inputField.pi.splice(index, 1);

            // if (this.inputField.pi.length !== 1) {
            //     this.inputField.pi.splice(index, 1);
            // }
        },
        getPiInformation(pi_no) {
            axios
                .get("/commercial/import/local_chalan/getPiInformation", {
                    params: {
                        pi_no: pi_no,
                    },
                })
                .then((response) => {
                    if (response.data.type === "success") {
                        this.pi_information = response.data.value;
                    } else {
                        this.pi_information = [];
                    }
                });
        },
        getCountryWisePortData() {
            if (this.inputField.country) {
                axios
                    .get(
                        "/commercial/import/local_chalan/getCountryWisePortData",
                        {
                            params: { cnt_id: this.inputField.country },
                        }
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            if (response.data.value.length == 0) {
                                $.notify(
                                    "This country has no port information!",
                                    "error"
                                );
                            }
                            this.port_list = response.data.value;
                        }
                    });
            }
        },
        // getBankWiseBtbData() {
        //     if (this.inputField.bank) {
        //         axios
        //             .get("/commercial/import/local_chalan/getBankWiseBtbData", {
        //                 params: { bank_id: this.inputField.bank },
        //             })
        //             .then((response) => {
        //                 if (response.data.type === "success") {
        //                     if (response.data.value.length == 0) {
        //                         $.notify(
        //                             "This Bank has no ILC information!",
        //                             "error"
        //                         );
        //                     }
        //                     this.btb_list = response.data.value;
        //                 }
        //             });
        //     }
        // },
        setIlcWiseBtbInfo() {
            this.Accessories_field = false;
            this.Fabric_field = false;
            this.inputField.supplier = "";
            this.inputField.unit = "";
            this.inputField.file = "";
            this.inputField.item = "";
            this.inputField.bank = "";
            this.inputField.total_amend_amount = "";
            if (this.inputField.ilc_nbr) {
                this.resultData.btb_list.forEach((val) => {
                    if (val.id == this.inputField.ilc_nbr) {
                        this.inputField.supplier = val.sup_name;
                        this.inputField.unit = val.hr_unit_short_name;
                        this.inputField.file = val.file_no;
                        this.inputField.item = val.item_name;
                        this.inputField.bank = val.bank_short_name;
                        this.inputField.total_amend_amount =
                            val.total_amend_amount;
                        if (val.item_ids) {
                            val.item_ids.forEach((itemval) => {
                                if (itemval == "1") {
                                    this.Fabric_field = true;
                                } else if (itemval == "2" || itemval == "3") {
                                    this.Accessories_field = true;
                                }
                                // console.log(itemval);
                            });
                        }
                    }
                });

                // axios
                //     .get(
                //         "/commercial/import/local_chalan/getPiDataAtSuggestions",
                //         {
                //             params: {
                //                 // pi_no: text,
                //                 btb_id: this.inputField.ilc_nbr,
                //             },
                //         }
                //     )
                //     .then((response) => {
                //         if (response.data.type === "success") {
                //             this.suggestions.data = response.data.value;

                //             this.selected = true;
                //             // var count_pi_data = 0;
                //             this.inputField.pi = [];
                //             Object.values(this.suggestions.data).forEach(
                //                 (val) => {
                //                     // console.log(val);
                //                     // if (val.pi_no == this.selected_pi_no) {
                //                     // if (count_pi_data == 0) {
                //                     //     pi_data.pi_no = val.pi_no;
                //                     //     pi_data.item = val.item_name;
                //                     //     pi_data.mbm_order = val.order_code;
                //                     //     pi_data.p_date = val.pi_date;
                //                     //     pi_data.color = val.clr_name;
                //                     //     pi_data.f_qty = val.f_qty;
                //                     //     pi_data.unit = val.unit_id
                //                     //         ? parseInt(val.unit_id)
                //                     //         : "";
                //                     //     pi_data.byrRef1 = val.byr_ref1;
                //                     //     pi_data.byrRef2 = val.byr_ref2;
                //                     //     pi_data.value = val.value;
                //                     //     pi_data.u_price = val.u_price;
                //                     // } else {
                //                     this.inputField.pi.push({
                //                         inv_no: "",
                //                         inv_date: "",
                //                         // item: val.item_name,
                //                         // mbm_order: val.order_code,
                //                         cm_pi_details_id: val.cm_pi_details_id,
                //                         pi_no: val.pi_no,
                //                         // p_date: val.pi_date,
                //                         // color: val.clr_name,
                //                         f_qty: val.f_qty,
                //                         // unit: val.unit_id
                //                         //     ? parseInt(val.unit_id)
                //                         //     : "",
                //                         // byrRef1: val.byr_ref1,
                //                         // byrRef2: val.byr_ref2,
                //                         value: val.value,
                //                         u_price: val.u_price,
                //                     });
                //                     // }
                //                     // count_pi_data++;
                //                     // }
                //                 }
                //             );
                //         } else {
                //             this.suggestions.data = [];
                //         }
                //     });
            }
        },

        save() {
            try {
                axios
                    .post(
                        "/commercial/import/local_chalan/store",
                        this.inputField
                    )
                    .then(function (response) {
                        //    console.log(response.data);
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href =
                                    window.location.origin +
                                    "/commercial/import/local_chalan/list";
                            }, 500);
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },

        // addFabricRow() {
        //     this.inputField.fabric.push({
        //         code: "",
        //         color_code: "1234",
        //         color_name: "red",
        //         color_patern: "#pop",
        //         unit_price: "11",
        //         qty_doc: "",
        //         qty_s_revi: "13",
        //     });
        // },
        // removeFabricRow(index) {
        //     if (this.inputField.fabric.length !== 1) {
        //         this.inputField.fabric.splice(index, 1);
        //     }
        //     this.totalFabricQty();
        // },
        // totalFabricQty() {
        //     var combainTotal = 0;
        //     Object.values(this.inputField.fabric).forEach((val) => {
        //         combainTotal += val.qty_doc ? parseFloat(val.qty_doc) : 0;
        //     });
        //     this.inputField.totalFabricQty = combainTotal;
        // },
    },
};
</script>
<style>
.consignment-pi-table .v-select.select-data.vs--single.vs--searchable {
    width: 95px;
}

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}
.consignment-pi-table {
    padding-top: 15px;
    padding-left: 15px;
    padding-right: 15px;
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
