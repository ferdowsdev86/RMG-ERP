<template>
    <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100">
                    <div class="col-md-6 d-flex">
                        <a @click="$emit('hideModal')" class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Roll Relocation
                        </h5>
                    </div>
                    <div class="col-2 p-0 text-center">
                        
                    </div>
                    <div class="col-md-4 d-flex justify-content-end">
                        <div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="">
                  <div class="modal-content-result" id="content-result-common">
                    <div class="panel panel-info border-panel mt-2">
                        <div class="panel-body p-1" style="min-height:calc(100vh - 150px)">
                            
                            <div>
                                <div class="panel panel-info border-panel mb-1">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-sm-2 pr-0 pb-0">
                                                <label class="switch mr-2">
                                                    <input type="checkbox" v-model="fields.mode" @click="toggleModeType">
                                                    <div class="slider round"></div>
                                                </label>
                                                <b class="mr-2 position-absolute">Roll: <strong :class="fields.mode == true?'text-success':''" v-html="fields.mode == false ? 'Search' : 'Check'"></strong></b>
                                            </div>
                                            <div class="col-sm-2 pr-0 pb-0">
                                                <div class="form-group has-float-label has-required">
                                                    <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                                    <label for="unit">Unit</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 pr-0 pb-0">
                                                <div class="form-group has-float-label">
                                                    <v-select 
                                                      v-model="fields.order_ids"
                                                      multiple
                                                      :filterable="true"
                                                      :options="order_list"
                                                      label="order_code"
                                                      :reduce="(order) => order.order_id"
                                                      id="order_id"
                                                      @search="(search, loading) => onOrderSearch('order', search, loading)"
                                                      placeholder="Search order No. ...">
                                                      <template slot="no-options">
                                                        Type to search Order No. ...
                                                      </template>
                                                    </v-select>
                                                    <label for="order_id">Order No.</label>
                                                </div>
                                            </div>
                                            <div v-if="fields.mode" class="col-sm-1 pb-0">
                                                <button type="button" class="btn btn-outline-success btn-sm" @click="getOrdaerRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel panel-info border-panel mb-0">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="col-1 pb-0">
                                                Details
                                            </div>
                                            <div class="col-3 text-center" >
                                                <b class="text-red">Total Rolls: {{ total_selected_count }}, Total selected yds: {{ total_selected_yds }}</b>
                                            </div>
                                            <div class="col-sm-3 pr-0 pb-0">
                                                <div class="form-group has-float-label">
                                                    <v-select 
                                                      v-model="fields.transfer_order_id"
                                                      :filterable="true"
                                                      :options="transfer_order_list"
                                                      label="order_code"
                                                      :reduce="(order) => order.order_id"
                                                      id="order_id"
                                                      @search="(search, loading) => onOrderSearch('transfer', search, loading)"
                                                      @input="loadColors"
                                                      placeholder="Search order No. ...">
                                                      <template slot="no-options">
                                                        Type to search Order No. ...
                                                      </template>
                                                    </v-select>
                                                    <label for="order_id">Transfer Order</label>
                                                </div>

                                            </div>
                                            <div class="col-sm-3 pr-0 pb-0">
                                                <div class="form-group has-float-label has-required">
                                                    <v-select
                                                      v-model="fields.clr"
                                                      :filterable="false"
                                                      :options="order_po_color"
                                                      label="full_clr_name"
                                                      :reduce="(color) => color"
                                                      :loading="colorLoading"
                                                      id="po-color"
                                                      placeholder="Select Color ..."
                                                    >
                                                      <template slot="no-options">
                                                        <span v-if="colorLoading">Loading colors...</span>
                                                        <span v-else>Select Color ...</span>
                                                      </template>
                                                    </v-select>
                                                    <label for="po-color">PO Color</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-2 pb-0">
                                                <div class="inner_buttons">
                                                    <button @click="onClickSubmit" class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" ><i class="las la-save"></i> Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel-body pa-5"> 
                                        <div class="table-container" style="position: relative;">
                                            <div class="fixed_making">
                                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section" id="itemList">
                                                    <thead class="top_fixed_area">
                                                        <tr class="text-center active">
                                                            <th style="vertical-align: middle;" width="2%"> 
                                                                <button v-if="fields.mode == false" class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button>
                                                                <input v-else type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                                            </th>
                                                            <th nowrap class="capitalize cursor-pointer text-center vertical-align" width="30"> Sl </th>
                                                            <th nowrap class="vertical-align" width="120">Roll </th>
                                                            <th nowrap class="vertical-align" width="80">Sup&nbsp;Roll</th>
                                                            <th nowrap class="vertical-align" width="50">Yds
                                                            </th>
                                                            <!-- <th nowrap class="vertical-align" width="50">Challan</th> -->
                                                            <!-- <th nowrap class="vertical-align" width="50">PKG</th> -->
                                                            <th nowrap class="vertical-align" width="50">Order</th>
                                                            <th nowrap class="vertical-align" width="50">Color</th>
                                                            <th nowrap class="vertical-align" width="50">Addt Color</th>
                                                            <th nowrap class="vertical-align" width="50">Shrinkage</th>
                                                            <th nowrap class="vertical-align" width="50">Shade</th>
                                                            <!-- <th nowrap class="vertical-align" width="80">B/Width</th> -->
                                                            <th nowrap class="vertical-align" width="80">A/Width</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="xyz-body">
                                                        <template v-if="select_rolls && select_rolls.length > 0" v-for="(roll, k) in select_rolls">
                                                            <tr>
                                                                <td>
                                                                  <template v-if="!fields.mode">
                                                                    <button class="btn btn-xs btn-outline-danger" @click="removeRow(k, roll)">
                                                                      <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                  </template>

                                                                  <template v-else-if="roll.qty > 0">
                                                                    <input
                                                                      type="checkbox"
                                                                      v-model="roll.checked"
                                                                      :id="`checkbox_${roll.roll_no}`"
                                                                      @change="onChangeRoll($event, roll)"
                                                                      style="width: 20px; height: 20px;"
                                                                    />
                                                                  </template>
                                                                </td>
                                                                <td class="text-center" v-html="k+1"> </td>
                                                                <td class="text-center">
                                                                    <vue-autosuggest
                                                                        v-if="fields.mode == false"
                                                                        v-model="roll.roll_no"
                                                                        :suggestions="filteredOptionsItem"
                                                                        @focus="itemFocus(k)"
                                                                        @input="onInputChange(roll, k)"
                                                                        @selected="getItemSelected"
                                                                        :get-suggestion-value="getItemValue"
                                                                        :input-props="{id:'autosuggest__input', placeholder:'Roll No', class:'form-control', autofocus:'autofocus'}">
                                                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
                                                                          <div style="{ display: 'flex', color: 'navyblue'}">{{ suggestion.item.full_roll }}</div>
                                                                        </div>
                                                                    </vue-autosuggest>
                                                                    <span v-else>{{ roll.roll_no }}</span>
                                                                </td>
                                                                <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                <td class="text-center">{{ roll.qty }}</td>
                                                                <!-- <td class="text-center">{{ roll.challan_no }}</td> -->
                                                                <!-- <td class="text-center">{{ roll.package }}</td> -->
                                                                <td class="text-center">{{ roll.order_code }}</td>
                                                                <td class="text-center">{{ roll.clr_name }}</td>
                                                                <td class="text-center">{{ roll.clr_addt_name }}</td>
                                                                <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                <td class="text-center">{{ roll.shade }}</td>
                                                                <td class="text-center">{{ roll.act_width }}</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="6" class="text-center">No data found!</td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
      </div>
    </div>
</template>
<script>
    export default {
        name: "RollReAllocation",
        data() {
            return {
                url: window.location.origin,
                select_rolls: [],
                getRolls:[],
                order_list:[],
                transfer_order_list:[],
                order_po_color: [],
                colorLoading: false,
                challan_list: [],
                fields: {
                    unit_id: '',
                    transfer_order_id:null,
                    clr:null,
                    order_ids: [],
                    mode: false, // false= search, true=checkbox
                },
                emptyItem: {
                    inv_id: '',
                    art_id: '',
                    clr_id: '',
                    inv_id: '',
                    order_code: '-',
                    clr_name: '-',
                    order_id: '',
                    qty: "0",
                    roll_no: "",
                    challan_no: "-",
                    shade:"-",
                    shrinkage_group:"-",
                    sup_roll_no:"-",
                    unit_id:""
                },
                disableGetRollBtn: false,
                isCheckAll: false,
            };
        },
        props:['attributes'],
        created() {
            this.fields.unit_id = this.attributes.unit_id;
        },
        // watch: {
        //     'fields.transfer_order_id'(newVal) {
        //         if (newVal) {
        //           this.loadColors(newVal);
        //         }
        //     }
        // },
        computed: {
            filteredOptionsItem() {
              return [
                { 
                  data: this.getRolls.filter(option => {
                    return option.roll_no.toLowerCase();
                  })
                }
              ];
            },
            total_selected_yds() {
                return this.select_rolls.reduce((yds, val) => {
                    if (val.qty > 0 && val.checked) {
                        yds += parseFloat(val.qty);
                    }
                    return yds;
                }, 0).toFixed(2);

            },
            total_selected_count() {
                return this.select_rolls.reduce((yds, val) => {
                    if (val.qty > 0 && val.checked) {
                        yds += 1;
                    }
                    return yds;
                }, 0);

            },
        },
        mounted() {
            this.select_rolls = [];
            let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
            this.select_rolls.push(emptyItem)
            $("#right_modal_common").modal('show')
        },
        methods: {
            onInputChange(roll) {
                let code = roll.roll_no;
                if(code !== null && code.length > 3){
                    let input = this.fields;
                    input.code = code
                   axios.get(this.url+'/store_inventory/search-store-issue-roll-autocomplete', {
                        params: input
                    })
                    .then(response => {
                        if(response.data.type === 'success'){
                            this.getRolls = response.data.values;
                            // console.log(response.data.value)
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    }) 
                }
                
            },
            addRow(){
                let k = this.select_rolls.length-1;
                let itemLength = this.select_rolls.length;
                let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
                this.select_rolls.push(emptyItem)
            },
            removeRow(k) {
                if (this.select_rolls.length !== 1) {
                    this.select_rolls.splice(k, 1);
                }
            },
            getItemValue(suggestion) {
                let k = this.selectedKey;
                this.select_rolls[k] = suggestion.item;
                this.addRow();
                return suggestion.item.roll_no;

            },
            itemFocus(k){
                this.selectedKey = k;
            },
            getItemSelected(suggestion, k) {
                // console.log(suggestion, k)
            },
            onSelected(data) {
                
            },
            onOrderSearch(type, search, loading) {
                if (!search.length) return;

                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                  loading(true);

                  axios
                    .get(`/production/buyer-order-list?search_text=${search}`)
                    .then((response) => {
                      if (type === 'order') {
                        this.order_list = response.data;
                      } else if (type === 'transfer') {
                        this.transfer_order_list = response.data;
                      }
                    })
                    .catch((error) => {
                      console.log(error);
                      this.errors = true;
                    })
                    .finally(() => {
                      loading(false);
                    });
                }, 1000);
            },
            loadColors(transferOrderId) {
                this.colorLoading = true;
                this.order_po_color = [];

                if (parseInt(transferOrderId) === 0) {
                    this.colorLoading = false;
                    return;
                }

                axios
                    .get(`/merch/search/order-wise-color/${transferOrderId}`)
                    .then((response) => {
                        this.order_po_color = response.data;
                        // Remove duplicates by clr_id
                        /*this.order_po_color = Array.from(
                            new Map(response.data.map(item => [item.clr_id, item])).values()
                        );*/
                    })
                    .catch((error) => {
                      console.error("Failed to load colors", error);
                    })
                    .finally(() => {
                      this.colorLoading = false;
                    });
            },
            onChallanSearch(search) {
                this.fields.gi_id = null;
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                if (search.length && search.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        // loading(true);
                        this.challan_list = [];
                        axios.get(`/store_inventory/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                            .then((response) => {
                                this.challan_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                // loading(false);
                            });
                    }, 1000);
                }
            },
            toggleModeType()
            {
                this.select_rolls = [];
            },
            async getOrdaerRolls() {
                if(this.fields.order_ids.length == 0){
                    $.notify('No Order selected, please make sure it', 'error');
                    return;
                }
                if(this.fields.unit_id == null || this.fields.unit_id == ''){
                    $.notify('No unit selected, please make sure it', 'error');
                    return;
                }
                $('.app-loader').show();
                this.disableGetRollBtn = true;
                await axios.get(this.url+'/store_inventory/orders-issue-roll-info', {
                        params: {'orders':this.fields.order_ids, 'unit_id': this.fields.unit_id}
                    })
                    .then(response => {
                        // console.log(response.data)
                        if(response.data.type === 'success'){
                            this.disableGetRollBtn = false;
                            this.select_rolls = response.data.values;
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                        $('.app-loader').hide();
                    })
                    .finally(error => {
                        this.disableGetRollBtn = false;
                        $('.app-loader').hide();
                    })
            },
            onChangeRoll(event, roll){
                // if (event.target.checked) {
                //     this.roll_ids.push(roll.roll_no);
                // }else{
                //     const index = this.roll_ids.indexOf(roll.roll_no);
                //     if (index !== -1) {
                //         this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                //     }
                // }
                this.checkStatus()
            },
            checkAll(event) {
                if (event.target.checked) {
                    // User is checking all items
                    this.isCheckAll = true;
                    this.select_rolls.forEach((item) => {
                        if(item.qty > 0) {
                            item.checked = true;
                        }
                    });
                } else {
                    // User is unchecking all items
                    this.isCheckAll = false;
                    this.select_rolls.forEach((item) => {
                        if (item.checked) {
                            item.checked = false;
                        }
                    });
                }
            },
            checkStatus(){
                this.isCheckAll = this.select_rolls.every(item => item.checked);
            },
            itemInputOnSelected(suggestion) {
                if (suggestion && suggestion.item) {
                    this.fields.gi_id = suggestion.item.gi_id;
                    this.fields.challan_no = suggestion.item.challan_key;
                } else {
                    this.fields.gi_id = null;
                    this.fields.challan_no = null;
                }
            },
            getChallanValue(suggestion) {
                return suggestion.item.challan_key;
            },
            async onClickSubmit(){
                if(parseFloat(this.total_selected_yds) == 0){
                    $.notify('Total selected yds 0, please make sure it', 'error');
                    return;
                }
                if(this.fields.unit_id == null || this.fields.unit_id == ''){
                    $.notify('No unit selected, please make sure it', 'error');
                    return;
                }
                if(this.fields.transfer_order_id == null || this.fields.transfer_order_id == ''){
                    $.notify('No Transfer Order selected, please make sure it', 'error');
                    return;
                }
                if(this.fields.clr == null || this.fields.clr == ''){
                    $.notify('No Color selected, please make sure it', 'error');
                    return;
                }

                let concent = confirm("Are you sure you want to save?");
                if (concent) {
                    $('.app-loader').show();
                    let data = {
                        rolls: this.select_rolls,
                        fields: this.fields
                    };
                    await axios.post(this.url+'/store_inventory/issue-roll-reallocation', data)
                    .then(response => {
                        // console.log(response.data)
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.$emit('hideModal');
                            location.reload();
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            }
        },
    };
</script>
<style scoped>
    .border-panel {
        border-radius: 7px;
        border: 1px solid #ccc;
    }
    .fixed_making {
        height: calc(60vh);
        overflow: auto;
    }
    .form-group {
        margin-bottom: 10px;
    }
    .position-absolute{
        position: absolute;
    }
    table.table-head th {
        padding: 7px;
        background: #044d55;
        color: #fff;
    }
    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 25px;
    }

    .switch input {
      display: none;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color:  #101010;
      -webkit-transition: 0.4s;
      transition: 0.4s;
    }

    .slider:before {
      position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.4s;
    }

    input:checked + .slider {
      background-color: #089bab;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #101010;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(24px);
      -ms-transform: translateX(24px);
      transform: translateX(24px);
    }

    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }
</style>