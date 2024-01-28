<template>
   <div class="">
        <div class="row border-bottom">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-12 pl-5 pr-5">
                        <div class="row">
                            <div class="col pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.hr_unit_id"
                                              :options="$parent.passDataToForm.data.hr_units"
                                              label="label"
                                              :reduce="hr_units=>hr_units.value"
                                              id="hr_unit" class="v-select-input"
                                              placeholder="Type to search type ..."
                                              :disabled="data.fields.id ? true: false"
                                              required>
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="hr_unit">Unit <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.hr_unit_id" class="text-danger">{{ $parent.errors.hr_unit_id[0] }}</small>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.category"
                                              :options="$parent.passDataToForm.categories"
                                              label="label"
                                              :reduce="categories=>categories.slug"
                                              id="category"
                                              placeholder="Type to search category ..."
                                              @input="setCategoryWiseFormFields"
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                        <small v-if="$parent.errors.category" class="text-danger">{{ $parent.errors.category[0] }}</small>
                                    </v-select>
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.challan_no"
                                        class="form-control"
                                        id="challan_no"
                                    />
                                    <label for="challan_no">Challan No. <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.challan_no" class="text-danger">{{ $parent.errors.challan_no[0] }}</small>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.grn"
                                        class="form-control"
                                        id="challan_no"
                                    />
                                    <label for="challan_no">GRN </label>
                                    <small v-if="$parent.errors.grn" class="text-danger">{{ $parent.errors.grn[0] }}</small>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.receive_date"
                                        class="report_date datepicker form-control"
                                        placeholder="Receive Date"
                                        autocomplete="off"
                                        onfocus="(this.type='date')"
                                        onblur="(this.type='text')"
                                        id="receive_date"
                                    />
                                    <label for="receive_date">Receive Date <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.mr_supplier_id" class="text-danger">{{ $parent.errors.mr_supplier_id[0] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_buyer_id"
                                              :options="$parent.passDataToForm.data.buyers"
                                              label="label"
                                              :reduce="buyers=>buyers.value"
                                              id="buyers"
                                              placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="buyers">Buyer <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.mr_buyer_id" class="text-danger">{{ $parent.errors.mr_buyer_id[0] }}</small>
                                </div>
                            </div>
                            <div class="col-6 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_supplier_id"
                                              :options="$parent.passDataToForm.data.suppliers"
                                              label="label"
                                              :reduce="suppliers=>suppliers.value"
                                              id="suppliers"
                                              placeholder="Type to search type ..."
                                              @input="filterShade()"
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="suppliers">Supplier</label>
                                    <small v-if="$parent.errors.mr_supplier_id" class="text-danger">{{ $parent.errors.mr_supplier_id[0] }}</small>
                                </div>
                            </div>
                            <div class="col-6 pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_style_no"
                                        :suggestions="styles"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="styleInputOnInputChange"
                                        @selected="styleInputOnSelected"
                                        :get-suggestion-value="getStyleValue">  
                                        <template slot-scope="{suggestion}">
                                            <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                        </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Style <span
                                        class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.mr_style_no" class="text-danger">{{ $parent.errors.mr_style_no[0] }}</small>
                                </div>
                            </div>
                            <div class="col-6 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_order_no"
                                        :suggestions="orders"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="orderInputOnInputChange"
                                        @selected="orderInputOnSelected"
                                        :get-suggestion-value="getOrderValue"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Order</label>
                                    <small v-if="$parent.errors.mr_order_no" class="text-danger">{{ $parent.errors.mr_order_no[0] }}</small>
                                </div>
                            </div>
                            <div class="col-6 pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.item_name"
                                        :suggestions="items"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="itemInputOnInputChange"
                                        @selected="itemInputOnSelected"
                                        :get-suggestion-value="getItemValue"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{ suggestion.item.label }}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="item_name">Item <span
                                        class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.item_name" class="text-danger">{{ $parent.errors.item_name[0] }}</small>
                                </div>
                            </div>
                         
                            <div class="col-6 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.mr_item_description"
                                        class="form-control"
                                        id="item_description"
                                    />
                                    <label for="item_description">Item Description</label>
                                    <small v-if="$parent.errors.mr_item_description" class="text-danger">{{ $parent.errors.mr_item_description[0] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.clr_name"
                                        :suggestions="colors"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="colorInputOnInputChange"
                                        @selected="colorInputOnSelected"
                                        :get-suggestion-value="getColorValue"
                                    >  
                                        <template slot-scope="{suggestion}">
                                            <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                        </template>
                                    </vue-autosuggest>
                                    <label for="color">Color</label>
                                    <small v-if="$parent.errors.clr_name" class="text-danger">{{ $parent.errors.clr_name[0] }}</small>
                                </div>
                            </div>
                            <div class="col-4 pr-0">
                                <div v-if="$parent.passDataToForm.isFabric" class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.width"
                                        class="form-control"
                                        id="width"
                                    />
                                    <label for="width">Width</label>
                                </div>
                                <div v-if="$parent.passDataToForm.isAccessories" class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.size"
                                        class="form-control"
                                        id="size"
                                    />
                                    <label for="size">Size</label>
                                    <small v-if="$parent.errors.size" class="text-danger">{{ $parent.errors.size[0] }}</small>
                                </div>
                            </div>
                            <div class="col-4 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.shade"
                                        :suggestions="shades"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="shadeInputOnInputChange"
                                        @selected="shadeInputOnSelected"
                                        :get-suggestion-value="getShadeValue"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Shade</label>
                                    <small v-if="$parent.errors.shade" class="text-danger">{{ $parent.errors.shade[0] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.quantity"
                                        class="form-control"
                                        id="quantity"
                                        @input="setValue" @focus="$event.target.select()"
                                    />
                                    <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.quantity" class="text-danger">{{ $parent.errors.quantity[0] }}</small>
                                </div>
                            </div>
                            <div class="col-3 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.uom"
                                            :options="$parent.passDataToForm.data.uoms"
                                            label="label"
                                            :reduce="uom=>uom.label"
                                            id="uom"
                                            placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="uom">UOM</label>
                                    <small v-if="$parent.errors.uom" class="text-danger">{{ $parent.errors.uom[0] }}</small>
                                </div>
                            </div>
                            <div class="col-3 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.unit_price"
                                        class="form-control"
                                        id="unit_price"
                                        @input="setValue"
                                    />
                                    <label for="unit_price">Unit Price</label>
                                    <small v-if="$parent.errors.unit_price" class="text-danger">{{ $parent.errors.unit_price[0] }}</small>
                                </div>
                            </div>
                            <div class="col-3 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.value"
                                        @input="setUnitPrice"
                                        class="form-control"
                                        id="value"
                                    />
                                    <label for="value">Value</label>
                                    <small v-if="$parent.errors.value" class="text-danger">{{ $parent.errors.value[0] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.art_name"
                                        :suggestions="articles"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="articleInputOnInputChange"
                                        @selected="articleInputOnSelected"
                                        :get-suggestion-value="getArticleValue"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="article">Article/ Code</label>
                                    <small v-if="$parent.errors.art_name" class="text-danger">{{ $parent.errors.art_name[0] }}</small>
                                </div>
                            </div>
                            <div class="col-4 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_po_no"
                                        :suggestions="pos"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="poInputOnInputChange"
                                        @selected="poInputOnSelected"
                                        :get-suggestion-value="getPoValue"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">PO</label>
                                    <small v-if="$parent.errors.mr_po_no" class="text-danger">{{ $parent.errors.mr_po_no[0] }}</small>
                                </div>
                            </div>
                            <div class="col-4 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.cm_file_id"
                                        :suggestions="files"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="fileInputOnInputChange"
                                        @selected="fileInputOnSelected"
                                        :get-suggestion-value="getFileValue"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">File</label>
                                    <small v-if="$parent.errors.cm_file_id" class="text-danger">{{ $parent.errors.cm_file_id[0] }}</small>
                                </div>
                            </div>
                        </div>

                        <additional-columns :additionals="$parent.passDataToForm.fields.additionals"></additional-columns>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
// import DetailsInfo from "./DetailsInfo.vue";
import AdditionalColumns from './AdditionalColumns.vue';
import { VueAutosuggest } from "vue-autosuggest";
export default {
    name: "AddDirectMaterialInventory",
    props: ['data'],
    components: {
        // DetailsInfo, 
        AdditionalColumns, VueAutosuggest },
    data() {
        return {
            styles: [{data:this.$parent.passDataToForm.data.styles}],
            shades: [{data:this.$parent.passDataToForm.data.shades}],
            orders: [{data:this.$parent.passDataToForm.data.orders}],
            pos: [{data:this.$parent.passDataToForm.data.pos}],
            files: [{data:this.$parent.passDataToForm.data.files}],
            articles: [{data:this.$parent.passDataToForm.data.articles}],
            colors: [{data:this.$parent.passDataToForm.data.colors}],
            items: [{data:this.$parent.passDataToForm.data.items}],
            limit: 10
        }
    },
    methods: {
        // updateQty() {
        //     let initialValue = 0;
        //     let quantity = this.$parent.passDataToForm.fields.details.reduce((accumulator, currentValue) => accumulator + parseFloat(currentValue.qty), initialValue);
        //     // await this.$nextTick(() => {
        //         this.$parent.passDataToForm.fields.quantity = quantity;
        //     // });
        // },

        filterShade() {
            if (this.$parent.passDataToForm.fields.mr_supplier_id != null) {
                let shades = this.shades[0].data.map(d => {
                    return {
                        label: d.label,
                        supplier_id: d.supplier_id
                    };
                });
                
                let filteredShades = shades.filter(shade => parseInt(shade.supplier_id) === parseInt(this.$parent.passDataToForm.fields.mr_supplier_id));
                
                this.shades = [{data:filteredShades}]

            } else {
                this.shades = [{data:this.$parent.passDataToForm.data.shades}]
            }
        },

        addOrRemoveRow(index) {
            this.updateQty()
            if (this.$parent.passDataToForm.fields.details.length - 1 == index) {
                this.$parent.passDataToForm.fields.details.push({ 'label': ``, 'qty': `` });
            } else {
                this.$parent.passDataToForm.fields.details.splice(index, 1)
            }
        },

        setCategoryWiseFormFields(category) {
            this.$parent.passDataToForm.isFabric = false;
            this.$parent.passDataToForm.isAccessories = false;

            if (category == "fabrics") {
                this.$parent.passDataToForm.isFabric = true;
            }
            if (category == "accessories") {
                this.$parent.passDataToForm.isAccessories = true;
            }

            axios
                .post('/direct-inventory/get-items-by-category', {
                    category: category
                })
                .then(response => {
                    this.$parent.passDataToForm.fields.mr_item_id = null;
                    this.$parent.passDataToForm.data.items = [];
                    let itemData = response.data.data;
                    let newItemArray = [];
                    for(let i = 0; i <= itemData.length - 1; i++) {
                        newItemArray.push(itemData[i]);
                    }
                    this.$parent.passDataToForm.data.items = newItemArray;
                })
                .catch(error => console.log(error));
        },
        setValue() {
            // console.log(this.$parent.passDataToForm.fields.quantity);
            let quantity = parseInt(this.$parent.passDataToForm.fields.quantity);
            let unitPrice = parseFloat(this.$parent.passDataToForm.fields.unit_price);
            if (!isNaN(quantity) && !isNaN(unitPrice)) {
                this.$parent.passDataToForm.fields.value = (quantity * unitPrice).toFixed(2);
            }
        },
        setUnitPrice() {
            // console.log('de');
            let quantity = parseInt(this.$parent.passDataToForm.fields.quantity);
            let value = parseFloat(this.$parent.passDataToForm.fields.value);
            if (!isNaN(quantity) && !isNaN(value)) {
                this.$parent.passDataToForm.fields.unit_price = (value / quantity).toFixed(2);
            }
        },
        styleInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.mr_style_no = item.item.label;
            }
        },
        styleInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-styles', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.styles = res.data;
                    this.styles = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.styles.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.styles = [{data: filteredData}];
        },
        getStyleValue(item){
            return item.item.label;
        },
        shadeInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.shade = item.item.label;
            }
        },
        shadeInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-shades', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.shades = res.data;
                    this.shades = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.shades.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.shades = [{data: filteredData}];
        },
        getShadeValue(item){
            return item.item.label;
        },
        articleInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.art_name = item.item.label;
            }
        },
        articleInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-atricles', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.articles = res.data;
                    this.articles = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.articles.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.articles = [{data: filteredData}];
        },
        getArticleValue(item){
            return item.item.label;
        },
        colorInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.clr_name = item.item.label;
            }
        },
        colorInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-colors', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.colors = res.data;
                    this.colors = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.colors.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.colors = [{data: filteredData}];
        },
        getColorValue(item){
            return item.item.label;
        },
        orderInputOnSelected(item) {

            let index = this.$parent.passDataToForm.data.styles.findIndex(function(style) {
                return style.value == item.item.stl_id
            });
            
            if (index != -1) {
                this.$parent.passDataToForm.fields.mr_style_no = this.$parent.passDataToForm.data.styles[index].label;
            } else {
                axios.post(`/xhr-get-styles/${item.item.stl_id}`)
                    .then(res => {
                        this.$parent.passDataToForm.data.styles.push(res.data);
                        
                        let index = this.$parent.passDataToForm.data.styles.findIndex(function(style) {
                            return style.value == item.item.stl_id
                        });
                        
                        this.$parent.passDataToForm.fields.mr_style_no = this.$parent.passDataToForm.data.styles[index].label;
                    })
                    .catch(err => {
                        console.log(err)
                    });
            }
            
            if (item) {
                this.$parent.passDataToForm.fields.mr_order_no = item.item.label;
            }
        },
        orderInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-orders', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.orders = res.data;
                    this.orders = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.orders.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.orders = [{data: filteredData}];
        },
        getOrderValue(item){
            return item.item.label;
        },
        itemInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.item_name = item.item.label;
            }
        },
        itemInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-items', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.items = res.data;
                    this.items = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.items.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.items = [{data: filteredData}];
        },
        getItemValue(item){
            return item.item.label;
        },
        fileInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.cm_file_id = item.item.label;
            }
        },
        fileInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-files', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.files = res.data;
                    this.files = [{data: res.data}]
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.files.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.files = [{data: filteredData}];
        },
        getFileValue(item){
            return item.item.label;
        },
        poInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.mr_po_no = item.item.label;
            }
        },
        poInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-pos', {
                    s: text
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.pos = res.data;
                    this.pos = [{data: res.data}]
                })
                .catch(err => {
                    console.log(err)
                })

            // let filteredData = this.$parent.passDataToForm.data.pos.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.pos = [{data: filteredData}];
        },
        getPoValue(item){
            return item.item.label;
        },
    },
}
</script>

<style scoped>
    .datepicker {
        padding: 15px !important;
    }
    
</style>
