<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-10"></div>

            <div class="col-2 text-center">
                <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printFunction()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                    <i class="las la-print"></i>
                </button>
            </div>
        </div>

        <div class="panel-body" id="printArea">
            <u><h2 class="text-center">Consignment Update Report</h2></u>
            <h5 class="text-center" style="width: auto;">FILE # {{inputField.file}}</h5>
            <h5 class="text-center" style="width: auto;">BUYER :{{inputField.buyer_list}}</h5>
            <!-- <h4 v-if="inputField.buyer_list" class="text-center" style="width: auto;"> <span style=" width:200px !important; border:1px solid #b7b5b5 !important; padding: 5px !important; font-size: 16px;  font-weight: bold;">{{inputField.file}}.& {{inputField.buyer_list}}</span></h4>
             <h4 v-else class="text-center" style="width: auto;"> <span style=" width:200px !important; border:1px solid #b7b5b5 !important; padding: 5px !important; ">{{inputField.file}}</span> </h4> -->
            <div class="row mt-2">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless table-hover">
                            <tbody>
                                <!-- <tr v-if="!epz_ship_mode"> -->
                                <tr style="height: 35px !important;">
                                    <th style="text-align: left !important; width: 33.33%;">
                                        <span style="width: 200px !important; border: 1px solid #b7b5b5 !important; padding: 5px !important; font-size: 14px; font-weight: bold;">
                                            {{String(inputField.item).toUpperCase().replace(',', "/")}}
                                        </span>
                                    </th>
                                    <th style="text-align: center; width: 33.33%;">
                                        <span style="width: 200px !important; border: 1px solid #b7b5b5 !important; padding: 5px !important; font-size: 14px; font-weight: bold;">{{String(inputField.ship_mode).toUpperCase()}}</span>
                                    </th>
                                    <th style="text-align: right !important; width: 33.33%;">
                                        <span style="width: 200px !important; border: 1px solid #b7b5b5 !important; padding: 5px !important; font-size: 14px; font-weight: bold;">FREIGHT : {{String(inputField.freight).toUpperCase()}}</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid #b7b5b5 !important; text-align: center;">{{inputField.bank}}</th>
                                    <th style="border: 1px solid #b7b5b5 !important; text-align: center;">{{inputField.lc_number}}</th>
                                    <th style="border: 1px solid #b7b5b5 !important; text-align: center;">{{inputField.bbk_reference_no}}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12">
                    <table class="table table-sm table-borderless table-hover">
                        <tbody>
                            <!-- <tr v-if="!epz_ship_mode"> -->
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">NAME&nbsp;OF&nbsp;UNIT</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{inputField.unit}}</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">NAME&nbsp;OF&nbsp;SUPPLIER</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{inputField.supplier}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">DOCUMENTS&nbsp;ENTRY&nbsp;DATE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{inputField.doc_entry_date}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">LAST&nbsp;DATE&nbsp;OF&nbsp;SHIPMENT</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{inputField.last_shipment_date}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">TOTAL&nbsp;LC&nbsp;VALUE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(inputField.total_amend_value)}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">CONSIGNMENT&nbsp;VALUE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(inputField.pkg_value) }}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">HOUSE&nbsp;BL&nbsp;NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{inputField.transport_doc_ref}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">BL&nbsp;DATE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{inputField.transport_doc_date }}</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">MASTER&nbsp;BL/HBL&nbsp;NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{inputField.transport_doc_no}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">PACKAGE&nbsp;QUANTITY</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{inputField.package}}</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 20%;">ACC/FAB&nbsp;QUANTITY</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 35%;">&nbsp;{{inputField.acc_fab_qty }}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 15%;">GROSS&nbsp;WEIGHT</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 15%;">&nbsp;{{inputField.weight}}</th>
                                <th style="text-align: center; border: 1px solid #b7b5b5 !important; width: 7%;">CBM</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 7%;">&nbsp;{{inputField.cbm }}</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">HS&nbsp;CODE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">&nbsp;{{inputField.hs_code ? Object.values(inputField.hs_code).toString() :''}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">Delivery Date</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="3">&nbsp;{{ inputField.delivery }}</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">UD/AMENDMENT&nbsp;NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">DOCUMENTS&nbsp;TRACKING&nbsp;DETAILS</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;</th>
                            </tr>
                        </tbody>
                    </table>
                    <!--
                        <div class="row">
                            <div class="col-2" style="font-size: 12px; ">NAME&nbsp;OF&nbsp;UNIT&nbsp;:</div>
                            <div class="col-10 text-left" style="font-size: 12px;" >{{inputField.unit}}</div>
                            <div class="col-10" style="font-size: 12px; ">NAME&nbsp;OF&nbsp;SUPPLIER&nbsp;:&nbsp;&nbsp;<span style="font-size: 1em; font-weight: none;" >{{inputField.supplier}}</span></div>
                            <div class="col-2 text-left" style="font-size: 12px;" ></div>
                            <div class="col-5" style="font-size: 12px; ">DOCUMENTS&nbsp;ENTRY&nbsp;DATE&nbsp;:&nbsp;&nbsp;<span style="font-size: 1em; font-weight: none;" >{{inputField.rcv_date}}</span></div>
                            <div class="col-1 text-left" style="font-size: 12px;" ></div>
                            <div class="col-5" style="font-size: 12px; ">LAST&nbsp;DATE&nbsp;OF&nbsp;SHIPMENT&nbsp;:&nbsp;&nbsp;<span style="font-size: 1em; font-weight: none;" >{{inputField.last_shipment_date}}</span></div>
                            <div class="col-1 text-left" style="font-size: 12px;" ></div>
                            <div class="col-3" style="font-size: 12px; ">TOTAL&nbsp;LC&nbsp;VALUE&nbsp;:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{inputField.total_amend_value}}</div>
                            <div class="col-3" style="font-size: 12px; ">CONSIGNMENT&nbsp;VALUE&nbsp;:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{inputField.pkg_value }}</div>
                            <div class="col-3" style="font-size: 12px; ">HOUSE&nbsp;BL&nbsp;NO&nbsp;:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{inputField.transport_doc_ref}}</div>
                            <div class="col-3" style="font-size: 12px; ">BL&nbsp;DATE:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{inputField.transport_doc_date }}</div>
                            <div class="col-3" style="font-size: 12px; ">MASTER&nbsp;BL/HBL&nbsp;NO:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{inputField.transport_doc_no}}</div>
                            <div class="col-3" style="font-size: 12px; " >PACKAGE&nbsp;QUANTITY&nbsp;:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{inputField.package}}</div>

                            <div class="col-3" style="font-size: 12px; ">ACC/FAB&nbsp;QUANTITY&nbsp;:</div>
                            <div class="col-3 text-left" style="font-size: 12px;" >{{ inputField.acc_fab_qty }}</div>
                            <div class="col-3" style="font-size: 12px; ">GROSS&nbsp;WEIGHT&nbsp;:</div>
                            <div class="col-1  text-left" style="font-size: 12px;" >{{inputField.weight}}</div>
                            <div class="col-1" style="font-size: 12px; " >CBM&nbsp;:</div>
                            <div class="col-1 text-left" style="font-size: 12px;" >{{this.inputField.cbm }}</div>

                            <div class="col-3" style="font-size: 12px; ">UD/AMENDMENT&nbsp;NO&nbsp;:</div>
                            <div class="col-9 text-left" style="font-size: 12px;" ></div>
                            <div class="col-4" style="font-size: 12px ; ">DOCUMENTS&nbsp;TRACKING&nbsp;DETAILS&nbsp;:</div>
                            <div class="col-8 text-left" style="font-size: 12px;" ></div>

                        </div> -->
                </div>

                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th colspan="2" style="border: 1px solid #b7b5b5 !important; height: 25px !important; text-align: center;">INSURANCE&nbsp;COVERNOTE&nbsp;NUMBER</th>
                                </tr>
                                <template v-if="data.insurance_mc.length > 0">
                                    <tr v-for="(value,i) in data.insurance_mc" :key="i">
                                        <td  style="text-align: center; border: 1px solid #b7b5b5 !important; height: 25px !important; width: 50%;" v-for="(mc,j) in value" :key="i+'_'+j">{{ mc.mc_code }}</td>
                                    </tr>
                                </template>
                                <template v-else><tr><td style="text-align: center; border: 1px solid #b7b5b5 !important; height: 25px !important; width: 50%;"></td></tr></template>
                                <!-- <tr>
                                    <th style="text-align: center; border: 1px solid #b7b5b5 !important; height: 25px !important; width: 50%;">
                                        {{ inputField.insurance_covernote[0] != null ? inputField.insurance_covernote[0].covernote_no : '' }}
                                    </th>
                                    <th style="text-align: center; border: 1px solid #b7b5b5 !important; height: 25px !important; width: 50%;">
                                        {{ inputField.insurance_covernote[1] != null ? inputField.insurance_covernote[1].covernote_no : '' }}
                                    </th>
                                </tr>
                                <tr>
                                    <th style="text-align: center; border: 1px solid #b7b5b5 !important; height: 25px !important;">{{ inputField.insurance_covernote[2] != null ? inputField.insurance_covernote[2].covernote_no : '' }}</th>
                                    <th style="text-align: center; border: 1px solid #b7b5b5 !important; height: 25px !important;">{{ inputField.insurance_covernote[3] != null ? inputField.insurance_covernote[3].covernote_no : '' }}</th>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <u>
                        <h4 class="border-left-heading">
                            VESSEL INFORMATION :
                        </h4>
                    </u>
                </div>

                <div class="col-12">
                    <table class="table table-sm table-borderless table-hover">
                        <tbody>
                            <!-- <tr v-if="!epz_ship_mode"> -->
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;">CONTAINER TYPE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" v-if="inputField.fcl==1">&nbsp;FCL</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" v-if="inputField.fcl==0">&nbsp;LCL</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="2">SHIPPING COMPANY</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="2">&nbsp;{{inputField.ship_co}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="1">CONTAINER NO. & SIZE</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5" v-if="inputField.container_size_one && inputField.container_size_two && inputField.container_size_three">
                                    &nbsp;{{this.inputField.container_size_one}}&nbsp;,&nbsp;{{this.inputField.container_size_two}}&nbsp;&&nbsp;{{this.inputField.container_size_three}}
                                </th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5" v-else-if="inputField.container_size_one && inputField.container_size_two">
                                    &nbsp;{{this.inputField.container_size_one}}&nbsp;,&nbsp;{{this.inputField.container_size_two}}
                                </th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5" v-else-if="inputField.container_size_one">&nbsp;{{this.inputField.container_size_one}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5" v-else>&nbsp;</th>
                            </tr>
                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="1">M.VESSEL & VOYAGE NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{inputField.mother_vessel!=null?inputField.mother_vessel.vessel_name:''}}&nbsp;{{inputField.mother_voyage_no}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="1">F.VESSEL & VOYAGE NO</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important;" colspan="5">&nbsp;{{inputField.feeder_vessel!=null?inputField.feeder_vessel.vessel_name:''}}&nbsp;{{this.inputField.feeder_voyage_no}}</th>
                            </tr>

                            <tr>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 24.66%;">ETA&nbsp;BANGLADESH</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 16.66%;">&nbsp;{{this.inputField.eta_ctg}}</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 8.66%;">ATA</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 10.66%;">&nbsp;{{ this.inputField.vsl_berth }}</th>
                                <th style="text-align: center; border: 1px solid #b7b5b5 !important; width: 19.66%;">UNSTUFF</th>
                                <th style="text-align: left; border: 1px solid #b7b5b5 !important; width: 19.66%;">&nbsp;{{this.inputField.container_unstaff_date }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div style="background-color: azure; padding: 15px; border: 1px solid #CCC; border-radius: 5px;">
                <div class="row text-center">
                    <div class="col-lg-2">Warehouse</div>
                    <div class="col-lg-2">Qty</div>
                    <div class="col-lg-2">UOM</div>
                    <div class="col-lg-3">Invoice No</div>
                    <div class="col-lg-3">Challan No</div>
                </div>
                <div class="row mt-0" v-for="(whi, ind) in whouseInput" :key="ind">
                    <div class="col-lg-2">
                        <v-select
                            v-model="whi.warehouse_id"
                            :options="resultData.mcon_warehouses"
                            label="name"
                            :reduce="wh => wh.id"
                        ></v-select>
                    </div>
                    <div class="col-lg-2">
                        <input type="number" v-model="whi.qty" placeholder="Qty" class="form-control bg-white">
                    </div>
                    <div class="col-lg-2">
                        <v-select
                            v-model="whi.item_unit"
                            :options="resultData.item_units"
                            label="name"
                            :reduce="wh => wh.id"
                        ></v-select>
                    </div>
                    <div class="col-lg-3">
                        <input type="text" v-model="whi.invoice_no" placeholder="Invoice No" class="form-control bg-white">
                    </div>
                    <div class="col-lg-2">
                        <input type="text" v-model="whi.challan_no" placeholder="Challan No" class="form-control bg-white">
                    </div>
                    <div class="col-lg-1">
                        <button @click="removeRow(ind)"><i class="fa fa-times fa-2x text-danger"></i></button>
                    </div>
                </div>
                <div class="row mt-0">
                    <div class="col-lg-2"><a type="button" class="text-primary" @click="addRow"><i class="fa fa-plus-circle"></i> One More Warehouse</a></div>
                    <div class="col-lg-7"></div>
                    <div class="col-lg-3 text-right">
                        <button type="button" class="btn btn-primary" @click="warehouse_dispatch_save" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>

    <!-- /.page-content -->
</template>

<script>
    import SimplePrint from "simple-print";
import Warehouse from "../../Setup/Warehouse.vue";
    export default {
        name: "Consignment_Data_Dispatch",
        data() {
            return {
                btnDisable: false,
                btnLoader: false,
                url: window.location.origin,
                epz_ship_mode: true,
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
                totalPiInputedQtyCheck: false,
                totalPiValue: "",
                totalPiQuantity: 0,
                total_inputed_qty: 0,
                inputField: {
                    import_master_id: "",
                    f_uom: "",
                    f_currency: "",
                    acc_uom: "",
                    acc_currency: "",
                    import_code: "",
                    ilc_nbr: "",
                    country: "",
                    port: "",
                    ship_mode: "",
                    ship_co: "",
                    freight: "",
                    doc_type: "",
                    feeder_vessel: "",
                    mother_vessel: "",
                    rcv_date: "",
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
                },
                pi_input: [
                    {
                        inv_no: "",
                        inv_date: "",
                        pi_no: "",
                        u_price: "",
                        f_qty: "",
                        value: "",
                    },
                ],
                warehouse_qty: 0,
                whouseInput: [],
                port_list_single: "",
                query: "",
                selected: false,
                selected_pi_no: "",
                suggestions: { data: [] },
                Fabric_field: false,
                Accessories_field: false,
            };
        },

        props: ["data"],

        mounted() {},

        created() {
            
            this.resultData = this.data;
            if(this.resultData.cons_dispatches.length > 0){
                this.resultData.cons_dispatches.forEach(dispatch => {
                    this.whouseInput.push({
                        warehouse_id: dispatch.warehouse_id,
                        qty: dispatch.qty,
                        item_unit: dispatch.uom_id,
                        invoice_no: dispatch.invoice_no,
                        challan_no: dispatch.challan_no
                    });
                });
            } else {
                this.addRow();
            }
            this.inputField.import_code = this.resultData.importCode;
            this.inputField.import_master_id = this.resultData.import_master.id;

            this.inputField.ilc_nbr = this.resultData.import_master.btb_master_id;
            this.inputField.lc_number = this.resultData.btb_list[0].lc_number;
            this.inputField.lc_status = this.resultData.btb_list[0].lc_status;
            this.setIlcWiseBtbInfo();
            this.inputField.country = this.resultData.import_master.country_id != 0 ? parseInt(this.resultData.import_master.country_id) : "";
            this.getCountryWisePortData();
            this.inputField.port = this.resultData.import_master.port_id != 0 ? this.resultData.import_master.port_id : "";
            this.inputField.last_shipment_date = this.resultData.last_shipment_date;
            this.inputField.insurance_covernote = this.resultData.insurance_covernote ;
            console.log('insurance_covernote_no',this.resultData.insurance_covernote)
            // this.inputField.insurance_covernote_no = this.resultData.insurance_covernote_no ? this.resultData.btb_list[0].insurance_cover_no.split(",") : null;
            // console.log('last_shipment_date',this.resultData.last_shipment_date);
            // console.log('insurance_covernote_no',this.resultData.insurance_covernote_no);

            this.inputField.container_unstaff_date = this.resultData.import_master.container_unstaff_date;
            this.inputField.vsl_berth = this.resultData.import_master.vsl_berth;
            this.inputField.eta_ctg = this.resultData.import_master.eta_ctg;

            this.inputField.ship_mode = this.resultData.ship_mode != null ? this.resultData.ship_mode.shipping_mode_name : "";
            console.log(this.inputField.ship_mode);

            this.inputField.ship_co = this.resultData.shipping_company != null ? this.resultData.shipping_company.ship_company_name : "";

            this.inputField.freight = this.resultData.import_master.freight;
            this.inputField.doc_type = this.resultData.import_master.doc_type;
            this.inputField.feeder_vessel = this.resultData.feeder_vessel;
            this.inputField.mother_vessel = this.resultData.mother_vessel;
            this.inputField.rcv_date = this.resultData.import_master.doc_recv_date;
            this.inputField.doc_entry_date = this.resultData.import_master.doc_entry_date;
            this.inputField.transport_doc_no = this.resultData.import_master.transp_doc_no1;
            this.inputField.transport_doc_ref = this.resultData.import_master.transp_doc_no2;
            this.inputField.transport_doc_date = this.resultData.import_master.transp_doc_date;
            this.inputField.weight = this.resultData.import_master.weight;
            this.inputField.cbm = this.resultData.import_master.cubic_measurement;
            this.inputField.package = this.resultData.import_master.package;
            this.inputField.mother_voyage_no = this.resultData.import_master.mother_voyage_vessel_no;
            this.inputField.feeder_voyage_no = this.resultData.import_master.feeder_voyage_vessel_no;
            this.inputField.buyer_list = this.resultData.buyer_list;

            this.inputField.hs_code = this.resultData.hs_code;
            this.inputField.delivery = this.resultData.import_master.delivery;

            this.inputField.fab_qty = this.resultData.import_master.fab_qty;
            this.inputField.pkg_value = this.resultData.import_master.pkg_value;
            this.inputField.f_uom = this.resultData.fab_uom;
            this.inputField.f_value = this.resultData.import_master.fab_value;
            this.inputField.f_currency = this.resultData.f_currency;
            this.inputField.inv_no = this.resultData.import_master.inv_no;
            this.inputField.inv_date = this.resultData.import_master.inv_date;

            this.inputField.acc_qty = this.resultData.import_master.acc_qty;
            this.inputField.acc_uom = this.resultData.acc_uom;
            this.inputField.acc_value = this.resultData.import_master.acc_value;
            this.inputField.acc_currency = this.resultData.acc_currency;

            // this.inputField.acc_fab_qty = 0;
            // this.inputField.acc_fab_value = 0;
            this.checkTotalQuantity();
            this.inputField.fcl = this.resultData.import_master.fcl ? parseInt(this.resultData.import_master.fcl) : "";

            if (Object.values(this.resultData.import_child_container).length > 3) {
                this.inputField.container = this.resultData.import_child_container.slice(-3);

            } else {
                this.inputField.container = Object.values(this.resultData.import_child_container);

            }

            this.inputField.container_size_one = this.inputField.container[0] ? this.inputField.container[0].container_name.concat("/", this.inputField.container[0].container_size) : "";
            this.inputField.container_size_two = this.inputField.container[1] ? this.inputField.container[1].container_name.concat("/", this.inputField.container[1].container_size) : "";
            this.inputField.container_size_three = this.inputField.container[2] ? this.inputField.container[2].container_name.concat("/", this.inputField.container[2].container_size) : "";
            // {{this.inputField.container[0].container_name}}-{{this.inputField.container[0].container_size}},</div>
            //                     <div class="col-3" style="font-size: 12px;">{{this.inputField.container[1].container_name}}-{{this.inputField.container[1].container_size}} &</div>
            //                     <div class="col-3" style="font-size: 12px;">{{this.inputField.container[2].container_name}}-{{this.inputField.container[2].container_size}}</div>

            this.inputField.pi = this.resultData.import_child;
            this.totalPiQty();
            this.shipModeWiseBlDateNameAndField();
            console.log(this.inputField.item);
            // if (this.inputField.item == "Fab, Acc") {
                this.inputField.acc_fab_qty = parseInt(this.inputField.fab_qty) + parseInt(this.inputField.acc_qty);
            //}
            // if (this.inputField.item == "Fab") {
            //     this.inputField.acc_fab_qty = this.inputField.fab_qty;
            // }
            // if (this.inputField.item == "Acc") {
            //     this.inputField.acc_fab_qty = this.inputField.acc_qty;
            // }
        },
        computed: {
            filteredOptions() {
                return [
                    {
                        data: this.suggestions.data.filter((option) => {
                            return option.pi_no.toLowerCase().indexOf(this.query.toLowerCase()) > -1;
                        }),
                    },
                ];
            },
        },
        methods: {
            removeRow(index) {
                this.whouseInput.splice(index, 1);
            },
            async warehouse_dispatch_save(){
                this.btnDisable = this.btnLoader = true;
                axios.post('/commercial/import/local_chalan/dispatch', {
                    consignment_id: this.resultData.import_master.id,
                    dispatches: this.whouseInput
                })
                .then(response => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(response.data.msg, response.data.err);
                    console.log(response.data);
                })
                .catch(error => {
                    console.error(error);
                });
                // console.log(this.whouseInput);
                // this.btnDisable = this.btnLoader = true;
                // try {
                //     await axios.post('/commercial/import/local_chalan/dispatch', {
                //         consignment_id: this.resultData.import_master,  // if needed
                //         dispatches: this.whouseInput // this.rows is your array of rows
                //     }).then((rsp) => {
                //         console.log(rsp);
                //         this.btnDisable = this.btnLoader = false;
                //     });
                // } catch (error) {
                //     console.error("Error saving customer:", error);
                //     alert("An error occurred while saving the customer.");
                // }
            },
            addRow() {
                this.whouseInput.push(
                    {
                        warehouse_id: "",
                        qty: 0,
                        item_unit: "",
                        invoice_no: "",
                        challan_no: ""
                    }
                );
            },
            printFunction() {
                var base_url = window.location.origin;
                console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/consignment-report.css"],
                });

                print.render(document.getElementById("printArea"));
            },
            totalPiQty() {
                var totalQty = 0;
                var totalValue = 0;
                this.inputField.pi.forEach((val) => {
                    totalQty += val.f_qty ? parseFloat(val.f_qty) : 0;
                    totalValue += val.value ? parseFloat(val.value) : 0;
                });
                this.totalPiQuantity = totalQty;
                this.totalPiValue = totalValue;
                this.checkPiQtyAndInputedQty();
            },
            checkPiQtyAndInputedQty() {
                if (parseFloat(this.totalPiQuantity) > parseFloat(this.total_inputed_qty)) {
                    this.totalPiInputedQtyCheck = true;
                } else {
                    this.totalPiInputedQtyCheck = false;
                }
            },
            checkTotalQuantity() {
                var fab_qty = this.inputField.fab_qty ? parseFloat(this.inputField.fab_qty) : 0;
                var acc_qty = this.inputField.acc_qty ? parseFloat(this.inputField.acc_qty) : 0;
                var total_amend_amount = this.inputField.total_amend_amount ? parseFloat(this.inputField.total_amend_amount) : 0;
                this.total_inputed_qty = fab_qty + acc_qty;
                if (fab_qty + acc_qty > total_amend_amount) {
                    this.totalQtyCheck = true;
                } else {
                    this.totalQtyCheck = false;
                }
                this.checkPiQtyAndInputedQty();
            },
            shipModeWiseBlDateNameAndField() {
                var shipping_mode_name = this.inputField.ship_mode;

                this.doc_date = "B.L. Dt";
                this.epz_ship_mode = false;

                if (shipping_mode_name == "Air") {
                    this.doc_date = "Air Way B.L. Dt";
                } else if (shipping_mode_name == "Sea") {
                    this.doc_date = "Sea B.L. Dt";
                } else if (shipping_mode_name == "Truck") {
                    this.doc_date = "Truck Data";
                } else if (shipping_mode_name == "Road") {
                    this.doc_date = "Road Data";
                } else if (shipping_mode_name == "EPZ") {
                    this.epz_ship_mode = true;
                    this.inputField.country = "";
                    this.inputField.port = "";
                    this.inputField.ship_co = "";
                }
            },
            getCountryWisePortData() {
                this.inputField.port = "";
                if (this.inputField.country) {
                    axios
                        .get("/commercial/import/local_chalan/getCountryWisePortData", {
                            params: { cnt_id: this.inputField.country },
                        })
                        .then((response) => {
                            if (response.data.type === "success") {
                                if (response.data.value.length == 0) {
                                    $.notify("This country has no port information!", "error");
                                }
                                this.port_list = response.data.value;
                                this.port_list_single = response.data.port_list;
                            }
                        });
                }
            },
            setIlcWiseBtbInfo() {
                this.Accessories_field = false;
                this.Fabric_field = false;
                this.inputField.bbk_reference_no = "";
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
                this.total_inputed_qty = 0;
                this.totalPiInputedQtyCheck = false;
                this.inputField.pi = [];
                if (this.inputField.ilc_nbr) {
                    this.resultData.btb_list.forEach((val) => {
                        if (val.id == this.inputField.ilc_nbr) {
                            this.inputField.supplier = val.sup_name;
                            this.inputField.unit = val.hr_unit_short_name;
                            this.inputField.file = val.file_no;
                            this.inputField.item = val.item_name;
                            this.inputField.bank = val.bank_short_name;
                            this.inputField.bbk_reference_no = val.bbk_reference_no;
                            this.inputField.insurance_cover_no = val.insurance_cover_no;
                            this.inputField.total_amend_amount = val.total_pi_qty;
                            this.inputField.total_amend_value = val.total_amend_amount;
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
    .autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
        background-color: #f6f6f6;
    }
    .autosuggest__results ul {
        height: 200px;
        overflow: auto;
    }
</style>
