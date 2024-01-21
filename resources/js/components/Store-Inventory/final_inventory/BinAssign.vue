<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-3 pr-0 pb-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.challan_id" :options="challans" :filterable="false" @search="onSearchInvoice" @input="getItem" label="label" :reduce="(challan) => challan.value" placeholder="Type To Search Challan No. ..."> <template slot="no-options">Type To Search Challan No....</template></v-select>
                            <label for="challan">Challan No</label>
                        </div>
                    </div>
                    <div class="col-sm-3 pr-0 pb-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.item" :options="items" label="label" :reduce="(type) => type" :placeholder="itemLoading?'Loading...':'Choose Type...'" id="item_type" :disable="itemLoading">
                            </v-select>
                            <label for="item">Item</label>
                        </div>
                    </div>
                    <!-- <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.type" :options="item_type" label="key" :reduce="(type) => type.value" placeholder="Choose Type..." id="item_type"></v-select>
                            <label for="item_type">Type</label>
                        </div>
                    </div> -->
                    <!-- <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                    </div>
                    <div class="col-md-3 pr-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.order" :filterable="false" :options="order_list" label="order_code"
                                :reduce="(order) =>order" id="order_id" @search="onOrderSearch" @input="setData()" placeholder="Search order No. ...">
                                <template slot="no-options">
                                    Type to search Order No. ...
                                </template>
                            </v-select>
                            <label for="order_id">Order No.</label>
                            <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                        </div>
                    </div>
                    <div class="col-md-2 pr-0">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="stl_id" v-model="fields.stl_no" readonly autocomplete="off" />
                            <label for="stl_id">Style</label>
                        </div>
                    </div>
                    <div class="col-md-2 pr-0">
                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                            <input type="text" class="form-control" id="order_qty" v-model="fields.order_qty" readonly autocomplete="off" />
                            <label for="order_qty">Order Qty</label>
                            <small v-if="errors.order_qty" class="text-danger">{{ errors.order_qty[0] }}</small>
                        </div>
                    </div> -->
                    <div class="col-sm-1">
                        <button type="button" class="btn btn-outline-success btn-md" @click="onClickFilter()"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info border-panel">
            <div class="panel-heading">Issue Details</div>
            <div class="panel-body">
                <div v-for="(details, i) in selectedItems" :key="i">
                    <div class="panel border-1">
                        <div class="panel-body pb-0" :class="details.t_count > 5?'fixed_making':''">
                            <div class="row ">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active ">
                                            <!-- <th class="vertical-align" width="120">Item</th> -->
                                            <th class="vertical-align" width="220">Item Description</th>
                                            <!-- <th class="vertical-align" width="120">UOM</th> -->
                                            <th class="vertical-align" width="120">Article</th>
                                            <th class="vertical-align" width="80">Consumption</th>
                                            <th class="vertical-align" width="80">App Consumption</th>
                                            <th class="vertical-align" width="100">Stock</th>
                                            <th class="vertical-align" width="100">Issue</th>
                                        </tr>
                                    </thead>
                                    <tbody class="xyz-body">
                                        <tr class="type-active top_fixed_area">
                                            <td colspan="3">
                                                <h4 class="capilize text-blue" >
                                                    {{ details.item_name }}
                                                </h4>
                                            </td>
                                            <td>
                                                <input type="number" step="any" v-model="details.approved_consumption" class="form-control cursor-pointer" @input="onGlobalChagne(details, 'approved_consumption')">
                                            </td>
                                            <td colspan="2"></td>
                                        </tr>
                                        <template v-for="value in details.values">
                                            <tr>
                                                <td>{{ value.description }}</td>
                                                <td>{{ value.art_name }}</td>
                                                <td>{{ value.pi_consumption }}</td>
                                                <td class="table-warning">
                                                    <input type="number" step="any" v-model="value.approved_consumption" class="form-control cursor-pointer">
                                                </td>
                                                <td>{{ value.qty }} {{ value.uom_name }}</td>
                                                <td class="table-warning">
                                                    <input type="number" step="any" v-model="value.issue_qty" class="form-control cursor-pointer">
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-sm-6'>
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div>
                            <!-- <div class='col-sm-6'>
                                <div class='row'>
                                    <div class="col-md-4 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select required v-model="fields.floor_id" :options="floors"
                                                    label="hr_floor_name" @input="getFloorLines"
                                                    :reduce="floor=>floor.hr_floor_id" id="unit_floor"
                                                    placeholder="Type to search unit floor ...">
                                                <template slot="no-options">
                                                    Type to search unit floor ...
                                                </template>
                                            </v-select>
                                            <label for="unit_floor">Unit Floors <span
                                                class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select required v-model="fields.line_id" :options="lines"
                                                    label="hr_line_name"
                                                    :reduce="line=>line.hr_line_id" id="unit_lines"

                                                    placeholder="Type to search unit lines ...">
                                                <template slot="no-options">
                                                    Type to search unit lines ...
                                                </template>
                                            </v-select>
                                            <label for="unit_lines">Unit lines <span
                                                class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 pr-0">
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select v-model="fields.department_id" :options="departments" label="hr_department_name" :reduce="department=>department.hr_department_id" id="department_id" @search="onSearch" placeholder="Type to search department ...">
                                                <template slot="no-options">
                                                Type to search department ...
                                                </template>
                                            </v-select>
                                            <label for="department_id">Department</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 pr-0">
                                        <div class="form-group m-0 has-float-label select-search-group">
                                            <v-select v-model="fields.employee_id" :options="employees" label="name" :reduce="employee=>employee.id" id="employee_id" @search="onSearch" placeholder="Type to search employee ...">
                                                <template slot="no-options">
                                                Type to search employee ...
                                                </template>
                                            </v-select>
                                            <label for="employee_id">Employee ID<span
                                                class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.issue_date" required>
                                            <label for="issueDate"> Issue Date</label>
                                        </div>
                                    </div>
                                    <div class='col-sm-4 pr0'>
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</template>
<script>
    export default {
        name: "storeInventoryBinAssign",
        data() {
            return {
                url: window.location.origin,
                errors:{},
                challans: [],
                items: [],
                selectedItems: [],
                fields:{
                    challan_id: null,
                    item: null
                },
                loading:false,
                itemLoading:false,
            };
        },
        props: ["attributes"],
        created() {
            
        },
        methods: {
            onSearchInvoice(search, loading) {
                loading(true);
                axios.get(`/store_inventory/reports/invoices?search_text=${search}`)
                .then((response) => {
                    this.challans = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
            },
            getItem(){
                this.itemLoading = true;
                // this.fields.item.value = null;
                axios.get(this.url+'/store_inventory/reports/challan-item', {params:this.fields})
                .then((response) => {
                    if(response.data.type === 'error'){
                        $.notify(response.data.message, response.data.type);
                    }else{
                        this.items = response.data.value;
                        this.itemLoading = false;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    this.itemLoading = false;
                });
            },
            onClickFilter(){
                axios.get(this.url+'/store_inventory/reports/challan-inventory', {params:this.fields})
                .then((response) => {
                    console.log(response.data)
                    if(response.data.type === 'error'){
                        $.notify(response.data.message, response.data.type);
                    }else{
                        this.items = response.data.value;
                        this.itemLoading = false;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    this.itemLoading = false;
                });
            }
        },
    };
</script>

<style scoped>
.fixed_making{
    height: calc(48vh);
    overflow: auto;
}
.form-group {
    margin-bottom: 5px;
}

.slider:before {
    height: 10px !important;
    width: 15px !important;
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
    top: -16px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 5;
}
.switch {
    width: 45px !important;
    height: 15px !important;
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
.border-panel {
    border-radius: 7px;
    border: 1px solid #ccc;
}
#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
