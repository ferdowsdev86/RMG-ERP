<template>
    <div class="panel panel-info">
        <div class="panel-body">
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
                                        <th >Ship Mode</th>
                                        <td >{{inputField.ship_mode}}</td>
                                        <th >Country</th>
                                        <td >
                                            {{inputField.country !=null?resultData.countryList[inputField.country]:''}}
                                        </td>
                                        <th >Port</th>
                                        <td >{{port_list_single.port_name}}</td>
                                        <th >Shipping Company</th>
                                        <td >{{inputField.ship_co}}</td>
                                        
                                    </tr>
                                        <tr>
                                        <th >Freight</th>
                                        <td >{{inputField.freight}}</td>
                                        <th >Doc Type</th>
                                        <td >{{inputField.doc_type}}</td>
                                        <th >Mother Vessel</th>
                                        <td >{{inputField.mother_vessel!=null?inputField.mother_vessel.vessel_name:''}}</td>
                                        <th >Mother voyage No.</th>
                                        <td >{{inputField.mother_voyage_no}}</td>
                                    </tr>
                                        <tr>
                                        <th >Feeder Vessel</th>
                                        <td >{{inputField.feeder_vessel!=null?inputField.feeder_vessel.vessel_name:''}}</td>
                                        <th >Feeder voyage No.</th>
                                        <td >{{inputField.feeder_voyage_no}}</td>
                                        <th >Docoument Received Date</th>
                                        <td >{{inputField.rcv_date}}</td>
                                        <th >Master BL NO</th>
                                        <td >{{inputField.transport_doc_no}}</td>
                                    </tr>
                                    <tr>
                                        <th >House BL No</th>
                                        <td >{{inputField.transport_doc_ref}}</td>
                                        <th >{{ doc_date }}</th>
                                        <td >{{inputField.transport_doc_date}}</td>
                                        <th >Bank Submission Date</th>
                                        <td >{{inputField.bank_sub_date}}</td>
                                        <th >Weight(KG)</th>
                                        <td >{{inputField.weight}}</td>
                                    </tr>
                                    <tr>
                                        <th >CBM</th>
                                        <td >{{inputField.cbm}}</td>
                                        <th >Package</th>
                                        <td >{{inputField.package}}</td>
                                        
                                    </tr>
                                        <tr v-if="Fabric_field">
                                        <th >Fab Qty</th>
                                        <td >{{inputField.fab_qty}}</td>
                                        <th >Fab UOM</th>
                                        <td >{{inputField.f_uom!=null?inputField.f_uom.measurement_short_name:''}}</td>
                                        <th >Fab Value</th>
                                        <td >{{inputField.f_value}}</td>
                                        <th >Fab Currency</th>
                                        <td >{{inputField.f_currency!=null?inputField.f_currency.currency_name:''}}</td>
                                    </tr>
                                        <tr v-if="Accessories_field">
                                        <th >Acc Qty</th>
                                        <td >{{inputField.acc_qty}}</td>
                                        <th >Acc UOM</th>
                                        <td >{{inputField.acc_uom!=null?inputField.acc_uom.measurement_short_name:''}}</td>
                                        <th >Acc Value</th>
                                        <td >{{inputField.acc_value}}</td>
                                            <th >Acc Currency</th>
                                        <td >{{inputField.acc_currency!=null?inputField.acc_currency.currency_name:''}}</td>
                                        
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
                                            <th >Item</th>
                                            <td >{{inputField.item}}</td>
                                            <th >Total Qty</th>
                                            <td >{{inputField.total_amend_amount}}</td>
                                            <th >File</th>
                                            <td >{{inputField.file}}</td>
                                            <th >Unit</th>
                                            <td >{{inputField.unit}}</td>
                                        </tr>
                                            <tr>
                                            <th >Supplier</th>
                                            <td >{{inputField.supplier}}</td>
                                            <th >Bank</th>
                                            <td >{{inputField.bank}}</td>
                                            <th >BD Bank Ref. NO</th>
                                            <td >{{inputField.bbk_reference_no}}</td>
                                            <th >Insurance Cover No.</th>
                                            <td >{{inputField.insurance_cover_no}}</td>
                                        </tr>
                                            <tr>
                                            <th >Total value</th>
                                            <td >{{inputField.total_amend_value}}</td>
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
                                            <th scope="col">Container</th>
                                            <th scope="col">Size</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr
                                            v-for="(
                                                container_data, index
                                            ) in inputField.container"
                                            :key="index"
                                        >
                                          <td>
                                                {{container_data.container_name}}
                                          </td>
                                            <td>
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
                                          <td>{{pi_data.inv_no}}</td>
                                          <td>{{pi_data.inv_date}}</td>
                                          <td>{{pi_data.pi_no}}</td>
                                          <td>{{pi_data.u_price}}</td>
                                          <td>{{pi_data.f_qty}}</td>
                                          <td>{{pi_data.value}}</td>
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
export default {
    name: "Consignment_Data_Entry",
    data() {
        return {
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

        this.inputField.fab_qty = this.resultData.import_master.fab_qty;
        this.inputField.f_uom = this.resultData.fab_uom;
        this.inputField.f_value = this.resultData.import_master.fab_value;
        this.inputField.f_currency = this.resultData.f_currency;

        this.inputField.acc_qty = this.resultData.import_master.acc_qty;
        this.inputField.acc_uom = this.resultData.acc_uom;
        this.inputField.acc_value = this.resultData.import_master.acc_value;
        this.inputField.acc_currency = this.resultData.acc_currency;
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
