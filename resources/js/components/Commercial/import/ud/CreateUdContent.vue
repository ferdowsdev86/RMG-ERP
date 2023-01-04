<template>
    <div class="modal-body">
        <div class="modal-content-result content-result" id="body_result_section">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-3">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="ud_no" placeholder="Enter UD No" class="form-control"
                                    v-model="fields.ud_no" autocomplete="off" required />
                                <label for="ud_no"> UD NO </label>
                            </div>

                            <div class="form-group has-required has-float-label">
                                <input type="date" id="ud_date" placeholder="Enter UD Date" class="form-control"
                                    v-model="fields.ud_date" autocomplete="off" required />
                                <label for="ud_date"> UD Date </label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group has-float-label">
                                <input type="text" id="ud_remarks" placeholder="Enter Remarks" class="form-control"
                                    v-model="fields.remarks" autocomplete="off" required />
                                <label for="ud_remarks"> Remarks </label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" id="ud_gmt_qty" class="form-control" v-model="fields.garment_qty"
                                    autocomplete="off" readonly />
                                <label for="ud_gmt_qty"> Garment Qty </label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group has-float-label">
                                <v-select v-model="file_id" :options="filesUd" label="file_no"
                                    :reduce="(file_no) => file_no.id" placeholder="Select File No" @input="slectFileNo">

                                </v-select>
                                <label for="file_no"> File</label>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            style="width: 100%; border-radius: 5px" @click="pi_dialog = true">
                                            <i class="fa fa-plus" aria-hidden="true"></i>PI
                                        </button>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            style="width: 100%; border-radius: 5px" @click="foc_dialog = true">
                                            <i class="fa fa-plus" aria-hidden="true"></i>FOC
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="form-group has-float-label">
                                <v-select v-model="fields.lc" :options="btbMaster" label="lc_number"
                                    :reduce="(lc_number) => lc_number.id" placeholder="Select Lc No" @input="slectLcNo"
                                    multiple>

                                </v-select>
                                <label for="lc"> Lc No </label>
                            </div> -->

                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <button type="button" class="btn btn-outline-success btn-md" @click="searchPiForUd()"
                                    style="width: 100%; border-radius: 5px">
                                    <i class="fa fa-refresh"></i> Search
                                </button>
                            </div>
                            <div class="form-group">
                                <!-- <button type="button" class="btn btn-primary btn-sm" id="add_order_button" data-toggle="modal" data-target="#right_modal_lg-group" style="width:100%;border-radius: 5px;">Add Order</button> -->
                                <button type="button" class="btn btn-primary btn-sm" @click="saveUd()"
                                    style="width: 100%; border-radius: 5px">
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel">
                <div class="panel-heading">
                    <h6>Pi Info</h6>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <table class="table custom-font-table detailTable table-bordered" width="50%"
                                cellpadding="0" cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle" width="10%">Contact No</th>
                                        <th style="vertical-align: middle" width="10%">Contact Value</th>
                                        <th style="vertical-align: middle" width="10%">Order No</th>
                                        <th style="vertical-align: middle" width="10%">PI No</th>
                                        <th style="vertical-align: middle" width="10%">Item</th>
                                        <th style="vertical-align: middle" width="10%">Supplier</th>
                                        <th style="vertical-align: middle" width="10%">Delivery Date</th>
                                        <th style="vertical-align: middle" width="10%">UOM</th>
                                        <th style="vertical-align: middle" width="10%">Garment Qty</th>
                                        <th style="vertical-align: middle" width="10%">Pi Qty</th>
                                        <th style="vertical-align: middle" width="10%">Consumption</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, k) in piInfo" v-bind:key="k">
                                        <td>{{ item.contract_no }}</td>
                                        <td>{{ item.contact_value }}</td>
                                        <td>{{ item.order_code }}</td>
                                        <td>{{ item.pi_no }}</td>
                                        <td>{{ item.item_name }}</td>
                                        <td>{{ item.sup_name }}</td>
                                        <td>{{ item.order_delivery_date }}</td>
                                        <td>{{ item.measurement_name }}</td>

                                        <td>
                                            <input type="text" v-model="item.req_garment_qty" class="form-control"
                                                autocomplete="off" required @input="calculatePiInformation(piInfo)" />
                                        </td>
                                        <td>{{ item.total_pi_qty }}</td>
                                        <td>
                                            <input type="text" v-model="item.consumption" class="form-control"
                                                autocomplete="off" required />
                                        </td>

                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-app>
            <!-- PI  modal -->
            <v-dialog v-model="pi_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            PI Search
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.lc" :options="btbMaster" label="lc_number"
                                            :reduce="(lc_number) => lc_number.id" placeholder="Select Lc No"
                                            @input="slectLcNo" multiple>

                                        </v-select>
                                        <label for="lc"> Lc No </label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="pi_dialog = false">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="searchPiForUd()" style="color: white;">
                            Search
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- PI modal -->

            <!-- Foc  modal -->
            <v-dialog v-model="foc_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            FOC Search
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.foc_id" :options="invoiceNo" label="invoice_no"
                                            :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                        </v-select>
                                        <label for="file_no">Foc Invoice</label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="foc_dialog = false">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="sendFocId()" style="color: white;">
                            Search
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- foc modal -->
        </v-app>
    </div>
</template>
  
<script>

export default {
    name: "CreateUdContent",

    data() {
        return {
            pi_dialog: false,
            foc_dialog: false,
            base_url: window.location.origin,
            change_ud_to_foc: true,
            fields: {
                ud_no: '',
                ud_date: '',
                remarks: '',
                garment_qty: '',
                lc: '',
                foc_id: null,
                items: []
            },
            file_id: "",
            piData: [],
            btbMaster: [],
            invoiceNo: [],
            btb_master_id: [],

        };
    },

    props: ["filesUd", "piInfo", "gmtQty"],

    mounted() {

    },
    watch: {
        gmtQty: function (newVal) {
            this.fields.garment_qty = newVal;
        },
        piInfo: function (piData) {
            this.fields.items = piData;
        },
    },
    created() {

    },
    computed: {

    },
    methods: {
        slectFileNo() {
            if (this.file_id) {
                axios.get(`/commercial/import/ud/filter/${this.file_id}`)
                    .then((response) => {

                        this.btbMaster = response.data.btbMaster;
                        this.invoiceNo = response.data.invoiceNo;
                        this.fields.file_no = this.file_id;
                        console.log(this.btbMaster);

                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }

        },
        slectLcNo() {
            this.btb_master_id = this.fields.lc;
        },
        searchPiForUd() {
            this.$emit('sendBtbId', this.btb_master_id)
        },
        uniqueItemsOnChange() {
            var checkque_items = [...new Set(this.piInfo.map(x => x.order_id))];
            var checkque_items = checkque_items.map(order_id => this.piInfo.find(x => x.order_id === order_id));
            var unique_items = checkque_items.map(function (item) {
                return {
                    order_id: item.order_id,
                    order_qty: item.order_qty
                };
            })

            this.calculateGarmentQty(unique_items);


        },
        calculateGarmentQty(unique_items) {
            var totalGermentQty = unique_items.reduce((acc, ele) => {
                return acc + parseInt(ele.order_qty);
            }, 0);

            this.fields.garment_qty = totalGermentQty;
        },
        saveUd() {
            try {
                axios
                    .post("/commercial/import/ud", this.fields)

                    .then((response) => {
                        //    console.log(response.data);
                        if (response.data.type === "success") {
                            this.fields = {
                                ud_no: '',
                                ud_date: '',
                                remarks: '',
                                garment_qty: '',
                                lc: ''
                            };
                            this.fields.items = [];
                            this.file_id = "";
                            this.piData = [];
                            this.btbMaster = [];
                            this.btb_master_id = [];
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
        calculatePiInformation(piInfo) {
            let garment_qty = 0;
            Object.values(piInfo).forEach((val) => {
                garment_qty += val.req_garment_qty ? parseFloat(val.req_garment_qty) : 0;
            });
            this.fields.garment_qty = garment_qty;
        }


    },
};
</script>
  
<style scoped>

</style>
  