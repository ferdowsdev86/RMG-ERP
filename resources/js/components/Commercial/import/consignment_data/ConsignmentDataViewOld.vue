<template>
    <div class="panel panel-info">
        <div class="row ">
                        <div class="col-10">
                      
                        </div>

                        <div class="col-2 text-center">
                            <a
                            type="button"
                            class="btn btn-sm btn-info hidden-print"
                            data-toggle="tooltip"
                            data-placement="top"
                            title="Consignment Edit"
                            :href="url+'/commercial/import/local_chalan/edit/'+resultData.id"
                            ><i
                                class="ace-icon fa fa-pencil"
                            ></i>
                          </a>
                            <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print"
                                @click="printFunction()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px;"
                            >
                                <i class="las la-print"></i>
                            </button>

                        </div>
                        
            
                    </div>
       
        <div class="panel-body" id="printArea">
            <h2 class="text-center">Progress Report</h2>
            	<div class="col-12">
                    <h3 class="border-left-heading">
                        Consignment:
                    </h3>
                </div>
                   	<div class="col-12">
                          <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover">
                                <tbody>
                                    <!-- <tr v-if="!epz_ship_mode"> -->
                                    <tr>
                                        <th style="border:1px solid #000 !important; width: 12%;">LC&nbsp;No</th>
                                        <td style="border:1px solid #000 !important; width: 12%;">:&nbsp;<b>{{inputField.lc_number}}</b></td>
                                        <th style="border:1px solid #000 !important; width: 12%;">LC&nbsp;Type</th>
                                        <td  style="border:1px solid #000 !important; width: 12%;">:&nbsp;{{inputField.lc_status}}</td>
                                        <th  style="border:1px solid #000 !important; width: 12%;">Country</th>
                                        <td style="border:1px solid #000 !important; width: 12%;">:&nbsp;{{inputField.country !=null?resultData.countryList[inputField.country]:''}}
                                        </td>
                                        <th style="border:1px solid #000 !important; width: 12%;">Port</th>
                                        <td style="border:1px solid #000 !important; width: 12%;">:&nbsp;{{inputField.port !=null?resultData.portList[inputField.port]:''}}
                                        </td>
                                        
                                       
                                        
                                    </tr>
                                        <tr>
                                        <th style="border:1px solid #000 !important;">Ship&nbsp;Mode</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.ship_mode}}</td>
                                        <th style="border:1px solid #000 !important;">Shipping&nbsp;Company</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.ship_co}}</td>
                                        <th style="border:1px solid #000 !important;">Freigh</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;<b>{{inputField.freight}}</b></td>
                                        <th style="border:1px solid #000 !important;">Doc&nbsp;Type</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.doc_type}}</td>
                                        
                                        
                                    </tr>
                                        <tr>
                                        <th style="border:1px solid #000 !important;">Mother&nbsp;Vessel</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.mother_vessel!=null?inputField.mother_vessel.vessel_name:''}}</td>
                                        <th style="border:1px solid #000 !important;">Mother&nbsp;voyage&nbsp;No</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.mother_voyage_no}}</td>
                                        <th style="border:1px solid #000 !important;">Feeder&nbsp;Vessel</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.feeder_vessel!=null?inputField.feeder_vessel.vessel_name:''}}</td>
                                        <th style="border:1px solid #000 !important;">Feeder&nbsp;voyage&nbsp;No</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.feeder_voyage_no}}</td>
                                       
                                    </tr>
                                    <tr>
                                        <th style="border:1px solid #000 !important;">Docoument&nbsp;Received&nbsp;Date</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.rcv_date}}</td>
                                        <th style="border:1px solid #000 !important;">Master&nbsp;BL&nbsp;NO</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;<b>{{inputField.transport_doc_no}}</b></td>
                                        <th style="border:1px solid #000 !important;">House&nbsp;BL&nbsp;No</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;<b>{{inputField.transport_doc_ref}}</b></td>
                                        
                                        <th style="border:1px solid #000 !important;">Weight(KG)</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.weight}}</td>
                                    </tr>
                                    <tr>
                                        <th style="border:1px solid #000 !important;">Consign&nbsp;Value</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.pkg_value }}</td>
                                        <th style="border:1px solid #000 !important;">Invoice&nbsp;NO</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.inv_no}}</td>
                                        <th style="border:1px solid #000 !important;">Invoice&nbsp;Date</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.inv_date}}</td>
                                        <th style="border:1px solid #000 !important;">BL.&nbsp;Date</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.transport_doc_date }}</td>
                                    </tr>
                                   
                                   
                                        <tr v-if="Fabric_field">
                                        <th style="border:1px solid #000 !important;">CBM</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.cbm}}</td>
                                        <th style="border:1px solid #000 !important;">Package</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.package}}</td>
                                        <th style="border:1px solid #000 !important;">Fab&nbsp;Qty</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.fab_qty}}</td>
                                        <th style="border:1px solid #000 !important;">Fab&nbsp;UOM</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.f_uom!=null?inputField.f_uom.measurement_short_name:''}}</td>
                                    </tr>
                                        <tr v-if="Accessories_field">
                                            <th style="border:1px solid #000 !important;">CBM</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.cbm}}</td>
                                        <th style="border:1px solid #000 !important;">Package</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.package}}</td>
                                        <th style="border:1px solid #000 !important;">Acc&nbsp;Qty</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.acc_qty}}</td>
                                        <th style="border:1px solid #000 !important;">Acc&nbsp;UOM</th>
                                        <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.acc_uom!=null?inputField.acc_uom.measurement_short_name:''}}</td>
                                    </tr>
                                        
                                </tbody>
                            </table>
                                </div>
                            </div>

                          <div class="col-12">
                          <div class="table-responsive">
                          <table class="table table-sm table-bordered table-hover">
                                    <tbody>
                                        <tr>
                                           
                                            <th style="border:1px solid #000 !important;">Total&nbsp;Qty</th>
                                            <td style="border:1px solid #000 !important;">:&nbsp;{{inputField.total_amend_amount}}</td>
                                            <th style="border:1px solid #000 !important;">T&nbsp;L/C&nbsp;Value</th>
                                            <td style="border:1px solid #000 !important;">:&nbsp;<b>{{inputField.total_amend_value}}</b></td>
                                            <th style="border:1px solid #000 !important;">File</th>
                                            <td style="border:1px solid #000 !important;">:&nbsp;<b>{{inputField.file}}</b></td>
                                            <th style="border:1px solid #000 !important;">Unit&nbsp;:</th>
                                            <td style="border:1px solid #000 !important;">{{inputField.unit}}</td>
                                            <th style="border:1px solid #000 !important;">Item&nbsp;:</th>
                                            <td style="border:1px solid #000 !important;">{{inputField.item}}</td>
                                        </tr>
                                            <tr>
                                            <th style="border:1px solid #000 !important;">Bank&nbsp;:</th>
                                            <td style="border:1px solid #000 !important;">{{inputField.bank}}</td>
                                            <th style="border:1px solid #000 !important;">BD&nbsp;Bank&nbsp;Ref.&nbsp;NO</th>
                                            <td style="border:1px solid #000 !important;">{{inputField.bbk_reference_no}}</td>
                                            <th style="border:1px solid #000 !important;">Insurance&nbsp;Cover&nbsp;No.</th>
                                            <td style="border:1px solid #000 !important;">{{inputField.insurance_cover_no}}</td>
                                            <th style="border:1px solid #000 !important;">Supplier&nbsp;:</th>
                                            <td style="border:1px solid #000 !important;"><b>{{inputField.supplier}}</b></td>
                                            <th style="border:1px solid #000 !important;">Buyer&nbsp;:</th>
                                            <td style="border:1px solid #000 !important;">{{Object.values(inputField.buyer_list).toString()}}</td>
                                        </tr>
                                    </tbody>
                                        </table>
                                       </div>
                                    </div>

                            <div class="row">
                            <div class="col-12">
                                <h3 class="border-left-heading">
                                    Container Information :
                                </h3>
                            </div>
							</div>
							<div class="row">
                           <div class="col-12">
                                    <h6><b>Container Type :</b>
                                     <span v-if="inputField.fcl==1" >FCL</span>
                                     <span v-if="inputField.fcl==0">LCL</span>
                                     </h6>
                            </div>
                            <div class="col-6">
                                <table
                                    class="table table-hover table-sm table-bordered"
                                    style="text-align: center"
                                     >
                                    <thead>
                                        <tr>
                                            <th scope="col" style="border:1px solid #000 !important;">Container</th>
                                            <th scope="col" style="border:1px solid #000 !important;">Size</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr
                                            v-for="(
                                                container_data, index
                                            ) in inputField.container"
                                            :key="index"
                                        >
                                          <td style="border:1px solid #000 !important;">
                                                {{container_data.container_name}}
                                          </td>
                                            <td style="border:1px solid #000 !important;">
                                                {{container_data.container_size}}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                    </div>
                                    </div>

                        <div class="row">
                    	<div class="col-12">
                                <h3 class="border-left-heading">
                                    PI Information :
                                </h3>
                        </div>
                     
                	    <div class="col-12">
                                   <table
                                    class="table table-hover table-sm table-bordered"
                                    style="text-align: center"
                                    >
                                    <thead>
                                    <tr>
                                    <th scope="col" style="border:1px solid #000 !important;">PI. No.</th>
                                    <th scope="col" style="border:1px solid #000 !important;">Qty</th>
                                    <th scope="col" style="border:1px solid #000 !important;">Value</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(pi_data, index) in inputField.pi"
                                         :key="index"
                                        >
                                          <td style="border:1px solid #000 !important;">{{pi_data.pi_no}}</td>
                                          <td style="border:1px solid #000 !important;">{{pi_data.f_qty}}</td>
                                          <td style="border:1px solid #000 !important;"><b>{{pi_data.value.toFixed(2)}}</b></td>
                                        </tr>
                                        <tr v-if="inputField.pi.length > 0">
                                    <th style="border:1px solid #000 !important;">Total</th>
                                    <th style="border:1px solid #000 !important;">
                                        {{ totalPiQuantity }}
                                    </th>
                                    <th style="border:1px solid #000 !important;">
                                        {{ totalPiValue.toFixed(2) }}
                                    </th>
                                </tr>
                                    </tbody>
                                   </table>
                             </div>
                                  </div>

                                  <div class="row">
                    	<div class="col-12">
                                <h3 class="border-left-heading">
                                    Container Status :
                                </h3>
                        </div>
                     
                	    <div class="col-12">
                                   <table
                                    class="table table-hover table-sm table-borderless"
                                    style="text-align: center; width: 100%;"
                                    >
                                   
                                    <tbody>
                                        <tr>
                                          
                                          <td style=" width: 38%; text-align: left; font-size: 1.2em;">1. Document Entry By</td>
                                          <td style=" width: 2%;">:</td>
                                          <td style=" width: 60%;"></td>
                                        </tr>
                                      
                                        <tr>
                                         
                                          <td style=" text-align: left; font-size: 1.2em;">2. Document Checked By</td>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                        <tr>
                                         
                                          <td style=" text-align: left; font-size: 1.2em;">3. Document prepared for Bank Submission by</td>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                        <tr>
                                       
                                          <td style=" text-align: left; font-size: 1.2em;">4. Document Bank Submission Date</td>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                        <tr>
                                       
                                          <td style=" text-align: left; font-size: 1.2em;">5. Document prepared for C & F agents by</td>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                        <tr>
                                      
                                          <th style=" text-align: left; font-size: 1.2em;">6. UD/UD AMENDMENT</th>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                        <tr>
                                     
                                          <td style=" text-align: left; font-size: 1.2em;">7. Shipping Guarantee No.</td>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                        <tr>
                                         
                                          <td style=" text-align: left; font-size: 1.2em;">8.  Dispatch Date</td>
                                          <td style="">:</td>
                                          <td style=""></td>
                                        </tr>
                                      
                                    </tbody>
                                   </table>
                             </div>
                             <div class="col-12 mb-0">
                                <h5 class="m-1">
                                   9. Document type & receipt date :
                                </h5>
                                <table
                                    class="table table-hover table-sm table-bordered"
                                    style="text-align: center; width: 100%;"
                                    >
                                   
                                    <tbody>
                                        <tr>
                                          <td style="border:1px solid #000 !important;">Mail / Fax Document received date</td>
                                          <td style="border:1px solid #000 !important;">N/N Document Receipt info</td>
                                          
                                        </tr>

                                        <tr>
                                          <td style="border:1px solid #000 !important;"></td>
                                          <td style="border:1px solid #000 !important; text-align: left;">R. Dt.</td>
                                        </tr>
                                   
                                   
                                    </tbody>
                                   </table>
                            </div>
                             <div class="col-12 mb-0">
                                <h5 class="m-1">
                                   10. Document Discrepancy :
                                </h5>
                                 <hr class="mt-4">
                                 <hr class="mt-4">
                                 <hr class="mt-4">
                            </div>
                             <div class="col-12 mt-0">
                                <h5 class="m-1">
                                   13. Vessel Status :
                                </h5>
                                   <table
                                    class="table table-hover table-sm table-bordered"
                                    style="text-align: center; width: 100%;"
                                    >
                                   
                                    <tbody>
                                        <tr>
                                          <td style="border:1px solid #000 !important;">Feeder Name</td>
                                          <td style="border:1px solid #000 !important;">ETA Bangladesh</td>
                                          <td style="border:1px solid #000 !important;">ATA Bangladesh</td>
                                          <td style="border:1px solid #000 !important;">Information From</td>
                                        </tr>

                                        <tr>
                                          <td style="border:1px solid #000 !important;">Truck</td>
                                          <td style="border:1px solid #000 !important;"></td>
                                          <td style="border:1px solid #000 !important;"></td>
                                          <td style="border:1px solid #000 !important;"></td>
                                        </tr>
                                   
                                   
                                    </tbody>
                                   </table>
                                   </div>
                                  </div>
                                </div>
                                <v-app>

        </v-app>
    </div>

    <!-- /.page-content -->
</template>

<script>
 import SimplePrint from "simple-print";
export default {
    name: "Consignment_Data_View",
    data() {
        return {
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
            port_list_single:'',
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
        this.inputField.import_code = this.resultData.importCode;
        this.inputField.import_master_id = this.resultData.import_master.id;

        this.inputField.ilc_nbr = this.resultData.import_master.btb_master_id;
        this.inputField.lc_number = this.resultData.btb_list[0].lc_number;
        this.inputField.lc_status = this.resultData.btb_list[0].lc_status;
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
        console.log(this.resultData);
        this.inputField.ship_mode = 
        this.resultData.ship_mode!=null?
        this.resultData.ship_mode.shipping_mode_name:'';
        console.log(this.inputField.ship_mode);

        this.inputField.ship_co =
        this.resultData.shipping_company!=null?
        this.resultData.shipping_company.ship_company_name:'';

        this.inputField.freight = this.resultData.import_master.freight;
        this.inputField.doc_type = this.resultData.import_master.doc_type;
        this.inputField.feeder_vessel =
            this.resultData.feeder_vessel;
        this.inputField.mother_vessel = this.resultData.mother_vessel;
        this.inputField.rcv_date = this.resultData.import_master.doc_recv_date;
        this.inputField.transport_doc_no =
            this.resultData.import_master.transp_doc_no1;
        this.inputField.transport_doc_ref =
            this.resultData.import_master.transp_doc_no2;
        this.inputField.transport_doc_date =
            this.resultData.import_master.transp_doc_date;
        this.inputField.weight = this.resultData.import_master.weight;
        this.inputField.cbm = this.resultData.import_master.cubic_measurement;
        this.inputField.package = this.resultData.import_master.package;
        this.inputField.mother_voyage_no =
            this.resultData.import_master.mother_voyage_vessel_no;
        this.inputField.feeder_voyage_no =
            this.resultData.import_master.feeder_voyage_vessel_no;

        this.inputField.buyer_list = this.resultData.buyer_list;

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

        this.inputField.acc_fab_qty = (int)(this.inputField.fab_qty) + (int)(this.inputField.acc_qty);
        this.inputField.acc_fab_value = (int)(this.inputField.acc_value)+(int)(this.inputField.f_value);
        this.checkTotalQuantity();
        this.inputField.fcl = this.resultData.import_master.fcl
            ? parseInt(this.resultData.import_master.fcl)
            : "";
        this.inputField.container = this.resultData.import_child_container;

        this.inputField.pi = this.resultData.import_child;
        this.totalPiQty();
        this.shipModeWiseBlDateNameAndField();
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
            if (
                parseFloat(this.totalPiQuantity) >
                parseFloat(this.total_inputed_qty)
            ) {
                this.totalPiInputedQtyCheck = true;
            } else {
                this.totalPiInputedQtyCheck = false;
            }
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
         shipModeWiseBlDateNameAndField() {
            var shipping_mode_name = this.inputField.ship_mode;
           
        
            this.doc_date = "B.L. Dt";
            this.epz_ship_mode = false;

            if (shipping_mode_name == "Air") {
                this.doc_date = "Air Way B.L. Dt";
            }
            else if (shipping_mode_name == "Sea") {
                this.doc_date = "Sea B.L. Dt";
            }  
            else if (shipping_mode_name == "Truck") {
                this.doc_date = "Truck Data";
            } 
            else if (shipping_mode_name == "Road") {
                this.doc_date = "Road Data";
            } 
            else if (shipping_mode_name == "EPZ") {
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
