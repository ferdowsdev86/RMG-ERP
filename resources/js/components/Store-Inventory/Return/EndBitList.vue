<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <!-- <a :href="url+'/store_inventory/requisition/relaxation'" class="btn btn-sm btn-outline-success top-right-btn"> <i class="fa fa-list"></i> Requisition List</a> -->
                    <a class="btn btn-sm btn-outline-primary top-right-btn" @click="onClickCreate"> <i class="fa fa-plus"></i> Add </a>
                </div>
                <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                        @clicked="onClickReturn"
                    />
                </div>
                
            </div>
            
        </div>
        <!-- modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
          <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:75% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-6 d-flex" style="position: relative;">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> 
                                {{ open_modal_type }} 
                                <span v-if="open_modal_type == 'end bits close'">
                                     - Unit: {{ result.info.unit_name }} , Order: {{ result.info.order_no }}, Color: {{ result.info.clr_name }}
                                </span>
                            </h5>
                        </div>
                        <div class="col-2 p-0 text-center">
                            
                        </div>
                        <div class="col-md-4 d-flex justify-content-end" style="position: relative;">
                            <button type="button" class="btn btn-sm btn-outline-danger" style="position: absolute; top: 10px; right: 50px;" @click="printPdf">
                                <i class="las la-file-pdf"></i>
                                Save as PDF
                            </button>

                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        <div class="panel panel-info border-panel mt-2">
                            <div class="panel-body p-1">
                                <div v-if="itemLoading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                </div>
                                <div v-else-if="open_modal_type == 'create'">
                                    <div class="panel panel-info border-panel mb-1">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-sm-2 pr-0 pb-0">
                                                    <div class="form-group has-float-label has-required capitalize">
                                                        <v-select v-model="fields.category" :options="inventory_category" placeholder="Choose category..." id="category" @input="categoryChange"></v-select>
                                                        <label for="category">Category</label>
                                                    </div>
                                                </div>
                                                
                                                <template v-if="fields.category == 'completed'">
                                                    <div class="col-lg-1 pr-1" v-for="(type, i) in inventory_type" :key="i">
                                                        <div class="custom-control custom-radio custom-radio-color-check">
                                                            <input type="radio" class="custom-control-input bg-primary unit" :id="'type-'+i" v-model="fields.type" :value="type" >
                                                            <label class="custom-control-label" :for="'type-'+i"> <p class="capitalize">{{ type }}</p></label>
                                                        </div>
                                                    </div>
                                                </template>

                                                <div v-if="fields.category == 'return'" class="col-4 text-center" >
                                                    <div class="row">
                                                        <div class="col pr-1" v-for="(type, ii) in inventory_type" :key="ii">
                                                          <div class="custom-control custom-radio custom-radio-color-check text-center">
                                                            <input type="radio" class="custom-control-input bg-primary unit" :id="'type-'+ii" v-model="fields.type" :value="type" >
                                                            <label class="custom-control-label" :for="'type-'+ii"> <p class="capitalize">{{ type }}</p></label>
                                                          </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-if="fields.category == 'return'" class="col-2 text-right pa-7">
                                                    <div class="form-group has-float-label has-required mb-0" style="margin-top: 2px;">
                                                        <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.return_date" required>
                                                        <label for="issueDate"> Return Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-right pa-7" v-if="fields.category != 'completed'">
                                                    <div class="submit-invoice invoice-save-btn pull-right">
                                                        <button type="button" class="btn btn-outline-success" @click="addEndBitSubmit()"> <i class="fa fa-save"></i>
                                                            <span>Submit</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <template v-if="fields.category == 'completed'">
                                                <div class="row">
                                                    <div class="col-lg-2">
                                                        <div class="form-group has-float-label has-required">
                                                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id" :id="'unit_id'" placeholder="Unit ..."></v-select>
                                                            <label :for="'unit_id'">Unit</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="form-group has-float-label has-required">
                                                            <v-select v-model="fields.order" :filterable="false" :options="orderList" label="order_code" :reduce="(order) => order" @search="onOrderSearch" @input="onChangeOrd" placeholder="Search order No. ...">
                                                            </v-select>
                                                            <label>Order No</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3" v-if="parseFloat(order_clr_list.length) > 0">
                                                        <div class="form-group has-float-label">
                                                            <v-select v-model="fields.clr_id" :options="order_clr_list" label="clr_name" :reduce="(clr) => clr" id="filter-clr-id" placeholder="Select Color ..." append-to-body>
                                                                <template slot="no-options">
                                                                    Type to search color ...
                                                                </template>
                                                            </v-select>
                                                            <label for="filter-clr-id">PO Color </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3" v-if="parseFloat(style_clr_list.length) > 0">
                                                        <div class="form-group has-float-label">
                                                            <v-select v-model="fields.stl_clr_id" :options="style_clr_list" label="clr_name" :reduce="(clr) => clr" id="filter-stl-clr-id" placeholder="Select style Color ..." append-to-body>
                                                                <template slot="no-options">
                                                                    Type to search style color ...
                                                                </template>
                                                            </v-select>
                                                            <label for="filter-stl-clr-id">Style Color </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button class="btn btn-sm btn-primary" @click="searchRoll">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>    
                                            </template>                                            
                                        </div>
                                    </div>
                                    <div class="panel panel-info border-panel mb-0">
                                        <template v-if="fields.category == 'completed'">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <div class="col-4 text-center">
                                                        <b class="text-success">Rolls: {{ result.rolls.length }}, Yds:{{ result.info.qty }}</b>, 
                                                        <b class="text-red d-inline">Selected Rolls: {{ roll_ids.length }}, Yds:{{ total_selected_yds }}</b>
                                                    </div>
                                                    <!-- <div class="col-4 text-center" >
                                                        <div class="row">
                                                            <div class="col pr-1" v-for="(type, key) in inventory_type">
                                                            <div class="custom-control custom-radio custom-radio-color-check text-center">
                                                                <input type="radio" class="custom-control-input bg-primary unit" :id="'type-'+key" v-model="fields.type" :value="type" >
                                                                <label class="custom-control-label" :for="'type-'+key"> <p class="capitalize">{{ type }}</p></label>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                    <div class="col-2 text-right pa-7">
                                                        <div v-if="roll_ids.length > 0" class="form-group has-float-label has-required mb-0" style="margin-top: 2px;">
                                                            <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.return_date" required>
                                                            <label for="issueDate"> Return Date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-2 text-right pa-7" v-if="fields.category == 'completed'">
                                                        <div class="submit-invoice invoice-save-btn pull-right">
                                                            <button type="button" class="btn btn-outline-success" @click="returnEndBitSubmit()"> <i class="fa fa-save"></i> Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-body pa-5"> 
                                                <div class="table-container" style="position: relative;">
                                                    <div class="fixed_making">
                                                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                            <thead class="top_fixed_area">
                                                                <tr class="text-center active">
                                                                    <th nowrap class="capitalize cursor-pointer text-center" width="50">
                                                                        <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="120">Roll </th>
                                                                    <th nowrap class="vertical-align" width="80">Sup&nbsp;Roll</th>
                                                                    <th nowrap class="vertical-align" width="80">Package</th>
                                                                    <th nowrap class="vertical-align" width="80">Style</th>
                                                                    <th nowrap class="vertical-align" width="80">Order</th>
                                                                    <th nowrap class="vertical-align" width="80">Color</th>
                                                                    <th nowrap class="vertical-align" width="80">Article</th>
                                                                    <th nowrap class="vertical-align" width="50">Shrinkage</th>
                                                                    <th nowrap class="vertical-align" width="50">Shade</th>
                                                                    <!-- <th nowrap class="vertical-align" width="80">B/Width</th> -->
                                                                    <th nowrap class="vertical-align" width="80">A/Width</th>
                                                                    <th nowrap class="vertical-align" width="50">Yds</th>
                                                                    <!-- <th nowrap class="vertical-align" width="120">Created By</th> -->
                                                                </tr>
                                                            </thead>
                                                            <tbody class="xyz-body">
                                                                <template v-if="result.rolls && result.rolls.length > 0">
                                                                    <tr v-for="(roll, r) in result.rolls" :key="r">
                                                                        <td class="text-center">
                                                                            <input type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;">
                                                                        </td>
                                                                        <td class="text-center">{{ roll.roll_no }}</td>
                                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                        <td class="text-center">{{ roll.package }}</td>
                                                                        <td class="text-center">{{ roll.stl_no }}</td>
                                                                        <td class="text-center">{{ roll.order_code }}</td>
                                                                        <td class="text-center">{{ roll.clr_name }}</td>
                                                                        <td class="text-center">{{ roll.art_name }}</td>
                                                                        <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                        <td class="text-center">{{ roll.shade }}</td>
                                                                        <td class="text-center">{{ roll.act_width }}</td>
                                                                        <td class="text-center">{{ roll.qty }}</td>
                                                                        <!-- <td class="text-center">{{ roll.inputBy }}</td> -->
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr>
                                                                        <td colspan="11" class="text-center">No data found!</td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-else>
                                            <div class="panel-body pa-5"> 
                                                <div class="table-container" style="position: relative;">
                                                    <div class="fixed_making">
                                                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                            <thead class="top_fixed_area">
                                                                <tr class="text-center active">
                                                                    <th style="vertical-align: middle;" width="2%"> 
                                                                        <button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button>
                                                                    </th>
                                                                    <th nowrap class="capitalize cursor-pointer text-center" width="30"> Sl </th>
                                                                    <th nowrap class="vertical-align" width="120">Roll </th>
                                                                    <th nowrap class="vertical-align" width="50">
                                                                        <span v-if="fields.category == 'return'">Yds</span>
                                                                        <span v-else>End Bits</span>
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="80">Sup&nbsp;Roll</th>
                                                                    <!-- <th nowrap class="vertical-align" width="50">Style</th> -->
                                                                    <th nowrap class="vertical-align" width="50">Order</th>
                                                                    <th nowrap class="vertical-align" width="50">Color</th>
                                                                    <!-- <th nowrap class="vertical-align" width="50">Article</th> -->
                                                                    <th nowrap class="vertical-align" width="50">Shrinkage</th>
                                                                    <th nowrap class="vertical-align" width="50">Shade</th>
                                                                    <!-- <th nowrap class="vertical-align" width="80">B/Width</th> -->
                                                                    <th nowrap class="vertical-align" width="80">A/Width</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="xyz-body">
                                                                <template v-if="result.rolls && result.rolls.length > 0">
                                                                    <tr v-for="(roll, k) in result.rolls" :key="k">
                                                                        <td>
                                                                            <button class="btn btn-xs btn-outline-danger" @click="removeRow(k, roll)"><i class="ace-icon fa fa-trash"></i></button>
                                                                        </td>
                                                                        <td class="text-center" v-html="k+1"> </td>
                                                                        <td class="text-center">
                                                                            <vue-autosuggest
                                                                                v-model="roll.roll_no"
                                                                                :suggestions="filteredOptionsItem"
                                                                                @focus="itemFocus(k)"
                                                                                @input="onInputChange(roll, k)"
                                                                                @selected="getItemSelected"
                                                                                :get-suggestion-value="getItemValue"
                                                                                :input-props="{id:'autosuggest__input', placeholder:'Roll No', class:'form-control', autofocus:'autofocus'}">
                                                                                <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
                                                                                <div style="{ display: 'flex', color: 'navyblue'}">{{ suggestion.item.roll_no }}</div>
                                                                                </div>
                                                                            </vue-autosuggest>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <input type="number" v-model="roll.qty" class="form-control" :disabled="fields.category == 'completed'">
                                                                        </td>
                                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                        <!-- <td class="text-center">{{ roll.stl_no }}</td> -->
                                                                        <td class="text-center">{{ roll.order_code }}</td>
                                                                        <td class="text-center">{{ roll.clr_name }}</td>
                                                                        <!-- <td class="text-center">{{ roll.art_name }}</td> -->
                                                                        <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                        <td class="text-center">{{ roll.shade }}</td>
                                                                        <td class="text-center">{{ roll.act_width }}</td>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr>
                                                                        <td colspan="7" class="text-center">No data found!</td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="panel-body pa-5">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <div class="col-4 text-center">
                                                    <b class="text-success">Rolls: {{ result.rolls.length }}, Yds:{{ result.info.qty }}</b>, 
                                                    <b class="text-red d-inline">Selected Rolls: {{ roll_ids.length }}, Yds:{{ total_selected_yds }}</b>
                                                </div>
                                                <div class="col-4 text-center" >
                                                    <div class="row">
                                                        <div class="col pr-1" v-for="(type, key) in inventory_type" :key="key">
                                                            <div class="custom-control custom-radio custom-radio-color-check text-center">
                                                                <input type="radio" class="custom-control-input bg-primary unit" :id="'type-'+key" v-model="fields.type" :value="type" >
                                                                <label class="custom-control-label" :for="'type-'+key"> <p class="capitalize">{{ type }}</p></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-right pa-7">
                                                    <div v-if="roll_ids.length > 0" class="form-group has-float-label has-required mb-0" style="margin-top: 2px;">
                                                        <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.return_date" required readonly>
                                                        <label for="issueDate"> Return Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-right pa-7">
                                                    <div class="submit-invoice invoice-save-btn pull-right">
                                                        <button type="button" class="btn btn-outline-success" @click="returnEndBitSubmit()"> <i class="fa fa-save"></i> Return</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="table-container" style="position: relative;">
                                            <div class="fixed_making">
                                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                    <thead class="top_fixed_area">
                                                        <tr class="text-center active">
                                                            <th nowrap class="capitalize cursor-pointer text-center" width="50">
                                                                <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                                            </th>
                                                            <th nowrap class="vertical-align" width="120">Roll</th>
                                                            <th nowrap class="vertical-align" width="80">Sup&nbsp;Roll</th>
                                                            <th nowrap class="vertical-align" width="80">Package</th>
                                                            <th nowrap class="vertical-align" width="80">Style</th>
                                                            <th nowrap class="vertical-align" width="80">Order</th>
                                                            <th nowrap class="vertical-align" width="80">Color</th>
                                                            <th nowrap class="vertical-align" width="80">Article</th>
                                                            <th nowrap class="vertical-align" width="50">Shrinkage</th>
                                                            <th nowrap class="vertical-align" width="50">Shade</th>
                                                            <!-- <th nowrap class="vertical-align" width="80">B/Width</th> -->
                                                            <th nowrap class="vertical-align" width="80">A/Width</th>
                                                            <th nowrap class="vertical-align" width="50">Yds</th>
                                                            <!-- <th nowrap class="vertical-align" width="120">Created By</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody class="xyz-body">
                                                        <template v-if="result.rolls && Object.values(result.rolls).length > 0">
                                                            <tr v-for="(roll, r) in Object.values(result.rolls)" :key="r">
                                                                <td class="text-center">
                                                                    <input type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;">
                                                                </td>
                                                                <td class="text-center">{{ roll.roll_no }}</td>
                                                                <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                <td class="text-center">{{ roll.package }}</td>
                                                                <td class="text-center">{{ roll.stl_no }}</td>
                                                                <td class="text-center">{{ roll.order_code }}</td>
                                                                <td class="text-center">{{ roll.clr_name }}</td>
                                                                <td class="text-center">{{ roll.art_name }}</td>
                                                                <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                <td class="text-center">{{ roll.shade }}</td>
                                                                <td class="text-center">{{ roll.act_width }}</td>
                                                                <td class="text-center">
                                                                    <!-- {{ roll.qty }} -->
                                                                    <input type="number" step="any" v-model="roll.qty" class="form-control" style="width: 120px;">
                                                                </td>
                                                                <!-- <td class="text-center">{{ roll.inputBy }}</td> -->
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="10" class="text-center">No data found!</td>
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

    <!-- /.page-content -->
</template>

<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "CuttingEndBits",
    components: {
        DataTable
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            open_modal_type: '',
            to:'',
            from:'',
            page:'',
            prev_page_url:'',
            next_page_url:'',
            currentPage:'',
            totalPages:'',
            options: {},
            roll_ids:[],
            unitList: [],
            orderList: [],
            order_clr_list: [],
            style_clr_list: [],
            isCheckAll: false,
            itemLoading: false,
            result:{
                info: {
                    order_no: '',
                    clr_name: '',
                    unit_name: '',
                    total_yds: '',
                },
                rolls: []
            },
            getRolls:[],
            fields: {
                category: 'end bits',
                type: 'stock',
                return_date: null,
                unit_id: "",
                order_id: "",
                style_id: "",
                clr_id: "",
                stl_clr_id: "",
                article_id: "",
                order: {},
            },
            dialogApproval: false,
            voicetext: "",
            slipdata: {},
            slipstatus: false,
            disableGetRollBtn: false,
            item: {
                id: "",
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
                shade:"-",
                shrinkage_group:"-",
                sup_roll_no:"-",
                unit_id:""
            },
            dataUrl: "/store_inventory/cutting-end-bits-list-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Unit",
                    type: "text",
                    key: "unit_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },{
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },{
                    title: "Order No",
                    type: "text",
                    key: "order_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },{
                    title: "Group Qty",
                    type: "text",
                    key: "order_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },{
                    title: "Color",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Article",
                    type: "text",
                    key: "art_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Color Qty",
                    type: "text",
                    key: "clr_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Cutting Qty",
                    type: "text",
                    key: "cutting_prod",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Status",
                    type: "select",
                    options: [
                        { value: 2, label: 'Close' },
                        { value: 1, label: 'Open' }
                    ],
                    key: "status",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: "90px",
                    render: row => {
                        if(row.cut_id != null){
                            return '<span class="badge badge-danger">Close</span>';
                        }else{
                            return '<span class="badge badge-success">Open</span>';
                        }
                    }
                },{
                    title: "End Bits Qty",
                    type: "custom-click",
                    key: "qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        return '<a class="text-success cursor-pointer">'+row.qty+'</a>';
                    }
                }
            ],
            // inventory_category:['return', 'end bits'],
            inventory_category:['end bits', 'completed'],
            inventory_type:['inventory', 'stock', 'leftover'],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            headers: [
                
            ],
            tableData: [],
        };
    },
    props: ["attributes"],
    mounted() {
        
    },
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
            const rollsArray = Object.values(this.result.rolls || {});
            return rollsArray.reduce((yds, val) => {
                if (this.roll_ids.includes(val.roll_no)) {
                    yds += parseFloat(val.qty) || 0;
                }
                return yds;
            }, 0).toFixed(2);
        }
    },
    created() {
        // this.fields.unit_id = this.attributes.unit_id;
        this.fields.return_date = this.attributes.current_date;
        this.unitList = this.attributes.unitList;
    },
    methods: {
        printPdf() {
            var base_url = window.location.origin;

            // Create a new print window
            let printWindow = window.open("", "_blank", "width=800,height=600");

            // Generate dynamic tbody rows
            let tbodyContent = (this.result?.rolls?.length > 0)
                ? this.result.rolls.map((roll, r) => `
                    <tr>
                        <td class="text-center">${roll.roll_no}</td>
                        <td class="text-center">${roll.sup_roll_no}</td>
                        <td class="text-center">${roll.stl_no}</td>
                        <td class="text-center">${roll.order_code}</td>
                        <td class="text-center">${roll.clr_name}</td>
                        <td class="text-center">${roll.art_name}</td>
                        <td class="text-center">${roll.shrinkage_group}</td>
                        <td class="text-center">${roll.shade}</td>
                        <td class="text-center">${roll.act_width}</td>
                        <td class="text-center">${roll.qty}</td>
                    </tr>
                `).join("")
                : `<tr><td colspan="7" class="text-center">No data found!</td></tr>`;

            // Create virtual content
            let content = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>End Bits Roll List</title>
                    <link rel="stylesheet" href="${base_url}/assets/css/bootstrap-5-2-0.css">
                    <style>
                        table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        th, td {
                            border: 1px solid #000;
                            padding: 8px;
                            text-align: center;
                        }
                        .top_fixed_area {
                            background: #f9f9f9;
                            position: sticky;
                            top: 0;
                        }
                    </style>
                </head>
                <body style="line-height: 18px;">
                    <h1>END BITS - ROLLS</h1>
                    <p>Unit: ${this.result.info.unit_name} , Order: ${this.result.info.order_no}, Color: ${this.result.info.clr_name}</p>
                    <p>Rolls: ${this.result.rolls.length}, Yds:${this.result.info.qty}</p>
                    <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section">
                        <thead class="top_fixed_area">
                            <tr class="text-center active">
                                <th width="120">Roll</th>
                                <th width="80">Sup Roll</th>
                                <th width="80">Style No.</th>
                                <th width="80">Order No.</th>
                                <th width="80">Color</th>
                                <th width="80">Article</th>
                                <th width="50">Shrinkage</th>
                                <th width="50">Shade</th>
                                <th width="80">A/Width</th>
                                <th width="50">Yds</th>
                            </tr>
                        </thead>
                        <tbody>${tbodyContent}</tbody>
                    </table>
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() { window.close(); }, 500);
                        };
                    <\/script>
                </body>
                </html>
            `;

            // Write the virtual content to the new window
            printWindow.document.open();
            printWindow.document.write(content);
            printWindow.document.close();
        },
        onClickCreate() {
            this.open_modal_type = 'create';
            this.result.rolls = [];
            // this.result.info = [];
            let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
            this.result.rolls.push(emptyItem)
            $("#right_modal_common").modal('show')
        },
        async onClickReturn(row){
            this.open_modal_type = 'end bits close';
            this.result.info = row;
            this.itemLoading = true;
            $("#right_modal_common").modal('show');
            console.log(row);
            await axios.get(this.url+'/store_inventory/cutting-end-bits-rolls', {
                params: row
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    this.roll_ids = [];
                    this.result.rolls = response.data.values;
                    this.itemLoading = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                // 
            })
        },
        onChangeRoll(event, roll){
            if (event.target.checked) {
                this.roll_ids.push(roll.roll_no);
            }else{
                const index = this.roll_ids.indexOf(roll.roll_no);
                if (index !== -1) {
                    this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                }
            }
            this.checkStatus()
        },
        checkAll(event) {
            if (event.target.checked) {
                // User is checking all items
                this.isCheckAll = true;
                this.result.rolls.forEach((item) => {
                    // if ((item.is_bin === 'No' || (item.inv_id === null && item.status && item.status != 2)) && !item.checked) {
                        item.checked = true;
                        if (!this.roll_ids.includes(item.roll_no)) {
                            this.roll_ids.push(item.roll_no);
                        }
                    // }
                });
            } else {
                // User is unchecking all items
                this.isCheckAll = false;
                this.result.rolls.forEach((item) => {
                    if (item.checked) {
                        item.checked = false;
                        const index = this.roll_ids.indexOf(item.roll_no);
                        if (index !== -1) {
                            this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                        }
                    }
                });
            }
        },
        checkStatus(){
            this.isCheckAll = this.result.rolls.every(item => item.checked);
        },
        onInputChange(roll) {
            let code = roll.roll_no;
            if(code !== null && code.length > 3){
               axios.get(this.url+'/store_inventory/search-store-return-roll-autocomplete', {
                    params: {code: code, category: this.fields.category}
                })
                .then(response => {
                    if(response.data.type === 'success'){
                        this.getRolls = response.data.values;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                }) 
            }
            
        },
        addRow(){
            let k = this.result.rolls.length-1;
            let itemLength = this.result.rolls.length;
            let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
            this.result.rolls.push(emptyItem)
        },
        removeRow(k) {
            if (this.result.rolls.length !== 1) {
                this.result.rolls.splice(k, 1);
            }
        },
        getItemValue(suggestion) {
            let k = this.selectedKey;
            this.result.rolls[k] = suggestion.item;
            if(this.fields.category == 'completed'){
                this.result.rolls[k]['qty'] = this.result.rolls[k]['inv_qty'];
            }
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
        async returnEndBitSubmit(){
            if(this.fields.return_date == null){
                $.notify('return date can not be null!', 'error');
                return;
            }
            let concent = confirm("Are you sure you want to return those roll?");
            if (concent) {
                $('.app-loader').show();
                let data = {
                    selected_roll_ids: this.roll_ids,
                    rolls: this.result.rolls,
                    fields: this.fields,
                    row_info: this.result.info
                };
                await axios.post(this.url+'/store_inventory/cutting-end-bits-return', data)
                .then(response => {
                    $('.app-loader').hide();
                    console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type == 'success'){
                        window.location.href = response.data.url;
                    }
                })
                .finally(error => {
                    $('.app-loader').hide(); 
                })
            }
        },
        async addEndBitSubmit(){
            if(this.fields.category == 'return' && this.fields.return_date == null){
                $.notify('return date can not be null!', 'error');
                return;
            }
            let concent = confirm("Are you sure you want to return those roll?");
            if (concent) {
                $('.app-loader').show();
                let data = {
                    rolls: this.result.rolls,
                    fields: this.fields
                };
                await axios.post(this.url+'/store_inventory/cutting-end-bits-return-store', data)
                .then(response => {
                    $('.app-loader').hide();
                    console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type == 'success'){
                        window.location.href = response.data.url;
                    }
                })
                .finally(error => {
                    $('.app-loader').hide(); 
                })
            }
        },
        onChangeOrd(){
            this.order_clr_list = [];
            this.style_clr_list = [];
            let stl_id = this.fields.order.mr_style_stl_id;
            axios.get('/merch/search/style-wise-color-info/'+stl_id).then((rsp) => {
                //console.log(rsp);
                if(rsp.data.po_colors.length > 0){
                    this.order_clr_list = rsp.data.po_colors;
                } else if(rsp.data.stl_colors.length > 0){
                    this.style_clr_list = rsp.data.stl_colors;
                }
            })
            .catch((error) => {
                console.log(error);
            });
        },
        onOrderSearch(search, loading) { 
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.orderList = [];
                    axios.get(`/merch/search/buyer-order-info-list?search_text=${search}`)
                        .then((rsp) => {
                            this.orderList = rsp.data;
                        })
                        .catch((error) => {
                            console.log(error);
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        async searchRoll(){
            this.itemLoading = true;
            let srcItem = {
                unit_id: this.fields.unit_id,
                order_id: this.fields.order.order_id,
                clr_id: this.fields.clr_id.clr_id
            }

            await axios.get(this.url+'/store_inventory/cutting-end-bits-completed-rolls', {
                params: srcItem
            })
            .then(rsp => {
                console.log(rsp.data);
                if(rsp.data.type === 'success'){
                    this.roll_ids = [];
                    this.result.rolls = rsp.data.values;
                    this.itemLoading = false;
                    let item_id = parseFloat(this.result.rolls.length) > 0 ? this.result.rolls[0]['item_id'] : '';
                    let art_id = parseFloat(this.result.rolls.length) > 0 ? this.result.rolls[0]['art_id'] : '';
                    let clr_id = parseFloat(this.result.rolls.length) > 0 ? this.result.rolls[0]['clr_id'] : '';
                    let stl_no = parseFloat(this.result.rolls.length) > 0 ? this.result.rolls[0]['stl_no'] : '';
                    console.log(item_id);
                    if(item_id){
                        this.result.info = {
                            order_id: this.fields.order.order_id,
                            buyer_id: this.fields.order.mr_buyer_b_id,
                            order_no: this.fields.order.order_code,
                            unit_id: this.fields.unit_id,
                            item_id: item_id,
                            stl_no: stl_no ?? this.fields.order.stl_no,
                            clr_id: clr_id ?? this.fields.clr_id.clr_id,
                            art_id: art_id ?? this.fields.clr_id.article
                        }    
                    }

                    console.log(this.result.info);
                }else{
                    $.notify(rsp.data.message, rsp.data.type);
                }
            })
            .finally(error => {
                // 
            })
            console.log(srcItem);
        },
        categoryChange(){
            this.result.rolls = [];
            if(this.fields.category != 'completed'){                
                this.addRow();
            }
        }
    },
};
</script>

<style scope>
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .top-right-btn{
        position: absolute;
        right: 20px;
        top: -55px;
    }
    .top-sec-right-btn{
        position: absolute;
        right: 130px;
        top: -55px;
    }
    .approval-list .row.mt-2 {
        margin-top: 0px !important;
    }
    .isseueslip {
        size: 78mm;
        width: 295px;
    }
    @media print {
        .isseueslip {
            size: 78mm;
            width: 295px;
            margin: 0;
        }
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
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 9999;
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
