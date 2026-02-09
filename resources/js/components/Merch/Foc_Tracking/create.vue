<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Foc List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel">
                            <div class="panel-body">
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
                                <div v-else>
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select class="select-data" id="buyer" v-model="inputField.buyer"
                                                    :options="buyer" label="b_shortname" :reduce="(buyer) => buyer.b_id"
                                                    placeholder="Choose Buyer..." @input="onChangeBuyer">
                                                </v-select>
                                                <label for="buyer">Buyer</label>
                                            </div>
                                            <div class="form-group has-required has-float-label">
                                                <v-select class="select-data " v-model="inputField.foc_type"
                                                    :options="foc_type" label="name"
                                                    :reduce="(foc) => foc.id" placeholder="Choose FOC Type..."
                                                        style="text-align: center;">
                                                </v-select>
                                                <label for="foc_type">FOC Type</label>
                                            </div>
                                            <div class="form-group has-required has-float-label" v-if="parseInt(inputField.foc_type) != 11">
                                                <v-select class="select-data" id="contract_id"
                                                    v-model="inputField.contract_id" :options="contract"
                                                    label="lc_contract_no" :reduce="(contract) => contract.id"
                                                    placeholder="Choose Contract..."
                                                    :disabled="(inputField.buyer) ? false : true">
                                                </v-select>
                                                <label for="contract_id">Sales Contract</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="inputField.courier_no" class="form-control"
                                                    id="courier_no" placeholder="Courier No" />
                                                <label for="courier_no">Courier No/BL/AWB:</label>
                                            </div>
                                            <div class="form-group has-required has-float-label">
                                                <v-select class="select-data" id="tt" v-model="inputField.tt"
                                                    :options="['Yes', 'No']" placeholder="Choose TT...">
                                                </v-select>
                                                <label for="tt">TT</label>
                                            </div>
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="inputField.pi_no" class="form-control"
                                                    id="pi_no" placeholder="PI NO" />
                                                <label for="pi_no">PI NO:</label>
                                            </div>
                                            <!-- <div class="form-group has-required has-float-label">
                                                <vue-autosuggest v-model="inputField.stl_no" :suggestions="filteredOptions"
                                                    @focus="focusMe" @click="clickHandler" @input="onInputChange"
                                                    @selected="onSelected" :get-suggestion-value="getSuggestionValue"
                                                    :input-props="{ id: 'autosuggest__input', class: 'form-control', disabled: inputField.buyer == null ? true : false, placeholder: 'Choose Style...' }">
                                                    <div slot-scope="{suggestion}"
                                                        style="display: flex; align-items: center;">
                                                        <div style="{ display: 'flex', color: 'navyblue'}">
                                                            {{ suggestion.item.stl_no }}</div>
                                                    </div>
                                                </vue-autosuggest>
                                                <label for="autosuggest__input">Style No.</label>
                                            </div> -->
                                            <!-- <div class="form-group has-required has-float-label">
                                                <input type="text" v-model="inputField.contract_no" class="form-control"
                                                    id="contract_no" placeholder="contract_no"
                                                    :readonly="(exist_sales_contract == false && inputField.contract_source == 'Buyer') ? false : true" />
                                                <label for="contract_no">Contract No:</label>
                                            </div> -->

                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select class="select-data" id="supplier" v-model="inputField.supplier"
                                                    @input="onChangeSupplier" :options="supplier" label="sup_name"
                                                    :reduce="(supplier) => supplier.sup_id"
                                                    placeholder="Choose Supplier...">
                                                </v-select>
                                                <label for="supplier">Supplier</label>
                                            </div>
                                            <div class="form-group has-float-label" :class="inputField.tt == 'Yes' ? 'has-required' : ''">
                                                <textarea v-model="inputField.remarks" class="form-control"></textarea>
                                                <label for="payment">Remarks</label>
                                            </div>
                                            <!-- style="margin-top: -119px;" -->
                                            <!-- <div class="form-group has-float-label" v-if="exist_sales_contract == false">
                                                <v-select class="select-data" id="contract_source"
                                                    @input="onChangeContractSource" v-model="inputField.contract_source"
                                                    :options="['In House', 'Buyer']"
                                                    placeholder="Choose Contract Source...">
                                                </v-select>
                                                <label for="contract_source">Contract Source</label>
                                            </div> -->

                                        </div>

                                        <div class="col-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select class="select-data" id="supplier" v-model="inputField.unit"
                                                    @input="onChangeUnit" :options="unit" label="hr_unit_short_name"
                                                    :reduce="(unit) => unit.hr_unit_id" placeholder="Choose Unit...">
                                                </v-select>
                                                <label for="unit">Delivery Unit</label>
                                            </div>
                                            <div class="form-group has-required has-float-label"
                                                v-if="inputField.tt == 'Yes'">
                                                <v-select class="select-data" id="payment" v-model="inputField.payment"
                                                    :options="['Yes', 'No']" placeholder="Choose Payment...">
                                                </v-select>
                                                <label for="payment">Payment</label>
                                            </div>
                                        </div>
                                    </div>
                                    <template v-for="(style_item, style_index) in inputField.style">
                                        <div class="border p-3 mt-3 p-relative" :key="style_index">
                                            <div class="row">
                                                <div class="p-2 col-md-2">
                                                    <div class="form-group has-required has-float-label mb-1">
                                                        <vue-autosuggest v-model="style_item.stl_no"
                                                            :suggestions="filteredOptions" @focus="focusMe"
                                                            @click="clickHandler(style_index)" @input="onInputChange"
                                                            @selected="onSelected" :get-suggestion-value="getSuggestionValue"
                                                            :input-props="{ id: 'autosuggest__input', class: 'form-control', disabled: inputField.buyer == null ? true : false, placeholder: 'Choose Style...' }">
                                                            <div slot-scope="{suggestion}"
                                                                style="display: flex; align-items: center;">
                                                                <div style="{ display: 'flex', color: 'navyblue'}">
                                                                    {{ suggestion.item.stl_no }}</div>
                                                            </div>
                                                        </vue-autosuggest>
                                                        <label for="autosuggest__input">Style No.</label>
                                                    </div>
                                                </div>
                                                <template v-if="inputField.seasonRequirement[style_index].tgl">
                                                    <div class="p-2 col-md-2">
                                                        <div class="form-group has-required has-float-label mb-1">
                                                            <v-select v-model="style_item.season_id" :options="seasonList" label="se_name" :reduce="(item) => item.se_id"></v-select>
                                                            <label for="hs_code">Season:</label>
                                                        </div>
                                                    </div>
                                                    <div class="p-2 col-md-2">
                                                        <div class="form-group has-float-label mb-1">
                                                            <v-select v-model="style_item.brand_id" :options="brandList" label="br_name" :reduce="(item) => item.br_id"></v-select>
                                                            <label for="hs_code">Brand:</label>
                                                        </div>
                                                    </div>
                                                    <div class="p-2 col-md-2">
                                                        <div class="form-group has-required has-float-label mb-1">
                                                            <v-select v-model="style_item.product_type" :options="productType" label="prd_type_name" :reduce="(item) => item.prd_type_id"></v-select>
                                                            <label for="product-type">Product Type:</label>
                                                        </div>
                                                    </div>
                                                    <div class="p-2 col-md-2">
                                                        <div class="form-group has-required has-float-label mb-1">
                                                            <v-select v-model="style_item.garments_type" :options="garmentsType" label="gmt_name" :reduce="(item) => item.gmt_id"></v-select>
                                                            <label for="garment-type">Garment Type:</label>
                                                        </div>
                                                    </div>    
                                                </template>
                                                
                                                <div class="p-2 col-md-2">
                                                    <!-- <div class="form-group has-required has-float-label" style="width: 180px;">
                                                        <v-select class="select-data " v-model="inputField.foc_type"
                                                            :options="foc_type" label="name"
                                                            :reduce="(foc) => foc.id" placeholder="Choose FOC Type..."
                                                                style="text-align: center;">
                                                        </v-select>
                                                        <label for="foc_type">FOC Type</label>
                                                    </div> -->                                                    
                                                    <div class="form-group has-float-label mb-1">
                                                        <input type="text" v-model="style_item.hs_code" class="form-control"
                                                            id="hs_code" placeholder="HS Code" />
                                                        <label for="hs_code">HS Code:</label>
                                                    </div>
                                                </div>
                                                <button class="btn btn-xs text-danger" style="position: absolute; right: -20px; top: -25px;" @click="remove_style_item(style_index)">
                                                    <i class="ace-icon fa fa-times-circle fa-3x"></i>
                                                </button>
                                            </div>
                                            <div class="row mt-1">
                                                <div class="col-lg-12">
                                                    <table class="table table-hover table-sm table-bordered mb-0" style="text-align: center">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 50px">
                                                                    <button class="btn btn-xs btn-outline-success"
                                                                        @click="addItemRow(style_item)">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                    </button>
                                                                </th>
                                                                <th scope="col">Item <span style="color: red;">*</span></th>
                                                                <th scope="col">Description</th>
                                                                <th scope="col">Color</th>
                                                                <th scope="col">Article</th>
                                                                <th scope="col">Garment's Qty <span style="color: red;">*</span></th>
                                                                <th scope="col">Unit Price <span style="color: red;">*</span></th>
                                                                <th scope="col">Material Qty <span style="color: red;">*</span></th>
                                                                <th scope="col">UOM</th>
                                                                <th scope="col">Value</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <tr v-for="(item, index) in style_item.items" :key="index">
                                                                <td>
                                                                    <button class="btn btn-xs btn-outline-danger"
                                                                        @click="removeItemRow(style_item, index)">
                                                                        <i class="ace-icon fa fa-trash">
                                                                        </i>
                                                                    </button>
                                                                </td>
                                                                <td style="width: 150px;">
                                                                    <v-select class="select-data " v-model="item.item_id"
                                                                        @input="itemSet(item)" :options="items" label="item_name"
                                                                        :reduce="(item) => item.id" placeholder="item..."
                                                                        autocomplete="off" style="text-align: center;">
                                                                    </v-select>
                                                                </td>
                                                                <td>
                                                                    <textarea id="to_address" v-model="item.description"
                                                                        placeholder="Enter Description..."
                                                                        style="border-radius: 6px; border: 1px solid #d7dbda; height: 35px; border-color: #d7dbda; width: 100%; padding: 5px 12px;"
                                                                        autocomplete="off" rows="1"></textarea>
                                                                </td>
                                                                <td style="width: 150px;">
                                                                    <div class="p-relative">
                                                                        <v-select class="select-data " v-model="item.color_id"
                                                                            :options="color" label="clr_name"
                                                                            :reduce="(color) => color.clr_id" placeholder="Color..."
                                                                            autocomplete="off" style="text-align: center;">
                                                                        </v-select>
                                                                        <span class="text-danger custom-req" v-html="item.req"></span>    
                                                                    </div>
                                                                </td>
                                                                <td style="width: 150px;">
                                                                    <div class="p-relative">
                                                                        <v-select class="select-data " v-model="item.article_id"
                                                                            :options="article" label="art_name"
                                                                            :reduce="(art) => art.id" placeholder="Article..."
                                                                            autocomplete="off" style="text-align: center;">
                                                                        </v-select>
                                                                        <span class="text-danger custom-req" v-html="item.req"></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type="number" v-model="item.garments_qty" class="p-0 form-control" style="text-align: center;" autocomplete="off" />
                                                                </td>
                                                                <td>
                                                                    <input type="number" v-model="item.unit_price"
                                                                        @input="calculateItemValue(item)" class="p-0 form-control"
                                                                        style="text-align: center;" autocomplete="off" />
                                                                </td>
                                                                <td>
                                                                    <input type="number" v-model="item.qty"
                                                                        @input="calculateItemValue(item)" class="p-0 form-control"
                                                                        style="   text-align: center;" autocomplete="off" />
                                                                </td>
                                                                <td style="width: 100px;">
                                                                    <v-select class="select-data" v-model="item.uom_id"
                                                                        :options="uom" label="measurement_short_name"
                                                                        :reduce="(measurement_short_name) => measurement_short_name.id"
                                                                        placeholder="UOM" autocomplete="off">
                                                                    </v-select>
                                                                </td>
                                                                <td>
                                                                    {{ item.value }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>    
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <div class="row mt-2">
                                        <div class="col-sm-12 pt-1">
                                            <div class="submit-invoice invoice-save-btn">
                                                <button class="btn btn-sm btn-primary" @click="add_style_item">
                                                    <i class="ace-icon fa fa-plus-circle"></i>Add
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
                    </a>
                    <button type="button" @click="store" :disabled="loader" class="btn btn-primary btn-sm" tabindex="0">
                        <i class="fa fa-save"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { reduce } from 'lodash';

export default {
    name: "foc_create",
    data() {
        return {
            today_date: new Date(),
            loader: true,
            buyer: null,
            unit: null,
            supplier: null,
            items: null,
            uom: null,
            article: [],
            contract: [],
            productType: [],
            garmentsType: [],
            productWiseGarmentTypes: [],
            seasonList: [],
            brandList: [],
            foc_type: [],
            color: null,
            inputField: {
                buyer: null,
                supplier: null,
                unit: null,
                stl_no: "",
                contract_no: "",
                foc_type:"",
                pi_no:"",
                contract_source: null,
                courier_no: null,
                contract_id: null,
                tt: 'No',
                payment: null,
                style: [{
                    stl_no: "",
                    hs_code:"",
                    season_id:"",
                    brand_id:"",
                    product_type:"",
                    garments_type:"",
                    items: [{
                        item_id: null,
                        color_id: null,
                        article_id: null,
                        unit_price: null,
                        qty: null,
                        garments_qty: null,
                        uom_id: null,
                        value: null,
                        description: null,
                    }],
                }],
                seasonRequirement:[{tgl: ""}],
                items: [{
                    item_id: null,
                    color_id: null,
                    article_id: null,
                    unit_price: null,
                    qty: null,
                    garments_qty: null,
                    uom_id: null,
                    value: null,
                    description: null,
                }],
            },
            selected_index: 0,
            selected: {},
            suggestions: [],
            exist_sales_contract: true,
        };
    },


    mounted() {
    },
    created() {
        axios
            .get("/merch/foc-tracking/create")
            .then((response) => {
                if (response.data.type === "success") {
                    this.buyer = Object.values(response.data.buyer);
                    this.unit = Object.values(response.data.unit);
                    this.supplier = Object.values(response.data.supplier);
                    this.items = Object.values(response.data.items);
                    this.uom = Object.values(response.data.uom);
                    this.color = Object.values(response.data.color);
                    this.foc_type = Object.values(response.data.foc_type);
                    this.productType = Object.entries(response.data.productType).map(
                        ([key, value]) => ({
                            prd_type_id: parseInt(value.prd_type_id),
                            prd_type_name: value.prd_type_name
                        })
                    );
                    this.garmentsType = Object.entries(response.data.garmentsType).map(
                        ([key, value]) => ({
                            gmt_id: parseInt(value.gmt_id),
                            gmt_name: value.gmt_name
                        })
                    );
                    
                    this.loader = false;
                }
            });
    },
    computed: {
        filteredOptions() {
            let stl_no = '';
            if (typeof this.inputField.style[this.selected_index] != 'undefined') {
                stl_no = this.inputField.style[this.selected_index].stl_no;
            }
            return [
                {
                    data: this.suggestions.filter(option => {
                        return option.stl_no.toLowerCase().indexOf(stl_no.toLowerCase()) > -1;
                    })
                }
            ];
        }
    },
    methods: {
        clickHandler(style_index) {
            this.selected_index = style_index;
            // event fired when clicking on the input
        },
        onSelected(item) {
            this.selected = item.item;
            this.inputField.style[this.selected_index].stl_no = item.item.stl_no;
            this.inputField.style[this.selected_index].season_id = "";
            this.inputField.style[this.selected_index].brand_id = "";
            this.inputField.style[this.selected_index].product_type = "";
            this.inputField.style[this.selected_index].garments_type = "";
            axios.get("/merch/style/get-style-info", { 
                params: { stl_no: item.item.stl_no, b_id: this.inputField.buyer, foc_tracking: 1 } 
            })
            .then((rsp) => {
                let styleData = rsp.data;
                if(styleData){
                    this.inputField.style[this.selected_index].season_id = parseInt(styleData?.mr_season_se_id);
                    this.inputField.style[this.selected_index].brand_id = parseInt(styleData?.mr_brand_br_id);
                    this.inputField.style[this.selected_index].product_type = parseInt(styleData?.prd_type_id);
                    this.inputField.style[this.selected_index].garments_type = parseInt(styleData?.gmt_id);    
                }
            });

            if(this.inputField.style[this.selected_index].stl_no){
                this.inputField.seasonRequirement[this.selected_index].tgl = 1;
            }
        },
        onInputChange(text) {
            // event fired when the input changes
            if(text){
                this.inputField.seasonRequirement[this.selected_index].tgl = 1;
                this.inputField.style[this.selected_index].season_id = '';
                this.inputField.style[this.selected_index].brand_id = '';
                this.inputField.style[this.selected_index].product_type = '';
                this.inputField.style[this.selected_index].garments_type = '';
            }
        },
        /**
         * This is what the <input/> value is set to when you are selecting a suggestion.
         */
        getSuggestionValue(suggestion) {
            return suggestion.item.stl_no;
        },
        focusMe(e) {
            // console.log(e)
            // FocusEvent
        },
        onChangeBuyer() {
            this.inputField.contract_no = "";
            this.inputField.contract_source = null;
            // this.inputField.stl_no = "";
            this.inputField.style.forEach((val) => {
                val.stl_no = '';
                val.season_id = '';
                val.brand_id = '';
                val.product_type = '';
                val.garments_type = '';
            });
            this.selected = {};
            this.suggestions = [];
            this.exist_sales_contract = true;
            this.inputField.contract_id = null;
            this.contract = [];
            if (this.inputField.buyer) {
                axios.get("/merch/foc-tracking-get-style", { params: { buyer_id: this.inputField.buyer } })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.suggestions = Object.values(response.data.style);
                        }
                    });

                this.seasonList = [];
                axios.get("/merch/style/season", { params: { b_id: this.inputField.buyer, foc_tracking: 1 } })
                .then((rsp) => {
                    this.seasonList = rsp.data;
                });

                this.brandList = [];
                axios.get("/merch/style/get_brands_data", { params: { b_id: this.inputField.buyer, foc_tracking: 1 } })
                .then((rsp) => {
                    this.brandList = rsp.data;
                });

                this.getSalesContractInfo();
            }
        },
        onChangeUnit() {
            this.inputField.contract_no = "";
            this.inputField.contract_source = null;
            this.exist_sales_contract = true;
            this.inputField.contract_id = null;
            // this.contract = [];
            // if (this.inputField.unit) {
            //     this.getSalesContractInfo();
            // }
        },
        onChangeSupplier() {
            Object.values(this.inputField.items).forEach(val => {
                val.article_id = null;
            });
            if (this.inputField.supplier) {
                axios.get("/merch/foc-tracking-get-article", { params: { supplier_id: this.inputField.supplier } })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.article = Object.values(response.data.article);
                        }
                    });
            }
        },
        async getSalesContractInfo() {
            if (this.inputField.buyer) {
                await axios.get("/merch/foc-tracking-get-sales-contract", { params: { buyer_id: this.inputField.buyer, unit_id: this.inputField.unit } })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.contract = Object.values(response.data.sales_contract);
                            if (Object.values(response.data.sales_contract).length == 0) {
                                $.notify("There is no existing sale agreement for this unit and the buyer!", "error");
                                // this.inputField.contract_no = "";
                                // this.exist_sales_contract = false;
                            }
                            // else {
                            //     this.exist_sales_contract = true;
                            //     this.inputField.contract_no = response.data.sales_contract.lc_contract_no;
                            // }
                        }
                    });
            }

        },
        onChangeContractSource() {
            this.inputField.contract_no = "";
            if (this.inputField.contract_source == 'In House') {
                this.buyer.forEach(val => {
                    if (val.b_id == this.inputField.buyer) {
                        this.inputField.contract_no += val.b_shortname + '/';
                    }
                });
                this.unit.forEach(val => {
                    if (val.hr_unit_id == this.inputField.unit) {
                        this.inputField.contract_no += val.hr_unit_short_name + '/';
                    }
                });
                this.inputField.contract_no += (this.today_date.getMonth() + 1).toString().padStart(2, "0") + '/' + this.today_date.getFullYear();
            }
        },
        addItemRow(style_item) {
            style_item.items.push({
                item_id: null,
                color_id: null,
                article_id: null,
                unit_price: null,
                qty: null,
                garments_qty: null,
                uom_id: null,
                value: null,
                description: null,
                color_article_req: null
            });
        },
        removeItemRow(style_item, index) {
            style_item.items.splice(index, 1);
        },
        itemSet(item) {
            /*let item_mcat_id = null;
            this.items.forEach(val => {
                if (val.id == item.item_id) {
                    if(val.ref_item === 'fabric') {
                        item_mcat_id = 1;
                    }else{
                        item_mcat_id = 2;
                    }
                }
            });*/
            let item_mcat_id = null;

            // find the item once
            const foundItem = this.items.find(val => val.id === item.item_id);

            if (foundItem) {
                item_mcat_id = foundItem.ref_item === 'fabric' ? 1 : 2;
            }
            if (item_mcat_id == '1') {
                this.uom.forEach(val => {
                    if (val.measurement_short_name == 'yd.') {
                        item.uom_id = val.id;
                    }
                });
            } else {
                this.uom.forEach(val => {
                    if (val.measurement_short_name == 'pcs.') {
                        item.uom_id = val.id;
                    }
                });
            }

            if(item_mcat_id == 1){
                item.req = '*';
                item.color_article_req = true;
            } else {
                item.req = '';
            }
            console.log(item_mcat_id, item.req);
        },
        calculateItemValue(item) {
            item.value = (parseFloat(item.unit_price) * parseFloat(item.qty)).toFixed(2);
        },
        add_style_item() {
            this.inputField.seasonRequirement.push({tgl: ""}),
            this.inputField.style.push({
                stl_no: "",
                season_id: "",
                brand_id: "",
                product_type: "",
                garments_type: "",
                items: [{
                    item_id: null,
                    color_id: null,
                    article_id: null,
                    unit_price: null,
                    qty: null,
                    garments_qty: null,
                    uom_id: null,
                    value: null,
                    description: null,
                    color_article_req: null
                }],
            });
        },
        remove_style_item(style_index) {
            this.inputField.style.splice(style_index, 1);
        },
        store(e) {
            let style_empty = false;
            let season_empty = false;
            let product_type_empty = false;
            let garment_type_empty = false;
            let item_empty_found = false;
            let item_id_empty_found = false;
            let item_qty_empty_found = false;
            let item_garments_qty_empty_found = false;
            let item_unit_price_empty_found = false;
            let item_color_empty_found = false;
            let item_article_empty_found = false;
            // console.log(this.inputField.style);
            // return;
            this.inputField.style.forEach((val) => {
                if (val.stl_no == null || val.stl_no == "" || val.stl_no.trim().length == "") {
                    style_empty = true;
                }
                if (val.season_id == null || val.season_id == "") {
                    season_empty = true;
                }
                if(val.product_type == null || val.product_type == ""){
                    product_type_empty = true;
                }
                if(val.garments_type == null || val.garments_type == ""){
                    garment_type_empty = true;
                }
                if (val.brand_id == null || val.brand_id == "") {
                    brand_empty = true;
                }
                if (val.items.length == 0) {
                    item_empty_found = true;
                } else {
                    val.items.forEach(item => {
                        if (item.item_id == null) {
                            item_id_empty_found = true;
                        }
                        if (item.garments_qty == null || item.garments_qty == '') {
                            item_garments_qty_empty_found = true;
                        }
                        if (item.unit_price == null || item.unit_price == '') {
                            item_unit_price_empty_found = true;
                        }
                        if (item.qty == null || item.qty == '') {
                            item_qty_empty_found = true;
                        }
                        if(item.color_article_req){
                            if(item.color_id == null){
                                item_color_empty_found = true;
                            }
                            if(item.article_id == null){
                                item_article_empty_found = true;
                            }
                        }
                    });
                }
            });

            if (this.inputField.tt == 'No') {
                this.inputField.payment = null;
            }
            if (!this.inputField.buyer) {
                $.notify("Buyer is required!", "error");
            } else if (!this.inputField.supplier) {
                $.notify("Supplier is required!", "error");
            } else if (!this.inputField.unit) {
                $.notify("Unit is required!", "error");
            } else if (parseInt(this.inputField.foc_type) != 11 && !this.inputField.contract_id) {
                $.notify("Contract is required!", "error");
            } else if (!this.inputField.tt) {
                $.notify("TT is required!", "error");
            } else if (this.inputField.tt == 'Yes' && !this.inputField.payment) {
                $.notify("Payment is required!", "error");
            } else if(this.inputField.foc_type == null){
                $.notify("FOC Type is required!", "error");
            } else if(item_color_empty_found){
                $.notify("Color is required!", "error");
            } else if(item_article_empty_found){
                $.notify("Article is required!", "error");
            }

            // else if (this.inputField.contract_no == null || this.inputField.contract_no == "" || this.inputField.contract_no.trim().length == "") {
            //     $.notify("Contract No. is required!", "error");
            // }
            else if (this.inputField.style.length == 0) {
                $.notify("Please select At least one style and Item", "error");
            } else if (style_empty) {
                $.notify("Style No. is required!", "error");
            } else if (season_empty) {
                $.notify("Season is required!", "error");
            } else if (product_type_empty) {
                $.notify("Product Type is required!", "error");
            } else if (garment_type_empty) {
                $.notify("Garment Type is required!", "error");
            } else if (item_empty_found) {
                $.notify("Please select At least one Item!", "error");
            } else if (item_id_empty_found) {
                $.notify("Please select Item!", "error");
            } else if (item_garments_qty_empty_found) {
                $.notify("Please Enter Garment's Qty!", "error");
            } else if (item_unit_price_empty_found) {
                $.notify("Please Enter Unit Price!", "error");
            } else if (item_qty_empty_found) {
                $.notify("Please Enter QTY!", "error");
            } else if (this.inputField.tt == 'Yes' && !this.inputField.remarks) {
                $.notify("Please Enter Remarks!");
            } else {
                e.preventDefault();
                axios
                    .post("/merch/foc-tracking", this.inputField)
                    .then(function (response) {
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href = window.location.origin + "/merch/foc-tracking";
                            }, 500);
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            }
        },
        getGarmentType(prod_type){
            console.log(prod_type);
            this.productWiseGarmentTypes = [];
            this.garmentsType.forEach((item, index) => {
                if(parseInt(item.prd_id) === parseInt(prod_type)){
                    this.productWiseGarmentTypes.push(item);
                }
            });
            console.log(this.productWiseGarmentTypes);
        },
        getOptionById(options, id) {
            return options.find(opt => opt.prd_type_id === id || opt.gmt_id === id);
        },
    },
};
</script>

<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}

.demo {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}

input {
    /* width: 260px; */
    padding: 0.5rem;
}

ul {
    width: 100%;
    color: rgba(30, 39, 46, 1.0);
    list-style: none;
    margin: 0;
    padding: 0.5rem 0 .5rem 0;
}

li {
    margin: 0 0 0 0;
    border-radius: 5px;
    padding: 0.75rem 0 0.75rem 0.75rem;
    display: flex;
    align-items: center;
}

li:hover {
    cursor: pointer;
}

.autosuggest-container {
    display: flex;
    justify-content: center;
    width: 280px;
}

#autosuggest {
    width: 100%;
    display: block;
}

.autosuggest__results-item--highlighted {
    background-color: rgba(51, 217, 178, 0.2);
}
.p-relative{
    position: relative;
}
.custom-req{
    position: absolute;
    right: -5px;
    top: -12px;
    font-size: 20px;
}
</style>
