<template>
    <div class="modal fade bd-example-modal-xl show" tabindex="-1" role="dialog" aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Shade Shrinkage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="$parent.modalVisible = false">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.unit_id" :options="Object.values(unitList)" label="label" :reduce="(unit) => unit.value" placeholder="Choose unit..." id="unit"></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0 pb-0">
                            
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.challan_id" :filterable="false" :options="challan_list" label="challan_key"
                                    :reduce="(challan) =>challan" id="challan_id" @search="onChallanSearch" @input="getColorsByChallans" placeholder="Search challan/invoice No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Challan/Invoice No. ...
                                    </template>
                                </v-select>
                                <label for="challan_id">Challan/Invoice No.</label>
                            </div>
                        </div>
                        
                        <!-- <div class="col-sm-1 pb-0">
                            <button type="button" class="btn btn-outline-success btn-sm" @click="getAllRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                        </div> -->
                        <div class="col-sm-3 pl-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.color_id" multiple :options="color_list" label="label" :reduce="item => item.value" id="clr_id" placeholder="Search Color ...">
                                    <template slot="no-options">
                                        Type to search color ...
                                    </template>
                                </v-select>
                                <label for="clr_id">Color</label>
                            </div>
                        </div>
                        <div class="col-sm-3 pl-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.article_id" multiple :options="article_list" label="label" :reduce="item => item.value" id="art_id" placeholder="Search Article ...">
                                    <template slot="no-options">
                                        Type to search article ...
                                    </template>
                                </v-select>
                                <label for="art_id">Article</label>
                            </div>
                        </div>
                        <div class="col-sm-1 pb-0">
                            <a target="_blank" :href="shadeShrinkageUrl" class="btn btn-outline-success btn-sm" @click="shadeShrinkage"><i class="fa fa-search"></i></a>
                        </div> 
                    </div>
                </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div> -->
            </div>
        </div>
    </div>
</template>

<script>

    import { http } from "@/http";

    export default {
        name: 'CreateShadeShrinkage',
        props: ['attributes'],
        data() {
            return {
                fields: {
                    unit_id: null,
                    challan_id: [],
                    color_id: [],
                    article_id: [],
                },
                challan_list: [],
                color_list: [],
                article_list: [],
                disableshadeShrinkageBtn: false,
            }
        },
        computed: {
            unitList() {
                return this.attributes.units;
            },
            shadeShrinkageUrl() {
                return `/store_inventory/inspection/shade-shrinkages/create?${$.param(this.fields)}`;
            }
        },
        methods: {
            onChallanSearch(search, loading) {
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                if (search.length && search.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.challan_list = [];
                        axios.get(`/store_inventory/inspection/shade-shrinkages/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                            .then((response) => {
                                this.challan_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            async getColorsByChallans() {
                await http.get('/store_inventory/inspection/shade-shrinkages/get-colors-by-challans?'+$.param(this.fields))
                            .then(res => {
                                this.article_list = res.data.arts
                                this.color_list = res.data.clrs
                            })
                            .catch(err => {
                                console.log(err)
                            })
            },
            async shadeShrinkage() {
                this.disableshadeShrinkageBtn = true;
            }
        }
    }
</script>