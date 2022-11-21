<template>
    <div class="modal-body">
        <div class="modal-content-result content-result" id="body_result_section">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="ud_no" placeholder="Enter UD No" class="form-control" v-model="fields.ud_no" autocomplete="off" required />
                                <label for="ud_no"> UD NO </label>
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="date" id="ud_date" placeholder="Enter UD Date" class="form-control" v-model="fields.ud_date" autocomplete="off" required />
                                <label for="ud_date"> UD Date </label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.foc_id" :options="invoiceNo" label="invoice_no" :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No"> </v-select>
                                <label for="file_no">Foc Invoice</label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" id="ud_remarks" placeholder="Enter Remarks" class="form-control" v-model="fields.remarks" autocomplete="off" required />
                                <label for="ud_remarks"> Remarks </label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-6" style="padding-bottom: 0px !important;">
                                    <div class="form-group has-float-label">
                                        <input type="text" id="ud_gmt_qty" class="form-control" v-model="fields.ud_foc_qty" autocomplete="off" />
                                        <label for="ud_gmt_qty"> Garment Qty </label>
                                    </div>
                                </div>
                                <div class="col-6" style="padding-bottom: 0px !important;">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-outline-success btn-md" @click="sendFocId" style="width: 100%; border-radius: 5px;"><i class="fa fa-refresh"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-sm" @click="saveFoc()" style="width: 100%; border-radius: 5px;">
                                            Save
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel">
                <div class="panel-heading">
                    <h6>Foc Info</h6>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0" cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle;" width="1%"><button class="btn btn-xs btn-outline-success" @click="addItemRow"><i class="ace-icon fa fa-plus"></i></button></th>

                                        <th style="vertical-align: middle;" width="1%">SL</th>
                                        <th style="vertical-align: middle;" width="10%">Contract No</th>
                                        
                                        <th style="vertical-align: middle;" width="10%">Supplier</th>
                                        <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                        <th style="vertical-align: middle;" width="10%">UOM</th>
                                        <th style="vertical-align: middle;" width="10%">Item</th>
                                        <th style="vertical-align: middle;" width="10%">Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Consumption</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <tr v-for="(item, k) in focInfo"  v-bind:key="k">
                                        <td>
                                            <button v-if="k !== 0" class="btn btn-xs btn-outline-danger" @click="removeItemRow(k)"><i class="ace-icon fa fa-trash"></i></button>
                                        </td>
                                        <td>{{k+1}}</td>
                                        <td>{{item.lc_contract_no}}</td>

                                        <td>{{ item.sup_name }}</td>
                                        <td>{{item.delivery_date}}</td>
                                        <td> <v-select v-model="item.uom_id" :options="uomInfo" label="measurement_name" :reduce="(measurement_name) => measurement_name.id" placeholder="Select Uom"> </v-select></td>

                                        <td>
                                            <v-select v-model="item.item_id" :options="catItemInfo" label="item_name" :reduce="(item_name) => item_name.id" placeholder="Select Item"> </v-select>
                                        </td>
                                        <td>
                                            <input type="text" v-model="item.quantity" class="form-control" autocomplete="off" required  />
                                        </td>
                                        
                                        <td>
                                            <input type="text" v-model="item.consumption" class="form-control" autocomplete="off" required />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "CreateUdContent",

        data() {
            return {
                base_url: window.location.origin,
                change_ud_to_foc: true,
                fields: {
                    ud_no: "",
                    remarks: "",
                    ud_date: "",
                    ud_foc_qty: "",
                    foc_id: "",
                    file_id: "",
                    ud_amend_qty: "",
                    
                },
                item:{
                        sup_name: '',
                        delivery_date: '',
                        lc_contract_no: '',
                        sales_contract_id: '',
                        item_id: '',
                        quantity: '',
                        supplier_sup_id: '',
                        measurement_name: '',
                        uom_id: '',
                        consumption: '',
                    },
                
                focInfo:[]
            };
        },

        props: ["invoiceNo","catItemInfo",'uomInfo'],

        mounted() {},
        watch: {
              
        },
        created() {
            // console.log(this.catItemInfo);
        },
        computed: {},
        methods: {
            sendFocId() {
                // this.$emit("sendFocId", this.fields.foc_id);
                this.sendFocIdToFocInfo(this.fields.foc_id);
            },
            sendFocIdToFocInfo(focId){
                axios.get(`/commercial/import/ud/get_child_foc_info/${focId}`)
                .then((response) => {
                    this.item.sup_name = response.data.foc_child_info[0].sup_name;
                    this.item.delivery_date = response.data.foc_child_info[0].delivery_date;
                    this.item.lc_contract_no = response.data.foc_child_info[0].lc_contract_no;
                    this.item.sales_contract_id = response.data.foc_child_info[0].sales_contract_id;
                    this.item.item_id = response.data.foc_child_info[0].item_id;
                    this.item.quantity = response.data.foc_child_info[0].quantity;
                    this.item.value = response.data.foc_child_info[0].value;
                    this.item.supplier_sup_id = response.data.foc_child_info[0].supplier_sup_id;
                    this.item.measurement_name = response.data.foc_child_info[0].measurement_name;
                    this.item.uom_id = response.data.foc_child_info[0].uom_id;
                    this.focInfo = [JSON.parse(JSON.stringify(this.item))];
                    this.fields.file_id = response.data.foc_child_info[0].file_id;
                    
                    
                })
                .catch((error) => {
                console.log(error);
                this.errors = true;
                });
            },
            saveFoc() {
                try {
                    this.fields.items = this.focInfo;
                    axios
                        .post("/commercial/import/ud/foc_store", this.fields)

                        .then((response) => {
                            if (response.data.type === "success") {
                                this.fields = {
                                    ud_no: "",
                                    remarks: "",
                                    ud_date: "",
                                    ud_foc_qty: "",
                                    foc_id: "",
                                    file_id: "",
                                    ud_amend_qty: "",
                                };
                                this.$emit('hideCreateUdModal')
                                window.location.href = "/commercial/import/ud";
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    $.notify(response.data.message, response.data.type);
                    console.log(e);
                }
            },
            addItemRow() {
                let item = JSON.parse(JSON.stringify(this.item));
                this.focInfo.push(item);
            },
            removeItemRow(index) {
                if (this.focInfo.length !== 1) {
                    this.focInfo.splice(index, 1);
                }
            },

            

            
        },
    };
</script>

<style scoped></style>
