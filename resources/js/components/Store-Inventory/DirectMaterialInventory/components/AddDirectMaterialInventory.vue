<template>
   
   <div class="">
        <div class="row mt-3 border-bottom">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-12">
                        <div class="row my-auto border-bottom">
                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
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
                                    </v-select>
                                    <label for="category">Category<span class="text-danger">*</span></label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_supplier_id"
                                              :options="$parent.passDataToForm.data.suppliers"
                                              label="label"
                                              :reduce="suppliers=>suppliers.value"
                                              id="suppliers"
                                              placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="suppliers">Supplier</label>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.hr_unit_id"
                                              :options="$parent.passDataToForm.data.hr_units"
                                              label="label"
                                              :reduce="hr_units=>hr_units.value"
                                              id="hr_unit"
                                              placeholder="Type to search type ..."
                                              required
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="hr_unit">Unit<span
                                        class="text-danger">*</span></label>
                                </div>
                            </div>

                            <!-- <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_style_no"
                                            :options="$parent.passDataToForm.data.styles"
                                            label="label"
                                            :reduce="style=>style.label"
                                            id="style"
                                            placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="mr_operation_type_id">Style<span
                                        class="text-danger">*</span></label>
                                </div>
                            </div> -->

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_style_no"
                                        :suggestions="styles"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="styleInputOnInputChange"
                                        @selected="styleInputOnSelected"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Style<span
                                        class="text-danger">*</span></label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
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
                                    <label for="buyers">Buyer</label>
                                </div>
                            </div>

                            <!-- <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_order_no"
                                            :options="$parent.passDataToForm.data.orders"
                                            label="label"
                                            :reduce="order=>order.label"
                                            id="order"
                                            placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="order">Order</label>
                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.mr_operation_type_id`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.mr_operation_type_id`][0]
                                        }}</small>
                                </div>
                            </div> -->

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_order_no"
                                        :suggestions="orders"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="orderInputOnInputChange"
                                        @selected="orderInputOnSelected"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Order</label>
                                </div>
                            </div>

                            <!-- <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.cm_file_id"
                                              :options="$parent.passDataToForm.data.files"
                                              label="label"
                                              :reduce="file=>file.value"
                                              id="file"
                                              placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="file">File</label>
                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.mr_operation_type_id`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.mr_operation_type_id`][0]
                                        }}</small>
                                </div>
                            </div> -->

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.cm_file_id"
                                        :suggestions="files"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="fileInputOnInputChange"
                                        @selected="fileInputOnSelected"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">File</label>
                                </div>
                            </div>

                            <!-- <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_po_no"
                                            :options="$parent.passDataToForm.data.pos"
                                            label="label"
                                            :reduce="po=>po.label"
                                            id="po"
                                            placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="po">PO</label>
                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.mr_operation_type_id`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.mr_operation_type_id`][0]
                                        }}</small>
                                </div>
                            </div> -->

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_po_no"
                                        :suggestions="pos"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="poInputOnInputChange"
                                        @selected="poInputOnSelected"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">PO</label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.mr_item_id"
                                              :options="$parent.passDataToForm.data.items"
                                              label="label"
                                              :reduce="item=>item.value"
                                              id="mr_operation_type_id"
                                              placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="mr_operation_type_id">Item<span
                                        class="text-danger">*</span></label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.clr_name"
                                            :options="$parent.passDataToForm.data.colors"
                                            label="label"
                                            :reduce="color=>color.label"
                                            id="color"
                                            placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="color">Color</label>
                                </div>
                            </div>

                            <!-- <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.mr_material_color_id"
                                        :suggestions="colors"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="colorInputOnInputChange"
                                        @selected="colorInputOnSelected"
                                    >  
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                    </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Colors</label>
                                </div>
                            </div> -->

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.mr_item_description"
                                        class="form-control"
                                        id="item_description"
                                    />
                                    <label for="item_description">Item Description</label>
                                    <small v-if="$parent.errors.hour" class="text-danger">{{
                                            $parent.errors.hour[0]
                                        }}</small>
                                </div>
                            </div>


                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.art_name"
                                              :options="$parent.passDataToForm.data.articles"
                                              label="label"
                                              :reduce="article=>article.label"
                                              id="article"
                                              placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="article">Atricle/ Code</label>
                                </div>
                            </div>

                            



                            <!-- <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest v-model="fields.style"
                                        :suggestions="filteredOptions" @focus="styleFocus"
                                        @click="styleClickHandler(0)" @input="styleOnInputChange"
                                        @selected="styleOnSelected" :get-suggestion-value="getSuggestionValue"
                                        :input-props="{ id: 'autosuggest__input', class: 'form-control', placeholder: 'Choose Style...' }">
                                        <div slot-scope="{suggestion}"
                                            style="display: flex; align-items: center;">
                                            <div style="{ display: 'flex', color: 'navyblue'}">
                                                {{ suggestion.item.value }}</div>
                                        </div>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Style<span
                                        class="text-danger">*</span></label>
                                    <small
                                        v-if="$parent.errors[`style_info_details.${0}.mr_operation_type_id`]"
                                        class="text-danger">{{
                                            $parent.errors[`style_info_details.${0}.mr_operation_type_id`][0]
                                        }}</small>
                                </div>
                            </div> -->

                            
                            

                            

                            <div class="col-sm-12 col-md-6 px-1" v-if="$parent.passDataToForm.isFabric">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.width"
                                        class="form-control"
                                        id="width"
                                    />
                                    <label for="width">Width</label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1" v-if="$parent.passDataToForm.isAccessories">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.size"
                                        class="form-control"
                                        id="size"
                                    />
                                    <label for="size">Size</label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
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
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.quantity"
                                        class="form-control"
                                        id="quantity"
                                        @input="setValue"
                                    />
                                    <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.hour" class="text-danger">{{
                                            $parent.errors.hour[0]
                                        }}</small>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.unit_price"
                                        class="form-control"
                                        id="unit_price"
                                        @input="setValue"
                                    />
                                    <label for="unit_price">Unit Price <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.hour" class="text-danger">{{
                                            $parent.errors.hour[0]
                                        }}</small>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.value"
                                        @input="setUnitPrice"
                                        class="form-control"
                                        id="value"
                                    />
                                    <label for="value">Value <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.hour" class="text-danger">{{
                                            $parent.errors.hour[0]
                                        }}</small>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.remarks"
                                        class="form-control"
                                    />
                                    <label for="remark">Remark</label>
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
import AdditionalColumns from './AdditionalColumns.vue';
import { VueAutosuggest } from "vue-autosuggest";
export default {
    name: "AddDirectMaterialInventory",
    props: ['data'],
    components: { AdditionalColumns, VueAutosuggest },
    data() {
        return {
            styles: [{data:this.$parent.passDataToForm.data.styles}],
            orders: [{data:this.$parent.passDataToForm.data.orders}],
            pos: [{data:this.$parent.passDataToForm.data.pos}],
            files: [{data:this.$parent.passDataToForm.data.files}],
            limit: 10
        }
    },
    methods: {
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
            console.log(this.$parent.passDataToForm.fields.quantity);
            let quantity = parseInt(this.$parent.passDataToForm.fields.quantity);
            let unitPrice = parseInt(this.$parent.passDataToForm.fields.unit_price);
            if (!isNaN(quantity) && !isNaN(unitPrice)) {
                this.$parent.passDataToForm.fields.value = quantity * unitPrice;
            }
        },
        setUnitPrice() {
            let quantity = parseInt(this.$parent.passDataToForm.fields.quantity);
            let value = parseFloat(this.$parent.passDataToForm.fields.value);
            if (!isNaN(quantity) && !isNaN(value)) {
                this.$parent.passDataToForm.fields.unit_price = (value / quantity).toFixed(2);
            }
        },
        styleInputOnSelected(item) {
            this.$parent.passDataToForm.fields.mr_style_no = item.item.label;
        },
        styleInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            let filteredData = this.$parent.passDataToForm.data.styles.filter(item => {;
                if (item.label.length > 0) {
                    return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
                }
                return false;
            });
            
            this.styles = [{data: filteredData}];
        },
        orderInputOnSelected(item) {
            this.$parent.passDataToForm.fields.mr_order_no = item.item.label;
        },
        orderInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            let filteredData = this.$parent.passDataToForm.data.orders.filter(item => {;
                if (item.label.length > 0) {
                    return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
                }
                return false;
            });
            
            this.orders = [{data: filteredData}];
        },
        fileInputOnSelected(item) {
            this.$parent.passDataToForm.fields.cm_file_id = item.item.label;
        },
        fileInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            let filteredData = this.$parent.passDataToForm.data.files.filter(item => {;
                if (item.label.length > 0) {
                    return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
                }
                return false;
            });
            
            this.files = [{data: filteredData}];
        },
        poInputOnSelected(item) {
            this.$parent.passDataToForm.fields.mr_po_no = item.item.label;
        },
        poInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            let filteredData = this.$parent.passDataToForm.data.pos.filter(item => {;
                if (item.label.length > 0) {
                    return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
                }
                return false;
            });
            
            this.pos = [{data: filteredData}];
        },
    },
}
</script>

<style scoped>

</style>
