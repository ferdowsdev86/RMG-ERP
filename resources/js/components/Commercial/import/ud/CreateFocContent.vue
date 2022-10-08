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
                                        <input type="text" id="ud_gmt_qty" class="form-control" v-model="fields.ud_foc_qty" autocomplete="off" readonly />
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
                                        <th style="vertical-align: middle;" width="10%">Contract No</th>
                                        <th style="vertical-align: middle;" width="10%">Po NO</th>
                                        <th style="vertical-align: middle;" width="10%">Style</th>
                                        <th style="vertical-align: middle;" width="10%">Supplier</th>
                                        <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                        <th style="vertical-align: middle;" width="10%">UOM</th>
                                        <th style="vertical-align: middle;" width="10%">Garment Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Consumption</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, k) in focInfo" v-bind:key="k">
                                        <td>{{item.lc_contract_no}}</td>
                                        <td>
                                            {{ item.po_no }}
                                        </td>
                                        <td>{{ item.stl_no }}</td>
                                        <td>{{ item.sup_name }}</td>
                                        <td>{{item.order_delivery_date}}</td>
                                        <td>{{item.measurement_name}}</td>

                                        <td>
                                            <input type="text" v-model="item.quantity" class="form-control" autocomplete="off" required @input="uniqueItemsOnChange()" />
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
                    items: [],
                    foc_id: "",
                    file_id: "",
                    ud_amend_qty: "",
                },
            };
        },

        props: ["invoiceNo", "focInfo", "focQty"],

        mounted() {},
        watch: {
            focQty: function (newVal) {
                this.fields.ud_foc_qty = newVal;
            },
            focInfo: function(focData) { 
                this.fields.items = focData;

                var checkque_items = [...new Set(focData.map(x => x.file_id))];
                var checkque_items = checkque_items.map(file_id => focData.find(x => x.file_id === file_id));
                var file_id = checkque_items[0].file_id;
                this.fields.file_id = file_id;
            },
        },
        created() {},
        computed: {},
        methods: {
            sendFocId() {
                this.$emit("sendFocId", this.fields.foc_id);
            },
            saveFoc() {
                try {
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
                                this.fields.items = [];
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

            uniqueItemsOnChange () {
            var checkque_items = [...new Set(this.fields.items.map(x => x.foc_import_id))];

            var checkque_items = checkque_items.map(foc_import_id => this.fields.items.find(x => x.foc_import_id === foc_import_id));
            var unique_items = checkque_items.map(function (item) {
                return {
                foc_id: item.foc_import_id,
                foc_qty: item.quantity
                }; 
            })

            this.calculateGarmentQty(unique_items );


            },
            calculateGarmentQty(unique_items){
                var totalFocQty = unique_items.reduce((acc, ele) => {
                return acc + parseInt(ele.foc_qty);
                }, 0);
                this.fields.ud_foc_qty = totalFocQty;
                this.fields.ud_amend_qty = totalFocQty;


            },
        },
    };
</script>

<style scoped></style>
