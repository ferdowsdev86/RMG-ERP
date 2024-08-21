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
                                    <input type="text" class="form-control border-primary" id="challan_no" v-model="fields.challan_no" @keyup.enter="getAllRolls" autofocus placeholder="Search Challan" />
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
                                    <div class="table-container" style="position: relative;">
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
                                                    <td>: {{ rolls[0].package }}</td>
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
                                                <!-- <tr>
                                                    <th>Shade</th>
                                                    <td>: {{ rolls[0].shade }}</td>
                                                    <th>Shrinkage</th>
                                                    <td>: {{ rolls[0].shrinkage }}</td>
                                                    <th>Package</th>
                                                    <td>: {{ rolls[0].package }}</td>
                                                </tr> -->
                                            </thead>
                                        </table>
                                        <template v-if="isChecked">
                                            <div id="form_area" style="background-color: white; width: 100%; padding-left: 115px; padding-top: 15px; padding-bottom: 15px; border: 1px solid #ddd; border-radius: 4px;">
                                                <div class="row">
                                                    <div class="col-2 pb-0 pr-0">
                                                        <div class="form-group has-float-label has-required select-search-group">
                                                            <v-select v-model="fields.stl_id"
                                                                    :options="styleFromPi"
                                                                    label="stl_no"
                                                                    :reduce="item => item.stl_id"
                                                                    id="stl"
                                                                    placeholder="Type to search type ..."
                                                            >
                                                                <template slot="no-options">
                                                                    Type to search type ...
                                                                </template>
                                                            </v-select>
                                                            <label for="stl"> Style</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-1 pb-0 pr-0">
                                                        <div class="form-group has-float-label has-required select-search-group">
                                                            <v-select v-model="fields.order_id"
                                                                    :options="order"
                                                                    label="order_code"
                                                                    :reduce="item => item.order_id"
                                                                    id="order"
                                                                    placeholder="Type to search type ..."
                                                            >
                                                                <template slot="no-options">
                                                                    Type to search type ...
                                                                </template>
                                                            </v-select>
                                                            <label for="order_code"> Order</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pb-0 pr-0">
                                                        <div class="form-group has-float-label has-required select-search-group">
                                                            <v-select v-model="fields.po_id"
                                                                    :options="po"
                                                                    label="po_no"
                                                                    :reduce="item => item.po_id"
                                                                    id="po_no"
                                                                    placeholder="Type to search type ..."
                                                            >
                                                                <template slot="no-options">
                                                                    Type to search type ...
                                                                </template>
                                                            </v-select>
                                                            <label for="po_no"> PO</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 pb-0 pr-0">
                                                        <div class="form-group has-float-label has-required select-search-group">
                                                            <v-select v-model="fields.art_id"
                                                                    :options="articles"
                                                                    label="label"
                                                                    :reduce="item => item.value"
                                                                    id="article"
                                                                    placeholder="Type to search type ..."
                                                            >
                                                                <template slot="no-options">
                                                                    Type to search type ...
                                                                </template>
                                                            </v-select>
                                                            <label for="article"> Article</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 pb-0 pr-0">
                                                        <div class="form-group has-float-label has-required select-search-group">
                                                            <v-select v-model="fields.clr_id"
                                                                    :options="colors"
                                                                    label="label"
                                                                    :reduce="item => item.value"
                                                                    id="color"
                                                                    placeholder="Type to search type ..."
                                                            >
                                                                <template slot="no-options">
                                                                    Type to search type ...
                                                                </template>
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
                                            </div>
                                            
                                        </template>
                                        <table class="table table-bordered table-sm" id="app-table" v-if="rolls.length > 0">
                                            <tbody>
                                                <tr>
                                                    <th colspan="19" class="text-center">Details</th>
                                                </tr>
                                                <tr>
                                                    <th>&nbsp;</th>
                                                    <th>Serial</th>
                                                    <th>Unit</th>
                                                    <th>Supplier Roll</th>
                                                    <th>ERP Roll</th>
                                                    <th>Width</th>
                                                    <th>Inv Yd.</th>
                                                    <th>Inv Mtr.</th>
                                                    <th>Buyer</th>
                                                    <th>Supplier</th>
                                                    <th>Style</th>
                                                    <th>Order</th>
                                                    <th>PO</th>
                                                    <th>Article</th>
                                                    <th>Color</th>
                                                    <th>Shade</th>
                                                    <th>Shrinkage Group</th>
                                                    <th>Shrinkage Length</th>
                                                    <th>Shrinkage Width</th>
                                                </tr>
                                                <tr v-for="(roll, r) in rolls" :key="r">
                                                    <td>
                                                        <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline"> -->
                                                            <input type="checkbox" :id="`checked-${r}`" v-model="roll.checked" :checked="roll.checked" :disabled="roll.disabled">
                                                        <!-- </div> -->
                                                    </td>
                                                    <td>{{ r + 1 }}</td>
                                                    <td>{{ roll.unit }}</td>
                                                    <td>{{ roll.sup_roll_no }}</td>
                                                    <td>{{ roll.roll_no }}</td>
                                                    <td>{{ roll.act_witdh ?? roll.inv_width }}</td>
                                                    <td>{{ roll.inv_yds }}</td>
                                                    <td>{{ roll.inv_mtr }}</td>
                                                    <td>{{ roll.buyer }}</td>
                                                    <td>{{ roll.supplier }}</td>
                                                    <td>{{ roll.style }}</td>
                                                    <td>{{ roll.order }}</td>
                                                    <td>{{ roll.po }}</td>
                                                    <td>{{ roll.article }}</td>
                                                    <td>{{ roll.after_clr_group_name }}</td>
                                                    <td>{{ roll.shade ?? '-' }}</td>
                                                    <td>{{ roll.shrinkage_group ?? '-' }}</td>
                                                    <td>{{ roll.shrinkage_length ?? '-' }}</td>
                                                    <td>{{ roll.shrinkage_width ?? '-' }}</td>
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
                    stl_id: null,
                    order_id: null,
                    po_id: null,
                    art_id: null,
                    clr_id: null,
                },
                rolls: [],
                styleFromPi: [],
                orderFromPi: [],
                poFromPi: [],
                order: [],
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
            'fields.stl_id': function () {
                let odr = this.orderFromPi.filter(o => o.stl_id == this.fields.stl_id)

                this.order = odr;
            },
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
                this.fields = {
                    challan_no: this.fields.challan_no,
                    stl_id: null,
                    order_id: null,
                    po_id: null,
                    art_id: null,
                    clr_id: null,
                };
                await http.get(`store_inventory/roll-update?challan=${this.fields.challan_no}`)
                            .then(response => {
                                this.disableGetRollBtn = false;
                                this.rolls = response.data.rolls;
                                this.styleFromPi = response.data.style_from_pi;
                                this.orderFromPi = response.data.order_from_pi;
                                this.order = response.data.order_from_pi;
                                this.poFromPi = response.data.po_from_pi;
                                this.colors = response.data.colors;
                                this.colorFromPi = response.data.color_from_pi;
                                this.articles = response.data.articles;
                                this.articleFromPi = response.data.article_from_pi;
                                this.po = response.data.po_from_pi;
                            })
                            .finally(error => {
                                this.disableGetRollBtn = false;
                            })
            },
            async save() {
                this.disableSaveBtn = true;
                let checkedRoll = this.rolls.filter(r => r.checked)
                let data = Object.assign({}, { rolls: checkedRoll }, this.fields);
                await http.post('store_inventory/roll-update', data)
                            .then(response => {
                                this.disableSaveBtn = false;
                                if (response.data.message) {
                                    $.notify(response.data.message, 'success');
                                }
                                if (response.data.rolls.length == 0) {
                                    this.getAllRolls();
                                } else {
                                    let rolls = response.data.rolls;

                                    rolls.map(roll => {
                                        let index = this.rolls.findIndex(r => r.roll_no == roll.roll_no)
                                        if (index != -1) {
                                            this.rolls[index] = roll;
                                        }
                                    })
                                }
                            })
                            .finally(error => {
                                this.disableSaveBtn = false;
                            })
            }
        },
    };
</script>
