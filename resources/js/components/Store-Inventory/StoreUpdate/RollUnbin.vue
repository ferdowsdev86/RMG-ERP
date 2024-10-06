<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-sm-5 pr-0 pb-0">
                        
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="rolls" :filterable="false" :options="rollList" label="label"
                                :reduce="(roll) => roll.value" id="roll_no" @search="onRollSearch" placeholder="Roll No. ..." multiple>
                                <template slot="no-options">
                                    Type to search Roll No. ...
                                </template>
                            </v-select>
                            <label for="roll_no">Roll No.</label>
                        </div>
                    </div>
                    
                    <div class="col-sm-1 pb-0">
                        <button type="button" class="btn btn-outline-success btn-sm" @click="getAllRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
      
        <div class="panel panel-info border-panel">
            <div class="panel-heading">
                <div class="row">
                    <div class="col">
                        Details
                    </div>
                    <!-- <div class="col text-center">
                        <b class="text-success">Total Rolls: {{ rollData.length }}, Total yds: {{ total_filter_yds }}</b>
                    </div>
                    <div class="col text-center" >
                        <b class="text-red">Selected Rolls: {{ rollData }}, Total selected yds: {{ total_selected_yds }}</b>
                    </div> -->
                    <div class="col" v-if="unBinable">
                        <button type="button" class="btn btn-outline-danger btn-sm pull-right" @click="unbin">Unbin</button>
                    </div>
                </div>
            </div>
            <div class="panel-body pa-5"> 
                <div class="table-container" style="position: relative;">
                    <div class="fixed_making">
                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                            <thead class="top_fixed_area">
                                <tr class="text-center active">
                                    <th>&nbsp;</th>
                                    <th>Serial</th>
                                    <th>Roll No.</th>
                                    <th>Challan No.</th>
                                    <th>Package</th>
                                    <th>Style</th>
                                    <th>Order</th>
                                    <th>Color</th>
                                    <th>Article</th>
                                    <th>Shade</th>
                                    <th>Shrinkage</th>
                                    <th>Shrinkage Length</th>
                                    <th>Shrinkage Width</th>
                                    <th>Remaining Qty.</th>
                                </tr>
                                
                            </thead>
                            <tbody class="xyz-body">
                                <template v-if="rollData && rollData.length > 0" v-for="(roll, r) in rollData">
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;">
                                        </td>
                                        <td class="text-center">{{ r + 1 }}</td>
                                        <td class="text-center">{{ roll.roll }}</td>
                                        <td class="text-center">{{ roll.challan_no }}</td>
                                        <td class="text-center">{{ roll.package }}</td>
                                        <td class="text-center">{{ roll.stl_no }}</td>
                                        <td class="text-center">{{ roll.order_code }}</td>
                                        <td class="text-center">{{ roll.aw_clr_name }}</td>
                                        <td class="text-center">{{ roll.art_name }}</td>
                                        <td class="text-center">{{ roll.shade }}</td>
                                        <td class="text-center">{{ roll.shrinkage_group }}</td>
                                        <td class="text-center">{{ roll.avg_shrinkage_length }}</td>
                                        <td class="text-center">{{ roll.avg_shrinkage_width }}</td>
                                        <td class="text-center">{{ roll.remaining_qty }}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center">No data found!</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            
        </div>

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
                url: window.location.origin,
                dataUrl: window.location.origin + "/store_inventory/transfer-inventory-data",
                itemLoading: false,
                isCheckAll: false,
                resultFlag: false,
                rolls: [],
                disableGetRollBtn: false,
                disableSaveBtn: false,
                fields: {
                    unit_id:null,
                    order_id: null,
                    clr_id: null,
                    shrinkage_group: null,
                    shade: null,
                    group: null,
                    remarks: null,
                },
                rollData: [],
                rollList: [],
            };
        },
        props:['attributes'],

        computed: {
            unBinableRolls() {
                return this.rollData.filter(r => r.checked)
            },

            unBinable() {
                return this.unBinableRolls.length > 0;
            }
        },
        created() {
            this.unitList = this.attributes.unitList;
            this.fields.unit_id = this.attributes.unit_id;
        },
        
        methods: {
            
            onRollSearch(search, loading) {
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                if (search.length && search.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.rollList = [];
                        axios.get(`/store_inventory/roll-lookup?search_text=${search}&unit_id=${this.fields.unit_id}`)
                            .then((response) => {
                                this.rollList = response.data;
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
            
            async getAllRolls() {
                if(this.rolls.length == 0){
                    $.notify('No roll selected, please make sure it', 'error');
                    return;
                }
                this.resultFlag = false;
                this.itemLoading = true;
                this.disableGetRollBtn = true;
                // this.base_result = [];
                // this.result = [];
                await axios.get(this.url+'/store_inventory/roll-unbin', {
                        params: {'rolls':this.rolls, 'unit_id': this.fields.unit_id}
                    })
                    .then(response => {
                        // console.log(response.data)
                        this.resultFlag = true;
                        this.disableGetRollBtn = false;
                        this.rollData = response.data;
                        this.itemLoading = false;
                        
                        $('.app-loader').hide();
                    })
                    .finally(error => {
                        this.disableGetRollBtn = false;
                        $('.app-loader').hide();
                    })
            },
            async unbin(){
                let x = confirm("Are you sure you want to unbin?");

                if (x) {
                    await axios.post(this.url+'/store_inventory/roll-unbin', {
                                rolls: this.unBinableRolls
                            })
                            .then(res => {
                                $.notify(res.data.message, res.data.status);
                            })
                            .catch(err => {
                                if (err && err.response && err.response.data) {
                                    $.notify(err.response.data.message, 'error');
                                }
                            })

                }
            },
            checkAll(event) {
                
            }
        },
    };
</script>
<style scoped>
    .panel{
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .form-group {
        margin-bottom: 5px;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .pa-5{
        padding: 5px !important;
    }
    .pa-7{
        padding: 7px !important;
    }
    .v-select-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .v-select-list {
        z-index: 9999;
    }

    /* General modal styling */
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      border-radius: 4px;
    }

    .filter-modal-content {
      display: flex;
      flex-direction: column;
    }

    .search-container {
      margin-bottom: 10px;
    }

    .search-input {
      width: 100%;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .filter-option {
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }

    .filter-option input {
      margin-right: 10px;
    }

    .select-all {
      margin-bottom: 10px;
    }

    .filter-action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .filter-option label{
        margin-bottom: 0px;
    }
</style>
