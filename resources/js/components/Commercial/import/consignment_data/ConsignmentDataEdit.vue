<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <input type="hidden" v-model="inputField.import_code" autocomplete="off" />
            <div class="row">
                <div class="col-sm-5">
                    <div class="row">
                        <div class="col-6 pr-1">
                            <div class="form-group has-required has-float-label">
                                <v-select class="select-data" id="ilc_nbr" :filterable="false" disabled
                                    v-model="inputField.ilc_nbr" :options="resultData.btb_list" label="lc_number"
                                    :reduce="(lc_number) => lc_number.id" placeholder="Choose ILC Nbr...">
                                    <template slot="no-options">
                                        Type to search L/C No. ...
                                    </template>
                                </v-select>
                                <label for="ilc_nbr"> ILC NBR </label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" v-model="inputField.lc_status" class="form-control" id="lc_status"
                                    placeholder="L/C Type" readonly />
                                <label for="lc_status">L/C Type :</label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select v-model="
                                                                        inputField.inco_term_id
                                                                    " :options="
                                                                        data.incoterms
                                                                    " label="name" :reduce="
                                                                        (
                                                                            incoterm
                                                                        ) =>
                                                                            incoterm.id
                                                                    " id="inco_term_id" placeholder="Select Incoterms">
                                                                </v-select>
                                <label for="country"> Incoterm </label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" v-model="inputField.hscode" />
                                <label for="hscode">HS Code</label>
                            </div>
                            <div v-if="!epz_ship_mode" class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.country" :options="resultData.countryList"
                                    label="cnt_name" :reduce="(cnt_name) => cnt_name.cnt_id" @input="getCountryWisePortData"
                                    placeholder="Choose Country..."></v-select>

                                <label for="country"> Country </label>
                            </div>
                            <div v-if="!epz_ship_mode && inputField.lc_status !== 'Local'"
                                class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.port" @input="portWiseShipMode"
                                    :options="port_list" label="port_name" :reduce="(port_name) => port_name.id"
                                    placeholder="Choose Port..."></v-select>

                                <label for="port"> Port </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <v-select class="select-data" v-model="inputField.ship_mode" :options="resultData.ship_mode"
                                    label="shipping_mode_name" :reduce="(shipping_mode_name) => shipping_mode_name.id"
                                    @input="shipModeWiseBlDateNameAndField" placeholder="Choose Ship Mode..."></v-select>

                                <label for="ship_mode"> Ship Mode </label>
                            </div>
                            <div v-if="inputField.lc_status === 'Local'">
                                <div v-if="Fabric_field">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.btma_no" class="form-control"
                                            autocomplete="off" />
                                        <label for="btma_no">BTMA No.</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input @change="onBtmaFileChange($event)" type="file" id="btma" ref="btmafile" />
                                        <label :for="'btma'">BTMA</label>
                                    </div>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="inputField.btma_date" class="datepicker form-control"
                                        id="btma_date" autocomplete="off" />
                                    <label for="btma_date">BTMA DT.</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" id="btma_fileName" v-model="inputField.btma_filename"
                                        @click="download('btma')" class="form-control" autocomplete="off"
                                        readonly="readonly" style="cursor: pointer" />
                                    <label :for="'btma_fileName'">BTMA</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" v-model="inputField.mushok_no" class="form-control"
                                        autocomplete="off" />
                                    <label for="mushok_no">Mushok No.</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="date" v-model="inputField.mushok_date" class="datepicker form-control"
                                        id="mushok_date" autocomplete="off" />
                                    <label for="mushok_date">Mushok DT.</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input @change="onMushokFileChange($event)" type="file" id="mushok" ref="mushokfile" />
                                    <label :for="'mushok'">Mushok 6.3</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="text" id="mushok_fileName" v-model="inputField.mushok_fileName"
                                        @click="download('mushok')" class="form-control" autocomplete="off"
                                        readonly="readonly" style="cursor: pointer" />
                                    <label :for="'mushok_fileName'">Mushok 6.3</label>
                                </div>
                            </div>
                            <div v-if="epz_ship_mode" class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.epz_id" :options="resultData.epz_list"
                                    label="name" :reduce="(name) => name.id" placeholder="Choose EPZ..."></v-select>

                                <label for="epz_id"> EPZ </label>
                            </div>
                            <div v-if="!epz_ship_mode && inputField.lc_status !== 'Local'"
                                class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.ship_co"
                                    :options="resultData.shipping_company" label="short_name"
                                    :reduce="(short_name) => short_name.id" placeholder="Choose Ship. Co..."></v-select>
                                <label for="ship_co">Ship. Co.</label>
                            </div>
                            <div v-if="inputField.lc_status !== 'Local'" class="form-group has-required has-float-label">
                                <v-select class="select-data" v-model="inputField.freight" :options="['Collect', 'Prepaid']"
                                    placeholder="Choose Freight..."></v-select>

                                <label for="freight"> Freight </label>
                            </div>
                            <div v-if="inputField.freight === 'Collect'" class="form-group has-required has-float-label">
                                <input type="number" v-model="inputField.freight_charge" class="form-control"
                                    autocomplete="off" />

                                <label for="freight-charge">
                                    Freight Charge
                                </label>
                            </div>
                            <div v-if="inputField.lc_status !== 'Local' && !truck_ship_mode"
                                class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.mother_vessel"
                                    :options="resultData.vesselList" label="vessel_name"
                                    :reduce="(vessel_name) => vessel_name.id"
                                    placeholder="Choose Mother Vessel..."></v-select>

                                <label for="mother_vessel">{{ air_ship_mode ? 'Airline' : 'Mother Vessel' }}</label>
                            </div>
                            <div v-if="!epz_ship_mode && !road_ship_mode && inputField.lc_status !== 'Local' && !truck_ship_mode"
                                class="form-group has-float-label">
                                <input type="text" v-model="inputField.mother_voyage_no" class="form-control"
                                    autocomplete="off" />
                                <label for="res_no">{{ air_ship_mode ? 'Flight No.' : 'Mother voyage No.' }}</label>
                            </div>
                            <div v-if="inputField.lc_status !== 'Local' && !truck_ship_mode && !air_ship_mode"
                                class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.mother_vessel1"
                                    :options="resultData.vesselList" label="vessel_name"
                                    :reduce="(vessel_name) => vessel_name.id"
                                    placeholder="Choose Feeder Vessel..."></v-select>

                                <label for="mother_vessel1">Feeder Vessel</label>
                            </div>
                            <div v-if="!epz_ship_mode && !road_ship_mode && inputField.lc_status !== 'Local' && !truck_ship_mode && !air_ship_mode"
                                class="form-group has-float-label">
                                <input type="text" v-model="inputField.feeder_voyage_no" class="form-control"
                                    autocomplete="off" />
                                <label for="res_no">Feeder voyage No.</label>
                            </div>
                            <div v-if="inputField.lc_status === 'Local'">
                                <div class="form-group has-float-label">
                                    <input type="text" id="bank_guarantee_no" v-model="inputField.bank_guarantee_no"
                                        class="form-control" autocomplete="off" placeholder="Enter Bank Guarantee No." />
                                    <label for="bank_guarantee_no">Bank Guarantee No</label>
                                </div>
                                <div class="form-group has-float-label">
                                    <input type="date" id="bank_guarantee_date" v-model="inputField.bank_guarantee_date"
                                        class="form-control" autocomplete="off" placeholder="Enter Bank Guarantee Date." />
                                    <label for="bank_guarantee_date">Bank Guarantee Date</label>
                                </div>
                            </div>
                            <a type="button" class="btn btn-sm btn-primary text-white col-12" v-if="!air_ship_mode"
                                @click="dialog = true">Container
                                <i class="ace-icon fa fa-plus bigger-120"></i></a>
                            <table v-if="!air_ship_mode && Object.values(inputField.container).length > 0"
                                class="mt-1 table table-hover table-sm table-bordered" style="text-align: center">
                                <thead>
                                    <tr>
                                        <th scope="col">
                                            Container
                                            <span v-if="inputField.fcl == 1">
                                                (FCL)
                                            </span>
                                            <span v-if="inputField.fcl == 0">
                                                (LCL)
                                            </span>
                                        </th>
                                        <th scope="col">Size</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="( container_data, index ) in inputField.container" :key="index">
                                        <td style="height: 26px;">{{ container_data.container_name }}</td>
                                        <td style="height: 26px;">{{ container_data.container_size }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-6 pl-1">
                            <div class="form-group has-float-label">
                                <input type="date" v-model="inputField.doc_entry_date" class="datepicker form-control"
                                    id="doc_entry_date" autocomplete="off" readonly />
                                <label for="doc_entry_date">Doc Entry Date :</label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="doc_no" v-model="inputField.transport_doc_no" class="form-control"
                                    autocomplete="off"
                                    :placeholder="inputField.lc_status === 'Local' ? 'Enter Delivery Challan No.' : 'Enter Transport Doc No.Master BL'" />
                                <label for="doc_no" v-if="inputField.lc_status === 'Local'">
                                    Delivery Challan #
                                </label>
                                <label for="doc_no" v-else-if="air_ship_mode">
                                    Air Waybill #
                                </label>
                                <label for="doc_no" v-else>
                                    Master BL #
                                </label>
                            </div>
                            <div v-if="inputField.lc_status !== 'Local'" class="form-group has-float-label">
                                <input type="text" id="doc_ref" v-model="inputField.transport_doc_ref" class="form-control"
                                    autocomplete="off" placeholder="Enter Transport Doc Ref." />
                                <label for="doc_ref">{{ air_ship_mode ? 'House AWB #' : 'House BL #' }}</label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="date" v-model="inputField.transport_doc_date" class="datepicker form-control"
                                    id="doc_date" autocomplete="off" />
                                <label for="doc_date">{{ doc_date }}</label>
                            </div>

                            <div class="row my-0">
                                <div class="col py-0 pr-1">
                                    <div class="form-group has-float-label" :class="inputField.item.toLowerCase().includes('fab') ? 'has-required' : ''">
                                        <input type="number" v-model="inputField.weight" class="form-control" id="weight"
                                            autocomplete="off" />
                                        <label for="weight">Weight(KG)</label>
                                    </div>
                                </div>
                                <div class="col py-0 pl-1">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="inputField.cbm" class="form-control" id="cbm"
                                            autocomplete="off" />
                                        <label for="cbm">CBM</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row my-0">
                                <div class="col-6 py-0 pr-1">
                                    <div class="form-group has-required has-float-label">
                                        <input type="number" id="package" v-model="inputField.package" class="form-control"
                                            autocomplete="off" />
                                        <label for="package">Package Qty</label>
                                    </div>
                                </div>
                                <div class="col-6 py-0 pl-1">
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="inputField.pkg_uom_id"
                                            :options="resultData.uomList" label="measurement_short_name"
                                            :reduce="(measurement_short_name) => measurement_short_name.id"
                                            placeholder="UOM">
                                        </v-select>

                                        <label for="pkg_uom_id">UOM</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row my-0">
                                <div class="col-6 py-0 pr-1">
                                    <div class="form-group has-float-label">
                                        <input id="pkg_value" type="number" v-model="inputField.pkg_value"
                                            class="form-control" autocomplete="off" @input="checkTotalvalue" />
                                        <label for="pkg_value">Consign Value</label>
                                    </div>
                                </div>
                                <div class="col-6 py-0 pl-1">
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="inputField.pkg_currency_id"
                                            :options="resultData.currencyList" label="currency_name"
                                            :reduce="(currency_name) => currency_name.id" placeholder="Currency">
                                        </v-select>

                                        <label for="pkg_currency_id">Currency</label>
                                    </div>
                                </div>
                            </div>

                            <div v-if="Fabric_field">
                                <div class="row my-0">
                                    <div class="col-6 py-0 pr-1">
                                        <div class="form-group has-float-label">
                                            <input type="number" v-model="inputField.fab_qty" class="form-control"
                                                autocomplete="off" @input="checkTotalQuantity" />
                                            <label for="fab_qty">Fab Qty</label>
                                        </div>
                                    </div>
                                    <div class="col-6 py-0 pl-1">
                                        <div class="form-group has-float-label">
                                            <v-select class="select-data" v-model="inputField.f_uom"
                                                :options="resultData.uomList" label="measurement_short_name"
                                                :reduce="(measurement_short_name) => measurement_short_name.id"
                                                placeholder="UOM">
                                            </v-select>

                                            <label for="f_uom">UOM</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="row my-0">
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
                                                            </div> -->
                            </div>

                            <!-- <div v-if="Accessories_field">
                                                            <div class="row my-0">
                                                                <div class="col-6 py-0 pr-1">
                                                                    <div class="form-group has-float-label">
                                                                        <input type="number" v-model="inputField.acc_qty" class="form-control"
                                                                            autocomplete="off" @input="checkTotalQuantity" />
                                                                        <label for="acc_qty">Acc Qty</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 py-0 pl-1">
                                                                    <div class="form-group has-float-label">
                                                                        <v-select class="select-data" v-model="inputField.acc_uom"
                                                                            :options="resultData.uomList" label="measurement_short_name"
                                                                            :reduce="(measurement_short_name) => measurement_short_name.id"
                                                                            placeholder="UOM">
                                                                        </v-select>

                                                                        <label for="acc_uom">UOM</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div> -->
                            <div class="form-group has-float-label">
                                <input type="text" id="inv_no" v-model="inputField.inv_no" class="form-control"
                                    autocomplete="off" />
                                <label for="inv_no">Invoice No.</label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="date" id="inv_date" v-model="inputField.inv_date" class="form-control"
                                    autocomplete="off" />
                                <label for="inv_date">Invoice Date</label>
                            </div>
                            <div v-if="inputField.lc_status !== 'Local'" class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputField.doc_type"
                                    :options="resultData.document_type" placeholder="Choose Doc Type..."></v-select>

                                <label for="doc_type">Doc Type </label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="date" v-model="inputField.doc_recv_date" class="datepicker form-control"
                                    id="doc_recv_date" autocomplete="off" />
                                <label for="doc_recv_date">Non Nego Rcvd Date :</label>
                            </div>
                            <div class="form-group has-float-label" v-if="inputField.lc_status == 'Local'">
                                <input type="date" v-model="inputField.delivery" class="form-control" autocomplete="off"
                                    style="background: darkorange; border-color: navy;" />
                                <label for="delivery" data-toggle="tooltip" data-placement="top"
                                    style="color: black!important; background: white;">Delivery
                                    <i class="fa fa-question-circle-o" aria-hidden="true"></i></label>
                            </div>
                            <div class="form-group has-float-label">
                                <textarea id="comments" v-model="inputField.comments" placeholder="Enter Comments..." style="
                                                border-radius: 6px;
                                                border: 1px solid #d7dbda;
                                                height: 35px;
                                                border-color: #d7dbda;
                                                width: 100%;
                                                padding: 5px 12px;
                                            " autocomplete="off" rows="1"></textarea>
                                <label for="comments">Comments</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-7">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col pr-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.total_amend_amount" class="form-control"
                                            autocomplete="off" readonly="readonly"
                                            :style="totalQtyCheck ? 'background: red;' : ''" />
                                        <label for="total_amend_amount">Total Qty</label>
                                    </div>
                                </div>
                                <div class="col pl-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.total_amend_value" class="form-control"
                                            autocomplete="off" readonly="readonly"
                                            :style="totalValueCheck ? 'background: red;' : ''" />
                                        <label for="total_amend_value">T L/C value</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col pr-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.file" class="form-control" autocomplete="off"
                                            readonly="readonly" />

                                        <label for="file"> File </label>
                                    </div>
                                </div>
                                <div class="col pl-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.unit" class="form-control" autocomplete="off"
                                            readonly="readonly" />
                                        <label for="unit">Unit</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="row">
                                <div class="col pr-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.item" class="form-control" autocomplete="off"
                                            readonly="readonly" />
                                        <label for="item">Item</label>
                                    </div>
                                </div>
                                <div class="col pl-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="inputField.bank" class="form-control" autocomplete="off"
                                            readonly="readonly" />
                                        <label for="bank">Bank</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 0px">
                        <div class="col-sm-3" style="padding-top: 0px">
                            <div class="form-group has-float-label">
                                <input type="text" v-model="inputField.pre_imp_con_value" class="form-control"
                                    autocomplete="off" readonly="readonly" />
                                <label for="pre_imp_con_value">PRE IMP CON Value</label>
                            </div>
                        </div>
                        <div class="col-sm-3" style="padding-top: 0px">
                            <div class="form-group has-float-label">
                                <input type="text" v-model="inputField.bbk_reference_no" class="form-control"
                                    autocomplete="off" readonly="readonly" />
                                <label for="bbk_reference_no">BD Bank Ref.#</label>
                            </div>
                        </div>
                        <div class="col-sm-3" style="padding-top: 0px">
                            <div class="form-group has-float-label">
                                <input type="text" v-model="inputField.insurance_cover_no" class="form-control"
                                    autocomplete="off" readonly="readonly" />
                                <label for="insurance_cover_no">Insurance Cover #</label>
                            </div>
                        </div>
                        <div class="col-sm-3" style="padding-top: 0px">
                            <div class="form-group has-float-label">
                                <input type="text" v-model="inputField.supplier" class="form-control" autocomplete="off"
                                    readonly="readonly" />
                                <label for="supplier">Supplier</label>
                            </div>
                        </div>
                    </div>
                    <hr />
                    <!-- <div class="row">
                        <div class="col-4 pb-0">
                            <div class="form-group has-float-label">
                                <v-select @input="onInputPiTypeChange" class="select-data" v-model="inputField.pi_type"
                                    :options="[{ label: 'System PI', value: 0 }, { label: 'Manual PI', value: 1 }]"
                                    label="label" :reduce="(label) => label.value" placeholder="Choose PI Type..."
                                    :disabled='resultData.import_master.delivery != null'>
                                </v-select>

                                <label for="pi_type">PI Type</label>
                            </div>
                        </div>
                    </div>
                    <hr /> -->
                    <div v-if="inputField.pi_type == 0">
                        <a type="button" class="btn btn-sm btn-outline-success"
                            :disabled='resultData.import_master.delivery != null' @click="addPiInfo">
                            <i class="ace-icon fa fa-plus bigger-120"></i> Add New
                            PI
                        </a>
                        <div class="row consignment-pi-table table-responsive" style="height: 340px; width: auto">
                            <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">PI. No.</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">Value</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(pi_data, index) in inputField.pi" :key="index">
                                        <td>
                                            <button class="btn btn-xs btn-outline-danger"
                                                :disabled='resultData.import_master.delivery != null'
                                                @click="removePiRow(index)">
                                                <i class="ace-icon fa fa-trash">
                                                </i>
                                            </button>
                                        </td>

                                        <td>
                                            <a href="#" @click="editPiInfo(pi_data, index)">
                                                {{ pi_data.pi_no }}
                                            </a>
                                        </td>
 
                                        <td>
                                            {{ pi_data.imp_qty }}
                                        </td>

                                        <td>
                                            {{ pi_data.imp_value }}
                                        </td>
                                    </tr>
                                    <tr v-if="inputField.pi.length > 0">
                                        <td colspan="2">Total</td>
                                        <td :style="(Number(inputField.fab_qty || 0) < all_pi_fabric_imp_qty) ? 'background: red;' : ''">
                                            {{ all_pi_fabric_imp_qty }} (Fab)
                                        </td>
                                        <td :style="(Number(inputField.pkg_value||0) < all_pi_imp_value) ? 'background: red;' : ''">
                                            {{ all_pi_imp_value }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- <div v-if="inputField.pi_type == 1">
                        <div class="row consignment-pi-table table-responsive" style="height: 340px; width: auto">
                            <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 50px">
                                            <button class="btn btn-xs btn-outline-success" @click="addManualPiRow"
                                                :disabled='resultData.import_master.delivery != null'>
                                                <i class="ace-icon fa fa-plus"></i>
                                            </button>
                                        </th>
                                        <th scope="col" style="width: 100px;">PI. No.</th>
                                        <th scope="col" style="width: 100px;">Item</th>
                                        <th scope="col" style="width: 100px;">Color</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">UOM</th>
                                        <th scope="col">Value</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(manual_pi_data, index) in inputField.manual_pi" :key="index">
                                        <td>
                                            <button class="btn btn-xs btn-outline-danger" @click="removeManualPiRow(index)"
                                                :disabled='resultData.import_master.delivery != null'>
                                                <i class="ace-icon fa fa-trash">
                                                </i>
                                            </button>
                                        </td>
                                        <td>
                                            <v-select class="select-data " v-model="manual_pi_data.pi_id"
                                                :options="manual_pi" label="pi_no" :reduce="(pi) => pi.id"
                                                placeholder="PI..." autocomplete="off"
                                                style="width: 100px;text-align: center;"
                                                :disabled='resultData.import_master.delivery != null'>
                                            </v-select>
                                        </td>
                                        <td>
                                            <v-select class="select-data " v-model="manual_pi_data.item_id"
                                                :options="item_list" label="item_name" :reduce="(item) => item.id"
                                                placeholder="item..." autocomplete="off"
                                                style="width: 100px;text-align: center;"
                                                :disabled='resultData.import_master.delivery != null'>
                                            </v-select>
                                        </td>
                                        <td>
                                            <v-select class="select-data " v-model="manual_pi_data.clr_id"
                                                :options="color_list" label="clr_name" :reduce="(color) => color.clr_id"
                                                placeholder="color..." autocomplete="off"
                                                style="width: 100px;text-align: center;"
                                                :disabled='resultData.import_master.delivery != null'>
                                            </v-select>
                                        </td>
                                        <td>
                                            <input type="number" v-model="manual_pi_data.imp_qty" class="p-0 form-control"
                                                style="width: 50px;    text-align: center;" autocomplete="off"
                                                :disabled='resultData.import_master.delivery != null' />
                                        </td>
                                        <td>
                                            <v-select class="select-data " v-model="manual_pi_data.imp_uom"
                                                :options="resultData.uomList" label="measurement_short_name"
                                                :reduce="(measurement_short_name) => measurement_short_name.id"
                                                placeholder="UOM" autocomplete="off"
                                                :disabled='resultData.import_master.delivery != null'>
                                            </v-select>
                                        </td>
                                        <td>
                                            <input type="number" v-model="manual_pi_data.imp_value" class="p-0 form-control"
                                                style="width: 50px;    text-align: center;" autocomplete="off"
                                                :disabled='resultData.import_master.delivery != null' />
                                        </td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div> -->
                    <div class="row my-0" v-if="resultData.import_master.status == '0'">
                        <div class="col-sm-12 py-0">
                            <div class="submit-invoice invoice-save-btn pull-right">
                                <button type="button" class="btn btn-outline-success" :disabled="btnLoader" @click="update(1)">
                                    <i class="fa " :class="btnLoader && Number(btnType) === 1 ? 'fa-spinner fa-spin' : 'fa-save'"></i> Update & Confirm
                                </button>
                            </div>
                            <div class="submit-invoice invoice-save-btn pull-right mr-1">
                                <button type="button" class="btn btn-outline-success" :disabled="btnLoader" @click="update(0)">
                                    <i class="fa "  :class="btnLoader && Number(btnType) !== 1 ? 'fa-spinner fa-spin' : 'fa-save'"></i> Update As Draft
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <v-app>
            <!-- container  modal -->
            <v-dialog v-model="dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            Container Information
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="inputField.fcl"
                                            :options="[{ label: 'FCL', value: 1 }, { label: 'LCL', value: 0 },]"
                                            label="label" :reduce="(label) => label.value"
                                            placeholder="Choose Container Type..."></v-select>

                                        <label for="fcl">Container Type</label>
                                    </div>
                                </div>
                                <div class="col-6"></div>
                            </div>
                            <div class="row consignment-pi-table table-responsive mt-1" style="height: 320px; width: auto">
                                <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 50px">
                                                <button class="btn btn-xs btn-outline-success" @click="addContainerRow">
                                                    <i class="ace-icon fa fa-plus"></i>
                                                </button>
                                            </th>
                                            <th scope="col">Container</th>
                                            <th scope="col">Size</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr v-for="(container_data, index) in inputField.container" :key="index">
                                            <td>
                                                <button class="btn btn-xs btn-outline-danger"
                                                    @click="removeContainerRow(index)">
                                                    <i class="ace-icon fa fa-trash">
                                                    </i>
                                                </button>
                                            </td>

                                            <td>
                                                <input type="text" v-model="container_data.container_name"
                                                    class="form-control" autocomplete="off" />
                                            </td>
                                            <td>
                                                <input type="text" v-model="container_data.container_size"
                                                    class="form-control" autocomplete="off" />
                                            </td>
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
                        <v-btn color="blue darken-1" @click="dialog = false">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- container modal -->
            <!-- PI modal -->
            <!-- <v-dialog v-model="pi_dialog" persistent max-width="80%">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            {{ pi_dialog_header_title }}
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <div class="row mx-1" style="margin-top: 0px">
                            <div class="row" style="margin-top: 8px">
                                <div class="col">

                                    <div class="form-group has-required has-float-label">
                                        <vue-autosuggest v-model="pi_input.pi_no" :suggestions="filteredOptions"
                                            @focus="focusMe" @click="clickHandler" @input="onInputChange"
                                            @selected="onSelected" :get-suggestion-value="getSuggestionValue"
                                            :input-props="{ id: 'autosuggest__input', class: 'form-control', disabled: pi_dialog_done_btn_for_edit }">
                                            <div slot-scope="{ suggestion }" style="display: flex; align-items: center;">
                                                <div style="{ display: 'flex', color: 'navyblue' }">
                                                    {{
                                                        suggestion.item.pi_no
                                                    }}
                                                </div>
                                            </div>
                                        </vue-autosuggest>
                                        <label for="pi_no">PI. No.</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="pi_input.f_qty" class="form-control"
                                            autocomplete="off" readonly />
                                        <label for="f_qty">Total Invoice Qty</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="pi_input.u_price" class="form-control"
                                            autocomplete="off" readonly />
                                        <label for="u_price">Total PI Unit Price</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="pi_input.pi_qty" class="form-control"
                                            autocomplete="off" readonly />
                                        <label for="pi_qty">Total Pi Qty</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="pi_input.total_inv_value" class="form-control"
                                            autocomplete="off" readonly />
                                        <label for="total_inv_value">Total PI Value</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="number" v-model="pi_input.value" class="form-control"
                                            autocomplete="off" readonly />
                                        <label for="value">Total Invoice Value</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row consignment-pi-table table-responsive pt-0" style="height: 350px; width: auto">
                                <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                    <thead>
                                        <tr class="sticky-top" style="background: aliceblue;">
                                            <th scope="col">
                                                <input type="checkbox" id="check" v-model="check_all_pi" :value="false"
                                                    @change="check_all_pi_data(pi_information)"
                                                    :disabled='resultData.import_master.delivery != null' />
                                            </th>
                                            <th scope="col">Item</th>
                                            <th scope="col">Color</th>
                                            <th scope="col">Size</th>
                                            <th scope="col">Country</th>
                                            <th scope="col">Tape Color</th>
                                            <th scope="col">Length</th>
                                            <th scope="col">PC Nine</th>
                                            <th scope="col">Shade</th>
                                            <th scope="col">Brand</th>
                                            <th scope="col">Tex</th>
                                            <th scope="col">DESC.</th>
                                            <th scope="col">CONS.</th>
                                            <th scope="col">PI PRICE</th>
                                            <th scope="col">PI QTY</th>
                                            <th scope="col">UOM</th>
                                            <th scope="col">PI VALUE</th>
                                            <th scope="col" style="width: 110px">IMP VALUE</th>
                                            <th scope="col">
                                                Previous Inv. Qty
                                            </th>
                                            <th scope="col">
                                                Remaining qty
                                            </th>
                                            <th scope="col" style="width: 110px">
                                                QTY
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr v-if="parseFloat(pi_freight_charge) > 0">
                                            <td></td>
                                            <td>Freight Charge</td>
                                            <td colspan="19" class="text-left">{{ pi_freight_charge }}</td>
                                        </tr>
                                        <tr v-for="(pi_info_data, index) in pi_information" :key="index">
                                            <td>
                                                <input type="checkbox" id="check" v-model="pi_info_data.check"
                                                    :value="false" @change="calculatePiInfo(pi_information)"
                                                    :disabled='resultData.import_master.delivery != null' />
                                            </td>
                                            <td>
                                                {{ pi_info_data.item_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.clr_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.mr_product_size_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.country_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.tape_color }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.size_length }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.pc_nine }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.shade_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.brand }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.tex_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.stl_description }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.construction }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.pi_unit_price }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.pi_qty }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.measurement_short_name }}
                                            </td>
                                            <td>
                                                {{ pi_info_data.pi_value }}
                                            </td>
                                            <td>
                                                <input type="number" @input="calculateTotalImpValue(pi_information, pi_info_data)"
                                                    v-model="pi_info_data.imp_value" class="p-0 form-control"
                                                    style="width: 60px;    text-align: center;" autocomplete="off"
                                                    :readonly="pi_info_data.check ? false : true"
                                                    :disabled='resultData.import_master.delivery != null' />
                                            </td>
                                            <td>
                                                {{ parseFloat(pi_info_data.pre_imp_qty == null || isNaN(pi_info_data.pre_imp_qty) ? 0 : parseFloat(pi_info_data.pre_imp_qty)).toFixed(2) }}
                                            </td>
                                            <td>
                                                {{ parseInt(pi_info_data.pi_qty ? pi_info_data.pi_qty : 0) -
                                                    parseInt(pi_info_data.pre_imp_qty ? pi_info_data.pre_imp_qty : 0) -
                                                    parseInt(pi_info_data.qty ? pi_info_data.qty : 0) }}
                                            </td>
                                            <td>
                                                <input type="number" @input="calculatePiImpQty(pi_information, pi_info_data)"
                                                    v-model="pi_info_data.qty" class="p-0 form-control"
                                                    style="width: 60px;    text-align: center;" autocomplete="off"
                                                    :readonly="pi_info_data.check ? false : true"
                                                    :disabled='resultData.import_master.delivery != null' />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </v-card-text>
                    <v-card-actions class="mt-5">
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="pi_dialog = false">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" style="color: white" v-if="pi_dialog_done_btn_for_add"
                            @click="savePiInfo(pi_information)">
                            Done
                        </v-btn>
                        <v-btn color="blue darken-1" style="color: white" v-if="pi_dialog_done_btn_for_edit"
                            @click="updatePiInfo(pi_information)">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog> -->
            <!-- PI modal -->

            <div id="right_modal_item" v-if="pi_dialog" role="dialog" aria-labelledby="right_modal_item"
                class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row">
                                <div class="col-md-5 d-flex pb-0">
                                    <a class="view prev_btn-job" @click="pi_dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                        data-placement="top" title="" data-original-title="Back to BTB List">
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                        {{ pi_dialog_header_title }}
                                    </h5>
                                </div>
                                <div class='col-md-7 pb-0 d-flex justify-content-end'>

                                    <div class="col-md-3 col-sm-4 p-0">
                                        <div class="form-group has-required has-float-label mb-0 mr-3">
                                            <v-select v-model="pi_input.pi_id" :options="suggestions.data" label="pi_no" :disabled="pi_field_edit_index !== null ? true : false"
                                                    :reduce="(file) =>file.id" id="pi_no" @input="getPiInformation()" placeholder="Search PI No. ... ...">
                                            </v-select>
                                            <label for="pi_no">PI No.</label>
                                        </div>
                                    </div>
                                    <button type="buton" class="btn btn-sm btn-outline-success" @click="pi_field_edit_index !== null ? updatePiInfo() : savePiInfo()"><i class="fa fa-check-circle"></i>Confirm</button>
                                </div>
                            </div>

                        </div>
                        <div class="modal-body" style="padding-top: 0">
                            <div class="col-md-12 my-scroll p-0" style="height: calc(100vh - 100px);">
                                <table class="table table-sm table-bordered w-100 item-table">
                                    <thead class="bg-primary">
                                        <tr class="text-center">
                                            <th>
                                                <div class="checkboxes__item">
                                                <label class="checkbox style-c">
                                                    <input type="checkbox" v-model="check_all_item" @change="checkAllItem()"/>
                                                    <div class="checkbox__checkmark"></div>
                                                    <div class="checkbox__body"></div>
                                                </label>
                                                </div>
                                            </th>
                                            <th>Sl</th>
                                            <template v-if="columns.length">
                                                <th v-for="(column,index) in columns" :key="index" v-show="column.visible">{{ column.name }}</th>
                                            </template>
                                            <th>PI Qty</th>
                                            <th>PI Price</th>
                                            <th>PI Value</th>
                                            <th>Prev. Imp. Qty</th>
                                            <th>Prev. Imp. Value</th>
                                            <th>Imp Qty</th>
                                            <th>Imp Price</th>
                                            <th>Imp Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="pi_information.length">
                                            <template v-for="(item,i) in pi_information">
                                                <tr>
                                                    <td>
                                                        <div class="checkboxes__item">
                                                            <label class="checkbox style-c">
                                                                <input type="checkbox" v-model="item.checked" @change="checkItemRecords(item)"/>
                                                                <div class="checkbox__checkmark"></div>
                                                                <div class="checkbox__body"></div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td :colspan="columns.filter(col => col.visible).length+9">
                                                        <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                                                            @click="item.expand = !item.expand"
                                                            :class="item.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                                                            <i :class="item.expand ? 'fa fa-minus-square' : 'fa fa-plus-square'"></i>
                                                        </button>
                                                        <b>Item: {{ item.item_name }}&nbsp; UOM: {{ item.uom_name }}&nbsp; Construction: {{ item.construction }}</b>
                                                    </td>
                                                </tr>
                                                <tr v-for="(record,j) in item.details" :key="`${i}_${j}_records`" class="text-center" v-show="item.expand">
                                                    <td>
                                                        <div class="checkboxes__item">
                                                        <label class="checkbox style-c">
                                                            <input type="checkbox" :id="`${i}_${j}_row_check`" v-model="record.checked"/>
                                                            <div class="checkbox__checkmark"></div>
                                                            <div class="checkbox__body"></div>
                                                        </label>
                                                        </div>
                                                    </td>
                                                    <td>{{ j+1 }}</td>
                                                    <template v-if="columns.length">
                                                        <td v-for="(column,index) in columns" :key="`${i}_${j}_${index}`" v-show="column.visible">{{ record[column.key] }}</td>
                                                    </template>
                                                    <td>{{ record.pi_qty }}</td>
                                                    <td>{{ record.pi_price }}</td>
                                                    <td>{{ record.pi_value }}</td>
                                                    <td>{{ record.prev_imp_qty }}</td>
                                                    <td>{{ record.prev_imp_value }}</td>
                                                    <td class="table-success">
                                                        <input type="text" :disabled="!record.checked" v-model.number="record.imp_qty" @input="recordRowCalculation(record,item,1)" :id="`${i}_${j}_imp_qty`" style="width: 80px !important;" class="form-control form-control-sm text-center bg-white">
                                                    </td>
                                                    <td class="table-info">
                                                        <input type="text" :disabled="!record.checked" v-model.number="record.imp_price" @input="recordRowCalculation(record,item,1)" :id="`${i}_${j}_imp_price`" style="width: 80px !important;" class="form-control form-control-sm text-right bg-white">
                                                    </td>
                                                    <td class="table-primary">
                                                        <input type="text" :disabled="!record.checked" v-model.number="record.imp_value" @input="recordRowCalculation(record,item,2)" :id="`${i}_${j}_imp_value`" style="width: 80px !important;" class="form-control form-control-sm text-right  bg-white">
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                    </tbody>
                                    <tfoot>
                                        <tr class="text-center font-weight-bold sticky-footer">
                                            <td :colspan="columns.filter(col => col.visible).length+2">Total</td>
                                            <td>{{ total_pi_qty }}</td>
                                            <td>{{ total_pi_price }}</td>
                                            <td>{{ total_pi_value }}</td>
                                            <td>{{ total_prev_imp_qty }}</td>
                                            <td>{{ total_prev_imp_value }}</td>
                                            <td>{{ total_imp_qty }}</td>
                                            <td>{{ total_imp_price }}</td>
                                            <td>{{ total_imp_value }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </v-app>
    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "Consignment_Data_Entry",
    data() {
        return {
            epz_ship_mode: false,
            air_ship_mode: false,
            truck_ship_mode: false,
            road_ship_mode: false,
            btnType: null,
            btnLoader: false,
            doc_date: "B.L. Date",
            dialog: false,
            pi_dialog: false,
            pi_dialog_header_title: "",
            pi_dialog_done_btn_for_add: false,
            pi_dialog_done_btn_for_edit: false,
            pi_field_edit_index: false,
            resultData: [],
            port_list: [],
            pi_information: [],
            totalQtyCheck: false,
            totalValueCheck: false,
            totalPiInputedQtyCheck: false,
            totalPiInputedValueCheck: false,
            totalPiValue: "",
            pi_freight_charge: 0,
            check_all_pi: false,
            totalPiQuantity: 0,
            total_inputed_qty: 0,
            total_inputed_value: 0,
            inputField: {
                import_master_id: "",
                pkg_currency_id: "",
                pkg_uom_id: "",
                f_uom: "",
                f_currency: "",
                acc_uom: "",
                acc_currency: "",
                import_code: "",
                inco_term_id:"",
                hscode:"",
                ilc_nbr: "",
                country: "",
                epz_id: "",
                port: "",
                ship_mode: "",
                ship_co: "",
                freight: "",
                freight_charge: 0,
                doc_type: "",
                mother_vessel1: "",
                mother_vessel: "",
                doc_entry_date: "",
                transport_doc_no: "",
                transport_doc_ref: "",
                transport_doc_date: "",
                weight: "",
                cbm: "",
                package: "",
                mother_voyage_no: "",
                feeder_voyage_no: "",
                fab_qty: "",
                f_value: "",
                acc_qty: "",
                acc_value: "",
                fcl: "",
                pi: [],
                container: [],
                btmafile: null,
                mushokfile: null,
                pi_type: 0,
                manual_pi: [],
                comments: "",
                pre_imp_con_value: null,
            },
            pi_input:
            {
                pi_id: "",
                pi_no: "",
                pi_price: "",
                fabric_qty: "",
                pi_qty: "",
                pi_value: "",
                imp_qty: "",
                imp_price:"",
                imp_value: "",
                prev_imp_qty: "",
                prev_imp_value: "",
            },

            query: "",
            selected: false,
            selected_pi_no: "",
            suggestions: { data: [] },
            Fabric_field: false,
            Accessories_field: false,
            from_uom: null,
            to_uom: null,
            item_list: [],
            color_list: [],
            manual_pi: [],
            columns:[],
            check_all_item:true
        };
    },

    props: ["data"],

    mounted() { },
    created() {
        this.resultData = this.data;
        this.inputField.import_code = this.resultData.importCode;
        this.inputField.import_master_id = this.resultData.import_master.id;

        this.inputField.ilc_nbr = this.resultData.import_master.btb_master_id;
        this.inputField.inco_term_id = this.resultData.import_master.inco_term_id;
        this.inputField.hscode = this.resultData.import_master.hscode;
        this.setIlcWiseBtbInfo();
        this.inputField.country =
            this.resultData.import_master.country_id != 0
                ? parseInt(this.resultData.import_master.country_id)
                : "";
        this.getCountryWisePortData();
        this.inputField.port =
            this.resultData.import_master.port_id != 0
                ? this.resultData.import_master.port_id
                : "";
        this.inputField.ship_mode = this.resultData.import_master.ship_mode_id;
        this.inputField.lc_status = this.resultData.lc_status;
        this.inputField.ship_co =
            this.resultData.import_master.ship_company_id != 0
                ? parseInt(this.resultData.import_master.ship_company_id)
                : null;
        this.inputField.freight = this.resultData.import_master.freight;
        this.inputField.freight_charge =
            this.resultData.import_master.freight_charge;
        this.inputField.doc_type = this.resultData.import_master.doc_type;
        this.inputField.mother_vessel1 = parseInt(
            this.resultData.import_master.vessel_id_1
        );
        this.inputField.mother_vessel = parseInt(
            this.resultData.import_master.vessel_id
        );
        this.inputField.pkg_uom_id = this.resultData.import_master.pkg_uom_id;
        this.inputField.pkg_value = this.resultData.import_master.pkg_value;
        this.inputField.pkg_currency_id = this.resultData.import_master
            .pkg_currency_id
            ? parseInt(this.resultData.import_master.pkg_currency_id)
            : "";
        this.inputField.doc_entry_date = this.resultData.import_master.doc_entry_date;
        this.inputField.transport_doc_no =
            this.resultData.import_master.transp_doc_no1;
        this.inputField.transport_doc_ref =
            this.resultData.import_master.transp_doc_no2;
        this.inputField.transport_doc_date =
            this.resultData.import_master.transp_doc_date;
        this.inputField.weight = this.resultData.import_master.weight;
        this.inputField.cbm = this.resultData.import_master.cubic_measurement;
        this.inputField.package = this.resultData.import_master.package;
        this.inputField.bank_guarantee_no = this.resultData.import_master.bank_guarantee_no;
        this.inputField.bank_guarantee_date = this.resultData.import_master.bank_guarantee_date;
        this.inputField.mother_voyage_no =
            this.resultData.import_master.mother_voyage_vessel_no;
        this.inputField.feeder_voyage_no =
            this.resultData.import_master.feeder_voyage_vessel_no;

        this.inputField.fab_qty = this.resultData.import_master.fab_qty;
        this.inputField.f_uom = this.resultData.import_master.fab_uom_id;
        this.inputField.f_value = this.resultData.import_master.fab_value;
        this.inputField.f_currency = this.resultData.import_master
            .fab_currency_id
            ? parseInt(this.resultData.import_master.fab_currency_id)
            : "";

        this.inputField.acc_qty = this.resultData.import_master.acc_qty;
        this.inputField.acc_uom = this.resultData.import_master.acc_uom_id;

        this.inputField.acc_value = this.resultData.import_master.acc_value;
        this.inputField.acc_currency = this.resultData.import_master
            .acc_currency_id
            ? parseInt(this.resultData.import_master.acc_currency_id)
            : "";
        this.checkTotalQuantity();
        this.checkTotalvalue();
        this.inputField.fcl = this.resultData.import_master.fcl
            ? parseInt(this.resultData.import_master.fcl)
            : "";
        this.inputField.container = this.resultData.import_child_container;

        this.inputField.pi = this.resultData.import_child;
        this.columns = this.resultData.columns;
        this.totalPiQty();
        this.shipModeWiseBlDateNameAndField();
        this.inputField.epz_id =
            this.resultData.import_master.epz_id != 0
                ? parseInt(this.resultData.import_master.epz_id)
                : null;
        if (this.inputField.lc_status === "Local") {
            this.doc_date = "Delivery Challan Date";
        }
        this.inputField.mushok_fileName =
            this.resultData.import_master.mushok_filename;
        this.inputField.btma_filename =
            this.resultData.import_master.btma_filename;
        this.inputField.btma_no =
            this.resultData.import_master.btma_no;
        this.inputField.mushok_no =
            this.resultData.import_master.mushok_no;
        this.inputField.btma_date =
            this.resultData.import_master.btma_date;
        this.inputField.mushok_date =
            this.resultData.import_master.mushok_date;
        this.inputField.inv_no = this.resultData.import_master.inv_no;
        this.inputField.inv_date = this.resultData.import_master.inv_date;
        this.inputField.pi_type = this.resultData.import_master.pi_type ? parseInt(this.resultData.import_master.pi_type) : null;
        this.inputField.doc_recv_date = this.resultData.import_master.doc_recv_date;
        this.inputField.delivery = this.resultData.import_master.delivery;
        this.inputField.comments = this.resultData.import_master.comments;
        // if (this.inputField.pi_type == 1) {
        //     this.onInputPiTypeChange();
        //     this.inputField.manual_pi = Object.values(this.resultData.import_child_manual_pi);
        // }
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
        uomConversion() {
            let value = null;
            if (this.from_uom != null && this.to_uom != null) {
                let uom_con = this.resultData.uom_conversion.filter((option) => {
                    return (option.from_uom_id == this.from_uom && option.to_uom_id == this.to_uom);
                });
                if (uom_con.length == 0) {
                    $.notify("Please UOM conversion library!", "error");
                } else {
                    value = uom_con[0].value;
                }
            }
            return parseFloat(value);
        },
        total_pi_qty()
        {
            const pi_qty  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked).reduce((total,{pi_qty}) => Number(total)+Number(pi_qty||0),0) : 0;
            this.pi_input.pi_qty = Number(pi_qty).toFixed(2);
            return this.pi_input.pi_qty;
        },
        total_pi_value()
        {
            const pi_value  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked).reduce((total,{pi_value}) => Number(total)+Number(pi_value||0),0) : 0;
            this.pi_input.pi_value = Number(pi_value).toFixed(2);
            return this.pi_input.pi_value;
        },
        total_pi_price()
        {
            const pi_price = Number(this.total_pi_value) > 0 && Number(this.total_pi_qty) > 0 ? Number(this.total_pi_value/this.total_pi_qty).toFixed(2) : 0;
            this.pi_input.pi_price = pi_price;
            return this.pi_input.pi_price;
        },
        total_prev_imp_qty()
        {
            const prev_imp_qty  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked).reduce((total,{prev_imp_qty}) => Number(total)+Number(prev_imp_qty||0),0) : 0;
            this.pi_input.prev_imp_qty = Number(prev_imp_qty).toFixed(2);
            return this.pi_input.prev_imp_qty;
        },
        total_prev_imp_value()
        {
            const prev_imp_value  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked).reduce((total,{prev_imp_value}) => Number(total)+Number(prev_imp_value||0),0) : 0;
            this.pi_input.prev_imp_value = Number(prev_imp_value).toFixed(2);
            return this.pi_input.prev_imp_value;
        },
        total_fabric_qty()
        {
            const fabric_qty  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked && Number(item.mr_cat_item_mcat_id) === 1).reduce((total,{imp_qty}) => Number(total)+Number(imp_qty||0),0) : 0;
            this.pi_input.fabric_qty = Number(fabric_qty).toFixed(2);
            return this.pi_input.fabric_qty;
        },
        total_imp_qty()
        {
            const imp_qty  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked).reduce((total,{imp_qty}) => Number(total)+Number(imp_qty||0),0) : 0;
            this.pi_input.imp_qty = Number(imp_qty).toFixed(2);
            return this.pi_input.imp_qty;
        },
        total_imp_value()
        {
            const imp_value  = this.pi_information.length ? this.pi_information.flatMap(item => item.details).filter(item => item.checked).reduce((total,{imp_value}) => Number(total)+Number(imp_value||0),0) : 0;
            this.pi_input.imp_value = Number(imp_value).toFixed(2);
            return this.pi_input.imp_value;
        },
        total_imp_price()
        {
            const imp_price = Number(this.total_imp_value) > 0 && Number(this.total_imp_qty) > 0 ? Number(this.total_imp_value/this.total_imp_qty).toFixed(2) : 0;
            this.pi_input.imp_price = imp_price;
            return this.pi_input.imp_price;
        },
        all_pi_fabric_imp_qty()
        {
            const fabric_qty  = this.inputField.pi.length ? this.inputField.pi.reduce((total,{fabric_qty}) => Number(total)+Number(fabric_qty||0),0) : 0;
            return Number(fabric_qty).toFixed(2);
        },
        all_pi_imp_value()
        {
            const value  = this.inputField.pi.length ? this.inputField.pi.reduce((total,{imp_value}) => Number(total)+Number(imp_value||0),0) : 0;
            return Number(value).toFixed(2);
        },
    },
    methods: {
         checkAllItem()
        {
            this.check_all_item = !this.check_all_item;
            this.pi_information.forEach(item => {
                item.checked = this.check_all_item;
                let [pi_qty,pi_value,prev_imp_qty,prev_imp_value,imp_qty,imp_value] = [0,0,0,0,0,0];
                item.details.forEach(record => {
                    record.checked = item.checked;
                    if(record.checked)
                    {
                        pi_qty          += Number(record.pi_qty||0);
                        pi_value        += Number(record.pi_value||0);
                        prev_imp_qty    += Number(record.prev_imp_qty||0);
                        prev_imp_value  += Number(record.prev_imp_value||0);
                        imp_qty         += Number(record.imp_qty||0);
                        imp_value       += Number(record.imp_value||0);
                    }
                });
                item.pi_qty         = pi_qty.toFixed(2);
                item.pi_value       = pi_value.toFixed(2);
                item.pi_price       = Number(item.pi_value) > 0 && Number(item.pi_qty) > 0 ? Number(item.pi_value/item.pi_qty).toFixed(2) : 0;
                item.prev_imp_qty   = prev_imp_qty.toFixed(2);
                item.prev_imp_value = prev_imp_value.toFixed(2);
                item.imp_qty        = imp_qty.toFixed(2);
                item.imp_value      = imp_value.toFixed(2);
                item.imp_price      = Number(item.imp_value) > 0 && Number(item.imp_qty) > 0 ? Number(item.imp_value/item.imp_qty).toFixed(2) : 0;
            });
        },
        checkItemRecords(item)
        {
            let [pi_qty,pi_value,prev_imp_qty,prev_imp_value,imp_qty,imp_value] = [0,0,0,0,0,0];
            item.details.forEach(record => {
                record.checked = item.checked;
                if(record.checked)
                {
                    pi_qty          += Number(record.pi_qty||0);
                    pi_value        += Number(record.pi_value||0);
                    prev_imp_qty    += Number(record.prev_imp_qty||0);
                    prev_imp_value  += Number(record.prev_imp_value||0);
                    imp_qty         += Number(record.imp_qty||0);
                    imp_value       += Number(record.imp_value||0);
                }
            });
            item.pi_qty         = pi_qty.toFixed(2);
            item.pi_value       = pi_value.toFixed(2);
            item.pi_price       = Number(item.pi_value) > 0 && Number(item.pi_qty) > 0 ? Number(item.pi_value/item.pi_qty).toFixed(2) : 0;
            item.prev_imp_qty   = prev_imp_qty.toFixed(2);
            item.prev_imp_value = prev_imp_value.toFixed(2);
            item.imp_qty        = imp_qty.toFixed(2);
            item.imp_value      = imp_value.toFixed(2);
            item.imp_price      = Number(item.imp_value) > 0 && Number(item.imp_qty) > 0 ? Number(item.imp_value/item.imp_qty).toFixed(2) : 0;
        },
        recordRowCalculation(record,item,type)
        {
            if(Number(type) === 1)
            {
                record.imp_value = (Number(record.imp_qty||0)*Number(record.imp_price||0)).toFixed(2);
            }else{
                record.imp_price = Number(record.imp_qty) > 0 && Number(record.imp_value) > 0 ? Number(record.imp_value/record.imp_qty).toFixed(2) : 0;
            }
            let [pi_qty,pi_value,prev_imp_qty,prev_imp_value,imp_qty,imp_value] = [0,0,0,0,0,0];
            item.details.forEach(record => {
                if(record.checked)
                {
                    pi_qty          += Number(record.pi_qty||0);
                    pi_value        += Number(record.pi_value||0);
                    prev_imp_qty    += Number(record.prev_imp_qty||0);
                    prev_imp_value  += Number(record.prev_imp_value||0);
                    imp_qty         += Number(record.imp_qty||0);
                    imp_value       += Number(record.imp_value||0);
                }
            });
            item.pi_qty         = pi_qty.toFixed(2);
            item.pi_value       = pi_value.toFixed(2);
            item.pi_price       = Number(item.pi_value) > 0 && Number(item.pi_qty) > 0 ? Number(item.pi_value/item.pi_qty).toFixed(2) : 0;
            item.prev_imp_qty   = prev_imp_qty.toFixed(2);
            item.prev_imp_value = prev_imp_value.toFixed(2);
            item.imp_qty        = imp_qty.toFixed(2);
            item.imp_value      = imp_value.toFixed(2);
            item.imp_price      = Number(item.imp_value) > 0 && Number(item.imp_qty) > 0 ? Number(item.imp_value/item.imp_qty).toFixed(2) : 0;
        },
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
        onInputChange(text) {
            // event fired when the input changes
            text = text.trim();
            this.query = text;
        },

        getSuggestionValue(suggestion) {
            // This is what the <input/> value is set to when you are selecting a suggestion.
            this.selected_pi_no = suggestion.item.pi_no;
            return suggestion.item.pi_no;
        },
        focusMe(e) {
            // FocusEvent
        },
        addContainerRow() {
            this.inputField.container.push({
                container_name: "",
                container_size: "",
            });
        },
        removeContainerRow(index) {
            var result = confirm("Want to delete?");
            if (result) {
                this.inputField.container.splice(index, 1);
            }
        },
        addPiInfo() {
             this.pi_input = {
                pi_id: "",
                pi_no: "",
                pi_price: "",
                fabric_qty: "",
                pi_qty: "",
                pi_value: "",
                imp_qty: "",
                imp_price:"",
                imp_value: "",
                prev_imp_qty: "",
                prev_imp_value: "",
                freight_charge: "",
            };
            this.pi_field_edit_index = null;
            this.check_all_item = false;
            this.pi_information = [];
            this.pi_freight_charge = 0;
            if (
                typeof this.inputField.ilc_nbr == "undefined" ||
                this.inputField.ilc_nbr == null ||
                this.inputField.ilc_nbr == ""
            ) {
                $.notify("Please select ILC Nbr. First!", "error");
            } else {
                this.pi_dialog_header_title = "Add New Item for PI";
                this.pi_dialog = true;
                this.clickHandler();
            }
        },
        editPiInfo(pi_data, index) {
           this.clickHandler();
            
            this.pi_input = {
                pi_id: pi_data.pi_id,
                pi_no: pi_data.pi_no,
                pi_price: pi_data.pi_price,
                fabric_qty: pi_data.fabric_qty,
                pi_qty: pi_data.pi_qty,
                pi_value: pi_data.pi_value,
                imp_qty:  pi_data.imp_qty,
                imp_price: pi_data.imp_price,
                imp_value: pi_data.imp_value,
                prev_imp_qty: pi_data.prev_imp_qty,
                prev_imp_value: pi_data.prev_imp_value,
                freight_charge:pi_data.freight_charge
            };

            this.pi_dialog_header_title = "Edit Item for PI";
            // this.pi_dialog_done_btn_for_add = false;
            // this.pi_dialog_done_btn_for_edit = true;
            this.pi_field_edit_index = index;
            this.pi_information = pi_data.final_pi_info;
            this.pi_freight_charge = pi_data.freight_charge;

            const columnDefs = [
                ['PO No.', 'po_no'],
                ['Country', 'cnt_name'],
                ['Color', 'color_text'],
                ['Tape Color', 'tape_color'],
                ['Size', 'size_name'],
                ['Measurement (Inch)', 'size_length'],
                ['Shade', 'shade_name'],
                ['Brand', 'brand_name'],
                ['Tex', 'tex_name'],
            ];

            const columns = columnDefs.map(([name, key]) => ({
                name,
                key,
                visible: this.pi_information.flatMap(item => item.details).some(row => row[key] != null)
            }));
            this.columns = columns;
            // this.pi_input.total_inv_value = parseFloat(this.pi_input.total_inv_value) + parseFloat(this.pi_freight_charge);
            // console.log(this.pi_freight_charge);
            // this.getPiInformation(pi_data.pi_no);
            this.pi_dialog = true;
        },
        savePiInfo() {
            const pi_no = this.suggestions.data.find(pi => Number(pi.id) === Number(this.pi_input.pi_id))?.pi_no;
            const exists = this.inputField.pi.some(
                item => Number(item.pi_id) === Number(this.pi_input.pi_id)
            );

            if (exists) {
                $.notify("This PI No. already added!", "error");
                return;
            }
            this.inputField.pi.push({
                pi_id: this.pi_input.pi_id,
                pi_no: pi_no,
                pi_price: this.pi_input.pi_price,
                fabric_qty: this.total_fabric_qty,
                pi_qty: this.pi_input.pi_qty,
                pi_value: (Number(this.pi_input.pi_value||0)+Number(this.pi_freight_charge||0)).toFixed(2),
                imp_qty: this.pi_input.imp_qty,
                imp_price: this.pi_input.imp_price,
                imp_value: (Number(this.pi_input.imp_value||0)+Number(this.pi_freight_charge||0)).toFixed(2),
                prev_imp_qty: this.pi_input.prev_imp_qty,
                prev_imp_value: this.pi_input.prev_imp_value,
                final_pi_info: this.pi_information,
                freight_charge: Number(this.pi_freight_charge||0)
            });
            this.pi_dialog = false;
            // if (
            //     this.pi_input.pi_no.trim() != "" &&
            //     this.pi_input.f_qty != ""
            // ) {
            //     var totalQty = 0;
            //     var totalValue = 0;
            //     this.inputField.pi.forEach((val) => {
            //         Object.values(val.final_pi_info).forEach((val2) => {
            //             if (val2.check == true && val2.mr_cat_item_mcat_id == '1') {
            //                 totalQty += val2.qty ? parseFloat(val2.qty) : 0;
            //             }
            //         });
            //         // totalQty += val.f_qty ? parseFloat(val.f_qty) : 0;
            //         totalValue += val.value ? parseFloat(val.value) : 0;
            //     });
            //     Object.values(pi_information).forEach((val) => {
            //         if (val.check == true && val.mr_cat_item_mcat_id == '1') {
            //             totalQty += val.qty ? parseFloat(val.qty) : 0;
            //         }
            //     });
            //     // totalQty += parseFloat(this.pi_input.f_qty);
            //     totalValue += parseFloat(this.pi_input.value);
            //     totalValue = parseFloat(totalValue).toFixed(2);
            //     if (parseFloat(totalQty).toFixed(2) > this.total_inputed_qty) {
            //         $.notify(
            //             "Fab Quantity must be less than or equal total inputted Fabric Quantity!total Fab Qty=" +
            //             this.total_inputed_qty,
            //             "error"
            //         );
            //     } else if (totalValue > this.total_inputed_value) {
            //         $.notify(
            //             "Value must be less than or equal total Consignment Value!total Value=" +
            //             this.total_inputed_value,
            //             "error"
            //         );
            //     } else {
            //         var final_pi_info = [];
            //         var self = this;

            //         pi_information.forEach(function (val) {
            //             if (val.check) {
            //                 final_pi_info.push(val);
            //             }
            //         });

            //         this.inputField.pi.push({
            //             // inv_no: this.pi_input.inv_no.trim(),
            //             // inv_date: this.pi_input.inv_date,
            //             pi_no: this.pi_input.pi_no,
            //             f_qty: parseFloat(this.pi_input.f_qty).toFixed(2),
            //             value: this.pi_input.value,
            //             total_inv_value: this.pi_input.total_inv_value,
            //             u_price: parseFloat(this.pi_input.u_price).toFixed(2),
            //             pi_qty: parseFloat(this.pi_input.pi_qty).toFixed(2),
            //             final_pi_info: final_pi_info,
            //         });
            //         this.totalPiQty();
            //         this.pi_dialog = false;
            //     }
            // } else {
            //     $.notify("Provide Inv. No. , PI. No. and Qty!", "error");
            // }
        },
        updatePiInfo() {
            this.inputField.pi[this.pi_field_edit_index].pi_id            = this.pi_input.pi_id;
            this.inputField.pi[this.pi_field_edit_index].pi_no            = this.pi_input.pi_no;
            this.inputField.pi[this.pi_field_edit_index].pi_price         = this.pi_input.pi_price;
            this.inputField.pi[this.pi_field_edit_index].fabric_qty       = this.total_fabric_qty;
            this.inputField.pi[this.pi_field_edit_index].pi_qty           = this.pi_input.pi_qty;
            this.inputField.pi[this.pi_field_edit_index].pi_value         = (Number(this.pi_input.pi_value||0)+Number( this.inputField.pi[this.pi_field_edit_index].freight_charge||0)).toFixed(2);
            this.inputField.pi[this.pi_field_edit_index].imp_qty          = this.pi_input.imp_qty;
            this.inputField.pi[this.pi_field_edit_index].imp_price        = this.pi_input.imp_price;
            this.inputField.pi[this.pi_field_edit_index].imp_value        = (Number(this.pi_input.imp_value||0)+Number(this.inputField.pi[this.pi_field_edit_index].freight_charge||0)).toFixed(2);
            this.inputField.pi[this.pi_field_edit_index].prev_imp_qty     = this.pi_input.prev_imp_qty;
            this.inputField.pi[this.pi_field_edit_index].prev_imp_value   = this.pi_input.prev_imp_value;
            this.inputField.pi[this.pi_field_edit_index].final_pi_info    = this.pi_information;
            this.inputField.pi[this.pi_field_edit_index].is_dirty    = true;
            this.pi_dialog = false;
            // if (
            //     this.pi_input.pi_no.trim() != "" &&
            //     this.pi_input.f_qty != ""
            // ) {
            //     var totalQty = 0;
            //     var totalValue = 0;
            //     var piFieldIndex = this.pi_field_edit_index;
            //     this.inputField.pi.forEach(function callback(val, index) {
            //         if (index != piFieldIndex) {
            //             Object.values(val.final_pi_info).forEach((val2) => {
            //                 if (val2.check == true && val2.mr_cat_item_mcat_id == '1') {
            //                     totalQty += val2.qty ? parseFloat(val2.qty) : 0;
            //                 }
            //             });
            //             // totalQty += val.f_qty ? parseFloat(val.f_qty) : 0;
            //             totalValue += val.value ? parseFloat(val.value) : 0;
            //         }
            //     });
            //     Object.values(pi_information).forEach((val) => {
            //         if (val.check == true && val.mr_cat_item_mcat_id == '1') {
            //             totalQty += val.qty ? parseFloat(val.qty) : 0;
            //         }
            //     });
            //     // totalQty += parseFloat(this.pi_input.f_qty);
            //     totalValue += parseFloat(this.pi_input.value);
            //     totalValue = parseFloat(totalValue).toFixed(2);
            //     if (parseFloat(totalQty).toFixed(2) > this.total_inputed_qty) {
            //         $.notify(
            //             "Fab Quantity must be less than or equal total inputted Fab Quantity!total Fab Qty=" +
            //             this.total_inputed_qty,
            //             "error"
            //         );
            //     } else if (totalValue > this.total_inputed_value) {
            //         $.notify(
            //             "Value must be less than or equal total Consignment Value!total Value=" +
            //             this.total_inputed_value,
            //             "error"
            //         );
            //     } else {
            //         var final_pi_info = [];
            //         var self = this;

            //         Object.values(pi_information).forEach(function (val) {
            //             if (val.check) {
            //                 final_pi_info.push(val);
            //             }
            //         });

            //         // this.inputField.pi[this.pi_field_edit_index].inv_no =
            //         //     this.pi_input.inv_no.trim();
            //         // this.inputField.pi[this.pi_field_edit_index].inv_date =
            //         //     this.pi_input.inv_date;
            //         this.inputField.pi[this.pi_field_edit_index].pi_no =
            //             this.pi_input.pi_no;
            //         this.inputField.pi[this.pi_field_edit_index].f_qty =
            //             parseFloat(this.pi_input.f_qty).toFixed(2);
            //         this.inputField.pi[this.pi_field_edit_index].value =
            //             this.pi_input.value;
            //         this.inputField.pi[this.pi_field_edit_index].u_price =
            //             parseFloat(this.pi_input.u_price).toFixed(2);
            //         this.inputField.pi[this.pi_field_edit_index].pi_qty =
            //             parseFloat(this.pi_input.pi_qty).toFixed(2);
            //         this.inputField.pi[
            //             this.pi_field_edit_index
            //         ].total_inv_value = this.pi_input.total_inv_value;

            //         this.inputField.pi[this.pi_field_edit_index].final_pi_info =
            //             final_pi_info;

            //         this.totalPiQty();
            //         this.pi_dialog = false;
            //     }
            // } else {
            //     $.notify("Provide Inv. No. , PI. No. and Qty!", "error");
            // }
        },
        totalPiQty() {
            var totalQty = 0;
            var totalValue = 0;
            this.inputField.pi.forEach((val) => {
                Object.values(val.final_pi_info).forEach((val2) => {
                    if (val2.check == true && val2.mr_cat_item_mcat_id == '1') {
                        totalQty += val2.qty ? parseFloat(val2.qty) : 0;
                    }
                });
                // totalQty += val.f_qty ? parseFloat(val.f_qty) : 0;
                totalValue += val.value ? parseFloat(val.value) : 0;
            });
            this.totalPiQuantity = parseFloat(totalQty).toFixed(2);
            this.totalPiValue = totalValue.toFixed(2);
            this.checkPiQtyAndInputedQty();
            this.checkPiValueAndInputedValue();
        },
        checkPiValueAndInputedValue() {
            if (
                parseFloat(this.totalPiValue) >
                parseFloat(this.total_inputed_value)
            ) {
                this.totalPiInputedValueCheck = true;
            } else {
                this.totalPiInputedValueCheck = false;
            }
        },
        checkPiQtyAndInputedQty() {
            if (
                parseFloat(this.totalPiQuantity).toFixed(2) >
                parseFloat(this.total_inputed_qty).toFixed(2)
            ) {
                this.totalPiInputedQtyCheck = true;
            } else {
                this.totalPiInputedQtyCheck = false;
            }
        },
        removePiRow(index) {
            var result = confirm("Want to delete?");
            if (result) {
                this.inputField.pi.splice(index, 1);
                // this.totalPiQty();
            }
        },
        getPiInformation() {
            this.check_all_item = false;
            this.pi_freight_charge = 0;
            this.columns = [];
            this.pi_information = [];
            axios
                .get("/commercial/import/local_chalan/getPiInformation", {
                    params: {
                        pi_id: this.pi_input.pi_id,
                        btb_id: this.inputField.ilc_nbr,
                    },
                })
                .then((response) => {
                    if (response.data.status === "success") {
                        this.check_all_item = true;
                        this.pi_information = response.data.pi_data;
                        this.columns = response.data.columns;
                        // this.inputField.acc_uom = this.pi_information[0]?.uom;
                        this.pi_freight_charge = response.data.freight_charge;
                    } else {
                        $.notify(response.data.message,response.data.status);
                    }
                });
        },
        getCountryWisePortData() {
            this.inputField.port = "";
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
        setIlcWiseBtbInfo() {
            this.Accessories_field = false;
            this.Fabric_field = false;
            this.inputField.bbk_reference_no = "";
            this.inputField.pre_imp_con_value = "";
            this.inputField.insurance_cover_no = "";
            this.inputField.supplier = "";
            this.inputField.unit = "";
            this.inputField.file = "";
            this.inputField.item = "";
            this.inputField.bank = "";
            this.inputField.total_amend_amount = "";
            this.inputField.total_amend_value = "";
            this.inputField.fab_qty = "";
            this.inputField.f_uom = "";
            this.inputField.f_value = "";
            this.inputField.f_currency = "";
            this.inputField.acc_qty = "";
            this.inputField.acc_uom = "";
            this.inputField.acc_value = "";
            this.inputField.acc_currency = "";
            this.totalQtyCheck = false;
            this.totalValueCheck = false;
            this.total_inputed_qty = 0;
            this.total_inputed_value = 0;
            this.totalPiInputedQtyCheck = false;
            this.totalPiInputedValueCheck = false;
            this.inputField.pi = [];
            this.inputField.pi_type = 0;
            this.inputField.manual_pi = [];
            if (this.inputField.ilc_nbr) {
                this.resultData.btb_list.forEach((val) => {
                    if (val.id == this.inputField.ilc_nbr) {
                        if (val.lc_status === "Local") {
                            this.inputField.ship_mode = this.data.local_ship;
                            this.inputField.country = this.data.local_country;
                            this.doc_date = "Delivery Challan Date";
                        } else {
                            this.doc_date = "B.L. Date";
                            this.inputField.ship_mode = "";
                            this.inputField.country = "";
                        }
                        this.inputField.supplier = val.sup_name;
                        this.inputField.unit = val.hr_unit_short_name;
                        this.inputField.file = val.file_no;
                        this.inputField.item = val.item_name;
                        this.inputField.bank = val.bank_short_name;
                        this.inputField.bbk_reference_no = val.bbk_reference_no;
                        this.inputField.pre_imp_con_value = val.pre_imp_con_value;
                        this.inputField.insurance_cover_no =
                            val.insurance_cover_no;
                        this.inputField.total_amend_amount = val.total_pi_qty;
                        this.inputField.total_amend_value =
                            val.total_amend_amount;
                        if (val.item_ids) {
                            val.item_ids.forEach((itemval) => {
                                if (itemval == "1") {
                                    this.Fabric_field = true;
                                } else if (itemval == "2" || itemval == "3") {
                                    this.Accessories_field = true;
                                }
                            });
                        }
                    }
                });
            }
        },
        checkTotalvalue() {
            var total_amend_value = this.inputField.total_amend_value
                ? parseFloat(this.inputField.total_amend_value)
                : 0;
            this.total_inputed_value = this.inputField.pkg_value
                ? parseFloat(this.inputField.pkg_value)
                : 0;

            let total_imp_value = parseFloat(this.total_inputed_value) + parseFloat(this.inputField.pre_imp_con_value);
            total_imp_value = parseFloat(total_imp_value).toFixed(2);
            if (total_imp_value > total_amend_value) {
                this.totalValueCheck = true;
            } else {
                this.totalValueCheck = false;
            }
            this.checkPiValueAndInputedValue();
        },
        checkTotalQuantity() {
            var fab_qty = this.inputField.fab_qty
                ? parseFloat(this.inputField.fab_qty)
                : 0;
            var acc_qty = this.inputField.acc_qty
                ? parseFloat(this.inputField.acc_qty)
                : 0;
            var total_amend_amount = this.inputField.total_amend_amount
                ? parseFloat(this.inputField.total_amend_amount)
                : 0;
            this.total_inputed_qty = fab_qty + acc_qty;
            if (fab_qty + acc_qty > total_amend_amount) {
                this.totalQtyCheck = true;
            } else {
                this.totalQtyCheck = false;
            }
            this.checkPiQtyAndInputedQty();
        },

        portWiseShipMode() {
            this.inputField.ship_mode = null;
            Object.values(this.port_list).find((value, index) => {
                if (value.id === this.inputField.port) {
                    if (value.port_name.toLowerCase().trim() === "chittagong") {
                        Object.values(this.resultData.ship_mode).find(
                            (value1, index1) => {
                                if (
                                    value1.shipping_mode_name
                                        .toLowerCase()
                                        .trim() === "sea/ship"
                                ) {
                                    this.inputField.ship_mode = value1.id;
                                    this.shipModeWiseBlDateNameAndField();
                                }
                            }
                        );
                    } else if (
                        value.port_name.toLowerCase().trim() === "dhaka"
                    ) {
                        Object.values(this.resultData.ship_mode).find(
                            (value2, index2) => {
                                if (
                                    value2.shipping_mode_name
                                        .toLowerCase()
                                        .trim() === "air"
                                ) {
                                    this.inputField.ship_mode = value2.id;
                                    this.shipModeWiseBlDateNameAndField();
                                }
                            }
                        );
                    } else if (
                        value.port_name.toLowerCase().trim() === "benapole"
                    ) {
                        Object.values(this.resultData.ship_mode).find(
                            (value3, index3) => {
                                if (
                                    value3.shipping_mode_name
                                        .toLowerCase()
                                        .trim() === "truck"
                                ) {
                                    this.inputField.ship_mode = value3.id;
                                    this.shipModeWiseBlDateNameAndField();
                                }
                            }
                        );
                    }
                }
            });
        },
        shipModeWiseBlDateNameAndField() {
            var shipping_mode_name = "";
            this.resultData.ship_mode.forEach((val) => {
                if (val.id == this.inputField.ship_mode) {
                    shipping_mode_name = val.shipping_mode_name
                        .toLowerCase()
                        .trim();
                }
            });
            this.doc_date = "B.L. Dt";
            this.epz_ship_mode = false;
            this.air_ship_mode = false;
            this.truck_ship_mode = false;
            this.road_ship_mode = false;
            this.inputField.epz_id = "";
            if (shipping_mode_name == "air") {
                this.air_ship_mode = true;
                this.doc_date = "Air Waybill Dt";
            } else if (
                shipping_mode_name == "truck" &&
                this.inputField.lc_status === "Local"
            ) {
                this.doc_date = "Delivery Challan Date";
            } else if (shipping_mode_name == "truck") {
                this.truck_ship_mode = true;
                this.doc_date = "Tr. Dt";
            } else if (shipping_mode_name == "land/road") {
                this.road_ship_mode = true;
                this.doc_date = "Road Dt";
            } else if (shipping_mode_name == "epz") {
                this.epz_ship_mode = true;
                this.inputField.country = "";
                this.inputField.port = "";
                this.inputField.ship_co = "";
            }
        },
        update(status) {
            if(this.btnLoader) return;
            this.btnType = status;
            try {
                if (Number(this.inputField.fab_qty) > 0 && Number(this.all_pi_fabric_imp_qty) > Number(this.inputField.fab_qty)) {
                    $.notify(
                        "Fabric quantity must be less than or equal total Inputed Quantity!",
                        "error"
                    );
                    return;
                }
                if ((Number(this.inputField.pkg_value||0) < this.all_pi_imp_value)) {
                    $.notify(
                        "Value must be less than or equal total Consignment Value and Pre. Imp Con Value!",
                        "error"
                    );
                    return;
                }
                if(this.inputField.item.toLowerCase().includes('fab') && parseFloat(this.inputField.weight||0) <= 0)
                {
                    $.notify("Weight is required", "error");
                    return;
                }
                this.inputField.status = status;
                let formData = new FormData();
                formData.append("btmafile", this.inputField.btmafile);
                formData.append("mushokfile", this.inputField.mushokfile);
                formData.append(
                    "inputField",
                    JSON.stringify(this.inputField)
                );
                this.btnLoader = true;
                axios
                    .post(
                        "/commercial/import/local_chalan/edit/" +
                        this.inputField.import_master_id,
                        formData,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                            },
                        }
                    )
                    .then((response) => {
                        this.btnLoader = false;
                        this.btnType = null;
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href =
                                    window.location.origin +
                                    "/commercial/import/local_chalan/view/" + response.data.id;

                            }, 500);
                        }

                        $.notify(response.data.message, response.data.type);
                    });
                
            } catch (e) {
                 this.btnLoader = false;
                this.btnType = null;
                console.log(e);
            }
        },
        check_all_pi_data(pi_information) {
            let u_price = 0;
            let pi_qty = 0;
            let f_qty = 0;
            let value = 0;
            let total_inv_value = 0;
            let self = this;

            if (this.check_all_pi) {
                Object.values(pi_information).forEach(function (val) {

                    val.check = true;
                    if (val.imp_uom == "0") {
                        val.imp_uom = val.uom;
                    }

                    if (val.qty == null) {
                        val.qty = parseFloat(val.pi_qty ? val.pi_qty : 0) -
                            parseFloat(val.pre_imp_qty ? val.pre_imp_qty : 0);
                        // val.qty = val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    }
                    u_price += val.pi_unit_price
                        ? parseFloat(val.pi_unit_price)
                        : 0;
                    pi_qty += val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    f_qty += val.qty ? parseFloat(val.qty) : 0;
                    value += val.pi_value ? parseFloat(val.pi_value) : 0;
                    let tnv = 0;
                    if (val.imp_uom == val.uom || val.imp_uom == null || val.imp_uom == "0") {
                        tnv = parseFloat((val.pi_unit_price
                            ? val.pi_unit_price
                            : 0) * (val.qty ? val.qty : 0));
                    } else {
                        self.from_uom = val.imp_uom;
                        self.to_uom = val.uom;
                        let uom_con = isNaN(self.uomConversion) ? 1 : self.uomConversion;
                        tnv = parseFloat((val.pi_unit_price
                            ? val.pi_unit_price
                            : 0) * (val.qty ? val.qty : 0) * uom_con)
                    }
                    val.imp_value = Math.round(tnv * 100) / 100;
                    total_inv_value += val.imp_value;
                    self.from_uom = null;
                    self.to_uom = null;
                });
            } else {
                Object.values(pi_information).forEach(function (val) {

                    val.check = false;

                });

            }
            this.pi_input.u_price = u_price == 0 ? "" : parseFloat(u_price).toFixed(2);
            this.pi_input.pi_qty = pi_qty == 0 ? "" : parseFloat(pi_qty).toFixed(2);
            this.pi_input.f_qty = f_qty == 0 ? "" : parseFloat(f_qty).toFixed(2);

            this.pi_input.value = total_inv_value == 0 ? "" : (parseFloat(total_inv_value) + parseFloat(this.pi_freight_charge)).toFixed(2);
            this.pi_input.total_inv_value = value == 0 ? "" : (parseFloat(value) + parseFloat(this.pi_freight_charge)).toFixed(2);
        },
        calculatePiImpQty(pi_information, pi_info_data) {
            // let remaining_qty = parseInt(pi_info_data.pi_qty ? pi_info_data.pi_qty : 0) -
            //     parseInt(pi_info_data.pre_imp_qty ? pi_info_data.pre_imp_qty : 0) -
            //     parseInt(pi_info_data.qty ? pi_info_data.qty : 0);
            // if (remaining_qty < 0) {
            //     $.notify('QTY must be less than or equal To PI Qty', 'error');
            //     pi_info_data.qty = parseInt(pi_info_data.pi_qty ? pi_info_data.pi_qty : 0) -
            //         parseInt(pi_info_data.pre_imp_qty ? pi_info_data.pre_imp_qty : 0);
            // }
            this.calculatePiInfo(pi_information);
        },
        calculatePiInfo(pi_information) {
            let u_price = 0;
            let pi_qty = 0;
            let f_qty = 0;
            let value = 0;
            let total_inv_value = 0;
            let self = this;

            Object.values(pi_information).forEach(function (val) {
                if (val.check) {
                    if (val.qty == null) {
                        val.qty = parseFloat(val.pi_qty ? val.pi_qty : 0) -
                            parseFloat(val.pre_imp_qty ? val.pre_imp_qty : 0);
                        // val.qty = val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    }
                    if (val.imp_uom == "0") {
                        val.imp_uom = val.uom;
                    }
                    u_price += val.pi_unit_price
                        ? parseFloat(val.pi_unit_price)
                        : 0;
                    pi_qty += val.pi_qty ? parseFloat(val.pi_qty) : 0;
                    f_qty += val.qty ? parseFloat(val.qty) : 0;
                    value += val.pi_value ? parseFloat(val.pi_value) : 0;
                    let tnv = 0;
                    if (val.imp_uom == val.uom || val.imp_uom == null || val.imp_uom == "0") {
                        tnv = parseFloat((val.pi_unit_price
                            ? val.pi_unit_price
                            : 0) * (val.qty ? val.qty : 0));
                    } else {
                        self.from_uom = val.imp_uom;
                        self.to_uom = val.uom;
                        let uom_con = isNaN(self.uomConversion) ? 1 : self.uomConversion;
                        tnv = parseFloat((val.pi_unit_price
                            ? val.pi_unit_price
                            : 0) * (val.qty ? val.qty : 0) * uom_con)
                    }
                    val.imp_value = Math.round(tnv * 100) / 100;
                    total_inv_value += val.imp_value;
                    self.from_uom = null;
                    self.to_uom = null;
                }
            });

            this.pi_input.u_price = u_price == 0 ? "" : parseFloat(u_price).toFixed(2);
            this.pi_input.pi_qty = pi_qty == 0 ? "" : parseFloat(pi_qty).toFixed(2);
            this.pi_input.f_qty = f_qty == 0 ? "" : parseFloat(f_qty).toFixed(2);

            this.pi_input.value = total_inv_value == 0 ? "" : (parseFloat(total_inv_value) + parseFloat(this.pi_freight_charge)).toFixed(2);
            this.pi_input.total_inv_value = value == 0 ? "" : (parseFloat(value) + parseFloat(this.pi_freight_charge)).toFixed(2);
        },
        calculateTotalImpValue(pi_information, pi_info_data) {
            // let value = (pi_info_data.qty * pi_info_data.pi_unit_price);
            // if (value < pi_info_data.imp_value) {
            //     $.notify('Imp Value must be less than or equal To PI Value', 'error');
            //     pi_info_data.imp_value = value;
            // }

            let total_inv_value = 0;
            Object.values(pi_information).forEach(function (val) {
                if (val.check) {
                    total_inv_value += val.imp_value ? parseFloat(val.imp_value) : 0;
                }
            });
            this.pi_input.value = total_inv_value == 0 ? "" : parseFloat(total_inv_value).toFixed(2);
        },
        onBtmaFileChange(event) {
            this.inputField.btmafile = event.target.files[0];
        },
        onMushokFileChange(event) {
            this.inputField.mushokfile = event.target.files[0];
        },
        download(type) {
            window.location.href =
                window.location.origin +
                "/commercial/import/local_chalan/downloadFile/" +
                this.inputField.import_master_id +
                "/" +
                type;
        },
        onInputPiTypeChange() {
            if (this.inputField.pi_type == 1) {
                if (typeof this.inputField.ilc_nbr == "undefined" ||
                    this.inputField.ilc_nbr == null ||
                    this.inputField.ilc_nbr == "") {
                    this.inputField.pi_type = null;
                    $.notify("Please select ILC Nbr. First!", "error");
                } else {
                    axios
                        .get(
                            "/commercial/import/local_chalan/getPiDataAtSuggestions",
                            {
                                params: {
                                    btb_id: this.inputField.ilc_nbr,
                                    pi_type: 'manual_pi',
                                },
                            }
                        )
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.manual_pi = Object.values(response.data.value);
                                this.item_list = Object.values(response.data.item);
                                this.color_list = Object.values(response.data.color);
                            }
                        });
                }
            }
        },
        addManualPiRow() {
            this.inputField.manual_pi.push({
                pi_id: null,
                item_id: null,
                clr_id: null,
                imp_qty: null,
                imp_uom: null,
                imp_value: null,
            });
        },
        removeManualPiRow(index) {
            this.inputField.manual_pi.splice(index, 1);
        },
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

#autosuggest ul:nth-child(1)>.autosuggest__results_title {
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
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}

.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.checkbox.style-c {
  display: inline-block;
  position: relative;
  padding-left: 5px;
  cursor: pointer;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
.checkbox.style-c input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}
.checkbox.style-c input:checked ~ .checkbox__checkmark {
  background-color: #f7cb15;
}
.checkbox.style-c input:checked ~ .checkbox__checkmark:after {
  opacity: 1;
}
.checkbox.style-c:hover input ~ .checkbox__checkmark {
  background-color: #eee;
}
.checkbox.style-c:hover input:checked ~ .checkbox__checkmark {
  background-color: #f7cb15;
}
.checkbox.style-c .checkbox__checkmark {
  position: absolute;
  top: -5px;
  left: -7px;
  height: 20px;
  width: 20px;
  background-color: #eee;
  transition: background-color 0.25s ease;
  border-radius: 4px;
}
.checkbox.style-c .checkbox__checkmark:after {
  content: "";
  position: absolute;
  left: 8px;
  top: 4px;
  width: 5px;
  height: 10px;
  border: solid #333;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
  opacity: 0;
  transition: opacity 0.25s ease;
}
.checkbox.style-c .checkbox__body {
  color: #333;
  line-height: 1.4;
  font-size: 16px;
}
.item-table th, .item-table td {
    white-space: nowrap;
}
.form-control-sm {
    height: 30px !important;
    line-height: 30px !important;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #fff;
    color: black;
    font-weight: bold;
}
.table-success{
  background: #d7f3e3 !important;
}
.table-danger{
  background: #FFEBEE !important;
}
.table-info{
  background: #EDE7F6 !important;
}
.table-primary{
  background: #E0F7FA !important;
}
</style>
