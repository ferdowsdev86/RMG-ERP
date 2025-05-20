<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <u><h2 class="text-center font-weight-bold">Challan Generate</h2></u>
                <div class="row mt-2">
                    <div class="col-lg-5">
                        <div class="row mb-0">
                            <div class="col-lg-6 py-0 font-weight-bold">Supplier</div>
                            <div class="col-lg-6 py-0">{{inputField.supplier}}</div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-lg-6 py-0 font-weight-bold">LC Number</div>
                            <div class="col-lg-6 py-0">{{inputField.lc_number}}</div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-lg-6 py-0 font-weight-bold">Invoice No</div>
                            <div class="col-lg-6 py-0">{{inputField.inv_no }}</div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-lg-6 py-0 font-weight-bold">PACKAGE QUANTITY</div>
                            <div class="col-lg-6 py-0">{{inputField.package}}</div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-lg-6 py-0 font-weight-bold">Gross Weight</div>
                            <div class="col-lg-6 py-0">{{inputField.weight}}</div>
                        </div>
                    </div>
                    <div class="col-lg-7 pt-0">
                        <div style="background-color: azure; padding: 15px; border: 1px solid #CCC; border-radius: 5px;">
                            <!-- 
                            <div v-for="(challan, ind) in whouseInput" :key="ind"> -->
                                <div class="row mt-0">
                                    <div class="col-lg-3">
                                        <v-select
                                            v-model="challan.warehouse_id"
                                            :options="resultData.mcon_warehouses"
                                            label="name"
                                            :reduce="wh => wh.id"
                                            placeholder="Select Warehouse..."
                                        ></v-select>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="" class="custom-label-input">Challan Date</label>
                                        <input type="date" v-model="challan.challan_date" placeholder="Challan Date" class="form-control bg-white">
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="" class="custom-label-input">Transport Date</label>
                                        <input type="date" v-model="challan.transport_date" placeholder="Transport Date" class="form-control bg-white">
                                    </div>
                                    <div class="col-lg-3">
                                        <input type="text" v-model="challan.transport_name" placeholder="Transport Name" class="form-control bg-white">
                                    </div>
                                </div>
                                <div class="row mt-0">
                                    <div class="col-lg-3">
                                        <input type="text" v-model="challan.driver_name" placeholder="Driver Name" class="form-control bg-white">
                                    </div>
                                    <div class="col-lg-3">
                                        <input type="text" v-model="challan.driver_mobile" placeholder="Driver Mobile" class="form-control bg-white">
                                    </div>
                                    <div class="col-lg-3">
                                        <input type="text" v-model="challan.driver_licence_no" placeholder="Drever Licence No" class="form-control bg-white">
                                    </div>
                                    <div class="col-lg-3">
                                        <input type="text" v-model="challan.vechile_number" placeholder="Vehicle Number" class="form-control bg-white">
                                    </div>
                                </div>
                                <div class="row mt-0">
                                    <div class="col-lg-3">
                                        <input type="text" v-model="challan.lock_number" placeholder="Lock Number" class="form-control bg-white">
                                    </div>
                                    <div class="col-lg-9">
                                        <input type="text" v-model="challan.remarks" placeholder="Remarks" class="form-control bg-white">
                                    </div>
                                </div>
                                <div class="row mt-0">
                                    <div class="col-lg-12">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr class="text-center">
                                                    <th width="10">Sl</th>
                                                    <th width="10">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                            <label class="custom-control-label font-weight-bold" for="select_all"></label>
                                                        </div>
                                                    </th>
                                                    <th>Item Name</th>
                                                    <th width="150">Qty</th>
                                                    <th width="200">UOM</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, i) in childItems" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" :id="`select_all_${i}`" @change="select_single_item()" v-model="approvalData.ids" :value="item.id">
                                                            <label class="custom-control-label" :for="`select_all_${i}`"></label>
                                                        </div>
                                                    </td>
                                                    <td>{{ item.mcon_items?.name }}</td>
                                                    <td>
                                                        <input type="number" :id="`transfer_qty_${i}`" v-model="item.transfer_qty" placeholder="Qty" class="form-control bg-white">
                                                    </td>
                                                    <td>
                                                        <v-select
                                                            v-model="item.uom"
                                                            :options="resultData.item_units"
                                                            label="name"
                                                            :reduce="wh => wh.id"
                                                        ></v-select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- <div class="row mt-0">
                                    <div class="col-lg-1">
                                        <button @click="removeRow(ind)"><i class="fa fa-times fa-2x text-danger"></i></button>
                                    </div>
                                </div> -->
                            <!-- </div> -->
                            
                            <div class="row mt-0">
                                <!-- <div class="col-lg-2"><a type="button" class="text-primary" @click="addRow"><i class="fa fa-plus-circle"></i> One More Warehouse</a></div>
                                <div class="col-lg-7"></div> -->
                                <div class="col-lg-12 text-right">
                                    <button type="button" class="btn btn-primary" @click="challan_generate" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Generate</button>
                                </div>
                            </div>
                        </div>    
                    </div>
                </div>
            </div>
            <v-app> </v-app>
        </div>

        <div class="panel panel-info">
            <div class="panel-body" id="print-area">
                <u><h2 class="text-center font-weight-bold">
                    Delivery Challan<br><strong>Challan No# {{ challan.number }}</strong><br>
                    <a @click="printChallan" class="float-right btn btn-sm btn-primary no-print">Print</a></h2>
                </u>
                <template>
                    <div class="row">
                        <div class="col-lg-4 col-4">                            
                            Transport Naame: {{ challan.transport_name }}<br>
                            Lock Number: {{ challan.lock_number }}<br>
                            Destination: {{ challan.warehouse_id }}
                        </div>
                        <div class="col-lg-4 col-4">
                            Driver Name: {{ challan.driver_name }} <br>
                            Driver Mobile: {{ challan.driver_mobile }} <br>
                            Driver Licence No: {{ challan.driver_licence_no }}
                        </div>
                        <div class="col-lg-4 col-4">
                            Challan Date: {{ challan.challan_date }} <br>
                            Transport Date: {{ challan.transport_date }} <br>
                            Vehicle Number: {{ challan.vechile_number }}
                        </div>
                    </div>
                    <h4 class="font-weight-bold py-2">Challan Items</h4>
                    <table class="table table-bordered mb-0 w-100">
                        <thead>
                            <tr class="text-center">
                                <th width="10">Sl</th>
                                <th>Item Name</th>
                                <th width="150">Qty</th>
                                <th width="200">UOM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, i) in challan_items" :key="i">
                                <td class="text-center">{{ i+1 }}</td>
                                <td>{{ item.name }}</td>
                                <td>{{ item.qty }}</td>
                                <td>{{ getUomName(item.uom) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row my-2">
                        <div class="col-lg-12">
                            <strong>Remarks:</strong> {{ challan.remarks }}
                        </div>
                    </div>
                    <div class="row my-2 text-center">
                        <div class="col-lg-4 col-4"><hr class="w-75 mx-auto">Receive By</div>
                        <div class="col-lg-4 col-4"><hr class="w-75 mx-auto">Check By</div>
                        <div class="col-lg-4 col-4"><hr class="w-75 mx-auto">Authorised By</div>
                    </div>
                </template>
            </div>
        </div>    
    </div>
    
    <!-- /.page-content -->
</template>

<script>
import SimplePrint from "simple-print";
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
            selectAll:false,
            approvalData:{
                ids:[]
            },
            challan_items: [],
            challan: {
                number: "",
                warehouse_id: "",
                challan_date: "",
                transport_date: "",
                transport_name: "",
                driver_name: "",
                driver_mobile: "",
                driver_licence_no: "",
                lock_number: "",
                remarks: "",
                items: [
                    {
                        id: "",
                        qty: "",
                        uom_id: ""
                    }
                ]
            },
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
            currentTime: '',
            warehouse_qty: 0,
            whouseInput: [],
            port_list_single: "",
            query: "",
            selected: false,
            selected_pi_no: "",
            suggestions: { data: [] },
            Fabric_field: false,
            Accessories_field: false,
            childItems:[]
        };
    },

    props: ["data"],

    mounted() {
        this.childItems = this.data.import_child_details.map(item => {
            item.transfer_qty = null;
            item.uom = null;
            return item;
        });
    },

    created() {
        
        this.resultData = this.data;
        if(this.resultData.cons_dispatches.length > 0){
            this.resultData.cons_dispatches.forEach(dispatch => {
                this.whouseInput.push({
                    warehouse_id: dispatch.warehouse_id,
                    qty: dispatch.qty,
                    uom_id: dispatch.uom_id,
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
        getUomName(id) {
            const uom = this.resultData.item_units.find(u => u.id === id);
            return uom ? uom.name : '';
        },
        printChallan() {
            const printContents = document.getElementById('print-area').innerHTML;
            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Challan</title>');
            printWindow.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
            printWindow.document.write('</head><body>');
            printWindow.document.write(printContents);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        },
        getCheckedItems() {
            return this.childItems.filter(item => item.checked);
        },
        select_all(){
            this.selectAll = !this.selectAll;
            this.approvalData.ids = [];
            if(this.selectAll && this.childItems.length > 0)
            {
                this.approvalData.ids = this.childItems.map(item => item.id);
                // this.childItems.forEach(item => {
                //     item.checked = this.selectAll;
                // });
            }            
        },

        select_single_item(item){
            // this.selectAll = this.childItems.every(child => child.checked);
            this.selectAll = this.approvalData.ids.length === this.childItems.length ? true : false;            
        },

        removeRow(index) {
            this.whouseInput.splice(index, 1);
        },
        async challan_generate(){
            console.log(this.childItems);
            // const now = new Date();
            // this.currentTime = now.getTime();
            const impm_id = parseInt(this.resultData.import_master.id);
            const wh_id = parseInt(this.challan.warehouse_id);
            let challan_no = "";
            if(impm_id < 10000){
                challan_no += '0'.impm_id;
            }

            if(wh_id < 10){
                challan_no += '-00'.wh_id;
            }
            
            challan_no += '-01';
            this.challan.number = challan_no;

            this.challan_items = [];

            this.childItems.forEach(item => {
                console.log(item.transfer_qty);
                if(item.transfer_qty && parseFloat(item.transfer_qty) > 0){
                    this.challan_items.push({
                        name: item.mcon_items?.name,
                        qty: item.transfer_qty,
                        uom: item.uom
                    });
                }
            });
            console.log(this.challan_items);
            // console.log(impm_id, this.challan.warehouse_id);

            // this.btnDisable = this.btnLoader = true;
            // axios.post('/commercial/import/local_chalan/generate', {
            //     consignment_id: this.resultData.import_master.id,
            //     dispatches: this.whouseInput
            // })
            // .then(rsp => {
            //     console.log(rsp);
            //     this.btnDisable = this.btnLoader = false;
            //     // $.notify(rsp.data.msg, rsp.data.err);
            //     // console.log(rsp.data);
            // })
            // .catch(error => {
            //     console.error(error);
            // });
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
        },
        addRow() {
            this.whouseInput.push(
                {
                    warehouse_id: "",
                    qty: 0,
                    uom_id: "",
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
    .custom-label-input{
        position: absolute;
        z-index: 9;
        top: 2px;
        left: 25px;
        background: #FFF;
        padding: 0 5px;
    }
    .custom-control-label{
        min-width: 1px;
    }
</style>
