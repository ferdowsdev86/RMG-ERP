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
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.category" class="text-danger">{{ $parent.errors.category[0] }}</small>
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
                                    <label for="hr_unit">Unit <span
                                        class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.hr_unit_id" class="text-danger">{{ $parent.errors.hr_unit_id[0] }}</small>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.item_name"
                                              :options="$parent.passDataToForm.data.items"
                                              label="label"
                                              :reduce="item=>item.label"
                                              id="mr_operation_type_id"
                                              placeholder="Type to search type ..."
                                    >
                                        <template slot="no-options">
                                            Type to search type ...
                                        </template>
                                    </v-select>
                                    <label for="mr_operation_type_id">Item <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.item_name" class="text-danger">{{ $parent.errors.item_name[0] }}</small>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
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
                            
                            <div class="col-sm-12 col-md-6 px-1">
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

                            <div class="col-sm-12 col-md-6 px-1">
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

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="$parent.passDataToForm.fields.uom"
                                            :options="$parent.passDataToForm.data.uoms"
                                            label="measurement_short_name"
                                            :reduce="uom=>uom.measurement_name"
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

                            <div class="col-sm-12 col-md-6 px-1">
                                <div
                                    class="form-group m-0 has-float-label select-search-group">
                                    <input
                                        type="text"
                                        v-model="$parent.passDataToForm.fields.quantity"
                                        class="form-control"
                                        id="quantity"
                                    />
                                    <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                    <small v-if="$parent.errors.quantity" class="text-danger">{{ $parent.errors.quantity[0] }}</small>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6 px-1">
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
            limit: 10
        }
    }
}
</script>

<style scoped>

</style>
