<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back to List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Shipping Info Form
                    </h5>
                    <button
                        type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="close"
                        @click="$emit('hideModal', '')"
                    >
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 15px">
                    <div class="row" v-if="loader">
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
                    <div v-else class="row">
                        <div class="col-sm-12 py-0">
                            <div class="panel-body py-0" id="printArea">
                                <ul
                                    class="nav nav-tabs sticky-top"
                                    id="myTab"
                                    role="tablist"
                                    style="padding-left: 0px"
                                >
                                    <li class="nav-item" role="presentation">
                                        <button
                                            class="nav-link active"
                                            id="export_document-tab"
                                            data-toggle="tab"
                                            data-target="#export_document"
                                            type="button"
                                            role="tab"
                                            aria-controls="export_document"
                                            aria-selected="true"
                                        >
                                            Export Document
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button
                                            class="nav-link"
                                            id="feeder_vessel-tab"
                                            data-toggle="tab"
                                            data-target="#feeder_vessel"
                                            type="button"
                                            role="tab"
                                            aria-controls="feeder_vessel"
                                            aria-selected="false"
                                        >
                                            Vessel
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <!-- start export document vessel -->
                                    <div
                                        class="tab-pane fade show active"
                                        id="export_document"
                                        role="tabpanel"
                                        aria-labelledby="export_document-tab"
                                    >
                                        <div class="row">
                                            <div class="col-4">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="ex_factory_date"
                                                        placeholder="Ex-Factory"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.ex_factory_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="ex_factory_date"
                                                    >
                                                        Ex-Factory Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="text"
                                                        id="shipping_bill_no"
                                                        placeholder="Shipping Bill No"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.shipping_bill_no
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="shipping_bill_no"
                                                    >
                                                        Shipping Bill NO
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="shipping_bill_date"
                                                        placeholder="Shipping Bill Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.shipping_bill_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="shipping_bill_date"
                                                    >
                                                        Shipping Bill Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="cus_noting"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.cus_noting
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label for="cus_noting">
                                                        Cus Noting
                                                    </label>
                                                </div>

                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="assessment_date"
                                                        placeholder="Assessment Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.assessment_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="assessment_date"
                                                    >
                                                        Assessment Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="custom-control custom-switch"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        class="custom-control-input"
                                                        v-model="
                                                            import_fabric_from_epz
                                                        "
                                                        id="import_fabric_from_epz"
                                                    />
                                                    <label
                                                        class="custom-control-label"
                                                        :for="'import_fabric_from_epz'"
                                                        @click="
                                                            setImportFromEpz
                                                        "
                                                        >Import Fabric From
                                                        Epz</label
                                                    >
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="examine_date"
                                                        placeholder="Examin Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.examine_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label for="examine_date">
                                                        Examin Date
                                                    </label>
                                                </div>

                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="exp_release_date"
                                                        placeholder="Exp Release Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.exp_release_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="exp_release_date"
                                                    >
                                                        Exp Release Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="number"
                                                        id="shipping_discount"
                                                        placeholder="Shipping Discount"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.shipping_discount
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="shipping_discount"
                                                    >
                                                        Shipping Discount
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="number"
                                                        id="passbook_vol_no"
                                                        placeholder="Enter Passbook Vol No"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.passbook_vol_no
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="passbook_vol_no"
                                                    >
                                                        Passbook Vol NO
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="number"
                                                        id="passbook_page_no"
                                                        placeholder="Enter Passbook Page NO"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.passbook_page_no
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="passbook_page_no"
                                                    >
                                                        Passbook Page NO
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end Export Document vessel -->
                                    <!-- start feeder vessel -->
                                    <div
                                        class="tab-pane fade"
                                        id="feeder_vessel"
                                        role="tabpanel"
                                        aria-labelledby="feeder_vessel-tab"
                                    >
                                        <div class="row">
                                            <div class="col-12 py-1">
                                                <h3 class="border-left-heading">
                                                    Feeder Vessel:
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="text"
                                                        id="forwarder_name"
                                                        v-model="
                                                            inputField.forwarder_name
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                        placeholder="Enter Forwarder Name"
                                                    />
                                                    <label for="forwarder_name"
                                                        >Forwarder Name</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <v-select
                                                        class="select-data"
                                                        v-model="
                                                            inputField.shipping_co
                                                        "
                                                        :options="
                                                            resultData.shipping_company
                                                        "
                                                        label="short_name"
                                                        :reduce="
                                                            (short_name) =>
                                                                short_name.id
                                                        "
                                                        placeholder="Choose Shipping Co...."
                                                    ></v-select>
                                                    <label for="shipping_co"
                                                        >Shipping Co.</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label mb-1"
                                                >
                                                    <textarea
                                                        id="staffing_location"
                                                        v-model="
                                                            inputField.staffing_location
                                                        "
                                                        placeholder="Enter Staffing Location"
                                                        style="
                                                            border-radius: 6px;
                                                            border: 1px solid
                                                                #d7dbda;
                                                            height: 35px;
                                                            border-color: #d7dbda;
                                                            width: 100%;
                                                            padding: 5px 12px;
                                                        "
                                                        autocomplete="off"
                                                        rows="1"
                                                    ></textarea>
                                                    <label
                                                        for="staffing_location"
                                                        >Staffing
                                                        Location</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="
                                                            inputField.staffing_dt
                                                        "
                                                        class="datepicker form-control"
                                                        id="staffing_dt"
                                                        autocomplete="off"
                                                    />
                                                    <label for="staffing_dt"
                                                        >Staffing Dt.</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="text"
                                                        id="fcr_no"
                                                        v-model="
                                                            inputField.fcr_no
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                        placeholder="Enter FCR No."
                                                    />
                                                    <label for="fcr_no"
                                                        >FCR No.</label
                                                    >
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="
                                                            inputField.fcr_date
                                                        "
                                                        class="datepicker form-control"
                                                        id="fcr_date"
                                                        autocomplete="off"
                                                    />
                                                    <label for="fcr_date"
                                                        >FCR date</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="
                                                            inputField.vsl_berth
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                    />
                                                    <label for="vsl_berth"
                                                        >Vessel Berth</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="text"
                                                        id="forwarder_bl_no"
                                                        v-model="
                                                            inputField.bl_no
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                        placeholder="Enter B.L. No. of Forwarder"
                                                    />
                                                    <label for="forwarder_bl_no"
                                                        >B.L. No. of
                                                        Forwarder</label
                                                    >
                                                </div>
                                                <!-- <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="text"
                                                        id="m_v_voyage"
                                                        v-model="
                                                            inputField.voyage
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                        placeholder="Enter Voyage"
                                                    />
                                                    <label for="voyage"
                                                        >Voyage</label
                                                    >
                                                </div> -->
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="
                                                            inputField.bl_date
                                                        "
                                                        class="datepicker form-control"
                                                        id="forwarder_bl_dt"
                                                        autocomplete="off"
                                                    />
                                                    <label for="forwarder_bl_dt"
                                                        >B.L. date of
                                                        Forwarder</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <!-- <v-select
                                                        class="select-data"
                                                        v-model="
                                                            inputField.feeder_vessel
                                                        "
                                                        :options="
                                                            resultData.vesselList
                                                        "
                                                        label="vessel_name"
                                                        :reduce="
                                                            (vessel_name) =>
                                                                vessel_name.id
                                                        "
                                                        placeholder="Choose Feeder Vessel..."
                                                    ></v-select> -->
                                                    <textarea
                                                        id="feeder_vessel"
                                                        v-model="
                                                            inputField.feeder_vessel
                                                        "
                                                        placeholder="Enter Feeder Vessel"
                                                        style="
                                                            border-radius: 6px;
                                                            border: 1px solid
                                                                #d7dbda;
                                                            height: 35px;
                                                            border-color: #d7dbda;
                                                            width: 100%;
                                                            padding: 5px 12px;
                                                        "
                                                        autocomplete="off"
                                                        rows="1"
                                                    ></textarea>

                                                    <label for="feeder_vessel"
                                                        >Feeder Vessel</label
                                                    >
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="vessel_sail"
                                                        v-model="
                                                            inputField.vessel_sail
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                    />
                                                    <label for="vessel_sail"
                                                        >Vessel Sail</label
                                                    >
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <v-select
                                                        v-model="
                                                            inputField.feeder_mode
                                                        "
                                                        :options="feeder_modes"
                                                        label="feeder_modes"
                                                        placeholder="Select Freight Mode"
                                                    >
                                                    </v-select>
                                                    <label for="lc">
                                                        Freight Mode
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="number"
                                                        id="feeder_amount"
                                                        placeholder="Freight Amount"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.feeder_amount
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label for="feeder_amount">
                                                        Freight Amount
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="number"
                                                        id="insurance_charge"
                                                        placeholder="Insurance Amount"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.insurance_charge
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="insurance_charge"
                                                    >
                                                        Insurance Amount
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="bl_release_date"
                                                        placeholder="BL Release Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.bl_release_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="bl_release_date"
                                                    >
                                                        BL Release Date
                                                    </label>
                                                </div>
                                                <!-- <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        v-model="
                                                            inputField.ship_co_bl_dt
                                                        "
                                                        class="datepicker form-control"
                                                        id="ship_co_bl_dt"
                                                        autocomplete="off"
                                                    />
                                                    <label for="ship_co_bl_dt"
                                                        >B.L. date of Ship.
                                                        co.</label
                                                    >
                                                </div> -->
                                            </div>

                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="doc_sub_buyer_date"
                                                        placeholder="Document sub. to buyer"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.doc_sub_buyer_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="doc_sub_buyer_date"
                                                    >
                                                        Document sub. to buyer
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="lc_receive_date"
                                                        placeholder="IC Rec Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.lc_receive_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="lc_receive_date"
                                                    >
                                                        IC Rec Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="payment_inv_sd_date"
                                                        placeholder="Payment sub. DT"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.payment_inv_sd_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="payment_inv_sd_date"
                                                    >
                                                        Payment sub. DT
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="bl_surrender_date"
                                                        placeholder="BL Surrender Date"
                                                        class="form-control"
                                                        v-model="
                                                            inputField.bl_surrender_date
                                                        "
                                                        autocomplete="off"
                                                        required
                                                    />
                                                    <label
                                                        for="bl_surrender_date"
                                                    >
                                                        BL Surrender Date
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 pt-0 pb-1">
                                                <h3 class="border-left-heading">
                                                    Mother Vessel:
                                                </h3>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <v-select
                                                        class="select-data"
                                                        v-model="inputField.hub"
                                                        :options="
                                                            resultData.hub
                                                        "
                                                        label="hub_name"
                                                        :reduce="
                                                            (hub_name) =>
                                                                hub_name.id
                                                        "
                                                        placeholder="Choose Hub..."
                                                    ></v-select>

                                                    <label for="hub">Hub</label>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <!-- <v-select
                                                        class="select-data"
                                                        v-model="
                                                            inputField.mother_vessel
                                                        "
                                                        :options="
                                                            resultData.vesselList
                                                        "
                                                        label="vessel_name"
                                                        :reduce="
                                                            (vessel_name) =>
                                                                vessel_name.id
                                                        "
                                                        placeholder="Choose Mother Vessel..."
                                                    ></v-select> -->
                                                    <textarea
                                                        id="mother_vessel"
                                                        v-model="
                                                            inputField.mother_vessel
                                                        "
                                                        placeholder="Enter Mother Vessel"
                                                        style="
                                                            border-radius: 6px;
                                                            border: 1px solid
                                                                #d7dbda;
                                                            height: 35px;
                                                            border-color: #d7dbda;
                                                            width: 100%;
                                                            padding: 5px 12px;
                                                        "
                                                        autocomplete="off"
                                                        rows="1"
                                                    ></textarea>

                                                    <label for="mother_vessel"
                                                        >Mother Vessel</label
                                                    >
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="etd_hub"
                                                        v-model="
                                                            inputField.etd_hub
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                    />
                                                    <label for="etd_hub"
                                                        >Etd. Hub</label
                                                    >
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div
                                                    class="form-group has-float-label"
                                                >
                                                    <input
                                                        type="date"
                                                        id="eta_dest"
                                                        v-model="
                                                            inputField.eta_dest
                                                        "
                                                        class="form-control"
                                                        autocomplete="off"
                                                    />
                                                    <label for="eta_dest"
                                                        >Eta. Dest.</label
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 pt-0">
                                                <h3 class="border-left-heading">
                                                    Container :
                                                </h3>
                                            </div>
                                        </div>

                                        <div
                                            class="row table-responsive mt-1"
                                            style="
                                                max-height: 250px;
                                                width: auto;
                                                padding: 0px 15px;
                                            "
                                        >
                                            <table
                                                class="table table-hover table-sm table-bordered"
                                                style="
                                                    text-align: center;
                                                    display: table;
                                                "
                                            >
                                                <thead>
                                                    <tr>
                                                        <th
                                                            scope="col"
                                                            style="width: 50px"
                                                        >
                                                            <button
                                                                class="btn btn-xs btn-outline-success"
                                                                @click="
                                                                    addContainerRow
                                                                "
                                                            >
                                                                <i
                                                                    class="ace-icon fa fa-plus"
                                                                ></i>
                                                            </button>
                                                        </th>
                                                        <th scope="col">
                                                            Container Number
                                                        </th>
                                                        <th scope="col">
                                                            Size
                                                        </th>
                                                        <th scope="col">
                                                            Container SL.
                                                        </th>
                                                        <!-- <th scope="col">
                                                            Quantity
                                                        </th> -->
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr
                                                        v-for="(
                                                            container_data,
                                                            index
                                                        ) in inputField.container"
                                                        :key="index"
                                                    >
                                                        <td>
                                                            <button
                                                                class="btn btn-xs btn-outline-danger"
                                                                @click="
                                                                    removeContainerRow(
                                                                        index
                                                                    )
                                                                "
                                                            >
                                                                <i
                                                                    class="ace-icon fa fa-trash"
                                                                >
                                                                </i>
                                                            </button>
                                                        </td>

                                                        <td>
                                                            <input
                                                                type="text"
                                                                v-model="
                                                                    container_data.container_number
                                                                "
                                                                class="form-control"
                                                                autocomplete="off"
                                                            />
                                                        </td>
                                                        <td>
                                                            <input
                                                                type="text"
                                                                v-model="
                                                                    container_data.container_size
                                                                "
                                                                class="form-control"
                                                                autocomplete="off"
                                                            />
                                                        </td>
                                                        <td>
                                                            <input
                                                                type="text"
                                                                v-model="
                                                                    container_data.container_sl
                                                                "
                                                                class="form-control"
                                                                autocomplete="off"
                                                            />
                                                        </td>
                                                        <!-- <td>
                                                            <input
                                                                type="number"
                                                                v-model="
                                                                    container_data.container_qty
                                                                "
                                                                class="form-control"
                                                                autocomplete="off"
                                                            />
                                                        </td> -->
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- end feeder vessel -->
                                </div>
                                <!-- Fuad -->
                            </div>
                            <div
                                class="row my-0"
                                style="
                                    bottom: 15px;
                                    position: fixed;
                                    right: 30px;
                                "
                            >
                                <div class="col-sm-12 py-0">
                                    <div
                                        class="submit-invoice invoice-save-btn pull-right"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-outline-success"
                                            @click="update"
                                        >
                                            <i class="fa fa-save"></i> Update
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
export default {
    name: "Shipping_info_entry_or_update",
    props: ["data"],
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            resultData: [],
            inputField: {
                export_master_id: "",
                hub: null,
                mother_vessel: null,
                feeder_vessel: null,
                shipping_co: null,
                container: [],
                feeder_mode: "",
            },
            feeder_modes: ["Collect", "Prepaid"],
            import_fabric_from_epz: false,
        };
    },
    created() {
        this.resultData = this.data;
        this.inputField.export_master_id = this.resultData.value.id;
        this.inputField.shipping_co = this.resultData.value.shipping_company_id
            ? this.resultData.value.shipping_company_id
            : "";
        this.inputField.voyage = this.resultData.value.voyage;
        this.inputField.staffing_dt = this.resultData.value.staffing_date;
        this.inputField.vsl_berth = this.resultData.value.vessel_berth;
        this.inputField.staffing_location =
            this.resultData.value.staffing_location;
        this.inputField.bl_no = this.resultData.value.bl_no;
        this.inputField.bl_date = this.resultData.value.bl_date;
        this.inputField.insurance_charge =
            this.resultData.value.insurance_charge;
        this.inputField.lc_receive_date = this.resultData.value.lc_receive_date;
        this.inputField.doc_sub_buyer_date =
            this.resultData.value.doc_sub_buyer_date;
        this.inputField.payment_inv_sd_date =
            this.resultData.value.payment_inv_sd_date;
        // this.inputField.ship_co_bl_no = this.resultData.value.shipping_bill_no;
        // this.inputField.ship_co_bl_dt =
        //     this.resultData.value.shipping_bill_date;
        this.inputField.mother_vessel = this.resultData.value.mother_vessel
            ? this.resultData.value.mother_vessel
            : "";
        this.inputField.feeder_vessel = this.resultData.value.feeder_vessel
            ? this.resultData.value.feeder_vessel
            : "";
        this.inputField.vessel_sail = this.resultData.value.vessel_sail;
        this.inputField.forwarder_name = this.resultData.value.forwarder_name;
        this.inputField.hub = this.resultData.value.hub_id
            ? this.resultData.value.hub_id
            : "";
        this.inputField.etd_hub = this.resultData.value.etd_hub_date;
        this.inputField.eta_dest = this.resultData.value.eta_destination_date;
        this.inputField.fcr_no = this.resultData.value.fcr_no;
        this.inputField.fcr_date = this.resultData.value.fcr_date;
        this.inputField.cus_noting = this.resultData.value.cus_noting;
        this.inputField.assessment_date = this.resultData.value.assessment_date;
        this.inputField.examine_date = this.resultData.value.examine_date;
        this.inputField.exp_release_date =
            this.resultData.value.exp_release_date;
        this.inputField.ex_factory_date = this.resultData.value.ex_factory_date;
        this.inputField.feeder_mode = this.resultData.value.feeder_mode;
        this.inputField.shipping_bill_no =
            this.resultData.value.shipping_bill_no;
        this.inputField.shipping_bill_date =
            this.resultData.value.shipping_bill_date;
        this.inputField.shipping_discount =
            this.resultData.value.shipping_discount;
        this.inputField.passbook_vol_no = this.resultData.value.passbook_vol_no;
        this.inputField.passbook_page_no =
            this.resultData.value.passbook_page_no;
        this.inputField.feeder_amount = this.resultData.value.feeder_amount;
        this.inputField.bl_release_date = this.resultData.value.bl_release_date;
        this.inputField.bl_surrender_date =
            this.resultData.value.bl_surrender_date;
        this.inputField.import_from_epz = this.resultData.value.import_from_epz;
        if (this.inputField.import_from_epz == 1) {
            this.import_fabric_from_epz = true;
        } else {
            this.import_fabric_from_epz = false;
        }

        this.inputField.container = this.resultData.container;

        this.loader = false;
    },
    computed: {},
    methods: {
        setImportFromEpz() {
            if (this.import_fabric_from_epz) {
                this.inputField.import_from_epz = 0;
            } else {
                this.inputField.import_from_epz = 1;
            }
        },
        addContainerRow() {
            this.inputField.container.push({
                container_number: "",
                container_size: "",
                container_sl: "",
                container_qty: "",
            });
        },
        removeContainerRow(index) {
            this.inputField.container.splice(index, 1);
        },
        update() {
            let self = this;
            // if (
            //     self.inputField.bl_date == "" ||
            //     self.inputField.bl_date == null
            // ) {
            //     $.notify("vessel -> B.L. date of Forwarder", "error");
            // } else {
            try {
                axios
                    .put(
                        "/commercial/export/shipping_info/" +
                            this.inputField.export_master_id,
                        this.inputField
                    )
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.$emit("hideModal");
                        }
                    });
            } catch (e) {
                console.log(e);
            }
            // }
        },
    },
};
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
    left: 574px;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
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
.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
    z-index: 10030 !important;
}
</style>
