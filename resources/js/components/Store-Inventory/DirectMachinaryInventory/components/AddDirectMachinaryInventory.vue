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
                                              required
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="hr_unit">Unit <span
                                        class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.hr_unit_id" class="text-danger">{{ $parent.errors.hr_unit_id[0] }}</small>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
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

                            <div class="col pr-0 pl-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.category"
                                              :options="$parent.passDataToForm.categories"
                                              label="label"
                                              :reduce="categories=>categories.slug"
                                              id="category"
                                              placeholder="Type to search category ..."
                                              @input="getItemByCategory"
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.category" class="text-danger">{{ $parent.errors.category[0] }}</small>
                                </div>
                            </div>

                            <div class="col pr-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.model"
                                        class="form-control"
                                        id="model"
                                    />
                                    <label for="width">Model</label>
                                    <small v-if="$parent.errors.model" class="text-danger">{{ $parent.errors.model[0] }}</small>
                                </div>
                            </div>

                            <div class="col pr-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.type"
                                        class="form-control"
                                        id="type"
                                    />
                                    <label for="type">Type</label>
                                    <small v-if="$parent.errors.type" class="text-danger">{{ $parent.errors.type[0] }}</small>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col pr-0 pl-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <vue-autosuggest
                                        v-model="$parent.passDataToForm.fields.item_name"
                                        :suggestions="items"
                                        :input-props="{id:'autosuggest__input', placeholder:'Type to search type ...'}"
                                        @input="itemInputOnInputChange"
                                        @selected="itemInputOnSelected"
                                        :get-suggestion-value="getItemValue">  
                                        <template slot-scope="{suggestion}">
                                            <span class="my-suggestion-item">{{suggestion.item.label}}</span>
                                        </template>
                                    </vue-autosuggest>
                                    <label for="mr_operation_type_id">Item <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.item_name" class="text-danger">{{ $parent.errors.item_name[0] }}</small>
                                </div>
                            </div>

                            <div class="col pr-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.item_description"
                                        class="form-control"
                                        id="item_description"
                                    />
                                    <label for="item_description">Item Description</label>
                                    <small v-if="$parent.errors.item_description" class="text-danger">{{ $parent.errors.item_description[0] }}</small>
                                </div>
                            </div>

                            <div class="col pr-0">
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
                                    <label for="uom">UOM <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.uom" class="text-danger">{{ $parent.errors.uom[0] }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="row my-auto border-bottom">
                            <div class="col pr-0 pl-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.value"
                                        class="form-control"
                                        id="value"
                                    />
                                    <label for="value">Value</label>
                                    <small v-if="$parent.errors.value" class="text-danger">{{ $parent.errors.value[0] }}</small>
                                </div>
                            </div>

                            <div class="col pr-0">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.quantity"
                                        class="form-control"
                                        id="quantity" @focus="$event.target.select()"
                                    />
                                    <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.quantity" class="text-danger">{{ $parent.errors.quantity[0] }}</small>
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
    name: "AddDirectMachinaryInventory",
    props: ['data'],
    components: { AdditionalColumns, VueAutosuggest },
    data() {
        return {
            limit: 10,
            items: [{data:this.$parent.passDataToForm.data.items}],
        }
    },
    methods: {
        itemInputOnSelected(item) {
            if (item) {
                this.$parent.passDataToForm.fields.item_name = item.item.label;
            }
        },
        getItemValue(item){
            return item.item.label;
        },
        itemInputOnInputChange(text) {
            if (text === '' || text === undefined) {
                return;
            }

            axios.post('/xhr-get-items', {
                    s: text,
                    type: 'machinary',
                    category: this.$parent.passDataToForm.fields.category
                })
                .then(res => {
                    // this.$parent.passDataToForm.data.items = res.data;
                    this.items = [{data: res.data}];
                })
                .catch(err => {
                    console.log(err)
                })

            
            // let _items = Object.assign({}, this.$parent.passDataToForm.data.items);

            // console.log(_items);
            // console.log(this.$parent.passDataToForm.data.items)

            // let filteredData = _items.filter(item => {;
            //     if (item.label.length > 0) {
            //         return item.label.toLowerCase().indexOf(text.toLowerCase()) > -1;
            //     }
            //     return false;
            // });
            
            // this.items = [{data: filteredData}];
        },

        getItemByCategory() {
            axios
                .post('/machinary-inventory/get-items-by-category', {
                    category: this.$parent.passDataToForm.fields.category
                })
                .then(response => {
                    this.$parent.passDataToForm.fields.item_name = null;
                    this.$parent.passDataToForm.data.items = [];
                    let itemData = response.data.data;
                    // console.log(itemData);
                    let newItemArray = [];
                    for(let i = 0; i <= itemData.length - 1; i++) {
                        newItemArray.push(itemData[i]);
                    }

                    this.items = [{data: newItemArray}];
                    
                })
                .catch(error => {
                    console.log(errer)
                });
        }
    }
}
</script>

<style scoped>

</style>
