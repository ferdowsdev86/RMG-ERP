
<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Shipping Info Form - {{ resultData.value.invoice_no }}
                    </h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal', '')">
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
                                <ul class="nav nav-tabs sticky-top" id="myTab" role="tablist" style="padding-left: 0px">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="export_document-tab" data-toggle="tab"
                                            data-target="#export_document" type="button" role="tab"
                                            aria-controls="export_document" aria-selected="true">
                                            Export Document
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation" v-if="!data.permission">
                                        <button class="nav-link" id="feeder_vessel-tab" data-toggle="tab"
                                            data-target="#feeder_vessel" type="button" role="tab"
                                            aria-controls="feeder_vessel" aria-selected="false">
                                            Vessel
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <!-- start export document vessel -->
                                    <div class="tab-pane fade show active" id="export_document" role="tabpanel"
                                        aria-labelledby="export_document-tab">
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="ex_factory_date" :disabled="parseInt(data.value.ex_fty_dt_status) === 1 ? true : false" placeholder="Ex-Factory"
                                                        class="form-control" v-model="
                                                            inputField.ex_factory_date
                                                        " autocomplete="off" required />
                                                    <label for="ex_factory_date">
                                                        Ex-Factory Date
                                                    </label>
                                                </div>
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="shipping_bill_no"
                                                        placeholder="Shipping Bill No" class="form-control" v-model="
                                                            inputField.shipping_bill_no
                                                        " autocomplete="off" required />
                                                    <label for="shipping_bill_no">
                                                        Shipping Bill NO
                                                    </label>
                                                </div>
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="shipping_bill_date"
                                                        placeholder="Shipping Bill Date" class="form-control" v-model="
                                                            inputField.shipping_bill_date
                                                        " autocomplete="off" required />
                                                    <label for="shipping_bill_date">
                                                        Shipping Bill Date
                                                    </label>
                                                </div>
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="cus_noting" class="form-control" v-model="
                                                        inputField.cus_noting
                                                    " autocomplete="off" required />
                                                    <label for="cus_noting">
                                                        Cus Noting
                                                    </label>
                                                </div>

                                                <div class="form-group has-float-label">
                                                    <input type="date" id="assessment_date"
                                                        placeholder="Assessment Date" class="form-control" v-model="
                                                            inputField.assessment_date
                                                        " autocomplete="off" required />
                                                    <label for="assessment_date">
                                                        Assessment Date
                                                    </label>
                                                </div>
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input" v-model="
                                                        import_fabric_from_epz
                                                    " id="import_fabric_from_epz" />
                                                    <label class="custom-control-label" :for="'import_fabric_from_epz'"
                                                        @click="
                                                            setImportFromEpz
                                                        ">Import Fabric From
                                                        Epz</label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="examine_date" placeholder="Examin Date"
                                                        class="form-control" v-model="
                                                            inputField.examine_date
                                                        " autocomplete="off" required />
                                                    <label for="examine_date">
                                                        Examin Date
                                                    </label>
                                                </div>

                                                <div class="form-group has-float-label">
                                                    <input type="date" id="exp_release_date"
                                                        placeholder="Exp Release Date" class="form-control" v-model="
                                                            inputField.exp_release_date
                                                        " autocomplete="off" required />
                                                    <label for="exp_release_date">
                                                        Exp Release Date
                                                    </label>
                                                </div>
                                                <div class="form-group has-float-label">
                                                    <input type="number" id="shipping_discount"
                                                        placeholder="Shipping Discount" class="form-control" v-model="
                                                            inputField.shipping_discount
                                                        " autocomplete="off" required />
                                                    <label for="shipping_discount">
                                                        Shipping Discount
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="passbook_vol_no"
                                                        placeholder="Enter Passbook Vol No" class="form-control"
                                                        v-model="
                                                            inputField.passbook_vol_no
                                                        " autocomplete="off" required />
                                                    <label for="passbook_vol_no">
                                                        Passbook Vol NO
                                                    </label>
                                                </div>
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="passbook_page_no"
                                                        placeholder="Enter Passbook Page NO" class="form-control"
                                                        v-model="
                                                            inputField.passbook_page_no
                                                        " autocomplete="off" required />
                                                    <label for="passbook_page_no">
                                                        Passbook Page NO
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 table-responsive" v-if="inputField.weight_record_status !== 1 && inputField.po_list.length > 0">
                                                <div class="alert alert-danger alert-dismissible fade show m-0" style="border:1px solid white !important;width:100%;" role="alert">
                                                    <marquee behavior="scroll" direction="left"><strong>As per management's instructions, each invoice must include the net weight. Please ensure the net weight is entered.</strong></marquee>
                                                </div>
                                                <table class="table table-bordered table-sm" style="width: 100%;">
                                                    <thead>
                                                        <tr class="text-center bg-primary">
                                                            <th>SL</th>
                                                            <th>Style</th>
                                                            <th>Order Code</th>
                                                            <th>PO No</th>
                                                            <th>Country</th>
                                                            <th>Color</th>
                                                            <th>Inv Qty</th>
                                                            <th>Net Weight (Kg)</th>
                                                            <th>Net Net Weight (Kg)</th>
                                                            <th>Gross Weight (Kg)</th>
                                                            <th>CBM</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item,index) in inputField.po_list" :key="index">
                                                            <td>{{ index+1 }}</td>
                                                            <td>{{ item.stl_no }}</td>
                                                            <td>{{ item.order_code }}</td>
                                                            <td>{{ item.po_no }}</td>
                                                            <td>{{ item.cnt_name }}</td>
                                                            <td>{{ item.clr_name }}</td>
                                                            <td>{{ item.inv_qty }}</td>
                                                            <td>
                                                                <input type="number" v-model="item.net_weight" :id="`net_weight_${index}`" class="form-control text-right" />
                                                            </td>
                                                            <td>
                                                                <input type="number" v-model="item.net_net_weight" :id="`net_weight_${index}`" class="form-control text-right" />
                                                            </td>
                                                            <td>
                                                                <input type="number" v-model="item.gross_weight" :id="`net_weight_${index}`" class="form-control text-right" />
                                                            </td>
                                                            <td>
                                                                <input type="number" v-model="item.cbm" :id="`net_weight_${index}`" class="form-control text-right" />
                                                            </td>
                                                        </tr>
                                                        <tr class="bg-primary">
                                                            <td colspan="6" class="text-right">Total</td>
                                                            <td class="text-center">{{ inputField.po_list.reduce((total,{inv_qty}) => parseFloat(total)+parseFloat(inv_qty||0),0) }}</td>
                                                            <td class="text-right">{{ inputField.po_list.reduce((total,{net_weight}) => parseFloat(total)+parseFloat(net_weight||0),0) }}</td>
                                                            <td class="text-right">{{ inputField.po_list.reduce((total,{net_net_weight}) => parseFloat(total)+parseFloat(net_net_weight||0),0) }}</td>
                                                            <td class="text-right">{{ inputField.po_list.reduce((total,{gross_weight}) => parseFloat(total)+parseFloat(gross_weight||0),0) }}</td>
                                                            <td class="text-right">{{ inputField.po_list.reduce((total,{cbm}) => parseFloat(total)+parseFloat(cbm||0),0) }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end Export Document vessel -->
                                    <!-- start feeder vessel -->
                                    <div v-if="!data.permission" class="tab-pane fade" id="feeder_vessel" role="tabpanel"
                                        aria-labelledby="feeder_vessel-tab">
                                        <div class="row">
                                            <div class="col-12 py-1">
                                                <h3 class="border-left-heading">
                                                    Feeder Vessel:
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <!--1-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <!-- <input type="text" id="forwarder_name" v-model="
                                                        inputField.forwarder_name
                                                    " class="form-control" autocomplete="off"
                                                        placeholder="Enter Forwarder Name" />
                                                    <label for="forwarder_name">Forwarder Name</label> -->
                                                    <div class="form-group has-float-label">
                                                        <v-select
                                                            id="exportForwarderId"
                                                            v-model="inputField.forwarder_id"
                                                            :options="data.export_forwarder"
                                                            label="name"
                                                            :reduce="
                                                            (forwarder) =>
                                                            forwarder.id"
                                                            placeholder="Select Forwarder..."

                                                        ></v-select>
                                                        <label for="exportForwarderId">Forwarder Name</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--6-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" v-model="
                                                        inputField.fcr_date
                                                    " class="datepicker form-control" id="fcr_date"
                                                        autocomplete="off" />
                                                    <label for="fcr_date">FCR date</label>
                                                </div>
                                            </div>
                                            <!--11-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="forwarder_bl_no" v-model="
                                                        inputField.bl_no
                                                    " class="form-control" autocomplete="off"
                                                        placeholder="Enter B.L. No. of Forwarder" />
                                                    <label for="forwarder_bl_no">B.L. No. of
                                                        Forwarder</label>
                                                </div>
                                            </div>
                                            <!--16-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="lc_receive_date" placeholder="IC Rec Date"
                                                        class="form-control" v-model="
                                                            inputField.lc_receive_date
                                                        " autocomplete="off" required />
                                                    <label for="lc_receive_date">
                                                        IC Rec Date
                                                    </label>
                                                </div>
                                            </div>
                                            <!--2-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <v-select class="select-data" v-model="inputField.shipping_co"
                                                        :options="resultData.shipping_company" label="short_name"
                                                        :reduce="(short_name) => short_name.id"
                                                        placeholder="Choose Shipping Co...." id="shipping_co"></v-select>
                                                    <label for="shipping_co">Shipping Co.</label>
                                                </div>
                                            </div>
                                            <!--7-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" v-model="
                                                        inputField.vsl_berth
                                                    " class="form-control" autocomplete="off" id="vsl_berth" />
                                                    <label for="vsl_berth">Vessel Berth</label>
                                                </div>
                                            </div>
                                            <!--12-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" v-model="inputField.bl_date" class="datepicker form-control" id="forwarder_bl_dt" autocomplete="off" :disable="bl_date_approve_status == 'approved' ? true : false">
                                                    <label for="forwarder_bl_dt">B.L. date of Forwarder</label>
                                                </div>
                                            </div>
                                            <!--17-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="payment_inv_sd_date"
                                                        placeholder="Payment sub. DT" class="form-control" v-model="
                                                            inputField.payment_inv_sd_date
                                                        " autocomplete="off" required />
                                                    <label for="payment_inv_sd_date">
                                                        Payment sub. DT
                                                    </label>
                                                </div>
                                            </div>
                                            <!--3-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label ">
                                                    <v-select class="select-data" v-model="inputField.staffing_location"
                                                        :options="Object.values(resultData.stuffing_location)"
                                                        label="code" :reduce="(stuffing) => stuffing.id"
                                                        placeholder="Choose Staffing Location...." id="staffing_location"></v-select>

                                                    <label for="staffing_location">Stuffing Location</label>
                                                </div>
                                            </div>
                                            <!--8-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <textarea id="feeder_vessel" v-model="
                                                        inputField.feeder_vessel
                                                    " placeholder="Enter Feeder Vessel" style="
                                                            border-radius: 6px;
                                                            border: 1px solid
                                                                #d7dbda;
                                                            height: 35px;
                                                            border-color: #d7dbda;
                                                            width: 100%;
                                                            padding: 5px 12px;
                                                        " autocomplete="off" rows="1"></textarea>

                                                    <label for="feeder_vessel">Feeder Vessel</label>
                                                </div>
                                            </div>
                                            <!--13-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <v-select v-model="
                                                        inputField.feeder_mode
                                                    " :options="feeder_modes" label="feeder_modes"
                                                        placeholder="Select Freight Mode" id="freight_mode">
                                                    </v-select>
                                                    <label for="freight_mode">
                                                        Freight Mode
                                                    </label>
                                                </div>
                                            </div>
                                            <!--18-->
                                            <!-- <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="etd_feeder" v-model="inputField.etd_feeder"
                                                        class="form-control" autocomplete="off" />
                                                    <label for="etd_feeder">Etd. Feeder</label>
                                                </div>
                                            </div> -->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="fr_dt"
                                                        placeholder="Payment sub. DT" class="form-control" v-model="
                                                            inputField.fr_dt
                                                        " autocomplete="off" required />
                                                    <label for="fr_dt">
                                                        Financing Request DT
                                                    </label>
                                                </div>
                                            </div>

                                            <!--4-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" v-model="
                                                        inputField.staffing_dt
                                                    " class="datepicker form-control" id="staffing_dt"
                                                        autocomplete="off" />
                                                    <label for="staffing_dt">Staffing Dt.</label>
                                                </div>
                                            </div>
                                            <!--9-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="feeder_voyage_no"
                                                        v-model="inputField.feeder_voyage_no" class="form-control"
                                                        autocomplete="off" placeholder="Enter Feeder Voyage No" />
                                                    <label for="feeder_voyage_no">Feeder Voyage No</label>
                                                </div>
                                            </div>
                                            <!--14-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="bl_release_date"
                                                        placeholder="BL Release Date" class="form-control" v-model="
                                                            inputField.bl_release_date
                                                        " autocomplete="off" required />
                                                    <label for="bl_release_date">
                                                        BL Release Date
                                                    </label>
                                                </div>
                                            </div>
                                            <!--19-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="eta_feeder" v-model="inputField.eta_feeder"
                                                        class="form-control" autocomplete="off" />
                                                    <label for="eta_feeder">Eta. Feeder</label>
                                                </div>
                                            </div>

                                            <!--5-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="fcr_no" v-model="
                                                        inputField.fcr_no
                                                    " class="form-control" autocomplete="off"
                                                        placeholder="Enter FCR No." />
                                                    <label for="fcr_no">FCR No.</label>
                                                </div>
                                            </div>
                                            <!--10-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <template v-if="data.value.vessel_sail_approve_status !== 'approved'">
                                                        <input type="date" id="vessel_sail" :disabled="parseInt(data.value.vessel_sail_lock_status) === 1 ? true  : false" v-model="
                                                        inputField.vessel_sail" :min="min_date" class="form-control" autocomplete="off" />
                                                    </template>
                                                    <template v-else>
                                                        <input type="date" id="vessel_sail" :min="min_date" disabled :value="inputField.vessel_sail" class="form-control" autocomplete="off" />
                                                    </template>

                                                    <label for="vessel_sail">Ship on Board (Vessel Sail)</label>
                                                </div>
                                            </div>
                                             <!--15-->
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="doc_sub_buyer_date"
                                                        placeholder="Document sub. to buyer" class="form-control"
                                                        v-model="
                                                            inputField.doc_sub_buyer_date
                                                        " autocomplete="off" required />
                                                    <label for="doc_sub_buyer_date">
                                                        Document sub. to buyer
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="bl_surrender_date"
                                                        placeholder="BL Surrender Date" class="form-control" v-model="
                                                            inputField.bl_surrender_date
                                                        " autocomplete="off" required />
                                                    <label for="bl_surrender_date">
                                                        BL Surrender Date
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="mbl_no"
                                                        class="form-control" v-model="
                                                            inputField.mbl_no
                                                        " autocomplete="off" required />
                                                    <label for="mbl_no">
                                                        MBL No
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="mbl_date"
                                                        class="form-control" v-model="
                                                            inputField.mbl_date
                                                        " autocomplete="off" required />
                                                    <label for="mbl_date">
                                                        MBL Date
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="certificate_origin_date" class="form-control" v-model="inputField.certificate_origin_date" autocomplete="off">
                                                    <label for="certificate_origin_date">Certificate Origin Date</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="feeder_amount" placeholder="Freight Amount"
                                                            class="form-control" v-model="
                                                                inputField.feeder_amount
                                                            " @input="setFeederDollarAmount" autocomplete="off" required />
                                                        <label for="feeder_amount">
                                                            Freight Amount BDT
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="feeder_exc_rate" placeholder="Freight Amount"
                                                            class="form-control" v-model="
                                                                inputField.feeder_exc_rate
                                                            " @input="setFeederDollarAmount" autocomplete="off" required />
                                                        <label for="feeder_exc_rate">
                                                            Freight Amount Exchange Rate
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="feeder_dollar_amount" placeholder="Freight Amount"
                                                            class="form-control" v-model="
                                                                inputField.feeder_dollar_amount
                                                            " autocomplete="off" required />
                                                        <label for="feeder_dollar_amount">
                                                            Freight Amount USD
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="freight_rcv_usd" placeholder="Freight Amount"
                                                            class="form-control" v-model="
                                                                inputField.freight_rcv_usd
                                                            " autocomplete="off" required />
                                                        <label for="freight_rcv_usd">
                                                            Freight Received USD
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                    <input type="text" id="insurance_no"
                                                        v-model="inputField.insurance_no" class="form-control"
                                                        autocomplete="off" placeholder="Enter insurance No" />
                                                    <label for="insurance_no">Insurance No</label>
                                                </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="insurance_charge"
                                                            placeholder="Insurance Amount" class="form-control" v-model="
                                                                inputField.insurance_charge
                                                            " @input="setInsuranceDollarAmount" autocomplete="off" required />
                                                        <label for="insurance_charge">
                                                            Insurance Amount
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="insurance_exc_rate"
                                                            placeholder="Insurance Amount" class="form-control" v-model="
                                                                inputField.insurance_exc_rate
                                                            " @input="setInsuranceDollarAmount" autocomplete="off" required />
                                                        <label for="insurance_exc_rate">
                                                            Insurance Amount Exchange Rate
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 py-0">
                                                    <div class="form-group has-float-label">
                                                        <input type="number" id="insurance_dollar_amount"
                                                            placeholder="Insurance Amount" class="form-control" v-model="
                                                                inputField.insurance_dollar_amount
                                                            " autocomplete="off" required />
                                                        <label for="insurance_dollar_amount">
                                                            Insurance Amount USD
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
                                                <div class="form-group has-float-label">
                                                    <v-select class="select-data" v-model="inputField.hub"
                                                        :options="resultData.hub" label="hub_name"
                                                        :reduce="(hub_name) => hub_name.id"
                                                        placeholder="Choose Hub..."></v-select>

                                                    <label for="hub">Hub</label>
                                                </div>
                                                <div class="form-group has-float-label">
                                                    <input type="text" id="mother_voyage_no"
                                                        v-model="inputField.mother_voyage_no" class="form-control"
                                                        autocomplete="off" placeholder="Enter Mother Voyage No" />
                                                    <label for="mother_voyage_no">Mother Voyage No</label>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label">
                                                    <textarea id="mother_vessel" v-model="
                                                        inputField.mother_vessel
                                                    " placeholder="Enter Mother Vessel" style="
                                                            border-radius: 6px;
                                                            border: 1px solid
                                                                #d7dbda;
                                                            height: 35px;
                                                            border-color: #d7dbda;
                                                            width: 100%;
                                                            padding: 5px 12px;
                                                        " autocomplete="off" rows="1"></textarea>

                                                    <label for="mother_vessel">Mother Vessel</label>
                                                </div>

                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="etd_hub" v-model="
                                                        inputField.etd_hub
                                                    " class="form-control" autocomplete="off" />
                                                    <label for="etd_hub">Etd. Hub</label>
                                                </div>



                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label">
                                                    <input type="date" id="eta_dest" v-model="
                                                        inputField.eta_dest
                                                    " class="form-control" autocomplete="off" />
                                                    <label for="eta_dest">Eta. Dest.</label>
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

                                        <div class="row table-responsive mt-1" style="
                                                max-height: 250px;
                                                width: auto;
                                                padding: 0px 15px;
                                            ">
                                            <table class="table table-hover table-sm table-bordered" style="
                                                    text-align: center;
                                                    display: table;
                                                ">
                                                <thead>
                                                    <tr>
                                                        <th scope="col" style="width: 50px">
                                                            <button class="btn btn-xs btn-outline-success" @click="
                                                                addContainerRow
                                                            ">
                                                                <i class="ace-icon fa fa-plus"></i>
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
                                                    <tr v-for="(
                                                            container_data,
                                                            index
                                                        ) in inputField.container" :key="index">
                                                        <td>
                                                            <button class="btn btn-xs btn-outline-danger" @click="
                                                                removeContainerRow(
                                                                    index
                                                                )
                                                            ">
                                                                <i class="ace-icon fa fa-trash">
                                                                </i>
                                                            </button>
                                                        </td>

                                                        <td>
                                                            <input type="text" v-model="
                                                                container_data.container_number
                                                            " class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="
                                                                container_data.container_size
                                                            " class="form-control" autocomplete="off" />
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="
                                                                container_data.container_sl
                                                            " class="form-control" autocomplete="off" />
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

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-success" @click="update">
                                            <i class="fa fa-save"></i> Update
                                        </button>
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
                staffing_location: null,
                feeder_amount :0,
                feeder_exc_rate :0,
                feeder_dollar_amount :0,
                insurance_charge :0,
                insurance_exc_rate :0,
                insurance_dollar_amount :0,
                forwarder_id:'',
                mbl_no:'',
                mbl_date:'',
                certificate_origin_date: '',
                bl_date: '',
                bl_no: '',
                weight_record_status: 0,
                po_list: [],
            },
            feeder_modes: ["Collect", "Prepaid"],
            import_fabric_from_epz: false,
            bl_date_approve_status: "",
            min_date:null
        };
    },
    created() {
        this.resultData = this.data;
        console.log(3);
        console.log(this.resultData);
        this.inputField.export_master_id = this.resultData.value.id;
        this.inputField.shipping_co = this.resultData.value.shipping_company_id
            ? this.resultData.value.shipping_company_id
            : "";
        this.inputField.voyage = this.resultData.value.voyage;
        this.inputField.staffing_dt = this.resultData.value.staffing_date;
        this.inputField.vsl_berth = this.resultData.value.vessel_berth;
        this.inputField.staffing_location =
            this.resultData.value.staffing_location ? parseInt(this.resultData.value.staffing_location) : null;
        this.inputField.bl_no = this.resultData.value.bl_no;
        this.inputField.bl_date = this.resultData.value.bl_date;
        this.bl_date_approve_status = this.resultData.value.bl_date_approve_status;
        this.inputField.insurance_date = this.resultData.value.insurance_date;
        this.inputField.insurance_no = this.resultData.value.insurance_no;
        this.inputField.insurance_charge = this.resultData.value.insurance_charge;
        this.inputField.lc_receive_date = this.resultData.value.lc_receive_date;
        this.inputField.doc_sub_buyer_date = this.resultData.value.doc_sub_buyer_date;
        this.inputField.payment_inv_sd_date = this.resultData.value.payment_inv_sd_date;
        this.inputField.fr_dt =this.resultData.value.fr_dt;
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
        // this.inputField.forwarder_name = this.resultData.value.forwarder_name;
        this.inputField.forwarder_id = this.resultData.value.forwarder_id ? parseInt(this.resultData.value.forwarder_id) : '';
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

        this.inputField.eta_feeder = this.resultData.value.eta_feeder;
        this.inputField.feeder_voyage_no = this.resultData.value.feeder_voyage_no;
        this.inputField.mother_voyage_no = this.resultData.value.mother_voyage_no;
        this.inputField.etd_feeder = this.resultData.value.etd_feeder;
        this.inputField.feeder_exc_rate = this.resultData.value.feeder_exc_rate;
        this.inputField.feeder_dollar_amount = this.resultData.value.feeder_dollar_amount;
        this.inputField.freight_rcv_usd = this.resultData.value.freight_rcv_usd;
        this.inputField.insurance_exc_rate = this.resultData.value.insurance_exc_rate;
        this.inputField.insurance_dollar_amount = this.resultData.value.insurance_dollar_amount;
        this.inputField.mbl_no = this.resultData.value.mbl_no;
        this.inputField.mbl_date = this.resultData.value.mbl_date;
        this.inputField.certificate_origin_date = this.resultData.value.certificate_origin_date;
        console.log('Certificate Origin Date: '+this.resultData.value.certificate_origin_date);
        this.inputField.weight_record_status = this.resultData.weight_record_status;
        this.inputField.po_list = this.resultData.po_list;
        this.loader = false;
        this.min_date = moment().subtract(3, 'days').format("YYYY-MM-DD");
    },
    computed: {},
    methods: {
        setFeederDollarAmount()
        {

            let feeder_amount = this.inputField.feeder_amount ? parseFloat(this.inputField.feeder_amount) : 0;
            let feeder_exc_rate = this.inputField.feeder_exc_rate ? parseFloat(this.inputField.feeder_exc_rate) : 0;
            if(feeder_amount > 0 && feeder_exc_rate > 0)
            {

                this.inputField.feeder_dollar_amount = (feeder_amount/feeder_exc_rate).toFixed(2);
                console.log(this.inputField.feeder_dollar_amount);
            }else{
                console.log(0);
                this.inputField.feeder_dollar_amount = 0;
            }

        },
        setInsuranceDollarAmount()
        {
            let insurance_charge = this.inputField.insurance_charge ? parseFloat(this.inputField.insurance_charge) : 0;
            let insurance_exc_rate = this.inputField.insurance_exc_rate ? parseFloat(this.inputField.insurance_exc_rate) : 0;
            if(insurance_charge > 0 && insurance_exc_rate > 0)
            {
                this.inputField.insurance_dollar_amount = (insurance_charge/insurance_exc_rate).toFixed(2);
            }else{
                this.inputField.insurance_dollar_amount = 0;
            }
        },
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
            let flag = false;
            if (self.inputField.shipping_bill_no && !self.inputField.shipping_bill_date) {
                flag = true;
                $.notify("Shipping bill date is required", "error");
            }
            if (self.inputField.bl_no && !self.inputField.bl_date) {
                flag = true;
                $.notify("Bl date is required", "error");
            }
            if(!flag)
            {
                if(self.inputField.weight_record_status !== 1 && self.inputField.po_list.length > 0)
                {
                    if(self.inputField.po_list.reduce((total,{net_weight}) => parseFloat(total)+parseFloat(net_weight||0),0) <= 0)
                    {
                        $.notify("Net weight is required", "error");
                        return;
                    }
                }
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
                                self.$emit("refreshTable");
                                self.$emit("hideModal");
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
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
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
</style>
