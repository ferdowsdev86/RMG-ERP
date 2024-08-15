<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="panel panel-info"> -->
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <input type="text" class="form-control border-primary" id="challan_no" v-model="fields.challan_no" autofocus placeholder="Search Challan" />
                                    <label for="challan_no">Challan No.</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <button class="btn btn-sm btn-primary" @click="getAllRolls" :disabled="disableGetRollBtn"><i v-if="disableGetRollBtn" class="las la-spinner"></i> Get All Rolls</button>
                                </div>
                            </div>
                        </div>
                        
                        <br />
                        
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm" id="app-table" v-if="rolls.length > 0">
                                            <thead>
                                                <tr>
                                                    <th colspan="6" class="text-center">Summery</th>
                                                </tr>
                                                <tr>
                                                    <th>Challan No</th>
                                                    <td>: {{ rolls[0].challan_no }}</td>
                                                    <th>Invoice No</th>
                                                    <td>: {{ rolls[0].inv_no }}</td>
                                                    <th>Inspection Date</th>
                                                    <td>: {{ rolls[0].inspection_date }}</td>
                                                </tr>
                                                <!-- <tr>
                                                    <th>Gate IN</th>
                                                    <td>: {{ rolls[0].gate_in_code }}</td>
                                                    <th>&nbsp;</th>
                                                    <td>&nbsp;</td>
                                                    <th>&nbsp;</th>
                                                    <td>&nbsp;</td>
                                                </tr> -->
                                                <tr>
                                                    <th>Buyer</th>
                                                    <td>: {{ rolls[0].buyer }}</td>
                                                    <th>Supplier</th>
                                                    <td>: {{ rolls[0].supplier }}</td>
                                                    <th>UOM</th>
                                                    <td>: {{ rolls[0].uom }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Shade</th>
                                                    <td>: {{ rolls[0].shade }}</td>
                                                    <th>Shrinkage</th>
                                                    <td>: {{ rolls[0].shrinkage }}</td>
                                                    <th>Package</th>
                                                    <td>: {{ rolls[0].package }}</td>
                                                </tr>
                                            </thead>
                                        </table>
                                        <template v-if="isChecked">
                                            <div class="row">
                                                <div class="col-2 pb-0 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        <v-select v-model="fields.order_id" label="order_code"
                                                            :reduce="item => item.order_id" :filterable="false"
                                                            :options="orderFromPi" id="order"
                                                            placeholder="Select an Order ">
                                                        </v-select>
                                                        <label for="order_code"> Order</label>
                                                    </div>
                                                </div>

                                                <div class="col-2 pb-0 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        <v-select v-model="fields.po_id" label="po_no"
                                                            :reduce="item => item.po_id" :filterable="false"
                                                            :options="po" id="po"
                                                            placeholder="Select a PO ">
                                                        </v-select>
                                                        <label for="po_no"> PO</label>
                                                    </div>
                                                </div>

                                                <div class="col-2 pb-0 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        <v-select v-model="fields.art_id" label="label"
                                                            :reduce="item => item.value" :filterable="false"
                                                            :options="articles" id="article"
                                                            placeholder="Select an Article ">
                                                        </v-select>
                                                        <label for="article"> Article</label>
                                                    </div>
                                                </div>

                                                <div class="col-2 pb-0 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group">
                                                        <v-select v-model="fields.clr_id" label="label"
                                                            :reduce="item => item.value" :filterable="false"
                                                            :options="colors" id="color"
                                                            placeholder="Select a color">
                                                        </v-select>
                                                        <label for="color"> Color</label>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-1 pb-0 pl-0">
                                                    <div class="form-group text-center pull-right">
                                                        <button type="button" class="btn btn-success" @click="save()" :disabled="disableSaveBtn"><i v-if="disableSaveBtn" class="las la-spinner"></i> Save </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <table class="table table-bordered table-sm" id="app-table" v-if="rolls.length > 0">
                                            <tbody>
                                                <tr>
                                                    <th colspan="6" class="text-center">Details</th>
                                                </tr>
                                                <tr>
                                                    <th>&nbsp;</th>
                                                    <th>Serial</th>
                                                    <th>Supplier Roll</th>
                                                    <th>ERP Roll</th>
                                                    <th>Cutable Width</th>
                                                    <th>Style</th>
                                                    <th>Order</th>
                                                    <th>PO</th>
                                                    <th>Article</th>
                                                    <th>Color</th>
                                                    <th>Barcode</th>
                                                    <th>Binable</th>
                                                </tr>
                                                <tr v-for="(roll, r) in rolls" :key="r">
                                                    <td>
                                                        <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline"> -->
                                                            <input type="checkbox" :id="`checked-${r}`" v-model="roll.checked" :checked="roll.checked" :disabled="roll.disabled">
                                                        <!-- </div> -->
                                                    </td>
                                                    <td>{{ r + 1 }}</td>
                                                    <td>{{ roll.sup_roll_no }}</td>
                                                    <td>{{ roll.roll_no }}</td>
                                                    <td>{{ roll.cutable_witdh }}</td>
                                                    <td>{{ roll.style }}</td>
                                                    <td>{{ roll.order }}</td>
                                                    <td>{{ roll.po }}</td>
                                                    <td>{{ roll.article }}</td>
                                                    <td>{{ roll.after_clr_group_name }}</td>
                                                    <td>{{ roll.barcode }}</td>
                                                    <td>{{ roll.binable }}</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.page-content -->
    </div>
</template>

<script>
    import Pagination from 'vue-pagination-2';
    import { http } from '@/http';

    export default {
        name: "RollUpdate",
        components: { Pagination },
        data() {
            return {
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/store_inventory/transfer-inventory-data",
                fields: {
                    challan_no: null,
                    order_id: null,
                    po_id: null,
                    art_id: null,
                    clr_id: null,
                },
                options: {
                    loader: false,
                    title: "Custom Datatable",
                    responseData: [],
                    columns: [
                        {
                            title: "SL",
                            type: "text",
                            key: "serial",
                            isVisible: true,
                            orderable: false,
                            textAlign: "right",
                        },
                        {
                            title: "Transfer Challan No",
                            type: "text",
                            key: "transfered_challan",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Store Challan No",
                            type: "text",
                            key: "challan_no",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Challan Date",
                            type: "text",
                            key: "challan_date",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Source Unit",
                            type: "text",
                            key: "source_unit",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Destination Unit",
                            type: "text",
                            key: "destination_unit",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Total Rolls",
                            type: "text",
                            key: "total_rolls",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Total Roll Qty",
                            type: "text",
                            key: "total_roll_qty",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Action",
                            type: "action",
                            key: "actions",
                            isVisible: true,
                            orderable: false,
                            componentName: "action-button",
                            textAlign: "center",
                        },
                    ],
                    meta: {},
                    links: {},
                    request: {
                        per_page: 20,
                        search: "",
                        orderBy: "",
                        orderDir: "",
                        page: 1,
                    },
                    exports: {
                        csv: "",
                        excel: "",
                        pdf: "",
                        print: "",
                    },
                    filter: {
                        challan_no: "",
                        unit_id: "",
                        gate_in_challan:"",
                        destination: "",
                    },
                },
                rolls: [],
                orderFromPi: [],
                poFromPi: [],
                colors: [],
                colorFromPi: [],
                articles: [],
                articleFromPi: [],
                po: [],
                disableGetRollBtn: false,
                disableSaveBtn: false,
            };
        },

        mounted() {
            //
        },

        watch: {
            'fields.order_id': function () {
                let po = this.poFromPi.filter(p => p.order_id == this.fields.order_id)
                
                this.po = po;
            }
        },

        created() {},
        computed: {
            isChecked() {
                let checkedRolls = this.rolls.filter(roll => roll.checked)
                if (checkedRolls.length > 0) {
                    return true;
                }

                return false
            },
            // po() {
            //     return this.poFromPi;
            // }
        },
        methods: {
            async getAllRolls() {
                this.disableGetRollBtn = true;
                await http.get(`store_inventory/roll-update?challan=${this.fields.challan_no}`)
                            .then(response => {
                                this.disableGetRollBtn = false;
                                this.rolls = response.data.rolls;
                                this.orderFromPi = response.data.order_from_pi;
                                this.poFromPi = response.data.po_from_pi;
                                this.colors = response.data.colors;
                                this.colorFromPi = response.data.color_from_pi;
                                this.articles = response.data.articles;
                                this.articleFromPi = response.data.article_from_pi;
                                this.po = response.data.po_from_pi;
                            })
            },
            async save() {
                this.disableSaveBtn = true;
                let checkedRoll = this.rolls.filter(r => r.checked)
                let data = Object.assign({}, { rolls: checkedRoll }, this.fields);
                await http.post('store_inventory/roll-update', data)
                            .then(response => {
                                this.disableSaveBtn = false;
                                console.log(response)
                            })
            }
        },
    };
</script>
